// js/yoga-poses.js — загрузка поз из Yoga API

async function loadYogaPoses() {
    const grid = document.getElementById('yogaPosesGrid');
    if (!grid) return;

    try {
       
        grid.innerHTML = '<p style="grid-column:1/-1; text-align:center; color:#888;">Загрузка поз...</p>';

       
        const response = await fetch('api/yoga_api_proxy.php?action=poses&level=beginner');
        const data = await response.json();

        if (!data || data.error) {
            grid.innerHTML = '<p style="grid-column:1/-1; text-align:center; color:#888;">Не удалось загрузить позы</p>';
            return;
        }

     
        let poses = Array.isArray(data) ? data : (data.poses || []);

        if (data.poses && Array.isArray(data.poses)) {
            poses = data.poses;
        }

        if (poses.length === 0) {
            grid.innerHTML = '<p style="grid-column:1/-1; text-align:center; color:#888;">Нет доступных поз</p>';
            return;
        }
        const limitedPoses = poses.slice(0, 9);

        grid.innerHTML = '';
        limitedPoses.forEach(pose => {
            const card = document.createElement('div');
            card.className = 'yoga-pose-card';
            card.innerHTML = `
                <img src="${pose.url_png || pose.url_svg || ''}" alt="${pose.english_name || 'Поза'}" class="pose-image" />
                <h4>${pose.english_name || 'Без названия'}</h4>
                <p class="pose-level">${pose.difficulty_level || 'Все уровни'}</p>
                <p class="pose-benefits">${(pose.pose_benefits || '').substring(0, 80)}...</p>
            `;
            grid.appendChild(card);
        });

    } catch (error) {
        console.error('Ошибка загрузки Yoga API:', error);
        grid.innerHTML = '<p style="grid-column:1/-1; text-align:center; color:#888;">Ошибка загрузки поз</p>';
    }
}

// Загружаем позы после загрузки страницы
document.addEventListener('DOMContentLoaded', loadYogaPoses);