<?php
header("Content-Type: application/json; charset=utf-8");

$dataDir = __DIR__ . "/data";
$file = $dataDir . "/shoppings.json";

if (!is_dir($dataDir)) mkdir($dataDir, 0755, true);
if (!file_exists($file)) file_put_contents($file, "[]");

$raw = file_get_contents("php://input");
$payload = json_decode($raw, true);
if (!is_array($payload)) $payload = $_POST;

function clean($v) { return trim((string)$v); }
function toBool($v) {
  if (is_bool($v)) return $v;
  $s = strtolower(trim((string)$v));
  return in_array($s, ["1","true","yes","on"], true);
}

$id = clean($payload["id"] ?? "");
$name = clean($payload["name"] ?? "");
$cnpj = clean($payload["cnpj"] ?? "");
$city = clean($payload["city"] ?? "");
$state = clean($payload["state"] ?? "");
$address = clean($payload["address"] ?? "");
$active = isset($payload["active"]) ? toBool($payload["active"]) : true;

if ($name === "") {
  http_response_code(400);
  echo json_encode(["ok"=>false,"message"=>"Nome do shopping é obrigatório."]);
  exit;
}

$items = json_decode(file_get_contents($file), true);
if (!is_array($items)) $items = [];

$now = date("c");

if ($id === "") {
  $id = "shop_" . bin2hex(random_bytes(6));
  $items[] = [
    "id" => $id,
    "name" => $name,
    "cnpj" => $cnpj,
    "city" => $city,
    "state" => $state,
    "address" => $address,
    "active" => $active,
    "created_at" => $now,
    "updated_at" => $now
  ];
} else {
  $found = false;
  foreach ($items as &$it) {
    if (($it["id"] ?? "") === $id) {
      $it["name"] = $name;
      $it["cnpj"] = $cnpj;
      $it["city"] = $city;
      $it["state"] = $state;
      $it["address"] = $address;
      $it["active"] = $active;
      $it["updated_at"] = $now;
      $found = true;
      break;
    }
  }
  unset($it);

  if (!$found) {
    http_response_code(404);
    echo json_encode(["ok"=>false,"message"=>"Shopping não encontrado para editar."]);
    exit;
  }
}

file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo json_encode(["ok"=>true,"id"=>$id]);
