<?php
header("Content-Type: application/json; charset=utf-8");

// =============================
// Paths
// =============================
$adminDir = __DIR__;
$dataDir  = $adminDir . "/data";
$floorplansFile = $dataDir . "/floorplans.json";

// raiz do projeto
$projectRoot = dirname($adminDir);
$uploadsDirFs  = $projectRoot . "/uploads/floorplans";
$uploadsDirUrl = "/uploads/floorplans";

// =============================
// Garantir pastas/arquivos
// =============================
if (!is_dir($dataDir)) {
  mkdir($dataDir, 0755, true);
}
if (!is_dir($uploadsDirFs)) {
  mkdir($uploadsDirFs, 0755, true);
}
if (!file_exists($floorplansFile)) {
  file_put_contents($floorplansFile, "{}");
}

// =============================
// Helpers
// =============================
function fail($msg, $code = 400){
  http_response_code($code);
  echo json_encode(["ok"=>false,"message"=>$msg], JSON_UNESCAPED_UNICODE);
  exit;
}

function toFloatOrNull($v){
  $v = str_replace(",", ".", trim((string)$v));
  return is_numeric($v) ? (float)$v : null;
}

// =============================
// Dados básicos
// =============================
$shoppingId = trim($_POST["shopping_id"] ?? "");
if ($shoppingId === "") {
  fail("shopping_id é obrigatório.");
}

$swLat = toFloatOrNull($_POST["sw_lat"] ?? "");
$swLng = toFloatOrNull($_POST["sw_lng"] ?? "");
$neLat = toFloatOrNull($_POST["ne_lat"] ?? "");
$neLng = toFloatOrNull($_POST["ne_lng"] ?? "");

$forceOverlay = !empty($_POST["force_overlay"]);

// =============================
// Validar bounds (se enviados)
// =============================
$hasAnyBounds = ($swLat !== null || $swLng !== null || $neLat !== null || $neLng !== null);

if ($hasAnyBounds) {
  if ($swLat === null || $swLng === null || $neLat === null || $neLng === null) {
    fail("Bounds incompletos. Informe SW lat/lng e NE lat/lng.");
  }
  if ($swLat > $neLat) fail("SW.lat deve ser menor que NE.lat.");
  if ($swLng > $neLng) fail("SW.lng deve ser menor que NE.lng.");
}

// =============================
// Carregar floorplans.json atual
// =============================
$floorplans = json_decode(file_get_contents($floorplansFile), true);
if (!is_array($floorplans)) $floorplans = [];

// =============================
// Upload do arquivo (opcional)
// =============================
$imageUrl = $floorplans[$shoppingId]["image_url"] ?? "";

if (!empty($_FILES["file"]) && $_FILES["file"]["error"] !== UPLOAD_ERR_NO_FILE) {

  if ($_FILES["file"]["error"] !== UPLOAD_ERR_OK) {
    fail("Erro no upload do arquivo.");
  }

  $tmp  = $_FILES["file"]["tmp_name"];
  $name = $_FILES["file"]["name"];
  $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));

  $allowedImg = ["png","jpg","jpeg"];
  $allowedPdf = ["pdf"];

  $baseName = "planta_" . $shoppingId . "_" . time();

  // =============================
  // Imagens
  // =============================
  if (in_array($ext, $allowedImg, true)) {

    $destFs  = $uploadsDirFs . "/" . $baseName . "." . $ext;
    $destUrl = $uploadsDirUrl . "/" . $baseName . "." . $ext;

    if (!move_uploaded_file($tmp, $destFs)) {
      fail("Falha ao salvar a imagem.");
    }

    $imageUrl = $destUrl;
  }

  // =============================
  // PDF (requer Imagick)
  // =============================
  elseif (in_array($ext, $allowedPdf, true)) {

    if (!extension_loaded("imagick")) {
      fail("PDF enviado, mas o servidor não possui a extensão Imagick.");
    }

    try {
      $img = new Imagick();
      $img->setResolution(200, 200);
      $img->readImage($tmp . "[0]"); // primeira página
      $img->setImageFormat("png");

      $destFs  = $uploadsDirFs . "/" . $baseName . ".png";
      $destUrl = $uploadsDirUrl . "/" . $baseName . ".png";

      $img->writeImage($destFs);
      $img->clear();
      $img->destroy();

      $imageUrl = $destUrl;

    } catch (Throwable $e) {
      fail("Falha ao converter PDF: " . $e->getMessage());
    }
  }

  else {
    fail("Formato não suportado. Use PNG, JPG ou PDF.");
  }
}

// =============================
// Atualizar registro
// =============================
if (!isset($floorplans[$shoppingId])) {
  $floorplans[$shoppingId] = [];
}

if ($imageUrl) {
  $floorplans[$shoppingId]["image_url"] = $imageUrl;
}

if ($hasAnyBounds) {
  $floorplans[$shoppingId]["bounds"] = [
    "sw" => ["lat"=>$swLat, "lng"=>$swLng],
    "ne" => ["lat"=>$neLat, "lng"=>$neLng],
  ];
}

$floorplans[$shoppingId]["force_overlay"] = $forceOverlay;
$floorplans[$shoppingId]["updated_at"] = date("c");

// =============================
// Salvar JSON
// =============================
$ok = file_put_contents(
  $floorplansFile,
  json_encode($floorplans, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
);

if ($ok === false) {
  fail("Falha ao gravar floorplans.json", 500);
}

// =============================
echo json_encode([
  "ok" => true,
  "data" => $floorplans[$shoppingId]
], JSON_UNESCAPED_UNICODE);
