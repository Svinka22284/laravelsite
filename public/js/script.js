/**
 * AGRODATASYNC CORE ENGINE
 * Версія з повним 12-секційним мапінгом бази даних та калькуляторами.
 * Аватар користувача видалено за вимогою.
 */

// --- 1. ПОВНА БАЗА ДАНИХ (12 РОЗДІЛІВ) ---

const AGRO_DB = {
    // 1. Користувачі
    users: {
        title: "Користувачі", desc: "Управління персоналом та рівнями доступу",
        schema: [
            { id: 'id', label: 'ID', type: 'number', pk: true },
            { id: 'name', label: 'ПІБ', type: 'text' },
            { id: 'role', label: 'Роль', type: 'select', options: ['Admin', 'Manager', 'Agronomist', 'Worker'] },
            { id: 'email', label: 'Email', type: 'email' },
            { id: 'farm_id', label: 'ID Підрозділу', type: 'number' }
        ],
        data: [
            { id: 1, name: "Олександр Коваленко", role: "Admin", email: "a.kovalenko@agro.ua", farm_id: 1 },
            { id: 2, name: "Марія Степанюк", role: "Agronomist", email: "m.step@agro.ua", farm_id: 1 }
        ]
    },
    // 2. Ферми
    farms: {
        title: "Ферми", desc: "Реєстр сільськогосподарських підприємств",
        schema: [
            { id: 'id', label: 'ID', type: 'number', pk: true },
            { id: 'name', label: 'Назва Підприємства', type: 'text' },
            { id: 'region', label: 'Область', type: 'select', options: ['Київська', 'Полтавська', 'Вінницька', 'Черкаська'] },
            { id: 'area', label: 'Загальна площа (га)', type: 'number' }
        ],
        data: [{ id: 1, name: "ТОВ 'Золотий Колос'", region: "Полтавська", area: 2500 }]
    },
    // 3. Поля
    fields: {
        title: "Поля", desc: "Облік земельного банку",
        schema: [
            { id: 'id', label: 'Номер поля', type: 'number', pk: true },  
            { id: 'farm_id', label: 'Ферма', type: 'number' },
            { id: 'name', label: 'Урочище/Назва', type: 'text' },
            { id: 'area', label: 'Площа (га)', type: 'number' },
            { id: 'soil', label: 'Тип ґрунту', type: 'select', options: ['Чорнозем', 'Піщаний', 'Суглинок'] },
            { id: 'land_use', label: 'land_use', type: 'text' },
            { id: 'ownership', label: 'ownership', type: 'text' },
             { id: 'rent', label: 'Оренда', type: 'number' },
        ],
        data: [{ id: 101, farm_id: 1, name: "Південний схил", area: 125.5, soil: "Чорнозем" }]
    },
    // 4. Межі
    boundaries: {
        title: "Межі полів", desc: "Координати та картографія",
        schema: [
            { id: 'id', label: 'ID Межі', type: 'number', pk: true },
            { id: 'field_id', label: 'ID Поля', type: 'number' },
            { id: 'geojson', label: 'GeoJSON/KML файл', type: 'text' },
            { id: 'last_update', label: 'Дата оновлення', type: 'date' }
        ],
        data: []
    },
    // 5. Культури
    crops: {
        title: "Культури", desc: "Довідник сільгоспкультур та сортів",
        schema: [
            { id: 'id', label: 'ID', type: 'number', pk: true },
            { id: 'name', label: 'Назва культури', type: 'text' },
            { id: 'variety', label: 'Сорт/Гібрид', type: 'text' },
            { id: 'seeding_rate', label: 'Норма (кг/га)', type: 'number' },
            { id: 'veg_days', label: 'Вегетація (днів)', type: 'number' }
        ],
        data: [{ id: 1, name: "Пшениця озима", variety: "Мудрість", seeding_rate: 220, veg_days: 280 }]
    },
    // 6. Історія
    field_crops: {
        title: "Історія культур (Сівозміна)", desc: "Контроль чергування посівів",
        schema: [
            { id: 'id', label: 'Запис ID', type: 'number', pk: true },
            { id: 'field_id', label: 'ID Поля', type: 'number' },
            { id: 'crop_id', label: 'ID Культури', type: 'number' },
            { id: 'year', label: 'Рік врожаю', type: 'number' }
        ],
        data: [{ id: 1, field_id: 101, crop_id: 1, year: 2025 }]
    },
    // 7. Операції
    operations: {
        title: "Технологічні операції", desc: "Журнал виконання польових робіт",
        schema: [
            { id: 'id', label: 'ID', type: 'number', pk: true },
            { id: 'field_id', label: 'ID Поля', type: 'number' },
            { id: 'op_type', label: 'Тип робіт', type: 'select', options: ['Посів', 'Обробіток ґрунту', 'Обприскування', 'Збір'] },
            { id: 'date', label: 'Дата виконання', type: 'date' },
            { id: 'status', label: 'Статус', type: 'select', options: ['Заплановано', 'В процесі', 'Виконано'] }
        ],
        data: [{ id: 1, field_id: 101, op_type: "Посів", date: "2025-09-15", status: "Виконано" }]
    },
    // 7.1 Розхідники
    op_inputs: {
        title: "Витратні матеріали", desc: "Списання ТМЦ на операції",
        schema: [
            { id: 'id', label: 'ID', type: 'number', pk: true },
            { id: 'op_id', label: 'ID Операції', type: 'number' },
            { id: 'inv_id', label: 'ID Товару', type: 'number' },
            { id: 'rate', label: 'Витрата (на га)', type: 'number' }
        ],
        data: []
    },
    // 8. Спостереження
    observations: {
        title: "Скаутинг", desc: "Моніторинг стану посівів",
        schema: [
            { id: 'id', label: 'ID', type: 'number', pk: true },
            { id: 'field_id', label: 'ID Поля', type: 'number' },
            { id: 'date', label: 'Дата огляду', type: 'date' },
            { id: 'notes', label: 'Примітки/Проблеми', type: 'text' }
        ],
        data: []
    },
    // 9. Техніка
    machinery: {
        title: "Парк техніки", desc: "Трактори, комбайни, агрегати",
        schema: [
            { id: 'id', label: 'ID', type: 'number', pk: true },
            { id: 'type', label: 'Тип', type: 'select', options: ['Трактор', 'Комбайн', 'Обприскувач', 'Сівалка'] },
            { id: 'brand', label: 'Марка/Модель', type: 'text' },
            { id: 'fuel_norm', label: 'Норма палива (л/год)', type: 'number' }
        ],
        data: [{ id: 1, type: "Трактор", brand: "John Deere 8370R", fuel_norm: 35 }]
    },
    // 10. ТО
    maintenance: {
        title: "Технічне обслуговування", desc: "Журнал ремонтів та ТО",
        schema: [
            { id: 'id', label: 'ID', type: 'number', pk: true },
            { id: 'machine_id', label: 'ID Техніки', type: 'number' },
            { id: 'date', label: 'Дата ТО', type: 'date' },
            { id: 'cost', label: 'Вартість (грн)', type: 'number' }
        ],
        data: []
    },
    // 11. Склад
    inventory: {
        title: "Склад ТМЦ", desc: "Залишки добрив, ЗЗР, насіння",
        schema: [
            { id: 'id', label: 'Артикул', type: 'number', pk: true },
            { id: 'cat', label: 'Категорія', type: 'select', options: ['Насіння', 'Добрива', 'ЗЗР', 'ПММ'] },
            { id: 'name', label: 'Найменування', type: 'text' },
            { id: 'qty', label: 'Залишок', type: 'number' },
            { id: 'unit', label: 'Одиниці', type: 'select', options: ['кг', 'т', 'л', 'посів. од.'] }
        ],
        data: [{ id: 550, cat: "Добрива", name: "Карбамід (Urea 46)", qty: 25.5, unit: "т" }]
    },
    // 11.1 Рух товарів
    inv_trans: {
        title: "Рух товарів", desc: "Прихід та розхід складу",
        schema: [
            { id: 'id', label: 'Номер накладної', type: 'number', pk: true },
            { id: 'inv_id', label: 'Артикул', type: 'number' },
            { id: 'type', label: 'Тип руху', type: 'select', options: ['Прихід', 'Витрата', 'Списання'] },
            { id: 'amount', label: 'Кількість', type: 'number' }
        ],
        data: []
    },
    // 12. Урожай
    harvest: {
        title: "Збір урожаю", desc: "Бункерна вага та логістика",
        schema: [
            { id: 'id', label: 'ID Зважування', type: 'number', pk: true },
            { id: 'field_id', label: 'ID Поля', type: 'number' },
            { id: 'weight', label: 'Вага (т)', type: 'number' },
            { id: 'moisture', label: 'Вологість (%)', type: 'number' }
        ],
        data: []
    }
};

// --- 2. СТАН СИСТЕМИ ---
const initialTableParam = new URLSearchParams(window.location.search).get('table');
let activeTab = window.activeTab || 'users';
let isEditing = false;
let currentEditId = null;

// --- 3. ІНІЦІАЛІЗАЦІЯ ДОДАТКА ---
document.addEventListener('DOMContentLoaded', () => {
    bindNavigation();
    bindEvents();
    renderInterface();
    showToast("Систему AgroDataSync успішно завантажено", "success");
});

function bindNavigation() {
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', (e) => {

            const table = e.currentTarget.dataset.target;

            // активный класс
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            e.currentTarget.classList.add('active');

            activeTab = table;
            currentTable = table;

            // обновляем интерфейс
            renderInterface();

            // загружаем данные
            if (table !== 'formulas') {
                loadTable(table);
            }
        });
    });
}

function bindEvents() {
    // Модальні вікна
    document.getElementById('btn-create-record').addEventListener('click', () => openModal());
    document.querySelector('.close-btn').addEventListener('click', closeModal);
    document.getElementById('btn-close-modal').addEventListener('click', closeModal);
    
    // Закриття по кліку поза вікном
    document.getElementById('editor-modal').addEventListener('click', (e) => {
        if (e.target.id === 'editor-modal') closeModal();
    });

    // Форма
    document.getElementById('record-form').addEventListener('submit', handleFormSave);
    
    // Пошук
    document.getElementById('global-search').addEventListener('input', (e) => {
        filterTableData(e.target.value);
    });
}

// --- 4. ДИСПЕТЧЕР ВІДОБРАЖЕННЯ ---
function renderInterface() {
    const tableSection = document.getElementById('table-view');
    const calcSection = document.getElementById('calculator-view');
    const crudControls = document.getElementById('crud-controls');
    
    const isFormula = activeTab === 'formulas';

    // Оновлення текстових заголовків
    if (isFormula) {
        document.getElementById('view-title').innerText = "Формули та розрахунки";
        document.getElementById('view-subtitle').innerText = "Математичні інструменти агронома";
        document.getElementById('current-bc').innerText = "Формули";
        
        // Перемикання секцій
        tableSection.classList.add('hidden');
        crudControls.classList.add('hidden');
        calcSection.classList.remove('hidden');
        
        renderCalculatorEngine();
    } else {
        const dbInfo = AGRO_DB[activeTab];
        document.getElementById('view-title').innerText = dbInfo.title;
        document.getElementById('view-subtitle').innerText = dbInfo.desc;
        document.getElementById('current-bc').innerText = dbInfo.title;
        
        // Перемикання секцій
        calcSection.classList.add('hidden');
        tableSection.classList.remove('hidden');
        crudControls.classList.remove('hidden');
        
        renderTableEngine();
    }
}

// --- 5. ДВИЖОК ТАБЛИЦЬ (CRUD) ---
function renderTableEngine() {
    const section = AGRO_DB[activeTab];
    const thead = document.getElementById('table-head');
    const tbody = document.getElementById('table-body');
    const noData = document.getElementById('no-data');
    const tableEl = document.getElementById('dynamic-table');

    // Генерація заголовків
    thead.innerHTML = `<tr>${section.schema.map(f => `<th>${f.label}</th>`).join('')}<th>Дії</th></tr>`;

    // Перевірка наявності даних
    if (section.data.length === 0) {
        tableEl.classList.add('hidden');
        noData.classList.remove('hidden');
    } else {
        noData.classList.add('hidden');
        tableEl.classList.remove('hidden');
        
        // Генерація рядків
        tbody.innerHTML = section.data.map(row => {
            const cells = section.schema.map(f => {
                let val = row[f.id] || '-';
                
                // Стилізація специфічних полів (наприклад, роль)
                if (f.id === 'role') {
                    const badgeClass = `badge-${val.toLowerCase()}`;
                    val = `<span class="badge ${badgeClass}">${val}</span>`;
                }
                
                return `<td>${val}</td>`;
            }).join('');

            return `
                <tr class="data-row" data-id="${row.id}">
                    ${cells}
                    <td>
                        <div class="action-btns">
                            <button class="btn-edit" onclick="editRecord(${row.id})" title="Редагувати"><i class="fas fa-pen"></i></button>
                            <button class="btn-del" onclick="deleteRecord(${row.id})" title="Видалити"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }
}

// --- 6. УПРАВЛІННЯ ФОРМАМИ ---
function openModal(editData = null) {
    isEditing = !!editData;
    currentEditId = editData ? editData.id : null;
    
    document.getElementById('modal-title').innerText = isEditing ? "Редагування запису" : "Створення запису";
    
    const container = document.getElementById('form-fields-container');
    const schema = AGRO_DB[activeTab].schema;
    
    container.innerHTML = schema.map(f => {
        const val = editData ? editData[f.id] : '';
        const isFullWidth = f.type === 'text' && f.label.length > 15;
        
        let inputHtml = '';
        
        if (f.pk && !isEditing) {
            // Авто-генерація ID
            const newId = AGRO_DB[activeTab].data.length > 0 ? Math.max(...AGRO_DB[activeTab].data.map(d => d.id)) + 1 : 1;
            inputHtml = `<input type="number" name="${f.id}" value="${newId}" readonly>`;
        } else if (f.type === 'select') {
            inputHtml = `<select name="${f.id}" required>
                <option value="" disabled ${!val ? 'selected' : ''}>Оберіть...</option>
                ${f.options.map(o => `<option value="${o}" ${val === o ? 'selected' : ''}>${o}</option>`).join('')}
            </select>`;
        } else {
            inputHtml = `<input type="${f.type}" name="${f.id}" value="${val}" ${f.pk ? 'readonly' : 'required'}>`;
        }

        return `
            <div class="form-group ${isFullWidth ? 'full-width' : ''}">
                <label>${f.label} ${!f.pk ? '<span style="color:var(--danger)">*</span>' : ''}</label>
                ${inputHtml}
            </div>
        `;
    }).join('');

    document.getElementById('editor-modal').style.display = 'block';
}

function closeModal() {
    document.getElementById('editor-modal').style.display = 'none';
    document.getElementById('record-form').reset();
}

function handleFormSave(e) {
    e.preventDefault();
    const fd = new FormData(e.target);
    const newObj = {};
    const schema = AGRO_DB[activeTab].schema;

    // Парсинг даних з форми згідно зі схемою
    fd.forEach((value, key) => {
        const fieldDef = schema.find(s => s.id === key);
        if (fieldDef && fieldDef.type === 'number') {
            newObj[key] = parseFloat(value) || 0;
        } else {
            newObj[key] = value;
        }
    });

fetch(`/data/${activeTab}`, {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify(newObj)
})
.then(res => res.json())
.then(data => {
    showToast("Запись добавлена в БД", "success");
    loadTable(activeTab); // перезагрузка таблицы
    closeModal();
});

    renderTableEngine();
    closeModal();
}

function deleteRecord(id) {
    if (confirm("Увага! Дія незворотня. Видалити цей запис?")) {
        AGRO_DB[activeTab].data = AGRO_DB[activeTab].data.filter(d => d.id !== id);
        renderTableEngine();
        showToast("Запис видалено", "danger");
    }
}

function editRecord(id) {
    const record = AGRO_DB[activeTab].data.find(d => d.id === id);
    if (record) openModal(record);
}

// --- 7. ДВИЖОК РОЗРАХУНКІВ (КАЛЬКУЛЯТОРИ) ---
function renderCalculatorEngine() {
    const cont = document.getElementById('calculator-view');
    cont.innerHTML = `
        <div class="calc-grid">
            <div class="calc-card">
                <div class="calc-header">
                    <i class="fas fa-seedling"></i>
                    <h3>Потреба у посівному матеріалі</h3>
                </div>
                <div class="formula-box">Насіння (т) = Площа (га) × Норма (кг/га) / 1000</div>
                <div class="calc-body">
                    <div class="calc-input-group">
                        <label>Загальна площа поля (га)</label>
                        <input type="number" id="calc-seed-area" placeholder="Наприклад: 120" oninput="runSeedCalc()">
                    </div>
                    <div class="calc-input-group">
                        <label>Норма висіву (кг/га)</label>
                        <input type="number" id="calc-seed-rate" placeholder="Наприклад: 220" oninput="runSeedCalc()">
                    </div>
                    <div class="calc-result">
                        <span class="calc-result-label">Результат:</span>
                        <span class="calc-result-value" id="calc-seed-res">0.00 <small>т</small></span>
                    </div>
                </div>
            </div>

            <div class="calc-card">
                <div class="calc-header">
                    <i class="fas fa-vial"></i>
                    <h3>Розрахунок діючої речовини (ДР)</h3>
                </div>
                <div class="formula-box">ДР (кг) = Фіз. вага (кг) × % Вмісту / 100</div>
                <div class="calc-body">
                    <div class="calc-input-group">
                        <label>Фізична вага добрива (кг)</label>
                        <input type="number" id="calc-fert-weight" placeholder="Наприклад: 500" oninput="runFertCalc()">
                    </div>
                    <div class="calc-input-group">
                        <label>Вміст елементу (відсоток %)</label>
                        <input type="number" id="calc-fert-pct" placeholder="Наприклад: 46 (для Карбаміду)" oninput="runFertCalc()">
                    </div>
                    <div class="calc-result">
                        <span class="calc-result-label">Отримано ДР:</span>
                        <span class="calc-result-value" id="calc-fert-res">0.00 <small>кг</small></span>
                    </div>
                </div>
            </div>

            <div class="calc-card">
                <div class="calc-header">
                    <i class="fas fa-chart-pie"></i>
                    <h3>Прогноз виручки з поля</h3>
                </div>
                <div class="formula-box">Дохід = Площа × Врожайність(т) × Ціна</div>
                <div class="calc-body">
                    <div class="calc-input-group">
                        <label>Очікувана врожайність (т/га)</label>
                        <input type="number" id="calc-eco-yield" placeholder="Наприклад: 6.5" oninput="runEcoCalc()">
                    </div>
                    <div class="calc-input-group">
                        <label>Ціна реалізації (грн/т)</label>
                        <input type="number" id="calc-eco-price" placeholder="Наприклад: 8000" oninput="runEcoCalc()">
                    </div>
                    <div class="calc-result">
                        <span class="calc-result-label">Прогноз доходу:</span>
                        <span class="calc-result-value" id="calc-eco-res">0 <small>₴/га</small></span>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Логіка калькуляторів
function runSeedCalc() {
    const area = parseFloat(document.getElementById('calc-seed-area').value) || 0;
    const rate = parseFloat(document.getElementById('calc-seed-rate').value) || 0;
    document.getElementById('calc-seed-res').innerHTML = ((area * rate) / 1000).toFixed(2) + ' <small>т</small>';
}

function runFertCalc() {
    const weight = parseFloat(document.getElementById('calc-fert-weight').value) || 0;
    const pct = parseFloat(document.getElementById('calc-fert-pct').value) || 0;
    document.getElementById('calc-fert-res').innerHTML = ((weight * pct) / 100).toFixed(2) + ' <small>кг</small>';
}

function runEcoCalc() {
    const yld = parseFloat(document.getElementById('calc-eco-yield').value) || 0;
    const price = parseFloat(document.getElementById('calc-eco-price').value) || 0;
    // Показуємо дохід на 1 гектар (якщо потрібно на все поле, треба додати поле Площа)
    const res = yld * price;
    document.getElementById('calc-eco-res').innerHTML = res.toLocaleString() + ' <small>₴/га</small>';
}

// --- 8. УТИЛІТИ ТА ДОПОМІЖНІ ФУНКЦІЇ ---

function filterTableData(query) {
    if (activeTab === 'formulas') return;
    
    const q = query.toLowerCase();
    const rows = document.querySelectorAll('.data-row');
    let hasVisible = false;
    
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        if (text.includes(q)) {
            row.style.display = '';
            hasVisible = true;
        } else {
            row.style.display = 'none';
        }
    });

    const noDataObj = document.getElementById('no-data');
    const tableEl = document.getElementById('dynamic-table');
    
    if (!hasVisible && rows.length > 0) {
        noDataObj.querySelector('h3').innerText = "Записів не знайдено";
        noDataObj.querySelector('p').innerText = "Спробуйте змінити критерії пошуку";
        noDataObj.querySelector('.empty-state-btn').style.display = 'none';
        noDataObj.classList.remove('hidden');
        tableEl.classList.add('hidden');
    } else if (hasVisible) {
        noDataObj.classList.add('hidden');
        tableEl.classList.remove('hidden');
    }
}

function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast ${type === 'danger' ? 'toast-danger' : ''}`;
    
    let iconClass = 'fa-info-circle';
    if (type === 'success') iconClass = 'fa-check-circle';
    if (type === 'danger') iconClass = 'fa-exclamation-triangle';

    toast.innerHTML = `<i class="fas ${iconClass}"></i> <div>${message}</div>`;
    
    container.appendChild(toast);

    // Авто-видалення через 4 секунди
    setTimeout(() => {
        toast.style.animation = 'fadeOut 0.4s forwards';
        setTimeout(() => toast.remove(), 400);
    }, 4000);
}

function exportCurrentData() {
    const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(AGRO_DB[activeTab].data, null, 2));
    const dlAnchorElem = document.createElement('a');
    dlAnchorElem.setAttribute("href", dataStr);
    dlAnchorElem.setAttribute("download", `agro_${activeTab}_export.json`);
    document.body.appendChild(dlAnchorElem);
    dlAnchorElem.click();
    dlAnchorElem.remove();
    showToast("Дані успішно експортовано", "success");
}
// ===== ПРОВЕРКА ДАННЫХ =====
if (!window.dataMap) {
    console.error('dataMap не найден! Проверь Blade');
}

// ===== ТЕКУЩАЯ ТАБЛИЦА =====
let currentTable = 'users';

// ===== КЛИК ПО МЕНЮ =====
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function (e) {
        e.preventDefault();

        const target = this.dataset.target;

        activeTab = target;
        currentTable = target;

        renderInterface();
        loadTable(target);
    });
});

// ===== ЗАГРУЗКА ТАБЛИЦЫ =====
function loadTable(key) {
    fetch(`/data/${key}`)
        .then(res => res.json())
        .then(data => {

            const thead = document.getElementById('table-head');
            const tbody = document.getElementById('table-body');
            const noData = document.getElementById('no-data');

            thead.innerHTML = '';
            tbody.innerHTML = '';

            if (!Array.isArray(data) || data.length === 0) {
                noData.classList.remove('hidden');
                return;
            }

            noData.classList.add('hidden');

            const columns = Object.keys(data[0]);

            thead.innerHTML =
                '<tr>' + columns.map(c => `<th>${c}</th>`).join('') + '</tr>';

            tbody.innerHTML = data.map(row =>
                '<tr>' +
                columns.map(col => `<td>${row[col] ?? '-'}</td>`).join('') +
                '</tr>'
            ).join('');
        });
}

// helper
function showEmpty() {
    document.getElementById('no-data').classList.remove('hidden');
}

// ===== КРАСИВЫЕ НАЗВАНИЯ =====
function formatHeader(text) {
    return text
        .replace(/_/g, ' ')
        .replace(/\b\w/g, l => l.toUpperCase());
}

// ===== ПОИСК =====
document.getElementById('global-search').addEventListener('input', function () {
    const value = this.value.toLowerCase();
    document.querySelectorAll('#table-body tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
    });
});

// ===== ЭКСПОРТ =====
function exportCurrentData() {
    const data = window.dataMap[currentTable] || [];

    const blob = new Blob([JSON.stringify(data, null, 2)], {
        type: 'application/json'
    });

    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = currentTable + '.json';
    a.click();
}

// ===== ГЛАВНЫЙ ЗАПУСК =====

