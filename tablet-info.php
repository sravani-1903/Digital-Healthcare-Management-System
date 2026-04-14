<?php
session_start();
include('include/config.php');
?>

<!DOCTYPE html>
<html>

<head>

<title>Tablet Information</title>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<style>

body{
background:#eef2f7;
font-family:Segoe UI;
}

.header{
background:#007bff;
color:white;
padding:18px;
text-align:center;
font-size:22px;
font-weight:bold;
position:relative;
}

.close-btn{
position:absolute;
right:20px;
top:12px;
font-size:24px;
color:white;
text-decoration:none;
}

.container-box{
width:70%;
margin:auto;
margin-top:40px;
}

.search-box{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 6px 15px rgba(0,0,0,0.1);
text-align:center;
}

.search-box input{
padding:12px;
width:280px;
border:1px solid #ccc;
border-radius:6px;
}

.search-box button{
padding:12px 20px;
background:#007bff;
border:none;
color:white;
border-radius:6px;
font-weight:bold;
}

.medicine-card{
background:white;
margin-top:25px;
padding:20px;
border-radius:10px;
box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

.title{
font-size:22px;
font-weight:bold;
color:#28a745;
}

.info{
background:#f6f8fb;
padding:8px;
border-radius:6px;
margin-top:6px;
}

</style>

</head>

<body>

<div class="header">

💊 Tablet Information

<a href="dashboard.php" class="close-btn">✖</a>

</div>

<div class="container-box">

<div class="search-box">

<form method="GET">

<h4>Enter Tablet Name</h4>

<input type="text" name="tablet" placeholder="Tablet Name" required>

<button type="submit">Search</button>

</form>

</div>

<?php

if(isset($_GET['tablet']))
{

$tablet = mysqli_real_escape_string($con,$_GET['tablet']);

$query=mysqli_query($con,"
SELECT DISTINCT medicine_name,generic_name,brand_name,description,dosage,strength,side_effects,precautions,usage_instructions
FROM medicines
WHERE medicine_name LIKE '%$tablet%'
LIMIT 1
");

if(mysqli_num_rows($query)==0)
{
echo "<div class='alert alert-danger'>Tablet not found</div>";
}

while($row=mysqli_fetch_array($query))
{
?>

<div class="medicine-card">

<h3>💊 <?php echo $row['medicine_name']; ?></h3>

<p><b>Generic Name:</b> <?php echo $row['generic_name']; ?></p>

<p><b>Brand:</b> <?php echo $row['brand_name']; ?></p>

<p><b>Uses:</b> <?php echo $row['description']; ?></p>

<p><b>Dosage:</b> <?php echo $row['dosage']; ?></p>

<p><b>Strength:</b> <?php echo $row['strength']; ?></p>

<p><b>Side Effects:</b> <?php echo $row['side_effects']; ?></p>

<p><b>Precautions:</b>
<?php echo isset($row['precautions']) ? $row['precautions'] : 'Consult doctor before use'; ?>
</p>

<p><b>Usage Instructions:</b> <?php echo $row['usage_instructions']; ?></p>

</div>

<?php
}

}

?>

</div>

</body>
</html>