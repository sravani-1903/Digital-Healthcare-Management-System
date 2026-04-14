<?php
include('include/config.php');

if(isset($_POST['doctor_id'])){

    $doctor_id = intval($_POST['doctor_id']);

    $sql = "
    SELECT AVG(rating) as avg_rating, COUNT(*) as total 
    FROM doctor_ratings 
    WHERE doctor_id='$doctor_id'
    ";

    $query = mysqli_query($con,$sql);

    if(!$query){
        echo "Query Error: ".mysqli_error($con);
        exit();
    }

    $row = mysqli_fetch_array($query);

    $average = round($row['avg_rating'],1);
    $total = $row['total'];

    if($average){
        echo "⭐ <b>".$average."/5</b> from ".$total." reviews";
    } else {
        echo "No Ratings Yet";
    }
}
?>