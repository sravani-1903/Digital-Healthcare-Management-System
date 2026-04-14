<?php
// amount
if(isset($_GET['amount'])) {
    $amount = $_GET['amount'];
} else {
    $amount = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Online Payment</title>
<style>
body{
    font-family: Arial;
    background:#f4f6f9;
}

.payment-box{
    width:400px;
    margin:100px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0px 0px 15px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#20c997;
}

.amount{
    font-size:20px;
    text-align:center;
    margin:15px 0;
}

select, input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:5px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#20c997;
    border:none;
    color:white;
    font-size:16px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#157347;
}

.success{
    color:green;
    text-align:center;
    margin-top:15px;
}
</style>
</head>

<body>

<div class="payment-box">
    <h2>Hospital Payment Gateway</h2>

    <div class="amount">
        Appointment Fee: ₹ <?php echo $amount; ?>
    </div>

    <label>Select Payment Method</label>
    <select>
        <option>Credit / Debit Card</option>
        <option>UPI</option>
        <option>Net Banking</option>
    </select>

    <input type="text" placeholder="Enter Card / UPI ID">

    <button onclick="showSuccess()">Pay Now</button>

    <div id="successMessage" class="success"></div>
</div>

<script>
function showSuccess(){
    alert("Payment Successful! Your appointment is confirmed.");
    window.location.href = "hms/dashboard.php";
}
</script>

</body>
</html>