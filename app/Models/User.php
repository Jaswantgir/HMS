<?php

namespace App\Models;

use App\Services\PermissionService;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_HOSPITAL_ADMIN = 'hospital_admin';
    public const ROLE_RECEPTIONIST = 'receptionist';
    public const ROLE_DOCTOR = 'doctor';
    public const ROLE_EMERGENCY_STAFF = 'emergency_staff';
    public const ROLE_WARD_MANAGER = 'ward_manager';
    public const ROLE_AMBULANCE_OPERATOR = 'ambulance_operator';
    public const ROLE_SECURITY_STAFF = 'security_staff';
    public const ROLE_PATIENT = 'patient';

    public const STAFF_ROLES = [
        self::ROLE_SUPER_ADMIN,
        self::ROLE_HOSPITAL_ADMIN,
        self::ROLE_RECEPTIONIST,
        self::ROLE_DOCTOR,
        self::ROLE_EMERGENCY_STAFF,
        self::ROLE_WARD_MANAGER,
        self::ROLE_AMBULANCE_OPERATOR,
        self::ROLE_SECURITY_STAFF,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'department',
        'is_active',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function doctor(): HasOne
    {
        return $this->hasOne(Doctor::class);
    }

    public function patient(): HasOne
    {
        return $this->hasOne(Patient::class);
    }

    public function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;

        return in_array($this->role, $roles, true);
    }

    public function isStaff(): bool
    {
        return in_array($this->role, self::STAFF_ROLES, true);
    }

    public function isPatient(): bool
    {
        return $this->role === self::ROLE_PATIENT;
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isHospitalAdmin(): bool
    {
        return $this->role === self::ROLE_HOSPITAL_ADMIN;
    }

    public function isDoctor(): bool
    {
        return $this->role === self::ROLE_DOCTOR;
    }

    public function isReceptionist(): bool
    {
        return $this->role === self::ROLE_RECEPTIONIST;
    }

    public function isEmergencyStaff(): bool
    {
        return $this->role === self::ROLE_EMERGENCY_STAFF;
    }

    public function isWardManager(): bool
    {
        return $this->role === self::ROLE_WARD_MANAGER;
    }

    public function isAmbulanceOperator(): bool
    {
        return $this->role === self::ROLE_AMBULANCE_OPERATOR;
    }

    public function isSecurityStaff(): bool
    {
        return $this->role === self::ROLE_SECURITY_STAFF;
    }

    public function canAccess(string $module, string $action = 'view'): bool
    {
        return app(PermissionService::class)->allows($this, $module, $action);
    }
}
