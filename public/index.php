<?php require_once __DIR__ . '/../lib/db.php'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Artdle</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link rel="icon" href="assets/img/palette.ico" type="image/x-icon">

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
      <h1 class="display-6">Bienvenido a Artdle</h1>
      <p class="text-muted">Versión base instalada correctamente.</p>
    </div>

    <?php
      try {
        $pdo = db();
        $count = $pdo->query('SELECT COUNT(*) AS c FROM obras')->fetch()['c'] ?? 0;
        echo '<div class="alert alert-success">Conexión correcta. Obras en BD: <b>' . (int)$count . '</b></div>';
      } catch (Throwable $e) {
        echo '<div class="alert alert-danger">Error de conexión: ' . htmlspecialchars($e->getMessage()) . '</div>';
      }
    ?>

    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center mt-4">
      <a href="obra.php" class="btn btn-primary btn-lg px-4">Jugar: Obra del día</a>
      <a href="artista.php" class="btn btn-outline-secondary btn-lg px-4">Jugar: Artista del día</a>
    </div>
  </main>

  <footer class="text-center text-muted py-4">
    <small>© 2025 Artdle — Proyecto DAW</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
