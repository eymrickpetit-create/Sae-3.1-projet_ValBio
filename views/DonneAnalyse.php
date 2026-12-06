<?php
require_once __DIR__ . '/../Classes/autoload.php';
session_start();

if (isset($_SESSION['state']) && $_SESSION['role']==='admin' && $_SESSION['state'] === true) {

}else {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <link rel="stylesheet" type="text/css" href="../ValBio_gestion.css"/>
    <title>données analyses</title>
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

    <div class=barre_gauche>
        <form method="post" >
            <input type="hidden">
            <!-- planning en suspens : <button type="submit" formaction="planningAdmin.php">
                <span>Planning</span><br>
                Accéder au planning complet
            </button> <br> -->

            <button type="submit" formaction="AdministrationBd.php">
                <span>Base de données</span><br>
                Accéder aux modifications des données
            </button>
            <div class="nav-arrow">
                <svg><!-- Votre icône de flèche --></svg>
            </div>
        </form>
    </div>

    <nav class="centraladminbd">
        <h3>Données des analyses</h3>

        <div class="tableau-defilant">
            <form method="post">
                <table>
                    <thead>
                        <tr>
                            <th> </th>
                            <th>N°analyse</th>
                            <th>Nom de l'analyse</th>
                            <th>Code</th>
                            <th>Titre 1</th>
                            <th>Titre 2</th>
                            <th>Valeur</th>
                            <th>Lettre tarif</th>
                            <th>Prélèvement</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        $dao = new AnalyseDAO(Bd::getInstance());
                        $analyses = $dao->getAll();
                        foreach ($analyses as $d):
                            $idAnalyse = htmlspecialchars($d->NoAnalyse);
                            $id = "analyse_" . $idAnalyse;
                        ?>
                            <tr>
                                <td><input type="radio" name="NoAnalyse" id="<?= $id ?>" value="<?= $idAnalyse ?>"></td>
                                <td><label for="<?= $id ?>"><?= $idAnalyse ?></label></td>
                                <td><label for="<?= $id ?>"><?= htmlspecialchars($d->NomAnalyse) ?></label></td>
                                <td><label for="<?= $id ?>"><?= htmlspecialchars($d->CodeAnalyse) ?></label></td>
                                <td><label for="<?= $id ?>"><?= htmlspecialchars($d->Titre1Analyse) ?></label></td>
                                <td><label for="<?= $id ?>"><?= htmlspecialchars($d->Titre2Analyse ?? '') ?></label></td>
                                <td><label for="<?= $id ?>"><?= htmlspecialchars($d->ValAnanlyse) ?></label></td>
                                <td><label for="<?= $id ?>"><?= htmlspecialchars($d->NomLettre) ?></label></td>
                                <td><label for="<?= $id ?>"><?= htmlspecialchars($d->libelle) ?></label></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <br>
                <p id="texteExplique"></p>

                <input type="submit" formaction="ModifierAnalyse.php" value="modifier analyse">
                <input type="submit" formaction="CreerAnalyse.php" value="creer analyse">
                <input type="submit" formaction="suppAnalyse.php" value="supprimer analyse">
            </form>
        </div>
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
