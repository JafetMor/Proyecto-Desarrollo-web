<?php
require __DIR__ . '/config.php';

try {
  $pdo = db();
  $sql = file_get_contents(__DIR__ . '/db/inventario_migration.sql');
  $pdo->exec($sql);
  echo "✅ Migración aplicada correctamente.\n";
} catch (Throwable $e) {
  echo "❌ Error: " . $e->getMessage() . "\n";
}
