<?php
// index.php — Affichage de tous les livres

require_once 'connexion.php';

// Message flash
$message = '';
$msgType = '';
if (isset($_GET['msg'])) {
    $msgs = [
        'added'   => ['✅ Livre ajouté avec succès !', 'success'],
        'updated' => ['✅ Livre modifié avec succès !', 'success'],
        'deleted' => ['🗑️ Livre supprimé avec succès !', 'success'],
    ];
    if (isset($msgs[$_GET['msg']])) {
        [$message, $msgType] = $msgs[$_GET['msg']];
    }
}

// Récupérer les livres
$stmt = $pdo->query('SELECT * FROM livres ORDER BY id DESC');
$livres = $stmt->fetchAll();

// Stats
$total     = count($livres);
$totalQte  = array_sum(array_column($livres, 'quantite'));
$categories = count(array_unique(array_column($livres, 'categorie')));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚 Bibliothèque Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📚 Biblio<span>Manager</span></h1>
    <nav>
        <a href="index.php" class="active">🏠 Accueil</a>
        <a href="ajouter.php" class="btn-add">+ Ajouter un livre</a>
    </nav>
</header>

<main>

    <?php if ($message): ?>
        <div class="alert alert-<?= $msgType ?>"><?= $message ?></div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon blue">📖</div>
            <div class="stat-info">
                <p>Total titres</p>
                <h3><?= $total ?></h3>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">📦</div>
            <div class="stat-info">
                <p>Exemplaires</p>
                <h3><?= $totalQte ?></h3>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gold">🏷️</div>
            <div class="stat-info">
                <p>Catégories</p>
                <h3><?= $categories ?></h3>
            </div>
        </div>
    </div>

    <!-- Table des livres -->
    <div class="card">
        <div class="card-title">📋 Liste des livres</div>

        <?php if (empty($livres)): ?>
            <div class="empty-state">
                <div class="icon">📭</div>
                <p>Aucun livre enregistré pour le moment.</p>
                <a href="ajouter.php" class="btn btn-primary">+ Ajouter le premier livre</a>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Catégorie</th>
                            <th>Année</th>
                            <th>Quantité</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($livres as $livre): ?>
                        <tr>
                            <td><?= htmlspecialchars($livre['id']) ?></td>
                            <td><strong><?= htmlspecialchars($livre['titre']) ?></strong></td>
                            <td><?= htmlspecialchars($livre['auteur']) ?></td>
                            <td><span class="badge"><?= htmlspecialchars($livre['categorie']) ?></span></td>
                            <td><?= htmlspecialchars($livre['annee']) ?></td>
                            <td><span class="badge badge-qty"><?= htmlspecialchars($livre['quantite']) ?></span></td>
                            <td>
                                <div class="actions-cell">
                                    <a href="modifier.php?id=<?= $livre['id'] ?>" class="btn btn-edit">✏️ Modifier</a>
                                    <a href="supprimer.php?id=<?= $livre['id'] ?>"
                                       class="btn btn-delete"
                                       onclick="return confirm('Supprimer ce livre ?')">🗑️ Supprimer</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</main>

<footer>
    &copy; <?= date('Y') ?> Bibliothèque Manager — MIAGE Casablanca
</footer>

</body>
</html>
