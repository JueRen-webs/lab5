<!DOCTYPE html>
<html lang="en">
<head>
	<title>Lab 5a Q1</title>
<head>
<body>
	<?php
		$name = "Nur Ariffin Mohd Zin";
		$matric = "AI240185";
		$course = "Bachelor of Computer Science (Information Security) with Honours";
		$year_of_study = "3.5";
		$address = "uthm";
	?>
	
	<table>
		<tr>
			<td>Name</td>
			<td>:</td>
			<td><?php echo "$name"; ?></td>
		<tr>
		<tr>
			<td>Matric Number</td>
			<td>:</td>
			<td><?php echo "$matric"; ?></td>
		</tr>
		<tr>
			<td>Course</td>
			<td>:</td>
			<td><?php echo "$course";?></td>
		</tr>
		<tr>
			<td>Year of Study</td>
			<td>:</td>
			<td><?php echo "$year_of_study";?></td>
		</tr>
		<tr>
			<td>Address</td>
			<td>:</td>
			<td><?php echo "$address"; ?></td>
		</tr>
	</table>
</body>
</html>