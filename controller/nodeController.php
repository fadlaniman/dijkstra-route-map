<?php

class NodesController

{
    private  $conn;
    private  $res;

    public function __construct(Database $db)
    {
        $this->conn = $db->getConnection();
    }

    public function show($id)
    {
        $sql = "SELECT * FROM nodes WHERE id='$id'";
        $this->res = $this->conn->query($sql);
        return $this->res;
    }

    public function index()
    {
        $sql = "SELECT * FROM nodes";
        $this->res = $this->conn->query($sql);
        return $this->res;
    }

    public function store()
    {
        $name = $_POST['name'];
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];
        $sql = "INSERT INTO nodes (name, latitude, longitude) VALUES ('$name', '$latitude', '$longitude')";
        $res = $this->conn->query($sql);
        if ($res) {
            $_SESSION['success'] = 'Data berhasil ditambahkan.';
            header('Location: ../node.php');
        } else {
            $_SESSION['error'] = $this->conn->error;
        }
    }

    public function update($id)
    {
        $name = $_POST['name'];
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];
        $sql = "UPDATE nodes SET name='$name' , latitude='$latitude', longitude='$longitude' WHERE id=$id";
        $res = $this->conn->query($sql);
        if ($res) {
            $_SESSION['success'] = 'Data berhasil diubah.';
            header('Location: ../node.php');
        } else {
            $_SESSION['error'] = $this->conn->error;
        }
    }

    public function destroy($id)
    {
        $sql = "DELETE FROM nodes WHERE id=$id";
        $res = $this->conn->query($sql);
        if ($res) {
            $_SESSION['success'] = 'Data berhasil dihapus.';
            header('Location: node.php');
            exit();
        } else {
            $_SESSION['error'] = $this->conn->error;
            exit();
        }
    }
}
