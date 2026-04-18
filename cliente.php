<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sistema Alumnos — UTCAM</title>
  <link rel="stylesheet" href="estilo.css" />
</head>
<body>

<div class="container">

  <!-- ── Header ─────────────────────────────────────────── -->
  <header>
    <div>
      <span class="logo-badge">UTCAM</span>
    </div>
    <div>
      <h1>Sistema de <span>Alumnos</span></h1>
      <p>API_5A · Base de datos: utcam · Tabla: alumnos</p>
    </div>
  </header>

  <!-- ── Tabs ───────────────────────────────────────────── -->
  <nav class="tabs">
    <button class="tab-btn active" onclick="cambiarTab('registrar', this)">Registrar</button>
    <button class="tab-btn"        onclick="cambiarTab('listado',   this)">Ver alumnos</button>
    <button class="tab-btn"        onclick="cambiarTab('editar',    this)">Editar</button>
  </nav>

  <!-- ══════════════════════════════════════════════════════
       PANEL 1 — REGISTRAR
  ══════════════════════════════════════════════════════ -->
  <section id="panel-registrar" class="panel active">
    <div class="card">
      <h2><span class="dot"></span>Registrar nuevo alumno</h2>

      <div class="form-grid">
        <div class="form-group">
          <label>Matrícula</label>
          <input type="number" id="reg-matricula" placeholder="4224010000" />
        </div>
        <div class="form-group">
          <label>Nombre(s)</label>
          <input type="text"   id="reg-nombre"   placeholder="Ej. Sandi Patricia" />
        </div>
        <div class="form-group">
          <label>Apellido paterno</label>
          <input type="text"   id="reg-apaterno" placeholder="Ej. Pérez" />
        </div>
        <div class="form-group">
          <label>Apellido materno</label>
          <input type="text"   id="reg-amaterno" placeholder="Ej. Cruz" />
        </div>
        <div class="form-group">
          <label>Fecha de nacimiento</label>
          <input type="date"   id="reg-fecha" />
        </div>
      </div>

      <div class="btn-row">
        <button class="btn btn-primary" onclick="registrarAlumno()">
          ＋ Registrar alumno
          <span class="loader" id="loader-reg"></span>
        </button>
        <button class="btn btn-ghost" onclick="limpiarForm('reg')">Limpiar</button>
      </div>

      <div class="notif" id="notif-reg"></div>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════════════
       PANEL 2 — LISTADO
  ══════════════════════════════════════════════════════ -->
  <section id="panel-listado" class="panel">
    <div class="card">
      <h2>
        <span class="dot"></span>Alumnos registrados
        <button class="btn btn-ghost btn-sm" style="margin-left:auto" onclick="cargarAlumnos()">↻ Actualizar</button>
      </h2>

      <div class="table-wrap">
        <table id="tabla-alumnos">
          <thead>
            <tr>
              <th>Matrícula</th>
              <th>Nombre</th>
              <th>Ap. Paterno</th>
              <th>Ap. Materno</th>
              <th>Nacimiento</th>
              <th>Status</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody id="tbody-alumnos">
            <tr>
              <td colspan="7">
                <div class="empty-state">
                  <span>📋</span>
                  Haz clic en "Ver alumnos" para cargar los datos
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="notif" id="notif-lista"></div>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════════════
       PANEL 3 — EDITAR
  ══════════════════════════════════════════════════════ -->
  <section id="panel-editar" class="panel">
    <div class="card">
      <h2><span class="dot"></span>Editar alumno existente</h2>

      <div class="form-grid" style="grid-template-columns: 1fr auto; align-items: end; gap:16px;">
        <div class="form-group">
          <label>Matrícula a buscar</label>
          <input type="number" id="edit-buscar" placeholder="Ingresa la matrícula" />
        </div>
        <button class="btn btn-ghost" onclick="buscarParaEditar()" style="height:42px">Buscar</button>
      </div>

      <div id="edit-form" style="display:none; margin-top:24px;">
        <div class="form-grid">
          <div class="form-group">
            <label>Matrícula (solo lectura)</label>
            <input type="number" id="edit-matricula" readonly style="opacity:.5; cursor:not-allowed" />
          </div>
          <div class="form-group">
            <label>Nombre(s)</label>
            <input type="text" id="edit-nombre" />
          </div>
          <div class="form-group">
            <label>Apellido paterno</label>
            <input type="text" id="edit-apaterno" />
          </div>
          <div class="form-group">
            <label>Apellido materno</label>
            <input type="text" id="edit-amaterno" />
          </div>
          <div class="form-group">
            <label>Fecha de nacimiento</label>
            <input type="date" id="edit-fecha" />
          </div>
        </div>

        <div class="btn-row">
          <button class="btn btn-primary" onclick="actualizarAlumno()">
            ✔ Guardar cambios
            <span class="loader" id="loader-edit"></span>
          </button>
          <button class="btn btn-danger" onclick="confirmarEliminar()">
            🗑 Eliminar alumno
          </button>
        </div>
      </div>

      <div class="notif" id="notif-edit"></div>
    </div>
  </section>

</div><!-- /container -->

<!-- ── Footer ─────────────────────────────────────────────── -->
<footer>API_5A · UTCAM · tabla: alumnos · <?= date('Y') ?></footer>

<!-- ── Modal confirmación eliminar ────────────────────────── -->
<div class="modal-overlay" id="modal-eliminar">
  <div class="modal">
    <h3>¿Eliminar alumno?</h3>
    <p>Esta acción es irreversible. El registro será borrado de la base de datos.</p>
    <div class="btn-row">
      <button class="btn btn-danger" onclick="eliminarAlumno()">Sí, eliminar</button>
      <button class="btn btn-ghost"  onclick="cerrarModal()">Cancelar</button>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     JavaScript del cliente
══════════════════════════════════════════════════════════ -->
<script>
  // URL de la API — apunta al servidor donde están los archivos PHP
  const URL = 'http://localhost/Zabala/API_5A/servidor.php';

  // ── Tabs ─────────────────────────────────────────────────
  function cambiarTab(nombre, btn) {
    document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('panel-' + nombre).classList.add('active');
    btn.classList.add('active');
    if (nombre === 'listado') cargarAlumnos();
  }

  // ── Notificaciones ────────────────────────────────────────
  function mostrarNotif(id, msg, tipo = 'ok') {
    const n = document.getElementById(id);
    n.textContent = (tipo === 'ok' ? '✔ ' : '✖ ') + msg;
    n.className = 'notif show ' + tipo;
    setTimeout(() => n.classList.remove('show'), 4000);
  }

  // ── Loader ────────────────────────────────────────────────
  function toggleLoader(id, show) {
    document.getElementById(id).classList.toggle('show', show);
  }

  // ── Limpiar formulario ────────────────────────────────────
  function limpiarForm(prefix) {
    ['matricula','nombre','apaterno','amaterno','fecha'].forEach(f => {
      const el = document.getElementById(prefix + '-' + f);
      if (el) el.value = '';
    });
  }

  // ══ REGISTRAR ════════════════════════════════════════════
  async function registrarAlumno() {
    const datos = {
      matricula:        document.getElementById('reg-matricula').value.trim(),
      nombre:           document.getElementById('reg-nombre').value.trim(),
      apaterno:         document.getElementById('reg-apaterno').value.trim(),
      amaterno:         document.getElementById('reg-amaterno').value.trim(),
      fecha_nacimiento: document.getElementById('reg-fecha').value
    };

    if (!datos.matricula || !datos.nombre || !datos.apaterno || !datos.amaterno || !datos.fecha_nacimiento) {
      mostrarNotif('notif-reg', 'Todos los campos son obligatorios.', 'err');
      return;
    }

    toggleLoader('loader-reg', true);
    try {
      const res  = await fetch(URL + '?accion=registrar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(datos)
      });
      const json = await res.json();
      mostrarNotif('notif-reg', json.mensaje, json.ok ? 'ok' : 'err');
      if (json.ok) limpiarForm('reg');
    } catch (e) {
      mostrarNotif('notif-reg', 'Error de conexión con el servidor.', 'err');
    } finally {
      toggleLoader('loader-reg', false);
    }
  }

  // ══ LISTAR ═══════════════════════════════════════════════
  async function cargarAlumnos() {
    const tbody = document.getElementById('tbody-alumnos');
    tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><span class="loader show" style="margin:0 auto"></span></div></td></tr>`;

    try {
      const res  = await fetch(URL + '?accion=listar');
      const json = await res.json();

      if (!json.ok || json.alumnos.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><span>📋</span>Sin alumnos registrados.</div></td></tr>`;
        return;
      }

      tbody.innerHTML = json.alumnos.map(a => `
        <tr>
          <td class="mono-cell">${a.matricula}</td>
          <td>${a.nombre}</td>
          <td>${a.apaterno}</td>
          <td>${a.amaterno}</td>
          <td class="mono-cell">${a.fecha_nacimiento}</td>
          <td><span class="badge ${a.status == 1 ? 'badge-on' : 'badge-off'}">${a.status == 1 ? 'Activo' : 'Inactivo'}</span></td>
          <td class="actions-cell">
            <button class="btn btn-ghost btn-sm" onclick="irEditar(${a.matricula})">Editar</button>
          </td>
        </tr>
      `).join('');
    } catch(e) {
      tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><span>⚠</span>Error al conectar con la API.</div></td></tr>`;
    }
  }

  // ── Ir a editar desde tabla ───────────────────────────────
  function irEditar(matricula) {
    cambiarTab('editar', document.querySelectorAll('.tab-btn')[2]);
    document.getElementById('edit-buscar').value = matricula;
    buscarParaEditar();
  }

  // ══ BUSCAR PARA EDITAR ════════════════════════════════════
  async function buscarParaEditar() {
    const mat = document.getElementById('edit-buscar').value.trim();
    if (!mat) { mostrarNotif('notif-edit', 'Ingresa una matrícula.', 'err'); return; }

    try {
      const res  = await fetch(`${URL}?accion=buscar&matricula=${mat}`);
      const json = await res.json();

      if (!json.ok) {
        mostrarNotif('notif-edit', json.mensaje, 'err');
        document.getElementById('edit-form').style.display = 'none';
        return;
      }

      const a = json.alumno;
      document.getElementById('edit-matricula').value = a.matricula;
      document.getElementById('edit-nombre').value    = a.nombre;
      document.getElementById('edit-apaterno').value  = a.apaterno;
      document.getElementById('edit-amaterno').value  = a.amaterno;
      document.getElementById('edit-fecha').value     = a.fecha_nacimiento;
      document.getElementById('edit-form').style.display = 'block';
      mostrarNotif('notif-edit', 'Alumno encontrado. Puedes editar los datos.', 'ok');
    } catch(e) {
      mostrarNotif('notif-edit', 'Error de conexión.', 'err');
    }
  }

  // ══ ACTUALIZAR ════════════════════════════════════════════
  async function actualizarAlumno() {
    const datos = {
      matricula:        document.getElementById('edit-matricula').value,
      nombre:           document.getElementById('edit-nombre').value.trim(),
      apaterno:         document.getElementById('edit-apaterno').value.trim(),
      amaterno:         document.getElementById('edit-amaterno').value.trim(),
      fecha_nacimiento: document.getElementById('edit-fecha').value
    };

    toggleLoader('loader-edit', true);
    try {
      const res  = await fetch(URL + '?accion=actualizar', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(datos)
      });
      const json = await res.json();
      mostrarNotif('notif-edit', json.mensaje, json.ok ? 'ok' : 'err');
    } catch(e) {
      mostrarNotif('notif-edit', 'Error de conexión.', 'err');
    } finally {
      toggleLoader('loader-edit', false);
    }
  }

  // ══ ELIMINAR ══════════════════════════════════════════════
  function confirmarEliminar() {
    document.getElementById('modal-eliminar').classList.add('show');
  }

  function cerrarModal() {
    document.getElementById('modal-eliminar').classList.remove('show');
  }

  async function eliminarAlumno() {
    cerrarModal();
    const mat = document.getElementById('edit-matricula').value;

    try {
      const res  = await fetch(`${URL}?accion=eliminar&matricula=${mat}`, { method: 'DELETE' });
      const json = await res.json();
      mostrarNotif('notif-edit', json.mensaje, json.ok ? 'ok' : 'err');
      if (json.ok) {
        document.getElementById('edit-form').style.display = 'none';
        document.getElementById('edit-buscar').value = '';
      }
    } catch(e) {
      mostrarNotif('notif-edit', 'Error de conexión.', 'err');
    }
  }
</script>

</body>
</html>
