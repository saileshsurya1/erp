<?php
  $filename = "employee_service_register_data.csv";
  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=".$filename);
  header("Content-Type: application/csv");
  require_once('../auth.php');
  require_once('../config.php');
  include_once('../approvalmatrixfunction.php');
 ?>
 <?php
   error_reporting(E_ALL);
   $file = fopen($filename,"w");
   $lineData = array("Sl No.", "Employee Name", "DOB", "Contact No.", "Email ID", "CTC", "Employee ID", "JD No", "Department Name", "Position", "Location", "Joining Date", "Resign Date", "Username");
   fputcsv($file,$lineData);

 if (isset($_GET['type'])){
    $tabId = $_GET["type"];

    if($tabId == 'current_tab'){
        $result = mysqli_query($con, "SELECT x.id as sid,x.old_or_new,x.ref_id,x.date_of_birth,x.contact_no,x.mail_id,x.total_ctc,x.date_of_joining,x.addnl_lst_wrking_dt,x.employee_id as empcode,x.position,y.id,y.fullname as name,y.uname,a.dept_name,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id = 0 AND x.emp_name = y.id AND x.addnl_lst_wrking_dt='0000-00-00' AND a.id = x.department_id AND z.id = x.location_id UNION SELECT x.id as sid,x.old_or_new,x.ref_id,x.date_of_birth,x.contact_no,x.mail_id,x.total_ctc,x.date_of_joining,x.addnl_lst_wrking_dt,x.employee_id as empcode,x.position,y.id,x.emp_name as name,y.uname,a.dept_name,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.addnl_lst_wrking_dt='0000-00-00' AND a.id = x.department_id AND z.id = x.location_id ORDER BY id DESC");

    } else {
        $result = mysqli_query($con, "SELECT x.id as sid,x.old_or_new,x.ref_id,x.date_of_birth,x.contact_no,x.mail_id,x.total_ctc,x.date_of_joining,x.addnl_lst_wrking_dt,x.employee_id as empcode,x.position,y.id,y.fullname as name,y.uname,a.dept_name,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id = 0 AND x.emp_name = y.id AND x.addnl_lst_wrking_dt!='0000-00-00' AND a.id = x.department_id AND z.id = x.location_id UNION SELECT x.id as sid,x.old_or_new,x.ref_id,x.date_of_birth,x.contact_no,x.mail_id,x.total_ctc,x.date_of_joining,x.addnl_lst_wrking_dt,x.employee_id as empcode,x.position,y.id,x.emp_name as name,y.uname,a.dept_name,z.lname FROM hr_employee_service_register x, mstr_emp y, hr_location z, hr_department a WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.addnl_lst_wrking_dt!='0000-00-00' AND a.id = x.department_id AND z.id = x.location_id ORDER BY id DESC");

    }

$i = 1;
while($fetch = mysqli_fetch_object($result)){
        
        $emp_type = $fetch->old_or_new;

        if($emp_type == 'new'){
          $emp_id = $fetch->ref_id;
        } else{
          $emp_id = $fetch->sid;
        }
        
        $slno = $i;
        $emp_name = $fetch->name;
        $emp_DOB = $fetch->date_of_birth;
        $emp_contact_no = $fetch->contact_no;
        $emp_mail_id = $fetch->mail_id;
        $emp_date_of_joining = $fetch->date_of_joining;
        $addnl_lst_wrking_dt = $fetch->addnl_lst_wrking_dt;
        $emp_ctc = $fetch->total_ctc;
        $empcode = $fetch->empcode;
        $result_a = mysqli_query($con,"SELECT jd_no FROM hr_onboarding_cvshortlisting_walkin_merge WHERE id='".$emp_id."'");
        $fetch_a = mysqli_fetch_object($result_a);
        $jd_no = $fetch_a->jd_no;
        $dept_name = $fetch->dept_name;
        $position = $fetch->position;
        $lname = $fetch->lname;
        $uname = $fetch->uname;

        $lineData = array($slno, $emp_name, $emp_DOB, $emp_contact_no, $emp_mail_id, $emp_ctc, $empcode, $jd_no, $dept_name, $position, $lname, $emp_date_of_joining, $addnl_lst_wrking_dt, $uname);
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