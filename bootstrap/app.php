<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
        $middleware->validateCsrfTokens(except: ['webhooks/whatsapp', 'webhooks/payment']);

        // Appliqué à tout le groupe web plutôt qu'à chaque route : le middleware ne
        // fait rien pour une route absente de Reglage::PAGES_MASQUABLES, et ajouter
        // une page masquable plus tard ne demandera aucune plomberie de routage.
        // FusionnerIndicatifs : chaque champ téléphone arrive en deux morceaux
        // (indicatif + numéro) et doit être recomposé avant toute validation.
        $middleware->web(append: [
            \App\Http\Middleware\PageVisible::class,
            \App\Http\Middleware\FusionnerIndicatifs::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
