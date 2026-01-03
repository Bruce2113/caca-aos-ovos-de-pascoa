<!DOCTYPE html><html lang="pt-BR"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login</title>
<style>
body{font-family:Arial;margin:0;background:#f4f6fb;display:flex;align-items:center;justify-content:center;height:100vh}
.card{background:#fff;border-radius:12px;padding:22px;box-shadow:0 2px 12px rgba(0,0,0,.15);max-width:360px;width:100%}
label{display:block;margin-top:12px;font-size:14px}
input{width:100%;padding:10px;border-radius:8px;border:1px solid #ccc;margin-top:6px}
button{width:100%;margin-top:16px;padding:10px;border:none;border-radius:8px;background:#5b3fd9;color:#fff;font-weight:bold;cursor:pointer}
</style></head><body>
<div class="card">
<h2>🐰 Login - Painel</h2>
<form method="post" action="dashboard.php">
<label>E-mail</label><input type="email" name="email" required>
<label>Senha</label><input type="password" name="senha" required>
<button type="submit">Entrar</button>
</form>
</div>
</body></html>
