<?php
require_once __DIR__ . "/header.php";

$dataDir = __DIR__ . "/data";
$shoppingsFile = $dataDir . "/shoppings.json";
$floorplansFile = $dataDir . "/floorplans.json";

// uploads na raiz do projeto: /uploads/floorplans
$projectRoot = dirname(__DIR__); // sai de /admin para a raiz
$uploadsDirFs = $projectRoot . "/uploads/floorplans";
$uploadsDirUrl = "/uploads/floorplans";

if (!is_dir($dataDir)) mkdir($dataDir, 0755, true);
if (!file_exists($floorplansFile)) file_put_contents($floorplansFile, "{}");
if (!is_dir($uploadsDirFs)) mkdir($uploadsDirFs, 0755, true);

$shoppings = [];
$floorplans = [];

if (file_exists($shoppingsFile)) {
  $loaded = json_decode(file_get_contents($shoppingsFile), true);
  if (is_array($loaded)) $shoppings = $loaded;
}
if (file_exists($floorplansFile)) {
  $loaded = json_decode(file_get_contents($floorplansFile), true);
  if (is_array($loaded)) $floorplans = $loaded;
}

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }

usort($shoppings, fn($a,$b)=> strcmp(($a["name"] ?? ""), ($b["name"] ?? "")));

?>
<div class="card">
  <h2>TELA — Planta Baixa (por Shopping) • Versão 2</h2>

  <p style="margin-top:6px;">
    Envie a planta (PNG/JPG recomendado) e defina a calibração do overlay com dois pontos:
    <strong>SW</strong> (canto inferior esquerdo) e <strong>NE</strong> (canto superior direito).
  </p>

  <div style="margin-top:10px;padding:10px 12px;border:1px solid #eee;border-radius:12px;background:#fafafa;color:#444;font-size:13px;">
    <strong>Dicas:</strong>
    <ul style="margin:8px 0 0 18px;">
      <li><strong>PNG/JPG</strong> entre ~1600px e 2500px (boa nitidez, leve no celular).</li>
      <li>Bounds: use pontos extremos do shopping (SW e NE). Depois ajuste fino.</li>
      <li>Uploads ficam em: <code><?= h($uploadsDirUrl) ?></code></li>
      <li>Controle fica em: <code>/admin/data/floorplans.json</code></li>
    </ul>
  </div>

  <hr style="border:0;border-top:1px solid #eee;margin:16px 0;">

  <form id="frm" enctype="multipart/form-data">
    <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:end;">

      <div>
        <label><strong>Shopping *</strong></label><br>
        <select name="shopping_id" id="shopping_id" style="width:320px;padding:8px;border:1px solid #ddd;border-radius:10px;">
          <option value="">-- Selecione --</option>
          <?php foreach($shoppings as $s): ?>
            <option value="<?= h($s["id"] ?? "") ?>"><?= h($s["name"] ?? "Shopping") ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label><strong>Arquivo da planta</strong> <span style="color:#666;font-weight:400">(opcional se já existir)</span></label><br>
        <input type="file" name="file" id="file" accept=".png,.jpg,.jpeg,.pdf"
          style="padding:8px;border:1px solid #ddd;border-radius:10px;background:#fff;">
        <div style="margin-top:6px;color:#666;font-size:12px;">
          Recomendado: PNG/JPG. PDF só se o <code>save_planta.php v2</code> suportar conversão no servidor.
        </div>
      </div>

      <div style="flex:1 1 100%;height:1px"></div>

      <div style="min-width:320px;">
        <h3 style="margin:6px 0 10px 0;">Calibração (Bounds do overlay)</h3>

        <div style="display:flex;gap:12px;flex-wrap:wrap;">
          <div style="flex:1;min-width:260px;padding:10px;border:1px solid #eee;border-radius:12px;background:#fff;">
            <div style="font-weight:700;margin-bottom:8px;">SW (inferior esquerdo)</div>
            <label style="display:block;font-size:12px;color:#666;">Latitude (SW)</label>
            <input id="sw_lat" name="sw_lat" inputmode="decimal" placeholder="-23.5509"
              style="width:100%;padding:9px;border:1px solid #ddd;border-radius:10px;margin-bottom:8px;">
            <label style="display:block;font-size:12px;color:#666;">Longitude (SW)</label>
            <input id="sw_lng" name="sw_lng" inputmode="decimal" placeholder="-46.6340"
              style="width:100%;padding:9px;border:1px solid #ddd;border-radius:10px;">
          </div>

          <div style="flex:1;min-width:260px;padding:10px;border:1px solid #eee;border-radius:12px;background:#fff;">
            <div style="font-weight:700;margin-bottom:8px;">NE (superior direito)</div>
            <label style="display:block;font-size:12px;color:#666;">Latitude (NE)</label>
            <input id="ne_lat" name="ne_lat" inputmode="decimal" placeholder="-23.5501"
              style="width:100%;padding:9px;border:1px solid #ddd;border-radius:10px;margin-bottom:8px;">
            <label style="display:block;font-size:12px;color:#666;">Longitude (NE)</label>
            <input id="ne_lng" name="ne_lng" inputmode="decimal" placeholder="-46.6330"
              style="width:100%;padding:9px;border:1px solid #ddd;border-radius:10px;">
          </div>
        </div>

        <div style="margin-top:10px;display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
          <label style="display:flex;align-items:center;gap:8px;">
            <input type="checkbox" id="force_overlay" name="force_overlay" />
            <strong>Forçar uso do overlay</strong>
          </label>
          <span style="color:#666;font-size:12px;">
            Útil para validar a planta no mapa mesmo sem ovos carregados.
          </span>
        </div>

      </div>

      <div style="flex:1 1 100%;height:1px"></div>

      <div>
        <button type="submit" style="padding:10px 14px;border:0;border-radius:10px;background:#5b3fd9;color:#fff;cursor:pointer;">
          Salvar (planta + calibração)
        </button>
        <span id="status" style="margin-left:10px;color:#333;"></span>
      </div>
    </div>
  </form>

  <hr style="border:0;border-top:1px solid #eee;margin:16px 0;">

  <h3 style="margin:0 0 10px 0;">Plantas cadastradas</h3>

  <div style="overflow:auto;">
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
      <thead>
        <tr>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Shopping</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Arquivo</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Bounds (SW/NE)</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Preview</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($shoppings as $s):
          $sid = (string)($s["id"] ?? "");
          $rec = $floorplans[$sid] ?? null;

          $url = is_array($rec) ? (string)($rec["image_url"] ?? "") : "";
          $sw = is_array($rec) ? ($rec["bounds"]["sw"] ?? null) : null;
          $ne = is_array($rec) ? ($rec["bounds"]["ne"] ?? null) : null;
          $force = is_array($rec) ? !empty($rec["force_overlay"]) : false;

          $hasBounds = (is_array($sw) && is_array($ne));
        ?>
          <tr>
            <td style="padding:10px;border-bottom:1px solid #f1f1f1;">
              <strong><?= h($s["name"] ?? "Shopping") ?></strong><br>
              <span style="color:#666;font-size:12px;"><?= h($sid) ?></span>
            </td>

            <td style="padding:10px;border-bottom:1px solid #f1f1f1;">
              <?php if($url): ?>
                <a href="<?= h($url) ?>" target="_blank" rel="noopener noreferrer"><?= h($url) ?></a>
              <?php else: ?>
                <span style='color:#999'>Sem planta</span>
              <?php endif; ?>

              <?php if($force): ?>
                <div style="margin-top:6px;font-size:12px;color:#5b3fd9;font-weight:700;">FORÇADO</div>
              <?php endif; ?>
            </td>

            <td style="padding:10px;border-bottom:1px solid #f1f1f1;">
              <?php if($hasBounds): ?>
                <div style="font-size:12px;color:#444;">
                  <div><strong>SW:</strong> <?= h(($sw["lat"] ?? "").", ".($sw["lng"] ?? "")) ?></div>
                  <div><strong>NE:</strong> <?= h(($ne["lat"] ?? "").", ".($ne["lng"] ?? "")) ?></div>
                </div>
              <?php else: ?>
                <span style="color:#999">Sem calibração</span>
              <?php endif; ?>
            </td>

            <td style="padding:10px;border-bottom:1px solid #f1f1f1;">
              <?php if($url): ?>
                <img src="<?= h($url) ?>" alt="planta" style="max-width:220px;max-height:120px;object-fit:cover;border:1px solid #eee;border-radius:10px;">
              <?php else: ?>
                <span style="color:#999">-</span>
              <?php endif; ?>
            </td>

            <td style="padding:10px;border-bottom:1px solid #f1f1f1;white-space:nowrap;">
              <?php if($url && $hasBounds): ?>
                <a
                  href="/mapa.html?shopping_id=<?= h($sid) ?>&force_overlay=1"
                  target="_blank" rel="noopener noreferrer"
                  style="display:inline-block;padding:8px 10px;border:1px solid #ddd;border-radius:10px;background:#fff;color:#333;text-decoration:none;"
                >Testar no mapa</a>
              <?php else: ?>
                <span style="color:#999;">(precisa planta + bounds)</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <p style="margin-top:14px;color:#666;">
    Arquivo de controle: <code>/admin/data/floorplans.json</code>
  </p>
</div>

<script>
  const statusEl = document.getElementById('status');
  const sel = document.getElementById('shopping_id');

  const inpSwLat = document.getElementById('sw_lat');
  const inpSwLng = document.getElementById('sw_lng');
  const inpNeLat = document.getElementById('ne_lat');
  const inpNeLng = document.getElementById('ne_lng');
  const chkForce = document.getElementById('force_overlay');

  const FLOORPLANS = <?php echo json_encode($floorplans, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); ?>;

  function setVal(el, v){ el.value = (v ?? "").toString(); }

  sel.addEventListener('change', ()=>{
    const id = sel.value;
    const rec = id ? (FLOORPLANS[id] || null) : null;

    if(!rec){
      setVal(inpSwLat, "");
      setVal(inpSwLng, "");
      setVal(inpNeLat, "");
      setVal(inpNeLng, "");
      chkForce.checked = false;
      return;
    }

    const sw = rec.bounds && rec.bounds.sw ? rec.bounds.sw : null;
    const ne = rec.bounds && rec.bounds.ne ? rec.bounds.ne : null;

    setVal(inpSwLat, sw ? sw.lat : "");
    setVal(inpSwLng, sw ? sw.lng : "");
    setVal(inpNeLat, ne ? ne.lat : "");
    setVal(inpNeLng, ne ? ne.lng : "");
    chkForce.checked = !!rec.force_overlay;
  });

  function normNum(v){
    return (v || "").toString().trim().replace(",", ".");
  }
  function toFloatOrNull(v){
    const n = parseFloat(normNum(v));
    return Number.isFinite(n) ? n : null;
  }

  document.getElementById('frm').addEventListener('submit', async (e)=>{
    e.preventDefault();
    statusEl.textContent = "Salvando...";

    const shoppingId = sel.value;
    if(!shoppingId){
      statusEl.textContent = "Escolha um shopping.";
      return;
    }

    const swLat = toFloatOrNull(inpSwLat.value);
    const swLng = toFloatOrNull(inpSwLng.value);
    const neLat = toFloatOrNull(inpNeLat.value);
    const neLng = toFloatOrNull(inpNeLng.value);

    const anyFilled = [inpSwLat.value, inpSwLng.value, inpNeLat.value, inpNeLng.value].some(v=>v.trim()!=="");
    if(anyFilled){
      if([swLat,swLng,neLat,neLng].some(v=>v===null)){
        statusEl.textContent = "Bounds incompletos. Preencha SW lat/lng e NE lat/lng.";
        return;
      }
      if(swLat > neLat){
        statusEl.textContent = "SW.lat deve ser menor que NE.lat.";
        return;
      }
      if(swLng > neLng){
        statusEl.textContent = "SW.lng deve ser menor que NE.lng.";
        return;
      }
    }

    const fd = new FormData();
    fd.append("shopping_id", shoppingId);

    const file = document.getElementById('file').files[0];
    if(file) fd.append("file", file);

    if(anyFilled){
      fd.append("sw_lat", swLat);
      fd.append("sw_lng", swLng);
      fd.append("ne_lat", neLat);
      fd.append("ne_lng", neLng);
    }

    fd.append("force_overlay", chkForce.checked ? "1" : "0");

    try{
      const res = await fetch("save_planta.php", { method:"POST", body: fd });
      const data = await res.json();
      if(!data.ok) throw new Error(data.message || "Erro ao salvar");
      statusEl.textContent = "✅ Salvo! Recarregando...";
      setTimeout(()=> location.reload(), 700);
    }catch(err){
      statusEl.textContent = "❌ Falha: " + (err.message || "erro");
      console.error(err);
    }
  });
</script>

<?php require_once __DIR__ . "/footer.php"; ?>
