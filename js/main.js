// =============================================
// js/main.js — полная версия
// =============================================

// ===== ДАННЫЕ РАСПИСАНИЯ =====
const scheduleData = [
    // js/main.js — исправленные class_id

    {
        class_id: 4,   // ← было 1
        day: 'Понедельник',
        name: 'Утренняя хатха йога',
        direction: 'Йога',
        instructor: 'Амелия Нестерова',
        start_time: '08:00',
        duration: '90 мин',
        booked: 5,
        max_capacity: 15,
        level: 'Все уровни'
    },
    {
        class_id: 5,   // ← было 2
        day: 'Понедельник',
        name: 'Пилатес для начинающих',
        direction: 'Пилатес',
        instructor: 'Кристина Степанян',
        start_time: '10:00',
        duration: '60 мин',
        booked: 8,
        max_capacity: 15,
        level: 'Начинающий'
    },
    {
        class_id: 6,   // ← было 3
        day: 'Вторник',
        name: 'Стретчинг спины',
        direction: 'Стретчинг',
        instructor: 'Дарья Елизарова',
        start_time: '12:00',
        duration: '60 мин',
        booked: 2,
        max_capacity: 10,
        level: 'Средний'
    },
    // ... остальные занятия с class_id 7, 8, 9, 10 и т.д.

    {
        class_id: 12,
        day: 'Вторник',
        name: 'Вечерняя аштанга йога',
        direction: 'Йога',
        instructor: 'Амелия Нестерова',
        start_time: '18:30',
        duration: '75 мин',
        booked: 3,
        max_capacity: 12,
        level: 'Продвинутый'
    },
    {
        class_id: 13,
        day: 'Среда',
        name: 'Виньяса флоу',
        direction: 'Йога',
        instructor: 'Елена Сидорова',
        start_time: '18:00',
        duration: '75 мин',
        booked: 8,
        max_capacity: 20,
        level: 'Средний'
    },
    {
        class_id: 14,
        day: 'Среда',
        name: 'Вечерний стретчинг',
        direction: 'Стретчинг',
        instructor: 'Дарья Елизарова',
        start_time: '20:00',
        duration: '60 мин',
        booked: 6,
        max_capacity: 15,
        level: 'Все уровни'
    },
    {
        class_id: 15,
        day: 'Суббота',
        name: 'Йога для спины',
        direction: 'Йога',
        instructor: 'Амелия Нестерова',
        start_time: '11:00',
        duration: '75 мин',
        booked: 4,
        max_capacity: 12,
        level: 'Все уровни'
    },
    {
        class_id: 16,
        day: 'Воскресенье',
        name: 'Релакс-йога',
        direction: 'Йога',
        instructor: 'Елена Сидорова',
        start_time: '17:00',
        duration: '60 мин',
        booked: 6,
        max_capacity: 10,
        level: 'Все уровни'
    }
];

// ===== ФУНКЦИЯ РЕНДЕРИНГА =====
function renderSchedule(dayFilter = 'all') {
    const grid = document.getElementById('scheduleGrid');
    if (!grid) {
        console.error('Контейнер scheduleGrid не найден!');
        return;
    }

    grid.innerHTML = '';

    const filtered = dayFilter === 'all'
        ? scheduleData
        : scheduleData.filter(item => item.day === dayFilter);

    if (filtered.length === 0) {
        grid.innerHTML = `
            <p style="grid-column:1/-1; text-align:center; color:#888; padding:30px 0;">
                Нет занятий в этот день
            </p>
        `;
        return;
    }

    filtered.forEach(item => {
        const free = item.max_capacity - item.booked;
        const isFull = free <= 0;

        const card = document.createElement('div');
        card.className = 'schedule-card';
        card.innerHTML = `
            <div class="day">${item.day}</div>
            <div class="class-name">${item.name}</div>
            <div class="direction">${item.direction || 'Занятие'}</div>
            <div class="instructor"><strong>${item.instructor}</strong></div>
            <div class="meta-row">
                <span>${item.start_time}</span>
                <span>${item.duration}</span>
            </div>
            <div class="spots">
                <span class="${isFull ? 'full' : 'free'}">
                    Осталось мест: ${free} из ${item.max_capacity}
                </span>
            </div>
            <div class="level">${item.level || 'Все уровни'}</div>
            <button class="btn-book ${isFull ? 'disabled' : ''}" 
                    data-class-id="${item.class_id}" 
                    ${isFull ? 'disabled' : ''}>
                ${isFull ? 'Мест нет' : 'Записаться'}
            </button>
        `;
        grid.appendChild(card);
    });
}

// ===== ИНИЦИАЛИЗАЦИЯ =====
document.addEventListener('DOMContentLoaded', function() {
    renderSchedule('all');

    // ===== ФИЛЬТРЫ ПО ДНЯМ =====
    const filters = document.querySelectorAll('.filter-btn');
    filters.forEach(btn => {
        btn.addEventListener('click', function() {
            filters.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const day = this.dataset.day || this.textContent.trim();
            renderSchedule(day === 'Все дни' || day === 'all' ? 'all' : day);
        });
    });
});

// ===== ОБРАБОТЧИК КНОПКИ "ЗАПИСАТЬСЯ" =====
document.addEventListener('click', async function(e) {
    const bookBtn = e.target.closest('.btn-book');
    if (!bookBtn) return;
    if (bookBtn.disabled || bookBtn.classList.contains('disabled')) return;

    const classId = bookBtn.dataset.classId;
    if (!classId) {
        console.error('Нет data-class-id у кнопки');
        alert('Ошибка: не удалось определить занятие');
        return;
    }

    // Проверка авторизации
    try {
        const authCheck = await fetch('api/check_auth.php');
        const authResult = await authCheck.json();

        if (!authResult.authenticated) {
            alert('Для записи необходимо авторизоваться');
            window.location.href = 'login.html';
            return;
        }
    } catch (error) {
        alert('Ошибка проверки авторизации');
        return;
    }

    const originalText = bookBtn.textContent;
    bookBtn.textContent = 'Запись...';
    bookBtn.disabled = true;

    try {
        const response = await fetch('api/book_class.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ class_id: classId })
        });

        const result = await response.json();

        if (result.success) {
            alert('✅ ' + result.message);
            
            // Обновляем количество мест
            const card = bookBtn.closest('.schedule-card');
            const spotsEl = card.querySelector('.spots .free');
            if (spotsEl) {
                const left = result.spots_left;
                const max = result.max_capacity;
                spotsEl.textContent = `Осталось мест: ${left} из ${max}`;
                if (left <= 0) {
                    spotsEl.className = 'full';
                    bookBtn.textContent = 'Мест нет';
                    bookBtn.disabled = true;
                } else {
                    bookBtn.textContent = 'Записаться';
                    bookBtn.disabled = false;
                }
            }
        } else {
            alert('❌ ' + result.message);
            bookBtn.textContent = originalText;
            bookBtn.disabled = false;
        }
    } catch (error) {
        alert('❌ Ошибка соединения с сервером');
        bookBtn.textContent = originalText;
        bookBtn.disabled = false;
    }
});