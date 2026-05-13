<?php
include 'inc/config/db_config.php';


// TOTAL BOOKS
$totalBooks = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) AS total FROM books"))['total'];

// TOTAL MEMBERS
$totalReturnedBooks = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) AS total FROM transactions WHERE return_date <> '0000-00-00'"))['total'];


// TOTAL ISSUED BOOKS
$issuedBooks = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) AS total FROM transactions "))['total'];

// TOTAL OVERDUE BOOKS
$overdueBooks = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) AS total FROM transactions 
     WHERE return_date = '0000-00-00' 
     AND due_date < CURDATE()"
))['total'];

// TOP 5 TRENDING BOOKS (Most Issued)
$topBooks = mysqli_query($conn, "
    SELECT books.title, COUNT(transactions.transaction_id) AS total_issued
    FROM transactions
    INNER JOIN books ON books.book_id = transactions.book_id
   
    GROUP BY transactions.book_id
    ORDER BY total_issued DESC
    LIMIT 5
");


?>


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
        <div class="p-6 md:p-10 space-y-8">
            
            <!-- 2.1. Statistics Cards -->
           <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- Total Books -->
                <div class="bg-white p-6 rounded-2xl shadow-xl border-b-4 border-primary hover:shadow-2xl transition duration-300">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-primary/10 rounded-full">
                            <i data-lucide="book-open" class="w-6 h-6 text-primary"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Total Books</p>
                            <p class="text-3xl font-bold text-gray-900 counter" data-count="<?= $totalBooks; ?>">0</p>
                        </div>
                    </div>
                </div>

                <!-- Total Members -->
                <div class="bg-white p-6 rounded-2xl shadow-xl border-b-4 border-green-500 hover:shadow-2xl transition duration-300">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-green-500/10 rounded-full">
                            <i data-lucide="users-round" class="w-6 h-6 text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Total Returned Books</p>
                            <p class="text-3xl font-bold text-gray-900 counter" data-count="<?= $totalReturnedBooks; ?>">0</p>
                        </div>
                    </div>
                </div>

                <!-- Books Issued -->
                <div class="bg-white p-6 rounded-2xl shadow-xl border-b-4 border-yellow-500 hover:shadow-2xl transition duration-300">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-yellow-500/10 rounded-full">
                            <i data-lucide="package-open" class="w-6 h-6 text-yellow-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Books Issued</p>
                            <p class="text-3xl font-bold text-gray-900 counter" data-count="<?= $issuedBooks; ?>">0</p>
                        </div>
                    </div>
                </div>

                <!-- Overdue Books -->
                <div class="bg-white p-6 rounded-2xl shadow-xl border-b-4 border-red-500 hover:shadow-2xl transition duration-300">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-red-500/10 rounded-full">
                            <i data-lucide="clock" class="w-6 h-6 text-red-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Overdue Books</p>
                            <p class="text-3xl font-bold text-gray-900 counter" data-count="<?= $overdueBooks; ?>">0</p>
                        </div>
                    </div>
                </div>

            </section>

            
            <!-- 2.2. Quick Actions and Activity -->
            <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Column 1 & 2: Recent Activity Table (2/3 width on desktop) -->
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-xl space-y-4 overflow-x-auto">
                    <h3 class="text-xl font-bold text-gray-800">Recent Transactions</h3>
                    <div class="overflow-x-auto">
                        <?php
                            include 'inc/config/db_config.php';

                            $sql = "
                                SELECT t.*, b.title 
                                FROM transactions t
                                JOIN books b ON t.book_id = b.book_id
                                ORDER BY t.transaction_id DESC
                                LIMIT 6
                            ";

                            $result = mysqli_query($conn, $sql);
                            ?>

                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book Title</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {

                                            // transaction type
                                            $type = ($row['return_date'] == "0000-00-00") ? "Issued" : "Returned";
                                            $badgeColor = ($type == "Issued") 
                                                            ? "bg-green-100 text-green-800" 
                                                            : "bg-red-100 text-red-800";

                                            // date formatting
                                            $date = ($type == "Issued") ? $row['issue_date'] : $row['return_date'];
                                            $formattedDate = date("M d, Y", strtotime($date));
                                    ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                <?= $row['title']; ?>
                                            </td>

                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= $row['member_id']; ?>
                                            </td>

                                            <td class="px-4 py-4 whitespace-nowrap text-xs">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $badgeColor; ?>">
                                                    <?= $type; ?>
                                                </span>
                                            </td>

                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= $formattedDate; ?>
                                            </td>
                                        </tr>

                                    <?php 
                                        }
                                    } else { 
                                    ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-gray-500">
                                                No recent transactions found
                                            </td>
                                        </tr>
                                    <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Column 3: Quick Actions (1/3 width on desktop) -->
                <div class="lg:col-span-1 bg-white p-6 rounded-2xl shadow-xl space-y-6">
                    <h3 class="text-xl font-bold text-gray-800">Quick Actions</h3>
                    
                    <div class="space-y-4">
                        <a class="block" href="issuehistory.php"><button class="w-full flex items-center justify-center space-x-2 py-3 px-4 bg-primary text-white font-semibold rounded-xl hover:bg-indigo-700 transition duration-200 shadow-lg shadow-primary/30">
                            <i data-lucide="log-in" class="w-5 h-5"></i>
                            <span>Issue Book</span>
                        </button>
                        </a>
                        <a class="block" href="issuehistory.php"><button class="w-full flex items-center justify-center space-x-2 py-3 px-4 bg-green-500 text-white font-semibold rounded-xl hover:bg-green-600 transition duration-200 shadow-lg shadow-green-500/30">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                            <span>Return Book</span>
                        </button>
                        </a>
                        <a class="block" href="addbooks.php"><button class="w-full flex items-center justify-center space-x-2 py-3 px-4 bg-yellow-500 text-white font-semibold rounded-xl hover:bg-yellow-600 transition duration-200 shadow-lg shadow-yellow-500/30">
                            <i data-lucide="plus" class="w-5 h-5"></i>
                            <span>Add New Book</span>
                        </button>
                        </a>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <h4 class="text-lg font-bold text-gray-800 mb-3">Library Capacity</h4>
                        <div class="relative pt-1">
                            <div class="flex mb-2 items-center justify-between">
                                <div>
                                    <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-primary bg-primary/10">
                                        Shelf Utilization (78%)
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs font-semibold inline-block text-primary">
                                        9,711 / 12,450
                                    </span>
                                </div>
                            </div>
                            <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-indigo-200">
                                <div style="width:78%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-primary rounded-lg"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 2.3. Analytics Placeholder -->
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                 <!-- Book Category Distribution Placeholder -->
                <div class="bg-white p-6 rounded-2xl shadow-xl">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Book Category Distribution</h3>
                    <!-- Placeholder for a simple chart/graphic -->
                    <div class="h-64 flex items-center justify-center border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 text-gray-500">
                        <p>Chart Placeholder: Categories (e.g., Science, Arts, Fiction)</p>
                    </div>
                </div>

                <!-- Trending Books Placeholder -->
                <div class="bg-white p-6 rounded-2xl shadow-xl">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Top 5 Trending Books</h3>

                    <ul class="space-y-2">
                        <?php 
                        $colors = ["border-primary text-primary", "border-green-500 text-green-600", "border-yellow-500 text-yellow-600", "border-red-500 text-red-600", "border-blue-500 text-blue-600"];
                        $i = 0;

                        if (mysqli_num_rows($topBooks) > 0) {
                            while($row = mysqli_fetch_assoc($topBooks)) {
                        ?>
                                <li class="p-3 border-l-4 <?= $colors[$i] ?> bg-gray-50 rounded-lg flex justify-between items-center font-medium">
                                    <span><?= ($i+1) . ". " . $row['title']; ?></span>
                                    <span class="text-sm <?= $colors[$i] ?>">Issued: <?= $row['total_issued']; ?></span>
                                </li>
                        <?php
                                $i++;
                            }
                        } else {
                            echo "<p class='text-gray-500'>No issue records found.</p>";
                        }
                        ?>
                    </ul>
                </div>

            </section>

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
       
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll(".counter");

    counters.forEach(counter => {
        let target = +counter.getAttribute("data-count");
        let count = 0;
        let speed = target / 50; // animation speed

        let updateCount = () => {
            if (count < target) {
                count += speed;
                counter.textContent = Math.floor(count);
                requestAnimationFrame(updateCount);
            } else {
                counter.textContent = target.toLocaleString();
            }
        };

        updateCount();
    });
});


    </script>

</body>
</html>



