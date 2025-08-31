<?php

namespace App\Http\Controllers;

use App\Models\Noticia;
use App\Models\Categoria;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NoticiaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $items = Noticia::where('user_id', auth()->id())->orderBy('created_at', 'desc')->paginate(5);
        return view('modules.noticia.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categorias = Categoria::all();
        return view('modules.noticia.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $this->validate($request, Noticia::$rules, Noticia::$messages);

        try {
            $rutaImagen = null;
            if($request->hasFile('foto')){
                $rutaImagen = $request->file('foto')->store('uploads','public');
            }

            Noticia::create([
                'titulo'=> $request->titulo,
                'contenido'=> $request->contenido,
                'user_id'=> Auth::user()->id,
                'categoria_id'=> $request->categoria_id,
                'foto'=> $rutaImagen,
                'no_visitas'=> 0,
            ]);
            return to_route('noticias')->with('success', "Noticia agregada");
        } catch (Exception $e) {
            return to_route('noticias')->with('error', "No se pudo guardar, error en base");
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Noticia $noticia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $categorias = Categoria::all();
        $item = Noticia::where('id', $id)
        ->where('user_id', auth()->id())->firstOrFail();
        return view('modules.noticia.edit', compact('item','categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->validate($request, Noticia::$rules, Noticia::$messages);

        try {

            $rutaImagen = null;
            if($request->hasFile('foto')){
                $item = Noticia::findOrFail($id);

                if($item->foto && Storage::disk('public')->exists($item->foto)){
                    Storage::disk('public')->delete($item->foto);
                }
                $rutaImagen = $request->file('foto')->store('uploads','public');
            }

            $data = [
                'titulo'=> $request->titulo,
                'contenido'=> $request->contenido,
                'user_id'=> Auth::user()->id,
                'categoria_id'=> $request->categoria_id,
            ];
            if ($rutaImagen){
                $data['foto'] = $rutaImagen;
            }

            $item = Noticia::findOrFail($id);
            Noticia::where('id',$id)->update($data);
            return redirect()->back()->with('success', "Categoria agregada")->with('item', $item);
        } catch (Exception $e) {
            return redirect()->back()->with('error', "No se pudo guardar, error en base");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        try {
            $item= Noticia::findOrFail($id);

            if($item->foto && Storage::disk('public')->exists($item->foto)){
                $delete = Storage::disk('public')->delete($item->foto);
            } else {
                $delete = true;
            }

            if($delete){
                $item->delete();
                return to_route('noticias')->with('success', "Noticia eliminada");
            }
        } catch (Exception $e) {
            return to_route('noticias')->with('error', "No se pudo eliminar, error en base");
        }
    }
}
