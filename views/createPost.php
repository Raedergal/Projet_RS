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
                <h2>Publie ton post</h2>
                <form action="/postCreatePost" method="POST">

                    <label for="title">Titre</label>
                    <input type="text" name="title">
                    
                    <label for="content">Contenu</label>
                    <textarea type="text" name="content"></textarea>

                    <button type="submit">Poster</button>
                    
                </form>
            </div>
        </section>

    </main>
</body>

</html>