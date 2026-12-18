<?php
// V3.0.0 — User model menyesuaikan skema native V2.6.6:
// PK = user_id (int unsigned), password field = password_hash, role enum, tanpa timestamps bawaan Laravel di kolom yang tidak ada.
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    use \Illuminate\Notifications\Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $incrementing = true;
    protected $keyType = 'int';

    public $timestamps = false; // native pakai created_at/updated_at dengan default DB sendiri

    protected $fillable = [
        'name', 'email', 'password_hash', 'university', 'study_program',
        'about_me', 'profile_photo',
    ];

    protected $hidden = ['password_hash'];

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public static function photoUrl(?string $photo): ?string
    {
        $photo = trim((string) $photo);
        if ($photo === '') {
            return null;
        }
        if (str_starts_with($photo, 'data:image/') || str_starts_with($photo, 'http://') || str_starts_with($photo, 'https://')) {
            return $photo;
        }

        return asset('assets/images/uploads/profiles/' . ltrim($photo, '/'));
    }
}
