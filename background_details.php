<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("db_connect.php");

if (!isset($_SESSION['student_id']) || !isset($_SESSION['student_name'])) {
    echo "<script>alert('Session expired. Please log in again.'); window.location.href='login.php';</script>";
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];
$success = $error = "";

// Fetch existing details
$sql = "SELECT * FROM background_details WHERE student_id = '$student_id'";
$result = mysqli_query($conn, $sql);
$details = mysqli_fetch_assoc($result);

// Save/Update details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact_no = mysqli_real_escape_string($conn, $_POST['contact_no']);
    $parent_name = mysqli_real_escape_string($conn, $_POST['parent_name']);
    $parent_contact = mysqli_real_escape_string($conn, $_POST['parent_contact']);
    $previous_school = mysqli_real_escape_string($conn, $_POST['previous_school']);
    $hobbies = mysqli_real_escape_string($conn, $_POST['hobbies']);
    $achievements = mysqli_real_escape_string($conn, $_POST['achievements']);

    if ($details) {
        $sql = "UPDATE background_details SET dob='$dob', address='$address', contact_no='$contact_no',
                parent_name='$parent_name', parent_contact='$parent_contact', previous_school='$previous_school',
                hobbies='$hobbies', achievements='$achievements' WHERE student_id='$student_id'";
    } else {
        $sql = "INSERT INTO background_details 
                (student_id, dob, address, contact_no, parent_name, parent_contact, previous_school, hobbies, achievements)
                VALUES ('$student_id', '$dob', '$address', '$contact_no', '$parent_name', '$parent_contact', 
                '$previous_school', '$hobbies', '$achievements')";
    }

    if (mysqli_query($conn, $sql)) {
        $success = "✅ Background details saved successfully.";
    } else {
        $error = "❌ Database error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Background Details</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #87CEFA, #1E90FF); /* Sky blue → Blue */
        }
        .container {
            width: 60%;
            margin: 40px auto;
            background: #ffffff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #1E3A8A; /* deep blue */
        }
        p {
            text-align: center;
            color: #444;
        }
        form label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            color: #1E3A8A;
        }
        form input, form textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }
        form input:focus, form textarea:focus {
            border-color: #1E90FF;
            box-shadow: 0 0 6px #1E90FF;
        }
        textarea {
            resize: none;
            height: 70px;
        }
        .btn {
            width: 100%;
            margin-top: 20px;
            background: linear-gradient(90deg, #1E90FF, #0d6efd);
            border: none;
            color: #fff;
            padding: 12px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn:hover {
            background: linear-gradient(90deg, #0d6efd, #1E90FF);
            transform: scale(1.02);
        }
        .message {
            text-align: center;
            margin: 10px 0;
            font-weight: bold;
        }
        .success { color: green; }
        .error { color: red; }
        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            color: #1E90FF;
        }
        .back-link:hover {
            color: #0d6efd;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Background Details</h2>
    <p>Welcome, <b><?php echo htmlspecialchars($student_name); ?></b></p>

    <?php
    if (!empty($success)) echo "<p class='message success'>$success</p>";
    if (!empty($error)) echo "<p class='message error'>$error</p>";
    ?>

    <form method="POST">
        <label>Date of Birth:</label>
        <input type="date" name="dob" value="<?php echo $details['dob'] ?? ''; ?>">

        <label>Address:</label>
        <textarea name="address"><?php echo $details['address'] ?? ''; ?></textarea>

        <label>Contact No:</label>
        <input type="text" name="contact_no" value="<?php echo $details['contact_no'] ?? ''; ?>">

        <label>Parent Name:</label>
        <input type="text" name="parent_name" value="<?php echo $details['parent_name'] ?? ''; ?>">

        <label>Parent Contact No:</label>
        <input type="text" name="parent_contact" value="<?php echo $details['parent_contact'] ?? ''; ?>">

        <label>Previous School:</label>
        <input type="text" name="previous_school" value="<?php echo $details['previous_school'] ?? ''; ?>">

        <label>Hobbies:</label>
        <textarea name="hobbies"><?php echo $details['hobbies'] ?? ''; ?></textarea>

        <label>Achievements:</label>
        <textarea name="achievements"><?php echo $details['achievements'] ?? ''; ?></textarea>

        <button type="submit" class="btn">Save Details</button>
    </form>

    <a href="student_dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>
