<?php

class LoginController
{
    public function index()
    {
        $error = [];
        $user = User::findUser($_POST["pseudo"]);

        if ($user["password"] === $_POST["password"]) {
            $_SESSION["id"] = $user["id"];
        }

        if ($_POST["pseudo"] != $user["pseudo"]) {
            $error["pseudo"] = "Pseudo invalide";
        }

        if ($_POST["password"] != $user["password"]) {
            $error["password"] = "Mot de passe invalide";
        }
        
        $_SESSION["error"] = $error;
        header("Location: /");
    }
}
