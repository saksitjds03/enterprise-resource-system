<?php

class connect
{

	function conn()
	{
		$host = 'localhost';
		$user = 'root';
		$pass = ''; // Insert your database password here
		$db = 'kcl';
		$conn = new PDO("mysql:host=".$host.";dbname=".$db, $user, $pass);
		$conn->exec("set names utf8");
		return $conn;
	}

	function query($sql)
	{
		$conn = $this->conn();
		$res = $conn->prepare($sql); 
		$res->execute();
		return $res;
	}

	function querys_lastid($sql)
	{
		$conn = $this->conn();
		$res = $conn->prepare($sql);
		$res->execute();
		return $conn->lastInsertId();
	}

	function counts($res)
	{
		$counts = $res->rowCount();
		return $counts;
	}

	function logs($action)
	{
		if ($_SESSION['user'] == '')
		{
			$user = $this->getRealUserIp();
		}
		else
		{
			$user = $_SESSION['user'];
		}
		$sql = "insert into `log` set `action` = '".$action."', `user` = '".$user."', `dating` = '".time()."'";
		$this->query($sql);
	}

	function salter($data)
	{
		$salt = 'Numwan Kae';
		return md5(crypt(md5(crypt($data,$salt)),$salt));
	}

	function getRealUserIp()
	{
		switch(true){
		  case (!empty($_SERVER['HTTP_X_REAL_IP'])) : return $_SERVER['HTTP_X_REAL_IP'];
		  case (!empty($_SERVER['HTTP_CLIENT_IP'])) : return $_SERVER['HTTP_CLIENT_IP'];
		  case (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) : return $_SERVER['HTTP_X_FORWARDED_FOR'];
		  default : return $_SERVER['REMOTE_ADDR'];
		}
	}

}

?>