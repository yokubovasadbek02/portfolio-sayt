<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ro‘yxatdan o‘tish</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #fff; padding: 28px; border-radius: 8px; width: 100%; max-width: 400px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; margin-bottom: 20px; font-size: 22px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 11px; background: #15803d; color: #fff; border: none; border-radius: 5px; font-size: 15px; cursor: pointer; }
        button:hover { background: #166534; }
        .link { margin-top: 14px; text-align: center; font-size: 14px; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px 12px; border-radius: 5px; margin-bottom: 16px; font-size: 14px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Ro‘yxatdan o‘tish</h2>
    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <form action="/register" method="POST">
        <label for="full_name">To‘liq ism</label>
        <input type="text" id="full_name" name="full_name" required value="<?= htmlspecialchars($old['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Ism Familiya">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="name@example.com">

        <label for="phone">Telefon (ixtiyoriy)</label>
        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="+998 90 123 45 67">

        <label for="password">Parol</label>
        <input type="password" id="password" name="password" required minlength="6" placeholder="Kamida 6 belgi">

        <button type="submit">Ro‘yxatdan o‘tish</button>
    </form>
    <div class="link">
        Akkauntingiz bormi? <a href="/login">Kirish</a>
    </div>
</div>
</body>
</html>