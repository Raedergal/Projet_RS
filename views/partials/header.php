<header>
    <nav>
        <?php if (isset($_SESSION["id"])) : ?>
            <h2>Bienvenu(e) <?= $user->getPseudo() ?></h2>
            <a href="/logout">Logout</a>
            <form action="/createPost" method="POST">
                <button type="submit">
                    <span class="text">Creer un post</span>
                </button>
            </form>
        <?php endif ?>
    </nav>
</header>