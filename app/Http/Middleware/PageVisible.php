<?php

namespace App\Http\Middleware;

use App\Models\Reglage;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Rend une page masquée réellement inaccessible, et pas seulement absente du menu :
 * sans ça, l'adresse resterait ouverte à quiconque la connaît ou l'a en favori.
 */
class PageVisible
{
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route()?->getName();

        // On compare sur le premier segment du nom de route : les pages de détail
        // (souvenirs.show, blog.article…) disparaissent avec leur page d'index.
        $base = $route ? explode('.', $route)[0] : null;

        abort_if($base && ! Reglage::pageVisible($base), 404);

        return $next($request);
    }
}
