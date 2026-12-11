<?php

namespace Tests\Feature;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\NewTicketCreatedNotification;
use App\Notifications\TicketAssignedNotification;
use App\Notifications\TicketCommentAddedNotification;
use App\Notifications\TicketStatusChangedNotification;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationSystemTest extends TestCase
{
    use DatabaseTransactions;

    private Role $adminRole;
    private Role $soporteRole;
    private Role $colaboradorRole;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Administrador', 'color_hex' => '#111827']
        );

        $this->soporteRole = Role::firstOrCreate(
            ['slug' => 'soporte_tecnico'],
            ['name' => 'Soporte Técnico', 'color_hex' => '#059669']
        );

        $this->colaboradorRole = Role::firstOrCreate(
            ['slug' => 'colaborador'],
            ['name' => 'Colaborador', 'color_hex' => '#3b82f6']
        );

        $this->category = Category::firstOrCreate(
            ['slug' => 'general-test'],
            ['name' => 'General Test', 'is_active' => true]
        );
    }

    private function makeUser(Role $role, bool $isActive = true): User
    {
        return User::factory()->create([
            'role_id' => $role->id,
            'is_active' => $isActive,
        ]);
    }

    public function test_creating_ticket_notifies_active_admin_and_soporte_only(): void
    {
        $creator = $this->makeUser($this->colaboradorRole);
        $otherColaborador = $this->makeUser($this->colaboradorRole);
        $soporte = $this->makeUser($this->soporteRole);
        $admin = $this->makeUser($this->adminRole);
        $inactiveSoporte = $this->makeUser($this->soporteRole, false);

        $response = $this->actingAs($creator)->post(route('tickets.store'), [
            'title' => 'No funciona la impresora de red',
            'category_id' => $this->category->id,
            'priority' => TicketPriority::Media->value,
            'description' => 'Desde esta mañana la impresora del piso 2 no responde.',
        ]);

        $response->assertRedirect(route('tickets.index'));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $soporte->id,
            'type' => NewTicketCreatedNotification::class,
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $admin->id,
            'type' => NewTicketCreatedNotification::class,
        ]);
        $this->assertSame(0, $creator->notifications()->count());
        $this->assertSame(0, $otherColaborador->notifications()->count());
        $this->assertSame(0, $inactiveSoporte->notifications()->count());
    }

    public function test_taking_ticket_notifies_creator_once_without_self_assignment_notification(): void
    {
        $creator = $this->makeUser($this->colaboradorRole);
        $soporte = $this->makeUser($this->soporteRole);

        $ticket = Ticket::createWithUniqueCode([
            'title' => 'Error de acceso VPN',
            'description' => 'No puedo conectarme a la VPN corporativa desde casa.',
            'status' => TicketStatus::Abierto->value,
            'priority' => TicketPriority::Alta->value,
            'category_id' => $this->category->id,
            'user_id' => $creator->id,
        ]);

        $this->actingAs($soporte)->post(route('tickets.tomar', $ticket));

        $this->assertSame(0, $soporte->notifications()->count());
        $this->assertSame(1, $creator->notifications()->count());
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $creator->id,
            'type' => TicketStatusChangedNotification::class,
        ]);
    }

    public function test_reassigning_ticket_notifies_new_assignee_and_skips_self_assignment(): void
    {
        $creator = $this->makeUser($this->colaboradorRole);
        $admin = $this->makeUser($this->adminRole);
        $soporte = $this->makeUser($this->soporteRole);

        $ticket = Ticket::createWithUniqueCode([
            'title' => 'Solicitud de licencia',
            'description' => 'Requiero licencia de software de diseño para proyecto.',
            'status' => TicketStatus::Abierto->value,
            'priority' => TicketPriority::Baja->value,
            'category_id' => $this->category->id,
            'user_id' => $creator->id,
        ]);

        // Admin assigns to soporte -> soporte receives TicketAssignedNotification
        $this->actingAs($admin)->patch(route('tickets.reasignar', $ticket), [
            'assigned_to' => $soporte->id,
        ]);

        $this->assertSame(1, $soporte->notifications()->count());
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $soporte->id,
            'type' => TicketAssignedNotification::class,
        ]);

        // Admin assigns to self -> no notification sent to admin
        $this->actingAs($admin)->patch(route('tickets.reasignar', $ticket), [
            'assigned_to' => $admin->id,
        ]);

        $this->assertSame(0, $admin->notifications()->count());
    }

    public function test_public_comment_notifies_creator_and_assignee_while_internal_note_never_notifies_colaborador(): void
    {
        $creator = $this->makeUser($this->colaboradorRole);
        $soporte = $this->makeUser($this->soporteRole);
        $admin = $this->makeUser($this->adminRole);

        $ticket = Ticket::createWithUniqueCode([
            'title' => 'Falla en correo corporativo',
            'description' => 'Los correos salientes quedan en bandeja de salida.',
            'status' => TicketStatus::EnProgreso->value,
            'priority' => TicketPriority::Alta->value,
            'category_id' => $this->category->id,
            'user_id' => $creator->id,
            'assigned_to' => $soporte->id,
        ]);

        // Public comment by soporte -> notifies creator, not soporte
        $this->actingAs($soporte)->post(route('tickets.comments.store', $ticket), [
            'body' => 'Estamos revisando la configuración SMTP de tu cuenta.',
            'is_internal' => '0',
        ]);

        $this->assertSame(1, $creator->notifications()->count());
        $this->assertSame(0, $soporte->notifications()->count());

        // Internal note by admin -> notifies soporte (staff), NOT creator
        $this->actingAs($admin)->post(route('tickets.comments.store', $ticket), [
            'body' => 'Nota interna: revisar cuotas del buzón en el servidor.',
            'is_internal' => '1',
        ]);

        $this->assertSame(1, $creator->notifications()->count());
        $this->assertSame(1, $soporte->notifications()->count());
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $soporte->id,
            'type' => TicketCommentAddedNotification::class,
        ]);
    }

    public function test_inbox_mark_as_read_redirect_and_authorization_isolation(): void
    {
        $userA = $this->makeUser($this->colaboradorRole);
        $userB = $this->makeUser($this->colaboradorRole);

        $ticket = Ticket::createWithUniqueCode([
            'title' => 'Ticket de prueba notificaciones',
            'description' => 'Descripción suficientemente larga para cumplir validación.',
            'status' => TicketStatus::Abierto->value,
            'priority' => TicketPriority::Media->value,
            'category_id' => $this->category->id,
            'user_id' => $userA->id,
        ]);

        $userA->notify(new TicketStatusChangedNotification(
            $ticket,
            TicketStatus::Abierto,
            TicketStatus::EsperandoUsuario,
            $userB
        ));

        $notification = $userA->notifications()->firstOrFail();

        // User B cannot read or mark User A's notification
        $this->actingAs($userB)
            ->get(route('notifications.read-and-redirect', $notification->id))
            ->assertNotFound();

        $this->actingAs($userB)
            ->patch(route('notifications.read', $notification->id))
            ->assertNotFound();

        // User A can view inbox
        $this->actingAs($userA)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee($ticket->code);

        // User A clicks notification -> marks read and redirects to ticket URL
        $this->actingAs($userA)
            ->get(route('notifications.read-and-redirect', $notification->id))
            ->assertRedirect(route('tickets.index', ['ticket' => $ticket->id], false));

        $this->assertNotNull($notification->fresh()->read_at);

        // Mark all as read works for User A
        $userA->notify(new TicketStatusChangedNotification(
            $ticket,
            TicketStatus::EsperandoUsuario,
            TicketStatus::Resuelto,
            $userB
        ));
        $this->assertSame(1, $userA->unreadNotifications()->count());

        $this->actingAs($userA)
            ->patch(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $userA->unreadNotifications()->count());
    }
}
