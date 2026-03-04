<?php
require_once __DIR__ . '/../lib/db.php';

$pdo = db();

// Obtener artistas
$artistas = $pdo->query("SELECT nombre FROM artistas ORDER BY nombre ASC")
                ->fetchAll(PDO::FETCH_COLUMN);

// Obtener estilos
$estilos = $pdo->query("SELECT nombre FROM estilos ORDER BY nombre ASC")
               ->fetchAll(PDO::FETCH_COLUMN);

// Obtener años de las obras (corregido)
$anios = $pdo->query("SELECT DISTINCT anio FROM obras ORDER BY anio ASC")
             ->fetchAll(PDO::FETCH_COLUMN);

echo json_encode([
    'artistas' => $artistas,
    'estilos'  => $estilos,
    'anios'    => $anios
], JSON_UNESCAPED_UNICODE);

