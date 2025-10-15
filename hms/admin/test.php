<body class="login">
    <div class="row">
        <div class="main-login col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
            <div class="logo margin-top-30">
                <a href="../index.php">
                    <h2>MediClinic | Doctor Registration</h2>
                </a>
            </div>

            <?php
            // Only show alerts if they exist AND should be shown (after form submission)
            if (isset($_SESSION['status']) && isset($_SESSION['show_alert'])) {
                echo "<div class='alert alert-success' id='success-alert'>" . $_SESSION['status'] . "</div>";
                unset($_SESSION['status']);
                unset($_SESSION['show_alert']);
            }

            if (isset($_SESSION['errmsg']) && isset($_SESSION['show_alert'])) {
                echo "<div class='alert alert-danger' id='error-alert'>" . $_SESSION['errmsg'] . "</div>";
                unset($_SESSION['errmsg']);
                unset($_SESSION['show_alert']);
            }
            ?>

            <div class="box-register">
            <form name="adddoc" method="post" onsubmit="return validateForm();">
                                            <div class="form-group">
                                                <label for="Doctorspecialization">Doctor Specialization</label>
                                                <select name="Doctorspecialization" class="form-control" required>
                                                    <option value="">Select Specialization</option>
                                                    <?php $ret = mysqli_query($con, "select * from doctorspecilization");
                                                    while ($row = mysqli_fetch_array($ret)) {
                                                    ?>
                                                        <option value="<?php echo htmlentities($row['specilization']); ?>">
                                                            <?php echo htmlentities($row['specilization']); ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="docname">Doctor Name</label>
                                                <input type="text" name="docname" class="form-control" required>
                                            </div>

                                            <div class="form-group">
														<label>Doctor Weekly Appointment Schedule</label>
														<textarea name="docSchedule" class="form-control" rows="5" placeholder="Optional you can set it form your dashboard profile"><?php echo htmlentities($data['docSchedule']); ?>
														</textarea>
													</div>

                                            <div class="form-group">
                                                <label for="docfees">Doctor Consultancy Fees</label>
                                                <input type="text" name="docfees" class="form-control" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="doccontact">Doctor Contact no</label>
                                                <input type="text" name="doccontact" class="form-control" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="docemail">Doctor Email</label>
                                                <input type="email" name="docemail" class="form-control" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="npass">Password</label>
                                                <input type="password" name="npass" class="form-control" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="cfpass">Confirm Password</label>
                                                <input type="password" name="cfpass" class="form-control" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="about">About</label>
                                                <textarea name="about" class="form-control"></textarea>
                                            </div>

                                            <button type="submit" name="submit" class="btn btn-o btn-primary" style="margin-bottom: 50px;">
                                                Register
                                            </button>
                                        </form>
                <div class="copyright">
                    &copy; <span class="current-year"></span><span class="text-bold text-uppercase"> MediClinic</span>. <span>All rights reserved</span>
                </div>
            </div>
        </div>
    </div>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/modernizr/modernizr.js"></script>
    <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="vendor/switchery/switchery.min.js"></script>
    <script src="vendor/jquery-validation/jquery.validate.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/login.js"></script>
    <script>
        jQuery(document).ready(function() {
            Main.init();
            Login.init();
            
            // Auto hide alerts after 3 seconds
            // if ($("#success-alert").length > 0) {
            //     $("#success-alert").fadeTo(6000, 500).slideUp(500, function(){
            //         $(this).remove();
            //     });
            // }
            
            // if ($("#error-alert").length > 0) {
            //     $("#error-alert").fadeTo(6000, 500).slideUp(500, function(){
            //         $(this).remove();
            //     });
            // }
        });
    </script>
</body>