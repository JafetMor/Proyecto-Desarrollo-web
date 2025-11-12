-- =============================
-- MIGRACIÓN: MOVIMIENTOS DE INVENTARIO
-- =============================

CREATE TABLE IF NOT EXISTS movimientos_inventario (
  id TEXT PRIMARY KEY,
  producto_id TEXT NOT NULL,
  unidad_negocio_id TEXT NOT NULL,
  tipo TEXT CHECK(tipo IN ('entrada','salida')) NOT NULL,
  cantidad NUMERIC NOT NULL,
  usuario_id TEXT,
  observaciones TEXT,
  creado_en TEXT DEFAULT (datetime('now')),
  FOREIGN KEY (producto_id) REFERENCES productos(id),
  FOREIGN KEY (unidad_negocio_id) REFERENCES unidades_negocio(id),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Índice útil para búsquedas rápidas
CREATE INDEX IF NOT EXISTS idx_mov_inv_producto
ON movimientos_inventario (producto_id, unidad_negocio_id);
