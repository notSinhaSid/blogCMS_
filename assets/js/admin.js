document.addEventListener('DOMContentLoaded', () => {
    const toggle  = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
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

    // Close on overlay click
    if (overlay) overlay.addEventListener('click', closeSidebar);

    // Close on outside click (desktop fallback)
    document.addEventListener('click', (event) => {
        if (window.innerWidth > 992) return;
        if (sidebar.contains(event.target) || toggle.contains(event.target)) return;
        closeSidebar();
    });

    // Close on Escape key
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeSidebar(); });
});
