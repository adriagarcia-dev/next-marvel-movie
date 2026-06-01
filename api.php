<?php
const API_URL = "https://whenisthenextmcufilm.com/api";

function get_data () {
    $curlHandle = curl_init(API_URL);

    curl_setopt($curlHandle, CURLOPT_RETURNTRANSFER, true);

    $result = curl_exec($curlHandle);

    $data = json_decode($result, true);
    
    return $data;
}
?>