<?php
require_once __DIR__ . "/config.php";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Caça aos Ovos – Painel Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style>
    body {
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      background: #f4f6fb;
    }

    header {
      background: #5b3fd9;
      color: #fff;
      padding: 16px 24px;
    }

    header h1 {
      margin: 0;
      font-size: 20px;
    }

    nav {
      background: #fff;
      padding: 12px 20px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.06);
    }

    nav a {
      margin-right: 14px;
      text-decoration: none;
      color: #333;
      font-size: 14px;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .container {
      padding: 24px;
    }

    .card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<header>
  <h1>🐰 Caça aos Ovos de Páscoa — Painel Master</h1>
</header>

<nav>
  <a href="dashboard.php">Dashboard</a>
  <a href="shoppings.php">Shoppings</a>
  <a href="submasters.php">Sub-Masters</a>
  <a href="campanhas.php">Campanhas</a>
  <a href="brindes.php">Brindes</a>
  <a href="mapa.php">Mapa</a>
  <a href="ovos.php">Ovos</a>
  <a href="planta.php">Planta</a>
  <a href="jogadores.php">Jogadores</a>
  <a href="relatorios.php">Relatórios</a>
  <a href="auditoria.php">Auditoria</a>
  <a href="configuracoes.php">Configurações</a>
</nav>

<div class="container">
