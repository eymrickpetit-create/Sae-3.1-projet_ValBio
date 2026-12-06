<?php
require_once __DIR__ . '/../Classes/autoload.php';

session_start();
$error = '';

if (isset($_SESSION['state']) && $_SESSION['role']==='admin' && $_SESSION['state'] === true) {

}else {
    header('Location: login.php');
    exit();
}

$dao = new AnalyseDAO(Bd::getInstance());
$lettres = $dao->getLettres();
$prelevements = $dao->getPrelevements();
$idsPrel = array_column($prelevements, 'NoPrel');

// Valeurs réaffichées en cas d'erreur
$old = ['NomAnalyse' => '', 'CodeAnalyse' => '', 'Titre1Analyse' => '', 'Titre2Analyse' => '',
        'ValAnanlyse' => '', 'NomLettre' => '', 'NoPrel' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider'])) {
    foreach ($old as $k => $v) {
        $old[$k] = trim($_POST[$k] ?? '');
    }

    if ($old['NomAnalyse'] === '' || strlen($old['NomAnalyse']) > 50) {
        $error = "le nom est obligatoire (50 caractères maximum)";
    } elseif (!ctype_digit($old['CodeAnalyse'])) {
        $error = "le code analyse doit etre un nombre entier";
    } elseif ($old['Titre1Analyse'] === '' || strlen($old['Titre1Analyse']) > 50 || strlen($old['Titre2Analyse']) > 50) {
        $error = "le titre 1 est obligatoire (50 caractères maximum par titre)";
    } elseif (!ctype_digit($old['ValAnanlyse'])) {
        $error = "la valeur doit etre un nombre entier";
    } elseif (!in_array($old['NomLettre'], $lettres, true)) {
        $error = "lettre tarif invalide";
    } elseif (!in_array((int)$old['NoPrel'], array_map('intval', $idsPrel), true)) {
        $error = "type de prelevement invalide";
    } else {
        try {
            $dao->getOneByCode((int)$old['CodeAnalyse']);
            $error = 'Une analyse avec ce code existe deja';
        } catch (OutOfBoundsException $e) {
            $analyse = Analyse::creerFirst(
                $old['NomAnalyse'], (int)$old['CodeAnalyse'], $old['Titre1Analyse'],
                $old['Titre2Analyse'], (int)$old['ValAnanlyse'], $old['NomLettre'], (int)$old['NoPrel']
            );
            $dao->insert($analyse);
            header('Location: DonneAnalyse.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <link rel="stylesheet" type="text/css" href="../ValBio_gestion.css"/>
    <title>création d'une analyse</title>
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
            <input type="hidden">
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
            <label for="NomAnalyse">Nom de l'analyse :</label>
            <input type="text" id="NomAnalyse" name="NomAnalyse" required maxlength="50" autocomplete="off"
                   value="<?= htmlspecialchars($old['NomAnalyse']) ?>">

            <label for="CodeAnalyse">Code analyse (nombre) :</label>
            <input type="number" id="CodeAnalyse" name="CodeAnalyse" required min="0" autocomplete="off"
                   value="<?= htmlspecialchars($old['CodeAnalyse']) ?>">

            <label for="Titre1Analyse">Titre 1 :</label>
            <input type="text" id="Titre1Analyse" name="Titre1Analyse" required maxlength="50" autocomplete="off"
                   value="<?= htmlspecialchars($old['Titre1Analyse']) ?>">

            <label for="Titre2Analyse">Titre 2 (facultatif) :</label>
            <input type="text" id="Titre2Analyse" name="Titre2Analyse" maxlength="50" autocomplete="off"
                   value="<?= htmlspecialchars($old['Titre2Analyse']) ?>">

            <label for="ValAnanlyse">Valeur :</label>
            <input type="number" id="ValAnanlyse" name="ValAnanlyse" required min="0" autocomplete="off"
                   value="<?= htmlspecialchars($old['ValAnanlyse']) ?>">

            <label for="NomLettre">Lettre tarif :</label>
            <select id="NomLettre" name="NomLettre" required>
                <option value="">-- choisir --</option>
                <?php foreach ($lettres as $l): ?>
                    <option value="<?= htmlspecialchars($l) ?>" <?= $old['NomLettre'] === $l ? 'selected' : '' ?>>
                        <?= htmlspecialchars($l) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="NoPrel">Type de prélèvement :</label>
            <select id="NoPrel" name="NoPrel" required>
                <option value="">-- choisir --</option>
                <?php foreach ($prelevements as $p): ?>
                    <option value="<?= htmlspecialchars($p['NoPrel']) ?>" <?= (string)$old['NoPrel'] === (string)$p['NoPrel'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" name="valider">Créer l'analyse</button>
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
