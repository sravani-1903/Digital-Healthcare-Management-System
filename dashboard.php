<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Doctor | Dashboard</title>

<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
<link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
<link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
<link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
<link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
<link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
<link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
<link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
<link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">

<link rel="stylesheet" href="assets/css/styles.css">
<link rel="stylesheet" href="assets/css/plugins.css">
<link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />

</head>

<body>

<div id="app">

<?php include('include/sidebar.php');?>

<div class="app-content">

<?php include('include/header.php');?>

<div class="main-content">

<div class="wrap-content container" id="container">

<!-- PAGE TITLE -->

<section id="page-title">
<div class="row">

<div class="col-sm-8">

<h1 class="mainTitle">Doctor | Dashboard</h1>

<a href="../../index.html" class="btn btn-primary" style="margin-top:10px;">
<i class="fa fa-home"></i> Home
</a>

</div>

<ol class="breadcrumb">
<li><span>Doctor</span></li>
<li class="active"><span>Dashboard</span></li>
</ol>

</div>
</section>

<!-- DASHBOARD CARDS -->

<div class="container-fluid container-fullw bg-white">

<div class="row">

<!-- PROFILE CARD -->

<div class="col-md-4">

<div class="panel panel-white text-center">

<div class="panel-body">

<i class="fa fa-user-md fa-4x text-primary"></i>

<h3 style="margin-top:15px;">My Profile</h3>

<a href="edit-profile.php" class="btn btn-primary">
Update Profile
</a>

</div>

</div>

</div>


<!-- APPOINTMENTS CARD -->

<div class="col-md-4">

<div class="panel panel-white text-center">

<div class="panel-body">

<i class="fa fa-calendar fa-4x text-success"></i>

<h3 style="margin-top:15px;">My Appointments</h3>

<a href="appointment-history.php" class="btn btn-success">
View Appointment History
</a>

</div>

</div>

</div>


<!-- PATIENTS CARD -->

<div class="col-md-4">

<div class="panel panel-white text-center">

<div class="panel-body">

<i class="fa fa-users fa-4x text-warning"></i>

<h3 style="margin-top:15px;">My Patients</h3>

<a href="manage-patient.php" class="btn btn-warning">
View Patients
</a>

</div>

</div>

</div>

</div>

</div>

<hr>

<!-- PATIENT REVIEWS -->

<h3>Patient Reviews</h3>

<?php

$reviews = mysqli_query($con,"
SELECT reviews.*, users.fullName 
FROM reviews 
JOIN users ON reviews.user_id = users.id 
ORDER BY reviews.id DESC
");

while($row = mysqli_fetch_array($reviews))
{
?>

<div class="panel panel-default">

<div class="panel-body">

<h4><?php echo htmlspecialchars($row['fullName']); ?></h4>

<p><?php echo htmlspecialchars($row['review_text']); ?></p>

<small>Posted on: <?php echo $row['created_at']; ?></small>

</div>

</div>

<?php } ?>

</div>

</div>

</div>

<!-- FOOTER -->

<?php include('include/footer.php');?>

<?php include('include/setting.php');?>

</div>


<!-- JS FILES -->

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="vendor/modernizr/modernizr.js"></script>
<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="vendor/switchery/switchery.min.js"></script>

<script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
<script src="vendor/autosize/autosize.min.js"></script>
<script src="vendor/selectFx/classie.js"></script>
<script src="vendor/selectFx/selectFx.js"></script>
<script src="vendor/select2/select2.min.js"></script>
<script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
<script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>

<script src="assets/js/main.js"></script>
<script src="assets/js/form-elements.js"></script>

<script>
jQuery(document).ready(function() {
Main.init();
FormElements.init();
});
</script>

<script src="../../js/chatbot.js"></script>

</body>
</html>