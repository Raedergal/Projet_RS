<?php

class PostEditPostController
{
    public function index()
    {
        Post::EditPost($_POST["title"], $_POST["content"], $_SESSION["id"], $_SESSION["postId"]);
        $_SESSION["postId"] = null;
        header("Location: /");
    }

}
