<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
class Movie extends Model
{
    /** @use HasFactory<\Database\Factories\MovieFactory> */
    use HasFactory,HasApiTokens;
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'release_year',
        'runtime',
        'is_watched',
    ];

    public function lests(){
        return $this->belongsToMany(MovieListe::class,'liste_movie');
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
