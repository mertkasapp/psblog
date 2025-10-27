<?php

require_once "db.class.php";

class Experience
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll()
    {
        $vericek = $this->db->prepare("SELECT * FROM experience");
        $vericek->execute();
        return $vericek->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($company_name, $position, $explanation, $start_date, $end_date)
    {
        $kaydet = $this->db->prepare("INSERT INTO experience SET
        company_name=:company_name,
        position=:position,
        explanation=:explanation,
        start_date=:start_date,
        end_date=:end_date
        ");

        $kaydet->bindParam(":company_name", $company_name, PDO::PARAM_STR);
        $kaydet->bindParam(":position", $position, PDO::PARAM_STR);
        $kaydet->bindParam(":explanation", $explanation, PDO::PARAM_STR);
        $kaydet->bindParam(":start_date", $start_date, PDO::PARAM_STR);
        $kaydet->bindParam(":end_date", $end_date, PDO::PARAM_STR);
        return $kaydet->execute();
    }

    public function update($id, $company_name, $position, $explanation, $start_date, $end_date)
    {
        $update = $this->db->prepare("UPDATE experience SET
        id=:id,
         company_name=:company_name,
        position=:position,
        explanation=:explanation,
        start_date=:start_date,
        end_date=:end_date
        WHERE id=:id
        ");
        $update->bindParam(":id", $id, PDO::PARAM_INT);
        $update->bindParam(":company_name", $company_name, PDO::PARAM_STR);
        $update->bindParam(":position", $position, PDO::PARAM_STR);
        $update->bindParam(":explanation", $explanation, PDO::PARAM_STR);
        $update->bindParam(":start_date", $start_date, PDO::PARAM_STR);
        $update->bindParam(":end_date", $end_date, PDO::PARAM_STR);
        return $update->execute();
    }

    public function delete($id)
    {
        $delete = $this->db->prepare("DELETE FROM experience WHERE id=:id");
        $delete->bindParam(":id", $id, PDO::PARAM_INT);
        return $delete->execute();
    }
}
