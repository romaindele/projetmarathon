<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Articles de l'utilisateur
    public function mesArticles() {
        return $this->hasMany(Article::class, 'user_id');
    }

    public function brouillons() {
        return $this->mesArticles()->where('en_ligne', false);
    }

    public function publies() {
        return $this->mesArticles()->where('en_ligne', true);
    }

    // Avis
    public function avis() {
        return $this->hasMany(Avis::class, 'user_id');
    }

    public function likes()
    {
        return $this->belongsToMany(Article::class, 'likes')
            ->withPivot('nature');
    }

    public function likedArticles()
    {
        return $this->belongsToMany(Article::class, 'likes')
            ->withPivot('nature')
            ->wherePivot('nature', 1);
    }

    public function dislikedArticles()
    {
        return $this->belongsToMany(Article::class, 'likes')
            ->withPivot('nature')
            ->wherePivot('nature', 0);
    }



    // Suivis
    // Users que cet utilisateur suit
    public function suivis() {
        return $this->belongsToMany(User::class, 'suivis', 'suiveur_id', 'suivi_id');
    }

// Users qui suivent cet utilisateur
    public function suiveurs() {
        return $this->belongsToMany(User::class, 'suivis', 'suivi_id', 'suiveur_id');
    }


    // Avatar fallback
    public function getAvatarUrlAttribute() {
        return $this->avatar ?: env('APP_URL') . '/storage/images/no-profile-picture.png';
    }
}
