<?php

class sale
{
    function sale($link)
    {
        $conn = new connect();
        $conn->logs("Access Sale Data");
        ?>
        <div class="card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="card-title m-0">Sales Team Directory</h2>
                <button class="btn btn-primary" onclick="window.open('index.php?option=esale&id=0','_self')">
                    <i class="fas fa-user-plus me-2"></i>Add Salesperson
                </button>
            </div>
            
            <div class="table-container">
                <table class="table" id="datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Salesperson Name</th>
                            <th>Account Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = "select * from `sale` order by `sale_id` ASC";
                            $res = $conn->query($sql);
                            $a = 1;
                            while($cdr = $res->fetch())
                            {
                                ?>
                                <tr>
                                    <td class="text-center text-secondary"><?php echo $a; ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo $cdr['sale_name']; ?> <?php echo $cdr['sale_sirname']; ?></div>
                                        <div class="small text-secondary">ID: <?php echo $cdr['sale_id']; ?></div>
                                    </td>
                                    <td>
                                        <?php if ($cdr['status'] == 1): ?>
                                            <span class="badge bg-success-soft text-success border border-success border-opacity-25 px-3">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-soft text-danger border border-danger border-opacity-25 px-3">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-warning me-1" onclick="window.open('index.php?option=esale&id=<?php echo $cdr['sale_id']; ?>','_self')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if ($cdr['status'] == 1): ?>
                                                <button class="btn btn-sm btn-danger" onclick="window.open('index.php?option=dsale&id=<?php echo $cdr['sale_id']; ?>&stat=0','_self')">
                                                    <i class="fas fa-user-slash"></i>
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-success" onclick="window.open('index.php?option=dsale&id=<?php echo $cdr['sale_id']; ?>&stat=1','_self')">
                                                    <i class="fas fa-user-check"></i>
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

    function esale($link)
    {
        $conn = new connect();
        $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : 0;
        $conn->logs("Access Sale Data Edit [".$id."]");
        
        $sale = ['sale_name' => '', 'sale_sirname' => ''];
        
        if ($id > 0) {
            $header = "Edit Salesperson";
            $sql = "select * from `sale` where `sale_id` = '$id'";
            $res = $conn->query($sql);
            if ($row = $res->fetch()) {
                $sale = $row;
            }
        } else {
            $header = "Add Salesperson";
        }
        ?>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="card">
                    <h2 class="card-title mb-4 border-bottom pb-2"><?php echo $header; ?></h2>
                    <form action="index.php" method="post">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-bold">First Name</label>
                                <input name="sale_name" class="form-control" value="<?php echo $sale['sale_name'];?>" required />
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Surname</label>
                                <input name="sale_sirname" class="form-control" value="<?php echo $sale['sale_sirname'];?>" required />
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light" onclick="history.back()">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4">Save Salesperson</button>
                        </div>
                        
                        <input type="hidden" name="id" value="<?php echo $id;?>" />
                        <input type="hidden" name="option" value="ssale" />
                    </form>
                </div>
            </div>
        </div>
        <?php
    }

    function ssale($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id'];
        $params = [
            ':name' => $_REQUEST['sale_name'],
            ':sirname' => $_REQUEST['sale_sirname']
        ];

        if ($id == 0) {
            $sql = "insert into `sale` set `sale_name` = :name, `sale_sirname` = :sirname";
            $conn->query($sql, $params);
            $msg = "Salesperson profile created.";
        } else {
            $sql = "update `sale` set `sale_name` = :name, `sale_sirname` = :sirname where `sale_id` = :id";
            $params[':id'] = $id;
            $conn->query($sql, $params);
            $msg = "Salesperson profile updated.";
        }
        $conn->logs($msg . " [ID: $id]");
        ?>
        <script>
            alert("<?php echo $msg;?>");
            window.location.href = "<?php echo $link;?>?option=sale";
        </script>
        <?php
    }

    function dsale($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id'];
        $stat = $_REQUEST['stat'];
        $msg = ($stat == 1) ? "Salesperson enabled." : "Salesperson disabled.";
        
        $sql = "update `sale` set `status` = :stat where `sale_id` = :id";
        $conn->query($sql, [':stat' => $stat, ':id' => $id]);
        $conn->logs($msg . " [ID: $id]");
        ?>
        <script>
            alert("<?php echo $msg;?>");
            window.location.href = "<?php echo $link;?>?option=sale";
        </script>
        <?php
    }
}
?>