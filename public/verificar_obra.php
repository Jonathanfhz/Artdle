<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/daily.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$artistaInput = trim($_POST['artista'] ?? '');
$anioInput    = trim($_POST['anio'] ?? '');
$estiloInput  = trim($_POST['estilo'] ?? '');

$obra = getDailyArtwork();
if (!$obra) {
    echo '<div class="alert alert-danger">No se ha podido cargar la obra de hoy. Inténtalo de nuevo más tarde.</div>';
    exit;
}

$pdo = db();

// Nombre real del artista
$stmt = $pdo->prepare("SELECT nombre FROM artistas WHERE id_artista = ?");
$stmt->execute([$obra['artista_id']]);
$nombreRealArtista = $stmt->fetchColumn() ?: '';

// Nombre real del estilo
$stmt = $pdo->prepare("SELECT nombre FROM estilos WHERE id_estilo = ?");
$stmt->execute([$obra['estilo_id']]);
$nombreRealEstilo = $stmt->fetchColumn() ?: '';

$aciertos = [];

// Comparaciones
if ($artistaInput !== '' && mb_strtolower($artistaInput) === mb_strtolower($nombreRealArtista)) {
    $aciertos[] = 'artista';
}
if ($anioInput !== '' && (int)$anioInput === (int)$obra['anio']) {
    $aciertos[] = 'año';
}
if ($estiloInput !== '' && mb_strtolower($estiloInput) === mb_strtolower($nombreRealEstilo)) {
    $aciertos[] = 'estilo';
}

// CASO: acierto completo
if (count($aciertos) === 3) {
    ?>
    <div class="card mx-auto" style="max-width: 700px;">
      <img src="<?= htmlspecialchars($obra['imagen_url']) ?>" class="card-img-top" alt="Obra del día">
      <div class="card-body">
        <h5 class="card-title mb-3">
          <?= htmlspecialchars($obra['titulo']) ?> (<?= (int)$obra['anio'] ?>)
        </h5>

        <p class="card-text mb-1"><strong>Artista:</strong> <?= htmlspecialchars($nombreRealArtista) ?></p>
        <p class="card-text mb-1"><strong>Estilo:</strong> <?= htmlspecialchars($nombreRealEstilo) ?></p>
        <p class="card-text mb-1"><strong>Museo:</strong> <?= htmlspecialchars($obra['museo']) ?></p>
        <p class="card-text mb-1"><strong>Licencia:</strong> <?= htmlspecialchars($obra['licencia']) ?></p>

        <div class="alert alert-success mt-3 text-center">
          <strong>¡Correcto!</strong> Has adivinado artista, año y estilo.
        </div>

        <div class="text-center mt-3">
          <a href="index.php" class="btn btn-outline-secondary btn-sm">Volver al inicio</a>
          <a href="artista.php" class="btn btn-outline-primary btn-sm ms-2">Probar Artista del Día</a>
        </div>
      </div>
    </div>
    <?php
    exit;
}

// CASO: aciertos parciales o fallo
$textoAciertos = empty($aciertos)
    ? 'ningún campo'
    : implode(', ', $aciertos);
?>
<div class="alert alert-warning text-center">
  Has acertado: <strong><?= htmlspecialchars($textoAciertos) ?></strong>.<br>
  La obra se ha revelado un poco más. ¡Sigue intentándolo!
</div>
