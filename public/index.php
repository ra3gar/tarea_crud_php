<?php
/**
 * public/index.php — FRONT CONTROLLER (único punto de entrada)
 *
 * TODA petición HTTP del sitio pasa por aquí sin excepción.
 * El servidor web (Apache + mod_rewrite / .htaccess) redirige
 * cada URL hacia este archivo.
 *
 * Por qué una sola puerta de entrada:
 *   1. SEGURIDAD: solo la carpeta public/ es accesible desde el
 *      navegador. El código fuente (app/), la configuración (config/)
 *      y los secretos quedan fuera del alcance de cualquier URL.
 *   2. PUNTO CENTRAL: todo lo que ocurre en cada request pasa aquí:
 *      iniciar sesión, cargar helpers, verificar CSRF, despachar ruta.
 *      No hay nada escondido en un archivo paralelo.
 *
 * Flujo de ejecución (en orden):
 *   1. Iniciar la sesión PHP.
 *   2. Cargar las dependencias de Composer (Dompdf, PhpSpreadsheet...).
 *   3. Registrar el autoloader propio (encuentra clases por namespace).
 *   4. Cargar las funciones compartidas (url, e, db, vista, csrf...).
 *   5. Verificar el token CSRF en peticiones POST.
 *   6. Cargar las rutas del sistema.
 *   7. Despachar la solicitud al controlador correcto.
 */

// 1. La sesión debe iniciarse ANTES de cualquier salida al navegador.
//    Aquí viven los mensajes flash, el usuario logueado y el token CSRF.
session_start();

// 2. Autoloader de Composer — carga las librerías externas (Dompdf, PhpSpreadsheet, etc.)
//    El archivo vendor/autoload.php es generado automáticamente por Composer
//    cuando se ejecuta "composer install" dentro del contenedor Docker.
//    Si el archivo no existe el sistema funciona sin las librerías de exportación,
//    pero las rutas /exportar/* fallarán con un error de clase no encontrada.
$vendorAutoload = __DIR__ . '/../vendor/autoload.php';
if (is_file($vendorAutoload)) {
    require $vendorAutoload;
}

// 3. Autoloader propio del proyecto — mapea namespaces App\ a rutas de archivo.
//    Regla: "App\" corresponde a la carpeta app/, asi:
//      App\Controladores\ProductoController  ->  app/Controladores/ProductoController.php
//      App\Modelos\Producto                  ->  app/Modelos/Producto.php
//      App\Router                            ->  app/Router.php
//    Una vez registrado, PHP encuentra las clases solo, sin require manuales.
require __DIR__ . '/../app/autoload.php';

// 4. Funciones compartidas — disponibles en controladores, modelos y vistas:
//    url()            -> genera URLs relativas al front controller
//    asset()          -> genera rutas a archivos estáticos (css, js, img)
//    e()              -> htmlspecialchars() para evitar XSS en vistas
//    db()             -> devuelve la conexión PDO compartida
//    vista()          -> incluye una vista con sus datos
//    csrf_campo()     -> imprime el campo oculto con el token CSRF
//    verificar_csrf() -> valida el token; aborta si no coincide
//    proteger_sesion()-> redirige al login si no hay sesión activa
//    proteger_admin() -> redirige si el usuario no tiene rol de admin
require __DIR__ . '/../app/Funciones/funciones.php';

// 4b. Preguntas de seguridad como constante global — compartida entre
//     AuthController y UsuarioController sin duplicar la lista.
define('PREGUNTAS_SEGURIDAD', require __DIR__ . '/../config/preguntas.php');

// 5. PROTECCIÓN CSRF — verificada aquí para TODOS los POST del sitio.
//    Centralizar esta verificación es fundamental: si cada controlador
//    tuviera que acordarse de llamarla, bastaría olvidarse una vez
//    para dejar una brecha de seguridad. Aquí es imposible saltársela.
//    Los GET no se verifican porque no modifican datos.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
}

// 6. Instanciar el Router y cargar la tabla de rutas desde routes/web.php.
//    El Router guarda las 38 rutas del sistema y las consulta en el paso 7.
$router = new App\Router();
$registrarRutas = require __DIR__ . '/../routes/web.php';
$registrarRutas($router);

// 7. PATH_INFO contiene la parte de la URL después de index.php.
//    Ejemplos:
//      /productos/crear  ->  PATH_INFO = /productos/crear
//      /                 ->  PATH_INFO no existe, se usa '/'
//    trim() elimina barras dobles al inicio/final antes de despachar.
$ruta = $_SERVER['PATH_INFO'] ?? '/';
$ruta = '/' . trim($ruta, '/');

$router->despachar($_SERVER['REQUEST_METHOD'], $ruta);
