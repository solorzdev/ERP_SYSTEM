<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Controller CategoriaController
 * 
 * Gestiona las operaciones CRUD para categorías de productos.
 * Incluye validaciones, autorización y manejo de errores.
 */
class CategoriaController extends Controller
{
    /**
     * Mostrar listado de categorías
     */
    public function index(Request $request)
    {
        $query = Categoria::query()->withCount('productos');

        // Búsqueda
        if ($request->filled('buscar')) {
            $query->buscar($request->buscar);
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('activo', $request->estado === 'activo');
        }

        // Ordenamiento
        $ordenarPor = $request->get('ordenar_por', 'nombre');
        $ordenarDir = $request->get('ordenar_dir', 'asc');
        $query->orderBy($ordenarPor, $ordenarDir);

        $categorias = $query->paginate(15)->withQueryString();

        return view('inventarios.categorias.index', compact('categorias'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('inventarios.categorias.create');
    }

    /**
     * Almacenar nueva categoría
     */
    public function store(Request $request)
    {
        // Validación
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:categorias,nombre',
            'codigo' => 'required|string|max:20|unique:categorias,codigo',
            'descripcion' => 'nullable|string|max:500',
            'activo' => 'boolean',
        ], [
            'nombre.required' => 'El nombre de la categoría es obligatorio.',
            'nombre.unique' => 'Ya existe una categoría con este nombre.',
            'codigo.required' => 'El código de la categoría es obligatorio.',
            'codigo.unique' => 'Ya existe una categoría con este código.',
        ]);

        try {
            // Crear categoría
            Categoria::create($validated);

            return redirect()
                ->route('categorias.index')
                ->with('success', 'Categoría creada exitosamente.');
                
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Error al crear la categoría: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar una categoría específica
     */
    public function show(Categoria $categoria)
    {
        $categoria->load(['productos' => function($query) {
            $query->withCount('movimientos')->latest();
        }]);

        return view('inventarios.categorias.show', compact('categoria'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(Categoria $categoria)
    {
        return view('inventarios.categorias.edit', compact('categoria'));
    }

    /**
     * Actualizar categoría
     */
    public function update(Request $request, Categoria $categoria)
    {
        // Validación
        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')->ignore($categoria->id),
            ],
            'codigo' => [
                'required',
                'string',
                'max:20',
                Rule::unique('categorias', 'codigo')->ignore($categoria->id),
            ],
            'descripcion' => 'nullable|string|max:500',
            'activo' => 'boolean',
        ], [
            'nombre.required' => 'El nombre de la categoría es obligatorio.',
            'nombre.unique' => 'Ya existe una categoría con este nombre.',
            'codigo.required' => 'El código de la categoría es obligatorio.',
            'codigo.unique' => 'Ya existe una categoría con este código.',
        ]);

        try {
            // Actualizar categoría
            $categoria->update($validated);

            return redirect()
                ->route('categorias.index')
                ->with('success', 'Categoría actualizada exitosamente.');
                
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Error al actualizar la categoría: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar categoría (soft delete)
     */
    public function destroy(Categoria $categoria)
    {
        try {
            // Verificar si tiene productos asociados
            if ($categoria->productos()->count() > 0) {
                return back()->with('error', 'No se puede eliminar la categoría porque tiene productos asociados.');
            }

            $categoria->delete();

            return redirect()
                ->route('categorias.index')
                ->with('success', 'Categoría eliminada exitosamente.');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar la categoría: ' . $e->getMessage());
        }
    }
}