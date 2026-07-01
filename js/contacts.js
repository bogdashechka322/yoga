// =============================================
// js/contacts.js — обработка формы
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');


    // js/contacts.js — проверьте ID полей
const name = document.getElementById('name')?.value.trim() || '';
const email = document.getElementById('email')?.value.trim() || '';
const phone = document.getElementById('phone')?.value.trim() || '';
const subject = document.getElementById('subject')?.value || '';
const message = document.getElementById('message')?.value.trim() || ''; 

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();

            if (!name || !email || !message) {
                alert('Пожалуйста, заполните все обязательные поля.');
                return;
            }

            alert('✅ Ваше сообщение отправлено! Мы свяжемся с вами в ближайшее время.');
            form.reset();
        });
    }

    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
            if (x) {
                e.target.value = '+7 (' + x[2] + ') ' + x[3] + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
            }
        });
    }

    // js/contacts.js — обработка формы обратной связи

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');

    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const name = document.getElementById('name')?.value.trim() || '';
            const email = document.getElementById('email')?.value.trim() || '';
            const phone = document.getElementById('phone')?.value.trim() || '';
            const subject = document.getElementById('subject')?.value || '';
            const message = document.getElementById('message')?.value.trim() || '';

            if (!name || !email || !message) {
                alert('Пожалуйста, заполните обязательные поля');
                return;
            }

            const submitBtn = form.querySelector('.btn-submit');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Отправка...';
            submitBtn.disabled = true;

            try {
                const formData = new FormData(form);
                const response = await fetch('api/send_message.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    alert('✅ ' + result.message);
                    form.reset();
                } else {
                    alert('❌ ' + result.message);
                }
            } catch (error) {
                alert('❌ Ошибка соединения с сервером');
            }

            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        });
    }

    // Маска для телефона
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
            if (x) {
                e.target.value = '+7 (' + x[2] + ') ' + x[3] + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
            }
        });
    }
});
});