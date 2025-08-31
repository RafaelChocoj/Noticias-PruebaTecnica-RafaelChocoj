<?php

namespace App\Http\Controllers;

use App\Models\Noticia;
use App\Models\Categoria;

use Illuminate\Http\Request;

class NoticiaPublicController extends Controller
{
    //
    //public function index($id = null)
    public function index(Request $request, $id = null)
    {
        //
        /*if ($id) {
            $items = Noticia::where('categoria_id', $id)->cursorPaginate(1000);
        } else {
            $items = Noticia::cursorPaginate(1000);
        }
        return view('modules.noticia_public.index', compact('items'));*/

        $perPage = 5;

        if ($id) {
            $items = Noticia::where('categoria_id', $id)->orderBy('created_at', 'desc')->paginate($perPage);
            //$items = Noticia::where('categoria_id', $id)->orderBy('created_at', 'desc')->cursorPaginate($perPage);
        } else {
            $items = Noticia::orderBy('created_at', 'desc')->paginate($perPage);
            //$items = Noticia::orderBy('created_at', 'desc')->cursorPaginate($perPage);
        }

        if ($request->ajax()) {
            return view('modules.noticia_public.partials.cards', compact('items'))->render();
        }

        return view('modules.noticia_public.index', compact('items'));

        /*$perPage = 4;

        if ($id) {
            $items = Noticia::where('categoria_id', $id)->paginate($perPage);
        } else {
            $items = Noticia::paginate($perPage);
        }

        if ($request->ajax()) {
            return view('modules.noticia_public.partials.cards', compact('items'))->render();
        }

        return view('modules.noticia_public.index', compact('items'));*/


    }
    public function show($id, $tipo)
    {

        $categorias = Categoria::all();
        $item = Noticia::findOrFail($id);
        $item->increment('no_visitas');
        $item->save();

        if ($tipo=='C'){
            $recomen = Noticia::where('categoria_id', $item->categoria_id)
            ->orderBy('no_visitas', 'desc')
            ->take(3)
            ->get();
        } elseif ($tipo=='A') {
            $recomen = Noticia::where('user_id', $item->user_id)
            ->orderBy('no_visitas', 'desc')
            ->take(3)
            ->get();
        }

        return view('modules.noticia_public.show', compact('item','categorias', 'recomen', 'tipo'));
    }
}
