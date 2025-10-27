<?php

require_once "db.class.php";

class Certificate
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }


    public function getAll()
    {
        $vericek = $this->db->prepare("SELECT * FROM certificate");
        $vericek->execute();
        return $vericek->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($certificate_name, $organisation, $certificate_photo, $date)
    {
        $ekle = $this->db->prepare("INSERT INTO certificate SET
        certificate_name=:certificate_name,
        organisation=:organisation,
        certificate_photo=:certificate_photo,
        date=:date
        ");
        $ekle->bindParam(":certificate_name", $certificate_name, PDO::PARAM_STR);
        $ekle->bindParam(":organisation", $organisation, PDO::PARAM_STR);
        $ekle->bindParam(":certificate_photo", $certificate_photo, PDO::PARAM_STR);
        $ekle->bindParam(":date", $date, PDO::PARAM_STR);
        return $ekle->execute();
    }

    public function update($id, $certificate_name, $organisation, $certificate_photo, $date)
    {
        $update = $this->db->prepare("UPDATE certificate SET
        id=:id,
        certificate_name=:certificate_name,
        organisation=:organisation,
        certificate_photo=:certificate_photo,
        date=:date
        WHERE id=:id
        ");
        $update->bindParam(":id", $id, PDO::PARAM_INT);
        $update->bindParam(":certificate_name", $certificate_name, PDO::PARAM_STR);
        $update->bindParam(":organisation", $organisation, PDO::PARAM_STR);
        $update->bindParam(":certificate_photo", $certificate_photo, PDO::PARAM_STR);
        $update->bindParam(":date", $date, PDO::PARAM_STR);
       return $update->execute();
    }

    public function delete($id)
    {
        $delete = $this->db->prepare("DELETE FROM certificate WHERE id=:id");
        $delete->bindParam(":id", $id, PDO::PARAM_INT);
       return $delete->execute();
    }
}
