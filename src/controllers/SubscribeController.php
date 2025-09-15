<?php

class SubscribeController
{
    public function index()
    {
        include_once '../views/subscribe.php';
        if (isset($_SESSION["error"])) $_SESSION["error"] = null;
    }
}