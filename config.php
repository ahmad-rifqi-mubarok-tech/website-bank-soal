<?php
class Database
{
    private $db = "";
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "bank_soal";
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname",
                $this->username,
                $this->password
            );
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (Exception $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM $tabel");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUser($username)
{
    $query = $this->db->prepare(
        "SELECT * FROM users WHERE username = :username"
    );

    $query->execute(['username' => $username]);

    return $query->fetch(PDO::FETCH_ASSOC);
}

    public function getConnection()
{   return $this->db;
}

}

?>