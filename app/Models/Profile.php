<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    // Tambahkan $fillable ini agar data bisa disimpan melalui admin panel nanti
    protected $fillable = [
        'name',
        'about_me',
        'hobbies',
        'skills',
        'contact_email',
        'photo',
    ];
}