<?php
const API_URL = "https://whenisthenextmcufilm.com/api";

$ch = curl_init(API_URL);

function get_data (string $url) {
    $result = file_get_contents($url);
    $data = json_decode($result, true);
    return $data;
}

$data = get_data(API_URL);
?>