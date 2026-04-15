<?php
session_start();
require_once('classes/class.connect.php');
require_once('classes/class.menu.php');
require_once('classes/class.logs.php');
require_once('classes/class.users.php');
require_once('classes/class.customer.php');
require_once('classes/class.stock.php');
require_once('classes/class.car.php');
require_once('classes/class.so.php');
require_once('classes/class.sale.php');
require_once('classes/class.sizing.php');
require_once('classes/class.dl.php');
require_once('classes/class.sypnosis.php');

$conn = new connect();
$menu = new menu();
$logs = new logs();
$users = new users();
$cust = new cus();
$stock = new stock();
$car = new car();
$so = new so();
$sale = new sale();
$sizing = new sizing();
$dl = new dls();
$sypnosis = new sypnosis();

$link = "index.php";
$option = isset($_REQUEST['option']) ? $_REQUEST['option'] : 'index';

// Initialize Session if not set
if (!isset($_SESSION['uid'])) {
    $_SESSION['uid'] = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KCL Logistics System</title>
    <!-- Modern UI Dependencies -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Premium Custom Styles -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<div id="main-wrapper" class="app-container">
    <?php if ($_SESSION['uid'] > 0): ?>
        <?php $menu->show_sidebar(); ?>
    <?php endif; ?>

    <main id="content-area" class="main-content <?php echo ($_SESSION['uid'] == 0) ? 'm-0 p-0' : ''; ?>">
        <div class="container-fluid">
            <?php
            // Action processing and Routing
            
            // SECURITY: Global route protection interceptor
            $auth_routes = ['login', 'show_login', 'logins', 'regis', 'register', 'forgetpass', 'forgetpassword'];
            if ($_SESSION['uid'] == 0 && !in_array($option, $auth_routes)) {
                $option = 'show_login';
            }

            switch ($option) {
                // Auth Routes
                case 'login':
                case 'show_login': $logs->show_login($link); break;
                case 'logins': $logs->logins($link); break;
                case 'regis': $logs->regis($link); break;
                case 'register': $logs->register($link); break;
                case 'forgetpass': $logs->forgetpass($link); break;
                case 'forgetpassword': $logs->forgetpassword($link); break;
                case 'logout': $logs->logout($link); break;

                // Dashboard / Home
                case 'index':
                    if ($_SESSION['uid'] == 0) {
                        $logs->show_login($link);
                    } else {
                        // Show Dashboard Summary
                        $connect = new connect();
                        $db = $connect->conn();
                        $c_cus = $db->query("SELECT COUNT(*) FROM customer")->fetchColumn();
                        $c_stk = $db->query("SELECT COUNT(*) FROM stock")->fetchColumn();
                        $c_sale = $db->query("SELECT COUNT(*) FROM sale")->fetchColumn();
                        $c_user = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();

                        echo '<div class="card border-0 shadow-sm p-4 p-md-5 text-center animate-fade-in">';
                        echo '<div class="mb-4"><i class="fas fa-cube text-primary" style="font-size: 3rem;"></i></div>';
                        echo '<h1 class="display-5 fw-bold text-dark mb-3" style="letter-spacing:-1px;">Welcome to KCL Logistics</h1>';
                        echo '<p class="lead text-secondary mb-5">Your modern management system overview at a glance.</p>';
                        
                        echo '<div class="row g-4 justify-content-center">';
                        
                        echo '<div class="col-sm-6 col-lg-3"><div class="card text-white h-100 d-flex flex-column align-items-center justify-content-center" style="background: linear-gradient(135deg, #4f46e5, #3730a3); border:none; border-radius:16px;">';
                        echo '<i class="fas fa-users fa-3x mb-3 opacity-75"></i>';
                        echo '<h2 class="fw-bold mb-0">'.$c_cus.'</h2><p class="mb-0 text-white-50 text-uppercase small fw-bold tracking-wide">Customers</p>';
                        echo '</div></div>';
                        
                        echo '<div class="col-sm-6 col-lg-3"><div class="card text-white h-100 d-flex flex-column align-items-center justify-content-center" style="background: linear-gradient(135deg, #10b981, #059669); border:none; border-radius:16px;">';
                        echo '<i class="fas fa-boxes-stacked fa-3x mb-3 opacity-75"></i>';
                        echo '<h2 class="fw-bold mb-0">'.$c_stk.'</h2><p class="mb-0 text-white-50 text-uppercase small fw-bold tracking-wide">Stock Items</p>';
                        echo '</div></div>';
                        
                        echo '<div class="col-sm-6 col-lg-3"><div class="card text-white h-100 d-flex flex-column align-items-center justify-content-center" style="background: linear-gradient(135deg, #f59e0b, #d97706); border:none; border-radius:16px;">';
                        echo '<i class="fas fa-briefcase fa-3x mb-3 opacity-75"></i>';
                        echo '<h2 class="fw-bold mb-0">'.$c_sale.'</h2><p class="mb-0 text-white-50 text-uppercase small fw-bold tracking-wide">Sales Reps</p>';
                        echo '</div></div>';
                        
                        echo '<div class="col-sm-6 col-lg-3"><div class="card text-white h-100 d-flex flex-column align-items-center justify-content-center" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); border:none; border-radius:16px;">';
                        echo '<i class="fas fa-user-shield fa-3x mb-3 opacity-75"></i>';
                        echo '<h2 class="fw-bold mb-0">'.$c_user.'</h2><p class="mb-0 text-white-50 text-uppercase small fw-bold tracking-wide">System Users</p>';
                        echo '</div></div>';
                        
                        echo '</div></div>';
                    }
                    break;

                // Customer Module
                case 'cus':
                case 'cusmanage': $cust->datas($link); break;
                case 'ecus':
                case 'editcus': $cust->ecus($link); break;
                case 'scus':
                case 'savecus': $cust->scus($link); break;
                case 'dcus':
                case 'endisocu': $cust->dcus($link); break;

                // Stock Module
                case 'st':
                case 'stockmanage': $stock->st($link); break;
                case 'est':
                case 'editstock': $stock->est($link); break;
                case 'sst':
                case 'savestock': $stock->sst($link); break;
                case 'dst':
                case 'endisstock': $stock->dst($link); break;

                // Car Module
                case 'car':
                case 'carmanage': $car->def($link); break;
                case 'ecar':
                case 'editcar': $car->ecar($link); break;
                case 'scar':
                case 'savecar': $car->scar($link); break;
                case 'dcar':
                case 'endiscar': $car->dcar($link); break;

                // Sale Module
                case 'sale':
                case 'salemanage': $sale->sale($link); break;
                case 'esale':
                case 'editsale': $sale->esale($link); break;
                case 'ssale':
                case 'savesale': $sale->ssale($link); break;
                case 'dsale':
                case 'endissale': $sale->dsale($link); break;

                // Sale Order Module
                case 'so':
                case 'somanage': $so->so($link); break;
                case 'eso':
                case 'editso': $so->eso($link); break;
                case 'sso':
                case 'saveso': $so->sso($link); break;
                case 'dso':
                case 'endisso': $so->dso($link); break;

                // Sizing Module
                case 'siz':
                case 'sizingmanage': $sizing->def($link); break;
                case 'esiz':
                case 'editsizing': $sizing->esiz($link); break;
                case 'ssiz':
                case 'savesizing': $sizing->ssiz($link); break;
                case 'dsiz':
                case 'endissizing': $sizing->dsiz($link); break;

                // Delivery Module
                case 'dls':
                case 'dlmanage': $dl->def($link); break;
                case 'edl':
                case 'editdl': $dl->edl($link); break;
                case 'sdl':
                case 'savedl': $dl->sdl($link); break;
                case 'ddl':
                case 'endisdl': $dl->ddl($link); break;
                case 'printdl': $dl->printdl($link); break;
                
                // Sypnosis Module
                case 'sypcat':
                case 'sypnosis_cat': $sypnosis->sypnosis_cat($link); break;
                case 'editsypcat': $sypnosis->editsypcat($link); break;
                case 'savesypcat': $sypnosis->savesypcat($link); break;
                case 'delsypcat': $sypnosis->delsypcat($link); break;
                case 'editsypcate': $sypnosis->editsypcate($link); break;
                case 'savesypcate': $sypnosis->savesypcate($link); break;
                case 'delsypcate': $sypnosis->delsypcate($link); break;
                case 'sypdata':
                case 'sypnosis_data': $sypnosis->sypnosis_data($link); break;
                case 'editsypdata': $sypnosis->editsypdata($link); break;
                case 'savesypdata': $sypnosis->savesypdata($link); break;
                case 'delsypdata': $sypnosis->delsypdata($link); break;

                // Admins & Logs
                case 'usermanage': $users->usermanage($link); break;
                case 'edituser': $users->edituser($link); break;
                case 'saveuser': $users->saveuser($link); break;
                case 'endisuser': $users->endisuser($link); break;
                case 'changeuserpass': $users->changeuserpass($link); break;
                case 'changeuserpassword': $users->changeuserpassword($link); break;
                case 'changeupass': $users->changeupass($link); break;
                case 'changeupassword': $users->changeupassword($link); break;
                case 'changeuinfo': $users->changeuinfo($link); break;
                case 'savemyinfo': $users->savemyinfo($link); break;
                case 'logreport': $logs->logreport($link); break;

                default:
                    if ($_SESSION['uid'] > 0) {
                        echo "<div class='alert alert-warning card p-4'><strong>No Module found:</strong> The requested action \"$option\" is not recognized.</div>";
                    } else {
                        $logs->show_login($link);
                    }
                    break;
            }
            ?>
        </div>
    </main>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // Sidebar Toggle
        $('#sidebar-toggle').on('click', function() {
            $('#sidebar').toggleClass('collapsed');
            localStorage.setItem('sidebarCollapsed', $('#sidebar').hasClass('collapsed'));
        });

        // Restore sidebar state
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            $('#sidebar').addClass('collapsed');
        }

        if ($('#datatable').length) {
            $('#datatable').DataTable({
                "pageLength": 25,
                "responsive": true,
                "language": {
                    "search": "",
                    "searchPlaceholder": "Filter records..."
                }
            });
            $('.dataTables_filter input').addClass('form-control shadow-sm border-0 bg-light px-3 py-2 ms-0').css('width', '300px');
            $('.dataTables_length select').addClass('form-select shadow-sm border-0 bg-light mx-2');
        }
    });
</script>

</body>
</html>