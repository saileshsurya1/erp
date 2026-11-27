<!--
   ::Page Nomenclature::
   # Module Name: HR - ARREAR
   # Page Name:  Arrear Rquest (vwarrearpayment.php)
   # About Page: This page is used arrear payment view.
   # Creation By: Subhankar Tripathy
   # Creation Date: 
   # Modification By:    ---/.Not Yet./---
   # Modification Date: ---/.Not Yet./---
   # Linked Page(s):
   # Database Tables:
   -->
<?php require_once('../../config.php'); ?>
<?php require_once '../../new_header.php' ?>
<?php  include('../attendance_function.php'); ?>
<?php include('../../workflownotif.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
		<!--  Data tables end// -->
<script>
            $(document).ready(function() { 
            $('#all_request_table').DataTable();
          })
</script>
<?php
$id = $_GET['id'];
$view_data = mysqli_query($con, "SELECT * FROM `hr_arrear_salary_mstr` WHERE `id`='$id'");
$arrear = mysqli_fetch_object($view_data);
?>

    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
                  <h4 class="">View Page Arrear Payment Request</h4>
              </div>
              <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                 <div class="list_icon text-right mt-1">
                     <a onClick="javascript:history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                   </div>
              </div>
           </div>
           <div class="row">
         
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                   <h5 class="fw-bolder border-bottom">Basic:</h5>
                   <form name="form" method="post" class="forms-sample">
                      <div class="form-row mt-1">
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">Request Date : </label>
                               <?php $new_date_created_on = date('d-m-y g:i A', strtotime($arrear->created_on)); echo $new_date_created_on ?>                         
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">Request By : </label>
                               <?php  $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$arrear->created_by'");
                                                   $empdtls = mysqli_fetch_object($empdetails); echo $empdtls->fullname;?>                          
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Organisation : </label>
                                <?php 
                                $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$arrear->org'");
                                       $ftporg= mysqli_fetch_object($orgp);                                      
                                       echo ($ftporg->organisation == 0 )? 'NA' :$ftporg->organisation;
                                ?>                          
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">Request Number : </label>
                                ARR_ATT<?php echo $arrear->year;?>/<?php echo $arrear->month;?>/<?php echo $id;?>                     
                            </div>
                         </div>
                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Year : </label>
                               <?php echo $arrear->year;?>                          
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="date">Month : </label>
                               <?php echo date("F", mktime(null, null, null, $arrear->month)) ;?>                         
                            </div>
                         </div>
                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="customer_id">Status : </label>
                               <?php
                                if($arrear->status == 1){echo "Approved";}else if($arrear->status == 2 || $arrear->status == 0){ echo "Pending For Approve";}else if($arrear->status == 4){echo "Hold";}else if($arrear->status == 6){echo "Reject";}else if($arrear->status == 3){echo "Recheck";}
                                                ?>                           
                            </div>
                         </div>
                      </div>
                   </form>
                </div>
              <!-- table Design -->  
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="all_request_table">
                       <thead class="bg-dark">
                          <tr>                  <th scope="col">Sl. No</th>                            
                            <th scope="col">EMPLOYEE NAME</th>
                            <th scope="col">EMP ID</th>
                            <th scope="col">ORGANISATION</th>
                            <th scope="col">LOCATION</th>
                            <th scope="col">DEPARTMENT</th>
                            <th scope="col">CONSOL</th>
                            <th scope="col">PF</th>
                            <th scope="col">ESI</th>
                            <th scope="col">CTC</th>
                            <!--<th scope="col">PAY DAYS</th>-->
                            <th scope="col">ARREAR PAY DAYS</th>
                            <th scope="col">CTC PAY</th>
                            <th scope="col">BASIC</th>
                            <th scope="col">HRA</th>
                            <th scope="col">CA</th>
                            <th scope="col">MA</th>
                            <th scope="col">SP</th>
                            <!--<th scope="col">FOODING</th>-->
                            <th scope="col">GROSS</th>
                            <th scope="col">ESI EMYE</th>
                            <th scope="col">EPF EMYE</th>
                            <th scope="col">ESI EMPR</th>
                            <th scope="col">EPF EMPR</th>
                            <th scope="col">S. ADV</th>
                            <th scope="col">L. ADV</th>
                            <th scope="col">AST FIN</th>
                            <th scope="col">NET</th> 
                          </tr>
                       </thead>
                       <tbody>
                            <?php
                                        $query = mysqli_query($con , "SELECT * FROM hr_arrear_salary_detail WHERE arrear_salary_id = '$id' ORDER BY `id` DESC");
										$i=1;
									    while($fetch=mysqli_fetch_object($query)){
									        ?>
                          <tr>
                            <td><?php echo $i;?></td> 
                            <td><?php  $emp = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->emp_id'");
                                                   $empn = mysqli_fetch_object($emp); echo $empn->fullname;?></td>
                                                   <td><?php  $emp_no = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `emp_name`='$fetch->emp_id'");
                                                   $empno = mysqli_fetch_object($emp_no); echo $empno->employee_id;?></td>
                                                   <td><?php  $emp_org = mysqli_query($con, "SELECT * FROM `hr_assignment_promotion_archive` WHERE `employee_name`='$fetch->emp_id'");
                                                   $emporg = mysqli_fetch_object($emp_org); 
                                                   $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$emporg->org_nm'");
                                                      $ftporg= mysqli_fetch_object($orgp);                                      
                                                       echo $ftporg->organisation;
                                                   ?></td>
                                                   <td><?php  
                                                   
                                        $locp= mysqli_query($con, "SELECT `lname`,`loc_type` FROM `hr_location` WHERE `id`='$emporg->location'");
                                        $ftploc= mysqli_fetch_object($locp);                                      
                                        echo $ftploc->lname; 
                                                   ?></td>
                                                   <td>
                                                    <?php 
                                        $deptp= mysqli_query($con, "SELECT dept_name FROM `hr_department` WHERE `id`='$emporg->deparment_id'");
                                        $ftpdept= mysqli_fetch_object($deptp);                                      
                                        echo $ftpdept->dept_name; 
                                    ?>
                                  </td> 
                                  <td><?php echo $fetch->consol;?></td>
                                   <td>
                                    <?php if ($fetch->consol=='No' || $fetch->consol=='n/a') { 
                                      echo 'Yes'; 
                                      } else {
                                      echo 'No';
                                      }
                                    ?>
                                  </td>
                                   <td>
                                    <?php echo $fetch->esi ? $fetch->esi : NA;
                                    ?>
                                  </td>
                                  <td><?php echo $fetch->ctc;?></td>
                                  <td><?php echo $fetch->arrear_days?></td>
                                  <td><?php echo $fetch->ctc_pay?></td>
                                  <td><?php echo $fetch->basic?></td>
                                   <td><?php echo $fetch->hra?></td>
                                  <td><?php echo $fetch->ca?></td>
                                  <td><?php echo $fetch->ma?></td>
                                  <td><?php echo $fetch->sp?></td>
                                  <td><?php echo $fetch->gross?></td>
                                  <td><?php echo $fetch->esiemye?></td>
                                  <td><?php echo $fetch->epf?></td>
                                  <td><?php echo $fetch->esiempr?></td>
                                  <td><?php echo $fetch->epfempr?></td>
                                  <td><?php echo $fetch->sadv?></td>
                                  <td><?php echo $fetch->ladv?></td>
                                  <td><?php echo $fetch->ast?></td>
                                  <td><?php echo $fetch->net?></td>
                                  
                          </tr>
                         <?php $i++; } ?>
                    </table>
</div>
         
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                      <div class="form-row mt-1">
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">No of Employees : </label>
                               <?php 
                               $arrear_apply = mysqli_query($con , "SELECT * FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$id'");
                                                $no_arrear = mysqli_num_rows($arrear_apply);
                                                echo $no_arrear;
                               ?>                        
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Total Gross Salary : </label>
                                  <?php
                                  $arrear_gross = mysqli_query($con , "SELECT SUM(gross) as gross FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$id'");
                                                 $gross=mysqli_fetch_object($arrear_gross);
                                                 echo $gross->gross;
                                  ?>                     
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">Total EPF : </label>
                                  <?php
                                  $arrear_epf = mysqli_query($con , "SELECT SUM(epf) as epf FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$id'");
                                                 $epf=mysqli_fetch_object($arrear_epf);
                                                 echo $epf->epf;
                                  ?>               
                            </div>
                         </div>
                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Total ESI : </label>
                                  <?php
                                  $arrear_esi1 = mysqli_query($con , "SELECT SUM(esiemye) as esiemye FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$id'");
                                                 $esi1=mysqli_fetch_object($arrear_esi1);
                                                 $arrear_esi2 = mysqli_query($con , "SELECT SUM(esiempr) as esiempr FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$id'");
                                                 $esi2=mysqli_fetch_object($arrear_esi2);
                                                 echo $esi= $esi1->esiemye + $esi2->esiempr;
                                  ?>                      
                            </div>
                         </div>
                         <!--<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">-->
                         <!--   <div class="form-group">-->
                         <!--      <label for="date">Total Deduction : </label>-->
                               <?php
                                // $arrear_sadv = mysqli_query($con , "SELECT SUM(sadv) as sadv FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$id'");
                                //                  $sadv=mysqli_fetch_object($arrear_sadv);
                                //                  $arrear_ladv = mysqli_query($con , "SELECT SUM(ladv) as ladv FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$id'");
                                //                  $ladv=mysqli_fetch_object($arrear_ladv);
                                //                  $arrear_dection = mysqli_query($con , "SELECT SUM(dection) as dection FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$id'");
                                //                  $d=mysqli_fetch_object($arrear_dection);
                                //                  echo $dedaction= $sadv->sadv + $ladv->ladv + $d->dection;
                               ?>                         
                         <!--   </div>-->
                         <!--</div>-->
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Total Net : </label>
                                   <?php
                                   $arrear_net = mysqli_query($con , "SELECT SUM(net) as net FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$id'");
                                                 $net=mysqli_fetch_object($arrear_net);
                                                 echo $net->net;
                                   ?>                     
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="customer_id">Remarks  : </label>
                               <?php echo $arrear->remarks;?>                           
                            </div>
                         </div>
                      </div>
                 </div>
              </div>
            
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                      <div class="panel-heading bg-dark">
                          <h5 class="fw-bolder m-0">Approver Action Message:</h5>
                      </div>
                      <div class="panel-body">
                          <div class="panel-group" id="accordion">
                              <div class="panel panel-default">
                                  <div class="panel-heading">
                                      <h4 class="panel-title">
                                          <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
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
                                                            <th>Status</th>
                                                            <th>By</th>
                                                            <th>Date</th>
                                                            <th>Message</th>
                                                         </tr>
                                                      </thead>
                                                      <tbody>
                                                          <?php
                                                          $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_salary_msg WHERE arrear_salary_id = '$id' ORDER BY `id` DESC");
                    										$i=1;
                    									    while($fatch=mysqli_fetch_object($query_action)){
									                        ?>
                                                         <tr>
                                                            <td><?php echo $i;?></td>
                                                            <td class="text-warning2 fw-bolder"><?php if(($fatch->status) == 2 || ($fatch->status) == 0){
                                                            echo "Approved";
                                                            }else if($fatch->status == 4){ echo "Hold";
                                                            }else if($fatch->status == 6){ echo "Reject";
                                                            }else if($fatch->status == 3){ echo "Recheck Request";
                                                            }?></td>
                                                            <td><?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->message_by'");
                                                                $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                            <td><?php $new_date_created_on = date('d-m-y g:i A', strtotime($fatch->created_on)); echo $new_date_created_on ?></td>
                                                            <td><?php echo $fatch->message;?></td>
                                                         </tr>
                                                         <?php $i++; } ?>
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
               
                  <!-- /.panel-heading -->
                               <?php
                            $url = 'hr/arrear/mngarrearpayment.php';
                            $menuid = getMenuById($con,$url);
                            $stage = $arrear->stage_no;
                            $status = $arrear->status;
                            $action_button_show = checkbutton($con,$menuid,$stage,$status);
                            $empdtls = explode(',',$action_button_show);
                            if($status != '4' && $status != '3' && in_array($sessionid, $empdtls)){
                                ?>
                                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                  <div class="panel-heading clearfix p-1 bg-dark">
                      <div class="pull-left">
                           <div class="nav nav-pills">
                              <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approvel</a>
                              <!--<a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>-->
                              <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                              <!--<a class="btn btn-primary" href="#query-pills" role="button" data-toggle="tab" aria-expanded="false">query</a>-->
                              <!--<a class="btn btn-primary2" href="#audit-pills" role="button" data-toggle="tab" aria-expanded="false">Audit</a>-->
                              <!--<a class="btn btn-secondary" href="#objecter-pills" role="button" data-toggle="tab" aria-expanded="false">Object</a>-->
                              <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                              <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                           </div>
                     </div>
                  </div>
                  <!-- /.panel-heading -->
                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="approvel-pills">
                           <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                    <textarea class="form-control" name="cancel_rf" id="reqaprvlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="button" onclick="actionfunction('approved','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                        </div>
                     
                        <div class="tab-pane fade" id="reject-pills">
                           <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Reject Reason</h5></label>
                                    <textarea class="form-control" name="cancel_rf" id="reqrejlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="button"  onclick="actionfunction('reject','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                        </div>
                       
                     
                      
                        <div class="tab-pane fade" id="hold-pills">
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                    <label for="cancel_rf">Hold Message</label>
                                    <textarea class="form-control" name="cancel_rf" id="reqholdlmsg" rows="3" style="resize: none;" required="" placeholder="Message"></textarea>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <input type="button" onclick="actionfunction('hold','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>

                       <!--   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">-->
                           <!--      <div class="form-group">-->
                                    
                           <!--         <textarea class="form-control" id="reqaprvlmsg" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" required="" placeholder="Remarks"></textarea>-->
                           <!--      </div>-->
                           <!--      <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>-->
                           <!--   </div>-->
                           <!--    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">-->
                           <!--   <button class="btn btn-success" onclick="actionfunction('approved','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')">Approvel</button>-->
                              <!--<button class="btn btn-info" onclick="actionfunction('recheck','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')">Recheck</button>-->
                           <!--   <button class="btn btn-warning" onclick="actionfunction('hold','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')">Hold</button>-->
                           <!--   <button class="btn btn-danger"  onclick="actionfunction('reject','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')">Reject</button>-->
                           <!--   </div>-->
                           <!--</div>-->
                           
                           <?php } else if($status == '4' && $status != '3' && in_array($sessionid, $empdtls)){?>
                           
                           
                           
                                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                  <div class="panel-heading clearfix p-1 bg-dark">
                      <div class="pull-left">
                           <div class="nav nav-pills">
                              <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approvel & Release</a>
                              <!--<a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>-->
                              <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                              <!--<a class="btn btn-primary" href="#query-pills" role="button" data-toggle="tab" aria-expanded="false">query</a>-->
                              <!--<a class="btn btn-primary2" href="#audit-pills" role="button" data-toggle="tab" aria-expanded="false">Audit</a>-->
                              <!--<a class="btn btn-secondary" href="#objecter-pills" role="button" data-toggle="tab" aria-expanded="false">Object</a>-->
                              <!--<a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>-->
                              <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                           </div>
                     </div>
                  </div>
                  <!-- /.panel-heading -->
                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="approvel-pills">
                           <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                    <textarea class="form-control" name="cancel_rf" id="reqaprvlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="button" onclick="actionfunction('approved','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                        </div>
                     
                        <div class="tab-pane fade" id="reject-pills">
                           <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Reject Reason</h5></label>
                                    <textarea class="form-control" name="cancel_rf" id="reqrejlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="button"  onclick="actionfunction('reject','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>

                           
                           
                           
                           <!--   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">-->
                           <!--      <div class="form-group">-->
                           <!--         <textarea class="form-control" id="reqaprvlmsg" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" required="" placeholder="Remarks"></textarea>-->
                           <!--      </div>-->
                           <!--      <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>-->
                           <!--   </div>-->
                           <!--    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">-->
                           <!--    <button class="btn btn-success" onclick="actionfunction('approved','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')" role="button" data-toggle="tab" aria-expanded="false">Approvel</button>-->
                              <!--<button class="btn btn-info" onclick="actionfunction('recheck','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')">Recheck</button>-->
                           <!--   <button class="btn btn-danger" onclick="actionfunction('reject','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')" role="button" data-toggle="tab" aria-expanded="false">Reject</button>-->
                           <!--   </div>-->
                           <!--</div>-->
                           <?php } ?>
                        </div>
                      
                  <!-- /.panel-body -->
               </div>
              </div>
              </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

  <!--  <div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
     <div class="modal-dialog">
       <div class="modal-content">              
         <div class="modal-body">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
           <img src="" class="imagepreview" style="width: 100%;" >
         </div>
       </div>
     </div>
   </div> -->
  <script>
   // Form Validation
          function actionfunction(action,id,stageno,status,menuid){
              if (confirm(action) == true) {
                  if(action == 'approved'){
              var reqaprvlmsg = $("#reqaprvlmsg").val();
              if(reqaprvlmsg =='') {
                $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                $('#reqaprvlmsg').css("border","1px solid #ec1313");
                $('#reqaprvlmsg').focus();
                return false;
              }else{
                  $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/hr/arrear/arrearpaymentapprovalajax.php",
                    data: {
                         'reqaprvlmsg': reqaprvlmsg,
                         'id': id,
                         'action': action,
                         'status':status,
                         'stageno':stageno,
                         'menuid':menuid
                    },
                    type: 'POST',
                    success: function(data) {
                                window.location.href = "<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrearpayment.php";
                             }
                          });
                      }
                  }else if(action == 'reject'){
                       var reqaprvlmsg = $("#reqrejlmsg").val();
              if(reqaprvlmsg =='') {
                $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                $('#reqrejlmsg').css("border","1px solid #ec1313");
                $('#reqrejlmsg').focus();
                return false;
              }else{
                  $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/hr/arrear/arrearpaymentapprovalajax.php",
                    data: {
                         'reqaprvlmsg': reqaprvlmsg,
                         'id': id,
                         'action': action,
                         'status':status,
                         'stageno':stageno,
                         'menuid':menuid
                    },
                    type: 'POST',
                    success: function(data) {
                                window.location.href = "<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrearpayment.php";
                             }
                          });
                      }
                  }else if(action == 'hold'){
                     var reqaprvlmsg = $("#reqholdlmsg").val();
              if(reqaprvlmsg =='') {
                $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                $('#reqholdlmsg').css("border","1px solid #ec1313");
                $('#reqholdlmsg').focus();
                return false;
              }else{
                  $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/hr/arrear/arrearpaymentapprovalajax.php",
                    data: {
                         'reqaprvlmsg': reqaprvlmsg,
                         'id': id,
                         'action': action,
                         'status':status,
                         'stageno':stageno,
                         'menuid':menuid
                    },
                    type: 'POST',
                    success: function(data) {
                                window.location.href = "<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrearpayment.php";
                             }
                          });
                      }  
                  }
            
              }else{
                  
              }
          }
                  
      </script>
<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });

// modalimages js
// $(function() {
//       $('.pop').on('click', function() {
//          $('.imagepreview').attr('src', $(this).find('img').attr('src'));
//          $('#imagemodal').modal('show');   
//       });      
// });


</script>
   
 <script type="text/javascript">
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


