<?php
/**
 * @var array $events События календаря
 * @var bool $isEditMode Режим редактирования (false)
 */
$monthNames = ['Январь', 'Февраль', 'Март', 'Апрель',
               'Май', 'Июнь', 'Июль', 'Август',
               'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'];
$isEditMode = $isEditMode ?? false;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Календарь событий - Просмотр</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/calendar.css">
</head>
<body>

<header class="header">
    <h1 class="page-title">Календарь событий на 2026 год</h1>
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
                                    echo '</tr><tr>';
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

<div class="legend">
    <h3>Легенда:</h3>
    <ul>
        <li><span class="legend-item holiday-day"></span> — Выходной день</li>
        <li><span class="legend-item sun"></span> — Суббота / Воскресенье</li>
        <li><span class="legend-item no-event"></span> — Нет событий</li>
    </ul>
</div>

<script src="<?php echo BASE_URL; ?>assets/js/calendar.js"></script>

<script>
// Отправляем свою высоту родительскому окну
function sendHeight() {
    const height = document.body.scrollHeight;
    if (window.parent !== window) {
        window.parent.postMessage({
            type: 'resize',
            height: height,
            id: new URLSearchParams(window.location.search).get('iframe_id') || 'default'
        }, '*');
    }
}

// При загрузке и при изменении размера отправляем высоту
window.addEventListener('load', sendHeight);
window.addEventListener('resize', sendHeight);

// Также отслеживаем изменения DOM (для динамического контента)
const observer = new MutationObserver(sendHeight);
observer.observe(document.body, { childList: true, subtree: true, attributes: true });
</script>
</body>
</html>