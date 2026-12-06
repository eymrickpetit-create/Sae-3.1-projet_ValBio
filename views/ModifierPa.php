<?php
//ajout autoload
require_once __DIR__ . '/../Classes/autoload.php';
session_start();

// Accès réservé à l'admin et à la secrétaire (comme DonnePa.php et CreerPa.php)
if (isset($_SESSION['state']) && ($_SESSION['role']==='admin' || $_SESSION['role']==='secretaire') && $_SESSION['state'] === true) {

}else {
    // Aucune session active ou utilisateur non connecté : on redirige
    header('Location: login.php');
    exit();
}

// Aucun patient sélectionné dans le tableau : retour à la liste
if (!isset($_POST['identifiantPa'])) {
    header('Location: DonnePa.php');
    exit();
}

$id    = (int) $_POST['identifiantPa'];
$dao   = new PatientDAO(Bd::getInstance());
$error = '';

// On charge le patient choisi (sert aussi à pré-remplir le formulaire)
try {
    $pa = $dao->getOne($id);
} catch (Throwable $e) {
    // identifiant inconnu : retour à la liste
    header('Location: DonnePa.php');
    exit();
}

// Valeurs affichées dans le formulaire : celles de la base par défaut
$v = $pa->getFields();

if (isset($_POST['valider'])) {
    // Valeurs saisies (conservées dans le formulaire si une erreur est détectée)
    $v = [
        'identifiantPa'     => $id,
        'NoSS'              => trim($_POST['NoSS'] ?? ''),
        'NomPa'             => trim($_POST['NomPa'] ?? ''),
        'PrenomPa'          => trim($_POST['PrenomPa'] ?? ''),
        'SexePa'            => $_POST['SexePa'] ?? '',
        'NomUsagePa'        => trim($_POST['NomUsagePa'] ?? ''),
        'AdressePa'         => trim($_POST['AdressePa'] ?? ''),
        'CodePa'            => trim($_POST['CodePa'] ?? ''),
        'LocalitePa'        => trim($_POST['LocalitePa'] ?? ''),
        'TelephonePa'       => trim($_POST['TelephonePa'] ?? ''),
        'DateNaissPa'       => $_POST['DateNaissPa'] ?? '',
        'ProfessionPa'      => trim($_POST['ProfessionPa'] ?? ''),
        'ValidDroitPa'      => trim($_POST['ValidDroitPa'] ?? ''),
        'ResteChargePrctPa' => trim($_POST['ResteChargePrctPa'] ?? ''),
    ];

    // Mêmes contrôles que CreerPa.php
    if (strlen($v['NoSS']) !== 15) {
        $error = 'le numero de securite sociale doit avoir 15 caracteres';
    } elseif ($v['NomPa'] === '' || $v['PrenomPa'] === '') {
        $error = 'le nom et le prenom sont obligatoires';
    } elseif (!in_array($v['SexePa'], ['M', 'F', 'E'], true)) {
        $error = 'le sexe doit etre M, F ou E';
    } elseif (strlen($v['CodePa']) !== 5) {
        $error = 'le code postal doit avoir 5 chiffres';
    } elseif (strlen($v['TelephonePa']) !== 10) {
        $error = 'un telephone doit avoir 10 chiffres';
    } elseif ($v['DateNaissPa'] === '') {
        $error = 'la date de naissance est obligatoire';
    } elseif ($v['ProfessionPa'] === '') {
        $error = 'la profession est obligatoire';
    } elseif (!is_numeric($v['ResteChargePrctPa']) || $v['ResteChargePrctPa'] < 0 || $v['ResteChargePrctPa'] > 100) {
        $error = 'le reste a charge doit etre un nombre entre 0 et 100';
    } else {
        // Le numéro de sécurité sociale doit rester unique (hors patient en cours de modification)
        try {
            $autre = $dao->getOneByNoSS($v['NoSS']);
            if ((int) $autre->getIdentifiantPa() !== $id) {
                $error = 'Un autre patient a deja ce numero de securite sociale';
            }
        } catch (OutOfBoundsException $e) {
            // aucun autre patient avec ce numéro : c'est bon
        }
    }

    if ($error === '') {
        $patient = new Patient([
            'identifiantPa'     => $id,
            'NoSS'              => $v['NoSS'],
            'NomPa'             => $v['NomPa'],
            'PrenomPa'          => $v['PrenomPa'],
            'SexePa'            => $v['SexePa'],
            'NomUsagePa'        => $v['NomUsagePa'] !== '' ? $v['NomUsagePa'] : null,
            'AdressePa'         => $v['AdressePa'],
            'CodePa'            => $v['CodePa'],
            'LocalitePa'        => $v['LocalitePa'],
            'TelephonePa'       => $v['TelephonePa'],
            'DateNaissPa'       => $v['DateNaissPa'],
            'ProfessionPa'      => $v['ProfessionPa'],
            'ValidDroitPa'      => $v['ValidDroitPa'] !== '' ? $v['ValidDroitPa'] : null,
            'ResteChargePrctPa' => (float) $v['ResteChargePrctPa'],
        ]);

        $dao->update($patient);
        header('Location: DonnePa.php');   // page avec le tableau
        exit();
    }
}

// Petite fonction pour afficher une valeur en toute sécurité dans le HTML
function h($valeur): string {
    return htmlspecialchars((string) ($valeur ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <style type="text/css"></style>
    <link rel="stylesheet" type="text/css" href="../ValBio_gestion.css"/>
    <title>modification données <?= h($v['NomPa']) ?></title>
</head>

<body>

    <nav  id=top>
        <div id=logo>
            <form method="post" action="ChooseDashBoard.php">
                <button type="submit">
                    <img src="../img/valBioFull.png" alt ="logo valbio" id=logoHPage>
                </button>
            </form>
        </div>
        <div id=le_vide></div>
        <div id=user>
            <?= $_SESSION['nomU'];

            ?>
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
            <input type="hidden" name="identifiantPa" value="<?= $id ?>">

            <label for="NoSS">Numéro de sécurité sociale :</label>
            <input type="text" id="NoSS" name="NoSS" required maxlength="15" autocomplete="off"
            value="<?= h($v['NoSS']) ?>">

            <label for="NomPa">Nom :</label>
            <input type="text" id="NomPa" name="NomPa" required maxlength="50" autocomplete="off"
            value="<?= h($v['NomPa']) ?>">

            <label for="PrenomPa">Prénom :</label>
            <input type="text" id="PrenomPa" name="PrenomPa" required maxlength="50" autocomplete="off"
            value="<?= h($v['PrenomPa']) ?>">

            <label for="SexePa">Sexe :</label>
            <select id="SexePa" name="SexePa" required autocomplete="off">
                <option value="M" <?= $v['SexePa'] === 'M' ? 'selected' : '' ?>>Masculin (M)</option>
                <option value="F" <?= $v['SexePa'] === 'F' ? 'selected' : '' ?>>Féminin (F)</option>
                <option value="E" <?= $v['SexePa'] === 'E' ? 'selected' : '' ?>>Enfant (E)</option>
            </select>

            <label for="NomUsagePa">Nom d'usage :</label>
            <input type="text" id="NomUsagePa" name="NomUsagePa" maxlength="50" autocomplete="off"
            value="<?= h($v['NomUsagePa']) ?>">

            <label for="AdressePa">Adresse :</label>
            <input type="text" id="AdressePa" name="AdressePa" maxlength="50" autocomplete="off"
            value="<?= h($v['AdressePa']) ?>">

            <label for="CodePa">Code postal :</label>
            <input type="text" id="CodePa" name="CodePa" required maxlength="5" autocomplete="off"
            value="<?= h($v['CodePa']) ?>">

            <label for="LocalitePa">Ville :</label>
            <input type="text" id="LocalitePa" name="LocalitePa" maxlength="50" autocomplete="off"
            value="<?= h($v['LocalitePa']) ?>">

            <label for="TelephonePa">Téléphone :</label>
            <input type="tel" id="TelephonePa" name="TelephonePa" required maxlength="10" autocomplete="off"
            value="<?= h($v['TelephonePa']) ?>">

            <label for="DateNaissPa">Date de naissance :</label>
            <input type="date" id="DateNaissPa" name="DateNaissPa" required autocomplete="off"
            value="<?= h($v['DateNaissPa']) ?>">

            <label for="ProfessionPa">Profession :</label>
            <input type="text" id="ProfessionPa" name="ProfessionPa" required maxlength="50" autocomplete="off"
            value="<?= h($v['ProfessionPa']) ?>">

            <label for="ValidDroitPa">Validité des droits :</label>
            <input type="date" id="ValidDroitPa" name="ValidDroitPa" autocomplete="off"
            value="<?= h($v['ValidDroitPa']) ?>">

            <label for="ResteChargePrctPa">Reste à charge (%) :</label>
            <input type="number" id="ResteChargePrctPa" name="ResteChargePrctPa" step="0.01" min="0" max="100" autocomplete="off"
            value="<?= h($v['ResteChargePrctPa']) ?>">

            <button type="submit" name="valider">Valider modifications</button>
            <p><?= h($error) ?></p>
        </form>
    </nav>




    <nav  id=bottom>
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
