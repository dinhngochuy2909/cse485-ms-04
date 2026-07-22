<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    http_response_code(404);
    echo 'Thieu id danh muc.';
    exit;
}

$stmt = db()->prepare('SELECT id, name, description FROM categories WHERE id = ?');
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    http_response_code(404);
    echo 'Khong tim thay danh muc voi id nay.';
    exit;
}

$errors = [];
$old = ['name' => $category['name'], 'description' => $category['description'] ?? ''];

// ---- Xu ly POST Update ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
                'UPDATE categories SET name = ?, description = ? WHERE id = ?'
            );
            $stmt->execute([$name, $description !== '' ? $description : null, $id]);

            header('Location: list.php?updated=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = "Ten danh muc \"{$name}\" da ton tai. Vui long chon ten khac.";
            } else {
                $errors[] = 'Co loi xay ra khi cap nhat. Vui long thu lai.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sua danh muc — MiniShop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; max-width: 500px; }
        .msg-err { color: #b02a37; background: #fddede; padding: 8px 12px; border-radius: 4px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea { width: 100%; padding: 6px; box-sizing: border-box; }
        button { margin-top: 14px; padding: 8px 16px; }
        .back { display: inline-block; margin-top: 16px; }
    </style>
</head>
<body>
    <h1>Sua danh muc #<?php echo (int) $category['id']; ?></h1>

    <?php foreach ($errors as $err): ?>
        <p class="msg-err"><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endforeach; ?>

    <form method="post" action="edit.php?id=<?php echo (int) $category['id']; ?>">
        <input type="hidden" name="id" value="<?php echo (int) $category['id']; ?>">

        <label for="name">Ten danh muc</label>
        <input type="text" id="name" name="name" required
               value="<?php echo htmlspecialchars($old['name'], ENT_QUOTES, 'UTF-8'); ?>">

        <label for="description">Mo ta</label>
        <textarea id="description" name="description" rows="2"><?php
            echo htmlspecialchars($old['description'], ENT_QUOTES, 'UTF-8');
        ?></textarea>

        <button type="submit">Luu thay doi</button>
    </form>

    <a class="back" href="list.php">&larr; Quay lai danh sach</a>
</body>
</html>