</main>
    <script>
    document.getElementById('menuToggle')?.addEventListener('click', function() {
        const nav = document.getElementById('adminNav');
        nav.classList.toggle('active');
        this.innerHTML = nav.classList.contains('active') ? 
            '<i class="fas fa-times"></i>' : 
            '<i class="fas fa-bars"></i>';
    });

    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        const nav = document.getElementById('adminNav');
        const toggle = document.getElementById('menuToggle');
        if (nav?.classList.contains('active') && 
            !nav.contains(e.target) && 
            !toggle.contains(e.target)) {
            nav.classList.remove('active');
            toggle.innerHTML = '<i class="fas fa-bars"></i>';
        }
    });
    </script>
    <footer class="admin-footer">
        <p>&copy; <?php echo date('Y'); ?> LifeBank Admin Panel. All rights reserved.</p>
    </footer>
</body>
</html>