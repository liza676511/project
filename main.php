<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Первичная профсоюзная организация</title>
    
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/main.css">
<!-- Подключайте модульные стили только на нужных страницах -->
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/news.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/calendar.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/widgets.css">
</head>
<body>
    <header class="header">
        <div class="menu-toggle" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
        
        <nav class="nav-menu">
            <a href="<?php echo BASE_URL; ?>news">Новости</a>
            <a href="<?php echo BASE_URL; ?>calendar/view">Календарь</a>
            <a href="<?php echo BASE_URL; ?>widgets/admin">Виджеты</a>
            
        </nav>
        
        <div class="header-right">
            <!-- Убедитесь, что файл лого.png лежит в public/assets/images/ -->
            <img src="<?php echo BASE_URL; ?>assets/images/лого.png" alt="Логотип" class="logo">
        </div>
    </header>
    
    <!-- Мобильное меню -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <h2>Меню</h2>
            <button class="mobile-menu-close" id="closeMenu">&times;</button>
        </div>
        <div class="search-bar">
            <span class="search-icon">🔍</span>
            <input type="text" placeholder="Поиск..." id="mobileSearch">
        </div>
        <div class="menu-section">
            <h3>Разделы</h3>
            <div class="menu-links">
                <a href="<?php echo BASE_URL; ?>news">Новости</a>
                <a href="<?php echo BASE_URL; ?>calendar/edit">Календарь</a>
                <a href="<?php echo BASE_URL; ?>widgets/admin">Виджеты</a>
            </div>
        </div>
    </div>
    
    <main class="main-content">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="message success">
                <?php echo htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="message error">
                <?php echo htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>
        
        <?php echo $content; ?>
    </main>
    
        <!-- ... ваш основной контент ... -->

    <!-- Подключение скриптов -->
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
    
    <!-- Подключаем скрипты модулей только если мы на соответствующих страницах -->
    <!-- Проверка по URL или можно передавать переменную из контроллера -->
    <?php 
    // Простая проверка текущего URL для подключения нужного JS
    $currentUri = $_SERVER['REQUEST_URI'];
    ?>
    
    <?php if (strpos($currentUri, '/news') !== false): ?>
        <script src="<?php echo BASE_URL; ?>assets/js/news.js"></script>
    <?php endif; ?>

    <?php if (strpos($currentUri, '/widgets') !== false): ?>
        <script src="<?php echo BASE_URL; ?>assets/js/widgets.js"></script>
    <?php endif; ?>

    <?php if (strpos($currentUri, '/calendar') !== false): ?>
        <!-- <script src="<?php echo BASE_URL; ?>assets/js/calendar.js"></script> -->
    <?php endif; ?>

</body>
</html>
</body>
</html>