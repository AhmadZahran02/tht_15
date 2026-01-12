<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'location',
        'image_path',
        'status'
    ];

    // RELASI KE USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // RELASI KE CATEGORY
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // RELASI KE COMMENTS
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

}
