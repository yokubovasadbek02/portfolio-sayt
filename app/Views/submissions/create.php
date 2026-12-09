<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio va rezyume yuborish</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
        .box { background: #fff; padding: 28px; border-radius: 8px; width: 100%; max-width: 480px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; margin-bottom: 20px; font-size: 22px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        button { width: 100%; padding: 11px; background: #1d4ed8; color: #fff; border: none; border-radius: 5px; font-size: 15px; cursor: pointer; }
        button:hover { background: #1e40af; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px 12px; border-radius: 5px; margin-bottom: 16px; font-size: 14px; }
        .success { background: #dcfce7; color: #166534; padding: 10px 12px; border-radius: 5px; margin-bottom: 16px; font-size: 14px; }
        .link { margin-top: 14px; text-align: center; font-size: 14px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Portfolio va rezyume yuborish</h2>
    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <form action="/submit" method="POST" enctype="multipart/form-data">
        <label for="portfolio_url">Portfolio havolasi (URL)</label>
        <input type="url" id="portfolio_url" name="portfolio_url" required value="<?= htmlspecialchars($old['portfolio_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="https://example.com/portfolio">

        <label for="resume">Rezyume fayli (pdf, doc, docx)</label>
        <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" required>

        <label for="note">Izoh (ixtiyoriy)</label>
        <textarea id="note" name="note" rows="3" placeholder="Qo‘shimcha ma’lumot..."><?= htmlspecialchars($old['note'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

        <button type="submit">Yuborish</button>
    </form>
    <div class="link">
        <a href="/">Bosh sahifaga qaytish</a>
    </div>
</div>
</body>
</html>
