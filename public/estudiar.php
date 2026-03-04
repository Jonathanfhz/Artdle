<?php
require_once __DIR__ . '/../lib/db.php';

$pdo = db();

// Cargar artistas
$artistas = $pdo->query("SELECT id_artista, nombre FROM artistas ORDER BY nombre ASC")->fetchAll();

// Cargar estilos
$estilos = $pdo->query("SELECT id_estilo, nombre FROM estilos ORDER BY nombre ASC")->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modo Estudio | Artdle</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <h1 class="display-6">Modo Estudio</h1>
    <p class="text-muted">Selecciona las opciones para comenzar tu estudio.</p>
  </div>

  <form action="estudiar_juego.php" method="GET" class="mx-auto bg-white p-4 shadow rounded" style="max-width:600px;">

    <!-- ARTISTA -->
    <div class="mb-3">
      <label class="form-label">Artista</label>
      <select name="artista" class="form-select">
        <option value="">Todos los artistas</option>
        <?php foreach ($artistas as $a): ?>
          <option value="<?= $a['id_artista'] ?>"><?= htmlspecialchars($a['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- ESTILO -->
    <div class="mb-3">
      <label class="form-label">Estilo</label>
      <select name="estilo" class="form-select">
        <option value="">Todos los estilos</option>
        <?php foreach ($estilos as $e): ?>
          <option value="<?= $e['id_estilo'] ?>"><?= htmlspecialchars($e['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <button class="btn btn-primary w-100 mt-3">Comenzar Estudio</button>

  </form>

</main>

</body>
</html>
