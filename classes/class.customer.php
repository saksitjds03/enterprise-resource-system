<?php

class cus
{
    function datas($link)
    {
        $conn = new connect();
        $conn->logs("Access Customer Data");
        ?>
        <div class="card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="card-title m-0">Customer Profiles</h2>
                <button class="btn btn-primary" onclick="window.open('index.php?option=ecus&id=0','_self')">
                    <i class="fas fa-user-plus me-2"></i>Add Customer
                </button>
            </div>
            
            <div class="table-container">
                <table class="table" id="datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Customer Name</th>
                            <th class="text-center">Sector</th>
                            <th class="text-center">Grade</th>
                            <th class="text-center">Line</th>
                            <th>Location Details</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = "select `c`.*, `l`.`name` as `lname` from `customer` as `c`, `line` as `l` where `c`.`cus_line` = `l`.`id` order by `cus_id`";
                            $res = $conn->query($sql);
                            $a = 1;
                            while($cdr = $res->fetch())
                            {
                                ?>
                                <tr>
                                    <td class="text-center text-secondary"><?php echo $a; ?></td>
                                    <td>
                                        <div class="fw-bold text-primary"><?php echo $cdr['cus_name']; ?></div>
                                        <div class="small text-secondary"><?php echo $cdr['cus_id']; ?> / <?php echo $cdr['cus_name_old']; ?></div>
                                    </td>
                                    <td class="text-center"><?php echo $cdr['sector']; ?></td>
                                    <td class="text-center"><span class="badge bg-info"><?php echo $cdr['grade']; ?></span></td>
                                    <td class="text-center text-secondary fw-medium"><?php echo $cdr['lname']; ?></td>
                                    <td>
                                        <div><?php echo $cdr['cus_sector']; ?></div>
                                        <div class="small text-secondary"><?php echo $cdr['cus_district']; ?>, <?php echo $cdr['cus_province']; ?></div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-warning me-1" onclick="window.open('index.php?option=ecus&id=<?php echo $cdr['cus_id']; ?>','_self')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if ($cdr['cus_status'] == 1): ?>
                                                <button class="btn btn-sm btn-danger" onclick="window.open('index.php?option=dcus&id=<?php echo $cdr['cus_id']; ?>&stat=0','_self')">
                                                    <i class="fas fa-user-minus"></i>
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-success" onclick="window.open('index.php?option=dcus&id=<?php echo $cdr['cus_id']; ?>&stat=1','_self')">
                                                    <i class="fas fa-user-plus"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                                $a++;
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
    }

    function ecus($link)
    {
        $conn = new connect();
        $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : 0;
        $conn->logs("Access Customer Data Edit [".$id."]");
        
        $customer = [
            'cus_id' => '', 'cus_name' => '', 'cus_name_old' => '', 'sector' => '',
            'grade' => '', 'cus_line' => '', 'cus_district' => '', 'cus_province' => '', 'cus_sector' => ''
        ];
        
        if ($id != '0' && !empty($id)) {
            $header = "Edit Customer Profile";
            $sql = "select * from `customer` where `cus_id` = '".$id."'";
            $res = $conn->query($sql);
            if ($row = $res->fetch()) {
                $customer = $row;
            }
        } else {
            $header = "Add New Customer";
        }
        ?>
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card">
                    <h2 class="card-title mb-4 border-bottom pb-2"><?php echo $header; ?></h2>
                    <form action="index.php" method="post">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Customer ID (Code)</label>
                                <input name="cus_id_code" class="form-control" value="<?php echo $customer['cus_id'];?>" required />
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Full Name</label>
                                <input name="cus_name" class="form-control" value="<?php echo $customer['cus_name'];?>" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Secondary/Old Name</label>
                                <input name="cus_name_old" class="form-control" value="<?php echo $customer['cus_name_old'];?>" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Sector</label>
                                <input name="sector" class="form-control" value="<?php echo $customer['sector'];?>" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Grade</label>
                                <input name="grade" class="form-control" value="<?php echo $customer['grade'];?>" />
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Customer Line Group</label>
                                <select name="cus_line" class="form-select custom-select-premium">
                                    <?php
                                        $sql = "select * from `line`";
                                        $res = $conn->query($sql);
                                        while($cdr = $res->fetch()) {
                                            $selected = ($cdr['id'] == $customer['cus_line']) ? 'selected' : '';
                                            echo "<option value='".$cdr['id']."' $selected>".$cdr['name']."</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Location Sector</label>
                                <input name="cus_sector" class="form-control" value="<?php echo $customer['cus_sector'];?>" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">District</label>
                                <input name="cus_district" class="form-control" value="<?php echo $customer['cus_district'];?>" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Province</label>
                                <input name="cus_province" class="form-control" value="<?php echo $customer['cus_province'];?>" />
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light" onclick="history.back()">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4">Save Customer</button>
                        </div>
                        
                        <input type="hidden" name="id" value="<?php echo $id;?>" />
                        <input type="hidden" name="option" value="scus" />
                    </form>
                </div>
            </div>
        </div>
        <?php
    }

    function scus($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id']; // Original ID for identifying record
        $cus_id_code = $_REQUEST['cus_id_code']; // The varchar ID shown to users
        
        $params = [
            ':cus_id' => $cus_id_code,
            ':cus_name' => $_REQUEST['cus_name'],
            ':cus_name_old' => $_REQUEST['cus_name_old'],
            ':sector' => $_REQUEST['sector'],
            ':grade' => $_REQUEST['grade'],
            ':cus_line' => $_REQUEST['cus_line'],
            ':cus_district' => $_REQUEST['cus_district'],
            ':cus_province' => $_REQUEST['cus_province'],
            ':cus_sector' => $_REQUEST['cus_sector']
        ];

        if ($id == '0' || empty($id)) {
            $sql = "insert into `customer` set `cus_id` = :cus_id, `cus_name` = :cus_name, `cus_name_old` = :cus_name_old, `sector` = :sector, `grade` = :grade, `cus_line` = :cus_line, `cus_district` = :cus_district, `cus_province` = :cus_province, `cus_sector` = :cus_sector";
            $conn->query($sql, $params);
            $msg = "New customer profile created.";
        } else {
            $sql = "update `customer` set `cus_id` = :cus_id, `cus_name` = :cus_name, `cus_name_old` = :cus_name_old, `sector` = :sector, `grade` = :grade, `cus_line` = :cus_line, `cus_district` = :cus_district, `cus_province` = :cus_province, `cus_sector` = :cus_sector where `cus_id` = :old_id";
            $params[':old_id'] = $id;
            $conn->query($sql, $params);
            $msg = "Customer profile updated.";
        }
        $conn->logs($msg . " [Code: $cus_id_code]");
        ?>
        <script>
            alert("<?php echo $msg;?>");
            window.location.href = "<?php echo $link;?>?option=cus";
        </script>
        <?php
    }

    function dcus($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id'];
        $stat = $_REQUEST['stat'];
        $msg = ($stat == 1) ? "Customer account enabled." : "Customer account disabled.";
        
        $sql = "update `customer` set `cus_status` = :stat where `cus_id` = :id";
        $conn->query($sql, [':stat' => $stat, ':id' => $id]);
        $conn->logs($msg . " [Code: $id]");
        ?>
        <script>
            alert("<?php echo $msg;?>");
            window.location.href = "<?php echo $link;?>?option=cus";
        </script>
        <?php
    }
}
?>