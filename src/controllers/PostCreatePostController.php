<?php

class PostCreatePostController
{
    public function index()
    {
        $title = htmlspecialchars($_POST["title"]);
        $content = htmlspecialchars($_POST["title"]);
        
        Post::createPost($title, $content, $_SESSION["id"]);
        header("Location: /");
    }
}