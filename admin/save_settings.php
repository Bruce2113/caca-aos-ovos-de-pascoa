<?php
// save_settings.php (UTF-8)
declare(strict_types=1);

header("Content-Type: application/json; charset=utf-8");

$dataDir = __DIR__ . "/data";
$settingsFile = $dataDir . "/settings.json";

if (!is_dir($dataDir)) {
  mkdir($dataDir, 0755, true);
}

// Lê payload (JSON ou form-data)
$raw = file_get_contents("php://input");
$payload = json_decode($raw ?: "", true);
if (!is_array($payload)) $payload = $_POST;

// Helpers
function toBool($v): bool {
  if (is_bool($v)) return $v;
  $s = strtolower(trim((string)$v));
  return in_array($s, ["1","true","yes","on"], true);
}

function clampInt($v, int $min, int $max, int $fallback): int {
  if (!is_numeric($v)) return $fallback;
  $n = (int)$v;
  if ($n < $min) $n = $min;
  if ($n > $max) $n = $max;
  return $n;
}

function cleanText($v, int $maxLen = 600): string {
  $s = trim((string)$v);
  if ($s === "") return "";
  // evita quebras/caracteres invisíveis que podem causar “problema de codificação” em alguns editores
  $s = str_replace(["\r\n", "\r"], "\n", $s);
  // limita tamanho
  if (mb_strlen($s, "UTF-8") > $maxLen) {
    $s = mb_substr($s, 0, $maxLen, "UTF-8");
  }
  return $s;
}

// Defaults (já com os campos novos anti-travamento)
$current = [
  "gps_enabled" => true,
  "gps_radius_meters" => 50,
  "performance_mode" => false,
  "gps_permission_text" => "Para encontrar os ovos mais próximos de você, precisamos acessar sua localização. Usamos o GPS apenas durante o jogo.",
  // NOVOS:
  "gps_throttle_ms" => 1500,
  "accuracy_softener_m" => 12
];

// Carrega existente (se houver)
if (file_exists($settingsFile)) {
  $existingRaw = file_get_contents($settingsFile);
  $existing = json_decode($existingRaw ?: "", true);
  if (is_array($existing)) {
    $current = array_merge($current, $existing);
  }
}

// Atualiza com o payload (mantém compatível com seu front)
if (array_key_exists("gps_enabled", $payload)) {
  $current["gps_enabled"] = toBool($payload["gps_enabled"]);
}

if (array_key_exists("gps_radius_meters", $payload)) {
  $current["gps_radius_meters"] = clampInt($payload["gps_radius_meters"], 5, 500, (int)$current["gps_radius_meters"]);
}

if (array_key_exists("performance_mode", $payload)) {
  $current["performance_mode"] = toBool($payload["performance_mode"]);
}

if (array_key_exists("gps_permission_text", $payload)) {
  $txt = cleanText($payload["gps_permission_text"]);
  if ($txt !== "") $current["gps_permission_text"] = $txt;
}

// NOVOS campos (opcionais no painel; se não vierem, mantém o atual)
if (array_key_exists("gps_throttle_ms", $payload)) {
  $current["gps_throttle_ms"] = clampInt($payload["gps_throttle_ms"], 500, 10000, (int)$current["gps_throttle_ms"]);
}

if (array_key_exists("accuracy_softener_m", $payload)) {
  $current["accuracy_softener_m"] = clampInt($payload["accuracy_softener_m"], 0, 50, (int)$current["accuracy_softener_m"]);
}

// Salva em UTF-8 (JSON_UNESCAPED_UNICODE preserva acentos)
$json = json_encode($current, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
if ($json === false) {
  http_response_code(500);
  echo json_encode(["ok" => false, "message" => "Falha ao gerar JSON: " . json_last_error_msg()]);
  exit;
}

// grava atomicamente para evitar arquivo corrompido
$tmp = $settingsFile . ".tmp";
if (file_put_contents($tmp, $json) === false || !rename($tmp, $settingsFile)) {
  @unlink($tmp);
  http_response_code(500);
  echo json_encode(["ok" => false, "message" => "Falha ao salvar settings.json"]);
  exit;
}

echo json_encode(["ok" => true, "data" => $current], JSON_UNESCAPED_UNICODE);
