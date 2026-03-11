<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceWorkOrder extends Model
{
    public const STATUS_PENDING = 'Pendiente';
    public const STATUS_APPROVED = 'Aprobado';
    public const STATUS_IN_PROGRESS = 'En proceso';
    public const STATUS_COMPLETED = 'Completado';
    public const STATUS_CLOSED = 'Cerrado';

    public const STATUS_FLOW = [
        self::STATUS_PENDING => self::STATUS_APPROVED,
        self::STATUS_APPROVED => self::STATUS_IN_PROGRESS,
        self::STATUS_IN_PROGRESS => self::STATUS_COMPLETED,
        self::STATUS_COMPLETED => self::STATUS_CLOSED,
    ];

    protected $table = 'maintenance_work_orders';

    protected $fillable = [
        'codigo',
        'vehicle_id',
        'maintenance_type_id',
        'status',
        'descripcion',
        'costo_estimado',
        'costo_final',
        'factura_final_path',
        'fecha_solicitud',
        'fecha_aprobacion',
        'fecha_inicio',
        'fecha_completado',
        'fecha_cierre',
        'created_by_user_id',
        'approved_by_user_id',
        'closed_by_user_id',
    ];

    protected $casts = [
        'costo_estimado' => 'decimal:2',
        'costo_final' => 'decimal:2',
        'fecha_solicitud' => 'datetime',
        'fecha_aprobacion' => 'datetime',
        'fecha_inicio' => 'datetime',
        'fecha_completado' => 'datetime',
        'fecha_cierre' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function maintenanceType(): BelongsTo
    {
        return $this->belongsTo(MaintenanceType::class, 'maintenance_type_id');
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(MaintenanceAlert::class, 'ot_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by_user_id');
    }

    public function canTransitionTo(string $target): bool
    {
        if ($this->status === self::STATUS_CLOSED) {
            return false;
        }

        return (self::STATUS_FLOW[$this->status] ?? null) === $target;
    }
}

