// js/pricing.js — полная версия

document.addEventListener('DOMContentLoaded', function() {
    loadPricing();
});

async function loadPricing() {
    const grid = document.getElementById('pricingGrid');
    if (!grid) return;

    grid.innerHTML = '<p style="grid-column:1/-1; text-align:center; color:#888;">Загрузка тарифов...</p>';

    try {
        const response = await fetch('api/get_pricing.php');
        const result = await response.json();

        console.log('Ответ от сервера:', result);

        if (result.success && result.subscriptions && result.subscriptions.length > 0) {
            renderPricing(result.subscriptions);
        } else {
            grid.innerHTML = '<p style="grid-column:1/-1; text-align:center; color:#B33A3A;">Нет доступных тарифов</p>';
        }
    } catch (error) {
        console.error('Ошибка:', error);
        grid.innerHTML = '<p style="grid-column:1/-1; text-align:center; color:#B33A3A;">Ошибка соединения с сервером</p>';
    }
}

function renderPricing(subscriptions) {
    const grid = document.getElementById('pricingGrid');
    if (!grid) return;

    grid.innerHTML = '';

    subscriptions.forEach(sub => {
        // Определяем популярный тариф
        const isPopular = sub.name === 'Standard' || sub.name === 'Стандарт';
        
        // Определяем тег
        let tag = '';
        if (isPopular) tag = 'Популярный';
        else if (sub.name === 'Light' || sub.name === 'Базовый' || sub.name === 'Для начинающих') tag = 'Для начинающих';
        else if (sub.name === 'Premium') tag = 'Максимум';
        else if (sub.name === 'Unlimited' || sub.name === 'Безлимит') tag = 'Безлимит';

        // Количество занятий
        let visitsText = sub.visits_count > 0 ? sub.visits_count + ' занятий' : 'Безлимит';
        
        // Преимущества
        const features = [
            visitsText + ' в месяц',
            'Хранение коврика',
            'Вода и чай',
            sub.visits_count >= 8 ? 'Скидка 10% на воркшопы' : '',
            sub.validity_days >= 30 ? 'Заморозка ' + (sub.validity_days > 30 ? '14 дней' : '7 дней') : '',
            sub.name === 'Premium' ? 'Приоритетная запись' : '',
            sub.name === 'Unlimited' ? 'Все направления' : ''
        ].filter(f => f);

        const card = document.createElement('div');
        card.className = `pricing-card ${isPopular ? 'popular' : ''}`;
        card.innerHTML = `
            ${isPopular ? '<div class="badge">Популярный</div>' : ''}
            <div class="tag">${tag}</div>
            <h3>${sub.name}</h3>
            <div class="price">
                ${Number(sub.price).toLocaleString()} <span>₽ / месяц</span>
            </div>
            <p class="description">${sub.description || 'Оптимальный выбор для регулярной практики'}</p>
            <ul class="features">
                ${features.map(f => `<li>${f}</li>`).join('')}
            </ul>
            <button class="btn-pricing" data-subscription-id="${sub.subscriptions_id}">Выбрать тариф</button>
        `;
        grid.appendChild(card);
    });

    // Проверка
    const btns = document.querySelectorAll('.btn-pricing[data-subscription-id]');
    console.log('Кнопки с data-subscription-id:', btns.length);
}

// ===== ОБРАБОТЧИК КНОПКИ "ВЫБРАТЬ ТАРИФ" =====
document.addEventListener('click', async function(e) {
    const buyBtn = e.target.closest('.btn-pricing');
    if (!buyBtn) return;

    const subscriptionId = buyBtn.dataset.subscriptionId;
    if (!subscriptionId || subscriptionId === '0') {
        alert('Ошибка: ID тарифа не найден');
        return;
    }

    console.log('Выбран тариф ID:', subscriptionId);

    // Проверка авторизации
    try {
        const authCheck = await fetch('api/check_auth.php');
        const authResult = await authCheck.json();

        if (!authResult.authenticated) {
            alert('Для покупки необходимо авторизоваться');
            window.location.href = 'login.html';
            return;
        }
    } catch (error) {
        alert('Ошибка проверки авторизации');
        return;
    }

    const originalText = buyBtn.textContent;
    buyBtn.textContent = 'Оформление...';
    buyBtn.disabled = true;

    try {
        const response = await fetch('api/buy_subscription.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ subscription_id: subscriptionId })
        });

        const result = await response.json();

        if (result.success) {
            alert('✅ ' + result.message);
            window.location.href = 'profile.html';
        } else {
            alert('❌ ' + result.message);
            buyBtn.textContent = originalText;
            buyBtn.disabled = false;
        }
    } catch (error) {
        alert('❌ Ошибка соединения с сервером');
        buyBtn.textContent = originalText;
        buyBtn.disabled = false;
    }
});