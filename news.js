document.addEventListener('DOMContentLoaded', function() {
    // === 1. ФИЛЬТРАЦИЯ НОВОСТЕЙ ПО ТЕГАМ ===
    const tagsContainer = document.getElementById('tagsContainer');
    const newsList = document.getElementById('newsList');

    if (tagsContainer && newsList) {
        const filterTags = tagsContainer.querySelectorAll('.filter-tag');
        const newsItems = newsList.querySelectorAll('.news-item');

        filterTags.forEach(tag => {
            tag.addEventListener('click', function(e) {
                e.preventDefault();
                const selectedTag = this.getAttribute('data-tag').trim().toLowerCase();

                // Если тег уже активен - сбрасываем фильтр
                const isActive = this.classList.contains('active-tag');
                filterTags.forEach(t => t.classList.remove('active-tag'));

                if (isActive) {
                    // Показываем все новости
                    newsItems.forEach(item => item.style.display = 'block');
                } else {
                    // Активируем тег и фильтруем
                    this.classList.add('active-tag');
                    newsItems.forEach(item => {
                        const rawTags = item.getAttribute('data-tags') || '';
                        // Разбиваем по запятой, убираем пробелы, приводим к нижнему регистру
                        const itemTags = rawTags.split(',').map(t => t.trim().toLowerCase());
                        
                        if (itemTags.includes(selectedTag)) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                }
            });
        });
    }

    // === 2. ПЕРЕКЛЮЧЕНИЕ ФОРМЫ (НОВОСТИ + ВИДЖЕТЫ) ===
    const postButton = document.getElementById('postButton');
    const postForm = document.getElementById('postForm');
    const closeFormBtn = document.getElementById('closeForm');
    const cancelBtn = document.getElementById('cancelBtn');
    const tabsContainer = document.querySelector('.tabs');
    const widgetsColumn = document.querySelector('.widgets-column');
    const editor = document.getElementById('editor');

    function toggleForm() {
        const isActive = postForm.classList.contains('active');
        
        if (isActive) {
            postForm.classList.remove('active');
            if (newsList) newsList.style.display = 'block';
            if (tabsContainer) tabsContainer.style.display = 'flex';
            if (widgetsColumn) widgetsColumn.style.display = '';
            postButton.textContent = 'Разместить новость';
        } else {
            postForm.classList.add('active');
            if (newsList) newsList.style.display = 'none';
            if (tabsContainer) tabsContainer.style.display = 'none';
            if (widgetsColumn) widgetsColumn.style.display = 'none';
            postButton.textContent = 'Закрыть форму';
            setTimeout(() => { if (editor) editor.focus(); }, 100);
        }
    }

    if (postButton) postButton.addEventListener('click', toggleForm);
    if (closeFormBtn) closeFormBtn.addEventListener('click', toggleForm);
    if (cancelBtn) cancelBtn.addEventListener('click', toggleForm);

    // === 3. ИНСТРУМЕНТЫ РЕДАКТОРА ===
    const hiddenContent = document.getElementById('hiddenContent');
    const newsForm = document.getElementById('newsForm');
    const imageUploadInput = document.getElementById('imageUploadInput');

    document.querySelectorAll('.wysiwyg-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const command = this.getAttribute('data-command');
            if (editor) editor.focus(); // Фокус перед командой критичен!

            if (command === 'uploadImage' && imageUploadInput) {
                imageUploadInput.click();
            } else if (command === 'createLink') {
                const url = prompt('Введите URL ссылки:', 'https://');
                if (url) document.execCommand('createLink', false, url);
            } else if (command === 'insertTable') {
                const rows = prompt('Количество строк:', '3');
                const cols = prompt('Количество столбцов:', '3');
                if (rows && cols) {
                    let html = '<table style="border-collapse:collapse; width:100%; margin:10px 0;">';
                    for (let i = 0; i < rows; i++) {
                        html += '<tr>';
                        for (let j = 0; j < cols; j++) html += `<td style="border:1px solid #ddd; padding:8px;">Текст</td>`;
                        html += '</tr>';
                    }
                    html += '</table>';
                    document.execCommand('insertHTML', false, html);
                }
            } else if (command) {
                document.execCommand(command, false, null);
            }
        });
    });

    // Загрузка изображений (через FileReader для предпросмотра)
    if (imageUploadInput) {
        imageUploadInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file || !file.type.match('image.*')) {
                alert('Выберите изображение (JPG, PNG, GIF, WEBP)');
                return;
            }
            const reader = new FileReader();
            reader.onload = function(evt) {
                if (editor) editor.focus();
                document.execCommand('insertImage', false, evt.target.result);
            };
            reader.readAsDataURL(file);
            this.value = '';
        });
    }

    // === 4. ОТПРАВКА ФОРМЫ ===
    if (newsForm) {
        newsForm.addEventListener('submit', function(e) {
            if (hiddenContent && editor) hiddenContent.value = editor.innerHTML.trim();
            if (!hiddenContent.value || hiddenContent.value === '<br>') {
                e.preventDefault();
                alert('Пожалуйста, введите содержание новости');
            }
        });
    }

    // Функция для изменения высоты iframe по содержимому
function resizeIframe(iframe) {
    if (!iframe) return;
    
    // Пытаемся получить высоту содержимого
    try {
        // Если iframe с другого домена — используем postMessage
        if (iframe.contentWindow) {
            // Отправляем сообщение в iframe с просьбой сообщить свою высоту
            iframe.contentWindow.postMessage('getHeight', '*');
        }
        
        // Пытаемся прочитать высоту напрямую (если тот же домен)
        if (iframe.contentDocument && iframe.contentDocument.body) {
            const height = iframe.contentDocument.body.scrollHeight;
            iframe.style.height = height + 'px';
        }
    } catch (e) {
        // Ошибка cross-origin — ничего не делаем, надеемся на postMessage
        console.log('Cannot access iframe content (cross-origin)');
    }
}

// Обработка сообщений от iframe (если страница внутри iframe отправляет свою высоту)
window.addEventListener('message', function(event) {
    if (event.data && event.data.type === 'resize') {
        const iframe = document.querySelector(`iframe[data-iframe-id="${event.data.id}"]`);
        if (iframe) {
            iframe.style.height = event.data.height + 'px';
        }
    }
});

// Автоматический resize для всех iframe на странице
document.querySelectorAll('.resize-iframe').forEach(iframe => {
    iframe.addEventListener('load', function() {
        resizeIframe(this);
    });
    
    // Периодическая проверка (на случай, если контент меняется)
    setInterval(() => {
        resizeIframe(iframe);
    }, 2000);
});
});