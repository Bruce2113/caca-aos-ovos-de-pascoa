<?php
header("Content-Type: application/json; charset=utf-8");

$file = __DIR__ . "/data/campaigns.json";
if (!file_exists($file)) file_put_contents($file, "[]");

$raw = file_get_contents("php://input");
$payload = json_decode($raw, true);
if (!is_array($payload)) $payload = $_POST;

$id = trim((string)($payload["id"] ?? ""));
if ($id === "") {
  http_response_code(400);
  echo json_encode(["ok"=>false,"message"=>"ID é obrigatório."]);
  exit;
}

$items = json_decode(file_get_contents($file), true);
if (!is_array($items)) $items = [];

$before = count($items);
$items = array_values(array_filter($items, fn($it) => ($it["id"] ?? "") !== $id));
$after = count($items);

file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(["ok"=>true,"deleted"=>($before-$after)]);
