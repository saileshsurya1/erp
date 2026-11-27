<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
$filename="journal_report_excel".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

			$eid = $_GET['eid'];
			$date1 = date("Y-m-d", strtotime($_GET['date1']));
			$date2 = date("Y-m-d", strtotime($_GET['date2']));
			$enteredid=$_SESSION['ERP_SESS_ID'];
		  if(isset($_GET['eid'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['eid']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
			  $result = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
		  LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
		  WHERE exp_journal_entry.status='1'  AND exp_journal_entry.employee_name=".$eid." AND DATE(exp_journal_entry.`dt`) BETWEEN '$date1' AND '$date2' ORDER BY exp_journal_entry.id desc");
			}
			else if(isset($_GET['eid']) && $_GET['eid']!= "" ) 
			{  
		  $result = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
		  LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
		  WHERE exp_journal_entry.status='1' AND exp_journal_entry.employee_name=".$eid."  ORDER BY exp_journal_entry.id desc");}
			else if($_GET['eid']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
			  $result = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
		  LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
		  WHERE exp_journal_entry.status='1' AND DATE(exp_journal_entry.`dt`) BETWEEN '$date1' AND '$date2'  ORDER BY exp_journal_entry.id desc");
			}
		  else{
		  $result = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
			  LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
			  WHERE exp_journal_entry.status='1' ORDER BY exp_journal_entry.id desc");
			}
    
    $lineData = array("#","Ref No.","Expense Date","Expense Sheet No.","Expense For","Total Amount","Status","Created By");


fputcsv($file,$lineData);
 
	$i=1;      
	while($fetch=mysqli_fetch_object($result))
	{    
   
        $a = $fetch->ref_no;
			    $empname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
				$fetchempname=mysqli_fetch_object($empname);
				$b = $fetch->dt;
				$c=$fetch->shtno;
                $qry = mysqli_query($con,"SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                          $res = mysqli_fetch_object($qry);
                          if(mysqli_num_rows($qry) > 0){
                            $d = $res->fullname;
                          }else{
                            $qry = mysqli_query($con,"SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                            $res = mysqli_fetch_object($qry);
                            $d = $res->emp_name;
                          }
				$e=$fetch->total_amount;
				if($fetch->apprvl_stg=='1'){
                    $f="Pending by Project Coordinator"; 
                 }else if($fetch->apprvl_stg=='2' && $fetch->finl_aprvl=='0'){
					$f="Pending by Department Head";
                 }else if($fetch->apprvl_stg=='3' && $fetch->finl_aprvl=='0'){
					$f="Pending by Commercial Employee";
                 }else if($fetch->apprvl_stg=='4' && $fetch->finl_aprvl=='0'){
					$f="Pending by Commercial Head";
                 }else if($fetch->apprvl_stg=='5' && $fetch->finl_aprvl=='0'){
					$f="Pending by Financial Employee";
                 }else if($fetch->apprvl_stg=='6' && $fetch->finl_aprvl=='0'){
					$f="Pending by Financial Head";
                 }else if($fetch->finl_aprvl=='1'){
					$f="Approved";
                 } 
				$g=$fetchempname->fullname;

              $lineData = array($i,$a,$b,$c,$d,$e,$f,$g);
			  $eid = $_GET['eid'];
              $date1 = date("Y-m-d", strtotime($_GET['date1']));
              $date2 = date("Y-m-d", strtotime($_GET['date2']));
              $result9 = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
                  LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
                  WHERE exp_journal_entry.status='1' AND exp_journal_entry.employee_name=$eid ORDER BY exp_journal_entry.id desc");
              $res9 = mysqli_fetch_object($result9);
			  $name=$res9->fullname;
			  $date1 = date("Y-m-d", strtotime($_GET['date1']));
              $date2 = date("Y-m-d", strtotime($_GET['date2']));
	fputcsv($file,$lineData); 
	$i++; 
			}
    fclose($file);

	header("Content-Description: File Transfer");
	
	header("Content-Disposition: attachment; filename=".$filename);
	header("Content-Type: application/csv"); 
	header("Content-Type: text/html");
	if(isset($_GET['eid'])&&$_GET['date1']==""&&$_GET['date2']=="" )
         {$a="Displaying Data Of : ($res9->fullname)";} 
        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['eid']=="" ) 
        {
          $a= "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['eid'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
          $a= "Displaying Data Of : ($res9->fullname) From Date :($date1) To :($date2)";
        }else{
          $a= "No data to show";
        }
	$contents = "$a \t \n";
	echo $contents;
	readfile($filename); 
	unlink($filename);
exit();
?>

