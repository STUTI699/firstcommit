<?php
$name='Prateek Kr Sinha';
$dob ='09/07/2004';
$email= 'prateekkumarsiinha@gmail.com';
$phone='+918102414474';
$address= 'Patna,India';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile Page</title>
	<link rel='stylesheet' href='style.css';
</head>
<body>
    <div class='container'>
	<h1>My Profile Page</h1>
	<img src='profile.jpg' alt='Profile Picture'
	style='display:block; margin: auto; width=150px; height:150px;border-radius:50%';
	<h2>Personal Details</h2>
	<p><b>Name</b><?php echo $name; ?></p>
	<p><b>Date of Birth</b><?php echo $dob; ?></p>
	<p><b>E-mail</b><?php echo $email; ?></p>
	<p><b>Phone</b><?php echo $phone; ?></p>
	<p><b>Address</b><?php echo $address; ?></p>
	
	<h2>Education Details</h2>
	<table class='table'>
	<tr>
	<th>Degree</th>
	<th>Instituion</th>
	<th>Year</th>
	<th>Result</th>
	</tr>
	<tr>
	<th>BCA</th>
	<th>XYZ</th>
	<th>2023-26</th>
	<th>8.5 CGPA</th>
	</tr>
	<tr>
	<th>Class XII</th>
	<th>ABC SCHOOL</th>
	<th>2022</th>
	<th>85%</th>
	</tr>
	<tr>
	<th>Class X</th>
	<th>ABC SCHOOL</th>
	<th>2020</th>
	<th>90%</th>
	</tr>
	</table>
	
	<h2>Workspace Directory</h2>
	<p>Click here to access my 
	<a class='btn' href='./Workspace/' target='_blank'>Workspace</a>
	</p>
	</div>	
</body>
</html>






