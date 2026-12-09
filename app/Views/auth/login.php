<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirish (Login)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #fff; padding: 28px; border-radius: 8px; width: 100%; max-width: 380px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; margin-bottom: 20px; font-size: 22px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 11px; background: #1d4ed8; color: #fff; border: none; border-radius: 5px; font-size: 15px; cursor: pointer; }
        button:hover { background: #1e40af; }
        .link { margin-top: 14px; text-align: center; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px 12px; border-radius: 5px; margin-bottom: 16px; font-size: 14px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Tizimga kirish</h2>
    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <form action="/login" method="POST">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="name@example.com">

        <label for="password">Parol</label>
        <input type="password" id="password" name="password" required placeholder="Parolni kiriting">

        <button type="submit">Kirish</button>
    </form>
    <div class="link">
        Akkauntingiz yo‘qmi? <a href="/register">Ro‘yxatdan o‘tish</a>
    </div>
</div>
</body>
</html>