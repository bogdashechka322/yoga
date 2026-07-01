// =============================================
// js/reviews.js — данные и рендеринг
// =============================================

const reviewsData = [
    {
        id: 1,
        name: 'Екатерина М.',
        date: '2 дня назад',
        rating: 5,
        text: 'Замечательная студия! Занимаюсь здесь уже полгода, и результаты впечатляют. Анна — прекрасный инструктор, всегда помогает и поддерживает. Атмосфера очень уютная и расслабляющая. Рекомендую всем!',
        direction: 'Йога',
        instructor: 'Анна Иванова'
    },
    {
        id: 2,
        name: 'Дмитрий К.',
        date: '5 дней назад',
        rating: 5,
        text: 'Начал ходить на пилатес после травмы спины. Мария очень внимательна к деталям и помогает в достижении успехов. Учитывает мои ограничения, за два месяца боли практически прошли, осанка заметно улучшилась!',
        direction: 'Пилатес',
        instructor: 'Мария Петрова'
    },
    {
        id: 3,
        name: 'Анастасия П.',
        date: '1 неделя назад',
        rating: 5,
        text: 'Виньяса-флоу с Еленой — это что-то невероятное! Каждое занятие — медитация в движении. Елена создает такую атмосферу, что полностью погружаешься в практику. Студия очень чистая, оборудование новое.',
        direction: 'Йога',
        instructor: 'Елена Сидорова'
    },
    {
        id: 4,
        name: 'Ольга В.',
        date: '2 недели назад',
        rating: 5,
        text: 'Хожу на стретчинг к Дарье. Никогда не думала, что смогу сесть на шпагат. Но вот я уже почти у цели! Дарья очень мотивирует и следит, чтобы растяжка была безопасной. Спасибо вам большое!',
        direction: 'Стретчинг',
        instructor: 'Дарья Елизарова'
    },
    {
        id: 5,
        name: 'Алексей С.',
        date: '3 недели назад',
        rating: 5,
        text: 'Отличная студия для начинающих. Пришел на пробное занятие, немного стеснялся, но инструкторы очень дружелюбные и создают комфортную атмосферу. Купил абонемент на месяц и уже вижу изменения!',
        direction: 'Пилатес',
        instructor: 'Кристина Степанян'
    },
    {
        id: 6,
        name: 'Мария П.',
        date: '1 месяц назад',
        rating: 5,
        text: 'Прекрасное место! Единственный минус — иногда бывает сложно записаться на популярные занятия, быстро разбирают. Но в целом все на высшем уровне — и инструкторы, и оборудование, и атмосфера студии.',
        direction: 'Йога',
        instructor: 'Анна Иванова'
    }
];

// ===== ФУНКЦИЯ РЕНДЕРИНГА =====
function renderReviews() {
    const grid = document.getElementById('reviewsGrid');
    if (!grid) return;

    grid.innerHTML = '';

    reviewsData.forEach(item => {
        const stars = '★'.repeat(item.rating) + '☆'.repeat(5 - item.rating);

        const card = document.createElement('div');
        card.className = 'review-card';
        card.innerHTML = `
            <div class="review-header">
                <span class="review-name">${item.name}</span>
                <span class="review-date">${item.date}</span>
            </div>
            <div class="review-rating">${stars}</div>
            <p class="review-text">${item.text}</p>
            <div class="review-meta">
                <span class="review-direction">${item.direction}</span>
                <span class="review-instructor">${item.instructor}</span>
            </div>
        `;
        grid.appendChild(card);
    });
}

// ===== ИНИЦИАЛИЗАЦИЯ =====
document.addEventListener('DOMContentLoaded', renderReviews);