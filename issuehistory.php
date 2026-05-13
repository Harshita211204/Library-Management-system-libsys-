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

    <!-- issue book backend  -->
      <?php
            include 'inc/config/db_config.php';

            if (isset($_POST['submit'])) {

                $bookid          = $_POST['issue_book_id'];
                $studentid         = $_POST['studentid'];
                $studnetname       = $_POST['studentname'];
                $issuedate       = $_POST['issuedate'];
                $duedate   = $_POST['duedate']; // corrected spelling
                
                
               

                // ---------------------------------
                // 2. INSERT Query
                // ---------------------------------
                $sql1 = "INSERT INTO transactions 
                        (book_id, member_id, member_name, issue_date, due_date, fine_paid) 
                        VALUES 
                        ('$bookid', '$studentid', '$studnetname', '$issuedate', '$duedate','0.00')";
                $sql2 = "UPDATE books 
             SET available_copies = available_copies - 1 
             WHERE book_id = '$bookid'";        

                if (mysqli_query($conn, $sql1) && mysqli_query($conn, $sql2)) {
                   echo "
                        <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Book Issued!',
                            text: 'The book has been successfully issued.',
                            showConfirmButton: false,
                            timer: 2000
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

        <!-- issue book backend end  -->

        <!-- return book backend -->

        <?php
                include 'inc/config/db_config.php';

                if (isset($_POST['return'])) {

                    $transaction_id = $_POST['transaction_id'];  
                    $book_id        = $_POST['return_book_id'];
                    $return_date    = $_POST['returndate'];
                    $fine_paid      = $_POST['fine'];

                    // 1. UPDATE the Issue record
                    $sql1 = "UPDATE transactions 
                            SET return_date = '$return_date',
                                fine_paid   = '$fine_paid'
                            WHERE transaction_id = '$transaction_id'";

                    // 2. Increase available copies
                    $sql2 = "UPDATE books 
                            SET available_copies = available_copies + 1
                            WHERE book_id = '$book_id'";

                    if (mysqli_query($conn, $sql1) && mysqli_query($conn, $sql2)) {
                       echo "
                            <script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Book Return!',
                                text: 'The book has been successfully returned.',
                                showConfirmButton: false,
                                timer: 2000
                            });
                            window.setTimeout(function(){
                                window.location='issuehistory.php';
                            }, 2000);
                            </script>
                            ";

                    } else {
                        echo "Error: " . mysqli_error($conn);
                    }

                    
                }
                ?>



        <!-- return book backend end -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
        <!-- Top Bar / Header (Sticky to stay at the top of the scrolling main area) -->
       
        <?php include 'inc/header.php';?>
        <!-- Dashboard Content -->
        <div class="p-6 md:p-10 space-y-8">
            
            <!-- 2.1. Statistics Cards -->
           <!-- Issue/Return Cards Container -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Card 1: Issue Book Form -->
                <div class="bg-white p-6 rounded-2xl shadow-xl">
                    <h3 class="text-2xl font-bold text-primary mb-6 flex items-center space-x-2">
                        <i data-lucide="send" class="w-6 h-6"></i>
                        <span>Issue Book</span>
                    </h3>
                    
                    <form class="space-y-4" method = "POST">
                        <div>
                            <label for="issue_book_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Book Title/Author:
                            </label>

                            <select id="issue_book_id" name="issue_book_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-white 
                                        focus:ring-primary focus:border-primary transition duration-150" required>
                                <option value="">Select a Book</option>

                                <?php
                                include 'inc/config/db_config.php';

                                $sql = "SELECT book_id, title, isbn,author FROM books ORDER BY title ASC";
                                $result = mysqli_query($conn, $sql);

                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="'.$row['book_id'].'">'.
                                        $row['title'].' — Author: '.$row['author'].
                                    '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        
                        <div>
                            <label for="issue_member_id" class="block text-sm font-medium text-gray-700 mb-1">Student ID:</label>
                            <input type="text" id="issue_member_id" placeholder="Enter Student ID" name = "studentid"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary transition duration-150" required>
                        </div>
                        <div>
                            <label for="issue_member_name" class="block text-sm font-medium text-gray-700 mb-1">Student Name:</label>
                            <input type="text" id="issue_member_name" placeholder="Enter Member Name" name = "studentname"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary transition duration-150" required>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="issue_date" class="block text-sm font-medium text-gray-700 mb-1">Issue Date:</label>
                                <input type="date" id="issue_date" placeholder="yyyy-mm-dd" name="issuedate"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary transition duration-150" required>
                            </div>
                            <div>
                                <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Due Date:</label>
                                <input type="date" id="due_date" placeholder="yyyy-mm-dd" name = "duedate"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary transition duration-150" required>
                            </div>
                        </div>

                        <button type="submit" name="submit" class="w-full flex items-center justify-center space-x-2 py-3 mt-6 bg-primary text-white font-semibold rounded-xl hover:bg-indigo-700 transition duration-200 shadow-lg shadow-primary/30">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                            <span>Confirm Issue</span>
                        </button>
                    </form>
                </div>

                <!-- Card 2: Return Book Form -->
                <div class="bg-white p-6 rounded-2xl shadow-xl">
                    <h3 class="text-2xl font-bold text-green-600 mb-6 flex items-center space-x-2">
                        <i data-lucide="undo-2" class="w-6 h-6"></i>
                        <span>Return Book</span>
                    </h3>
                    
                    <form class="space-y-4" method = "POST">
                        <div>
                            <label for="return_txn_id" class="block text-sm font-medium text-gray-700 mb-1">Transaction ID (Optional):</label>
                            <input type="text" id="return_txn_id" placeholder="Enter Transaction ID" name="transaction_id"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-orange-600 focus:border-orange-600 transition duration-150">
                        </div>
                        
                        <div>
                            <label for="return_book_id" class="block text-sm font-medium text-gray-700 mb-1">Book ISBN or Title:</label>
                            <select id="return_book_id" name="return_book_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-white 
                                        focus:ring-primary focus:border-primary transition duration-150" required>
                                <option value="">Select a Book</option>

                                <?php
                                include 'inc/config/db_config.php';

                                $sql = "SELECT book_id, title, isbn,author FROM books ORDER BY title ASC";
                                $result = mysqli_query($conn, $sql);

                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="'.$row['book_id'].'">'.
                                        $row['title'].' — Author: '.$row['author'].
                                    '</option>';
                                }
                                ?>
                            </select>
                        </div>

                       
                            <div>
                                <label for="return_date" class="block text-sm font-medium text-gray-700 mb-1">Return Date:</label>
                                <input type="date" id="return_date"  name="returndate"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-orange-600 focus:border-orange-600 transition duration-150" required>
                            </div>
                           
                            <div>
                                <label for="fine_amount" class="block text-sm font-medium text-gray-700 mb-1">Calculated Fine (₹):</label>
                                
                                <input type="text" id="fine_amount" value="₹ 0.00" readonly name="fine"
                                       class="w-full px-4 py-3 border border-gray-200 bg-gray-50 rounded-xl" required>
                            </div>

                        <button type="submit" name="return" class="w-full flex items-center justify-center space-x-2 py-3 mt-6 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition duration-200 shadow-lg shadow-green-600/30">
                            <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                            <span>Confirm Return & Fine</span>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Recent Transaction History Table -->
            <div class="bg-white p-6 rounded-2xl shadow-xl">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                    <!-- Title -->
                    <h3 class="text-xl font-bold text-gray-800">Recent Issue History</h3>

                    <!-- Search Bar -->
                    <div class="mt-3 md:mt-0">
                        <input 
                            type="text" 
                            id="txn_search" 
                            placeholder="Search by Book / Student..." 
                            class="px-4 py-2 border border-gray-300 rounded-xl focus:ring-primary focus:border-primary w-full md:w-72 transition"
                        >
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" >
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Txn ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">Book Title</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member Name</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Issue Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="transactiontable">
                            
                            <!-- Transaction 1: Overdue -->
                            <?php
                                    include 'inc/config/db_config.php';

                                    // Fetch all transactions with book + member names using JOIN
                                    $sql = "SELECT 
                                                t.transaction_id,
                                                t.book_id,
                                                t.member_id,
                                                t.member_name,
                                                t.issue_date,
                                                t.due_date,
                                                t.return_date,
                                                t.fine_paid,
                                                b.title AS book_title
                                            FROM transactions t
                                            LEFT JOIN books b ON t.book_id = b.book_id
                                            ORDER BY t.transaction_id DESC";

                                    $result = mysqli_query($conn, $sql);

                                    if (mysqli_num_rows($result) > 0) {

                                        while ($row = mysqli_fetch_assoc($result)) {

                                            // STATUS: overdue, returned, issued
                                            $today = date("Y-m-d");

                                                        if ($row['return_date'] != "0000-00-00" && !empty($row['return_date'])) {

                                                            // Returned early or on time
                                                            if ($row['return_date'] <= $row['due_date']) {
                                                                $status = "Returned (On Time)";
                                                                $statusColor = "bg-green-100 text-green-800";
                                                            } 
                                                            // Returned late
                                                            else if ($row['return_date'] > $row['due_date']) {
                                                                $status = "Returned (Late)";
                                                                $statusColor = "bg-orange-100 text-orange-800";
                                                            }

                                                        } else {

                                                            // Not returned yet
                                                            if ($today > $row['due_date']) {
                                                                $status = "Overdue";
                                                                $statusColor = "bg-red-100 text-red-800";
                                                            } else {
                                                                $status = "Issued";
                                                                $statusColor = "bg-yellow-100 text-yellow-800";
                                                            }
                                                        }


                                    ?>
                                        <tr class="hover:bg-red-50">
                                            <!-- Transaction ID -->
                                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                TXN-<?= $row['transaction_id']; ?>
                                            </td>
                                            <input type="hidden" id="due_date" value="<?= $row['due_date']; ?>">


                                            <!-- Book Title -->
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 hidden sm:table-cell">
                                                <?= $row['book_title']; ?>
                                            </td>
                                            <!-- Member Name -->
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700">
                                                <?= $row['member_id']; ?>
                                            </td>

                                            <!-- Member Name -->
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700">
                                                <?= $row['member_name']; ?>
                                            </td>

                                            <!-- Issue Date -->
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700">
                                                <?= $row['issue_date']; ?>
                                            </td>

                                            <!-- Due Date -->
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 ">
                                                <?= $row['due_date']; ?>
                                            </td>

                                            <!-- Status -->
                                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $statusColor; ?>">
                                                    <?= $status; ?>
                                                </span>
                                            </td>

                                            <!-- Actions -->
                                             <td> <button 
                                                type="button"
                                                onclick="loadReturnForm(
                                                    '<?= $row['transaction_id']; ?>',
                                                    '<?= $row['book_id']; ?>',
                                                    '<?= $row['return_date']; ?>',
                                                    '<?= $row['member_name']; ?>'
                                                )"
                                                class="text-primary hover:text-indigo-700"
                                                title="Return Book"
                                            >
                                                <i data-lucide="external-link" class="w-5 h-5"></i>
                                            </button></td>
                                           

                                        </tr>

                                    <?php
                                        } // while end
                                    } else {
                                    ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-6 text-gray-500">
                                                No Transactions Found
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>

                            
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- ================end section ================== -->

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

       
function loadReturnForm(txnId, bookId, returndate, memberName) {

    document.getElementById('return_txn_id').value = txnId;
    document.getElementById('return_book_id').value = bookId;
    document.getElementById('return_date').value = returndate;

   

    // Optional: Auto-scroll to Return Book form
    document.getElementById('returnFormSection').scrollIntoView({ behavior: 'smooth' });
}

document.getElementById("txn_search").addEventListener("keyup", function () {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#transactiontable tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});





    </script>

</body>
</html>

