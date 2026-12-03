<?php
require_once __DIR__ . '/../Classes/autoload.php';
session_start();
 
// Page réservée à l'administrateur
if (empty($_SESSION['state']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
 
$dao = new PlanningDAO(Bd::getInstance());
$chercheurs = $dao->getChercheurs();
 
// Les valeurs viennent du POST (actions) ou du GET (affichage)
$in = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : $_GET;
 
$d = DateTime::createFromFormat('Y-m-d', $in['date'] ?? '');
$date = ($d && $d->format('Y-m-d') === $in['date']) ? $in['date'] : date('Y-m-d');
$idChercheur = (int) ($in['chercheur'] ?? ($chercheurs[0]['NoChercheur'] ?? 0));
 
// ---- Actions : affecter ou retirer, puis on recharge la page ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $idChercheur > 0) {
 
    if (isset($_POST['retirer'])) {
        $dao->retirer((int) $_POST['retirer']);
    }
 
    if (isset($_POST['affecter'])) {
        // chaque case cochée a pour valeur "NoExamen-NoAnalyse"
        foreach ((array) ($_POST['analyses'] ?? []) as $valeur) {
            $parts = explode('-', (string) $valeur);
            if (count($parts) === 2) {
                $dao->affecter($idChercheur, (int) $parts[0], (int) $parts[1], $date);
            }
        }
    }
 
    header('Location: modifierPlanning.php?chercheur=' . $idChercheur . '&date=' . $date);
    exit();
}
 
// ---- Données à afficher ----
$dejaPrevues = $dao->getAnalyses($idChercheur, $date);
$aAffecter   = $dao->getAAffecter();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <link rel="stylesheet" type="text/css" href="../ValBio_gestion.css"/>
    <title>Modifier le planning</title>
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
 
    <nav class="centraladminbd">
        <h3>Modifier le planning du <?= date('d/m/Y', strtotime($date)) ?></h3>
 
        <!-- Choix du chercheur et du jour à modifier -->
        <form method="get">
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
            <label>Date
                <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
            </label>
            <input type="submit" value="afficher">
        </form>
        <br>
 
        <!-- 1. Ce qui est déjà prévu ce jour-là -->
        <h4>Déjà prévu ce jour</h4>
        <div class="journee">
            <?php if (empty($dejaPrevues)): ?>
                <p>Aucune analyse prévue ce jour.</p>
            <?php endif; ?>
 
            <?php foreach ($dejaPrevues as $a): ?>
                <div class="tache">
                    <strong><?= htmlspecialchars($a['NomAnalyse']) ?></strong><br>
                    Examen n°<?= (int) $a['NoExamen'] ?>
                    — <?= htmlspecialchars($a['PrenomPa'] . ' ' . $a['NomPa']) ?>
 
                    <form method="post">
                        <input type="hidden" name="chercheur" value="<?= $idChercheur ?>">
                        <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
                        <button type="submit" name="retirer" value="<?= (int) $a['NoPlanning'] ?>">
                            retirer
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
        <br>
 
        <!-- 2. Les analyses qui n'ont encore aucun chercheur -->
        <h4>Analyses à affecter</h4>
        <form method="post">
            <input type="hidden" name="chercheur" value="<?= $idChercheur ?>">
            <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
 
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th>Analyse</th>
                        <th>Examen</th>
                        <th>Patient</th>
                        <th>Ordonnance du</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($aAffecter as $i => $a):
                        $id = 'a' . $i;
                        $valeur = (int) $a['NoExamen'] . '-' . (int) $a['NoAnalyse'];
                    ?>
                        <tr>
                            <td><input type="checkbox" name="analyses[]" id="<?= $id ?>" value="<?= $valeur ?>"></td>
                            <td><label for="<?= $id ?>"><?= htmlspecialchars($a['NomAnalyse']) ?></label></td>
                            <td><label for="<?= $id ?>">n°<?= (int) $a['NoExamen'] ?></label></td>
                            <td><label for="<?= $id ?>"><?= htmlspecialchars($a['PrenomPa'] . ' ' . $a['NomPa']) ?></label></td>
                            <td><label for="<?= $id ?>"><?= date('d/m/Y', strtotime($a['DateOrdonnance'])) ?></label></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
 
            <?php if (empty($aAffecter)): ?>
                <p>Toutes les analyses sont déjà affectées.</p>
            <?php else: ?>
                <br>
                <input type="submit" name="affecter" value="affecter les analyses cochées à ce chercheur pour ce jour">
            <?php endif; ?>
        </form>
        <br>
 
        <form method="get" action="planning.php">
            <input type="hidden" name="chercheur" value="<?= $idChercheur ?>">
            <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
            <input type="submit" value="retour au planning">
        </form>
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
 