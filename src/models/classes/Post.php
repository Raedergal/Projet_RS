<?php

class Post extends PostsRepository
{
    private int $id;
    private string $title;
    private string $content;
    private string $author;


    public function __construct(
        string $_title,
        string $_content,
        string $_author,
        ?int $_id = null
    ) {
        $this->setId($_id);
        $this->setTitle($_title);
        $this->setContent($_content);
        $this->setAuthor($_author);
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function getContent()
    {
        return $this->content;
    }

    public function setContent($content)
    {
        $this->content = $content;
    }

    public function getAuthor()
    {
        return $this->author;
    }
    public function setAuthor($author)
    {
        $this->author = $author;
    }
    
}