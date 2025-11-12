const app = document.getElementById('app');

async function verStock() {
  const res = await fetch(`${window.API_BASE}/inventario/stock`);
  const data = await res.json();
  console.log(data);
  app.innerHTML = `
    <h2>Stock actual</h2>
    <table>
      <thead>
        <tr><th>Producto</th><th>Unidad Negocio</th><th>Stock</th><th>Mínimo</th></tr>
      </thead>
      <tbody>
        ${data.map(x => `
          <tr>
            <td>${x.producto}</td>
            <td>${x.unidad_negocio_id}</td>
            <td>${x.stock_actual}</td>
            <td>${x.stock_minimo}</td>
          </tr>`).join('')}
      </tbody>
    </table>`;
}

async function verMovimientos() {
  const res = await fetch(`${window.API_BASE}/inventario/movimientos`);
  const data = await res.json();
  app.innerHTML = `
    <h2>Movimientos de Inventario</h2>
    <table>
      <thead>
        <tr><th>Producto</th><th>Unidad</th><th>Tipo</th><th>Cantidad</th><th>Fecha</th></tr>
      </thead>
      <tbody>
        ${data.map(x => `
          <tr>
            <td>${x.producto}</td>
            <td>${x.unidad_negocio}</td>
            <td>${x.tipo}</td>
            <td>${x.cantidad}</td>
            <td>${x.creado_en}</td>
          </tr>`).join('')}
      </tbody>
    </table>`;
}

function nuevoMovimiento() {
  app.innerHTML = `
    <h2>Registrar Movimiento</h2>
    <form id="movForm">
      <label>Producto ID</label><input name="producto_id" required />
      <label>Unidad Negocio ID</label><input name="unidad_negocio_id" required />
      <label>Tipo</label>
      <select name="tipo">
        <option value="entrada">Entrada</option>
        <option value="salida">Salida</option>
      </select>
      <label>Cantidad</label><input name="cantidad" type="number" required />
      <button type="submit">Registrar</button>
    </form>
  `;

  document.getElementById('movForm').addEventListener('submit', async e => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const payload = Object.fromEntries(fd.entries());
    payload.cantidad = Number(payload.cantidad);
    const res = await fetch(`${window.API_BASE}/inventario/movimientos`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const r = await res.json();
    if (r.ok) alert('Movimiento registrado ✅');
    else alert('Error: ' + r.error);
  });
}

// Navegación
document.querySelectorAll('nav button').forEach(btn => {
  btn.addEventListener('click', () => {
    const view = btn.dataset.view;
    if (view === 'stock') verStock();
    if (view === 'movimientos') verMovimientos();
    if (view === 'nuevo') nuevoMovimiento();
  });
});

// Vista inicial
verStock();
