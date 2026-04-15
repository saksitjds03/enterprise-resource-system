<?php

class dls
{
    function def($link)
    {
        $conn = new connect();
        $conn->logs("Access Delivery Bill Data");
        ?>
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body py-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-white bg-opacity-25 rounded p-3">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="card-subtitle mb-1">Orders in Process</h6>
                                <h3 class="card-title mb-0">
                                    <?php
                                        $sql = "select count(`invoice`) as `num` from `saleorder` where `status` = '1'";
                                        $res = $conn->query($sql);
                                        echo ($cdr = $res->fetch()) ? $cdr['num'] : '0';
                                    ?>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8 d-flex align-items-center justify-content-end">
                <button class="btn btn-primary btn-lg px-4 shadow-sm" onclick="window.open('index.php?option=edl&id=0','_self')">
                    <i class="fas fa-plus-circle me-2"></i>Create Delivery Bill
                </button>
            </div>
        </div>

        <div class="card">
            <h2 class="card-title mb-4">Delivery Bill History</h2>
            <div class="table-container">
                <table class="table" id="datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Date & Time</th>
                            <th>Document / Assigned Vehicle</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = "select `d`.`id` as `id`, `d`.`dating` as `dating`, `c`.`name` as `car`, `d`.`doc` as `doc`, `d`.`status` as `status` from `deliver` as `d`, `car` as `c` where `d`.`car_id` = `c`.`id` order by `d`.`dating` DESC";
                            $res = $conn->query($sql);
                            $a = 1;
                            while($cdr = $res->fetch())
                            {
                                ?>
                                <tr>
                                    <td class="text-center text-secondary"><?php echo $a; ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo date("d M Y", $cdr['dating']); ?></div>
                                        <div class="small text-secondary"><?php echo date("H:i:s", $cdr['dating']); ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary">ID: <?php echo $cdr['doc']; ?></div>
                                        <div class="small text-secondary"><i class="fas fa-truck me-1"></i> <?php echo $cdr['car']; ?></div>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($cdr['status'] == 1): ?>
                                            <span class="badge bg-success-soft text-success border border-success border-opacity-25 px-3">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-soft text-danger border border-danger border-opacity-25 px-3">Disabled</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <?php if ($cdr['status'] == 1): ?>
                                                <button class="btn btn-sm btn-outline-danger" onclick="window.open('index.php?option=ddl&id=<?php echo $cdr['id']; ?>&stat=0','_self')">
                                                    <i class="fas fa-power-off"></i>
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-outline-success" onclick="window.open('index.php?option=ddl&id=<?php echo $cdr['id']; ?>&stat=1','_self')">
                                                    <i class="fas fa-play"></i>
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

    function edl($link)
    {
        $conn = new connect();
        $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : 0;
        $conn->logs("Access Deliver Data Edit [".$id."]");
        ?>
        <div class="mb-4 d-flex align-items-center gap-3">
            <h2 class="m-0">New Delivery Assignment</h2>
            <div class="input-group" style="max-width: 300px;">
                <span class="input-group-text bg-white border-end-0 text-secondary"><i class="fas fa-hashtag"></i></span>
                <input id="doc_name" class="form-control border-start-0 ps-0" placeholder="Document ID / Ref #" />
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card h-100">
                    <h5 class="card-title border-bottom pb-3 mb-3 d-flex justify-content-between">
                        Available Items for Delivery
                        <span class="badge bg-primary rounded-pill small" id="selected-count">0 Selected</span>
                    </h5>
                    <div class="table-responsive shadow-sm rounded border">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="40" class="text-center">Select</th>
                                    <th>Ref / Detail</th>
                                    <th>Item</th>
                                    <th class="text-end">Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $sql = "select `a1`.`ssid` as `ssid`, `a1`.`invoice` as `invoice`, `a1`.`item_id` as `item_id`, `a1`.`qty` as `qty`, `a1`.`unit` as `unit`, `a1`.`sname` as `sname`, `a1`.`mtd` as `mtd`, `sizing`.`width` as `w`, `sizing`.`length` as `l`, `sizing`.`high` as `h` from (select `sod`.`id` as `ssid`, `sod`.`invoice` as `invoice`, `sod`.`item_id` as `item_id`, `sod`.`qty` as `qty`, `sod`.`unit` as `unit`, `stock`.`name` as `sname`, `stock`.`mtd` as `mtd` from `sod`, `stock` where  `stock`.`id` = `sod`.`item_id` and `sod`.`status` = '1') as `a1` left join `sizing` on `a1`.`mtd` = `sizing`.`name` ";
                                $res = $conn->query($sql);
                                $a = 0;
                                while($cdr = $res->fetch())
                                {
                                    $a++;
                                    $vol = $cdr['l'] * $cdr['w'] * $cdr['h'] * $cdr['qty'];
                                    ?>
                                    <tr class="cursor-pointer">
                                        <td class="text-center align-middle">
                                            <div class="form-check d-flex justify-content-center">
                                                <input class="form-check-input" type="checkbox" name="ch-<?php echo $a; ?>" id="ch-<?php echo $a; ?>" value="<?php echo $cdr['ssid']; ?>" onclick="oppa(<?php echo $a; ?>)">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold"><?php echo $cdr['invoice']; ?></div>
                                            <div class="small text-secondary"><?php echo $cdr['mtd']; ?></div>
                                        </td>
                                        <td class="align-middle"><?php echo $cdr['sname']; ?></td>
                                        <td class="text-end align-middle">
                                            <div class="fw-bold text-dark"><?php echo $cdr['qty']." ".$cdr['unit']; ?></div>
                                            <div id="qq-<?php echo $a; ?>" class="d-none"><?php echo $vol; ?></div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card h-100 bg-light border-0">
                    <h5 class="card-title border-bottom border-secondary border-opacity-10 pb-3 mb-3">Vehicle Capacity Advisor</h5>
                    <div id="car-list">
                        <?php
                            $sql = "select * from `car` where `status` = '1'";
                            $res = $conn->query($sql);
                            $carIdx = 0;
                            while($cdr = $res->fetch())
                            {
                                $net = $cdr['width'] * $cdr['lenght'] * $cdr['high'];
                                $capacity = $net + $cdr['extra'] - $cdr['lefted'];
                                ?>
                                <div class="bg-white rounded-3 p-3 mb-3 shadow-sm border overflow-hidden position-relative">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div class="fw-bold text-dark"><i class="fas fa-truck me-2 text-primary"></i><?php echo $cdr['name']; ?></div>
                                        <div class="small" id="cond-<?php echo $carIdx; ?>">-</div>
                                        <span class="d-none" id="carid-<?php echo $carIdx; ?>"><?php echo $cdr['id']; ?></span>
                                    </div>
                                    <div class="progress mb-2" style="height: 12px; background-color: #f0f0f5;">
                                        <div id="prog-<?php echo $carIdx; ?>" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%"></div>
                                    </div>
                                    <div class="d-flex justify-content-between small">
                                        <div class="text-secondary">Used: <span id="lt-<?php echo $carIdx; ?>" class="fw-bold text-dark">0</span></div>
                                        <div class="text-secondary">Capacity: <span id="tt-<?php echo $carIdx; ?>" class="fw-bold text-dark"><?php echo $capacity; ?></span></div>
                                        <div class="text-primary fw-bold"><span id="util-<?php echo $carIdx; ?>">0</span>%</div>
                                    </div>
                                    <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center">
                                        <span id="comm-<?php echo $carIdx; ?>" class="badge bg-secondary p-1">Available</span>
                                        <button class="btn btn-sm btn-primary py-0 px-3 d-none" id="btn-set-<?php echo $carIdx; ?>" onclick="settral(<?php echo $cdr['id']; ?>)">Select</button>
                                    </div>
                                </div>
                                <?php
                                $carIdx++;
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 card p-3 opacity-75">
            <div class="d-flex justify-content-between align-items-center">
                <input type="hidden" id="id" value="<?php echo $id;?>" />
                <input type="hidden" id="limit" value="<?php echo $a;?>" />
                <input type="hidden" id="util" value="0" />
                <div class="text-secondary small"><i class="fas fa-info-circle me-1"></i> Selection will update vehicle utilization in real-time.</div>
                <button class="btn btn-light shadow-sm px-4" onclick="window.location.href='index.php?option=dls'">Back to List</button>
            </div>
        </div>

        <div class="d-none" id="car_limit"><?php echo $carIdx;?></div>

        <script>
            function oppa(au) {
                let currentUtil = parseFloat(document.getElementById('util').value);
                let itemVol = parseFloat(document.getElementById('qq-' + au).innerHTML);
                
                if (document.getElementById('ch-' + au).checked) {
                    currentUtil += itemVol;
                } else {
                    currentUtil -= itemVol;
                }
                
                document.getElementById('util').value = currentUtil.toFixed(4);
                
                // Update Badge
                let selectedCount = 0;
                document.querySelectorAll('input[type="checkbox"]:checked').forEach(() => selectedCount++);
                document.getElementById('selected-count').innerHTML = selectedCount + ' Selected';

                const carLimit = parseInt(document.getElementById('car_limit').innerHTML);
                for (let a = 0; a < carLimit; a++) {
                    const capacity = parseFloat(document.getElementById('tt-' + a).innerHTML);
                    const utilPercent = (currentUtil / capacity) * 100;
                    
                    document.getElementById('lt-' + a).innerHTML = currentUtil.toFixed(4);
                    document.getElementById('util-' + a).innerHTML = utilPercent.toFixed(1);
                    document.getElementById('prog-' + a).style.width = Math.min(utilPercent, 100) + '%';
                    
                    let phase = "Available";
                    let badgeClass = "bg-secondary";
                    let progClass = "bg-primary";
                    let canSelect = false;

                    if (utilPercent > 100) {
                        phase = "Over Capacity";
                        badgeClass = "bg-danger";
                        progClass = "bg-danger";
                    } else if (utilPercent > 90) {
                        phase = "Optimized";
                        badgeClass = "bg-success";
                        canSelect = true;
                    } else if (utilPercent > 70) {
                        phase = "Good Load";
                        badgeClass = "bg-info";
                        canSelect = true;
                    } else if (utilPercent > 1) {
                        phase = "Under Load";
                        badgeClass = "bg-warning text-dark";
                        canSelect = true;
                    }

                    const comm = document.getElementById('comm-' + a);
                    comm.innerHTML = phase;
                    comm.className = "badge p-1 " + badgeClass;
                    document.getElementById('prog-' + a).className = "progress-bar progress-bar-striped progress-bar-animated " + progClass;
                    
                    const setBtn = document.getElementById('btn-set-' + a);
                    if (canSelect && selectedCount > 0) {
                        setBtn.classList.remove('d-none');
                    } else {
                        setBtn.classList.add('d-none');
                    }
                }
            }

            function settral(carId) {
                const docName = document.getElementById('doc_name').value;
                if (!docName) {
                    alert("Please enter a Document ID reference.");
                    document.getElementById('doc_name').focus();
                    return;
                }
                
                const limit = parseInt(document.getElementById('limit').value);
                let selectedItems = "";
                for (let i = 1; i <= limit; i++) {
                    const ch = document.getElementById('ch-' + i);
                    if (ch && ch.checked) {
                        selectedItems += ":" + ch.value;
                    }
                }
                
                window.location.href = `index.php?option=sdl&id=<?php echo $id; ?>&doc_name=${encodeURIComponent(docName)}&carid=${carId}&oppa=${selectedItems}`;
            }
        </script>
        <?php
    }

    function sdl($link)
    {
        $conn = new connect();
        $id = $_REQUEST['id'];
        $oppa = explode(":", $_REQUEST['oppa']);
        $doc = addslashes($_REQUEST['doc_name']);
        $carId = intval($_REQUEST['carid']);
        
        if ($id == 0) {
            $dating = time();
            $sql = "insert into `deliver` set `doc` = '$doc', `car_id` = '$carId', `dating` = '$dating', `status` = 1";
            $did = $conn->querys_lastid($sql);
            $msg = "Delivery Bill #$doc successfully created.";
        } else {
            $sql = "update `deliver` set `doc` = '$doc', `car_id` = '$carId' where `id` = '$id'";
            $conn->query($sql);
            $did = $id;
            $msg = "Delivery Bill #$doc successfully updated.";
            $conn->query("update `ddd` set `status` = '0' where `did` = '$did'");
        }

        foreach ($oppa as $itemId) {
            if (empty($itemId)) continue;
            $conn->query("insert into `ddd` set `did` = '$did', `sod` = '".intval($itemId)."', `status` = 1");
            $conn->query("update `sod` set `status` = '2' where `id` = '".intval($itemId)."'");
        }
        
        $conn->logs($msg . " [Bill ID: $did]");
        ?>
        <script>
            alert("<?php echo $msg; ?>");
            window.location.href = "<?php echo $link; ?>?option=dls";
        </script>
        <?php
    }

    function ddl($link)
    {
        $conn = new connect();
        $id = intval($_REQUEST['id']);
        $stat = intval($_REQUEST['stat']);
        $msg = ($stat == 1) ? "Delivery Bill reactivated." : "Delivery Bill disabled.";
        
        $sql = "update `deliver` set `status` = '$stat' where `id` = '$id'";
        $conn->query($sql);
        $conn->logs($msg . " [ID: $id]");
        ?>
        <script>
            alert("<?php echo $msg; ?>");
            window.location.href = "<?php echo $link; ?>?option=dls";
        </script>
        <?php
    }
}
?>