<?php
require_once __DIR__ . "/header.php";

$dataDir = __DIR__ . "/data";
$file = $dataDir . "/campaigns.json";
$shopsFile = $dataDir . "/shoppings.json";

$items = [];
$shops = [];

if (file_exists($file)) {
  $loaded = json_decode(file_get_contents($file), true);
  if (is_array($loaded)) $items = $loaded;
}
if (file_exists($shopsFile)) {
  $loadedS = json_decode(file_get_contents($shopsFile), true);
  if (is_array($loadedS)) $shops = $loadedS;
}

// só shoppings ativos (pra escolher)
$shopsActive = array_values(array_filter($shops, fn($s) => !empty($s["active"])));

usort($shopsActive, fn($a,$b) => strcmp(($a["name"] ?? ""), ($b["name"] ?? "")));

// campanhas: ativos primeiro, depois mais recentes
usort($items, function($a, $b) {
  $aa = !empty($a["active"]) ? 1 : 0;
  $bb = !empty($b["active"]) ? 1 : 0;
  if ($aa !== $bb) return $bb <=> $aa;
  return strcmp(($b["updated_at"] ?? ""), ($a["updated_at"] ?? ""));
});

function h($s){ return htmlspecialchars((string)$s); }
?>

<div class="card">
  <h2>TELA 06 — Campanhas (CRUD)</h2>
  <p>Crie, edite, ative/desative e gerencie campanhas por shopping.</p>

  <hr style="border:0;border-top:1px solid #eee;margin:16px 0;">

  <h3 style="margin:0 0 10px 0;">Nova / Editar Campanha</h3>

  <input type="hidden" id="id" value="">

  <div style="display:flex;gap:12px;flex-wrap:wrap;">
    <div>
      <label><strong>Nome da campanha *</strong></label><br>
      <input id="name" type="text" style="width:320px;padding:8px;border:1px solid #ddd;border-radius:10px;">
    </div>

    <div>
      <label><strong>Shopping</strong></label><br>
      <select id="shopping_id" style="width:280px;padding:8px;border:1px solid #ddd;border-radius:10px;">
        <option value="">— Selecione —</option>
        <?php foreach ($shopsActive as $s): ?>
          <option value="<?= h($s["id"] ?? "") ?>"><?= h($s["name"] ?? "") ?></option>
        <?php endforeach; ?>
      </select>
      <div style="margin-top:6px;color:#666;font-size:12px;">
        Se o shopping não aparecer, verifique se está <strong>Ativo</strong> em Shoppings.
      </div>
    </div>

    <div>
      <label><strong>Início</strong></label><br>
      <input id="start_date" type="date" style="padding:8px;border:1px solid #ddd;border-radius:10px;">
    </div>

    <div>
      <label><strong>Fim</strong></label><br>
      <input id="end_date" type="date" style="padding:8px;border:1px solid #ddd;border-radius:10px;">
    </div>

    <div style="display:flex;align-items:end;">
      <label style="display:flex;gap:8px;align-items:center;">
        <input id="active" type="checkbox">
        <strong>Ativa</strong>
      </label>
    </div>
  </div>

  <div style="margin-top:12px;">
    <button id="btnSave" style="padding:10px 14px;border:0;border-radius:10px;background:#5b3fd9;color:#fff;cursor:pointer;">
      Salvar
    </button>

    <button id="btnClear" style="padding:10px 14px;border:1px solid #ddd;border-radius:10px;background:#fff;cursor:pointer;margin-left:8px;">
      Limpar
    </button>

    <span id="status" style="margin-left:10px;"></span>
  </div>

  <hr style="border:0;border-top:1px solid #eee;margin:16px 0;">

  <h3 style="margin:0 0 10px 0;">Campanhas cadastradas (<?= count($items) ?>)</h3>

  <div style="overflow:auto;">
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
      <thead>
        <tr>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Ativa</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Nome</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Shopping</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Início</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Fim</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Ações</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><?= !empty($it["active"]) ? "✅" : "—" ?></td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><strong><?= h($it["name"] ?? "") ?></strong></td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><?= h($it["shopping_name"] ?? "") ?></td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><?= h($it["start_date"] ?? "") ?></td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><?= h($it["end_date"] ?? "") ?></td>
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
    Arquivo: <code>/admin/data/campaigns.json</code>
  </p>
</div>

<script>
  const $ = (id) => document.getElementById(id);

  const idEl = $('id');
  const nameEl = $('name');
  const shopIdEl = $('shopping_id');
  const startEl = $('start_date');
  const endEl = $('end_date');
  const activeEl = $('active');
  const statusEl = $('status');

  function clearForm() {
    idEl.value = '';
    nameEl.value = '';
    shopIdEl.value = '';
    startEl.value = '';
    endEl.value = '';
    activeEl.checked = false;
    statusEl.textContent = '';
  }

  $('btnClear').addEventListener('click', clearForm);

  $('btnSave').addEventListener('click', async () => {
    statusEl.textContent = 'Salvando...';

    const payload = {
      id: idEl.value,
      name: nameEl.value.trim(),
      shopping_id: shopIdEl.value,
      start_date: startEl.value,
      end_date: endEl.value,
      active: activeEl.checked
    };

    try {
      const res = await fetch('save_campaign.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify(payload)
      });

      const data = await res.json();
      if (!data.ok) throw new Error(data.message || 'Erro ao salvar');

      statusEl.textContent = '✅ Salvo! Recarregando...';
      setTimeout(() => location.reload(), 600);
    } catch (e) {
      statusEl.textContent = '❌ ' + (e.message || 'Falha ao salvar');
      console.error(e);
    }
  });

  document.querySelectorAll('.btnEdit').forEach(btn => {
    btn.addEventListener('click', () => {
      const it = JSON.parse(btn.dataset.item);
      idEl.value = it.id || '';
      nameEl.value = it.name || '';
      shopIdEl.value = it.shopping_id || '';
      startEl.value = it.start_date || '';
      endEl.value = it.end_date || '';
      activeEl.checked = !!it.active;
      statusEl.textContent = 'Editando campanha: ' + (it.name || '');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });

  document.querySelectorAll('.btnDelete').forEach(btn => {
    btn.addEventListener('click', async () => {
      const id = btn.dataset.id;
      if (!confirm('Excluir esta campanha? Essa ação não pode ser desfeita.')) return;

      statusEl.textContent = 'Excluindo...';

      try {
        const res = await fetch('delete_campaign.php', {
          method: 'POST',
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify({ id })
        });
        const data = await res.json();
        if (!data.ok) throw new Error(data.message || 'Erro ao excluir');

        statusEl.textContent = '✅ Excluída! Recarregando...';
        setTimeout(() => location.reload(), 600);
      } catch (e) {
        statusEl.textContent = '❌ ' + (e.message || 'Falha ao excluir');
        console.error(e);
      }
    });
  });
</script>

<?php require_once __DIR__ . "/footer.php"; ?>
