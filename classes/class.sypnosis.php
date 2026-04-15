<?php

class sypnosis
{

	function sypnosis_cat($link)
	{
		$conn = new connect();
		$res = $conn->logs("Access Sypnosis Category");
		?>
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h2 class="fw-bold mb-0">Sypnosis Category</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php?option=data">Dashboard</a></li>
                        <li class="breadcrumb-item active">Sypnosis Category</li>
                    </ol>
                </nav>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary shadow-sm px-4" onclick="window.open('index.php?option=editsypcat&id=0','_self')">
                    <i class="fas fa-plus me-2"></i>Add Category
                </button>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="datatable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center px-4 py-3" style="width: 80px;">No.</th>
                                <th class="py-3">Name</th>
                                <th class="py-3">Detail</th>
                                <th class="text-center py-3">Status</th>
                                <th class="text-end px-4 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $sql = "select * from `category` order by `dating`";
                                $conn = new connect();
                                $res = $conn->query($sql);
                                $a = 1;
                                while($cdr = $res->fetch())
                                {
                                    echo "<tr class='table-light fw-bold'>";
                                    echo "<td class='text-center px-4'>$a</td>";
                                    echo "<td>".$cdr['name']."</td>";
                                    echo "<td><small class='text-muted'>".strip_tags($cdr['detail'])."</small></td>";
                                    echo "<td class='text-center'>";
                                    if ($cdr['status'] == 1) {
                                        echo "<span class='badge badge-soft-success'><i class='fas fa-check-circle me-1'></i>Available</span>";
                                    } else {
                                        echo "<span class='badge badge-soft-danger'><i class='fas fa-times-circle me-1'></i>Unavailable</span>";
                                    }
                                    echo "</td>";
                                    echo "<td class='text-end px-4'>";
                                    echo "<div class='btn-group shadow-sm'>";
                                    echo "<button class='btn btn-sm btn-outline-warning' title='Edit' onclick='window.open(\"index.php?option=editsypcat&id=".$cdr['id']."\",\"_self\")'><i class='fas fa-edit'></i></button>";
                                    if ($cdr['status'] == 1) {
                                        echo "<button class='btn btn-sm btn-outline-danger' title='Disable' onclick='window.open(\"index.php?option=delsypcat&id=".$cdr['id']."&stat=0\",\"_self\")'><i class='fas fa-ban'></i></button>";
                                    } else {
                                        echo "<button class='btn btn-sm btn-outline-success' title='Enable' onclick='window.open(\"index.php?option=delsypcat&id=".$cdr['id']."&stat=1\",\"_self\")'><i class='fas fa-check'></i></button>";
                                    }
                                    echo "<button class='btn btn-sm btn-outline-secondary' title='Add Sub Category' onclick='window.open(\"index.php?option=editsypcate&cid=".$cdr['id']."&id=0\",\"_self\")'><i class='fas fa-folder-plus'></i></button>";
                                    echo "</div>";
                                    echo "</td>";
                                    echo "</tr>";
                                    
                                    $sql1 = "select * from `cate` where `cat_id` = '".$cdr['id']."' order by `dating`";
                                    $res1 = $conn->query($sql1);
                                    $aa = 1;
                                    while($cdr1 = $res1->fetch())
                                    {
                                        echo "<tr>";
                                        echo "<td class='text-center text-muted'><small>$a.$aa</small></td>";
                                        echo "<td class='ps-4'><i class='fas fa-level-up-alt fa-rotate-90 text-muted me-2'></i>".$cdr1['name']."</td>";
                                        echo "<td><small class='text-muted'>".strip_tags($cdr1['detail'])."</small></td>";
                                        echo "<td class='text-center'>";
                                        if ($cdr1['status'] == 1) {
                                            echo "<span class='badge badge-soft-success'><i class='fas fa-check-circle me-1'></i>Available</span>";
                                        } else {
                                            echo "<span class='badge badge-soft-danger'><i class='fas fa-times-circle me-1'></i>Unavailable</span>";
                                        }
                                        echo "</td>";
                                        echo "<td class='text-end px-4'>";
                                        echo "<div class='btn-group shadow-sm'>";
                                        echo "<button class='btn btn-sm btn-outline-warning' title='Edit' onclick='window.open(\"index.php?option=editsypcate&cid=".$cdr['id']."&id=".$cdr1['id']."\",\"_self\")'><i class='fas fa-edit'></i></button>";
                                        if ($cdr1['status'] == 1) {
                                            echo "<button class='btn btn-sm btn-outline-danger' title='Disable' onclick='window.open(\"index.php?option=delsypcate&id=".$cdr1['id']."&stat=0\",\"_self\")'><i class='fas fa-ban'></i></button>";
                                        } else {
                                            echo "<button class='btn btn-sm btn-outline-success' title='Enable' onclick='window.open(\"index.php?option=delsypcate&id=".$cdr1['id']."&stat=1\",\"_self\")'><i class='fas fa-check'></i></button>";
                                        }
                                        echo "</div>";
                                        echo "</td>";
                                        echo "</tr>";
                                        $aa++;
                                    }
                                    $a++;
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
		<?php
	}

	function delsypcat($link)
	{
		$conn = new connect();
		if ($_REQUEST['stat'] == 1)
		{
			$msg = "Enable Sypnosis Category [".$_REQUEST['id']."]";
		}
		else
		{
			$msg = "Disable Sypnosis Category [".$_REQUEST['id']."]";
		}
		$sql = "update `category` set `status` = '".$_REQUEST['stat']."' where `id` = '".$_REQUEST['id']."'";
		$res = $conn->query($sql);
		$res = $conn->logs($msg);
		?>
		<script language="javascript">
			window.alert("<?php echo $msg;?>");
			window.location.href = "<?php echo $link;?>";
		</script>
		<?php
	}

	function editsypcat($link)
	{
		$conn = new connect();
		$cid = $_REQUEST['id'];
		$res = $conn->logs("Access Sypnosis Category Edit [".$cid."]");
		if ($cid > 0)
		{
			$header = "Edit";
			$sql = "select * from `category` where `id` = '".$cid."'";
			$conn = new connect();
			$res = $conn->query($sql);
			while($cdr = $res->fetch())
			{
				$name = $cdr['name'];
				$detail = $cdr['detail'];
			}
		}
		else
		{
			$header = "Add";
			$name = null;
			$detail = null;
		}
		?>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h4 class="fw-bold mb-0 text-primary"><?php echo $header;?> Sypnosis Category</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="index.php" method="post">
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary">Category Name</label>
                                <input class="form-control form-control-lg bg-light border-0 shadow-none px-4" name="name" value="<?php echo $name;?>" placeholder="Enter category name..." required />
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary">Detail</label>
                                <textarea name="detail" id="editor" class="form-control" rows="5"><?php echo $detail;?></textarea>
                            </div>
                            <div class="d-flex gap-3 pt-2">
                                <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm">
                                    <i class="fas fa-save me-2"></i>Save Category
                                </button>
                                <button type="button" class="btn btn-light px-4 py-2 border text-secondary" onclick="window.open('index.php?option=sypnosis_cat','_self')">
                                    <i class="fas fa-arrow-left me-2"></i>Back
                                </button>
                            </div>
                            <input type="hidden" name="cid" value="<?php echo $cid;?>" />
                            <input type="hidden" name="option" value="savesypcat" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
		<?php
	}

	function savesypcat($link)
	{
		$conn = new connect();
		$id = $_REQUEST['cid'];
		if ($id == 0)
		{
			$sql = "insert into `category` set `name` = '".$_REQUEST['name']."', `detail` = '".$_REQUEST['detail']."', `dating` = '".time()."'";
			$ress = $conn->querys_lastid($sql);
			$msg = "Category has been created [".$ress."]";
		}
		else
		{
			$sql = "update `category` set `name` = '".$_REQUEST['name']."', `detail` = '".$_REQUEST['detail']."' where `id` = '".$_REQUEST['cid']."'";
			$res = $conn->query($sql);
			$msg = "Category has been edited [".$id."]";
		}
		$res = $conn->logs($msg);
		?>
		<script language="javascript">
			window.alert("<?php echo $msg;?>");
			window.location.href = "<?php echo $link;?>";
		</script>
		<?php
	}

	function editsypcate($link)
	{
		$conn = new connect();
		$cid = $_REQUEST['cid'];
		$id = $_REQUEST['id'];
		$res = $conn->logs("Access Sypnosis Sub Category Edit [".$cid."]");
		if ($id > 0)
		{
			$header = "Edit";
			$sql = "select * from `cate` where `id` = '".$id."'";
			$conn = new connect();
			$res = $conn->query($sql);
			while($cdr = $res->fetch())
			{
				$name = $cdr['name'];
				$detail = $cdr['detail'];
			}
		}
		else
		{
			$header = "Add";
			$name = null;
			$detail = null;
		}
        
        $sql = "select * from `category` where `id` = '".$cid."'";
        $conn = new connect();
        $res = $conn->query($sql);
        $cat = "";
        while($cdr = $res->fetch())
        {
            $cat = $cdr['name'];
        }
		?>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h4 class="fw-bold mb-0 text-primary"><?php echo $header;?> Sub Sypnosis Category</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="index.php" method="post">
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">Parent Category</label>
                                <div class="bg-light p-3 rounded-2 fw-bold text-dark border-start border-primary border-4">
                                    <i class="fas fa-layer-group me-2 text-primary"></i><?php echo $cat; ?>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary">Sub Category Name</label>
                                <input class="form-control form-control-lg bg-light border-0 shadow-none px-4" name="name" value="<?php echo $name;?>" placeholder="Enter sub category name..." required />
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary">Detail</label>
                                <textarea name="detail" id="editor" class="form-control" rows="5"><?php echo $detail;?></textarea>
                            </div>
                            <div class="d-flex gap-3 pt-2">
                                <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm">
                                    <i class="fas fa-save me-2"></i>Save Sub Category
                                </button>
                                <button type="button" class="btn btn-light px-4 py-2 border text-secondary" onclick="window.open('index.php?option=sypnosis_cat','_self')">
                                    <i class="fas fa-arrow-left me-2"></i>Back
                                </button>
                            </div>
                            <input type="hidden" name="cid" value="<?php echo $cid;?>" />
                            <input type="hidden" name="id" value="<?php echo $id;?>" />
                            <input type="hidden" name="option" value="savesypcate" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
		<?php
	}

	function savesypcate($link)
	{
		$conn = new connect();
		$id = $_REQUEST['id'];
		$cid = $_REQUEST['cid'];
		if ($id == 0)
		{
			$sql = "insert into `cate` set `name` = '".$_REQUEST['name']."', `detail` = '".$_REQUEST['detail']."', `cat_id` = '".$cid."', `dating` = '".time()."'";
			$ress = $conn->querys_lastid($sql);
			$msg = "Sub Category has been created [".$ress."]";
		}
		else
		{
			$sql = "update `cate` set `name` = '".$_REQUEST['name']."', `detail` = '".$_REQUEST['detail']."' where `id` = '".$_REQUEST['id']."'";
			$res = $conn->query($sql);
			$msg = "Sub Category has been edited [".$id."]";
		}
		echo $sql;
		$res = $conn->logs($msg);
		?>
		<script language="javascript">
			window.alert("<?php echo $msg;?>");
			window.location.href = "<?php echo $link;?>";
		</script>
		<?php
	}

	function delsypcate($link)
	{
		$conn = new connect();
		if ($_REQUEST['stat'] == 1)
		{
			$msg = "Enable Sypnosis Sub Category [".$_REQUEST['id']."]";
		}
		else
		{
			$msg = "Disable Sypnosis Sub Category [".$_REQUEST['id']."]";
		}
		$sql = "update `cate` set `status` = '".$_REQUEST['stat']."' where `id` = '".$_REQUEST['id']."'";
		$res = $conn->query($sql);
		$res = $conn->logs($msg);
		?>
		<script language="javascript">
			window.alert("<?php echo $msg;?>");
			window.location.href = "<?php echo $link;?>";
		</script>
		<?php
	}

	function sypnosis_data($link)
	{
		$conn = new connect();
		$res = $conn->logs("Access Sypnosis Data");
		?>
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h2 class="fw-bold mb-0">Sypnosis Data</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php?option=data">Dashboard</a></li>
                        <li class="breadcrumb-item active">Sypnosis Data</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="datatable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center px-4 py-3" style="width: 80px;">No.</th>
                                <th class="py-3">Name</th>
                                <th class="text-center py-3">Status</th>
                                <th class="text-end px-4 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $sql = "select * from `category` where `status` > 0  order by `dating`";
                                $conn = new connect();
                                $res = $conn->query($sql);
                                $a = 1;
                                while($cdr = $res->fetch())
                                {
                                    echo "<tr class='table-light fw-bold'>";
                                    echo "<td class='text-center px-4'>$a</td>";
                                    echo "<td><i class='fas fa-layer-group text-primary me-2'></i>".$cdr['name']."</td>";
                                    echo "<td></td>";
                                    echo "<td></td>";
                                    echo "</tr>";
                                    
                                    $sql1 = "select * from `cate` where `cat_id` = '".$cdr['id']."' and `status` > 0  order by `dating`";
                                    $res1 = $conn->query($sql1);
                                    $aa = 1;
                                    while($cdr1 = $res1->fetch())
                                    {
                                        echo "<tr class='bg-light bg-opacity-50'>";
                                        echo "<td class='text-center text-muted'><small>$a.$aa</small></td>";
                                        echo "<td class='ps-4'><i class='fas fa-folder-open text-warning me-2'></i>".$cdr1['name']."</td>";
                                        echo "<td></td>";
                                        echo "<td class='text-end px-4'>";
                                        echo "<button class='btn btn-sm btn-primary shadow-sm' onclick='window.open(\"index.php?option=editsypdata&cid=".$cdr1['id']."&id=0\",\"_self\")'>";
                                        echo "<i class='fas fa-plus me-1'></i>Add Data</button>";
                                        echo "</td>";
                                        echo "</tr>";
                                        
                                        $sql2 = "select * from `data` where `cate_id` = '".$cdr1['id']."'  order by `dating`";
                                        $res2 = $conn->query($sql2);
                                        $aaa = 1;
                                        while($cdr2 = $res2->fetch())
                                        {
                                            echo "<tr>";
                                            echo "<td class='text-center text-muted small'>$a.$aa.$aaa</td>";
                                            echo "<td class='ps-5'><i class='fas fa-file-alt text-secondary me-2'></i>".$cdr2['name']."</td>";
                                            echo "<td class='text-center'>";
                                            if ($cdr2['status'] == 1) {
                                                echo "<span class='badge badge-soft-success'><i class='fas fa-check-circle me-1'></i>Available</span>";
                                            } else {
                                                echo "<span class='badge badge-soft-danger'><i class='fas fa-times-circle me-1'></i>Unavailable</span>";
                                            }
                                            echo "</td>";
                                            echo "<td class='text-end px-4'>";
                                            echo "<div class='btn-group shadow-sm'>";
                                            echo "<button class='btn btn-sm btn-outline-warning' title='Edit' onclick='window.open(\"index.php?option=editsypdata&cid=".$cdr1['id']."&id=".$cdr2['id']."\",\"_self\")'><i class='fas fa-edit'></i></button>";
                                            if ($cdr2['status'] == 1) {
                                                echo "<button class='btn btn-sm btn-outline-danger' title='Disable' onclick='window.open(\"index.php?option=delsypdata&id=".$cdr2['id']."&stat=0\",\"_self\")'><i class='fas fa-ban'></i></button>";
                                            } else {
                                                echo "<button class='btn btn-sm btn-outline-success' title='Enable' onclick='window.open(\"index.php?option=delsypdata&id=".$cdr2['id']."&stat=1\",\"_self\")'><i class='fas fa-check'></i></button>";
                                            }
                                            echo "</div>";
                                            echo "</td>";
                                            echo "</tr>";
                                            $aaa++;
                                        }
                                        $aa++;
                                    }
                                    $a++;
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
		<?php
	}

	function editsypdata($link)
	{
		$conn = new connect();
		$cid = $_REQUEST['cid'];
		$id = $_REQUEST['id'];
		$res = $conn->logs("Access Sypnosis Data Edit [".$id."]");
		$sql = "select concat(`category`.`name`, ' > ', `cate`.`name`) as `cname` from `category`, `cate` where `category`.`id` = `cate`.`cat_id` and `cate`.`id` = '".$cid."'";
		$conn = new connect();
		$res = $conn->query($sql);
		while($cdr = $res->fetch())
		{
			$cname = $cdr['cname'];
		}
		if ($id > 0)
		{
			$header = "Edit";
			$sql = "select * from `data` where `data`.`id` = '".$id."'";
			$conn = new connect();
			$res = $conn->query($sql);
			while($cdr = $res->fetch())
			{
				$name = $cdr['name'];
				$detail_th = $cdr['detail_th'];
				$detail_en = $cdr['detail_en'];
			}
		}
		else
		{
			$header = "Add";
			$name = null;
			$detail_th = null;
			$detail_en = null;
		}
		?>
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h4 class="fw-bold mb-0 text-primary"><?php echo $header;?> Sypnosis Data</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="index.php" method="post">
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">Hierarchy</label>
                                <div class="bg-light p-3 rounded-2 fw-bold text-dark border-start border-primary border-4">
                                    <i class="fas fa-sitemap me-2 text-primary"></i><?php echo $cname; ?>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary">Data Name</label>
                                <input class="form-control form-control-lg bg-light border-0 shadow-none px-4" name="name" value="<?php echo $name;?>" placeholder="Enter data name..." required />
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold text-secondary">Detail (Thai)</label>
                                    <textarea name="detail_th" id="editor" class="form-control" rows="8"><?php echo $detail_th;?></textarea>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold text-secondary">Detail (English)</label>
                                    <textarea name="detail_en" id="editor" class="form-control" rows="8"><?php echo $detail_en;?></textarea>
                                </div>
                            </div>
                            <div class="d-flex gap-3 pt-2">
                                <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm">
                                    <i class="fas fa-save me-2"></i>Save Data
                                </button>
                                <button type="button" class="btn btn-light px-4 py-2 border text-secondary" onclick="window.open('index.php?option=sypnosis_data','_self')">
                                    <i class="fas fa-arrow-left me-2"></i>Back
                                </button>
                            </div>
                            <input type="hidden" name="cid" value="<?php echo $cid;?>" />
                            <input type="hidden" name="id" value="<?php echo $id;?>" />
                            <input type="hidden" name="option" value="savesypdata" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
		<?php
	}

	function savesypdata($link)
	{
		$conn = new connect();
		$cid = $_REQUEST['cid'];
		$id = $_REQUEST['id'];
		if ($id == 0)
		{
			$sql = "insert into `data` set `name` = '".$_REQUEST['name']."', `detail_th` = '".addslashes($_REQUEST['detail_th'])."', `detail_en` = '".addslashes($_REQUEST['detail_en'])."', `cate_id` = '".$cid."', `dating` = '".time()."'";
			$ress = $conn->querys_lastid($sql);
			$msg = "Data has been created [".$ress."]";
		}
		else
		{
			$sql = "update `data` set `name` = '".$_REQUEST['name']."', `detail_th` = '".addslashes($_REQUEST['detail_th'])."', `detail_en` = '".addslashes($_REQUEST['detail_en'])."' where `id` = '".$_REQUEST['id']."'";
			$res = $conn->query($sql);
			$msg = "Data has been edited [".$id."]";
		}
		$res = $conn->logs($msg);
		?>
		<script language="javascript">
			window.alert("<?php echo $msg;?>");
			window.location.href = "<?php echo $link;?>";
		</script>
		<?php
	}

	function delsypdata($link)
	{
		$conn = new connect();
		if ($_REQUEST['stat'] == 1)
		{
			$msg = "Enable Sypnosis Data [".$_REQUEST['id']."]";
		}
		else
		{
			$msg = "Disable Sypnosis Data [".$_REQUEST['id']."]";
		}
		$sql = "update `data` set `status` = '".$_REQUEST['stat']."' where `id` = '".$_REQUEST['id']."'";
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