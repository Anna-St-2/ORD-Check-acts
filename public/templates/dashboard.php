<?php
// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . $base_path . '/login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Дашборд - ORD Check-Acts</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base_path ?>/assets/css/style.css">
</head>

<body>
    <div class="dashboard-wrapper">
        <!-- Боковая панель -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon">
                    <i class="fas fa-check-double"></i>
                </div>
                <div class="brand-text">ORD<span>Check</span></div>
            </div>

            <ul class="sidebar-nav">
                <li>
                    <a href="<?= $base_path ?>/dashboard" class="active">
                        <span class="nav-icon"><i class="fas fa-th-large"></i></span>
                        Дашборд
                    </a>
                </li>
                <!-- <li>
                    <a href="#new-check-section"
                        onclick="document.getElementById('new-check-section').scrollIntoView({behavior:'smooth'})">
                        <span class="nav-icon"><i class="fas fa-plus-circle"></i></span>
                        Новая проверка
                    </a>
                </li> -->
                <!-- <li>
                    <a href="#history-section"
                        onclick="document.getElementById('history-section').scrollIntoView({behavior:'smooth'})">
                        <span class="nav-icon"><i class="fas fa-history"></i></span>
                        История проверок
                    </a>
                </li> -->
                <li>
                    <a href="<?= $base_path ?>/impressions">
                        <span class="nav-icon"><i class="fas fa-chart-bar"></i></span>
                        Факт. показы
                    </a>
                </li>
                <li>
                    <a href="<?= $base_path ?>/login?action=logout" class="logout">
                        <span class="nav-icon"><i class="fas fa-sign-out-alt"></i></span>
                        Выйти из системы
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Основной контент -->
        <main class="main-content">
            <!-- Шапка -->
            <header class="main-header">
                <div style="display:flex;align-items:center;gap:16px;">
                    <button class="mobile-toggle" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><i class="fas fa-check-circle" style="color:var(--primary-color);"></i> ORD Check-Acts</h1>
                </div>
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1)) ?>
                    </div>
                    <span class="user-name"><?= htmlspecialchars($_SESSION['username'] ?? 'Пользователь') ?></span>
                </div>
            </header>

            <!-- Тело -->
            <div class="main-body">
                <!-- БЛОК ИСТОРИИ ПРОВЕРОК (сверху) -->
                <!-- <div id="history-section" class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-list"></i> История проверок</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Дата</th>
                                        <th>Статус</th>
                                        <th>Файлов</th>
                                    </tr>
                                </thead>
                                <tbody id="historyBody">
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox"
                                                style="font-size:24px;display:block;margin-bottom:8px;"></i>
                                            Нет выполненных проверок
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> -->

                <!-- БЛОК НОВОЙ ПРОВЕРКИ -->
                <div id="new-check-section" class="card" style="margin-top:20pt;">
                    <div class="card-header">
                        <h5><i class="fas fa-upload"></i> Новая проверка</h5>
                    </div>
                    <div class="card-body">
                        <!-- Блок загрузки файла актов (уменьшенный) -->
                        <div class="file-upload-small">
                            <label class="form-label">
                                <i class="fas fa-file-invoice"></i> Файл с Актами
                            </label>
                            <div class="file-upload-wrapper" onclick="document.getElementById('actsFile').click()">
                                <div class="file-icon"><i class="fas fa-file-excel"></i></div>
                                <div class="file-text">
                                    <strong>Выберите файл актов</strong><br>
                                    <span id="actsFileName">Файл не выбран</span>
                                </div>
                                <input type="file" id="actsFile" name="actsFile" accept=".xlsx,.xls,.csv"
                                    style="display:none;" required>
                            </div>
                            <small class="text-muted"><i class="fas fa-info-circle"></i> .xlsx, .xls, .csv</small>
                        </div>

                        <!-- Блок API для получения данных из MonkeyCopilot -->
                        <div class="api-section mt-4">
                            <div class="api-label" style="margin-bottom:12px;">
                                <i class="fas fa-robot"></i>
                                Получение данных из MonkeyCopilot
                            </div>

                            <div class="row g-3 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label">Начало периода</label>
                                    <input type="date" class="form-control" id="periodStart"
                                        value="<?= date('Y-m-01') ?>">
                                </div>
                                <div class="col-md-3" style="margin-top: 1%;">
                                    <label class="form-label">Окончание периода</label>
                                    <input type="date" class="form-control" id="periodEnd" value="<?= date('Y-m-d') ?>">
                                </div>
                                <!-- <div class="col-md-4">
                                    <label class="form-label">Юниты</label>
                                    <div class="dropdown-checkboxes" id="unitDropdown">
                                        <div class="dropdown-toggle" onclick="toggleUnitDropdown()">
                                            <span id="selectedUnitsLabel">Выберите юниты</span>
                                            <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                                        </div>
                                        <div class="dropdown-menu" id="unitDropdownMenu">
                                            <div id="unitCheckboxes"></div>
                                        </div>
                                    </div>
                                </div> -->
                                <div class="col-md-2" style="margin-top: 1%;">
                                    <button class="btn-primary" style="width:100%;padding:10px 16px;font-size:14px;"
                                        onclick="loadData()">
                                        <i class="fas fa-cloud-upload-alt"></i> Загрузить
                                    </button>
                                </div>
                            </div>
                        </div>  

                        <!-- Прогресс загрузки -->
                        <div id="uploadProgress" class="mt-4" style="display: none;">
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                    style="width: 0%"></div>
                            </div>
                            <p class="mt-2 text-muted" id="progressText" style="font-size:14px;">
                                <i class="fas fa-spinner fa-spin"></i> Загрузка данных...
                            </p>
                        </div>

                        <div id="fileStatus" class="mt-3"></div>

                        <!-- Область для отображения таблиц (пока скрыта) -->
                        <!-- <div id="tablesContainer" class="mt-4" style="display: none;">
                            <hr>
                            <h6><i class="fas fa-table"></i> Сравнение данных</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card" style="margin-top:10px;">
                                        <div class="card-header" style="background:#f8f9fa;">
                                            <small><i class="fas fa-file-invoice"></i> Данные из актов</small>
                                        </div>
                                        <div class="card-body" style="padding:10px;">
                                            <div id="actsTable"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card" style="margin-top:10px;">
                                        <div class="card-header" style="background:#f8f9fa;">
                                            <small><i class="fas fa-database"></i> Данные из API (Заказы +
                                                Медиапланы)</small>
                                        </div>
                                        <div class="card-body" style="padding:10px;">
                                            <div id="apiTable"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Наш JS -->
    <script src="<?= $base_path ?>/assets/js/app.js"></script>

    <script>
        // Переключение боковой панели на мобильных
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }

        // Глобальные переменные для состояния
        let isFileUploaded = false;
        let currentFileName = '';

        // ===== 1. АВТОМАТИЧЕСКАЯ ОБРАБОТКА ПРИ ВЫБОРЕ ФАЙЛА =====
        document.getElementById('actsFile').addEventListener('change', function () {
            const fileInput = this;
            const progressDiv = document.getElementById('uploadProgress');
            const progressBar = progressDiv.querySelector('.progress-bar');
            const progressText = document.getElementById('progressText');
            const fileStatus = document.getElementById('fileStatus');

            // Если файл не выбран (нажали Отмена)
            if (!fileInput.files[0]) {
                isFileUploaded = false;
                progressDiv.style.display = 'none';
                fileStatus.innerHTML = '';
                document.getElementById('actsFileName').textContent = 'Файл не выбран';
                return;
            }

            // Отображаем имя файла
            document.getElementById('actsFileName').textContent = fileInput.files[0].name;
            currentFileName = fileInput.files[0].name;

            // Показываем прогресс
            progressDiv.style.display = 'block';
            progressBar.style.width = '50%';
            progressBar.classList.remove('bg-success', 'bg-danger', 'progress-bar-animated');
            progressBar.classList.add('progress-bar-animated');
            progressText.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Чтение файла и поиск дат...';
            fileStatus.innerHTML = '';

            // Отправляем файл на сервер СРАЗУ
            const formData = new FormData();
            formData.append('actsFile', fileInput.files[0]);

            fetch('modules/api/upload_acts.php', {
                method: 'POST',
                body: formData
            })
                .then(r => r.text())
                .then(text => {
                    try {
                        const data = JSON.parse(text);
                        if (data.success) {
                            isFileUploaded = true;
                            progressBar.style.width = '100%';
                            progressBar.classList.remove('progress-bar-animated');
                            progressBar.classList.add('bg-success');
                            progressText.innerHTML = '<i class="fas fa-check-circle" style="color:#10B981;"></i> Файл прочитан! Найдено записей: ' + data.count;

                            // ===== ПОДСТАНОВКА ДАТ =====
                            if (data.minDate && data.maxDate) {
                                document.getElementById('periodStart').value = data.minDate;
                                document.getElementById('periodEnd').value = data.maxDate;
                                progressText.innerHTML += '<br><span style="color:#3b82f6;"><i class="fas fa-calendar-alt"></i> Период выбран автоматически: ' + data.minDate + ' — ' + data.maxDate + '</span>';
                            }
                        } else {
                            isFileUploaded = false;
                            progressBar.classList.remove('progress-bar-animated');
                            progressBar.classList.add('bg-danger');
                            progressText.innerHTML = '<i class="fas fa-times-circle" style="color:#EF4444;"></i> Ошибка: ' + data.error;
                        }
                    } catch (e) {
                        isFileUploaded = false;
                        progressBar.classList.remove('progress-bar-animated');
                        progressBar.classList.add('bg-danger');
                        progressText.innerHTML = '<i class="fas fa-times-circle" style="color:#EF4444;"></i> Ошибка сервера (не JSON)';
                    }
                })
                .catch(err => {
                    isFileUploaded = false;
                    progressBar.classList.remove('progress-bar-animated');
                    progressBar.classList.add('bg-danger');
                    progressText.innerHTML = '<i class="fas fa-times-circle" style="color:#EF4444;"></i> Ошибка соединения';
                });
        });

        // ===== 2. КНОПКА "ЗАГРУЗИТЬ" (ТОЛЬКО API) =====
        function loadData() {
            if (!isFileUploaded) {
                showStatus('error', 'Пожалуйста, сначала выберите файл и дождитесь его обработки');
                return;
            }

            let start = document.getElementById('periodStart').value;
            let end = document.getElementById('periodEnd').value;
            if (!start || !end) {
                showStatus('error', 'Пожалуйста, выберите период');
                return;
            }

            // Собираем выбранные юниты (на случай, если вы вернете их в интерфейс)
            const selectedUnits = [];
            document.querySelectorAll('.unit-checkbox:checked').forEach(function (cb) {
                selectedUnits.push(cb.value);
            });

            // Показываем прогресс
            const progressDiv = document.getElementById('uploadProgress');
            const progressBar = progressDiv.querySelector('.progress-bar');
            const progressText = document.getElementById('progressText');
            progressDiv.style.display = 'block';
            progressBar.style.width = '50%';
            progressBar.classList.remove('bg-success', 'bg-danger', 'progress-bar-animated');
            progressBar.classList.add('progress-bar-animated');
            progressText.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Получаем данные из API...';

            // Вызываем API
            fetch('modules/api/fetch_api_data.php?dateFrom=' + start + '&dateTo=' + end)
                .then(r => r.json())
                .then(apiData => {
                    if (apiData.success) {
                        progressBar.style.width = '100%';
                        progressBar.classList.remove('progress-bar-animated');
                        progressBar.classList.add('bg-success');
                        progressText.innerHTML = '<i class="fas fa-check-circle" style="color:#10B981;"></i> Готово! Данных из API: ' + apiData.count;

                        setTimeout(function () {
                            const params = new URLSearchParams({
                                start: start,
                                end: end,
                                units: selectedUnits.join(','),
                                file: encodeURIComponent(currentFileName)
                            });
                            window.location.href = '<?= $base_path ?>/compare?' + params.toString();
                        }, 1500);
                    } else {
                        progressBar.classList.remove('progress-bar-animated');
                        progressBar.classList.add('bg-danger');
                        progressText.innerHTML = '<i class="fas fa-times-circle" style="color:#EF4444;"></i> Ошибка API: ' + (apiData.error || 'неизвестная');
                    }
                })
                .catch(err => {
                    progressBar.classList.remove('progress-bar-animated');
                    progressBar.classList.add('bg-danger');
                    progressText.innerHTML = '<i class="fas fa-times-circle" style="color:#EF4444;"></i> Ошибка соединения с API';
                });
        }

        // Функция отображения статуса
        function showStatus(type, message) {
            const statusDiv = document.getElementById('fileStatus');
            if (!statusDiv) return;

            const alertClass = type === 'success' ? 'alert-success' :
                type === 'error' ? 'alert-danger' : 'alert-info';
            const icon = type === 'success' ? 'fa-check-circle' :
                type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle';

            statusDiv.innerHTML = `
        <div class="alert ${alertClass}">
            <span class="alert-icon"><i class="fas ${icon}"></i></span>
            ${message}
        </div>
        `;
        }

        // ===== 3. ЮНИТЫ И ПРОВЕРКА ДЛИТЕЛЬНОСТИ ПЕРИОДА =====
        document.addEventListener('DOMContentLoaded', function () {
            // Логика для юнитов (если вы раскомментируете их в HTML, они сразу заработают)
            if (document.getElementById('unitCheckboxes')) {
                renderUnitCheckboxes();
            }

            // Проверка длительности периода
            const startInput = document.getElementById('periodStart');
            const endInput = document.getElementById('periodEnd');

            function checkPeriodLength() {
                if (!startInput.value || !endInput.value) return;

                const start = new Date(startInput.value);
                const end = new Date(endInput.value);

                if (start > end) {
                    alert("Дата начала не может быть позже даты окончания!");
                    endInput.value = startInput.value;
                    return;
                }

                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                if (diffDays > 62) {
                    alert("Период не должен превышать 2 месяца!");
                    const maxDate = new Date(start);
                    maxDate.setMonth(maxDate.getMonth() + 2);
                    endInput.value = maxDate.toISOString().split('T')[0];
                }
            }

            if (startInput && endInput) {
                startInput.addEventListener('change', checkPeriodLength);
                endInput.addEventListener('change', checkPeriodLength);
            }
        });

        // Функции для работы с чекбоксами юнитов (оставлены на будущее)
        function renderUnitCheckboxes() {
            const units = ['Deaz.io', 'HPlatformFull', 'HPlatformSelf', 'Hybe', 'India', 'Indonesia', 'INSEA', 'KidsProject', 'Mapps', 'MetaverseGlobal', 'MetaverseRu', 'Poland', 'Tambov', 'Thailand', 'Trackadero', 'Ukraine', 'Vietnam', 'VoxRussia'];
            const container = document.getElementById('unitCheckboxes');
            if (!container) return;

            let html = `<div class="dropdown-item select-all"><input type="checkbox" id="unit_all" checked><label for="unit_all"><strong>Все юниты</strong></label></div>`;
            units.forEach(unit => {
                const id = 'unit_' + unit.replace(/[\.\-]/g, '_');
                html += `<div class="dropdown-item"><input type="checkbox" id="${id}" value="${unit}" class="unit-checkbox" checked><label for="${id}">${unit}</label></div>`;
            });
            container.innerHTML = html;

            const allCheckbox = document.getElementById('unit_all');
            const unitCheckboxes = document.querySelectorAll('.unit-checkbox');

            if (allCheckbox) {
                allCheckbox.addEventListener('change', function () {
                    const isChecked = this.checked;
                    unitCheckboxes.forEach(cb => cb.checked = isChecked);
                    updateSelectedLabel();
                });
            }

            unitCheckboxes.forEach(cb => {
                cb.addEventListener('change', function () {
                    const allChecked = Array.from(unitCheckboxes).every(c => c.checked);
                    if (allCheckbox) allCheckbox.checked = allChecked;
                    updateSelectedLabel();
                });
            });
            updateSelectedLabel();
        }

        function updateSelectedLabel() {
            const checked = document.querySelectorAll('.unit-checkbox:checked');
            const count = checked.length;
            const total = document.querySelectorAll('.unit-checkbox').length;
            const label = document.getElementById('selectedUnitsLabel');
            if (!label) return;

            if (count === total) {
                label.textContent = 'Все юниты (' + total + ')';
            } else if (count === 0) {
                label.textContent = 'Выберите юниты';
            } else {
                const names = Array.from(checked).slice(0, 3).map(cb => cb.value);
                const remainder = count - 3;
                label.textContent = names.join(', ') + (remainder > 0 ? ` и еще ${remainder}` : '');
            }
        }
    </script>
</body>

</html>