const toggle = document.querySelector('.navbar-toggle[aria-controls="resnavbar"]');
const menu = document.getElementById('resnavbar');

if (toggle && menu) {
    toggle.addEventListener('click', () => {
        toggle.setAttribute('aria-expanded', String(menu.classList.toggle('in')));
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            menu.classList.remove('in');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.focus();
        }
    });
}
