<?php
require_once "db.class.php";

class Contact
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll()
    {
        $contactcek = $this->db->prepare("SELECT * FROM contact");
        $contactcek->execute();
        return $contactcek->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id,$phone,$email,$adress)
    {
        $update = $this->db->prepare("UPDATE contact SET
        id=:id,
        phone=:phone,
        email=:email,
        adress=:adress
        where id=:id
        ");
        $update->bindParam(":id", $id, PDO::PARAM_INT);
        $update->bindParam(":phone", $phone, PDO::PARAM_STR);
        $update->bindParam(":email", $email, PDO::PARAM_STR);
        $update->bindParam(":adress", $adress, PDO::PARAM_STR);
        return $update->execute();
    }
}
