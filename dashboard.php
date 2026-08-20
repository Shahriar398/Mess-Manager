<?php

session_start();

if(!isset($_SESSION["username"]))
{

header("Location: login.php");

exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Dashboard</title>

<link rel="stylesheet" href="style.css">

</head>

<body>


<!-- Navigation Bar -->

<div class="navbar">


<div class="logo">

Mess Manager

</div>


<div class="nav-links">

<a href="dashboard.php">

Dashboard

</a>


<a href="#">

Home

</a>


<a href="#">

Help

</a>


<a href="#">

Notification

</a>


<a href="#">

Profile

</a>

</div>


<div class="user">

<?php echo strtoupper($_SESSION["username"]); ?>

</div>


</div>


<!-- Main Content -->

<div class="dashboard">


<h1>

Mess Manager এ আপনার

<br>

একাউন্টটি সফল ভাবে খোলা হয়েছে

</h1>


<h2>

🎉

</h2>


<p>

Welcome,

<?php echo $_SESSION["username"]; ?>

</p>


<!-- Create Mess -->

<div class="dashboard-card create-card">


<h2>

📋

</h2>


<h2>

মেস তৈরি করুন

</h2>


<p>

সহযোগী হিসেবে নতুন মেস খুলুন

</p>


</div>


<!-- Join Mess -->

<div class="dashboard-card">


<h2>

👥

</h2>


<h2>

মেস যুক্ত হন

</h2>


<p>

ইনভাইট পেয়ে যোগ করুন, ম্যানেজার যুক্ত করবেন

</p>


</div>


<!-- Information -->

<div class="information">


<h3>

ⓘ

</h3>


<p>

অন্য কেউ মেস তৈরি করে থাকলে,
নতুন মেস না খুলে সেই মেসে যুক্ত হন

</p>


</div>


<br>


<a href="logout.php" class="logout">

Logout

</a>


</div>


</body>

</html>