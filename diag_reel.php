<?php
if (PHP_SAPI !== 'cli') exit;
require __DIR__ . '/lib.php';
foreach (db()->query("SELECT * FROM pages WHERE name LIKE '%يونس%' OR name LIKE '%younis%' OR name LIKE '%Younis%'") as $pg) {
  echo "PAGE $pg[id] $pg[name] active=$pg[active]\n";
  foreach (['posts' => 'id,message,created_time', 'published_posts' => 'id,message,created_time', 'video_reels' => 'id,description,created_time,post_id', 'videos' => 'id,description,created_time'] as $edge => $f) {
    $n = 0; $after = null; $hit = '';
    do {
      $q = ['fields' => $f, 'limit' => 50]; if ($after) $q['after'] = $after;
      $r = graph('GET', $pg['id'] . "/$edge", $q, $pg['token']);
      if ($e = gerr($r)) { $hit = "ERR $e"; break; }
      foreach ($r['data'] ?? [] as $x) { $n++; if (!$hit && text_has_phrase((string)($x['message'] ?? $x['description'] ?? ''), 'الأسود يعني هيبة')) $hit = "found #$n id=$x[id] post_id=" . ($x['post_id'] ?? '') . " at " . ($x['created_time'] ?? ''); }
      $after = isset($r['paging']['next']) ? ($r['paging']['cursors']['after'] ?? null) : null;
    } while ($after && $n < 200 && !$hit);
    echo "  $edge: scanned $n · ", $hit ?: 'not found', "\n";
  }
}
