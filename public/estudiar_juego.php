<?php
require_once __DIR__ . '/../lib/db.php';

// Obtener filtros
$artistaSel = $_GET['artista'] ?? '';
$estiloSel = $_GET['estilo'] ?? '';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Estudiar Obras | Artdle</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <style>
    .correcto { border: 2px solid #28a745 !important; }
    .incorrecto { border: 2px solid #dc3545 !important; }
    .respuesta-correcta {
      font-size: 0.9rem;
      margin-top: 3px;
      color: #0d6efd;
    }
  </style>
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


<main class="container py-4">

  <div class="text-center mb-4">
    <h2 class="fw-bold">Modo Estudio</h2>
    <p class="text-muted">Aprende obras de arte respondiendo o revelando cada dato.</p>
  </div>

  <!-- Contenedor dinámico -->
  <div id="zonaEstudio"></div>

</main>

<script>
// =========================
// Cargar obras filtradas
// =========================
const artistaSel = "<?= $artistaSel ?>";
const estiloSel = "<?= $estiloSel ?>";

let obras = [];
let indice = 0;

async function cargarObras() {
  const url = `obras_filtradas.php?artista=${artistaSel}&estilo=${estiloSel}`;
  const r = await fetch(url);
  obras = await r.json();
  mostrarObra();
}

// =========================
// Mostrar la obra actual
// =========================
function mostrarObra() {
  if (indice >= obras.length) return mostrarFinal();

  const o = obras[indice];

  // Campos bloqueados según filtros
  const artistaBloqueado = artistaSel !== "";
  const estiloBloqueado = estiloSel !== "";

  document.getElementById("zonaEstudio").innerHTML = `
    <div class="card mx-auto p-4 shadow" style="max-width: 700px;">
      <img src="${o.imagen_url}" class="img-fluid rounded mb-3">

      <h5 class="mb-3 text-center"><strong>Obra ${indice+1} de ${obras.length}</strong></h5>

      <!-- TÍTULO -->
      <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" id="titulo" class="form-control">
        <button class="btn btn-sm btn-outline-info mt-1" onclick="mostrarSolucion('titulo')">Mostrar título</button>
        <div id="sol_titulo" class="respuesta-correcta"></div>
      </div>

      <!-- ARTISTA -->
      <div class="mb-3">
        <label class="form-label">Artista</label>
        <input type="text" id="artista" class="form-control" 
               ${artistaBloqueado ? 'value="'+o.artista_nombre+'" disabled' : ''}>
        <button class="btn btn-sm btn-outline-info mt-1"
                onclick="mostrarSolucion('artista')"
                ${artistaBloqueado ? 'disabled' : ''}>Mostrar artista</button>
        <div id="sol_artista" class="respuesta-correcta"></div>
      </div>

      <!-- AÑO -->
      <div class="mb-3">
        <label class="form-label">Año</label>
        <input type="number" id="anio" class="form-control">
        <button class="btn btn-sm btn-outline-info mt-1" onclick="mostrarSolucion('anio')">Mostrar año</button>
        <div id="sol_anio" class="respuesta-correcta"></div>
      </div>

      <!-- ESTILO -->
      <div class="mb-3">
        <label class="form-label">Estilo</label>
        <input type="text" id="estilo" class="form-control"
               ${estiloBloqueado ? 'value="'+o.estilo_nombre+'" disabled' : ''}>
        <button class="btn btn-sm btn-outline-info mt-1"
                onclick="mostrarSolucion('estilo')"
                ${estiloBloqueado ? 'disabled' : ''}>Mostrar estilo</button>
        <div id="sol_estilo" class="respuesta-correcta"></div>
      </div>

      <div class="d-flex">
        <button class="btn btn-secondary w-50 me-2" onclick="comprobar()">Comprobar</button>
        <button id="btnRellenar" class="btn btn-primary w-50" onclick="rellenar()">Rellenar</button>
      </div>
    </div>
  `;
}

// =========================
// Mostrar solución
// =========================
function mostrarSolucion(campo) {
  const o = obras[indice];

  const soluciones = {
    titulo: o.titulo,
    artista: o.artista_nombre,
    anio: o.anio,
    estilo: o.estilo_nombre
  };

  document.getElementById("sol_" + campo).innerHTML = soluciones[campo];
}

// =========================
// Comprobar respuestas
// =========================
function comprobar() {
  const o = obras[indice];

  validarCampo("titulo", o.titulo);
  if (!document.getElementById("artista").disabled)
    validarCampo("artista", o.artista_nombre);
  validarCampo("anio", o.anio);
  if (!document.getElementById("estilo").disabled)
    validarCampo("estilo", o.estilo_nombre);
}

function validarCampo(id, solucion) {
  const campo = document.getElementById(id);
  campo.classList.remove("correcto", "incorrecto");

  if (campo.disabled) return;

  if (String(campo.value).trim().toLowerCase() === String(solucion).trim().toLowerCase()) {
    campo.classList.add("correcto");
  } else {
    campo.classList.add("incorrecto");
  }
}

// =========================
// Rellenar y pasar a la siguiente
// =========================
function rellenar() {
  const o = obras[indice];

  // Rellenar campos
  document.getElementById("titulo").value = o.titulo;
  if (!document.getElementById("artista").disabled)
    document.getElementById("artista").value = o.artista_nombre;
  document.getElementById("anio").value = o.anio;
  if (!document.getElementById("estilo").disabled)
    document.getElementById("estilo").value = o.estilo_nombre;

  // Cambiar botón a SIGUIENTE
  document.getElementById("btnRellenar").innerText = "Siguiente";
  document.getElementById("btnRellenar").onclick = siguienteObra;
}

function siguienteObra() {
  indice++;
  if (indice >= obras.length) {
    mostrarFinal();
  } else {
    mostrarObra();
  }
}

// =========================
// Final del estudio
// =========================
function mostrarFinal() {
  document.getElementById("zonaEstudio").innerHTML = `
    <div class="text-center p-4 bg-white shadow rounded mx-auto" style="max-width:600px;">
      <h3 class="mb-3">🎉 ¡Has completado el estudio!</h3>
      <p class="text-muted">Buen trabajo, puedes seguir estudiando si lo deseas.</p>

      <div class="d-grid gap-2">
        <button class="btn btn-primary" onclick="repetir()">🔁 Repetir estudio</button>
        <a href="estudiar.php" class="btn btn-outline-primary">🆕 Iniciar nuevo estudio</a>
        <a href="index.php" class="btn btn-outline-secondary">🏠 Volver al inicio</a>
      </div>
    </div>
  `;
}

function repetir() {
  indice = 0;
  obras = [...obras].sort(() => Math.random() - 0.5);
  mostrarObra();
}

// =========================
// Cargar datos al inicio
// =========================
cargarObras();
</script>

</body>
</html>
