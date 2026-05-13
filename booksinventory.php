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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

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

    <?php
                include 'inc/config/db_config.php';

                if(isset($_GET['delete'])){

                    $id =  $_GET['delete'];
                // sql to delete a record
                $sql = "DELETE FROM books WHERE book_id=$id";

                if (mysqli_query($conn, $sql)) {
                echo "
                                        <script>
                                        const Toast = Swal.mixin({
                                        toast: true,
                                        position: 'top-end',
                                        showConfirmButton: false,
                                        timer: 2000,
                                        });

                                        Toast.fire({
                                        icon: 'error',
                                        title: 'Book Deleted Successfully!'
                                        });
                                    
                                        </script>
                                        ";

                } else {
                echo "Error deleting record: " . mysqli_error($conn);
                }



                }



?>
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
        <!-- Top Bar / Header (Sticky to stay at the top of the scrolling main area) -->
       
        <?php include 'inc/header.php';?>
        <!-- Dashboard Content -->
        <div class="p-6 md:p-10 space-y-8">
            
            <!-- 2.1. Statistics Cards -->
            <div class="bg-white p-6 rounded-2xl shadow-xl space-y-6">
                
                <!-- Top Controls: Search and Add Button -->
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0 md:space-x-4">
                    <div class="w-full md:w-2/3 relative">
                        <i data-lucide="search" class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" placeholder="Search by Title, Author, or ISBN..." id="searchinput"
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary transition duration-150"
                        />
                    </div>
                    <div class="w-full md:w-1/3">
                       <a href="addbooks.php"> <button class="w-full flex items-center justify-center space-x-2 py-3 px-4 bg-primary text-white font-semibold rounded-xl hover:bg-indigo-700 transition duration-200 shadow-lg shadow-primary/30">
                            <i data-lucide="library-big" class="w-5 h-5"></i>
                            <span>Add New Book</span>
                        </button></a>
                    </div>
                </div>

                <!-- Books List Table -->
                <div class="overflow-x-auto mt-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Current Book Holdings</h3>
                    
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book Cover</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title / ISBN</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">Author</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Qty</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Available</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="bookstable">
                                                            <?php
                                include 'inc/config/db_config.php';

                                $sql = "SELECT * FROM books";
                                $result = mysqli_query($conn, $sql);

                                if (mysqli_num_rows($result) > 0) {

                                    while ($row = mysqli_fetch_assoc($result)) {

                                        // STATUS LOGIC
                                        $available = $row['available_copies'];
                                        $status = $available <= 5 ? "Out Of Stock" : "In Stock";
                                        $statusColor = $available <= 5 ? "bg-red-100 text-red-800" : "bg-green-100 text-green-800";
                                        $availableColor = $available <= 5 ? "text-red-600" : "text-green-600";
                                        $imagePath = "uploads/books/" . $row['image'];

                                        if (!empty($row['image']) && file_exists($imagePath)) {
                                            $bookImage = $imagePath;
                                        } else {
                                            $bookImage = "assets/no-image.png"; // fallback image
                                        }

                                ?>

                                <tr class="hover:bg-gray-50">
                                     <!-- IMAGE -->
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <img src="<?= $bookImage ?>" 
                                            class="w-30 h-20 object-cover rounded-md shadow-sm border" 
                                            alt="Book Cover">
                                    </td>

                                    <!-- TITLE + ISBN -->
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-900"><?= $row['title']; ?></div>
                                        <div class="text-xs text-gray-500">ISBN: <?= $row['isbn']; ?></div>
                                    </td>

                                    <!-- AUTHOR -->
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 hidden sm:table-cell">
                                        <?= $row['author']; ?>
                                    </td>

                                    <!-- TOTAL QTY -->
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-700">
                                        <?= $row['total_copies']; ?>
                                    </td>

                                    <!-- AVAILABLE QTY -->
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-bold <?= $availableColor; ?>">
                                        <?= $row['available_copies']; ?>
                                    </td>

                                    <!-- STATUS -->
                                    <td class="px-4 py-4 whitespace-nowrap text-center">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $statusColor; ?>">
                                            <?= $status; ?>
                                        </span>
                                    </td>

                                    <!-- ACTIONS -->
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center space-x-2">

                                            <!-- EDIT -->
                                            <a href="editbooks.php?id=<?= $row['book_id']; ?>" 
                                            title="Edit Book" class="text-primary hover:text-indigo-700">
                                                <i data-lucide="edit-3" class="w-5 h-5"></i>
                                            </a>

                                            <!-- DELETE -->
                                             <a href="javascript:void(0);" 
                                                onclick="confirmDelete(<?= $row['book_id']; ?>)" 
                                                title="Delete Book" 
                                                class="text-red-600 hover:text-red-900">
                                                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                                                </a>


                                        </div>
                                    </td>

                                </tr>

                                <?php
                                    } // while loop end

                                } else {
                                    echo "<tr><td colspan='6' class='text-center py-4 text-gray-500'>No books found</td></tr>";
                                }


                                ?>

                            
                            <!-- Book Item 1 -->
                            

                           
                            <!-- Book Item 3 -->
                            
                            
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination Placeholder -->
               <?php include 'inc/paginationplaceholder.php';?>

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
      
                function confirmDelete(id) {
                    Swal.fire({
                        title: "Are you sure?",
                        text: "This book will be permanently deleted!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#e3342f",
                        cancelButtonColor: "#6c757d",
                        confirmButtonText: "Yes, delete it",
                        cancelButtonText: "Cancel",
                        reverseButtons: true,
                        showClass: {
                            popup: 'animate__animated animate__zoomIn'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__zoomOut'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Redirect to same page with ?delete=id
                            window.location.href = "?delete=" + id;
                        }
                    });
                }

                document.getElementById("searchinput").addEventListener("keyup", function () {
                let filter = this.value.toLowerCase();
                let rows = document.querySelectorAll("#bookstable tr");

                rows.forEach(row => {
                    let text = row.textContent.toLowerCase();
                    row.style.display = text.includes(filter) ? "" : "none";
                });
            });


    </script>

</body>
</html>





