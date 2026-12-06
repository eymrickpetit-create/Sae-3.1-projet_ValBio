<?php
require_once __DIR__ . '/../Classes/autoload.php';
session_start();

if (isset($_SESSION['state']) && $_SESSION['role']==='admin' && $_SESSION['state'] === true) {

}else {
    header('Location: login.php');
    exit();
}

if (!isset($_POST['NoAnalyse'])) {
    header('Location: DonneAnalyse.php');
    exit();
}

$error = '';
$dao = new AnalyseDAO(Bd::getInstance());
$lettres = $dao->getLettres();
$prelevements = $dao->getPrelevements();
$idsPrel = array_map('intval', array_column($prelevements, 'NoPrel'));

try {
    $analyse = $dao->getOne($_POST['NoAnalyse']);
} catch (OutOfBoundsException $e) {
    header('Location: DonneAnalyse.php');
    exit();
}

if (isset($_POST['valider'])) {
    $nom    = trim($_POST['NomAnalyse'] ?? '');
    $code   = trim($_POST['CodeAnalyse'] ?? '');
    $t1     = trim($_POST['Titre1Analyse'] ?? '');
    $t2     = trim($_POST['Titre2Analyse'] ?? '');
    $val    = trim($_POST['ValAnanlyse'] ?? '');
    $lettre = trim($_POST['NomLettre'] ?? '');
    $noPrel = trim($_POST['NoPrel'] ?? '');

    if ($nom === '' || strlen($nom) > 50) {
        $error = "le nom est obligatoire (50 caractères maximum)";
    } elseif (!ctype_digit($code)) {
        $error = "le code analyse doit etre un nombre entier";
    } elseif ($t1 === '' || strlen($t1) > 50 || strlen($t2) > 50) {
        $error = "le titre 1 est obligatoire (50 caractères maximum par titre)";
    } elseif (!ctype_digit($val)) {
        $error = "la valeur doit etre un nombre entier";
    } elseif (!in_array($lettre, $lettres, true)) {
        $error = "lettre tarif invalide";
    } elseif (!in_array((int)$noPrel, $idsPrel, true)) {
        $error = "type de prelevement invalide";
    } else {
        // Le code ne doit pas déjà appartenir à une AUTRE analyse
        $doublon = false;
        try {
            $existante = $dao->getOneByCode((int)$code);
            $doublon = ((int)$existante->NoAnalyse !== (int)$_POST['NoAnalyse']);
        } catch (OutOfBoundsException $e) {
            // code libre
        }

        if ($doublon) {
            $error = "Une autre analyse utilise deja ce code";
        } else {
            $modif = new Analyse([
                'NoAnalyse'     => (int)$_POST['NoAnalyse'],
                'NomAnalyse'    => $nom,
                'CodeAnalyse'   => (int)$code,
                'Titre1Analyse' => $t1,
                'Titre2Analyse' => $t2 === '' ? null : $t2,
                'ValAnanlyse'   => (int)$val,
                'NomLettre'     => $lettre,
                'NoPrel'        => (int)$noPrel,
            ]);
            $dao->update($modif);
            header('Location: DonneAnalyse.php');
            exit();
        }
    }

    // En cas d'erreur, on réaffiche ce que l'utilisateur a saisi
    $analyse = new Analyse([
        'NoAnalyse' => $_POST['NoAnalyse'], 'NomAnalyse' => $nom, 'CodeAnalyse' => $code,
        'Titre1Analyse' => $t1, 'Titre2Analyse' => $t2, 'ValAnanlyse' => $val,
        'NomLettre' => $lettre, 'NoPrel' => $noPrel,
    ]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <link rel="stylesheet" type="text/css" href="../ValBio_gestion.css"/>
    <title>modification données <?= htmlspecialchars($analyse->getNom()) ?></title>
</head>

<body>

    <nav id=top>
        <div id=logo>
            <form method="post" action="ChooseDashBoard.php">
                <button type="submit">
                    <img src="../img/valBioFull.png" alt ="logo valbio" id=logoHPage>
                </button>
            </form>
        </div>
        <div id=le_vide></div>
        <div id=user>
            <?= htmlspecialchars($_SESSION['nomU']); ?>
            <img src="../img/logo_user.webp" alt ="logo user" id=logopersonnel>
        </div>
    </nav>

    <div class="barre_gauche">
        <form method="post" >
            <!-- planning en suspens : <button type="submit" formaction="planningAdmin.php">
                <span>Planning</span><br>
                Accéder au planning complet
            </button>
            <br> -->
            <button type="submit" formaction="AdministrationBd.php">
                <span>Base de données</span><br>
                Accéder aux modifications des données
            </button>
        </form>
    </div>

    <nav class="mainModif">
        <form method="post">
            <input type="hidden" name="NoAnalyse" value="<?= htmlspecialchars($_POST['NoAnalyse']) ?>">

            <label for="NomAnalyse">Nom :</label>
            <input type="text" id="NomAnalyse" name="NomAnalyse" required maxlength="50"
                   value="<?= htmlspecialchars($analyse->getNom()) ?>">

            <label for="CodeAnalyse">Code analyse :</label>
            <input type="number" id="CodeAnalyse" name="CodeAnalyse" required min="0"
                   value="<?= htmlspecialchars($analyse->getCode()) ?>">

            <label for="Titre1Analyse">Titre 1 :</label>
            <input type="text" id="Titre1Analyse" name="Titre1Analyse" required maxlength="50"
                   value="<?= htmlspecialchars($analyse->getTitre1()) ?>">

            <label for="Titre2Analyse">Titre 2 (facultatif) :</label>
            <input type="text" id="Titre2Analyse" name="Titre2Analyse" maxlength="50"
                   value="<?= htmlspecialchars($analyse->getTitre2()) ?>">

            <label for="ValAnanlyse">Valeur :</label>
            <input type="number" id="ValAnanlyse" name="ValAnanlyse" required min="0"
                   value="<?= htmlspecialchars($analyse->getVal()) ?>">

            <label for="NomLettre">Lettre tarif :</label>
            <select id="NomLettre" name="NomLettre" required>
                <?php foreach ($lettres as $l): ?>
                    <option value="<?= htmlspecialchars($l) ?>" <?= $analyse->getLettre() === $l ? 'selected' : '' ?>>
                        <?= htmlspecialchars($l) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="NoPrel">Type de prélèvement :</label>
            <select id="NoPrel" name="NoPrel" required>
                <?php foreach ($prelevements as $p): ?>
                    <option value="<?= htmlspecialchars($p['NoPrel']) ?>" <?= (string)$analyse->getNoPrel() === (string)$p['NoPrel'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" name="valider">Valider modifications</button>
            <p><?= htmlspecialchars($error) ?></p>
        </form>
    </nav>

    <nav id=bottom>
        <div id=logo></div>
            <p>
                Paramètres de l'application
            </p>
        <div id=le_vide></div>
        <form method="post" action="logout.php" id="deco">
            <button type="submit">Déconnexion</button>
        </form>
    </nav>
</body>
</html>
