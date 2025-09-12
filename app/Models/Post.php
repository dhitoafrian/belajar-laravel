<?php
// app/Models/Post.php - UPDATE MODEL EXISTING

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'image',
        'is_published',
        'user_id'  // ← TAMBAH INI untuk API
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    // ← TAMBAH RELASI INI untuk API
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
