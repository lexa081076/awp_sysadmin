<?php
require_once 'config.php';
require_once 'auth_check.php';

// Забираем все заявки из БД
$stmt = $pdo->query("SELECT * FROM requests ORDER BY created_date DESC");
$requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заявки - АРМ</title>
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
            <div class="table-container">
                <h2>Заявки на ремонт и обслуживание</h2>
                <a href="ticket_add.php" class="btn-add">+ Новая заявка</a>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Сотрудник</th>
                            <th>Оборудование</th>
                            <th>Описание проблемы</th>
                            <th>Дата создания</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($requests as $r): ?>
                        <tr>
                            <td>#<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
                            <td><?= htmlspecialchars($r['employee']) ?></td>
                            <td><?= htmlspecialchars($r['equipment_name']) ?></td>
                            <td><?= htmlspecialchars($r['problem']) ?></td>
                            <td><?= date('d.m.Y', strtotime($r['created_date'])) ?></td>
                            <td>
                                <?php
                                // Преобразуем статус из БД в класс CSS
                                $status_class = match($r['status']) {
                                    'new' => 'ticket-new',
                                    'in_progress' => 'ticket-progress',
                                    'done' => 'ticket-done',
                                    default => ''
                                };
                                $status_text = match($r['status']) {
                                    'new' => 'Новая',
                                    'in_progress' => 'В работе',
                                    'done' => 'Выполнена',
                                    default => $r['status']
                                };
                                ?>
                                <span class="status <?= $status_class ?>"><?= $status_text ?></span>
                            </td>
                            <td>
                                <a href="ticket_edit.php?id=<?= $r['id'] ?>" style="color: #3498db;">Изменить</a>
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