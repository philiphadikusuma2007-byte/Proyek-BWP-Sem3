<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

// Extends Authenticatable supaya bisa dipakai Auth::attempt()
class User extends Authenticatable
{
    protected $table = "users";
    protected $primaryKey = "id";

    protected $fillable = ["name", "email", "password", "role"];
    protected $hidden = ["password", "remember_token"];

    // Satu user (kasir) mencatat banyak sewa
    public function sewa()
    {
        return $this->hasMany(Sewa::class, "user_id", "id");
    }
}
