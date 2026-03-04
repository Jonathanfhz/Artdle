<?php
require_once __DIR__ . '/db.php';

/**
 * Devuelve una obra diferente cada día, según la fecha.
 * Se usa un hash determinista basado en la fecha actual.
 */
function getDailyArtwork(): ?array {
  $pdo = db();
  $rows = $pdo->query("SELECT * FROM obras ORDER BY id_obra ASC")->fetchAll();
  if (!$rows) return null;

  // Calcula el índice del día
  $today = date('Y-m-d');
  $hash = crc32($today);
  $index = $hash % count($rows);

  return $rows[$index];
}

/**
 * Devuelve el artista del día, calculado automáticamente por fecha.
 */
function getDailyArtist(): ?array {
  $pdo = db();
  $rows = $pdo->query("SELECT * FROM artistas ORDER BY id_artista ASC")->fetchAll();
  if (!$rows) return null;

  $today = date('Y-m-d');
  $hash = crc32('artist' . $today); // hash distinto para que no coincida con la obra
  $index = $hash % count($rows);

  return $rows[$index];
}
