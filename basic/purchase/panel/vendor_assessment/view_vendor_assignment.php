<?php
   require_once('../../../auth.php');
   require_once('../../../config.php');
   require_once '../../../new_header.php';
   include_once ('../../../workflownotif.php');
   include('../../../approvalmatrixfunction.php');
?>
   <title>View Vendor Assessment Details: Suryam Group</title>

<?php
   $id=$_GET['id'];
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $ip_address = $_SERVER['REMOTE_ADDR'];
?>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 text-center"> VENDOR ASSESSMENT DETAILS
               <span class="float-right list_icon mt-1">
                  <a href="#" onClick="javascript:history.go(-1);"><i class="fa-duotone fa-square-left fa-xl"></i></a>
               </span>
            </h4>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <fieldset>
            <?php 
                if (isset($_GET["id"])) {
                    $qry = mysqli_query($con, "SELECT x.*,y.*,z.* FROM pur_vendor_assessment x LEFT JOIN pur_vendor_assessments_info y ON x.id = y.main_assess_id LEFT JOIN pur_vendor_assessment_references z ON x.id = z.main_ref_id WHERE x.id = '$id'");
                    $fetch = mysqli_fetch_object($qry);
                } 
            ?>

               <div class="form-row mt-1">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-body p-1">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <h3 class="fw-bolder text-primary">GENERAL INFORMATION</h3>
                              <hr>
                           </div>
                           <!-- <span class="pull-right">
                              <label for="created_on">Created On :</label>
                              <?= date('d-m-Y h:i:s A', strtotime($fetch->created_on)) ?>
                           </span> -->
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <div class="form-group">
                                       <label for="company_name">Company Name : </label>
                                       <?=$fetch->company_name ?>
                                    </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="company_type">Company Type :</label>
                                    <?= $fetch->company_type ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="incorporation_date">Date of Incorporation :</label>
                                    <?php echo date('d-m-Y' , strtotime($fetch->incorporation_date)); ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="contact_person">Contact Person :</label>
                                    <?= $fetch->contact_person ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="contact_number">Contact Number :</label>
                                    <?= $fetch->contact_number ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="email">Email Address :</label>
                                    <?= $fetch->email ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="website">Website :</label>
                                    <?= $fetch->website ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="contact_person_deg">Contact Person Deg. :</label>
                                    <?= $fetch->contact_person_deg ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="adhar_number">Adhar Number (Contact Person) :</label>
                                    <?= $fetch->adhar_number ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="contact_pan">PAN No (Contact Person) :</label>
                                    <?= $fetch->contact_pan ?>
                                 </div>
                              </div>
                              <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                 <div class="form-group">
                                    <label for="company_address">Company Address :</label>
                                    <?= $fetch->company_address ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <h3 class="fw-bolder text-primary">BUSINESS CREDENTIALS</h3><hr>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="registration_number">Registration Number :</label>
                                    <?= $fetch->registration_number ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="tax_id">TAX ID/VAT Number :</label>
                                    <?= $fetch->tax_id ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="certifications">Certifications (e.g., ISO, OSHA) :</label>
                                    <?= $fetch->certifications ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="industry_membership">Industry Membership :</label>
                                    <?= $fetch->industry_membership ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="contract">Contractor License Number :</label>
                                    <?= $fetch->contractor_license_number ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="pan_no">PAN Number :</label>
                                    <?= $fetch->pan_no ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="gst_no">GST Number :</label>
                                    <?= $fetch->gst_no ?>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <h3 class="fw-bolder text-primary">FINANCIAL STABILITY</h3><hr>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="annual_revenue">Annual Revenue:</label>
                                    <?= $fetch->annual_revenue ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="working_capital">Working Capital:</label>
                                    <?= $fetch->working_capital ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="bank_references">Bank References:</label>
                                    <?= $fetch->bank_references ?>
                                 </div>
                              </div>
                              <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                 <div class="form-group">
                                    <label for="financial_statements">Financial Statements (Minimum Last Six Months):</label>
                                    <a href="fin_attach/<?= $fetch->financial_statements ?>" class="fw-bolder text-success" target="_blank"><?= $fetch->financial_statements ?></a>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="cibil_score">CIBIL Score:</label>
                                    <?= $fetch->cibil_score ?>
                                 </div>
                              </div>
                           </div>

                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <h3 class="fw-bolder text-primary">EXPERIENCE AND CAPABILITY</h3><hr>
                           </div>

                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="years_in_business">Years in Business:</label>
                                    <?= htmlspecialchars($fetch->years_in_business) ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="previous_clients">Previous Clients:</label>
                                    <?= htmlspecialchars($fetch->previous_clients) ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="previous_projects">Previous Projects:</label>
                                    <?= htmlspecialchars($fetch->previous_projects) ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="work_orders_last_year">No. Of Work Orders (Last 1 year):</label>
                                    <?= htmlspecialchars($fetch->work_orders_last_year) ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="total_work_order_value">Total Work Order Value:</label>
                                    <?= htmlspecialchars($fetch->total_work_order_value) ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="largest_work_order_value">Largest Work Order Value:</label>
                                    <?= htmlspecialchars($fetch->largest_work_order_value) ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="work_completed_on_time">No of Work Completed on Time:</label>
                                    <?= htmlspecialchars($fetch->work_completed_on_time) ?>
                                 </div>
                              </div>
                              <div class="col-lg-8 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="core_competencies">Core Competencies: (Describe the main services or products offered)</label>
                                    <?= htmlspecialchars($fetch->core_competencies) ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                       <label for="geographic_service_area">Geographic Service Area:</label>
                                       <?= htmlspecialchars($fetch->geographic_service_area) ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                       <label for="total_manpower">Total Manpower:</label>
                                       <?= htmlspecialchars($fetch->total_manpower) ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                 <div class="form-group">
                                    <label for="manpower_details">Manpower Details : </label>
                                    <span>
                                       <?= $fetch->manpower_details ?>
                                    </span>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                 <div class="form-group">
                                       <label for="equipment_details">Equipment Details:</label>
                                       <?= htmlspecialchars($fetch->equipment_details) ?>
                                 </div>
                              </div>
                           </div>

                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <h3 class="fw-bolder text-primary">REFERENCES</h3><hr>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="table-responsive">
                                 <table class="table table-striped table-bordered table-hover w-100">
                                    <thead class="bg-dark">
                                    <tr>
                                       <th>Client Reference</th>
                                       <th>Name</th>
                                       <th>Contact Info</th>
                                       <th>Relationship</th>
                                       <th>Project Details</th>
                                    </tr>
                                    </thead>
                                    <tbody class="addRef" align="center">
                                    <?php
                                       $i = 1;
                                       $ref_fetch = mysqli_query($con, "SELECT * FROM pur_vendor_assessment_references WHERE main_ref_id = '$id'");
                                       while ($res = mysqli_fetch_assoc($ref_fetch)) {
                                          $client_name = $res["client_name"];
                                          $client_info = $res["client_info"];
                                          $client_relationship = $res["client_relationship"];
                                          $project_details = $res["project_details"];
                                    ?>
                                    <tr>
                                       <td>
                                          <span><?=$i++?></span>
                                       </td>
                                       <td>
                                          <?php echo htmlspecialchars($client_name); ?>
                                       </td>
                                       <td>
                                          <?php echo htmlspecialchars($client_info); ?>
                                       </td>
                                       <td>
                                          <?php echo htmlspecialchars($client_relationship); ?>
                                       </td>
                                       <td>
                                          <?php echo htmlspecialchars($project_details); ?>
                                       </td>
                                    </tr>
                                    <?php } ?>
                                    </tbody>
                                 </table>
                              </div>
                              </div>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <h3 class="fw-bolder text-primary">ADDITIONAL INFORMATION</h3>
                              <hr>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                 <div class="form-group">
                                    <label for="unique_selling_points">Unique Selling Points: (What differentiates you from competitors?) : </label><br>
                                    <?php  echo $fetch->unique_selling_points; ?>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                 <div class="form-group">
                                    <label for="legal_disciplinary_issues">Any Legal or Disciplinary Issues: (Include any significant legal disputes or compliance issues) : </label> <br>
                                    <?php echo $fetch->legal_disciplinary_issues; ?>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2" style="border: 1px solid; border-bottom: none;">
                                    <span class="form-group">Vendor/Supplier Should allow SIEPL/MoneyMela for verification of CIBIL Score</span>
                                 </div>
                                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2" style="border: 1px solid;">
                                    <span class="form-group">
                                       If Order Value is more than 10 lakh, the vendor should provide three blank
                                       cheques. If Order Value is less than 10 lakh, the vendor should provide a
                                       security cheque of 10% of the total work value.
                                    </span>
                                 </div>
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt-2">
                                 <div class="form-group">
                                    <label for="assessment_date">Date of Assessment (DD/MM/YYYY) : </label>
                                    <span class="fw-bolder text-primary"><?php echo date('d-m-Y' , strtotime($fetch->assessment_date)); ?></span>
                                 </div>
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt-2">
                                 <div class="form-group">
                                    <label for="vendor_signature">Vendor Signature : </label>
                                    <a href="sign_attach/<?= $fetch->vendor_signature ?>" class="fw-bolder text-success" target="_blank"><?= $fetch->vendor_signature ?></a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>

               <?php
                  ob_start();
                  system('ipconfig /all');
                  $mycomsys=ob_get_contents();
                  ob_clean();
                  $find_mac = "Physical";
                  $pmac = strpos($mycomsys, $find_mac);
                  $macaddress=substr($mycomsys,($pmac+36),17);

                 $created_by = $fetch->created_by;
                 $url = "purchase/panel/vendor_assessment/pending_vendor_assessments.php";
                 $menuid = getMenuById($con,$url);
                 $deptid = getdeptid($con,$created_by);
                 $stage = $fetch->approval_stage;
                 $status = $fetch->approval_status;
                 $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
                 $empdtls = explode(',',$action_button_show);
                 if(($status != '3' && in_array($sessionid, $empdtls))){
               ?>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                           <div class="nav nav-pills">
                              <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                              <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                              <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                              <?php if( $status != '4' && $status != '3' && in_array($sessionid, $empdtls)){ ?>
                               <a class="btn btn-primary" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                              <?php } ?>
                              <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                           </div>
                        </div>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body p-1">
                        <div class="tab-content p-0">
                           <div class="tab-pane fade active in" id="approvel-pills">
                              <div class="row">
                                 <div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
                                    <div class="form-group">
                                       <label for="reqaprvlmsg">
                                          <h5 class="fw-bolder m-0">Approver Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="approval_req" id="reqaprvlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                    <input type="button" onclick="actionfunction('approve','<?= $id ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>','<?= $macaddress ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                                 </div>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="recheck-pills">
                              <div class="row">
                                 <div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
                                    <div class="form-group">
                                       <label for="reqcheckmsg">
                                          <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="recheck_req" id="reqcheckmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                    <input type="button" onclick="actionfunction('recheck','<?= $id ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>','<?= $macaddress ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                                 </div>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="reject-pills">
                              <div class="row">
                                 <div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
                                    <div class="form-group">
                                       <label for="reqrejlmsg">
                                          <h5 class="fw-bolder m-0">Reject Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="reject_req" id="reqrejlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Reject it"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                    <input type="button" onclick="actionfunction('reject','<?= $id ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>','<?= $macaddress ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                                 </div>
                              </div>
                           </div>
                           <div class="tab-pane fade" id="hold-pills">
                              <div class="row">
                                 <div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
                                    <div class="form-group">
                                       <label for="reqholdlmsg">
                                          <h5 class="fw-bolder m-0">Hold Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="hold_req" id="reqholdlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                    <input type="button" onclick="actionfunction('hold','<?= $id ?>','<?= $stage ?>','<?= $status ?>','<?= $menuid ?>','<?= $sessionid ?>','<?= $macaddress ?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- /.panel-body -->
               </div>
               <?php } ?>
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
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i>&nbsp;&nbsp;&nbsp; Status Details :</a>
                                 </h4>
                              </div>
                              <div id="collapseOne" class="panel-collapse collapse in">
                                 <div class="panel-body p-1">
                                    <div class="table-responsive">
                                       <table class="table table-striped table-bordered mb-0">
                                          <thead>
                                             <tr class="bg-success">
                                                <th style="width: 73px;">Sl.NO</th>
                                                <th>Status</th>
                                                <th>Action By</th>
                                                <th>Created Date & Time</th>
                                                <th>Message</th>
                                                <th>IP Address</th>
                                                <th>Device Id</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php
                                                $query_action = mysqli_query($con , "SELECT * FROM pur_vendor_assessments_history WHERE vendor_main_id = '$id' ORDER BY `id` DESC");
                                                   $i=1;
                                                   while($fatch=mysqli_fetch_object($query_action)){
                                                ?>
                                             <tr>
                                                <td><?php echo $i;?></td>
                                                <td class="text-warning2 fw-bolder">
                                                   <?php
                                                         if($fatch->stage_remark == NULL){
                                                            if($fatch->approve_status == 4){ echo "Hold";
                                                            }else if($fatch->approve_status == 0){ echo "Initial";
                                                            }else if($fatch->approve_status == 6){ echo "Reject";
                                                            }else if($fatch->approve_status == 3){ echo "Recheck Request";
                                                            }else if($fatch->approve_status == 2){echo "Approve";
                                                            }else if($fatch->approve_status == 1){echo "Final Approval";
                                                            }else { echo $fatch->message; }
                                                         } else {
                                                            echo $fatch->stage_remark;
                                                         }
                                                   ?>
                                                </td>
                                                <td><?php  $empdetailsm = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fatch->action_by'");
                                                   $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                <td><?php $new_date_created_on = date('d-m-Y g:i A', strtotime($fatch->created_on)); echo $new_date_created_on ?></td>
                                                <td><?php echo $fatch->message;?></td>
                                                <td><?php echo $fatch->ip_address;?></td>
                                                <td><?php echo $fatch->device_id;?></td>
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
               <!-- end hold or recheck status -->
            </fieldset>
         </div>
      </div>
   </section>
</div>

<!-- /# page wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<!-- /#wrapper -->
<script type = "text/javascript">
      function actionfunction(action, id, stageno, status, menuid, sessid, device_id) {
        var confirmMessage = '';
        if (action == 'approve') {
            confirmMessage = 'Are you sure you want to approve?';
        } else if (action == 'reject') {
            confirmMessage = 'Are you sure you want to reject?';
        } else if (action == 'recheck') {
            confirmMessage = 'Are you sure you want to recheck?';
        } else if (action == 'hold') {
            confirmMessage = 'Are you sure you want to hold?';
        }

        if (confirm(confirmMessage) == true) {
            var reqaprvlmsg = '';
            if (action == 'approve') {
               reqaprvlmsg = $("#reqaprvlmsg").val();
                if (reqaprvlmsg == '') {
                    $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                    $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                    $('#reqaprvlmsg').css("border", "1px solid #ec1313");
                    $('#reqaprvlmsg').focus();
                    return false;
                }
            } else if (action == 'reject') {
               reqaprvlmsg = $("#reqrejlmsg").val();
               if (reqaprvlmsg == '') {
                   $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                   $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                   $('#reqrejlmsg').css("border", "1px solid #ec1313");
                   $('#reqrejlmsg').focus();
                   return false;
               }
           } else if (action == 'recheck') {
               reqaprvlmsg = $("#reqcheckmsg").val();
               if (reqaprvlmsg == '') {
                   $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                   $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                   $('#reqcheckmsg').css("border", "1px solid #ec1313");
                   $('#reqcheckmsg').focus();
                   return false;
               }
           } else if (action == 'hold') {
                reqaprvlmsg = $("#reqholdlmsg").val();
                if (reqaprvlmsg == '') {
                   $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                   $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                   $('#reqholdlmsg').css("border", "1px solid #ec1313");
                   $('#reqholdlmsg').focus();
                   return false;
                }
           }
        }
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/purchase/panel/vendor_assessment/ajaxapprovalassignment.php",
                data: {
                    'reqaprvlmsg': reqaprvlmsg,
                    'id': id,
                    'action': action,
                    'status': status,
                    'stageno': stageno,
                    'menuid': menuid,
                    'device_id': device_id
                },
                type: 'POST',
                success: function(data) {
                  <?php if(isset($_GET['page'])){ ?>
                     window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                  <?php } else { ?>
                     window.location.href = "<?php echo SITE_URL; ?>/basic/purchase/panel/vendor_assessment/pending_vendor_assessments.php";
                  <?php } ?>
                }
            });
      }
</script>