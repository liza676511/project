document.addEventListener('DOMContentLoaded', function() {
    // --- Мобильное меню ---
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMenuBtn = document.getElementById('closeMenu');

    function openMenu() {
        mobileMenu.style.display = 'block';
        document.body.style.overflow = 'hidden'; // Блокируем прокрутку фона
    }

    function closeMenu() {
        mobileMenu.classList.add('hiding');
        setTimeout(() => {
            mobileMenu.style.display = 'none';
            mobileMenu.classList.remove('hiding', 'animated');
            document.body.style.overflow = '';
        }, 300); // Ждем окончания анимации
    }

    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            mobileMenu.classList.add('animated');
            openMenu();
        });
    }

    if (closeMenuBtn) {
        closeMenuBtn.addEventListener('click', closeMenu);
    }

    // Закрытие по клику вне меню (если нужно) или по ссылке
    document.querySelectorAll('.menu-links a').forEach(link => {
        link.addEventListener('click', closeMenu);
    });

    // --- Автоматическое скрытие сообщений ---
    const messages = document.querySelectorAll('.message');
    messages.forEach(msg => {
        setTimeout(() => {
            msg.style.opacity = '0';
            msg.style.transition = 'opacity 0.5s ease';
            setTimeout(() => msg.remove(), 500);
        }, 5000); // Скрыть через 5 секунд
    });
});