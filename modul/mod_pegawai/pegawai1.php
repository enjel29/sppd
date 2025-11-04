<?php
// Fungsi binarySearch
function binarySearch($array, $key, $search) {
    $left = 0;
    $right = count($array) - 1;

    while ($left <= $right) {
        $mid = floor(($left + $right) / 2);
        if ($array[$mid][$key] == $search) {
            return $array[$mid];
        } elseif ($array[$mid][$key] < $search) {
            $left = $mid + 1;
        } else {
            $right = $mid - 1;
        }
    }
    return null;
}

// Data untuk diuji
$data = array(
    array('nip' => '1001', 'nama' => 'John Doe'),
    array('nip' => '2002', 'nama' => 'Jane Doe'),
    array('nip' => '3003', 'nama' => 'Alice'),
    array('nip' => '4004', 'nama' => 'Bob'),
    array('nip' => '5005', 'nama' => 'Charlie')
);

// Uji kasus ketika elemen ada dalam data
$searchResult = binarySearch($data, 'nip', '2002');
if ($searchResult) {
    echo "Data ditemukan: ";
    print_r($searchResult);
} else {
    echo "Data tidak ditemukan.";
}

// Uji kasus ketika elemen tidak ada dalam data
$searchResult = binarySearch($data, 'nip', '6006');
if ($searchResult) {
    echo "Data ditemukan: ";
    print_r($searchResult);
} else {
    echo "Data tidak ditemukan.";
}
?>
