
<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];
    $address = $_POST['address'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</head>
<body>

<div class="container">
    <h2>Student Registration Form</h2>

    <?php if(isset($_POST['submit'])) { ?>

    <h3>Registration Successful!</h3>

    <p><b>Name:</b> <?php echo htmlspecialchars($name); ?></p>
    <p><b>Email:</b> <?php echo htmlspecialchars($email); ?></p>
    <p><b>Phone:</b> <?php echo htmlspecialchars($phone); ?></p>
    <p><b>Date of Birth:</b> <?php echo htmlspecialchars($dob); ?></p>
    <p><b>Gender:</b> <?php echo htmlspecialchars($gender); ?></p>
    <p><b>Course:</b> <?php echo htmlspecialchars($course); ?></p>
    <p><b>Address:</b> <?php echo htmlspecialchars($address); ?></p>

    <a href="index.php">Register Again</a>

    <?php } else { ?>

    <form method="POST" id="regForm">

        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label>Course</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <option>B.E</option>
            <option>B.Tech</option>
            <option>BCA</option>
            <option>B.Sc</option>
        </select>

        <label>Address</label>
        <textarea name="address" required></textarea>

        <button type="submit" name="submit">Submit</button>

    </form>

    <?php } ?>
</div>

</body>
</html>
