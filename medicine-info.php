<?php
include('include/config.php');
?>

<!DOCTYPE html>
<html>
<head>

<title> AI Medicine Recommendation System</title>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<style>

body{
background:#eef2f7;
font-family:Segoe UI;
}

.header{
background:linear-gradient(90deg,#007bff,#00c6ff);
color:white;
padding:18px;
font-size:22px;
font-weight:bold;
text-align:center;
position:relative;
}

.close-btn{
position:absolute;
right:20px;
top:12px;
font-size:24px;
color:white;
text-decoration:none;
font-weight:bold;
}

.close-btn:hover{
color:red;
}

.container-box{
width:80%;
margin:auto;
margin-top:40px;
}

.search-box{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

textarea{
width:100%;
padding:12px;
border:1px solid #ccc;
border-radius:6px;
resize:none;
}

button{
margin-top:10px;
padding:12px 25px;
background:#007bff;
border:none;
color:white;
border-radius:6px;
font-weight:bold;
}

button:hover{
background:#0056b3;
}

.medicine-card{
background:white;
margin-top:25px;
padding:20px;
border-radius:10px;
box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

.medicine-title{
font-size:22px;
color:#28a745;
font-weight:bold;
}

.info{
background:#f6f8fb;
padding:8px;
border-radius:5px;
margin-top:6px;
}

.price{
color:#28a745;
font-weight:bold;
}

.emergency{
background:#ffdddd;
border-left:6px solid red;
padding:15px;
margin-top:20px;
font-weight:bold;
}

.warning{
background:#fff3cd;
padding:10px;
border-radius:5px;
margin-top:15px;
}

</style>

</head>

<body>

<div class="header">

🩺 Medicine Recommendation

<a href="dashboard.php" class="close-btn">✖</a>

</div>

<div class="container-box">

<div class="search-box">

<h4><b>Describe Your Symptoms</b></h4>

<form method="POST">

<textarea name="symptoms" rows="4"
placeholder="Example: I have fever, vomiting and weakness"></textarea>

<button type="submit" name="predict">Find Best Medicine</button>

</form>

</div>

<?php

if(isset($_POST['predict']))
{

$text = strtolower($_POST['symptoms']);

$keywords = [

"fever",
"vomiting",
"headache",
"cough",
"cold",
"weakness",
"body pain",
"stomach pain",
"diarrhea",
"allergy",
"fatigue",
"nausea",
"sore throat"

];

$danger_keywords = [

"chest pain",
"breathing problem",
"severe bleeding",
"unconscious",
"heart attack",
"stroke"

];

$user_symptoms=[];

foreach($keywords as $k)
{
if(strpos($text,$k)!==false)
$user_symptoms[]=$k;
}

$emergency=false;

foreach($danger_keywords as $d)
{
if(strpos($text,$d)!==false)
$emergency=true;
}

if($emergency)
{
echo "

<div class='emergency'>

🚑 EMERGENCY ALERT <br>

Your symptoms may indicate a serious condition.  
Please contact a doctor immediately or call emergency services.

</div>

";
}

$query=mysqli_query($con,"SELECT * FROM medicines");

$best=null;
$best_score=0;

while($row=mysqli_fetch_array($query))
{

$medicine_symptoms=strtolower($row['symptoms']);

$score=0;

foreach($user_symptoms as $s)
{
if(strpos($medicine_symptoms,$s)!==false)
$score++;
}

if($score>$best_score)
{
$best_score=$score;
$best=$row;
}

}

if($best)
{

?>

<div class="medicine-card">

<div class="medicine-title">

💊 <?php echo $best['medicine_name']; ?>

</div>

<div class="info">
<b>Generic Name:</b> <?php echo $best['generic_name']; ?>
</div>

<div class="info">
<b>Brand:</b> <?php echo $best['brand_name']; ?>
</div>

<div class="info">
<b>Dosage:</b> <?php echo $best['dosage']; ?>
</div>

<div class="info">
<b>Strength:</b> <?php echo $best['strength']; ?>
</div>

<div class="info">
<b>Available Quantity:</b> <?php echo $best['quantity']; ?>
</div>

<div class="info price">
💰 Price: ₹<?php echo $best['price']; ?>
</div>

<div class="info">
<b>Description:</b> <?php echo $best['description']; ?>
</div>

<div class="info">
<b>Side Effects:</b> <?php echo $best['side_effects']; ?>
</div>

<div class="info">
<b>Usage Instructions:</b> <?php echo $best['usage_instructions']; ?>
</div>

<div class="warning">
⚠ If symptoms continue for more than 3 days, consult a doctor.
</div>

</div>

<?php

}
else
{
echo "<div class='alert alert-warning'>No medicine found</div>";
}

}

?>

</div>

</body>
</html>