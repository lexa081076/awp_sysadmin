<?php
require_once 'config.php';
require_once 'auth_check.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $employee = trim($_POST['employee']);
    $equipment_name = trim($_POST['equipment_name']);
    $problem = trim($_POST['problem']);
    
    if (empty($employee) || empty($equipment_name) || empty($problem)) {
        $error = 'Заполните все поля';
    } else {
        $stmt = $pdo->prepare("INSERT INTO requests (employee, equipment_name, problem, created_date, status) VALUES (?, ?, ?, CURDATE(), 'new')");
        $stmt->execute([$employee, $equipment_name, $problem]);
        header('Location: tickets.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая заявка - АРМ</title>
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
            <a href="tickets.php">🎫 Заявки</a>
            <a href="employees.html">👥 Сотрудники</a>
            <a href="consumables.html">📦 Расходные материалы</a>
            <a href="reports.html">📈 Отчёты</a>
        </nav>
        
        <main class="main-content">
            <div class="table-container" style="max-width: 700px;">
                <h2>➕ Новая заявка</h2>
                
                <?php if ($error): ?>
                    <p style="color: #e74c3c;"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
                
                <form method="post">
                    <div class="form-group">
                        <label>ФИО сотрудника</label>
                        <input type="text" name="employee" class="form-control" required style="width:100%; padding:8px;" placeholder="Например: Иванов А.П.">
                    </div>
                    <div class="form-group">
                        <label>Оборудование</label>
                        <input type="text" name="equipment_name" class="form-control" required style="width:100%; padding:8px;" placeholder="Например: HP LaserJet Pro">
                    </div>
                    <div class="form-group">
                        <label>Описание проблемы</label>
                        <textarea name="problem" rows="5" class="form-control" required style="width:100%; padding:8px;" placeholder="Опишите, что случилось..."></textarea>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn">✅ Создать заявку</button>
                        <a href="tickets.php" class="btn" style="background:#95a5a6;">❌ Отмена</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>