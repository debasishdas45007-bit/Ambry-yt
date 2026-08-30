<?php
/*function smallest()
{
	// find the smallest among them.
	$n1=21;
	$n2=22;
	if($n1<$n2)
		echo "$n1 is smallst";
	else
		echo "$n2 is smallest";

}
	smallest();*/
//
	?>

<?php
function smallest()
{
	// find the smallest among them.
	$n1=21;
	$n2=22;
	if($n1<$n2)
		return $n1;
	else
		return $n2;

}
	$rs=smallest($n1,$n2);
	echo $rs;

?>
