<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/daily.php';

$artista = getDailyArtist();
if (!$artista) {
  die('<div class="alert alert-danger">No se encontró ningún artista en la base de datos.</div>');
}

// Generar la pregunta
$preguntas = [
  "¿Qué artista nació en {$artista['lugar_nacimiento']} en el año {$artista['anio_nacimiento']}?",
  "¿Qué pintor es conocido por su estilo principal: {$artista['estilo_principal']}?",
  "¿Qué artista de nacionalidad {$artista['nacionalidad']} creó obras dentro del estilo {$artista['estilo_principal']}?"
];
$pregunta = $preguntas[array_rand($preguntas)];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Artista del día | Artdle</title>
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
    <h1 class="display-6 text-primary">¿Sabes de quién hablamos?</h1>
    <p class="text-muted"><?= htmlspecialchars($pregunta) ?></p>
  </div>

  <form id="formArtista" class="mx-auto position-relative" style="max-width:600px;">
    <div class="mb-3 position-relative">
      <label class="form-label">Tu respuesta</label>
      <input type="text" id="respuesta" class="form-control" placeholder="Escribe un nombre">
      <div class="autocomplete-box"></div>
    </div>
    <button type="button" id="btnResponder" class="btn btn-primary w-100">Comprobar</button>
  </form>

  <div id="resultado" class="text-center mt-4"></div>
<div id="cuentaAtras" class="text-center text-muted mt-3 fs-5"></div>

</main>

<script>
const fechaHoy = new Date().toISOString().split('T')[0];
const jugadoArtista = localStorage.getItem('artista_jugado');

if (jugadoArtista === fechaHoy) {
  document.getElementById('formArtista').innerHTML = `
    <div class="alert alert-info text-center mb-3">
      Ya has jugado el reto de artista de hoy. ¡Vuelve mañana!
    </div>

    <div class="card mx-auto" style="max-width: 650px;">
      <?php if (!empty($artista['imagen_url'])): ?>
        <img src="<?= htmlspecialchars($artista['imagen_url']) ?>" class="card-img-top" alt="Imagen del artista">
      <?php endif; ?>

      <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($artista['nombre']) ?></h5>
        <p class="card-text"><strong>Lugar de nacimiento:</strong> <?= htmlspecialchars($artista['lugar_nacimiento']) ?></p>
        <p class="card-text"><strong>Año de nacimiento:</strong> <?= (int)$artista['anio_nacimiento'] ?></p>
        <p class="card-text"><strong>Nacionalidad:</strong> <?= htmlspecialchars($artista['nacionalidad']) ?></p>
        <p class="card-text"><strong>Estilo principal:</strong> <?= htmlspecialchars($artista['estilo_principal']) ?></p>

        <?php if (!empty($artista['biografia'])): ?>
          <p class="card-text mt-2"><?= nl2br(htmlspecialchars($artista['biografia'])) ?></p>
        <?php endif; ?>

        <div class="text-center mt-3">
          <a href="index.php" class="btn btn-outline-secondary btn-sm">Volver al inicio</a>
          <a href="obra.php" class="btn btn-outline-primary btn-sm ms-2">Jugar Obra del Día</a>
        </div>
      </div>
    </div>
  `;
}


// Cargar datos para autocompletado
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

document.addEventListener("DOMContentLoaded", async () => {
    await cargarDatos();
    autocompletar(document.getElementById("respuesta"), datos.artistas);
});

document.getElementById('btnResponder').addEventListener('click', () => {
    const respuesta = document.getElementById('respuesta').value.trim();
    const intentosPrevios = parseInt(localStorage.getItem('intentos_artista') || "0");

    fetch('verificar_artista.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ respuesta, intento: intentosPrevios + 1 })
    })
    .then(r => r.text())
    .then(html => {
        document.getElementById('resultado').innerHTML = html;

        if (html.includes('¡Correcto!')) {
            localStorage.setItem('artista_jugado', fechaHoy);
            localStorage.removeItem('intentos_artista');
            document.getElementById('btnResponder').disabled = true;
        } else {
            localStorage.setItem('intentos_artista', intentosPrevios + 1);

            if (intentosPrevios + 1 >= 3) {
                localStorage.setItem('artista_jugado', fechaHoy);
                document.getElementById('btnResponder').disabled = true;
            }
        }
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Contador regresivo hasta medianoche
function actualizarCuentaAtras() {
    const ahora = new Date();
    const mañana = new Date();

    // Siguiente medianoche
    mañana.setHours(24, 0, 0, 0);

    const diff = mañana - ahora;

    // Convertir milisegundos a h / m / s
    const h = Math.floor(diff / (1000 * 60 * 60));
    const m = Math.floor((diff / (1000 * 60)) % 60);
    const s = Math.floor((diff / 1000) % 60);

    document.getElementById("cuentaAtras").textContent =
        `Próximo reto en: ${h}h ${m}m ${s}s`;
}

// Actualizar cada segundo
setInterval(actualizarCuentaAtras, 1000);
actualizarCuentaAtras();
</script>

</body>
</html>
