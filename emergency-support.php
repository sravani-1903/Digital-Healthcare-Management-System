<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['login'])==0){
    header('location:index.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Emergency Support</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:#f4f6f9;
    margin:0;
}

.close-btn{
position:absolute;
top:10px;
right:20px;
font-size:26px;
font-weight:bold;
cursor:pointer;
color:white;
}

.close-btn:hover{
color:#ffcdd2;
}

.header{
    background:#d32f2f;
    color:white;
    padding:20px;
    text-align:center;
    font-size:26px;
    font-weight:600;
}

.container{
    width:85%;
    margin:30px auto;
}

.search-box{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    margin-bottom:30px;
}

.form-row{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

select{
    flex:1;
    padding:12px;
    border-radius:8px;
    border:1px solid #ccc;
}

button{
    padding:12px 20px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}

.search-btn{ background:#d32f2f; color:white; }
.search-btn:hover{ background:#b71c1c; }

.gps-btn{ background:#007bff; color:white; }
.gps-btn:hover{ background:#0056b3; }

.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    margin-bottom:20px;
}

.card h3{ margin-top:0; color:#007bff; }

.badge{
    display:inline-block;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    margin-right:5px;
    color:white;
}

.green{ background:#28a745; }
.blue{ background:#007bff; }

.action-btn{
    display:inline-block;
    margin-top:10px;
    padding:8px 14px;
    border-radius:6px;
    color:white;
    text-decoration:none;
    font-size:14px;
    margin-right:8px;
}

.map-btn{ background:#28a745; }
.call-btn{ background:#d32f2f; }

.no-result{
    color:red;
    font-weight:600;
}
</style>

<script>
function getLocation(){
    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(function(position){
            window.location.href="?user_lat="+position.coords.latitude+"&user_lon="+position.coords.longitude;
        });
    }else{
        alert("Geolocation not supported.");
    }
}
function closeEmergency(){
window.location.href="dashboard.php";
}
</script>

</head>

<body>

<div class="header">

<span class="close-btn" onclick="closeEmergency()">✖</span>

🚑 Emergency Hospital Support

</div>

<div class="container">

<div class="search-box">
<form method="get">
<div class="form-row">

<select name="city" onchange="this.form.submit()">
<option value="">Select City</option>
<?php
$selectedCity = $_GET['city'] ?? '';

$cityQuery = mysqli_query($con,"SELECT DISTINCT city FROM hospitals ORDER BY city");
while($row = mysqli_fetch_assoc($cityQuery)){
$selected = ($selectedCity == $row['city']) ? "selected" : "";
echo "<option value='".htmlspecialchars($row['city'])."' $selected>".$row['city']."</option>";
}
?>
</select>

<select name="area">
<option value="">Select Area</option>
<?php
if(!empty($selectedCity)){
$stmt = $con->prepare("SELECT DISTINCT area FROM hospitals WHERE city=? ORDER BY area");
$stmt->bind_param("s",$selectedCity);
$stmt->execute();
$resultArea = $stmt->get_result();
while($row = $resultArea->fetch_assoc()){
echo "<option value='".htmlspecialchars($row['area'])."'>".$row['area']."</option>";
}
}
?>
</select>

<select name="type">
<option value="">Emergency Type</option>
<option value="accident_support">Accident</option>
<option value="maternity_support">Labour</option>
<option value="has_icu">ICU</option>
</select>

<button type="submit" class="search-btn">Search</button>
<button type="button" onclick="getLocation()" class="gps-btn">Find Nearest</button>

</div>
</form>
</div>

<?php
// ================= NORMAL SEARCH =================
if(isset($_GET['city']) && !isset($_GET['user_lat'])){

$query = "SELECT * FROM hospitals WHERE 1=1";
$params = [];
$types = "";

if(!empty($_GET['city'])){
$query .= " AND city=?";
$params[] = $_GET['city'];
$types .= "s";
}

if(!empty($_GET['area'])){
$query .= " AND area=?";
$params[] = $_GET['area'];
$types .= "s";
}

if(!empty($_GET['type'])){
$query .= " AND ".$_GET['type']."='Yes'";
}

$stmt = $con->prepare($query);
if(!empty($params)){
$stmt->bind_param($types,...$params);
}
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows==0){
echo "<p class='no-result'>No Hospitals Found</p>";
}

while($row=$result->fetch_assoc()){
displayCard($row);
}
}

// ================= NEAREST HOSPITAL =================
if(isset($_GET['user_lat']) && isset($_GET['user_lon'])){

$user_lat = $_GET['user_lat'];
$user_lon = $_GET['user_lon'];

$query = "
SELECT *,
(6371 * acos(
cos(radians(?)) 
* cos(radians(latitude)) 
* cos(radians(longitude) - radians(?)) 
+ sin(radians(?)) 
* sin(radians(latitude))
)) AS distance
FROM hospitals
ORDER BY distance ASC
LIMIT 1
";

$stmt = $con->prepare($query);
$stmt->bind_param("ddd",$user_lat,$user_lon,$user_lat);
$stmt->execute();
$result = $stmt->get_result();

echo "<h3>Nearest Hospital</h3>";

while($row=$result->fetch_assoc()){
displayCard($row,true);
}
}

// ================= CARD FUNCTION =================
function displayCard($row,$showDistance=false){
?>
<div class="card">
<h3><?php echo htmlspecialchars($row['hospitalName']); ?></h3>

<p><strong>City:</strong> <?php echo $row['city']; ?></p>
<p><strong>Area:</strong> <?php echo $row['area']; ?></p>
<p><strong>Road:</strong> <?php echo $row['road']; ?></p>

<?php if($showDistance && isset($row['distance'])){ ?>
<p><strong>Distance:</strong> <?php echo round($row['distance'],2); ?> KM</p>
<?php } ?>

<p>
<span class="badge blue">Beds: <?php echo $row['emergency_beds']; ?></span>

<?php if($row['has_icu']=="Yes"){ ?>
<span class="badge green">ICU</span>
<?php } ?>
</p>

<a class="action-btn map-btn"
href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>"
target="_blank">🗺 Directions</a>

<?php
$phone = !empty($row['phone_number']) ? $row['phone_number'] : "108";
?>

<a class="action-btn call-btn"
href="tel:<?php echo $phone; ?>">
📞 Call <?php echo $phone; ?>
</a>

</div>
<?php
}
?>

</div>
</body>
</html>