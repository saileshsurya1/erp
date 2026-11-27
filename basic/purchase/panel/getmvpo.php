<?php include("../../config.php"); 

session_start();?>





<?php 



if(isset($_POST['supl_id'])){



$po_no_qry = mysqli_query($con, "SELECT DISTINCT(`po_no`) FROM `prj_dispatch_initial_po_material` WHERE `unique_id` =".$_SESSION['UNQ']." AND `status`='1' AND `ref_inv_no`='".$_POST['inv_no']."' GROUP BY `po_no`") ;

						$cnt= mysqli_affected_rows($con);

while($row3=mysqli_fetch_object($po_no_qry)){ 



$po_no_ref[] = "'".$row3->po_no."'";

$rfrn = implode(",",$po_no_ref);



}

	if($_POST['prj_type'] == '1'){
      $cndt = "AND x.`ptrm_type`= 'MANUFACTURING'";
  }	else{
    $cndt = "AND x.`ptrm_type` NOT IN ('MANUFACTURING')";
  }	

  if($_POST['have_lc'] == '1'){
      if($_POST['lc_rqst'] == ''){
        $cndt1 = " JOIN `pur_po_terms` y ON y.`unique_id` = x.`unique_id`";
        $cndt2 = " AND y.`lc` = 'YES'";
      }else{
        $cndt1 = " JOIN `pur_po_terms` y ON y.`unique_id` = x.`unique_id`
        JOIN fin_lcr_po_dtls w  ON w.`po_no` = x.`id`
        JOIN `fin_lcr` z ON z.`id` = w.`lcr_id`";
        $cndt2 = " AND z.`lcrno` = '".$_POST['lc_rqst']."' AND y.`lc` = 'YES' AND z.`status` = '1'";
      }
  } else{
      $cndt1 = " JOIN `pur_po_terms` y ON y.`unique_id` = x.`unique_id`";
      $cndt2 = " AND (y.`lc` = 'No' OR (y.`lc_amnt` <> '0.00' AND (y.`chque_amnt` <> '0.00' || y.`crdt_amnt` <> '0.00' || y.`advnc_amt` <> '0.00' || y.`intrm_amt` <> '0.00' || y.`final_amt` <> '0.00')))";
  } 				

if($cnt>0){

	                 

	        $qry = mysqli_query($con, "SELECT x.* FROM `prj_po_order` x " .$cndt1. " WHERE x.`follow_up_status` NOT IN(4,5,8)  AND x.`supl_name`=".$_POST['supl_id']." AND x.`org_id`=".$_POST['org_id']." AND x.`bill_addrss_id`=".$_POST['bill_address_id']." AND x.`po_acceptance_status` = '1' AND x.`prj_id` = '".$_POST['prj_id']."' AND x.`sp_id` = '".$_POST['sp_id']."' AND x.`po_no` NOT IN(".$rfrn.") ".$cndt. " " .$cndt2);

 }else{

	 //echo "SELECT * FROM `prj_po_order` WHERE `follow_up_status` NOT IN(4,5,8)  AND `supl_name`=".$_POST['supl_id']." AND `org_id`=".$_POST['org_id']." AND `bill_addrss_id`=".$_POST['bill_address_id'];
	 
	 echo "SELECT x.* FROM `prj_po_order` x " .$cndt1. " WHERE x.`follow_up_status` NOT IN(4,5,8)  AND x.`supl_name`=".$_POST['supl_id']." AND x.`org_id`=".$_POST['org_id']." AND x.`bill_addrss_id`=".$_POST['bill_address_id']." AND x.`po_acceptance_status` = '1' AND x.`prj_id` = '".$_POST['prj_id']."' AND x.`sp_id` = ".$_POST['sp_id']." ".$cndt. " " .$cndt2;

	$qry = mysqli_query($con, "SELECT x.* FROM `prj_po_order` x " .$cndt1. " WHERE x.`follow_up_status` NOT IN(4,5,8)  AND x.`supl_name`=".$_POST['supl_id']." AND x.`org_id`=".$_POST['org_id']." AND x.`bill_addrss_id`=".$_POST['bill_address_id']." AND x.`po_acceptance_status` = '1' AND x.`prj_id` = '".$_POST['prj_id']."' AND x.`sp_id` = ".$_POST['sp_id']." ".$cndt. " " .$cndt2);

	 

	 

 }						





  

    if(mysqli_num_rows($qry) > 0) {

    echo "<option value=''>--Select--</option>";

    while($row = mysqli_fetch_object($qry)) {

      echo "<option value='".$row->po_no."'>".$row->po_no."</option>";

      //echo $row->unique_id;

    }

  }

}





?>


<?php
if(isset($_POST['ptm_typ'])){
  if($_POST['ptm_typ']=='1'){
    
    $gdw = mysqli_query($con,"SELECT * FROM  `prj_inventory` WHERE `status`= '1' AND `id` = '60'");
    $prj = mysqli_query($con,"SELECT * FROM  `prj_project` WHERE `status`= '1' AND `id` = '130'");
    
  } else{
    $gdw = mysqli_query($con,"SELECT * FROM  `prj_inventory` WHERE `status`= '1' ORDER BY `inventory_name` ASC");
    $prj = mysqli_query($con,"SELECT * FROM  `prj_project` WHERE `status`= '1' ORDER BY `pname` ASC");
  }

   $fetgdn = '<option value="">--Select--</option>';
        while ($rowgdn = mysqli_fetch_object($gdw)) { 
                    $fetgdn .= "<option value='" . $rowgdn->id ."'>" . $rowgdn->inventory_name."</option>";
              } 

              $fetprj = '<option value="">--Select--</option>';
        while ($rowprj = mysqli_fetch_object($prj)) { 
                    $fetprj .= "<option value='" . $rowprj->id ."'>" . $rowprj->pname."</option>";
              }
              $response = array("gdnList" => $fetgdn, "prjList" => $fetprj);
              echo json_encode($response);
}
?> 





















































































<?php

if(isset($_POST['po_id'])){

 $id = $_POST['po_id']; 



 $po_qry_in = mysqli_query($con, "SELECT DISTINCT (x.`po_no`) FROM `prj_dispatch_initial_po_material` x, `prj_dispatch` y WHERE x.`unique_id` = y.`unique_id`  AND y.`status`='1' AND x.`po_no`='$id'");



$ft_po = mysqli_fetch_object($po_qry_in);





 if(mysqli_num_rows($po_qry_in) > 0){

?>

     <div class="panel-body">



                                 <div class="table-responsive">



                                    <table class="table table-bordered">

                                      <thead> 



                                            <tr> 



                                    <!--     <?php //echo basename($_SERVER['PHP_SELF']);      ?> -->

                                                

                                                <th>Sl.No.</th>



                                                <th>Material</th>

                                                <th>UOM</th>

                                                <th>Unit Rate</th>

                                                <th>Order Quantity</th>

                                                <th>Previously Dispatched</th> 

                                                <th>Dispatched Quantity</th>



                                                <th>Pending</th>

                                             

                        <th>Check Dispatch</th>

                                                



                                            </tr> 



                                            



                                        </thead> 



                   <?php 

                   $j = 1;

				   $po_qry = mysqli_query($con, "SELECT x.`modl_id`,x.`uom`,x.`ordr_qty`as l,y.`material_name` FROM `prj_dispatch_initial_po_material` x, `prj_material` y,`prj_dispatch` z WHERE x.`modl_id`=y.`id` AND x.`unique_id`= z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`po_no`='$id' GROUP BY x.`modl_id`"); 

                    while($roww = mysqli_fetch_object($po_qry)) {



                      $rate_qry = mysqli_query($con, "SELECT y.`rate` FROM `prj_po_order` x,`prj_quotation_material` y WHERE x.`unique_id`=y.`unique_id` AND y.`matid` = ".$roww->modl_id." AND x.`po_no`='$id' AND y.`status`='1'");

                      $roww2 = mysqli_fetch_object($rate_qry);



                  /* $mrn_mtrl_qry=mysqli_query($con, "SELECT SUM(p.total_recv) as k, p.`inv_no` FROM (SELECT x.`mrn_qty_recv` AS total_recv, z.`inv_no` FROM `prj_shot_mrn_pr` x,`prj_mrn` z WHERE z.`status`='1' AND z.`mrn_status`='3' AND x.`mrn_id`= z.`id` AND x.`po_no`='$id' AND x.`mrn_mat_id` = ".$roww->modl_id." GROUP BY z.`inv_no`) AS p") ;

				   $mrn_qty_qry = mysqli_fetch_object($mrn_mtrl_qry);	

if(!empty($mrn_qty_qry->k)){

	

$tot_mrn_qty= $mrn_qty_qry->k;	

$mrn_mtrl_qry1=mysqli_query($con, "SELECT z.`inv_no` FROM `prj_shot_mrn_pr` x,`prj_mrn` z WHERE z.`status`='1' AND z.`mrn_status`='3' AND x.`mrn_id`= z.`id` AND x.`po_no`='$id' AND x.`mrn_mat_id` = ".$roww->modl_id." GROUP BY z.`inv_no`") ;

while($row5=mysqli_fetch_object($mrn_mtrl_qry1)){ 



$inv_no_ref[] = "'".$row5->inv_no."'";

$rfrn = implode(",",$inv_no_ref);

}

						

					

$inv_mtrl_qry=mysqli_query($con, "SELECT SUM(o.total) as k FROM (SELECT x.`dispatched_qty` AS total FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`po_no`='$id' AND x.`modl_id` = ".$roww->modl_id." AND x.`ref_inv_no` NOT IN($rfrn) GROUP BY x.`unique_id`,x.`ref_inv_no`) AS o") ;

$disp_qty_qry = mysqli_fetch_object($inv_mtrl_qry);

$tot_mrn_qty= $tot_mrn_qty+$disp_qty_qry->k; 



}else{



$inv_mtrl_qry=mysqli_query($con, "SELECT SUM(o.total) as k FROM (SELECT x.`dispatched_qty` AS total FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`po_no`='$id' AND x.`modl_id` = ".$roww->modl_id." GROUP BY x.`unique_id`,x.`ref_inv_no`) AS o") ;

$disp_qty_qry = mysqli_fetch_object($inv_mtrl_qry);

$tot_mrn_qty= $disp_qty_qry->k;	

}*/



$inv_mtrl_qry=mysqli_query($con, "SELECT SUM(o.total) as k FROM (SELECT x.`dispatched_qty` AS total FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`po_no`='$id' AND x.`modl_id` = ".$roww->modl_id." GROUP BY x.`unique_id`,x.`ref_inv_no`) AS o") ;

$disp_qty_qry = mysqli_fetch_object($inv_mtrl_qry);

$tot_mrn_qty= $disp_qty_qry->k;	

$po_nw_qry = mysqli_query($con, "SELECT SUM(x.`dispatched_qty`)as`all_odr` FROM `prj_dispatch_initial_po_material` x  WHERE x.`modl_id` ='".$roww->modl_id."' AND x.`status`='1' AND x.`unique_id` = ".$_SESSION['UNQ']." AND x.`po_no`='$id' GROUP BY x.`modl_id`") ;

if(mysqli_affected_rows($con)>0){

$row1 = mysqli_fetch_object($po_nw_qry);

$tot_ord= $row1->all_odr;

}else{

$tot_ord= 0;

}

$pend_qty=$roww->l - ($tot_mrn_qty + $tot_ord);

                      ?>             



                                         <tbody>



                                               <tr>

                             

                             <td> <?php echo $j; ?></td>

                      <td><input type="hidden" name="po_no[]" id="po_no" value="<?php echo $ft_po->po_no; ?>"> <input type="hidden" name="modl_id[]" id="modl_id" value="<?php echo $roww->modl_id; ?>"><?php echo $roww->material_name; ?></td>

					  <input type="hidden" name="ref_inv_no[]" id="ref_inv_no"  value="<?php echo $_POST['inv_no'];  ?>">

                      <td><input type="text" name="uom[]" id="uom<?php echo $roww->modl_id; ?>"  value="<?php echo $roww->uom; ?>"  class="form-control" autocomplete="off" readonly></td>

                      <td><input type="text" name="rate[]" id="rate<?php echo $roww->modl_id; ?>"  value="<?php echo $roww2->rate; ?>"  class="form-control" autocomplete="off" readonly></td>

                      <td><input type="text" name="ordr_qty[]" id="ordr_qty<?php echo $roww->modl_id; ?>"  value="<?php echo $roww->l; ?>"  class="form-control" autocomplete="off" readonly></td>



                     <td><input type="text" name="prvsy_disp[]" id="prvsy_disp<?php $roww->modl_id; ?>"  value="<?php echo $tot_mrn_qty + $tot_ord; ?>" onkeyup="nwgetValues()" class="form-control" autocomplete="off" readonly></td>



                      <td><input type="text" name="dispatched_qty[]" id="dispatched_qty<?php echo $roww->modl_id; ?>"  value=""  class="form-control" autocomplete="off" onkeyup="nwgetValues()"></td>

<!-- for calculation purpose -->

                      <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $roww->modl_id; ?>"  value="<?php echo $pend_qty; ?>" >

                      <!-- end -->

                      <td><input type="text" name="pending[]" id="pending<?php echo $roww->modl_id; ?>"  value="<?php echo $pend_qty; ?>"  class="form-control" autocomplete="off"  readonly></td>

            <td><input type="button" id="chk_dptch<?php echo $roww->modl_id; ?>" value="Check Dispatch" class="btn btn-primary btn-xs"></td>





 <script>

        

          function nwgetValues() {

            

       

            var obj = document.getElementsByTagName("input");

            

            for(var i=0; i<obj.length; i++) {



           if(obj[i].name == "ordr_qty[]"){ 

		  

                var qty = obj[i].value;

              }

                      if(obj[i].name == "prvsy_disp[]"){ 

                var p_qty = obj[i].value;

              }

                    if(obj[i].name == "dispatched_qty[]"){ 

                var dispatched_qty = obj[i].value;

              }

			  if(obj[i].name == "calc_pending[]"){ 

                var cal_qty = obj[i].value;

              }



                           if(obj[i].name == "pending[]") {

                if(qty > 0  && dispatched_qty >= 0){

                  obj[i].value = (cal_qty - +dispatched_qty).toFixed(2) ;

                }

                else {

                  obj[i].value = 0;

                }

              }



            }

          }



</script>

<script>

$(document).ready(function(){

$("#dispatched_qty<?php echo $roww->modl_id; ?>").keyup(function(){

 var desp_q = $("#dispatched_qty<?php echo $roww->modl_id; ?>").val();

 var ordr_q = $("#calc_pending<?php echo $roww->modl_id; ?>").val();



 if( parseInt(desp_q) > parseInt(ordr_q)){



  alert("Dispatch Quantity Can't Be Greater Than Pending Quantity.");

  $("#dispatched_qty<?php echo $roww->modl_id; ?>").val('');

 

  $("#pending<?php echo $roww->modl_id; ?>").val('<?php echo $pend_qty; ?>');

 }

});

});





 </script>

            </tr>



                   </tbody>



<?php  $j++;}    ?>

                                            </table>





                                    </div>



                                  </div> 



                                <?php }  else {?>

<?php

                                  $po_qry = mysqli_query($con, "SELECT x.`po_no`,y.*,z.`material_name` FROM `prj_po_order` x,`prj_quotation_material` y,`prj_material` z WHERE x.`unique_id`=y.`unique_id` AND z.`id`=y.`matid` AND x.`po_no`='$id' AND y.`status`='1'");

$j=1;

      if(mysqli_num_rows($po_qry) > 0) {



$rw_cnt = mysqli_num_rows($po_qry);

//echo $a-1;

 ?>

     <div class="panel-body">



                                 <div class="table-responsive">



                                    <table class="table table-bordered">

                                      <thead> 



                                            <tr> 



                                              

                                                

                                                <th>Sl.No.</th>



                                                <th>Material</th>

                                                <th>UOM</th>

                                                <th>Unit Rate</th>

                                                <th>Order Quantity</th>

                                                 <th>Previously Dispatched</th> 

                                                <th>Dispatched Quantity</th>



                                                <th>Pending</th>

                                             

                                                <th>Check Dispatch</th>

                                                



                                            </tr> 



                                            



                                        </thead> 



                   <?php 

                    while($roww = mysqli_fetch_object($po_qry)) {						

												

						$po_nw_qry = mysqli_query($con, "SELECT SUM(x.`dispatched_qty`)as`all_odr` FROM `prj_dispatch_initial_po_material` x  WHERE x.`modl_id` ='".$roww->matid."' AND x.`status`='1' AND x.`unique_id` = ".$_SESSION['UNQ']." AND x.`po_no`='$id' GROUP BY x.`modl_id`") ;

						if(mysqli_affected_rows($con)>0){

							

							$row1 = mysqli_fetch_object($po_nw_qry);

							$tot_ord= $row1->all_odr;

							}else{

								$tot_ord= 0;

								}

						$pend_qty=$roww->qty - $tot_ord;

                      ?>             



                                         <tbody>



                                               <tr>

                             

                             <td> <?php echo $j; ?></td>

                      <td><input type="hidden" name="po_no[]" id="po_no" value="<?php echo $roww->po_no; ?>"> <input type="hidden" name="modl_id[]" id="modl_id" value="<?php echo $roww->matid; ?>"><?php echo $roww->material_name; ?></td>

					  <input type="hidden" name="ref_inv_no[]" id="ref_inv_no"  value="<?php echo $_POST['inv_no'];  ?>">

                      <td><input type="text" name="uom[]" id="uom<?php echo $roww->matid; ?>"  value="<?php echo $roww->uom; ?>"  class="form-control" autocomplete="off" readonly></td>

                      <td><input type="text" name="rate[]" id="rate<?php echo $roww->matid; ?>"  value="<?php echo $roww->rate; ?>"  class="form-control" autocomplete="off" readonly></td>

                      <td><input type="text" name="ordr_qty[]" id="ordr_qty<?php echo $roww->matid; ?>"  value="<?php echo $roww->qty; ?>"  class="form-control" autocomplete="off" readonly></td>



                      <td><input type="text" name="prvsy_disp[]" id="prvsy_disp<?php echo $roww->matid; ?>"  value="<?php echo $tot_ord; ?>" onkeyup="getValues()" class="form-control" autocomplete="off" readonly></td> 



                      <td><input type="text" name="dispatched_qty[]" id="dispatched_qty<?php echo $roww->matid; ?>"  value=""  class="form-control <?php echo $roww->matid; ?>" autocomplete="off" onkeyup="getValues()"></td>

					  <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $roww->matid; ?>"  value="<?php echo $pend_qty; ?>" >

                      <td><input type="text" name="pending[]" id="pending<?php echo $roww->matid; ?>"  value="<?php echo $pend_qty; ?>"  class="form-control" autocomplete="off"  readonly></td>

            <td><input type="button" id="chk_dptch<?php echo $roww->matid; ?>" value="Check Dispatch" onclick="showMessage()" class="btn btn-primary btn-xs"></td>

 <script>

        

          function getValues() {

            

       

            var obj = document.getElementsByTagName("input");

            

            for(var i=0; i<obj.length; i++) {



           if(obj[i].name == "ordr_qty[]"){ 

                var qty = obj[i].value;

              }

                    if(obj[i].name == "dispatched_qty[]"){ 

                var dispatched_qty = obj[i].value;

              }

			  if(obj[i].name == "calc_pending[]"){ 

                var calc_qty = obj[i].value;

              }



                           if(obj[i].name == "pending[]") {

                if(qty > 0  && dispatched_qty >= 0){

                  obj[i].value = (calc_qty - dispatched_qty).toFixed(2);

                }

                else {

                  obj[i].value = 0;

                }

              }



            }

          }



</script>       

<script>

$(document).ready(function(){

$("#dispatched_qty<?php echo $roww->matid; ?>").keyup(function(){

 var desp_q = $("#dispatched_qty<?php echo $roww->matid; ?>").val();

 var ordr_q = $("#calc_pending<?php echo $roww->matid; ?>").val();



 if( parseInt(desp_q) > parseInt(ordr_q)){



  alert("Dispatch Quantity Can't Be Greater Than Order Quantity.");

  $("#dispatched_qty<?php echo $roww->matid; ?>").val('');

 

  $("#pending<?php echo $roww->matid; ?>").val('<?php echo $pend_qty; ?>');

 }

});

});





 </script>





            </tr>



                   </tbody>

<?php  $j++;}    ?>



                                            </table>





                                    </div>



                                  </div> 



                                <?php }}}?>



























































































































<?php

 

if(isset($_POST['pono_id'])){



$id = $_POST['pono_id'];





  $pr_qry_in = mysqli_query($con, "SELECT DISTINCT (y.`pr_no`) FROM `prj_dispatch_initial_po_material` x,`prj_dispatch_initial_pr_material` y,`prj_dispatch` z WHERE x.`unique_id`=y.`unique_id` AND x.`unique_id` = z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`po_no`='$id' AND x.`status`='1' AND y.`status`='1' AND z.`status`='1' ");







       if(mysqli_num_rows($pr_qry_in) > 0) {

 

while($row_pr = mysqli_fetch_object($pr_qry_in)) { ?>



				<?php

  





$nw_pr=$row_pr->pr_no;



                             $pr_nw_qry = mysqli_query($con, "SELECT x.`matrl_id_pr`,x.`uom_pr`,x.`ordr_qty_pr`,sum(x.`dispatched_qty_pr`) as `ttl_disp`,y.`material_name` FROM `prj_dispatch_initial_pr_material` x,`prj_material` y,`prj_dispatch` z  WHERE x.`matrl_id_pr`=y.`id` AND x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no`  AND x.`ref_po_no`='$id' AND z.`status`='1' AND x.`status`='1' AND x.`pr_no`='$nw_pr' GROUP BY x.`matrl_id_pr`") ;

							 if(mysqli_num_rows( $pr_nw_qry) > 0){?>



           <div class="col-lg-12">

                      <div class="col-lg-6">    

                  <div class="form-group"> 

                      <label for="pr_no"><span style="color: darkred;"><b>PR NO.:</b></span></label>

                   <input type="text" name="pr_no_ftch[]" id="pr_no_ftch"  value="<?php echo $row_pr->pr_no;  ?>"  class="form-control" autocomplete="off" readonly>

                    </div>

                 </div>

                 </div>

        <div class="col-lg-12">



                                 <div class="table-responsive">

					

                                    <table class="table table-bordered">



                                      <thead> 



                                            <tr> 



                                              



                                                <th>Sl.No.</th>



                                                <th>Material</th>

                                                <th>UOM</th> 



                                                <th>Quantity</th>

                                                <th>Previously Dispatched</th>

                                                <th>Dispatched Quantity</th>



                                                <th>Pending</th>

                                             



                                                



                                            </tr> 



                                            



                                        </thead> 



<?php   

                       $k=1;

                       while($row1 = mysqli_fetch_object($pr_nw_qry))  {						   

/*$mrn_mtrl_qry=mysqli_query($con, "SELECT SUM(p.total_recv) as ttl_recv, p.`inv_no` FROM (SELECT DISTINCT(z.`inv_no`),x.`mrn_qty_recv` AS total_recv FROM `prj_shot_mrn_pr` x,`prj_mrn` z WHERE z.`status`='1' AND z.`mrn_status`='3' AND x.`mrn_id`= z.`id` AND x.`po_no`='$id' AND x.`mrn_mat_id` = ".$row1->matrl_id_pr." AND x.`pr_no`='$nw_pr') AS p") ;

$mrn_qty_qry = mysqli_fetch_object($mrn_mtrl_qry);	

	

if(!empty($mrn_qty_qry->ttl_recv)){

$mrn_mtrl_qry1=mysqli_query($con, "SELECT DISTINCT(z.`inv_no`),x.`mrn_qty_recv` AS total_recv FROM `prj_shot_mrn_pr` x,`prj_mrn` z WHERE z.`status`='1' AND z.`mrn_status`='3' AND x.`mrn_id`= z.`id` AND x.`po_no`='$id' AND x.`mrn_mat_id` = ".$row1->matrl_id_pr." AND x.`pr_no`='$nw_pr'") ;	

while($row5=mysqli_fetch_object($mrn_mtrl_qry1)){ 



$inv_no_ref[] = "'".$row5->inv_no."'";

$rfrn = implode(",",$inv_no_ref);

}



$tot_mrn_qty1= $mrn_qty_qry->ttl_recv;							



$pr_mtrl_qry=mysqli_query($con, "SELECT SUM(o.total) as ttl_disp FROM (SELECT DISTINCT(CONCAT(x.`unique_id`,x.`ref_inv_no`)),x.`dispatched_qty_pr` AS total FROM `prj_dispatch_initial_pr_material` x,`prj_dispatch` z WHERE x.`status`='1' AND x.`unique_id`= z.`unique_id` AND z.`status` = '1' AND x.`matrl_id_pr` = ".$row1->matrl_id_pr." AND x.`ref_po_no`='$id'  AND z.`inv_no` NOT IN($rfrn) AND x.`pr_no`='$nw_pr') AS o") ;								



$disp_pr_qry = mysqli_fetch_object($pr_mtrl_qry);	

$tot_mrn_qty1= $tot_mrn_qty1+$disp_pr_qry->ttl_disp; 



}else{

	





$pr_mtrl_qry=mysqli_query($con, "SELECT SUM(o.total) as ttl_disp FROM (SELECT DISTINCT(CONCAT(x.`unique_id`,x.`ref_inv_no`)),x.`dispatched_qty_pr` AS total FROM `prj_dispatch_initial_pr_material` x,`prj_dispatch` z WHERE x.`status`='1' AND x.`unique_id`= z.`unique_id` AND z.`status` = '1' AND x.`matrl_id_pr` = ".$row1->matrl_id_pr." AND x.`ref_po_no`='$id' AND x.`pr_no`='$nw_pr') AS o") ;					

$disp_pr_qry = mysqli_fetch_object($pr_mtrl_qry);		

$tot_mrn_qty1= $disp_pr_qry->ttl_disp;	

}*/

$pr_mtrl_qry=mysqli_query($con, "SELECT SUM(o.total) as ttl_disp FROM (SELECT DISTINCT(CONCAT(x.`unique_id`,x.`ref_inv_no`)),x.`dispatched_qty_pr` AS total FROM `prj_dispatch_initial_pr_material` x,`prj_dispatch` z WHERE x.`status`='1' AND x.`unique_id`= z.`unique_id` AND z.`status` = '1' AND x.`ref_inv_no`=z.`inv_no` AND x.`matrl_id_pr` = ".$row1->matrl_id_pr." AND x.`ref_po_no`='$id' AND x.`pr_no`='$nw_pr') AS o") ;					

$disp_pr_qry = mysqli_fetch_object($pr_mtrl_qry);		

$tot_mrn_qty1= $disp_pr_qry->ttl_disp;

$pr_nw_qry1 = mysqli_query($con, "SELECT SUM(x.`dispatched_qty_pr`)as`all_odr` FROM `prj_dispatch_initial_pr_material` x  WHERE x.`matrl_id_pr` ='".$row1->matrl_id_pr."' AND x.`status`='1' AND x.`unique_id` = ".$_SESSION['UNQ']." AND x.`ref_po_no`='$id' AND x.`pr_no`='$nw_pr' GROUP BY x.`matrl_id_pr`") ;

if(mysqli_affected_rows($con)>0){

$row2 = mysqli_fetch_object($pr_nw_qry1);

$tot_ord1= $row2->all_odr;

}else{

$tot_ord1= 0;

}

$pend_qty1=$row1->ordr_qty_pr - ($tot_mrn_qty1 + $tot_ord1);



              

?>



                                         <tbody>



                                               <tr>

                       

                             <td> <?php echo $k; ?></td>

                       <td><input type="hidden" name="pr_no[]" id="pr_no"  value="<?php echo $row_pr->pr_no;  ?>"><input type="hidden" name="matrl_id_pr[]" id="matrl_id_pr" class="matrl_id_pr" value="<?php echo $row1->matrl_id_pr; ?>"><?php echo $row1->material_name; ?></td>

                        <input type="hidden" name="ref_po_no[]" id="ref_po_no"  value="<?php echo $_POST['pono_id'];  ?>">

						<input type="hidden" name="ref_inv_no[]" id="ref_inv_no"  value="<?php echo $_POST['inv_no'];  ?>">

                      <td><input type="text" name="uom_pr[]" id="uom_pr<?php echo $row1->matrl_id_pr; ?>"  value="<?php echo $row1->uom_pr;  ?>"  class="form-control" autocomplete="off" readonly></td> 

                      <td><input type="text" name="ordr_qty_pr[]" id="ordr_qty_pr<?php echo $row1->matrl_id_pr; ?>"  value="<?php echo $row1->ordr_qty_pr;  ?>"  class="form-control" autocomplete="off" readonly></td>



                      <td><input type="text" name="prvs_disp_pr[]" id="prvs_disp_pr<?php echo $row1->matrl_id_pr; ?>"  value="<?php echo $tot_mrn_qty1 + $tot_ord1;  ?>"  class="form-control" autocomplete="off" readonly></td>



                   



                      <td><input type="text" name="dispatched_qty_pr[]" id="dispatched_qty_pr<?php echo $row1->matrl_id_pr; ?>"  value=""  class="form-control dispatched_qty_pr<?php echo $row1->matrl_id_pr; ?>" autocomplete="off" onkeyup="nwgetsum()"></td>

<!-- for calculation purpose -->

                       <input type="hidden" name="calc_pending_pr[]" id="calc_pending_pr<?php echo $row1->matrl_id_pr; ?>"  value="<?php echo $pend_qty1;  ?>"  class="form-control" autocomplete="off"  readonly>

<!-- end -->

                      <td><input type="text" name="pending_pr[]" id="pending_pr<?php echo $row1->matrl_id_pr; ?>"  value="<?php echo $pend_qty1;  ?>"  class="form-control" autocomplete="off"  readonly></td>  









            </tr>





             <script>

        

          function nwgetsum() {

            

       

            var obj = document.getElementsByTagName("input");

            

            for(var i=0; i<obj.length; i++) {



           if(obj[i].name == "ordr_qty_pr[]"){ 

                var ordr_qty_pr = obj[i].value;

              }

                    if(obj[i].name == "prvs_disp_pr[]"){ 

                var p_qty_pr = obj[i].value;

              }

                         if(obj[i].name == "dispatched_qty_pr[]"){ 

                var dispatched_qty_pr = obj[i].value;

              }

			if(obj[i].name == "calc_pending_pr[]"){ 

                var calc_qty_pr = obj[i].value;

              }

                           if(obj[i].name == "pending_pr[]") {

                if(ordr_qty_pr > 0  && dispatched_qty_pr >= 0){

                  obj[i].value = (calc_qty_pr - +dispatched_qty_pr).toFixed(2);

                }

                else {

                  obj[i].value = 0;

                }

              }



            }

          }



</script>  





<!-- Check Dispatch Block -->

<script>



$(document).ready(function(){



 $('#chk_dptch<?php echo $row1->matrl_id_pr; ?>').click(function() {





    var sum_dispatch = 0;

    $(".dispatched_qty_pr<?php echo $row1->matrl_id_pr; ?>").each(function(){



        sum_dispatch += +$(this).val();

       // alert(sum_dispatch);

    });





  var allot_dispatch  = $("#dispatched_qty<?php echo $row1->matrl_id_pr; ?>").val();

  

  if(allot_dispatch != sum_dispatch)

    {

      alert('ALERT: For PR NO - (<?php echo $row_pr->pr_no;  ?>) ,Item - [<?php echo $row1->material_name; ?>] Total Dispatch Quantities is not equal to Allotted Quantity');

      $("#bttn_mtrl").hide();

      return false;

    }

    else

    {

      $("#bttn_mtrl").show();

      

       $("#chk_dptch<?php echo $row1->matrl_id_pr; ?>").prop('disabled', true);

    }

  

});



});

</script>

<script>



$(document).ready(function(){



 $('#dispatched_qty<?php echo $row1->matrl_id_pr; ?>').keyup(function() {



   $("#chk_dptch<?php echo $row1->matrl_id_pr; ?>").prop('disabled', false);



$("#bttn_mtrl").hide();



});







});

</script>





<!-- // End Block -->



<script>

$(document).ready(function(){

$("#dispatched_qty_pr<?php echo $row1->matrl_id_pr; ?>").keyup(function(){

 var desp = $("#dispatched_qty_pr<?php echo $row1->matrl_id_pr; ?>").val();

 var ordr = $("#calc_pending_pr<?php echo $row1->matrl_id_pr; ?>").val();



 //alert(ordr);



 if( parseInt(desp) > parseInt(ordr)){



  alert("Dispatch Quantity Can't Be Greater Than Pending Quantity.");

   $("#dispatched_qty_pr<?php echo $row1->matrl_id_pr; ?>").val('');

 

  $("#pending_pr<?php echo $row1->matrl_id_pr; ?>").val('<?php echo $pend_qty1;  ?>');

 }

});

});





 </script>



                   



<?php  $k++; } ?> </tbody>

                                            </table>

											

							 





                                    </div>

 

                                  </div> 

								  <?php } ?>



     

<?php } } else {?> 

 



 <?php $pr_qry = mysqli_query($con, "SELECT DISTINCT (y.`pr_no`) FROM `prj_po_order` x,`prj_quote_material_vitual_table` y WHERE x.`unique_id`=y.`unique_id` AND x.`po_no`='$id'");



       if(mysqli_num_rows($pr_qry) > 0) {



//$pr_no_ftch = mysqli_fetch_object($pr_qry);

while($row_pr = mysqli_fetch_object($pr_qry)) {





     

 ?> 







                

                      <div class="col-lg-12">

                      <div class="col-lg-6">    

                  <div class="form-group"> 

                      <label for="pr_no"><span style="color: darkred;"><b>PR NO.:</b></span></label>

                   <input type="text" name="pr_no_ftch[]" id="pr_no_ftch"  value="<?php echo $row_pr->pr_no;  ?>"  class="form-control" autocomplete="off" readonly>

                    </div>

                 </div>

                 </div>

                

        <div class="col-lg-12">



                                 <div class="table-responsive">



                                    <table class="table table-bordered">

                                      <thead> 



                                            <tr> 



                                              



                                                <th>Sl.No.</th>



                                                <th>Material</th>

                                                <th>UOM</th> 



                                                <th>Quantity</th>

                                                <th>Previously Dispatched</th>

                                                <th>Dispatched Quantity</th>



                                                <th>Pending</th>

                                             



                                                



                                            </tr> 



                                            



                                        </thead> 



                           <?php



                           $nw_pr =  $row_pr->pr_no;



                              $pr_nw_qry = mysqli_query($con, "SELECT x.*,z.`material_name`,z.`uom` FROM `prj_quote_material_vitual_table` x,`prj_material` z,`prj_po_order` a  WHERE x.`material_id` =z.`id` AND a.`status`='1' AND a.`po_no` = '$id' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$nw_pr' ") ;



$k=1;

      while($row1 = mysqli_fetch_object($pr_nw_qry))  {

$pr_nw_qry1 = mysqli_query($con, "SELECT SUM(x.`dispatched_qty_pr`)as`all_odr` FROM `prj_dispatch_initial_pr_material` x WHERE x.`matrl_id_pr` ='".$row1->material_id."' AND x.`status`='1' AND x.`ref_po_no` = '$id' AND x.`unique_id` = ".$_SESSION['UNQ']." AND x.`pr_no`='$nw_pr' GROUP BY x.`matrl_id_pr`") ;

							if(mysqli_affected_rows($con)>0){

								

								$row2 = mysqli_fetch_object($pr_nw_qry1);

								$tot_ord1= $row2->all_odr;

								}else{

									$tot_ord1= 0;

									}

							$pend_qty1=$row1->qty - $tot_ord1;		  ?>



                                         <tbody>



                                               <tr>

                       

                             <td> <?php echo $k; ?></td>

                       <td><input type="hidden" name="pr_no[]" id="pr_no"  value="<?php echo $row_pr->pr_no;  ?>"><input type="hidden" name="matrl_id_pr[]" id="matrl_id_pr" class="matrl_id_pr" value="<?php echo $row1->material_id; ?>"><?php echo $row1->material_name; ?></td>

                        <input type="hidden" name="ref_po_no[]" id="ref_po_no"  value="<?php echo $_POST['pono_id'];  ?>">

						<input type="hidden" name="ref_inv_no[]" id="ref_inv_no"  value="<?php echo $_POST['inv_no'];  ?>">

                      <td><input type="text" name="uom_pr[]" id="uom_pr<?php echo $row1->material_id.$row_pr->pr_no; ?>"  value="<?php echo $row1->uom;  ?>"  class="form-control" autocomplete="off" readonly></td> 

                      <td><input type="text" name="ordr_qty_pr[]" id="ordr_qty_pr<?php echo $row1->material_id.$row_pr->pr_no; ?>"  value="<?php echo $row1->qty;  ?>"  class="form-control" autocomplete="off" readonly></td>

					<td><input type="text" name="prvs_disp_pr[]" id="prvs_disp_pr<?php echo $row1->material_id.$row_pr->pr_no; ?>"  value="<?php echo $tot_ord1;  ?>"  class="form-control" autocomplete="off" readonly></td>

                   <input type="hidden" name="calc_pending_pr[]" id="calc_pending_pr<?php echo $row1->material_id.$row_pr->pr_no; ?>"  value="<?php echo $pend_qty1;  ?>"  class="form-control" autocomplete="off"  readonly>



                      <td><input type="text" name="dispatched_qty_pr[]" id="dispatched_qty_pr<?php echo $row1->material_id.$row_pr->pr_no; ?>"  value=""  class="form-control dispatched_qty_pr<?php echo $row1->material_id; ?>" autocomplete="off" onkeyup="getsum()"></td>

                      <td><input type="text" name="pending_pr[]" id="pending_pr<?php echo $row1->material_id.$row_pr->pr_no; ?>"  value="<?php echo $pend_qty1;  ?>"  class="form-control" autocomplete="off"  readonly></td>  





 <script>

        

          function getsum() {

            

       

            var obj = document.getElementsByTagName("input");

            

            for(var i=0; i<obj.length; i++) {



           if(obj[i].name == "ordr_qty_pr[]"){ 

                var ordr_qty_pr = obj[i].value;

              }

                    if(obj[i].name == "dispatched_qty_pr[]"){ 

                var dispatched_qty_pr = obj[i].value;

              }

			  if(obj[i].name == "calc_pending_pr[]"){ 

                var calc_qty_pr = obj[i].value;

              }



                           if(obj[i].name == "pending_pr[]") {

                if(ordr_qty_pr > 0  && dispatched_qty_pr >= 0){

                  obj[i].value = (calc_qty_pr - dispatched_qty_pr).toFixed(2);

                }

                else {

                  obj[i].value = 0;

                }

              }



            }

          }



</script>  





<!-- Check Dispatch Block -->

<script>



$(document).ready(function(){

  //alert('hello');

  

  //$("#sbmfrm").hide();

  



 $('#chk_dptch<?php echo $row1->material_id; ?>').click(function() {





    var sum_dispatch = 0;

    $(".dispatched_qty_pr<?php echo $row1->material_id; ?>").each(function(){



        sum_dispatch += +$(this).val();

       // alert(sum_dispatch);

    });





  var allot_dispatch  = $("#dispatched_qty<?php echo $row1->material_id; ?>").val();

  

  if(allot_dispatch != sum_dispatch){

    $("#bttn_mtrl").hide();

    alert('ALERT: For PR NO - (<?php //echo $row_pr->pr_no;  ?>) ,Item - [<?php echo $row1->material_name; ?>] Total Dispatch Quantities is not equal to Allotted Quantity');

    return false;

  }else{

    $("#bttn_mtrl").show();

      

       $("#chk_dptch<?php echo $row1->material_id; ?>").prop('disabled', true);

  }

  

});



});

</script>

<script>



$(document).ready(function(){



 $('#dispatched_qty<?php echo $row1->material_id; ?>').keyup(function() {



   $("#chk_dptch<?php echo $row1->material_id; ?>").prop('disabled', false);



$("#bttn_mtrl").hide();



});







});

</script>





<!-- // End Block -->



<script>

$(document).ready(function(){

$("#dispatched_qty_pr<?php echo $row1->material_id.$row_pr->pr_no; ?>").keyup(function(){

 var desp = $("#dispatched_qty_pr<?php echo $row1->material_id.$row_pr->pr_no; ?>").val();

 var ordr = $("#calc_qty_pr<?php echo $row1->material_id.$row_pr->pr_no; ?>").val();





 if( parseInt(desp) > parseInt(ordr)){



  alert("Dispatch Quantity Can't Be Greater Than Order Quantity.");

   $("#dispatched_qty_pr<?php echo $row1->material_id.$row_pr->pr_no; ?>").val('');

 

  $("#pending_pr<?php echo $row1->material_id.$row_pr->pr_no; ?>").val('<?php echo $pend_qty1;  ?>');

 }



});

});





 </script>



 <script>



$(document).ready(function(){



 $("#dispatched_qty_pr<?php echo $row1->material_id.$row_pr->pr_no; ?>").keyup(function(){



   $("#chk_dptch<?php echo $row1->material_id; ?>").prop('disabled', false);



$("#bttn_mtrl").hide();



});







});

</script>





            </tr>



                   </tbody>



<?php  $k++; }?> 

                                            </table>





                                    </div>

 

                                  </div>    

<?php }} } }?>





