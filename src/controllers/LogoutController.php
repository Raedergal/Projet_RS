<?php

class LogoutController
{
    public function index()
    {
        $_SESSION["id"] = null;
        header("Location: /");
    }
}