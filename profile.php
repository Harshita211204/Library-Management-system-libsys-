<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Library Management Dashboard</title>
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
        /* Custom scrollbar for better look */
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #9ca3af; /* Gray 400 */
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background-color: #f3f4f6; /* Light background */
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
<?php include 'inc/logincheck.php';?>
<body class="h-screen flex overflow-hidden"> <!-- CHANGED: Use h-screen and overflow-hidden on body -->

    <!-- 
        ==================================================
        1. SIDEBAR NAVIGATION
        ==================================================
    -->
   <?php include 'inc/sidebar.php';?>

    <!-- Overlay for mobile sidebar -->
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black opacity-50 z-20 hidden sm:hidden"></div>

    <!-- 
        ==================================================
        2. MAIN CONTENT AREA (Scrollable)
        ==================================================
    -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
        <!-- Top Bar / Header (Sticky to stay at the top of the scrolling main area) -->
       
        <?php include 'inc/header.php';?>
        <!-- Dashboard Content -->
    <div class="p-6 md:p-10 flex-1 space-y-8">
        <div class="max-w-4xl mx-auto space-y-8">
                
                <!-- Profile Information Card -->
                <div class="bg-white p-6 rounded-2xl shadow-xl flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-6">
                    
                    <!-- Avatar Section -->
                    <div class="flex-shrink-0">
                        <div class="w-32 h-32 md:w-40 md:h-40 bg-indigo-100 rounded-full flex items-center justify-center text-primary font-bold text-4xl shadow-md border-4 border-white">
                            A
                        </div>
                        <button class="block mt-2 mx-auto text-xs text-primary hover:underline font-medium">Change Photo</button>
                    </div>

                    <!-- Details Section -->
                    <div class="flex-1 text-center md:text-left pt-4 md:pt-0">
                        <h3 class="text-3xl font-extrabold text-gray-800">Admin User</h3>
                        <p class="text-lg text-indigo-600 font-semibold mb-3">Librarian (System Administrator)</p>
                        
                        <div class="space-y-2 text-gray-600">
                            <p class="flex items-center justify-center md:justify-start space-x-2">
                                <i data-lucide="mail" class="w-4 h-4 text-gray-400"></i>
                                <span>admin.librarian@libsys.edu</span>
                            </p>
                            <p class="flex items-center justify-center md:justify-start space-x-2">
                                <i data-lucide="user" class="w-4 h-4 text-gray-400"></i>
                                <span>User ID: LS-ADM-1001</span>
                            </p>
                            <p class="flex items-center justify-center md:justify-start space-x-2">
                                <i data-lucide="calendar" class="w-4 h-4 text-gray-400"></i>
                                <span>Joined: January 2023</span>
                            </p>
                        </div>
                        
                        <button class="mt-4 px-4 py-2 bg-red-500 text-white font-semibold rounded-xl hover:bg-red-600 transition duration-200 shadow-md">
                            Log Out
                        </button>
                    </div>

                </div>

                <!-- Update Profile Details Form -->
                <div class="bg-white p-6 rounded-2xl shadow-xl">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2">Update Information</h3>
                    <form class="space-y-4">
                        
                        <!-- Full Name -->
                        <div>
                            <label for="full_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" id="full_name" value="Admin User" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary transition duration-150">
                        </div>
                        
                        <!-- Email (Read-Only as key identifier) -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address (Cannot be changed)</label>
                            <input type="email" id="email" value="admin.librarian@libsys.edu" readonly 
                                   class="w-full px-4 py-2 border border-gray-200 bg-gray-100 rounded-xl cursor-not-allowed">
                        </div>

                        <button type="submit" class="w-full sm:w-auto flex items-center space-x-2 py-2 px-6 bg-primary text-white font-semibold rounded-xl hover:bg-indigo-700 transition duration-200 shadow-md shadow-primary/30">
                            <i data-lucide="save" class="w-5 h-5"></i>
                            <span>Save Profile Changes</span>
                        </button>
                    </form>
                </div>
                
                <!-- Security Settings Card -->
                <div class="bg-white p-6 rounded-2xl shadow-xl">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2">Security</h3>
                    <form class="space-y-4">
                        
                        <!-- New Password -->
                        <div>
                            <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                            <input type="password" id="new_password" placeholder="Enter new password" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary transition duration-150">
                        </div>
                        
                        <!-- Confirm Password -->
                        <div>
                            <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                            <input type="password" id="confirm_password" placeholder="Confirm new password"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary transition duration-150">
                        </div>

                        <button type="submit" class="w-full sm:w-auto flex items-center space-x-2 py-2 px-6 bg-yellow-500 text-white font-semibold rounded-xl hover:bg-yellow-600 transition duration-200 shadow-md shadow-yellow-500/30">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                            <span>Change Password</span>
                        </button>
                    </form>
                </div>

            </div>
    </div>    

        <!-- Footer -->
        <?php include 'inc/footer.php';?>
    </main>

    <!-- 
        ==================================================
        3. JAVASCRIPT FOR RESPONSIVENESS (Sidebar Toggle)
        ==================================================
    -->
    <script>
       <?php include 'assets/js/base.js';?>
    </script>

</body>
</html>

