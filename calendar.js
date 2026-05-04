// Календарь: обработка дат и формы

document.addEventListener('DOMContentLoaded', function() {
    // Обработка кликов по датам (для перехода на страницу редактирования)
    const dateLinks = document.querySelectorAll('.date-link');
    dateLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Если страница просмотра - не даём переходить
            if (window.location.pathname.includes('/calendar/view')) {
                e.preventDefault();
                alert('Редактирование доступно только администратору');
            }
        });
    });

    // Подтверждение удаления события (если есть кнопка удаления)
    const deleteButtons = document.querySelectorAll('.delete-event');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Удалить это событие?')) {
                e.preventDefault();
            }
        });
    });
});

// Функция для выбора даты в форме (если нужно)
function selectDate(date) {
    document.querySelector('input[name="date"]').value = date;
    document.getElementById('event-form').scrollIntoView({ behavior: 'smooth' });
}
// Сохранение позиции скролла при клике на дату
document.addEventListener('DOMContentLoaded', function() {
    // Восстанавливаем позицию скролла, если она сохранена
    const savedScroll = sessionStorage.getItem('calendarScrollPosition');
    if (savedScroll !== null) {
        window.scrollTo(0, parseInt(savedScroll));
        sessionStorage.removeItem('calendarScrollPosition');
    }
    
    // Сохраняем позицию скролла перед переходом по ссылке
    const dateLinks = document.querySelectorAll('.date-link');
    dateLinks.forEach(link => {
        link.addEventListener('click', function() {
            sessionStorage.setItem('calendarScrollPosition', window.scrollY);
        });
    });
});

