<?php
//ajout autoload
require_once __DIR__ . '/../Classes/autoload.php';
session_start();
//Chargement à la demande d'un classe est automatique
//Ou tout charger si besoin
//loadAllClasses();

if (isset($_SESSION['state']) && $_SESSION['state'] === true) {

}else {
    // Aucune session active ou utilisateur non connecté : on redirige
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <style type="text/css"></style>
    <link rel="stylesheet" type="text/css" href="../ValBio_gestion.css"/>
    <title>page exemple</title>
</head>

<body>
    <!----------------------- Barre de navigation haut ------------------------->

    
    <nav  id=top>
        <div id=logo>
            <form id="formLogo" method="post" action="ChooseDashBoard.php">
                <button type="submit" id="logoButton">
                    <img src="../img/valBioFull.png" alt ="logo valbio" id=logoHPage>
                </button>
            </form>
        </div>
        <div id=le_vide></div>
        <div id=user>
            <div class="elementUser"><?= $_SESSION['nomU'];
            ?>
            </div>
            <div class="elementUser"><img src="../img/logo_user.webp" alt ="logo user" id=logopersonnel></div>
        </div>
    </nav>

    <!----------------------- Barre latérale avec choix des options ------------------------->

    <div class=barre_gauche>
        <section>
            <h3>Dossiers patients</h3>
            <p>Accéder aux dossiers</p>
        </section>
        <section>
            <h3>Dossiers prescripteurs</h3>
            <p>Accéder aux dossiers</p>
        </section>
        <section>
            <h3>Dossiers analyses</h3>
            <p>Accéder aux dossiers</p>
        </section>
        <section>
            <!-- planning en suspens : <button type="submit" formaction="planningAdmin.php">
                <span>Planning</span><br>
                Accéder au planning complet
            </button> --> 
        </section>
        <section>
            <h3>Base de données</h3>
            <p>Accéder à la modification des données</p>
        </section>
    </div>


<!----------------------- Fenetre centrale ------------------------->


    <div class=mainpanel>

    </div>

<!----------------------- Barre de menu bas ------------------------->
 
    
    <nav  id=bottom>
        <div id=text></div>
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
