<?php
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: text/csv");
require_once('../../auth.php'); 
require_once('../../config.php'); 
include('../../approvalmatrixfunction.php');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request.");
}

$id = intval($_GET['id']); 
$filename = 'jd_view_excel.csv';
$file = fopen($filename, 'w');


$column_headers = [
    "JD No", "JR No", "JR By", "Job Title", "Salary", "Experience", "Created On", 
    "Qualification.", "Reporting To", "Department", "Shift Timing", "Hierarchy Level", "Job Location", "Industry", 
    "Top 3 Goals For The Position", "Expertise", "Skills","Travel Requirement","Training Period","Onsite Duty","Relocation","Prefered Sector/Companies","Roles & Responsibilities","JR Date","Action By","Status","Date","Message","IP Address"
];
fputcsv($file, $column_headers);

$id=$_GET['id'];
 $query = mysqli_query($con,"SELECT x.lname,y.*, z.fullname,w.dept_name FROM `hr_job_description` y , `hr_location` x , mstr_emp z ,hr_department w WHERE y.mnpwr_req_id = $id AND y.job_loc = x.id AND y.rept_per = z.id AND y.department=w.id AND x.status='1'");
if ($fetch = mysqli_fetch_assoc($query)) {
    
    $jrno= $fetch['jrno'];
    $jdno= $fetch['jdno'];
    
    $query = mysqli_query($con, "SELECT me.fullname FROM hr_manpower_requisition hmr JOIN mstr_emp me ON hmr.req_meb_id = me.id  WHERE hmr.id = $id AND me.status = '1'");
    $result = mysqli_fetch_object($query);
    $jrby = $result->fullname;
    
    $jobttl = $fetch['job_title'];
    $salary = $fetch['salary'];
    $exp = $fetch['experience'];
    $createdon = date('d-m-Y g:i A', strtotime($fetch['created_on']));
    
    $manp_lctn_qry = mysqli_query($con,"SELECT * FROM hr_location WHERE id=".$fetch['location']);
    $manp_lctn_ftch = mysqli_fetch_object($manp_lctn_qry);
    $locatn = $manp_lctn_name = $manp_lctn_ftch->lname;
    
    $justification = $fetch['justi_req'];
    
    if($fetch['indept_prom'] == 'New'){
      $indeptpromo = "No";
    } else{
      $indeptpromo = "Yes";
     }
     
    $prom = $fetch['indept_prom']; 
    if($prom == "New") {
          $dept_qry =mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch['dept_id']);
          $dept_ftch = mysqli_fetch_object($dept_qry);
          $dept = $dept_ftch->dept_name; 
          
          $query = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE status='1'  AND id=".$fetch['repo_person_id']);
          $result = mysqli_fetch_object($query);
          $mnpwrcrtd = $result->fullname; 
          
          $query = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE status='1'  AND id=".$fetch['jd_req_by']);
          $result = mysqli_fetch_object($query);
          $jdraiseby = $result->fullname; 
    }else{
        $emp = $fetch['who_promotion'];
        $ft_prm = mysqli_query($con,"SELECT * FROM mstr_emp WHERE status='1'  AND id=".$fetch['who_promotion']);
        $ec_prm = mysqli_fetch_object($ft_prm);
        $wcnbprom = $ec_prm->fullname;
        
        $dept_qry =mysqli_query($con,"SELECT * FROM hr_department WHERE status='1' AND id=".$fetch['dept_id']);
        $dept_ftch = mysqli_fetch_object($dept_qry);
        $dept = $dept_ftch->dept_name;
        
        $query1l = mysqli_query($con,"SELECT * FROM mstr_emp WHERE status='1'  AND id=".$fetch['repo_person_id']);
        $resul1l = mysqli_fetch_object($query1l);
        $reqby = $resul1l->fullname; 
    }
    
        $jobttl = $fetch['job_title'];
        $highqual = $fetch['high_qual'];
        $createdon = date('d-m-Y g:i A', strtotime($fetch['created_on']));
        $exp = $fetch['experience']; 
        
        
        $id = $_GET['id'];
        $skill_names = [];
        $q = mysqli_query($con , "SELECT x.*,y.* FROM `hr_manpower_requisition` y , `hr_manpower_skill` x WHERE y.unique_id = x.unique_id AND y.id = $id AND x.status = '1' ");
            while ($rows = mysqli_fetch_assoc($q)) {
             $skill_names = $rows['skill_name'];
                
            }
            
        $expertise = $fetch['expertise'];
        
        $goals_names = [];
        $r = mysqli_query($con , "SELECT x.*,y.* FROM `hr_manpower_requisition` x , `hr_manpower_goal` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");
              while ($rowss = mysqli_fetch_assoc($r)) {
          $goals_names = $rowss['goal_name']; }
          
        $hierarchy = $fetch['hier_level'];
        
        $roll_names = [];
        $s = mysqli_query($con , "SELECT x.*,y.* FROM `hr_manpower_requisition` x , `hr_manpower_role` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");
        while ($rowst = mysqli_fetch_assoc($s)) {
        $roll_names = $rowst['role_name'];}


    $document_names = [];
    $document_links = [];

    $slctenqdoc = mysqli_query($con, "SELECT document_name, attachment FROM `fin_bank_moredocs` WHERE `parent_id` = $id");
    while ($doc = mysqli_fetch_assoc($slctenqdoc)) {
        $document_names[] = $doc['document_name'];
        $document_links[] = "bankaccountdetails/" . $doc['attachment'];
    }


    $approval_trail = [];
    $bankhistry = mysqli_query($con, "SELECT `message`, `created_at`, `created_by`, `remark`, `ip_address` FROM `fin_bank_history_details` WHERE `parent_id` = $id ORDER BY `id` ASC");

    while ($row = mysqli_fetch_assoc($bankhistry)) {
        $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = {$row['created_by']}");
        $employee = mysqli_fetch_assoc($employeeQuery);
        $created_by_name = $employee ? $employee['fullname'] : "Unknown";

        $date = new DateTime($row['created_at']);
        $formatted_date = $date->format('d-m-Y H:i:s');


        $approval_trail[] = "Date: $formatted_date | By: $created_by_name | Remark: {$row['remark']} | Message: {$row['message']} | IP: {$row['ip_address']}";
    }


    $approval_trail_str = implode(" || ", $approval_trail);  
    $document_names_str = implode(", ", $document_names);  
    $document_links_str = implode(", ", $document_links);   

    $data = [
        $organisation,
        $bank_name,
        $fetch['bnkname'] ?: "Not Available",
        $fetch['branch'] ?: "Not Available",
        $fetch['accnum'] ?: "Not Available",
        $fetch['ifsc'] ?: "Not Available",
        $location,
        $fetch['cifno'] ?: "Not Available",
        $fetch['created_on'] ?: "Not Available",
        $fetch['chequebook'] ?: "Not Available",
        $fetch['account_doc'] ?: "Not Available",
        $fetch['passbook'] ?: "Not Available",
        $created_by,
        $fetch['remark'] ?: "Not Available",
        $document_names_str,
        $document_links_str,
        $approval_trail_str 
    ];

    fputcsv($file, $data);
}

fclose($file);


readfile($filename);
unlink($filename);
exit();
?>
