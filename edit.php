<?php
/**
 * @var array $events События календаря
 * @var string $selectedDate Выбранная дата
 * @var array $event Данные события для выбранной даты
 * @var string $dateForForm Отформатированная дата
 * @var bool $isEditMode Режим редактирования (true)
 */
$monthNames = ['Январь', 'Февраль', 'Март', 'Апрель',
               'Май', 'Июнь', 'Июль', 'Август',
               'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'];
$isEditMode = $isEditMode ?? true;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Календарь событий - Редактирование</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/calendar.css">
</head>
<body>

<header class="header">
    <h1 class="page-title">Редактирование календаря на 2026 год</h1>
</header>

<div class="content">
    <div class="calendar">
        <?php for ($m = 1; $m <= 12; $m++): ?>
            <?php if (($m - 1) % 6 === 0): ?><div class="calendar-row"><?php endif; ?>
            <div class="month">
                <h2><?php echo $monthNames[$m - 1]; ?></h2>
                <table>
                    <thead>
                        <tr><th>Пн</th><th>Вт</th><th>Ср</th><th>Чт</th><th>Пт</th><th>Сб</th><th>Вс</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $days_in_month = cal_days_in_month(CAL_GREGORIAN, $m, 2026);
                        $first_day = mktime(0, 0, 0, $m, 1, 2026);
                        $day_of_week = date('w', $first_day);
                        if ($day_of_week == 0) $day_of_week = 7;
                        
                        echo '<tr>';
                        for ($i = 1; $i < $day_of_week; $i++) {
                            echo '<td class="empty"></td>';
                        }
                        
                        for ($day = 1; $day <= $days_in_month; $day++) {
                            $current_date = sprintf("2026-%02d-%02d", $m, $day);
                            $tooltip = '';
                            $bg_class = '';
                            
                            if (!empty($events[$current_date])) {
                                $ev = $events[$current_date];
                                if ($ev['is_holiday']) {
                                    $bg_class = 'holiday-day';
                                    $tooltip .= "Выходной день\n";
                                }
                                if (!empty($ev['title'])) {
                                    $tooltip .= "Название: " . $ev['title'] . "\n";
                                }
                                if (!empty($ev['description'])) {
                                    $tooltip .= $ev['description'];
                                }
                            }
                            
                            $tooltip = htmlspecialchars($tooltip ?: 'Нет событий');
                            $is_weekend = ($day_of_week % 7 == 6 || $day_of_week % 7 == 0);
                            ?>
                            <td class="<?php echo $is_weekend ? 'sun ' : ''; ?><?php echo $bg_class; ?>">
                                <?php if ($isEditMode): ?>
                                    <a class="date-link" href="<?php echo BASE_URL; ?>calendar/edit?date=<?php echo $current_date; ?>" title="<?php echo $tooltip; ?>"><?php echo $day; ?></a>
                                <?php else: ?>
                                    <span class="date-view" title="<?php echo $tooltip; ?>"><?php echo $day; ?></span>
                                <?php endif; ?>
                            </td>
                            <?php
                            $day_of_week++;
                            if ($day_of_week > 7) {
                                $day_of_week = 1;
                                if ($day != $days_in_month) {
                                    echo '<tr></tr>';
                                }
                            }
                        }
                        echo '</tr>';
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($m % 6 === 0 || $m === 12): ?></div><?php endif; ?>
        <?php endfor; ?>
    </div>
</div>

<!-- Форма добавления/редактирования (только в режиме редактирования) -->
<div id="event-form">
    <h2>
        <?php if (!empty($event)): ?>
            Редактировать событие за <?php echo htmlspecialchars($dateForForm); ?>
        <?php else: ?>
            Добавить событие за <?php echo htmlspecialchars($dateForForm); ?>
        <?php endif; ?>
    </h2>

    <form method="post" action="<?php echo BASE_URL; ?>calendar/save">
        <input type="hidden" name="date" value="<?php echo htmlspecialchars($selectedDate); ?>">

        <label>
            <input type="checkbox" name="is_holiday" <?php echo (!empty($event) && $event['is_holiday']) ? 'checked' : ''; ?>>
            Это выходной день
        </label>

        <label>
            Название события:
            <input type="text" name="title" value="<?php echo htmlspecialchars($event['title'] ?? ''); ?>" placeholder="Введите название события">
        </label>

        <label>
            Описание:
            <textarea name="description" placeholder="Введите описание события..."><?php echo htmlspecialchars($event['description'] ?? ''); ?></textarea>
        </label>

        <?php if (!empty($event)): ?>
            <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
            <input type="hidden" name="action" value="edit">
            <button type="submit">Сохранить изменения</button>
            <a href="<?php echo BASE_URL; ?>calendar/delete/<?php echo $event['id']; ?>" class="delete-btn" onclick="return confirm('Удалить это событие?')">Удалить</a>
        <?php else: ?>
            <input type="hidden" name="action" value="add">
            <button type="submit">Добавить событие</button>
        <?php endif; ?>
    </form>
</div>

<div class="legend">
    <h3>Легенда:</h3>
    <ul>
        <li><span class="legend-item holiday-day"></span> — Выходной день (установленный вручную)</li>
        <li><span class="legend-item sun"></span> — Суббота / Воскресенье</li>
        <li><span class="legend-item no-event"></span> — Нет событий</li>
    </ul>
</div>

<script src="<?php echo BASE_URL; ?>assets/js/calendar.js"></script>
</body>
</html>