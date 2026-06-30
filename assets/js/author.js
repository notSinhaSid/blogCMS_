document.addEventListener('DOMContentLoaded', () => {
    const toggle  = document.getElementById('authorSidebarToggle');
    const sidebar = document.getElementById('authorSidebar');
    const overlay = document.getElementById('authorSidebarOverlay');
    if (!toggle || !sidebar) return;

    function openSidebar() {
        sidebar.classList.add('open');
        if (overlay) { overlay.classList.add('show'); document.body.style.overflow = 'hidden'; }
    }
    function closeSidebar() {
        sidebar.classList.remove('open');
        if (overlay) { overlay.classList.remove('show'); document.body.style.overflow = ''; }
    }

    toggle.addEventListener('click', () => {
        sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
    });

    if (overlay) overlay.addEventListener('click', closeSidebar);

    document.addEventListener('click', (event) => {
        if (window.innerWidth > 992) return;
        if (sidebar.contains(event.target) || toggle.contains(event.target)) return;
        closeSidebar();
    });

    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeSidebar(); });
});
