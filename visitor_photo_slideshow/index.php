<?php
require __DIR__ . '/config.php';
session_start();
$message = '';
$error = '';
$visitor = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $consent = isset($_POST['consent']);
    if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
        $error = 'Please enter a name between 2 and 80 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $error = 'Please enter a valid email address.';
    } elseif (!$consent) {
        $error = 'Please provide consent before displaying your photos.';
    } elseif (empty($_FILES['photos']['name'][0])) {
        $error = 'Choose at least one photo to upload.';
    } else {
        try {
            $pdo = db();
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('SELECT id, name FROM visitors WHERE email = ? FOR UPDATE');
            $stmt->execute([$email]);
            $existing = $stmt->fetch();
            if ($existing) {
                $visitorId = (int)$existing['id'];
                $pdo->prepare('UPDATE visitors SET name = ?, consent_at = NOW(), last_seen_at = NOW() WHERE id = ?')
                    ->execute([$name, $visitorId]);
            } else {
                $pdo->prepare('INSERT INTO visitors (name,email,consent_at,last_seen_at) VALUES (?,?,NOW(),NOW())')
                    ->execute([$name, $email]);
                $visitorId = (int)$pdo->lastInsertId();
            }
            $pdo->commit();
            $_SESSION['visitor_id'] = $visitorId;
            $_SESSION['visitor_name'] = $name;

            ensure_upload_dir();
            $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $success = 0;
            $errors = [];
            $count = count($_FILES['photos']['name']);
            if ($count > 10) $errors[] = 'You can upload up to 10 photos at a time.';
            for ($i=0; $i<min($count,10); $i++) {
                if ($_FILES['photos']['error'][$i] !== UPLOAD_ERR_OK) { $errors[] = 'One file could not be uploaded.'; continue; }
                if ($_FILES['photos']['size'][$i] > MAX_FILE_BYTES) { $errors[] = basename($_FILES['photos']['name'][$i]) . ' exceeds 8 MB.'; continue; }
                $tmp = $_FILES['photos']['tmp_name'][$i];
                $mime = $finfo->file($tmp);
                if (!isset($allowed[$mime]) || @getimagesize($tmp) === false) { $errors[] = 'Only valid JPG, PNG and WEBP images are allowed.'; continue; }
                $filename = bin2hex(random_bytes(18)) . '.' . $allowed[$mime];
                if (!move_uploaded_file($tmp, UPLOAD_DIR . '/' . $filename)) { $errors[] = 'Could not save one photo.'; continue; }
                try {
                    $pdo->prepare('INSERT INTO photos (visitor_id,filename,mime_type,byte_size) VALUES (?,?,?,?)')
                        ->execute([$visitorId, $filename, $mime, (int)$_FILES['photos']['size'][$i]]);
                    $success++;
                } catch (Throwable $e) {
                    @unlink(UPLOAD_DIR . '/' . $filename);
                    $errors[] = 'A photo could not be added to the slideshow.';
                }
            }
            if ($success > 0) $message = $success . ' photo(s) added! Your slideshow is ready.';
            if ($errors) $error = implode(' ', $errors);
        } catch (Throwable $e) {
            if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
            $error = 'The upload could not be completed. Check your database setup and try again.';
        }
    }
}
$history = [];
if (!empty($_SESSION['visitor_id'])) {
    $s = db()->prepare('SELECT id, filename, created_at FROM photos WHERE visitor_id=? ORDER BY created_at DESC LIMIT 6');
    $s->execute([$_SESSION['visitor_id']]);
    $history = $s->fetchAll();
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=h(APP_NAME)?> — Visitor memories</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<nav class="nav"><a class="brand" href="index.php"><span class="brand-mark">G</span> GatherFrame</a><div class="nav-right"><span class="live-dot"></span> LIVE MEMORY WALL <a class="nav-link" href="slideshow.php" target="_blank">Open display ↗</a></div></nav>
<main class="shell">
<section class="hero"><div class="eyebrow">A PLACE FOR EVERY MEMORY</div><h1>Every visit has<br><em>a story.</em></h1><p class="hero-copy">Share a few moments. Watch them become part of our living photo wall.</p><div class="hero-meta"><span>✦ Instant display</span><span>✦ Your memories return with you</span><span>✦ Consent-first sharing</span></div></section>
<section class="content-grid">
<div class="panel upload-panel"><div class="panel-head"><div><div class="eyebrow">CONTRIBUTE TO THE WALL</div><h2>Share your moments</h2></div><span class="step">01 / UPLOAD</span></div>
<?php if ($message): ?><div class="notice success"><?=h($message)?></div><?php endif; ?><?php if ($error): ?><div class="notice error"><?=h($error)?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
<label for="name">Your name</label><input id="name" name="name" required minlength="2" maxlength="80" placeholder="e.g. Alex Morgan" value="<?=h($_POST['name'] ?? ($_SESSION['visitor_name'] ?? ''))?>">
<label for="email">Email address <span class="hint">used to recognise returning visitors</span></label><input id="email" name="email" type="email" required maxlength="190" placeholder="you@example.com" value="<?=h($_POST['email'] ?? '')?>">
<label>Choose your photos</label><label class="dropzone" for="photos"><span class="upload-icon">＋</span><strong>Drop photos here or browse</strong><small>JPG, PNG or WEBP · up to 8 MB each · max 10 files</small><span id="file-count" class="file-count">No files selected</span></label><input class="file-input" id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required>
<label class="consent"><input type="checkbox" name="consent" required <?=isset($_POST['consent'])?'checked':''?>><span>I confirm I have permission to share these photos and agree that they may appear on the public slideshow.</span></label>
<button class="primary-btn" type="submit">Add to the memory wall <span>→</span></button>
<p class="fine-print">By uploading, you confirm that everyone pictured has agreed to public display. Do not upload sensitive or private images.</p>
</form></div>
<aside class="side-column"><div class="display-card"><div class="display-top"><span class="live-dot"></span> DISPLAY STATUS <span class="status">ONLINE</span></div><div class="display-art"><div class="art-orb"></div><div class="art-frame"><div class="art-sun"></div><div class="art-hill"></div><div class="art-hill second"></div></div><div class="art-caption">YOUR MOMENTS, TOGETHER.</div></div><div class="display-bottom"><div><strong>Live photo wall</strong><small>Refreshes automatically</small></div><a href="slideshow.php" target="_blank">Launch ↗</a></div></div>
<div class="info-card"><div class="eyebrow">HOW IT WORKS</div><div class="info-row"><span>01</span><div><b>Tell us it's you</b><small>Your email safely links your visits.</small></div></div><div class="info-row"><span>02</span><div><b>Share your photos</b><small>Validated images join the display queue.</small></div></div><div class="info-row"><span>03</span><div><b>See memories return</b><small>Previous photos play on your next visit.</small></div></div></div>
</aside></section>
<?php if ($history): ?><section class="history"><div class="panel-head"><div><div class="eyebrow">WELCOME BACK</div><h2>Your recent memories</h2></div><span class="step">YOUR GALLERY</span></div><div class="thumbs"><?php foreach($history as $photo): ?><div class="thumb"><img src="uploads/<?=h($photo['filename'])?>" alt="Your uploaded memory"></div><?php endforeach; ?></div></section><?php endif; ?>
<footer>GATHERFRAME <span>·</span> MADE FOR SHARED MOMENTS</footer></main><script>const input=document.getElementById('photos');input.addEventListener('change',()=>{document.getElementById('file-count').textContent=input.files.length?`${input.files.length} photo(s) selected`:'No files selected';});</script></body></html>