<?php require_once('auth.php'); ?>

<!-- Menu Portion --> 
<div class="navbar-default sidebar" role="navigation" style="position: fixed; overflow-y: auto; top: 0; bottom: 0;">
  <div class="sidebar-nav navbar-collapse">
    <ul class="nav" id="side-menu">
      <li>
        <a href="maintenance/panel/index.php" style="color: #1eb575;"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
      </li>

      <li>
        <a href="#" style="color: #1eb575;"><i class="fa fa-money fa-fw"></i> Finance<span class="fa arrow"></span></a>
        <ul class="nav nav-second-level">
          <li>
            <a href="findashboard.php" style="color: #d02525;"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
          </li>
          <li>
            <a href="mngloan.php" style="color: #d02525;"><i class="fa fa-credit-card fa-fw"></i> Loan Details</a>
          </li>
          <li>
            <a href="mngbankdtls.php" style="color: #d02525;"><i class="fa fa-bank fa-fw"></i> Bank Details</a>
          </li>
          <li>
            <a href="mngimprest.php" style="color: #d02525;"><i class="fa fa-info-circle fa-fw"></i> Imprest Status</a>
          </li>
          <li>
            <a href="mngrentrpt.php" style="color: #d02525;"><i class="fa fa-home fa-fw"></i> Rent Details</a>
          </li>
          <li>
            <a href="mngtds.php" style="color: #d02525;"><i class="fa fa-list fa-fw"></i> TDS</a>
          </li>
          <li>
            <a href="mnggstcmplnc.php" style="color: #d02525;"><i class="fa fa-calculator fa-fw"></i> GST Compliance</a>
          </li>
          <li>
            <a href="mngpbgwork.php" style="color: #d02525;"><i class="fa fa-chain fa-fw"></i> PBG Work Contract</a>
          </li>
          <li>
            <a href="mngexpnsrpt.php" style="color: #d02525;"><i class="fa fa-dollar fa-fw"></i> Monthly Expenses</a>
          </li>
          <li>
            <a href="mngfnf.php" style="color: #d02525;"><i class="fa fa-thumbs-up fa-fw"></i> Full & Final Settlement</a>
          </li>
        </ul>
        <!-- /.nav-second-level -->
      </li>

      <?php if($_SESSION['ERP_SESS_USERTYPE']=='1') { // This Menu is set for only to ADMIN User ?>							
      <li>
        <a href="#" style="color: #1eb575;"><i class="fa fa-wrench fa-fw"></i> Master Data<span class="fa arrow"></span></a>
        <ul class="nav nav-second-level">
          <?php if($_SESSION['ERP_SESS_USERTYPE']=='1' AND ($_SESSION['ERP_SESS_ID']=='1')) { // This Menu is set for only to Super ADMIN User ?>
          	<li>
          		<a href="mngbank.php" style="color: #d02525;"><i class="fa fa-bank fa-fw"></i> Manage Bank</a>
          	</li>
            <li>
              <a href="mngemp.php" style="color: #d02525;"><i class="fa fa-users fa-fw"></i> Manage Employee</a>
            </li>
            <?php } ?>
            <li>
              <a href="mngcostcenter.php" style="color: #d02525;"><i class="fa fa-users fa-fw"></i> Manage Cost Center</a>
            </li>
            <li>
              <a href="mngorganisation.php" style="color: #d02525;"><i class="fa fa-home fa-fw"></i> Manage Organisation</a>
            </li>
            <li>
              <a href="mngvendor.php" style="color: #d02525;"><i class="fa fa-industry fa-fw"></i> Manage Vendor</a>
            </li>
            <li>
              <a href="mngexpense.php" style="color: #d02525;"><i class="fa fa-rupee fa-fw"></i> Manage Expenses</a>
            </li>
            <li>
              <a href="mngproject.php" style="color: #d02525;"><i class="fa fa-tasks fa-fw"></i> Manage Project</a>
            </li>
          <li>
            <a href="mngsubproject.php" style="color: #d02525;"><i class="fa fa-files-o fa-fw"></i> Manage Sub-Project</a>
          </li>
          <li>
            <a href="mngloc.php" style="color: #d02525;"><i class="fa fa-map-marker fa-fw"></i> Manage Location</a>
            <!-- <ul class="nav nav-second-level" style="margin-left: 15px;">
                <li><a href="mngstate.php" style="color: #837d11;"> Manage State</a></li>
                <li><a href="mngdist.php" style="color: #837d11;"> Manage District</a></li>
                <li><a href="mngblock.php" style="color: #837d11;"> Manage Block</a></li>
                <li><a href="mnggp.php" style="color: #837d11;"> Manage Gram Panchayat</a></li>
                <li><a href="mngvillage.php" style="color: #837d11;"> Manage Village</a></li>
            </ul> -->
          </li>
          <li>
            <a href="mngstatus.php" style="color: #d02525;"><i class="fa fa-line-chart fa-fw"></i> Manage Project Status</a>
          </li>
          <li>
            <a href="mngmaterial.php" style="color: #d02525;"><i class="fa fa-cogs fa-fw"></i> Manage Materials</a>
          </li>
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