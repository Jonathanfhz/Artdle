<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/daily.php';

// Obtener la obra del día
$obra = getDailyArtwork();
if (!$obra) {
  die('<div class="alert alert-danger">No se encontraron obras en la base de datos.</div>');
}

$pdo = db();

// Obtener datos del artista
$stmt = $pdo->prepare("SELECT nombre, nacionalidad FROM artistas WHERE id_artista = ?");
$stmt->execute([$obra['artista_id']]);
$artistaRow = $stmt->fetch();
$nombreArtista = $artistaRow['nombre'] ?? '';
$nacionalidadArtista = $artistaRow['nacionalidad'] ?? '';

// Obtener nombre del estilo
$stmt = $pdo->prepare("SELECT nombre FROM estilos WHERE id_estilo = ?");
$stmt->execute([$obra['estilo_id']]);
$nombreEstilo = $stmt->fetchColumn() ?: '';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Obra del día | Artdle</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">🎨 Artdle</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link" href="obra.php">Obra del día</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="artista.php">Artista del día</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="estudiar.php">Estudiar</a>
        </li>

      </ul>
    </div>
  </div>
</nav>


<main class="container py-5">

  <div class="text-center mb-4">
    <h1 class="display-6 text-primary">Obra del día</h1>
    <p class="text-muted">Elige un modo para comenzar</p>
  </div>

  <!-- Selector de modo -->
  <div class="text-center mb-4">
    <div class="btn-group modo-btn-group" role="group" aria-label="Modos">
      <button type="button" class="btn btn-outline-secondary" data-modo="facil">Fácil</button>
      <button type="button" class="btn btn-outline-secondary" data-modo="normal">Normal</button>
      <button type="button" class="btn btn-outline-secondary" data-modo="maestro">Maestro</button>
    </div>
    <p id="descripcionModo" class="text-muted small mt-2"></p>
  </div>

  <!-- ZONA DE JUEGO -->
  <div id="zonaJuego">

    <div class="text-center mb-3">
      <div id="revealContainer" class="reveal-container position-relative">
        <img id="obraImagen"
             src="<?= htmlspecialchars($obra['imagen_url']) ?>"
             class="img-fluid rounded shadow reveal-clear"
             style="max-width: 600px;">
        <div id="mosaico" class="mosaico-overlay"></div>
      </div>
    </div>

    <!-- Pistas DEBAJO de la imagen -->
    <div id="zonaPistas" class="text-center mb-4"></div>

    <form id="formAdivinar" class="mx-auto" style="max-width:600px;">
      <div class="mb-3 position-relative">
        <label class="form-label">Artista</label>
        <input type="text" id="artista" class="form-control">
        <div class="autocomplete-box"></div>
      </div>

      <div class="mb-3 position-relative">
        <label class="form-label">Año</label>
        <input type="number" id="anio" class="form-control">
        <div class="autocomplete-box"></div>
      </div>

      <div class="mb-3 position-relative">
        <label class="form-label">Estilo</label>
        <input type="text" id="estilo" class="form-control">
        <div class="autocomplete-box"></div>
      </div>

      <button type="button" id="btnVerificar" class="btn btn-primary w-100">Comprobar</button>
    </form>

    <div id="resultado" class="text-center mt-4"></div>
    <div id="cuentaAtras" class="text-center text-muted mt-3 fs-5"></div>

  </div>

</main>

<!-- Modal de pista -->
<div class="modal fade" id="modalPista" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">¿Quieres una pista?</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        ¿Deseas ver una pista para ayudarte a resolver esta obra?
      </div>
      <div class="modal-footer">
        <button id="btnNoPista" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
        <button id="btnSiPista" class="btn btn-primary" data-bs-dismiss="modal">Sí, dame la pista</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ===== DATOS DESDE PHP =====
const pistaEstilo = <?= json_encode($nombreEstilo, JSON_UNESCAPED_UNICODE) ?>;
const pistaAnio = <?= (int)$obra['anio'] ?>;
const pistaNacionalidad = <?= json_encode($nacionalidadArtista, JSON_UNESCAPED_UNICODE) ?>;

// ===== FECHA HOY (UNIFICADA) =====
const HOY = new Date().toISOString().split('T')[0];

// ===== REINICIO DIARIO DE INTENTOS Y PISTAS =====
if (localStorage.getItem('obra_fecha') !== HOY) {
  localStorage.setItem('obra_fecha', HOY);
  localStorage.removeItem('intentos_obra');
  localStorage.removeItem('pistas_obra');
}

let intentos = parseInt(localStorage.getItem('intentos_obra') || "0");
let pistasMostradas = parseInt(localStorage.getItem('pistas_obra') || "0");

// ===== MODOS / CONTROL DIARIO =====
const TOTAL_CELDAS = 16;

const fechaGuardadaModo = localStorage.getItem("fecha_modo");
let modoActual;

// Si es un día nuevo → modo NORMAL
if (fechaGuardadaModo !== HOY) {
  modoActual = "normal";
  localStorage.setItem("modo_obra", "normal");
  localStorage.setItem("fecha_modo", HOY);
} else {
  // Día ya iniciado → cargar modo anterior o normal
  modoActual = localStorage.getItem("modo_obra") || "normal";
}

let nivelBlur = 0;

// ===== AUTOCOMPLETADO =====
let datos = null;

async function cargarDatos() {
  const r = await fetch("api_autocomplete.php");
  datos = await r.json();
}

function autocompletar(input, lista) {
  const box = input.nextElementSibling;
  input.addEventListener("input", () => {
    const valor = input.value.toLowerCase();
    const sugerencias = lista.filter(item => item.toLowerCase().includes(valor));
    box.innerHTML = "";
    if (!valor || sugerencias.length === 0) {
      box.style.display = "none";
      return;
    }
    sugerencias.forEach(item => {
      const div = document.createElement("div");
      div.classList.add("autocomplete-item");
      div.textContent = item;
      div.onclick = () => {
        input.value = item;
        box.style.display = "none";
      };
      box.appendChild(div);
    });
    box.style.display = "block";
  });
}

// ===== MOSAICO =====
function crearMosaico() {
  const mosaico = document.getElementById('mosaico');
  mosaico.innerHTML = "";
  for (let i = 0; i < TOTAL_CELDAS; i++) {
    const celda = document.createElement('div');
    celda.className = 'mosaico-cell';
    mosaico.appendChild(celda);
  }
}

function resetMosaico() {
  document.querySelectorAll('.mosaico-cell').forEach(c => c.classList.remove('revelado'));
}

function revelarMosaicos(cantidad) {
  const ocultas = Array.from(document.querySelectorAll('.mosaico-cell:not(.revelado)'));
  for (let i = 0; i < cantidad && ocultas.length > 0; i++) {
    const idx = Math.floor(Math.random() * ocultas.length);
    ocultas[idx].classList.add('revelado');
    ocultas.splice(idx, 1);
  }
}

// ===== BLUR (SOLO MAESTRO) =====
function aplicarBlur() {
  const img = document.getElementById('obraImagen');
  img.classList.remove('reveal-blur-3', 'reveal-blur-2', 'reveal-blur-1', 'reveal-clear');

  if (modoActual !== 'maestro') {
    img.classList.add('reveal-clear');
    return;
  }

  if (nivelBlur >= 3) img.classList.add('reveal-blur-3');
  else if (nivelBlur === 2) img.classList.add('reveal-blur-2');
  else if (nivelBlur === 1) img.classList.add('reveal-blur-1');
  else img.classList.add('reveal-clear');
}

// ===== MODO VISUAL =====
function aplicarModo() {
  const botones = document.querySelectorAll('.modo-btn-group .btn');
  const mosaico = document.getElementById('mosaico');
  const desc = document.getElementById('descripcionModo');
  const zonaPistas = document.getElementById('zonaPistas');

  // Botones activos
  botones.forEach(btn => {
    btn.classList.remove('active');
    if (btn.dataset.modo === modoActual) btn.classList.add('active');
  });

  // No borramos pistas (para que se mantengan), solo mensaje de descripción
  // zonaPistas.innerHTML = "";

  if (modoActual === 'facil') {
    mosaico.style.display = 'none';
    document.querySelectorAll('.mosaico-cell').forEach(c => c.classList.add('revelado'));
    nivelBlur = 0;
    aplicarBlur();
    desc.textContent = 'Modo Fácil: ves la obra completa desde el principio, sin mosaicos ni desenfoque.';
  } else if (modoActual === 'normal') {
    mosaico.style.display = 'grid';
    resetMosaico();
    revelarMosaicos(1); // un hueco desde el inicio
    nivelBlur = 0;
    aplicarBlur();
    desc.textContent = 'Modo Normal: la obra se muestra oculta por mosaicos (4x4). Cada fallo revela más.';
  } else if (modoActual === 'maestro') {
    mosaico.style.display = 'grid';
    resetMosaico();
    revelarMosaicos(1); // un hueco desde el inicio
    nivelBlur = 3; // blur fuerte
    aplicarBlur();
    desc.textContent = 'Modo Maestro: mosaicos + desenfoque. Cada fallo revela mosaicos y quita desenfoque.';
  }
}

// ===== PISTAS =====
let modalPista;

// Mostrar la pista en pantalla (debajo de la imagen)
function mostrarPista(num) {
  const zona = document.getElementById('zonaPistas');
  let texto = "";

  if (num === 1) texto = `Pista 1: El estilo es ${pistaEstilo}.`;
  if (num === 2) texto = `Pista 2: Año aproximado: ${pistaAnio}.`;
  if (num === 3) texto = `Pista 3: Nacionalidad del artista: ${pistaNacionalidad}.`;

  if (!texto) return;

  const div = document.createElement('div');
  div.className = "alert alert-info mt-2";
  div.textContent = texto;
  zona.appendChild(div);
}

// Decide cuándo ofrecer pista (cada 2 fallos)
function comprobarPedirPista() {
  const siguientePista = pistasMostradas + 1;

  // Solo pistas 1, 2 y 3
  if (siguientePista > 3) return;

  // Cada pista requiere 2 intentos: pista 1=2 fallos, pista 2=4 fallos…
  if (intentos < siguientePista * 2) return;

  // Evitar botones duplicados
  if (document.getElementById('btnPista' + siguientePista)) return;

  window.pistaPendiente = siguientePista;
  modalPista.show();
}


// ===== INICIALIZACIÓN =====
document.addEventListener("DOMContentLoaded", async () => {
  // Si ya ha jugado la obra de hoy → bloquear y salir
if (localStorage.getItem("obra_jugada") === HOY) {
  bloquearJuego();
  return;
}

  // Restaurar pistas ya desbloqueadas
  function restaurarPistas() {
    for (let i = 1; i <= pistasMostradas; i++) {
      mostrarPista(i);
    }
  }
  restaurarPistas();

  await cargarDatos();

  autocompletar(document.getElementById("artista"), datos.artistas);
  autocompletar(document.getElementById("estilo"), datos.estilos);
  autocompletar(document.getElementById("anio"), datos.anios.map(String));

  crearMosaico();

  // Modal
  modalPista = new bootstrap.Modal(document.getElementById('modalPista'));

  // Evento SI → mostrar pista directamente
  document.getElementById('btnSiPista').addEventListener('click', () => {
    const num = window.pistaPendiente;
    if (!num) return;

    mostrarPista(num);

    pistasMostradas = num;
    localStorage.setItem('pistas_obra', pistasMostradas);

    // Si hubiera botón de pista pendiente, eliminarlo
    const btn = document.getElementById('btnPista' + num);
    if (btn) btn.remove();
  });

  // Evento NO → crear botón "Mostrar pista X" debajo de la imagen
  document.getElementById('btnNoPista').addEventListener('click', () => {
    const num = window.pistaPendiente;
    if (!num) return;

    const zona = document.getElementById('zonaPistas');

    // Evitar duplicados
    if (document.getElementById('btnPista' + num)) return;

    const btn = document.createElement('button');
    btn.className = "btn btn-outline-info btn-sm mt-2";
    btn.id = 'btnPista' + num;
    btn.textContent = "Mostrar pista " + num;

    btn.addEventListener('click', () => {
      mostrarPista(num);
      btn.remove();
      pistasMostradas = num;
      localStorage.setItem('pistas_obra', pistasMostradas);
    });

    zona.appendChild(btn);
  });

  // Aplicar modo inicial
  aplicarModo();

  // Cambio de modo
  document.querySelectorAll('.modo-btn-group .btn').forEach(btn => {
    btn.addEventListener('click', () => {
      modoActual = btn.dataset.modo;
      localStorage.setItem('modo_obra', modoActual);
      localStorage.setItem('fecha_modo', HOY);
      aplicarModo();
    });
  });

  // Verificar respuesta
  document.getElementById("btnVerificar").addEventListener("click", () => {
    const artista = document.getElementById("artista").value.trim();
    const anio = document.getElementById("anio").value.trim();
    const estilo = document.getElementById("estilo").value.trim();

    fetch("verificar_obra.php", {
      method: "POST",
      headers: { "Content-Type":"application/x-www-form-urlencoded" },
      body: new URLSearchParams({ artista, anio, estilo })
    })
    .then(r => r.text())
    .then(html => {
      document.getElementById("resultado").innerHTML = html;

      // Acierto total
      if (html.includes("¡Correcto!")) {
        // Marcar que ya jugó hoy
localStorage.setItem("obra_jugada", HOY);
        nivelBlur = 0;
        aplicarBlur();
        document.querySelectorAll('.mosaico-cell').forEach(c => c.classList.add('revelado'));
        return;
      }

      // Fallo o acierto parcial
      intentos++;
      localStorage.setItem("intentos_obra", intentos);

      if (modoActual === 'normal' || modoActual === 'maestro') {
        revelarMosaicos(4);
      }

      if (modoActual === 'maestro' && nivelBlur > 0) {
        nivelBlur--;
        aplicarBlur();
      }

      comprobarPedirPista();
    });
  });
});
function bloquearJuego() {

  document.getElementById("zonaJuego").innerHTML = `
    <div class="alert alert-info text-center mb-3">
      Ya has jugado el reto de hoy. ¡Vuelve mañana!
    </div>

    <div class="card mx-auto mb-3" style="max-width: 700px;">
      <img src="<?= htmlspecialchars($obra['imagen_url']) ?>" class="card-img-top">
      <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($obra['titulo']) ?> (<?= (int)$obra['anio'] ?>)</h5>
        <p class="card-text"><strong>Artista:</strong> <?= htmlspecialchars($nombreArtista) ?></p>
        <p class="card-text"><strong>Estilo:</strong> <?= htmlspecialchars($nombreEstilo) ?></p>
      </div>
    </div>

    <div class="text-center mt-3">
      <a href="index.php" class="btn btn-outline-secondary me-2">Volver al inicio</a>
      <a href="artista.php" class="btn btn-outline-primary">Probar Artista del Día</a>
    </div>

    <div id="cuentaAtras" class="text-center text-muted mt-4 fs-5"></div>
  `;
}


</script>

<script>
// Contador regresivo hasta medianoche
function actualizarCuentaAtras() {
    const ahora = new Date();
    const mañana = new Date();
    mañana.setHours(24, 0, 0, 0);
    const diff = mañana - ahora;
    const h = Math.floor(diff / (1000 * 60 * 60));
    const m = Math.floor((diff / (1000 * 60)) % 60);
    const s = Math.floor((diff / 1000) % 60);
    document.getElementById("cuentaAtras").textContent =
        `Próximo reto en: ${h}h ${m}m ${s}s`;
}
setInterval(actualizarCuentaAtras, 1000);
actualizarCuentaAtras();
</script>

</body>
</html>
