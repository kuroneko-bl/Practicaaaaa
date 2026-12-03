<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'username', 'email', 'phone', 'password_hash', 'role'];
    protected $hidden = ['password_hash', 'remember_token'];

    public function getAuthPasswordName(): string { return 'password_hash'; }
    public function getAuthPassword(): string { return $this->password_hash; }

    protected function casts(): array
    {
        return ['password_hash' => 'hashed'];
    }

    public function recipes(): HasMany { return $this->hasMany(Recipe::class); }
    public function isAdmin(): bool { return $this->role === 'admin'; }
}
