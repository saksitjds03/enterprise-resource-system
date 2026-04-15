<?php

class users
{
    function changeuserpass($link)
    {
        if ($_SESSION['utype'] != 2) die("<div class='alert alert-danger m-5 p-4 text-center'><h4>Access Denied</h4><p>Administrators only.</p></div>");
        $conn = new connect();
        $uid = intval($_REQUEST['id']);
        $user = htmlspecialchars($_REQUEST['user']);
        $conn->logs("Access User Password Change [ID: $uid]");
        ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title fw-bold mb-1">Reset Password</h3>
                        <p class="text-secondary small mb-4">Resetting password for user: <span class="text-primary fw-bold"><?php echo $user; ?></span></p>
                        
                        <form action="<?php echo $link; ?>" method="get">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">New Password</label>
                                <input class="form-control" type="password" name="npass" required />
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Confirm New Password</label>
                                <input class="form-control" type="password" name="cpass" required />
                            </div>

                            <?php if (isset($_REQUEST['alt']) && $_REQUEST['alt'] == 2): ?>
                                <div class="alert alert-danger py-2 small mb-4">Passwords do not match</div>
                            <?php endif; ?>

                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-light" onclick="history.back()">Cancel</button>
                                <button type="submit" class="btn btn-warning px-4">Update Password</button>
                            </div>
                            
                            <input type="hidden" name="option" value="changeuserpassword" />
                            <input type="hidden" name="id" value="<?php echo $uid; ?>" />
                            <input type="hidden" name="user" value="<?php echo $user; ?>" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    function changeupass($link)
    {
        $conn = new connect();
        $conn->logs("Access Personal Security Settings");
        ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3 me-3">
                                <i class="fas fa-shield-alt fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">Change My Password</h4>
                                <p class="text-secondary small mb-0">Secure your account with a new password</p>
                            </div>
                        </div>

                        <form action="<?php echo $link; ?>" method="get">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Current Password</label>
                                <input class="form-control bg-light border-0" type="password" name="epass" required />
                            </div>
                            <hr class="my-4 opacity-10">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">New Password</label>
                                <input class="form-control" type="password" name="npass" required />
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Confirm New Password</label>
                                <input class="form-control" type="password" name="cpass" required />
                            </div>

                            <?php if (isset($_REQUEST['alt'])): ?>
                                <div class="alert alert-danger py-2 small mb-4">
                                    <?php echo ($_REQUEST['alt'] == 1) ? "Incorrect current password." : "Passwords do not match."; ?>
                                </div>
                            <?php endif; ?>

                            <div class="d-grid shadow-sm">
                                <button type="submit" class="btn btn-primary py-2 fw-bold">Update Security Credentials</button>
                            </div>
                            <input type="hidden" name="option" value="changeupassword" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    function changeuserpassword($link)
    {
        if ($_SESSION['utype'] != 2) die("<div class='alert alert-danger m-5 p-4 text-center'><h4>Access Denied</h4><p>Administrators only.</p></div>");
        $conn = new connect();
        $id = intval($_REQUEST['id']);
        $user = $_REQUEST['user'];
        if ($_REQUEST['npass'] !== $_REQUEST['cpass']) {
            $conn->logs("Internal Error: Password mismatch in changeuserpassword");
            header("Location: index.php?option=changeuserpass&user=$user&id=$id&alt=2");
        } else {
            $sql = "update `users` set `pass` = '".$conn->salter($_REQUEST['npass'])."' where `id` = '$id'";
            $conn->query($sql);
            $conn->logs("User Password Reset successful [ID: $id]");
            ?>
            <script>
                alert("The password has been successfully reset.");
                window.location.href = "index.php?option=usermanage";
            </script>
            <?php
        }
        exit;
    }

    function changeupassword($link)
    {
        $conn = new connect();
        $uid = $_SESSION['uid'];
        if ($_REQUEST['npass'] !== $_REQUEST['cpass']) {
            header("Location: $link?option=changeupass&alt=2");
        } else {
            $sql = "select * from `users` where `id` = '$uid' and `pass` = '".$conn->salter($_REQUEST['epass'])."'";
            $res = $conn->query($sql);
            if ($conn->counts($res) == 0) {
                header("Location: $link?option=changeupass&alt=1");
            } else {
                $conn->query("update `users` set `pass` = '".$conn->salter($_REQUEST['npass'])."' where `id` = '$uid'");
                $conn->logs("Self-service Password Change successful");
                ?>
                <script>
                    alert("Your security credentials have been updated.");
                    window.location.href = "<?php echo $link; ?>";
                </script>
                <?php
            }
        }
        exit;
    }

    function usermanage($link)
    {
        if ($_SESSION['utype'] != 2) die("<div class='alert alert-danger m-5 p-4 text-center'><h4>Access Denied</h4><p>Administrators only.</p></div>");
        $conn = new connect();
        $conn->logs("Access User Management Console");
        ?>
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-white py-4 border-bottom-0">
                <div class="row align-items-center">
                    <div class="col">
                        <h2 class="h4 fw-bold mb-0">System User Accounts</h2>
                        <p class="text-secondary small mb-0">Manage access levels and security for all system operators</p>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary px-4 shadow-sm" onclick="window.location.href='index.php?option=edituser&id=0'">
                            <i class="fas fa-plus me-2"></i>New Account
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="table-container pt-0">
                <table class="table" id="datatable">
                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Identity / Username</th>
                            <th>Contact Email</th>
                            <th class="text-center">Role / Type</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = "select * from `users` order by `id` DESC";
                            $res = $conn->query($sql);
                            $a = 1;
                            while($cdr = $res->fetch())
                            {
                                $isAdmin = ($cdr['utype'] != 1);
                                ?>
                                <tr>
                                    <td class="text-center text-secondary small"><?php echo $a; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-user-circle"></i>
                                            </div>
                                            <div class="fw-bold"><?php echo $cdr['user']; ?></div>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <i class="far fa-envelope text-secondary me-2"></i><?php echo $cdr['email']; ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?php if ($isAdmin): ?>
                                            <span class="badge bg-danger-soft text-danger border border-danger border-opacity-10 px-3">Administrator</span>
                                        <?php else: ?>
                                            <span class="badge bg-info-soft text-info border border-info border-opacity-10 px-3">Standard User</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="btn-group shadow-sm">
                                            <button class="btn btn-sm btn-white border-end" title="Edit Profile" onclick="window.location.href='index.php?option=edituser&id=<?php echo $cdr['id']; ?>'">
                                                <i class="fas fa-user-edit text-primary"></i>
                                            </button>
                                            <button class="btn btn-sm btn-white border-end" title="Reset Password" onclick="window.location.href='index.php?option=changeuserpass&user=<?php echo urlencode($cdr['user']); ?>&id=<?php echo $cdr['id']; ?>'">
                                                <i class="fas fa-key text-warning"></i>
                                            </button>
                                            <?php if ($cdr['status'] == 1): ?>
                                                <button class="btn btn-sm btn-white" title="Disable User" onclick="window.location.href='index.php?option=endisuser&id=<?php echo $cdr['id']; ?>&stat=0'">
                                                    <i class="fas fa-toggle-on text-success"></i>
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-white" title="Enable User" onclick="window.location.href='index.php?option=endisuser&id=<?php echo $cdr['id']; ?>&stat=1 text-secondary'">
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

    function endisuser($link)
    {
        if ($_SESSION['utype'] != 2) die("<div class='alert alert-danger m-5 p-4 text-center'><h4>Access Denied</h4><p>Administrators only.</p></div>");
        $conn = new connect();
        $id = intval($_REQUEST['id']);
        $stat = intval($_REQUEST['stat']);
        $msg = ($stat == 1) ? "User account successfully enabled." : "User account successfully disabled.";
        
        $sql = "update `users` set `status` = '$stat' where `id` = '$id'";
        $conn->query($sql);
        $conn->logs($msg . " [ID: $id]");
        ?>
        <script>
            alert("<?php echo $msg; ?>");
            window.location.href = "<?php echo $link; ?>";
        </script>
        <?php
        exit;
    }

    function edituser($link)
    {
        if ($_SESSION['utype'] != 2) die("<div class='alert alert-danger m-5 p-4 text-center'><h4>Access Denied</h4><p>Administrators only.</p></div>");
        $conn = new connect();
        $id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
        $conn->logs("Access Account Edit Workspace [ID: $id]");
        
        $user = ['user' => '', 'email' => '', 'utype' => 1];
        $header = ($id == 0) ? "Provision New System Account" : "Refine User Profile Settings";
        
        if ($id > 0) {
            $sql = "select * from `users` where `id` = '$id'";
            if ($row = $conn->query($sql)->fetch()) {
                $user = $row;
            }
        }
        ?>
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h4 fw-bold mb-1"><?php echo $header; ?></h2>
                        <p class="text-secondary small mb-4 border-bottom pb-4">Configure access rights and contact information</p>

                        <form action="<?php echo $link; ?>" method="get">
                            <?php if ($id == 0): ?>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-dark">System Username</label>
                                    <input class="form-control" name="user" required autofocus />
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-dark">Initial Security Key</label>
                                    <input class="form-control" type="password" name="pass" required />
                                </div>
                            <?php else: ?>
                                <div class="bg-light rounded p-3 mb-4 d-flex align-items-center border border-secondary border-opacity-10">
                                    <div class="bg-white rounded-circle p-2 me-3 shadow-sm"><i class="fas fa-id-badge text-primary"></i></div>
                                    <div>
                                        <div class="text-secondary small">Editing Account:</div>
                                        <div class="fw-bold h5 mb-0"><?php echo $user['user']; ?></div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-dark">Contact Email Address</label>
                                <input class="form-control" type="email" name="email" value="<?php echo $user['email']; ?>" required />
                            </div>

                            <div class="mb-5">
                                <label class="form-label small fw-bold text-dark d-block">Account Administrative Role</label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="utype" id="role-user" value="1" <?php echo ($user['utype'] == 1) ? 'checked' : ''; ?>>
                                    <label class="btn btn-outline-secondary py-2" for="role-user">Standard User</label>
                                    
                                    <input type="radio" class="btn-check" name="utype" id="role-admin" value="2" <?php echo ($user['utype'] != 1) ? 'checked' : ''; ?>>
                                    <label class="btn btn-outline-secondary py-2" for="role-admin">System Admin</label>
                                </div>
                                <div class="form-text small mt-2"><i class="fas fa-info-circle me-1"></i> Admins have full access to logs and user management.</div>
                            </div>

                            <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                                <button type="button" class="btn btn-light px-4" onclick="window.location.href='index.php?option=usermanage'">Cancel</button>
                                <button type="submit" class="btn btn-primary px-5 shadow-sm">Save Changes</button>
                            </div>
                            
                            <input type="hidden" name="option" value="saveuser" />
                            <input type="hidden" name="id" value="<?php echo $id; ?>" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    function saveuser($link)
    {
        if ($_SESSION['utype'] != 2) die("<div class='alert alert-danger m-5 p-4 text-center'><h4>Access Denied</h4><p>Administrators only.</p></div>");
        $conn = new connect();
        $id = intval($_REQUEST['id']);
        $email = addslashes($_REQUEST['email']);
        $utype = intval($_REQUEST['utype']);
        
        if ($id == 0) {
            $user = addslashes($_REQUEST['user']);
            $sql = "insert into `users` set `pass` = '".$conn->salter($_REQUEST['pass'])."', `user` = '$user', `email` = '$email', `utype` = '$utype', `status` = 1";
            $conn->query($sql);
            $msg = "New user account created for $user.";
        } else {
            $sql = "update `users` set `email` = '$email', `utype` = '$utype' where `id` = '$id'";
            $conn->query($sql);
            $msg = "User profile updated successfully.";
        }
        
        $conn->logs($msg . " [ID: $id]");
        ?>
        <script>
            alert("<?php echo $msg; ?>");
            window.location.href = "<?php echo $link; ?>";
        </script>
        <?php
        exit;
    }

    function changeuinfo($link)
    {
        $conn = new connect();
        $uid = $_SESSION['uid'];
        $sql = "select * from `users` where `id` = '$uid'";
        $user = $conn->query($sql)->fetch();
        $conn->logs("Access Personal Settings Dashboard");
        ?>
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5 text-center">
                        <div class="mx-auto bg-light rounded-circle shadow-inner mb-4 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                            <i class="fas fa-user-tie fa-3x text-secondary"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Personal Settings</h4>
                        <p class="text-secondary small mb-5">Username: <span class="fw-bold text-dark"><?php echo $user['user']; ?></span></p>

                        <form action="<?php echo $link; ?>" method="get" class="text-start">
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-dark">Primary Email Address</label>
                                <input class="form-control" type="email" name="email" value="<?php echo $user['email']; ?>" required />
                            </div>

                            <div class="d-grid gap-3 pt-3 border-top">
                                <button type="submit" class="btn btn-primary py-2 shadow-sm">Update My Information</button>
                                <button type="button" class="btn btn-outline-secondary" onclick="window.location.href='index.php?option=changeupass'">Change Security Key</button>
                            </div>
                            <input type="hidden" name="option" value="savemyinfo" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    function savemyinfo($link)
    {
        $conn = new connect();
        $email = addslashes($_REQUEST['email']);
        $uid = $_SESSION['uid'];
        
        $sql = "update `users` set `email` = '$email' where `id` = '$uid'";
        $conn->query($sql);
        $conn->logs("Global Profile Update successful");
        ?>
        <script>
            alert("Your profile information has been securely updated.");
            window.location.href = "<?php echo $link; ?>";
        </script>
        <?php
        exit;
    }
}
?>