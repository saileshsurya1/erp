<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php

if (isset($_POST['sbmtsinv']))

{

    $id = $_POST['id'];

    $createdby_id = $_SESSION['ERP_SESS_ID'];

    $smrn_dte = date('Y-m-d');

    $up_msg = mysqli_real_escape_string($con, $_POST['msg']);

	$random_id = date('Ymdhis');    

    $smrn_status = $_POST['random'];

        if ($smrn_status == 1)

        {

            $up_qry = mysqli_query($con, "UPDATE `prj_smrn` SET `status`='1' WHERE `ref_mrn_id`=" . $id);

            if ($up_qry)

            {                

                $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_smrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`) VALUES ('$up_msg', '$createdby_id', '$smrn_dte', '$random_id')");

            }

        }

        else if ($smrn_status == 2)

        {

            $up_qry = mysqli_query($con, "UPDATE `prj_smrn` SET `status`='3' WHERE `ref_mrn_id`=" . $id);

            if ($up_qry)

            {

                $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_smrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`) VALUES ('$up_msg', '$createdby_id', '$smrn_dte', '$random_id')");

            }

        }    

}

?>

<!DOCTYPE html>

<html lang="en">

   <head>

      <meta charset="utf-8">

      <meta http-equiv="X-UA-Compatible" content="IE=edge">

      <meta name="viewport" content="width=device-width, initial-scale=1">

      <title>Manage Short Supply MRN : Suryam Group</title>

      <!-- Bootstrap Core CSS -->

      <!-- Bootstrap Core CSS -->

      <link href="../../css/bootstrap.min.css" rel="stylesheet">

      <!-- MetisMenu CSS -->

      <link href="../../css/metisMenu.min.css" rel="stylesheet">

      <!-- Timeline CSS -->

      <link href="../../css/timeline.css" rel="stylesheet">

      <!-- Custom CSS -->

      <!-- Morris Charts CSS -->

      <link href="../../css/morris.css" rel="stylesheet">

      <!-- Custom Fonts -->

      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <!-- jQuery -->

      <script src="../../js/jquery.min.js"></script>

      <!-- Bootstrap Core JavaScript -->

      <script src="../../js/bootstrap.min.js"></script> 

      <link rel="shortcut icon" href="images/favicon.png" />

      <!--Clock-->

      <script src="../../js/clock.js" type="text/javascript"></script>

      <!-- Data tables-->

      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">

      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>

      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

      <!-- // -->

      <link href="../../css/startmin.css" rel="stylesheet">

      <script>

         $(document).ready(function() { 

           startclock ();

         })

      </script>

	  <script>

         $(document).ready(function() {

            $('#pro_id').DataTable({  

             pagingType: "full_numbers",

             stateSave: true   

            });

         } );

      </script>

   </head>

   <body>

      <div id="wrapper">

      <!-- Navigation -->

      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

         <?php require_once('../../header.php'); // include Header Portion ?>

         <?php require_once('../../menu.php'); // include Menu Portion ?>

      </nav>

      <div id="page-wrapper">

         <div class="row">

            <div class="col-lg-12">

               <h4 class="page-header">Manage Short Supply MRN</h4>

            </div>

            <!-- /.col-lg-12 -->

         </div>

         <!-- /.row -->

         <div class="row">

            <!-- Body Starts Here -->    

            <div class="col-lg-12">

               <div class="panel panel-default">

                  <div class="panel-heading">

                     <a href="mngshortsupplymrn.php" class="btn btn-info btn-xs">ALL</a>  

                     <a href="pndng_shortsupplymrn.php" class="btn btn-default btn-md active" >PENDING</a>

                  </div>

                  <!-- /.panel-heading -->

                  <div class="panel-body">

                     <div class="table-responsive">

                        <table class="table table-striped" id="pro_id" style="width:100%;" border='2'>

                           <thead>

                              <tr style="background-color:#a2fc8b;">

                                 <th>Sl. No.</th>

                                 <th>SMRN No.</th>

                                 <th>SMRN Date</th>

                                 <th>MRN No.</th>

                                 <th>Invoice No.</th>

                                 <th>Supplier Name</th>

                                 <th>Godown</th>

                                 <th>Status</th>

                                 <th>Operations</th>

                              </tr>

                           </thead>

                           <tbody>

                              <?php

							  $emp_qry = mysqli_query($con,"SELECT `emp_name` FROM `hr_employee_service_register` WHERE `department_id`=10 ");



while($emp=mysqli_fetch_object($emp_qry)){



   $emp_ar[] = $emp->emp_name;





 }

								$result = mysqli_query($con, "SELECT x.`mrn_no`, x.`inv_no`, y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.* FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_smrn` a WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`ref_mrn_id` = x.`id` ORDER BY x.`id` DESC");

								$i = 1;

								while ($fetch = mysqli_fetch_object($result))

								{

									if (($fetch->status == 1 && (($fetch->godown_keeper == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_mngr == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_incharge == $_SESSION['ERP_SESS_ID']))) || (($fetch->status == 2) && (in_array($_SESSION['ERP_SESS_ID'],$emp_ar ))))

									{

								?>

                              <tr style="background-color:#f5f0f4;">

                                 <td><?php echo $i; ?></td>

                                 <td><?php echo $fetch->id; ?></td>

                                 <td><?php echo $fetch->created_on; ?></td>

                                 <td><?php echo $fetch->mrn_no; ?></td>

                                 <td><?php echo $fetch->inv_no; ?></td>

                                 <td><?php echo $fetch->supplier_name; ?></td>

                                 <td><?php echo $fetch->inventory_name; ?></td>

                                 <td><?php if($fetch->status ==  1){ echo 'Recheck';}else if ($fetch->status ==  2){echo 'Pending';} ?></td>

                                 <td nowrap="">

                                    <a onClick="window.open('addsmrn.php?id=<?php echo $fetch->id; ?>&u_id=<?php echo $fetch->unique_id; ?>&smrn_status=<?php echo $fetch->status; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>Update SMRN</b></a>

                                    <!-- Modal --

                                    <div class="modal fade" id="modalsupplyshort<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="supplyshortmodal" aria-hidden="true">

                                       <div class="modal-dialog" role="document">

                                          <div class="modal-content" style="width: 850px;">

                                             <div class="modal-header">

                                                <h5 class="modal-title" id="supplyshortmodal">

                                                   <p style="color: darkred;font-size:25px;">Short Supply MRN material Info:</p>

                                                </h5>

                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                                                <span aria-hidden="true">&times;</span>

                                                </button>

                                             </div>

                                             <div class="modal-body">

                                                <div class="col-lg-12">

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Date">Supplier Name :</label>

                                                         <?php echo $fetch->supplier_name; ?>

                                                      </div>

                                                   </div>

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Supplier Name">Invoice No :</label>

                                                         <?php echo $fetch->inv_no; ?>

                                                      </div>

                                                   </div>

                                                </div>

                                                <div class="col-lg-12">

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Date">Godown Name :</label>

                                                         <?php echo $fetch->inventory_name; ?>

                                                      </div>

                                                   </div>

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Supplier Name">Invoice Date :</label>

                                                         <?php echo $fetch->invc_dte; ?>

                                                      </div>

                                                   </div>

                                                </div>

                                                <div class="col-lg-12">

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Date">SMRN No. :</label>

                                                         <?php echo $fetch->id; ?>

                                                      </div>

                                                   </div>

                                                   <div class="col-lg-6">

                                                      <div class="form-group">

                                                         <label for="Supplier Name">SMRN Date :</label>

                                                         <?php  echo $fetch->created_on; ?>

                                                      </div>

                                                   </div>

                                                </div>

                                                <table class="table table-striped" style="table-layout: auto; width: 100%" border='2'>

                                                   <thead>

                                                      <tr style="background-color:#ed7b88;">

                                                         <th>Sl.no</th>

                                                         <th>Date</th>

                                                         <th>Message</th>                                                         

                                                         <th>By</th>

                                                      </tr>

                                                   </thead>

                                                   <tbody>

                                                      <?php

														$unq_qry = mysqli_query($con,"SELECT `unique_id` FROM `prj_smrn` WHERE `id` = ".$fetch->id);

														$unq=mysqli_fetch_object($unq_qry);															

														$nm_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `prj_smrn_updates` x,`mstr_emp` y WHERE x.`unique_id`=".$unq->unique_id." AND x.`updt_by_id`=y.`id` ");

														$k = 1;

														while ($emp_ft = mysqli_fetch_object($nm_qry))

														{ ?>

														<tr>

														   <td><?php echo $k; ?></td>

														   <td><?php echo $emp_ft->updt_dt; ?></td>

														   <td ><?php $str = $emp_ft->up_msg;

															  echo wordwrap($str, 50, "<br>\n"); ?></td>

														   <td><?php echo $emp_ft->fullname; ?></td>

														</tr>

														<?php $k++;

														} ?>														

                                                   </tbody>

                                                </table>

                                                <form name="shortsupply" method="post" id="shortsupply<?php echo $i; ?>">

                                                   <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>

                                                   <thead>	

												   <?php												  

														$mtrl_nw_qry = mysqli_query($con, "SELECT x.*,y.`material_name` FROM `prj_smrn_material_received` x,`prj_material` y,`prj_smrn` a  WHERE x.`smrn_matid`=y.`id` AND x.`unique_id` = a.`unique_id` AND a.`id` ='".$fetch->id."'") ;

															?>

														  <tr style="background-color:#ed7b88;">

															 <th>Sl. No.</th>

															 <th>Material</th>

															 <th>UOM</th>

															 <th>Qty. Dispatch</th>

															 <th>Prv. Received</th>										

															<th>Pending</th>

															 <th>Qty Received</th>

															 <th>Shot</th>

														  </tr>

                                                   </thead>                                                   

                                                   <tbody>

<?php 

                                                      $k = 1;

													  ?>												   

														<?php while($row2 = mysqli_fetch_object($mtrl_nw_qry)){

                                                      ?>

													  <input type="hidden" name="smrn_status" value="<?php echo $unq->status; ?>" />

                                                     <input type="hidden" name="id" value="<?php echo $fetch->id; ?>" />

                                                      <tr>

														   <td> <?php echo $k; ?></td>

														   <input type="hidden" name="apndnw_id[]" id="apndnw_id" value="<?php echo $row2->id; ?>">

														   <td><input type="hidden" name="smrn_matid[]" id="smrn_matid" value="<?php echo $row2->smrn_matid; ?>"><?php echo $row2->material_name; ?></td>

														   <td><input type="text" name="smrn_uom[]" id="smrn_uom" value="<?php echo $row2->smrn_uom; ?>" class="form-control" readonly></td>

														   <td><input type="text" name="smrn_qty_disp[]" id="smrn_qty_disp" value="<?php echo $row2->smrn_qty_disp; ?>" class="form-control" readonly></td>

														   <td><input type="text" name="smrn_qty_recv[]" id="smrn_qty_recv" value="<?php echo $row2->smrn_qty_prev_recv + $row2->smrn_qty_recv; ?>" class="form-control" readonly ></td>

														   <td><input type="text" name="smrn_qty_pend[]" id="smrn_qty_pend" value="<?php echo $row2->smrn_qty_disp - ($row2->smrn_qty_prev_recv + $row2->smrn_qty_recv ) ?>" class="form-control" readonly ></td>

														   <td><input type="text" name="smrn_qty_vrtl[]" id="smrn_qty_vrtl"  class="form-control" onkeyup="getValues()" autocomplete="off" <?php if($row2->smrn_qty_disp - ($row2->smrn_qty_prev_recv + $row2->smrn_qty_recv) == '0'){ echo 'readonly' ;} ?> ></td>														

														   <td><input type="text" name="shrt_excs[]" id="shrt_excs" value="<?php echo $row2->shrt_excs; ?>" class="form-control" readonly></td>

														</tr>

														<script>

														   function getValues() {  

																var obj = document.getElementsByTagName("input");

																   for(var i=0; i<obj.length; i++) {

																	   if(obj[i].name == "smrn_qty_pend[]"){ 

																		   var qty = obj[i].value;}

																		   if(obj[i].name == "smrn_qty_vrtl[]"){ 

																		   var smrn_qty_vrtl = obj[i].value;}					   

																	   if(obj[i].name == "shrt_excs[]") {

																		   var shrt = obj[i].value;

																		   if(qty >= 0  && smrn_qty_vrtl > 0){

																			 obj[i].value = qty - smrn_qty_vrtl;}

																	   else {

																											 obj[i].value = qty;

																	   }

																										 }

																								   }

																			   }

														</script>													  

															<?php $k++;}?>	

															

                                                   </tbody>                                                   

                                                </table>

												   <div class="row">

                                                   <div class="form-group col-lg-6 col-md-6">

                                                      <label>Message</label>

                                                      <textarea name="msg" id="msg" class="form-control" placeholder="Message" required></textarea>

                                                   </div>                                                   

                                                   <div class="form-group col-lg-6 col-md-6">

                                                      <input type="submit" name="sbmtsinv" value="SUBMIT" class="btn btn-success" id="sbmtsinv">

                                                   </div>

												</div>												   

												</form>												   

                                             </div>

                                          </div>

                                       </div>-->

                                 </td>

                              </tr>

								 <?php $i++;}} ?>

                           </tbody>

                        </table>                        

                        </div>

                        <!-- /.table-responsive -->

                     </div>

                     <!-- /.panel-body -->

                  </div>

                  <!-- /.panel -->

               </div>

               <!-- //Body Ends Here -->      

            </div>

            <!-- /.row -->

         </div>

         <!-- /#page-wrapper -->

         <?php require_once('../../footer.php'); ?>

      </div>

      <!-- /#wrapper -->

      <!-- Metis Menu Plugin JavaScript -->

      <script src="../../js/metisMenu.min.js"></script>

      <!-- Custom Theme JavaScript -->

      <script src="../../js/startmin.js"></script>

   </body>

</html>