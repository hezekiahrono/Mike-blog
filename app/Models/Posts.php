<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Usamamuneerchaudhary\Commentify\Traits\Commentable;

class Posts extends Model
{
    use HasFactory;
    use Commentable;
    protected $table = 'posts';
    protected $fillable = [
        'name',
        'description',
        'image',
        'link'
    ];

    // public function comment(){
    //     return $this->belongsToMany(Comments::class);
    // }
}
