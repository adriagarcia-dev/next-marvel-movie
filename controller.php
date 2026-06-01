<?php

require_once "api.php";

function get_movie() {
    $data = get_data();

    return [
        "title" => $data["title"],
        "days_until" => $data["days_until"],
        "release_date" => $data["release_date"],
        "poster_url" => $data["poster_url"],
        "overview" => $data["overview"],
        "following_production" => $data["following_production"]
    ];
}