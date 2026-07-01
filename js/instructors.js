// =============================================
// js/instructors.js — данные и фильтры
// =============================================

const instructorsData = [
    {
        id: 1,
        name: 'Амелия Нестерова',
        rating: 4.9,
        requests: 1250,
        specialization: 'Йога, Хатха, Аштанга',
        specList: ['Хатха-йога', 'Аштанга-йога', 'Кураторство'],
        bio: 'Амелия приглашает вас в мир йоги уже 12 лет. Специализируется на хатха-йоге и аштанга-йоге. Проводит учебные занятия, которые предоставляют различные возможности для обучения и развития.',
        certs: ['200-hour Yoga Alliance', '500-hour Advanced Yoga', 'Meditation Teacher Training'],
        photo: 'img/amelia.png',
        filter: 'Йога'
    },
    {
        id: 2,
        name: 'Кристина Степанян',
        rating: 5.0,
        requests: 800,
        specialization: 'Пилатес, реабилитация, стретчинг',
        specList: ['Пилатес мат', 'Пилатес реформер', 'Стретчинг'],
        bio: 'Кристина — мастер спорта по пилатесу, специалист по реабилитации и работе с травмами. Помогает восстановиться после нагрузок и улучшить гибкость тела.',
        certs: ['Pilates Mat Certification', 'Reformer Instructor', 'Sports Rehabilitation'],
        photo: 'img/kristina.png',
        filter: 'Пилатес'
    },
    {
        id: 3,
        name: 'Дарья Елизарова',
        rating: 4.7,
        requests: 600,
        specialization: 'Стретчинг, миофасциальный релиз',
        specList: ['Стретчинг', 'Миофасциальный релиз', 'Гибкость'],
        bio: 'Эксперт по развитию гибкости, снятию мышечных зажимов и стресса. Проводит занятия по стретчингу и миофасциальному релизу для всех уровней.',
        certs: ['Stretching Instructor', 'Myofascial Release Specialist', 'Flexibility Coach'],
        photo: 'img/daria.jpg',
        filter: 'Стретчинг'
    }
];

// ===== ФУНКЦИЯ РЕНДЕРИНГА =====
function renderInstructors(filter = 'all') {
    const grid = document.getElementById('instructorsGrid');
    if (!grid) return;

    grid.innerHTML = '';

    const filtered = filter === 'all'
        ? instructorsData
        : instructorsData.filter(item => item.filter === filter);

    if (filtered.length === 0) {
        grid.innerHTML = `
            <p style="grid-column:1/-1; text-align:center; color:#888; font-size:18px; padding:30px 0;">
                Нет преподавателей по этой специализации
            </p>
        `;
        return;
    }

    filtered.forEach(item => {
        const card = document.createElement('div');
        card.className = 'instructor-card';
        card.innerHTML = `
            <div class="photo" style="background-image: url('${item.photo}');"></div>

            <div class="stats">
                <div class="stat-item">
                    <span class="number">${item.rating}</span>
                    <span class="label">★</span>
                </div>
                <div class="stat-item">
                    <span class="number">${item.requests}</span>
                    <span class="label-text">заявки</span>
                </div>
            </div>

            <h3 class="instructor-name">${item.name}</h3>
            <div class="specialization">${item.specialization}</div>
            <ul class="specialization-list">
                ${item.specList.map(s => `<li>${s}</li>`).join('')}
            </ul>

            <div class="bio-title">О преподавателе</div>
            <p class="bio-text">${item.bio}</p>

            <div class="certs-title">Сертификаты</div>
            <ul class="certs-list">
                ${item.certs.map(c => `<li>${c}</li>`).join('')}
            </ul>

            <button class="btn-book-instructor">Записаться к инструктору</button>
        `;
        grid.appendChild(card);
    });
}

// ===== ФИЛЬТРАЦИЯ =====
document.addEventListener('DOMContentLoaded', function() {
    const firstBtn = document.querySelector('.instructors-filters .filter-btn');
    if (firstBtn) {
        renderInstructors('all');
        firstBtn.classList.add('active');
    }

    const filterBtns = document.querySelectorAll('.instructors-filters .filter-btn');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const filter = this.dataset.specialization;
            renderInstructors(filter);
        });
    });
});