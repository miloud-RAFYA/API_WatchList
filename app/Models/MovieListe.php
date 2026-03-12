<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
class MovieListe extends Model
{
    /** @use HasFactory<\Database\Factories\MovieListeFactory> */
    use HasFactory,HasApiTokens;

    protected $fillable =[
        'name',
        'description',
        'user_id',
    ];
    public function movies(){
        return $this->belongsToMany(Movie::class,'liste_movie');
    }
    public function user(){
        return $this->bleongsTo(User::class);
    }
}
