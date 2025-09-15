<?php

class DeletePostController
{
    public function index()
    {
        Post::DeletePost($_SESSION["postId"]);
        $_SESSION["postId"] = null;
        header("Location: /");
    }
}