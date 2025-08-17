<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Job;
use App\Models\Application;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Hidden attributes for arrays.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /* -------------------------
     | Relationships
     |--------------------------*/
    public function jobs()
    {
        // Employer's posted jobs
        return $this->hasMany(Job::class, 'user_id');
    }

    public function applications()
    {
        // Seeker's submitted applications
        return $this->hasMany(Application::class, 'user_id');
    }

    public function isSeeker(): bool   { return $this->role === 'seeker'; }
    public function isEmployer(): bool { return $this->role === 'employer'; }
    public function isAdmin(): bool    { return $this->role === 'admin'; }
}
