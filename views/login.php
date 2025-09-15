<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connect</title>
    <link rel="stylesheet" href="./assets/css/header.css">
    <link rel="stylesheet" href="./assets/css/login.css">
</head>

<body>
    <?php require_once '../views/partials/header.php' ?>
    <main>
        <section>
            <div id="form_container">
                
                <h1>Déjà inscris ?</h1>
                <form action="/login" method="POST">
                    
                    <label for="pseudo">Pseudo</label>
                    <input type="text" name="pseudo">
                    <?php if(isset($_SESSION["error"]["pseudo"])) echo "<p>" . $_SESSION["error"]["pseudo"] . "</p>" ?>
                    
                    <label for="password">Mot de passe</label>
                    <input type="password" name="password">
                    <?php if(isset($_SESSION["error"]["password"])) echo "<p>" . $_SESSION["error"]["password"] . "</p>" ?>

                    
                    <button type="submit">Connexion</button>
                </form>
                <a href="/subscribe">Je m'inscris</a>
            </div>
        </section>
    </main>

</body>

</html>