<?php
require_once "controller.php";
$data = get_movie();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Next Marvel movie</title>
</head>
<body>

<h1>Next Marvel movie</h1>
<h2>By Adrià Garcia</h2>

<h3><?= $data["title"] ?></h3>
<p><?= $data["overview"] ?></p>

<img src="<?= $data["poster_url"] ?>" alt="<?= $data["title"] ?>">

<p>Release date: <?=  $data["release_date"] ?></p>

<p>Days until release: <?= $data["days_until"] ?></p>

<p>The next marvel movie / show is: <?= $data["following_production"]["title"] ?>  which will be released in <?= $data["following_production"]["days_until"] ?> days.</p>

<img src="<?= $data["following_production"]["poster_url"] ?>" alt="<?= $data["following_production"]["title"] ?>">


</body>
</html>