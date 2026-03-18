import './bootstrap';

const toast = document.getElementById('toast');

const pushToast = (message) => {
    if (!toast) {
        return;
    }

    toast.textContent = message;
    toast.classList.remove('opacity-0', 'translate-y-2');
    toast.classList.add('opacity-100', 'translate-y-0');

    window.clearTimeout(window.toastTimer);
    window.toastTimer = window.setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-2');
        toast.classList.remove('opacity-100', 'translate-y-0');
    }, 1800);
};

document.querySelectorAll('[data-action="wishlist"]').forEach((button) => {
    button.addEventListener('click', () => pushToast('Added to wishlist'));
});

document.querySelectorAll('[data-action="cart"]').forEach((button) => {
    button.addEventListener('click', () => pushToast('Added to cart'));
});

document.querySelectorAll('[data-action="order"]').forEach((button) => {
    button.addEventListener('click', () => pushToast('Order placed successfully'));
});

document.querySelectorAll('[data-action="login"]').forEach((button) => {
    button.addEventListener('click', () => pushToast('Welcome back'));
});
