<?php

namespace Tests\Feature;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class StageSixTest extends TestCase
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
            ['slug' => 'stage6-test'],
            ['name' => 'Stage 6 Test', 'is_active' => true]
        );
    }

    private function makeUser(Role $role): User
    {
        return User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);
    }

    public function test_dashboard_adapts_content_by_role(): void
    {
        $colaborador = $this->makeUser($this->colaboradorRole);
        $soporte = $this->makeUser($this->soporteRole);
        $admin = $this->makeUser($this->adminRole);

        $this->actingAs($colaborador)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tus últimos tickets');

        $this->actingAs($soporte)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tu cola activa');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Carga por agente de soporte');
    }

    public function test_creator_can_rate_resolved_ticket_once_and_it_closes_with_history(): void
    {
        $creator = $this->makeUser($this->colaboradorRole);
        $soporte = $this->makeUser($this->soporteRole);

        $ticket = Ticket::createWithUniqueCode([
            'title' => 'Falla en monitor secundario',
            'description' => 'El segundo monitor parpadea al conectar HDMI.',
            'status' => TicketStatus::Resuelto->value,
            'priority' => TicketPriority::Media->value,
            'category_id' => $this->category->id,
            'user_id' => $creator->id,
            'assigned_to' => $soporte->id,
            'resolved_at' => now(),
        ]);

        // Soporte cannot rate another user's ticket
        $this->actingAs($soporte)
            ->post(route('tickets.calificar', $ticket), [
                'rating' => 5,
            ])
            ->assertForbidden();

        // Invalid rating fails validation
        $this->actingAs($creator)
            ->post(route('tickets.calificar', $ticket), [
                'rating' => 6,
            ])
            ->assertSessionHasErrors('rating');

        // Valid rating closes ticket and records history
        $this->actingAs($creator)
            ->post(route('tickets.calificar', $ticket), [
                'rating' => 5,
                'rating_comment' => 'Excelente atención y rapidez.',
            ])
            ->assertRedirect();

        $ticket->refresh();
        $this->assertSame(5, $ticket->rating);
        $this->assertSame('Excelente atención y rapidez.', $ticket->rating_comment);
        $this->assertSame(TicketStatus::Cerrado, $ticket->status);
        $this->assertNotNull($ticket->closed_at);

        $this->assertDatabaseHas('ticket_histories', [
            'ticket_id' => $ticket->id,
            'field' => 'rating',
            'old_value' => 'Sin calificar',
            'new_value' => '5/5 estrellas',
        ]);

        // Cannot rate twice
        $this->actingAs($creator)
            ->post(route('tickets.calificar', $ticket), [
                'rating' => 4,
            ])
            ->assertForbidden();
    }

    public function test_reports_and_csv_export_are_admin_only_and_neutralize_csv_injection(): void
    {
        $colaborador = $this->makeUser($this->colaboradorRole);
        $soporte = $this->makeUser($this->soporteRole);
        $admin = $this->makeUser($this->adminRole);

        $this->actingAs($colaborador)->get(route('reportes.index'))->assertForbidden();
        $this->actingAs($colaborador)->get(route('reportes.export-csv'))->assertForbidden();
        $this->actingAs($soporte)->get(route('reportes.index'))->assertForbidden();
        $this->actingAs($soporte)->get(route('reportes.export-csv'))->assertForbidden();

        $ticket = Ticket::createWithUniqueCode([
            'title' => '=SUM(A1:A2) Ticket malicioso',
            'description' => 'Descripción larga para probar sanitización CSV.',
            'status' => TicketStatus::Cerrado->value,
            'priority' => TicketPriority::Alta->value,
            'category_id' => $this->category->id,
            'user_id' => $colaborador->id,
            'assigned_to' => $soporte->id,
            'rating' => 4,
            'rating_comment' => '@cmd|calc',
            'resolved_at' => now(),
            'closed_at' => now(),
        ]);

        $this->actingAs($admin)->get(route('reportes.index'))->assertOk();

        $response = $this->actingAs($admin)->get(route('reportes.export-csv', [
            'q' => $ticket->code,
        ]));

        $response->assertOk();
        $content = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString("'=SUM(A1:A2) Ticket malicioso", $content);
        $this->assertStringContainsString("'@cmd|calc", $content);
        $this->assertStringContainsString('4/5', $content);
    }
}
