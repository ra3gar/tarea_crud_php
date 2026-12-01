<?php
// =====================================================================
//  config/preguntas.php — Lista unica de preguntas de seguridad.
//
//  Por que existe este archivo:
//    La lista de preguntas se necesita en dos lugares del sistema:
//      - AuthController: al registrarse y al recuperar la contrasena
//      - UsuarioController: al crear un usuario desde el panel de admin
//    Mantenerla en dos sitios distintos es un error esperando pasar:
//    si alguien cambia una pregunta en un controlador y olvida cambiarla
//    en el otro, la recuperacion de contrasena dejaria de funcionar.
//    Este archivo es la fuente unica de verdad.
//
//  Como se usa:
//    Este archivo es cargado una vez desde public/index.php:
//      define('PREGUNTAS_SEGURIDAD', require '.../config/preguntas.php');
//    Despues, cualquier parte del sistema puede usar la constante global
//    PREGUNTAS_SEGURIDAD sin volver a leer este archivo.
//
//  Restriccion: no cambiar el TEXTO de las preguntas existentes.
//    Las respuestas ya guardadas en la base de datos estan asociadas
//    al texto exacto de cada pregunta. Si se cambia el texto, los
//    usuarios que ya tienen cuenta no podran recuperar su contrasena.
// =====================================================================

return [
    'Cual es el nombre de tu primera mascota?',
    'En que ciudad naciste?',
    'Cual es el nombre de tu primera escuela?',
    'Cual es el segundo nombre de tu mama?',
];
