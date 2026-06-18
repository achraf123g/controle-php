<?php
// ajouter.php — Ajout d'un livre

require_once 'connexion.php';

$errors = [];
$data   = ['titre' => '', 'auteur' => '', 'categorie' => '', 'annee' => date('Y'), 'quantite' => 1];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération et nettoyage des données
    $data['titre']     = trim($_POST['titre']    ?? '');
    $data['auteur']    = trim($_POST['auteur']   ?? '');
    $data['categorie'] = trim($_POST['categorie'] ?? '');
    $data['annee']     = (int)($_POST['annee']    ?? 0);
    $data['quantite']  = (int)($_POST['quantite'] ?? 0);

    // Validation
    if (empty($data['titre']))     $errors[] = 'Le titre est obligatoire.';
    if (empty($data['auteur']))    $errors[] = 'L\'auteur est obligatoire.';
    if (empty($data['categorie'])) $errors[] = 'La catégorie est obligatoire.';
    if ($data['annee'] < 1000 || $data['annee'] > (int)date('Y') + 1)
        $errors[] = 'Année invalide.';
    if ($data['quantite'] < 0)    $errors[] = 'La quantité ne peut pas être négative.';

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO livres (titre, auteur, categorie, annee, quantite)
             VALUES (:titre, :auteur, :categorie, :annee, :quantite)'
        );
        $stmt->execute($data);
        header('Location: index.php?msg=added');
        exit;
    }
}

$categories = ['Roman', 'Informatique', 'Science', 'Histoire', 'Fantasy', 'Philosophie', 'Classique', 'Autre'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un livre — BiblioManager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📚 Biblio<span>Manager</span></h1>
    <nav>
        <a href="index.php">🏠 Accueil</a>
        <a href="ajouter.php" class="active btn-add">+ Ajouter un livre</a>
    </nav>
</header>

<main>
    <div class="card">
        <div class="card-title">➕ Ajouter un nouveau livre</div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $e): ?><div>⚠️ <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="ajouter.php" novalidate>
            <div class="form-grid">

                <div class="form-group full">
                    <label for="titre">Titre du livre</label>
                    <input type="text" id="titre" name="titre"
                           value="<?= htmlspecialchars($data['titre']) ?>"
                           placeholder="Ex : Le Petit Prince" required>
                </div>

                <div class="form-group">
                    <label for="auteur">Auteur</label>
                    <input type="text" id="auteur" name="auteur"
                           value="<?= htmlspecialchars($data['auteur']) ?>"
                           placeholder="Nom de l'auteur" required>
                </div>

                <div class="form-group">
                    <label for="categorie">Catégorie</label>
                    <select id="categorie" name="categorie" required>
                        <option value="">-- Choisir une catégorie --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= $data['categorie'] === $cat ? 'selected' : '' ?>>
                                <?= $cat ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="annee">Année de publication</label>
                    <input type="number" id="annee" name="annee"
                           value="<?= $data['annee'] ?>"
                           min="1000" max="<?= date('Y') + 1 ?>" required>
                </div>

                <div class="form-group">
                    <label for="quantite">Quantité disponible</label>
                    <input type="number" id="quantite" name="quantite"
                           value="<?= $data['quantite'] ?>"
                           min="0" required>
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Enregistrer le livre</button>
                <a href="index.php" class="btn btn-cancel">✖ Annuler</a>
            </div>
        </form>
    </div>
</main>

<footer>
    &copy; <?= date('Y') ?> Bibliothèque Manager — MIAGE Casablanca
</footer>

</body>
</html>
