<?php
require_once __DIR__ . "/header.php";

$file = __DIR__ . "/data/shoppings.json";
$items = [];

if (file_exists($file)) {
  $loaded = json_decode(file_get_contents($file), true);
  if (is_array($loaded)) $items = $loaded;
}

// Ordena: ativos primeiro, depois mais recentes
usort($items, function($a, $b) {
  $aa = !empty($a["active"]) ? 1 : 0;
  $bb = !empty($b["active"]) ? 1 : 0;
  if ($aa !== $bb) return $bb <=> $aa;
  return strcmp(($b["updated_at"] ?? ""), ($a["updated_at"] ?? ""));
});

function h($s){ return htmlspecialchars((string)$s); }
?>

<div class="card">
  <h2>TELA 03 — Shoppings (CRUD)</h2>
  <p>Cadastre e gerencie os shoppings participantes do Caça aos Ovos.</p>

  <hr style="border:0;border-top:1px solid #eee;margin:16px 0;">

  <h3 style="margin:0 0 10px 0;">Novo / Editar Shopping</h3>

  <input type="hidden" id="id" value="">

  <div style="display:flex;gap:12px;flex-wrap:wrap;">
    <div>
      <label><strong>Nome do shopping *</strong></label><br>
      <input id="name" type="text" style="width:320px;padding:8px;border:1px solid #ddd;border-radius:10px;">
    </div>

    <div>
      <label><strong>CNPJ</strong></label><br>
      <input id="cnpj" type="text" placeholder="00.000.000/0000-00" style="width:220px;padding:8px;border:1px solid #ddd;border-radius:10px;">
    </div>

    <div>
      <label><strong>Cidade</strong></label><br>
      <input id="city" type="text" style="width:220px;padding:8px;border:1px solid #ddd;border-radius:10px;">
    </div>

    <div>
      <label><strong>UF</strong></label><br>
      <input id="state" type="text" maxlength="2" placeholder="SP" style="width:70px;padding:8px;border:1px solid #ddd;border-radius:10px;text-transform:uppercase;">
    </div>

    <div style="flex:1;min-width:260px;">
      <label><strong>Endereço</strong></label><br>
      <input id="address" type="text" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:10px;">
    </div>

    <div style="display:flex;align-items:end;">
      <label style="display:flex;gap:8px;align-items:center;">
        <input id="active" type="checkbox" checked>
        <strong>Ativo</strong>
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

  <h3 style="margin:0 0 10px 0;">Shoppings cadastrados (<?= count($items) ?>)</h3>

  <div style="overflow:auto;">
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
      <thead>
        <tr>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Ativo</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Nome</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">CNPJ</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Cidade/UF</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Endereço</th>
          <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Ações</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><?= !empty($it["active"]) ? "✅" : "—" ?></td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><strong><?= h($it["name"] ?? "") ?></strong></td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><?= h($it["cnpj"] ?? "") ?></td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><?= h(($it["city"] ?? "") . "/" . ($it["state"] ?? "")) ?></td>
          <td style="padding:10px;border-bottom:1px solid #f1f1f1;"><?= h($it["address"] ?? "") ?></td>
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
    Arquivo: <code>/admin/data/shoppings.json</code>
  </p>
</div>

<script>
  const $ = (id) => document.getElementById(id);

  const idEl = $('id');
  const nameEl = $('name');
  const cnpjEl = $('cnpj');
  const cityEl = $('city');
  const stateEl = $('state');
  const addressEl = $('address');
  const activeEl = $('active');
  const statusEl = $('status');

  function clearForm() {
    idEl.value = '';
    nameEl.value = '';
    cnpjEl.value = '';
    cityEl.value = '';
    stateEl.value = '';
    addressEl.value = '';
    activeEl.checked = true;
    statusEl.textContent = '';
  }

  $('btnClear').addEventListener('click', clearForm);

  $('btnSave').addEventListener('click', async () => {
    statusEl.textContent = 'Salvando...';

    const payload = {
      id: idEl.value,
      name: nameEl.value.trim(),
      cnpj: cnpjEl.value.trim(),
      city: cityEl.value.trim(),
      state: stateEl.value.trim().toUpperCase(),
      address: addressEl.value.trim(),
      active: activeEl.checked
    };

    try {
      const res = await fetch('save_shopping.php', {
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
      cnpjEl.value = it.cnpj || '';
      cityEl.value = it.city || '';
      stateEl.value = it.state || '';
      addressEl.value = it.address || '';
      activeEl.checked = !!it.active;
      statusEl.textContent = 'Editando: ' + (it.name || '');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });

  document.querySelectorAll('.btnDelete').forEach(btn => {
    btn.addEventListener('click', async () => {
      const id = btn.dataset.id;
      if (!confirm('Excluir este shopping? Essa ação não pode ser desfeita.')) return;

      statusEl.textContent = 'Excluindo...';

      try {
        const res = await fetch('delete_shopping.php', {
          method: 'POST',
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify({ id })
        });

        const data = await res.json();
        if (!data.ok) throw new Error(data.message || 'Erro ao excluir');

        statusEl.textContent = '✅ Excluído! Recarregando...';
        setTimeout(() => location.reload(), 600);
      } catch (e) {
        statusEl.textContent = '❌ ' + (e.message || 'Falha ao excluir');
        console.error(e);
      }
    });
  });
</script>

<?php require_once __DIR__ . "/footer.php"; ?>
