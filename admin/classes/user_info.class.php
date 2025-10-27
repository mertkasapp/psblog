<?php
require_once "db.class.php";


class UserInfo
{

    private $db;
    public function __construct()
    {

        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll()
    {
        $infocek = $this->db->prepare("SELECT * FROM user_info");
        $infocek->execute();
        return $infocek->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id,$name,$surname,$title,$photo,$about_text)
    {
        $update = $this->db->prepare("UPDATE user_info SET
        id=:id,
         name=:name,
        surname=:surname,
        title=:title,
        photo=:photo,
        about_text=:about_text
        where id=:id
        ");

        $update->bindParam(":id", $id, PDO::PARAM_INT);
        $update->bindParam(":name", $name, PDO::PARAM_STR);
        $update->bindParam(":surname", $surname, PDO::PARAM_STR);
        $update->bindParam(":title", $title, PDO::PARAM_STR);
        $update->bindParam(":photo", $photo, PDO::PARAM_STR);
        $update->bindParam(":about_text", $about_text, PDO::PARAM_STR);
        return $update->execute();
    }
}
