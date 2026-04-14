<?php
session_start();
include('include/config.php');
include('include/checklogin.php');
check_login();

$user_id = $_SESSION['id'];

/* TIME AGO FUNCTION */
function time_elapsed_string($datetime){

$timestamp = strtotime($datetime);
$current = time();

$diff = $current - $timestamp;

if($diff < 0){
    $diff = abs($diff);
}

if($diff < 60){
    return $diff." sec ago";
}
elseif($diff < 3600){
    return floor($diff/60)." min ago";
}
elseif($diff < 86400){
    return floor($diff/3600)." hr ago";
}
else{
    return floor($diff/86400)." days ago";
}

}


/* ADD REVIEW */
if(isset($_POST['add_review'])){
    $review = mysqli_real_escape_string($con,$_POST['review']);
    mysqli_query($con,"INSERT INTO reviews(user_id,review_text) VALUES('$user_id','$review')");
}

/* ADD COMMENT */
if(isset($_POST['add_comment'])){
    $comment = mysqli_real_escape_string($con,$_POST['comment']);
    $review_id = $_POST['review_id'];

    mysqli_query($con,"INSERT INTO comments(review_id,user_id,comment_text)
    VALUES('$review_id','$user_id','$comment')");
}

/* ADD REPLY */
if(isset($_POST['add_reply'])){
    $reply = mysqli_real_escape_string($con,$_POST['reply']);
    $comment_id = $_POST['comment_id'];

    mysqli_query($con,"INSERT INTO replies(comment_id,user_id,reply_text)
    VALUES('$comment_id','$user_id','$reply')");
}

/* LIKE SYSTEM */
if(isset($_GET['like'])){
    $review_id = $_GET['like'];

    $check = mysqli_query($con,"SELECT * FROM likes WHERE review_id='$review_id' AND user_id='$user_id'");

    if(mysqli_num_rows($check)==0){

        mysqli_query($con,"DELETE FROM dislikes WHERE review_id='$review_id' AND user_id='$user_id'");

        mysqli_query($con,"INSERT INTO likes(review_id,user_id) VALUES('$review_id','$user_id')");
    }
}

/* DISLIKE SYSTEM */
if(isset($_GET['dislike'])){
    $review_id = $_GET['dislike'];

    $check = mysqli_query($con,"SELECT * FROM dislikes WHERE review_id='$review_id' AND user_id='$user_id'");

    if(mysqli_num_rows($check)==0){

        mysqli_query($con,"DELETE FROM likes WHERE review_id='$review_id' AND user_id='$user_id'");

        mysqli_query($con,"INSERT INTO dislikes(review_id,user_id) VALUES('$review_id','$user_id')");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<title>User Reviews</title>

<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">

<style>

body{
background:#f4f6f9;
font-family: 'Segoe UI', sans-serif;
}

.review-header-bar{
background:#2a7be4;
color:white;
padding:15px;
border-radius:8px;
position:relative;
text-align:center;
margin-top:20px;
margin-bottom:25px;
box-shadow:0 3px 10px rgba(0,0,0,0.15);
width:100%;
}

.review-header-bar h2{
margin:0;
font-size:22px;
font-weight:600;
}

.review-header-bar i{
margin-right:6px;
}

/* Close Button */

.close-btn{
position:absolute;
right:15px;
top:50%;
transform:translateY(-50%);
background:#e74c3c;
color:white;
width:35px;
height:35px;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
text-decoration:none;
font-size:16px;
}

.close-btn:hover{
background:#c0392b;
color:white;
}

/* Review Card */

.review-box{
background:#fff;
padding:25px;
margin-bottom:25px;
border-radius:10px;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
transition:0.3s;
}

.review-box:hover{
transform:translateY(-3px);
box-shadow:0 6px 18px rgba(0,0,0,0.12);
}

/* Avatar */

.avatar{
width:50px;
height:50px;
border-radius:50%;
background:#2a7be4;
color:#fff;
display:flex;
align-items:center;
justify-content:center;
font-size:20px;
font-weight:bold;
margin-right:12px;
}

/* Header */

.review-header{
display:flex;
align-items:center;
margin-bottom:10px;
}

.review-header strong{
font-size:16px;
}

.review-header small{
color:#888;
font-size:12px;
}

/* Review text */

.review-text{
font-size:15px;
margin-top:10px;
margin-bottom:15px;
color:#444;
}

/* Buttons */

.btn-like{
background:#28a745;
color:#fff;
border:none;
padding:6px 12px;
border-radius:5px;
font-size:13px;
}

.btn-like:hover{
background:#218838;
}

.btn-dislike{
background:#dc3545;
color:#fff;
border:none;
padding:6px 12px;
border-radius:5px;
font-size:13px;
}

.btn-dislike:hover{
background:#c82333;
}

/* Comment box */

.comment-box{
margin-left:50px;
margin-top:15px;
background:#f9fafc;
padding:10px;
border-radius:6px;
}

/* Reply */

.reply-box{
margin-left:80px;
font-size:13px;
background:#f1f3f6;
padding:8px;
border-radius:6px;
margin-top:6px;
}

/* Comment input */

input[type="text"]{
border-radius:6px;
border:1px solid #ddd;
}

/* Review textarea */

textarea{
border-radius:8px;
border:1px solid #ddd;
}

/* Close Button */

.btn-close{
background:#e74c3c;
color:white;
border:none;
padding:8px 12px;
border-radius:6px;
}

.btn-close:hover{
background:#c0392b;
}

</style>

</head>

<body style="background:#f5f5f5;">

<div class="container">

<div style="display:flex;justify-content:space-between;align-items:center;margin-top:30px;">

<div class="review-header-bar">

<a href="dashboard.php" class="close-btn">
<i class="fa fa-times"></i>
</a>

<h2>
<i class="fa fa-star"></i> User Reviews
</h2>

</div>

</div>

<br>

<!-- ADD REVIEW -->

<div class="panel panel-default">
<div class="panel-body">

<form method="post">

<textarea class="form-control" name="review" placeholder="Write your opinion..." required></textarea>

<br>

<button class="btn btn-primary" name="add_review">
<i class="fa fa-paper-plane"></i> Post Review
</button>

</form>

</div>
</div>

<br>

<?php

$reviews = mysqli_query($con,"
SELECT reviews.*, users.fullName AS name
FROM reviews
JOIN users ON reviews.user_id = users.id
ORDER BY reviews.id DESC
");

while($row = mysqli_fetch_array($reviews)){

$review_id = $row['id'];

$like_count = mysqli_num_rows(mysqli_query($con,"SELECT * FROM likes WHERE review_id='$review_id'"));

$dislike_count = mysqli_num_rows(mysqli_query($con,"SELECT * FROM dislikes WHERE review_id='$review_id'"));

?>

<div class="review-box">

<div class="review-header">

<div class="avatar">
<?php echo strtoupper(substr($row['name'],0,1)); ?>
</div>

<div>
<strong><?php echo $row['name']; ?></strong><br>
<small style="color:gray;">
<small><?php echo time_elapsed_string($row['created_at']); ?></small>
</small>
</div>

</div>

<p style="margin-top:10px;"><?php echo $row['review_text']; ?></p>

<a href="?like=<?php echo $review_id; ?>" class="btn btn-xs btn-success">
<i class="fa fa-thumbs-up"></i> <?php echo $like_count; ?>
</a>

<a href="?dislike=<?php echo $review_id; ?>" class="btn btn-xs btn-danger">
<i class="fa fa-thumbs-down"></i> <?php echo $dislike_count; ?>
</a>

<hr>

<!-- COMMENT FORM -->

<form method="post">

<input type="hidden" name="review_id" value="<?php echo $review_id; ?>">

<input type="text" class="form-control" name="comment" placeholder="Write comment..." required>

<br>

<button class="btn btn-xs btn-default" name="add_comment">
Comment
</button>

</form>

<?php

$comments = mysqli_query($con,"
SELECT comments.*, users.fullName AS name
FROM comments
JOIN users ON comments.user_id = users.id
WHERE review_id='$review_id'
");

while($c = mysqli_fetch_array($comments)){

$comment_id = $c['id'];

?>

<div class="comment-box">

<p><strong><?php echo $c['name']; ?>:</strong> <?php echo $c['comment_text']; ?></p>

<!-- REPLY FORM -->

<form method="post">

<input type="hidden" name="comment_id" value="<?php echo $comment_id; ?>">

<input type="text" class="form-control" name="reply" placeholder="Reply..." required>

<br>

<button class="btn btn-xs btn-info" name="add_reply">
Reply
</button>

</form>

<?php

$replies = mysqli_query($con,"
SELECT replies.*, users.fullName AS name
FROM replies
JOIN users ON replies.user_id = users.id
WHERE comment_id='$comment_id'
") or die(mysqli_error($con));

while($r = mysqli_fetch_array($replies)){
?>

<div class="reply-box">

<p><small><strong><?php echo $r['name']; ?>:</strong> <?php echo $r['reply_text']; ?></small></p>

</div>

<?php } ?>

</div>

<?php } ?>

</div>

<?php } ?>

</div>

</body>
</html>