<!DOCTYPE html>
<html lang="en">
<head>
	<title>Web Development Lab5a Q3</title>
</head>
<body>
	<?php
		function calculateArea($height, $width){
			$area=$height*$width;
			return $area;
		}
	?>
	<p style="font-weight:bold;">
		The area of a rectangle wiith a width of 4 and 2 is <?php echo calculateArea(4,2) ?>
	<p>
</body>
</html>