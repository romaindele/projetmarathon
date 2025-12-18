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
    public function likes()
    {
        return $this->belongsToMany(User::class, 'likes')
            ->withPivot('nature');

    }

    public function likesCount()
    {
        return $this->likes()->wherePivot('nature', 1)->count();
    }

    public function dislikesCount()
    {
        return $this->likes()->wherePivot('nature', 0)->count();
    }





    public function likedByUsers()
    {
        return $this->belongsToMany(User::class, 'likes')
            ->withPivot('nature');
    }



}
