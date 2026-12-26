<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('productos')->orderBy('nombre')->get();

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create', ['categoria' => new Categoria()]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas());

        $categoria = Categoria::create($datos);

        return redirect()->route('categorias.index')
            ->with('ok', "Categoría «{$categoria->nombre}» creada.");
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $datos = $request->validate($this->reglas($categoria));

        $categoria->update($datos);

        return redirect()->route('categorias.index')
            ->with('ok', "Categoría «{$categoria->nombre}» actualizada.");
    }

    public function destroy(Categoria $categoria)
    {
        $total = $categoria->productos()->count();

        if ($total > 0) {
            return redirect()->route('categorias.index')
                ->with('error', "No se puede borrar «{$categoria->nombre}»: tiene {$total} producto(s). Muévelos a otra categoría o bórralos antes.");
        }

        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('ok', "Categoría «{$categoria->nombre}» borrada.");
    }

    private function reglas(?Categoria $categoria = null): array
    {
        return [
            'nombre' => [
                'required', 'string', 'max:50',
                Rule::unique('categorias', 'nombre')->ignore($categoria?->id),
            ],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ];
    }
}
