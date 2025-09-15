<?php

class PostsRepository extends Db
{

    private static function request(string $request)
    {
        $db = self::getInstance();
        $result = $db->query($request);
        self::disconnect();
        return $result;
    }

    public static function getAllPosts()
    {
        $sql = "SELECT p.title, p.content, u.pseudo, p.id
                FROM posts p LEFT JOIN users u 
                ON p.author = u.id";
        return self::request($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function DeletePost($postId)
    {
        $sql = "DELETE FROM posts WHERE id = '$postId'";
        return self::request($sql);
    }

    public static function EditPost($title, $content, $userId, $postId)
    {
        $sql = "UPDATE posts 
                SET title = '$title',
                    content = '$content',
                    author = '$userId'
                WHERE id = $postId";
        return self::request($sql);
    }

        public static function createPost($title, $content, $userId)
    {
        $sql = "INSERT INTO posts (title, content, author) 
                VALUES ('$title', '$content', $userId)";

        self::request($sql);
    }

}
