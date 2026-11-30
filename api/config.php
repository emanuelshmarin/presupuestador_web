<?php
function entorno($nombre, $porDefecto = "") {
    $valor = getenv($nombre);
    return $valor !== false ? $valor : $porDefecto;
}

define("DB_HOST", entorno("DB_HOST", "localhost"));
define("DB_PORT", entorno("DB_PORT", "3306"));
define("DB_NAME", entorno("DB_DATABASE", "presupuestador"));
define("DB_USER", entorno("DB_USERNAME", "root"));
define("DB_PASS", entorno("DB_PASSWORD", ""));