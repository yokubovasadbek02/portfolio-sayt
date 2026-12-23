<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yuborilgan arizalar</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 24px; color: #111827; }
        .container { max-width: 1080px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
        .top-actions { display: flex; gap: 10px; align-items: center; }
        h2 { margin: 0; font-size: 22px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; text-align: left; vertical-align: middle; }
        th { background: #f9fafb; font-weight: bold; }
        a { color: #1d4ed8; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .alert { padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .actions { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 6px 10px; border-radius: 5px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; text-decoration: none; font-family: inherit; }
        .btn-add { background: #1d4ed8; color: #fff; padding: 8px 14px; }
        .btn-add:hover { background: #1e40af; text-decoration: none; }
        .btn-view { background: #eff6ff; color: #1d4ed8; }
        .btn-view:hover { background: #dbeafe; }
        .btn-edit { background: #f3f4f6; color: #111827; }
        .btn-edit:hover { background: #e5e7eb; text-decoration: none; }
        .btn-delete { background: #fee2e2; color: #991b1b; }
        .btn-delete:hover { background: #fecaca; }
        .inline-form { display: inline; margin: 0; }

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
<div class="container">
    <div class="top">
        <h2>Yuborilgan portfolio va rezyumelar</h2>
        <div class="top-actions">
            <a href="/submit" class="btn btn-add">+ Yangi ariza qo‘shish</a>
            <a href="/">Bosh sahifa</a>
        </div>
    </div>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if (empty($submissions)): ?>
        <p>Hozircha arizalar yo‘q.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foydalanuvchi</th>
                        <th>Portfolio</th>
                        <th>Rezyume</th>
                        <th>Izoh</th>
                        <th>Sana</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($submissions as $item): ?>
                        <?php $ext = strtolower(pathinfo((string) $item['resume_path'], PATHINFO_EXTENSION)); ?>
                        <tr>
                            <td><?= (int) $item['id'] ?></td>
                            <td><?= htmlspecialchars($item['full_name'], ENT_QUOTES, 'UTF-8') ?><br><small><?= htmlspecialchars($item['email'], ENT_QUOTES, 'UTF-8') ?></small></td>
                            <td><a href="<?= htmlspecialchars($item['portfolio_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Ko‘rish</a></td>
                            <td>
                                <div class="actions">
                                    <button type="button"
                                            class="btn btn-view js-open-preview"
                                            data-url="<?= htmlspecialchars($item['resume_path'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-ext="<?= htmlspecialchars($ext, ENT_QUOTES, 'UTF-8') ?>"
                                            data-title="Ariza #<?= (int) $item['id'] ?> — <?= htmlspecialchars($item['full_name'], ENT_QUOTES, 'UTF-8') ?>">Ko‘rish</button>
                                    <a href="<?= htmlspecialchars($item['resume_path'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-edit" download>Yuklab olish</a>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($item['note'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($item['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <div class="actions">
                                    <a href="/submissions/edit?id=<?= (int) $item['id'] ?>" class="btn btn-edit">Tahrirlash</a>
                                    <form action="/submissions/delete" method="POST" class="inline-form" onsubmit="return confirm('Bu arizani o‘chirishni tasdiqlaysizmi?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Core\Auth::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                        <input type="hidden" name="redirect_to" value="/submissions">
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
