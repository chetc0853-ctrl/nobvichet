<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Electricity Bill Calculator</title>
</head>
<body>
<style>
body {
    margin: 0;
    font-family: 'Courier New', monospace;
    background: linear-gradient(135deg, #74ebd5, #ACB6E5); /* colorful gradient */
    display: flex;
    justify-content: center;
    padding: 40px 10px;
    min-height: 100vh;
}

.container {
    width: 100%;
    max-width: 420px;
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #fff;
    text-shadow: 1px 1px 5px rgba(0,0,0,0.3);
}

form {
    background: #ffffffdd; /* slightly transparent white */
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    margin-bottom: 20px;
    border-top: 5px solid #6C63FF; /* colored top border */
}

input[type="number"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border: 2px solid #6C63FF;
    border-radius: 6px;
    font-size: 16px;
}

input[type="submit"] {
    width: 100%;
    padding: 12px;
    background: #6C63FF;
    color: white;
    border: none;
    cursor: pointer;
    font-weight: bold;
    border-radius: 6px;
    font-size: 16px;
    transition: all 0.3s ease;
}

input[type="submit"]:hover {
    background: #574fd6;
}

.receipt {
    background: #ffffffdd; 
    padding: 20px;
    border-radius: 12px;
    border: 1px dashed #6C63FF;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.receipt h3 {
    text-align: center;
    margin-top: 0;
    color: #6C63FF;
}

.line {
    display: flex;
    justify-content: space-between;
    margin: 8px 0;
    font-weight: bold;
    color: #333;
}

.total {
    border-top: 2px solid #6C63FF;
    margin-top: 15px;
    padding-top: 10px;
    font-weight: bold;
    font-size: 18px;
    color: #FF5722;
}

.error {
    color: #FF3D00;
    font-weight: bold;
    text-align: center;
}
</style>
<body>

<div class="container">

<h2>Electricity Bill Calculator</h2>

<form method="post">
    Old Number:
    <input type="number" name="oldnumber" required>

    New Number:
    <input type="number" name="newnumber" required>

    <input type="submit" value="Calculate">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $oldnumber = $_POST['oldnumber'];
    $newnumber = $_POST['newnumber'];
    $last = $newnumber - $oldnumber;

    echo '<div class="receipt">';
    echo '<h3>ELECTRICITY BILL RECEIPT</h3>';
    echo '<hr>';

    if ($last < 0) {
        echo '<div class="error">❌ Error: New number must be greater than old number.</div>';
    } else {

        echo '<div class="line"><span>Previous Reading:</span><span>' . $oldnumber . '</span></div>';
        echo '<div class="line"><span>Current Reading:</span><span>' . $newnumber . '</span></div>';
        echo '<div class="line"><span>Units Used:</span><span>' . $last . ' kW</span></div>';
        echo '<hr>';

        if ($last <= 10){
            $rate = 700;
        }
        elseif ($last <= 20){
            $rate = 800;
        }
        elseif ($last <= 30){
            $rate = 900;
        }
        else{
            $rate = 1000;
        }

        $total = $last * $rate;
        $formatMoney = number_format($total, 2, ".", ",");

        echo '<div class="line"><span>Rate per Unit:</span><span>' . $rate . ' រៀល</span></div>';
        echo '<div class="line total"><span>Total Payment:</span><span>' . $formatMoney . ' រៀល</span></div>';
    }

    echo '</div>';
}
?>

</body>
</html>