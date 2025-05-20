<?php

namespace App\Http\Controllers;

use App\Models\Pelicula;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class Catalogo extends Controller
{
    public function catalogo(){
        $titulo = 'Peliculas disponibles';
        $items = Pelicula::all();

        return view('modules.peliculas.catalogo', compact('items', 'titulo'));
    }

    public function agregar(){
        $titulo = "Agregar pelicula";
        return view('modules.peliculas.agregar', compact('titulo'));
    }

    public function store(Request $request) {
        // Definimos las reglas de validación
        $rules = [
            'titulo' => 'required|min:2|max:100',
            'descripcion' => 'required|min:10',
            'genero' => 'required|min:3|max:50',
            'director' => 'required|min:3|max:100',
            'fecha_estreno' => 'required|date',
        ];
        
        // Definimos los mensajes personalizados para cada regla
        $messages = [
            'titulo.required' => 'El título de la película es obligatorio',
            'titulo.min' => 'El título debe tener al menos 2 caracteres',
            'titulo.max' => 'El título no puede exceder los 100 caracteres',
            'descripcion.required' => 'La descripción es obligatoria',
            'descripcion.min' => 'La descripción debe tener al menos 10 caracteres',
            'genero.required' => 'El género es obligatorio',
            'genero.min' => 'El género debe tener al menos 3 caracteres',
            'genero.max' => 'El género no puede exceder los 50 caracteres',
            'director.required' => 'El nombre del director es obligatorio',
            'director.min' => 'El nombre del director debe tener al menos 3 caracteres',
            'director.max' => 'El nombre del director no puede exceder los 100 caracteres',
            'fecha_estreno.required' => 'La fecha de estreno es obligatoria',
            'fecha_estreno.date' => 'La fecha de estreno debe ser una fecha válida',
        ];
        
        // Validamos la solicitud
        $validator = Validator::make($request->all(), $rules, $messages);
        
        // Si la validación falla, redirigimos de vuelta con los errores
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $titulo = $request->titulo;

            // Verificamos si el título ya existe en la base de datos
            $exists = Pelicula::where('titulo', $titulo)->exists();

            if ($exists) {
                // Si existe, mostramos un mensaje de error
                return redirect()->back()
                    ->with("error", "El título $titulo ya existe en la lista")
                    ->withInput();
            }

            // Si no existe, creamos el nuevo registro
            Pelicula::create([
                'titulo' => $titulo,
                'descripcion' => $request->descripcion,
                'genero' => $request->genero,
                'director' => $request->director,
                'fecha_estreno' => $request->fecha_estreno,
            ]);

            // Redirigimos al usuario con un mensaje de éxito
            return redirect()->route('catalogo')->with("success", "Película agregada con éxito");
        } catch (Exception $e) {
            return redirect()->back()
                ->with("error", "La película no pudo ser guardada")
                ->withInput();
        }
    }

    public function editar(string $id){
        $item = Pelicula::find($id);
        $titulo = "Editar pelicula";
        return view('modules.peliculas.editar', compact('item', 'titulo'));
    }
    
    //Actualiza los datos
    public function update(Request $request, string $id){
        // Definimos las reglas de validación
        $rules = [
            'titulo' => 'required|min:2|max:100',
            'descripcion' => 'required|min:10',
            'genero' => 'required|min:3|max:50',
            'director' => 'required|min:3|max:100',
            'fecha_estreno' => 'required|date',
        ];
        
        // Definimos los mensajes personalizados para cada regla
        $messages = [
            'titulo.required' => 'El título de la película es obligatorio',
            'titulo.min' => 'El título debe tener al menos 2 caracteres',
            'titulo.max' => 'El título no puede exceder los 100 caracteres',
            'descripcion.required' => 'La descripción es obligatoria',
            'descripcion.min' => 'La descripción debe tener al menos 10 caracteres',
            'genero.required' => 'El género es obligatorio',
            'genero.min' => 'El género debe tener al menos 3 caracteres',
            'genero.max' => 'El género no puede exceder los 50 caracteres',
            'director.required' => 'El nombre del director es obligatorio',
            'director.min' => 'El nombre del director debe tener al menos 3 caracteres',
            'director.max' => 'El nombre del director no puede exceder los 100 caracteres',
            'fecha_estreno.required' => 'La fecha de estreno es obligatoria',
            'fecha_estreno.date' => 'La fecha de estreno debe ser una fecha válida',
        ];
        
        // Validamos la solicitud
        $validator = Validator::make($request->all(), $rules, $messages);
        
        // Si la validación falla, redirigimos de vuelta con los errores
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            // Verificamos si existe otro registro con el mismo título que no sea el actual
            $exists = Pelicula::where('titulo', $request->titulo)
                ->where('id', '!=', $id)
                ->exists();

            if ($exists) {
                return redirect()->back()
                    ->with("error", "El título {$request->titulo} ya existe en otra película")
                    ->withInput();
            }
            
            $item = Pelicula::find($id);
            $item->titulo = $request->titulo;
            $item->descripcion = $request->descripcion;
            $item->genero = $request->genero;
            $item->director = $request->director;
            $item->fecha_estreno = $request->fecha_estreno;
            $item->save();
            return redirect()->route('catalogo')->with("success", "Pelicula actualizada exitosamente");
        } catch (Exception $e) {
             return redirect()->route('catalogo')->with("error", "Fallo al actualizar pelicula");
        } 
    }

    public function eliminar(string $id){
        $titulo = "Eliminar una pelicula";
        $item = Pelicula::find($id);
        return view('modules.peliculas.eliminar', compact('titulo', 'item'));
    }
    //elimina datos 
    public function destroy(string $id){
        try {
            $item = Pelicula::find($id);
            $item->delete();
            return redirect()->route('catalogo')->with("success", "Pelicula eliminada ");
        } catch(Exception $e) {
            return redirect()->route('catalogo')->with("error", "Error al eliminar la pelicula");
        }
    }
}