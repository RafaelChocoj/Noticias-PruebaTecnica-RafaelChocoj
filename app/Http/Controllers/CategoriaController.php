<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;
use Exception;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Categoria::paginate(10);
        return view('modules.categoria.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('modules.categoria.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $this->validate($request, Categoria::$rules, Categoria::$messages);

        try {
            Categoria::create([
                'nombre'=> $request->nombre,
            ]);
            return to_route('categorias')->with('success', "Categoria agregada");
        } catch (Exception $e) {
            return to_route('categorias')->with('error', "No se pudo guardar, error en base");
        }
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $item= Categoria::findOrFail($id);
        return view('modules.categoria.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->validate($request, Categoria::$rules, Categoria::$messages);

        try {
            Categoria::where('id',$id)->update([
                'nombre'=> $request->nombre,
            ]);
            $item= Categoria::findOrFail($id);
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
        try {
            $item= Categoria::find($id);
            $item->delete();
            return to_route('categorias')->with('success', "Categoria eliminada");
        } catch (Exception $e) {
            return to_route('categorias')->with('error', "No se pudo eliminar, error en base");
        }
    }
}
