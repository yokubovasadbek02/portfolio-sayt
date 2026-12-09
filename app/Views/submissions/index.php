<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yuborilgan arizalar</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 24px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h2 { margin: 0; font-size: 22px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        th { background: #f9fafb; font-weight: bold; }
        a { color: #1d4ed8; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <div class="top">
        <h2>Yuborilgan portfolio va rezyumelar</h2>
        <a href="/">Bosh sahifa</a>
    </div>
    <?php if (empty($submissions)): ?>
        <p>Hozircha arizalar yo‘q.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Foydalanuvchi</th>
                    <th>Portfolio</th>
                    <th>Rezyume</th>
                    <th>Izoh</th>
                    <th>Sana</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($submissions as $item): ?>
                    <tr>
                        <td><?= (int) $item['id'] ?></td>
                        <td><?= htmlspecialchars($item['full_name'], ENT_QUOTES, 'UTF-8') ?><br><small><?= htmlspecialchars($item['email'], ENT_QUOTES, 'UTF-8') ?></small></td>
                        <td><a href="<?= htmlspecialchars($item['portfolio_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Ko‘rish</a></td>
                        <td><a href="<?= htmlspecialchars($item['resume_path'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Yuklab olish</a></td>
                        <td><?= htmlspecialchars($item['note'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
