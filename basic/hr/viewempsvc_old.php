<?php require_once('../auth.php'); ?>
<?php //require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
   $id = $_GET['id'];
   $query = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name, o.organisation FROM `hr_employee_service_register` w, `hr_location` x, `hr_department` z, `prj_organisation` o WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`org_nm`= o.`id` AND w.`status`='1' AND w.id=".$id);
   $fetch = mysqli_fetch_object($query);
   ?>   
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>View Details: Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
        <!----Deenabandhu----->
      <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
       <!----End Deenabandhu----->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <link href="../css/lightbox.css" rel="stylesheet">
      <script src="../js/lightbox.js"></script>
      <script>
         lightbox.option({
           'resizeDuration': 200,
           'wrapAround': true
         });
      </script>
      <script>
         $(document).ready(function() { 
           startclock ();
         });
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3 fw-bolder">View Details
                        <span class="float-right list_icon mt-1">
                            <a href="##" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                        </span>
                     </h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <div style="width: 100%;padding:0.02px;background-color: #dddddda6;border-radius: 36px; text-align: center;margin: 0 auto;">
                       <h4 class="fw-bolder">CANDIDATE SIDE DETAILS</h4>
                    </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <fieldset>
                        <legend>
                           <h5><b>Basic info:-</b></h5>
                        </legend>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="emp_id"><i style="font-weight:900;font-size:15px;">ERP ID: 
                                 <?php echo $fetch->emp_name; ?></i></label>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="emp_name">Employee Name: </label>
                                 <?php
                                    $empqry = mysqli_query($con , "SELECT x.fullname FROM `mstr_emp` x, `hr_employee_service_register` y  WHERE x.id = y.emp_name AND y.id = '$fetch->id'");
                                    
                                    $empsql = mysqli_fetch_object($empqry);
                                    
                                     echo $empsql->fullname;
                                    
                                    
                                    
                                     ?>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="contact_no">Contact No.: </label>
                                 <?php echo $fetch->contact_no; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="gender">Gender: </label>
                                 <?php echo $fetch->gender; ?> 
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="dob">Date Of Birth: </label>
                                 <?php echo $fetch->date_of_birth; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="Religion">Religion: </label>
                                 <?php echo $fetch->religion; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="nationality">Nationality: </label>
                                 <?php echo $fetch->nationality; ?> 
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="marital_status">Marital Status.: </label>
                                 <?php echo $fetch->marital_status; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="alt_contact">Alternative Contact No.: </label>
                                 <?php echo $fetch->alt_contact; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="mail_id">Mail Id: </label>
                                 <?php echo $fetch->mail_id; ?> 
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <table class="table table-bordered">
                              <thead>
                                 <tr>
                                    <th>#</th>
                                    <th>Candidate Id Proof Name</th>
                                    <th>Candidate Id Proof Pic</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                    $eduquery = mysqli_query($con , "SELECT x.unique_id, y.* FROM `hr_employee_service_register` x , `hr_employee_candidate_idproof` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");
                                    
                                    
                                    
                                        $i=1;
                                    
                                    
                                    
                                    while($row = mysqli_fetch_object($eduquery)){
                                    
                                    
                                    
                                    ?>                   
                                 <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $row->id_proof;  ?></td>
                                    <td> <a href="downloadfile.php?id=<?php echo $row->id; ?>&&download_file=<?php echo $row->id_proof_pic; ?>"><?php echo $row->id_proof_pic; ?></a></td>
                                 </tr>
                                 <?php $i++;} ?> 
                              </tbody>
                           </table>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="bank_name">Bank Name : </label>
                                 <?php echo $fetch->bank_name; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="branch_name">Branch Name: </label>
                                 <?php echo $fetch->branch_name; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="account_no">Account Number: </label>
                                 <?php echo $fetch->account_no; ?> 
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="bank_doc">Bank Document: </label>
                                 <a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->bank_doc_attach; ?>"><?php echo $fetch->bank_doc_attach; ?></a>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="present_addrs">Present Address: </label>
                                 <?php echo $fetch->present_adss; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="permanent_addrs">Permanent Address: </label>
                                 <?php echo $fetch->permanent_addss; ?> 
                              </div>
                           </div>
                        </div>
                     </fieldset>
                     <fieldset>
                        <legend>
                           <h5><b>Family Details:-</b></h5>
                        </legend>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="father_spouse">Father/Spouse/Guardian Name: </label>
                                 <?php echo $fetch->father_name; ?>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="relationship">Relationship: </label>
                                 <?php echo $fetch->relationship; ?>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="Father_spouse">Father/Spouse/Guardian Age: </label>
                                 <?php echo $fetch->father_age; ?>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="fContact">Father/Spouse/Guardian Contact Number: </label>
                                 <?php echo $fetch->father_contact; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="Father_alt_cont">Father/Spouse/Guardian Alternative Cont. No.: </label>
                                 <?php echo $fetch->father_alt_contact; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="father_occupation">Father/Spouse/Guardian Occupation: </label>
                                 <?php echo $fetch->father_occup; ?> 
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="father_id_proof">Father/Spouse/Guardian Id Proof: </label>
                                 <?php echo $fetch->father_id_proof; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="Fimage">Father/Spouse/Guardian Id Pic: </label>
                                 <a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->father_id_pic; ?>"><?php echo $fetch->father_id_pic; ?></a>
                              </div>
                           </div>
                        </div>
                     </fieldset>
                     <fieldset>
                        <legend>
                           <h5><b>Educational Details:-</b></h5>
                        </legend>
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-bordered">
                                 <thead>
                                    <tr>
                                       <th>#</th>
                                       <th>Discipline</th>
                                       <th>Marks(%)</th>
                                       <th>Institution Name</th>
                                       <th>Board/University</th>
                                       <th>Year</th>
                                       <th>Attach Certificate</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 
                                       $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_employee_service_register` x , `hr_employee_education` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");
                                       
                                       
                                       
                                        
                                       
                                       
                                       
                                       $i=1;
                                       
                                       
                                       
                                       while($exp = mysqli_fetch_object($expquery)){
                                       
                                       
                                       
                                       ?> 
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo $exp->displ_name; ?></td>
                                       <td> <?php echo $exp->mark_seq; ?></td>
                                       <td><?php echo $exp->insti_name; ?></td>
                                       <td><?php echo $exp->board_university; ?></td>
                                       <td><?php echo $exp->year_pass; ?></td>
                                       <td>
                                          <a href="downloadfile.php?id=<?php echo $exp->id; ?>&&download_file=<?php echo $exp->attachment; ?>"><?php echo $exp->attachment; ?></a></br>
                                       </td>
                                    </tr>
                                    <?php $i++;} ?> 
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </fieldset>
                     <fieldset>
                        <legend>
                           <h5><b>Experience Details:-</b></h5>
                        </legend>
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-bordered">
                                 <thead>
                                    <tr>
                                       <th>#</th>
                                       <th style="width:12%;">Company Name</th>
                                       <th>Designation</th>
                                       <th style="width:8%;">From Date</th>
                                       <th>To Date</th>
                                       <th>No.Of Promotions</th>
                                       <th>Salary</th>
                                       <th>Document Name</th>
                                       <th>Document Attachment</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 
                                       $expquery = mysqli_query($con , "SELECT x.unique_id, y.* FROM `hr_employee_service_register` x , `hr_employee_experience` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");
                                       
                                       
                                       
                                        
                                       
                                       
                                       
                                       $i=1;
                                       
                                       
                                       
                                       while($exp = mysqli_fetch_object($expquery)){
                                       
                                       
                                       
                                       ?> 
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo $exp->comp_name; ?></td>
                                       <td width="15%"><?php echo $exp->designation; ?></td>
                                       <td width="10%"><?php echo $exp->frm_dt; ?></td>
                                       <td width="10%"><?php echo $exp->to_dt; ?></td>
                                       <td><?php echo $exp->promo_nos; ?></td>
                                       <td width="8%">&#8377; <?php echo $exp->com_salary; ?></td>
                                       <td width="15%">
                                          <?php $expquery2 = mysqli_query($con , "SELECT y.* FROM `hr_employee_experience_doubleappend` y WHERE y.comp_name = '$exp->comp_name' AND y.status = '1'");
                                             $j=1;
                                             
                                             
                                             
                                               while($exp2 = mysqli_fetch_object($expquery2)){
                                             
                                             
                                             
                                                ?> 
                                          <?php echo $j.")"?>
                                          <?php echo $exp2->supporting_doc_name;?></br>
                                          <?php $j++;}?>
                                       </td>
                                       <td>
                                          <?php $expquery2 = mysqli_query($con , "SELECT y.* FROM `hr_employee_experience_doubleappend` y WHERE y.comp_name = '$exp->comp_name' AND y.status = '1'");
                                             $k=1;
                                             
                                             
                                             
                                               while($exp2 = mysqli_fetch_object($expquery2)){
                                             
                                             
                                             
                                                ?> 
                                          <?php echo $k.")"?>
                                          <a href="downloadfile.php?id=<?php echo $exp2->id; ?>&&download_file=<?php echo $exp2->supporting_doc_attchmnt; ?>"><?php echo $exp2->supporting_doc_attchmnt; ?></a></br>
                                          <?php $k++;}?>
                                       </td>
                                    </tr>
                                    <?php $i++;} ?> 
                                 </tbody>
                              </table>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="esi_no">ESI No. : </label>
                                    <?php echo $fetch->exp_esi_no; ?> 
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="esi_attchmnt">ESI Attachment: </label>
                                    <a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->exp_esi_attachmnt; ?>"><?php echo $fetch->exp_esi_attachmnt; ?></a>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="uan_no">UAN No.: </label>
                                    <?php echo $fetch->exp_uan_no; ?> 
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="uan_attchmnt">UAN Attachment: </label>
                                    <a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->exp_uan_attachmnt; ?>"><?php echo $fetch->exp_uan_attachmnt; ?></a>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="pf_no">PF No.: </label>
                                    <?php echo $fetch->exp_epf_no; ?> 
                                 </div>
                              </div>
                           </div>
                        </div>
                     </fieldset>
                     <fieldset>
                        <legend>
                           <h5><b>Dependents:-</b></h5>
                        </legend>
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-bordered">
                                 <thead>
                                    <tr>
                                       <th>#</th>
                                       <th>Name</th>
                                       <th>Relationship</th>
                                       <th>DOB</th>
                                       <th>Occupation</th>
                                       <th>Aadhar No</th>
                                       <th>Attachment</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 
                                       $depquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_employee_service_register` x , `hr_employee_dependents` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");
                                       
                                       
                                       
                                        
                                       
                                       
                                       
                                       $k=1;
                                       
                                       
                                       
                                       while($dep = mysqli_fetch_object($depquery)){
                                       
                                       
                                       
                                       ?> 
                                    <tr>
                                       <td><?php echo $k; ?></td>
                                       <td><?php echo $dep->name; ?></td>
                                       <td> <?php echo $dep->dependnt_relationship; ?></td>
                                       <td><?php echo $dep->dob; ?></td>
                                       <td><?php echo $dep->occupation; ?></td>
                                       <td><?php echo $dep->adhar_no; ?></td>
                                       <td> <a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $dep->attachment; ?>"><?php echo $dep->attachment; ?></a> </td>
                                    </tr>
                                    <?php $k++;} ?> 
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </fieldset>
                  
                     <div class="mt-1" style="width: 100%;padding:0.02px;background-color: #dddddda6;border-radius: 36px; text-align: center;margin: 0 auto;">
                        <h4 class="fw-bolder">GROUP SURYA DETAILS</h4>
                     </div>
                     <fieldset>
                        <legend>
                           <h5><b>Employer Details:-</b></h5>
                        </legend>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="emp_id">Employee Id: </label>
                                 <?php echo $fetch->employee_id; ?>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="dt_of_join">Date of Joining: </label>
                                 <?php echo $fetch->date_of_joining; ?>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="location">Location: </label>
                                 <?php 
                                    $lctnqry = mysqli_query($con , "SELECT x.lname FROM `hr_location` x, `hr_employee_service_register` y  WHERE x.id = y.location_id AND y.id = '$fetch->id'");
                                    
                                    $lctn = mysqli_fetch_object($lctnqry);
                                    
                                     echo $lctn->lname;
                                    
                                    ?>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="position">Position: </label>
                                 <?php echo $fetch->position; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="dept">Department: </label>
                                 <?php 
                                    $deptqry = mysqli_query($con , "SELECT x.dept_name FROM `hr_department` x, `hr_employee_service_register` y  WHERE x.id = y.department_id AND y.id = '$fetch->id'");
                                    
                                    $deptq = mysqli_fetch_object($deptqry);
                                    
                                    echo $deptq->dept_name;
                                    
                                    ?>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="dept_head">Department Head: </label>
                                 <?php 
                                    $depthdqry = mysqli_query($con , "SELECT x.fullname FROM `mstr_emp` x, `hr_employee_service_register` y  WHERE x.id = y.dept_head AND y.id = '$fetch->id'");
                                    
                                    $depthdq = mysqli_fetch_object($depthdqry);
                                    
                                    echo $depthdq->fullname;
                                    
                                    ?>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="father_id_proof">Offer Letter Issue Date: </label>
                                 <?php echo $fetch->offr_ltr_issue_dt; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="offr_attchment">Offer Letter Attachment: </label>
                                 <?php 
                                    //$id=$_GET['id'];
                                    
                                    
                                    
                                    //$query1 = mysqli_query($con,"SELECT w.offer_letter_attchmnt,w.id FROM `hr_onboarding_cvshortlisting_walkin_merge` w WHERE w.id=".$id);
                                    
                                    
                                    
                                    //$fetch1 = mysqli_fetch_object($query1);
                                    
                                    
                                    
                                    //if($fetch->offr_ltr_pic != ''){?>
                                 <a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->offr_ltr_pic; ?>"><?php echo $fetch->offr_ltr_pic; ?></a>
                                 <?php //} else if($fetch->offr_ltr_pic == '') {?>
                                 <!--<a href="downloadfile1.php?id=<?php //echo $fetch1->id; ?>&&download_file=<?php //echo $fetch1->offer_letter_attchmnt; ?>"><?php //echo $fetch1->offer_letter_attchmnt; ?></a> -->  
                                 <?php //} ?>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="appointment_ltr_issue_dt">Appointment Letter Issue Date: </label>
                                 <?php echo $fetch->appointmnt_ltr_issue_dt; ?> 
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="appointmnt_ltr_attachmnet">Appointment Letter Attachment: </label>
                                 <a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->appointmnt_ltr_pic; ?>"><?php echo $fetch->appointmnt_ltr_pic; ?></a>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="dt_of_job_confirm">Date of Job Confirmation: </label>
                                 <?php echo $fetch->job_confrm_dt; ?>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="job_confirm_attachment">Job Confirmation Attachment: </label>
                                 <a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->job_confrm_pic; ?>"><?php echo $fetch->job_confrm_pic; ?></a>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="ctc">CTC: </label>
                                 <b><i><?php echo $fetch->total_ctc; ?></i></b> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="basic">BASIC: </label>
                                 <b><i><?php echo $fetch->basic; ?></i></b> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="basic">HRA: </label>
                                 <b><i><?php echo $fetch->hra; ?></i></b>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="ca">CA: </label>
                                 <b><i><?php echo $fetch->ca; ?></i></b> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="ma">MA: </label>
                                 <b><i><?php echo $fetch->ma; ?></i></b> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="gross">Gross Salary: </label>
                                 <?php echo $fetch->gross; ?> 
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="appointed_fr">Appointed For: </label>
                                 <?php echo $fetch->appointed_for; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="consolidated_or_not">Consolidated or Not: </label>
                                 <?php echo $fetch->consolidated_or_not; ?>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="frm_organisation">From Organisation: </label>
                                 <?php echo $fetch->organisation; ?>
                              </div>
                           </div>
                        </div>
                     </fieldset>
                     <fieldset>
                        <legend>
                           <h5><b>Statutory Part:-</b></h5>
                        </legend>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="itax_pan">Income Tax Number (PAN): </label>
                                 <?php echo $fetch->statutory_pan_no; ?>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="pan_attachment">PAN Attachment: </label>
                                 <a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->statutory_pan_attachment; ?>"><?php echo $fetch->statutory_pan_attachment; ?></a>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="uan">Universal Account Number (UAN): </label>
                                 <?php echo $fetch->statutory_uan_no; ?>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="uan_attachmnet">UAN Attachmnet: </label>
                                 <a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->statutory_uan_attachmnet; ?>"><?php echo $fetch->statutory_uan_attachmnet; ?></a>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="esi_no">ESI No.: </label>
                                 <?php echo $fetch->statutory_esi_no; ?>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="esi_attchmnent">ESI Attachmnet: </label>
                                 <a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->statutory_esi_attachment; ?>"><?php echo $fetch->statutory_esi_attachment; ?></a> 
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="pf_no">PF No.: </label>
                                 <?php echo $fetch->statutory_pf_no; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4"> 
                           </div>
                           <div class="col-lg-4"> 
                           </div>
                        </div>
                     </fieldset>
                     <fieldset>
                        <legend>
                           <h5><b>Additional Information:-</b></h5>
                        </legend>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="resignation_dt">Resignation Date: </label>
                                 <?php echo $fetch->addnl_resignation_dt; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="lst_wrking_dt">Last Working Day: </label>
                                 <?php echo $fetch->addnl_lst_wrking_dt; ?> 
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="supporting_doc">Supporting Document: </label>
                                 <?php echo $fetch->statutory_pf_no; ?> 
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="noc_attchmnt">NOC Attachment: </label>
                                 <a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->addnl_noc_doc; ?>"><?php echo $fetch->addnl_noc_doc; ?></a> 
                              </div>
                           </div>
                        </div>
                     </fieldset>
                  </div>
               </div>
            </section>
         </div>
         <!-- /# page wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>