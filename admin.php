<?php
session_start();
require_once 'db.php';

// Защита: Пускаем только Админов (id_role = 3)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 3) {
    die("<h2 style='color:red; text-align:center; font-family:sans-serif; margin-top:50px;'>Доступ запрещен. У вас нет прав администратора.</h2>");
}

// Универсальные настройки таблиц и их первичных ключей
$tables = ['Roles' => 'id_role', 'Disciplines' => 'id_disciplines', 'Users' => 'id_user', 'Coaches' => 'id_coach', 'Trainings' => 'id_training'];
$views = ['View_Active_Coaches', 'View_Coaches_By_Game', 'View_Students_Active_Trainings', 'View_High_Rank_Coaches', 'View_Popular_Games'];

// ИСПРАВЛЕНИЕ: Теперь скрипт жестко помнит таблицу даже при POST-запросах
if (isset($_GET['table'])) {
    $current_table = $_GET['table'];
} elseif (isset($_POST['table'])) {
    $current_table = $_POST['table'];
} else {
    $current_table = 'Users';
}

$is_view = in_array($current_table, $views);
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : null;

// 1. Обработка УДАЛЕНИЯ (Delete)
if (isset($_GET['delete']) && isset($_GET['id']) && !$is_view) {
    $pk = $tables[$current_table];
    $id = (int)$_GET['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM `$current_table` WHERE `$pk` = ?");
        $stmt->execute([$id]);
        header("Location: admin.php?table=$current_table&msg=deleted");
        exit;
    } catch (PDOException $e) {
        $error_msg = "Ошибка удаления: Запись связана с другими таблицами (Foreign Key constraint).";
    }
}

// 2. Обработка ДОБАВЛЕНИЯ (Create)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add' && !$is_view) {
    $fields = [];
    $values = [];
    $placeholders = [];
    
    foreach ($_POST as $key => $val) {
        if ($key !== 'action' && $key !== 'table') {
            $fields[] = "`$key`"; // Оборачиваем в кавычки для защиты
            $values[] = ($key === 'password_hash') ? password_hash($val, PASSWORD_DEFAULT) : $val;
            $placeholders[] = '?';
        }
    }
    
    $sql = "INSERT INTO `$current_table` (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);
        header("Location: admin.php?table=$current_table&msg=added");
        exit;
    } catch (PDOException $e) {
        $error_msg = "Ошибка добавления: " . $e->getMessage();
    }
}

// 3. Обработка ИЗМЕНЕНИЯ (Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit' && !$is_view) {
    $pk = $tables[$current_table];
    $id = (int)$_POST[$pk]; 
    $set_parts = [];
    $values = [];
    
    foreach ($_POST as $key => $val) {
        if ($key !== 'action' && $key !== 'table' && $key !== $pk) {
            $set_parts[] = "`$key` = ?";
            if ($key === 'password_hash' && strpos($val, '$2y$') !== 0) {
                $values[] = password_hash($val, PASSWORD_DEFAULT);
            } else {
                $values[] = $val;
            }
        }
    }
    $values[] = $id; 
    
    $sql = "UPDATE `$current_table` SET " . implode(', ', $set_parts) . " WHERE `$pk` = ?";
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);
        header("Location: admin.php?table=$current_table&msg=updated");
        exit;
    } catch (PDOException $e) {
        $error_msg = "Ошибка обновления: " . $e->getMessage();
    }
}

// Получаем данные для текущей таблицы
$stmt = $pdo->query("SELECT * FROM `$current_table` LIMIT 50");
$rows = $stmt->fetchAll();
$columns = !empty($rows) ? array_keys($rows[0]) : [];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель Администратора - CyberCore</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Oswald:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <style>
        .admin-layout { display: flex; min-height: 100vh; background: var(--bg-main); }
        .admin-sidebar { width: 280px; background: var(--bg-card); border-right: 1px solid var(--border-color); padding: 30px 0; }
        .admin-content { flex-grow: 1; padding: 40px; overflow-y: auto; }
        .admin-nav-group { margin-bottom: 30px; }
        .admin-nav-group h4 { padding: 0 20px; color: var(--text-secondary); font-size: 12px; margin-bottom: 10px; }
        .admin-nav-link { display: block; padding: 12px 20px; color: var(--text-main); text-decoration: none; font-size: 15px; border-left: 3px solid transparent; }
        .admin-nav-link:hover { background: rgba(255,255,255,0.05); }
        .admin-nav-link.active { background: rgba(255,42,42,0.1); border-left-color: var(--primary); color: var(--primary); }
        
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 20px; background: var(--bg-card); border-radius: 8px; overflow: hidden; }
        .admin-table th { background: #111; color: var(--text-secondary); padding: 15px; text-align: left; font-size: 13px; text-transform: uppercase; border-bottom: 1px solid var(--border-color); }
        .admin-table td { padding: 15px; border-bottom: 1px solid var(--border-color); font-size: 14px; }
        
        .admin-btn { padding: 6px 12px; background: var(--primary); color: #fff; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .admin-btn.delete { background: #ff2a2a; opacity: 0.8; }
        .admin-btn.delete:hover { opacity: 1; }
        .admin-btn.edit { background: #007bff; opacity: 0.8; margin-right: 5px; }
        .admin-btn.edit:hover { opacity: 1; }
        
        .add-form { background: var(--bg-card); padding: 25px; border-radius: 8px; margin-top: 30px; border: 1px solid var(--border-color); }
        .add-form input { padding: 10px; margin-bottom: 10px; width: 100%; max-width: 400px; display: block; background: var(--input-bg); border: 1px solid var(--border-color); color: #fff; border-radius: 4px; }
    </style>
</head>
<body>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h2 style="padding: 0 20px; margin-bottom: 30px; color: var(--primary);">АДМИН-ПАНЕЛЬ</h2>
        
        <div class="admin-nav-group">
            <h4>БАЗОВЫЕ ТАБЛИЦЫ (CRUD)</h4>
            <?php foreach (array_keys($tables) as $t): ?>
                <a href="admin.php?table=<?= $t ?>" class="admin-nav-link <?= $current_table == $t ? 'active' : '' ?>"><?= $t ?></a>
            <?php endforeach; ?>
        </div>

        <div class="admin-nav-group">
            <h4>ПРЕДСТАВЛЕНИЯ (ЧТЕНИЕ)</h4>
            <?php foreach ($views as $v): ?>
                <a href="admin.php?table=<?= $v ?>" class="admin-nav-link <?= $current_table == $v ? 'active' : '' ?>"><?= $v ?></a>
            <?php endforeach; ?>
        </div>
        
        <a href="index.php?logout=1" class="admin-nav-link" style="color: #ff2a2a; margin-top: 50px;">Выйти из системы</a>
    </aside>

    <main class="admin-content">
        <h2>Управление: <?= $current_table ?></h2>
        
        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == 'deleted'): ?> <p style="color: #00e59b; margin-top: 10px;">Запись успешно удалена.</p> <?php endif; ?>
            <?php if ($_GET['msg'] == 'added'): ?> <p style="color: #00e59b; margin-top: 10px;">Запись успешно добавлена.</p> <?php endif; ?>
            <?php if ($_GET['msg'] == 'updated'): ?> <p style="color: #00e59b; margin-top: 10px;">Запись успешно обновлена.</p> <?php endif; ?>
        <?php endif; ?>
        <?php if (isset($error_msg)): ?> <p style="color: #ff2a2a; margin-top: 10px;"><?= $error_msg ?></p> <?php endif; ?>

        <?php if (empty($rows)): ?>
            <p style="margin-top: 20px; color: var(--text-secondary);">Таблица пуста.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <?php foreach ($columns as $col): ?>
                            <th><?= htmlspecialchars($col) ?></th>
                        <?php endforeach; ?>
                        <?php if (!$is_view): ?><th>Действия</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): 
                        $pk_val = !$is_view ? $row[$tables[$current_table]] : null;
                    ?>
                        <tr>
                            <?php foreach ($row as $cell): ?>
                                <td><?= htmlspecialchars((string)$cell) ?></td>
                            <?php endforeach; ?>
                            
                            <?php if (!$is_view): ?>
                            <td style="white-space: nowrap;">
                                <a href="admin.php?table=<?= $current_table ?>&edit=<?= $pk_val ?>" class="admin-btn edit">Изменить</a>
                                <a href="admin.php?table=<?= $current_table ?>&delete=1&id=<?= $pk_val ?>" class="admin-btn delete" onclick="return confirm('Точно удалить?');">Удалить</a>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if (!$is_view): ?>
            
            <?php 
            if ($edit_id): 
                $pk = $tables[$current_table];
                $stmt = $pdo->prepare("SELECT * FROM `$current_table` WHERE `$pk` = ?");
                $stmt->execute([$edit_id]);
                $edit_data = $stmt->fetch();
                
                if ($edit_data):
            ?>
                <div class="add-form" style="border-color: #007bff; background: rgba(0, 123, 255, 0.05);">
                    <h3 style="color: #007bff;">Изменить запись (ID: <?= $edit_id ?>)</h3><br>
                    <form method="POST" action="admin.php">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="table" value="<?= $current_table ?>">
                        <input type="hidden" name="<?= $pk ?>" value="<?= $edit_id ?>">
                        
                        <?php 
                        $stmt_desc = $pdo->query("DESCRIBE `$current_table`");
                        foreach ($stmt_desc->fetchAll() as $field): 
                            if ($field['Field'] === $pk) continue; 
                        ?>
                            <label style="font-size: 12px; color: var(--text-secondary);"><?= $field['Field'] ?> (<?= $field['Type'] ?>)</label>
                            <input type="text" name="<?= $field['Field'] ?>" value="<?= htmlspecialchars((string)$edit_data[$field['Field']]) ?>" required>
                        <?php endforeach; ?>
                        
                        <div style="margin-top: 15px;">
                            <button type="submit" class="admin-btn" style="padding: 10px 20px; background: #007bff;">Сохранить изменения</button>
                            <a href="admin.php?table=<?= $current_table ?>" class="admin-btn" style="background: #444; margin-left: 10px;">Отмена</a>
                        </div>
                    </form>
                </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="add-form">
                    <h3>Добавить новую запись</h3><br>
                    <form method="POST" action="admin.php">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="table" value="<?= $current_table ?>">
                        
                        <?php 
                        $stmt_desc = $pdo->query("DESCRIBE `$current_table`");
                        foreach ($stmt_desc->fetchAll() as $field): 
                            if ($field['Field'] === $tables[$current_table]) continue; 
                        ?>
                            <label style="font-size: 12px; color: var(--text-secondary);"><?= $field['Field'] ?> (<?= $field['Type'] ?>)</label>
                            <input type="text" name="<?= $field['Field'] ?>" required>
                        <?php endforeach; ?>
                        
                        <button type="submit" class="admin-btn" style="margin-top: 10px; padding: 10px 20px;">Создать запись</button>
                    </form>
                </div>
            <?php endif; ?>

        <?php endif; ?>

    </main>
</div>
</body>
</html>