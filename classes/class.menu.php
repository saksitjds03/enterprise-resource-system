<?php

class menu {
    public function show_sidebar() {
        $option = isset($_REQUEST['option']) ? $_REQUEST['option'] : 'data';
        ?>
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="d-flex align-items-center overflow-hidden">
                    <i class="fas fa-cube text-primary me-2 flex-shrink-0"></i>
                    <span class="fw-bold text-nowrap">KCL System</span>
                </div>
                <button id="sidebar-toggle" title="Toggle Sidebar">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <nav class="sidebar-nav">
                <div class="px-3 mb-2 small text-uppercase text-secondary fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Main Menu</div>
                
                <a href="index.php?option=data" class="nav-item-custom <?php echo $option == 'data' ? 'active' : ''; ?>">
                    <i class="fas fa-th-large"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="index.php?option=cus" class="nav-item-custom <?php echo $option == 'cus' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Customers</span>
                </a>

                <a href="index.php?option=car" class="nav-item-custom <?php echo $option == 'car' ? 'active' : ''; ?>">
                    <i class="fas fa-car"></i>
                    <span>Car Data</span>
                </a>

                <a href="index.php?option=siz" class="nav-item-custom <?php echo $option == 'siz' ? 'active' : ''; ?>">
                    <i class="fas fa-ruler-combined"></i>
                    <span>Sizing</span>
                </a>

                <div class="px-3 mt-4 mb-2 small text-uppercase text-secondary fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Inventory & Sales</div>

                <a href="index.php?option=st" class="nav-item-custom <?php echo $option == 'st' ? 'active' : ''; ?>">
                    <i class="fas fa-boxes-stacked"></i>
                    <span>Stock</span>
                </a>

                <a href="index.php?option=sale" class="nav-item-custom <?php echo $option == 'sale' ? 'active' : ''; ?>">
                    <i class="fas fa-hand-holding-dollar"></i>
                    <span>Sales</span>
                </a>

                <a href="index.php?option=so" class="nav-item-custom <?php echo $option == 'so' ? 'active' : ''; ?>">
                    <i class="fas fa-file-invoice"></i>
                    <span>Sale Orders</span>
                </a>

                <a href="index.php?option=dls" class="nav-item-custom <?php echo $option == 'dls' ? 'active' : ''; ?>">
                    <i class="fas fa-truck-fast"></i>
                    <span>Delivery</span>
                </a>

                <div class="px-3 mt-4 mb-2 small text-uppercase text-secondary fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Master Data</div>

                <a href="index.php?option=sypcat" class="nav-item-custom <?php echo (strpos($option, 'sypcat') !== false) ? 'active' : ''; ?>">
                    <i class="fas fa-layer-group"></i>
                    <span>Sypnosis Category</span>
                </a>

                <a href="index.php?option=sypdata" class="nav-item-custom <?php echo (strpos($option, 'sypdata') !== false) ? 'active' : ''; ?>">
                    <i class="fas fa-database"></i>
                    <span>Sypnosis Data</span>
                </a>

                <a href="index.php?option=usermanage" class="nav-item-custom <?php echo $option == 'usermanage' ? 'active' : ''; ?>">
                    <i class="fas fa-user-gear"></i>
                    <span>User Accounts</span>
                </a>

                <a href="index.php?option=logreport" class="nav-item-custom <?php echo $option == 'logreport' ? 'active' : ''; ?>">
                    <i class="fas fa-clipboard-list"></i>
                    <span>System Logs</span>
                </a>

                <a href="index.php?option=changeuinfo" class="nav-item-custom <?php echo $option == 'changeuinfo' ? 'active' : ''; ?>">
                    <i class="fas fa-user-pen"></i>
                    <span>My Profile</span>
                </a>
                
                <a href="index.php?option=logout" class="nav-item-custom text-danger mt-2">
                    <i class="fas fa-right-from-bracket"></i>
                    <span>Sign Out</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="index.php?option=changeuinfo" class="user-profile-sm">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['user'], 0, 1)); ?>
                    </div>
                    <div class="user-info-text">
                        <span class="user-name"><?php echo $_SESSION['user']; ?></span>
                        <span class="user-role"><?php echo $_SESSION['utype'] == 2 ? 'Administrator' : 'Staff'; ?></span>
                    </div>
                </a>
            </div>
        </aside>
        <?php
    }
}
?>