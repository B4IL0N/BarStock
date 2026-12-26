<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->input('q');
        $categoriaId = $request->input('categoria');

        // with('categoria') carga las categorías en una sola consulta (evita el problema N+1).
        $productos = Producto::with('categoria')
            ->when($busqueda, fn ($consulta) => $consulta->where('nombre', 'like', "%{$busqueda}%"))
            ->when($categoriaId, fn ($consulta) => $consulta->where('categoria_id', $categoriaId))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.index', compact('productos', 'categorias', 'busqueda', 'categoriaId'));
    }

    public function create()
    {
        return view('productos.create', [
            'producto' => new Producto(),
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas());

        $producto = Producto::create($datos);

        return redirect()->route('productos.index')
            ->with('ok', "Producto «{$producto->nombre}» creado.");
    }

    public function edit(Producto $producto)
    {
        return view('productos.edit', [
            'producto' => $producto,
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Producto $producto)
    {
        $datos = $request->validate($this->reglas());

        $producto->update($datos);

        return redirect()->route('productos.index')
            ->with('ok', "Producto «{$producto->nombre}» actualizado.");
    }

    public function destroy(Producto $producto)
    {
        $total = $producto->cocteles()->count();

        if ($total > 0) {
            return redirect()->route('productos.index')
                ->with('error', "No se puede borrar «{$producto->nombre}»: se usa en {$total} cóctel(es). Quítalo de sus recetas antes.");
        }

        $producto->delete();

        return redirect()->route('productos.index')
            ->with('ok', "Producto «{$producto->nombre}» borrado.");
    }

    private function reglas(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'precio' => ['required', 'numeric', 'min:0', 'max:9999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
        ];
    }
}
