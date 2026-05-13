 <aside id="sidebar" class="sidebar fixed z-30 inset-y-0 left-0 w-64 bg-primary text-white p-4 space-y-6 transform -translate-x-full sm:relative sm:translate-x-0 sm:shadow-xl custom-scrollbar overflow-y-auto">
        <!-- Logo/Title -->
        <div class="flex items-center space-x-2 border-b border-indigo-400 pb-4">
            <i data-lucide="book-open-text" class="w-8 h-8 text-white"></i>
            <h1 class="text-2xl font-bold tracking-wider">LibSys</h1>
        </div>

        <!-- Navigation Links -->
        <nav class="space-y-2">
            <a href="dashboard.php" class="flex items-center space-x-3 p-3 rounded-xl  hover:bg-indigo-800 transition duration-150 ">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="booksinventory.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-indigo-700 transition duration-150">
                <i data-lucide="book" class="w-5 h-5"></i>
                <span>Books Inventory</span>
            </a>
            <!-- <a href="studentlist.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-indigo-700 transition duration-150">
                <i data-lucide="users" class="w-5 h-5"></i>
                <span>Members & Students</span>
            </a> -->
            <a href="issuehistory.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-indigo-700 transition duration-150">
                <i data-lucide="history" class="w-5 h-5"></i>
                <span>Issue History</span>
            </a>
            <a href="index.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-indigo-700 transition duration-150">
                <i data-lucide="log-out" class="w-5 h-5"></i>
                <span>Logout</span>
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

    <!-- ACTIVE TAB CSS -->
<style>
    .active-tab {
        background-color: #4338ca !important; /* indigo-700 */
        font-weight: 600 !important;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2) !important;
    }
</style>


<!-- JAVASCRIPT FOR ACTIVE TAB -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        let currentPage = window.location.pathname.split("/").pop();

        document.querySelectorAll("#sidebar nav a").forEach(link => {
            let linkPage = link.getAttribute("href");

            if (linkPage === currentPage) {
                link.classList.add("active-tab");
            }
        });
    });
</script>