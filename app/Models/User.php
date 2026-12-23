<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_code',
        'name',
        'email',
        'identity_no',
        'phone',
        'role',
        'status',
        'password',
    ];

    protected static function booted(): void
    {
        static::created(function (User $user) {
            if (!$user->user_code) {
                $user->user_code = 'U-' . (1000 + $user->id);
                $user->saveQuietly();
            }
        });
    }

    public function getMaskedIdentityAttribute(): string
    {
        $id = $this->identity_no ?? '';
        if (strlen($id) <= 4) {
            return $id;
        }

        if ($this->role === 'landlord' || $this->role === 'admin') {
            // e.g. 850101-08-3482 -> ••••••-••-3482
            return '••••••-••-' . substr($id, -4);
        }

        // Student Matric e.g. D20241100041 -> D2024•••041
        return substr($id, 0, 5) . '•••' . substr($id, -3);
    }

    public function listings()
    {
        return $this->hasMany(Listing::class, 'landlord_id');
    }
}