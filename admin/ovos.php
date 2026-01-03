<?php
require_once __DIR__ . "/header.php";

$dataDir = __DIR__ . "/data";
$file = $dataDir . "/eggs.json";
$campaignsFile = $dataDir . "/campaigns.json";
$prizesFile = $dataDir . "/prizes.json";

$items = [];
$campaigns = [];
$prizes = [];

if (file_exists($file)) {
  $loaded = json_decode(file_get_contents($file), true);
  if (is_array($loaded)) $items = $loaded;
}
if (file_exists($campaignsFile)) {
  $loadedC = json_decode(file_get_contents($campaignsFile), true);
  if (is_array($loadedC)) $campaigns = $loadedC;
}
if (file_exists($prizesFile)) {
  $loadedP = json_decode(file_get_contents($prizesFile), true);
  if (is_array($loadedP)) $prizes = $loadedP;
}

// Only active campaigns for placing eggs
$campaignsActive = array_values(array_filter($campaigns, fn($c) => !empty($c["active"])));

usort($campaignsActive, fn($a,$b) => strcmp(($a["name"] ?? ""), ($b["name"] ?? "")));
usort($prizes, fn($a,$b) => strcmp(($a["name"] ?? ""), ($b["name"] ?? "")));

// Eggs: active first, then most recent
usort($items, function($a, $b) {
  $aa = !empty($a["active"]) ? 1 : 0;
  $bb = !empty($b["active"]) ? 1 : 0;
  if ($aa !== $bb) return $bb <=> $aa;
  return strcmp(($b["updated_at"] ?? ""), ($a["updated_at"] ?? ""));
});

function h($s){ return htmlspecialchars((string)$s); }
?>

<div class="card">
  <h2>TELA 09 - Ovos (CRUD) - Gestao / Posicionamento</h2>
  <p>Cadastre ovos, vincule a uma campanha e defina latitude/longitude.</p>

  <hr style="border:0;border-top:1px solid #eee;margin:16px 0;">

  <h3 style="margin:0 0 10px 0;">Novo / Editar Ovo</h3>

  <input type="hidden" id="id" value="">

  <div style="display:flex;gap:12px;flex-wrap:wrap;">
    <div>
      <label><strong>Identificacao do ovo *</strong></label><br>
      <input id="title" type="text" placeholder="Ex: Ovo 001 - Praca de Alimentacao"
        style="width:340px;padding:8px;border:1px solid #ddd;border-radius:10px;">
    </div>

    <div>
      <label><strong>Campanha *</strong></label><br>
      <select id="campaign_id" style="width:320px;padding:8px;border:1px solid #ddd;border-radius:10px;">
        <option value="">Selecione</option>
        <?php foreach ($campaignsActive as $c): ?>
          <option value="<?= h($c["id"] ?? "") ?>"><?= h($c["name"] ?? "") ?></option>
        <?php endforeach; ?>
      </select>
      <div style="margin-top:6px;color:#666;font-size:12px;">
        Se nao aparecer, verifique se a campanha esta Ativa.
      </div>
    </div>

    <div>
      <label><strong>Brinde (opcional)</strong></label><br>
      <select id="prize_id" style="width:260px;padding:8px;border:1px solid #ddd;border-radius:10px;">
        <option value="">Nenhum</option>
        <?php foreach ($prizes as $p): ?>
          <option value="<?= h($p["id"] ?? "") ?>"><?= h($p["name"] ?? "") ?></option>
        <?php endforeach; ?>
      </select>
      <div style="margin-top:6px;color:#666;font-size:12px;">
        Brindes so aparecem se existir /admin/data/prizes.json.
      </div>
    </div>

    <div>
      <label><strong>Latitude *</strong></label><br>
      <input id="lat" inputmode="decimal" type="text" placeholder="-23.5629000"
        style="width:170px;padding:8px;border:1px solid #ddd;border-radius:10px;">
    </div>

    <div>
      <label><strong>Longitude *</strong></label><br>
      <input id="lng" inputmode="decimal" type="text" placeholder="-46.6544000"
        style="width:170px;padding:8px;border:1px solid #ddd;border-radius:10px;">
    </div>

    <div>
      <label><strong>Precisao (m)</strong></label><br>
      <input id="accuracy" type="text" readonly placeholder="-"
        style="width:120px;padding:8px;border:1px solid #ddd;border-radius:10px;background:#f7f7f7;">
    </div>

    <div style="display:flex;align-items:end;">
      <label style="display:flex;gap:8px;align-items:center;">
        <input id="active" type="checkbox" checked>
        <strong>Ativo</strong>
      </label>
    </div>
  </div>

  <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
    <button id="btnGeo" style="padding:10px 14px;border:1px solid #ddd;border-radius:10px;background:#fff;cursor:pointer;">
      Pegar minha localizacao (admin)
    </button>

    <button id="btnSave" style="padding:10px 14px;border:0;border-radius:10px;background:#5b3fd9;color:#fff;cursor:pointer;">
      Salvar
    </button>

    <button id="btnClear" style="padding:10px 14px;border:1px solid #ddd;border-radius:10px;background:#fff;cursor:pointer;">
      Limpar
    </button>

    <span id="status" style="margin-left:6px;"></span>
  </div>

  <hr style="border:0;border-top:1px solid #eee;margin:16px 0;">

  <h3 style="margin:0 0 10px 0;">Ovos cadastrados (<?= count($items) ?>)</h3>

  <div style="overflow:auto;">
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
      <thead>
        <tr>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Ativo</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Ovo</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Campanha</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Brinde</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Lat/Lng</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Acoes</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><?= !empty($it["active"]) ? "OK" : "-" ?></td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><strong><?= h($it["title"] ?? "") ?></strong></td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><?= h($it["campaign_name"] ?? "") ?></td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><?= h($it["prize_name"] ?? "") ?></td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;">
            <?= h((string)($it["lat"] ?? "")) ?><br>
            <?= h((string)($it["lng"] ?? "")) ?>
          </td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;white-space:nowrap;">
            <button
              class="btnEdit"
              data-item='<?= h(json_encode($it, JSON_UNESCAPED_UNICODE)) ?>'
              style="padding:6px 10px;border:1px solid #ddd;border-radius:10px;background:#fff;cursor:pointer;"
            >Editar</button>

            <button
              class="btnDelete"
              data-id="<?= h($it["id"] ?? "") ?>"
              style="padding:6px 10px;border:0;border-radius:10px;background:#d94141;color:#fff;cursor:pointer;margin-left:6px;"
            >Excluir</button>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <p style="margin-top:14px;color:#666;">
    Arquivo: <code>/admin/data/eggs.json</code>
  </p>
</div>

<script>
  const $ = (id) => document.getElementById(id);

  const idEl = $('id');
  const titleEl = $('title');
  const campEl = $('campaign_id');
  const prizeEl = $('prize_id');
  const latEl = $('lat');
  const lngEl = $('lng');
  const accuracyEl = $('accuracy');
  const activeEl = $('active');
  const statusEl = $('status');

  function normNumberString(v) {
    return (v ?? '').toString().trim().replace(',', '.');
  }

  function parseFiniteNumber(v) {
    const n = Number(normNumberString(v));
    return Number.isFinite(n) ? n : null;
  }

  function clearForm() {
    idEl.value = '';
    titleEl.value = '';
    campEl.value = '';
    prizeEl.value = '';
    latEl.value = '';
    lngEl.value = '';
    accuracyEl.value = '';
    activeEl.checked = true;
    statusEl.textContent = '';
  }

  $('btnClear').addEventListener('click', clearForm);

  $('btnGeo').addEventListener('click', () => {
    statusEl.textContent = 'Obtendo localizacao...';
    if (!navigator.geolocation) {
      statusEl.textContent = 'Geolocalizacao nao suportada neste navegador.';
      return;
    }

    navigator.geolocation.getCurrentPosition(
      (pos) => {
        const lat = pos.coords.latitude;
        const lng = pos.coords.longitude;
        latEl.value = Number(lat).toFixed(7);
        lngEl.value = Number(lng).toFixed(7);
        accuracyEl.value = (pos.coords.accuracy != null) ? String(Math.round(pos.coords.accuracy)) : '';
        statusEl.textContent = 'Coordenadas preenchidas.';
      },
      (err) => {
        console.error(err);
        statusEl.textContent = 'Permissao negada ou erro ao obter localizacao.';
      },
      { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
  });

  $('btnSave').addEventListener('click', async () => {
    statusEl.textContent = 'Validando...';

    const title = titleEl.value.trim();
    const campaignId = campEl.value;

    const latNum = parseFiniteNumber(latEl.value);
    const lngNum = parseFiniteNumber(lngEl.value);

    if (!title) {
      statusEl.textContent = 'Informe a identificacao do ovo.';
      return;
    }
    if (!campaignId) {
      statusEl.textContent = 'Selecione uma campanha.';
      return;
    }
    if (latNum === null || lngNum === null) {
      statusEl.textContent = 'Latitude/Longitude invalidas.';
      return;
    }
    if (latNum < -90 || latNum > 90 || lngNum < -180 || lngNum > 180) {
      statusEl.textContent = 'Latitude/Longitude fora do intervalo permitido.';
      return;
    }

    statusEl.textContent = 'Salvando...';

    const payload = {
      id: idEl.value,
      title,
      campaign_id: campaignId,
      prize_id: prizeEl.value,
      lat: latNum,
      lng: lngNum,
      accuracy: parseFiniteNumber(accuracyEl.value) ?? null,
      active: activeEl.checked
    };

    try {
      const res = await fetch('save_egg.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify(payload)
      });

      const data = await res.json();
      if (!data.ok) throw new Error(data.message || 'Erro ao salvar');

      statusEl.textContent = 'Salvo! Recarregando...';
      setTimeout(() => location.reload(), 600);
    } catch (e) {
      statusEl.textContent = 'Falha: ' + (e.message || 'Erro');
      console.error(e);
    }
  });

  document.querySelectorAll('.btnEdit').forEach(btn => {
    btn.addEventListener('click', () => {
      const it = JSON.parse(btn.dataset.item);
      idEl.value = it.id || '';
      titleEl.value = it.title || '';
      campEl.value = it.campaign_id || '';
      prizeEl.value = it.prize_id || '';
      latEl.value = (it.lat ?? '');
      lngEl.value = (it.lng ?? '');
      accuracyEl.value = (it.accuracy ?? '');
      activeEl.checked = !!it.active;
      statusEl.textContent = 'Editando: ' + (it.title || '');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });

  document.querySelectorAll('.btnDelete').forEach(btn => {
    btn.addEventListener('click', async () => {
      const id = btn.dataset.id;
      if (!confirm('Excluir este ovo? Essa acao nao pode ser desfeita.')) return;

      statusEl.textContent = 'Excluindo...';

      try {
        const res = await fetch('delete_egg.php', {
          method: 'POST',
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify({ id })
        });

        const data = await res.json();
        if (!data.ok) throw new Error(data.message || 'Erro ao excluir');

        statusEl.textContent = 'Excluido! Recarregando...';
        setTimeout(() => location.reload(), 600);
      } catch (e) {
        statusEl.textContent = 'Falha: ' + (e.message || 'Erro');
        console.error(e);
      }
    });
  });
</script>

<?php require_once __DIR__ . "/footer.php"; ?>
