<?php
require __DIR__ . '/config.php';

$method = $_SERVER['REQUEST_METHOD'];
$path   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Si usas php -S, normaliza la ruta base
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
if ($base && str_starts_with($path, $base)) {
  $path = substr($path, strlen($base));
}
$path = '/' . ltrim($path, '/');

// ------------------------------
//  Enrutamiento principal
// ------------------------------
switch (true) {
  // 1. Listar stock (GET)
  case $method === 'GET' && $path === '/inventario/stock':
    require __DIR__ . '/routes/inventario.php';
    stockListado();
    break;

  // 2. Listar movimientos (GET)
  case $method === 'GET' && $path === '/inventario/movimientos':
    require __DIR__ . '/routes/inventario.php';
    movimientosListado();
    break;

  // 3. Registrar entrada o salida (POST)
  case $method === 'POST' && $path === '/inventario/movimientos':
    require __DIR__ . '/routes/inventario.php';
    movimientoCrear();
    break;

  // 4. Reporte de bajo stock (GET)
  case $method === 'GET' && $path === '/inventario/alertas/bajo-stock':
    require __DIR__ . '/routes/inventario.php';
    alertasBajoStock();
    break;

  default:
    json(['error' => 'Ruta no encontrada', 'path' => $path], 404);
}
