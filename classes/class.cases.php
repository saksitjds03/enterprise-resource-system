<?php

class cases
{

	function datas($link)
	{
		$conn = new connect();
		$res = $conn->logs("Access Case Data");
		?>
			<div class="col-12 text-center">
				<h2>
					Case Data
				</h2>
				<button class="btn-primary" onclick="window.open('index.php?option=editcases&id=0','_self')">Add</button>
			</div>
			<div class="col-12 text-center">
			<table class="table table-bordered table-striped" id="datatable">
				<thead>
					<tr>
						<th class='text-center'>
							No.
						</th>
						<th class='text-center'>
							Investigation#
						</th>
						<th class='text-center'>
							Subject
						</th>
						<th class='text-center'>
							Place
						</th>
						<th class='text-center'>
							Participants
						</th>
						<th class='text-center'>
							Dates
						</th>
						<th class='text-center'>
							Status
						</th>
						<th class='text-center'>
							Action
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$sql = "select * from `cases` order by `dating`";
						$conn = new connect();
						$res = $conn->query($sql);
						$a = 1;
						while($cdr = $res->fetch())
						{
							echo "<tr class='table'>";
							echo "<td class='text-center'>";
							echo $a; 
							echo "</td>";
							echo "<td>";
							echo $cdr['ivid']; 
							echo "</td>";
							echo "<td>";
							echo $cdr['name']; 
							echo "</td>";
							echo "<td>";
							echo $cdr['place']; 
							echo "</td>";
							echo "<td>";
							echo $cdr['parts']; 
							echo "</td>";
							echo "<td>";
							echo $cdr['dates']; 
							echo "</td>";
							echo "<td class='text-center'>";
							if ($cdr['status'] == 1)
							{
								echo "Available";
							}
							else
							{
								echo "Unavailable";
							}
							echo "</td>";
							echo "<td class='text-center'>";
							echo "<button class='btn-warning' onclick='window.open(\"index.php?option=editcases&id=".$cdr['id']."\",\"_self\")'>Edit</button>";
							if ($cdr['status'] == 1)
							{
								echo "<button class='btn-danger' onclick='window.open(\"index.php?option=delcases&id=".$cdr['id']."&stat=0\",\"_self\")'>Disable</button>";
							}
							else
							{
								echo "<button class='btn-success' onclick='window.open(\"index.php?option=delcases&id=".$cdr['id']."&stat=1\",\"_self\")'>Enable</button>";
							}
							echo "</td>";
							echo "</tr>";
							$a++;
						}
					?>
				</tbody>
			</table>
			</div>
		<?php
	}

	function editcases($link)
	{
		$conn = new connect();
		$id = $_REQUEST['id'];
		$res = $conn->logs("Access Cases Data Edit [".$id."]");
		if ($id > 0)
		{
			$header = "Edit";
			$sql = "select * from `cases` where `id` = '".$id."'";
			$conn = new connect();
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
		}
		else
		{
			$header = "Add";
			$name = null;
			$ivid = null;
			$date = null;
			$place = null;
			$parts = null;
			$detail = null;
		}
		?>
		<div class="col-6 text-center">
			<form action="index.php" method="post">
			<table class="table table-bordered table-striped">
				<tr>
					<td class="text-center" colspan="2">
						<?php echo $header;?> Cases Data
					</td>
				</tr>
				<tr>
					<td>
						Name
					</td>
					<td>
						<textarea name="name" id="editor">
							<?php echo $name;?>
						</textarea>
					</td>
				</tr>
				<tr>
					<td>
						Investigation #
					</td>
					<td>
						<input name="ivid" value="<?php echo $ivid;?>" />
					</td>
				</tr>
				<tr>
					<td>
						Date
					</td>
					<td>
						<input name="date" value="<?php echo $date;?>" />
					</td>
				</tr>
				<tr>
					<td>
						Place
					</td>
					<td>
						<input name="place" value="<?php echo $place;?>" />
					</td>
				</tr>
				<tr>
					<td>
						Participants
					</td>
					<td>
						<textarea name="parts" id="editor">
							<?php echo $parts;?>
						</textarea>
					</td>
				</tr>
				<tr>
					<td>
						Detail
					</td>
					<td>
						<textarea name="detail" id="editor">
							<?php echo $detail;?>
						</textarea>
					</td>
				</tr>
				<tr>
					<td class="text-center" colspan="2">
						<input type="submit" value="Save" />
						<input type="hidden" name="id" value="<?php echo $id;?>" />
						<input type="hidden" name="option" value="savecases" />
						<input type="button" value="Back" onclick="window.open('index.php?option=cases','_self')" />
					</td>
				</tr>
			</table>
			</form>
		</div>
		<?php
	}

	function savecases($link)
	{
		$conn = new connect();
		$id = $_REQUEST['id'];
		if ($id == 0)
		{
			$sql = "insert into `cases` set `name` = '".addslashes($_REQUEST['name'])."', `ivid` = '".addslashes($_REQUEST['ivid'])."', `dates` = '".addslashes($_REQUEST['date'])."', `place` = '".addslashes($_REQUEST['place'])."', `parts` = '".addslashes($_REQUEST['parts'])."', `detail` = '".addslashes($_REQUEST['detail'])."'";
			$ress = $conn->querys_lastid($sql);
			$msg = "Cases Data has been created [".$ress."]";
		}
		else
		{
			$sql = "update `cases`  set `name` = '".addslashes($_REQUEST['name'])."', `ivid` = '".addslashes($_REQUEST['ivid'])."', `dates` = '".addslashes($_REQUEST['date'])."', `place` = '".addslashes($_REQUEST['place'])."', `parts` = '".addslashes($_REQUEST['parts'])."', `detail` = '".addslashes($_REQUEST['detail'])."' where `id` = '".$_REQUEST['id']."'";
			$res = $conn->query($sql);
			$msg = "Cases Data has been edited [".$id."]";
		}
		//echo $sql;
		$res = $conn->logs($msg);
		?>
		<script language="javascript">
			window.alert("<?php echo $msg;?>");
			window.location.href = "<?php echo $link;?>";
		</script>
		<?php
	}

	function delcases($link)
	{
		$conn = new connect();
		if ($_REQUEST['stat'] == 1)
		{
			$msg = "Enable Cases Data [".$_REQUEST['id']."]";
		}
		else
		{
			$msg = "Disable Cases Data [".$_REQUEST['id']."]";
		}
		$sql = "update `cases` set `status` = '".$_REQUEST['stat']."' where `id` = '".$_REQUEST['id']."'";
		//echo $sql;
		$res = $conn->query($sql);
		$res = $conn->logs($msg);
		?>
		<script language="javascript">
			window.alert("<?php echo $msg;?>");
			window.location.href = "<?php echo $link;?>";
		</script>
		<?php
	}

}

?>