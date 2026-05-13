
        // Initialize Lucide Icons
        lucide.createIcons();

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        
        function toggleSidebar() {
            const isHidden = sidebar.classList.contains('-translate-x-full');
            
            if (isHidden) {
                // Show sidebar
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; // Prevent scrolling background
            } else {
                // Hide sidebar
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.style.overflow = 'auto'; // Re-enable background scrolling
            }
        }

        // Hide sidebar on large screen resize if it was open
        window.addEventListener('resize', () => {
            // sm: 640px breakpoint in Tailwind
            if (window.innerWidth >= 640 && sidebar.classList.contains('-translate-x-full')) {
                // This condition handles the desktop view when sidebar is supposed to be static
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.style.overflow = 'auto'; 
            } else if (window.innerWidth < 640 && !sidebar.classList.contains('-translate-x-full')) {
                 // Ensure overlay is shown on small screens if sidebar is open
                 overlay.classList.remove('hidden');
            }
        });
