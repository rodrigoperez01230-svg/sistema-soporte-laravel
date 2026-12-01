<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'title', 'description', 'category', 'priority', 'status'])]
class SupportTicket extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pendiente';

    public const STATUS_IN_PROGRESS = 'en_proceso';

    public const STATUS_RESOLVED = 'resuelto';

    /** @var array<string, string> */
    public const CATEGORIES = [
        'hardware' => 'Hardware',
        'software' => 'Software',
        'red' => 'Red',
        'otros' => 'Otros',
    ];

    /** @var array<string, string> */
    public const PRIORITIES = [
        'baja' => 'Baja',
        'media' => 'Media',
        'alta' => 'Alta',
    ];

    /** @var array<string, string> */
    public const STATUSES = [
        self::STATUS_PENDING => 'Pendiente',
        self::STATUS_IN_PROGRESS => 'En proceso',
        self::STATUS_RESOLVED => 'Resuelto',
    ];

    /**
     * La solicitud pertenece a un unico usuario.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Filtra las solicitudes por estado cuando el valor es valido.
     */
    public function scopeOfStatus(Builder $query, ?string $status): Builder
    {
        if ($status !== null && array_key_exists($status, self::STATUSES)) {
            return $query->where('status', $status);
        }

        return $query;
    }

    /**
     * Etiqueta legible de la categoria.
     */
    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    /**
     * Etiqueta legible de la prioridad.
     */
    public function priorityLabel(): string
    {
        return self::PRIORITIES[$this->priority] ?? $this->priority;
    }

    /**
     * Etiqueta legible del estado.
     */
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
