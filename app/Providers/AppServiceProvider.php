<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap any application services.
   */
  public function boot(): void
  {
    // esto declara una restricción de expresión regular para toda la aplicación, siempre que el parametro pasado se llame userId, este indica que sólo se aceptara valores numericos para dicho parametro
    Route::pattern('userId',  '[0-9]+');
  }
}
