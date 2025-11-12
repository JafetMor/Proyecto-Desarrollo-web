<?php
require_once __DIR__ . '/../config.php';

/**
 * GET /inventario/stock
 * Lista el stock actual por producto y unidad de negocio
 */
function stockListado() {
  $pdo = db();
  $sql = "
    SELECT 
      p.id AS producto_id,
      p.sku,
      p.nombre AS producto,
      e.unidad_negocio_id,
      e.cantidad AS stock_actual,
      e.minimo_alerta AS stock_minimo
    FROM productos p
    LEFT JOIN existencias e ON p.id = e.producto_id
    ORDER BY p.nombre ASC
  ";
  $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  json($rows);
}

/**
 * GET /inventario/movimientos
 * Lista los movimientos registrados (entradas/salidas)
 */
function movimientosListado() {
  $pdo = db();
  $sql = "
    SELECT 
      m.id, 
      p.nombre AS producto, 
      u.nombre AS unidad_negocio, 
      m.tipo, 
      m.cantidad, 
      m.creado_en, 
      m.usuario_id, 
      m.observaciones
    FROM movimientos_inventario m
    JOIN productos p ON m.producto_id = p.id
    JOIN unidades_negocio u ON m.unidad_negocio_id = u.id
    ORDER BY m.creado_en DESC
  ";
  $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  json($rows);
}

/**
 * POST /inventario/movimientos
 * Registra una entrada o salida en el inventario
 */
function movimientoCrear() {
  $pdo = db();
  $data = json_decode(file_get_contents('php://input'), true);

  $producto_id = $data['producto_id'] ?? null;
  $unidad_id   = $data['unidad_negocio_id'] ?? null;
  $tipo        = $data['tipo'] ?? null;
  $cantidad    = $data['cantidad'] ?? 0;
  $usuario_id  = $data['usuario_id'] ?? null;
  $obs         = $data['observaciones'] ?? null;

  if (!$producto_id || !$unidad_id || $cantidad <= 0 || !in_array($tipo, ['entrada', 'salida'])) {
    json(['error' => 'Datos inválidos'], 400);
  }

  try {
    $pdo->beginTransaction();

    // Inserta el movimiento
    $id = strtolower(bin2hex(random_bytes(16)));
    $st = $pdo->prepare("
      INSERT INTO movimientos_inventario (id, producto_id, unidad_negocio_id, tipo, cantidad, usuario_id, observaciones)
      VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $st->execute([$id, $producto_id, $unidad_id, $tipo, $cantidad, $usuario_id, $obs]);

    // Actualiza el stock en la tabla existencias
    if ($tipo === 'entrada') {
      $pdo->prepare("
        UPDATE existencias SET cantidad = cantidad + ?
        WHERE producto_id = ? AND unidad_negocio_id = ?
      ")->execute([$cantidad, $producto_id, $unidad_id]);
    } else {
      $pdo->prepare("
        UPDATE existencias SET cantidad = cantidad - ?
        WHERE producto_id = ? AND unidad_negocio_id = ?
      ")->execute([$cantidad, $producto_id, $unidad_id]);
    }

    $pdo->commit();
    json(['ok' => true, 'id' => $id]);
  } catch (Throwable $e) {
    $pdo->rollBack();
    json(['error' => $e->getMessage()], 500);
  }
}

/**
 * GET /inventario/alertas/bajo-stock
 * Muestra productos con cantidad menor o igual al mínimo
 */
function alertasBajoStock() {
  $pdo = db();
  $sql = "
    SELECT 
      p.nombre AS producto,
      e.unidad_negocio_id,
      e.cantidad AS stock_actual,
      e.minimo_alerta AS stock_minimo
    FROM existencias e
    JOIN productos p ON p.id = e.producto_id
    WHERE e.cantidad <= e.minimo_alerta
    ORDER BY e.cantidad ASC
  ";
  $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  json($rows);
}
