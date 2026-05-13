<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | LibSys</title>
    <!-- Load Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* Light gray background */
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .login-card {
            background-color: white;
            padding: 2.5rem; /* p-10 */
            border-radius: 1.5rem; /* rounded-3xl */
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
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
<body>

<?php 
session_start();
include 'inc/config/db_config.php';

if(isset($_POST['login'])){

    $loginid =  $_POST['username'];
    $loginpassword =  $_POST['password'];

    $query = "SELECT username,password FROM admins WHERE username='$loginid' AND password='$loginpassword'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $_SESSION['admin_name'] = $loginid;

        header("Location: dashboard.php");
        exit;

    } else {

        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Login Failed!',
                text: 'Invalid Username or Password!',
                icon: 'error',
                showClass: { popup: 'animate__animated animate__shakeX' },
                hideClass: { popup: 'animate__animated animate__fadeOutUp' },
                confirmButtonColor: '#4F46E5'
            });
        </script>
        ";
    }
}
?>



    <!-- Admin Login Card -->
    <div class="login-card w-full max-w-sm mx-auto">
        <div class="flex flex-col items-center mb-8">
            <div class="flex items-center space-x-2 text-primary">
                <i data-lucide="book-open-text" class="w-10 h-10"></i>
                <h1 class="text-3xl font-bold tracking-wider">LibSys Admin</h1>
            </div>
            <p class="text-gray-500 mt-2">Sign in to manage the college library.</p>
        </div>

        <form action="" method="POST" class="space-y-6">
            
            <!-- Username/ID Input -->
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Admin ID / Username</label>
                <div class="relative">
                    <i data-lucide="user" class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="username" name="username" required 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary transition duration-150"
                           placeholder="Enter your ID"
                    />
                </div>
            </div>

            <!-- Password Input -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <i data-lucide="lock" class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="password" id="password" name="password" required 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary transition duration-150"
                           placeholder="••••••••"
                    />
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-primary rounded border-gray-300 focus:ring-primary">
                        <label for="remember-me" class="ml-2 block text-sm text-gray-900">Remember me</label>
                    </div>

                    <a href="#" class="text-sm font-medium text-primary hover:text-indigo-700">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" name="login"class="w-full flex items-center justify-center space-x-2 py-3 px-4 bg-primary text-white font-semibold rounded-xl hover:bg-indigo-700 transition duration-200 shadow-lg shadow-primary/30 transform hover:scale-[1.01]">
                    <i data-lucide="log-in" class="w-5 h-5"></i>
                    <span>Log In</span>
                </button>
            </div>
        </form>

    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();
    </script>

</body>
</html>