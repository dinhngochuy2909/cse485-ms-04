<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$errors = [];
$old = ['name' => '', 'description' => ''];

// ---- Xu ly POST Create (PRG: Post/Redirect/Get) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));

    $old = ['name' => $name, 'description' => $description];

    $len = mb_strlen($name);
    if ($len < 2 || $len > 100) {
        $errors[] = 'Ten danh muc phai tu 2 den 100 ky tu.';
    }

    if (empty($errors)) {
        try {
            $stmt = db()->prepare(
                'INSERT INTO categories (name, description) VALUES (?, ?)'
            );
            $stmt->execute([$name, $description !== '' ? $description : null]);

            // Thanh cong -> redirect ve list (PRG), tranh resubmit khi F5
            header('Location: list.php?created=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                // Loi trung UNIQUE (name)
                $errors[] = "Ten danh muc \"{$name}\" da ton tai. Vui long chon ten khac.";
            } else {
                $errors[] = 'Co loi xay ra khi luu du lieu. Vui long thu lai.';
            }
        }
    }
}

$rows = db()->query(
    'SELECT id, name, description, created_at FROM categories ORDER BY id'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>MiniShop — Danh muc (Phieu 04 - PDO CRUD)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; max-width: 900px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 24px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background: #f2f2f2; }
        .actions a { margin-right: 10px; }
        .actions form { display: inline; }
        .msg-ok { color: #157347; background: #d1f7dd; padding: 8px 12px; border-radius: 4px; }
        .msg-err { color: #b02a37; background: #fddede; padding: 8px 12px; border-radius: 4px; }
        .form-box { border: 1px solid #ddd; padding: 16px; border-radius: 6px; max-width: 500px; }
        .form-box label { display: block; margin-top: 10px; font-weight: bold; }
        .form-box input, .form-box textarea { width: 100%; padding: 6px; box-sizing: border-box; }
        .form-box button { margin-top: 14px; padding: 8px 16px; }
    </style>
</head>
<body>
    <h1>MiniShop — Danh muc (Categories)</h1>

    <?php if (isset($_GET['created'])): ?>
        <p class="msg-ok">Da them danh muc moi thanh cong.</p>
    <?php endif; ?>
    <?php if (isset($_GET['updated'])): ?>
        <p class="msg-ok">Da cap nhat danh muc thanh cong.</p>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
        <p class="msg-ok">Da xoa danh muc.</p>
    <?php endif; ?>
    <?php foreach ($errors as $err): ?>
        <p class="msg-err"><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endforeach; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Ten</th>
                <th>Mo ta</th>
                <th>Tao luc</th>
                <th>Thao tac</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?php echo (int) $r['id']; ?></td>
                <td><?php echo htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($r['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($r['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="actions">
                    <a href="edit.php?id=<?php echo (int) $r['id']; ?>">Sua</a>
                    <form method="post" action="delete.php" onsubmit="return confirm('Xoa danh muc nay?');">
                        <input type="hidden" name="id" value="<?php echo (int) $r['id']; ?>">
                        <button type="submit">Xoa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Them danh muc moi</h2>
    <div class="form-box">
        <form method="post" action="list.php">
            <input type="hidden" name="action" value="create">
            <label for="name">Ten danh muc</label>
            <input type="text" id="name" name="name" required
                   value="<?php echo htmlspecialchars($old['name'], ENT_QUOTES, 'UTF-8'); ?>">

            <label for="description">Mo ta</label>
            <textarea id="description" name="description" rows="2"><?php
                echo htmlspecialchars($old['description'], ENT_QUOTES, 'UTF-8');
            ?></textarea>

            <button type="submit">Them</button>
        </form>
    </div>
</body>
</html>