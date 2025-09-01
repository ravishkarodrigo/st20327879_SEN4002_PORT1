// UI Class

class UI {
    constructor() {
        this.initMobileMenu();
        this.initSmoothScroll();
        this.initFadeIn();
        this.addNotificationStyle();
    }

    initMobileMenu() {
        const mobileMenuBtn = document.createElement('button');
        mobileMenuBtn.className = 'mobile-menu-btn';
        mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';

        const header = document.querySelector('header .container');
        if (!header) return;

        header.prepend(mobileMenuBtn);

        const nav = document.querySelector('nav');
        mobileMenuBtn.addEventListener('click', () => nav.classList.toggle('show'));
    }

    initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', e => {
                e.preventDefault();
                const targetId = anchor.getAttribute('href');
                if (targetId === '#') return;
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    }

    initFadeIn() {
        const fadeElements = document.querySelectorAll('.fade-in');
        fadeElements.forEach(el => el.style.opacity = '0');

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeIn 0.5s ease-out forwards';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        fadeElements.forEach(el => observer.observe(el));
    }

    showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'notification';
        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => notification.classList.add('show'), 10);
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => document.body.removeChild(notification), 300);
        }, 3000);
    }

    addNotificationStyle() {
        const style = document.createElement('style');
        style.textContent = `
            .notification {
                position: fixed;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                background-color: #4CAF50;
                color: white;
                padding: 15px 25px;
                border-radius: 5px;
                box-shadow: 0 4px 8px rgba(0,0,0,0.2);
                z-index: 1000;
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            .notification.show {
                opacity: 1;
            }
        `;
        document.head.appendChild(style);
    }
}

// FormHandler Class

class FormHandler {
    constructor() {
        this.initFormValidation();
    }

    initFormValidation() {
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', e => {
                let isValid = true;
                const requiredFields = form.querySelectorAll('[required]');

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('error');
                    } else {
                        field.classList.remove('error');
                    }
                });

                const password = form.querySelector('input[name="password"]');
                const confirmPassword = form.querySelector('input[name="confirm_password"]');

                if (password && confirmPassword && password.value !== confirmPassword.value) {
                    isValid = false;
                    confirmPassword.classList.add('error');
                    alert('Passwords do not match!');
                }

                if (!isValid) e.preventDefault();
            });
        });
    }
}

// Cart Class

class Cart {
    constructor(ui) {
        this.ui = ui;
        this.items = [];
        this.initAddToCart();
    }

    initAddToCart() {
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', () => {
                const item = {
                    id: button.dataset.itemId,
                    name: button.dataset.itemName,
                    price: button.dataset.itemPrice
                };
                this.addToOrder(item);
            });
        });
    }

    addToOrder(item) {
        this.items.push(item);
        console.log(`Added to cart: ${item.name} ($${item.price})`);
        this.ui.showNotification(`Added ${item.name} to your order`);
    }
}

// TimeSlotSelector Class

class TimeSlotSelector {
    constructor() {
        this.initTimeSlots();
    }

    initTimeSlots() {
        const slots = document.querySelectorAll('.time-slot');
        slots.forEach(slot => {
            slot.addEventListener('click', () => {
                slots.forEach(s => s.classList.remove('selected'));
                slot.classList.add('selected');
                const input = document.querySelector('input[name="pickup_time"]');
                if (input) input.value = slot.dataset.time;
            });
        });
    }
}

// Initialize All

document.addEventListener('DOMContentLoaded', () => {
    const ui = new UI();
    new FormHandler();
    new Cart(ui);
    new TimeSlotSelector();
});
