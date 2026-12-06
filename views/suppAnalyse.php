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
$daoAnalyse = new AnalyseDAO(Bd::getInstance());

try {
    $analyse = $daoAnalyse->getOne(trim($_POST['NoAnalyse']));
} catch (OutOfBoundsException $e) {
    header('Location: DonneAnalyse.php');
    exit();
}

if (isset($_POST['valider'])) {
    $dao   = new UtilisateurDAO(Bd::getInstance());
    $admin = $dao->getOne(trim($_SESSION['user_id']));

    if ($admin->verifierMotDePasse($_POST['mdp'] ?? '')) {
        try {
            $daoAnalyse->delete($analyse);
            header('Location: DonneAnalyse.php');
            exit();
        } catch (PDOException $e) {
            // contenir -> analyseMed est en ON DELETE RESTRICT
            $error = "Suppression impossible : cette analyse est utilisée dans au moins un examen.";
        }
    } else {
        $error = "Mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <link rel="stylesheet" type="text/css" href="../ValBio_gestion.css"/>
    <title>suppression données <?= htmlspecialchars($analyse->getNom()) ?></title>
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
            <p>Supprimer l'analyse « <?= htmlspecialchars($analyse->getNom()) ?> » (code <?= htmlspecialchars($analyse->getCode()) ?>) ?</p>
            <input type="hidden" id="NoAnalyse" name="NoAnalyse" value="<?= htmlspecialchars(trim($_POST['NoAnalyse']), ENT_QUOTES) ?>">
            <label for="mdp">Mot de passe :</label>
            <input type="password" id="mdp" name="mdp" maxlength="50" value="" required placeholder="confirmer votre mot de passe">
            <button type="submit" name="valider">Valider suppression</button>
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
