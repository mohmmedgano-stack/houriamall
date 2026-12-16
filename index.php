<?php
declare(strict_types=1);
require __DIR__ . '/lib.php';
require __DIR__ . '/tt_lib.php';
require __DIR__ . '/tt_ui.php';
start_session();

$a = $_POST['a'] ?? null;
$p = $_GET['p'] ?? 'home';

/* ================= Layout ================= */
function top(string $title, bool $nav = true): void {
    $flashes = $_SESSION['flash'] ?? []; unset($_SESSION['flash']);
    $cur = $_GET['p'] ?? 'home'; ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> · <?= APP_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{--bg:#f4f5f7;--card:#fff;--ink:#16181d;--mute:#6b7280;--line:#e5e7eb;--acc:#1b74e4;--acc2:#e8f1fd;--ok:#16a34a;--okbg:#e8f7ee;--bad:#dc2626;--badbg:#fdecec;--warn:#b45309;--warnbg:#fff4e0}
@media (prefers-color-scheme:dark){:root{--bg:#0f1115;--card:#181b21;--ink:#eceef2;--mute:#9aa1ad;--line:#2a2f38;--acc:#4b95f0;--acc2:#1a2a40;--ok:#4ade80;--okbg:#14301f;--bad:#f87171;--badbg:#3a1a1a;--warn:#fbbf24;--warnbg:#3a2c10}}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font-family:Cairo,system-ui,Tahoma,sans-serif;font-size:15px;line-height:1.7}
a{color:var(--acc);text-decoration:none}
header{background:var(--card);border-bottom:1px solid var(--line);position:sticky;top:0;z-index:5}
.hwrap{max-width:1000px;margin:auto;padding:10px 16px;display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.brand{font-weight:700;font-size:17px}.brand span{color:var(--acc)}
nav{display:flex;gap:4px;margin-inline-start:auto;flex-wrap:wrap}
nav a{padding:6px 12px;border-radius:8px;color:var(--mute);font-weight:600}nav a.on,nav a:hover{background:var(--acc2);color:var(--acc)}
main{max-width:1000px;margin:auto;padding:20px 16px 60px}
h1{font-size:22px;margin:0 0 14px}h2{font-size:17px;margin:0 0 10px}
.card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:18px;margin-bottom:16px}
.muted{color:var(--mute);font-size:13.5px}
.btn{display:inline-flex;align-items:center;gap:6px;border:0;border-radius:10px;padding:9px 16px;font:inherit;font-weight:600;cursor:pointer;background:var(--acc);color:#fff}
.btn.sec{background:var(--acc2);color:var(--acc)}.btn.red{background:var(--badbg);color:var(--bad)}.btn.sm{padding:5px 11px;font-size:13.5px}
.btn:disabled{opacity:.5}
input[type=text],input[type=password],textarea,select{width:100%;font:inherit;color:var(--ink);background:var(--bg);border:1px solid var(--line);border-radius:10px;padding:9px 12px}
textarea{min-height:110px;resize:vertical}
label.f{display:block;font-weight:600;margin:14px 0 6px}
.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:14px}
.flash{padding:10px 14px;border-radius:10px;margin-bottom:12px;font-weight:600}.flash.ok{background:var(--okbg);color:var(--ok)}.flash.err{background:var(--badbg);color:var(--bad)}
.badge{display:inline-block;padding:2px 9px;border-radius:99px;font-size:12px;font-weight:700;line-height:1.6;white-space:nowrap;background:var(--acc2);color:var(--acc)}
td.st{white-space:nowrap;width:1%}td.st .badge{display:block;width:max-content;margin:0 0 4px}
td.msg{min-width:160px}
@media (max-width:700px){
  .tbl{overflow:visible}
  table.log,table.log tbody,table.log tr,table.log td{display:block;width:auto}
  table.log tr.hd{display:none}
  table.log tr{border:1px solid var(--line);border-radius:12px;padding:10px 12px;margin-bottom:10px;background:var(--card)}
  table.log td{border:0;padding:2px 0;min-width:0}
  table.log td.when{display:inline-block;color:var(--mute);font-size:12.5px;margin-left:12px}
  table.log td.who{font-weight:700}
  table.log td.st{display:inline-flex;align-items:center;gap:6px;margin:6px 0 0 14px;vertical-align:top}
  table.log td.st::before{content:attr(data-l);color:var(--mute);font-size:12.5px}
  table.log td.st .badge{display:inline-block;margin:0}
}
.badge.ok{background:var(--okbg);color:var(--ok)}.badge.bad{background:var(--badbg);color:var(--bad)}.badge.off{background:var(--line);color:var(--mute)}.badge.warn{background:var(--warnbg);color:var(--warn)}
.pg{display:flex;gap:12px;align-items:center}.pg img{width:46px;height:46px;border-radius:50%;object-fit:cover;background:var(--line)}
.steps{list-style:none;padding:0;margin:0}.steps li{padding:8px 0;border-bottom:1px dashed var(--line);display:flex;gap:10px;align-items:flex-start}.steps li:last-child{border:0}
.dot{flex:none;width:24px;height:24px;border-radius:50%;display:grid;place-items:center;font-size:13px;font-weight:700;background:var(--line);color:var(--mute)}.dot.ok{background:var(--okbg);color:var(--ok)}
.copy{direction:ltr;text-align:left;font-family:ui-monospace,monospace;font-size:13px;background:var(--bg);border:1px solid var(--line);border-radius:8px;padding:6px 10px;word-break:break-all;cursor:pointer}
table{width:100%;border-collapse:collapse;font-size:14px}th,td{text-align:right;padding:9px 8px;border-bottom:1px solid var(--line);vertical-align:top}th{color:var(--mute);font-weight:600;font-size:13px}
.tbl{overflow-x:auto}
.opt{border:1px solid var(--line);border-radius:10px;padding:10px 12px;display:flex;gap:10px;align-items:flex-start;cursor:pointer;margin-bottom:8px}.opt:has(input:checked){border-color:var(--acc);background:var(--acc2)}
.opt input{margin-top:6px}
details summary{cursor:pointer;font-weight:600;color:var(--acc)}
.rule{border:1px solid var(--line);border-radius:12px;padding:12px 14px;margin-bottom:10px}
.clip{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.stat{font-size:26px;font-weight:700}
</style>
</head>
<body>
<header><div class="hwrap"><div class="brand">🤖 Gano <span>Auto Reply</span></div>
<?php if ($nav): ?><nav>
<a href="?" class="<?= in_array($cur, ['home', 'page', 'rule', 'backfill'], true) ? 'on' : '' ?>">الصفحات</a>
<a href="?p=tt" class="<?= in_array($cur, ['tt', 'tt_acc', 'tt_rule'], true) ? 'on' : '' ?>">🎵 تيك توك</a>
<a href="?p=blocks" class="<?= $cur === 'blocks' ? 'on' : '' ?>">المحظور</a>
<a href="?p=logs" class="<?= $cur === 'logs' ? 'on' : '' ?>">السجل</a>
<a href="?p=settings" class="<?= $cur === 'settings' ? 'on' : '' ?>">الإعدادات</a>
<form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="a" value="logout"><button class="btn sec sm" style="margin-inline-start:6px">خروج</button></form>
</nav><?php endif; ?>
</div></header>
<main>
<?php foreach ($flashes as [$t, $m]): ?><div class="flash <?= h($t) ?>"><?= h($m) ?></div><?php endforeach;
}

function bottom(): void { ?>
</main>
<script>
document.querySelectorAll('.copy').forEach(el=>el.addEventListener('click',()=>{navigator.clipboard&&navigator.clipboard.writeText(el.textContent.trim());const o=el.textContent;el.textContent='✔ اتنسخ';setTimeout(()=>el.textContent=o,900)}));
document.querySelectorAll('form[data-confirm]').forEach(f=>f.addEventListener('submit',e=>{if(!confirm(f.dataset.confirm))e.preventDefault()}));
</script>
</body></html>
<?php }

function images_badge(?string $s): string {
    $map = ['waiting' => ['warn', '📸 مستنية رده'], 'sending' => ['warn', '📸 بتتبعت'], 'sent' => ['ok', '📸 اتبعتت'], 'failed' => ['bad', '📸 فشلت']];
    if (!$s || !isset($map[$s])) return '';
    return ' <span class="badge ' . $map[$s][0] . '">' . $map[$s][1] . '</span>';
}

function status_badge(string $s): string {
    // short label on the badge, full explanation on hover/long-press
    $map = [
        'sent'     => ['ok',   'اتبعت',          'اتبعت بنجاح'],
        'failed'   => ['bad',  'فشل',            'فشل — السبب مكتوب تحت الكومنت'],
        'skipped'  => ['off',  '—',              'مش مطلوب في القاعدة'],
        'expired'  => ['warn', 'فات 7 أيام',     'فيسبوك رفض الرسالة الخاصة لأن الكومنت أقدم من 7 أيام'],
        'pending'  => ['warn', 'جاري',           'جاري الإرسال'],
        'fallback' => ['ok',   'رد بديل',        'اتكتب الرد البديل في الكومنت'],
        'retry'    => ['warn', 'هيتعاد',         'خطأ مؤقت — هيتعاد لوحده'],
        'already'  => ['off',  'اتبعت قبل كده',  'الكومنت ده كانت وصلته رسالة خاصة قبل كده'],
        'closed'   => ['warn', 'رسايله مقفولة',  'الشخص ده مانع رسايل الصفحة'],
        'hidden'   => ['bad',  '🚫 اتخفى',       'كومنت محظور — اتخفى (صاحبه وأصحابه بس اللي يشوفوه)'],
        'deleted'  => ['bad',  '🗑️ اتمسح',       'كومنت محظور — اتمسح'],
    ];
    [$c, $t, $tip] = $map[$s] ?? ['off', $s, $s];
    return '<span class="badge ' . $c . '" title="' . h($tip) . '">' . $t . '</span>';
}

/** Validate and store uploaded photos in /uploads, appending their public URLs to $imgs. Returns an error text or null. */
function save_uploaded_images(array &$imgs): ?string {
    $f = $_FILES['images'] ?? null;
    if (!$f || !is_array($f['name'])) return null;
    $dir = __DIR__ . '/uploads';
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
    foreach ($f['name'] as $i => $n) {
        if (($f['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
        if ($f['error'][$i] !== UPLOAD_ERR_OK) return 'مقدرتش أرفع الصورة "' . $n . '" — جرّب صورة أصغر';
        if ($f['size'][$i] > 8 * 1024 * 1024) return 'الصورة "' . $n . '" أكبر من 8 ميجا';
        $info = @getimagesize($f['tmp_name'][$i]);
        if (!$info || !isset($types[$info[2]])) return 'الملف "' . $n . '" مش صورة (JPG / PNG / WEBP / GIF بس)';
        if (count($imgs) >= 10) return 'أقصى عدد 10 صور';
        $name = bin2hex(random_bytes(10)) . '.' . $types[$info[2]];
        if (!move_uploaded_file($f['tmp_name'][$i], $dir . '/' . $name)) return 'حصلت مشكلة في حفظ الصورة "' . $n . '"';
        $imgs[] = base_url() . '/uploads/' . $name;
    }
    return null;
}

function back_url(): string {
    $b = (string)($_POST['back'] ?? '?');
    return preg_match('/^\?[A-Za-z0-9_=&%.-]*$/', $b) ? $b : '?';
}

function fmt_time(?string $utc): string {
    if (!$utc) return '—';
    try {
        $d = new DateTime($utc, new DateTimeZone('UTC'));
        $d->setTimezone(new DateTimeZone('Africa/Cairo'));
        return $d->format('Y-m-d H:i');
    } catch (Throwable $e) { return $utc; }
}

/* ================= First run ================= */
if (!setting('admin_hash')) {
    if ($a === 'setup') {
        check_csrf();
        $pw = (string)($_POST['password'] ?? ''); $pw2 = (string)($_POST['password2'] ?? '');
        if (mb_strlen($pw) < 8) flash('الباسورد لازم يكون 8 حروف على الأقل', 'err');
        elseif ($pw !== $pw2) flash('الباسوردين مش زي بعض', 'err');
        else {
            set_setting('admin_hash', password_hash($pw, PASSWORD_DEFAULT));
            set_setting('verify_token', bin2hex(random_bytes(16)));
            session_regenerate_id(true);
            $_SESSION['auth'] = true;
            flash('تمام ✅ دلوقتي حط بيانات تطبيق فيسبوك');
            redirect('?p=settings');
        }
    }
    top('تجهيز الأداة', false); ?>
    <div class="card" style="max-width:440px;margin:30px auto">
      <h1>أهلاً 👋 اعمل باسورد للوحة التحكم</h1>
      <p class="muted">الباسورد ده هتدخل بيه على الأداة بعد كده.</p>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="a" value="setup">
        <label class="f">الباسورد</label><input type="password" name="password" required minlength="8" autocomplete="new-password">
        <label class="f">أكّد الباسورد</label><input type="password" name="password2" required minlength="8" autocomplete="new-password">
        <div style="margin-top:16px"><button class="btn">ابدأ</button></div>
      </form>
    </div>
    <?php bottom(); exit;
}

/* ================= Login ================= */
if (empty($_SESSION['auth'])) {
    if ($a === 'login') {
        check_csrf();
        $fails = (int)setting('login_fails', '0'); $last = (int)setting('login_last', '0');
        if ($fails >= 5 && time() - $last < 600) {
            flash('محاولات كتير غلط، استنى 10 دقايق', 'err');
        } elseif (password_verify((string)($_POST['password'] ?? ''), (string)setting('admin_hash'))) {
            set_setting('login_fails', '0');
            session_regenerate_id(true);
            $_SESSION['auth'] = true;
            redirect('?');
        } else {
            set_setting('login_fails', (string)($fails + 1)); set_setting('login_last', (string)time());
            flash('الباسورد غلط', 'err');
        }
        redirect('?');
    }
    top('دخول', false); ?>
    <div class="card" style="max-width:400px;margin:40px auto">
      <h1>تسجيل الدخول</h1>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="a" value="login">
        <label class="f">الباسورد</label><input type="password" name="password" required autofocus autocomplete="current-password">
        <div style="margin-top:16px"><button class="btn">دخول</button></div>
      </form>
    </div>
    <?php bottom(); exit;
}

if (setting('base_url', '') !== base_url()) set_setting('base_url', base_url());

/* ================= Background backfill jobs (AJAX) ================= */
if (in_array($a, ['job_start', 'job_pause', 'job_status'], true)) {
    check_csrf();
    session_write_close();
    header('Content-Type: application/json; charset=utf-8');
    $ruleId = (int)($_POST['id'] ?? 0);
    $st = db()->prepare('SELECT * FROM rules WHERE id = ?'); $st->execute([$ruleId]);
    if (!fetch_one($st)) { echo json_encode(['error' => 'القاعدة مش موجودة'], JSON_UNESCAPED_UNICODE); exit; }
    $job = job_for_rule($ruleId);
    if ($a === 'job_start') {
        if ($job && in_array($job['status'], ['paused', 'error'], true)) {
            db_run("UPDATE jobs SET status = 'running', error = '', next_run = NULL, fail_streak = 0, updated_at = ? WHERE id = ?", [now(), $job['id']]);
        } elseif (!$job || $job['status'] === 'done' || !empty($_POST['restart'])) {
            db()->prepare("INSERT INTO jobs (rule_id, status, created_at, updated_at) VALUES (?, 'running', ?, ?)")->execute([$ruleId, now(), now()]);
        }
    } elseif ($a === 'job_pause' && $job && $job['status'] === 'running') {
        db()->prepare("UPDATE jobs SET status = 'paused', updated_at = ? WHERE id = ?")->execute([now(), $job['id']]);
    }
    $job = job_for_rule($ruleId);
    $ws = setting('worker_seen');
    // what happened to the private replies of the comments handled since this run started
    $dm = ['sent' => 0, 'expired' => 0, 'already' => 0, 'closed' => 0, 'failed' => 0, 'retry' => 0];
    if ($job) {
        $q = db()->prepare("SELECT dm_status, COUNT(*) c FROM log WHERE rule_id = ? AND created_at >= ? GROUP BY dm_status");
        $q->execute([$ruleId, $job['created_at']]);
        foreach ($q->fetchAll() as $row) if (isset($dm[$row['dm_status']])) $dm[$row['dm_status']] = (int)$row['c'];
    }
    echo json_encode(['job' => $job, 'dm' => $dm, 'worker_ok' => $ws && (time() - strtotime($ws . ' UTC')) < 180], JSON_UNESCAPED_UNICODE);
    exit;
}

/* ================= Actions ================= */
if ($a && strncmp($a, 'tt_', 3) === 0) { check_csrf(); tt_handle_action($a); }
if ($a) {
    check_csrf();
    switch ($a) {
        case 'logout':
            $_SESSION = []; session_destroy(); redirect('?');

        case 'save_settings':
            set_setting('app_id', trim((string)($_POST['app_id'] ?? '')));
            if (trim((string)($_POST['app_secret'] ?? '')) !== '') set_setting('app_secret', trim((string)$_POST['app_secret']));
            $cfg = preg_replace('/\D/', '', (string)($_POST['login_config_id'] ?? ''));
            set_setting('login_config_id', $cfg);
            $ver = trim((string)($_POST['graph_version'] ?? ''));
            if (preg_match('/^v\d+\.\d+$/', $ver)) set_setting('graph_version', $ver);
            if (setting('app_id') && setting('app_secret')) {
                $e = subscribe_app_webhook();
                if ($e) flash('اتحفظت الإعدادات، بس ربط الويب هوك فشل: ' . $e, 'err');
                else flash('اتحفظت الإعدادات واتربط الويب هوك ✅');
            } else flash('اتحفظت الإعدادات');
            redirect('?p=settings');

        case 'subscribe_app':
            $e = subscribe_app_webhook();
            $e ? flash('فشل ربط الويب هوك: ' . $e, 'err') : flash('اتربط الويب هوك ✅');
            redirect('?p=settings');

        case 'change_password':
            $pw = (string)($_POST['password'] ?? '');
            if (mb_strlen($pw) < 8) flash('الباسورد لازم 8 حروف على الأقل', 'err');
            else { set_setting('admin_hash', password_hash($pw, PASSWORD_DEFAULT)); flash('اتغير الباسورد ✅'); }
            redirect('?p=settings');

        case 'sync_pages':
            refresh_page_tokens(true);
            $n = (int)fetch_col(db()->query('SELECT COUNT(*) FROM pages'));
            flash(setting('token_problem') ? 'صلاحية الربط انتهت — دوس "تحديث / إضافة صفحات" واربط تاني' : "تم تحديث القايمة — عندك $n صفحة", setting('token_problem') ? 'err' : 'ok');
            redirect('?');
        case 'import_token':
            $tok = trim((string)($_POST['token'] ?? ''));
            if (preg_match('/^\d{6,25}$/', $tok)) {
                // that's a Login Configuration ID, not a token → save it where it belongs and start the normal connect flow
                set_setting('login_config_id', $tok);
                redirect('oauth.php');
            }
            $res = import_pages($tok);
            isset($res['error']) ? flash('فشل: ' . $res['error'], 'err') : flash('تم ربط ' . $res['count'] . ' صفحة ✅');
            redirect('?');

        case 'page_toggle':
            $pg = get_page((string)($_POST['id'] ?? ''));
            if (!$pg) redirect('?');
            if ((int)$pg['active'] === 1) {
                db()->prepare('UPDATE pages SET active = 0 WHERE id = ?')->execute([$pg['id']]);
                graph('DELETE', $pg['id'] . '/subscribed_apps', [], $pg['token']);
                flash('اتوقف الرد التلقائي على ' . $pg['name']);
            } else {
                $r = graph('POST', $pg['id'] . '/subscribed_apps', ['subscribed_fields' => PAGE_FIELDS], $pg['token']);
                if ($e = gerr($r)) flash('مقدرتش أفعّل الصفحة: ' . $e, 'err');
                else { db()->prepare('UPDATE pages SET active = 1 WHERE id = ?')->execute([$pg['id']]); flash('اتفعّل الرد التلقائي على ' . $pg['name'] . ' ✅'); }
            }
            redirect(back_url());

        case 'rule_save':
            $pageId = (string)($_POST['page_id'] ?? '');
            $pg = get_page($pageId);
            if (!$pg) redirect('?');
            $id = (int)($_POST['id'] ?? 0);
            $scope = $_POST['scope'] ?? 'post';
            $postId = ''; $postLabel = ''; $wn = $scope === 'next' ? 1 : 0;
            $wt = $wn ? mb_substr(trim((string)($_POST['wait_text'] ?? '')), 0, 200) : '';
            if ($wn) $postLabel = $wt !== '' ? '⏳ مستنية بوست فيه: «' . mb_substr($wt, 0, 40) . '»' : '⏳ مستنية البوست الجاي';
            if ($scope === 'post') {
                $manual = trim((string)($_POST['post_manual'] ?? ''));
                $postId = $manual !== '' ? $manual : trim((string)($_POST['post_id'] ?? ''));
                if (preg_match('/^\d+$/', $postId)) $postId = $pageId . '_' . $postId;
                $postLabel = $manual !== '' ? ('بوست ' . $postId) : trim((string)($_POST['post_label'] ?? ''));
                if ($postId === '') { flash('اختار البوست أو اكتب الـ ID بتاعه', 'err'); redirect('?p=rule&page=' . urlencode($pageId) . ($id ? '&id=' . $id : '')); }
            }
            $mode = ($_POST['match_mode'] ?? 'all') === 'keywords' ? 'keywords' : 'all';
            $kw = trim((string)($_POST['keywords'] ?? ''));
            $sc = isset($_POST['send_comment']) ? 1 : 0; $sd = isset($_POST['send_dm']) ? 1 : 0;
            $cr = trim((string)($_POST['comment_replies'] ?? '')); $dm = trim((string)($_POST['dm_messages'] ?? ''));
            $fb = trim((string)($_POST['fallback_replies'] ?? '')); $mu = isset($_POST['mention_user']) ? 1 : 0;
            // photos: keep the ones not removed, add new uploads (max 10)
            $imgs = array_values(array_filter((array)($_POST['keep_images'] ?? []), fn($u) => is_string($u) && strpos($u, base_url() . '/uploads/') === 0));
            $upErr = save_uploaded_images($imgs);
            $ib = mb_substr(trim((string)($_POST['images_button'] ?? '')), 0, 20);
            $lk = isset($_POST['like_comment']) ? 1 : 0;
            $err = null;
            if ($mode === 'keywords' && !keywords_of($kw)) $err = 'اكتب كلمة واحدة على الأقل';
            elseif (!$sc && !$sd) $err = 'لازم تختار رد كومنت أو رسالة خاصة أو الاتنين';
            elseif ($sc && !variants($cr)) $err = 'اكتب نص الرد على الكومنت';
            elseif ($sd && !variants($dm)) $err = 'اكتب نص الرسالة الخاصة';
            if (!$err && $upErr) $err = $upErr;
            if ($err) { $_SESSION['rule_draft'] = $_POST; flash($err, 'err'); redirect('?p=rule&page=' . urlencode($pageId) . ($id ? '&id=' . $id : '')); }
            $name = trim((string)($_POST['name'] ?? '')) ?: ($wn ? ($wt !== '' ? 'بوست مجدول: ' . mb_substr($wt, 0, 30) : 'البوست الجاي') : ($postLabel ?: 'كل البوستات'));
            $vals = [$postId, $postLabel, $name, isset($_POST['active']) ? 1 : 0, $mode, $kw, $sc, $cr, $sd, $dm, $fb, $mu, json_encode($imgs, JSON_UNESCAPED_SLASHES), $ib, $lk, $wn, $wt];
            if ($id) {
                db()->prepare('UPDATE rules SET post_id=?, post_label=?, name=?, active=?, match_mode=?, keywords=?, send_comment=?, comment_replies=?, send_dm=?, dm_messages=?, fallback_replies=?, mention_user=?, images=?, images_button=?, like_comment=?, wait_next=?, wait_text=? WHERE id=? AND page_id=?')
                    ->execute(array_merge($vals, [$id, $pageId]));
            } else {
                db()->prepare('INSERT INTO rules (post_id, post_label, name, active, match_mode, keywords, send_comment, comment_replies, send_dm, dm_messages, fallback_replies, mention_user, images, images_button, like_comment, wait_next, wait_text, page_id, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                    ->execute(array_merge($vals, [$pageId, now()]));
            }
            if ($wn && $id && $wt === '') db_run('UPDATE rules SET created_at = ? WHERE id = ?', [now(), $id]);   // "next post" without a phrase: wait for the next one from now
            flash(($wn ? 'اتحفظت ✅ القاعدة هتشتغل لوحدها أول ما الصفحة تنزّل البوست الجاي (حتى لو مجدول)' : 'اتحفظت القاعدة ✅') . ((int)$pg['active'] !== 1 ? ' — متنساش تفعّل الصفحة' : ''));
            redirect('?p=page&id=' . urlencode($pageId));

        case 'block_save':
            $bid = (int)($_POST['id'] ?? 0);
            $bp = (string)($_POST['page_id'] ?? '');
            if ($bp !== '' && !get_page($bp)) $bp = '';
            $bk = trim((string)($_POST['keywords'] ?? ''));
            $bl = isset($_POST['block_links']) ? 1 : 0; $bph = isset($_POST['block_phones']) ? 1 : 0; $bm = isset($_POST['block_mentions']) ? 1 : 0;
            if (!keywords_of($bk) && !$bl && !$bph && !$bm) { flash('اكتب كلمة واحدة على الأقل أو اختار نوع (لينكات / أرقام / منشن)', 'err'); redirect('?p=blocks' . ($bid ? '&edit=' . $bid : '')); }
            $bn = trim((string)($_POST['name'] ?? '')) ?: 'قائمة حظر';
            $ba = ($_POST['action'] ?? 'hide') === 'delete' ? 'delete' : 'hide';
            $vals = [$bp, $bn, isset($_POST['active']) ? 1 : 0, $bk, $bl, $bph, $bm, $ba];
            if ($bid) db_run('UPDATE blocks SET page_id=?, name=?, active=?, keywords=?, block_links=?, block_phones=?, block_mentions=?, action=? WHERE id=?', array_merge($vals, [$bid]));
            else db_run('INSERT INTO blocks (page_id, name, active, keywords, block_links, block_phones, block_mentions, action, created_at) VALUES (?,?,?,?,?,?,?,?,?)', array_merge($vals, [now()]));
            flash('اتحفظت قائمة الحظر ✅ أي كومنت جديد مطابق هيت' . ($ba === 'delete' ? 'مسح' : 'خفى') . ' لوحده');
            redirect('?p=blocks');

        case 'block_toggle':
            db_run('UPDATE blocks SET active = 1 - active WHERE id = ?', [(int)($_POST['id'] ?? 0)]);
            redirect('?p=blocks');

        case 'block_delete':
            db_run('DELETE FROM blocks WHERE id = ?', [(int)($_POST['id'] ?? 0)]);
            flash('اتمسحت القائمة');
            redirect('?p=blocks');

        case 'rule_toggle':
            db()->prepare('UPDATE rules SET active = 1 - active WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
            redirect(back_url());

        case 'post_exclude':
        case 'post_include':
            $pg = get_page((string)($_POST['page_id'] ?? ''));
            if (!$pg) redirect('?');
            $pid = trim((string)($_POST['post_id'] ?? ''));
            // accept a pasted link or a bare number as well as a full id
            if (preg_match('~(?:/posts/|/videos/|/reel/|story_fbid=|fbid=|/permalink/)(\d{6,})~', $pid, $m)) $pid = $m[1];
            if (preg_match('/^\d+$/', $pid)) $pid = $pg['id'] . '_' . $pid;
            if (!preg_match('/^\d+_\d+$/', $pid)) { flash('الرابط ده مش واضح — اختار البوست من القايمة', 'err'); redirect(back_url()); }
            if ($a === 'post_exclude') {
                db_run('INSERT OR REPLACE INTO excluded_posts (page_id, post_id, label, created_at) VALUES (?, ?, ?, ?)',
                    [$pg['id'], $pid, mb_substr(trim((string)($_POST['label'] ?? '')), 0, 80) ?: 'بوست ' . $pid, now()]);
                flash('🚫 خلاص، الردود العامة مش هترد على البوست ده');
            } else {
                db_run('DELETE FROM excluded_posts WHERE page_id = ? AND post_id = ?', [$pg['id'], $pid]);
                flash('✅ رجعت الردود العامة تشتغل على البوست ده');
            }
            redirect(back_url());

        case 'rule_delete':
            db()->prepare('DELETE FROM rules WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
            db()->prepare('DELETE FROM jobs WHERE rule_id = ?')->execute([(int)($_POST['id'] ?? 0)]);
            flash('اتمسحت القاعدة');
            redirect(back_url());

    }
    redirect('?');
}

/* ================= Views ================= */
$appReady = setting('app_id') && setting('app_secret');
$webhookOk = (bool)setting('webhook_ok');
$pages = db()->query('SELECT p.*, (SELECT COUNT(*) FROM rules r WHERE r.page_id = p.id) AS rc FROM pages p ORDER BY active DESC, name')->fetchAll();

if (in_array($p, ['tt', 'tt_acc', 'tt_rule'], true)) { tt_render($p); exit; }

switch ($p) {

/* ---------- Settings ---------- */
case 'settings':
    top('الإعدادات'); $base = base_url(); ?>
    <h1>الإعدادات</h1>
    <div class="card">
      <h2>بيانات تطبيق فيسبوك (Meta App)</h2>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="a" value="save_settings">
        <label class="f">App ID</label><input type="text" name="app_id" value="<?= h(setting('app_id', '')) ?>" dir="ltr" inputmode="numeric">
        <label class="f">App Secret</label><input type="password" name="app_secret" placeholder="<?= setting('app_secret') ? '•••••••• (محفوظ — سيبه فاضي لو مش هتغيره)' : '' ?>" dir="ltr" autocomplete="off">
        <label class="f">Login Configuration ID <span class="muted">(من Facebook Login for Business ← Configurations)</span></label>
        <input type="text" name="login_config_id" value="<?= h(setting('login_config_id', '')) ?>" dir="ltr" inputmode="numeric" placeholder="لو زرار ربط الصفحات بيقول: Facebook Login غير متوفر">
        <label class="f">Graph API Version</label><input type="text" name="graph_version" value="<?= h(graph_version()) ?>" dir="ltr" style="max-width:160px">
        <div style="margin-top:16px"><button class="btn">حفظ وربط الويب هوك</button></div>
      </form>
    </div>
    <div class="card">
      <h2>روابط هتحتاجها في إعدادات التطبيق على Meta</h2>
      <p class="muted">اضغط على أي رابط عشان تنسخه.</p>
      <label class="f">Webhook Callback URL</label><div class="copy"><?= h($base . '/webhook.php') ?></div>
      <label class="f">Verify Token</label><div class="copy"><?= h(setting('verify_token', '')) ?></div>
      <label class="f">Valid OAuth Redirect URI</label><div class="copy"><?= h($base . '/oauth.php') ?></div>
      <label class="f">Privacy Policy URL</label><div class="copy"><?= h($base . '/privacy.php') ?></div>
      <div class="row" style="margin-top:14px">
        <span>حالة الويب هوك: <?= $webhookOk ? '<span class="badge ok">متربط · ' . h(fmt_time(setting('webhook_ok'))) . '</span>' : '<span class="badge off">لسه</span>' ?></span>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="a" value="subscribe_app"><button class="btn sec sm" <?= $appReady ? '' : 'disabled' ?>>إعادة الربط</button></form>
      </div>
      <p class="muted" style="margin-top:8px">آخر إشارة وصلت من فيسبوك: <?= h(fmt_time(setting('last_webhook'))) ?></p>
      <?php $ws = setting('worker_seen'); $wok = $ws && (time() - strtotime($ws . ' UTC')) < 180; ?>
      <p class="muted">المهمة المجدولة (إعادة المحاولة والرد على القديم): <?= $wok ? '<span class="badge ok">شغالة</span>' : '<span class="badge bad">واقفة</span>' ?> · آخر تشغيل <?= h(fmt_time($ws)) ?></p>
      <?php if (setting('token_problem')): ?><p class="flash err">صلاحية الربط بفيسبوك انتهت — دوس "تحديث / إضافة صفحات" من صفحة الصفحات عشان تتجدد.</p><?php endif; ?>
    </div>
    <div class="card">
      <h2>تغيير باسورد اللوحة</h2>
      <form method="post" class="row"><?= csrf_field() ?><input type="hidden" name="a" value="change_password">
        <input type="password" name="password" minlength="8" required placeholder="الباسورد الجديد" style="max-width:280px" autocomplete="new-password"><button class="btn sec">تغيير</button>
      </form>
    </div>
    <?php bottom(); break;

/* ---------- Blocked comments ---------- */
case 'blocks':
    $names = array_column($pages, 'name', 'id');
    $blocks = db()->query('SELECT * FROM blocks ORDER BY id DESC')->fetchAll();
    $eid = (int)($_GET['edit'] ?? 0);
    $e = ['id' => 0, 'page_id' => '', 'name' => '', 'active' => 1, 'keywords' => '', 'block_links' => 0, 'block_phones' => 0, 'block_mentions' => 0, 'action' => 'hide'];
    foreach ($blocks as $b) if ((int)$b['id'] === $eid) $e = $b;
    $recent = db()->query("SELECT * FROM log WHERE comment_status IN ('hidden','deleted') OR (comment_status = 'failed' AND error LIKE 'محظور%') ORDER BY created_at DESC LIMIT 30")->fetchAll();
    top('الكومنتات المحظورة'); ?>
    <h1>🚫 الكومنتات المحظورة</h1>
    <p class="muted">أي كومنت جديد (أو رد على كومنت) فيه كلمة من القوايم دي بيتخفى أو يتمسح لوحده في ثواني، ومش بيترد عليه. كومنتات الصفحة نفسها عمرها ما بتتلمس.</p>

    <div class="card">
      <h2><?= $e['id'] ? 'تعديل قائمة حظر' : '＋ قائمة حظر جديدة' ?></h2>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="a" value="block_save"><input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
        <label class="f">الصفحة</label>
        <select name="page_id">
          <option value="">كل الصفحات</option>
          <?php foreach ($pages as $pg): ?><option value="<?= h($pg['id']) ?>" <?= $e['page_id'] === $pg['id'] ? 'selected' : '' ?>><?= h($pg['name']) ?></option><?php endforeach; ?>
        </select>
        <label class="f">الكلمات المحظورة (افصل بينهم بفاصلة أو سطر جديد)</label>
        <textarea name="keywords" style="min-height:90px" placeholder="نصب، حرامية، اسم منافس، شتيمة…"><?= h($e['keywords']) ?></textarea>
        <p class="muted">مش بيفرق بين أ/ا، ة/ه، ى/ي والتشكيل، وبيلقط الكلمة حتى لو جوه كلمة أطول.</p>
        <label class="opt"><input type="checkbox" name="block_links" <?= (int)$e['block_links'] === 1 ? 'checked' : '' ?>><div><strong>🔗 أي كومنت فيه لينك</strong><div class="muted">مواقع، واتساب wa.me، تليجرام، لينكات مختصرة…</div></div></label>
        <label class="opt"><input type="checkbox" name="block_phones" <?= (int)$e['block_phones'] === 1 ? 'checked' : '' ?>><div><strong>📞 أي كومنت فيه رقم تليفون</strong><div class="muted">8 أرقام أو أكتر ورا بعض، بالعربي أو الإنجليزي (منافسين بيسيبوا أرقامهم)</div></div></label>
        <label class="opt"><input type="checkbox" name="block_mentions" <?= (int)$e['block_mentions'] === 1 ? 'checked' : '' ?>><div><strong>🏷️ أي كومنت فيه منشن بـ @</strong></div></label>
        <label class="f">يعمل إيه في الكومنت؟</label>
        <label class="opt"><input type="radio" name="action" value="hide" <?= $e['action'] !== 'delete' ? 'checked' : '' ?>><div><strong>إخفاء (مستحسن)</strong><div class="muted">بيختفي من عند الناس كلها، بس صاحبه وأصحابه بيفضلوا شايفينه فمش بيحس إنه اتمسح ويرجع يكتب تاني</div></div></label>
        <label class="opt"><input type="radio" name="action" value="delete" <?= $e['action'] === 'delete' ? 'checked' : '' ?>><div><strong>مسح نهائي</strong><div class="muted">بيتمسح خالص. لو فيسبوك منع المسح (زي بعض الإعلانات) بيتخفى بدله</div></div></label>
        <label class="f">اسم القائمة</label><input type="text" name="name" value="<?= h($e['name']) ?>" placeholder="مثلاً: شتايم / منافسين / أرقام">
        <label class="opt" style="margin-top:12px"><input type="checkbox" name="active" <?= (int)$e['active'] === 1 ? 'checked' : '' ?>><div><strong>شغالة</strong></div></label>
        <div class="row" style="margin-top:10px"><button class="btn">حفظ</button><?php if ($e['id']): ?><a class="btn sec" href="?p=blocks">إلغاء</a><?php endif; ?></div>
      </form>
    </div>

    <div class="card">
      <h2>القوايم</h2>
      <?php if (!$blocks): ?><p class="muted">مفيش قوايم لسه.</p><?php endif; ?>
      <?php foreach ($blocks as $b): $kw = keywords_of($b['keywords']); ?>
        <div class="rule">
          <div class="row" style="justify-content:space-between">
            <div><strong><?= h($b['name']) ?></strong> <?= (int)$b['active'] === 1 ? '<span class="badge ok">شغالة</span>' : '<span class="badge off">واقفة</span>' ?>
              <span class="badge"><?= $b['action'] === 'delete' ? '🗑️ مسح' : '🚫 إخفاء' ?></span></div>
            <div class="row">
              <a class="btn sec sm" href="?p=blocks&edit=<?= (int)$b['id'] ?>">تعديل</a>
              <form method="post"><?= csrf_field() ?><input type="hidden" name="a" value="block_toggle"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button class="btn sec sm"><?= (int)$b['active'] === 1 ? 'إيقاف' : 'تشغيل' ?></button></form>
              <form method="post" data-confirm="تمسح القائمة دي؟"><?= csrf_field() ?><input type="hidden" name="a" value="block_delete"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button class="btn red sm">مسح</button></form>
            </div>
          </div>
          <div class="muted" style="margin-top:6px">
            <?= implode(' · ', array_filter([
                '📍 ' . h($b['page_id'] ? ($names[$b['page_id']] ?? $b['page_id']) : 'كل الصفحات'),
                $kw ? '🔤 ' . count($kw) . ' كلمة' : '', (int)$b['block_links'] ? '🔗 لينكات' : '',
                (int)$b['block_phones'] ? '📞 أرقام' : '', (int)$b['block_mentions'] ? '🏷️ منشن' : '',
                'اتعامل مع <strong>' . (int)$b['hits'] . '</strong> كومنت',
            ])) ?>
          </div>
          <?php if ($kw): ?><div class="muted clip" style="margin-top:4px"><?= h(implode('، ', $kw)) ?></div><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="card tbl">
      <h2>آخر الكومنتات اللي اتحظرت</h2>
      <?php if (!$recent): ?><p class="muted">لسه مفيش.</p><?php else: ?>
      <table class="log"><tr class="hd"><th>الوقت</th><th>الصفحة</th><th>صاحب الكومنت</th><th>الكومنت</th><th>الحالة</th></tr>
      <?php foreach ($recent as $r): ?>
        <tr><td class="when" style="white-space:nowrap"><?= h(fmt_time($r['created_at'])) ?></td><td class="when"><?= h($names[$r['page_id']] ?? $r['page_id']) ?></td><td class="who"><?= h($r['from_name'] ?: '—') ?></td>
        <td class="msg"><div class="clip"><?= h($r['message']) ?></div><div class="muted"><?= h($r['error']) ?></div></td>
        <td class="st" data-l="الحالة"><?= status_badge($r['comment_status']) ?></td></tr>
      <?php endforeach; ?></table><?php endif; ?>
    </div>
    <?php bottom(); break;

/* ---------- Logs ---------- */
case 'logs':
    top('السجل');
    $names = array_column($pages, 'name', 'id');
    $rows = db()->query('SELECT * FROM log ORDER BY created_at DESC LIMIT 300')->fetchAll(); ?>
    <h1>سجل الردود</h1>
    <div class="card tbl">
      <?php if (!$rows): ?><p class="muted">لسه مفيش ردود. أول ما حد يعلّق على بوست عليه قاعدة هيظهر هنا.</p>
      <?php else: ?>
      <table class="log"><tr class="hd"><th>الوقت</th><th>الصفحة</th><th>صاحب الكومنت</th><th>الكومنت</th><th>رد الكومنت</th><th>الرسالة الخاصة</th></tr>
      <?php foreach ($rows as $r): ?>
        <tr><td class="when" style="white-space:nowrap"><?= h(fmt_time($r['created_at'])) ?></td><td class="when"><?= h($names[$r['page_id']] ?? $r['page_id']) ?></td><td class="who"><?= h($r['from_name'] ?: '—') ?></td>
        <td class="msg"><div class="clip"><?= h($r['message']) ?></div><?php if ($r['error']): ?><div class="muted" style="color:var(--bad)"><?= h($r['error']) ?></div><?php endif; ?></td>
        <td class="st" data-l="كومنت"><?= status_badge($r['comment_status']) ?></td><td class="st" data-l="رسالة"><?= status_badge($r['dm_status']) . images_badge($r['images_status'] ?? null) ?></td></tr>
      <?php endforeach; ?></table>
      <?php endif; ?>
    </div>
    <?php bottom(); break;

/* ---------- One page: rules ---------- */
case 'page':
    $pg = get_page((string)($_GET['id'] ?? ''));
    if (!$pg) redirect('?');
    $st = db()->prepare('SELECT * FROM rules WHERE page_id = ? ORDER BY (post_id = \'\'), id DESC'); $st->execute([$pg['id']]);
    $rules = $st->fetchAll();
    $st = db()->prepare('SELECT * FROM log WHERE page_id = ? ORDER BY created_at DESC LIMIT 15'); $st->execute([$pg['id']]);
    $logs = $st->fetchAll();
    $back = '?p=page&id=' . urlencode($pg['id']);
    top($pg['name']); ?>
    <div class="row" style="justify-content:space-between;margin-bottom:14px">
      <div class="pg"><img src="<?= h(page_pic($pg)) ?>" alt="" onerror="this.style.visibility='hidden'"><div><h1 style="margin:0"><?= h($pg['name']) ?></h1>
        <?= (int)$pg['active'] === 1 ? '<span class="badge ok">الرد التلقائي شغال</span>' : '<span class="badge off">الرد التلقائي واقف</span>' ?></div></div>
      <div class="row">
        <form method="post"><?= csrf_field() ?><input type="hidden" name="a" value="page_toggle"><input type="hidden" name="id" value="<?= h($pg['id']) ?>"><input type="hidden" name="back" value="<?= h($back) ?>">
          <button class="btn <?= (int)$pg['active'] === 1 ? 'red' : '' ?>"><?= (int)$pg['active'] === 1 ? 'إيقاف الصفحة' : 'تفعيل الصفحة' ?></button></form>
        <a class="btn sec" href="?p=rule&page=<?= urlencode($pg['id']) ?>">＋ قاعدة رد جديدة</a>
        <?php $st = db()->prepare('SELECT COUNT(*) FROM excluded_posts WHERE page_id = ?'); $st->execute([$pg['id']]); $nEx = (int)fetch_col($st); ?>
        <a class="btn sec" href="?p=posts&page=<?= urlencode($pg['id']) ?>">🚫 بوستات مستثناة<?= $nEx ? " ($nEx)" : '' ?></a>
      </div>
    </div>
    <div class="card">
      <h2>قواعد الرد</h2>
      <p class="muted">الأولوية: قاعدة البوست نفسه ← بعدين قاعدة "كل البوستات". وجوه كل نوع، قواعد الكلمات المفتاحية قبل قاعدة "أي كومنت".</p>
      <?php if (!$rules): ?><p>مفيش قواعد لسه. <a href="?p=rule&page=<?= urlencode($pg['id']) ?>">اعمل أول قاعدة</a></p><?php endif; ?>
      <?php foreach ($rules as $r): ?>
        <div class="rule">
          <div class="row" style="justify-content:space-between">
            <div><strong><?= h($r['name']) ?></strong>
              <?= (int)$r['active'] === 1 ? '<span class="badge ok">شغالة</span>' : '<span class="badge off">واقفة</span>' ?></div>
            <div class="row">
              <a class="btn sec sm" href="?p=rule&page=<?= urlencode($pg['id']) ?>&id=<?= (int)$r['id'] ?>">تعديل</a>
              <a class="btn sec sm" href="?p=rule&page=<?= urlencode($pg['id']) ?>&copy=<?= (int)$r['id'] ?>" title="قاعدة جديدة بنفس الردود — غيّر بس الكلمة والسعر">📄 نسخ</a>
              <form method="post"><?= csrf_field() ?><input type="hidden" name="a" value="rule_toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="back" value="<?= h($back) ?>"><button class="btn sec sm"><?= (int)$r['active'] === 1 ? 'إيقاف' : 'تشغيل' ?></button></form>
              <?php if ($r['post_id']): ?>
              <a class="btn sec sm" href="?p=backfill&id=<?= (int)$r['id'] ?>">رد على القديم</a>
              <?php endif; ?>
              <form method="post" data-confirm="تمسح القاعدة دي؟"><?= csrf_field() ?><input type="hidden" name="a" value="rule_delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="back" value="<?= h($back) ?>"><button class="btn red sm">مسح</button></form>
            </div>
          </div>
          <div class="muted" style="margin-top:6px">
            📍 <?= $r['post_id'] ? 'بوست: ' . h($r['post_label'] ?: $r['post_id']) : ((int)($r['wait_next'] ?? 0) === 1 ? '<span class="badge warn">' . h(($r['wait_text'] ?? '') !== '' ? '⏳ مستنية بوست فيه: «' . mb_substr($r['wait_text'], 0, 30) . '»' : '⏳ مستنية البوست الجاي') . '</span>' : 'كل البوستات') ?> ·
            🔎 <?= $r['match_mode'] === 'keywords' ? 'كلمات: ' . h(implode('، ', keywords_of($r['keywords']))) : 'أي كومنت' ?> ·
            <?= (int)$r['send_comment'] === 1 ? '💬 رد كومنت (' . count(variants($r['comment_replies'])) . ' صيغة)' : '' ?>
            <?= (int)$r['send_dm'] === 1 ? ' ✉️ رسالة خاصة (' . count(variants($r['dm_messages'])) . ' صيغة)' : '' ?>
            <?= (int)($r['mention_user'] ?? 0) === 1 ? ' 🏷️ منشن' : '' ?>
            <?= (int)($r['like_comment'] ?? 0) === 1 ? ' 👍 لايك' : '' ?>
            <?= variants($r['fallback_replies'] ?? '') ? ' 🔁 رد بديل' : '' ?>
            <?= ($n = count(rule_images($r))) ? ' 🖼️ ' . $n . ' صور' : '' ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="card tbl">
      <h2>آخر الردود على الصفحة</h2>
      <?php if (!$logs): ?><p class="muted">لسه مفيش.</p><?php else: ?>
      <table class="log"><tr class="hd"><th>الوقت</th><th>صاحب الكومنت</th><th>الكومنت</th><th>كومنت</th><th>رسالة</th></tr>
      <?php foreach ($logs as $l): ?><tr><td class="when" style="white-space:nowrap"><?= h(fmt_time($l['created_at'])) ?></td><td class="who"><?= h($l['from_name'] ?: '—') ?></td><td class="msg"><div class="clip"><?= h($l['message']) ?></div><?php if ($l['error']): ?><div class="muted" style="color:var(--bad)"><?= h($l['error']) ?></div><?php endif; ?></td><td class="st" data-l="كومنت"><?= status_badge($l['comment_status']) ?></td><td class="st" data-l="رسالة"><?= status_badge($l['dm_status']) . images_badge($l['images_status'] ?? null) ?></td></tr><?php endforeach; ?>
      </table><?php endif; ?>
    </div>
    <?php bottom(); break;

/* ---------- Posts: switch the page-wide rules off for chosen posts ---------- */
case 'posts':
    $pg = get_page((string)($_GET['page'] ?? ''));
    if (!$pg) redirect('?');
    $st = db()->prepare('SELECT * FROM excluded_posts WHERE page_id = ? ORDER BY created_at DESC'); $st->execute([$pg['id']]);
    $ex = []; foreach ($st->fetchAll() as $e) $ex[$e['post_id']] = $e;
    $list = []; $err = null;
    foreach (['published_posts' => 50, 'ads_posts' => 25] as $edge => $lim) {
        $q = ['fields' => 'id,message,created_time,full_picture', 'limit' => $lim];
        if ($edge === 'ads_posts') $q['include_inline_create'] = 'true';
        $res = graph('GET', $pg['id'] . '/' . $edge, $q, $pg['token']);
        if (gerr($res)) { if ($edge === 'published_posts') $err = gerr($res); continue; }
        foreach ($res['data'] ?? [] as $x) if (!isset($list[$x['id']])) $list[$x['id']] = $x + ['ad' => $edge === 'ads_posts'];
    }
    foreach (page_reels($pg, 50) as $x) if (!isset($list[$x['id']])) $list[$x['id']] = $x + ['ad' => false];
    uasort($list, fn($a, $b) => strcmp((string)($b['created_time'] ?? ''), (string)($a['created_time'] ?? '')));
    $back = '?p=posts&page=' . urlencode($pg['id']);
    $btn = function (string $pid, string $label) use ($pg, $back, $ex): string {
        $on = isset($ex[$pid]);
        return '<form method="post" style="margin:0">' . csrf_field() . '<input type="hidden" name="a" value="' . ($on ? 'post_include' : 'post_exclude') . '"><input type="hidden" name="page_id" value="' . h($pg['id']) . '"><input type="hidden" name="post_id" value="' . h($pid) . '"><input type="hidden" name="label" value="' . h($label) . '"><input type="hidden" name="back" value="' . h($back) . '">'
            . '<button class="btn sm ' . ($on ? 'sec' : 'red') . '">' . ($on ? '✅ رجّع الردود العامة' : '🚫 وقف الردود العامة') . '</button></form>';
    };
    top('بوستات مستثناة · ' . $pg['name']); ?>
    <p><a href="?p=page&id=<?= urlencode($pg['id']) ?>">→ <?= h($pg['name']) ?></a></p>
    <h1>🚫 بوستات مستثناة من الردود العامة</h1>
    <p class="muted">أي بوست تدوس عليه "وقف الردود العامة"، قواعد "كل البوستات" مش هترد على أي كومنت فيه. لو عامل للبوست ده قاعدة خاصة بيه هو، هتفضل شغالة عادي.</p>
    <?php if ($ex): ?>
    <div class="card">
      <h2>مستثناة دلوقتي (<?= count($ex) ?>)</h2>
      <?php foreach ($ex as $pid => $e): ?>
        <div class="row" style="justify-content:space-between;border-top:1px solid var(--line);padding:8px 0">
          <div style="min-width:0;flex:1"><strong class="clip" style="display:block"><?= h($e['label']) ?></strong><span class="muted" dir="ltr"><?= h($pid) ?></span></div>
          <?= $btn($pid, (string)$e['label']) ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="card">
      <h2>بوستات الصفحة</h2>
      <?php if ($err): ?><p class="flash err">مقدرتش أجيب البوستات: <?= h($err) ?></p><?php endif; ?>
      <?php foreach ($list as $pid => $x): $lbl = mb_substr(trim(preg_replace('/\s+/u', ' ', (string)($x['message'] ?? ''))), 0, 80) ?: 'بوست بدون كلام'; ?>
        <div class="row" style="gap:10px;border-top:1px solid var(--line);padding:8px 0;flex-wrap:nowrap<?= isset($ex[$pid]) ? ';opacity:.6' : '' ?>">
          <?php if (!empty($x['full_picture'])): ?><img src="<?= h($x['full_picture']) ?>" alt="" loading="lazy" style="width:52px;height:52px;object-fit:cover;border-radius:8px;flex:none" onerror="this.remove()"><?php endif; ?>
          <div style="min-width:0;flex:1"><div class="clip"><?= h($lbl) ?></div>
            <span class="muted"><?= h(fmt_time(isset($x['created_time']) ? gmdate('Y-m-d H:i:s', strtotime($x['created_time'])) : null)) ?><?= $x['ad'] ? ' · 📣 إعلان' : '' ?><?= !empty($x['reel']) ? ' · 🎬 ريلز' : '' ?><?= isset($ex[$pid]) ? ' · 🚫 مستثنى' : '' ?></span></div>
          <div style="flex:none"><?= $btn($pid, $lbl) ?></div>
        </div>
      <?php endforeach; ?>
      <details style="margin-top:12px"><summary>البوست مش في القايمة؟ حط الرابط أو الـ ID</summary>
        <form method="post" class="row" style="margin-top:8px"><?= csrf_field() ?><input type="hidden" name="a" value="post_exclude"><input type="hidden" name="page_id" value="<?= h($pg['id']) ?>"><input type="hidden" name="back" value="<?= h($back) ?>">
          <input type="text" name="post_id" dir="ltr" placeholder="https://facebook.com/.../posts/123... أو الـ ID" style="flex:1;min-width:200px"><button class="btn red sm">🚫 وقف الردود العامة</button></form>
      </details>
    </div>
    <?php bottom(); break;

/* ---------- Backfill progress ---------- */
case 'backfill':
    $st = db()->prepare('SELECT * FROM rules WHERE id = ?'); $st->execute([(int)($_GET['id'] ?? 0)]);
    $rule = fetch_one($st);
    $pg = $rule ? get_page($rule['page_id']) : null;
    if (!$rule || !$pg || !$rule['post_id']) redirect('?');
    top('رد على الكومنتات القديمة'); ?>
    <p><a href="?p=page&id=<?= urlencode($pg['id']) ?>">→ <?= h($pg['name']) ?></a></p>
    <h1>رد على الكومنتات القديمة</h1>
    <div class="card">
      <p><strong><?= h($rule['name']) ?></strong><br><span class="muted">📍 <?= h($rule['post_label'] ?: $rule['post_id']) ?></span></p>
      <p class="muted">بيشتغل على السيرفر نفسه، <?= BACKFILL_BATCH ?> كومنت في كل دفعة. تقدر تقفل الصفحة أو المتصفح وهو هيكمل لوحده، وترجع تشوف التقدم هنا في أي وقت. أي كومنت اترد عليه قبل كده — من الأداة أو من الصفحة بإيدك — مش هيترد عليه تاني.</p>
      <p id="state" style="font-weight:700;font-size:17px;margin:10px 0">…</p>
      <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px">
        <div><div class="muted">اتراجع</div><div class="stat" id="s_seen">0</div></div>
        <div><div class="muted">اترد عليها</div><div class="stat" id="s_done">0</div></div>
        <div><div class="muted">كان مترد عليها قبل كده</div><div class="stat" id="s_dup">0</div></div>
        <div><div class="muted">مش مطابقة</div><div class="stat" id="s_nomatch">0</div></div>
        <div><div class="muted">فيها مشكلة</div><div class="stat" id="s_fail">0</div></div>
      </div>
      <h2 style="margin:18px 0 6px">✉️ الرسالة الخاصة</h2>
      <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px">
        <div><div class="muted">اتبعتت</div><div class="stat" id="d_sent" style="color:var(--ok)">0</div></div>
        <div><div class="muted">فات 7 أيام (فيسبوك رفض)</div><div class="stat" id="d_expired" style="color:var(--warn)">0</div></div>
        <div><div class="muted">اتبعتله قبل كده</div><div class="stat" id="d_already">0</div></div>
        <div><div class="muted">رسايله مقفولة</div><div class="stat" id="d_closed" style="color:var(--warn)">0</div></div>
        <div><div class="muted">هتتعاد لوحدها</div><div class="stat" id="d_retry">0</div></div>
        <div><div class="muted">فشلت</div><div class="stat" id="d_failed" style="color:var(--bad)">0</div></div>
      </div>
      <p id="err" class="muted" style="color:var(--bad)"></p>
      <p id="warn" class="muted" style="color:var(--warn)"></p>
      <div class="row" style="margin-top:10px">
        <button class="btn" id="go">ابدأ</button>
        <button class="btn red" id="pause" style="display:none">إيقاف مؤقت</button>
        <button class="btn sec" id="restart" style="display:none">ابدأ من الأول</button>
        <a class="btn sec" href="?p=logs">السجل</a>
      </div>
    </div>
    <script>
    (function(){
      const csrf=<?= json_encode(csrf()) ?>, id=<?= (int)$rule['id'] ?>, $=i=>document.getElementById(i);
      const labels={running:'⏳ شغال على السيرفر…',paused:'⏸ متوقف مؤقتاً',done:'✅ خلص',error:'❌ وقف بسبب خطأ'};
      async function call(a,extra){
        const fd=new FormData(); fd.append('a',a); fd.append('csrf',csrf); fd.append('id',id);
        if(extra) for(const k in extra) fd.append(k,extra[k]);
        try{ const r=await fetch('index.php',{method:'POST',body:fd,credentials:'same-origin'}); render(await r.json()); }catch(e){}
      }
      var render=function(j){
        if(j.error){ $('err').textContent=j.error; return; }
        const job=j.job;
        $('warn').textContent = (!j.worker_ok && job && job.status==='running') ? 'لو الأرقام مش بتتحرك خلال دقيقتين، المهمة المجدولة على السيرفر لسه ما اشتغلتش.' : '';
        if(!job){ $('state').textContent='لسه ما بدأش'; $('go').style.display=''; $('go').textContent='ابدأ'; $('pause').style.display='none'; $('restart').style.display='none'; return; }
        for(const k of ['seen','done','dup','nomatch','fail']) $('s_'+k).textContent=job[k]||0;
        if(j.dm) for(const k in j.dm){ const el=$('d_'+k); if(el) el.textContent=j.dm[k]; }
        $('state').textContent=labels[job.status]||job.status;
        $('err').textContent = job.error||'';
        const running = job.status==='running';
        $('pause').style.display = running ? '' : 'none';
        $('go').style.display = running ? 'none' : '';
        $('go').textContent = job.status==='done' ? 'شغّله تاني' : (job.status==='paused'||job.status==='error') ? 'كمّل' : 'ابدأ';
        $('restart').style.display = (job.status==='paused'||job.status==='error') ? '' : 'none';
      };
      $('go').onclick=()=>call('job_start');
      $('pause').onclick=()=>call('job_pause');
      $('restart').onclick=()=>call('job_start',{restart:1});
      let last=null; window.__jobState=()=>last;
      const _render=render; render=function(j){ last=j&&j.job?j.job.status:null; _render(j); };
      (function loop(){ call('job_status').finally(()=>setTimeout(loop, last==='running'?3000:15000)); })();
    })();
    </script>
    <?php bottom(); break;

/* ---------- Rule editor ---------- */
case 'rule':
    $pg = get_page((string)($_GET['page'] ?? ''));
    if (!$pg) redirect('?');
    $id = (int)($_GET['id'] ?? 0);
    $r = ['id' => 0, 'name' => '', 'post_id' => '', 'post_label' => '', 'active' => 1, 'match_mode' => 'all', 'keywords' => '', 'send_comment' => 1, 'comment_replies' => '', 'send_dm' => 1, 'dm_messages' => '', 'fallback_replies' => '', 'mention_user' => 0, 'images' => '[]', 'images_button' => '', 'like_comment' => 0, 'wait_next' => 0, 'wait_text' => ''];
    if ($id) { $st = db()->prepare('SELECT * FROM rules WHERE id = ? AND page_id = ?'); $st->execute([$id, $pg['id']]); $r = fetch_one($st) ?: $r; }
    $copyOf = (int)($_GET['copy'] ?? 0);
    if (!$id && $copyOf) {   // start a new rule from a copy of an existing one — handy for many scheduled posts
        $st = db()->prepare('SELECT * FROM rules WHERE id = ? AND page_id = ?'); $st->execute([$copyOf, $pg['id']]);
        if ($src = fetch_one($st)) {
            $r = array_merge($src, ['id' => 0, 'name' => '', 'active' => 1]);
            if ((int)$src['wait_next'] === 1 || strpos((string)$src['post_label'], '⏰') === 0) { $r['post_id'] = ''; $r['post_label'] = ''; $r['wait_next'] = 1; $r['wait_text'] = ''; }
        }
    }
    $draft = $_SESSION['rule_draft'] ?? null; unset($_SESSION['rule_draft']);
    if ($draft) {
        foreach (['name', 'match_mode', 'keywords', 'comment_replies', 'dm_messages', 'post_label', 'fallback_replies', 'images_button', 'wait_text'] as $k) $r[$k] = $draft[$k] ?? $r[$k];
        $r['post_id'] = ($draft['scope'] ?? 'post') === 'post' ? (($draft['post_manual'] ?? '') ?: ($draft['post_id'] ?? '')) : '';
        $r['send_comment'] = isset($draft['send_comment']) ? 1 : 0; $r['send_dm'] = isset($draft['send_dm']) ? 1 : 0; $r['active'] = isset($draft['active']) ? 1 : 0; $r['mention_user'] = isset($draft['mention_user']) ? 1 : 0; $r['like_comment'] = isset($draft['like_comment']) ? 1 : 0;
    }
    $scopeNext = $draft ? (($draft['scope'] ?? '') === 'next') : ((int)($r['wait_next'] ?? 0) === 1 && !$r['post_id']);
    $scopeAll = !$scopeNext && ($draft ? (($draft['scope'] ?? 'post') === 'all') : ($id && !$r['post_id']));

    // Fetch posts: scheduled (all of them, paged), published and ad posts
    $fetch_all = function (string $edge, array $params, int $max) use ($pg): array {
        $out = []; $after = null; $err = null;
        do {
            $q = $params + ['limit' => 50]; if ($after) $q['after'] = $after;
            $res = graph('GET', $pg['id'] . '/' . $edge, $q, $pg['token']);
            if ($e = gerr($res)) { $err = $e; break; }
            foreach ($res['data'] ?? [] as $x) $out[] = $x;
            $after = isset($res['paging']['next']) ? ($res['paging']['cursors']['after'] ?? null) : null;
        } while ($after && count($out) < $max);
        return [$out, $err];
    };
    $posts = []; $postErr = null; $schedErr = null;
    [$sched, $schedErr] = $fetch_all('scheduled_posts', ['fields' => 'id,message,scheduled_publish_time,full_picture'], 300);
    usort($sched, fn($a, $b) => ((int)($a['scheduled_publish_time'] ?? 0)) <=> ((int)($b['scheduled_publish_time'] ?? 0)));   // soonest first
    foreach ($sched as $x) { $posts[$x['id']] = $x + ['kind' => 'sched']; }
    [$pub, $postErr] = $fetch_all('posts', ['fields' => 'id,message,created_time,full_picture'], 60);
    foreach ($pub as $x) if (!isset($posts[$x['id']])) $posts[$x['id']] = $x + ['kind' => 'pub'];
    [$ads] = $fetch_all('ads_posts', ['fields' => 'id,message,created_time,full_picture', 'include_inline_create' => 'true'], 60);
    foreach ($ads as $x) if (!isset($posts[$x['id']])) $posts[$x['id']] = $x + ['kind' => 'ad'];
    foreach (page_reels($pg, 60) as $x) if (!isset($posts[$x['id']])) $posts[$x['id']] = $x + ['kind' => 'pub'];   // reels live outside /posts
    $inList = isset($posts[$r['post_id']]);

    top($id ? 'تعديل قاعدة' : 'قاعدة جديدة'); ?>
    <p><a href="?p=page&id=<?= urlencode($pg['id']) ?>">→ <?= h($pg['name']) ?></a></p>
    <h1><?= $id ? 'تعديل قاعدة رد' : 'قاعدة رد جديدة' ?></h1>
    <form method="post" id="rf" enctype="multipart/form-data"><?= csrf_field() ?>
      <input type="hidden" name="a" value="rule_save"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="page_id" value="<?= h($pg['id']) ?>">
      <input type="hidden" name="post_label" id="post_label" value="<?= h($r['post_label']) ?>">

      <div class="card">
        <h2>١. على أنهي بوست؟</h2>
        <label class="opt"><input type="radio" name="scope" value="post" <?= ($scopeAll || $scopeNext) ? '' : 'checked' ?>><div><strong>بوست معيّن</strong><div class="muted">رد مخصوص للبوست ده بس</div></div></label>
        <label class="opt"><input type="radio" name="scope" value="all" <?= $scopeAll ? 'checked' : '' ?>><div><strong>كل بوستات الصفحة</strong><div class="muted">رد عام لأي بوست ملوش قاعدة خاصة</div></div></label>
        <label class="opt"><input type="radio" name="scope" value="next" <?= $scopeNext ? 'checked' : '' ?>><div><strong>⏰ بوست مجدول (لسه منزلش)</strong><div class="muted">القاعدة بتستنى، وأول ما البوست ينزل بتتربط بيه وتبدأ ترد لوحدها — حتى لو مجدول من Business Suite</div></div></label>
        <div id="waitbox" style="margin:0 0 10px">
          <label class="f">كلمة أو جملة من كلام البوست المجدول</label>
          <input type="text" name="wait_text" value="<?= h($r['wait_text'] ?? '') ?>" placeholder="مثلاً: عصارة فواكه">
          <p class="muted">انسخ جزء مميز من كلام البوست المجدول (زي اسم المنتج)، والقاعدة هتتربط بالبوست اللي فيه الكلام ده بالظبط لما ينزل — كده تقدر تجدول أي عدد بوستات (100 وأكتر) وتعمل لكل واحد قاعدته — مش لازم تنسخ الإيموجي، الأداة بتقارن الحروف والأرقام بس. لو سبتها فاضية، هتتربط بأول بوست ينزل على الصفحة.</p>
        </div>
        <div id="postbox">
          <label class="f">اختار البوست</label>
          <?php if ($postErr): ?><p class="muted" style="color:var(--bad)">مقدرتش أجيب البوستات: <?= h($postErr) ?></p><?php endif; ?>
          <?php
            $mkopt = function (string $pid, array $x, string $kind) use ($r): string {
                $txt = trim(preg_replace('/\s+/u', ' ', (string)($x['message'] ?? ''))); $txt = $txt !== '' ? mb_substr($txt, 0, 70) : 'بوست بدون نص';
                $when = $kind === 'sched' ? fmt_time(gmdate('Y-m-d H:i:s', (int)($x['scheduled_publish_time'] ?? 0))) : substr((string)($x['created_time'] ?? ''), 0, 10);
                $lbl = ($kind === 'sched' ? '⏰ ' . $when . ' · ' : ($kind === 'ad' ? '[إعلان] ' : (!empty($x['reel']) ? '🎬 ' : ''))) . $txt . ($kind !== 'sched' ? ' · ' . $when : '');
                return '<option value="' . h($pid) . '" data-label="' . h($lbl) . '" data-img="' . h($x['full_picture'] ?? '') . '"' . ($r['post_id'] === $pid ? ' selected' : '') . '>' . h($lbl) . '</option>';
            };
            $schedPosts = array_filter($posts, fn($x) => $x['kind'] === 'sched');
            $pubPosts   = array_filter($posts, fn($x) => $x['kind'] === 'pub');
            uasort($pubPosts, fn($a, $b) => strcmp((string)($b['created_time'] ?? ''), (string)($a['created_time'] ?? '')));   // newest first, reels mixed in
            $adPosts    = array_filter($posts, fn($x) => $x['kind'] === 'ad');
            $startTab   = (isset($posts[$r['post_id']]) && $posts[$r['post_id']]['kind'] === 'sched') ? 'sched' : 'pub';
          ?>
          <div class="row" id="post_tabs" style="gap:6px;margin-bottom:8px">
            <button type="button" class="btn sm" data-tab="pub">📢 بوستات نزلت (<?= count($pubPosts) + count($adPosts) ?>)</button>
            <button type="button" class="btn sm" data-tab="sched">⏰ بوستات مجدولة (<?= count($schedPosts) ?>)</button>
          </div>
          <input type="text" id="post_q" placeholder="🔎 دوّر بكلمة من البوست أو التاريخ…" style="margin-bottom:8px">
          <div class="ptab" data-tab="pub">
            <select class="psel" size="8" style="height:auto">
              <option value="">— اختار بوست نزل —</option>
              <?php if ($pubPosts): ?><optgroup label="📢 بوستات منشورة"><?php foreach ($pubPosts as $pid => $x) echo $mkopt($pid, $x, 'pub'); ?></optgroup><?php endif; ?>
              <?php if ($adPosts): ?><optgroup label="💰 بوستات إعلانات"><?php foreach ($adPosts as $pid => $x) echo $mkopt($pid, $x, 'ad'); ?></optgroup><?php endif; ?>
            </select>
            <?php if (!$pubPosts && !$adPosts): ?><p class="muted">مفيش بوستات منشورة ظاهرة.</p><?php endif; ?>
          </div>
          <div class="ptab" data-tab="sched">
            <?php if ($schedErr): ?><p class="muted" style="color:var(--warn)">مقدرتش أجيب البوستات المجدولة من فيسبوك (<?= h($schedErr) ?>) — استخدم "⏰ البوست الجاي" أو اكتب الـ ID تحت.</p><?php endif; ?>
            <select class="psel" size="8" style="height:auto">
              <option value="">— اختار بوست مجدول (الأقرب ينزل فوق) —</option>
              <?php foreach ($schedPosts as $pid => $x) echo $mkopt($pid, $x, 'sched'); ?>
            </select>
            <?php if (!$schedPosts && !$schedErr): ?><p class="muted" style="color:var(--warn)">فيسبوك مش بيوري الأدوات البوستات المجدولة من Meta Business Suite. استخدم اختيار <strong>"⏰ بوست مجدول (لسه منزلش)"</strong> فوق، واكتب كلمة من كلام البوست، والقاعدة هتتربط بيه لوحدها أول ما ينزل.</p><?php endif; ?>
          </div>
          <div id="post_prev" class="row" style="margin-top:8px;display:none"><img id="post_img" alt="" style="width:84px;height:84px;object-fit:cover;border-radius:10px;border:1px solid var(--line)"><div class="muted" id="post_txt" style="flex:1"></div></div>
          <details style="margin-top:10px" <?= ($r['post_id'] && !$inList) ? 'open' : '' ?>><summary>البوست مش موجود في القايمة؟ اكتب الـ ID</summary>
            <input type="text" name="post_manual" dir="ltr" placeholder="مثال: 1234567890_9876543210" value="<?= h(($r['post_id'] && !$inList) ? $r['post_id'] : '') ?>" style="margin-top:8px">
            <p class="muted">لبوستات الإعلانات: ده الـ Post ID بتاع الإعلان (Effective Object Story ID).</p>
          </details>
        </div>
      </div>

      <div class="card">
        <h2>٢. يرد على أنهي كومنتات؟</h2>
        <label class="opt"><input type="radio" name="match_mode" value="all" <?= $r['match_mode'] !== 'keywords' ? 'checked' : '' ?>><div><strong>أي كومنت</strong></div></label>
        <label class="opt"><input type="radio" name="match_mode" value="keywords" <?= $r['match_mode'] === 'keywords' ? 'checked' : '' ?>><div><strong>الكومنتات اللي فيها كلمات معينة بس</strong></div></label>
        <div id="kwbox"><label class="f">الكلمات (افصل بينهم بفاصلة)</label>
          <input type="text" name="keywords" value="<?= h($r['keywords']) ?>" placeholder="السعر، بكام، تفاصيل، متاح">
          <p class="muted">مش بيفرق بين أ/ا، ة/ه، ى/ي والتشكيل.</p></div>
      </div>

      <div class="card">
        <h2>٣. الرد</h2>
        <label class="opt"><input type="checkbox" name="send_comment" <?= (int)$r['send_comment'] === 1 ? 'checked' : '' ?>><div><strong>💬 رد على الكومنت (علني)</strong></div></label>
        <textarea name="comment_replies" placeholder="تم إرسال التفاصيل في الرسائل يا {name} ❤️&#10;---&#10;بعتنالك كل التفاصيل على الخاص 🙏"><?= h($r['comment_replies']) ?></textarea>
        <label class="opt" style="margin-top:14px"><input type="checkbox" name="send_dm" <?= (int)$r['send_dm'] === 1 ? 'checked' : '' ?>><div><strong>✉️ رسالة خاصة على الماسنجر</strong><div class="muted">بتتبعت مرة واحدة لكل كومنت. لو الكومنت أقدم من 7 أيام الأداة بتحاول برضه، ولو فيسبوك رفض بيتكتب الرد العادي أو البديل في الكومنت</div></div></label>
        <textarea name="dm_messages" placeholder="أهلاً {name} 👋&#10;السعر ... والتوصيل ...&#10;للحجز ابعت رقم موبايلك"><?= h($r['dm_messages']) ?></textarea>
        <?php $curImgs = $draft ? array_values(array_filter((array)($draft['keep_images'] ?? []), 'is_string')) : rule_images($r); ?>
        <div style="margin-top:14px;border:1px dashed var(--line);border-radius:12px;padding:12px">
          <strong>🖼️ صور مع الرسالة الخاصة (لحد 10)</strong>
          <p class="muted" style="margin:4px 0 10px">فيسبوك بيسمح برسالة واحدة بس على الكومنت لحد ما الشخص يرد، فالرسالة هتوصله ومعاها زرار، وأول ما يدوس عليه أو يرد بأي حاجة الصور بتتبعتله على طول.</p>
          <?php if ($curImgs): ?><div class="row" style="margin-bottom:10px">
            <?php foreach ($curImgs as $u): ?><label style="position:relative;display:inline-block">
              <img src="<?= h($u) ?>" alt="" style="width:76px;height:76px;object-fit:cover;border-radius:10px;border:1px solid var(--line)">
              <span style="position:absolute;bottom:4px;right:4px;background:var(--card);border-radius:6px;padding:0 4px;font-size:12px"><input type="checkbox" name="keep_images[]" value="<?= h($u) ?>" checked> تفضل</span>
            </label><?php endforeach; ?>
          </div><p class="muted">شيل العلامة من أي صورة عشان تتمسح.</p><?php endif; ?>
          <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
          <label class="f">كلام زرار الصور</label>
          <input type="text" name="images_button" maxlength="20" value="<?= h($r['images_button'] ?? '') ?>" placeholder="📸 شوف الصور">
        </div>
        <label class="opt" style="margin-top:14px"><input type="checkbox" name="like_comment" <?= (int)($r['like_comment'] ?? 0) === 1 ? 'checked' : '' ?>><div><strong>👍 اعمل لايك على الكومنت</strong><div class="muted">الصفحة بتعمل لايك على كومنت العميل مع الرد (فيسبوك بيسمح باللايك بس، مش باقي الرياكتات)</div></div></label>
        <label class="opt" style="margin-top:14px"><input type="checkbox" name="mention_user" <?= (int)($r['mention_user'] ?? 0) === 1 ? 'checked' : '' ?>><div><strong>🏷️ اعمل منشن لصاحب الكومنت في الرد</strong><div class="muted">لو فيسبوك رفض المنشن، الرد بيتبعت من غيره</div></div></label>
        <label class="f">🔁 رد بديل لو الرسالة الخاصة موصلتش (اختياري)</label>
        <textarea name="fallback_replies" placeholder="السعر 1500 جنيه ✅ والتوصيل لكل المحافظات 🚚&#10;---&#10;أهلاً {name}، السعر 1500 جنيه وللطلب كلمنا على 01xxxxxxxxx"><?= h($r['fallback_replies'] ?? '') ?></textarea>
        <p class="muted">لو الشخص قافل الرسايل أو الرسالة فشلت، الأداة هتكتب الرد ده في الكومنت بدل الرد العادي. سيبه فاضي لو مش عايزه.</p>
        <p class="muted">💡 تقدر تكتب أكتر من صيغة وتفصل بينهم بسطر فيه <code>---</code> لوحده، والأداة هتختار واحدة عشوائي كل مرة عشان فيسبوك ما يعتبرهاش سبام. واكتب <code>{name}</code> عشان يتحط اسم صاحب الكومنت.</p>
      </div>

      <div class="card">
        <label class="f" style="margin-top:0">اسم القاعدة (اختياري)</label><input type="text" name="name" value="<?= h($r['name']) ?>" placeholder="مثلاً: عرض الشقق — بوست الأسعار">
        <label class="opt" style="margin-top:12px"><input type="checkbox" name="active" <?= (int)$r['active'] === 1 ? 'checked' : '' ?>><div><strong>القاعدة شغالة</strong></div></label>
        <div style="margin-top:10px"><button class="btn">حفظ القاعدة</button></div>
      </div>
    </form>
    <script>
    const f=document.getElementById('rf');
    function sync(){f.querySelector('#postbox').style.display=f.scope.value==='post'?'':'none';f.querySelector('#waitbox').style.display=f.scope.value==='next'?'':'none';f.querySelector('#kwbox').style.display=f.match_mode.value==='keywords'?'':'none'}
    f.addEventListener('change',sync);sync();
    const q=document.getElementById('post_q'); let cur=<?= json_encode($startTab) ?>;
    const sel=()=>document.querySelector('.ptab[data-tab="'+cur+'"] .psel');
    function prev(){const o=sel().selectedOptions[0];document.getElementById('post_label').value=o&&o.value?o.dataset.label||'':'';
      const box=document.getElementById('post_prev'); if(!o||!o.value){box.style.display='none';return;}
      box.style.display='flex'; const im=document.getElementById('post_img'); im.style.display=o.dataset.img?'':'none'; if(o.dataset.img) im.src=o.dataset.img;
      document.getElementById('post_txt').textContent=o.dataset.label||'';}
    function show(t){cur=t;
      document.querySelectorAll('.ptab').forEach(p=>{const on=p.dataset.tab===t; p.style.display=on?'':'none'; const x=p.querySelector('.psel'); x.name=on?'post_id':''; x.disabled=!on;});
      document.querySelectorAll('#post_tabs [data-tab]').forEach(b=>b.classList.toggle('sec',b.dataset.tab!==t)); prev();}
    document.querySelectorAll('#post_tabs [data-tab]').forEach(b=>b.addEventListener('click',()=>show(b.dataset.tab)));
    document.querySelectorAll('.psel').forEach(x=>x.addEventListener('change',prev));
    show(cur);
    const norm=t=>t.toLowerCase().replace(/[أإآ]/g,'ا').replace(/ة/g,'ه').replace(/ى/g,'ي');
    q.addEventListener('input',()=>{const v=norm(q.value.trim());
      document.querySelectorAll('.psel option').forEach(o=>{ if(!o.value) return; o.hidden = v!=='' && !norm(o.textContent).includes(v); });
      document.querySelectorAll('.psel optgroup').forEach(g=>{ g.hidden=[...g.querySelectorAll('option')].every(o=>o.hidden); });});
    </script>
    <?php bottom(); break;

/* ---------- Home ---------- */
default:
    top('الصفحات');
    $hasPages = count($pages) > 0; $hasActive = (bool)array_filter($pages, fn($x) => (int)$x['active'] === 1);
    $today = (int)fetch_col(db()->query("SELECT COUNT(*) FROM log WHERE created_at >= datetime('now','-1 day')"));
    $total = (int)fetch_col(db()->query('SELECT COUNT(*) FROM log')); ?>
    <?php if (!($appReady && $webhookOk && $hasPages && $hasActive)): ?>
    <div class="card">
      <h2>خطوات التشغيل</h2>
      <ul class="steps">
        <li><span class="dot <?= $appReady ? 'ok' : '' ?>"><?= $appReady ? '✓' : '1' ?></span><div>حط بيانات تطبيق فيسبوك — <a href="?p=settings">الإعدادات</a></div></li>
        <li><span class="dot <?= $webhookOk ? 'ok' : '' ?>"><?= $webhookOk ? '✓' : '2' ?></span><div>ربط الويب هوك (بيحصل لوحده لما تحفظ الإعدادات)</div></li>
        <li><span class="dot <?= $hasPages ? 'ok' : '' ?>"><?= $hasPages ? '✓' : '3' ?></span><div>اربط صفحاتك من الزرار اللي تحت</div></li>
        <li><span class="dot <?= $hasActive ? 'ok' : '' ?>"><?= $hasActive ? '✓' : '4' ?></span><div>ادخل على الصفحة، اعمل قاعدة رد، وفعّل الصفحة</div></li>
      </ul>
    </div>
    <?php else: ?>
    <div class="grid" style="margin-bottom:16px">
      <div class="card" style="margin:0"><div class="muted">ردود آخر 24 ساعة</div><div class="stat"><?= $today ?></div></div>
      <div class="card" style="margin:0"><div class="muted">إجمالي الردود</div><div class="stat"><?= $total ?></div></div>
    </div>
    <?php endif; ?>

    <?php if (setting('token_problem')): ?><div class="flash err">⚠️ صلاحية الربط بفيسبوك انتهت (ده بيحصل لو غيرت باسورد فيسبوك مثلاً). دوس "تحديث / إضافة صفحات" عشان ترجع تشتغل.</div><?php endif; ?>
    <div class="row" style="justify-content:space-between;margin-bottom:12px">
      <h1 style="margin:0">صفحاتك</h1>
      <a class="btn <?= $appReady ? '' : 'sec' ?>" href="<?= $appReady ? 'oauth.php' : '?p=settings' ?>">🔗 <?= $hasPages ? 'تحديث / إضافة صفحات' : 'ربط صفحات فيسبوك' ?></a>
    </div>
    <details class="card"><summary>ربط بتوكن أو Configuration ID (بديل لو زرار الربط مش شغال)</summary>
      <p class="muted">هات User Access Token من Graph API Explorer بالصلاحيات: pages_show_list, pages_read_engagement, pages_read_user_content, pages_manage_engagement, pages_manage_metadata, pages_messaging, business_management</p>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="a" value="import_token">
        <textarea name="token" dir="ltr" style="min-height:70px" required placeholder="EAAB...  أو رقم الـ Configuration ID"></textarea>
        <div style="margin-top:10px"><button class="btn sec">ربط</button></div></form>
    </details>

    <form method="post" style="margin:0 0 12px"><?= csrf_field() ?><input type="hidden" name="a" value="sync_pages"><button class="btn sec sm">🔄 هات الصفحات الجديدة</button>
      <span class="muted">لو صفحة جديدة لسه مش ظاهرة بعدها، دوس "تحديث / إضافة صفحات" وفي شاشة فيسبوك اختار "تعديل الإعدادات" وعلّم الصفحة الجديدة.</span></form>
    <?php if (!$hasPages): ?><div class="card"><p class="muted">مفيش صفحات متربطة لسه.</p></div><?php endif; ?>
    <div class="grid">
    <?php foreach ($pages as $pg): ?>
      <div class="card" style="margin:0">
        <div class="pg"><img src="<?= h(page_pic($pg)) ?>" alt="" loading="lazy" onerror="this.style.visibility='hidden'"><div style="min-width:0">
          <strong style="display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= h($pg['name']) ?></strong>
          <?= (int)$pg['active'] === 1 ? '<span class="badge ok">شغال</span>' : '<span class="badge off">واقف</span>' ?> <span class="muted"><?= (int)$pg['rc'] ?> قاعدة</span></div></div>
        <div class="row" style="margin-top:12px">
          <a class="btn sm" href="?p=page&id=<?= urlencode($pg['id']) ?>">إدارة الردود</a>
          <form method="post"><?= csrf_field() ?><input type="hidden" name="a" value="page_toggle"><input type="hidden" name="id" value="<?= h($pg['id']) ?>"><button class="btn sm <?= (int)$pg['active'] === 1 ? 'red' : 'sec' ?>"><?= (int)$pg['active'] === 1 ? 'إيقاف' : 'تفعيل' ?></button></form>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
    <?php bottom();
}
