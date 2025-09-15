<?php

class Db
{
    private static $instance;

    protected static function getInstance()
    {
        try {
            self::$instance = new PDO("mysql:host=localhost;dbname=projet_rs", "root", "");
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $err) {
            echo $err->getMessage();
        }
        return self::$instance;
    }

    protected static function disconnect()
    {
        self::$instance = null;
    }
}