<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php include('../../approvalmatrixfunction.php'); ?>

<?php
   $referrer=basename($_SERVER['HTTP_REFERER']);
   $id=$_GET['id'];
   $query = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.`enteredby`=y.`id` AND x.`id`='$id'");
   $fetch = mysqli_fetch_object($query);
   $amnt = $fetch->amount;
   $chqrfno =  $fetch->chquniqnm;
   $createdby =  $fetch->created_by;  
   $sessionid=$_SESSION['ERP_SESS_ID'];
   // $getdtls = mysqli_query($con, "SELECT * FROM `chq_rqentry` WHERE `deparment_hed`='$fetch->deparment_hed' ");
   // $ftch_depthed = mysqli_fetch_object($getdtls);
   // $dept_headapvl = $ftch_depthed->deparment_hed;
   //echo  $dept_headapvl;
   ////**********************************************/////
   $getalldtls= mysqli_query($con, "SELECT department_id, hierarchy_level  FROM `hr_employee_service_register` WHERE `department_id`='$fetch->deparment_id' and `hierarchy_level`='1' and `addnl_lst_wrking_dt`='0000-00-00' ");
   $ftchalldtls = mysqli_fetch_object($getalldtls);
   if($ftchalldtls->ref_id =='0')
   {
   $getdpthead = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$ftchalldtls->emp_name'");
   $ftchdpthead = mysqli_fetch_object($getdpthead);
   $dept_headapvl=$ftchdpthead->id; 
   //echo  $dept_headapvl;echo "<br>";
   }
   else{
   $getdpthead = mysqli_query($con, "SELECT mstr_ref_id FROM `mstr_emp` WHERE `mstr_ref_id`='$ftchalldtls->ref_id'");
   $ftchdpthead = mysqli_fetch_object($getdpthead);
   $dept_headapvl=$ftchdpthead->id;//echo "<br>";
   //echo  $dept_headapvl;echo "<br>";
   }
   
    
?>


      <?php require_once '../../new_header.php' ; ?>
   
      <div id="page-wrapper">
         <section class="top-sec">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="m-1 text-center">View Details :</h4>                
            </div>
         </div>
         <div class="row">
            <div class="col-lg-10">
               <h4 class="float-left"><b>Basic Info :-</b></h4>
            </div>
            <div class="col-lg-2">
               <div class="float-right">
                  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                  <?php if(isset($msg)){ ?>
                  <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                  <?php }else{ ?>
                  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                  <?php } ?>
            </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="panel-body p-2">
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Date : </label>
                           <?php                             
                            $date = new DateTime($fetch->entrydate);
                            echo $date->format('d-m-Y H:i:s'); // Output: dd-mm-yyyy hh:mm:ss
                            ?>
                           
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Cheque Reference Number : </label>
                           <?php echo $fetch->chquniqnm; ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Entered By : </label>
                           <?php echo $fetch->fullname; ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Purpose : </label>
                           <?php 
                              if($fetch->propstyp=='1') {
                                 echo "SUPPLY</option>";
                              }else{
                                 if($fetch->prpsnm==0) {
                                    echo "OTHERS(SPECIFY DETAILS)";
                                 }else if($fetch->prpsnm==2){  
                                    echo "Insurance";
                                 }else if($fetch->prpsnm==3){
                                    echo "Finance";
                                 }else if($fetch->prpsnm==4){  
                                    echo "New account Opening";
                                 }else if($fetch->prpsnm==5){  
                                    echo "For Unsecured Loan";
                                 }else if($fetch->prpsnm==6){  
                                    echo "DD";
                                 }else if($fetch->prpsnm==7){
                                    echo "FD";   
                                 }else if($fetch->prpsnm==8){  
                                    echo "Vendor";
                                 }else if($fetch->prpsnm==9){
                                    echo "Transporter";
                                 }else if($fetch->prpsnm==10){
                                    echo "Employee";
                                 }
                              }
                              ?>
                        </div>
                     </div>
                     <?php 
                        if($fetch->propstyp!='1'){?>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Other Purpose :</label>
                           <?php echo $fetch->prpsother; ?>
                        </div>
                     </div>
                     <?php } ?>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Party :</label>
                           <?php if($fetch->propstyp!='1'){
                              echo $fetch->prtyother;
                              }else{ 
                              $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                              $fthsplr = mysqli_fetch_object($splrqr);
                              echo $fthsplr->supplier_name;
                              } ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Organisation :</label>
                           <?php  
                              $orgisatn=$fetch->organisation;
                              if($orgisatn=='' || $orgisatn==0){
                                 echo "NA";
                              }else{
                                 $orgnm=mysqli_query($con,"SELECT * from prj_organisation where `status`='1' and id='$orgisatn'");
                                 $orgdetl=mysqli_fetch_object($orgnm);
                                 echo $orgdetl->organisation;
                              } ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Amount :</label>
                           <?php echo $fetch->amount; ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Number of Cheques :</label>
                           <?php echo $fetch->noofchq; ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Cheque Type:  </label>
                           <?php echo $fetch->chqtyp; ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Cheque Description: </label>
                           <?php echo $fetch->descrip; ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Status:  </label>
                           <?php 
                              $holdstatus=$fetch->holdstatus;
                              if($holdstatus=='1'){ ?>On Hold<?php }else{ 
                              $aprv=$fetch->aprvl_status;
                              if($aprv=='0'){ ?>Raised <?php  } 
                              if($aprv=='1'){ ?>Passed<?php  }
                              if($aprv=='2'){ ?>Approved<?php } 
                              if($aprv=='4'){ ?>Cancel<?php }
                              if($aprv=='3'){ ?>Released<?php  } } ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Department: </label>
                           <?php
                              $dprtmnt=$fetch->dprtmnt;
                              $splrqr = mysqli_query($con, "SELECT * FROM `hr_department`  where status='1' AND `id`='$dprtmnt'");
                              $fthsplr = mysqli_fetch_object($splrqr);
                              echo $fthsplr->dept_name;
                              ?>
                        </div>
                     </div>
                     <?php if($fetch->prpsnm!=1){ ?>
                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                        <label>Project: </label>
                        <?php
                        $prjnm=mysqli_query($con,"SELECT `pname` FROM prj_project WHERE id='$fetch->prjct'");
                        $prjdetl=mysqli_fetch_object($prjnm);
                        echo $prjdetl->pname;
                        ?>
                        </div>
                     </div>
                     <?php } ?>
                     <div class="col-lg-12">
                        <?php
                           if($fetch->prpsnm==1){ ?>
                           <table class="table table-bordered">
                              <tr>
                                 <th style="background-color: #85929E;color: white;">Project :</th>
                                 <th style="background-color: #85929E;color: white;">PO Number:</th>
                                 <th style="background-color: #85929E;color: white;">Amount:</th>
                              </tr>
                              <?php                     
                                 $sqlquery=mysqli_query($con,"SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='$id' and x.`project`=y.`id` ");
                                 $cnt=mysqli_num_rows($sqlquery);
                                 if($cnt>0){
                                    while($data=mysqli_fetch_object($sqlquery)){ 
                                       $ponumber = $data->pono;
                                       $sqlquery1= mysqli_query($con, "SELECT id  FROM `prj_po_order` WHERE `status`='1' AND `po_no`='".$ponumber."'");
                                       $data2=mysqli_fetch_object($sqlquery1);
                                       $poid=$data2->id;
                                 ?>
                              <tr>
                                 <td><?php  echo $data->pname; ?></td>
                                 <td class="openpomodal" data-toggle="modal" data-target="#poopenmodal"  data-poid="<?php echo $poid; ?>" style="color:#0000FF; cursor:pointer; font-size:12px">
                                    <?php  echo $data->pono; ?> 
                                 </td>   
                                 <td><?php  echo $data->totl_po_amnt; ?></td>
                              </tr>
                              <?php 
                                 }
                                 }else{ ?>
                              <tr>
                                 <th colspan="2"  class="text-center"> No Records Found...</th>
                              </tr>
                              <?php 
                                 } ?>
                           </table>
                           <?php
                              } ?>            
                     </div>
                  <!-- input here -->
                 
                </div>
               <!-- /.panel -->
                 
            </div>
            <!--// Body Ends Here -->  
            <?php
                $menuurl = 'finance/chequeProcessing/cheqrequestlist.php';
               
                $menuid = getMenuById($con,$menuurl); 
                
                $total_aprv_stage = getTotalapprovalstage($con,$menuid);
                
                $suplrdocs = mysqli_query($con,"SELECT `stage_no`,`aprvl_status`,`created_by` FROM chq_rqentry WHERE  id = '$id' ");
                $suplrdocsdata = mysqli_fetch_object($suplrdocs);
                // print_r ($suplrdocsdata);exit;
                $stage_no =  $suplrdocsdata->stage_no;
                
                $created_by = $fetch->created_by;
                
                $apval_status = $suplrdocsdata->aprvl_status; 
                $gettable = 'chq_rqentry_aprvl';
                $colfield1 = 'parent_id';
                $colfield2 = 'created_by';
                $colfield3 = 'approve_status'; 
                // $refdata1 = $foodid;
                $dept_id = getdeptid($con,$created_by);
                
                $appfirstid =  checkbutton($con,$menuid,$stage_no,$apval_status,"","",$dept_id,"",$gettable = '',$colfield1 = '',$colfield1 = '',$colfield2 = '',$colfield3 = '',$created_by);
                $approver=explode(',', $appfirstid);
                $cntapprvrs = count($approver);
            ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4 )) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php if ($cntapprvrs != 0 && $apval_status != 1 && $apval_status != 6 && $apval_status != 4) {?>
                                    <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                                    <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                                    <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                                    <?php }else if (in_array($sessionid, $approver) && $apval_status == 4 && $apval_status != 6 && $cntapprvrs != 0) { ?>
                                        <a class="btn btn-primary" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false">Release</a>
                                    <?php }?>
                                    <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <?php if ($apval_status != 4) {?>
                                    <!-- Approve -->
                                    <div class="tab-pane fade active in" id="approvel-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitApproverForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="approve_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                                        <textarea class="form-control" name="approve_rf" id="approve_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to approve it"></textarea>
                                                        <div class="error-message" id="approve_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="approve_Submit" id="approve_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Approve End -->
                                    <!-- Recheck -->
                                    <div class="tab-pane fade" id="recheck-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRecheckForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="recheck_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                                        <textarea class="form-control" name="recheck_rf" id="recheck_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to Recheck it"></textarea>
                                                        <div class="error-message" id="recheck_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="recheck_Submit" id="recheck_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Recheck End -->
                                    <!-- Hold -->
                                    <div class="tab-pane fade" id="hold-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitHoldForm">
                                            <div class="row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label>Hold Days</label>
                                                        <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                        <div class="error-message" id="hold_days_error" style="color: red; display: none;">Please enter a valid number of days.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label for="hold_rf"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                                        <textarea class="form-control" name="hold_rf" id="hold_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to Hold it"></textarea>
                                                        <div class="error-message" id="hold_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="hold_Submit" id="hold_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Hold End -->
                                <?php } else if ($apval_status == 4 ) { ?>
                                    <!-- Release Tab -->
                                    <div class="tab-pane fade active in" id="release-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitReleaseForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="release_rf"><h5 class="fw-bolder m-0">Release Reason</h5></label>
                                                        <textarea class="form-control" name="release_rf" id="release_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to Release it"></textarea>
                                                        <div class="error-message" id="release_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="release_Submit" id="release_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Release Tab End -->
                                <?php } ?>
                                <div class="tab-pane fade" id="reject-pills">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRejectForm">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Reject Reason</h5></label>
                                                    <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to Cancel it"></textarea>
                                                    <div class="error-message" id="cancel_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                <button type="button" name="reject_Submit" id="reject_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button> 
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php
                $statehistry = mysqli_query($con, "SELECT * FROM `chq_rqentry_aprvl` WHERE `parent_id` = $id ORDER BY  `id`  ASC");
                if (mysqli_num_rows($statehistry) > 0){
            ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">Approval Trail:</h5>
                    </div>
                    <div class="panel-body">
                        <div class="panel-group" id="accordion">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> <span style="color: #191970" >Status Details :</span></a>
                                    </h4>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover">
                                                    <thead>
                                                        <tr class="bg-success">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th class="text-center">Stage Remark</th>
                                                            <th class="text-center">Approval Action By</th>
                                                            <th class="text-center">Created_At</th>
                                                            <th class="text-center">Message</th>
                                                            <th class="text-center">IP Address</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            $i = 1;
                                                            while ($row = mysqli_fetch_object($statehistry)) {
                                                                $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                                $employee = mysqli_fetch_object($employeeQuery);
                                                        ?>
                                                            <tr>
                                                                <td class="text-center"><?php echo $i; ?></td>
                                                                <td class="text-center"><?php echo $row->remark; ?></td>
                                                                <td class="text-center"><?php echo $employee->fullname; ?></td>
                                                                <td class="text-center">
                                                                    <?php                             
                                                                        $date = new DateTime($fetch->created_at);
                                                                        echo $date->format('d-m-Y H:i:s'); // Output: dd-mm-yyyy hh:mm:ss
                                                                    ?>
                                                                </td>
                                                                <td class="text-center"><?php echo $row->message; ?></td>
                                                                <td class="text-center"><?php echo $row->ip_address; ?></td>
                                                            </tr>
                                                                
                                                        <?php
                                                            $i++;
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
         </div>

         
         </section>
      </div><!-- /#page-wrapper -->
      <?php require_once('../../new_footer.php'); ?>
      
<script> 
        $(document).ready(function(){
        $('#approve_Submit').on('click', function(event){
            var msg = $('#approve_rf').val();
            var aprform = $('#submitApproverForm');
            if (msg == '') {
                $('#approve_rf').css("border", "2px solid #ec1313");
                $('#approve_rf').focus();
                $('#approve_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: aprform.serialize() + "&action=approve",
                type: 'POST',
                success: function(data) {                    
                    if (data == 1) {
                        swal({
                            title: 'Cheque Request Approved',
                            text: 'Successfully Approved !',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            window.history.back();
                        });
                    }if (data == 2) {
                        swal({
                            title: 'Error Message',
                            text: 'Please try Again !',
                            type: 'error',
                            confirmButtonColor: 'red'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#reject_Submit').on('click', function(event){
            var msg = $('#cancel_rf').val();
            var rejform = $('#submitRejectForm');

            if (msg == '') {
                $('#cancel_rf').css("border", "2px solid #ec1313");
                $('#cancel_rf').focus();
                $('#cancel_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: rejform.serialize() + "&action=reject",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Cheque Request Rejected',
                            text: 'Successfully Rejected !',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#recheck_Submit').on('click', function(event){
            var msg = $('#recheck_rf').val();
            var recfrom =$('#submitRecheckForm');

            if(msg == ''){
                $('#recheck_rf').css("border", "2px solid #ec1313");
                $('#recheck_rf').focus();
                $('#recheck_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: recfrom.serialize() + "&action=recheck",
                type: 'POST',
                success: function(data){
                    // alert (data);
                    if(data == 1){
                        swal({
                            title: 'Cheque Request Recheck',
                            text: 'Successfully Rechecked!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#hold_Submit').on('click', function(event){
            var msg = $('#hold_rf').val();
            var holform = $('#submitHoldForm');
            var holdDays = $('#hold_days').val();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text("Please enter a valid number of days.").show();
                return false;
            }
            if(msg == ''){
                $('#hold_rf').css("border", "2px solid #ec1313");
                $('#hold_rf').focus();
                $('#hold_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: holform.serialize() + "&action=hold",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Cheque Request Hold',
                            text: 'Successfully Hold!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#release_Submit,.release_Submit').on('click', function(event){
            var msg = $('#release_rf').val();
            var relform = $('#submitReleaseForm');

            if(msg == ''){
                $('#release_rf').css("border", "2px solid #ec1313");
                $('#release_rf').focus();
                $('#release_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: relform.serialize() + "&action=release",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Cheque Request Release',
                            text: 'Successfully Release!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('textarea').on('input', function() {
            $(this).css("border", "");
            $(this).next('.error-message').hide();
        });
        
        $('#hold_days').on('input', function() {
            $(this).css("border", "");
            $('#hold_days_error').hide();
        });

    });

    
         $(document).ready(function(){
            ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function (result) {
            console.log(result);
            },
            onRotate: function (result) {
            console.log(result);
            },
        });
   
 });

</script>
      
<script> 
$('.openpomodal').on('click',function() {
    var poid = $(this).data("poid");
    $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/chequeProcessing/podeatilsreturn.php",
            data: { poid : poid },
            cache: false,
            beforeSend: function() {
            $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(html){
            $("#poopenmodal").find(".modal-body").empty();
            $("#poopenmodal").find(".modal-body").append(html);
        },
        });
    });
</script>
  
