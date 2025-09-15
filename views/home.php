<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="./assets/css/header.css">
    <link rel="stylesheet" href="./assets/css/main.css">


</head>

<body>
    <?php require_once '../views/partials/header.php' ?>
    <main>

        <section id="articleContainer">

            <?php foreach ($postsArr as $post) : ?>
                <article>

                    <div id="authorContainer">
                        <h3><?= $post->getAuthor() ?></h3>
                    </div>

                    <?php if (isset($_SESSION["postId"]) && $_SESSION["postId"] == $post->getId()) : ?>

                        <form id="formEdit" action='/postEditPost' method='POST'>
                            <input type="hidden" name="postId" value='<?= $post->getId() ?>'>
                            <input type="text" name="title" value='<?= htmlspecialchars($post->getTitle()) ?>'>
                            <textarea type="text" name="content"><?= htmlspecialchars($post->getContent()) ?></textarea>

                            <div id="buttonContainer">
                                <?php if (isset($_SESSION["postId"])) : ?>
                                    <button type="submit">
                                        <span class="text">Valider</span>
                                    </button>
                                    <button type="submit" name="postAction" value="delete">
                                        <span class="text">Supprimer</span>
                                    </button>
                                <?php endif ?>
                            </div>
                        </form>

                    <?php else : ?>
                        <div id="contentContainer">
                            <h2><?= $post->getTitle() ?></h2>
                            <p><?= $post->getContent() ?></p>
                        </div>

                        <?php if ($user->getPseudo() === $post->getAuthor()) : ?>

                            <div id="buttonContainer">

                                <form action="/" method="POST">
                                    <input type="hidden" name="postId" value="<?= $post->getId() ?>">
                                    <button type="submit" name="postAction" value="edit">
                                        <span class="text">Edit</span>
                                    </button>
                                    <button type="submit" name="postAction" value="delete">
                                        <span class="text">Supprimer</span>
                                    </button>
                                </form>

                            </div>

                        <?php endif ?>

                    <?php endif ?>

                </article>
            <?php endforeach ?>

        </section>


    </main>

</body>

</html>