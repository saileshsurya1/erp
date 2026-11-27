<?php
  $filename = "employee_service_register_details_data.csv";
  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=".$filename);
  header("Content-Type: application/csv");
  require_once('../auth.php');
  require_once('../config.php');
  include_once('../approvalmatrixfunction.php');
 ?>
 <?php
 if ($_GET['type']){
    $tabId = $_GET["type"];

    $file = fopen($filename,"w");
    $lineData = array("Sl No.", "ERP ID", "Employee Name", "Contact No.", "Gender", "Date Of Birth", "Religion", "Nationality", "Marital Status", "Alternative Contact No.", "Mail Id", "Bank Name", "Branch Name", "Account Number", "Present Address", "Permanent Address", "Father/Spouse/Guardian Name", "Relationship", "Father/Spouse/Guardian Age", "Father/Spouse/Guardian Contact Number", "Father/Spouse/Guardian Alternative Cont. No.", "Father/Spouse/Guardian Occupation", "Father/Spouse/Guardian Id Proof", "Employee Id", "Date of Joining", "Location", "Position", "Department", "Department Head", "Offer Letter Issue Date", "Appointment Letter Issue Date", "Date of Job Confirmation", "CTC", "Basic", "Hra", "Ca", "Ma", "Gross Salary", "Appointed For", "From Organisation", "Income Tax Number", "Universal Account Number (UAN)","ESI No.", "PF No.", "Resignation Date", "Last Working Day");

    fputcsv($file,$lineData);

    if($tabId == 'current_tab'){
        $result = mysqli_query($con, "SELECT x.*,y.*,x.id as sid,x.employee_id as empcode,y.fullname as name,a.dept_name,z.lname,o.organisation FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a, prj_organisation o WHERE ref_id = 0 AND x.emp_name = y.id AND x.addnl_lst_wrking_dt='0000-00-00' AND a.id = x.department_id AND z.id = x.location_id AND x.org_nm= o.id UNION SELECT  x.*,y.*,x.id as sid,x.employee_id as empcode,x.emp_name as name,a.dept_name,z.lname,o.organisation FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a, prj_organisation o WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.addnl_lst_wrking_dt='0000-00-00' AND a.id = x.department_id AND z.id = x.location_id AND x.org_nm= o.id ORDER BY sid DESC");

    } else {
        $result = mysqli_query($con, "SELECT x.*,y.*,x.id as sid,x.employee_id as empcode,y.fullname as name,a.dept_name,z.lname,o.organisation FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a, prj_organisation o WHERE ref_id = 0 AND x.emp_name = y.id AND x.addnl_lst_wrking_dt!='0000-00-00' AND a.id = x.department_id AND z.id = x.location_id AND x.org_nm= o.id UNION SELECT  x.*,y.*,x.id as sid,x.employee_id as empcode,x.emp_name as name,a.dept_name,z.lname,o.organisation FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a, prj_organisation o WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.addnl_lst_wrking_dt!='0000-00-00' AND a.id = x.department_id AND z.id = x.location_id AND x.org_nm= o.id ORDER BY sid DESC");

    }

    $i = 1;
    while($fetch = mysqli_fetch_object($result)){
        $slno = $i;
        if($fetch->emp_srvc_reg_update == '1'){
            $slctfrmallemp = mysqli_query($con,"SELECT `id` FROM `mstr_emp` WHERE `mstr_ref_id`='$fetch->ref_id'");
            $ftchfrmallemp = mysqli_fetch_object($slctfrmallemp);
            $emp_id = $ftchfrmallemp->id;
        } else{ $emp_id = 0; }
        $emp_name = $fetch->name;
        $contact_no = $fetch->contact_no;
        $gender = $fetch->gender;
        $date_of_birth = $fetch->date_of_birth;
        $religion = $fetch->religion;
        $nationality = $fetch->nationality;
        $marital_status = $fetch->marital_status;
        $alt_contact = $fetch->alt_contact;
        $mail_id = $fetch->mail_id;
        $bank_name = $fetch->bank_name;
        $branch_name = $fetch->branch_name;
        $account_no = $fetch->account_no;
        $present_adss = $fetch->present_adss;
        $permanent_addss = $fetch->permanent_addss;
        $father_name = $fetch->father_name;
        $relationship = $fetch->relationship;
        $father_age = $fetch->father_age;
        $father_contact = $fetch->father_contact;
        $father_alt_contact = $fetch->father_alt_contact;
        $father_occup = $fetch->father_occup;
        $father_id_proof = $fetch->father_id_proof;

        $employee_id = $fetch->employee_id;
        $date_of_joining = $fetch->date_of_joining;

        $lctnqry = mysqli_query($con , "SELECT x.lname FROM `hr_location` x, `hr_employee_service_register` y  WHERE x.id = y.location_id AND y.id = '$fetch->sid'");
        $lctn = mysqli_fetch_object($lctnqry);
        $lname = $lctn->lname;

        $position = $fetch->position;
        $deptqry = mysqli_query($con , "SELECT x.dept_name FROM `hr_department` x, `hr_employee_service_register` y  WHERE x.id = y.department_id AND y.id = '$fetch->sid'");
        $deptq = mysqli_fetch_object($deptqry);
        $dept_name = $deptq->dept_name;


        $depthdqry = mysqli_query($con , "SELECT x.fullname FROM `mstr_emp` x, `hr_employee_service_register` y  WHERE x.id = y.dept_head AND y.id = '$fetch->sid'");
        $depthdq = mysqli_fetch_object($depthdqry);
        $dept_head = $depthdq->fullname;
        $offr_ltr_issue_dt = $depthdq->offr_ltr_issue_dt;
        $appointmnt_ltr_issue_dt = $fetch->appointmnt_ltr_issue_dt;
        $job_confrm_dt = $fetch->job_confrm_dt;
        $total_ctc = $fetch->total_ctc;
        $basic = $fetch->basic;
        $hra = $fetch->hra;
        $ca = $fetch->ca;
        $ma = $fetch->ma;
        $gross = $fetch->gross;
        $appointed_for = $fetch->appointed_for;
        $organisation = $fetch->organisation;
        $statutory_pan_no = $fetch->statutory_pan_no;
        $statutory_esi_no = $fetch->statutory_esi_no;
        $statutory_uan_no = $fetch->statutory_uan_no;
        $exp_epf_no = $fetch->exp_epf_no;
        $addnl_resignation_dt = $fetch->addnl_resignation_dt;
        $addnl_lst_wrking_dt = $fetch->addnl_lst_wrking_dt;


        $lineData = array($slno, $emp_id, $emp_name, $contact_no, $gender, $date_of_birth, $religion, $nationality, $marital_status, $alt_contact,$mail_id,$bank_name,$branch_name,$account_no,$present_adss,$permanent_addss,$father_name,$relationship,$father_age,$father_contact,$father_alt_contact,$father_occup,$father_id_proof,$employee_id,$date_of_joining,$lname,$position,$dept_name,$dept_head,$offr_ltr_issue_dt,$appointmnt_ltr_issue_dt,$job_confrm_dt,$total_ctc,$basic,$hra,$ca,$ma,$gross,$appointed_for,$organisation,$statutory_pan_no,$statutory_uan_no,$statutory_esi_no,$exp_epf_no,$addnl_resignation_dt,$addnl_lst_wrking_dt);
        fputcsv($file, $lineData);
        $i++;
    }
 fclose($file);
 readfile($filename);
 // deleting file
 unlink($filename);
exit();
}
?>