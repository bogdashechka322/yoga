// js/login.js — полная версия с разделением на админа и пользователя

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('loginForm');
    const messageDiv = document.getElementById('formMessage');

    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;

        // Валидация перед отправкой
        if (!email || !password) {
            showMessage('Пожалуйста, заполните все поля.', 'error');
            return;
        }

        // Блокируем кнопку
        const submitBtn = form.querySelector('.btn-submit');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Вход...';
        submitBtn.disabled = true;

        try {
            const formData = new FormData(form);
            const response = await fetch('api/login.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showMessage('Добро пожаловать, ' + result.user.name + '!', 'success');

                // ===== РАЗДЕЛЕНИЕ ПО РОЛЯМ =====
                // Если пользователь админ → в админ-панель
                // Если обычный пользователь → в личный кабинет
                if (result.user.role === 'admin') {
                    window.location.href = 'admin.php';
                } else {
                    window.location.href = 'profile.html';
                }
            } else {
                showMessage('Ошибка: ' + result.message, 'error');
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        } catch (error) {
            showMessage('Ошибка соединения с сервером', 'error');
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });

    function showMessage(text, type) {
        messageDiv.textContent = text;
        messageDiv.className = type;
        messageDiv.style.display = 'block';
    }
});