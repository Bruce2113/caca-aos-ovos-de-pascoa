<?php
header("Content-Type: application/json; charset=utf-8");

$dataDir = __DIR__ . "/data";
$file = $dataDir . "/eggs.json";
$campaignsFile = $dataDir . "/campaigns.json";
$prizesFile = $dataDir . "/prizes.json"; // se nao existir, tudo bem

if (!is_dir($dataDir)) mkdir($dataDir, 0755, true);
if (!file_exists($file)) file_put_contents($file, "[]");
if (!file_exists($campaignsFile)) file_put_contents($campaignsFile, "[]");

$raw = file_get_contents("php://input");
$payload = json_decode($raw, true);
if (!is_array($payload)) $payload = $_POST;

function clean($v) { return trim((string)$v); }

function toBool($v) {
  if (is_bool($v)) return $v;
  $s = strtolower(trim((string)$v));
  return in_array($s, ["1","true","yes","on"], true);
}

function toNullableFloat($v) {
  if ($v === null) return null;

  // Se vier number do JSON, ok
  if (is_int($v) || is_float($v)) return (float)$v;

  // Se vier string: normaliza (troca virgula por ponto)
  if (is_string($v)) {
    $s = trim($v);
    if ($s === "") return null;
    $s = str_replace(",", ".", $s);

    // remove espacos
    $s = preg_replace('/\s+/', '', $s);

    // valida numero
    if (!is_numeric($s)) return null;

    return (float)$s;
  }

  // Outros tipos (array, bool etc)
  return null;
}

$id = clean($payload["id"] ?? "");
$title = clean($payload["title"] ?? "");
$campaignId = clean($payload["campaign_id"] ?? "");
$prizeId = clean($payload["prize_id"] ?? "");

$lat = toNullableFloat($payload["lat"] ?? null);
$lng = toNullableFloat($payload["lng"] ?? null);
$accuracy = toNullableFloat($payload["accuracy"] ?? null);

$active = isset($payload["active"]) ? toBool($payload["active"]) : true;

// Validacoes
if ($title === "") {
  http_response_code(400);
  echo json_encode(["ok"=>false,"message"=>"Identificacao/Nome do ovo e obrigatorio."]);
  exit;
}
if ($campaignId === "") {
  http_response_code(400);
  echo json_encode(["ok"=>false,"message"=>"Campanha e obrigatoria."]);
  exit;
}
if ($lat === null || $lng === null) {
  http_response_code(400);
  echo json_encode(["ok"=>false,"message"=>"Latitude/Longitude invalidas (nao numericas)."]);
  exit;
}
if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
  http_response_code(400);
  echo json_encode(["ok"=>false,"message"=>"Latitude/Longitude fora do intervalo permitido."]);
  exit;
}

// Resolve campaign_name
$campaignName = "";
$campaigns = json_decode(file_get_contents($campaignsFile), true);
if (!is_array($campaigns)) $campaigns = [];
foreach ($campaigns as $c) {
  if (($c["id"] ?? "") === $campaignId) {
    $campaignName = (string)($c["name"] ?? "");
    break;
  }
}

// Resolve prize_name (se existir)
$prizeName = "";
if (file_exists($prizesFile)) {
  $prizes = json_decode(file_get_contents($prizesFile), true);
  if (is_array($prizes)) {
    foreach ($prizes as $p) {
      if (($p["id"] ?? "") === $prizeId) {
        $prizeName = (string)($p["name"] ?? "");
        break;
      }
    }
  }
}

$items = json_decode(file_get_contents($file), true);
if (!is_array($items)) $items = [];

$now = date("c");

if ($id === "") {
  $id = "egg_" . bin2hex(random_bytes(6));
  $items[] = [
    "id" => $id,
    "title" => $title,
    "campaign_id" => $campaignId,
    "campaign_name" => $campaignName,
    "prize_id" => $prizeId,
    "prize_name" => $prizeName,
    "lat" => $lat,
    "lng" => $lng,
    "accuracy" => $accuracy, // opcional
    "active" => $active,
    "created_at" => $now,
    "updated_at" => $now
  ];
} else {
  $found = false;
  foreach ($items as &$it) {
    if (($it["id"] ?? "") === $id) {
      $it["title"] = $title;
      $it["campaign_id"] = $campaignId;
      $it["campaign_name"] = $campaignName;
      $it["prize_id"] = $prizeId;
      $it["prize_name"] = $prizeName;
      $it["lat"] = $lat;
      $it["lng"] = $lng;
      $it["accuracy"] = $accuracy;
      $it["active"] = $active;
      $it["updated_at"] = $now;
      $found = true;
      break;
    }
  }
  unset($it);

  if (!$found) {
    http_response_code(404);
    echo json_encode(["ok"=>false,"message"=>"Ovo nao encontrado para editar."]);
    exit;
  }
}

file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo json_encode(["ok"=>true,"id"=>$id]);
