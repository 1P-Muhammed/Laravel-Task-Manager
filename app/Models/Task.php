<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;
    // protected $table = 'my_tasks';
    // protected $primarykey = 'task_id';
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'priority',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_task');
    }

    public function favoriteByUser()
    {
        return $this->belongsToMany(User::class, 'favorites', 'user_id', 'task_id');
    }
}
