<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\UserController;




/* definición básica de rutas */

// estas deben recibir una URI y un callback
Route::get('/', function () {
  return view('welcome');
});


Route::get('/saludo', function () {
  return "hola mundo de laravel";
});



/* rutas con parametros y parametros opcionales*/

Route::get('/profesores/salon', function () {
  return "los salones de todos los profesores";
});


/* Recalcar que el orden de la definición de rutas es muy importante,
  los siguientes 2 ejemplos ilustran bien que pasaria si invierto el 
  orden de esas 2 rutas

*/

// si dentro de las "{}" seguido del nombre del parametro hay un "?" se considera opcional
Route::get('/profesores/materias/{materia?}', function ($materia = null) {
  return "el profesor con la materia  $materia";
});


// todo aquello que valla dentro de "{}" se considerara un parametro
Route::get('/profesores/{id}', function ($id) {
  return "profesor con id $id";
});



/* restricciones de expresiones regulares */

// expresiones regulares creadas por el usuario
Route::get('/cursos/{categoria}/{id}', function ($categoria, $id) {
  return "este es el curso con id $id y de la categoria $categoria";
})->where(['id' => '[0-9]+', 'categoria' => '[a-z]+']);

// expresiones regulares proporcionadas por laravel
Route::get('/colegio/{nombre}', function ($nombre = null) {
  return "este es el colegio  $nombre";
})->whereAlpha('nombre');



/* restricciones de expresiones regulares globales */
// estas se definen en el método boot del  proveedor de servicio

Route::get('/users/{userId}', function ($userId) {
  return "usuario con id $userId";
});


Route::get('/comments/{userId}', function ($userId) {
  return "comentario del usuario con id $userId";
});


/* Listas de rutas */

// php artisan r:l => esto nos permite ver todas las rutas disponibles
// php artisan r:l --except-vendor => esto nos permite ver todas las rutas creados por nosotros
// php artisan r:l --only-vendor => esto nos permite ver todas las rutas creados por vendor


/* nombrar rutas  */
/* Los nombre de ruta permiten darle un identificador a nuestras rutas, ya  
   que muchas veces vamos a querer hacer mencion a dichas rutas por la URI
   pero estas eventualmente pueden cambiar, entonces lo ideal sería hacer mención a los nombres(identificadores) y no a la URI como tal.
   En resumidas cuentas es mejor siempre hacer mención a una ruta por su nombre(identificador) y no por la URI ya que esta eventualmente puede cambiar
*/
Route::get('/biblioteca', function () {
  // esto hace redirecciones a la ruta cuyo nombre coincida con el parametro que reciba la funcion route
  // return redirect()->route('libros');

  // esto muestra la URI de la ruta cuyo nombre coincida con el parametro que reciba la funcion route
  return route('libros');

  // si la ruta a la cual vamos a hacer mencion mediante su nombre recibe parametros,  lo pasamos como segundo parametro de la funcion route
  // return route('libros', 80);
  // en caso recibiera más de 1
  // return route('libros', ['id' => 80, 'user' => 80]);
});

// en resumen cuando querramos hacer referencía a una ruta debemos hacerlo siempre
// por el nombre, no por la URI
Route::get('/libros/nuevos/', function () {
  return "todos los libros";
})->name('libros');


/* Rutas necesarias para hacer un crud */

Route::get('/alumnos', function () {
  return "obteniendo todos los alumnos";
});

Route::get('/alumnos/{id}', function () {
  return "obteniendo un alumno en especifico";
});

Route::post('/alumno/crear', function () {
  return "creando alumno";
});


Route::delete('/alumno/eliminar/{id}', function () {
  return "eliminando data";
});


Route::put('/alumno/editar/{id}', function () {
  return "editando alumno";
});
