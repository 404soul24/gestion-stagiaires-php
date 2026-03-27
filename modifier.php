<?php
require_once __DIR__ . '/config.php';
$pdo = getConnexion();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM formation WHERE id = ?");
$stmt->execute([$id]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$s) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST["nom"] ?? "";
    $prenom = $_POST["prenom"] ?? "";
    $groupe = $_POST["groupe"] ?? "";
    $languages = isset($_POST["language"]) ? implode(',', $_POST["language"]) : "";
    $photoName = $s['photo'];

    if (!empty($_FILES["photo"]["name"])) {
        if (!empty($s['photo']) && file_exists("uploads/" . $s['photo']))
            unlink("uploads/" . $s['photo']);
        $photoName = time() . "_" . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], "uploads/" . $photoName);
    }

    $stmt = $pdo->prepare("UPDATE formation SET nom=?, prenom=?, groupe=?, photo=?, languages=? WHERE id=?");
    $stmt->execute([$nom, $prenom, $groupe, $photoName, $languages, $id]);
    header("Location: index.php");
    exit;
}
$selectedLangs = explode(',', $s['languages']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow p-4">
                    <h3 class="mb-4">Modifier le stagiaire</h3>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col"><input type="text" name="nom" class="form-control"
                                    value="<?= htmlspecialchars($s['nom']) ?>" required></div>
                            <div class="col"><input type="text" name="prenom" class="form-control"
                                    value="<?= htmlspecialchars($s['prenom']) ?>" required></div>
                        </div>
                        <div class="mb-3">
                            <select name="groupe" class="form-select">
                                <option value="dev101" <?= $s['groupe'] == 'dev101' ? 'selected' : '' ?>>dev 101</option>
                                <option value="dev102" <?= $s['groupe'] == 'dev102' ? 'selected' : '' ?>>dev 102</option>
                            </select>
                        </div>
                        <div class="mb-3 d-flex align-items-center">
                            <img src="uploads/<?= htmlspecialchars($s['photo']) ?>" width="60"
                                class="rounded me-3 border">
                            <input type="file" name="photo" class="form-control">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Langages</label>
                            <select name="language[]" class="form-select" multiple style="height: 120px;">
                                <?php foreach (['php', 'html', 'css', 'sql', 'js'] as $opt): ?>
                                    <option value="<?= $opt ?>" <?= in_array($opt, $selectedLangs) ? 'selected' : '' ?>>
                                        <?= strtoupper($opt) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-light border">Annuler</a>
                            <button type="submit" class="btn btn-success px-4">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>