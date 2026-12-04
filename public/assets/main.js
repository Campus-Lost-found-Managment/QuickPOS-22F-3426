'use strict';

// Phone menu
document.documentElement.classList.add('js');

const menuButton = document.querySelector('.menu-button');
const siteNav = document.querySelector('.site-nav');

function setMenu(open) {
    menuButton.setAttribute('aria-expanded', String(open));
}

menuButton.addEventListener('click', () => {
    setMenu(menuButton.getAttribute('aria-expanded') !== 'true');
});

siteNav.addEventListener('click', (event) => {
    if (event.target.closest('a')) {
        setMenu(false);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
        setMenu(false);
        menuButton.focus();
    }
});

// POS demo
const pos = document.querySelector('.pos');
const posMessage = pos.querySelector('.pos__message');

function changeQuantity(id, change) {
    const line = pos.querySelector(`[data-line="${id}"]`);
    const quantity = line.querySelector('[data-quantity]');
    const newQuantity = Math.max(0, Number(quantity.textContent) + change);

    quantity.textContent = newQuantity;
    line.hidden = newQuantity === 0;
}

function updateTotal() {
    let total = 0;

    pos.querySelectorAll('[data-line]').forEach((line) => {
        total += Number(line.dataset.price) * Number(line.querySelector('[data-quantity]').textContent);
    });

    pos.querySelector('[data-total]').textContent = total.toLocaleString('en-US');
    posMessage.textContent = total === 0 ? 'Choose a product to start a sale.' : '';
}

pos.addEventListener('click', (event) => {
    const button = event.target.closest('button');

    if (!button) {
        return;
    }

    if (button.dataset.add) {
        changeQuantity(button.dataset.add, 1);
        updateTotal();
    } else if (button.dataset.remove) {
        changeQuantity(button.dataset.remove, -1);
        updateTotal();
    } else {
        pos.querySelectorAll('[data-line]').forEach((line) => changeQuantity(line.dataset.line, -Infinity));
        updateTotal();
        posMessage.textContent = 'Demo sale finished. No payment was taken.';
    }
});
