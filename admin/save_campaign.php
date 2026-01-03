<?php
header("Content-Type: application/json; charset=utf-8");

$dataDir = __DIR__ . "/data";
$file = $dataDir . "/campaigns.json";
$shopsFile = $dataDir . "/shoppings.json";

if (!is_dir($dataDir)) mkdir($dataDir, 0755, true);
if (!file_exists($file)) file_put_contents($file, "[]");
if (!file_exists($shopsFile)) file_put_contents($shopsFile, "[]");

$raw = file_get_contents("php://input");
$payload = json_decode($raw, true);
if (!is_array($payload)) $payload = $_POST;

function clean($v) { return trim((string)$v); }
function toBool($v) {
  if (is_bool($v)) return $v;
  $s = strtolower(trim((string)$v));
  return in_array($s, ["1","true","yes","on"], true);
}

// Dados da campanha
$id = clean($payload["id"] ?? "");
$name = clean($payload["name"] ?? "");
$shoppingId = clean($payload["shopping_id"] ?? "");
$start = clean($payload["start_date"] ?? "");
$end = clean($payload["end_date"] ?? "");
$active = isset($payload["active"]) ? toBool($payload["active"]) : false;

if ($name === "") {
  http_response_code(400);
  echo json_encode(["ok"=>false,"message"=>"Nome da campanha é obrigatório."]);
  exit;
}

// Resolve shopping_name pelo shopping_id (se informado)
$shoppingName = "";
$shops = json_decode(file_get_contents($shopsFile), true);
if (!is_array($shops)) $shops = [];
if ($shoppingId !== "") {
  foreach ($shops as $s) {
    if (($s["id"] ?? "") === $shoppingId) {
      $shoppingName = (string)($s["name"] ?? "");
      break;
    }
  }
}

// Carrega campanhas
$items = json_decode(file_get_contents($file), true);
if (!is_array($items)) $items = [];

$now = date("c");

if ($id === "") {
  $id = "camp_" . bin2hex(random_bytes(6));
  $items[] = [
    "id" => $id,
    "name" => $name,
    "shopping_id" => $shoppingId,
    "shopping_name" => $shoppingName,
    "start_date" => $start,
    "end_date" => $end,
    "active" => $active,
    "created_at" => $now,
    "updated_at" => $now
  ];
} else {
  $found = false;
  foreach ($items as &$it) {
    if (($it["id"] ?? "") === $id) {
      $it["name"] = $name;
      $it["shopping_id"] = $shoppingId;
      $it["shopping_name"] = $shoppingName;
      $it["start_date"] = $start;
      $it["end_date"] = $end;
      $it["active"] = $active;
      $it["updated_at"] = $now;
      $found = true;
      break;
    }
  }
  unset($it);

  if (!$found) {
    http_response_code(404);
    echo json_encode(["ok"=>false,"message"=>"Campanha não encontrada para editar."]);
    exit;
  }
}

file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo json_encode(["ok"=>true,"id"=>$id]);
