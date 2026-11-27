<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   require_once '../../new_header.php';
   $createdby = $_SESSION['ERP_SESS_ID'];
   ?>
<?php
   if(isset($_GET['id'])){
   $id = $_GET['id'];
   $query = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE  id = '$id'");
   while ($ftch = mysqli_fetch_object($query)) {
   $ider = $ftch->id;
   $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$ider'AND x.item_name = z.id AND z.sub_type = w.id"); 
   $ftch_dtl = mysqli_fetch_object($vw);
       }
   }
   ?>
<div id="page-wrapper">
<section class="top-sec">
   <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h4 class="alert-success p-3 fw-bolder text-center">Stock Details
            <span class="float-right list_icon mt-1">
            <a href="stock_report.php" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
            </span>
         </h4>
      </div>
   </div>
   <div class="row">
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <h5 class="fw-bolder border-bottom">Information:</h5>
      <form name="form" method="post" class="forms-sample">
         <div class="form-row mt-1">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="arrear">Serial No:</label>
                  <?php echo $ftch_dtl->auto_serial; ?>
                  <input type="hidden" name="serial" id="serial" value="<?php echo $ftch_dtl->auto_serial; ?>">                        
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="arrear_cal">Item Name:</label>
                  <?php echo $ftch_dtl->name; ?>                          
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="creator">Name Of Asset:</label>
                  <?php echo $ftch_dtl->description; ?>                       
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="creator">QTY:</label>
                  <?php echo $ftch_dtl->qty; ?>                       
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="date"> Sub Type:</label>
                  <?php echo $ftch_dtl->subtypenm; ?>                   
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="date">Date Of Purchase:</label>
                  <?php echo $create = date('d-m-Y', strtotime($ftch_dtl->date_purchase));; ?>                          
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="status" >Inv no:</label>
                  <?php echo $ftch_dtl->inv_no; ?>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="message" >Amount:</label>
                  <?php if($ftch_dtl->amount != ''){ echo $ftch_dtl->amount; } ?>
               </div>
            </div>
            <?PHP
               if($ftch_dtl->att_inv != '')
               {
                 ?>
            <div class="col-lg-4">
               <div class="form-group">
                  <label for="itemname"> Inv. No Attached Data:</label>
                  <!-- <img src="attinv/<?php echo $ftch_dtl->att_inv; ?>" style = "width: 100%; height: 350px;"> -->
                  <a href="attinv/<?php echo $ftch_dtl->att_inv; ?>" target="_blank"><?php echo $ftch_dtl->att_inv; ?></a>
               </div>
            </div>
            <?PHP } ?>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="message" >Supplier:</label>
                  <?php echo $ftch_dtl->supplier; ?>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="message" >Godown:</label>
                  <?php echo $ftch_dtl->godowo; ?>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="message" >Warranty:</label>
                  <?php echo $ftch_dtl->warrenty; ?>
               </div>
            </div>
            <?PHP
               if($ftch_dtl->att_war != '') {
                 ?>
            <div class="col-lg-4">
               <div class="form-group">
                  <label for="itemname">Warranty Attached Data:</label>
                  <!-- <img src="attwar/<?php echo $ftch_dtl->att_war; ?>" style = "width: 100%; height: 350px;"> -->
                  <a href="attwar/<?php echo $ftch_dtl->att_war; ?>" target="_blank"><?php echo $ftch_dtl->att_war; ?></a>
               </div>
            </div>
            <?PHP } ?>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="message" >Asset Serial No:</label>
                  <?php echo $ftch_dtl->serial_no; ?>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="message" >Organisation:</label>
                  <?php 
                     $qry = mysqli_query($con,"SELECT x.organisation,y.organisation as yorgn FROM aset_stock_entry x,prj_organisation y WHERE x.organisation = y.id AND x.id = '$id'");
                     $orgn = mysqli_fetch_object($qry); 
                     echo $orgn->yorgn; ?>
               </div>
            </div>
         </div>
      </form>
   </div>
   <?php
      $sub_type = $ftch_dtl->sub_type;
      
      if($ftch_dtl->sub_type == '6')
      {
          $que = "SELECT * FROM `aset_stock_entry_vechile` WHERE name_id = '$id'";
          $que_co = mysqli_query($con, $que);
          $ftch_vechile = mysqli_fetch_object($que_co);
      ?>
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
   <h5 class="fw-bolder border-bottom">Additional Information:</h5>
   <form name="form" method="post" class="forms-sample">
      <div class="form-row mt-1">
         <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">  -->
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="arrear">RC Name:</label>
               <?php echo $ftch_vechile->rc_name; ?>
            </div>
         </div>
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="arrear_cal">Chasis No.:</label>
               <?php echo $ftch_vechile->chasis; ?>                          
            </div>
         </div>
         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="creator">Engine No.:</label>
               <?php echo $ftch_vechile->engie; ?>                       
            </div>
         </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="creator">RC date.:</label>
            <?php echo date('d-m-Y', strtotime($ftch_vechile->rc_date)); ?>                      
         </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="date">Valid Upto:</label>
            <?php echo date('d-m-Y', strtotime($ftch_vechile->rc_valid)); ?>                 
         </div>
      </div>
      <?php 
         if($ftch_vechile->rc_file != "")
         {
         ?>
      <div class="col-lg-4">
         <div class="form-group">
            <label for="itemname">RC Attached File:</label>
            <!-- <img src="ve_rc/<?php echo $ftch_vechile->rc_file; ?>" style = "width: 100%; height: 200px;"> -->
            <a href="ve_rc/<?php echo $ftch_vechile->rc_file; ?>" target="_blank"><?php echo $ftch_vechile->rc_file; ?></a>
         </div>
      </div>
      <?php
         }
         ?>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="date">INS No:</label>
            <?php echo $ftch_vechile->ins_no; ?>                          
         </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="status" >Valid Upto:</label>
            <?php echo date('d-m-Y', strtotime($ftch_vechile->ins_valid)); ?>
         </div>
      </div>
      <?php 
         if($ftch_vechile->ins_file != "")
         {
         ?>
      <div class="col-lg-4">
         <div class="form-group">
            <label for="itemname">INS Attached File:</label>
            <!--  <img src="ve_ins/<?php echo $ftch_vechile->ins_file; ?>" style = "width: 100%; height: 200px;"> -->
            <a href="ve_ins/<?php echo $ftch_vechile->ins_file; ?>" target="_blank"><?php echo $ftch_vechile->ins_file; ?></a>
         </div>
      </div>
      <?php
         }
         ?>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="message" >Poc No:</label>
            <?php echo $ftch_vechile->poc_no; ?>
         </div>
      </div>
      <div class="col-lg-3">
         <div class="form-group">
            <label for="itemname">Valid Upto:</label>
            <?php echo date('d-m-Y', strtotime($ftch_vechile->poc_valid)); ?>
         </div>
      </div>
      <?php 
         if($ftch_vechile->poc_file != "")
         {
         ?>
      <div class="col-lg-4">
         <div class="form-group">
            <label for="itemname">POC Attached File:</label>
            <!-- <img src="ve_poc/<?php echo $ftch_vechile->poc_file; ?>" style = "width: 100%; height: 200px;"> -->
            <a href="ve_poc/<?php echo $ftch_vechile->poc_file; ?>" target="_blank"><?php echo $ftch_vechile->poc_file; ?></a>
         </div>
      </div>
      <?php } } ?>  
      <?php 
         if($ftch_vechile->maintain == '2') {
           $query2 = "SELECT * FROM `aset_stock_entry_maintain` WHERE name_id = '$id'";
           $query_co = mysqli_query($con, $query2);
           $ftch_maintain = mysqli_fetch_object($query_co);
            }
            ?>   
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <h5 class="fw-bolder border-bottom">Maintainance Required:</h5>
   <form name="form" method="post" class="forms-sample">
      <div class="form-row mt-1">
      <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">  -->
      <div class="col-lg-3">
         <div class="form-group">
            <label for="itemname">Maintainance:</label>
            <?php if($ftch_vechile->maintain == '2'){ echo "Yes";} else { echo "No";} ?>
         </div>
      </div>
      <?php 
         if($ftch_vechile->maintain == '2')
                   {
                     ?>
      <div class="col-lg-3">
         <div class="form-group">
            <label for="itemname">Duration[In Days]:</label>
            <?php echo $ftch_maintain->duration; ?>
         </div>
      </div>
      <div class="col-lg-3">
         <div class="form-group">
            <label for="itemname">Reading[In Km]:</label>
            <?php echo $ftch_maintain->km_interval; ?>
         </div>
      </div>
      <?php }  ?>
      <?php 
         $query = mysqli_query($con, "SELECT x.*,y.* FROM aset_stock_entry x,aset_item_creation y WHERE y.id = x.item_name AND x.id = '$id'")   ;
         $fetching = mysqli_fetch_object($query);
         
         if($fetching->consumable == 'Asset' || $fetching->consumable == '')
         {
          $but = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id'AND x.id = y.feild_name");
          // $ftch_feild = mysqli_fetch_object($qut);
          if(mysqli_num_rows($but) > 0)
          {
            ?>     
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <h5 class="fw-bolder border-bottom">Fields:</h5>
   <form name="form" method="post" class="forms-sample">
      <div class="form-row mt-1">
         <?php
            if(isset($_GET['id'])){
              $id = $_GET['id'];
              $sub_type = $ftch_dtl->sub_type;
              $vet = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id' AND y.feild_id='$sub_type' AND  x.id = y.feild_name"); 
            while($ftch_label = mysqli_fetch_object($vet))  {
            ?>  
         <div class="col-lg-3">
            <div class="form-group">
               <label for="itemname"><?php echo $ftch_label->feild_name; ?>:</label>
               <?php echo $ftch_label->value; ?>
            </div>
         </div>
         <?php } } ?>  
         <?php } } else{
            if(isset($_GET['id'])){
             $id = $_GET['id'];
             $sub_type = $ftch_dtl->sub_type;
             // echo $sub_type;
            
             $query = mysqli_query($con, "SELECT x.*,y.* FROM aset_stock_entry x,aset_item_creation y WHERE y.id = x.item_name AND x.id = '$id'")   ;
             $fetching = mysqli_fetch_object($query);
            
                if($fetching->consumable == 'Asset' || $fetching->consumable == '')
                {
                 $qut = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id'AND x.id = y.feild_name");
                 // $ftch_feild = mysqli_fetch_object($qut);
                 if(mysqli_num_rows($qut) > 0)
                 {
            ?> 
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h5 class="fw-bolder border-bottom">Fields:</h5>
   <form name="form" method="post" class="forms-sample">
   <div class="form-row mt-1">
   <?php
      if(isset($_GET['id'])){
        $id = $_GET['id'];
        $sub_type = $ftch_dtl->sub_type;
        $vet = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id' AND y.feild_id='$sub_type' AND  x.id = y.feild_name"); 
      while($ftch_label = mysqli_fetch_object($vet))  {
      ?>  
   <div class="col-lg-3">
   <div class="form-group">
   <label for="itemname"><?php echo $ftch_label->feild_name; ?>:</label>
   <?php echo $ftch_label->value; ?>
   </div>
   </div>
   <?php } } } } } } ?>  
   </div>
   </form>
   <div class="row">
   <div class="form-group m-1                                                                                                                                                    ">
   <!--  <label>&nbsp;</label> -->
   <input type="button" name="hstryshow"  id="hstryshow"
      value="View Assignment History" class="btn btn-primary mr-2 mb-1" >
   <input type="button" name="matainshow"  id="matainshow"
      value=" Maintenance Request History" class="btn btn-primary mr-2 mb-1" >
   <input type="button" name="upmaintain"  id="upmaintain"
      value="Updated Maintenance History" class="btn btn-primary mr-2 mb-1" >
   <input type="button" name="insurance_history"  id="insurance_history"
      value="insurance history" class="btn btn-primary mr-2 mb-1"  class="btn btn-success mr-2" > 
   <input type="button" name="pol_history"  id="pol_history"
      value="pollution history" class="btn btn-primary mr-2 mb-1"  class="btn btn-success mr-2" >
   </div>
   </div>  
   <div class="row">
   <div id="asset_history"></div>
   </div>
   <div class="row">
   <div id="asset_maintainance"></div>
   </div>
   <!-- table Designa -->
   <!-----------------Collapsible Panel: ------------->
   </div>
</section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script type = "text/javascript" >
   $(document).ready(function() {
       $("#hstryshow").click(function() {
           var asset = $("#serial").val();
           if (asset != '') {
               $.ajax({
                   url: "assaignment_history.php",
                   data: {
                       s_d: asset
                   },
                   type: 'POST',
                   success: function(data) {
   
                       var sd = $.trim(data);
                       $("#asset_history").html(sd);
                       // $("#asset_history").show();
                   }
               });
           }
       });
       $("#matainshow").click(function() {
           var asset = $("#serial").val();
           if (asset != '') {
               $.ajax({
                   url: "aset_maintenance_history.php",
                   data: {
                       s_id: asset
                   },
                   type: 'POST',
                   success: function(data) {
   
                       var sd = $.trim(data);
                       $("#asset_history").html(sd);
                       // $("#asset_history").show();
                   }
               });
           }
       });
   
       $("#insurance_history").click(function() {
           var asset = $("#serial").val();
           if (asset != '') {
               $.ajax({
                   url: "stockvw_insup.php",
                   data: {
                       i_id: asset
                   },
                   type: 'POST',
                   success: function(data) {
   
                       var sd = $.trim(data);
                       $("#asset_history").html(sd);
                       // $("#asset_history").show();
                   }
               });
           }
       });
       $("#pol_history").click(function() {
           var asset = $("#serial").val();
           if (asset != '') {
               $.ajax({
                   url: "stockvw_pocup.php",
                   data: {
                       p_id: asset
                   },
                   type: 'POST',
                   success: function(data) {
   
                       var sd = $.trim(data);
                       $("#asset_history").html(sd);
                       // $("#asset_history").show();
                   }
               });
           }
       });
       $("#upmaintain").click(function() {
           var asset = $("#serial").val();
           if (asset != '') {
               $.ajax({
                   url: "aset_updated_mainten_history.php",
                   data: {
                       a_id: asset
                   },
                   type: 'POST',
                   success: function(data) {
   
                       var sd = $.trim(data);
                       $("#asset_history").html(sd);
                       // $("#asset_history").show();
                   }
               });
           }
       });
   });
</script>