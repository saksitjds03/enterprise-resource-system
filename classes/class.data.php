<?php

class data
{

	function datas($link)
	{
		if (isset($_REQUEST['mode']))
		{
			$mode = $_REQUEST['mode'];
		}
		else
		{
			$mode = null;
		}
		$conn = new connect();
		$res = $conn->logs("Access Data");
		?>
			<div class="col-3">
				<h2>
					My data Structure
				</h2>
				<ul id="myUL">
						<?php
							if ($mode=="syp")
							{
								?>
								<li><span class="caret caret-down">Sypnosis</span>
								<ul class="nested active">
								<?php
							}
							else
							{
								?>
								<li><span class="caret">Sypnosis</span>
								<ul class="nested">
								<?php
							}
								$sql = "select * from `category` where `status` > 0 order by `dating`";
								$conn = new connect();
								$res = $conn->query($sql);
								while($cdr = $res->fetch())
								{
									$cname = $cdr['name'];
									if (($mode=="syp") && ($cdr['id'] == $_REQUEST['cat_id']))
									{
									echo "<li>";
									echo "<span class='caret caret-down'>";
									echo $cname;
									echo "</span>";
									echo "<ul class=\"nested active\">";
									}
									else
									{
									echo "<li>";
									echo "<span class='caret'>";
									echo $cname;
									echo "</span>";
									echo "<ul class=\"nested\">";
									}
									$sql1 = "select * from `cate` where `cat_id` = '".$cdr['id']."' and  `status` > 0 order by `dating`";
									$res1 = $conn->query($sql1);
									while($cdr1 = $res1->fetch())
									{
										$cname = $cdr1['name'];
										if (($mode=="syp") && ($cdr['id'] == $_REQUEST['cat_id']) && ($cdr1['id'] == $_REQUEST['cate_id']))
										{
										echo "<li>";
										echo "<span class='caret caret-down'>";
										echo $cname;
										echo "</span>";
										echo "<ul class=\"nested active\">";
										}
										else
										{
										echo "<li>";
										echo "<span class='caret'>";
										echo $cname;
										echo "</span>";
										echo "<ul class=\"nested\">";
										}
										$sql2 = "select * from `data` where `cate_id` = '".$cdr1['id']."' and  `status` > 0 order by `dating`";
										$res2 = $conn->query($sql2);
										while($cdr2 = $res2->fetch())
										{
											$cname = $cdr2['name'];
											echo "<li>";
											if (($mode=="syp") && ($cdr['id'] == $_REQUEST['cat_id']) && ($cdr1['id'] == $_REQUEST['cate_id']) && ($cdr2['id'] == $_REQUEST['id']))
											{
												echo $cname;
											}
											else
											{
												echo "<a href='index.php?option=data&mode=syp&cat_id=".$cdr['id']."&cate_id=".$cdr1['id']."&id=".$cdr2['id']."' title='".strip_tags($cdr['name'])."' />";
												echo $cname;
												echo "</a>";
											}
											echo "</li>";
										}
										echo "</ul>";
										echo "</li>";
									}
									echo "</ul>";
									echo "</li>";
								}
							?>
						</ul>
					</li>
						<?php
							if ($mode=="cas")
							{
								?>
								<li><span class="caret caret-down">Case</span>
								<ul class="nested active">
								<?php
							}
							else
							{
								?>
								<li><span class="caret">Case</span>
								<ul class="nested">
								<?php
							}
								$sql = "select * from `cases` where `status` > 0 order by `dating`";
								$conn = new connect();
								$res = $conn->query($sql);
								while($cdr = $res->fetch())
								{
									$cname = $cdr['ivid'];
									echo "<li>";
									if (($mode=="cas") && ($cdr['id'] == $_REQUEST['id']))
									{
										echo $cname;
									}
									else
									{
										echo "<a href='index.php?option=data&mode=cas&id=".$cdr['id']."' title='".strip_tags($cdr['name'])."' />";
										echo $cname;
										echo "</a>";
									}
									echo "</li>";
								}
							?>
						</ul>
					</li>
				</ul>
			</div>
			<div class="col-9 text-center">
			<?php
				if ($mode=="syp")
				{
					$this->syp();
				}
				elseif ($mode=="cas")
				{
					$this->cas();
				}
				elseif ($mode=="sea")
				{
					$this->sea();
				}
			?>
			</div>
		<?php
	}

	function syp()
	{
		$conn = new connect();
		$id = $_REQUEST['id'];
		$res = $conn->logs("Display Sypnosis Data [".$id."]");
		$sql = "select concat(`category`.`name`, ' > ', `cate`.`name`) as `cname` from `category`, `cate` where `category`.`id` = `cate`.`cat_id` and `cate`.`id` = '".$_REQUEST['cate_id']."'";
		$conn = new connect();
		$res = $conn->query($sql);
		while($cdr = $res->fetch())
		{
			$cname = $cdr['cname'];
		}
		$sql = "select * from `data` where `data`.`id` = '".$id."'";
		$conn = new connect();
		$res = $conn->query($sql);
		while($cdr = $res->fetch())
		{
			$name = $cdr['name'];
			$detail_th = $cdr['detail_th'];
			$detail_en = $cdr['detail_en'];
		}
		?>
		<div class="row">
			<div class="col-12">
			<h3>
			<?php
				echo $name;
			?>
			</h3>
			</div>
		</div>
		<hr />
		<div class="row">
			<div class="col-3 text-start">
			<h4>
				Category
			</h4>
			</div>
			<div class="col-9 text-start">
			<h4>
			<?php
				echo $cname;
			?>
			</h4>
			</div>
		</div>
		<hr />
		<div class="row">
			<div class="col-6 text-start">
			<?php
				echo $detail_th;
			?>
			</div>
			<div class="col-6 text-start">
			<?php
				echo $detail_en;
			?>
			</div>
		</div>
		<?php
	}

	function cas()
	{
		$conn = new connect();
		$id = $_REQUEST['id'];
		$res = $conn->logs("Display Cases Data [".$id."]");
		$sql = "select * from `cases` where `id` = '".$id."'";
		$res = $conn->query($sql);
		while($cdr = $res->fetch())
		{
			$name = $cdr['name'];
			$ivid = $cdr['ivid'];
			$date = $cdr['dates'];
			$place = $cdr['place'];
			$parts = $cdr['parts'];
			$detail = $cdr['detail'];
		}
		?>
		<div class="row">
			<div class="col-12">
			<?php
				echo $name;
			?>
			</div>
		</div>
		<hr />
		<div class="row">
			<div class="col-3 text-start">
				Place
			</div>
			<div class="col-9 text-start">
			<?php
				echo $place;
			?>
			</div>
		</div>
		<div class="row">
			<div class="col-3 text-start">
				Investigation #
			</div>
			<div class="col-9 text-start">
			<?php
				echo $ivid;
			?>
			</div>
		</div>
		<div class="row">
			<div class="col-3 text-start">
				Date
			</div>
			<div class="col-9 text-start">
			<?php
				echo $date;
			?>
			</div>
		</div>
		<div class="row">
			<div class="col-3 text-start">
				Participants
			</div>
			<div class="col-9 text-start">
			<?php
				echo $parts;
			?>
			</div>
		</div>
		<hr />
		<div class="row">
			<div class="col-12">
			<?php
				echo $detail;
			?>
			</div>
		</div>
		<?php
	}

	function sea()
	{
		$sear = $_REQUEST['sear'];
		$conn = new connect();
		$res = $conn->logs("Search Data [".$sear."]");
		?>
		<div class="row">
			<div class="col-12">
				<h4>
					Keyword : <?php echo $sear;?>
				</h4>
			</div>
		</div>
		<hr />
		<div class="row">
			<div class="col-6">
				<div class="row">
					<div class="col-12">
						<h4>
							Sypnosis
						</h4>
					</div>
				</div>
				<?php
					$sql = "select `data`.`id` as `id`, `cate`.`id` as `cate_id`, `category`.`id` as `cat_id`, `data`.`name` as `name` from `data`, `cate`, `category` where `data`.`status` > '0' and `cate`.`cat_id` = `category`.`id` and `data`.`cate_id` = `cate`.`id` and (`data`.`name` like '%".$sear."%' or `data`.`detail_th` like '%".$sear."%' or `data`.`detail_en` like '%".$sear."%')";
					$conn = new connect();
					$res = $conn->query($sql);
					if ($conn->counts($res) > 0)
					{
						while($cdr = $res->fetch())
						{
							$cname = $cdr['name'];
							echo "<div class=\"row\">";
							echo "<div class=\"col-12 text-start\">";
							echo "<a href='index.php?option=data&mode=syp&cat_id=".$cdr['cat_id']."&cate_id=".$cdr['cate_id']."&id=".$cdr['id']."' title='".strip_tags($cdr['name'])."' />";
							echo $cname;
							echo "</a>";
							echo "</div>";
							echo "</div>";
						}
					}
					else
					{
						echo "<div class=\"row\">";
						echo "<div class=\"col-12 h5 text-danger\">";
						echo "No data found";
						echo "</div>";
						echo "</div>";
					}
				?>
			</div>
			<div class="col-6">
				<div class="row">
					<div class="col-12">
						<h4>
							Cases
						</h4>
					</div>
				</div>
				<?php
					$sql = "select * from `cases` where `cases`.`status` > '0' and (`cases`.`name` like '%".$sear."%' or `cases`.`dates` like '%".$sear."%' or `cases`.`ivid` like '%".$sear."%' or `cases`.`place` like '%".$sear."%' or `cases`.`parts` like '%".$sear."%' or `cases`.`detail` like '%".$sear."%')";
					$conn = new connect();
					$res = $conn->query($sql);
					if ($conn->counts($res) > 0)
					{
						while($cdr = $res->fetch())
						{
							$cname = $cdr['ivid'];
							echo "<div class=\"row\">";
							echo "<div class=\"col-12 text-start\">";
							echo "<a href='index.php?option=data&mode=cas&id=".$cdr['id']."' title='".strip_tags($cdr['name'])."' />";
							echo $cname;
							echo "</a>";
							echo "</div>";
							echo "</div>";
						}
					}
					else
					{
						echo "<div class=\"row\">";
						echo "<div class=\"col-12 h5 text-danger\">";
						echo "No data found";
						echo "</div>";
						echo "</div>";
					}
				?>
			</div>
		</div>
		<?php
	}

}

?>