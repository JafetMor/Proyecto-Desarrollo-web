<?php
require __DIR__ . '/config.php';

try {
  $pdo = db();
  $query = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'");
  $tables = $query->fetchAll(PDO::FETCH_COLUMN);
  echo "Conexión exitosa ✅<br>Tablas encontradas:<br>";
  echo implode('<br>', $tables);
} catch (Exception $e) {
  echo "❌ Error al conectar: " . $e->getMessage();
}
