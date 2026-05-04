<?php
/**
 * Управление виджетами (админка)
 * @var array $widgets Список всех виджетов
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление виджетами</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/widgets.css">
</head>
<body>

<div class="container">
    <div class="page-header">
        <h2 class="page-title">Управление виджетами</h2>
        <button class="btn-add" id="addWidgetBtn">+ Добавить виджет</button>
    </div>

    <!-- Таблица виджетов -->
    <div id="widgetsTableContainer">
        <div class="widgets-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Филиалы</th>
                        <th>Статус</th>
                        <th>Порядок</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($widgets)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Виджетов пока нет. Добавьте первый виджет!</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($widgets as $widget): ?>
                            <tr>
                                <td style="text-align: center;"><?php echo $widget['id']; ?></td>
                                <td><?php echo htmlspecialchars($widget['title']); ?></td>
                                <td class="branches-cell">
                                    <?php
                                    $branches = explode(',', $widget['branches'] ?? '');
                                    $branches = array_map('trim', $branches);
                                    $branches = array_filter($branches);
                                    echo htmlspecialchars(implode(', ', $branches));
                                    ?>
                                 </td>
                                <td style="text-align: center;">
                                    <span class="status-badge <?php echo $widget['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>">
                                        <?php echo $widget['status'] == 'active' ? 'Активен' : 'Неактивен'; ?>
                                    </span>
                                 </td>
                                <td style="text-align: center;"><?php echo $widget['sort_order'] ?? 1; ?></td>
                                <td class="actions">
                                    <button class="btn-edit" data-id="<?php echo $widget['id']; ?>">Редактировать</button>
                                    <button class="btn-delete" data-id="<?php echo $widget['id']; ?>">Удалить</button>
                                 </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Форма добавления/редактирования виджета -->
    <div class="form-container" id="widgetFormContainer">
        <div class="form-header">
            <h2 id="formTitle">Добавление виджета</h2>
            <button class="close-form" id="closeFormBtn">&times;</button>
        </div>

        <form method="POST" action="<?php echo BASE_URL; ?>widgets/store" class="form-content" id="widgetForm" enctype="multipart/form-data">
            <input type="hidden" name="widget_id" id="widget_id" value="">
            <input type="hidden" name="branches" id="branchesHidden">

            <!-- Мультивыбор филиалов -->
            <div class="form-group">
                <label>Филиалы (можно выбрать несколько)</label>
                <div class="multiselect" id="multiselectBranch">
                    <div class="select-box" id="selectBox">
                        <div class="selected-items" id="selectedItems"></div>
                        <div class="placeholder">Выберите филиалы</div>
                    </div>
                    <div class="dropdown" id="dropdown">
                        <input type="text" class="search-input" id="branchSearch" placeholder="Поиск филиала...">
                        <div class="options-list" id="optionsList">
                            <?php
                            $branchesList = [
                                'Все филиалы',
                                'Администрация', 'Алмазное ЛПУМГ', 'Бардымское ЛПУМГ', 'Березниковское ЛПУМГ',
                                'Воткинское ЛПУМГ', 'Горнозаводское ЛПУМГ', 'Гремячинское ЛПУМГ', 'Кунгурское ЛПУМГ',
                                'Можгинское ЛПУМГ', 'Очерское ЛПУМГ', 'Пермское ЛПУМГ', 'Увинское ЛПУМГ',
                                'Чайковское ЛПУМГ', 'ИТЦ', 'УАВР-1', 'УАВР-2', 'УМТСиК', 'КСЦ', 'СКЗ', 'Управление связи'
                            ];
                            foreach ($branchesList as $branch): ?>
                                <label class="option">
                                    <input type="checkbox" value="<?php echo htmlspecialchars($branch); ?>">
                                    <span><?php echo htmlspecialchars($branch); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Название виджета</label>
                <input type="text" name="title" id="title" placeholder="Введите название" required>
            </div>

            <div class="form-group">
                <label>Контент (HTML + текст)</label>
                <div class="editor-toolbar">
                    <button type="button" data-command="bold">B</button>
                    <button type="button" data-command="italic">I</button>
                    <button type="button" data-command="underline">U</button>
                    <button type="button" data-command="insertUnorderedList">• Список</button>
                    <button type="button" data-command="insertOrderedList">1. Список</button>
                    <button type="button" id="uploadImageBtn">🖼️ Фото</button>
                    <button type="button" id="insertLinkBtn">🔗 Ссылка</button>
                    </div>
                <input type="file" id="imageUploadInput" class="hidden-file-input" accept="image/jpeg,image/png,image/gif,webp">
                <div id="editor" class="wysiwyg-editor" contenteditable="true"></div>
                <input type="hidden" name="content" id="hiddenContent">
            </div>

            <div class="form-group">
                <label>Ссылка (при клике на виджет)</label>
                <input type="text" name="link" id="link" placeholder="https://...">
            </div>

            <div class="form-group">
                <label>Статус</label>
                <select name="status" id="status">
                    <option value="active">Активен</option>
                    <option value="inactive">Неактивен</option>
                </select>
            </div>

            <div class="form-group">
                <label>Порядок сортировки (1–10)</label>
                <input type="number" name="sort_order" id="sort_order" min="1" max="10" value="1" required>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn-save">Сохранить</button>
                <button type="button" id="cancelFormBtn" class="btn-cancel">Отмена</button>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo BASE_URL; ?>assets/js/widgets.js"></script>
</body>
</html>