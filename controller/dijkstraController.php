<?php


class DijkstraController
{

    private $adj_matrix;
    private $size;
    private $vertex_data; // Menyimpan data vertex dengan ID asli
    private $vertex_map;  // Memetakan ID asli ke indeks array

    public function __construct($size)
    {
        // Inisialisasi matriks ketetanggaan dengan ukuran yang diberikan
        $this->adj_matrix = array_fill(0, $size, array_fill(0, $size, 0));
        $this->size = $size;
        $this->vertex_data = [];  // Array untuk data vertex (menggunakan ID asli)
        $this->vertex_map = [];   // Pemetaan ID ke indeks array
    }

    // Menambahkan vertex dengan koordinat (latitude dan longitude)
    public function addVertexData($vertex, $data, $lat, $lng)
    {
        if (!isset($this->vertex_map[$vertex])) {
            // Memetakan ID vertex asli ke indeks array
            $index = count($this->vertex_data);
            $this->vertex_data[$index] = ['name' => $data, 'lat' => $lat, 'lng' => $lng];
            $this->vertex_map[$vertex] = $index;
        }
    }

    // Menambahkan edge
    public function addEdge($start_id, $end_id, $weight)
    {
        $start_index = $this->vertex_map[$start_id];
        $end_index = $this->vertex_map[$end_id];

        // Mengisi matriks ketetanggaan dengan bobot edge
        $this->adj_matrix[$start_index][$end_index] = $weight;
        $this->adj_matrix[$end_index][$start_index] = $weight; // Untuk graf tak berarah
    }

    // Algoritma Dijkstra
    public function dijkstra($start_vertex_data, $end_vertex_data)
    {
        $start_vertex = array_search($start_vertex_data, array_column($this->vertex_data, 'name'));
        $end_vertex = array_search($end_vertex_data, array_column($this->vertex_data, 'name'));

        if ($start_vertex === false || $end_vertex === false) {
            header('Location: index.php');
            $_SESSION['error'] = 'Data node tidak ditemukan.';
            throw new Exception("Data node tidak ditemukan.");
        }

        // Inisialisasi jarak dan predecessors
        $distances = array_fill(0, $this->size, INF);
        $predecessors = array_fill(0, $this->size, null);
        $distances[$start_vertex] = 0;
        $visited = array_fill(0, $this->size, false);

        // Loop untuk mencari vertex dengan jarak terkecil
        for ($i = 0; $i < $this->size; $i++) {
            $min_distance = INF;
            $u = null;

            // Mencari vertex dengan jarak terkecil yang belum dikunjungi
            for ($j = 0; $j < $this->size; $j++) {
                if (!$visited[$j] && $distances[$j] < $min_distance) {
                    $min_distance = $distances[$j];
                    $u = $j;
                }
            }

            if ($u === null || $u === $end_vertex) {
                break;
            }

            // Menandai vertex u sebagai sudah dikunjungi
            $visited[$u] = true;

            // Mengupdate jarak untuk tetangga vertex u
            for ($v = 0; $v < $this->size; $v++) {
                if ($this->adj_matrix[$u][$v] != 0 && !$visited[$v]) {
                    $alt = $distances[$u] + $this->adj_matrix[$u][$v];
                    if ($alt < $distances[$v]) {
                        $distances[$v] = $alt;
                        $predecessors[$v] = $u;
                    }
                }
            }
        }

        // Mengembalikan jarak ke tujuan dan jalur terpendek dengan koordinat
        return [$distances[$end_vertex], $this->getPathWithCoordinates($predecessors, $start_vertex_data, $end_vertex_data)];
    }

    // Menghasilkan jalur terpendek dengan koordinat
    private function getPathWithCoordinates($predecessors, $start_vertex_data, $end_vertex_data)
    {
        $path = [];
        $coordinates = [];

        $current = array_search($end_vertex_data, array_column($this->vertex_data, 'name'));

        while ($current !== null) {
            // Menambahkan vertex ke jalur
            array_unshift($path, $this->vertex_data[$current]['name']);
            // Menambahkan koordinat vertex ke jalur
            array_unshift($coordinates, ['lat' => $this->vertex_data[$current]['lat'], 'lng' => $this->vertex_data[$current]['lng']]);
            $current = $predecessors[$current];
            if ($current === array_search($start_vertex_data, array_column($this->vertex_data, 'name'))) {
                array_unshift($path, $start_vertex_data);
                array_unshift($coordinates, ['lat' => $this->vertex_data[$current]['lat'], 'lng' => $this->vertex_data[$current]['lng']]);
                break;
            }
        }
        $_SESSION['success'] = 'Rute terdekat berhasil ditemukan.';
        return ['path' => implode(' -> ', $path), 'coordinates' => $coordinates];
    }
}
