<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RS</title>
    <link rel="stylesheet" href="./assets/css/subscribe.css">
</head>

<body>
    <main>

        <section>
            <h1>RS</h1>

            <div id="form_container">
                <h2>Inscris-toi</h2>
                <form action="/postSubscribe" method="POST">

                    <label for="lastname">Nom de famille</label>
                    <input type="text" placeholder="Nom" name="lastname">
                    <?php if(isset($_SESSION["error"]["lastname"])) echo "<p>" . $_SESSION["error"]["lastname"] . "</p>" ?>
                    
                    <label for="firstname">Prénom</label>
                    <input type="text" placeholder="Prénom" name="firstname">
                    <?php if(isset($_SESSION["error"]["firstname"])) echo "<p>" . $_SESSION["error"]["firstname"] . "</p>" ?>
                    
                    <label for="pseudo">Pseudonyme</label>
                    <input type="text" placeholder="Pseudo" name="pseudo">
                    <?php if(isset($_SESSION["error"]["pseudo"])) echo "<p>" . $_SESSION["error"]["pseudo"] . "</p>" ?>
                    
                    <label for="password">Mot de passe</label>
                    <input type="text" placeholder="Mot de passe" name="password">
                    <?php if(isset($_SESSION["error"]["password"])) echo "<p>" . $_SESSION["error"]["password"] . "</p>" ?>
                    
                    <label for="email">Adresse email</label>
                    <input type="email" placeholder="Adresse email" name="email">
                    <?php if(isset($_SESSION["error"]["email"])) echo "<p>" . $_SESSION["error"]["email"] . "</p>" ?>
                    
                    <input type="file" name="avatar">

                    <button type="submit">Je m'inscris</button>
                    
                </form>
            </div>
        </section>

    </main>
</body>

</html>