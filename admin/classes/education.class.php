<?php

require_once "db.class.php";

class Education
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll()
    {
        $educek = $this->db->prepare("SELECT * FROM education");
        $educek->execute();
        return $educek->fetchAll(PDO::FETCH_ASSOC);
    }


    public function add($school_name, $department, $edu_explanation, $start_date, $end_date)
    {
        $kaydet = $this->db->prepare("INSERT INTO education SET
        school_name=:school_name,
        department=:department,
        edu_explanation=:edu_explanation,
        start_date=:start_date,
        end_date=:end_date
        ");
        $kaydet->bindParam(":school_name", $school_name, PDO::PARAM_STR);
        $kaydet->bindParam(":department", $department, PDO::PARAM_STR);
        $kaydet->bindParam(":edu_explanation", $edu_explanation, PDO::PARAM_STR);
        $kaydet->bindParam(":start_date", $start_date, PDO::PARAM_STR);
        $kaydet->bindParam(":end_date", $end_date, PDO::PARAM_STR);
       return $kaydet->execute();
    }

    public function update($id, $school_name, $department, $edu_explanation, $start_date, $end_date)
    {
        $update = $this->db->prepare("UPDATE education SET
        id=:id,
        school_name=:school_name,
        department=:department,
        edu_explanation=:edu_explanation,
        start_date=:start_date,
        end_date=:end_date
        WHERE id=:id
        ");
        $update->bindParam(":id", $id, PDO::PARAM_INT);
        $update->bindParam(":school_name", $school_name, PDO::PARAM_STR);
        $update->bindParam(":department", $department, PDO::PARAM_STR);
        $update->bindParam(":edu_explanation", $edu_explanation, PDO::PARAM_STR);
        $update->bindParam(":start_date", $start_date, PDO::PARAM_STR);
        $update->bindParam(":end_date", $end_date, PDO::PARAM_STR);
        return $update->execute();
    }

    public function delete($id)
    {
        $delete = $this->db->prepare("DELETE FROM education where id =:id");
        $delete->bindParam(":id", $id, PDO::PARAM_INT);
        return $delete->execute();
    }
}
