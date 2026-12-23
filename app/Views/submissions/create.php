<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio va rezyume yuborish</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 24px 16px; box-sizing: border-box; color: #111827; }
        .page { max-width: 820px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px; }
        .box { background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; margin-bottom: 18px; font-size: 22px; }
        h3 { margin-top: 0; margin-bottom: 16px; font-size: 18px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: bold; }
        input[type="url"], textarea { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; font-family: inherit; font-size: 14px; }
        input[type="file"] { width: 100%; padding: 8px; margin-bottom: 12px; border: 1px dashed #9ca3af; border-radius: 6px; box-sizing: border-box; background: #f9fafb; cursor: pointer; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 14px; border-radius: 6px; border: none; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; font-family: inherit; }
        .btn-primary { width: 100%; padding: 11px; background: #1d4ed8; color: #fff; font-size: 15px; }
        .btn-primary:hover { background: #1e40af; }
        .btn-view { background: #eff6ff; color: #1d4ed8; }
        .btn-view:hover { background: #dbeafe; }
        .btn-edit { background: #f3f4f6; color: #111827; }
        .btn-edit:hover { background: #e5e7eb; }
        .btn-delete { background: #fee2e2; color: #991b1b; }
        .btn-delete:hover { background: #fecaca; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px 12px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .success { background: #dcfce7; color: #166534; padding: 10px 12px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .link { margin-top: 14px; text-align: center; font-size: 14px; }
        .link a { color: #1d4ed8; text-decoration: none; }
        .link a:hover { text-decoration: underline; }

        /* Selected file preview card */
        .file-preview { display: none; border: 1px solid #d1d5db; border-radius: 8px; padding: 12px; margin-bottom: 16px; background: #f9fafb; }
        .file-preview.is-visible { display: block; }
        .file-preview-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .file-meta { font-size: 13px; color: #374151; word-break: break-word; }
        .file-badge { display: inline-block; background: #1d4ed8; color: #fff; font-size: 11px; font-weight: bold; padding: 2px 6px; border-radius: 4px; margin-right: 6px; text-transform: uppercase; }
        .file-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .preview-frame { width: 100%; height: 420px; border: 1px solid #e5e7eb; border-radius: 6px; margin-top: 12px; background: #fff; display: none; }
        .preview-frame.is-visible { display: block; }
        .preview-note { font-size: 13px; color: #4b5563; margin-top: 10px; display: none; }
        .preview-note.is-visible { display: block; }

        /* User submissions list */
        .list-top { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; flex-wrap: wrap; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; text-align: left; vertical-align: middle; }
        th { background: #f9fafb; font-weight: bold; }
        .inline-form { display: inline; margin: 0; }
        .actions { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }

        /* Modal preview */
        .modal { display: none; position: fixed; inset: 0; background: rgba(17,24,39,0.6); z-index: 1000; align-items: center; justify-content: center; padding: 20px; box-sizing: border-box; }
        .modal.is-open { display: flex; }
        .modal-card { background: #fff; width: 100%; max-width: 900px; max-height: 90vh; border-radius: 10px; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 20px 40px rgba(0,0,0,0.25); }
        .modal-head { display: flex; justify-content: space-between; align-items: center; padding: 14px 18px; border-bottom: 1px solid #e5e7eb; }
        .modal-head h4 { margin: 0; font-size: 16px; }
        .modal-close { background: #f3f4f6; border: none; width: 32px; height: 32px; border-radius: 6px; font-size: 18px; cursor: pointer; }
        .modal-body { padding: 16px; overflow: auto; flex: 1; }
        .modal-iframe { width: 100%; height: 70vh; border: 1px solid #e5e7eb; border-radius: 6px; }
    </style>
</head>
<body>
<div class="page">
    <div class="box">
        <h2>Portfolio va rezyume yuborish</h2>
        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form action="/submit" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Auth::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">

            <label for="portfolio_url">Portfolio havolasi (URL)</label>
            <input type="url" id="portfolio_url" name="portfolio_url" required value="<?= htmlspecialchars($old['portfolio_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="https://example.com/portfolio">

            <label for="resume">Rezyume fayli (pdf, doc, docx, max 5 MB)</label>
            <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" required>

            <div class="file-preview" id="filePreview">
                <div class="file-preview-head">
                    <div class="file-meta">
                        <span class="file-badge" id="fileExtBadge">PDF</span>
                        <strong id="fileName"></strong>
                        <span id="fileSize"></span>
                    </div>
                    <div class="file-actions">
                        <button type="button" class="btn btn-view" id="togglePreviewBtn">Ko‘rish</button>
                        <button type="button" class="btn btn-edit" id="replaceFileBtn">Almashtirish</button>
                        <button type="button" class="btn btn-delete" id="removeFileBtn">O‘chirish</button>
                    </div>
                </div>
                <iframe id="previewFrame" class="preview-frame" title="Yuklangan fayl ko‘rinishi"></iframe>
                <div id="previewNote" class="preview-note">
                    DOC/DOCX faylini brauzer ichida to‘g‘ridan-to‘g‘ri ko‘rib bo‘lmaydi.
                    <a id="previewDownloadLink" href="#" target="_blank" rel="noopener">Faylni ochish / yuklab olish</a>
                </div>
            </div>

            <label for="note">Izoh (ixtiyoriy)</label>
            <textarea id="note" name="note" rows="3" maxlength="2000" placeholder="Qo‘shimcha ma’lumot..."><?= htmlspecialchars($old['note'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

            <button type="submit" class="btn btn-primary">Yuborish</button>
        </form>
        <div class="link">
            <a href="/">Bosh sahifaga qaytish</a>
        </div>
    </div>

    <div class="box">
        <div class="list-top">
            <h3 style="margin:0;">Mening yuklagan arizalarim</h3>
            <button type="button" class="btn btn-view" id="addNewFileBtn">+ Yangi fayl qo‘shish</button>
        </div>
        <?php if (empty($mySubmissions)): ?>
            <p style="margin:0;color:#6b7280;font-size:14px;">Hozircha yuklangan arizalar yo‘q.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Portfolio</th>
                            <th>Rezyume</th>
                            <th>Izoh</th>
                            <th>Amallar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mySubmissions as $item): ?>
                            <?php $ext = strtolower(pathinfo((string) $item['resume_path'], PATHINFO_EXTENSION)); ?>
                            <tr>
                                <td><?= (int) $item['id'] ?></td>
                                <td><a href="<?= htmlspecialchars($item['portfolio_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Ochish</a></td>
                                <td>
                                    <div class="actions">
                                        <button type="button"
                                                class="btn btn-view js-open-preview"
                                                data-url="<?= htmlspecialchars($item['resume_path'], ENT_QUOTES, 'UTF-8') ?>"
                                                data-ext="<?= htmlspecialchars($ext, ENT_QUOTES, 'UTF-8') ?>"
                                                data-title="Ariza #<?= (int) $item['id'] ?> — rezyume">Ko‘rish</button>
                                        <a class="btn btn-edit" href="<?= htmlspecialchars($item['resume_path'], ENT_QUOTES, 'UTF-8') ?>" download>Yuklab olish</a>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($item['note'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn-edit" href="/submissions/edit?id=<?= (int) $item['id'] ?>&amp;from=submit">Tahrirlash</a>
                                        <form action="/submissions/delete" method="POST" class="inline-form" onsubmit="return confirm('Bu arizani o‘chirishni tasdiqlaysizmi?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Auth::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                            <input type="hidden" name="redirect_to" value="/submit">
                                            <button type="submit" class="btn btn-delete">O‘chirish</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal" id="previewModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-card">
        <div class="modal-head">
            <h4 id="modalTitle">Faylni ko‘rish</h4>
            <button type="button" class="modal-close" id="modalCloseBtn" aria-label="Yopish">&times;</button>
        </div>
        <div class="modal-body" id="modalBody"></div>
    </div>
</div>

<script>
(function () {
    const fileInput = document.getElementById('resume');
    const previewBox = document.getElementById('filePreview');
    const fileExtBadge = document.getElementById('fileExtBadge');
    const fileNameEl = document.getElementById('fileName');
    const fileSizeEl = document.getElementById('fileSize');
    const toggleBtn = document.getElementById('togglePreviewBtn');
    const replaceBtn = document.getElementById('replaceFileBtn');
    const removeBtn = document.getElementById('removeFileBtn');
    const addNewBtn = document.getElementById('addNewFileBtn');
    const frame = document.getElementById('previewFrame');
    const note = document.getElementById('previewNote');
    const downloadLink = document.getElementById('previewDownloadLink');

    let currentBlobUrl = null;
    let currentExt = '';

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function clearPreview() {
        if (currentBlobUrl) {
            URL.revokeObjectURL(currentBlobUrl);
            currentBlobUrl = null;
        }
        currentExt = '';
        fileInput.value = '';
        previewBox.classList.remove('is-visible');
        frame.classList.remove('is-visible');
        frame.removeAttribute('src');
        note.classList.remove('is-visible');
        toggleBtn.textContent = 'Ko‘rish';
    }

    fileInput.addEventListener('change', function () {
        if (currentBlobUrl) {
            URL.revokeObjectURL(currentBlobUrl);
            currentBlobUrl = null;
        }
        const file = fileInput.files && fileInput.files[0];
        if (!file) {
            clearPreview();
            return;
        }

        currentExt = (file.name.split('.').pop() || '').toLowerCase();
        currentBlobUrl = URL.createObjectURL(file);

        fileExtBadge.textContent = currentExt.toUpperCase() || 'FAYL';
        fileNameEl.textContent = file.name;
        fileSizeEl.textContent = ' (' + formatSize(file.size) + ')';
        downloadLink.href = currentBlobUrl;
        downloadLink.download = file.name;

        previewBox.classList.add('is-visible');
        frame.classList.remove('is-visible');
        frame.removeAttribute('src');
        note.classList.remove('is-visible');
        toggleBtn.textContent = 'Ko‘rish';
    });

    toggleBtn.addEventListener('click', function () {
        if (!currentBlobUrl) return;
        if (currentExt === 'pdf') {
            const willShow = !frame.classList.contains('is-visible');
            if (willShow) {
                frame.src = currentBlobUrl;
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

    replaceBtn.addEventListener('click', function () {
        fileInput.click();
    });

    removeBtn.addEventListener('click', clearPreview);

    if (addNewBtn) {
        addNewBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
            fileInput.click();
        });
    }

    // Modal preview for uploaded submissions
    const modal = document.getElementById('previewModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalBody = document.getElementById('modalBody');
    const modalCloseBtn = document.getElementById('modalCloseBtn');

    function closeModal() {
        modal.classList.remove('is-open');
        modalBody.innerHTML = '';
    }

    document.querySelectorAll('.js-open-preview').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const url = btn.getAttribute('data-url') || '';
            const ext = (btn.getAttribute('data-ext') || '').toLowerCase();
            const title = btn.getAttribute('data-title') || 'Faylni ko‘rish';

            modalTitle.textContent = title;
            modalBody.innerHTML = '';

            if (ext === 'pdf') {
                const iframe = document.createElement('iframe');
                iframe.className = 'modal-iframe';
                iframe.src = url;
                iframe.title = title;
                modalBody.appendChild(iframe);
            } else {
                const msg = document.createElement('p');
                msg.textContent = 'Bu formatdagi (' + ext.toUpperCase() + ') faylni brauzer ichida bevosita ko‘rsatib bo‘lmaydi. Uni yuklab olib ochishingiz mumkin:';
                const link = document.createElement('a');
                link.href = url;
                link.className = 'btn btn-view';
                link.setAttribute('download', '');
                link.textContent = 'Faylni yuklab olish';
                modalBody.appendChild(msg);
                modalBody.appendChild(link);
            }

            modal.classList.add('is-open');
        });
    });

    modalCloseBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });
})();
</script>
</body>
</html>
