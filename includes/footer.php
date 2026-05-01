<?php // includes/footer.php ?>
    </main> <!-- End container defined in header -->
    <footer style="text-align: center; padding: 30px 0; color: var(--text-secondary); margin-top: 50px;">
        <p>© <?php echo date('Y'); ?> Student Nexus Forum. Built for easy learning.</p>
    </footer>
    
    <!-- Main JS for interactivity -->
    <script>
        // Simple script to handle voting interactions globally if needed
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        });
    </script>
</body>
</html>