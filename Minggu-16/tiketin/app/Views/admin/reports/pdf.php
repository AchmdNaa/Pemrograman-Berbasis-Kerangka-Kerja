<!doctype html>
<html><head><meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
    table { width:100%; border-collapse: collapse; }
    th { background:#123B72; color:#fff; } th, td { border:1px solid #cbd5e1; padding:4px; }
</style></head>
<body>
<h2 style="margin:0">TIKETIN &middot; <?= esc($title) ?></h2>
<p>Dicetak: <?= date('d M Y H:i') ?></p>
<table>
    <?php if ($rows): ?>
        <tr><?php foreach (array_keys($rows[0]) as $h): ?><th><?= esc($h) ?></th><?php endforeach ?></tr>
        <?php foreach ($rows as $r): ?><tr><?php foreach ($r as $c): ?><td><?= esc($c) ?></td><?php endforeach ?></tr><?php endforeach ?>
    <?php else: ?><tr><td>Tidak ada data.</td></tr><?php endif ?>
</table>
</body></html>
