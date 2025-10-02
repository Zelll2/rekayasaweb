<?php
// Buat array
$data = array(
    "nama" => "Rudi",
    "umur" => 25,
    "hobi" => ["membaca", "menulis", "berenang"]
);

// Encode ke format JSON
$jsonData = json_encode($data);

// Tampilkan hasil JSON
echo "Hasil JSON:\n";
echo $jsonData;
?>

<?php
// Variabel JSON
$jsonString = '{"nama":"Rudi","umur":25,"hobi":["membaca","menulis","berenang"]}';

// Decode ke PHP Object
$objectData = json_decode($jsonString);

// Decode ke PHP Array
$arrayData = json_decode($jsonString, true);

// Akses nilai dari hasil decode (Object)
echo "\n\n--- Akses dari PHP Object ---\n";
echo "Nama: " . $objectData->nama . "\n";
echo "Umur: " . $objectData->umur . "\n";
echo "Hobi pertama: " . $objectData->hobi[0] . "\n";

// Akses nilai dari hasil decode (Array)
echo "\n--- Akses dari PHP Array ---\n";
echo "Nama: " . $arrayData["nama"] . "\n";
echo "Umur: " . $arrayData["umur"] . "\n";
echo "Hobi pertama: " . $arrayData["hobi"][0] . "\n";
?>
