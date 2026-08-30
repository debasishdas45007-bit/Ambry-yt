<?php
$colg = array ("LIT", "SILICON", " KIIT", " NIMS");
echo "<h2>Name of the collage </h2>";

echo "<table border=1 cellpadding=30>";
echo "<tr><th>collage Name</th></tr>";
foreach ($colg as $x){
	echo "<tr>";
	echo "<td>$x</td>";
	echo "</tr>";
}

echo "</table>"
?>