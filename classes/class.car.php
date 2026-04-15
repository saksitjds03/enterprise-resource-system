<?php

class car
{
    function def($link)
    {
        $conn = new connect();
        $conn->logs("Access Car Data");
        ?>
        <div class="card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="card-title m-0">Car Inventory Specifications</h2>
                <button class="btn btn-primary" onclick="window.open('index.php?option=ecar&id=0','_self')">
                    <i class="fas fa-plus me-2"></i>Add Car
                </button>
            </div>
            
            <div class="table-container">
                <table class="table" id="datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Model Name</th>
                            <th>Dimensions (W x L x H)</th>
                            <th class="text-end">Modifications</th>
                            <th class="text-end">Capacity/Net</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = "select * from `car` order by `name` ASC";
                            $res = $conn->query($sql);
                            $a = 1;
                            while($cdr = $res->fetch())
                            {
                                $net = $cdr['width'] * $cdr['lenght'] * $cdr['high'];
                                $total = $net + $cdr['extra'] - $cdr['lefted'];
                                ?>
                                <tr>
                                    <td class="text-center text-secondary"><?php echo $a; ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo $cdr['name']; ?></div>
                                    </td>
                                    <td>
                                        <span class="text-secondary"><?php echo $cdr['width']; ?></span> × 
                                        <span class="text-secondary"><?php echo $cdr['lenght']; ?></span> × 
                                        <span class="text-secondary"><?php echo $cdr['high']; ?></span>
                                    </td>
                                    <td class="text-end">
                                        <div class="small">Fixed: <span class="text-danger">-<?php echo $cdr['lefted']; ?></span></div>
                                        <div class="small">Extra: <span class="text-success">+<?php echo $cdr['extra']; ?></span></div>
                                    </td>
                                    <td class="text-end">
                                        <div class="fw-bold text-primary"><?php echo number_format($total, 2); ?></div>
                                        <div class="small text-secondary">Basal: <?php echo number_format($net, 2); ?></div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-warning me-1" onclick="window.open('index.php?option=ecar&id=<?php echo $cdr['id']; ?>','_self')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if ($cdr['status'] == 1): ?>
                                                <button class="btn btn-sm btn-danger" onclick="window.open('index.php?option=dcar&id=<?php echo $cdr['id']; ?>&stat=0','_self')">
                                                    <i class="fas fa-toggle-on"></i>
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-secondary" onclick="window.open('index.php?option=dcar&id=<?php echo $cdr['id']; ?>&stat=1','_self')">
                                                    <i class="fas fa-toggle-off"></i>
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

    function ecar($link)
    {
        $conn = new connect();
        $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : 0;
        $conn->logs("Access Car Data Edit [".$id."]");
        
        $car = [
            'name' => '', 'width' => 0, 'lenght' => 0, 'high' => 0, 'lefted' => 0, 'extra' => 0
        ];
        
        if ($id > 0) {
            $header = "Edit Car Data";
            $sql = "select * from `car` where `id` = '$id'";
            $res = $conn->query($sql);
            if ($row = $res->fetch()) {
                $car = $row;
            }
        } else {
            $header = "Add New Car Data";
        }
        ?>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <h2 class="card-title mb-4 border-bottom pb-2"><?php echo $header; ?></h2>
                    <form action="index.php" method="post">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-bold">Car Model Name</label>
                                <input name="name" class="form-control" value="<?php echo $car['name'];?>" required />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Width</label>
                                <input type="number" step="0.01" name="width" class="form-control" value="<?php echo $car['width'];?>" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Length</label>
                                <input type="number" step="0.01" name="lenght" class="form-control" value="<?php echo $car['lenght'];?>" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Height</label>
                                <input type="number" step="0.01" name="high" class="form-control" value="<?php echo $car['high'];?>" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Fixed Reduction (Lefted)</label>
                                <input type="number" step="0.01" name="lefted" class="form-control" value="<?php echo $car['lefted'];?>" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Extra Capacity</label>
                                <input type="number" step="0.01" name="extra" class="form-control" value="<?php echo $car['extra'];?>" />
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light" onclick="history.back()">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4">Save Car Data</button>
                        </div>
                        
                        <input type="hidden" name="id" value="<?php echo $id;?>" />
                        <input type="hidden" name="option" value="scar" />
                    </form>
                </div>
            </div>
        </div>
        <?php
    }

    function scar($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id'];
        $fields = "`name` = '".addslashes($_REQUEST['name'])."', 
                  `width` = '".floatval($_REQUEST['width'])."', 
                  `lenght` = '".floatval($_REQUEST['lenght'])."', 
                  `high` = '".floatval($_REQUEST['high'])."', 
                  `lefted` = '".floatval($_REQUEST['lefted'])."', 
                  `extra` = '".floatval($_REQUEST['extra'])."'";

        if ($id == 0) {
            $sql = "insert into `car` set $fields";
            $conn->query($sql);
            $msg = "Car entry successfully created.";
        } else {
            $sql = "update `car` set $fields where `id` = '$id'";
            $conn->query($sql);
            $msg = "Car entry successfully updated.";
        }
        $conn->logs($msg . " [ID: $id]");
        ?>
        <script>
            alert("<?php echo $msg;?>");
            window.location.href = "<?php echo $link;?>?option=car";
        </script>
        <?php
    }

    function dcar($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id'];
        $stat = $_REQUEST['stat'];
        $msg = ($stat == 1) ? "Car entry enabled." : "Car entry disabled.";
        
        $sql = "update `car` set `status` = '$stat' where `id` = '$id'";
        $conn->query($sql);
        $conn->logs($msg . " [ID: $id]");
        ?>
        <script>
            alert("<?php echo $msg;?>");
            window.location.href = "<?php echo $link;?>?option=car";
        </script>
        <?php
    }
}
?>