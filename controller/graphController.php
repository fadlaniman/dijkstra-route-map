<?php

class GraphController
{
    private  $conn;
    private  $res;

    public function __construct(Database $db)
    {
        $this->conn = $db->getConnection();
    }

    public function show($id)
    {
        $sql = "SELECT g.*, 
       ns.name AS start_node_name, 
       ns.latitude AS start_latitude, 
       ns.longitude AS start_longitude, 
       ne.name AS end_node_name, 
       ne.latitude AS end_latitude, 
       ne.longitude AS end_longitude
       FROM graphs g INNER JOIN nodes ns ON g.start_node_id = ns.id INNER JOIN nodes ne ON g.end_node_id = ne.id
       WHERE g.id = '$id'";
        $this->res = $this->conn->query($sql);
        return $this->res;
    }

    public function index()
    {
        $sql = "SELECT g.*, 
        ns.name AS start_node_name,
        ns.latitude AS start_latitude, 
        ns.longitude AS start_longitude, 
        ne.name AS end_node_name,
        ne.latitude AS end_latitude, 
        ne.longitude AS end_longitude
        FROM graphs g
        INNER JOIN nodes ns ON g.start_node_id = ns.id
        INNER JOIN nodes ne ON g.end_node_id = ne.id";
        $this->res = $this->conn->query(query: $sql);
        return $this->res;
    }

    public function store()
    {
        $start_node_id = $_POST['start_node_id'];
        $end_node_id = $_POST['end_node_id'];
        $distance = $_POST['distance'];
        $sql = "INSERT INTO graphs (start_node_id, end_node_id, distance) VALUES ('$start_node_id', '$end_node_id', '$distance')";
        $res = $this->conn->query($sql);
        if ($res) {
            $_SESSION['success'] = 'Data berhasil ditambahkan.';
            header('Location: ../graph.php');
        } else {
            $_SESSION['error'] =  $this->conn->error;
        }
    }

    public function update($id)
    {
        $distance = $_POST['distance'];
        $sql = "UPDATE graphs SET distance='$distance' WHERE id='$id'";
        $res = $this->conn->query($sql);
        if ($res) {
            $_SESSION['success'] = 'Data berhasil diubah.';
            header('Location: ../graph.php');
        } else {
            $_SESSION['error'] =  $this->conn->error;
        }
    }

    public function destroy($id)
    {
        $sql = "DELETE FROM graphs WHERE id=$id";
        $res = $this->conn->query($sql);
        if ($res) {
            $_SESSION['success'] = 'Data berhasil dihapus.';
            header('Location: graph.php');
            exit();
        } else {
            $_SESSION['error'] =  $this->conn->error;
            exit();
        }
    }
}
