<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $guarded = [];

    public function editeur() {
        return $this->belongsTo(User::class, "user_id");
    }

    public function avis() {
        return $this->hasMany(Avis::class);
    }

    public function likes()
    {
        return $this->belongsToMany(User::class, 'likes')
            ->withPivot('nature');
    }



    public function accessibilite() {
        return $this->belongsTo(Accessibilite::class);
    }
    

    public function conclusion() {
        return $this->belongsTo(Conclusion::class);
    }

    public function rythme()
    {
        return $this->belongsTo(Rythme::class, 'rythme_id');
    }


    public function usersLikes()
    {
        return $this->belongsToMany(User::class, 'likes')->withPivot('nature');
    }

// Retourne le nombre de likes
    public function likesCount()
    {
        return $this->usersLikes->where('pivot.nature', 'like')->count();
    }

// Retourne le nombre de dislikes
    public function dislikesCount()
    {
        return $this->usersLikes->where('pivot.nature', 'dislike')->count();
    }
    public function ambiance() {
        return $this->belongsTo(Ambiance::class); // si tu as un modèle Ambiance
    }


    public function likedByUsers()
    {
        return $this->belongsToMany(User::class, 'likes')
            ->withPivot('nature');
    }



}
