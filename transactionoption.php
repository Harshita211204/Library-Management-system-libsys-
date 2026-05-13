<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions | LibSys</title>
    <!-- Load Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Custom styles for aesthetic enhancements */
        :root {
            --primary-color: #4f46e5; /* Indigo 600 */
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* Light gray background */
        }
        .sidebar {
            transition: transform 0.3s ease-in-out;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #9ca3af; 
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background-color: #f3f4f6;
        }
        .tab-active {
            border-bottom: 3px solid var(--primary-color);
            color: var(--primary-color);
            font-weight: 600;
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#4f46e5', /* Indigo 600 */
                    }
                }
            }
        }
    </script>
</head>
<body class="h-screen flex overflow-hidden"> 

    <!-- 
        ==================================================
        1. SIDEBAR NAVIGATION (Fixed)
        ==================================================
    -->
    <aside id="sidebar" class="sidebar fixed z-30 inset-y-0 left-0 w-64 bg-primary text-white p-4 space-y-6 transform -translate-x-full sm:relative sm:translate-x-0 sm:shadow-xl custom-scrollbar overflow-y-auto">
        <!-- Logo/Title -->
        <div class="flex items-center space-x-2 border-b border-indigo-400 pb-4">
            <i data-lucide="book-open-text" class="w-8 h-8 text-white"></i>
            <h1 class="text-2xl font-bold tracking-wider">LibSys</h1>
        </div>

        <!-- Navigation Links -->
        <nav class="space-y-2">
            <a href="library_dashboard.html" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-indigo-700 transition duration-150">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="books_inventory.html" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-indigo-700 transition duration-150">
                <i data-lucide="book" class="w-5 h-5"></i>
                <span>Books Inventory</span>
            </a>
            <a href="#" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-indigo-700 transition duration-150">
                <i data-lucide="users" class="w-5 h-5"></i>
                <span>Members & Students</span>
            </a>
            <!-- Highlighted link for current page -->
            <a href="#" class="flex items-center space-x-3 p-3 rounded-xl bg-indigo-700 font-semibold hover:bg-indigo-800 transition duration-150 shadow-lg">
                <i data-lucide="history" class="w-5 h-5"></i>
                <span>Issue History & Txn</span>
            </a>
            <a href="#" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-indigo-700 transition duration-150">
                <i data-lucide="settings" class="w-5 h-5"></i>
                <span>Settings</span>
            </a>
        </nav>

        <!-- User Profile Placeholder -->
        <div class="absolute bottom-0 left-0 w-full p-4 border-t border-indigo-400">
            <div class="flex items-center space-x-3 p-2 hover:bg-indigo-700 rounded-lg cursor-pointer">
                <div class="w-10 h-10 bg-indigo-200 rounded-full flex items-center justify-center text-primary font-bold text-lg">A</div>
                <div>
                    <p class="text-sm font-semibold">Admin User</p>
                    <p class="text-xs text-indigo-200">Librarian</p>
                </div>
            </div>
        </div>

    </aside>

    <!-- Overlay for mobile sidebar -->
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black opacity-50 z-20 hidden sm:hidden"></div>

    <!-- 
        ==================================================
        2. MAIN CONTENT AREA (Scrollable)
        ==================================================
    -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 flex flex-col">
        <!-- Top Bar / Header (Sticky) -->
        <header class="flex items-center justify-between p-4 bg-white shadow-md sticky top-0 z-10">
            <button id="sidebar-toggle-btn" onclick="toggleSidebar()" class="text-gray-600 sm:hidden focus:outline-none">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
            <h2 class="text-xl font-semibold text-gray-800">Book Transactions</h2>
            
            <div class="flex items-center space-x-4">
                <button class="text-gray-500 hover:text-primary transition duration-150">
                    <i data-lucide="bell" class="w-6 h-6"></i>
                </button>
                <div class="w-8 h-8 bg-gray-200 rounded-full">
                    <!-- User Avatar -->
                </div>
            </div>
        </header>

        <!-- Transactions Content Area -->
        <div class="p-6 md:p-10 flex-1 space-y-8">
            
            <
        </div>

        <!-- Footer (Sticky) -->
        <footer class="p-4 text-center text-sm text-gray-500 border-t mt-auto">
            &copy; 2025 College LibSys. All rights reserved.
        </footer>
    </main>

    <!-- 
        ==================================================
        3. JAVASCRIPT FOR RESPONSIVENESS AND TABS
        ==================================================
    -->
    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        
        function toggleSidebar() {
            const isHidden = sidebar.classList.contains('-translate-x-full');
            
            if (isHidden) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; 
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 640) {
                 sidebar.classList.remove('-translate-x-full');
                 overlay.classList.add('hidden');
                 document.body.style.overflow = 'auto'; 
            } else if (window.innerWidth < 640 && !sidebar.classList.contains('-translate-x-full')) {
                 overlay.classList.remove('hidden');
                 document.body.style.overflow = 'hidden'; 
            } else if (window.innerWidth < 640 && sidebar.classList.contains('-translate-x-full')) {
                 overlay.classList.add('hidden');
                 document.body.style.overflow = 'auto'; 
            }
        });

        if (window.innerWidth >= 640) {
             sidebar.classList.remove('-translate-x-full');
        }


        // Tab Switching Logic
        function switchTab(tabName) {
            const issueContainer = document.getElementById('issue-form-container');
            const returnContainer = document.getElementById('return-form-container');
            const issueBtn = document.getElementById('issue-tab-btn');
            const returnBtn = document.getElementById('return-tab-btn');

            // Reset styles
            issueBtn.classList.remove('tab-active');
            issueBtn.classList.remove('text-primary');
            issueBtn.classList.add('text-gray-500');
            
            returnBtn.classList.remove('tab-active');
            returnBtn.classList.remove('text-orange-600');
            returnBtn.classList.add('text-gray-500');


            // Hide both containers
            issueContainer.classList.add('hidden');
            returnContainer.classList.add('hidden');
            
            // Show the active container and apply active styles
            if (tabName === 'issue') {
                issueContainer.classList.remove('hidden');
                issueBtn.classList.add('tab-active', 'text-primary');
                issueBtn.classList.remove('text-gray-500');
            } else if (tabName === 'return') {
                returnContainer.classList.remove('hidden');
                returnBtn.classList.add('tab-active');
                returnBtn.style.borderBottomColor = '#ea580c'; /* Orange-600 */
                returnBtn.classList.add('text-orange-600');
                returnBtn.classList.remove('text-gray-500');
            }
        }

        // Initialize to show Issue tab on load
        document.addEventListener('DOMContentLoaded', () => {
            // Re-apply issue tab styling manually to ensure initial correct state
            const issueBtn = document.getElementById('issue-tab-btn');
            issueBtn.classList.add('tab-active', 'text-primary');
            issueBtn.classList.remove('text-gray-500');
            document.getElementById('return-form-container').classList.add('hidden');
            document.getElementById('issue-form-container').classList.remove('hidden');
        });
    </script>

</body>
</html>