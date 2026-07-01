// =============================================
// js/directions.js — данные и рендеринг
// =============================================

const directionsData = [
    {
        id: 1,
        name: 'Пилатес',
        duration: '60 минут',
        logo: 'img/pilates-logo.png',
        color: '#E98A6E',
        description: 'Система упражнений для развития гибкости, силы и контроля над телом. Занятия на матах и реформерах помогают улучшить осанку и создать сбалансированную мускулатуру.',
        benefits: [
            'Укрепление глубоких мышц кора',
            'Улучшение осанки',
            'Развитие координации',
            'Профилактика травм',
            'Тонизирование всего тела'
        ],
        levels: ['Начинающий', 'Средний', 'Продвинутый']
    },
    {
        id: 2,
        name: 'Йога',
        duration: '60-90 минут',
        logo: 'img/yoga-logo.png',
        color: '#AD7F5B',
        description: 'Древняя практика объединения тела, ума и духа через асаны, дыхание и медитацию. Мы предлагаем различные стили: Хатха, Виньяса, Аштанга, Инь и Кундалини йога.',
        benefits: [
            'Улучшение гибкости и силы',
            'Снижение стресса и тревожности',
            'Улучшение концентрации',
            'Укрепление иммунной системы',
            'Баланс тела и разума'
        ],
        levels: ['Начинающий', 'Средний', 'Продвинутый']
    },
    {
        id: 3,
        name: 'Стретчинг',
        duration: '60 минут',
        logo: 'img/stretching-logo.png',
        color: '#A1BE83',
        description: 'Комплекс упражнений на растяжку для развития гибкости, улучшения подвижности суставов и расслабления мышц. Подходит для всех уровней подготовки.',
        benefits: [
            'Увеличение гибкости',
            'Снятие мышечного напряжения',
            'Улучшение кровообращения',
            'Профилактика травм',
            'Релаксация и восстановление'
        ],
        levels: ['Начинающий', 'Средний']
    },
    {
        id: 4,
        name: 'Индивидуальные занятия',
        duration: '60-90 минут',
        logo: 'img/individual-logo.png',
        color: '#E3D0BB',
        description: 'Персональные тренировки с инструктором, разработанные специально под ваши цели и уровень подготовки. Максимум внимания и индивидуальный подход.',
        benefits: [
            'Персональная программа',
            '100% внимание инструктора',
            'Гибкий график',
            'Быстрый прогресс',
            'Учет особенностей здоровья'
        ],
        levels: ['Все уровни']
    }
];

// ===== ФУНКЦИЯ РЕНДЕРИНГА =====
function renderDirections() {
    const grid = document.getElementById('directionsGrid');
    if (!grid) return;

    grid.innerHTML = '';

    directionsData.forEach(item => {
        const card = document.createElement('div');
        card.className = 'direction-card';
        card.innerHTML = `
            <div class="card-header">
                <div class="direction-logo">
                    <img src="${item.logo}" alt="${item.name}" class="direction-logo-img" />
                </div>
                <div class="card-title-group">
                    <h3>${item.name}</h3>
                    <div class="duration">${item.duration}</div>
                </div>
            </div>
            <p class="description">${item.description}</p>
            <div class="benefits-title">Преимущества:</div>
            <ul class="benefits-list">
                ${item.benefits.map(b => `<li>${b}</li>`).join('')}
            </ul>
            <div class="levels-title">Уровни подготовки:</div>
            <div class="levels-list">
                ${item.levels.map(l => `<span class="level-tag" style="background: ${item.color};">${l}</span>`).join('')}
            </div>
        `;
        grid.appendChild(card);
    });
}

// ===== ИНИЦИАЛИЗАЦИЯ =====
document.addEventListener('DOMContentLoaded', renderDirections);