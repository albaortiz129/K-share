<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Utilidades\FavoritosAnuncios;
use Illuminate\Http\Request;

// Este controlador prepara los datos que necesita la pagina de inicio.
// La vista home.index se encarga de pintar el HTML, pero el controlador
// decide que informacion llega a esa vista.
class ControladorInicio extends Controller
{
    public function index(Request $request)
    {
        // Busca los ultimos anuncios que aun no estan vendidos.
        // with(['photocard', 'user']) carga tambien la carta y el usuario
        // relacionados con cada anuncio, para poder usarlos en la vista.
        $latestListings = FavoritosAnuncios::annotate(Listing::with(['photocard', 'user']), $request->user()?->id)
            ->where('is_sold', false)
            ->latest()
            ->take(5)
            ->get();

        // Envia la variable $latestListings a resources/views/inicio/principal.blade.php.
        return view('inicio.principal', compact('latestListings'));
    }
}
