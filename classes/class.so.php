<?php

class so
{
    function so($link)
    {
        $conn = new connect();
        $conn->logs("Access Sale Order Data");
        ?>
        <div class="card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="card-title m-0">Sale Orders</h2>
                <button class="btn btn-primary" onclick="window.open('index.php?option=eso&invoice=0','_self')">
                    <i class="fas fa-file-invoice-dollar me-2"></i>Create New SO
                </button>
            </div>
            
            <div class="table-container">
                <table class="table" id="datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Invoice / Reference</th>
                            <th class="text-center">Order Date</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = "select * from `saleorder` order by `invoice` DESC";
                            $res = $conn->query($sql);
                            $a = 1;
                            while($cdr = $res->fetch())
                            {
                                ?>
                                <tr>
                                    <td class="text-center text-secondary"><?php echo $a; ?></td>
                                    <td>
                                        <div class="fw-bold text-primary"><?php echo $cdr['invoice']; ?></div>
                                        <div class="small text-secondary"><?php echo $cdr['saleorder']; ?></div>
                                    </td>
                                    <td class="text-center"><?php echo $cdr['dating']; ?></td>
                                    <td class="text-center">
                                        <?php 
                                            if ($cdr['status'] == 2) {
                                                echo '<span class="badge bg-success">Delivered</span>';
                                            } elseif ($cdr['status'] == 1) {
                                                echo '<span class="badge bg-info">Processing</span>';
                                            } else {
                                                echo '<span class="badge bg-secondary">Disabled</span>';
                                            }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-warning me-1" onclick="window.open('index.php?option=eso&invoice=<?php echo $cdr['invoice']; ?>','_self')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if ($cdr['status'] == 1): ?>
                                                <button class="btn btn-sm btn-danger" onclick="window.open('index.php?option=dso&id=<?php echo $cdr['invoice']; ?>&stat=0','_self')">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                            <?php elseif ($cdr['status'] == 0): ?>
                                                <button class="btn btn-sm btn-success" onclick="window.open('index.php?option=dso&id=<?php echo $cdr['invoice']; ?>&stat=1','_self')">
                                                    <i class="fas fa-check"></i>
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

    function eso($link)
    {
        $conn = new connect();
        $invoice = isset($_REQUEST['invoice']) ? $_REQUEST['invoice'] : 0;
        $conn->logs("Access Sale Order Edit [".$invoice."]");
        
        $order = [
            'saleorder' => '', 'seller' => '', 'cus_id' => '', 'dating' => date('Y-m-d')
        ];
        
        if ($invoice > 0) {
            $header = "Edit Sale Order";
            $sql = "select * from `saleorder` where `invoice` = '$invoice'";
            $res = $conn->query($sql);
            if ($row = $res->fetch()) {
                $order = $row;
            }
        } else {
            $header = "New Sale Order";
        }
        ?>
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card">
                    <h2 class="card-title mb-4 border-bottom pb-2"><?php echo $header; ?></h2>
                    <form action="index.php" method="post">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Order Reference / ID</label>
                                <input name="saleorderr" class="form-control" value="<?php echo $order['saleorder'];?>" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Order Date</label>
                                <input type="date" name="dating" class="form-control" value="<?php echo $order['dating'];?>" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Seller</label>
                                <select name="seller" class="form-select custom-select-premium">
                                    <?php
                                        $sql = "select * from `sale` where `status` = 1";
                                        $res = $conn->query($sql);
                                        while($cdr = $res->fetch()) {
                                            $selected = ($cdr['sale_id'] == $order['seller']) ? 'selected' : '';
                                            echo "<option value='".$cdr['sale_id']."' $selected>".$cdr['sale_name']." ".$cdr['sale_sirname']."</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Customer</label>
                                <select name="cus_id" class="form-select custom-select-premium">
                                    <?php
                                        $sql = "select * from `customer` where `cus_status` = 1";
                                        $res = $conn->query($sql);
                                        while($cdr = $res->fetch()) {
                                            $selected = ($cdr['cus_id'] == $order['cus_id']) ? 'selected' : '';
                                            echo "<option value='".$cdr['cus_id']."' $selected>".$cdr['cus_name']."</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light" onclick="history.back()">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4">Save Order</button>
                        </div>
                        
                        <input type="hidden" name="id" value="<?php echo $invoice;?>" />
                        <input type="hidden" name="option" value="sso" />
                    </form>
                </div>
            </div>
        </div>
        <?php
    }

    function sso($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id'];
        $fields = "`saleorder` = '".addslashes($_REQUEST['saleorderr'])."', 
                  `seller` = '".addslashes($_REQUEST['seller'])."', 
                  `cus_id` = '".addslashes($_REQUEST['cus_id'])."', 
                  `dating` = '".addslashes($_REQUEST['dating'])."'";

        if ($id == 0) {
            $sql = "insert into `saleorder` set $fields, `status` = 1";
            $conn->query($sql);
            $msg = "Sale order created successfully.";
        } else {
            $sql = "update `saleorder` set $fields where `invoice` = '$id'";
            $conn->query($sql);
            $msg = "Sale order updated successfully.";
        }
        $conn->logs($msg . " [Invoice: $id]");
        ?>
        <script>
            alert("<?php echo $msg;?>");
            window.location.href = "<?php echo $link;?>?option=so";
        </script>
        <?php
    }

    function dso($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id'];
        $stat = $_REQUEST['stat'];
        $msg = ($stat == 1) ? "Sale order reactivated." : "Sale order disabled.";
        
        $sql = "update `saleorder` set `status` = '$stat' where `invoice` = '$id'";
        $conn->query($sql);
        $conn->logs($msg . " [Invoice: $id]");
        ?>
        <script>
            alert("<?php echo $msg;?>");
            window.location.href = "<?php echo $link;?>?option=so";
        </script>
        <?php
    }
}
?>