// js/profile.js — полная версия

document.addEventListener('DOMContentLoaded', function() {
    loadProfile();
});

async function loadProfile() {
    try {
        const response = await fetch('api/check_auth.php');
        const result = await response.json();

        if (!result.authenticated) {
            window.location.href = 'login.html';
            return;
        }

        // ===== ЗАПОЛНЯЕМ ДАННЫЕ ПОЛЬЗОВАТЕЛЯ =====
        const user = result.user;

        document.getElementById('userName').textContent = user.name || 'Пользователь';
        document.getElementById('userEmail').textContent = user.email || '';

        // Инициалы для аватарки
        const nameParts = user.name ? user.name.split(' ') : ['П'];
        const initials = nameParts.map(n => n[0]).join('');
        document.getElementById('userAvatar').textContent = initials || 'П';

        // Заполняем настройки (если есть)
        const settingsName = document.getElementById('settings_name');
        const settingsLastname = document.getElementById('settings_lastname');
        const settingsPhone = document.getElementById('settings_phone');

        if (settingsName) {
            const parts = user.name ? user.name.split(' ') : ['', ''];
            settingsName.value = parts[0] || '';
            if (settingsLastname) settingsLastname.value = parts.slice(1).join(' ') || '';
        }
        if (settingsPhone) settingsPhone.value = user.phone || '';

        // ===== ЗАГРУЖАЕМ ЗАНЯТИЯ И АБОНЕМЕНТ =====
        loadProfileData();

    } catch (error) {
        console.error('Ошибка загрузки профиля:', error);
        window.location.href = 'login.html';
    }
}

async function loadProfileData() {
    try {
        const response = await fetch('api/profile.php');
        const result = await response.json();

        if (result.success) {
            renderBookings(result.bookings);
            renderSubscription(result.subscription);
        }
    } catch (error) {
        console.error('Ошибка загрузки данных:', error);
    }
}

function renderBookings(bookings) {
    const container = document.getElementById('classesList');
    if (!container) return;

    if (!bookings || bookings.length === 0) {
        container.innerHTML = `
            <div style="text-align:center; padding:30px; color:#888;">
                <p>У вас нет записей на занятия</p>
                <a href="index.html" class="btn-book" style="display:inline-block; margin-top:10px;">Записаться</a>
            </div>
        `;
        return;
    }

    container.innerHTML = '';
    bookings.forEach(booking => {
        const isActive = booking.status === 'confirmed';
        const div = document.createElement('div');
        div.className = `class-card ${!isActive ? 'cancelled' : ''}`;

        const date = new Date(booking.date);
        const formattedDate = date.toLocaleDateString('ru-RU', { day: '2-digit', month: '2-digit', year: 'numeric' });

        div.innerHTML = `
            <div class="class-info">
                <span class="class-name">${booking.name}</span>
                <span class="class-direction">${booking.direction_name || 'Занятие'}</span>
                <span class="class-instructor">${booking.instructor_name}</span>
                <span class="class-date">${formattedDate}, ${booking.start_time.substring(0, 5)}</span>
            </div>
            <div class="class-actions">
                ${isActive 
                    ? `<button class="btn-cancel" data-booking-id="${booking.bookings_id}">Отменить</button>`
                    : `<span class="badge-cancelled">❌ Отменено</span>`
                }
            </div>
        `;
        container.appendChild(div);
    });
}

function renderSubscription(subscription) {
    const container = document.getElementById('subscriptionContent');
    if (!container) return;

    if (!subscription) {
        container.innerHTML = `
            <div style="text-align:center; padding:20px; color:#888;">
                <p>У вас нет активного абонемента</p>
                <a href="pricing.html" class="btn-renew" style="display:inline-block; margin-top:10px;">Купить абонемент</a>
            </div>
        `;
        return;
    }

    const isActive = subscription.is_active == 1 && new Date(subscription.end_date) > new Date();

    container.innerHTML = `
        <div class="subscription-header">
            <h3>${subscription.name}</h3>
            <span class="subscription-status ${isActive ? 'active' : 'expired'}">
                ${isActive ? 'Активен' : ' Истёк'}
            </span>
        </div>
        <div class="subscription-info">
            <div class="sub-item">
                <span class="label">Осталось занятий</span>
                <span class="value">${subscription.visits_left}</span>
            </div>
            <div class="sub-item">
                <span class="label">Действует до</span>
                <span class="value">${formatDate(subscription.end_date)}</span>
            </div>
        </div>
        <a href="pricing.html" class="btn-renew">Продлить абонемент</a>
    `;
}
// ===== ПЕРЕКЛЮЧЕНИЕ ВКЛАДОК =====
document.querySelectorAll('.nav-item[data-tab]').forEach(btn => {
    btn.addEventListener('click', function() {
        // Убираем активный класс у всех кнопок
        document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        // Скрываем все вкладки
        document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));

        // Показываем нужную вкладку
        const target = document.getElementById('tab-' + this.dataset.tab);
        if (target) target.classList.add('active');
    });
});

// ===== ОТМЕНА ЗАПИСИ =====
document.addEventListener('click', async function(e) {
    const cancelBtn = e.target.closest('.btn-cancel');
    if (!cancelBtn) return;

    const bookingId = cancelBtn.dataset.bookingId;
    if (!bookingId) {
        alert('Ошибка: не удалось определить запись');
        return;
    }

    if (!confirm('Вы уверены, что хотите отменить запись?')) return;

    const originalText = cancelBtn.textContent;
    cancelBtn.textContent = 'Отмена...';
    cancelBtn.disabled = true;

    try {
        const response = await fetch('api/cancel_booking.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ booking_id: bookingId })
        });

        const result = await response.json();

        if (result.success) {
            alert('✅ ' + result.message);
            const card = cancelBtn.closest('.class-card');
            if (card) {
                card.classList.add('cancelled');
                const actions = card.querySelector('.class-actions');
                actions.innerHTML = '<span class="badge-cancelled">❌ Отменено</span>';
            }
        } else {
            alert('❌ ' + result.message);
            cancelBtn.textContent = originalText;
            cancelBtn.disabled = false;
        }
    } catch (error) {
        alert('❌ Ошибка соединения с сервером');
        cancelBtn.textContent = originalText;
        cancelBtn.disabled = false;
    }
});

// ===== ФОРМАТИРОВАНИЕ ДАТЫ =====
function formatDate(dateStr) {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    return date.toLocaleDateString('ru-RU', { 
        day: '2-digit', 
        month: '2-digit', 
        year: 'numeric' 
    });
}