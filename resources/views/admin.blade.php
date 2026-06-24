<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AgroDataSync - Комплексна система управління агропідприємством">
    <title>Agro| Панель Управління</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <!-- ↓ Адаптивний шар — підключається ПІСЛЯ style.css -->
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	
<script>
window.dataMap = {
    users: @json(isset($users) ? $users : null),
    farms: @json(isset($farms) ? $farms : null),
    fields: @json(isset($fields) ? $fields : null),
    field_crops: @json(isset($fieldCrops) ? $fieldCrops : null),
    crops: @json(isset($crops) ? $crops : null),
    machinery: @json(isset($machinery) ? $machinery : null),
    operations: @json(isset($operations) ? $operations : null),
    harvest: @json(isset($harvest) ? $harvest : null),
    inventory: @json(isset($inventory) ? $inventory : null),
    maintenance: @json(isset($maintenance) ? $maintenance : null),
    observations: @json(isset($observations) ? $observations : null),
    op_inputs: @json(isset($operationInputs) ? $operationInputs : null),
    inv_trans: @json(isset($inventoryTransactions) ? $inventoryTransactions : null)
};

</script>
</head>
<body>
    <div id="toast-container" class="toast-container"></div>

    <!-- Overlay для закриття сайдбару кліком поза ним (mobile) -->
    <div class="sidebar-overlay" id="sidebar-overlay" aria-hidden="true"></div>

    <div class="app-layout">
        <aside class="sidebar" id="sidebar" role="navigation" aria-label="Головне меню">
            <div class="brand">
                <i class="fas fa-microchip"></i>
                <span>AgroData<span>Sync</span></span>
            </div>
            
            <div class="nav-scroll">
                <nav class="main-nav">
                    <div class="nav-label">Основне управління</div>
                    <ul>
                        <li class="nav-link active" data-target="users">
                            <i class="fas fa-users-cog"></i> <span> Користувачі</span>
                        </li>
                        <li class="nav-link" data-target="farms">
                            <i class="fas fa-industry"></i> <span> Ферми</span>
                        </li>
                        <li class="nav-link" data-target="fields">
                            <i class="fas fa-vector-square"></i> <span> Поля</span>
                        </li>
                        <li class="nav-link" data-target="boundaries">
                            <i class="fas fa-draw-polygon"></i> <span> Межі полів</span>
                        </li>
                        <li class="nav-link" data-target="crops">
                            <i class="fas fa-seedling"></i> <span> Культури</span>
                        </li>
                    </ul>

                    <div class="nav-label">Аналітика та Розрахунки</div>
                    <ul>
                        <li class="nav-link highlight-link" data-target="formulas">
                            <i class="fas fa-calculator"></i> <span>Формули та розрахунки</span>
                        </li>
                        <li class="nav-link" data-target="observations">
                            <i class="fas fa-microscope"></i> <span> Спостереження</span>
                        </li>
                    </ul>

                    <div class="nav-label">Виробничий цикл</div>
                    <ul>
                        <li class="nav-link" data-target="field_crops">
                            <i class="fas fa-history"></i> <span> Історія культур</span>
                        </li>
                        <li class="nav-link" data-target="operations">
                            <i class="fas fa-tools"></i> <span> Операції</span>
                        </li>
                        <li class="nav-link" data-target="op_inputs">
                            <i class="fas fa-vial"></i> <span> Розхідники</span>
                        </li>
                    </ul>

                    <div class="nav-label">Техніка та Склад</div>
                    <ul>
                        <li class="nav-link" data-target="machinery">
                            <i class="fas fa-truck-monster"></i> <span> Техніка</span>
                        </li>
                        <li class="nav-link" data-target="maintenance">
                            <i class="fas fa-oil-can"></i> <span> ТО Техніки</span>
                        </li>
                        <li class="nav-link" data-target="inventory">
                            <i class="fas fa-boxes-stacked"></i> <span> Склад</span>
                        </li>
                        <li class="nav-link" data-target="inv_trans">
                            <i class="fas fa-exchange-alt"></i> <span>  Рух товарів</span>
                        </li>
                        <li class="nav-link" data-target="harvest">
                            <i class="fas fa-wheat-awn"></i> <span> Урожай</span>
                        </li>
                    </ul>
                </nav>
            </div>
            
            <div class="sidebar-footer">
                <p>AgroDataSync</p>
                <p>&copy; 2026 Всі права захищено</p>
            </div>
        </aside>

        <main class="workspace">
            <header class="top-nav">
                <!-- ↓ Бургер-кнопка (видима тільки на мобільних) -->
                <button
                  class="burger-btn"
                  id="burger-btn"
                  aria-label="Відкрити меню"
                  aria-expanded="false"
                  aria-controls="sidebar"
                >
                  <span class="burger-icon" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                  </span>
                </button>

                <div class="breadcrumb">
                    <span id="root-bc">Система</span> / <span id="current-bc" class="current-path">Користувачі</span>
                </div>
                
                <div class="actions">
                    <div class="search-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" id="global-search" placeholder="Пошук у поточній таблиці..." autocomplete="off">
                    </div>
                </div>
            </header>

            <div class="view-content">
                <div class="view-header" id="dynamic-header-area">
                    <div class="title-group">
                        <h1 id="view-title">Користувачі</h1>
                        <p id="view-subtitle">Перегляд та редагування записів бази даних</p>
                    </div>
                    <div class="view-controls" id="crud-controls">
                        <button class="btn-outline" onclick="exportCurrentData()" title="Експорт у JSON">
                            <i class="fas fa-file-export"></i> Експорт
                        </button>
                        <button class="btn-main" id="btn-create-record">
                            <i class="fas fa-plus-circle"></i> Створити запис
                        </button>
                    </div>
                </div>

                <div id="calculator-view" class="view-section hidden">
                </div>

                <div class="table-wrapper card view-section" id="table-view">
                    <div class="table-scroll-container">
                        <table id="dynamic-table">
                            <thead id="table-head"></thead>
                            <tbody id="table-body"></tbody>
                        </table>
                    </div>
                    <div id="no-data" class="empty-state hidden">
                        <div class="empty-state-icon">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <h3>Немає даних для відображення</h3>
                        <p>У цьому розділі ще не створено жодного запису.</p>
                        <button class="btn-outline empty-state-btn" onclick="document.getElementById('btn-create-record').click()">
                            Створити перший запис
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="editor-modal" class="modal">
        <div class="modal-dialog">
            <div class="modal-content">
                                  @if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
                    @endif
                    <form id="record-form">
                          @csrf
                    <div class="modal-header">
                        <div class="modal-title-wrapper">
                            <i class="fas fa-edit"></i>
                            <h3 id="modal-title">Новий запис</h3>
                        </div>
                        <button type="button" class="close-btn" aria-label="Закрити">&times;</button>
                    </div>
  
                    <div class="modal-body">
                        <div id="form-fields-container" class="grid-form"></div>
                        
                        <div class="form-info-alert">
                            <i class="fas fa-info-circle"></i>
                            <p>Поля, позначені зірочкою (*), є обов'язковими для заповнення. Переконайтеся в правильності введених даних перед збереженням.</p>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-ghost" id="btn-close-modal">Відміна</button>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Зберегти дані
                        </button>
                    </div>
        
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}">

    <!-- ↓ Burger menu logic — додається після script.js -->
    
    (function () {
        'use strict';

        const burgerBtn = document.getElementById('burger-btn');
        const overlay   = document.getElementById('sidebar-overlay');
        const body      = document.body;

        if (!burgerBtn) return;

        /** Відкрити сайдбар */
        function openSidebar() {
            body.classList.add('sidebar-open');
            burgerBtn.setAttribute('aria-expanded', 'true');
            burgerBtn.setAttribute('aria-label', 'Закрити меню');
        }

        /** Закрити сайдбар */
        function closeSidebar() {
            body.classList.remove('sidebar-open');
            burgerBtn.setAttribute('aria-expanded', 'false');
            burgerBtn.setAttribute('aria-label', 'Відкрити меню');
        }

        // Кнопка бургер
        burgerBtn.addEventListener('click', function () {
            body.classList.contains('sidebar-open') ? closeSidebar() : openSidebar();
        });

        // Клік по overlay — CSS вже вимикає pointer-events коли він прихований,
        // тому цей listener спрацьовує ТІЛЬКИ коли overlay видимий
        if (overlay) {
            overlay.addEventListener('click', closeSidebar);
        }

        // Клік по nav-link на мобільному — автоматично закриває меню
        document.querySelectorAll('.nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 768) closeSidebar();
            });
        });

        // Escape закриває меню
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && body.classList.contains('sidebar-open')) {
                closeSidebar();
            }
        });

        // При зміні розміру — знімаємо стан якщо перейшли на десктоп
        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) closeSidebar();
        });
    })();
    </script>
</body>
</html>
