<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arizani tahrirlash</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; color: #111827; }
        .box { background: #fff; padding: 28px; border-radius: 10px; width: 100%; max-width: 640px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; margin-bottom: 20px; font-size: 22px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: bold; }
        input[type="url"], textarea { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; font-family: inherit; font-size: 14px; }
        input[type="file"] { width: 100%; padding: 8px; margin-bottom: 12px; border: 1px dashed #9ca3af; border-radius: 6px; box-sizing: border-box; background: #f9fafb; cursor: pointer; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 7px 12px; border-radius: 6px; border: none; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; font-family: inherit; }
        .btn-primary { width: 100%; padding: 11px; background: #1d4ed8; color: #fff; font-size: 15px; }
        .btn-primary:hover { background: #1e40af; }
        .btn-view { background: #eff6ff; color: #1d4ed8; }
        .btn-view:hover { background: #dbeafe; }
        .btn-edit { background: #f3f4f6; color: #111827; }
        .btn-edit:hover { background: #e5e7eb; }
        .btn-delete { background: #fee2e2; color: #991b1b; }
        .btn-delete:hover { background: #fecaca; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px 12px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .file-card { border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; margin-bottom: 16px; background: #f9fafb; }
        .file-card-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
        .file-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .file-meta { font-size: 13px; color: #374151; word-break: break-word; }
        .file-badge { display: inline-block; background: #1d4ed8; color: #fff; font-size: 11px; font-weight: bold; padding: 2px 6px; border-radius: 4px; margin-right: 6px; text-transform: uppercase; }
        .preview-frame { width: 100%; height: 380px; border: 1px solid #e5e7eb; border-radius: 6px; margin-top: 12px; background: #fff; display: none; }
        .preview-frame.is-visible { display: block; }
        .preview-note { font-size: 13px; color: #4b5563; margin-top: 10px; display: none; }
        .preview-note.is-visible { display: block; }
        .new-preview { display: none; }
        .new-preview.is-visible { display: block; }
        .link { margin-top: 14px; text-align: center; font-size: 14px; }
        .link a { color: #1d4ed8; text-decoration: none; }
        .link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<?php
$existingExt = strtolower(pathinfo((string) $submission['resume_path'], PATHINFO_EXTENSION));
$backUrl = $backUrl ?? '/submissions';
?>
<div class="box">
    <h2>Arizani tahrirlash #<?= (int) $submission['id'] ?></h2>
    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <form action="/submissions/update" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Auth::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="id" value="<?= (int) $submission['id'] ?>">
        <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8') ?>">

        <label for="portfolio_url">Portfolio havolasi (URL)</label>
        <input type="url" id="portfolio_url" name="portfolio_url" required value="<?= htmlspecialchars($old['portfolio_url'] ?? $submission['portfolio_url'], ENT_QUOTES, 'UTF-8') ?>" placeholder="https://example.com/portfolio">

        <label>Hozirgi rezyume</label>
        <div class="file-card">
            <div class="file-card-head">
                <div class="file-meta">
                    <span class="file-badge"><?= htmlspecialchars($existingExt ?: 'FAYL', ENT_QUOTES, 'UTF-8') ?></span>
                    <?= htmlspecialchars(basename((string) $submission['resume_path']), ENT_QUOTES, 'UTF-8') ?>
                </div>
                <div class="file-actions">
                    <button type="button" class="btn btn-view" id="existingToggleBtn">Ko‘rish</button>
                    <a class="btn btn-edit" href="<?= htmlspecialchars($submission['resume_path'], ENT_QUOTES, 'UTF-8') ?>" download>Yuklab olish</a>
                </div>
            </div>
            <iframe id="existingFrame" class="preview-frame" title="Hozirgi rezyume ko‘rinishi"></iframe>
            <div id="existingNote" class="preview-note">
                DOC/DOCX faylini brauzer ichida bevosita ko‘rib bo‘lmaydi.
                <a href="<?= htmlspecialchars($submission['resume_path'], ENT_QUOTES, 'UTF-8') ?>" download>Yuklab olish</a>
            </div>
        </div>

        <label for="resume">Yangi rezyume qo‘shish / almashtirish (ixtiyoriy: pdf, doc, docx, max 5 MB)</label>
        <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx">

        <div class="file-card new-preview" id="newFilePreview">
            <div class="file-card-head">
                <div class="file-meta">
                    <span class="file-badge" id="newExtBadge">PDF</span>
                    <strong id="newFileName"></strong>
                    <span id="newFileSize"></span>
                </div>
                <div class="file-actions">
                    <button type="button" class="btn btn-view" id="newToggleBtn">Ko‘rish</button>
                    <button type="button" class="btn btn-edit" id="newReplaceBtn">Almashtirish</button>
                    <button type="button" class="btn btn-delete" id="newRemoveBtn">O‘chirish</button>
                </div>
            </div>
            <iframe id="newFrame" class="preview-frame" title="Yangi rezyume ko‘rinishi"></iframe>
            <div id="newNote" class="preview-note">
                DOC/DOCX faylini brauzer ichida bevosita ko‘rib bo‘lmaydi.
                <a id="newDownloadLink" href="#" target="_blank" rel="noopener">Faylni ochish / yuklab olish</a>
            </div>
        </div>

        <label for="note">Izoh (ixtiyoriy)</label>
        <textarea id="note" name="note" rows="3" maxlength="2000" placeholder="Qo‘shimcha ma’lumot..."><?= htmlspecialchars($old['note'] ?? ($submission['note'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>

        <button type="submit" class="btn btn-primary">Saqlash</button>
    </form>
    <div class="link">
        <a href="<?= htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8') ?>">Orqaga qaytish</a>
    </div>
</div>

<script>
(function () {
    const existingUrl = <?= json_encode((string) $submission['resume_path'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const existingExt = <?= json_encode($existingExt, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const existingToggleBtn = document.getElementById('existingToggleBtn');
    const existingFrame = document.getElementById('existingFrame');
    const existingNote = document.getElementById('existingNote');

    existingToggleBtn.addEventListener('click', function () {
        if (existingExt === 'pdf') {
            const show = !existingFrame.classList.contains('is-visible');
            if (show) {
                existingFrame.src = existingUrl;
                existingFrame.classList.add('is-visible');
                existingToggleBtn.textContent = 'Yashirish';
            } else {
                existingFrame.classList.remove('is-visible');
                existingFrame.removeAttribute('src');
                existingToggleBtn.textContent = 'Ko‘rish';
            }
        } else {
            existingNote.classList.toggle('is-visible');
        }
    });

    const input = document.getElementById('resume');
    const box = document.getElementById('newFilePreview');
    const badge = document.getElementById('newExtBadge');
    const nameEl = document.getElementById('newFileName');
    const sizeEl = document.getElementById('newFileSize');
    const toggleBtn = document.getElementById('newToggleBtn');
    const replaceBtn = document.getElementById('newReplaceBtn');
    const removeBtn = document.getElementById('newRemoveBtn');
    const frame = document.getElementById('newFrame');
    const note = document.getElementById('newNote');
    const dlLink = document.getElementById('newDownloadLink');

    let blobUrl = null;
    let ext = '';

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function clearNew() {
        if (blobUrl) {
            URL.revokeObjectURL(blobUrl);
            blobUrl = null;
        }
        ext = '';
        input.value = '';
        box.classList.remove('is-visible');
        frame.classList.remove('is-visible');
        frame.removeAttribute('src');
        note.classList.remove('is-visible');
        toggleBtn.textContent = 'Ko‘rish';
    }

    input.addEventListener('change', function () {
        if (blobUrl) {
            URL.revokeObjectURL(blobUrl);
            blobUrl = null;
        }
        const file = input.files && input.files[0];
        if (!file) {
            clearNew();
            return;
        }
        ext = (file.name.split('.').pop() || '').toLowerCase();
        blobUrl = URL.createObjectURL(file);
        badge.textContent = ext.toUpperCase() || 'FAYL';
        nameEl.textContent = file.name;
        sizeEl.textContent = ' (' + formatSize(file.size) + ')';
        dlLink.href = blobUrl;
        dlLink.download = file.name;
        box.classList.add('is-visible');
        frame.classList.remove('is-visible');
        frame.removeAttribute('src');
        note.classList.remove('is-visible');
        toggleBtn.textContent = 'Ko‘rish';
    });

    toggleBtn.addEventListener('click', function () {
        if (!blobUrl) return;
        if (ext === 'pdf') {
            const show = !frame.classList.contains('is-visible');
            if (show) {
                frame.src = blobUrl;
                frame.classList.add('is-visible');
                toggleBtn.textContent = 'Yashirish';
            } else {
                frame.classList.remove('is-visible');
                frame.removeAttribute('src');
                toggleBtn.textContent = 'Ko‘rish';
            }
        } else {
            note.classList.toggle('is-visible');
        }
    });

    replaceBtn.addEventListener('click', function () { input.click(); });
    removeBtn.addEventListener('click', clearNew);
})();
</script>
</body>
</html>
