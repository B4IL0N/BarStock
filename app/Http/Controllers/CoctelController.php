<?php

namespace App\Http\Controllers;

use App\Models\Coctel;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CoctelController extends Controller
{
    public function index()
    {
        $cocteles = Coctel::with('productos')->orderBy('nombre')->get();

        return view('cocteles.index', compact('cocteles'));
    }

    public function create()
    {
        return view('cocteles.create', [
            'coctel' => new Coctel(),
            'productosPorCategoria' => $this->productosPorCategoria(),
            'cantidades' => [],
        ]);
    }

    public function store(Request $request)
    {
        [$datos, $receta] = $this->validar($request);

        $coctel = DB::transaction(function () use ($datos, $receta) {
            $coctel = Coctel::create($datos);
            $coctel->productos()->sync($receta);

            return $coctel;
        });

        return redirect()->route('cocteles.index')
            ->with('ok', "Cóctel «{$coctel->nombre}» creado.");
    }

    public function edit(Coctel $coctel)
    {
        return view('cocteles.edit', [
            'coctel' => $coctel,
            'productosPorCategoria' => $this->productosPorCategoria(),
            'cantidades' => $coctel->productos->pluck('pivot.cantidad_ml', 'id')->all(),
        ]);
    }

    public function update(Request $request, Coctel $coctel)
    {
        [$datos, $receta] = $this->validar($request, $coctel);

        DB::transaction(function () use ($coctel, $datos, $receta) {
            $coctel->update($datos);
            $coctel->productos()->sync($receta);
        });

        return redirect()->route('cocteles.index')
            ->with('ok', "Cóctel «{$coctel->nombre}» actualizado.");
    }

    public function destroy(Coctel $coctel)
    {
        // La receta (filas de coctel_producto) se borra sola: ON DELETE CASCADE.
        $coctel->delete();

        return redirect()->route('cocteles.index')
            ->with('ok', "Cóctel «{$coctel->nombre}» borrado.");
    }

    /**
     * Valida el formulario y devuelve los datos del cóctel y su receta
     * en el formato que espera sync(): [producto_id => ['cantidad_ml' => ml]].
     */
    private function validar(Request $request, ?Coctel $coctel = null): array
    {
        $datos = $request->validate([
            'nombre' => [
                'required', 'string', 'max:100',
                Rule::unique('cocteles', 'nombre')->ignore($coctel?->id),
            ],
            'precio' => ['required', 'numeric', 'min:0', 'max:999.99'],
            'ingredientes' => ['nullable', 'array'],
            'ingredientes.*' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        $cantidades = array_filter($datos['ingredientes'] ?? [], fn ($ml) => $ml !== null);
        $idsValidos = Producto::whereIn('id', array_keys($cantidades))->pluck('id')->all();

        $receta = [];
        foreach ($idsValidos as $id) {
            $receta[$id] = ['cantidad_ml' => (int) $cantidades[$id]];
        }

        if ($receta === []) {
            throw ValidationException::withMessages([
                'ingredientes' => 'El cóctel necesita al menos un ingrediente con su cantidad en ml.',
            ]);
        }

        unset($datos['ingredientes']);

        return [$datos, $receta];
    }

    private function productosPorCategoria()
    {
        return Producto::with('categoria')
            ->orderBy('nombre')
            ->get()
            ->groupBy(fn ($producto) => $producto->categoria->nombre)
            ->sortKeys();
    }
}
