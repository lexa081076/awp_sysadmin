<?php
require_once 'config.php';
require_once 'auth_check.php';

// Забираем всё оборудование из БД
$stmt = $pdo->query("SELECT * FROM equipment ORDER BY id");
$equipment = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оборудование - АРМ</title>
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
            <a href="equipment.php" class="active">💻 Оборудование</a>
            <a href="software.html">📦 Программное обеспечение</a>
            <a href="tickets.php">🎫 Заявки</a>
            <a href="employees.html">👥 Сотрудники</a>
            <a href="consumables.html">📦 Расходные материалы</a>
            <a href="reports.html">📈 Отчёты</a>
        </nav>
        
        <main class="main-content">
            <div class="table-container">
                <h2>Учёт оборудования</h2>
                <a href="equipment_add.php" class="btn-add">+ Добавить оборудование</a>
                
                <table>
                    <thead>
                        <tr>
                            <th>Инв. номер</th>
                            <th>Наименование</th>
                            <th>Тип</th>
                            <th>Сотрудник</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($equipment as $e): ?>
                        <tr>
                            <td><?= htmlspecialchars($e['inv_number']) ?></td>
                            <td><?= htmlspecialchars($e['name']) ?></td>
                            <td><?= htmlspecialchars($e['type']) ?></td>
                            <td><?= htmlspecialchars($e['employee'] ?? '—') ?></td>
                            <td>
                                <?php
                                $status_class = match($e['status']) {
                                    'active' => 'active',
                                    'maintenance' => 'maintenance',
                                    'repair' => 'repair',
                                    default => ''
                                };
                                $status_text = match($e['status']) {
                                    'active' => 'В работе',
                                    'maintenance' => 'Обслуживание',
                                    'repair' => 'Ремонт',
                                    default => $e['status']
                                };
                                ?>
                                <span class="status <?= $status_class ?>"><?= $status_text ?></span>
                            </td>
                            <td>
                                <a href="equipment_edit.php?id=<?= $e['id'] ?>" style="color: #3498db;">✏️</a> |
                                <a href="equipment_delete.php?id=<?= $e['id'] ?>" style="color: #e74c3c;" onclick="return confirm('Удалить?')">🗑️</a>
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