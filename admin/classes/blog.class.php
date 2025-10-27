<?php


require_once "db.class.php";


class Blog
{

    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll()
    {
        $vericek = $this->db->prepare("SELECT * FROM blog");
        $vericek->execute();
        return $vericek->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBlogById($id)
    {
        $vericek = $this->db->prepare("SELECT * FROM blog WHERE id = ?");
        $vericek->execute([$id]);
        return $vericek->fetch(PDO::FETCH_ASSOC);
    }

    public function getPaginated($limit, $offset)
{
    $vericek = $this->db->prepare("SELECT * FROM blog ORDER BY id DESC LIMIT :limit OFFSET :offset");
    $vericek->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
    $vericek->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
    $vericek->execute();
    return $vericek->fetchAll(PDO::FETCH_ASSOC);
}

public function getBlogCount()
{
    $vericek = $this->db->prepare("SELECT COUNT(*) as total FROM blog");
    $vericek->execute();
    $result = $vericek->fetch(PDO::FETCH_ASSOC);
    return $result['total'];
}

    public function getFour()
    {
        $vericek = $this->db->prepare("SELECT * FROM blog ORDER BY id DESC LIMIT 4");
        $vericek->execute();
        return $vericek->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get($id)
    {
        $vericek = $this->db->prepare("SELECT * FROM blog where id=:id");
        $vericek->bindParam(":id", $id, PDO::PARAM_INT);
        $vericek->execute();
        return $vericek->fetch(PDO::FETCH_ASSOC);
    }

    public function add($blog_name, $blog_explanation, $blog_photo, $blog_text)
    {
        $kaydet = $this->db->prepare("INSERT INTO blog SET
        blog_name=:blog_name,
        blog_explanation=:blog_explanation,
        blog_photo=:blog_photo,
        blog_text=:blog_text
        ");
        $kaydet->bindParam(":blog_name", $blog_name, PDO::PARAM_STR);
        $kaydet->bindParam(":blog_explanation", $blog_explanation, PDO::PARAM_STR);
        $kaydet->bindParam(":blog_photo", $blog_photo, PDO::PARAM_STR);
        $kaydet->bindParam(":blog_text", $blog_text, PDO::PARAM_STR);
        return $kaydet->execute();
    }
    public function update($id, $blog_name, $blog_explanation, $blog_photo, $blog_text)
    {
        $guncelle = $this->db->prepare("UPDATE blog SET
        id=:id,
        blog_name=:blog_name,
        blog_explanation=:blog_explanation,
        blog_photo=:blog_photo,
        blog_text=:blog_text
        WHERE id=:id
        ");
        $guncelle->bindParam(":id", $id, PDO::PARAM_INT);
        $guncelle->bindParam(":blog_name", $blog_name, PDO::PARAM_STR);
        $guncelle->bindParam(":blog_explanation", $blog_explanation, PDO::PARAM_STR);
        $guncelle->bindParam(":blog_photo", $blog_photo, PDO::PARAM_STR);
        $guncelle->bindParam(":blog_text", $blog_text, PDO::PARAM_STR);
        return $guncelle->execute();
    }
    public function delete($id)
    {
        $delete = $this->db->prepare("DELETE FROM blog WHERE id=:id");
        $delete->bindParam(":id", $id, PDO::PARAM_INT);
        return $delete->execute();
    }
}
