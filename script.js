// ===== КОСМИЧЕСКИЙ JAVASCRIPT - ПОЛНЫЙ КОД =====

document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Cosmic UI Initialized');

    // Инициализация всех систем
    initCosmicEffects();
    initDetailsState();
    forceApplyStyles();
    initAllButtons();
    initAllInputs();
    initFormHandlers();
    initFloatingElements();
    initAutoAnimations();
    initDirectoryTree();
});

// ===== КОСМИЧЕСКИЕ ЭФФЕКТЫ =====
function initCosmicEffects() {
    // Параллакс эффект для фона
    document.addEventListener('mousemove', (e) => {
        const x = e.clientX / window.innerWidth;
        const y = e.clientY / window.innerHeight;

        document.body.style.backgroundPosition = `${x * 100}% ${y * 100}%`;
    });

    // Анимация появления элементов при скролле
    const animateOnScroll = () => {
        const elements = document.querySelectorAll('.galaxy-container, .nebula-panel, .quantum-card, form');

        elements.forEach(el => {
            const elementTop = el.getBoundingClientRect().top;
            const elementVisible = 150;

            if (elementTop < window.innerHeight - elementVisible) {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
                el.style.transition = 'all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            }
        });
    };

    // Изначально скрываем элементы
    document.querySelectorAll('.galaxy-container, .nebula-panel, .quantum-card, form').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
    });

    // Запускаем анимацию
    setTimeout(animateOnScroll, 100);
    window.addEventListener('scroll', animateOnScroll);
}

// ===== ГАРАНТИРОВАННОЕ ПРИМЕНЕНИЕ СТИЛЕЙ =====
function forceApplyStyles() {
    console.log('🎨 Applying cosmic styles to all elements...');

    // Применяем стили ко всем кнопкам
    const allButtons = document.querySelectorAll(`
        button, 
        input[type="submit"], 
        input[type="button"], 
        input[type="reset"]
    `);

    allButtons.forEach(button => {
        if (!button.className.includes('quantum-button') &&
            !button.className.includes('neon-button-secondary')) {

            // Определяем тип кнопки
            if (button.getAttribute('name') === 'logout' ||
                button.getAttribute('name') === 'clear') {
                button.classList.add('neon-button-secondary');
            } else {
                button.classList.add('quantum-button');
            }
        }

        // Принудительно устанавливаем стили
        applyButtonStyles(button);
    });

    // Применяем стили ко всем полям ввода
    const allInputs = document.querySelectorAll(`
        input[type="text"],
        input[type="password"],
        input[type="email"],
        input[type="number"],
        input[type="search"],
        textarea,
        select
    `);

    allInputs.forEach(input => {
        if (!input.className.includes('cosmic-input') &&
            !input.className.includes('stellar-textarea') &&
            !input.className.includes('cosmic-select')) {

            if (input.tagName === 'TEXTAREA') {
                input.classList.add('stellar-textarea');
            } else if (input.tagName === 'SELECT') {
                input.classList.add('cosmic-select');
            } else {
                input.classList.add('cosmic-input');
            }
        }

        // Принудительно устанавливаем стили
        applyInputStyles(input);
    });

    console.log(`✅ Applied styles to ${allButtons.length} buttons and ${allInputs.length} inputs`);
}

function applyButtonStyles(button) {
    const style = button.style;

    // Базовые стили кнопки
    if (!style.background || style.background.includes('none')) {
        style.background = 'linear-gradient(135deg, #6c43f5, #00d4ff)';
        style.color = 'white';
        style.border = 'none';
        style.borderRadius = '12px';
        style.padding = '1.2rem 2.5rem';
        style.fontSize = '1.1rem';
        style.fontWeight = '700';
        style.cursor = 'pointer';
        style.transition = 'all 0.6s cubic-bezier(0.25, 1, 0.5, 1)';
        style.fontFamily = "'Jura', sans-serif";
        style.position = 'relative';
        style.overflow = 'hidden';
    }

    // Специальные стили для определенных кнопок
    const name = button.getAttribute('name');
    if (name === 'logout') {
        style.background = 'transparent';
        style.border = '2px solid #ff2a6d';
        style.color = '#ff2a6d';
    } else if (name === 'clear') {
        style.background = 'transparent';
        style.border = '2px solid #ffd700';
        style.color = '#ffd700';
    } else if (name === 'login') {
        style.background = 'linear-gradient(135deg, #00ffcc, #00d4ff)';
    }
}

function applyInputStyles(input) {
    const style = input.style;

    // Базовые стили инпута
    if (!style.background || style.background.includes('none')) {
        style.background = 'rgba(255, 255, 255, 0.05)';
        style.border = '2px solid rgba(255, 255, 255, 0.1)';
        style.borderRadius = '12px';
        style.padding = '1.2rem 1.5rem';
        style.color = 'white';
        style.fontSize = '1rem';
        style.transition = 'all 0.6s cubic-bezier(0.25, 1, 0.5, 1)';
        style.width = '100%';
        style.fontFamily = "'Jura', sans-serif";
        style.outline = 'none';
    }

    // Специальные стили для разных типов
    if (input.type === 'number') {
        style.fontFamily = "'Orbitron', monospace";
    }

    if (input.type === 'password') {
        style.letterSpacing = '2px';
    }

    if (input.type === 'email') {
        style.background = 'rgba(0, 212, 255, 0.05)';
    }
}

// ===== ИНИЦИАЛИЗАЦИЯ КНОПОК =====
function initAllButtons() {
    const allButtons = document.querySelectorAll(`
        button, 
        input[type="submit"], 
        input[type="button"], 
        input[type="reset"]
    `);

    allButtons.forEach(button => {
        // Добавляем обработчики событий
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';

            // Добавляем свечение
            if (!this.getAttribute('name') === 'logout' && !this.getAttribute('name') === 'clear') {
                this.style.boxShadow = '0 10px 30px rgba(108, 67, 245, 0.4), 0 5px 15px rgba(0, 212, 255, 0.3)';
            }
        });

        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });

        button.addEventListener('mousedown', function() {
            this.style.transform = 'translateY(-1px)';
        });

        button.addEventListener('mouseup', function() {
            this.style.transform = 'translateY(-3px)';
        });

        button.addEventListener('click', function(e) {
            createButtonParticles(this, e);
            createRippleEffect(this, e);

            // Временная анимация нажатия
            this.style.transform = 'translateY(0)';
            setTimeout(() => {
                if (this.matches(':hover')) {
                    this.style.transform = 'translateY(-3px)';
                }
            }, 150);
        });
    });

    console.log(`🎯 Initialized ${allButtons.length} buttons`);
}

// ===== ИНИЦИАЛИЗАЦИЯ ПОЛЕЙ ВВОДА =====
function initAllInputs() {
    const allInputs = document.querySelectorAll(`
        input[type="text"],
        input[type="password"],
        input[type="email"],
        input[type="number"],
        input[type="search"],
        textarea,
        select
    `);

    allInputs.forEach(input => {
        // Добавляем обработчики событий
        input.addEventListener('focus', function() {
            this.style.borderColor = '#00ffcc';
            this.style.background = 'rgba(0, 255, 204, 0.08)';
            this.style.boxShadow = '0 0 20px rgba(0, 255, 204, 0.3)';
            this.style.transform = 'translateY(-2px)';

            this.parentElement?.classList.add('focused');
        });

        input.addEventListener('blur', function() {
            this.style.borderColor = 'rgba(255, 255, 255, 0.1)';
            this.style.background = 'rgba(255, 255, 255, 0.05)';
            this.style.boxShadow = 'none';
            this.style.transform = 'translateY(0)';

            this.parentElement?.classList.remove('focused');
        });

        input.addEventListener('input', function() {
            validateField(this);
        });

        // Валидация при загрузке
        validateField(input);
    });

    console.log(`⌨️ Initialized ${allInputs.length} inputs`);
}

// ===== ЭФФЕКТЫ ЧАСТИЦ И РИППЛЯ =====
function createButtonParticles(button, event) {
    const rect = button.getBoundingClientRect();
    const x = event.clientX - rect.left;
    const y = event.clientY - rect.top;

    // Создаем контейнер для частиц если его нет
    let particlesContainer = button.querySelector('.particles-container');
    if (!particlesContainer) {
        particlesContainer = document.createElement('div');
        particlesContainer.className = 'particles-container';
        particlesContainer.style.cssText = `
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 10;
        `;
        button.appendChild(particlesContainer);
    }

    // Создаем частицы
    for (let i = 0; i < 8; i++) {
        const particle = document.createElement('div');
        const size = 3 + Math.random() * 4;
        const color = getRandomParticleColor(button);

        particle.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            background: ${color};
            border-radius: 50%;
            pointer-events: none;
            left: ${x}px;
            top: ${y}px;
        `;

        particlesContainer.appendChild(particle);

        const angle = Math.random() * Math.PI * 2;
        const distance = 20 + Math.random() * 30;
        const tx = Math.cos(angle) * distance;
        const ty = Math.sin(angle) * distance;

        const animation = particle.animate([
            {
                transform: 'translate(0, 0) scale(0)',
                opacity: 1
            },
            {
                transform: `translate(${tx}px, ${ty}px) scale(1)`,
                opacity: 0
            }
        ], {
            duration: 600 + Math.random() * 400,
            easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)'
        });

        animation.onfinish = () => particle.remove();
    }
}

function createRippleEffect(button, event) {
    const ripple = document.createElement('div');
    ripple.className = 'ripple-effect';

    const rect = button.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;

    ripple.style.cssText = `
        position: absolute;
        width: ${size}px;
        height: ${size}px;
        background: rgba(255, 255, 255, 0.6);
        border-radius: 50%;
        pointer-events: none;
        left: ${x}px;
        top: ${y}px;
        transform: scale(0);
        animation: ripple 0.6s linear;
        z-index: 5;
    `;

    button.appendChild(ripple);

    setTimeout(() => ripple.remove(), 600);
}

function getRandomParticleColor(button) {
    const name = button.getAttribute('name');

    if (name === 'logout') {
        return '#ff2a6d';
    } else if (name === 'clear') {
        return '#ffd700';
    } else {
        const colors = [
            '#00ffcc', '#00d4ff', '#6c43f5', '#ff2a6d', '#ffd700',
            '#9b59b6', '#1abc9c', '#e74c3c'
        ];
        return colors[Math.floor(Math.random() * colors.length)];
    }
}

// ===== ВАЛИДАЦИЯ ФОРМ =====
function initFormHandlers() {
    const allForms = document.querySelectorAll('form');

    allForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
                showNotification('Пожалуйста, исправьте ошибки в форме', 'error');
                return;
            }

            // Показываем анимацию загрузки
            const submitBtn = this.querySelector('button[type="submit"], input[type="submit"]');
            if (submitBtn) {
                const originalHTML = submitBtn.innerHTML;
                const originalBackground = submitBtn.style.background;

                submitBtn.style.background = 'linear-gradient(135deg, #00ffcc, #00d4ff)';
                submitBtn.innerHTML = '<span class="loading-spinner"></span> Обработка...';
                submitBtn.disabled = true;

                // Восстанавливаем через 2 секунды (для демонстрации)
                setTimeout(() => {
                    submitBtn.style.background = originalBackground;
                    submitBtn.innerHTML = originalHTML;
                    submitBtn.disabled = false;
                    showNotification('Форма успешно отправлена!', 'success');
                }, 2000);
            }
        });

        // Валидация при изменении
        form.addEventListener('input', function(e) {
            validateForm(this);
        });

        // Изначальная валидация
        validateForm(form);
    });

    console.log(`📝 Initialized ${allForms.length} forms`);
}

function validateField(field) {
    const value = field.value.trim();
    let isValid = true;
    let message = '';

    // Сбрасываем стили
    field.style.borderColor = '';
    field.style.boxShadow = '';

    // Валидация email
    if (field.type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            isValid = false;
            message = 'Неверный формат email';
            field.style.borderColor = '#ff2a6d';
            field.style.boxShadow = '0 0 10px rgba(255, 42, 109, 0.3)';
        }
    }

    // Валидация чисел
    if (field.type === 'number' && value) {
        const numValue = parseFloat(value);
        const min = parseFloat(field.min);
        const max = parseFloat(field.max);

        if ((!isNaN(min) && numValue < min) || (!isNaN(max) && numValue > max)) {
            isValid = false;
            message = `Значение должно быть между ${min} и ${max}`;
            field.style.borderColor = '#ff2a6d';
            field.style.boxShadow = '0 0 10px rgba(255, 42, 109, 0.3)';
        }
    }

    // Валидация обязательных полей
    if (field.required && !value) {
        isValid = false;
        message = 'Это поле обязательно для заполнения';
        field.style.borderColor = '#ff2a6d';
        field.style.boxShadow = '0 0 10px rgba(255, 42, 109, 0.3)';
    }

    // Показываем/скрываем сообщение об ошибке
    let errorElement = field.parentNode.querySelector('.field-error');
    if (!isValid) {
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'field-error';
            field.parentNode.appendChild(errorElement);
        }
        errorElement.textContent = message;
        errorElement.style.cssText = `
            color: #ff2a6d;
            font-size: 0.8rem;
            margin-top: 0.5rem;
            text-shadow: 0 0 10px rgba(255, 42, 109, 0.5);
        `;
    } else if (errorElement) {
        errorElement.remove();
    }

    return isValid;
}

function validateForm(form) {
    const inputs = form.querySelectorAll('input, textarea, select');
    let isValid = true;

    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });

    const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = !isValid;
        submitBtn.style.opacity = isValid ? '1' : '0.6';
        submitBtn.style.cursor = isValid ? 'pointer' : 'not-allowed';
    }

    return isValid;
}

// ===== DETAILS И СОСТОЯНИЕ =====
function initDetailsState() {
    const detailsElements = document.querySelectorAll('details');

    detailsElements.forEach(details => {
        const savedState = localStorage.getItem(`details_${details.id}`);
        if (savedState === 'open') {
            details.open = true;
        }

        details.addEventListener('toggle', function() {
            localStorage.setItem(`details_${this.id}`, this.open ? 'open' : 'closed');

            // Анимация при открытии/закрытии
            if (this.open) {
                this.style.transform = 'scale(1.02)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 300);
            }
        });

        // Анимация для summary
        const summary = details.querySelector('summary');
        if (summary) {
            summary.addEventListener('click', function(e) {
                // Небольшая задержка для плавности
                setTimeout(() => {
                    if (details.open) {
                        this.style.background = 'rgba(0, 212, 255, 0.15)';
                    } else {
                        this.style.background = 'rgba(255, 255, 255, 0.05)';
                    }
                }, 50);
            });
        }
    });

    console.log(`📂 Initialized ${detailsElements.length} details elements`);
}

// ===== ПЛАВАЮЩИЕ ЭЛЕМЕНТЫ =====
function initFloatingElements() {
    const floaters = document.querySelectorAll('.quantum-card, .nebula-panel, .result-box, .computer-card');

    floaters.forEach((element, index) => {
        element.classList.add('floating-element');
        element.style.animationDelay = `${index * 0.1}s`;
    });
}

// ===== АВТОМАТИЧЕСКИЕ АНИМАЦИИ =====
function initAutoAnimations() {
    // Мигание неоновых элементов
    setInterval(() => {
        const neonElements = document.querySelectorAll('.stellar-subtitle, .cosmic-title');
        neonElements.forEach(el => {
            const hue = Math.random() * 60 - 30; // -30 to 30 degrees
            el.style.filter = `hue-rotate(${hue}deg) brightness(1.2)`;
        });
    }, 3000);

    // Периодическая проверка и применение стилей
    setInterval(() => {
        const unstyledButtons = document.querySelectorAll(`
            button:not(.quantum-button):not(.neon-button-secondary),
            input[type="submit"]:not(.quantum-button):not(.neon-button-secondary),
            input[type="button"]:not(.quantum-button):not(.neon-button-secondary)
        `);

        const unstyledInputs = document.querySelectorAll(`
            input[type="text"]:not(.cosmic-input),
            input[type="password"]:not(.cosmic-input),
            input[type="email"]:not(.cosmic-input),
            input[type="number"]:not(.cosmic-input),
            textarea:not(.stellar-textarea),
            select:not(.cosmic-select)
        `);

        unstyledButtons.forEach(applyButtonStyles);
        unstyledInputs.forEach(applyInputStyles);
    }, 1000);
}

// ===== ДЕРЕВО КАТАЛОГОВ =====
function initDirectoryTree() {
    // Инициализация дерева при загрузке
    const folders = document.querySelectorAll('.folder-toggle');
    folders.forEach(folder => {
        const childUl = folder.closest('.folder-item').querySelector('ul');
        if (childUl) {
            childUl.style.display = 'none';
            folder.querySelector('.folder-icon').textContent = '📁';
            folder.classList.add('collapsed');
        }
    });

    console.log(`🌳 Initialized directory tree with ${folders.length} folders`);
}

function toggleFolder(element) {
    const folderItem = element.closest('.folder-item');
    const childUl = folderItem.querySelector('ul');
    const folderIcon = element.querySelector('.folder-icon');

    if (childUl) {
        if (childUl.style.display === 'none' || childUl.style.display === '') {
            // Открываем папку
            childUl.style.display = 'block';
            folderIcon.textContent = '📂';
            element.classList.add('expanded');
            element.classList.remove('collapsed');

            // Анимация появления
            childUl.style.opacity = '0';
            childUl.style.transform = 'translateY(-10px)';

            setTimeout(() => {
                childUl.style.transition = 'all 0.4s ease';
                childUl.style.opacity = '1';
                childUl.style.transform = 'translateY(0)';
            }, 10);
        } else {
            // Закрываем папку
            childUl.style.opacity = '0';
            childUl.style.transform = 'translateY(-10px)';

            setTimeout(() => {
                childUl.style.display = 'none';
                folderIcon.textContent = '📁';
                element.classList.add('collapsed');
                element.classList.remove('expanded');
            }, 400);
        }
    }
}

function expandAll() {
    const allFolders = document.querySelectorAll('.folder-toggle');
    allFolders.forEach(folder => {
        const childUl = folder.closest('.folder-item').querySelector('ul');
        if (childUl) {
            childUl.style.display = 'block';
            childUl.style.opacity = '1';
            childUl.style.transform = 'translateY(0)';
            folder.querySelector('.folder-icon').textContent = '📂';
            folder.classList.add('expanded');
            folder.classList.remove('collapsed');
        }
    });
    showNotification('Все папки развернуты', 'success');
}

function collapseAll() {
    const allFolders = document.querySelectorAll('.folder-toggle');
    allFolders.forEach(folder => {
        const childUl = folder.closest('.folder-item').querySelector('ul');
        if (childUl) {
            childUl.style.opacity = '0';
            childUl.style.transform = 'translateY(-10px)';

            setTimeout(() => {
                childUl.style.display = 'none';
                folder.querySelector('.folder-icon').textContent = '📁';
                folder.classList.add('collapsed');
                folder.classList.remove('expanded');
            }, 400);
        }
    });
    showNotification('Все папки свернуты', 'success');
}

// ===== УВЕДОМЛЕНИЯ И УТИЛИТЫ =====
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `cosmic-notification notification-${type}`;

    const icons = {
        info: 'ℹ️',
        success: '✅',
        error: '❌',
        warning: '⚠️'
    };

    notification.innerHTML = `
        <span class="notification-icon">${icons[type] || icons.info}</span>
        <span class="notification-message">${message}</span>
    `;

    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        color: white;
        z-index: 10000;
        transform: translateX(100%);
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        display: flex;
        align-items: center;
        gap: 0.8rem;
        max-width: 400px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    `;

    // Стили по типу
    if (type === 'success') {
        notification.style.background = 'rgba(0, 255, 204, 0.1)';
        notification.style.borderColor = 'rgba(0, 255, 204, 0.3)';
    } else if (type === 'error') {
        notification.style.background = 'rgba(255, 42, 109, 0.1)';
        notification.style.borderColor = 'rgba(255, 42, 109, 0.3)';
    } else if (type === 'warning') {
        notification.style.background = 'rgba(255, 215, 0, 0.1)';
        notification.style.borderColor = 'rgba(255, 215, 0, 0.3)';
    }

    document.body.appendChild(notification);

    // Анимация появления
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);

    // Автоматическое скрытие
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => notification.remove(), 400);
    }, 4000);
}

function showLoading() {
    const loader = document.createElement('div');
    loader.className = 'cosmic-loader';
    loader.innerHTML = `
        <div class="loader-orbit"></div>
        <div class="loader-planet"></div>
        <div class="loader-text">Загрузка...</div>
    `;

    loader.style.cssText = `
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 10000;
        background: rgba(10, 10, 25, 0.9);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(0, 255, 204, 0.3);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 0 50px rgba(0, 255, 204, 0.2);
    `;

    document.body.appendChild(loader);

    return {
        hide: () => {
            loader.style.opacity = '0';
            setTimeout(() => loader.remove(), 300);
        }
    };
}

// ===== ИНЖЕКЦИЯ СТИЛЕЙ =====
function injectCosmicStyles() {
    const cosmicStyles = `
    <style>
    /* Анимации */
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotateX(0deg); }
        33% { transform: translateY(-10px) rotateX(5deg); }
        66% { transform: translateY(-5px) rotateX(-3deg); }
    }
    
    @keyframes buttonPulse {
        0%, 100% { opacity: 0.8; filter: blur(15px); }
        50% { opacity: 1; filter: blur(20px); }
    }
    
    .floating-element {
        animation: float 6s ease-in-out infinite;
    }
    
    .loading-spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid transparent;
        border-top: 2px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-right: 8px;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Гарантированные резервные стили */
    button:not(.quantum-button):not(.neon-button-secondary),
    input[type="submit"]:not(.quantum-button):not(.neon-button-secondary),
    input[type="button"]:not(.quantum-button):not(.neon-button-secondary),
    input[type="reset"]:not(.quantum-button):not(.neon-button-secondary) {
        background: linear-gradient(135deg, #6c43f5, #00d4ff) !important;
        color: white !important;
        border: none !important;
        border-radius: 12px !important;
        padding: 1.2rem 2.5rem !important;
        font-size: 1.1rem !important;
        font-weight: 700 !important;
        cursor: pointer !important;
        transition: all 0.6s cubic-bezier(0.25, 1, 0.5, 1) !important;
        font-family: 'Jura', sans-serif !important;
        position: relative !important;
        overflow: hidden !important;
    }
    
    input[type="text"]:not(.cosmic-input),
    input[type="password"]:not(.cosmic-input),
    input[type="email"]:not(.cosmic-input),
    input[type="number"]:not(.cosmic-input),
    input[type="search"]:not(.cosmic-input),
    textarea:not(.stellar-textarea),
    select:not(.cosmic-select) {
        width: 100% !important;
        padding: 1.2rem 1.5rem !important;
        background: rgba(255, 255, 255, 0.05) !important;
        border: 2px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 12px !important;
        color: white !important;
        font-size: 1rem !important;
        transition: all 0.6s cubic-bezier(0.25, 1, 0.5, 1) !important;
        font-family: 'Jura', sans-serif !important;
        outline: none !important;
    }
    
    /* Focus стили */
    input:focus, textarea:focus, select:focus {
        border-color: #00ffcc !important;
        background: rgba(0, 255, 204, 0.08) !important;
        box-shadow: 0 0 20px rgba(0, 255, 204, 0.3) !important;
        transform: translateY(-2px) !important;
    }
    </style>
    `;

    document.head.insertAdjacentHTML('beforeend', cosmicStyles);
}

// Запускаем инъекцию стилей
injectCosmicStyles();

// ===== ГЛОБАЛЬНЫЙ ЭКСПОРТ =====
window.CosmicUI = {
    showNotification,
    showLoading,
    validateForm,
    validateField,
    expandAll,
    collapseAll,
    toggleFolder,
    forceApplyStyles
};

console.log('🌌 Cosmic UI Ready!');