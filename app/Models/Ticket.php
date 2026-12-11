<?php

namespace App\Models;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class Ticket extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'title',
        'description',
        'status',
        'priority',
        'category_id',
        'user_id',
        'assigned_to',
        'resolved_at',
        'closed_at',
        'rating',
        'rating_comment',
    ];

    protected function casts(): array
    {
        return [
            'status' => TicketStatus::class,
            'priority' => TicketPriority::class,
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
            'rating' => 'integer',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function comments()
    {
        return $this->hasMany(TicketComment::class);
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function histories()
    {
        return $this->hasMany(TicketHistory::class);
    }

    /**
     * Crea un ticket generando un código consecutivo único y reintentando
     * si otra creación concurrente registró el mismo código.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function createWithUniqueCode(array $attributes): self
    {
        $attempts = 0;

        while (true) {
            try {
                return DB::transaction(function () use ($attributes) {
                    $attributes['code'] = static::generateCode();

                    return static::create($attributes);
                }, 5);
            } catch (QueryException $exception) {
                $attempts++;

                if ($attempts >= 5 || ! static::isCodeCollision($exception)) {
                    throw $exception;
                }
            }
        }
    }

    /**
     * Genera el siguiente código del año actual con formato TCK-YYYY-XXXX.
     */
    public static function generateCode(): string
    {
        $prefix = 'TCK-' . now()->format('Y') . '-';

        $lastCode = static::withTrashed()
            ->where('code', 'like', $prefix . '%')
            ->orderByDesc('code')
            ->lockForUpdate()
            ->value('code');

        $nextNumber = $lastCode
            ? ((int) substr($lastCode, strlen($prefix))) + 1
            : 1;

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Determina si la excepción corresponde al índice único de tickets.code.
     */
    protected static function isCodeCollision(QueryException $exception): bool
    {
        return (string) $exception->getCode() === '23000'
            && str_contains($exception->getMessage(), 'tickets_code_unique');
    }
}
