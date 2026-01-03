<?php
// configuracoes.php (UTF-8)
require_once __DIR__ . "/header.php";

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }

$settingsFile = __DIR__ . "/data/settings.json";

// Defaults (inclui os novos campos anti-travamento)
$settings = [
  "gps_enabled" => true,
  "gps_radius_meters" => 50,
  "performance_mode" => false,
  "gps_permission_text" => "Para encontrar os ovos mais próximos de você, precisamos acessar sua localização. Usamos o GPS apenas durante o jogo.",
  // NOVOS:
  "gps_throttle_ms" => 1500,      // throttle do watchPosition (ms)
  "accuracy_softener_m" => 12     // “amaciador” de accuracy (m) para não ficar alternando estado
];

if (file_exists($settingsFile)) {
  $loaded = json_decode(file_get_contents($settingsFile), true);
  if (is_array($loaded)) $settings = array_merge($settings, $loaded);
}

$gpsEnabled = !empty($settings["gps_enabled"]);
$radius = (int)($settings["gps_radius_meters"] ?? 50);
$perf = !empty($settings["performance_mode"]);
$permText = (string)($settings["gps_permission_text"] ?? "");

$throttle = (int)($settings["gps_throttle_ms"] ?? 1500);
if ($throttle < 500) $throttle = 500;
if ($throttle > 10000) $throttle = 10000;

$softAcc = (int)($settings["accuracy_softener_m"] ?? 12);
if ($softAcc < 0) $softAcc = 0;
if ($softAcc > 50) $softAcc = 50;
?>

<div class="card">
  <h2>TELA 13 — Configurações do Sistema</h2>
  <p>Use as opções abaixo para ajustar o comportamento global do app.</p>

  <hr style="border:0;border-top:1px solid #eee;margin:16px 0;">

  <h3>GPS do Jogador</h3>

  <label style="display:flex;align-items:center;gap:10px;">
    <input id="gps_enabled" type="checkbox" <?= $gpsEnabled ? "checked" : "" ?> />
    <strong>Ativar mapa/GPS para localizar ovos</strong>
  </label>

  <div style="margin-top:14px;display:flex;gap:16px;flex-wrap:wrap;align-items:flex-end;">
    <div>
      <label for="gps_radius_meters"><strong>Raio de detecção (metros)</strong></label><br>
      <input
        id="gps_radius_meters"
        type="number"
        min="5"
        max="500"
        value="<?= h((string)$radius) ?>"
        style="width:180px;padding:8px;border:1px solid #ddd;border-radius:10px;"
      />
      <div style="margin-top:6px;color:#444;font-size:13px;">
        Sugestão: <strong>30 a 80m</strong> (crianças maior, adolescentes menor).
      </div>
    </div>

    <div>
      <label for="gps_throttle_ms"><strong>Frequência do GPS (ms)</strong></label><br>
      <input
        id="gps_throttle_ms"
        type="number"
        min="500"
        max="10000"
        value="<?= h((string)$throttle) ?>"
        style="width:180px;padding:8px;border:1px solid #ddd;border-radius:10px;"
      />
      <div style="margin-top:6px;color:#444;font-size:13px;">
        Mais alto = <strong>menos travamentos</strong>. Sugestão: <strong>1200–2500</strong>.
      </div>
    </div>

    <div>
      <label for="accuracy_softener_m"><strong>Suavizar precisão (m)</strong></label><br>
      <input
        id="accuracy_softener_m"
        type="number"
        min="0"
        max="50"
        value="<?= h((string)$softAcc) ?>"
        style="width:180px;padding:8px;border:1px solid #ddd;border-radius:10px;"
      />
      <div style="margin-top:6px;color:#444;font-size:13px;">
        Evita “piscar” entre perto/longe quando o GPS oscila.
      </div>
    </div>
  </div>

  <hr style="border:0;border-top:1px solid #eee;margin:16px 0;">

  <h3>Modo Performance</h3>

  <label style="display:flex;align-items:center;gap:10px;">
    <input id="performance_mode" type="checkbox" <?= $perf ? "checked" : "" ?> />
    <strong>Ativar modo performance</strong>
  </label>

  <p style="margin-top:8px;color:#444;">
    Reduz recursos pesados (menos animações/atualizações frequentes) em celulares mais simples.
  </p>

  <hr style="border:0;border-top:1px solid #eee;margin:16px 0;">

  <h3>Texto de Permissão do GPS</h3>

  <textarea
    id="gps_permission_text"
    rows="4"

    style="width:100%;padding:10px;border:1px solid #ddd;border-radius:10px;"
  ><?= h($permText) ?></textarea>

  <p style="margin-top:8px;color:#444;">
    Esse texto será exibido ao jogador antes de solicitar a localização.
  </p>

  <button id="btnSave" style="margin-top:14px;padding:10px 14px;border:0;border-radius:10px;background:#5b3fd9;color:#fff;cursor:pointer;">
    Salvar configurações
  </button>

  <span id="status" style="margin-left:10px;color:#333;"></span>
</div>

<script>
  const btn = document.getElementById('btnSave');
  const chkGps = document.getElementById('gps_enabled');
  const inpRadius = document.getElementById('gps_radius_meters');
  const chkPerf = document.getElementById('performance_mode');
  const txtPerm = document.getElementById('gps_permission_text');

  // NOVOS
  const inpThrottle = document.getElementById('gps_throttle_ms');
  const inpSoftAcc = document.getElementById('accuracy_softener_m');

  const statusEl = document.getElementById('status');

  btn.addEventListener('click', async () => {
    statusEl.textContent = 'Salvando...';

    const radius = parseInt(inpRadius.value || '50', 10);
    const throttle = parseInt(inpThrottle.value || '1500', 10);
    const softAcc = parseInt(inpSoftAcc.value || '12', 10);

    try {
      const res = await fetch('save_settings.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json; charset=utf-8'},
        body: JSON.stringify({
          gps_enabled: chkGps.checked,
          gps_radius_meters: Number.isFinite(radius) ? radius : 50,
          performance_mode: chkPerf.checked,
          gps_permission_text: txtPerm.value,

          // NOVOS
          gps_throttle_ms: Number.isFinite(throttle) ? throttle : 1500,
          accuracy_softener_m: Number.isFinite(softAcc) ? softAcc : 12
        })
      });

      const data = await res.json();
      if (!data.ok) throw new Error(data.message || 'Erro ao salvar');

      statusEl.textContent = '✅ Salvo!';
      setTimeout(() => statusEl.textContent = '', 2000);
    } catch (e) {
      statusEl.textContent = '❌ Falha ao salvar';
      console.error(e);
    }
  });
</script>

<?php require_once __DIR__ . "/footer.php"; ?>
