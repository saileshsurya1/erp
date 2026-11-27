<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');  // Workflow Notification 

require_once('../../new_header.php'); //-  for header 
?>
<title>View Complaint Report: Suryam Group</title>
<?php
error_reporting(0);
?>
<div id="page-wrapper">
  <section class="top-sec" id="pageContent">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 class="alert-success my-1 p-1 text-center">VIEW COMPLAINT REPORT DETAILS
          <!--        <span style="float:right;">-->
          <!--  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>-->
          <!--</span><br>-->
          <span class="float-right list_icon mt-1">
            <a onClick='javascript:history.go(-1)'>
              <i class="fa-solid fa-square-left fa-xl"></i>
            </a>
          </span>
        </h4>
      </div>

    </div>
    <div class="row">

      <?php
      $id = $_GET['id'];
      $sub_proj = $_GET['sub_proj'];

      $sql_fetch = mysqli_query($con, "SELECT a.*,b.pname,c.spname,d.sname as status,e.sname,f.distname,g.blockname,h.gpname,i.villagename ,a.created_on as created_dt,k.cname,l.inventory_name FROM `main_sitereports` a,  `prj_project` b,`prj_subproject` c, `mstr_status` d ,`prj_state` e,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`main_complain_mstr` k,`prj_inventory` l WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`sid`=e.`id` AND a.`did`=f.`id` AND a.`bid`=g.`id` AND a.`gpid`=h.`id` AND a.`vid`=i.`id` AND a.`complaint_status`=d.`id` AND a.`dmgmatloc`=l.`id` AND a.`status`='1'  AND  a.`id`=" . $id . "");
      $fetch_detail = mysqli_fetch_object($sql_fetch);
      $sql_fetch1 = mysqli_query($con, "SELECT a.*,b.pname,c.spname,d.sname as status,e.sname,f.distname,g.blockname,h.gpname,i.villagename ,a.created_on as created_dt,j.habitatname ,k.cname FROM `main_sitereports` a,  `prj_project` b,`prj_subproject` c, `mstr_status` d ,`prj_state` e,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`prj_order_add` j,`main_complain_mstr` k WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`sid`=e.`id` AND a.`did`=f.`id` AND a.`bid`=g.`id` AND a.`gpid`=h.`id` AND a.`vid`=i.`id` AND a.`complaint_status`=d.`id` AND a.`status`='1' AND a.`hid`=j.`id` AND  a.`id`=" . $id . "");
      $fetch_detail1 = mysqli_fetch_object($sql_fetch1);
      ?>
      <div class="col-lg-3 col-md-4 col-sm-12">
        <h6><b>Reported By :</b> <?php echo $fetch_detail->empfname; ?></h6>
      </div>
      <div class="col-lg-3 col-md-4 col-sm-12">
        <h6><b>Reported Date:</b><?php $dt = $fetch_detail->created_dt;
                                  echo date("d.m.Y", strtotime("$dt")); ?></h6>
      </div>
      <div class="col-lg-3 col-md-4 col-sm-12">
        <h6><b>Ticket Number : <?php echo $fetch_detail->ticket_number; ?></b></h6>
      </div>
      <div class="col-lg-3 col-md-4 col-sm-12">
        <h6>Status: <span class='label label-info'><?php echo $fetch_detail->status; ?></h6>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-3 col-md-6 col-sm-12">
        <h6><b>Project Name :</b> <?php echo $fetch_detail->pname; ?></h6>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-12">
        <h5><b>Sub Project Name :</b> <?php echo $fetch_detail->spname; ?></h5>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-12">
        <h5><b>State Name :</b> <?php echo $fetch_detail->sname; ?></h5>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-12">
        <h5><b>District :</b> <?php echo $fetch_detail->distname; ?></h5>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-12">
        <h5><b>Block :</b> <?php echo $fetch_detail->blockname; ?></h5>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-12">
        <h5><b>Grampanchayat Name :</b> <?php echo $fetch_detail->gpname; ?></h5>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-12">
        <h5><b>Village Name :</b> <?php echo $fetch_detail->villagename; ?></h5>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-12">
        <h5><b>Habbitat Name :</b> <?php if (isset($fetch_detail1->habitatname)) {
           echo $fetch_detail1->habitatname; } else { echo $fetch_detail->hid; } ?></h5>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4 col-md-6 col-sm-12">
        <h5><b>Labour Pic</b></h5>
        <?php
        if ($fetch_detail->lbrpic   != NULL) {
        ?>
          <div class="form-group">
            <a href="<?php echo '../images/labourpics/' . $fetch_detail->lbrpic; ?>" data-lightbox="sitework"><img src="<?php echo '../images/labourpics/' . $fetch_detail->lbrpic; ?>" width="225" class="thumbnail" height="150"></a>
          </div>
        <?php } else { ?>
          <img src="../images/image1.jpg" width="225" class="thumbnail" height="150">
        <?php } ?>
      </div>
      <div class="col-lg-4 col-md-6 col-sm-12">
        <h5><b>Fuel Pic</b></h5>
        <?php
        if ($fetch_detail->fuelpic   != NULL) {
        ?>
          <div class="form-group">
            <a href="<?php echo '../images/fuelpics/' . $fetch_detail->fuelpic; ?>" data-lightbox="sitework"><img src="<?php echo '../images/fuelpics/' . $fetch_detail->fuelpic; ?>" width="225" class="thumbnail" height="150"></a>
          </div>
        <?php } else { ?>
          <img src="../images/image1.jpg" width="225" class="thumbnail" height="150">
        <?php } ?>
      </div>

      <div class="col-lg-4 col-md-6 col-sm-12">
        <h5><b>Store Pic</b></h5>
        <?php
        if ($fetch_detail->sitepic != NULL) {
        ?>
          <div class="form-group">
            <a href="<?php echo '../images/sites/' . $fetch_detail->sitepic; ?>" data-lightbox="sitework"><img src="<?php echo '../images/sites/' . $fetch_detail->sitepic; ?>" width="225" class="thumbnail" height="150"></a>
          </div>
        <?php } else { ?>
          <img src="../images/image1.jpg" width="225" class="thumbnail" height="150">
        <?php } ?>
      </div>
      <div class="col-lg-4 col-md-6 col-sm-12">
        <h5><b>Before Pic</b></h5>
        <?php
        if ($fetch_detail->befrpic != NULL) {
        ?>
          <div class="form-group">
            <a href="<?php echo '../images/beforewrk/' . $fetch_detail->befrpic; ?>" data-lightbox="sitework"><img src="<?php echo '../images/beforewrk/' . $fetch_detail->befrpic; ?>" width="225" class="thumbnail" height="150"></a>
          </div>
        <?php } else { ?>
          <img src="../images/image1.jpg" width="225" class="thumbnail" height="150">
        <?php } ?>
      </div>
      <div class="col-lg-4 col-md-6 col-sm-12">
        <h5><b>Work Pic</b></h5>
        <?php
        if ($fetch_detail->wrkpic  != NULL) {
        ?>
          <div class="form-group">
            <a href="<?php echo '../images/works/' . $fetch_detail->wrkpic; ?>" data-lightbox="sitework"><img src="<?php echo '../images/works/' . $fetch_detail->wrkpic; ?>" width="225" class="thumbnail" height="150"></a>
          </div>
        <?php } else { ?>
          <img src="../images/image1.jpg" width="225" class="thumbnail" height="150">
        <?php } ?>
      </div>
      <div class="col-lg-4 col-md-6 col-sm-12">
        <h5><b>After Pic</b></h5>
        <?php
        if ($fetch_detail->aftrpic != NULL) {
        ?>
          <div class="form-group">
            <a href="<?php echo '../images/afterwrk/' . $fetch_detail->aftrpic; ?>" data-lightbox="sitework"><img src="<?php echo '../images/afterwrk/' . $fetch_detail->aftrpic; ?>" width="225" class="thumbnail" height="150"></a>
          </div>
        <?php } else { ?>
          <img src="../images/image1.jpg" width="225" class="thumbnail" height="150">
        <?php } ?>
      </div>

    </div>
    <div class="row">
      <div class="col-lg-12 col-sm-12">
        <table class="table table-bordered">
          <thead class="bg-dark">
            <tr>
              <th>SlNo</th>
              <th>Problems</th>
              <th>Action Taken</th>
            </tr>
          </thead>
          <?php
          $slno = 1;
          $que = mysqli_query($con, "SELECT * FROM `main_problems` WHERE `unique_id`='$fetch_detail->unique_id'");

          while ($res = mysqli_fetch_object($que)) {
          ?>
            <tbody>
              <tr>
                <td><?php echo $slno; ?></td>
                <td><?php echo $res->prblm; ?></td>
                <td><?php echo $res->actiontkn; ?></td>
              </tr>
            </tbody>
          <?php
            $slno++;
          }
          ?>
        </table>
      </div>
      <h5><b style="color: #900c09; margin-left: 20px;">Material Replacement Status</b></h5>

      <div class="col-lg-12">
        <table class="table table-bordered">
          <thead class="bg-dark">
            <tr>
              <th>SlNo</th>
              <th>Organisation Name</th>
              <th>Godown Name</th>
              <th>Material Name</th>
              <th>Material Quantity</th>
            </tr>
          </thead>
          <?php
          $slno = 1;
          $que = mysqli_query($con, "SELECT a.*,b.organisation,c.inventory_name,d.material_name FROM `main_materials_replaced` a,  `prj_organisation` b,`prj_inventory` c, `prj_material` d WHERE a.`organisation`=b.`id` AND a.`godown`=c.`id` AND a.`materials`=d.`id`  AND a.`status`='1' AND a.`unique_id`='$fetch_detail->unique_id'");
          // SELECT * FROM `main_materials_replaced` WHERE `unique_id`='$fetch_detail->unique_id'
          $total = mysqli_num_rows($que);

          if ($total > 0) {
            while ($res = mysqli_fetch_object($que)) {
          ?>
              <tbody>
                <tr>
                  <td><?php echo $slno; ?></td>
                  <td><?php echo $res->organisation; ?></td>
                  <td><?php echo $res->inventory_name; ?></td>
                  <td><?php echo $res->material_name; ?></td>
                  <td><?php echo $res->matslno; ?></td>
                </tr>
              </tbody>
            <?php
              $slno++;
            }
          } else {
            ?>
            <tbody>
              <tr>
                <td colspan="3" align="center"><?php echo "No Materials Replaced"; ?></td>
              </tr>
            </tbody>
          <?php } ?>
        </table>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12">
        <h4><b>Work Details In Brief:-</b></h4>
        <b>
          <span><?php echo $fetch_detail->wrkdtls; ?></span>
        </b>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12">
        <h4><b>Storage Location :-</b></h4>
        <b>
          <span><?php echo $fetch_detail->inventory_name; ?></span>
        </b>
      </div>

      <div class="col-lg-12 col-md-12 col-sm-12">
        <h4><b>Expenses :-</b></h4>

        <table class="table table-bordered table-hover">
          <tr><b>Other Expence Details</b></tr>
          <td><b>Other Expence Details : <?php echo $fetch_detail->otherexpdtls; ?></b></td>
          <td><b>Amount : <?php echo "Rs. " . $fetch_detail->otherexp; ?></b></td>
          <!-- <td>From: <?php echo $fetchexp->distance_from; ?></td>
                  <td>To: <?php echo $fetchexp->distance_to; ?></td> -->
        </table>
        <table class="table table-bordered table-hover">
          <tr><b>Work Details-:: </b></tr>
          <td><b>Journey Started From : <?php echo $fetch_detail->geoloc; ?></b></td>
          <td><b>Starting Time With Date : <?php echo $fetch_detail->geotime; ?></b></td>
          <td><b>Reached Site At : <?php echo $fetch_detail->sitereachtime; ?></b></td>
          <td><b>Last Location : <?php echo $fetch_detail->lstloc; ?></b></td>
          <td><b>Closure/Completion Time : <?php echo $fetch_detail->comptime; ?></b></td>
          <td><b>Distance Covered: <?php echo $fetch_detail->discvr . " Kms"; ?></b></td>
          <td><b>Fuel Amount : <?php echo "Rs. " . $fetch_detail->fuelexp; ?></b></td>
        </table>
        <table class="table table-bordered table-hover">
          <tr><b>Labour</b></tr>
          <td><b>Amount : <?php echo "Rs. " . $fetch_detail->lbrexp; ?></b></td>
        </table>
        <table class="table table-bordered table-hover">
          <tr><b>Other Details</b></tr>
          <td><b>Details : <?php echo $fetch_detail->otherexpdtls; ?></b></td>
          <td><b>Amount : <?php echo "Rs. " . $fetch_detail->otherexp; ?></b></td>
        </table>
      </div>
    </div>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>