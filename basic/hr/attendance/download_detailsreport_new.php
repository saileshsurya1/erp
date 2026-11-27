<?php require_once('../../config.php'); ?>
<?php
$mstr_emp = $_SESSION['ERP_SESS_ID'];
//Excel download code for manpower requisition....
if (isset($_POST['manpwrdetails_report']))
{

$filename = "all_manpower_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("JR No.","Job Title","Department","Request By","Category","Pay Grade","Experience
(In Months)","Status","Date");
    fputcsv($file,$lineData);


$manpwrdtlsqry = mysqli_query($con,"SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` ORDER BY id DESC");
while($fetch = mysqli_fetch_object($manpwrdtlsqry)){ 

$jrno = $fetch->jrno; 
$jobttl = $fetch->job_title;
    
$dept_qry =mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);
$dept_ftch = mysqli_fetch_object($dept_qry);
$dept = $dept_ftch->dept_name; 
    
$emp_qry =mysqli_query($con,"SELECT * FROM mstr_emp WHERE id=".$fetch->req_meb_id);
$emp_ftch = mysqli_fetch_object($emp_qry);
$reqby = $emp_ftch->fullname; 
    
$category = $fetch->indept_prom;
$grade = $fetch->pay_grade;
$expr = $fetch->experience;
$status = $fetch->apprv_status; 
$date = $fetch->created_on;
 
$lineData = array($jrno,$jobttl,$dept,$reqby,$category,$grade,$expr,$status,$date);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 

//Excel download code for call tracking....
if (isset($_POST['calltrkdetails_report']))
{

$filename = "calltracking_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Date","Name","JD No.","Job Title","Experience","Location","Contact","Email","Entered By","Status");
    fputcsv($file,$lineData);


$calltrck_dtlsqry = mysqli_query($con,"SELECT * FROM `hr_call_tracking` WHERE `status`='1' ORDER BY id DESC");
while($fetch = mysqli_fetch_object($calltrck_dtlsqry)){ 

$date = $fetch->created_on; 
$name = $fetch->name;
$jdno = $fetch->jd_no;
$jobttl = $fetch->job_title;
$exp = $fetch->experience;
$loc = $fetch->location;
$cont = $fetch->contact;
$eml = $fetch->email;
    
if($fetch->inserted_by !=""){
    $sqlEmpName = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE id='$fetch->inserted_by'");
    $getEmpName = mysqli_fetch_object($sqlEmpName);
    $EmpFullName = $getEmpName->fullname;
}
else{
    $EmpFullName = "Not Available";
}
$status = $fetch->is_shortlisted;

$lineData = array($date,$name,$jdno,$jobttl,$exp,$loc,$cont,$eml,$EmpFullName,$status);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}

//Excel download code for CV sortlisting....
if (isset($_POST['cvsort_report']))
{

$filename = "cvsortlisting_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Call Tracking Date","Name","JD No.","Job Title","Experience","Location","Contact","Email","Status");
    fputcsv($file,$lineData);


$cvsortdtlsqry = mysqli_query($con,"SELECT * FROM `hr_call_tracking` WHERE `status`='1' AND `is_shortlisted`='Shortlisted' ORDER BY id DESC");
while($fetch = mysqli_fetch_object($cvsortdtlsqry)){ 

$date = $fetch->created_on; 
$name = $fetch->name;
$jdno = $fetch->jd_no;
$jobttl = $fetch->job_title;
$exp = $fetch->experience;
$loc = $fetch->location;
$cont = $fetch->contact;
$eml = $fetch->email;
    
$a = mysqli_query($con, "SELECT * FROM `hr_cv_shortlisting_format` WHERE row_id =". $fetch->id);
 if(mysqli_num_rows($a) > 0) {
     $status = "CV added.";
 }else{
     $status = "CV not added";
 }

									

$lineData = array($date,$name,$jdno,$jobttl,$exp,$loc,$cont,$eml,$status);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 


//Excel download code for Onbording select list....
if (isset($_POST['onbrdslct_report']))
{

$filename = "onbording_selectedlist_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Creation Date","Name","JD No.","Job Title","Experience","Location","Contact","Email","Status");
    fputcsv($file,$lineData);


$onbdngslct_dtlsqry = mysqli_query($con,"SELECT y.*, x.lname FROM `hr_onboarding_cvshortlisting_walkin_merge`y, `hr_location` x WHERE x.`id` = y.`loctn` AND y.`status`='1' ORDER BY id DESC");
while($fetch = mysqli_fetch_object($onbdngslct_dtlsqry)){ 

$date = $fetch->creation_date; 
$name = $fetch->per_name;
$jdno = $fetch->jd_no;
$jobttl = $fetch->apply_pos;;
$exp = $fetch->total_exp;
$loc = $fetch->lname;
$cont = $fetch->phone_no;
$eml = $fetch->email_id; 

if($fetch->req_raise == "Pending") {
    $status = 'Request not raised';
}else{
    $status = 'Request raised';
}

$lineData = array($date,$name,$jdno,$jobttl,$exp,$loc,$cont,$eml,$status);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 


//Excel download code for Onbording all request list....
if (isset($_POST['onbrdallreq_report']))
{

$filename = "onbording_allrequest_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Creation Date","Name","JD No.","Job Title","Experience","Location","Contact","Email","1st Stage Approval","Approval Date &amp; Time","2nd Stage Approval","Approval Date &amp; Time");
    fputcsv($file,$lineData);


$onbdngallreq_dtlsqry = mysqli_query($con,"SELECT x.*, y.id as raisetblid,y.apprv_status AS aprvl, y.apprv_status2, y.creation_date, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z  WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND (x.`apprv_status`='Approved' OR x.`apprv_status`='Hold' OR x.`apprv_status`='Rejected' OR x.`apprv_status`='Pending') ORDER BY id DESC");
while($fetch = mysqli_fetch_object($onbdngallreq_dtlsqry)){ 

$date = $fetch->creation_date; 
$name = $fetch->per_name;
$jdno = $fetch->jd_no;
$jobttl = $fetch->apply_pos;;
$exp = $fetch->total_exp;
$loc = $fetch->lname;
$cont = $fetch->phone_no;
$eml = $fetch->email_id; 
$fstapp = $fetch->aprvl; 
 $ftchappdttime = mysqli_query($con,"SELECT `action_date` FROM `hr_onboarding_raisereq_apprvl` WHERE `raise_tbl_id`='$fetch->raisetblid' AND `approve_status`='1st Approval'");
 $ftchappdttimers = mysqli_fetch_object($ftchappdttime);
 $fstappdttime = $ftchappdttimers->action_date;
$scndapp = $fetch->apprv_status2;
  $ftchappdttimee = mysqli_query($con,"SELECT `action_date` FROM `hr_onboarding_raisereq_apprvl` WHERE `raise_tbl_id`='$fetch->raisetblid' AND `approve_status`='2nd Approval'");
  $ftchappdttimeers = mysqli_fetch_object($ftchappdttimee); 
  $scndappdttime = $ftchappdttimeers->action_date;


$lineData = array($date,$name,$jdno,$jobttl,$exp,$loc,$cont,$eml,$fstapp,$fstappdttime,$scndapp,$scndappdttime);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 

//Excel download code for Onbording final selection list....
if (isset($_POST['onbrdfnlslctn_report']))
{

$filename = "onbording_finalselection_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Approve Date","Name","JD No.","Job Title","Experience","Location","Contact","Email","1st Stage Approval	","2nd Stage Approval");
    fputcsv($file,$lineData);


$onbdngfnlslct_dtlsqry = mysqli_query($con,"SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`apprv_status`='Approved' ORDER BY id DESC");
while($fetch = mysqli_fetch_object($onbdngfnlslct_dtlsqry)){ 

$date = $fetch->creation_date; 
$name = $fetch->per_name;
$jdno = $fetch->jd_no;
$jobttl = $fetch->apply_pos;;
$exp = $fetch->total_exp;
$loc = $fetch->lname;
$cont = $fetch->phone_no;
$eml = $fetch->email_id; 
$status1 = $fetch->aprvl;
$status2 = $fetch->apprv_status2;


$lineData = array($date,$name,$jdno,$jobttl,$exp,$loc,$cont,$eml,$status1,$status2);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 

//Excel download code for Offer letter list....
if (isset($_POST['offerltr_report']))
{

$filename = "offerletter_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Date","Letter No","Name","Post","Department","Acceptance Status");
    fputcsv($file,$lineData);


$ofrltr_dtlsqry = mysqli_query($con,"SELECT x.id, x.per_name, x.dept, d.dept_name, x.apply_pos, y.fst_qrtr_inc, y.organisation_id, y.status, y.created_on, y.offr_ref_id_auto, y.financial_year, y.acceptance_status FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_offerltr y, hr_department d WHERE x.`status`='1' AND x.dept = d.id AND y.row_id = x.id ORDER BY y.id DESC");
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 

$date = $fetch->created_on; 
$lno = $fetch->offr_ref_id_auto;
$name = $fetch->per_name;
$jobttl = $fetch->apply_pos;
$dept = $fetch->dept_name;
$status = $fetch->acceptance_status;

$lineData = array($date,$lno,$name,$jobttl,$dept,$status);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 

//Excel download code for Service register old employee list....
if (isset($_POST['srvcold_report']))
{

$filename = "old_employee_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Employee Name","Employee ID","Department","Position","Location","Contact");
    fputcsv($file,$lineData);


$ofrltr_dtlsqry = mysqli_query($con,"SELECT w.*, w.employee_id AS empcode, x.lname, z.dept_name, e.fullname, f.fullname FROM `hr_employee_service_register` w, `hr_location` x, `hr_department` z, mstr_emp e, mstr_emp f WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND `addnl_lst_wrking_dt`='0000-00-00' AND w.`dept_head` = e.`id` AND w.`status`='1' AND w.`old_or_new` = 'old' AND f.id = w.emp_name ORDER BY w.id DESC");  
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 

$name = $fetch->fullname;
$empcode = $fetch->empcode;
$dept = $fetch->dept_name;
$postn = $fetch->position;
$loc = $fetch->lname;
$cont = $fetch->contact_no;
    
$lineData = array($name,$empcode,$dept,$postn,$loc,$cont);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 

//Excel download code for Service register new employee list....
if (isset($_POST['srvcnew_report']))
{

$filename = "new_employee_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Employee Name","Employee ID","JD No","Department","Position","Location","Contact No");
    fputcsv($file,$lineData);


$ofrltr_dtlsqry = mysqli_query($con,"SELECT w.*, w.employee_id AS empcode, h.acceptance_status, j.jd_no, j.emp_srvc_reg, x.lname, z.dept_name, e.fullname, m.uname FROM `hr_onboarding_raise_offerltr` h, `hr_employee_service_register` w, `hr_location` x, `hr_department` z, mstr_emp e, mstr_emp m, hr_onboarding_cvshortlisting_walkin_merge j WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`dept_head` = e.`id` AND w.`ref_id` = j.`id` AND w.`status`='1' AND w.`old_or_new` = 'new' AND j.`id` = h.`row_id` AND `addnl_lst_wrking_dt`='0000-00-00' AND  w.ref_id = m.mstr_ref_id ORDER BY w.employee_id DESC");
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 

$name = $fetch->emp_name; 
$empcode = $fetch->empcode;
$jdno = $fetch->jd_no;
$dept = $fetch->dept_name;
$postn = $fetch->position;
$loc = $fetch->lname;
$cont = $fetch->contact_no;    
$lineData = array($name,$empcode,$jdno,$dept,$postn,$loc,$cont);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 

//Excel download code for Service register old resigned employee list....
if (isset($_POST['srvcoldreg_report']))
{

$filename = "oldresigned_employee_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Employee Name","Employee ID","Department","Position","Location");
    fputcsv($file,$lineData);


$ofrltr_dtlsqry = mysqli_query($con,"SELECT w.*, w.employee_id AS empcode, x.lname, z.dept_name, e.fullname as name, f.fullname FROM `hr_employee_service_register` w, `hr_location` x, `hr_department` z, mstr_emp e, mstr_emp f WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`addnl_lst_wrking_dt`!='0000-00-00' AND w.`dept_head` = e.`id` AND w.`status`='1' AND w.`old_or_new` = 'old' AND f.id = w.emp_name ORDER BY w.id DESC");	
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 

$name = $fetch->fullname;
$empcode = $fetch->empcode;

$dept = $fetch->dept_name;
$postn = $fetch->position;
$loc = $fetch->lname;
    
   
$lineData = array($name,$empcode,$dept,$postn,$loc);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 

//Excel download code for Service register new resigned employee list....
if (isset($_POST['srvcnewreg_report']))
{

$filename = "newresigned_employee_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Employee Name","Employee ID","JD No","Department","Position","Location");
    fputcsv($file,$lineData);


$ofrltr_dtlsqry = mysqli_query($con,"SELECT w.*, w.employee_id AS empcode, h.acceptance_status, j.jd_no, j.emp_srvc_reg, x.lname, z.dept_name, e.fullname, m.uname FROM `hr_onboarding_raise_offerltr` h, `hr_employee_service_register` w, `hr_location` x, `hr_department` z, mstr_emp e, mstr_emp m, hr_onboarding_cvshortlisting_walkin_merge j WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`dept_head` = e.`id` AND w.`ref_id` = j.`id` AND w.`status`='1' AND w.`old_or_new` = 'new' AND j.`id` = h.`row_id` AND `addnl_lst_wrking_dt`!='0000-00-00' AND  w.ref_id = m.mstr_ref_id ORDER BY w.id DESC");

while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 

$name = $fetch->emp_name; 
$empcode = $fetch->empcode;
$jd = $fetch->jd_no;
$dept = $fetch->dept_name;
$postn = $fetch->position;
$loc = $fetch->lname;
    
$lineData = array($name,$empcode,$dept,$postn,$loc);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}

//Excel download code for OD ALL list....
if (isset($_POST['allod_report']))
{

$filename = "all_od_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Date","Employee Name","Department","Location","OD Type","Authority to Meet","Status");
    fputcsv($file,$lineData);


$odall_dtlsqry = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' ORDER BY x.id DESC");

while($fetch = mysqli_fetch_object($odall_dtlsqry)){ 

$date = $fetch->created_on; 
$name = $fetch->fullname;
$dept = $fetch->dept_name;
$loc = $fetch->lname;
$odtyp = $fetch->od_type;
$autmt = $fetch->auth_person;
$status = $fetch->od_status;
    
    
$lineData = array($date,$name,$dept,$loc,$odtyp,$autmt,$status);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}
//Excel download code for Loan Adv....
if (isset($_POST['loan_report']))
{

$filename = "all_loanadv_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Req Id","Employee Name","DOJ","Organisation","Department","Location","Salary","Requested Amount","Approved Amount","Status");
    fputcsv($file,$lineData);
     
    $empdata = mysqli_query($con,"SELECT x.hierarchy_level,x.department FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$mstr_emp' UNION (SELECT x.hierarchy_level,x.department FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$mstr_emp')");
    $empdatars = mysqli_fetch_object($empdata);
   if($empdatars->hierarchy_level == '1')
   {
      $loan_dtlsqry = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND x.department_id='$empdatars->department_id' ORDER BY id DESC");
   }else
   {
      $loan_dtlsqry = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id ORDER BY id DESC  ");
   }
      while($fetch = mysqli_fetch_object($loan_dtlsqry)){ 

            $reqid = $fetch->req_id; 
            $name = $fetch->fullname;
            $doj = $fetch->doj;
            $org = $fetch->organisation;
            $dptnm = $fetch->dept_name;
            $lname = $fetch->lname;
            $salary = $fetch->salary;
            $lamnt = $fetch->l_amount;

              $reqidexist1 = mysqli_query($con, "SELECT req_id FROM hr_advanceloan_cheque_details WHERE req_id = '$reqid'");
				 if(mysqli_num_rows($reqidexist1)>0)
				  {
					
                      $approvedamountqry1 = mysqli_query($con , "SELECT approved_amount  FROM `hr_advanceloan_cheque_details`  WHERE req_id = '$req_id1'");
                      $appamountfetch1=mysqli_fetch_object($approvedamountqry1);
                           
                        if($appamountfetch1->approved_amount)
                          { $appamnt = $appamountfetch1->approved_amount;
                           }else{ $appamnt = '0'; }
                 }else{ $appamnt = '0'; }
           
          
              if($fetch->status == '0'){ $status = 'Closed'; }
              else if( $fetch->tl_app == '0' && $fetch->status == '1') { $status = 'Pending'; }
              else if( $fetch->tl_app == '1' && $fetch->sa_app == '0') { $status = 'Passed'; }
              else if( $fetch->sa_app == '2' && $fetch->hr_app== '0') { $status = 'Approved by SA'; }
              else if( $fetch->hr_app == '3' && $fetch->f_app== '0') { $status = 'Approved by HR'; }
              else if( $fetch->f_app == '4' && $fetch->status== '1') { $status = 'Released'; }
              else if( $fetch->tl_app == '5') { $status = 'Rejected by TL'; }
              else if( $fetch->sa_app == '5') { $status = 'Rejected by SA'; }
              else if( $fetch->hr_app == '5') { $status = 'Rejected by HR'; }
              else if( $fetch->f_app == '5') { $status = 'Rejected by Finance'; }
              else{
                  $status = 'Not available';
              }
    
												
												
$lineData = array($reqid,$name,$doj,$org,$dptnm,$lname,$salary,$lamnt,$appamnt,$status);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}
//Excel download code for Resignation....
if (isset($_POST['resig_report']))
{

$filename = "all_resignation_report.csv";

$file = fopen($filename,"w");


    $lineData = array("#","Name","Department","Location","Date of Joining","Date of resignation","Notice period","Last Working Date","Status","Created On","Created By","Approved On");
    fputcsv($file,$lineData);
     
    $resig_dtlsqry = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, m.appr_status,m.act_time FROM `fin_fnf` x, `mstr_emp` y, `hr_employee_service_register` z, `hr_department` k, `hr_location` l,`hr_fin_fnf_appr` m WHERE x.`emp`=y.`id` AND x.srvc_reg_id=z.id AND z.department_id = k.id AND z.location_id=l.id AND x.id=m.fin_fnf_id AND m.`appr_status` IN ('0','1','2') order by x.`created_on` DESC ");
    $b = 1;
      while($fetch = mysqli_fetch_object($resig_dtlsqry)){ 

            $slno = $b; 
            $name = $fetch->fullname;
            $dept =  $fetch->dept_name;;
            $loc = $fetch->lname;
            $jdt = $fetch->joindt;
            $regdt = $fetch->regndt;
            $ntcp = $fetch->noticeprd; 
            if($fetch->extnsn_date == '0000-00-00')
            {
                $lwdt = $fetch->lastdt;
            }else{
                $lwdt = $fetch->extnsn_date;
            }
          
            if($fetch->closing_status == '2'){ 
                $status = 'Withdraw'; }
            else if($fetch->closing_status == '3'){ $status = 'Withdraw'; }
            else if($fetch->appr_status == '1'){ $status = 'Approved'; }
            else if($fetch->appr_status == '0'){ $status = 'Pending'; }
            else{ $status = 'Rejected'; }
            
            $crtdon = $fetch->created_on;
            
            $crtdby = $fetch->created_by;
            $ftchname = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$crtdby'");
            $ftchnamers = mysqli_fetch_object($ftchname); 
            $crtdbynm = $ftchnamers->fullname;
            $aprvtm = $fetch->act_time;       
          			
												
$lineData = array($slno,$name,$dept,$loc,$jdt,$regdt,$ntcp,$lwdt,$status,$crtdon,$crtdbynm,$aprvtm);
fputcsv($file,$lineData);
	$b++;
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}

//Excel download code for Attendance process....
if (isset($_POST['attprocess_report']))
{

$filename = "all_attprocess_report.csv";

$file = fopen($filename,"w");


    $lineData = array("#","Year","Month","Location","Location Type","ATD Status","Status By","DT & TM");
    fputcsv($file,$lineData);
     
    $resig_dtlsqry = mysqli_query($con,"select * from hr_attendance_appr_details WHERE id IN (select MAX(id) from hr_attendance_appr_details group by hamd_req_id)");
    $b = 1;
      while($fetch = mysqli_fetch_object($resig_dtlsqry)){ 

            $slno = $b;
            $yr = $fetch->fyear;
            $mall = $fetch->fmonth;
            $val = DateTime::createFromFormat('!m', $mall);
            $month_name2 = $val->format('F');
          
            $loc = $fetch->l_id;
            $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location where id='$loc'");
            $ftchlocrs = mysqli_fetch_object($ftchloc);
            $locname = $ftchlocrs->lname;
            $loctyp = $fetch->l_type;
          
            if($fetch->hr_actn == '0' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
            { $status = 'Pending';}
            else if($fetch->hr_actn == '1' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
            {
                $status = 'Raised';
            }
            else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '0')
            {
                $status = 'Passed';
            }
            else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '1')
            {
                $status = 'Approved';
            }
            else if($fetch->hr_actn == '1' && $fetch->f_actn == '2' && $fetch->m_actn == '0')
            {
                $status = 'Recheck';
            }
            else if($fetch->hr_actn == '2' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
            {
                $status = 'Recheck';
            }
            else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '2')
            {
                $status = 'Recheck';
            }

            
          
            if($fetch->mmsg_by)
            {
                $uid = $fetch->mmsg_by;
            }
            else if($fetch->fmsg_by)
            {
                $uid = $fetch->fmsg_by;
            }
            else if($fetch->hrmsg_by)  
            {
                $uid = $fetch->hrmsg_by;
            }   
            else
            {
                $uid = 0;
            }
               $ufullname = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$uid'");
               $ufullnamers = mysqli_fetch_object($ufullname);
               //echo $ufullnamers->fullname;

              if($uid != 0)
               {
                  $msgby = $ufullnamers->fullname; 
               }
          
             if($fetch->mmsg_on && $fetch->mmsg_on != '0000-00-00 00:00:00'){ $msgon = $fetch->mmsg_on;}
             else if($fetch->fmsg_on && $fetch->fmsg_on != '0000-00-00 00:00:00'){ $msgon = $fetch->fmsg_on;}
             else if($fetch->hrmsg_on && $fetch->hrmsg_on != '0000-00-00 00:00:00')
            { $msgon = $fetch->hrmsg_on; } 

					                                                              
					
												
$lineData = array($slno,$yr,$mall,$locname,$loctyp,$status,$msgby,$msgon);
fputcsv($file,$lineData);
	$b++;
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}

//Excel download code for Attendance Report....
if (isset($_POST['attprocess_report']))
{

$filename = "all_att_report.csv";

$file = fopen($filename,"w");


    $lineData = array("#","Year","Month","1st Late Come","2nd Late Come","3rd Late Come","4th Late Come","1st Early Go","2nd Early Go","3rd Early Go","4th Early Go","Present","Absent","Off Days","OD","Total","FL","HL","AP","AB","LV Balance","LA","AO","Present Days");
    fputcsv($file,$lineData);
     
    $resig_dtlsqry = mysqli_query($con,"SELECT * from (SELECT * from hr_attendance_appr_details order by hamd_req_id,id desc LIMIT 1) x group by hamd_req_id");
    $b = 1;
      while($fetch = mysqli_fetch_object($resig_dtlsqry)){ 

            $slno = $b;
            $yr = $fetch->fyear;
            $mall = $fetch->fmonth;
            $val = DateTime::createFromFormat('!m', $mall);
            $month_name2 = $val->format('F');
          
            $loc = $fetch->l_id;
            $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location where id='$loc'");
            $ftchlocrs = mysqli_fetch_object($ftchloc);
            $locname = $ftchlocrs->lname;
            $loctyp = $fetch->l_type;
          
            if($fetch->hr_actn == '0' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
            { $status = 'Pending';}
            else if($fetch->hr_actn == '1' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
            {
                $status = 'Raised';
            }
            else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '0')
            {
                $status = 'Passed';
            }
            else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '1')
            {
                $status = 'Approved';
            }
            else if($fetch->hr_actn == '1' && $fetch->f_actn == '2' && $fetch->m_actn == '0')
            {
                $status = 'Recheck';
            }
            else if($fetch->hr_actn == '2' && $fetch->f_actn == '0' && $fetch->m_actn == '0')
            {
                $status = 'Recheck';
            }
            else if($fetch->hr_actn == '1' && $fetch->f_actn == '1' && $fetch->m_actn == '2')
            {
                $status = 'Recheck';
            }

            
          
            if($allfetch->mmsg_by)
            {
                $uid = $allfetch->mmsg_by;
            }
            else if($allfetch->fmsg_by)
            {
                $uid = $allfetch->fmsg_by;
            }
            else if($allfetch->hrmsg_by)  
            {
                $uid = $allfetch->hrmsg_by;
            }   
            else
            {
                $uid = 0;
            }
               $ufullname = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$uid'");
               $ufullnamers = mysqli_fetch_object($ufullname);
               //echo $ufullnamers->fullname;

              if($uid != 0)
               {
                  $msgby = $ufullnamers->fullname; 
               }
          
             if($allfetch->mmsg_on && $allfetch->mmsg_on != '0000-00-00 00:00:00'){ $msgon = $allfetch->mmsg_on;}
             else if($allfetch->fmsg_on && $allfetch->fmsg_on != '0000-00-00 00:00:00'){ $msgon = $allfetch->fmsg_on;}
             else if($allfetch->hrmsg_on && $allfetch->hrmsg_on != '0000-00-00 00:00:00')
            { $msgon = $allfetch->hrmsg_on; } 

					                                                              
					
												
$lineData = array($slno,$yr,$mall,$locname,$loctyp,$status,$msgby,$msgon);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}

//Excel download code for Intervw_1strnd....
if (isset($_POST['intrvw1strnd_report']))
{

$filename = "interview_1stround_report.csv";

$file = fopen($filename,"w");


    $lineData = array("#","Creation Date","Name","JD No","Job Title","Experience","Location","Contact","Email","Status","Interview Status");
    fputcsv($file,$lineData);
     
    $resig_dtlsqry = mysqli_query($con,"SELECT * FROM `hr_cv_shortlisting_format` WHERE `status`='1' AND `selected_interview_round`='1st Round' AND `intrvw_schedule`='Yes' ORDER BY id DESC");
    $b = 1;
      while($fetch = mysqli_fetch_object($resig_dtlsqry)){ 

            $srlno = $b;
            $crtdon = $fetch->created_on; 
            $name = $fetch->per_name;
            $jdno = $fetch->jd_no;
            $jobttl = $fetch->apply_pos;
            $exprnce = $fetch->	total_exp;
            $loc = $fetch->cur_loc;
            $contct = $fetch->phone_no;
            $emailid = $fetch->email_id;
            
            if ($fetch->interview_rounds_update == '2nd Round'){
              $status = "Selected for 2nd Round"; 
            }
            else if ($fetch->interview_rounds_update == '3rd Round') {
              $status = "Selected for 3rd Round";
            }
            else if ($fetch->interview_rounds_update == 'Hold') {
              $status = "On Hold";
            }
            else if ($fetch->interview_rounds_update == 'Reject') {
              $status = "Rejected";
            }
            else if ($fetch->interview_rounds_update == 'Approved') {
              $status = "Approved";
            }
            else{
              $status = "1st Round";
            }

            if ($fetch->selected_interview_round == '1st Round' && $fetch->selected_interview_round_two == 'Pending' && $fetch->selected_interview_round_three == 'Pending' && ($fetch->selected_interview_round_hold == 'Hold' || $fetch->selected_interview_round_hold == 'Pending') && $fetch->selected_interview_round_reject == 'Pending') {
                
            $instatsu = 'Not Scheduled';
            } else{
                $instatsu = "Already Scheduled";
             }
   
          
											
												
$lineData = array($srlno,$crtdon,$name,$jdno,$jobttl,$exprnce,$loc,$contct,$emailid,$status,$instatsu);
fputcsv($file,$lineData);
	$b++;
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}

//Excel download code for Intervw_1strnd_walkin....
if (isset($_POST['intrvw1strnd_wlkin_report']))
{

$filename = "interview_1stround_walkin_report.csv";

$file = fopen($filename,"w");


    $lineData = array("#","Creation Date","Name","JD No","Job Title","Experience","Location","Contact","Email","Status","Interview Status");
    fputcsv($file,$lineData);
     
    $intervw_dtlsqry = mysqli_query($con,"SELECT * FROM `hr_walk_in_interview` WHERE `status`='1' AND `selected_interview_round`='1st Round' ORDER BY id DESC");
    $b = 1;
      while($fetch = mysqli_fetch_object($intervw_dtlsqry)){ 

            $srlno = $b;
            $crtdon = $fetch->walkin_dte; 
            $name = $fetch->cndt_nme;
            $jdno = $fetch->jd_no;
            $jobttl = $fetch->job_title;
            $exprnce = $fetch->experience;
          
            $qry = "SELECT z.lname FROM `hr_location` z WHERE z.id='$fetch->location'";
            $exec_qry = mysqli_query($con,$qry);	
            $ftch = mysqli_fetch_object($exec_qry);
            $loc = $ftch->lname;
          
            $contct = $fetch->phone_no;
            $emailid = $fetch->email;
            
            if ($fetch->interview_rounds_update == '2nd Round'){
              $status = "Selected for 2nd Round"; 
            }
            else if ($fetch->interview_rounds_update == '3rd Round') {
              $status = "Selected for 3rd Round";
            }
            else if ($fetch->interview_rounds_update == 'Hold') {
              $status = "On Hold";
            }
            else if ($fetch->interview_rounds_update == 'Reject') {
              $status = "Rejected";
            }
            else if ($fetch->interview_rounds_update == 'Approved') {
              $status = "Approved";
            }
            else{
              $status = "1st Round";
            }

            if ($fetch->selected_interview_round == '1st Round' && $fetch->selected_interview_round_two == 'Pending' && $fetch->selected_interview_round_three == 'Pending' && ($fetch->selected_interview_round_hold == 'Hold' || $fetch->selected_interview_round_hold == 'Pending') && $fetch->selected_interview_round_reject == 'Pending') {
                
            $instatsu = 'Not Scheduled';
            } else{
                $instatsu = "Already Scheduled";
             }
   
         
											
$lineData = array($srlno,$crtdon,$name,$jdno,$jobttl,$exprnce,$loc,$contct,$emailid,$status,$instatsu);
fputcsv($file,$lineData);
	$b++;
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}

//Excel download code for Intervw_2ndrnd_CV....
if (isset($_POST['intrvw2ndrnd_cv_report']))
{

$filename = "2ndround_CVshortlisting_report.csv";

$file = fopen($filename,"w");


    $lineData = array("#","Creation Date","Name","JD No","Job Title","Experience","Location","Contact","Email","Status","Interview Status");
    fputcsv($file,$lineData);
     
    $intervw_dtlsqry = mysqli_query($con,"SELECT * FROM `hr_cv_shortlisting_format` WHERE `status`='1' AND `selected_interview_round_two`='2nd Round' ORDER BY id DESC");
    $b = 1;
      while($fetch = mysqli_fetch_object($intervw_dtlsqry)){ 

            $srlno = $b;
            $crtdon = $fetch->created_on; 
            $name = $fetch->per_name;
            $jdno = $fetch->jd_no;
            $jobttl = $fetch->apply_pos;
            $exprnce = $fetch->	total_exp;
          
            $loc = $fetch->cur_loc;
          
            $contct = $fetch->phone_no;
            $emailid = $fetch->email_id;
            
            if ($fetch->interview_rounds_update == '3rd Round') {
                $status = "Selected for 3rd Round";
            }
            else if ($fetch->interview_rounds_update == 'Hold') {
                $status = "On Hold";
            }
            else if ($fetch->interview_rounds_update == 'Reject') {
                $status = "Rejected";
            }
            else if ($fetch->interview_rounds_update == 'Approved') {
                $status = "Approved";
            }
            else {
                $status = "2nd Round";
            }

            if ($fetch->selected_interview_round == '1st Round' && $fetch->selected_interview_round_two == '2nd Round' && $fetch->selected_interview_round_three == 'Pending' && ($fetch->selected_interview_round_hold == 'Pending' || $fetch->selected_interview_round_hold == 'Hold') && $fetch->selected_interview_round_reject == 'Pending') {
                
            $instatsu = 'Not Scheduled';
            } else{
                $instatsu = "Already Scheduled";
             }
   
											
$lineData = array($srlno,$crtdon,$name,$jdno,$jobttl,$exprnce,$loc,$contct,$emailid,$status,$instatsu);
fputcsv($file,$lineData);
	$b++;
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}

//Excel download code for Intervw_2ndrnd_walkin....
if (isset($_POST['intrvw2ndrnd_wakin_report']))
{

$filename = "2ndround_walkin_report.csv";

$file = fopen($filename,"w");


    $lineData = array("#","Creation Date","Name","JD No","Job Title","Experience","Location","Contact","Email","Status","Interview Status");
    fputcsv($file,$lineData);
     
    $intervw_dtlsqry = mysqli_query($con,"SELECT * FROM `hr_walk_in_interview` WHERE `status`='1' AND `selected_interview_round_two`='2nd Round' ORDER BY id DESC");
    $b = 1;
      while($fetch = mysqli_fetch_object($intervw_dtlsqry)){ 

            $srlno = $b;
            $crtdon = $fetch->walkin_dte; 
            $name = $fetch->cndt_nme;
            $jdno = $fetch->jd_no;
            $jobttl = $fetch->job_title;
            $exprnce = $fetch->experience;
          
            $qry = "SELECT z.lname FROM `hr_location` z WHERE z.id='$fetch->location'";
            $exec_qry = mysqli_query($con,$qry);	
            $ftch = mysqli_fetch_object($exec_qry);
            $loc = $ftch->lname;
          
            $contct = $fetch->phone_no;
            $emailid = $fetch->email;
            
            if ($fetch->interview_rounds_update == '3rd Round') {
                $status = "Selected for 3rd Round";
            }
            else if ($fetch->interview_rounds_update == 'Hold') {
                $status = "On Hold";
            }
            else if ($fetch->interview_rounds_update == 'Reject') {
                $status = "Rejected";
            }
            else if ($fetch->interview_rounds_update == 'Approved') {
                $status = "Approved";
            }
            else {
                $status = "2nd Round";
            }

            if ($fetch->selected_interview_round == '1st Round' && $fetch->selected_interview_round_two == '2nd Round' && $fetch->selected_interview_round_three == 'Pending' && ($fetch->selected_interview_round_hold == 'Pending' || $fetch->selected_interview_round_hold == 'Hold') && $fetch->selected_interview_round_reject == 'Pending') {
                
            $instatsu = 'Not Scheduled';
            } else{
                $instatsu = "Already Scheduled";
             }
   
          
$lineData = array($srlno,$crtdon,$name,$jdno,$jobttl,$exprnce,$loc,$contct,$emailid,$status,$instatsu);
fputcsv($file,$lineData);
	$b++;
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}

//Excel download code for Intervw_3rdrnd_CV....
if (isset($_POST['intrvw3rdrnd_cv_report']))
{

$filename = "3rdround_CV_report.csv";

$file = fopen($filename,"w");


    $lineData = array("#","Creation Date","Name","JD No","Job Title","Experience","Location","Contact","Email","Status","Interview Status");
    fputcsv($file,$lineData);
     
    $intervw_dtlsqry = mysqli_query($con,"SELECT * FROM `hr_cv_shortlisting_format` WHERE `status`='1' AND `selected_interview_round_three`='3rd Round' ORDER BY id DESC");
    $b = 1;
      while($fetch = mysqli_fetch_object($intervw_dtlsqry)){ 

            $srlno = $b;
            $crtdon = $fetch->created_on;
            $name = $fetch->per_name;
            $jdno = $fetch->jd_no;
            $jobttl = $fetch->apply_pos;
            $exprnce = $fetch->	total_exp;
          
            $loc = $fetch->cur_loc;
          
            $contct = $fetch->phone_no;
            $emailid = $fetch->email_id;
            
            if ($fetch->interview_rounds_update == 'Approved'){
                $status = "Approved"; 
            }
            else if ($fetch->interview_rounds_update == 'Hold') {
                $status = "On Hold";
            }
            else if ($fetch->interview_rounds_update == 'Reject') {
                $status = "Rejected";
            }
            else{
                $status = "3rd Round";
            }

            if ($fetch->selected_interview_round == '1st Round' && ($fetch->selected_interview_round_two == '2nd Round' || $fetch->selected_interview_round_two == 'Pending') && $fetch->selected_interview_round_three == '3rd Round' && ($fetch->selected_interview_round_hold == 'Hold' || $fetch->selected_interview_round_hold == 'Pending') && $fetch->selected_interview_round_reject == 'Pending' && $fetch->final_round_approve == 'Pending') {
                
            $instatsu = 'Not Scheduled';
            } else{
                $instatsu = "Already Scheduled";
             }
          
$lineData = array($srlno,$crtdon,$name,$jdno,$jobttl,$exprnce,$loc,$contct,$emailid,$status,$instatsu);
fputcsv($file,$lineData);
	$b++;
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}

//Excel download code for Intervw_3rdrnd_walking....
if (isset($_POST['intrvw3rdrnd_wlkin_report']))
{

$filename = "3rdround_walin_report.csv";

$file = fopen($filename,"w");


    $lineData = array("#","Creation Date","Name","JD No","Job Title","Experience","Location","Contact","Email","Status","Interview Status");
    fputcsv($file,$lineData);
     
    $intervw_dtlsqry = mysqli_query($con,"SELECT * FROM `hr_walk_in_interview` WHERE `status`='1' AND `selected_interview_round_three`='3rd Round' ORDER BY id DESC");
    $b = 1;
      while($fetch = mysqli_fetch_object($intervw_dtlsqry)){ 

            $srlno = $b;
            $crtdon = $fetch->walkin_dte;
            $name = $fetch->cndt_nme;
            $jdno = $fetch->jd_no;
            $jobttl = $fetch->job_title;
            $exprnce = $fetch->experience;
          
            $qry = "SELECT z.lname FROM `hr_location` z WHERE z.id='$fetch->location'";
            $exec_qry = mysqli_query($con,$qry);	
            $ftch = mysqli_fetch_object($exec_qry);
            
            $loc = $ftch->lname;
          
            $contct = $fetch->phone_no;
            $emailid = $fetch->email;  
            
            if ($fetch->interview_rounds_update == 'Approved'){
                $status = "Approved"; 
            }
            else if ($fetch->interview_rounds_update == 'Hold') {
                $status = "On Hold";
            }
            else if ($fetch->interview_rounds_update == 'Reject') {
                $status = "Rejected";
            }
            else{
                $status = "3rd Round";
            }

            if ($fetch->selected_interview_round == '1st Round' && ($fetch->selected_interview_round_two == '2nd Round' || $fetch->selected_interview_round_two == 'Pending') && $fetch->selected_interview_round_three == '3rd Round' && ($fetch->selected_interview_round_hold == 'Hold' || $fetch->selected_interview_round_hold == 'Pending') && $fetch->selected_interview_round_reject == 'Pending' && $fetch->final_round_approve == 'Pending') {
                
                $instatsu = 'Not Scheduled';
            } else{
                $instatsu = "Already Scheduled";
             }
          
$lineData = array($srlno,$crtdon,$name,$jdno,$jobttl,$exprnce,$loc,$contct,$emailid,$status,$instatsu);
fputcsv($file,$lineData);
	$b++;
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}
//Excel download code for Walkin tracker....
if (isset($_POST['mngwalkin_report']))
{

$filename = "mngwalkin_report.csv";

$file = fopen($filename,"w");


    $lineData = array("#","Creation Date","Name","JD No","Job Title","Experience","Location","Contact","Email","Status");
    fputcsv($file,$lineData);
     
    $intervw_dtlsqry = mysqli_query($con,"SELECT x.* FROM `hr_walk_in_interview` x WHERE x.`status`='1' ORDER BY x.`id` DESC");
    $b = 1;
      while($fetch = mysqli_fetch_object($intervw_dtlsqry)){ 

            $srlno = $b;
            $crtdon = $fetch->walkin_dte;
            $name = $fetch->cndt_nme;
            $jdno = $fetch->jd_no;
            $jobttl = $fetch->job_title;
            $exprnce = $fetch->experience; 
            
            $ftchlocnm = mysqli_query($con,"SELECT lname FROM hr_location WHERE id = '$fetch->location'");
            $ftchlocnmrs = mysqli_fetch_object($ftchlocnm);
            $loc = $ftchlocnmrs->lname;
            $contct = $fetch->phone_no;
            $emailid = $fetch->email;
            $status = $fetch->intvw_stats;
           
          
$lineData = array($srlno,$crtdon,$name,$jdno,$jobttl,$exprnce,$loc,$contct,$emailid,$status);
fputcsv($file,$lineData);
	$b++;
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}

//Excel download code for salary breakup....
if (isset($_POST['salarybrkup_report']))
{
 $org= $_POST['org_nm'];
 $org= $_POST['loc'];
 $org= $_POST['emp_nm'];


 $whr=''; 
 if( isset($_POST['org_nm'])){
$orgntn = $_POST['org_nm    '];
if($orgntn!='' && $orgntn!=0){
  $whr.=" AND `org_nm` = $orgntn ";
  
}
}
if( isset($_POST['loc'])){
$loc = $_POST['loc'];
if($loc!=''){
  $whr.=" AND `location_id` = $loc ";
 
}
}    
               

$filename = "salary_breakup_report.csv";

$file = fopen($filename,"w");


    $lineData = array("#","Employee Name","Employee ID","Organisation","Location","Consolidate","PF","ESI","CTC","BACIS","HRA","CA","MA","Incentive","SP","GROSS","ESI EMYE","EPF EMYE","ESI EMPR","EPF EMPR","NET");
    fputcsv($file,$lineData);
     
    $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE `addnl_lst_wrking_dt`='0000-00-00' AND `emp_srvc_reg_update` = '1' $whr"); 
echo "SELECT * FROM `hr_employee_service_register` WHERE `addnl_lst_wrking_dt`='0000-00-00' AND `emp_srvc_reg_update` = '1' $whr";
    $b = 1;
      while($fetch = mysqli_fetch_object($sql_fetchm)){ 


        if($fetch->ref_id==0) {
            $emp_id = $fetch->emp_name;                          
            } else {
            $query6 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `mstr_ref_id` = '$fetch->ref_id'");
            $exp6 = mysqli_fetch_object($query6);
            $emp_id = $exp6->id;
            } 

$basic = (int)str_replace(',', '',$fetch->basic); 
$ca = (int)str_replace(',', '',$fetch->ca); 
$ma = (int)str_replace(',', '',$fetch->ma);
$hra = (int)str_replace(',', '',$fetch->hra);
$ctc = (int)str_replace(',', '',$fetch->total_ctc);
$epf4 = (int)str_replace(',', '',$fetch->epf_empr);
$consolidated=$fetch->consolidated_or_not;  

                                                            
            if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
              $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' ORDER BY `id` DESC");
            $exp1 = mysqli_fetch_object($query1);
            $epf_rate = $exp1->value;
           $epf = $basic*$epf_rate/100;                           
            $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' ORDER BY `id` DESC");
            $exp2 = mysqli_fetch_object($query2);
            $esi_rate = $exp2->value;                         
            $gross =  ($ctc - $epf) * 100 / (100 + $esi_rate);
            $gross2 = $ctc - $epf;
            $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO'  ORDER BY `id` DESC");
            $exp3 = mysqli_fetch_object($query3);
            $esi_upto = $exp3->value;
            if($gross2>=$esi_upto) {                            
              $total_gross = $gross2;
              $esi_appli = 'No';
              $esi_emye = 0;
              $esi_empr=0;
            }  else {
              $total_gross = $gross;
              $esi_appli = 'Yes';
              $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' ORDER BY `id` DESC");
            $exp4 = mysqli_fetch_object($query4);
            $esi_emye = $total_gross * $exp4->value/100;
            $esi_empr = $gross*$esi_rate/100;         
            }
            } else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; $total_gross1 = $ctc;}

            if($fetch->appointed_for=="Site"){
                $inc = $total_gross1*0.1;                             
              } else{
                 $inc = 0;     
              }
            
            $sp = $total_gross - ( $basic + $hra + $ca + $ma + $inc );
             $net = $total_gross - ($esi_emye + $epf);
                                    



                  $slno = $b;                                                        
             //Employee Name
                 if (isset($fetch->emp_name)){
                 if($fetch->ref_id==0) {
                   $emp_name = $fetch->emp_name;
                   $query5 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$emp_name'");
                   $exp5 = mysqli_fetch_object($query5);
                   $name = $exp5->fullname;
                 } else {
                   $name = $fetch->emp_name;
                 } 
               } 
            //Employee id
                 if (isset($fetch->employee_id)){ 
                   $empid = $fetch->employee_id; 
                  } 
                  else{
                    $empid = '0';
                  }
            //Organisation 
                 $orgn_nm = $fetch->org_nm;  

               $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$orgn_nm'");
                  $ftporg= mysqli_fetch_object($orgp);                                      
                  $orgnm = $ftporg->organisation; 
               
            //Location 
                 $loc = $fetch->location_id;  

               $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$loc'");
                  $ftploc= mysqli_fetch_object($locp);                                      
                  $location = $ftploc->lname; 
            //Consolidate
                if (isset($consolidated)) { 
                 $consol = $consolidated; 
                 } 
                 else{
                    $consol ='';
                 }
            //PF
               if ($consolidated=='No' || $consolidated=='n/a') { 
                 $pf = 'Yes'; 
                 } else {
                 $pf = 'No';
                 }
               if ($consolidated=='Yes') { 
                   $esi = 'NA'; 
                 } else { 
                   $esi = $esi_appli;                                       
                 }
            //CTC
                 $ctc = $ctc;
            //BASIC
                 $basic = $basic;
            //HRA 
                 $hra = $hra; 
            // CA
                $ca = $ca;
            //MA
                $ma = $ma;
            //INCREMENT
                $increment = round($inc);
            //SPECIAL Allownce
                $specialal = round($sp);
            //Total Gross
              $tgross = round($total_gross);
            //ESI EMYE                             
              $esiemy = round($esi_emye);
            //EPF
             $epf = round($epf);
            //ESI EMPR
             $esiemp = round($esi_empr);
            //Epf
             $epf2 = round($epf);
            //NET
             $net = round($net);     

          
$lineData = array($slno,$name,$empid,$orgnm,$location,$consol,$pf,$esi,$ctc,$basic,$hra,$ca,$ma,$increment,$specialal,$tgross,$esiemy,$epf,$esiemp,$epf2,$net);
fputcsv($file,$lineData);
	$b++;
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
}


?>