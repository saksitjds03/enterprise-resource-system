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
$handle = fopen("line.csv", "r");
if ($handle) {
	$a = 0;
    while (($line = fgets($handle)) !== false) 
	{
		if ($a > 0)
		{
			echo $a;
			echo "<br />";
			$line = explode(",",$line);
			$sql = "insert into `line` set `name` = '".$line[0]."', `detail` = '".$line[1]."'";
			$res = $conn->query($sql);
			echo $sql;
			echo "<hr />";
			echo "<hr />";
		}
		$a++;
    }

    fclose($handle);
}

?>
</body>
</html>