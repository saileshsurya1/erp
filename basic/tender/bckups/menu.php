<?php require_once('auth.php'); ?>

<!-- Menu Portion --> 
<div class="navbar-default sidebar" role="navigation" style="position: fixed; overflow-y: auto; top: 0; bottom: 0;">
  <div class="sidebar-nav navbar-collapse">
    <ul class="nav" id="side-menu">
      <li>
        <a href="index.php" style="color: #1eb575;"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
      </li>

      <li>
        <a href="#" style="color: #1eb575;"><i class="fa fa-bullhorn fa-fw"></i> Tender<span class="fa arrow"></span></a>
        <ul class="nav nav-second-level">
          <li>
            <a href="#" style="color: #d02525;"><i class="fa fa-search fa-fw"></i> Searching<span class="fa arrow"></span></a>
            <ul class="nav nav-second-level" style="margin-left: 15px;">                            
              <li><a href="mngsearching.php" style="color: #837d11;"> Add Searching</a></li>
            <?php if($_SESSION['ERP_SESS_ID']=='1' || $_SESSION['ERP_SESS_ID']=='2' || $_SESSION['ERP_SESS_ID']=='26' || $_SESSION['ERP_SESS_ID']=='175' || $_SESSION['ERP_SESS_ID']=='216') { ?>
              <li><a href="allsearching.php" style="color: #837d11;">All Searchings</a></li>
            <?php } ?>
            </ul>
          </li>
        <li>
          <a href="#" style="color: #d02525;"><i class="fa fa-gavel fa-fw"></i> Tech Bidding<span class="fa arrow"></span></a>
          <ul class="nav nav-second-level" style="margin-left: 15px;">
            <li><a href="mngtechbid.php" style="color: #837d11;"> Add Tech Bidding</a></li>
            <?php if($_SESSION['ERP_SESS_ID']=='1' AND ($_SESSION['ERP_SESS_USERTYPE']=='1')) { ?>
            <li><a href="alltechbid.php" style="color: #837d11;">All Tech Biddings</a></li>
            <?php } ?>
          </ul>
        </li>

        <li>
          <a href="mngcosting.php" style="color: #d02525;"><i class="fa fa-money fa-fw"></i> Costing</a>
        </li>
        <li>
          <a href="mngtesting.php" style="color: #d02525;"><i class="fa fa-check fa-fw"></i> Testing</a>
        </li>
        <li>
          <a href="mngfinancial.php" style="color: #d02525;"><i class="fa fa-inr fa-fw"></i> Financial</a>
        </li>
        <li>
          <a href="mngjv.php" style="color: #d02525;"><i class="fa fa-file fa-fw"></i> JV-Consortium - Tech Tie Up</a>
        </li>
        <li>
          <a href="mngdocsupgrd.php" style="color: #d02525;"><i class="fa fa-file-text fa-fw"></i> Document Upgradation</a>
        </li>
        <li>
          <a href="mngorderentry.php" style="color: #d02525;"><i class="fa fa-keyboard-o fa-fw"></i> Order Entry</a>
        </li>
        <li>
          <a href="mngapproval.php" style="color: #d02525;"><i class="fa fa-thumbs-up"></i> Approval System</a>
        </li>
      </ul>
      <!-- /.nav-second-level -->
      </li>

      <?php if($_SESSION['ERP_SESS_USERTYPE']=='1') { // This Menu is set for only to ADMIN User ?>				
      <li>
        <a href="#" style="color: #1eb575;"><i class="fa fa-wrench fa-fw"></i> Master Data<span class="fa arrow"></span></a>
        <ul class="nav nav-second-level">
          <?php if($_SESSION['ERP_SESS_USERTYPE']=='1' AND ($_SESSION['ERP_SESS_ID']=='1')) { ?>
          <li>
            <a href="mngemp.php" style="color: #d02525;"><i class="fa fa-users fa-fw"></i> Manage Employee</a>
          </li>
          <?php } ?>
          <li>
            <a href="mngorganisation.php" style="color: #d02525;"><i class="fa fa-home fa-fw"></i> Manage Organisation</a>
          </li>

          <li>
            <a href="mngdepartment.php" style="color: #d02525;"><i class="fa fa-building-o fa-fw"></i> Manage Department</a>
          </li>
          <li>
            <a href="mngproject.php" style="color: #d02525;"><i class="fa fa-tasks fa-fw"></i> Manage Project</a>
          </li>
          <li>
            <a href="#" style="color: #d02525;"><i class="fa fa-map-marker fa-fw"></i> Manage Location<span class="fa arrow"></span></a>
            <ul class="nav nav-second-level" style="margin-left: 15px;">
              <li><a href="mngstate.php" style="color: #837d11;"> Manage State</a></li>
              <li><a href="mngdist.php" style="color: #837d11;"> Manage District</a></li>
              <li><a href="mngblock.php" style="color: #837d11;"> Manage Block</a></li>
              <li><a href="mnggp.php" style="color: #837d11;"> Manage Gram Panchayat</a></li>
              <li><a href="mngvillage.php" style="color: #837d11;"> Manage Village</a></li>
            </ul>
          </li>
          <li>
            <a href="mngstatus.php" style="color: #d02525;"><i class="fa fa-line-chart fa-fw"></i> Manage Project Status</a>
          </li>
            <!-- <li>
                <a href="#" style="color: #1eb575;"><i class="fa fa-folder fa-fw"></i> Manage Library<span class="fa arrow"></span></a>
                <ul class="nav nav-second-level" style="margin-left: 15px;">
                  <li><a href="mngfolder.php" style="color: #837d11;"> Manage Folder</a></li>
                    <li><a href="mngfiles.php" style="color: #837d11;"> Manage Files</a></li>
                </ul>
            </li> -->
          </ul>
          <!-- /.nav-second-level -->
        </li>
      <?php } ?>
    <li>
      <a href="pguide.php" style="color: #1eb575;"><i class="fa fa-table fa-fw"></i> Process Guide</a>
    </li>
  </ul>
  </div>
</div>