<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['login'])==0)
{   
header('location:index.php');
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Hospitals & Doctors</title>

<style>

body{
    font-family: Arial;
    background:#f4f6f9;
}

h2{
    text-align:center;
    margin-bottom:30px;
}

h3{
    background:#007bff;
    color:white;
    padding:10px;
    border-radius:6px;
}

.doctor-table{
    width:100%;
    border-collapse:collapse;
    margin-bottom:30px;
    background:white;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
}

.doctor-table th{
    background:#343a40;
    color:white;
    padding:12px;
    text-align:left;
}

.doctor-table td{
    padding:12px;
    border-bottom:1px solid #eee;
}

.doctor-table tr:hover{
    background:#f1f1f1;
}

.specialization-row{
    background:#e9ecef;
    font-weight:bold;
}

.rating-star{
    color:blue;
    font-weight:bold;
}

.fee{
    color:#28a745;
    font-weight:bold;
}

</style>

</head>

<body>

<h2>Hospitals and Doctors List</h2>

<?php

$query=mysqli_query($con,"
SELECT 
doctors.id,
doctors.doctorName,
doctors.degree,
doctors.experience,
doctors.specialization,
doctors.docFees,
doctors.availableTime,
doctors.rating,
hospitals.hospitalName
FROM doctors 
INNER JOIN hospitals 
ON doctors.hospitalId = hospitals.id
ORDER BY hospitals.hospitalName ASC,
doctors.specialization ASC,
doctors.rating DESC,
doctors.docFees ASC
");

$currentHospital="";
$currentSpecialization="";

while($row=mysqli_fetch_array($query))
{

// New Hospital
if($currentHospital!=$row['hospitalName'])
{

if($currentHospital!="")
{
echo "</table><br><br>";
}

$currentHospital=$row['hospitalName'];
$currentSpecialization="";

echo "<h3 style='text-align:center;'>".$currentHospital."</h3>";

echo "<table class='doctor-table'>
<tr>
<th>Doctor Name</th>
<th>Degree</th>
<th>Experience</th>
<th>Available Time</th>
<th>Consultation Fee</th>
<th>Rating</th>
</tr>";
}

// New Specialization
if($currentSpecialization!=$row['specialization'])
{

echo "<tr class='specialization-row'>
<td colspan='6'>".$row['specialization']."</td>
</tr>";

$currentSpecialization=$row['specialization'];
}

// Doctor Row
echo "<tr>";
echo "<td>".$row['doctorName']."</td>";
echo "<td>".$row['degree']."</td>";
echo "<td>".$row['experience']." Years</td>";
echo "<td>".$row['availableTime']."</td>";
echo "<td class='fee'>₹".$row['docFees']."</td>";
echo "<td class='rating-star'>".$row['rating']." ⭐</td>";
echo "</tr>";

}

echo "</table>";

?>

</body>
</html>