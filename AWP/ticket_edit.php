<?php
require_once 'config.php';
require_once 'auth_check.php';

$id = $_GET['id'] ?? 0;
$error = '';

// Получаем заявку
$stmt = $pdo->prepare("SELECT * FROM requests WHERE id = ?");
$stmt->execute([$id]);
$request = $stmt->fetch();

if (!$request) {
    die('Заявка не найдена');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE requests SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    
    header('Location: tickets.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование заявки - АРМ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>🖥️ АРМ Системного администратора</h1>
        <div class="user-info">
            <span>👤 <?= htmlspecialchars($_SESSION['full_name'] ?? 'Администратор') ?></span>
            <a href="logout.php" class="logout-btn">Выйти</a>
        </div>
    </div>
    
    <div class="container">
        <nav class="sidebar">
            <a href="dashboard.php">📊 Главная</a>
            <a href="equipment.php">💻 Оборудование</a>
            <a href="software.html">📦 Программное обеспечение</a>
            <a href="tickets.php" class="active">🎫 Заявки</a>
            <a href="employees.html">👥 Сотрудники</a>
            <a href="consumables.html">📦 Расходные материалы</a>
            <a href="reports.html">📈 Отчёты</a>
        </nav>
        
        <main class="main-content">
            <div class="table-container" style="max-width: 600px;">
                <h2>✏️ Изменение статуса заявки #<?= str_pad($request['id'], 3, '0', STR_PAD_LEFT) ?></h2>
                
                <form method="post">
                    <div class="form-group">
                        <label>Сотрудник</label>
                        <input type="text" value="<?= htmlspecialchars($request['employee']) ?>" disabled style="width:100%; padding:8px;">
                    </div>
                    <div class="form-group">
                        <label>Оборудование</label>
                        <input type="text" value="<?= htmlspecialchars($request['equipment_name']) ?>" disabled style="width:100%; padding:8px;">
                    </div>
                    <div class="form-group">
                        <label>Проблема</label>
                        <textarea disabled rows="3" style="width:100%; padding:8px;"><?= htmlspecialchars($request['problem']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Статус</label>
                        <select name="status" class="form-control" required style="width:100%; padding:8px;">
                            <option value="new" <?= $request['status'] == 'new' ? 'selected' : '' ?>>Новая</option>
                            <option value="in_progress" <?= $request['status'] == 'in_progress' ? 'selected' : '' ?>>В работе</option>
                            <option value="done" <?= $request['status'] == 'done' ? 'selected' : '' ?>>Выполнена</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn">💾 Сохранить</button>
                        <a href="tickets.php" class="btn" style="background:#95a5a6;">🔙 Назад</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>