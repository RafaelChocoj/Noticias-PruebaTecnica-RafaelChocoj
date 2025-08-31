<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    //
    protected $fillable = ['nombre'];

    public static $rules = [
        'nombre'=>'required|max:30|unique:categorias',
    ];
    public static $messages = [
        'required'=>'El :attribute es requierido',
        'unique'=>'El :attribute ya esta en uso',
        'max'=>'El :attribute no debe tener mas de :max caracteres',
    ];
}
