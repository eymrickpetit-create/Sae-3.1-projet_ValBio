<?php
require_once __DIR__ . '/../Classes/autoload.php';
session_start();
 
// Accès réservé aux utilisateurs connectés : admin, secrétaire ou chercheur
if (empty($_SESSION['state']) || !in_array($_SESSION['role'], ['admin', 'secretaire', 'chercheur'], true)) {
    header('Location: login.php');
    exit();
}
$estAdmin = ($_SESSION['role'] === 'admin');
$voitTousLesChercheurs = in_array($_SESSION['role'], ['admin', 'secretaire'], true);
 
$dao = new PlanningDAO(Bd::getInstance());
 
// Date choisie (aujourd'hui par défaut)
$d = DateTime::createFromFormat('Y-m-d', $_GET['date'] ?? '');
$date = ($d && $d->format('Y-m-d') === $_GET['date']) ? $_GET['date'] : date('Y-m-d'); // verif bon format de date
 
// Chercheur : choisi par l'admin / la secrétaire, ou le chercheur connecté
if ($voitTousLesChercheurs) {
    $chercheurs = $dao->getChercheurs();
    $idChercheur = (int) ($_GET['chercheur'] ?? ($chercheurs[0]['NoChercheur'] ?? 0));
} else {
    $idChercheur = (int) ($_SESSION['noChercheur'] ?? 0);
}
 
$analyses = $dao->getAnalyses($idChercheur, $date);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <link rel="stylesheet" type="text/css" href="../ValBio_gestion.css"/>
    <title>Planning</title>
</head>
 
<body>
 
    <nav id="top">
        <div id="logo">
            <form method="post" action="ChooseDashBoard.php">
                <button type="submit">
                    <img src="../img/valBioFull.png" alt="logo valbio" id="logoHPage">
                </button>
            </form>
        </div>
        <div id="le_vide"></div>
        <div id="user">
            <?= htmlspecialchars($_SESSION['nomU']) ?>
            <img src="../img/logo_user.webp" alt="logo user" id="logopersonnel">
        </div>
    </nav>
 
    <?php if ($estAdmin): ?>
    <div class="barre_gauche">
        <form method="post">
            <button type="submit" formaction="planning.php">
                <span>Planning</span><br>
                Accéder au planning complet
            </button> <br>
 
            <button type="submit" formaction="AdministrationBd.php">
                <span>Base de données</span><br>
                Accéder aux modifications des données
            </button>
        </form>
    </div>
    <?php endif; ?>
 
    <nav class="centraladminbd">
        <h3>Planning du <?= date('d/m/Y', strtotime($date)) ?></h3>
 
        <form method="get">
            <?php if ($voitTousLesChercheurs): ?>
                <label>Chercheur
                    <select name="chercheur">
                        <?php foreach ($chercheurs as $c): ?>
                            <option value="<?= (int) $c['NoChercheur'] ?>"
                                <?= (int) $c['NoChercheur'] === $idChercheur ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['NomCher']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>
 
            <label>Date
                <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
            </label>
            <input type="submit" value="afficher">
        </form>
        <br>
 
        <div class="journee">
            <?php if (empty($analyses)): ?>
                <p>Aucune analyse prévue ce jour.</p>
            <?php endif; ?>
 
            <?php foreach ($analyses as $a): ?>
                <div class="tache">
                    <strong><?= htmlspecialchars($a['NomAnalyse']) ?></strong><br>
                    Examen n°<?= (int) $a['NoExamen'] ?>
                    — <?= htmlspecialchars($a['PrenomPa'] . ' ' . $a['NomPa']) ?>
                </div>
            <?php endforeach; ?>
        </div>
 
        <?php if ($estAdmin): ?>
            <br>
            <!-- Bouton visible uniquement par l'admin -->
            <form method="get" action="ModifierPlanning.php">
                <input type="hidden" name="chercheur" value="<?= $idChercheur ?>">
                <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
                <input type="submit" value="modifier le planning">
            </form>
        <?php endif; ?>
    </nav>
 
    <nav id="bottom">
        <div id="logo"></div>
        <p>
            Paramètres de l'application
        </p>
        <div id="le_vide"></div>
    </nav>
</body>
</html>
 