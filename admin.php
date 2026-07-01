<?php

require_once 'api/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.html');
    exit;
}


$action = $_GET['action'] ?? '';
$table = $_GET['table'] ?? 'clients';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$tables = [
    'clients' => ['` clients_id`', 'first_name', 'last_name', 'email', 'phone', 'role', 'is_active'],
    'instructors' => ['instructors_id', 'first_name', 'last_name', 'email', 'phone', 'bio', 'experience_years', 'photo_url', 'rating'],
    'directions' => ['directions_id', 'name', 'description', 'image_url'],
    'specializations' => ['specializations_id', 'name', 'description'],
    'instructor_specializations' => ['instructor_specializations_id', 'instructor_id', 'specialization_id'],
    'equipment' => ['equipment_id', 'name', 'category', 'total_quantity', 'available_quantity', 'image_url'],
    'subscriptions' => ['subscriptions_id', 'name', 'price', 'visits_count', 'validity_days', 'description'],
    'client_subscriptions' => ['client_subscriptions_id', 'client_id', 'subscription_id', 'purchase_date', 'end_date', 'visits_used', 'visits_left', 'is_active'],
    'classes' => ['classes_id', 'direction_id', 'instructor_id', 'name', 'description', 'date', 'start_time', 'end_time', 'max_capacity', 'duration_minutes'],
    'class_equipment' => ['class_equipment_id', 'class_id', 'equipment_id', 'required_quantity'],
    'bookings' => ['bookings_id', 'client_id', 'class_id', 'booking_date', 'status'],
    'reviews' => ['reviews_id', 'client_id', 'instructor_id', 'rating', 'comment', 'created_date', 'is_moderated', 'classes_id'],
    'messages' => ['messages_id', 'client_id', 'name', 'email', 'phone', 'subject', 'message', 'created_date', 'is_read']
];

$views = ['classes_by_direction', 'active_clients', 'instructors_by_specialization', 'subscriptions_with_prices', 'available_equipment'];

if ($action === 'add' && isset($tables[$table])) {
    $cols = $tables[$table];
    unset($cols[0]); // убираем ID
    $placeholders = implode(',', array_fill(0, count($cols), '?'));
    $colNames = implode(',', $cols);
    $sql = "INSERT INTO $table ($colNames) VALUES ($placeholders)";
    $stmt = $pdo->prepare($sql);
    $values = [];
    foreach ($cols as $col) {
        $values[] = $_POST[$col] ?? null;
    }
    if ($stmt->execute($values)) {
        header('Location: admin.php?table=' . $table . '&msg=added');
        exit;
    }
}

if ($action === 'edit' && isset($tables[$table]) && $id) {
    $cols = $tables[$table];
    unset($cols[0]);
    $set = implode('=?, ', $cols) . '=?';
    $sql = "UPDATE $table SET $set WHERE " . $tables[$table][0] . " = ?";
    $stmt = $pdo->prepare($sql);
    $values = [];
    foreach ($cols as $col) {
        $values[] = $_POST[$col] ?? null;
    }
    $values[] = $id;
    if ($stmt->execute($values)) {
        header('Location: admin.php?table=' . $table . '&msg=updated');
        exit;
    }
}


if ($action === 'delete' && isset($tables[$table]) && $id) {
    $pk = trim($tables[$table][0], '` '); // убираем кавычки и пробелы
    $sql = "DELETE FROM $table WHERE $pk = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$id])) {
        header('Location: admin.php?table=' . $table . '&msg=deleted');
        exit;
    }
}

$isView = in_array($table, $views);
$currentTable = $table;

if ($isView) {
    $stmt = $pdo->query("SELECT * FROM $table");
    $rows = $stmt->fetchAll();
    $columns = !empty($rows) ? array_keys($rows[0]) : [];
} else {
    $stmt = $pdo->query("SELECT * FROM $table");
    $rows = $stmt->fetchAll();
    $columns = isset($tables[$table]) ? $tables[$table] : [];
}

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Административная панель</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #FAF8F5;
            color: #1E1E1E;
            padding: 20px;
        }
        .container { max-width: 1400px; margin: 0 auto; }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .header .logo {
            font-size: 24px;
            font-weight: 700;
            color: #2C3E2F;
            text-decoration: none;
        }
        .header .nav a {
            font-size: 16px;
            color: #333;
            text-decoration: none;
            margin-left: 16px;
            transition: color 0.2s;
        }
        .header .nav a:hover { color: #AD7F5B; }
        .header .nav a.logout { color: #B33A3A; }
        .msg {
            background: #DFF0D8;
            color: #3A7D44;
            padding: 10px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        .sidebar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #eee;
        }
        .sidebar .btn-tbl {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            padding: 6px 16px;
            border: 1px solid #ddd;
            border-radius: 30px;
            background: #fff;
            cursor: pointer;
            text-decoration: none;
            color: #333;
            transition: all 0.2s;
        }
        .sidebar .btn-tbl:hover { border-color: #AD7F5B; color: #AD7F5B; }
        .sidebar .btn-tbl.active { background: #AD7F5B; color: #fff; border-color: #AD7F5B; }
        .sidebar .view-label { font-weight: 600; color: #2C3E2F; margin-right: 8px; }

        .table-wrapper {
            overflow-x: auto;
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            border: 1px solid rgba(0,0,0,0.04);
            margin-bottom: 24px;
        }
        .table-wrapper h2 { font-size: 24px; font-weight: 600; color: #2C3E2F; margin-bottom: 12px; }
        .table-wrapper table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .table-wrapper th {
            background: #F5F0EB;
            text-align: left;
            padding: 10px 12px;
            font-weight: 600;
            color: #2C3E2F;
            border-bottom: 2px solid #ddd;
        }
        .table-wrapper td { padding: 8px 12px; border-bottom: 1px solid #eee; }
        .table-wrapper tr:hover td { background: #FAF8F5; }
        .table-wrapper .actions a {
            font-size: 14px;
            text-decoration: none;
            padding: 2px 10px;
            border-radius: 20px;
            background: #eee;
            color: #333;
            margin-right: 4px;
            transition: background 0.2s;
        }
        .table-wrapper .actions a:hover { background: #ddd; }
        .table-wrapper .actions a.delete { background: #F5D6D6; color: #B33A3A; }
        .table-wrapper .actions a.delete:hover { background: #E8B8B8; }

        .add-form {
            background: #F5F0EB;
            padding: 16px 20px;
            border-radius: 12px;
            margin-top: 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 10px;
        }
        .add-form label { font-weight: 500; font-size: 13px; color: #333; }
        .add-form input, .add-form select, .add-form textarea {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
        }
        .add-form button {
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            font-weight: 600;
            padding: 6px 20px;
            background: #AD7F5B;
            color: #fff;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .add-form button:hover { background: #8C6545; }

        .edit-form {
            background: #E8F0E5;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 10px;
        }
        .edit-form input, .edit-form select, .edit-form textarea {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
        }
        .edit-form button {
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            font-weight: 600;
            padding: 6px 20px;
            background: #2C3E2F;
            color: #fff;
            border: none;
            border-radius: 30px;
            cursor: pointer;
        }
        .view-only { color: #AD7F5B; font-style: italic; }

        @media (max-width: 600px) {
            .header { flex-direction: column; align-items: stretch; }
            .header .nav a { margin-left: 0; margin-right: 12px; }
            .add-form, .edit-form { flex-direction: column; align-items: stretch; }
            .sidebar { justify-content: center; }
        }
    </style>
</head>
<body>
<div class="container">


    <header class="header">
        <a href="index.html" class="logo">YogaPilates.Studio</a>
        <div class="nav">
            <a href="admin.php">Админ-панель</a>
            <a href="profile.html">Личный кабинет</a>
            <a href="api/logout.php" class="logout">Выйти</a>
        </div>
    </header>

  
    <?php if ($msg === 'added'): ?>
        <div class="msg">✅ Запись добавлена.</div>
    <?php elseif ($msg === 'updated'): ?>
        <div class="msg">✅ Запись обновлена.</div>
    <?php elseif ($msg === 'deleted'): ?>
        <div class="msg">🗑️ Запись удалена.</div>
    <?php endif; ?>


    <div class="sidebar">
        <span style="font-weight:600; margin-right:8px; color:#2C3E2F;">📋 Таблицы:</span>
        <?php foreach ($tables as $tbl => $cols): ?>
            <a href="admin.php?table=<?= $tbl ?>" class="btn-tbl <?= $currentTable === $tbl ? 'active' : '' ?>"><?= $tbl ?></a>
        <?php endforeach; ?>
        <span style="font-weight:600; margin-left:16px; margin-right:8px; color:#2C3E2F;">👁️ VIEW:</span>
        <?php foreach ($views as $view): ?>
            <a href="admin.php?table=<?= $view ?>" class="btn-tbl <?= $currentTable === $view ? 'active' : '' ?>"><?= $view ?></a>
        <?php endforeach; ?>
    </div>

    <!-- СОДЕРЖИМОЕ ТАБЛИЦЫ -->
    <div class="table-wrapper">
        <h2><?= htmlspecialchars($currentTable) ?><?php if ($isView): ?><span class="view-only"> (только просмотр)</span><?php endif; ?></h2>

        <?php if ($isView): ?>
            <?php if (!empty($rows)): ?>
                <table>
                    <thead><tr><?php foreach ($columns as $col): ?><th><?= htmlspecialchars($col) ?></th><?php endforeach; ?></tr></thead>
                    <tbody><?php foreach ($rows as $row): ?><tr><?php foreach ($row as $val): ?><td><?= htmlspecialchars($val ?? '-') ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
                </table>
            <?php else: ?><p>Нет данных</p><?php endif; ?>
        <?php else: ?>
            <?php if (!empty($rows)): ?>
                <table>
                    <thead><tr><?php foreach ($columns as $col): ?><th><?= htmlspecialchars($col) ?></th><?php endforeach; ?><th>Действия</th></tr></thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <?php foreach ($columns as $col): ?><td><?= htmlspecialchars($row[$col] ?? '-') ?></td><?php endforeach; ?>
                                <td class="actions">
                                    <a href="admin.php?table=<?= $currentTable ?>&edit=<?= $row[trim($columns[0], '` ')] ?? $row['id'] ?? 0 ?>">✏️</a>
                                    <a href="admin.php?table=<?= $currentTable ?>&action=delete&id=<?= $row[trim($columns[0], '` ')] ?? $row['id'] ?? 0 ?>" class="delete" onclick="return confirm('Удалить запись?')">🗑️</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?><p>Таблица пуста</p><?php endif; ?>

        
            <?php if (isset($_GET['edit']) && is_numeric($_GET['edit'])): ?>
                <?php
                $editId = (int)$_GET['edit'];
                $pk = trim($columns[0], '` ');
                $stmt = $pdo->prepare("SELECT * FROM $currentTable WHERE $pk = ?");
                $stmt->execute([$editId]);
                $editRow = $stmt->fetch();
                ?>
                <?php if ($editRow): ?>
                    <form class="edit-form" method="POST" action="admin.php?table=<?= $currentTable ?>&action=edit&id=<?= $editId ?>">
                        <?php foreach ($columns as $col): ?>
                            <?php if ($col === $columns[0]) continue; ?>
                            <div>
                                <label><?= htmlspecialchars($col) ?></label>
                                <?php if (strpos($col, 'text') !== false || $col === 'description' || $col === 'bio' || $col === 'comment' || $col === 'message'): ?>
                                    <textarea name="<?= $col ?>" rows="2"><?= htmlspecialchars($editRow[$col] ?? '') ?></textarea>
                                <?php else: ?>
                                    <input type="text" name="<?= $col ?>" value="<?= htmlspecialchars($editRow[$col] ?? '') ?>">
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <button type="submit">Обновить</button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <form class="add-form" method="POST" action="admin.php?table=<?= $currentTable ?>&action=add">
                    <?php foreach ($columns as $col): ?>
                        <?php if ($col === $columns[0]) continue; ?>
                        <div>
                            <label><?= htmlspecialchars($col) ?></label>
                            <?php if (strpos($col, 'text') !== false || $col === 'description' || $col === 'bio' || $col === 'comment' || $col === 'message'): ?>
                                <textarea name="<?= $col ?>" rows="2"></textarea>
                            <?php else: ?>
                                <input type="text" name="<?= $col ?>" placeholder="<?= htmlspecialchars($col) ?>">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <button type="submit">➕ Добавить</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>