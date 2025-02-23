<?php

class DijkstraController
{
    public $adj_matrix;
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

    // Fungsi untuk menghitung jarak menggunakan rumus Haversine
    public function calculate_distance($lat1, $lon1, $lat2, $lon2)
    {
        $earth_radius = 6371; // Radius Bumi dalam kilometer

        if ($lat1 == '' || $lat2 == '') {
            header('Location: index.php');
            $_SESSION['error'] = 'Pilih lokasi awal.';
        }

        // Menghitung perbedaan koordinat
        $lat_diff = deg2rad($lat2 - $lat1);
        $lon_diff = deg2rad($lon2 - $lon1);

        // Menghitung jarak menggunakan rumus Haversine
        $a = sin($lat_diff / 2) * sin($lat_diff / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($lon_diff / 2) * sin($lon_diff / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        // Menghitung jarak
        $distance = $earth_radius * $c;
        return $distance; // Jarak dalam kilometer
    }

    public function findNearNode($lat, $lng, $nodes)
    {
        $coordinates = [];

        // Menambahkan titik awal (koordinat awal) sebagai node pertama
        $coordinates[] = [
            'name' => 'T0',
            'lat' => $lat,
            'lng' => $lng,
            'distance' => 0 // Jarak ke dirinya sendiri adalah 0
        ];

        // Menghitung jarak untuk setiap node
        foreach ($nodes as $node) {
            $distance = $this->calculate_distance($lat, $lng, $node['latitude'], $node['longitude']);
            $coordinates[] = [
                'name' => $node['name'],
                'lat' => $node['latitude'],
                'lng' => $node['longitude'],
                'distance' => $distance
            ];
        }

        // Menyortir array berdasarkan jarak (dari yang terdekat)
        usort($coordinates, function ($a, $b) {
            return $a['distance'] <=> $b['distance'];
        });

        // Mengembalikan path dari node awal ke node yang paling dekat
        // Node pertama adalah titik awal, node kedua adalah node terdekat
        return [
            0 => $coordinates[0], // Titik awal
            1 => $coordinates[1] // Node terdekat
        ];
    }

    // Algoritma Dijkstra
    public function dijkstra($start_vertex_data, $end_vertex_data)
    {
        $start_vertex = array_search($start_vertex_data, array_column($this->vertex_data, 'name'));
        $end_vertex = array_search($end_vertex_data, array_column($this->vertex_data, 'name'));

        if ($start_vertex === false || $end_vertex === false) {
            header('Location: index.php');
            $_SESSION['error'] = 'Pilih lokasi tujuan.';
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

    // Fungsi baru untuk mencari jalur terdekat dari titik awal ke titik tujuan
    public function findShortestPathFromLocation($start_lat, $start_lng, $end_vertex_data, $nodes)
    {
        // Mencari node terdekat dari titik awal
        $nearNode = $this->findNearNode($start_lat, $start_lng, $nodes);

        // Data titik awal
        $start_point = [
            'name' => 'Start Point',
            'lat' => $start_lat,
            'lng' => $start_lng
        ];

        // Node terdekat
        $nearest_node = $nearNode[1];

        // Jarak dari titik awal ke node terdekat
        $distance_to_nearest_node = $this->calculate_distance($start_lat, $start_lng, $nearest_node['lat'], $nearest_node['lng']);

        // Menggunakan node terdekat sebagai titik awal dalam pencarian jalur terpendek
        $start_vertex_data = $nearest_node['name'];

        // Memanggil fungsi dijkstra dengan node terdekat sebagai titik awal
        list($dijkstra_distance, $dijkstra_path) = $this->dijkstra($start_vertex_data, $end_vertex_data);

        // Total jarak = jarak dari titik awal ke node terdekat + jarak dari node terdekat ke tujuan
        $total_distance = $distance_to_nearest_node + $dijkstra_distance;

        // Gabungkan jalur dari titik awal ke node terdekat dengan jalur dari node terdekat ke tujuan
        $full_path = [
            'path' => 'Start Point -> ' . $dijkstra_path['path'],
            'coordinates' => array_merge(
                [['lat' => $start_lat, 'lng' => $start_lng]], // Titik awal
                $dijkstra_path['coordinates'] // Jalur dari node terdekat ke tujuan
            )
        ];

        return [$total_distance, $full_path];
    }
}
