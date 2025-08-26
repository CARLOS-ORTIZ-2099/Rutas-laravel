# Rutas en laravel

Para la mayoría de las aplicaciones, se empieza por definir las rutas en el routes/web.php
Las rutas más básicas de Laravel aceptan una URI y un callback

```php
use Illuminate\Support\Facades\Route;

Route::get('/greeting', function () {
    return 'Hello World';
});
```

## Métodos de enrutador disponibles

```php
Route::get($uri, $callback);
Route::post($uri, $callback);
Route::put($uri, $callback);
Route::patch($uri, $callback);
Route::delete($uri, $callback);
Route::options($uri, $callback);
```

**una ruta puede responder a varios verbos http**

```php
Route::match(['get', 'post'], '/', function () {
    // ...
});

Route::any('/', function () {
    // ...
});
```

## Listado de rutas

-   ver todas las rutas

```bash
  php artisan route:list
```

-   ver una ruta que comienze con una palabra en especifico

```bash
  php artisan route:list --path=api
```

-   ver todas las rutas excepto las de vendor

```bash
  php artisan route:list --except-vendor
```

-   ver sólo las rutas de vendor

```bash
  php artisan route:list --only-vendor
```

## Parámetros de ruta y parametros opcionales

Recalcar que el orden de la definición de rutas es muy importante,
los siguientes 2 ejemplos ilustran bien que pasaria si invierto el
orden de esas 2 rutas

**_si dentro de las "{}" seguido del nombre del parametro hay un "?" se considera opcional_**

```php
Route::get('/profesores/materias/{materia?}', function ($materia = null) {
return "el profesor con la materia $materia";
});
```

**_todo aquello que valla dentro de "{}" se considerara un parametro_**

```php
Route::get('/profesores/{id}', function ($id) {
return "profesor con id $id";
});
```

## Restricciones de expresiones regulares

```php
  // para valores alfabeticos
  Route::get('/user/{name}', function (string $name) {
      // ...
  })->where('name', '[A-Za-z]+');

  // para valores númericos
  Route::get('/user/{id}', function (string $id) {
      // ...
  })->where('id', '[0-9]+');
  // para cuando tenemos más de 1 parametro
  Route::get('/user/{id}/{name}', function (string $id, string $name) {
      // ...
  })->where(['id' => '[0-9]+', 'name' => '[a-z]+']);
```

Así mismo laravel proporciona métodos de expresiones regulares de uso común como los siguientes

```php
  // encadenamiento de parametros númericos y alfabeticos
  Route::get('/user/{id}/{name}', function (string $id, string $name) {
      // ...
  })->whereNumber('id')->whereAlpha('name');

  // valores alfanumericos
  Route::get('/user/{name}', function (string $name) {
    // ...
  })->whereAlphaNumeric('name');
```

**_si la solicitud no coincide con ni un sólo parametro laravel devolvera 404 not found_**

## Restricciones globales

estas se definen en el método boot del proveedor de servicio y se aplicara de forma global para todas las rutas de la aplicación

```php
use Illuminate\Support\Facades\Route;

/**
 * Bootstrap any application services.
*/
public function boot(): void
{
    Route::pattern('id', '[0-9]+');
}
```

## Rutas con nombre

Los nombre de ruta permiten darle un identificador a nuestras rutas, ya  
que muchas veces vamos a querer hacer mencion a dichas rutas por la URI
pero estas eventualmente pueden cambiar, entonces lo ideal sería hacer mención a los nombres(identificadores) y no a la URI como tal.
En resumidas cuentas es mejor siempre hacer mención a una ruta por su nombre(identificador) y no por la URI ya que esta eventualmente puede cambiar

```php
  Route::get('/user/profile', function () {
      // ...
  })->name('profile');
```

**_Los nombres de rutas siempre deben ser únicos._**

## Generación de URL para rutas con nombre

Una vez que haya asignado un nombre a una ruta determinada, puede usar el nombre de la ruta al generar URL o redirecciones a través de las funciones auxiliares route y/o redirec de Laravel

```php
  // Generating URLs...
  $url = route('profile');

  // Generating Redirects...
  return redirect()->route('profile');

  return to_route('profile');
```

Si la ruta nombrada define parámetros, puede pasarlos como segundo argumento a la route función.

```php
  Route::get('/user/{id}/profile', function (string $id) {
      // ...
  })->name('profile');

  $url = route('profile', ['id' => 1]);
```
