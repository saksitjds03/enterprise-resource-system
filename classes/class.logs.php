<?php

class logs
{
    function show_login($link)
    {
        $conn = new connect();
        $conn->logs("Access Login Page");
        ?>
        <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                                <i class="fas fa-lock fa-2x"></i>
                            </div>
                            <h3 class="fw-bold">Welcome Back</h3>
                            <p class="text-secondary small">Please enter your credentials to continue</p>
                        </div>

                        <form action="<?php echo $link;?>" method="get">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-secondary"><i class="fas fa-user"></i></span>
                                    <input class="form-control border-start-0" name="user" required autofocus />
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label small fw-bold">Password</label>
                                    <a href="index.php?option=forgetpass" class="small text-decoration-none">Forgot?</a>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-secondary"><i class="fas fa-key"></i></span>
                                    <input class="form-control border-start-0" type="password" name="pass" required />
                                </div>
                            </div>

                            <?php if (isset($_REQUEST['alt']) && $_REQUEST['alt'] == 1): ?>
                                <div class="alert alert-danger py-2 small mb-4">
                                    <i class="fas fa-exclamation-circle me-2"></i>Invalid username or password
                                </div>
                            <?php endif; ?>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">Sign In</button>
                                <a href="index.php?option=regis" class="btn btn-link btn-sm text-secondary">Create an account</a>
                            </div>
                            <input type="hidden" name="option" value="logins" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    function logins($link)
    {
        $user = $_REQUEST['user'];
        $pass = $_REQUEST['pass'];
        $conn = new connect();
        $sql = "select * from `users` where `status` > '0' and `user` = '$user' and `pass` = '".$conn->salter($pass)."'";
        $res = $conn->query($sql);
        if ($row = $res->fetch()) {
            $_SESSION['uid'] = $row['id'];
            $_SESSION['user'] = $row['user'];
            $_SESSION['utype'] = $row['utype'];
            $conn->logs("Login successful");
            header('Location: '.$link);
        } else {
            $conn->logs("Login failed: $user");
            header('Location: '.$link.'?option=show_login&alt=1');
        }
        exit;
    }

    function logout($link)
    {
        $conn = new connect();
        $conn->logs("Logout");
        session_destroy();
        header('Location: '.$link);
        exit;
    }

    function forgetpassword($link)
    {
        $conn = new connect();
        $email = addslashes($_REQUEST['email']);
        $sql = "select * from `users` where `status` > '0' and `email` = '$email'";
        $res = $conn->query($sql);
        if ($row = $res->fetch()) {
            $uid = $row['id'];
            $newpass = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 8);
            $conn->query("update `users` set `pass` = '".$conn->salter($newpass)."' where `id` = '$uid'");
            
            $msg = "Your new password: $newpass";
            $headers = "MIME-Version: 1.0\r\nContent-type:text/plain;charset=UTF-8\r\nFrom: KCL System <no-reply@kcl-system.com>";
            mail($email, "KCL System - New Password", $msg, $headers);
            
            $conn->logs("Password reset sent to: $email");
            ?>
            <script>
                alert("A new password has been sent to your email.");
                window.location.href = "<?php echo $link;?>";
            </script>
            <?php
        } else {
            $conn->logs("Password reset failed: Email not found ($email)");
            header('Location: '.$link.'?option=forgetpass&alt=1');
        }
        exit;
    }

    function regis($link)
    {
        $conn = new connect();
        $conn->logs("Access User Register");
        ?>
        <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold">Create Account</h3>
                            <p class="text-secondary small">Join the KCL Management System</p>
                        </div>

                        <form action="<?php echo $link;?>" method="get">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Username</label>
                                <input class="form-control" name="user" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Email Address</label>
                                <input class="form-control" type="email" name="email" required />
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Password</label>
                                <input class="form-control" type="password" name="pass" required />
                            </div>

                            <?php if (isset($_REQUEST['alt']) && $_REQUEST['alt'] == 1): ?>
                                <div class="alert alert-danger py-2 small mb-4">
                                    Username or Email is already in use
                                </div>
                            <?php endif; ?>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">Register</button>
                                <a href="index.php?option=login" class="btn btn-link btn-sm text-secondary">Already have an account? Sign In</a>
                            </div>
                            <input type="hidden" name="option" value="register" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    function register($link)
    {
        $conn = new connect();
        $user = addslashes($_REQUEST['user']);
        $email = addslashes($_REQUEST['email']);
        $pass = $_REQUEST['pass'];
        
        $sql = "select count(*) as count from `users` where `user` = '$user' or `email` = '$email'";
        $res = $conn->query($sql);
        $row = $res->fetch();
        
        if ($row['count'] > 0) {
            $conn->logs("Registration failed: Duplicate user/email ($user / $email)");
            header('Location: '.$link.'?option=regis&alt=1');
        } else {
            $sql = "insert into `users` set `user` = '$user', `email` = '$email', `pass` = '".$conn->salter($pass)."', `status` = 1, `utype` = 1";
            $uid = $conn->querys_lastid($sql);
            $conn->logs("Account created: $user [ID: $uid]");
            ?>
            <script>
                alert("Account successfully created. Please log in.");
                window.location.href = "<?php echo $link;?>";
            </script>
            <?php
        }
        exit;
    }

    function forgetpass($link)
    {
        $conn = new connect();
        $conn->logs("Access Forget Password");
        ?>
        <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold">Reset Password</h3>
                            <p class="text-secondary small">Enter your email to receive a new password</p>
                        </div>

                        <form action="<?php echo $link;?>" method="get">
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Email Address</label>
                                <input class="form-control" type="email" name="email" required placeholder="name@example.com" />
                            </div>

                            <?php if (isset($_REQUEST['alt']) && $_REQUEST['alt'] == 1): ?>
                                <div class="alert alert-danger py-2 small mb-4">
                                    Email address not found in our system
                                </div>
                            <?php endif; ?>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Send New Password</button>
                                <a href="index.php?option=login" class="btn btn-link btn-sm text-secondary">Back to Login</a>
                            </div>
                            <input type="hidden" name="option" value="forgetpassword" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    function logreport($link)
    {
        if ($_SESSION['utype'] != 2) die("<div class='alert alert-danger m-5 p-4 text-center'><h4>Access Denied</h4><p>Administrators only.</p></div>");
        $conn = new connect();
        $conn->logs("Access Log Report");
        ?>
        <div class="card">
            <h2 class="card-title mb-4">System Activity Logs</h2>
            <div class="table-container">
                <table class="table" id="datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>User</th>
                            <th>Action / Description</th>
                            <th class="text-center">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = "select * from `log` order by `id` DESC";
                            $res = $conn->query($sql);
                            $a = 1;
                            while($cdr = $res->fetch())
                            {
                                ?>
                                <tr>
                                    <td class="text-center text-secondary small"><?php echo $a; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle p-2 me-2">
                                                <i class="fas fa-user-tag text-secondary small"></i>
                                            </div>
                                            <span class="fw-bold"><?php echo $cdr['user']; ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-dark small border-start ps-3 py-1"><?php echo $cdr['action']; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <div class="small fw-bold"><?php echo date('d M Y', $cdr['dating']); ?></div>
                                        <div class="text-secondary x-small"><?php echo date('H:i:s', $cdr['dating']); ?></div>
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
}
?>