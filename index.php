<?php
require_once __DIR__ . '/config.php';
$pdo = getConnexion();

$pdo->exec("CREATE TABLE IF NOT EXISTS formation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    groupe VARCHAR(50),
    photo VARCHAR(255),
    languages TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST["nom"] ?? "";
    $prenom = $_POST["prenom"] ?? "";
    $groupe = $_POST["groupe"] ?? "";
    $languages = isset($_POST["language"]) ? implode(',', $_POST["language"]) : "";

    $photoName = "default.png";
    if (!empty($_FILES["photo"]["name"])) {
        if (!is_dir('uploads'))
            mkdir('uploads', 0777, true);
        $photoName = time() . "_" . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], "uploads/" . $photoName);
    }

    $stmt = $pdo->prepare("INSERT INTO formation (nom, prenom, groupe, photo, languages) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $groupe, $photoName, $languages]);

    header("Location: index.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM formation ORDER BY id DESC");
$stagiaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion Stagiaires</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card p-4">
                    <h4 class="mb-4 text-primary">Ajouter un Stagiaire</h4>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <input type="text" name="nom" class="form-control" placeholder="Nom" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="prenom" class="form-control" placeholder="Prénom" required>
                        </div>
                        <div class="mb-3">
                            <select name="groupe" class="form-select">
                                <option value="dev101">dev 101</option>
                                <option value="dev102">dev 102</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Photo de profil</label>
                            <input type="file" name="photo" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Langages (Maintenez Ctrl)</label>
                            <select name="language[]" class="form-select" multiple style="height: 100px;">
                                <option value="php">PHP</option>
                                <option value="html">HTML</option>
                                <option value="css">CSS</option>
                                <option value="sql">SQL</option>
                                <option value="js">JS</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Ajouter au groupe</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card p-4">
                    <h4 class="mb-4 text-secondary">Liste des Stagiaires</h4>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Profil</th>
                                    <th>Nom & Prénom</th>
                                    <th>Groupe</th>
                                    <th>Langages</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stagiaires as $s): ?>
                                    <tr>
                                        <td>
                                            <img src="uploads/<?= htmlspecialchars($s['photo'] ?: 'default.png') ?>"
                                                class="img-thumbnail-custom border">
                                        </td>
                                        <td>
                                            <span class="fw-bold"><?= htmlspecialchars(strtoupper($s['nom'])) ?></span><br>
                                            <span class="text-muted small"><?= htmlspecialchars($s['prenom']) ?></span>
                                        </td>
                                        <td><span
                                                class="badge bg-info text-dark"><?= htmlspecialchars($s['groupe']) ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $langs = explode(',', $s['languages']);
                                            foreach ($langs as $l):
                                                if ($l): ?>
                                                    <span class="badge border text-dark fw-normal"><?= $l ?></span>
                                                <?php endif; endforeach; ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="modifier.php?id=<?= $s['id'] ?>"
                                                class="btn btn-sm btn-outline-warning">Modifier</a>
                                            <a href="supprimer.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Supprimer ?')">Supprimer</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>