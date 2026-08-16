<?php
require_once 'config.php';
require_once 'auth_check.php';

// Счётчики
$equipment_count = $pdo->query("SELECT COUNT(*) FROM equipment")->fetchColumn();
$tickets_count = $pdo->query("SELECT COUNT(*) FROM requests WHERE status != 'done'")->fetchColumn();
$software_count = 32; // временно статика
$consumables_count = 18; // временно статика

// Последние 5 заявок
$stmt = $pdo->query("SELECT * FROM requests ORDER BY created_date DESC LIMIT 5");
$recent_tickets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>АРМ Системного администратора</title>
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
            <a href="dashboard.php" class="active">📊 Главная</a>
            <a href="equipment.php">💻 Оборудование</a>
            <a href="software.html">📦 Программное обеспечение</a>
            <a href="tickets.php">🎫 Заявки</a>
            <a href="employees.html">👥 Сотрудники</a>
            <a href="consumables.html">📦 Расходные материалы</a>
            <a href="reports.html">📈 Отчёты</a>
        </nav>
        
        <main class="main-content">
            <h2 style="margin-bottom: 20px;">Панель управления</h2>
            
            <div class="cards">
                <div class="card equipment">
                    <h3>Оборудование</h3>
                    <div class="number"><?= $equipment_count ?></div>
                </div>
                <div class="card tickets">
                    <h3>Активные заявки</h3>
                    <div class="number"><?= $tickets_count ?></div>
                </div>
                <div class="card software">
                    <h3>Лицензии ПО</h3>
                    <div class="number"><?= $software_count ?></div>
                </div>
                <div class="card consumables">
                    <h3>Расходные материалы</h3>
                    <div class="number"><?= $consumables_count ?></div>
                </div>
            </div>
            
            <div class="table-container">
                <h2>Последние заявки</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Сотрудник</th>
                            <th>Проблема</th>
                            <th>Дата</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_tickets as $t): ?>
                        <tr>
                            <td>#<?= str_pad($t['id'], 3, '0', STR_PAD_LEFT) ?></td>
                            <td><?= htmlspecialchars($t['employee']) ?></td>
                            <td><?= htmlspecialchars($t['problem']) ?></td>
                            <td><?= date('d.m.Y', strtotime($t['created_date'])) ?></td>
                            <td>
                                <?php
                                $class = match($t['status']) {
                                    'new' => 'ticket-new',
                                    'in_progress' => 'ticket-progress',
                                    'done' => 'ticket-done',
                                    default => ''
                                };
                                $text = match($t['status']) {
                                    'new' => 'Новая',
                                    'in_progress' => 'В работе',
                                    'done' => 'Выполнена',
                                    default => $t['status']
                                };
                                ?>
                                <span class="status <?= $class ?>"><?= $text ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>