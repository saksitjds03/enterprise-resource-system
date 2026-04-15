<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
<meta charset="UTF-8">
</head>
<body>
<?php
require_once(__DIR__."/../classes/class.connect.php");

$conn = new connect();
$sql = "select * from `customer`";
$res = $conn->query($sql);
while($cdr = $res->fetch())
{
	echo $cdr['cus_name'];
	echo "<br />";
	echo $cdr['cus_line'];
	echo " : ";
	$zql = "select `id` from `line` where `name` like '%".$cdr['cus_line']."%'";
	$zres = $conn->query($zql);
	while($zdr = $zres->fetch())
	{
		$ztd = $zdr['id'];
	}
	echo $ztd;
	$zql = "update `customer` set `cus_line` = '".$ztd."' where `cus_id` = '".$cdr['cus_id']."'";
	echo "<br />";
	echo $zql;
	$zres = $conn->query($zql);
	echo "<hr />";
}

?>
</body>
</html>