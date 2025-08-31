<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Noticia extends Model
{
    protected $fillable = ['user_id','categoria_id','titulo','contenido','foto','no_visitas'];

    public static $rules = [
        'titulo'=>'required|max:30',
        'categoria_id'=>'required',
        'contenido'=>'required',
        'foto'=>'required',
    ];
    public static $messages = [
        'required'=>'El :attribute es requierido',
        'unique'=>'El :attribute ya esta en uso',
        'max'=>'El :attribute no debe tener mas de :max caracteres',
    ];

    public function categoria(){
        return $this->hasOne('App\Models\Categoria', 'id','categoria_id');
    }
    public function usuario(){
        return $this->hasOne('App\Models\User', 'id','user_id');
    }

}
