<?php

class MainController
{
    public function index()
    {
        if (isset($_SESSION["id"])) {

            $dataUser = User::getUser($_SESSION["id"]);

            $user = new User(
                $dataUser["lastname"],
                $dataUser["firstname"],
                $dataUser["pseudo"],
                $dataUser["password"],
                $dataUser["email"],
                null,
                $dataUser["id"]
            );

            $posts = Post::getAllPosts();
            $postsArr = [];

            foreach ($posts as $post) {
                $post = new Post($post["title"], $post["content"], $post["pseudo"], $post["id"]);
                array_push($postsArr, $post);
            }

            if (isset($_POST["postAction"])) {

                $postId = $_POST["postId"];

                if ($_POST["postAction"] === "edit") {

                    $_SESSION["postId"] = $postId;
                    header("Location: /editPost");

                } elseif ($_POST["postAction"] === "postEdit") {
                    header("Location: /postEditPost");
                } 
                else {
                    $_SESSION["postId"] = $postId;
                    header("Location: /deletePost");
                }
            }

            include_once '../views/home.php';
        } else {
            include_once '../views/login.php';
        }
    }
}
