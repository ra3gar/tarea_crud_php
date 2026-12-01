<?php
// =====================================================================
//  app/autoload.php — El "bibliotecario" del proyecto.
//
//  Ubicacion en la arquitectura MVC:
//    app/autoload.php  <- se carga una sola vez desde public/index.php
//
//  Que problema resuelve: cuando el codigo menciona una clase
//  (por ejemplo App\Controladores\ProductoController), PHP necesita saber
//  en que archivo esta definida. Sin este archivo habria que escribir
//  un "require" por cada clase en cada archivo que la use.
//
//  Como lo resuelve: con una regla unica de correspondencia:
//    El prefijo "App\" corresponde a la carpeta app/, asi:
//
//    App\Controladores\ProductoController  ->  app/Controladores/ProductoController.php
//    App\Modelos\Producto                  ->  app/Modelos/Producto.php
//    App\Servicios\PdfExporter             ->  app/Servicios/PdfExporter.php
//    App\Router                            ->  app/Router.php
//
//  La regla es simple: quitar "App\", reemplazar "\" por "/" y agregar ".php".
//
//  Por que no Composer: para una regla de una linea no hace falta una
//  herramienta externa. Asi el proyecto no tiene dependencias y el
//  mecanismo completo es visible en este unico archivo.
//
//  Quien lo usa: public/index.php lo carga al arrancar. Despues trabaja
//  solo, sin que nadie mas lo llame explicitamente.
// =====================================================================

/**
 * Registra la funcion de autocarga de clases con PHP.
 *
 * spl_autoload_register() le entrega esta funcion anonima al motor de PHP.
 * PHP la invoca automaticamente cada vez que encuentra una clase que todavia
 * no esta en memoria, pasandole el nombre completo de la clase como argumento.
 *
 * Ejemplo paso a paso con App\Controladores\ProductoController:
 *   1. Verificar que empieza con "App\"         -> si, continuamos
 *   2. Quitar el prefijo "App\"                 -> "Controladores\ProductoController"
 *   3. Reemplazar \ por /                       -> "Controladores/ProductoController"
 *   4. Construir la ruta completa al archivo    -> app/Controladores/ProductoController.php
 *   5. Si el archivo existe, cargarlo con require
 *
 * @param string $clase Nombre completo de la clase con namespace
 *                      (ej. "App\Controladores\ProductoController").
 * @return void
 */
spl_autoload_register(function (string $clase): void {
    // Prefijo comun a todas las clases de este proyecto
    $prefijo = 'App\\';

    // Si el nombre no empieza con App\, la clase pertenece a PHP o a una
    // extension (como PDO) y no debemos intervenir
    if (!str_starts_with($clase, $prefijo)) {
        return;
    }

    // Quitar el prefijo "App\" para quedarnos solo con la ruta relativa
    // Ej: "App\Controladores\ProductoController" -> "Controladores\ProductoController"
    $relativo = substr($clase, strlen($prefijo));

    // La raiz de la aplicacion es app/, que es el mismo directorio donde
    // vive este archivo (app/autoload.php -> __DIR__ apunta a app/)
    $raizApp = __DIR__;

    // Convertir separadores de namespace (\) a separadores de ruta (/)
    // y agregar la extension .php
    $ruta = $raizApp . '/' . str_replace('\\', '/', $relativo) . '.php';

    // Cargar el archivo solo si existe (evita errores fatales por typos)
    if (is_file($ruta)) {
        require $ruta;
    }
});
