<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/daily.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$respuesta = trim($_POST['respuesta'] ?? '');
$intento   = isset($_POST['intento']) ? (int)$_POST['intento'] : 1;

$artista = getDailyArtist();
if (!$artista) {
    echo '<div class="alert alert-danger">No se ha podido cargar el artista de hoy. Inténtalo de nuevo más tarde.</div>';
    exit;
}

$nombreReal = $artista['nombre'];
$esCorrecto = ($respuesta !== '' && mb_strtolower($respuesta) === mb_strtolower($nombreReal));

if ($esCorrecto) {
    ?>
    <div class="card mx-auto" style="max-width: 700px;">
      <?php if (!empty($artista['imagen_url'])): ?>
        <img src="<?= htmlspecialchars($artista['imagen_url']) ?>" class="card-img-top" alt="Retrato del artista">
      <?php endif; ?>
      <div class="card-body">
        <h5 class="card-title mb-3"><?= htmlspecialchars($artista['nombre']) ?></h5>
        <p class="card-text mb-1"><strong>Lugar de nacimiento:</strong> <?= htmlspecialchars($artista['lugar_nacimiento']) ?></p>
        <p class="card-text mb-1"><strong>Año de nacimiento:</strong> <?= (int)$artista['anio_nacimiento'] ?></p>
        <p class="card-text mb-1"><strong>Nacionalidad:</strong> <?= htmlspecialchars($artista['nacionalidad']) ?></p>
        <p class="card-text mb-1"><strong>Estilo principal:</strong> <?= htmlspecialchars($artista['estilo_principal']) ?></p>
        <?php if (!empty($artista['biografia'])): ?>
          <p class="card-text mt-2"><?= nl2br(htmlspecialchars($artista['biografia'])) ?></p>
        <?php endif; ?>

        <div class="alert alert-success mt-3 text-center">
          <strong>¡Correcto!</strong> Has adivinado el artista del día.
        </div>

        <div class="text-center mt-2">
          <a href="index.php" class="btn btn-outline-secondary btn-sm">Volver al inicio</a>
          <a href="obra.php" class="btn btn-outline-primary btn-sm ms-2">Probar Obra del Día</a>
        </div>
      </div>
    </div>
    <?php
} else {
    // Fallos con pistas y límite de intentos
    if ($intento >= 3) {
        // Has agotado intentos
        ?>
        <div class="card mx-auto" style="max-width: 700px;">
  <?php if (!empty($artista['imagen_url'])): ?>
    <img src="<?= htmlspecialchars($artista['imagen_url']) ?>" class="card-img-top" alt="Retrato del artista">
  <?php endif; ?>

  <div class="card-body">
    <h5 class="card-title mb-3"><?= htmlspecialchars($artista['nombre']) ?></h5>
    <p class="card-text"><strong>Lugar de nacimiento:</strong> <?= htmlspecialchars($artista['lugar_nacimiento']) ?></p>
    <p class="card-text"><strong>Año de nacimiento:</strong> <?= (int)$artista['anio_nacimiento'] ?></p>
    <p class="card-text"><strong>Nacionalidad:</strong> <?= htmlspecialchars($artista['nacionalidad']) ?></p>
    <p class="card-text"><strong>Estilo principal:</strong> <?= htmlspecialchars($artista['estilo_principal']) ?></p>

    <?php if (!empty($artista['biografia'])): ?>
      <p class="card-text mt-2"><?= nl2br(htmlspecialchars($artista['biografia'])) ?></p>
    <?php endif; ?>

    <div class="alert alert-danger mt-3 text-center">
      Has agotado tus intentos. El artista correcto era:
      <strong><?= htmlspecialchars($artista['nombre']) ?></strong>
    </div>

    <div class="text-center mt-2">
      <a href="index.php" class="btn btn-outline-secondary btn-sm">Volver al inicio</a>
      <a href="obra.php" class="btn btn-outline-primary btn-sm ms-2">Jugar Obra del Día</a>
    </div>
  </div>
</div>  

        <?php
    } else {
        // Pistas progresivas
        $pista = '';

        if ($intento === 1) {
            $pista = 'Pista: su nacionalidad es ' . htmlspecialchars($artista['nacionalidad']) . '.';
        } elseif ($intento === 2) {
            $pista = 'Pista: su estilo principal es ' . htmlspecialchars($artista['estilo_principal']) . '.';
        }

        ?>
        <div class="alert alert-warning text-center">
          Respuesta incorrecta. Te quedan <strong><?= 3 - $intento ?></strong> intento(s).<br>
          <?= $pista ?>
        </div>
        <?php
    }
}
