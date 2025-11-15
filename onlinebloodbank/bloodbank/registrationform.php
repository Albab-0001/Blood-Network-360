<?php
session_start();
include 'connection.php';
// Get current page name for active navigation
$current_page = basename($_SERVER['PHP_SELF']);

if (isset($_POST['register_btn'])) {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $address=$_POST['address'];
    $dob=$_POST['dob'];
    $gender=$_POST['gender'];
    $blood=$_POST['blood_type'];
    $donation_date=$_POST['last_donation'];
    $query="INSERT INTO donors(username,email,user_phone,user_address,blood_type,user_dob,gender,donation_date) VALUES ('$name','$email','$phone','$address','$blood','$dob','$gender','$donation_date')";
      
    $result = mysqli_query($con, $query);

    if ($result) {
        echo "<div class='alert alert-success'>Donor registered successfully!</div>";
        header("Location: ../home.php");
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($con) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donor Registration</title>
    <link rel="stylesheet" href="./registrationform.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 0;
            margin: 0;
        }
        body > div {
            margin: 0;
        }
        .container {
            background-color: white;
            max-width: 600px;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        header p {
            margin: 0;
            padding: 5px 10px;
        }
        header form {
            margin: 0;
            padding: 5px 10px;
        }
        .bgr{
            background-image:url("../images/background.jpg");
            padding:20px;
            border-radius:10px;
        }
    </style>
</head>
<body>

<div>
    <header>
        <div id='logo1'><img src="../images/logo4.png" alt="Logo" class="logo"></div>
        <h1 class="glowing-title">
            <span>B</span><span>L</span><span>O</span><span>O</span><span>D</span><span>N</span><span>E</span><span>T</span><span>W</span><span>O</span><span>R</span><span>K</span><span>3</span><span>6</span><span>0</span>
        </h1>
        <?php
        if (isset($_SESSION["user"])) {
            echo "<p>Welcome, " . htmlspecialchars($_SESSION["user"]) . "</p>";
        } else {
            echo "<p>Welcome, Guest</p>";
        }
        ?>
        <form method="POST" action="../logout.php">
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </header>
</div><br>
<nav>
    <ul>
        <li><a href="../home.php" class="<?php echo ($current_page == 'home.php') ? 'active' : ''; ?>">Home</a></li>
        <li><a href="registrationform.php" class="<?php echo ($current_page == 'registrationform.php') ? 'active' : ''; ?>">Donate Blood</a></li>
        <li><a href="../appointment.php" class="<?php echo ($current_page == 'appointment.php') ? 'active' : ''; ?>">Appointment</a></li>
        <li><a href="../supportus.php" class="<?php echo ($current_page == 'supportus.php') ? 'active' : ''; ?>">Support Us</a></li>
        <li><a href="../Aboutus.php" class="<?php echo ($current_page == 'Aboutus.php') ? 'active' : ''; ?>">About Us</a></li>
        <li><a href="../contactus.php" class="<?php echo ($current_page == 'contactus.php') ? 'active' : ''; ?>">Contact Us</a></li>
        <li><a href="./view_donors.php" class="<?php echo ($current_page == 'view_donors.php') ? 'active' : ''; ?>">View Donors</a></li>

    </ul>
</nav><br>
<div class="bgr">
<div class="container">
    <h2>Blood Donor Registration Form</h2>
    <form action="" method="post">
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="phone">Phone Number:</label>
        <input type="tel" id="phone" name="phone" required>

        <label for="blood_type">Blood Type:</label>
        <select id="blood_type" name="blood_type" required>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
        </select>

        <label for="address">Address:</label>
        <textarea id="address" name="address" required></textarea>

        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob" required>

        <label for="last_donation">Last Donation Date (optional):</label>
        <input type="date" id="last_donation" name="last_donation">

        <button type="submit" name="register_btn">Register</button>
    </form>
</div>
    </div>
</body>
</html>
