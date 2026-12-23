const menuToggle = document.querySelector('#menu-toggle');
const sidebar = document.querySelector('#app-sidebar');
const sidebarBackdrop = document.querySelector('#sidebar-backdrop');

const setMenuOpen = (isOpen) => {
    sidebar?.classList.toggle('is-open', isOpen);
    sidebarBackdrop?.classList.toggle('is-visible', isOpen);
    menuToggle?.setAttribute('aria-expanded', String(isOpen));
    document.body.classList.toggle('menu-open', isOpen);
};

menuToggle?.addEventListener('click', () => {
    const isOpen = menuToggle.getAttribute('aria-expanded') !== 'true';
    setMenuOpen(isOpen);
});

sidebarBackdrop?.addEventListener('click', () => setMenuOpen(false));

sidebar?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setMenuOpen(false));
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setMenuOpen(false);
    }
});

document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirmDelete || '¿Eliminar este registro? Esta acción no se puede deshacer.')) {
            event.preventDefault();
        }
    });
});