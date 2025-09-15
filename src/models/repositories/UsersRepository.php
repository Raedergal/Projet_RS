<?php

class UsersRepository extends Db
{

    private static function request(string $request)
    {
        $db = self::getInstance();
        $result = $db->query($request);
        self::disconnect();
        return $result;
    }

    public static function addUser($lastname, $firstname, $pseudo, $password, $email)
    {
        $sql = "INSERT INTO users (lastname, firstname, pseudo, password, email) 
                VALUES ('$lastname', '$firstname','$pseudo', '$password', '$email')";

        self::request($sql);
    }

    public static function findUser($pseudo)
    {
        $sql = "SELECT * FROM users WHERE pseudo = '$pseudo'";
        return self::request($sql)->fetch(PDO::FETCH_ASSOC);
    }

    public static function getUser($id)
    {
        $sql = "SELECT * FROM users WHERE id = '$id'";
        return self::request($sql)->fetch(PDO::FETCH_ASSOC);
    }
}
