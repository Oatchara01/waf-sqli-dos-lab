cat > web-server/www/index.php <<'PHP'
<?php
$dbfile = '/tmp/demo.db';
if (!file_exists($dbfile)) {
    $db = new PDO('sqlite:'.$dbfile);
    $db->exec('CREATE TABLE users(id INTEGER PRIMARY KEY, username TEXT, password TEXT);');
    $db->exec("INSERT INTO users(username,password) VALUES('alice','secret'),('bob','hunter2');");
} else {
    $db = new PDO('sqlite:'.$dbfile);
}

$rowsOut = '';
$action = $_GET['action'] ?? '';
if ($action === 'query') {
    $q = $_GET['q'] ?? '';
    $sql = "SELECT id,username FROM users WHERE username LIKE '%" . $q . "%' LIMIT 10;";
    $rows = @$db->query($sql);
    if ($rows) {
        foreach ($rows as $r) {
            $id = htmlspecialchars($r['id'] ?? '', ENT_QUOTES, 'UTF-8');
            $un = htmlspecialchars($r['username'] ?? '', ENT_QUOTES, 'UTF-8');
            $rowsOut .= "<tr><td>$id</td><td>$un</td></tr>";
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Demo web server</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    :root{--bg:#0b1020;--card:#141b34;--text:#e8ebff;--muted:#aab1d6;--acc:#6ea8fe;--ok:#5ae08a;--bad:#ff7070}
    *{box-sizing:border-box} body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Inter,Arial;background:linear-gradient(180deg,#0b1020,#0e1530)}
    .wrap{max-width:900px;margin:40px auto;padding:24px}
    .card{background:var(--card);border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,.25);padding:24px;border:1px solid rgba(255,255,255,.06)}
    h1{margin:0 0 16px;color:var(--text);font-weight:800;letter-spacing:.3px}
    p, label, small{color:var(--muted)}
    .row{display:flex;gap:12px;flex-wrap:wrap;margin:16px 0}
    input[type=text]{flex:1;min-width:240px;padding:12px 14px;border-radius:12px;border:1px solid rgba(255,255,255,.12);background:#0f1630;color:var(--text)}
    button{padding:12px 18px;border-radius:12px;border:0;background:var(--acc);color:#06102a;font-weight:700;cursor:pointer}
    .hint{margin-top:6px;font-size:.9rem}
    table{width:100%;border-collapse:collapse;margin-top:18px}
    th,td{padding:10px 12px;border-bottom:1px solid rgba(255,255,255,.08);color:var(--text)}
    th{color:#bfc7ff;text-align:left}
    .tag{display:inline-block;padding:4px 10px;border-radius:999px;font-size:.85rem;background:rgba(255,255,255,.08);color:#bfc7ff}
    .muted{color:var(--muted)}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1>Demo web server <span class="tag">PHP + SQLite</span></h1>
      <p class="muted">ระบบนี้มี WAF (nginx + ModSecurity)</p>

      <form method="get" action="/">
        <input type="hidden" name="action" value="query" />
        <div class="row">
          <label class="muted">q:</label>
          <input type="text" name="q" placeholder="เช่น alice" value="<?= htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
          <button>Search</button>
        </div>
        <small class="hint">
          ทดลองปกติ: <code>?action=query&amp;q=alice</code> |
          ทดลองโจมตี: <code>?action=query&amp;q=1' OR '1'='1</code>
        </small>
      </form>

      <?php if ($action === 'query'): ?>
        <table>
          <thead><tr><th>ID</th><th>Username</th></tr></thead>
          <tbody><?= $rowsOut ?: '<tr><td colspan="2" class="muted">No rows</td></tr>' ?></tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
PHP
