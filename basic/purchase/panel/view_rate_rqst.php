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
      
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Date">Project Type :</label>
               <?php 
                  $typ_t = mysqli_query($con,"SELECT prj_type as nw_id from mstr_rate_rqst_type WHERE id=".$fetch->prj_type);
                  $typ_ftch = mysqli_fetch_object($typ_t);
                    echo $typ_ftch->nw_id; ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Date">REQ No. :</label>
               <?php echo $fetch->req_no_rr; ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Supplier Name">REQ Date :</label>
               <?php echo date("d/m/Y", strtotime($fetch->req_dte_rr)); ?>
            </div>
         </div>
      </div>
      <div class="col-lg-12">         
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Date">REQ By. :</label>
               <?php echo $fetch->fullname; ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Date">Project Name :</label>
               <?php echo $fetch->pname; ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Supplier Name">Sub Project :</label>
               <?php 
                $get_sub = mysqli_query($con,"SELECT 
                    CASE 
                        WHEN sub_prjct REGEXP '^[0-9]+$' THEN prj_subproject.spname 
                        ELSE sub_prjct 
                    END AS getsub
                FROM pur_rate_request
                LEFT JOIN prj_subproject 
                    ON pur_rate_request.sub_prjct = prj_subproject.id
                WHERE pur_rate_request.sub_prjct = '$fetch->sub_prjct'");
                
                $getsubres =  mysqli_fetch_object($get_sub);
               
               echo $getsubres->getsub; ?>
            </div>
         </div>
      </div>
      <div class="col-lg-12">
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Date">Materials :</label>
               <?php echo $fetch->mtrls; ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Supplier Name">Supplier Name :</label>
               <?php   
               $get_sup = mysqli_query($con,"SELECT 
                    CASE 
                        WHEN supplier REGEXP '^[0-9]+$' THEN pur_supplier.supplier_name 
                        ELSE supplier 
                    END AS getsup
                FROM pur_rate_request
                LEFT JOIN pur_supplier 
                    ON pur_rate_request.supplier = pur_supplier.id
                WHERE pur_rate_request.supplier = '$fetch->supplier'");
                
                $getsupres =  mysqli_fetch_object($get_sup);  ?>
               <?php echo $getsupres->getsup; ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Date">Location :</label>
               <?php echo $fetch->location; ?>
            </div>
         </div>
         
      </div>
      <div class="col-lg-12">
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Supplier Name">Organisation :</label>
               <?php echo $fetch->organisation; ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Supplier Name">Purchase Meet No. :</label>
               <?php echo $fetch->pur_meet_no; ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Supplier Name">Purchase Meet Serial No. :</label>
               <?php echo $fetch->pur_meet_sl_no; ?>
            </div>
         </div>
        
         
      </div>
      <div class="col-lg-12">
         
          <div class="col-lg-4">
            <div class="form-group">
               <label for="Supplier Name">Purchase Meet Date :</label>
               <?php echo date("d/m/Y", strtotime($fetch->pur_meet_dt)); ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="form-group">
               <label for="Supplier Name">Currency :</label>
               <?php echo $fetch->currency; ?>
            </div>
         </div>
      </div>
      <div class="col-lg-12">
         <div class="col-lg-4">
                           <label for="Supplier Name">Whatsapp Chat Attachment :</label>
                           <?php $doc_load = mysqli_query($con, "SELECT `chat_attach` FROM `prj_rate_rqst_chat` WHERE `rate_req_id` = '$id'");

                           while ($doc_ft = mysqli_fetch_object($doc_load)) {                                
                              if ($doc_ft->chat_attach != '') { ?>
                                <br /><a href="uploads/quote_chat_document/<?php echo $doc_ft->chat_attach; ?>" target="blank"><?php echo $doc_ft->chat_attach; ?></a>                                 
                           <?php }                              
                           } ?>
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
                  <th>LPP</th>
                  <th>LOWPP</th>
                  <th>HPP</th>
                  <th>Rate</th>
                  <th>Amount</th>
                  <th>GST %</th>
                  <th>GST Amount</th>
                  <th>Total Amount</th>
                  <th>Loss against LPP</th>
                  <th>Loss against HPP</th>
               </tr>
            </thead>
            <?php 
               $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name`,y.id as material_id FROM `pur_rate_request_materials` x,`prj_material` y WHERE x.`material_id`=y.`id` AND x.`unique_id`=".$fetch->unique_id);
               
               $i = 1;
               // $fetchs = mysqli_fetch_object($sql_fetchs);
               while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?> 
            <tbody>
               <tr>
                  <td><?php echo $i; ?></td>
                  <td class="openjobordermodal" data-toggle="modal" data-target="#joborderopenmodal"  data-id="<?php echo 
                               $fetchs->material_id; ?>" style="color:#0000FF; cursor:pointer; font-size:10px;font-weight: 600;">
                                  <?php echo $fetchs->material_name; ?>
                                    </td>
                  <!--<td><?php //echo $fetchs->material_name; ?></td>-->
                  <td><?php echo $fetchs->specfn; ?></td>
                  <td><?php echo $fetchs->uom; ?></td>
                  <td><?php echo $fetchs->qty; ?></td>
                  <td>
                                 <?php
                                 $m_id = $fetchs->material_id;

                                 $test2 = "SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id' ) as L  ORDER BY L.created_on DESC ";

                                 $result2 = mysqli_query($con, $test2);

                                 $lpp_item = 0;

                                 if ($rw = mysqli_num_rows($result2) > 0) {

                                    $fetchp2 = mysqli_fetch_object($result2);

                                    if ($fetchp2->yy != '') {

                                       $rate_ft = mysqli_query($con, "SELECT a.`rate`, z.`supl_name` AS spl_nm FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT t.`rate`, s.`supplier` AS spl_nm FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id'");

                                       if ($rww = mysqli_num_rows($rate_ft) > 0) {



                                          $rt = mysqli_fetch_object($rate_ft);

                                          $lpp_item = $rt->rate * $fetchs->qty;

                                          $rate_values[] = $rt->rate;

                                          echo  '<a class="openhpplppmodal text-info" data-toggle="modal" data-target="#hpplppopenmodal"  data-id="'.$fetchs->material_id.'" data-type="type1" style="cursor:pointer; text-decoration: underline;">'.$rt->rate . '<br />' . $rt->spl_nm.'</a>';
                                       }
                                    }
                                 } ?>
                              </td>
                              <td>

                              <?php
                                $m_id = $fetchs->material_id;
                            
                                $rate_ft = mysqli_query($con, "
                                    SELECT MIN(L.rate) as yy, L.rate, L.spl_nm 
                                    FROM (
                                        SELECT a.rate, z.supl_name AS spl_nm
                                        FROM prj_cs_approval x
                                        JOIN prj_cs_approval_msg y ON x.rfq_no = y.rfq_no
                                        JOIN prj_cs_quotation z ON z.quote_no = y.quote_no
                                        JOIN prj_cs_quotation_material a ON z.unique_id = a.unique_id
                                        WHERE y.cs_status = '4' AND a.matid = '$m_id'
                            
                                        UNION
                            
                                        SELECT t.rate, s.supplier AS spl_nm
                                        FROM pur_rate_request s
                                        JOIN pur_rate_request_materials t ON s.unique_id = t.unique_id
                                        WHERE s.no_of_stgs = s.current_no_of_stages 
                                          AND s.status = '1' 
                                          AND t.material_id = '$m_id'
                                    ) AS L
                                    ORDER BY L.rate DESC
                                ");
                            
                                // Correct the variable name for the result
                                if (mysqli_num_rows($rate_ft) > 0) {
                                    $rts = mysqli_fetch_object($rate_ft);
                            
                                    // Calculate the lpp_items
                                    //$lpp_items = $rts->yy * $fetchs->qty;

                                    echo '<a class="openhpplppmodal text-info" data-toggle="modal" data-target="#hpplppopenmodal"  data-id="'.$fetchs->material_id.'" data-type="type2" style="cursor:pointer; text-decoration: underline;">'.$rts->yy.'</a>';                            
                                    
                                } else {
                                    echo "No rate available"; // Show a message if no results
                                }
                              ?>
                            </td>
                              <td> 
                              <?php
                                $m_id = $fetchs->material_id;
                                $rate_ft = mysqli_query($con, "
                                    SELECT MAX(L.rate) as yy, L.rate, L.spl_nm 
                                    FROM (
                                        SELECT a.rate, z.supl_name AS spl_nm
                                        FROM prj_cs_approval x
                                        JOIN prj_cs_approval_msg y ON x.rfq_no = y.rfq_no
                                        JOIN prj_cs_quotation z ON z.quote_no = y.quote_no
                                        JOIN prj_cs_quotation_material a ON z.unique_id = a.unique_id
                                        WHERE y.cs_status = '4' AND a.matid = '$m_id'
                            
                                        UNION
                            
                                        SELECT t.rate, s.supplier AS spl_nm
                                        FROM pur_rate_request s
                                        JOIN pur_rate_request_materials t ON s.unique_id = t.unique_id
                                        WHERE s.no_of_stgs = s.current_no_of_stages 
                                          AND s.status = '1' 
                                          AND t.material_id = '$m_id'
                                    ) AS L
                                    ORDER BY L.rate DESC
                                ");
                            
                                // Correct the variable name for the result
                                if (mysqli_num_rows($rate_ft) > 0) {
                                    $rts = mysqli_fetch_object($rate_ft);
                            
                                    // Calculate the lpp_items
                                    $lpp_items = $rts->rate * $fetchs->qty;
                            
                                    // Display the rate and supplier name
                                    echo '<a class="openhpplppmodal text-info" data-toggle="modal" data-target="#hpplppopenmodal"  data-id="'.$fetchs->material_id.'" data-type="type3" style="cursor:pointer; text-decoration: underline;">'.$rts->yy.'</a>';
                                } else {
                                    echo "No rate available"; // Show a message if no results
                                }
                              ?>
                            </td>
                  <td><?php echo $fetchs->rate; ?></td>
                  <td><?php echo $fetchs->amnt; ?></td>
                  <td><?php echo $fetchs->gst; ?></td>
                  <td><?php echo $fetchs->gst_amnt; ?></td>
                  <td><?php echo $fetchs->ttl_amnt; ?></td>
                  <td style="background: #cfd8dc;">
                                 <?php
                                 
                                 if ($lpp_item != 0) {

                                    //$totl_lpp_item = (float)$totl_lpp_item + ((float)$lpp_item - (float)$fetchs->amnt);

                                    echo "<b>RS. </b>" . number_format($lpp_item - $fetchs->amnt, 2);
                                 }

                                 ?>
                              </td>
                              <td style="background: #a7ffeb;">
                                  <?php
                                 if ($lpp_items != 0) {

                                    //$totl_hpp_item = (float)$totl_hpp_item + ((float)$lpp_items - (float)$fetchs->amnt);

                                    echo "<b>RS. </b>" . number_format($lpp_items - $fetchs->amnt, 2);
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
      <div class="col-lg-12">
         <div class="col-lg-6">
            <div class="form-group">
               <label for="Date">Remark :</label>
               <?php echo $fetch->remark; ?>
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
         <?php if(isset($_GET['pg'])=='pend_aprvl' && isset($_GET['pg'])){
             $pge = '?pg=pend_aprvl';
         } else{
            $pge ='';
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
    <div class="modal fade" id="joborderopenmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true" >&times;</button>
                  <h4 class="modal-title">Material Details</h4>
               </div>
               <div class="modal-body jobodermodal">
                  <div class="loader">
                     Your request is processing.....please wait
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
               </div>
            </div>
            <!-- /.modal-content -->
         </div>
         <!-- /.modal-dialog -->
      </div>
      <div class="modal fade" id="hpplppopenmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title">Material Details</h4>
               </div>
               <div class="modal-body hpplppmodal">
                  <div class="loader">
                     Your request is processing.....please wait
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
               </div>
            </div>
            <!-- /.modal-content -->
         </div>
         <!-- /.modal-dialog -->
      </div>
   <script>

            
            $('.openjobordermodal').on('click',function() {
               var mid = $(this).data("id");

            //alert(mid);
                $.ajax({
                     type: 'POST',
                     url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_material_details.php",
                     data: { mid : mid },
                     cache: false,
                     beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                     },
                     success: function(html){
                       $("#joborderopenmodal").find(".jobodermodal").empty();
                       $("#joborderopenmodal").find(".jobodermodal").append(html);
                    },
                 });
            });
            $('.openhpplppmodal').on('click',function() {
               var mid = $(this).data("id");
               var type = $(this).data('type');
            //alert(mid);
             if(type === 'type1') {
                $.ajax({
                     type: 'POST',
                     url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_lpphpp_mat_dtls.php",
                     data: { mid : mid ,type:type},
                     cache: false,
                     beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                     },
                     success: function(html){
                       $("#hpplppopenmodal").find(".hpplppmodal").empty();
                       $("#hpplppopenmodal").find(".hpplppmodal").append(html);
                    },
                 });
             }if(type === 'type2') {
                $.ajax({
                     type: 'POST',
                     url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_lpphpp_mat_dtls.php",
                     data: { mid : mid,type:type },
                     cache: false,
                     beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                     },
                     success: function(html){
                       $("#hpplppopenmodal").find(".hpplppmodal").empty();
                       $("#hpplppopenmodal").find(".hpplppmodal").append(html);
                    },
                 });
             }if(type === 'type3') {
                $.ajax({
                     type: 'POST',
                     url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_lpphpp_mat_dtls.php",
                     data: { mid : mid,type:type },
                     cache: false,
                     beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                     },
                     success: function(html){
                       $("#hpplppopenmodal").find(".hpplppmodal").empty();
                       $("#hpplppopenmodal").find(".hpplppmodal").append(html);
                    },
                 });
             }
            });
            $('.openratemodal').on('click', function() {
                var midData = $(this).data("id").toString().split('-'); 
                var mid = midData[0];   
                var suplName = midData[1]; 
                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_rate_dtls.php",
                    data: { mid: mid, supl_name: suplName }, 
                    cache: false,
                    beforeSend: function() {
                        $('.loader').show(); 
                    },
                    success: function(html) {
                        $("#rateopenmodal").find(".ratemodal").empty();
                        $("#rateopenmodal").find(".ratemodal").append(html);
                    },
                    complete: function() {
                        $('.loader').hide();
                    }
                });
            });
                                
                             
$('.opencompmodal').on('change', function () {
    if ($(this).is(':checked')) { // Check if the checkbox is checked
        var mid = $(this).data("id");
    var l1quo = <?php echo json_encode($l1quo); ?>; // Use json_encode for safe JS usage
    
        // Perform AJAX request (if applicable)
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_comp.php",
            data: { mid: mid, l1quo: l1quo }, 
            cache: false,
            beforeSend: function () {
                $('.loader').show();
            },
            success: function (html) {
                $("#compopenmodal .compmodal").empty();
                $("#compopenmodal .compmodal").append(html);
            },
            complete: function () {
                $('.loader').hide();
            }
        });

        // Show the modal
        $('#compopenmodal').modal({
            backdrop: 'static', // Prevents closing by clicking outside
            keyboard: false     // Prevents closing with 'Esc' key
        });
    }
});


     $('.openmsgmodal').on('click',function() {
               var mid = $(this).find('input[type="hidden"]').val();
              
               //alert(mid);
                $.ajax({
                     type: 'POST',
                     url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_msg.php",
                     data: { mid : mid },
                     cache: false,
                     beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                     },
                     success: function(html){
                       $("#msgopenmodal").find(".msgpmodal").empty();
                       $("#msgopenmodal").find(".msgpmodal").append(html);
                    },
                 });
            });

        </script>
   <!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>