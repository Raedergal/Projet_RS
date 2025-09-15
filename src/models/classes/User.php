<?php

class User extends UsersRepository
{
    private int $id;
    private string $lastname;
    private string $firstname;
    private string $pseudo;
    private string $password;
    private string $email;
    private string $avatar;


    public function __construct(
        string $_lastname,
        string $_firstname,
        string $_pseudo,
        string $_password,
        string $_email,
        ?string $_avatar = null,
        ?int $_id = null
    ) {
        $this->setId($_id);
        $this->setLastname($_lastname);
        $this->setFirstname($_firstname);
        $this->setPseudo($_pseudo);
        $this->setPassword($_password);
        $this->setEmail($_email);
        if ($_avatar) {
            $this->setAvatar($_avatar);
        }
    }

    //ID

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    //Lastname

    public function getLastname()
    {
        return $this->lastname;
    }

    public function setLastname($lastname)
    {
        $this->lastname = $lastname;
    }

    //firstname

    public function getFirstname()
    {
        return $this->firstname;
    }

    public function setFirstname($firstname)
    {
        $this->firstname = $firstname;
    }

    //pseudo

    public function getPseudo()
    {
        return $this->pseudo;
    }


    public function setPseudo($pseudo)
    {
        $this->pseudo = $pseudo;
    }

    //password

    public function getPassword()
    {
        return $this->password;
    }


    public function setPassword($password)
    {
        $this->password = $password;
    }

    //email

    public function getEmail()
    {
        return $this->email;
    }


    public function setEmail($email)
    {
        $this->email = $email;
    }

    //avatar

    public function getAvatar()
    {
        return $this->avatar;
    }


    public function setAvatar($avatar)
    {
        $this->avatar = $avatar;
    }
}
