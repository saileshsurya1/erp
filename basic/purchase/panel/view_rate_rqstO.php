<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
   require_once('../../new_header.php');
?>  

<title>View Rate Request Details: Suryam Group</title>
<script>
   $(document).ready(function() { 
     startclock ();
   })
</script>
<style>
   #disp th{
   text-align: center;
   }
</style>
<div id="page-wrapper">
<section class="top-sec">
<div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h5 class="alert-success fw-bolder p-3 text-center">
                        Rate Request Details
                        <span class="pull-right">
                           
                           <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-lg"></i></a>
                        </span>
                     </h5>
                  </div>
               </div>

<!-- /.row -->
<div class="row">
   <!-- Body Starts Here --> 
   
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <?php  
         $id = $_GET['id'];
         
         $ft_qry = mysqli_query($con,"SELECT x.*,y.`pname`,z.`fullname`, o.`id` as o_id, o.`organisation` FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z, `prj_organisation` o WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND y.`ptype_org`=o.`id` AND x.`id`=".$id);
         
         $fetch = mysqli_fetch_object($ft_qry);
         
         ?>
      
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Date">Project Type :</label>
               <?php 
                  $typ_t = mysqli_query($con,"SELECT prj_type as nw_id from mstr_rate_rqst_type WHERE id=".$fetch->prj_type);
                  $typ_ftch = mysqli_fetch_object($typ_t);
                    echo $typ_ftch->nw_id; ?>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Date">REQ No. :</label>
               <?php echo $fetch->req_no_rr; ?>
            </div>
         </div>
      </div>
      <div class="col-lg-12">
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Supplier Name">REQ Date :</label>
               <?php echo date("d/m/Y", strtotime($fetch->req_dte_rr)); ?>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Date">REQ By. :</label>
               <?php echo $fetch->fullname; ?>
            </div>
         </div>
      </div>
      <div class="col-lg-12">
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Date">Project Name :</label>
               <?php echo $fetch->pname; ?>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Supplier Name">Sub Project :</label>
               <?php echo $fetch->sub_prjct; ?>
            </div>
         </div>
      </div>
      <div class="col-lg-12">
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Date">Materials :</label>
               <?php echo $fetch->mtrls; ?>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Supplier Name">Supplier Name :</label>
               <?php echo $fetch->supplier; ?>
            </div>
         </div>
      </div>
      <div class="col-lg-12">
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Date">Location :</label>
               <?php echo $fetch->location; ?>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Supplier Name">Organisation :</label>
               <?php echo $fetch->organisation; ?>
            </div>
         </div>
      </div>
   
      <legend>
         <h5><b>Material Details info:-</b></h5>
      </legend>
      <div class="table-responsive">
         <table class="table table-bordered table-hover">
            <thead>
               <tr id="disp" class="bg-dark">
                  <th>Sl. No</th>
                  <th>Materials</th>
                  <th>Spec</th>
                  <th>UOM</th>
                  <th>Quantity</th>
                  <th>Rate</th>
                  <th>Amount</th>
                  <th>GST %</th>
                  <th>GST Amount</th>
                  <th>Total Amount</th>
                  <th>LPP Amount</th>
               </tr>
            </thead>
            <?php 
               $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `pur_rate_request_materials` x,`prj_material` y WHERE x.`material_id`=y.`id` AND x.`unique_id`=".$fetch->unique_id);
               
               $i = 1;
               // $fetchs = mysqli_fetch_object($sql_fetchs);
               while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?> 
            <tbody>
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $fetchs->material_name; ?></td>
                  <td><?php echo $fetchs->specfn; ?></td>
                  <td><?php echo $fetchs->uom; ?></td>
                  <td><?php echo $fetchs->qty; ?></td>
                  <td><?php echo $fetchs->rate; ?></td>
                  <td><?php echo $fetchs->amnt; ?></td>
                  <td><?php echo $fetchs->gst; ?></td>
                  <td><?php echo $fetchs->gst_amnt; ?></td>
                  <td><?php echo $fetchs->ttl_amnt; ?></td>
                  <td>
                     <?php $m_id = $fetchs->material_id;
                        //$test2 = "SELECT MAX(z.created_on),a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id'    UNION SELECT MAX(s.`created_on`),t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id' "; 
                        $mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id' ) as L  ORDER BY L.created_on DESC ");	
                        
                           $fetchp2=mysqli_fetch_object($mtrl_fetch);
                           if(isset($fetchp2->yy)){
                           $result2 = mysqli_query($con,"SELECT a.`rate` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT t.`rate` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id'");
                        
                        //$result2 = mysqli_query($con,$test2);
                        
                        if(mysqli_num_rows($result2) > 0){
                           $fetchp2=mysqli_fetch_object($result2);
                                  echo 'RS:'.$fetchp2->rate; }
                               }
                        
                                 ?>
                  </td>
               </tr>
            </tbody>
            <?php
               $i++; 
               } ?>
         </table>
      </div>
   
      <div class="col-lg-12">
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Date">Sum Total Amount :</label>
               <?php echo $fetch->sum_ttl_amnt; ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Supplier Name">Total GST Amount :</label>
               <?php echo $fetch->ttl_gst_amnt; ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Supplier Name">Final Amount :</label>
               <?php echo $fetch->final_amount; ?>
            </div>
         </div>
      </div>
      <div class="col-lg-12">
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Date">Transportation :</label>
               <?php echo $fetch->transrport; ?>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Supplier Name">Pay Terms :</label>
               <?php echo $fetch->pay_terms; ?>
            </div>
         </div>
      </div>
      <div class="col-lg-12">
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Date">Delivery Schedule :</label>
               <?php echo $fetch->dlvry_schdle; ?>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Supplier Name">Others :</label>
               <?php echo $fetch->others; ?>
            </div>
         </div>
      </div>
   
   <!-- </div> -->
   <!-- //Body Ends Here -->    	
</div>
<div class="row">
   <!-- table Design -->  
   <?php 

        $prsn_id = $_SESSION['ERP_SESS_ID'];


$result = mysqli_query($con,"SELECT  x.* FROM `mstr_rate_rqst_stg_aaprvl` x,`mstr_rate_rqst_type` y WHERE x.`unique_id`=y.`unique_id` AND y.`id`='$fetch->prj_type' AND x.`stage_nm`='$fetch->next_stage' AND x.`apprvl_emp_id`='$prsn_id'");


if(mysqli_num_rows($result) > 0){
   if($fetch->cncl_flag != '1' && $fetch->no_of_stgs !=$fetch->current_no_of_stages ) {?>
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <div class="panel panel-default">
         <div class="panel-heading clearfix p-1 bg-dark">
            <div class="pull-left">
               <div class="nav nav-pills">
                  <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approval</a>
                  <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                  <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                  
               </div>
            </div>
            
         </div>
         <!-- /.panel-heading -->
         
         <?php if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){
             $pge = '?pg=pend_aprvl';
         }?>
         
         <div class="panel-body p-1">
            <div class="tab-content p-0">
               <div class="tab-pane fade active in" id="approvel-pills">
                  <form method="post" action="pending_rate_rqst.php<?php echo $pge;?>">
                  <div class="row">
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Approver Reason</h5>
                           </label>
                           <textarea class="form-control" name="up_msg" id="up_msg" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it" rows="3"></textarea>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                        <input type="hidden" name="apprv_id" value="<?php echo $fetch->id; ?>" />
                        <input type="submit" value="Submit" class="btn btn-success mr-2 mt-4">
                     </div>
                  </div>
               </form>
               </div>
               <div class="tab-pane fade" id="recheck-pills">
                  <form method="post" action="rvise_rate_rqst.php<?php echo $pge;?>">
                  <div class="row">
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Recheck Reason</h5>
                           </label>
                           <textarea class="form-control" name="revise_rsn" id="revise_rsn" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Revise it"></textarea>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                        <input type="hidden" name="nww_id" value="<?php echo $fetch->id; ?>" />
                        <input type="submit" onClick="return confirm('Why Do You Want To Revise?');" value="Submit" class="btn btn-success mr-2 mt-4">
                     </div>
                  </div>
               </form>
               </div>
               <div class="tab-pane fade" id="reject-pills">
                  <form method="post" action="cncl_rate_rqst.php<?php echo $pge;?>">
                  <div class="row">
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Reject Reason</h5>
                           </label>
                           <textarea class="form-control" name="cancel_rsn" id="cancel_rsn" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                        <input type="hidden" name="nw_id" value="<?php echo $fetch->id; ?>" />
                        <input type="submit" onClick="return confirm('Why Do You Want To Cancel?');" value="Submit" class="btn btn-success mr-2 mt-4">
                     </div>
                  </div>
               </form>
               </div>
               
                
            </div>
         </div>
         <!-- /.panel-body -->

      </div>
   </div>
   <?php }

        }?>
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <div class="panel panel-default">
         <div class="panel-heading bg-dark">
            <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
         </div>
         <!-- /.panel-heading -->
         <div class="panel-body">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="table-responsive">
                  <table class="table table-striped table-bordered table-hover">
                     <thead>
                        <tr class="bg-success">
                           <th style="width: 73px;">Sl.NO</th>
                           <th>Status</th>
                           <th>By</th>
                           <th>Date</th>
                           <th>Message</th>
                           <th>Device ID</th>
                           <th>IP Address</th>
                        </tr>
                     </thead>
                     <tbody>
                        
                        <?php

 $sql_fetchm = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `pur_rate_request_apprvl` x,`mstr_emp` y WHERE x.`approved_by`=y.`id` AND x.`rate_req_id`='$id' ");



    $j = 1;

  while($show = mysqli_fetch_object($sql_fetchm)){

 ?>
                        <tr>
                           <td><?php echo $j; ?></td>
                           <td class="fw-bolder"><?php echo $show->stage_name; ?></td>
                           <td><?php echo $show->fullname; ?></td>
                           <td><?php echo date('d/m/Y h:i A', strtotime($show->created_on)); ?></td>
                           <td><?php echo $show->dtls_msg; ?></td>
                           <td></td>
                           <td><?php echo $show->ip_address; ?></td>
                        </tr>
                        <?php $j++; } ?>
                     </tbody>
                  </table>
               </div>
            </div>            
         </div>
      </div>
   </div>
   <!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>