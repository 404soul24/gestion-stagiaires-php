<?php
require_once __DIR__ . '/config.php';
$pdo = getConnexion();

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT photo FROM formation WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $stagiaire = $stmt->fetch();

    if ($stagiaire) {
        if (!empty($stagiaire['photo']) && $stagiaire['photo'] !== 'default.png' && file_exists("uploads/" . $stagiaire['photo'])) {
            unlink("uploads/" . $stagiaire['photo']);
        }
        $stmt = $pdo->prepare("DELETE FROM formation WHERE id = ?");
        $stmt->execute([$_GET['id']]);
    }
}
header("Location: index.php");
exit;
?>