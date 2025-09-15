<?php

class PostSubscribeController
{
    public function index()
    {
        $error = [];
        $_SESSION["error"] = null;

        if (isset($_POST["lastname"])) {

            // Nom et prénom : uniquement lettres, espaces et tirets

            if (!preg_match("/^[A-Za-zÀ-ÖØ-öø-ÿ\- ]+$/u", $_POST["lastname"])) {
                $error["lastname"] = "Rentre un nom de famille valide";
            }

            if (!preg_match("/^[A-Za-zÀ-ÖØ-öø-ÿ\- ]+$/u", $_POST["firstname"])) {
                $error["firstname"] = "Rentre un prénom valide";
            }

            // Pseudo : lettres, chiffres, underscores, entre 3 et 20 caractères

            if (!preg_match("/^[A-Za-z0-9_]{3,20}$/", $_POST["pseudo"])) {
                $error["pseudo"] = "Rentre un pseudo valide (3-20 caractères, lettres/chiffres/_)";
            }

            // Mot de passe : min 8 caractères, au moins une lettre, un chiffre, une majuscule et un caractère spécial

            // if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&.])[A-Za-z\d@$!%*?&.]{8,}$/", $_POST["password"])) {
            //     $error["password"] = "Rentre un mot de passe valide (8+ caractères, majuscule, minuscule, chiffre, spécial)";
            // }

            if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
                $error["email"] = "Rentre un email valide";
            }

            if (
                !isset($error["lastname"]) &&
                !isset($error["firstname"]) &&
                !isset($error["pseudo"]) &&
                !isset($error["password"]) &&
                !isset($error["email"])
            ) {

                $lastname = htmlspecialchars($_POST["lastname"]);
                $firstname = htmlspecialchars($_POST["firstname"]);
                $pseudo = htmlspecialchars($_POST["pseudo"]);
                $password = htmlspecialchars($_POST["password"]);
                $email = htmlspecialchars($_POST["email"]);

                User::addUser($lastname, $firstname, $pseudo, $password, $email);
                header('Location: /');

            } else {
                
                $_SESSION["error"] = $error;
                header('Location: /subscribe');
            }
        }
    }
}
