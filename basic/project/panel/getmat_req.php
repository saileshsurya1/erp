<?php include("../../config.php"); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: getmat_req.php <self page name>
# About Page: This page is used to fetch material details from material_request.php as per the Project, Subproject, BMS and Godown.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-11-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-12

# Linked Page(s): getmat_req.php
# Database Tables: 

-->

<script>
  $('#choose_all_mat').click(function() {
    //alert("HELLO");
   $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
  });
</script>

<script type="text/javascript">

  $("#reqsbmt").click(function(){
    var checked = $(".mxchk:checked").length > 0;
    if (!checked){
        alert("Please check at least one checkbox");
        return false;
        
    }
   
});
</script>
<?php
  $id = $_POST['p_id'];
  $spid = $_POST['sp_id'];
  $bms_id = $_POST['bms_id'];
  $vndr_id = $_POST['vndr_id'];
  $gdwn_id = $_POST['gdwn_id'];
  if(isset($_POST['p_id'])) { ?>

<legend><h5><b>Material Details:</b></h5></legend>
<div class="col-lg-12"><br><br>
	<table class="table table-bordered table-hover">
        <thead>
          	<tr>
               <th>Sl. No</th>
               <th>
                <input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat" style="float: left;">
                Materials
              </th>
               <th>UOM</th>
               <th>Avl Qty in Godown</th>
               <th>Assigned Qty</th>
               <th>Total Requested Qty</th>
               <th>Total Recieved Qty</th>
               <th>Total Consumed Qty</th>
               <th>Required</th>
            </tr>
        </thead>

        <?php   
          	$sql_fetchs = mysqli_query($con,"SELECT x.`material_name`,x.`id`, x.`uom`,y.`qty` as matqty FROM `prj_material` x, `prj_material_info` y, `prj_order` z WHERE y.`project_id` = z.`id` AND z.`project_name` = $id AND y.`sub_id` = $spid AND y.`sub_work_new` = '$bms_id' AND y.`material_name` = x.`id` ORDER BY x.`material_name` ASC ");
          	$i = 1;

          	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
        ?>
   
            <tbody>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td>
                    <input type="checkbox" class="form-check-input mxchk" id="choose_mat<?php echo $i; ?>" name="choose_mat[]" value="<?php echo $fetchs->id; ?>">&nbsp;
                    <?php echo $fetchs->material_name; ?>
                  	<input type="hidden" name="mat_id<?php echo $fetchs->id; ?>" id="mat_id" class="form-control" value="<?php echo $fetchs->id; ?>">
                  </td>
                  <td><?php echo $fetchs->uom; ?></td>
                  <td>
                  	<?php
                  		$dspq = mysqli_query($con,"SELECT SUM(y.`mrn_qty_recv`) as smdq FROM `prj_mrn` x,  `prj_mrn_material_received` y WHERE x.`godwn_id` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = '$fetchs->id' ");
                      $ftsq = mysqli_fetch_object($dspq);

                      $dspq1 = mysqli_query($con,"SELECT SUM(y.`quantity`) as smdq1 FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetchs->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = '$gdwn_id'");
                      $ftsq1 = mysqli_fetch_object($dspq1);

                      $dspq2 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuqt FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`godown` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetchs->id'");
                      $ftsq2 = mysqli_fetch_object($dspq2);

                      //if(isset($ftsq->smdq) && isset($ftsq1->smdq1)){ 
                        $ttlrcv = ($ftsq->smdq+$ftsq1->smdq1)-$ftsq2->isuqt;
                        //echo $ttlrcv;
                      //}else{
                        //$ttlrcv = '0';
                      //}
                  	?>
                  	<input type="text" name="avl_qty<?php echo $fetchs->id; ?>" id="avl_qty" class="form-control" value="<?php echo $ttlrcv; ?>" readonly>
                  </td>
                  <td>
                    <?php
                      $dspq1 = mysqli_query($con,"SELECT SUM(y.`qty`) as sqt FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = $vndr_id AND x.`unique_id` = y.`unique_id` AND y.`bms` = $bms_id");

                      $ftsq1 = mysqli_fetch_object($dspq1);

                      if(isset($ftsq1->sqt)){ 
                        $ttlrcv12 = $ftsq1->sqt;
                        $mtq = $fetchs->matqty;
                        $rst = $ttlrcv12*$mtq;
                        //echo $rst;
                      }else{
                        $rst = '0';
                        //echo $rst;
                      }
                    ?>
                    <input type="text" name="assgn_qty<?php echo $fetchs->id; ?>" id="assgn_qty<?php echo $i; ?>" class="form-control" value="<?php if(isset($rst)){ echo $rst;} ?>" readonly>
                  </td>
                  <td>
                    <?php
                      $qtn = mysqli_query($con,"SELECT SUM(y.`reqd_qty`) as rqty FROM `prj_material_rqst` x, `prj_mtrl_all_rqst` y WHERE x.`prj_id` = $id AND x.`sp_id` = $spid AND x.`vndr_id` = $vndr_id AND x.`bms` = $bms_id AND y.`mat_id` = '$fetchs->id' AND x.`unique_id` = y.`unique_id` ");
                      $ftcn = mysqli_fetch_object($qtn);
                      $rqst_qty = $ftcn->rqty ;
                    ?>
                    <input type="text" name="apv_qty<?php echo $fetchs->id; ?>" id="apv_qty" class="form-control" readonly value="<?php echo $rqst_qty; ?>">
                  </td>
                  <td>
                    <?php
                      $qtn1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as alqty FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`prj_id` = $id AND x.`sp_id` = $spid AND x.`vndr_nm` = $vndr_id AND y.`matid` = '$fetchs->id' AND x.`unique_id` = y.`unique_id` ");
                      $ftcn1 = mysqli_fetch_object($qtn1);
                      $rqst_qty = $ftcn1->alqty ;
                    ?>
                    <input type="text" name="rcv_qty<?php echo $fetchs->id; ?>" id="rcv_qty" class="form-control" value="<?php echo $rqst_qty; ?>" readonly>
                  </td>
                  <td>
                    <?php
                      $qtn2 = mysqli_query($con,"SELECT (SUM(y.`used_quantity`) + SUM(y.`quantity_dmg`) + SUM(y.`theft_qty`)) as tlt FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`project_name` = $id AND x.`sub_prj_id` = $spid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $bms_id AND y.`material_name` = '$fetchs->id' ");
                      $ftcn2 = mysqli_fetch_object($qtn2);
                      $rqst_qty = $ftcn2->tlt ;
                    ?>
                    <input type="text" name="cnsm_qty<?php echo $fetchs->id; ?>" id="cnsm_qty" class="form-control" value="<?php echo round($rqst_qty,2); ?>" readonly>
                  </td>
                  <td><input type="text" name="reqd_qty<?php echo $fetchs->id; ?>" id="reqd_qty<?php echo $i; ?>" class="form-control issu_qty" readonly></td>
                </tr>

                <!-- <script>
                  $('#reqd_qty<?php echo $i; ?>').keyup(function(){
                    var rqd = parseInt($(this).val());
                    var asgn_qty = parseInt($("#assgn_qty<?php echo $i; ?>").val());

                    if(rqd > asgn_qty){
                      alert("Reqd Qty should not be greater than Assigned Qty");
                      $("#reqsbmt").hide();
                    }else{
                      $("#reqsbmt").show();
                    }

                  }); 
                </script> -->

                <script>
                  $('#choose_mat<?php echo $i; ?>').click(function(){


                        if ($("#choose_mat<?php echo $i; ?>").is(":checked")) {

                        $('#reqd_qty<?php echo $i; ?>').removeAttr('readonly');


                        } 

                        else{
                          $('#reqd_qty<?php echo $i; ?>').attr('readonly', 'readonly');

                        }
                      });

                  $('#choose_all_mat').click(function(){
              
                if ($("#choose_all_mat").is(":checked")) {
                  $('.issu_qty').removeAttr('readonly');
                } 

                else{
                  $('.issu_qty').attr('readonly', 'readonly');
                }
              
            });
                </script>
            </tbody>

            
        <?php
            $i++; 
            } 
        ?>
        
    </table>
</div>
	<?php } ?>


