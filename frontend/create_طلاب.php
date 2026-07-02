**create_طلاب.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header
include 'header.php';

// Include Tailwind CSS
?>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

<?php
// Include navigation
include 'navigation.php';
?>

<div class="container mx-auto p-4 mt-4">
    <h1 class="text-3xl font-bold text-slate-900">Create New طالب</h1>
    <form id="create-form" class="bg-white p-4 mt-4 shadow-md rounded-md">
        <div class="grid grid-cols-1 gap-4">
            <div class="col-span-1">
                <label for="name" class="block text-sm font-medium text-slate-900">Name:</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-slate-900 border border-gray-300 rounded-md" required>
            </div>
            <div class="col-span-1">
                <label for="email" class="block text-sm font-medium text-slate-900">Email:</label>
                <input type="email" id="email" name="email" class="block w-full p-2 mt-1 text-sm text-slate-900 border border-gray-300 rounded-md" required>
            </div>
            <div class="col-span-1">
                <label for="phone" class="block text-sm font-medium text-slate-900">Phone:</label>
                <input type="tel" id="phone" name="phone" class="block w-full p-2 mt-1 text-sm text-slate-900 border border-gray-300 rounded-md" required>
            </div>
            <div class="col-span-1">
                <label for="address" class="block text-sm font-medium text-slate-900">Address:</label>
                <textarea id="address" name="address" class="block w-full p-2 mt-1 text-sm text-slate-900 border border-gray-300 rounded-md" required></textarea>
            </div>
        </div>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md">Create</button>
    </form>
</div>

<?php
// Include footer
include 'footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/طلاب.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_طلاب.php';
                    } else {
                        alert('Error creating new طالب');
                    }
                }
            });
        });
    });
</script>

**backend/طلاب.php**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['phone']) && isset($_POST['address'])) {
    // Prepare SQL query
    $sql = "INSERT INTO طلاب (name, email, phone, address) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['address']);
    // Execute query
    $stmt->execute();
    // Check if query was successful
    if ($stmt->affected_rows === 1) {
        echo 'success';
    } else {
        echo 'Error creating new طالب';
    }
    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>