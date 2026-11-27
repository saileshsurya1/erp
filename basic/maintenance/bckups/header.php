<?php require_once('auth.php'); ?>

<!-- Header Portion -->

				<div class="navbar-header">
                    <a class="navbar-brand" href="index.php" style="color: #e49f20;">Maintenance Module [Suryam]</a>
                </div>

                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                
				
                <ul class="nav navbar-right navbar-top-links">
					 
                    <li class="dropdown navbar-inverse" style="background: transparent;">
                        <span style="color: #f8f8f8;"><?php echo "Dt: ".date("d/m/Y (l)");  ?></span>&nbsp;
				        <span id="time" style="color: #d4f017;">Time</span> <!-- span for running time -->
                    </li>
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="fa fa-user fa-fw"></i> Welcome <?php echo $_SESSION['ERP_SESS_USER'];?> <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu dropdown-user">
						
						<!-- Both access can be done in Task Module -->
                          <!--  <li><a href="profile.php"><i class="fa fa-user fa-fw"></i> Profile</a></li>
							<li><a href="mngpass.php"><i class="fa fa-key fa-fw"></i> Change Password</a></li>
							-->
                            <li class="divider"></li>
                            <li><a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                            </li>
                        </ul>
                    </li>
                </ul>
				 <!-- /.navbar-top-links -->
