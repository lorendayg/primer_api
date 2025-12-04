<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index(){
        $libros = Libro::all();
        return response()->json($libros,200);//ok se proceso
    }

    public function store(Request $request){
        $libro = Libro::create($request->all());
         return response()->json($libro,201); //creaste algo
    }

    public function show($id){
        $libro = Libro::findOrFail($id);//busca el id y si no existe retorna 404 no existe
        if(!$libro){
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }
         return response()->json($libro,200);
    }

    public function update(Request $request, $id){
        $libro = Libro::findOrFail($id);//busca el id y si no existe retorna 404 no existe
        if(!$libro){
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }
        $libro->update($request->all());
         return response()->json($libro,200);
    }

    public function destroy($id){
        $libro = Libro::findOrFail($id);//busca el id y si no existe retorna 404 no existe
        if(!$libro){
            return response()->json(['message'=> 'Libro no encontrado'], 404);
        }
        $libro->delete();
        return response()->json(['message'=> 'Libro elimindao'],200);
    }

}
