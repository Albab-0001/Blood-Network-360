<?php
include 'connection.php';
session_start(); // Start the session at the beginning

if (!isset($_SESSION["user"])) {
    $_SESSION["user"] = "Guest"; // Default to "Guest" if no user is logged in
}
// Get current page name for active navigation
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Donor Records</title>
    <link rel="stylesheet" href="../css/home.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: whitesmoke;
            color: white;
        }
        h2 {
            color: #b30000;
            text-align: center;
            margin-top: 20px;
        }
        .box{
          display:flex;
     justify-content:center;
        }
        .box1{
         width:350px;
        }
        nav ul {
    list-style-type: none;
    padding: 0;
    display: flex;
    justify-content: center;
    background-color: whitesmoke;
    margin: 0;
}

nav ul li {
    margin: 0 15px;
}

nav ul li a {
    text-decoration: none;
    color: #333;
    padding: 10px 15px;
    transition: background-color 0.3s, color 0.3s;
}

nav ul li a:hover {
    background-color: #ff3d3d;
    color: white;
    border-radius: 5px;
}

nav ul li a.active {
    background-color: #ff3d3d;
    color: white;
    border-radius: 5px;
}
header p {
    color: white;
    margin: 0;
    padding: 5px 10px;
}
header form {
    margin: 0;
    padding: 5px 10px;

}

.glowing-title {
    display: flex;
    justify-content: center;
    margin: 0;
}

.glowing-title span {
    font-size: 3rem;
    display: inline-block;
    /* animation: glow 2s infinite alternate, bounce 1.5s infinite; */
}
.glowing-title span:nth-child(1) { color: red; }
.glowing-title span:nth-child(2) { color: red; }
.glowing-title span:nth-child(3) { color: red; }
.glowing-title span:nth-child(4) { color: red; }
.glowing-title span:nth-child(5) { color: red; }
.glowing-title span:nth-child(6) { color: white; }
.glowing-title span:nth-child(7) { color: white; }
.glowing-title span:nth-child(8) { color: white; }
.glowing-title span:nth-child(9) { color: white; }
.glowing-title span:nth-child(10) { color: white; }
.glowing-title span:nth-child(11) { color: white; }
.glowing-title span:nth-child(12) { color: white; }
.glowing-title span:nth-child(13) { color: red; }
.glowing-title span:nth-child(14) { color: red; }
.glowing-title span:nth-child(15) { color: red; }


    </style>
</head>
<body>
    <div>
        <header>
            <div id='logo1'>
                <img src="../images/logo4.png" alt="Logo" class="logo">
            </div>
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
                <button type="submit" class="btn btn-danger" name="out">Logout</button>
            </form>
        </header>
    </div><br>

    <nav >
        <ul>
            <li><a href="../home.php" class="<?php echo ($current_page == 'home.php') ? 'active' : ''; ?>">Home</a></li>
            <li><a href="./registrationform.php" class="<?php echo ($current_page == 'registrationform.php') ? 'active' : ''; ?>">Donate Blood</a></li>
            <li><a href="../appointment.php" class="<?php echo ($current_page == 'appointment.php') ? 'active' : ''; ?>">Appointment</a></li>
            <li><a href="../supportus.php" class="<?php echo ($current_page == 'supportus.php') ? 'active' : ''; ?>">Support Us</a></li>
            <li><a href="../Aboutus.php" class="<?php echo ($current_page == 'Aboutus.php') ? 'active' : ''; ?>">About Us</a></li>
            <li><a href="../contactus.php" class="<?php echo ($current_page == 'contactus.php') ? 'active' : ''; ?>">Contact Us</a></li>
            <li><a href="./view_donors.php" class="<?php echo ($current_page == 'view_donors.php') ? 'active' : ''; ?>">View Donors</a></li>
        </ul>
    </nav><br>

    <div class="box">
        <div class="box1">
            <form action="" method="POST">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="searchfilter" placeholder="Search by Blood Type" aria-label="Search by Blood Type" aria-describedby="basic-addon2">
                    <div class="input-group-append">
                        <input type="submit" class="btn btn-outline-secondary" name="search" value="Search">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="container">
        <h2>Donor Records</h2>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Blood Type</th>
                    <th>Address</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Last Donation Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Set default query to retrieve all donors
                $query = "SELECT * FROM donors";

                // If search is performed, modify the query to include the search filter
                if (isset($_POST['search'])) {
                    $searchfor = mysqli_real_escape_string($con, $_POST['searchfilter']); // Securely handle user input
                    $query = "SELECT * FROM donors WHERE blood_type LIKE '%$searchfor%'";
                }

                // Execute query and check results
                $data = mysqli_query($con, $query);
                if ($data && mysqli_num_rows($data) > 0) {
                    while ($row = mysqli_fetch_array($data)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['user_phone']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['blood_type']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['user_address']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['gender']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['user_dob']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['donation_date']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>No donor records found</td></tr>";
                }
                
                ?>
            </tbody>
        </table>

        <a href="registrationform.php" class="btn btn-primary">Add New Donor</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
