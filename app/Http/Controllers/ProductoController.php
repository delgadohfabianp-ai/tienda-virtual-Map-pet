<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    /**
     * Mostrar el catálogo de productos.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Obtener todos los productos de la base de datos
        $productos = Producto::all();

        // Retornar la vista 'catalogo' pasando los productos
        return view('catalogo', compact('productos'));
    }
}

