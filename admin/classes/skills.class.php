<?php
require_once "db.class.php";

class Skills
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }


    public function getAll()
    {
        $vericek = $this->db->prepare("SELECT * FROM skills");
        $vericek->execute();
        return $vericek->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($skill_name, $skill_logo, $skill_percent)
    {
        $kaydet = $this->db->prepare("INSERT INTO skills SET
        skill_name=:skill_name,
        skill_logo=:skill_logo,
        skill_percent=:skill_percent
        ");
        $kaydet->bindParam(":skill_name", $skill_name, PDO::PARAM_STR);
        $kaydet->bindParam(":skill_logo", $skill_logo, PDO::PARAM_STR);
        $kaydet->bindParam(":skill_percent", $skill_percent, PDO::PARAM_INT);
        return $kaydet->execute();
    }

    public function update($id, $skill_name, $skill_logo, $skill_percent)
    {
        $update = $this->db->prepare("UPDATE skills SET
        skill_name=:skill_name,
        skill_logo=:skill_logo,
        skill_percent=:skill_percent
        WHERE id=:id
        ");
        $update->bindParam(":id", $id, PDO::PARAM_INT);
        $update->bindParam(":skill_name", $skill_name, PDO::PARAM_STR);
        $update->bindParam(":skill_logo", $skill_logo, PDO::PARAM_STR);
        $update->bindParam(":skill_percent", $skill_percent, PDO::PARAM_INT);
        return $update->execute();
    }

    public function delete($id)
    {
        $delete = $this->db->prepare("DELETE FROM skills WHERE id=:id");
        $delete->bindParam(":id", $id, PDO::PARAM_INT);
        return $delete->execute();
    }
}
