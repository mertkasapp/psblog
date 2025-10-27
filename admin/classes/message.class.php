<?php

require_once "db.class.php";

class Message
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getPaginatedMessages($limit, $offset, $search = "")
    {
        if (!empty($search)) {
            $query = "SELECT * FROM user_message WHERE user_name LIKE :search OR user_email LIKE :search OR user_message LIKE :search ORDER BY date DESC LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($query);
            $stmt->bindValue(":search", "%$search%", PDO::PARAM_STR);
        } else {
            $query = "SELECT * FROM user_message ORDER BY date DESC LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($query);
        }

        $stmt->bindValue(":limit", (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countMessages($search = "")
    {
        if (!empty($search)) {
            $query = "SELECT COUNT(*) AS total FROM user_message WHERE user_name LIKE :search OR user_email LIKE :search OR user_message LIKE :search";
            $stmt = $this->db->prepare($query);
            $stmt->bindValue(":search", "%$search%", PDO::PARAM_STR);
        } else {
            $query = "SELECT COUNT(*) AS total FROM user_message";
            $stmt = $this->db->prepare($query);
        }

        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result["total"] ?? 0;
    }

    public function delete($id)
    {
        $delete = $this->db->prepare("DELETE FROM user_message WHERE id=:id");
        $delete->bindParam(":id", $id, PDO::PARAM_INT);
        return $delete->execute();
    }

    public function add($user_name, $user_email, $user_message)
    {
        $msgkaydet = $this->db->prepare("INSERT INTO user_message SET
        user_name=:user_name,
        user_email=:user_email,
        user_message=:user_message
        ");
        $msgkaydet->bindParam(":user_name", $user_name, PDO::PARAM_STR);
        $msgkaydet->bindParam(":user_email", $user_email, PDO::PARAM_STR);
        $msgkaydet->bindParam(":user_message", $user_message, PDO::PARAM_STR);
       return $msgkaydet->execute();
    }
}
