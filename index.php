<?php

const API_URL = "https://whenisthenextmcufilm.com/api";

$ch = curl_init(API_URL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// ESTA ES LA LÍNEA MÁGICA:
// Desactiva la verificación del certificado SSL
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$data = json_decode($response, true);
?>

<head>
  <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>La próxima pelicula de Marvel</title>
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css">
</head>

<main>
  <section>
    <img src="<?= $data['poster_url'] ?? '' ?>" alt="Portada de la película">
  </section>

  <hgroup>
    <h1><?= $data['title'] ?? 'Título no disponible' ?></h1>
    <p>
      <strong>Fecha de estreno:</strong>
      <?= $data['release_date'] ?? 'Fecha no disponible' ?>
    </p>
    <p>
      <strong>La siguiente es:</strong>
      <?= $data["following_production"]["title"] ?? 'Película no disponible' ?>
    </p>
  </hgroup>
</main>

<style>
  :root {
    color-scheme: light dark;
  }

  body {
    display: grid;
    place-content: center;
  }

  section {
    display: flex;
    justify-content: center;
    text-align: center;
  }

  hgroup {
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
  }

  img {
    width: 200px;
    margin: 0 auto;
    border-radius: 1rem;
  }
</style>