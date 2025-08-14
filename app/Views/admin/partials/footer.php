<!-- JS Toggle Sidebar -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');

    // Restore sidebar state from localStorage
    if (localStorage.getItem('sidebarState') === 'collapsed') {
        sidebar.classList.add('collapsed');
    }

    // Toggle sidebar on button click
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('collapsed');
            // Save state to localStorage
            localStorage.setItem('sidebarState', sidebar.classList.contains('collapsed') ? 'collapsed' : 'expanded');
        });
    }

    // Animate counters (dashboard cards)
    const counters = document.querySelectorAll('.card p');
    const duration = 700;

    counters.forEach(counter => {
        const target = parseInt(counter.textContent.replace(/\D/g, '')) || 0;
        counter.textContent = '0';
        let startTime = null;

        function updateCount(currentTime) {
            if (!startTime) startTime = currentTime;
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            counter.textContent = Math.floor(progress * target);
            if (progress < 1) {
                requestAnimationFrame(updateCount);
            } else {
                counter.textContent = target;
            }
        }

        requestAnimationFrame(updateCount);
    });
});
</script>

</body>
</html>
