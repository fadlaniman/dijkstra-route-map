<?php

class NodesController

{
    private  $conn;
    private  $res;

    public function __construct(Database $db)
    {
        $this->conn = $db->getConnection();
    }

    public function index()
    {
        $sql = "SELECT nodes.*, informations. author, phone, description, price, image FROM nodes LEFT JOIN informations ON nodes.id = informations.node_id ORDER BY nodes.id DESC";
        $this->res = $this->conn->query($sql);
        return $this->res;
    }

    public function show($id)
    {
        $sql = "SELECT nodes. *, informations. author, phone, description, price, image
            FROM nodes
            LEFT JOIN informations ON nodes.id = informations.node_id 
            WHERE nodes.id = '$id'";
        $this->res = $this->conn->query($sql);
        return $this->res;
    }

    public function store()
    {
        $name = $_POST['name'];
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];
        $category = $_POST['category'];
        $author = $_POST['author'] ?? null;
        $phone = $_POST['phone'] ?? null;
        $description = $_POST['description'] ?? null;
        $price = $_POST['price'] ?? null;

        try {
            $this->conn->begin_transaction();

            $sql = "INSERT INTO nodes (name, latitude, longitude, category) VALUES ('$name', '$latitude', '$longitude', '$category')";
            $res = $this->conn->query($sql);

            if (!$res) {
                throw new Exception("Gagal menambahkan data node: " . $this->conn->error);
            }

            if ($category == 'tambak') {
                $image = null;

                $node_id = $this->conn->insert_id;

                if (isset($_FILES['image'])) {
                    $image = $_FILES['image']['name'];
                    $targetDir = __DIR__ . "/../storage/";
                    $targetFile = $targetDir . $node_id . '-' .  basename($image);

                    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                    $allowedTypes = ['jpg', 'jpeg', 'png'];

                    if (in_array($imageFileType, $allowedTypes) && $_FILES['image']['size'] <= 10000000) {
                        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                            throw new Exception("Gagal mengirim file gambar.");
                        }
                    }
                }
                $image = '/storage' . '/' . $node_id . '-' . basename($image);
                $sql2 = "INSERT INTO informations (node_id, author, phone, description, price, image) 
                         VALUES ('$node_id', '$author', '$phone', '$description', '$price', '$image')";
                $res2 = $this->conn->query($sql2);

                if (!$res2) {
                    throw new Exception("Gagal menambahkan data informasi: " . $this->conn->error);
                }
            }

            $this->conn->commit();

            $_SESSION['success'] = 'Data berhasil ditambahkan.';
            header('Location: ../node.php');
            exit();
        } catch (Exception $e) {
            $this->conn->rollback();
            $_SESSION['error'] = $e->getMessage();
            exit();
        }
    }



    public function update($id)
    {
        $name = $_POST['name'];
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];
        $author = $_POST['author'] ?? null;
        $phone = $_POST['phone'] ?? null;
        $description = $_POST['description'] ?? null;
        $price = $_POST['price'] ?? null;

        try {
            $this->conn->begin_transaction();

            $sqlCategory = "SELECT category FROM nodes WHERE id = $id";
            $resultCategory = $this->conn->query($sqlCategory);
            if ($resultCategory->num_rows > 0) {
                $rowCategory = $resultCategory->fetch_assoc();
                $category = $rowCategory['category'];
            } else {
                throw new Exception("Node tidak ditemukan.");
            }

            $sql = "UPDATE nodes SET name='$name', latitude='$latitude', longitude='$longitude' WHERE id=$id";
            $this->conn->query($sql);

            if ($category === 'tambak') {
                $image = null;
                $sqlImage = "SELECT image FROM informations WHERE node_id = $id";
                $resultImage = $this->conn->query($sqlImage);

                if ($resultImage->num_rows > 0) {
                    $rowImage = $resultImage->fetch_assoc();
                    $imagePath = __DIR__ . "/.." . $rowImage['image'];
                    if (file_exists($imagePath)) {
                        if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
                            unlink($imagePath);
                        } else {
                            $image = $rowImage['image'];
                        }
                    }
                }

                if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
                    $image = $_FILES['image']['name'];
                    $targetDir = __DIR__ . "/../storage/";
                    $targetFile = $targetDir . $id . '-' . basename($image);
                    $image = '/storage' . '/' . $id . '-' . basename($image);

                    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                    $allowedTypes = ['jpg', 'jpeg', 'png'];

                    if (in_array($imageFileType, $allowedTypes) && $_FILES['image']['size'] <= 10000000) {
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                        } else {
                            throw new Exception("Gagal mengunggah gambar.");
                        }
                    } else {
                        throw new Exception("Format file tidak didukung atau ukuran file terlalu besar.");
                    }
                }

                $sql2 = "UPDATE informations SET author='$author', phone='$phone', description='$description', price='$price', image='$image' WHERE node_id = $id";
                $res2 = $this->conn->query($sql2);

                if (!$res2) {
                    throw new Exception("Gagal memperbarui data informasi: " . $this->conn->error);
                }
            }

            $this->conn->commit();

            $_SESSION['success'] = 'Data berhasil diubah.';
            header('Location: ../node.php');
            exit();
        } catch (Exception $e) {
            $this->conn->rollback();
            $_SESSION['error'] = $e->getMessage();
            header('Location: ../node.php');
            exit();
        }
    }

    public function destroy($id)
    {
        try {
            $sql = "SELECT image FROM informations WHERE node_id = $id";
            $result = $this->conn->query($sql);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $imagePath =  __DIR__ . "/.." . $row['image'];
                if (file_exists($imagePath)) {
                    if (unlink($imagePath)) {
                        echo "File gambar berhasil dihapus.";
                    } else {
                        echo "Gagal menghapus file gambar.";
                    }
                } else {
                    echo "File gambar tidak ditemukan.";
                }
            }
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
        } catch (Exception $e) {
        }
    }
}
