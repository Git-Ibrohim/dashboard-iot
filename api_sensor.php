<?php
header("Content-Type: application/json");
date_default_timezone_set('Asia/Jakarta');

$data = [
    "suhu" => rand(250, 350) / 10,
    "kelembapan" => rand(600, 900) / 10,
    "waktu" => date("H:i:s")
];

echo json_encode($data);
?>