<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Role extends Model
{
    use HasFactory;

    protected $fillable = ['nombre'];

    public $timestamps = false; // tabla sencilla sin timestamps

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
