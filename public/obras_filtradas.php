<?php
require_once __DIR__ . '/../lib/db.php';

header("Content-Type: application/json; charset=utf-8");

$pdo = db();

$artista = $_GET['artista'] ?? '';
$estilo = $_GET['estilo'] ?? '';

// Base query
$sql = "SELECT 
  o.id_obra,
  o.titulo,
  o.anio,
  o.imagen_url,
  o.museo,
  o.licencia,
  a.nombre AS artista_nombre,
  a.id_artista,
  e.nombre AS estilo_nombre,
  e.id_estilo
FROM obras o
JOIN artistas a ON o.artista_id = a.id_artista
JOIN estilos e ON o.estilo_id = e.id_estilo
WHERE 1 = 1";

// Filtros dinámicos
$params = [];

if ($artista !== "") {
    $sql .= " AND o.artista_id = ?";
    $params[] = $artista;
}

if ($estilo !== "") {
    $sql .= " AND o.estilo_id = ?";
    $params[] = $estilo;
}

// Orden aleatorio
$sql .= " ORDER BY RAND()";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$obras = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($obras, JSON_UNESCAPED_UNICODE);
