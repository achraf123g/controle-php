<?php
// supprimer.php — Suppression d'un livre

require_once 'connexion.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Vérifier que le livre existe
$stmt = $pdo->prepare('SELECT id FROM livres WHERE id = :id');
$stmt->execute(['id' => $id]);
$livre = $stmt->fetch();

if (!$livre) {
    header('Location: index.php');
    exit;
}

// Suppression
$stmt = $pdo->prepare('DELETE FROM livres WHERE id = :id');
$stmt->execute(['id' => $id]);

header('Location: index.php?msg=deleted');
exit;
