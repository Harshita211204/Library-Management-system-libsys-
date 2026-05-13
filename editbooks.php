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

    <!-- edit backend php -->
<?php
include 'inc/config/db_config.php';

// ---------------------------------
// UPDATE BOOK (WHEN FORM SUBMITTED)
// ---------------------------------
if (isset($_POST['update'])) {

    $id             = $_POST['bid'];
    $title          = $_POST['title'];
    $author         = $_POST['author'];
    $category       = $_POST['category'];
    $totalqty       = $_POST['total_qty'];
    $availableqty   = $_POST['available_qty'];
    $isbn           = $_POST['isbn'];
    $description    = $_POST['description'];

    // ---------------------------------
    // FETCH OLD IMAGE
    // ---------------------------------
    $oldImage = "";
    $getImg = mysqli_query($conn, "SELECT image FROM books WHERE book_id='$id'");
    if ($getImgRow = mysqli_fetch_assoc($getImg)) {
        $oldImage = $getImgRow['image'];
    }

    // ---------------------------------
    // IMAGE UPLOAD LOGIC
    // ---------------------------------
    $image_name = $oldImage; // default = old image

    if (isset($_FILES['book_cover']['name']) && $_FILES['book_cover']['name'] != "") {

        $image_name = time() . "_" . $_FILES['book_cover']['name'];
        $image_tmp = $_FILES['book_cover']['tmp_name'];
        $upload_path = "uploads/books/" . $image_name;

        // Create directory if not exists
        if (!is_dir("uploads/books")) {
            mkdir("uploads/books", 0777, true);
        }

        move_uploaded_file($image_tmp, $upload_path);
    }

    // ---------------------------------
    // FINAL UPDATE QUERY
    // ---------------------------------
    $sql = "UPDATE books SET 
                title='$title',
                author='$author',
                isbn='$isbn',
                category='$category',
                total_copies='$totalqty',
                available_copies='$availableqty',
                description='$description',
                image='$image_name'
            WHERE book_id='$id'";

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
            title: 'Book Updated Successfully!'
            });
            window.setTimeout(function(){
                window.location='booksinventory.php';
            }, 2000);
            </script>
            ";

    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

?>
    <!-- end edit backend -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
        <!-- Top Bar / Header (Sticky to stay at the top of the scrolling main area) -->
       
        <?php include 'inc/header.php';?>
        <!-- Dashboard Content -->
        <div class="p-6 md:p-10 space-y-8">
            
            <!-- 2.1. start section ------------------------------------------>
            

    <div class="bg-white p-8 rounded-2xl shadow-xl max-w-4xl mx-auto">

        <!-- Heading -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Edit Book
            </h2>
            <a href="booksinventory.php"
               class="flex items-center space-x-2 bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-xl transition">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
                <span>Back</span>
            </a>
        </div>

            <?php
                                include 'inc/config/db_config.php';
                                $id = $_GET['id'];

                                $sql = "SELECT * FROM books WHERE book_id=$id";
                                $result = mysqli_query($conn, $sql);

                                if (mysqli_num_rows($result) > 0) {

                                    while ($row = mysqli_fetch_assoc($result)) {

                                        // STATUS LOGIC
                                        // $available = $row['available_copies'];
                                        // $status = $available <= 5 ? "Out Of Stock" : "In Stock";
                                        // $statusColor = $available <= 5 ? "bg-red-100 text-red-800" : "bg-green-100 text-green-800";
                                        // $availableColor = $available <= 5 ? "text-red-600" : "text-green-600";
                                        $imagePath = "uploads/books/" . $row['image'];

                                        if (!empty($row['image']) && file_exists($imagePath)) {
                                            $bookImage = $imagePath;
                                        } else {
                                            $bookImage = "assets/no-image.png"; // fallback image
                                        }

                                ?>

                                 <!-- Form -->
                                    <form action="" method="post" enctype="multipart/form-data" class="space-y-6">

                                        <!-- Book Title & Author -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="font-semibold text-gray-700">Book Title</label>
                                                <input type="text" name="title" value=<?php echo $row['title']?>
                                                    class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary">
                                            </div>

                                            <div>
                                                <label class="font-semibold text-gray-700">Author</label>
                                                <input type="text" name="author" value=<?php echo $row['author']?>
                                                    class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary">
                                            </div>
                                        </div>

                                        <!-- ISBN & Category -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="font-semibold text-gray-700">ISBN Number</label>
                                                <input type="text" name="isbn" value=<?php echo $row['isbn']?>
                                                    class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary">
                                            </div>

                                            <div>
                                                <label class="font-semibold text-gray-700">Category</label>
                                                <select name="category"
                                                    class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl bg-white focus:ring-primary focus:border-primary">

                                                    <option value="Science & Tech" <?= ($row['category']=="Science & Tech"?"selected":"") ?>>Science & Tech</option>
                                                    <option value="Computer Science" <?= ($row['category']=="Computer Science"?"selected":"") ?>>Computer Science</option>
                                                    <option value="Commerce" <?= ($row['category']=="Commerce"?"selected":"") ?>>Commerce</option>
                                                    <option value="Arts" <?= ($row['category']=="Arts"?"selected":"") ?>>Arts</option>
                                                    <option value="Literature" <?= ($row['category']=="Literature"?"selected":"") ?>>Literature</option>
                                                    <option value="Fiction" <?= ($row['category']=="Fiction"?"selected":"") ?>>Fiction</option>

                                                </select>
                                            </div>
                                        </div>

                                        <!-- Quantity -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="font-semibold text-gray-700">Total Quantity</label>
                                                <input type="number" name="total_qty" value=<?php echo $row['total_copies']?>
                                                    class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary">
                                            </div>

                                            <div>
                                                <label class="font-semibold text-gray-700">Available</label>
                                                <input type="number" name="available_qty" value=<?php echo $row['available_copies']?>
                                                    class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary">
                                            </div>

                                           
                                        </div>
                                        <!-- id  -->
                                         <input type="text" name = "bid" value = "<?php echo $row['book_id'];?>   ">

                                        <!-- Description -->
                                        <div>
                                            <label class="font-semibold text-gray-700">Book Description</label>
                                            <textarea name="description" rows="4" 
                                                class="w-full mt-2 px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary"><?php echo $row['description']; ?></textarea>
                                        </div>

                                        <!-- Current Image -->
                                         <div>
                                            <label class="font-semibold text-gray-700">Current Book Cover</label>

                                            <div class="mt-3 flex items-center space-x-4">
                                                <img src="<?php echo $bookImage; ?>" class="w-28 h-40 rounded-xl shadow-md object-cover">

                                                <div>
                                                    <p class="text-gray-600 text-sm mb-2">Replace book cover:</p>

                                                    <label class="cursor-pointer bg-primary text-white px-5 py-2 rounded-xl hover:bg-indigo-700 transition shadow-lg">
                                                        Upload New Image
                                                        <input type="file" name="book_cover" class="hidden">
                                                    </label>
                                                    <p class="text-xs text-gray-400 mt-2">PNG, JPG — Max 2MB</p>
                                                </div>
                                            </div>
                                         </div>

                                        <!-- Submit Button -->
                                        <div class="flex justify-end pt-4">
                                            <button type="submit" name="update"
                                                class="px-8 py-3 bg-primary text-white font-semibold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-primary/30">
                                                Update Book
                                            </button>
                                        </div>

                                    </form>

                                <?php
                                    } // while loop end

                                } else {
                                    echo "<tr><td colspan='6' class='text-center py-4 text-gray-500'>No books found</td></tr>";
                                }


                                ?>

       

    </div>



<!-- +++++++++++++++++++++++++++++++++++end secion -->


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