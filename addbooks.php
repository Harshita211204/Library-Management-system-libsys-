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

    <!-- backend for adding books to the database -->
    <?php
            include 'inc/config/db_config.php';

            if (isset($_POST['submit'])) {

                $title          = $_POST['title'];
                $author         = $_POST['author'];
                $category       = $_POST['category'];
                $totalqty       = $_POST['total_qty'];
                $availableqty   = $_POST['available_qty']; // corrected spelling
                $isbn           = $_POST['isbn'];
                
                $description    = $_POST['description'];

                // ---------------------------------
                // 1. Upload Book Cover Image
                // ---------------------------------
                $image_name = "";

                if (isset($_FILES['book_cover']['name']) && $_FILES['book_cover']['name'] != "") {

                    $image_name = time() . "_" . $_FILES['book_cover']['name'];
                    $image_tmp = $_FILES['book_cover']['tmp_name'];
                    $upload_path = "uploads/books/" . $image_name;

                    // Create folder if not exists
                    if (!is_dir("uploads/books")) {
                        mkdir("uploads/books", 0777, true);
                    }

                    move_uploaded_file($image_tmp, $upload_path);
                }

                // ---------------------------------
                // 2. INSERT Query
                // ---------------------------------
                $sql = "INSERT INTO books 
                        (title, author, category, isbn, total_copies, available_copies, description, image, created_at) 
                        VALUES 
                        ('$title', '$author', '$category', '$isbn', '$totalqty', '$availableqty', '$description', '$image_name', NOW())";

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
                        icon: 'success',
                        title: 'Book Added Successfully!'
                        });
                        window.setTimeout(function(){
                            window.location='booksinventory.php';
                        }, 2000);
                        </script>
                        ";

                } else {
                    echo "Error: " . mysqli_error($conn);
                }
            }
        ?>



    <!-- backend end -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
        <!-- Top Bar / Header (Sticky to stay at the top of the scrolling main area) -->
       
        <?php include 'inc/header.php';?>
        <!-- Dashboard Content -->
        <div class="p-6 md:p-10 space-y-8">
            
            <!-- 2.1. start section -->
           

                <div class="bg-white p-8 rounded-2xl shadow-xl max-w-4xl mx-auto">

                    <!-- Heading -->
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">
                            Add New Book
                        </h2>
                        <a href="booksinventory.php"
                        class="flex items-center space-x-2 bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-xl transition">
                            <i data-lucide="arrow-left" class="w-5 h-5"></i>
                            <span>Back</span>
                        </a>
                    </div>

                    <!-- Form -->
                    <form action="" method="post" enctype="multipart/form-data" class="space-y-6">

                        <!-- Book Title & Author -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="font-semibold text-gray-700">Book Title</label>
                                <input type="text" name="title" placeholder="Enter book title"
                                    class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary">
                            </div>

                            <div>
                                <label class="font-semibold text-gray-700">Author</label>
                                <input type="text" name="author" placeholder="Enter author name"
                                    class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary">
                            </div>
                        </div>

                        <!-- ISBN & Category -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="font-semibold text-gray-700">ISBN Number</label>
                                <input type="text" name="isbn" placeholder="978-XXXXXXXXXX"
                                    class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary">
                            </div>

                            <div>
                                <label class="font-semibold text-gray-700">Category</label>
                                <select name="category"
                                        class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl bg-white focus:ring-primary focus:border-primary">
                                    <option value="">Select Category</option>
                                    <option>Science & Tech</option>
                                    <option>Commerce</option>
                                    <option>Arts</option>
                                    <option>Literature</option>
                                    <option>Fiction</option>
                                    <option>Non-Fiction</option>
                                </select>
                            </div>
                        </div>

                        <!-- Quantity -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="font-semibold text-gray-700">Total Quantity</label>
                                <input type="number" name="total_qty" min="1"
                                    class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary"
                                    placeholder="50">
                            </div>

                            <div>
                                <label class="font-semibold text-gray-700">Available</label>
                                <input type="number" name="available_qty" min="0"
                                    class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary"
                                    placeholder="48">
                            </div>

                            
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="font-semibold text-gray-700">Book Description</label>
                            <textarea name="description" rows="4" placeholder="Write book description..."
                                class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary"></textarea>
                        </div>

                        <!-- Book Cover Upload -->
                        <div>
                            <label class="font-semibold text-gray-700">Upload Book Cover</label>

                            <div
                                class="mt-2 border-2 border-dashed border-gray-300 rounded-xl py-10 flex flex-col items-center justify-center text-gray-500 hover:border-primary transition relative">

                                <i data-lucide="image" class="w-10 h-10 mb-3"></i>

                                <!-- Image Preview -->
                                <img id="previewImage" class="hidden w-90 h-40 object-cover rounded-xl absolute" />

                                <label class="cursor-pointer bg-primary text-white px-6 py-2 rounded-xl hover:bg-indigo-700 transition shadow-lg mt-4">
                                    Upload Image
                                    <input type="file" name="book_cover" id="bookCover" class="hidden" accept="image/*">
                                </label>

                                <p class="mt-2 text-sm text-gray-400">PNG, JPG (Max: 2MB)</p>
                            </div>
                        </div>
                        <!-- Submit Button -->
                        <div class="flex justify-end pt-4">
                            <button type="submit" name="submit"
                                class="px-8 py-3 bg-primary text-white font-semibold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-primary/30">
                                Save Book
                            </button>
                        </div>

                    </form>

                </div>
            <!-- ++++++++++++++++++++++++++++++++++++++end section+++++++++++++++ -->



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

       document.getElementById('bookCover').addEventListener('change', function (event) {
    const file = event.target.files[0];
    const preview = document.getElementById('previewImage');

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove("hidden");
    }
});
    </script>

</body>
</html>