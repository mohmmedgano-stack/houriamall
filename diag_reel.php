<?php
if (PHP_SAPI !== 'cli') exit;
require __DIR__ . '/lib.php';
foreach (db()->query("SELECT post_id, COUNT(*) c, MAX(created_at) last FROM log WHERE page_id = '1289982980870755' GROUP BY post_id ORDER BY last DESC LIMIT 12") as $r) echo implode(' | ', $r), "\n";
$pg = get_page('1289982980870755');
$r = graph('GET', '1289982980870755_122137743885478042/comments', ['fields' => 'id,message,created_time', 'limit' => 5], $pg['token']);
echo 'reel comments via post id: ', gerr($r) ?: count($r['data'] ?? []), "\n";
