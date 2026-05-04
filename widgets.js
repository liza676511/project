// Базовый URL сайта (автоматически определяется)
const BASE_URL = window.location.origin + '/profsouz/';

// DOM-элементы
const widgetsTableContainer = document.getElementById('widgetsTableContainer');
const formContainer = document.getElementById('widgetFormContainer');
const addBtn = document.getElementById('addWidgetBtn');
const closeFormBtn = document.getElementById('closeFormBtn');
const cancelBtn = document.getElementById('cancelFormBtn');
const widgetForm = document.getElementById('widgetForm');
const editor = document.getElementById('editor');
const hiddenContent = document.getElementById('hiddenContent');
const titleInput = document.getElementById('title');
const linkInput = document.getElementById('link');
const embedUrlInput = document.getElementById('embed_url');
const statusSelect = document.getElementById('status');
const sortOrderInput = document.getElementById('sort_order');
const widgetIdHidden = document.getElementById('widget_id');
const branchesHidden = document.getElementById('branchesHidden');
const widgetTypeSelect = document.getElementById('widget_type');

// Показ/скрытие полей в зависимости от типа виджета
function toggleWidgetFields() {
    if (!widgetTypeSelect) return;
    
    const type = widgetTypeSelect.value;
    const linkField = document.querySelector('.form-group.link-field');
    const embedField = document.querySelector('.form-group.embed-field');
    const contentField = document.querySelector('.form-group.content-field');
    
    if (type === 'link') {
        if (linkField) linkField.style.display = 'block';
        if (embedField) embedField.style.display = 'none';
        if (contentField) contentField.style.display = 'block';
    } else if (type === 'embed') {
        if (linkField) linkField.style.display = 'none';
        if (embedField) embedField.style.display = 'block';
        if (contentField) contentField.style.display = 'none';
    } else {
        if (linkField) linkField.style.display = 'none';
        if (embedField) embedField.style.display = 'none';
        if (contentField) contentField.style.display = 'block';
    }
}

if (widgetTypeSelect) {
    widgetTypeSelect.addEventListener('change', toggleWidgetFields);
}

// === МУЛЬТИВЫБОР ФИЛИАЛОВ ===
const selectBox = document.getElementById('selectBox');
const dropdown = document.getElementById('dropdown');
const selectedItemsDiv = document.getElementById('selectedItems');
const placeholderSpan = document.querySelector('.placeholder');
const optionsList = document.getElementById('optionsList');
const branchSearch = document.getElementById('branchSearch');

let selectedBranches = [];

// Обновление UI мультивыбора
function updateMultiselectUI() {
    if (!selectedItemsDiv) return;
    
    selectedItemsDiv.innerHTML = '';
    
    const isAllSelected = selectedBranches.includes('Все филиалы');
    
    if (isAllSelected) {
        const tag = document.createElement('span');
        tag.className = 'selected-tag';
        tag.innerHTML = 'Все филиалы<span class="remove-tag" data-value="Все филиалы">&times;</span>';
        selectedItemsDiv.appendChild(tag);
        if (branchesHidden) branchesHidden.value = 'Все филиалы';
        if (placeholderSpan) placeholderSpan.style.display = 'none';
    } else if (selectedBranches.length > 0) {
        if (placeholderSpan) placeholderSpan.style.display = 'none';
        selectedBranches.forEach(branch => {
            const tag = document.createElement('span');
            tag.className = 'selected-tag';
            tag.innerHTML = branch + '<span class="remove-tag" data-value="' + branch.replace(/"/g, '&quot;') + '">&times;</span>';
            selectedItemsDiv.appendChild(tag);
        });
        if (branchesHidden) branchesHidden.value = selectedBranches.join(',');
    } else {
        if (placeholderSpan) placeholderSpan.style.display = 'block';
        if (branchesHidden) branchesHidden.value = '';
    }

    document.querySelectorAll('.option input[type="checkbox"]').forEach(cb => {
        if (isAllSelected) {
            cb.checked = (cb.value === 'Все филиалы');
        } else {
            cb.checked = selectedBranches.includes(cb.value);
        }
    });
    
    attachRemoveTagEvents();
}

// Привязка событий к крестикам
function attachRemoveTagEvents() {
    document.querySelectorAll('.remove-tag').forEach(btn => {
        btn.removeEventListener('click', handleRemoveClick);
        btn.addEventListener('click', handleRemoveClick);
    });
}

// Обработчик клика по крестику
function handleRemoveClick(e) {
    e.stopPropagation();
    const branch = this.getAttribute('data-value');
    if (branch) {
        removeBranch(branch);
    }
}

// Делегирование на всякий случай
document.addEventListener('click', (e) => {
    const removeBtn = e.target.closest('.remove-tag');
    if (removeBtn) {
        e.stopPropagation();
        const branch = removeBtn.getAttribute('data-value');
        if (branch) {
            removeBranch(branch);
        }
    }
});

function addBranch(branch) {
    if (branch === 'Все филиалы') {
        selectedBranches = ['Все филиалы'];
        updateMultiselectUI();
        return;
    }
    
    if (selectedBranches.includes('Все филиалы')) {
        selectedBranches = [];
    }
    
    if (!selectedBranches.includes(branch)) {
        selectedBranches.push(branch);
        updateMultiselectUI();
    }
}

function removeBranch(branch) {
    if (branch === 'Все филиалы') {
        selectedBranches = [];
    } else {
        selectedBranches = selectedBranches.filter(b => b !== branch);
        if (selectedBranches.includes('Все филиалы')) {
            selectedBranches = selectedBranches.filter(b => b !== 'Все филиалы');
        }
    }
    updateMultiselectUI();
}

// Обработчики мультивыбора
if (selectBox) {
    selectBox.addEventListener('click', (e) => {
        e.stopPropagation();
        if (dropdown) dropdown.classList.toggle('active');
    });
}

document.addEventListener('click', () => {
    if (dropdown) dropdown.classList.remove('active');
});

if (dropdown) {
    dropdown.addEventListener('click', (e) => e.stopPropagation());
}

if (optionsList) {
    optionsList.addEventListener('change', (e) => {
        if (e.target.type === 'checkbox') {
            const value = e.target.value;
            if (e.target.checked) {
                addBranch(value);
            } else {
                removeBranch(value);
            }
        }
    });
}

if (branchSearch) {
    branchSearch.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.option').forEach(opt => {
            const text = opt.querySelector('span')?.innerText.toLowerCase() || '';
            opt.style.display = text.includes(query) ? '' : 'none';
        });
    });
}

// === ФОРМАТИРОВАНИЕ ТЕКСТА В РЕДАКТОРЕ ===
function formatText(command) {
    if (editor) {
        editor.focus();
        document.execCommand(command, false, null);
    }
}

document.querySelectorAll('[data-command]').forEach(btn => {
    btn.addEventListener('click', () => {
        formatText(btn.getAttribute('data-command'));
    });
});

// Вставка ссылки
const insertLinkBtn = document.getElementById('insertLinkBtn');
if (insertLinkBtn) {
    insertLinkBtn.addEventListener('click', () => {
        const url = prompt('Введите URL:', 'https://');
        if (url && editor) {
            editor.focus();
            document.execCommand('createLink', false, url);
        }
    });
}

// Вставка iframe (страницы) - УЛУЧШЕННАЯ ВЕРСИЯ
const insertIframeBtn = document.getElementById('insertIframeBtn');
if (insertIframeBtn) {
    insertIframeBtn.addEventListener('click', () => {
        const url = prompt('Введите URL страницы для вставки:', 'https://');
        if (url && editor) {
            const width = prompt('Ширина (в пикселях или %):', '100%');
            const height = prompt('Высота (в пикселях):', '600');
            
            // Создаем iframe с дополнительными атрибутами для лучшего отображения
            const iframeHtml = `
                <div class="iframe-wrapper" style="position: relative; width: 100%; margin: 10px 0;">
                    <iframe 
                        src="${url}" 
                        width="${width}" 
                        height="${height}"
                        frameborder="0" 
                        scrolling="auto"
                        allowfullscreen
                        style="border: 1px solid #ddd; border-radius: 4px; overflow: auto; width: 100%; background: #fff;">
                    </iframe>
                </div>
            `;
            
            editor.focus();
            document.execCommand('insertHTML', false, iframeHtml);
        }
    });
}

// Загрузка фото
const uploadImageBtn = document.getElementById('uploadImageBtn');
const imageUploadInput = document.getElementById('imageUploadInput');

if (uploadImageBtn && imageUploadInput) {
    uploadImageBtn.addEventListener('click', () => imageUploadInput.click());
    imageUploadInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file || !file.type.match('image.*')) {
            alert('Выберите файл изображения');
            return;
        }
        const reader = new FileReader();
        reader.onload = function(ev) {
            const img = document.createElement('img');
            img.src = ev.target.result;
            img.style.maxWidth = '100%';
            img.style.margin = '10px 0';
            if (editor) {
                editor.focus();
                document.execCommand('insertHTML', false, img.outerHTML);
            }
        };
        reader.readAsDataURL(file);
        imageUploadInput.value = '';
    });
}

// === ОТКРЫТИЕ/ЗАКРЫТИЕ ФОРМЫ ===
function resetForm() {
    if (widgetIdHidden) widgetIdHidden.value = '';
    if (titleInput) titleInput.value = '';
    if (linkInput) linkInput.value = '';
    if (embedUrlInput) embedUrlInput.value = '';
    if (statusSelect) statusSelect.value = 'active';
    if (sortOrderInput) sortOrderInput.value = '1';
    if (widgetTypeSelect) widgetTypeSelect.value = 'content';
    if (editor) editor.innerHTML = '';
    selectedBranches = [];
    updateMultiselectUI();
    toggleWidgetFields();
    const formTitle = document.getElementById('formTitle');
    if (formTitle) formTitle.innerText = 'Добавление виджета';
}

function openForm() {
    resetForm();
    if (widgetsTableContainer) widgetsTableContainer.style.display = 'none';
    if (formContainer) {
        formContainer.classList.add('active');
        formContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

function closeForm() {
    if (widgetsTableContainer) widgetsTableContainer.style.display = 'block';
    if (formContainer) formContainer.classList.remove('active');
}

if (addBtn) addBtn.addEventListener('click', openForm);
if (closeFormBtn) closeFormBtn.addEventListener('click', closeForm);
if (cancelBtn) cancelBtn.addEventListener('click', closeForm);

// === ОТПРАВКА ФОРМЫ ===
if (widgetForm) {
    widgetForm.addEventListener('submit', function(e) {
        if (hiddenContent) hiddenContent.value = editor ? editor.innerHTML : '';
        
        const widgetType = widgetTypeSelect ? widgetTypeSelect.value : 'content';
        
        if (widgetType === 'content' && (!editor || (!editor.innerText.trim() && !editor.innerHTML.trim()))) {
            e.preventDefault();
            alert('Заполните содержимое виджета');
            return;
        }
        
        if (widgetType === 'embed' && embedUrlInput && !embedUrlInput.value.trim()) {
            e.preventDefault();
            alert('Введите URL для встраиваемой страницы');
            return;
        }
        
        if (titleInput && !titleInput.value.trim()) {
            e.preventDefault();
            alert('Введите название виджета');
            return;
        }
    });
}

// Функция для автоматической подстройки высоты iframe
function autoResizeIframes() {
    const iframes = document.querySelectorAll('.widget-embed iframe, .widget-embed-container iframe');
    
    iframes.forEach(iframe => {
        if (iframe.contentWindow) {
            // Отправляем сообщение в iframe для получения высоты
            iframe.contentWindow.postMessage('getHeight', '*');
            
            // Пытаемся установить высоту напрямую (если тот же домен)
            try {
                if (iframe.contentDocument && iframe.contentDocument.body) {
                    const height = iframe.contentDocument.body.scrollHeight;
                    iframe.style.height = height + 'px';
                }
            } catch (e) {
                console.log('Cannot access iframe content (cross-origin)');
            }
        }
    });
}

// Обработка ответов от iframe
window.addEventListener('message', function(event) {
    if (event.data && event.data.type === 'resize') {
        const iframe = event.source.frameElement;
        if (iframe && iframe.classList.contains('resize-iframe')) {
            iframe.style.height = event.data.height + 'px';
        }
    }
});

// === УДАЛЕНИЕ ВИДЖЕТА ===
async function deleteWidget(id) {
    if (!confirm('Удалить этот виджет?')) return;
    
    const deleteBtn = document.querySelector(`.btn-delete[data-id="${id}"]`);
    const originalText = deleteBtn ? deleteBtn.innerText : 'Удалить';
    if (deleteBtn) {
        deleteBtn.innerText = 'Удаление...';
        deleteBtn.disabled = true;
    }
    
    try {
        const response = await fetch(BASE_URL + 'widgets/delete/' + id, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + encodeURIComponent(id)
        });
        
        if (response.ok) {
            alert('Виджет успешно удален!');
            window.location.reload();
        } else {
            const errorText = await response.text();
            alert('Ошибка при удалении: ' + response.status);
            if (deleteBtn) {
                deleteBtn.innerText = originalText;
                deleteBtn.disabled = false;
            }
        }
    } catch (error) {
        alert('Ошибка сети при удалении');
        if (deleteBtn) {
            deleteBtn.innerText = originalText;
            deleteBtn.disabled = false;
        }
    }
}

// === РЕДАКТИРОВАНИЕ ВИДЖЕТА ===
async function openEditForm(id) {
    try {
        const response = await fetch(BASE_URL + 'widgets/get/' + id);
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        
        const widget = await response.json();
        
        if (widgetIdHidden) widgetIdHidden.value = widget.id;
        if (titleInput) titleInput.value = widget.title || '';
        if (linkInput) linkInput.value = widget.link || '';
        if (embedUrlInput) embedUrlInput.value = widget.embed_url || '';
        if (statusSelect) statusSelect.value = widget.status || 'active';
        if (sortOrderInput) sortOrderInput.value = widget.sort_order || 1;
        if (widgetTypeSelect) widgetTypeSelect.value = widget.widget_type || 'content';
        if (editor) editor.innerHTML = widget.content || '';
        
        if (typeof widget.branches === 'string') {
            selectedBranches = widget.branches ? widget.branches.split(',').map(b => b.trim()).filter(b => b) : [];
        } else if (Array.isArray(widget.branches)) {
            selectedBranches = [...widget.branches];
        } else {
            selectedBranches = [];
        }
        updateMultiselectUI();
        toggleWidgetFields();
        
        const formTitle = document.getElementById('formTitle');
        if (formTitle) formTitle.innerText = 'Редактирование виджета';
        
        if (widgetsTableContainer) widgetsTableContainer.style.display = 'none';
        if (formContainer) {
            formContainer.classList.add('active');
            formContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        
    } catch (error) {
        console.error('Ошибка загрузки:', error);
        alert('Не удалось загрузить данные виджета');
    }
}

// === ПРИВЯЗКА СОБЫТИЙ К КНОПКАМ ТАБЛИЦЫ ===
function attachTableEvents() {
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.removeEventListener('click', handleEditClick);
        btn.addEventListener('click', handleEditClick);
    });
    
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.removeEventListener('click', handleDeleteClick);
        btn.addEventListener('click', handleDeleteClick);
    });
}

function handleEditClick(e) {
    const id = e.currentTarget.getAttribute('data-id');
    openEditForm(id);
}

function handleDeleteClick(e) {
    const id = e.currentTarget.getAttribute('data-id');
    deleteWidget(id);
}

// === ИНИЦИАЛИЗАЦИЯ ===
function init() {
    attachTableEvents();
    attachRemoveTagEvents();
    toggleWidgetFields();
    
    // Запускаем автоматическую подстройку высоты iframe
    setTimeout(autoResizeIframes, 500);
    setInterval(autoResizeIframes, 3000);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

console.log('JS файл виджетов загружен');
// === АВТОМАТИЧЕСКАЯ ПОДСТРОЙКА ВЫСОТЫ IFRAME ===
function autoResizeIframes() {
    const iframes = document.querySelectorAll('.widget-embed-container iframe');
    
    iframes.forEach(iframe => {
        // Пытаемся получить высоту содержимого iframe
        try {
            if (iframe.contentWindow && iframe.contentDocument && iframe.contentDocument.body) {
                const height = iframe.contentDocument.body.scrollHeight;
                
                if (height > 100) {
                    iframe.style.height = height + 'px';
                    iframe.style.overflow = 'visible';
                    iframe.contentDocument.body.style.overflow = 'visible';
                }
            }
        } catch (e) {
            // Если cross-origin, ставим большую высоту
            console.log('Cannot access iframe content (cross-origin)');
            iframe.style.height = '800px';
        }
    });
}

// Запускаем при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(autoResizeIframes, 500);
    setTimeout(autoResizeIframes, 1000);
    setTimeout(autoResizeIframes, 2000);
    
    // Отслеживаем загрузку каждого iframe
    document.querySelectorAll('.widget-embed-container iframe').forEach(iframe => {
        iframe.addEventListener('load', function() {
            setTimeout(autoResizeIframes, 100);
            setTimeout(autoResizeIframes, 500);
        });
    });
    
    // Периодическая проверка на случай динамического контента
    setInterval(autoResizeIframes, 3000);
});