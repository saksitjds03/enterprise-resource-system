<?php

class sizing
{
    function def($link)
    {
        $conn = new connect();
        $conn->logs("Access Sizing Data");
        ?>
        <div class="card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="card-title m-0">Standard Sizing Specifications</h2>
                <button class="btn btn-primary" onclick="window.open('index.php?option=esiz&id=0','_self')">
                    <i class="fas fa-plus me-2"></i>Add Size
                </button>
            </div>
            
            <div class="table-container">
                <table class="table" id="datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Reference / Brand</th>
                            <th>Dimensions (W x L x H)</th>
                            <th class="text-end">Net Capacity</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = "select * from `sizing` order by `name` ASC";
                            $res = $conn->query($sql);
                            $a = 1;
                            while($cdr = $res->fetch())
                            {
                                $net = $cdr['width'] * $cdr['length'] * $cdr['high'];
                                ?>
                                <tr>
                                    <td class="text-center text-secondary"><?php echo $a; ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo $cdr['name']; ?></div>
                                        <div class="small text-secondary"><?php echo $cdr['brand']; ?></div>
                                    </td>
                                    <td>
                                        <span class="text-secondary"><?php echo $cdr['width']; ?></span> × 
                                        <span class="text-secondary"><?php echo $cdr['length']; ?></span> × 
                                        <span class="text-secondary"><?php echo $cdr['high']; ?></span>
                                    </td>
                                    <td class="text-end">
                                        <div class="fw-bold text-primary"><?php echo number_format($net, 2); ?></div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-warning me-1" onclick="window.open('index.php?option=esiz&id=<?php echo $cdr['id']; ?>','_self')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if ($cdr['status'] == 1): ?>
                                                <button class="btn btn-sm btn-danger px-2" onclick="window.open('index.php?option=dsiz&id=<?php echo $cdr['id']; ?>&stat=0','_self')">
                                                    <i class="fas fa-toggle-on"></i>
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-secondary px-2" onclick="window.open('index.php?option=dsiz&id=<?php echo $cdr['id']; ?>&stat=1','_self')">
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

    function esiz($link)
    {
        $conn = new connect();
        $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : 0;
        $conn->logs("Access Sizing Data Edit [".$id."]");
        
        $size = [
            'name' => '', 'brand' => '', 'width' => 0, 'length' => 0, 'high' => 0
        ];
        
        if ($id > 0) {
            $header = "Edit Sizing Specification";
            $sql = "select * from `sizing` where `id` = '$id'";
            $res = $conn->query($sql);
            if ($row = $res->fetch()) {
                $size = $row;
            }
        } else {
            $header = "New Sizing Specification";
        }
        ?>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <h2 class="card-title mb-4 border-bottom pb-2"><?php echo $header; ?></h2>
                    <form action="index.php" method="post">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-bold">Name / Description</label>
                                <input name="name" class="form-control" value="<?php echo $size['name'];?>" required />
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Brand</label>
                                <input name="brand" class="form-control" value="<?php echo $size['brand'];?>" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Width</label>
                                <input type="number" step="0.01" name="width" class="form-control" value="<?php echo $size['width'];?>" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Length</label>
                                <input type="number" step="0.01" name="lenght" class="form-control" value="<?php echo $size['length'];?>" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Height</label>
                                <input type="number" step="0.01" name="high" class="form-control" value="<?php echo $size['high'];?>" />
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light" onclick="history.back()">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4">Save Specification</button>
                        </div>
                        
                        <input type="hidden" name="id" value="<?php echo $id;?>" />
                        <input type="hidden" name="option" value="ssiz" />
                    </form>
                </div>
            </div>
        </div>
        <?php
    }

    function ssiz($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id'];
        $fields = "`name` = '".addslashes($_REQUEST['name'])."', 
                  `brand` = '".addslashes($_REQUEST['brand'])."', 
                  `width` = '".floatval($_REQUEST['width'])."', 
                  `length` = '".floatval($_REQUEST['lenght'])."', 
                  `high` = '".floatval($_REQUEST['high'])."'";

        if ($id == 0) {
            $sql = "insert into `sizing` set $fields, `status` = 1";
            $conn->query($sql);
            $msg = "Sizing specification created.";
        } else {
            $sql = "update `sizing` set $fields where `id` = '$id'";
            $conn->query($sql);
            $msg = "Sizing specification updated.";
        }
        $conn->logs($msg . " [ID: $id]");
        ?>
        <script>
            alert("<?php echo $msg;?>");
            window.location.href = "<?php echo $link;?>?option=siz";
        </script>
        <?php
    }

    function dsiz($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id'];
        $stat = $_REQUEST['stat'];
        $msg = ($stat == 1) ? "Sizing specification enabled." : "Sizing specification disabled.";
        
        $sql = "update `sizing` set `status` = '$stat' where `id` = '$id'";
        $conn->query($sql);
        $conn->logs($msg . " [ID: $id]");
        ?>
        <script>
            alert("<?php echo $msg;?>");
            window.location.href = "<?php echo $link;?>?option=siz";
        </script>
        <?php
    }
}
?>