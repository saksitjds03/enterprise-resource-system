<?php

class stock
{
    function st($link)
    {
        $conn = new connect();
        $res = $conn->logs("Access Stock Data");
        ?>
        <div class="card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="card-title m-0">Inventory Items</h2>
                <button class="btn btn-primary" onclick="window.open('index.php?option=est&id=0','_self')">
                    <i class="fas fa-plus me-2"></i>Add New Item
                </button>
            </div>
            
            <div class="table-container">
                <table class="table" id="datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Item Details</th>
                            <th>Specifications</th>
                            <th>Brand</th>
                            <th>Category</th>
                            <th>Packing</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = "select * from `stock` order by `item_id`";
                            $res = $conn->query($sql);
                            $a = 1;
                            while($cdr = $res->fetch())
                            {
                                ?>
                                <tr>
                                    <td class="text-center text-secondary"><?php echo $a; ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo $cdr['item_id']; ?></div>
                                        <div class="small text-secondary"><?php echo $cdr['item_id_old']; ?></div>
                                    </td>
                                    <td>
                                        <div><?php echo $cdr['name']; ?></div>
                                        <div class="small text-secondary"><?php echo $cdr['mtd']; ?> / <?php echo $cdr['group2']; ?></div>
                                    </td>
                                    <td><?php echo $cdr['brand']; ?></td>
                                    <td><span class="badge bg-light text-dark border"><?php echo $cdr['product']; ?></span></td>
                                    <td><?php echo $cdr['packing']; ?></td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-warning me-1" onclick="window.open('index.php?option=est&id=<?php echo $cdr['id']; ?>','_self')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if ($cdr['status'] == 1): ?>
                                                <button class="btn btn-sm btn-danger" onclick="window.open('index.php?option=dst&id=<?php echo $cdr['id']; ?>&stat=0','_self')">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-success" onclick="window.open('index.php?option=dst&id=<?php echo $cdr['id']; ?>&stat=1','_self')">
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

    function est($link)
    {
        $conn = new connect();
        $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : 0;
        $res = $conn->logs("Access Stock Data Edit [".$id."]");
        
        $item = [
            'item_id' => '', 'name' => '', 'mtd' => '', 'brand' => '',
            'product' => '', 'item_id_old' => '', 'packing' => '', 'group2' => ''
        ];
        
        if ($id > 0) {
            $header = "Edit Item";
            $sql = "select * from `stock` where `id` = '".$id."'";
            $res = $conn->query($sql);
            if ($row = $res->fetch()) {
                $item = $row;
            }
        } else {
            $header = "Add New Item";
        }
        ?>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <h2 class="card-title mb-4 border-bottom pb-2"><?php echo $header; ?></h2>
                    <form action="index.php" method="post">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Item ID</label>
                                <input name="item_id" class="form-control" value="<?php echo $item['item_id'];?>" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Old Item ID (Ref)</label>
                                <input name="item_id_old" class="form-control" value="<?php echo $item['item_id_old'];?>" />
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Item Name</label>
                                <input name="name" class="form-control" value="<?php echo $item['name'];?>" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Brand</label>
                                <input name="brand" class="form-control" value="<?php echo $item['brand'];?>" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Product Type</label>
                                <input name="product" class="form-control" value="<?php echo $item['product'];?>" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Packing</label>
                                <input name="packing" class="form-control" value="<?php echo $item['packing'];?>" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">MTD</label>
                                <input name="mtd" class="form-control" value="<?php echo $item['mtd'];?>" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Group 2</label>
                                <input name="group2" class="form-control" value="<?php echo $item['group2'];?>" />
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light" onclick="window.open('index.php?option=st','_self')">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                        </div>
                        
                        <input type="hidden" name="id" value="<?php echo $id;?>" />
                        <input type="hidden" name="option" value="sst" />
                    </form>
                </div>
            </div>
        </div>
        <?php
    }

    function sst($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id'];
        $fields = "`item_id` =  '".addslashes($_REQUEST['item_id'])."', 
                  `name` = '".addslashes($_REQUEST['name'])."', 
                  `mtd` = '".addslashes($_REQUEST['mtd'])."', 
                  `brand` = '".addslashes($_REQUEST['brand'])."', 
                  `product` = '".addslashes($_REQUEST['product'])."', 
                  `item_id_old` = '".addslashes($_REQUEST['item_id_old'])."', 
                  `packing` = '".addslashes($_REQUEST['packing'])."', 
                  `group2` = '".addslashes($_REQUEST['group2'])."'";

        if ($id == 0) {
            $sql = "insert into `stock` set $fields";
            $conn->query($sql);
            $msg = "Item successfully added to inventory.";
        } else {
            $sql = "update `stock` set $fields where `id` = '$id'";
            $conn->query($sql);
            $msg = "Item details updated successfully.";
        }
        $conn->logs($msg . " [ID: $id]");
        ?>
        <script>
            alert("<?php echo $msg;?>");
            window.location.href = "<?php echo $link;?>";
        </script>
        <?php
    }

    function dst($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id'];
        $stat = $_REQUEST['stat'];
        $msg = ($stat == 1) ? "Item enabled successfully." : "Item disabled successfully.";
        
        $sql = "update `stock` set `status` = '$stat' where `id` = '$id'";
        $conn->query($sql);
        $conn->logs($msg . " [ID: $id]");
        ?>
        <script>
            alert("<?php echo $msg;?>");
            window.location.href = "<?php echo $link;?>";
        </script>
        <?php
    }
}
?>