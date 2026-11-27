<?php require_once ('../auth.php'); ?>
<?php require_once ('../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   
   
   
   # Module Name: HR
   
   # Page Name: view_fnf_settlement.php
   
   # About Page: This page is used for view details of full and final details from different admins.
   
   # Creation By: Sradha Suman Behera
   
   # Creation Date: 2021-08-20 

   # Modification By: Sradha Suman Behera
   
   # Modification Date: 2021-09-07
   
   
   
   # Linked Page(s): 
   
   # Database Tables: mstr_emp,hr_employee_service_register,fin_fnf,hr_department,hr_location,hr_fnf_hrentry,hr_fnf_deptentry,hr_fnf_adminentry,hr_fnf_financeentry,hr_fnf_supadmentry
   
   -->
   <?php require_once('../new_header.php');?>

      <style>
         .tabs-left, .tabs-right {
         border-bottom: none;
         padding-top: 2px;
         }
         .tabs-left {
         border-right: 1px solid #ddd;
         }
         .tabs-right {
         border-left: 1px solid #ddd;
         }
         .tabs-left>li, .tabs-right>li {
         float: none;
         margin-bottom: 2px;
         }
         .tabs-left>li {
         margin-right: -1px;
         }
         .tabs-right>li {
         margin-left: -1px;
         }
         .tabs-left>li.active>a, .tabs-left>li.active>a:hover, .tabs-left>li.active>a:focus {
         border-bottom-color: #ddd;
         border-right-color: transparent;
         }
         .tabs-right>li.active>a, .tabs-right>li.active>a:hover, .tabs-right>li.active>a:focus {
         border-bottom: 1px solid #ddd;
         border-left-color: transparent;
         }
         .tabs-left>li>a {
         border-radius: 4px 0 0 4px;
         margin-right: 0;
         display:block;
         }
         .tabs-right>li>a {
         border-radius: 0 4px 4px 0;
         margin-right: 0;
         }
         .vertical-text {
         margin-top:50px;
         border: none;
         position: relative;
         }
         .vertical-text>li {
         height: 20px;
         width: 120px;
         margin-bottom: 100px;
         }
         .vertical-text>li>a {
         border-bottom: 1px solid #ddd;
         border-right-color: transparent;
         text-align: center;
         border-radius: 4px 4px 0px 0px;
         }
         .vertical-text>li.active>a, .vertical-text>li.active>a:hover, .vertical-text>li.active>a:focus {
         border-bottom-color: transparent;
         border-right-color: #ddd;
         border-left-color: #ddd;
         }
         .vertical-text.tabs-left {
         left: -50px;
         }
         .vertical-text.tabs-right {
         right: -50px;
         }
         .vertical-text.tabs-right>li {
         -webkit-transform: rotate(90deg);
         -moz-transform: rotate(90deg);
         -ms-transform: rotate(90deg);
         -o-transform: rotate(90deg);
         transform: rotate(90deg);
         }
         .vertical-text.tabs-left>li {
         -webkit-transform: rotate(-90deg);
         -moz-transform: rotate(-90deg);
         -ms-transform: rotate(-90deg);
         -o-transform: rotate(-90deg);
         transform: rotate(-90deg);
         }
      </style>
      
      <script>
         $(document).ready(function(){
         
           //
         
                var month=parseInt($("#sal_amount").val());

                var lv_encshs=parseInt($("#lv_encsh").val());
                var deds=parseInt($("#ded").val());
         
                if (isNaN(deds)) deds = 0;

                var fin_dues=parseInt($("#fin_due").val());
         
                var adm_dues=parseInt($("#adm_due").val());
         
                var balance = month+lv_encshs;
         
                var coll= fin_dues + adm_dues + deds;
                var pay= balance - coll;
         
           //.toFixed() method will roundoff the final sum to 2 decimal places
         
                if (isNaN(pay)) pay = 0;
         
                  $("#fnl_payment").val(pay);
             //
         
              });
  
      </script>
   
         <div id="page-wrapper">
            <section class="top-sec">
                 <div class="row">
                     <div class="col-lg-12 col-md-12 col-sm-12">
                        <h4 class="alert-success p-3 fw-bolder">Full And Final Settlement Details</h4>
                        <div class="list_icon text-right mb-2">
                           <a href="mng_fnfsettlement_statement.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>

                           <?php if (isset($msg)) {
                           echo "<i style=color:#33D15B;>" . $msg . "</i>";
                           
                           } ?>
                        </div>
                     </div>
                 </div>

               <!--Row for tab content-->             
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <!-- required for floating -->
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs tabs-left">
                           <li class="active"><a href="#hr" data-toggle="tab"><b>HR</b></a>
                           </li>
                           <li><a href="#dept_head" data-toggle="tab"><b>Dept Head</b></a>
                           </li>
                           <li><a href="#admin" data-toggle="tab"><b>Admin</b></a>
                           </li>
                           <li><a href="#finance" data-toggle="tab"><b>Finance</b></a>
                           </li>
                           <li><a href="#super_admin" data-toggle="tab"><b>Super Admin</b></a>
                           </li>
                        </ul>
                     </div>
                     <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                        <!-- Tab panes -->
                        <div class="tab-content">
                           <!---------------HR entry Form-------->                            
                           <div class="tab-pane active" id="hr">
                              <div class="panel panel-default">
                                 <div class="panel-body">
                                    <fieldset>
                                       <legend>
                                          <h5><b style="color: #752c2c;">HR Details:</b></h5>
                                       </legend>
                                       <?php $hrresig_id = $_GET['id'];
                                          $memp_id = $_GET['memp_id'];
                                          
                                          $srvc_reg_id = $_GET['srvc_id'];
                                          
                                          //$ftchdata = mysqli_query($con,"SELECT x.*,y.id as memp_id, y.fullname, k.dept_name, l.lname,m.* FROM  `mstr_emp` y, `hr_department` k, `hr_location` l,`fin_fnf` x LEFT JOIN `hr_fnf_hrentry` m ON x.id=m.resig_id WHERE x.`emp`=y.`id` AND x.dept_id = k.id AND x.loc_id=l.id AND x.`id`='$hrresig_id'");
                                          
                                          
                                          
                                          $ftchdata = mysqli_query($con, "SELECT x.*, a.`lname`, a.`deptId`, a.`dept_name`, a.`fullname`, a.`gross` FROM `fin_fnf` x, (SELECT k.`dept_name`, k.`id` as deptId, l.`lname`, y.`id`, y.`fullname`, z.`gross` FROM `hr_employee_service_register` z, `mstr_emp` y, `hr_department` k, `hr_location` l WHERE z.`ref_id` = 0 AND z.`emp_name` = y.`id` AND z.`department_id` = k.`id` AND z.`location_id`=l.`id` AND y.`id` = '$memp_id' UNION ALL SELECT k.`dept_name`, k.`id` as deptId, l.`lname`, y.`id`, y.`fullname`, z.`gross` FROM `hr_employee_service_register` z, `mstr_emp` y, `hr_department` k, `hr_location` l WHERE z.`ref_id` <> 0 AND y.`mstr_ref_id` = z.`ref_id` AND z.`department_id` = k.`id` AND z.`location_id`=l.`id` AND y.`id` = '$memp_id') AS a WHERE x.`emp` = a.`id` AND x.`id` = '$hrresig_id'");
                                          
                                          $ftchdata_rs = mysqli_fetch_object($ftchdata)
                                          
                                          ?>
                                       <div class="form-row">
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="fullname">Name</label>
                                                <input type="text" name="fullname" id="fullname" class="form-control" value="<?php echo $ftchdata_rs->fullname; ?>" readonly>
                                                <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $ftchdata_rs->memp_id; ?>" readonly>
                                                <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $ftchdata_rs->id; ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="doj">Date of Joing</label>
                                                <input type="text" name="doj" id="doj" class="form-control" placeholder="Date of Joining" autocomplete="off" value="<?php echo $ftchdata_rs->joindt; ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="dept_id">Department</label>
                                                <input type="text" name="dept_name" id="dept_name" class="form-control" placeholder="Department" autocomplete="off" value="<?php echo $ftchdata_rs->dept_name; ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="loc_id">Location</label>
                                                <input type="text" name="loc_name" id="loc_name" class="form-control" value="<?php echo $ftchdata_rs->lname; ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="resigndt">Date of Resignation</label>
                                                <input type="text" name="resigndt" id="resigndt" class="form-control" placeholder="Resignation Date" autocomplete="off" value="<?php echo $ftchdata_rs->regndt; ?>"readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="lwd">Last Working Day</label>
                                                <input type="text" name="lwd" id="lwd" class="form-control" placeholder="Resignation Date" autocomplete="off" value="<?php echo $ftchdata_rs->lastdt; ?>" readonly>
                                             </div>
                                          </div>
                                       
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="twd">Total Working Day</label>
                                                <div class="input-group">
                                                   <input type="text" name="twd" id="twd" class="form-control" value="<?php echo $ftchdata_rs->totalprd; ?>" readonly>
                                                   <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                </div>
                                             </div>
                                          </div>
                                          <?php
                                             $ftchlb = mysqli_query($con, "SELECT per_month_1st_date, monthly_ob FROM hr_add_monthly_leave WHERE emp_id='$srvc_reg_id' ORDER BY `id` DESC");
                                             
                                             $ftchlbrw = mysqli_num_rows($ftchlb);
                                             
                                             $ftchlbrs = mysqli_fetch_object($ftchlb);
                                             
                                             if ($ftchlbrw > 0) {
                                             
                                                 $lb = $ftchlbrs->monthly_ob;
                                             
                                                 $cdate_formated = $ftchlbrs->per_month_1st_date;
                                             
                                             } else {
                                             
                                                 $lb = 0;
                                             
                                                 $cdate_formated = date('Y-m-d');
                                             
                                             }
                                             
                                             $c_year = date('Y', strtotime($cdate_formated));
                                             
                                             $c_month = date('m', strtotime($cdate_formated));
                                             
                                             $chk_qry2t = mysqli_query($con, "SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$memp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$memp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$memp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`fullday`='fullday') AS z");
                                             
                                             $chk_res2t = mysqli_fetch_assoc($chk_qry2t);
                                             
                                             $ftch2t = $chk_res2t['fh'];
                                             
                                             $ftch3t = $chk_res2t['sh'];
                                             
                                             $ftch4t = $chk_res2t['flh'];
                                             
                                             if (isset($ftch2t)) {
                                             
                                                 $fthlt = $ftch2t * 0.5;
                                             
                                             } else {
                                             
                                                 $fthlt = 0;
                                             
                                             }
                                             
                                             if (isset($ftch3t)) {
                                             
                                                 $ftslt = $ftch3t * 0.5;
                                             
                                             } else {
                                             
                                                 $ftslt = 0;
                                             
                                             }
                                             
                                             if (isset($ftch4t)) {
                                             
                                                 $ftfldt = $ftch4t;
                                             
                                             } else {
                                             
                                                 $ftfldt = 0;
                                             
                                             }
                                             
                                             $allt = $fthlt + $ftslt + $ftfldt;
                                             
                                             $avl_blnc1 = ($lb) - $allt;
                                             
                                             if ($avl_blnc1 <= 0) {
                                             
                                                 $avl_blnc1 = 0;
                                             
                                             }
                                             
                                             $total_gross_amt = $ftchdata_rs->gross;
                                             
                                              $gross_amt = round($total_gross_amt / 30 * $avl_blnc1);
                                             
                                             $diff = $ftchdata_rs->noticeprd_apc - $ftchdata_rs->noticeprd;
                                             
                                             $pds = round($total_gross_amt / 30);
                                             
                                             ?>
                                          <?php
                                             $chk_salbid = mysqli_query($con,"SELECT m.* FROM (SELECT x.`mstr_id`, x.`pmonth`, x.`pyear`, x.`pd`  FROM  `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`mstr_id` = '$memp_id') AS m LEFT JOIN (SELECT x.*  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND y.`status`='0' AND x.`emp_id` = '$memp_id') AS n ON  n.`emp_id` = m.`mstr_id`");                  
                                             
                                             if (mysqli_num_rows($chk_salbid) > 0) {
                                             
                                                $total_sal = 0;
                                             
                                                
                                             
                                                 while ($hrentry_salb_rs = mysqli_fetch_object($chk_salbid)) {
                                             
                                             
                                             
                                                  $working_days =  $hrentry_salb_rs->pd;
                                             
                                                   $year = $hrentry_salb_rs->pyear;
                                             
                                                   $month = $hrentry_salb_rs->pmonth;
                                             
                                             
                                             
                                                   $d=cal_days_in_month(CAL_GREGORIAN,$month,$year);
                                             
                                                   $last_date = $year.'-'.$month.'-'.$d.' 00:00:00';
                                             
                                             
                                             
                                                   $monthdt = $year.'-'.$month;
                                             
                                             
                                             
                                                   $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE  `id` = '$srvc_reg_id' AND `emp_srvc_reg_update` = '1'");
                                             
                                             
                                             
                                                   $fetchm = mysqli_fetch_object($sql_fetchm);
                                             
                                             
                                             
                                                   $query9 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not` FROM `hr_assignment_increment_archive` WHERE `inc_final_status`='Raised' AND `row_id` = '$srvc_reg_id' AND `from_dt` >= '$monthdt' ORDER BY `id` DESC");                          
                                             
                                                                        $count4 = mysqli_num_rows($query9);
                                             
                                                     if ($count4 > 0)
                                             
                                                     {
                                             
                                                     $exp = mysqli_fetch_object($query9);
                                             
                                                     $basic = $exp->basic;
                                             
                                                     $ca = $exp->ca; 
                                             
                                                     $ma = $exp->ma;
                                             
                                                     $hra = $exp->hra;
                                             
                                                     $ctc = $exp->inc_present_ctc;
                                             
                                                     $consolidated=$exp->consolidated_or_not;
                                             
                                                     }
                                             
                                                     else{
                                             
                                                      $basic = $fetchm->basic; 
                                             
                                                      $ca = $fetchm->ca; 
                                             
                                                      $ma = $fetchm->ma;
                                             
                                                      $hra = $fetchm->hra;
                                             
                                                      $ctc = $fetchm->total_ctc;
                                             
                                                      $consolidated=$fetchm->consolidated_or_not;  
                                             
                                                     } 
                                             

                                                   $ctc_pay = $ctc/$d*$working_days;                        
                        
                                                  if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                        
                                                    $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                        
                                                  $exp1 = mysqli_fetch_object($query1);
                        
                                                  $epf_rate = $exp1->value;
                        
                                                 $epf = $basic*$epf_rate/100;                           
                        
                                                  $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                        
                                                  $exp2 = mysqli_fetch_object($query2);
                        
                                                  $esi_rate = $exp2->value;                         
                        
                                                  $gross =  ($ctc - $epf) * 100 / (100 + $esi_rate);
                        
                                                  $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                        
                                                  $exp3 = mysqli_fetch_object($query3);
                        
                                                  $esi_upto = $exp3->value;
                        
                                                  if($gross>$esi_upto) {                            
                        
                                                    $total_gross = $ctc - $epf;
                        
                                                    $esi_appli = 'No';
                        
                                                    $esi_emye = 0;
                        
                                                    $esi_empr=0;
                        
                                                  }  else {
                        
                                                    $total_gross = $gross;
                        
                                                    $esi_appli = 'Yes';
                        
                                                    $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                        
                                                  $exp4 = mysqli_fetch_object($query4);
                        
                                                  $esi_emye = $total_gross * $exp4->value/100;
                        
                                                  $esi_empr = $gross*$esi_rate/100;         
                        
                                                  }
                        
                                                  } else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }
                        
                                                  $basic1 = $basic/$d*$working_days; 
                        
                                                  $ca = $ca/$d*$working_days; 
                        
                                                  $ma = $ma/$d*$working_days;
                        
                                                  $hra = $hra/$d*$working_days;
                        
                                                  $sp = $ctc_pay - ( $basic1 + $hra + $ca + $ma ); 
                        
                                                                                                                           
                        
                                                  /*$result = mysqli_query($con,"SELECT SUM(z.emi) as paid  FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = '$memp_id' AND z.`espay_status` IN('1','3') AND x.`esadv_id` != '' AND z.month= '$monthdt' GROUP BY z.`early_sal_req_id`");
                        
                                                   $rs =mysqli_fetch_object($result); 
                        
                                                   $result1 = mysqli_query($con,"SELECT SUM(z.emi_amount) as paid  FROM  `hr_advanceloan_request` x, `hr_advloan_emi_month_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = '$memp_id' AND z.`pay_status`  IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                        
                                                   $rs1 =mysqli_fetch_object($result1); 
                        
                                                   $result2 = mysqli_query($con,"SELECT SUM(z.amount_paid) as paid  FROM  `hr_assetfinance_request` x, `hr_assetfinance_emi_month_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = '$memp_id' AND z.`pay_status` IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                        
                                                   $rs2 =mysqli_fetch_object($result2); */
                        
                                                   $total_gross1 = $total_gross/$d*$working_days;
                        
                                                   $esi_emye1 = $esi_emye/$d*$working_days;
                        
                                                   $epf1 = $epf/$d*$working_days;
                        
                                                   $net = $total_gross1 - ($esi_emye1 + $epf1);
                        
                        
                        
                                                   $result2 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$monthdt' AND x.`status` = '1' GROUP BY x.`id` ");
                        
                                                           $total_appr_amount = 0; 
                        
                                                          while($fetch2=mysqli_fetch_object($result2))
                                             
                                                   {  
                                             
                                                   $emidetails = mysqli_query($con , "SELECT SUM(y.`appr_amount`) as amount FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid` = y.`uniqueid` AND x.`deduction_id` = '$fetch2->id' AND x.`month` = '$monthdt' AND x.`approval_status` = '2' AND y.`emp_srvc_reg_id` = '$srvc_reg_id' GROUP BY y.`emp_srvc_reg_id`");
                                             
                                                       $fetchemidetails = mysqli_fetch_object($emidetails);
                                             
                                                $appr_amount = $fetchemidetails->amount;

                                                 $total_appr_amount = $total_appr_amount + round($appr_amount);       
                                                
                                                    } $total_net = $net - $total_appr_amount;    $total_sal = $total_sal + $total_net;   
                                                
                                                    }

                                                    }                      

                                             ?>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="lvb">Leave Balance</label>
                                                <div class="input-group">
                                                   <input type="text" name="lvb" id="lvb" class="form-control" placeholder="Leave Balance" autocomplete="off" value="<?php echo $avl_blnc1; ?>" readonly>
                                                   <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="lvencshmnt">Leave Encashment</label>
                                                <input type="text" name="lvencshmnt" id="lvencshmnt" class="form-control" placeholder="Leave Encashment" autocomplete="off" value="<?php echo  $gross_amt; ?>" readonly>
                                             </div>
                                          </div>
                                   
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="noticeprd">Notice Period</label>
                                                <div class="input-group">
                                                   <input type="text" name="noticeprd" id="noticeprd" class="form-control" value="<?php echo $ftchdata_rs->noticeprd; ?>" readonly>
                                                   <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="noticeprd_apc">Notice Period(APC)</label>
                                                <div class="input-group">
                                                   <input type="text" name="noticeprd_apc" id="noticeprd_apc" class="form-control" placeholder="Resignation Date" autocomplete="off" value="<?php echo $ftchdata_rs->noticeprd_apc; ?>"readonly>
                                                   <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="sal_balance">Salary Balance</label>
                                                <input type="text" name="sal_balance" id="sal_balance" class="form-control" placeholder="Salary Balance" autocomplete="off" value="<?php echo round($total_sal);?>" readonly>
                                             </div>
                                          </div>
                                   
                                          <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="leaversn">Reason of Leave</label>
                                                <textarea name="leaversn" id="leaversn" class="form-control" rows="4" placeholder="Explain the reason of leave" style="resize: none;" readonly><?php echo $ftchdata_rs->leaversn; ?></textarea>
                                             </div>
                                          </div>
                                          <?php $cl_dtls = mysqli_query($con, "SELECT `hr_clearance`,`comm_details` FROM `hr_fnf_hrentry` WHERE `resig_id`='$hrresig_id'");
                                             $cl_row = mysqli_num_rows($cl_dtls);
                                             
                                             $cl_dtls_rs = mysqli_fetch_object($cl_dtls);?>
                                          <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="comm_details">Communication Address</label>
                                                <textarea name="comm_details" id="comm_details" class="form-control" rows="4" placeholder="Enter communication Address" style="resize: none;"  readonly><?php echo $cl_dtls_rs->comm_details; ?></textarea>
                                             </div>
                                          </div>
                                     
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="hr_clearance">Clearance</label>
                                                <div class="form-group">
                                                   <select class="form-control" name="hr_clearance" id="hr_clearance"  readonly>
                                                      <option value="<?php echo $cl_dtls_rs->hr_clearance; ?>"><?php echo $cl_dtls_rs->hr_clearance; ?></option>
                                                      <option value="yes">Yes</option>
                                                      <option value="no">No</option>
                                                   </select>
                                                </div>
                                             </div>
                                          </div>
                                       </div>

                                       <!--Checking Row Id to display Message.-->
                                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                          <?php
                                             $hrmsgresig_id = $_GET['id'];
                                             
                                             $chk_msgid = mysqli_query($con, "SELECT * FROM `hr_fnf_hrentrymsg` WHERE `resig_id`='$hrmsgresig_id'");
                                             
                                             if (mysqli_num_rows($chk_msgid) > 0) {
                                             
                                             ?>
                                          <div class="col-lg-6 col-md-4">
                                             <lable>
                                                <h5><b style="color: #752c2c;"><u>Message Details:</u></b></h5>
                                             </lable>
                                             <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                                <thead class="thead-dark" style="background-color: darkgray;" >
                                                   <tr>
                                                      <th>Sl no.</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <?php
                                                      $i = 1;
                                                      
                                                      while ($hrentry_msg_rs = mysqli_fetch_object($chk_msgid)) {
                                                      
                                                      ?>
                                                   <tr>
                                                      <td><?php echo $i; ?></td>
                                                      <td>
                                                         <?php $mdate = $hrentry_msg_rs->message_on;
                                                            $vdate = date('Y-m-d', strtotime($mdate));
                                                            
                                                            echo $vdate; ?>
                                                      </td>
                                                      <td><?php echo $hrentry_msg_rs->hr_message; ?></td>
                                                   </tr>
                                                   <?php $i++;
                                                      } ?>
                                                </tbody>
                                             </table>
                                          </div>
                                          <?php
                                             } ?>
                                          <?php
                                             $chk_salbid = mysqli_query($con,"SELECT m.* FROM (SELECT x.`mstr_id`, x.`pmonth`, x.`pyear`, x.`pd`  FROM  `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`mstr_id` = '$memp_id') AS m LEFT JOIN (SELECT x.*  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND y.`status`='0' AND x.`emp_id` = '$memp_id') AS n ON  n.`emp_id` = m.`mstr_id`");                  
                                             
                                             if (mysqli_num_rows($chk_salbid) > 0) {
                                             
                                             ?>
                                          <div class="col-lg-4 col-md-4">
                                             <lable>
                                                <h5><b style="color: #752c2c;"><u>Salary Balance Details:</u></b></h5>
                                             </lable>
                                             <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                                <thead class="thead-dark" style="background-color: darkgray;" >
                                                   <tr>
                                                      <th>Sl no.</th>
                                                      <th>Month</th>
                                                      <th>Amount</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <?php
                                                      $j = 1;
                                                      
                                                      while ($hrentry_salb_rs = mysqli_fetch_object($chk_salbid)) {

                                                         $working_days =  $hrentry_salb_rs->pd;
                                                         $year = $hrentry_salb_rs->pyear;
                                                         $month = $hrentry_salb_rs->pmonth;
                                                         $d=cal_days_in_month(CAL_GREGORIAN,$month,$year);
                                                         $last_date = $year.'-'.$month.'-'.$d.' 00:00:00';
                                                         $monthdt = $year.'-'.$month;

                                                         $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE  `id` = '$srvc_reg_id' AND `emp_srvc_reg_update` = '1'");
                                                         $fetchm = mysqli_fetch_object($sql_fetchm);
                                                      
                                                      
                                                      
                                                         $query9 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not` FROM `hr_assignment_increment_archive` WHERE `inc_final_status`='Raised' AND `row_id` = '$srvc_reg_id' AND `from_dt` >= '$monthdt' ORDER BY `id` DESC");
                                                         $count4 = mysqli_num_rows($query9);
                                                      
                                                          if ($count4 > 0) {
                                                      
                                                          $exp = mysqli_fetch_object($query9);
                                                      
                                                          $basic = $exp->basic;
                                                      
                                                          $ca = $exp->ca; 
                                                      
                                                          $ma = $exp->ma;
                                                      
                                                          $hra = $exp->hra;
                                                      
                                                          $ctc = $exp->inc_present_ctc;
                                                      
                                                          $consolidated=$exp->consolidated_or_not;
                                                      
                                                          }
                                                      
                                                          else{
                                                      
                                                           $basic = $fetchm->basic; 
                                                      
                                                           $ca = $fetchm->ca; 
                                                      
                                                           $ma = $fetchm->ma;
                                                      
                                                           $hra = $fetchm->hra;
                                                      
                                                           $ctc = $fetchm->total_ctc;
                                                      
                                                           $consolidated=$fetchm->consolidated_or_not;  
                                                      
                                                          } 

                                                        $ctc_pay = $ctc/$d*$working_days;                        
                                 
                                                       if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                                 
                                                         $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                 
                                                       $exp1 = mysqli_fetch_object($query1);
                                 
                                                       $epf_rate = $exp1->value;
                                 
                                                      $epf = $basic*$epf_rate/100;                           
                                 
                                                       $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                 
                                                       $exp2 = mysqli_fetch_object($query2);
                                 
                                                       $esi_rate = $exp2->value;                         
                                 
                                                       $gross =  ($ctc - $epf) * 100 / (100 + $esi_rate);
                                 
                                                       $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                 
                                                       $exp3 = mysqli_fetch_object($query3);
                                 
                                                       $esi_upto = $exp3->value;
                                 
                                                       if($gross>$esi_upto) {                            
                                 
                                                         $total_gross = $ctc - $epf;
                                 
                                                         $esi_appli = 'No';
                                 
                                                         $esi_emye = 0;
                                 
                                                         $esi_empr=0;
                                 
                                                       }  else {
                                 
                                                         $total_gross = $gross;
                                 
                                                         $esi_appli = 'Yes';
                                 
                                                         $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                 
                                                       $exp4 = mysqli_fetch_object($query4);
                                 
                                                       $esi_emye = $total_gross * $exp4->value/100;
                                 
                                                       $esi_empr = $gross*$esi_rate/100;         
                                 
                                                       }
                                 
                                                       } else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }
                                 
                                                       $basic1 = $basic/$d*$working_days; 
                                 
                                                       $ca = $ca/$d*$working_days; 
                                 
                                                       $ma = $ma/$d*$working_days;
                                 
                                                       $hra = $hra/$d*$working_days;
                                 
                                                       $sp = $ctc_pay - ( $basic1 + $hra + $ca + $ma ); 
                                 
                                                                                                                                
                                 
                                                       /*$result = mysqli_query($con,"SELECT SUM(z.emi) as paid  FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = '$memp_id' AND z.`espay_status` IN('1','3') AND x.`esadv_id` != '' AND z.month= '$monthdt' GROUP BY z.`early_sal_req_id`");
                                 
                                                        $rs =mysqli_fetch_object($result); 
                                 
                                                        $result1 = mysqli_query($con,"SELECT SUM(z.emi_amount) as paid  FROM  `hr_advanceloan_request` x, `hr_advloan_emi_month_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = '$memp_id' AND z.`pay_status`  IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                                 
                                                        $rs1 =mysqli_fetch_object($result1); 
                                 
                                                        $result2 = mysqli_query($con,"SELECT SUM(z.amount_paid) as paid  FROM  `hr_assetfinance_request` x, `hr_assetfinance_emi_month_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = '$memp_id' AND z.`pay_status` IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                                 
                                                        $rs2 =mysqli_fetch_object($result2); */
                                 
                                                        $total_gross1 = $total_gross/$d*$working_days;
                                 
                                                        $esi_emye1 = $esi_emye/$d*$working_days;
                                 
                                                        $epf1 = $epf/$d*$working_days;
                                 
                                                        $net = $total_gross1 - ($esi_emye1 + $epf1);
                                 
                                 
                                 
                                                        $result2 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$monthdt' AND x.`status` = '1' GROUP BY x.`id` ");
                                 
                                                                $total_appr_amount = 0; 
                                 
                                                               while($fetch2=mysqli_fetch_object($result2))
                                                      
                                                        {  
                                                      
                                                      
                                                      //echo"SELECT SUM(y.`appr_amount`) as amount FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid` = y.`uniqueid` AND x.`deduction_id` = '$fetch2->id' AND x.`month` = '$monthdt' AND x.`approval_status` = '2' AND y.`emp_srvc_reg_id` = '$srvc_reg_id' GROUP BY y.`emp_srvc_reg_id`";

                                                         $emidetails = mysqli_query($con , "SELECT SUM(y.`appr_amount`) as amount FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid` = y.`uniqueid` AND x.`deduction_id` = '$fetch2->id' AND x.`month` = '$monthdt' AND x.`approval_status` = '2' AND y.`emp_srvc_reg_id` = '$srvc_reg_id' GROUP BY y.`emp_srvc_reg_id`");
                                                      
                                                      $fetchemidetails = mysqli_fetch_object($emidetails);
                                                      
                                                      $appr_amount = $fetchemidetails->amount;
                                                      
                                                                 
                                                      
                                                      $total_appr_amount = $total_appr_amount + round($appr_amount);       
                                                      
                                                      } $total_net = $net - $total_appr_amount;                          
                                                      
                                                                           
                                                      
                                                      ?>
                                                   <tr>
                                                      <td><?php echo $j; ?></td>
                                                      <td>
                                                         <?php 
                                                            $vdate1 = date('F', strtotime($monthdt));
                                                            
                                                            echo $vdate1; ?>
                                                      </td>
                                                      <td><?php echo round($total_net);?></td>
                                                   </tr>
                                                   <?php $j++;
                                                      } ?>
                                                </tbody>
                                             </table>
                                          </div>
                                          <?php
                                             } ?>
                                       </div>
                                    </fieldset>
                                    <!-- END OF OFFICIAL DETAILS -->
                                 </div>
                                 <!-- END OF PANEL BODY -->
                              </div>
                              <!-- END OF PANEL DEFAULT -->
                              <!------------------End  OF HR Tab-->                                  
                           </div>
                           <!------------------Start OF Department Head Tab-->                 
                           <div class="tab-pane" id="dept_head">
                              <div class="panel panel-default">
                                 <div class="panel-body">
                                    <!-- START OF OFFICIAL DETAILS -->
                                    <?php
                                       $dept_resig_id = $_GET['id'];
                                       
                                       $memp_iddh = $_GET['memp_id'];
                                       
                                       $srvc_reg_iddh = $_GET['srvc_id'];
                                       
                                       $dept_data = mysqli_query($con, "SELECT * FROM `hr_fnf_deptentry` WHERE `resig_id` = '$dept_resig_id'");
                                       
                                       $row_count1 = mysqli_num_rows($dept_data);
                                       
                                       $dept_data_rs = mysqli_fetch_object($dept_data);
                                       
                                       ?>
                                    <fieldset>
                                       <legend>
                                          <h5><b style="color: #752c2c;">Department Details:</b></h5>
                                       </legend>
                                       <form action="dept_entry.php" method="post">
                                          <div class="col-lg-10">
                                             <div class="col-lg-3 col-md-6">
                                                <label for="dochndover">Documents Handover?</label>
                                             </div>
                                             <div class="col-lg-2 col-md-6">
                                                <div class="form-group">
                                                   <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $memp_iddh; ?>" readonly>
                                                   <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $dept_resig_id; ?>" readonly>
                                                   <input type="text" name="resig_id" id="resig_id" class="form-control" value="<?php if ($row_count1 > 0) {
                                                      echo $dept_data_rs->dochndover;
                                                      
                                                      } else {
                                                      
                                                      echo '';
                                                      
                                                      } ?>" readonly>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="input_fields_wrap1" id="fst_append">
                                             <div class="col-lg-10">
                                                <div class="col-lg-3 col-md-6">
                                                   <label for="documents">Documents:</label>
                                                </div>
                                                <div class="col-lg-4 col-md-4">
                                                   <?php if ($row_count1 > 0 && $dept_data_rs->dochndover == 'yes') {
                                                      $dept_docresig_id = $_GET['id'];
                                                      
                                                      $docftch = mysqli_query($con, "SELECT * from `hr_fnf_dept_dochndover` WHERE `resig_id` = '$dept_docresig_id' ");
                                                      
                                                      $k = 1;
                                                      
                                                      while ($docftch_rs = mysqli_fetch_object($docftch)) {
                                                      
                                                      ?>
                                                   <div class="form-group">
                                                      <textarea name="document" id="documents" class="form-control" placeholder="Documents Details" rows="1" readonly><?php echo $docftch_rs->document; ?></textarea>
                                                   </div>
                                                   <?php $k++;
                                                      }
                                                      
                                                      } ?>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="input_fields_wrap2">
                                             <div class="col-lg-10">
                                                <div class="col-lg-3 col-md-6">
                                                   <label for="pendworks">Pending Works:</label>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                   <?php if ($row_count1 > 0) {
                                                      $dept_pwresig_id = $_GET['id'];
                                                      
                                                      $pwftch = mysqli_query($con, "SELECT * from `hr_fnf_dept_pndngwork` WHERE `resig_id` = '$dept_pwresig_id' ");
                                                      
                                                      $l = 1;
                                                      
                                                      while ($pwftch_rs = mysqli_fetch_object($pwftch)) {
                                                      
                                                      ?>
                                                   <div class="form-group">
                                                      <textarea name="pndngworks[]" id="pndngworks" class="form-control" placeholder="Pending Details" rows="1" readonly><?php echo $pwftch_rs->pndngwork; ?></textarea>
                                                   </div>
                                                   <?php $l++;
                                                      }
                                                      
                                                      } ?>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-10">
                                             <div class="col-lg-3 col-md-6">
                                                <label for="dept_clearance">Clearance</label>
                                             </div>
                                             <div class="col-lg-2 col-md-6">
                                                <div class="form-group">
                                                   <input type="text" name="resig_id" id="resig_id" class="form-control" value="<?php if ($row_count1 > 0) {
                                                      echo $dept_data_rs->dept_clearance;
                                                      
                                                      } else {
                                                      
                                                      echo '';
                                                      
                                                      } ?>" readonly>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-10" style="margin-bottom:20px; margin-right:100px;">
                                          </div>
                                          <div class="col-lg-12" style="margin-bottom:20px;">
                                             <?php if ($row_count1 > 0) {
                                                $dept_resig_id = $_GET['id'];
                                                
                                                $deptentry_msg = mysqli_query($con, "SELECT `dept_message`, `msg_on` FROM  `hr_fnf_deptentrymsg` WHERE `resig_id` = '$dept_resig_id'");
                                                
                                                if (mysqli_num_rows($deptentry_msg) > 0) { ?>
                                             <div class="col-lg-9 col-md-4">
                                                <lable>
                                                   <h5><b style="color: #752c2c;"><u>Message Details:</u></b></h5>
                                                </lable>
                                                <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                                   <thead>
                                                      <tr>
                                                         <th>Sl no.</th>
                                                         <th>Date</th>
                                                         <th>Message</th>
                                                      </tr>
                                                   </thead>
                                                   <tbody>
                                                      <?php
                                                         $m = 1;
                                                         
                                                         //echo mysqli_error($con);
                                                         
                                                         while ($deptentry_msg_rs = mysqli_fetch_object($deptentry_msg)) {
                                                         
                                                         ?>
                                                      <tr>
                                                         <td><?php echo $m; ?></td>
                                                         <td><?php $deptmsg = $deptentry_msg_rs->msg_on;
                                                            $deptmsg1 = date('Y-m-d', strtotime($deptmsg));
                                                            
                                                            echo $deptmsg1;
                                                            
                                                            ?></td>
                                                         <td><?php echo $deptentry_msg_rs->dept_message; ?></td>
                                                      </tr>
                                                      <?php $m++;
                                                         } ?>
                                                   </tbody>
                                                </table>
                                             </div>
                                             <?php
                                                }
                                                
                                                } ?>
                                          </div>
                                       </form>
                                    </fieldset>
                                    <!-- END OF OFFICIAL DETAILS -->
                                 </div>
                                 <!-- END OF PANEL BODY -->
                              </div>
                              <!-- END OF PANEL DEFAULT -->
                              <!------------------End  OF Dept Head Tab-->                                 
                           </div>
                           <!------------------Start  OF Admin Tab-->                           
                           <div class="tab-pane" id="admin">
                              <!--cHECKING WHETHER RESIGNATION ID EXIST OR NOT-->
                              <?php $adm_resig_id = $_GET['id'];
                                 $memp_id = $_GET['memp_id'];
                                 
                                 $srvc_reg_id = $_GET['srvc_id'];
                                 
                                 $adm_ftch = mysqli_query($con, "SELECT * FROM `hr_fnf_adminentry` WHERE `resig_id` ='$adm_resig_id'");
                                 
                                 //**************Exist .
                                 
                                 $adm_row_count = mysqli_num_rows($adm_ftch);
                                 
                                 $adm_ftch_rs = mysqli_fetch_object($adm_ftch);
                                 
                                 ?>
                              <div class="panel panel-default">
                                 <div class="panel-body">
                                    <!-- START OF OFFICIAL DETAILS -->
                                    <fieldset style="margin-left: 10px;">
                                       <legend>
                                          <h5><b style="color: #752c2c;">Admin Details:</b></h5>
                                       </legend>
                                       <form  method="post">
                                          <div class="col-lg-12">
                                             <div class="col-lg-2 col-md-6">
                                                <div class="form-group">
                                                   <label for="">Asset Used:</label>
                                                </div>
                                             </div>
                                             <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                   <label for="asset_no">Asset Name</label>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <label for="reco_status">Recovery Status</label>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <label for="charges">Charges</label>
                                                </div>
                                             </div>
                                          </div>
                                          <?php
                                             if ($adm_row_count > 0) {
                                             
                                                 $adm_resig_id1 = $_GET['id'];
                                             
                                                 $ftchasset = mysqli_query($con, "SELECT * FROM `hr_fnf_adminassetdtls` WHERE `resig_id`='$adm_resig_id1' ");
                                             
                                                 if (mysqli_num_rows($ftchasset) > 0) {
                                             
                                                     $n = 1;
                                             
                                                     while ($ftchasset_rs = mysqli_fetch_object($ftchasset)) {
                                             
                                             ?>
                                          <div class="col-lg-12">
                                             <div class="col-lg-2 col-md-6">
                                                <div class="form-group">
                                                   <label for="emp" style="float: right"><?php echo $n; ?></label>
                                                </div>
                                             </div>
                                             <?php
                                                $asset_no = $ftchasset_rs->asset_no;
                                                
                                                $ftchasset_name = mysqli_query($con, "SELECT DISTINCT z.name, y.description FROM `aset_stock_assaignment` x, `aset_stock_entry` y, `aset_item_creation` z WHERE x.`asset_no` = y.`auto_serial` AND y.`item_name` = z.`id` AND x.`asset_no` = '$asset_no' ");
                                                
                                                $ftchasset_name_rs = mysqli_fetch_object($ftchasset_name);
                                                
                                                ?>
                                             <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                   <input type="text" name="asset_no" id="asset_no" class="form-control" value="<?php echo $ftchasset_name_rs->name . '(' . $ftchasset_name_rs->description . ')' ?>" readonly>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <input type="text" name="reco_status" id="reco_status" class="form-control" value="<?php if ($ftchasset_rs->reco_status == 0) {
                                                      echo 'Recovered';
                                                      
                                                      } else {
                                                      
                                                      echo 'Not Recovered';
                                                      
                                                      } ?>" readonly>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <input type="text" name="charges" id="charges"  onkeyup="Calculation()" class="form-control charges" value="<?php echo $ftchasset_rs->charges; ?>" <?php if ($ftchasset_rs->reco_status == 0) {
                                                      echo 'readonly';
                                                      
                                                      } ?>>
                                                </div>
                                             </div>
                                          </div>
                                          <?php $n++;
                                             }
                                             
                                             }
                                             
                                             } else { ?>
                                          <?php
                                             $memp_id3 = $_GET['memp_id'];
                                             
                                             $srvc_reg_id3 = $_GET['srvc_id'];
                                             
                                             $ftchasset = mysqli_query($con, "SELECT z.`name`, y.`description`, x.`recovery_date`, x.`status`, x.`asset_no` FROM `aset_stock_assaignment` x, `aset_stock_entry` y, `aset_item_creation` z WHERE x.`asset_no` = y.`auto_serial` AND y.`item_name` = z.`id` AND `assaign_to`='$memp_id3' ");
                                             
                                             echo mysqli_error($con);
                                             
                                             $i = 1;
                                             
                                             while ($ftchasset_rs = mysqli_fetch_object($ftchasset)) {
                                             
                                             ?>
                                          <div class="col-lg-12">
                                             <div class="col-lg-2 col-md-6">
                                                <div class="form-group">
                                                   <label for="emp" style="float: right"><?php echo $i; ?></label>
                                                </div>
                                             </div>
                                             <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                   <input type="hidden" name="asset_no[]" id="asset_no" class="form-control" value="<?php echo $ftchasset_rs->asset_no ?>" readonly>
                                                   <input type="text" name="" id="asset_no" class="form-control" value="<?php echo $ftchasset_rs->name . '(' . $ftchasset_rs->description . ')' ?>" readonly>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <input type="text" name="" id="reco_status" class="form-control" value="<?php if ($ftchasset_rs->status == 0) {
                                                      echo 'recovered';
                                                      
                                                      } else {
                                                      
                                                      echo 'Not recovered';
                                                      
                                                      } ?>" readonly>
                                                   <input type="hidden" name="reco_status[]" id="reco_status" class="form-control" value="<?php $ftchasset_rs->status; ?>" readonly>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <input type="text" name="charges[]" id="charges"  onkeyup="Calculation()" class="form-control charges" value="" readonly>
                                                </div>
                                             </div>
                                          </div>
                                          <?php $i++;
                                             } ?>  
                                          <?php
                                             }
                                             
                                             ?>
                                          <div class="col-lg-12">
                                             <div class="col-lg-6 col-md-6">
                                             </div>
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <label for="sum_total">Sum Total</label>
                                                </div>
                                             </div>
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <input type="text" name="sum_total" id="sum_total" class="form-control" value="<?php
                                                      if ($adm_row_count > 0) {
                                                      
                                                          echo $adm_ftch_rs->asset_pen_charges;
                                                      
                                                      } else {
                                                      
                                                          echo '';
                                                      
                                                      } ?>" readonly>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-12">
                                             <div class="col-lg-2 col-md-6">
                                                <div class="form-group">
                                                   <label for="admin_clearance" >Clearance</label>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-6">
                                                <div class="form-group">
                                                   <div class="input-group">
                                                      <input type="text" name="" id="" class="form-control" value="<?php
                                                         if ($adm_row_count > 0) {
                                                         
                                                             echo $adm_ftch_rs->admin_clearance;
                                                         
                                                         } else {
                                                         
                                                             echo '';
                                                         
                                                         } ?>" readonly>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                          <!--Checking Row Id to display Message.-->
                                          <?php $adm_resig_id3 = $_GET['id'];
                                             $ftchrwadm = mysqli_query($con, "SELECT * FROM `hr_fnf_adminentrymsg` WHERE `resig_id`='$adm_resig_id3'");
                                             
                                             if (mysqli_num_rows($ftchrwadm) > 0) { ?>
                                          <lable>
                                             <h5><b style="color: #752c2c;"><u>Message Details:</u></b></h5>
                                          </lable>
                                          <div class="col-lg-12" style="margin-bottom:20px;">
                                             <div class="col-lg-9 col-md-4">
                                                <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                                   <thead>
                                                      <tr>
                                                         <th>Sl no.</th>
                                                         <th>Date</th>
                                                         <th>Message</th>
                                                      </tr>
                                                   </thead>
                                                   <tbody>
                                                      <?php
                                                         $o = 1;
                                                         
                                                         while ($admentry_msg_rs = mysqli_fetch_object($ftchrwadm)) {
                                                         
                                                         ?>
                                                      <tr>
                                                         <td><?php echo $o; ?></td>
                                                         <td><?php $adminmsg = $admentry_msg_rs->msg_on;
                                                            $adminmsg1 = date('Y-m-d', strtotime($adminmsg));
                                                            
                                                            echo $adminmsg1; ?></td>
                                                         <td><?php echo $admentry_msg_rs->admin_message; ?></td>
                                                      </tr>
                                                      <?php $o++;
                                                         } ?>
                                                   </tbody>
                                                </table>
                                             </div>
                                          </div>
                                          <?php
                                             } ?>  
                                       </form>
                                    </fieldset>
                                    <!-- END OF OFFICIAL DETAILS -->
                                 </div>
                                 <!-- END OF PANEL BODY -->
                              </div>
                              <!-- END OF PANEL DEFAULT -->
                              <!------------------End  OF Admin Tab-->                          
                           </div>
                           <!------------------Start of Finance Tab-->                            
                           <div class="tab-pane" id="finance">
                              <!--CHECKING WHETHER RESIGNATION ID EXIST OR NOT-->
                              <?php
                                 //-----------------------------Checking loan id present in table or not
                                 
                                 // Fetching sum of total credit amount.
                                 
                                 $creditamt = mysqli_query($con, "SELECT SUM(x.`l_amount`) as creditamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y, `hr_advanceloan_request` l WHERE l.`req_id` = x.`req_id` AND l.`fullname_id` = '$memp_id4' AND l.`loan_id` != '' AND x.`payent_id`=y.`id` AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2' AND l.`status` = '1' AND l.`f_app` = '4' GROUP BY l.`req_id`");
                                 
                                 $creditamtrw = mysqli_num_rows($creditamt);
                                 
                                 $creditamtrs = mysqli_fetch_object($creditamt);
                                 
                                 $creditamount = $creditamtrs->creditamount;
                                 
                                 // Fetching sum of total paid amount from monthly EMI payment.
                                 
                                 $emipaidamt = mysqli_query($con, "SELECT SUM(x.`amount_paid`) as emipaidamount FROM `hr_advloan_emi_month_details` x, `hr_advanceloan_request` l WHERE l.`req_id` = x.`req_id` AND l.`fullname_id` = '$memp_id4' AND l.`loan_id` != '' AND x.`pay_status`='3' AND l.`status` = '1' GROUP BY l.`req_id`");
                                 
                                 $emipaidamtrw = mysqli_num_rows($emipaidamt);
                                 
                                 $emipaidamtrs = mysqli_fetch_object($emipaidamt);
                                 
                                 $emipaidamount = $emipaidamtrs->emipaidamount;
                                 
                                 // Fetching sum of total debit amount.
                                 
                                 $disbursamt = mysqli_query($con, "SELECT SUM(x.`l_amount`) as disburseamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y, `hr_advanceloan_request` l WHERE l.`req_id` = x.`req_id` AND l.`fullname_id` = '$memp_id4' AND l.`loan_id` != '' AND x.`payent_id`=y.`id` AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2' AND l.`status` = '1' AND l.`f_app` = '4'    GROUP BY l.`req_id`");
                                 
                                 $disbursamtrw = mysqli_num_rows($disbursamt);
                                 
                                 $disbursamtrs = mysqli_fetch_object($disbursamt);
                                 
                                 $disbursamount = $disbursamtrs->disburseamount;
                                 
                                 if ($creditamtrw > 0) {
                                 
                                     $creditamount = $creditamount;
                                 
                                 } else {
                                 
                                     $creditamount = 0;
                                 
                                 }
                                 
                                 if ($emipaidamtrw > 0) {
                                 
                                     $emipaidamount = $emipaidamount;
                                 
                                 } else {
                                 
                                     $emipaidamount = 0;
                                 
                                 }
                                 
                                 $paidamount = $creditamount + $emipaidamount;
                                 
                                 $balance = $disbursamount - $paidamount;
                                 
                                 // Fetching sum of total debit amount which is disburse amount.
                                 
                                 $disbursamt = mysqli_query($con, "SELECT SUM(x.`afl_amount`) as disburseamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y, `hr_assetfinance_request` z WHERE x.`payent_id`=y.`id` AND x.`astfinl_id`=z.`astfinl_id` AND z.`name_id` = '$memp_id4' AND z.`status`='1' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2' AND z.`f_app` = '4' GROUP BY z.`astfinl_id`");
                                 
                                 $disbursamtrw = mysqli_num_rows($disbursamt);
                                 
                                 if ($disbursamtrw > 0) {
                                 
                                     $disbursamtrs = mysqli_fetch_object($disbursamt);
                                 
                                     $disbursamount = $disbursamtrs->disburseamount;
                                 
                                 } else {
                                 
                                     $disbursamount = 0;
                                 
                                 }
                                 
                                 // Fetching sum of total credit amount.
                                 
                                 $creditamt = mysqli_query($con, "SELECT SUM(x.`afll_amount`) as creditamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y, `hr_assetfinance_request` z WHERE x.`payent_id`=y.id AND x.`astfinl_id`=z.`astfinl_id` AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2' AND z.`name_id` = '$memp_id4' AND z.`status`='1' AND z.`f_app` = '4'   GROUP BY z.`astfinl_id`");
                                 
                                 $creditamtrw = mysqli_num_rows($creditamt);
                                 
                                 if ($creditamtrw > 0) {
                                 
                                     $creditamtrs = mysqli_fetch_object($creditamt);
                                 
                                     $creditamount = $creditamtrs->creditamount;
                                 
                                 } else {
                                 
                                     $creditamount = 0;
                                 
                                 }
                                 
                                 // Fetching sum of total paid amount from monthly EMI payment.
                                 
                                 $emipaidamt = mysqli_query($con, "SELECT SUM(x.`amount_paid`) as emipaidamount FROM `hr_assetfinance_emi_month_details` x, `hr_assetfinance_request` y WHERE x.`astfinl_id`=y.`astfinl_id` AND x.`pay_status`='3' AND y.`status`='1' AND y.`name_id` = '$memp_id4'  GROUP BY y.`astfinl_id`");
                                 
                                 $emipaidamtrw = mysqli_num_rows($emipaidamt);
                                 
                                 if ($emipaidamtrw > 0) {
                                 
                                     $emipaidamtrs = mysqli_fetch_object($emipaidamt);
                                 
                                     $emipaidamount = $emipaidamtrs->emipaidamount;
                                 
                                 } else {
                                 
                                     $emipaidamount = 0;
                                 
                                 }
                                 
                                 $paidmount = $creditamount + $emipaidamount;
                                 
                                 $pendingamt = $disbursamount - $paidmount;
                                 
                                 $emidueamt = mysqli_query($con, "SELECT SUM(z.emi) as emidueamount FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = '$memp_id4' AND x.`status`='1' AND z.`espay_status` = '1' AND x.`esadv_id` != '' GROUP BY x.`early_sal_req_id`");
                                 
                                 $emidueamtrw = mysqli_num_rows($emidueamt);
                                 
                                 if ($emidueamtrw > 0) {
                                 
                                     $emidueamtrs = mysqli_fetch_object($emidueamt);
                                 
                                     $emidueamount = $emidueamtrs->emidueamount;
                                 
                                 } else {
                                 
                                     $emidueamount = 0;
                                 
                                 }
                                 
                                 
                                 
                                 $expns_details = mysqli_query($con, "SELECT SUM(CASE WHEN `amnttyp` = 'debit' THEN `amount` END) as total1, SUM(CASE WHEN `amnttyp` = 'credit' THEN `amount` END) as total2 FROM `exp_employee_ledger` WHERE `empname` = '$memp_id4' GROUP BY `id`");
                                 
                                     $expns_details_rw = mysqli_num_rows($expns_details);
                                 
                                     $expns_details_rs = mysqli_fetch_object($expns_details);
                                 
                                 
                                 
                                     $expns_amount = $expns_details_rs->total2 - $expns_details_rs->total1;
                                 
                                 
                                 
                                 
                                 
                                 ?>
                              <?php
                                 $fin_clearance = mysqli_query($con, "SELECT `fin_clearance`, `other_due` FROM `hr_fnf_financeentry` WHERE `resig_id` = '$adm_resig_id'");
                                 
                                 $finclearance_exist = mysqli_num_rows($fin_clearance);
                                 
                                 $finclearance_rs = mysqli_fetch_object($fin_clearance); ?>
                              <div class="panel panel-default">
                                 <div class="panel-body">
                                    <!-- START OF OFFICIAL DETAILS -->
                                    <fieldset style="margin-left: 10px;">
                                       <legend>
                                          <h5><b style="color: #752c2c;">Finance Details:</b></h5>
                                       </legend>
                                       <form action="entrychk.php" method="post">
                                          <div class="col-lg-12">
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <label for="emp">Early salary</label>
                                                </div>
                                             </div>
                                             <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                   <input type="text" name="early_sal" id="early_sal" class="form-control" value="<?php echo $emidueamount; ?>" readonly>
                                                   <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $_GET['memp_id']; ?>" readonly>
                                                   <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $_GET['id']; ?>" readonly>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-12">
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <label for="emp">Loan Advance</label>
                                                </div>
                                             </div>
                                             <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                   <input type="text" name="l_adv" id="l_adv" class="form-control" value="<?php echo $balance; ?>" readonly>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-12">
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <label for="emp">Asset Finance</label>
                                                </div>
                                             </div>
                                             <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                   <input type="text" name="asset_fin" id="asset_fin" class="form-control" value="<?php echo $pendingamt; ?>" readonly>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-12">
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <label for="emp">Expense Dues</label>
                                                </div>
                                             </div>
                                             <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                   <input type="text" name="exp_due" id="exp_due" class="form-control" value="<?php echo $expns_amount; ?>"  readonly>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-12">
                                             <div class="col-lg-3 col-md-6">
                                                <div class="form-group">
                                                   <label for="emp">Other Dues</label>
                                                </div>
                                             </div>
                                             <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                   <input type="text" name="other_due" id="other_due" class="form-control" value="<?php if ($finclearance_exist > 0) {
                                                      echo $finclearance_rs->other_due;
                                                      
                                                      } else {
                                                      
                                                      echo '';
                                                      
                                                      } ?>" readonly>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-12">
                                             <div class="col-lg-2 col-md-6">
                                                <div class="form-group">
                                                   <label for="emp" >Clearance</label>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-6">
                                                <div class="form-group">
                                                   <div class="input-group">
                                                      <input type="text" name="other_due" id="other_due" class="form-control" value="<?php if ($finclearance_exist > 0) {
                                                         echo $finclearance_rs->fin_clearance;
                                                         
                                                         } else {
                                                         
                                                         echo '';
                                                         
                                                         } ?>" readonly>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                          <!--Checking Row Id to display Message.-->
                                          <?php $fin_resig_id2 = $_GET['id'];
                                             $ftchrw1 = mysqli_query($con, "SELECT * FROM `hr_fnf_financeentrymsg` WHERE `resig_id`='$fin_resig_id2'");
                                             
                                             if (mysqli_num_rows($ftchrw1) > 0) { ?>
                                          <div class="col-lg-12" style="margin-bottom:20px;">
                                             <div class="col-lg-9 col-md-4">
                                                <lable>
                                                   <h5><b style="color: #752c2c;"><u>Message Details:</u></b></h5>
                                                </lable>
                                                <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                                   <thead>
                                                      <tr>
                                                         <th>Sl no.</th>
                                                         <th>Date</th>
                                                         <th>Message</th>
                                                      </tr>
                                                   </thead>
                                                   <tbody>
                                                      <?php
                                                         $p = 1;
                                                         
                                                         while ($finentry_msg_rs = mysqli_fetch_object($ftchrw1)) {
                                                         
                                                         ?>
                                                      <tr>
                                                         <td><?php echo $p; ?></td>
                                                         <td><?php $finmsg = $finentry_msg_rs->created_on;
                                                            $finmsg1 = date('Y-m-d', strtotime($finmsg));
                                                            
                                                            echo $finmsg1; ?></td>
                                                         <td><?php echo $finentry_msg_rs->fin_message; ?></td>
                                                      </tr>
                                                      <?php $p++;
                                                         } ?>
                                                   </tbody>
                                                </table>
                                             </div>
                                          </div>
                                          <?php
                                             } ?>  
                                       </form>
                                    </fieldset>
                                    <!-- END OF OFFICIAL DETAILS -->
                                 </div>
                                 <!-- END OF PANEL BODY -->
                              </div>
                              <!-- END OF PANEL DEFAULT -->
                              <!------------------End  OF Finance Tab-->                                  
                           </div>
                           <!------------------Start Of Super Admin Tab-->                        
                           <div class="tab-pane" id="super_admin">
                              <!--CHECKING WHETHER RESIGNATION ID EXIST OR NOT-->
                              <?php $supa_resig_id = $_GET['id'];
                                 $supa_memp_id = $_GET['memp_id'];
                                 
                                 $supa_srvc_reg_id = $_GET['srvc_id'];
                                 
                                 ?>
                              <div class="panel panel-default">
                                 <div class="panel-body">
                                    <!-- START OF OFFICIAL DETAILS -->
                                    <fieldset>
                                       <legend>
                                          <h5><b style="color: #752c2c;">Super Admin Details:</b></h5>
                                       </legend>
                                       <div class="row">
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                             <div class="col-lg-6">
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="pendingmonth">Pending Months</label>
                                                      </div>
                                                   </div>
                                                </div>
                                                <?php
                                                   $sa_sal_chk = mysqli_query($con,"SELECT m.* FROM (SELECT x.`mstr_id`, x.`pmonth`, x.`pyear`, x.`pd`  FROM  `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`mstr_id` = '$supa_memp_id') AS m LEFT JOIN (SELECT x.*  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND y.`status`='0' AND x.`emp_id` = '$supa_memp_id') AS n ON  n.`emp_id` = m.`mstr_id`");
                                                   
                                                   $sa_sal_chk_row = mysqli_num_rows($sa_sal_chk);
                                                   
                                                   if ($sa_sal_chk_row > 0) {
                                                   
                                                       $total_salary = 0;
                                                   
                                                       while ($sa_sal_chk_rs = mysqli_fetch_object($sa_sal_chk)) {
                                                   
                                                   
                                                   
                                                         $working_days =  $sa_sal_chk_rs->pd;
                                                   
                                                                          
                                                   
                                                   
                                                   
                                                         $year = $sa_sal_chk_rs->pyear;
                                                   
                                                         $month = $sa_sal_chk_rs->pmonth;
                                                   
                                                   
                                                   
                                                         $d=cal_days_in_month(CAL_GREGORIAN,$month,$year);
                                                   
                                                         $last_date = $year.'-'.$month.'-'.$d.' 00:00:00';
                                                   
                                                   
                                                   
                                                         $monthdt = $year.'-'.$month;
                                                   
                                                   
                                                   
                                                         $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE  `id` = '$srvc_reg_id' AND `emp_srvc_reg_update` = '1'");
                                                   
                                                   
                                                   
                                                         $fetchm = mysqli_fetch_object($sql_fetchm);
                                                   
                                                   
                                                   
                                                         $query9 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not` FROM `hr_assignment_increment_archive` WHERE `inc_final_status`='Raised' AND `row_id` = '$srvc_reg_id' AND `from_dt` >= '$monthdt' ORDER BY `id` DESC");                          
                                                   
                                                                              $count4 = mysqli_num_rows($query9);
                                                   
                                                           if ($count4 > 0)
                                                   
                                                           {
                                                   
                                                           $exp = mysqli_fetch_object($query9);
                                                   
                                                           $basic = $exp->basic;
                                                   
                                                           $ca = $exp->ca; 
                                                   
                                                           $ma = $exp->ma;
                                                   
                                                           $hra = $exp->hra;
                                                   
                                                           $ctc = $exp->inc_present_ctc;
                                                   
                                                           $consolidated=$exp->consolidated_or_not;
                                                   
                                                           }
                                                   
                                                           else{
                                                   
                                                            $basic = $fetchm->basic; 
                                                   
                                                            $ca = $fetchm->ca; 
                                                   
                                                            $ma = $fetchm->ma;
                                                   
                                                            $hra = $fetchm->hra;
                                                   
                                                            $ctc = $fetchm->total_ctc;
                                                   
                                                            $consolidated=$fetchm->consolidated_or_not;  
                                                   
                                                           } 
                                                   
                                                   
                                                   
                                                   
                                                   
                                                                              $ctc_pay = $ctc/$d*$working_days;                        
                                                   
                                                                             if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                                                   
                                                                               $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                                   
                                                                             $exp1 = mysqli_fetch_object($query1);
                                                   
                                                                             $epf_rate = $exp1->value;
                                                   
                                                                            $epf = $basic*$epf_rate/100;                           
                                                   
                                                                             $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                                   
                                                                             $exp2 = mysqli_fetch_object($query2);
                                                   
                                                                             $esi_rate = $exp2->value;                         
                                                   
                                                                             $gross =  ($ctc - $epf) * 100 / (100 + $esi_rate);
                                                   
                                                                             $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                                   
                                                                             $exp3 = mysqli_fetch_object($query3);
                                                   
                                                                             $esi_upto = $exp3->value;
                                                   
                                                                             if($gross>$esi_upto) {                            
                                                   
                                                                               $total_gross = $ctc - $epf;
                                                   
                                                                               $esi_appli = 'No';
                                                   
                                                                               $esi_emye = 0;
                                                   
                                                                               $esi_empr=0;
                                                   
                                                                             }  else {
                                                   
                                                                               $total_gross = $gross;
                                                   
                                                                               $esi_appli = 'Yes';
                                                   
                                                                               $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                                   
                                                                             $exp4 = mysqli_fetch_object($query4);
                                                   
                                                                             $esi_emye = $total_gross * $exp4->value/100;
                                                   
                                                                             $esi_empr = $gross*$esi_rate/100;         
                                                   
                                                                             }
                                                   
                                                                             } else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }
                                                   
                                                                             $basic1 = $basic/$d*$working_days; 
                                                   
                                                                             $ca = $ca/$d*$working_days; 
                                                   
                                                                             $ma = $ma/$d*$working_days;
                                                   
                                                                             $hra = $hra/$d*$working_days;
                                                   
                                                                             $sp = $ctc_pay - ( $basic1 + $hra + $ca + $ma ); 
                                                   
                                                                                                                                                      
                                                   
                                                                             /*$result = mysqli_query($con,"SELECT SUM(z.emi) as paid  FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = '$memp_id' AND z.`espay_status` IN('1','3') AND x.`esadv_id` != '' AND z.month= '$monthdt' GROUP BY z.`early_sal_req_id`");
                                                   
                                                                              $rs =mysqli_fetch_object($result); 
                                                   
                                                                              $result1 = mysqli_query($con,"SELECT SUM(z.emi_amount) as paid  FROM  `hr_advanceloan_request` x, `hr_advloan_emi_month_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = '$memp_id' AND z.`pay_status`  IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                                                   
                                                                              $rs1 =mysqli_fetch_object($result1); 
                                                   
                                                                              $result2 = mysqli_query($con,"SELECT SUM(z.amount_paid) as paid  FROM  `hr_assetfinance_request` x, `hr_assetfinance_emi_month_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = '$memp_id' AND z.`pay_status` IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                                                   
                                                                              $rs2 =mysqli_fetch_object($result2);*/ 
                                                   
                                                                              $total_gross1 = $total_gross/$d*$working_days;
                                                   
                                                                              $esi_emye1 = $esi_emye/$d*$working_days;
                                                   
                                                                              $epf1 = $epf/$d*$working_days;
                                                   
                                                                              $net = $total_gross1 - ($esi_emye1 + $epf1);
                                                   
                                                   
                                                   
                                                                           $result2 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$monthdt' AND x.`status` = '1' GROUP BY x.`id` ");
                                                   
                                                                              $total_appr_amount = 0; 
                                                   
                                                                              while($fetch2=mysqli_fetch_object($result2))
                                                                              {  
                                                   
                                                   
                                                   
                                                                           $emidetails = mysqli_query($con , "SELECT SUM(y.`appr_amount`) as amount FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid` = y.`uniqueid` AND x.`deduction_id` = '$fetch2->id' AND x.`month` = '$monthdt' AND x.`approval_status` = '2' AND y.`emp_srvc_reg_id` = '$srvc_reg_id' GROUP BY y.`emp_srvc_reg_id`");
                                                   
                                                                      $fetchemidetails = mysqli_fetch_object($emidetails);
                                                   
                                                   $appr_amount = $fetchemidetails->amount;
                                                   
                                                                  
                                                   
                                                    $total_appr_amount = $total_appr_amount + round($appr_amount);       
                                                   
                                                       } $total_net = $net - $total_appr_amount; $total_salary = $total_salary + $total_net;
                                                   
                                                   ?>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="emp" >
                                                         <?php
                                                            $months = $sa_sal_chk_rs->pyear.'-'.$sa_sal_chk_rs->pmonth;
                                                            
                                                            $months1 = date('F', strtotime($months));
                                                            
                                                            echo $months1; ?></label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="month" id="month" class="form-control" value="<?php echo round($total_net);?>" readonly>
                                                         <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $supa_memp_id; ?> " >
                                                         <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $supa_resig_id; ?>" >
                                                      </div>
                                                   </div>
                                                </div>
                                                <?php 
                                                   } 
                                                   
                                                   echo '<input type="hidden" name="sal_amount" id="sal_amount" value="'.$total_salary.'">';
                                                   
                                                   } ?>
                                                <?php
                                                   $supa_details = mysqli_query($con, "SELECT * FROM `hr_fnf_supadmentry` WHERE `resig_id` = '$supa_resig_id'");
                                                   
                                                   $supa_row_count = mysqli_num_rows($supa_details);
                                                   
                                                   $supa_details_rs = mysqli_fetch_object($supa_details);
                                                   
                                                   ?>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="lv_encsh" >Leave Encashment</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="lv_encsh" id="lv_encsh" class="form-control" value="<?php echo  $gross_amt; ?>"  readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="ded" >DED</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="ded" id="ded" class="form-control" value="<?php if ($supa_row_count > 0) {
                                                            echo $supa_details_rs->ded;
                                                            
                                                            } else {
                                                            
                                                            echo '';
                                                            
                                                            } ?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <?php
                                                   $resigid_sa2 = $_GET['id'];
                                                   
                                                   $fin_due = mysqli_query($con, "SELECT `total_due` FROM `hr_fnf_financeentry` WHERE  `resig_id` = '$resigid_sa2'");
                                                   
                                                   $fin_due_row = mysqli_num_rows($fin_due);
                                                   
                                                   $fin_due_rs = mysqli_fetch_object($fin_due); ?>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="fin_due" >Finance Due</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="fin_due" id="fin_due" class="form-control" value="<?php if ($fin_due_row > 0) {
                                                            echo $fin_due_rs->total_due;
                                                            
                                                            } else {
                                                            
                                                            echo '';
                                                            
                                                            } ?>"  readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <?php
                                                   $resigid_sa3 = $_GET['id'];
                                                   
                                                   $adm_due = mysqli_query($con, "SELECT asset_pen_charges FROM hr_fnf_adminentry WHERE  resig_id = '$resigid_sa3'");
                                                   
                                                   $adm_due_row = mysqli_num_rows($adm_due);
                                                   
                                                   $adm_due_rs = mysqli_fetch_object($adm_due); ?>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="adm_due" >Admin Due</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="adm_due" id="adm_due" class="form-control" value="<?php if ($adm_due_row > 0) {
                                                            echo $adm_due_rs->asset_pen_charges;
                                                            
                                                            } else {
                                                            
                                                            echo '';
                                                            
                                                            } ?>" readonly >
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="fnl_payment" >Final Payment</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="fnl_payment" id="fnl_payment" class="form-control" value="<?php if ($supa_row_count > 0) {
                                                            echo $supa_details_rs->finl_pay;
                                                            
                                                            } else {
                                                            
                                                            echo '';
                                                            
                                                            } ?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="sa_clearance" >Clearance</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="sa_clearance" id="sa_clearance" class="form-control" value="<?php if ($supa_row_count > 0) {
                                                            echo $supa_details_rs->sa_clearance;
                                                            
                                                            } else {
                                                            
                                                            echo '';
                                                            
                                                            } ?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <?php $ftchdata = mysqli_query($con, "SELECT x.* FROM `fin_fnf` x WHERE x.`id` = '$supa_resig_id'");
                                                $ftchdata_rs = mysqli_fetch_object($ftchdata); ?>
                                             <div class="col-lg-6">
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="dor" >DOR</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-4">
                                                      <div class="form-group">
                                                         <input type="text" name="dor" id="dor" class="form-control" value="<?php echo $ftchdata_rs->regndt; ?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="noticeprd" >Notice Period</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-4">
                                                      <div class="form-group">
                                                         <div class="input-group">
                                                            <input type="text" name="noticeprd" id="noticeprd" class="form-control" value="<?php echo $ftchdata_rs->noticeprd; ?>" readonly >
                                                            <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="lwd" >Last Working Day</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-4">
                                                      <div class="form-group">
                                                         <input type="text" name="lwd" id="lwd" class="form-control" value="<?php echo $ftchdata_rs->lastdt; ?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="awd" >Actual Last Working Day</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-4">
                                                      <div class="form-group">
                                                         <?php 
                                                            $regn_dt = $ftchdata_rs->regndt;
                                                            
                                                            $acp_notice_period = $ftchdata_rs->noticeprd_apc;
                                                            
                                                            $lastWorkDate = strtotime("+".$acp_notice_period." days", strtotime($regn_dt));?>
                                                         <input type="text" name="alwd" id="alwdsa" class="form-control" value="<?php echo date("Y-m-d", $lastWorkDate); ?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="dif" >Difference</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-4 col_md-4">
                                                      <div class="form-group">
                                                         <input type="text" name="dif" id="dif" class="form-control" value="<?php echo $diff;?>" readonly >
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="waiver_acpt" >Waiver ACPT</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-4 col_md-4">
                                                      <div class="form-group">
                                                         <input type="text" name="waiver_acpt" id="waiver_acpt" class="form-control" value="<?php if ($supa_row_count > 0) {
                                                            echo $supa_details_rs->waiver_acpt;
                                                            
                                                            } else {
                                                            
                                                            echo '';
                                                            
                                                            } ?>" readonly >
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <label for="cl_details" ><u><b style="color: #752c2c;">Clearance Details</b></u></label>
                                                </div>
                                             </div>
                                             <?php
                                                $hr_clearance = mysqli_query($con, "SELECT `hr_clearance`, `clearance_on` FROM `hr_fnf_hrentry` WHERE `resig_id` = '$supa_resig_id'");
                                                
                                                $hrclearance_rs = mysqli_fetch_object($hr_clearance);
                                                
                                                $hrclearance_rw = mysqli_num_rows($hr_clearance); ?>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="hr_cl" >HR Clearance:</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-1 col-md-6" style="float:left" >
                                                      <p><?php if ($hrclearance_rw > 0) {
                                                         echo $hrclearance_rs->hr_clearance;
                                                         
                                                         } else {
                                                         
                                                         echo '-';
                                                         
                                                         } ?></p>
                                                   </div>
                                                   <div class="col-lg-2 col-md-6" style="float:left" >
                                                      <p><label for="hr_cl" >Dt.</label>&nbsp;
                                                         <?php if ($hrclearance_rw > 0) {
                                                            $date1 = $hrclearance_rs->clearance_on;
                                                            
                                                            $hrdate = date('Y-m-d', strtotime($date1));
                                                            
                                                            echo $hrdate;
                                                            
                                                            } else {
                                                            
                                                            echo '-';
                                                            
                                                            } ?>
                                                      </p>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="dept_cl" >Department Clearance:</label>
                                                      </div>
                                                   </div>
                                                   <?php
                                                      $dp_clearance = mysqli_query($con, "SELECT `dept_clearance`, `clearance_dt` FROM `hr_fnf_deptentry` WHERE `resig_id` = '$supa_resig_id'");
                                                      
                                                      $dpclearance_exist = mysqli_num_rows($dp_clearance);
                                                      
                                                      $dpclearance_rs = mysqli_fetch_object($dp_clearance); ?>
                                                   <div class="col-lg-1 col-md-6" style="float:left" >
                                                      <p>
                                                         <?php if ($dpclearance_exist > 0) {
                                                            echo $dpclearance_rs->dept_clearance;
                                                            
                                                            } else {
                                                            
                                                            echo '<b>-</b>';
                                                            
                                                            } ?>
                                                      </p>
                                                   </div>
                                                   <div class="col-lg-2 col-md-6" style="float:left" >
                                                      <p><label for="dept_cl" >Dt.</label>&nbsp;
                                                         <?php if ($dpclearance_exist > 0) {
                                                            $date2 = $dpclearance_rs->clearance_dt;
                                                            
                                                            $deptdate = date('Y-m-d', strtotime($date2));
                                                            
                                                            echo $deptdate;
                                                            
                                                            } else {
                                                            
                                                            echo '<b>-</b>';
                                                            
                                                            } ?>
                                                      </p>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="adm_cl" >Admin Clearance:</label>
                                                      </div>
                                                   </div>
                                                   <?php
                                                      $adm_clearance = mysqli_query($con, "SELECT `admin_clearance`, `clearance_dt` FROM `hr_fnf_adminentry` WHERE `resig_id` = '$supa_resig_id'");
                                                      
                                                      $admclearance_exist = mysqli_num_rows($adm_clearance);
                                                      
                                                      $admclearance_rs = mysqli_fetch_object($adm_clearance); ?>
                                                   <div class="col-lg-1 col-md-6" style="float:left" >
                                                      <p>
                                                         <?php if ($admclearance_exist > 0) {
                                                            echo $admclearance_rs->admin_clearance;
                                                            
                                                            } else {
                                                            
                                                            echo '<b>-</b>';
                                                            
                                                            } ?>
                                                      </p>
                                                   </div>
                                                   <div class="col-lg-2 col-md-6" style="float:left" >
                                                      <p><label for="adm_cl" >Dt.</label>&nbsp;
                                                         <?php if ($admclearance_exist > 0) {
                                                            $date3 = $admclearance_rs->clearance_dt;
                                                            
                                                            $admindate = date('Y-m-d', strtotime($date3));
                                                            
                                                            echo $admindate;
                                                            
                                                            } else {
                                                            
                                                            echo '<b>-</b>';
                                                            
                                                            } ?>
                                                      </p>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="fin_cl" >Finance Clearance:</label>
                                                      </div>
                                                   </div>
                                                   <?php
                                                      $fin_clearance = mysqli_query($con, "SELECT `fin_clearance`, `clearance_on` FROM `hr_fnf_financeentry` WHERE `resig_id` = '$supa_resig_id'");
                                                      
                                                      $finclearance_exist = mysqli_num_rows($fin_clearance);
                                                      
                                                      $finclearance_rs = mysqli_fetch_object($fin_clearance); ?>
                                                   <div class="col-lg-1 col-md-6" style="float:left" >
                                                      <p>
                                                         <?php if ($finclearance_exist > 0) {
                                                            echo $finclearance_rs->fin_clearance;
                                                            
                                                            } else {
                                                            
                                                            echo '<b>-</b>';
                                                            
                                                            } ?>
                                                      </p>
                                                   </div>
                                                   <div class="col-lg-2 col-md-6" style="float:left" >
                                                      <p><label for="fin_cl" >Dt.</label>&nbsp;
                                                         <?php if ($finclearance_exist > 0) {
                                                            $date4 = $finclearance_rs->clearance_on;
                                                            
                                                            $findate = date('Y-m-d', strtotime($date4));
                                                            
                                                            echo $findate;
                                                            
                                                            } else {
                                                            
                                                            echo '<b>-</b>';
                                                            
                                                            } ?>
                                                      </p>
                                                   </div>
                                                </div>
                                             </div>
                                             <?php if ($row_count1 > 0) {
                                                $saentry_msg = mysqli_query($con, "SELECT `sa_message`, `created_on` FROM  `hr_fnf_samsgentry` WHERE `resig_id` = '$supa_resig_id'");
                                                
                                                if (mysqli_num_rows($saentry_msg) > 0) { ?>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <label for="cl_details" ><u><b style="color: #752c2c;">Message Details</b></u></label>
                                                </div>
                                             </div>
                                             <div class="col-lg-12" style="margin-bottom:20px;">
                                                <div class="col-lg-9 col-md-4">
                                                   <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                                      <thead>
                                                         <tr>
                                                            <th>Sl no.</th>
                                                            <th>Date</th>
                                                            <th>Message</th>
                                                         </tr>
                                                      </thead>
                                                      <tbody>
                                                         <?php
                                                            $m = 1;
                                                            
                                                            //echo mysqli_error($con);
                                                            
                                                            while ($saentry_msg_rs = mysqli_fetch_object($saentry_msg)) {
                                                            
                                                            ?>
                                                         <tr>
                                                            <td><?php echo $m; ?></td>
                                                            <td><?php echo $saentry_msg_rs->created_on; ?></td>
                                                            <td><?php echo $saentry_msg_rs->sa_message; ?></td>
                                                         </tr>
                                                         <?php $m++;
                                                            }
                                                            
                                                            } ?>
                                                      </tbody>
                                                   </table>
                                                </div>
                                             </div>
                                             <?php
                                                } ?>
                                          </div>
                                          <!-- END OF main col-lg-12(super admin) -->
                                       </div>
                                       <!-- END OF main row(super admin) -->
                                    </fieldset>
                                    <!-- END OF Fieldset -->
                                 </div>
                                 <!-- END OF PANEL body -->
                              </div>
                              <!-- END OF PANEL default -->
                           </div>
                           <!-- END OF tab pane for super admin -->
                           <!------------------End  tab Content -->                       
                        </div>
                        <!------------------End  OF Col-xs-10--> 
                     </div>
                     <!------------------End  OF Col-sm-12-->
                  </div>
                  <!------------------End  OF Col-row-->
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once ('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->      
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>