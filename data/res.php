<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
<meta charset="UTF-8">
</head>
<body>
<?php
require_once(__DIR__."/../classes/class.connect.php");

function check_inv($inv_id)
{
	$conn = new connect();
	$sql = "select `invoice` from `saleorder` where `invoice` = '".$inv_id."'";
	$res = $conn->query($sql);
	$cc = $conn->counts($res);
	if ($cc > 0)
	{
		while($cdr = $res->fetch())
		{
			$cc = $cdr['invoice'];
		}
	}
	return $cc;
}

function check_cus($cus_id)
{
	$conn = new connect();
	$sql = "select `cus_id` from `customer` where `cus_id` = '".$cus_id."'";
	$res = $conn->query($sql);
	$cc = $conn->counts($res);
	if ($cc > 0)
	{
		while($cdr = $res->fetch())
		{
			$cc = $cdr['cus_id'];
		}
	}
	return $cc;
}

function check_sale($sale_id)
{
	$sa = explode(" ",$sale_id);
	$conn = new connect();
	$sql = "select `sale_id` from `sale` where `sale_name` = '".$sa[0]."' and `sale_sirname` = '".$sa[1]."'";
	$res = $conn->query($sql);
	$cc = $conn->counts($res);
	if ($cc > 0)
	{
		while($cdr = $res->fetch())
		{
			$cc = $cdr['sale_id'];
		}
	}
	return $cc;
}

function check_stock($stock_id,$name)
{
	$conn = new connect();
	$sql = "select `id` from `stock` where `item_id` = '".$stock_id."' and `name` = '".$name."'";
	$res = $conn->query($sql);
	$cc = $conn->counts($res);
	if ($cc > 0)
	{
		while($cdr = $res->fetch())
		{
			$cc = $cdr['id'];
		}
	}
	return $cc;
}

function check_sod($inv,$stock_id,$num)
{
	$conn = new connect();
	$sql = "select `id` from `sod` where `item_id` = '".$stock_id."' and `invoice` = '".$inv."' and `qty` = '".$num."'";
	$res = $conn->query($sql);
	$cc = $conn->counts($res);
	if ($cc > 0)
	{
		while($cdr = $res->fetch())
		{
			$cc = $cdr['id'];
		}
	}
	return $cc;
}

$conn = new connect();
$handle = fopen("tso.csv", "r");
if ($handle) {
	$a = 0;
    while (($line = fgets($handle)) !== false) 
	{
		if ($a > 0)
		{
			echo $a;
			echo "<br />";
			$line = explode(",",$line);
			echo $line[8];
			echo " : ";
			$check_cus = check_cus($line[8]);
			if ($check_cus == 0)
			{
				$sql = "insert into `customer` set `cus_id` = '".$line[8]."', `cus_name` = '".$line[9]."', `cus_name_old` = '".$line[10]."', `sector` = '".$line[11]."', `grade` = '".$line[12]."', `cus_line` = '".$line[13]." ".$line[14]."', `cus_district` = '".$line[19]."', `cus_province` = '".$line[20]."', `cus_sector` = '".$line[21]."'";
				$res = $conn->query($sql);
				echo $sql;
			}
			else
			{
				echo $check_cus;
			}
			$sql = "select `cus_id` from `customer` where `cus_id` = '".$line[8]."'";
			$res = $conn->query($sql);
			while($cdr = $res->fetch())
			{
				$zzaa = $cdr['cus_id'];
			}
			echo "<hr />";
			echo $line[15];
			echo " : ";
			$check_sale = check_sale($line[15]);
			if ($check_sale == 0)
			{
				$sa = explode(" ",$line[15]);
				$sql = "insert into `sale` set `sale_name` = '".$sa[0]."', `sale_sirname` = '".$sa[1]."'";
				$res = $conn->query($sql);
				echo $sql;
			}
			else
			{
				echo $check_sale;
			}
			$sa = explode(" ",$line[15]);
			$sql = "select `sale_id` from `sale` where `sale_name` = '".$sa[0]."' and `sale_sirname` = '".$sa[1]."'";
			$res = $conn->query($sql);
			while($cdr = $res->fetch())
			{
				$ccaa = $cdr['sale_id'];
			}
			echo "<hr />";
			echo $line[3];
			echo " : ";
			$check_stock = check_stock($line[3],$line[4]);
			if ($check_stock == 0)
			{
				$sql = "insert into `stock` set `item_id` = '".$line[3]."', `name` = '".$line[4]."', `mtd` = '".$line[5]."', `brand` = '".$line[6]."', `product` = '".$line[7]."', `item_id_old` = '".$line[18]."', `packing` = '".$line[22]."', `group2` = '".$line[23]."'";
				$res = $conn->query($sql);
				echo $sql;
			}
			else
			{
				echo $check_stock;
			}
			$sql = "select `id` from `stock` where `item_id` = '".$line[3]."' and `name` = '".$line[4]."'";
			$res = $conn->query($sql);
			while($cdr = $res->fetch())
			{
				$qqaa = $cdr['id'];
			}
			echo "<hr />";
			echo $line[1];
			echo " : ";
			$check_inv = check_inv($line[1]);
			if ($check_inv == 0)
			{
				$sql = "insert into `saleorder` set `invoice` = '".$line[1]."', `saleorder` = '".$line[2]."', `dating` = '".$line[0]."', `seller` = '".$ccaa."', `cus_id` = '".$zzaa."'";
				$res = $conn->query($sql);
				echo $sql;
			}
			else
			{
				echo $check_inv;
			}
			echo "<hr />";
			$check_sod = check_sod($line[1],$check_stock,$line[16]);
			if ($check_sod == 0)
			{
				$sql = "insert into `sod` set `invoice` = '".$line[1]."', `item_id` = '".$qqaa."', `qty` = '".$line[16]."', `unit` = '".$line[17]."', `remark` = '".$line[24]."'";
				$res = $conn->query($sql);
				echo $sql;
			}
			else
			{
				echo $check_sod;
			}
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