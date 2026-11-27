<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
$filename="Expense_Approval_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

$enteredid=$_SESSION['ERP_SESS_ID'];
$adtn='';
$commempid = array("287","548","385");   // Commercial Dept Approval IDs   
$commhdid = array("72");       // Commercial Dept Approval IDs
$finempid = array("541","528");   // Financial Dept Approval IDs
$finhdid = array("18");    // Financial Dept Approval IDs

$efor = $_GET['efor'];
//echo $efor;
$eby = $_GET['eby'];
$date1 = date("Y-m-d", strtotime($_GET['date1']));
$date2 = date("Y-m-d", strtotime($_GET['date2']));

if (in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
$adtn=" OR (y.`pro_co_status`='1' AND y.`depthd_status`='1' AND y.`comm_emp_status`='0') ";
}
else if (in_array($_SESSION['ERP_SESS_ID'], $commhdid)) {
$adtn = " OR (y.`pro_co_status`='1' AND y.`depthd_status`='1' AND  y.`comm_emp_status`='1' AND y.`comm_hd_status`='0')";
}
else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
$adtn = " OR (y.`pro_co_status`='1' AND y.`depthd_status`='1' AND   y.`comm_emp_status`='1' AND y.`comm_hd_status`='1' AND   y.`fin_emp_status`='0' )";
}   
else if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
$adtn = " OR (y.`pro_co_status`='1' AND y.`depthd_status`='1' AND   y.`comm_emp_status`='1' AND y.`comm_hd_status`='1' AND   y.`fin_emp_status`='1' AND y.`fin_hd_status`='0')";
}

	if(isset($_GET['efor'])&&$_GET['efor']!= "" &&isset($_GET['eby'])&&$_GET['eby']!= ""&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['date1']!=""&&$_GET['date2']!=""){
	$result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.") AND x.`employee_name`=$efor AND x.`entered_by`=$eby AND DATE (x.`dt`) BETWEEN '$date1' AND '$date2' ORDER BY x.id desc");
			}
	else if(isset($_GET['efor'])&&$_GET['efor']!= "" && isset($_GET['eby'])&&$_GET['eby']!= ""){
	$result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.") AND x.`employee_name`=$efor AND x.`entered_by`=$eby ORDER BY x.id desc");
	}
			else if(isset($_GET['efor'])&&$_GET['efor']!= ""){
	$result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.")AND x.`employee_name`=$efor ORDER BY x.id desc");
				}
		
	else if(isset($_GET['eby'])&&$_GET['eby']!= ""){
	$result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.")AND x.`entered_by`=$eby ORDER BY x.id desc");
		}
	else if($_GET['efor']=="" &&$_GET['eby']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
		$result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.")AND DATE (x.`dt`) BETWEEN '$date1' AND '$date2' ORDER BY x.id desc");
		} 
	else{
	$result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.") ORDER BY x.id desc");

	}
    
    $lineData = array("#","Ref No.","Expense Date","Expense Sheet No.","Expense For","Total Amount","Status","Created By","Created On");


fputcsv($file,$lineData);
 
	$i=1;      
	while($fetch=mysqli_fetch_object($result))
	{    
        		$a = $fetch->ref_no;
				$b=$fetch->dt;
				$c=$fetch->shtno;
				$qry = mysqli_query($con,"SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                $res = mysqli_fetch_object($qry);
                if(mysqli_num_rows($qry) > 0){
                $prj_co = $res->fullname;
                }else{
                $qry = mysqli_query($con,"SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                $res = mysqli_fetch_object($qry);
                $prj_co = $res->emp_name;
                }
				$d=$prj_co;
				$e=$fetch->total_amount;
				if($fetch->apprvl_stg=='1'){
					$f="Pending Project Coordinator"; 
					}else if($fetch->apprvl_stg=='2' && $fetch->finl_aprvl=='0'){
					$f="Pending Department Head";
					}else if($fetch->apprvl_stg=='3' && $fetch->finl_aprvl=='0'){
					$f="Pending Commercial Employee";
					}else if($fetch->apprvl_stg=='4' && $fetch->finl_aprvl=='0'){
					$f="Pending Commercial Head";
					}else if($fetch->apprvl_stg=='5' && $fetch->finl_aprvl=='0'){
					$f="Pending Financial Employee";
					}else if($fetch->apprvl_stg=='6' && $fetch->finl_aprvl=='0'){
					$f="Pending Financial Head";
					}else if($fetch->finl_aprvl=='1'){
					$f="Approved";
					}
				$empname=mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$fetch->entered_by'");
				$fetchempname=mysqli_fetch_object($empname);
				$g=$fetchempname->fullname;
				$h=$fetch->created_on;
              	$lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);
				  

	fputcsv($file,$lineData); 
	$i++; 
			}
    fclose($file);
	header("Content-Description: File Transfer");
	header("Content-Disposition: attachment; filename=".$filename);
	$efor = $_GET['efor'];
	$eby = $_GET['eby'];
	//echo $eby;exit;
	$date1 = date("Y-m-d", strtotime($_GET['date1']));
	$date2 = date("Y-m-d", strtotime($_GET['date2']));
	$result9 = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.employee_name  FROM `exp_journal_entry`
		LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
		WHERE exp_journal_entry.employee_name='$efor' ORDER BY exp_journal_entry.id desc");
	$fetch9=mysqli_fetch_object($result9);
	//echo"<pre>"; print_r($fetch9); exit;
	$sqlqwerty = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$eby'");
	$fetchqwerty=mysqli_fetch_object($sqlqwerty);
				//echo"<pre>"; print_r($fetchqwerty); exit;
         if(isset($_GET['eby'])&&isset($_GET['efor'])&&isset($_GET['date1'])&&isset($_GET['date2'])&&$_GET['date1']!=""&&$_GET['date2']!="")
         {
            $a= "Displaying Data Of  Expense For : ($fetch9->fullname) Created By: ($fetchqwerty->fullname)  From Date :($date1) To :($date2)";
         }
         else if(isset($_GET['eby'])&&$_GET['date1']==""&&$_GET['date2']==""&&$_GET['efor']=="")
         {
            $a= "Displaying Data Created By : ($fetchqwerty->fullname)";
         } 
		 else if(isset($_GET['efor'])&&$_GET['date1']==""&&$_GET['date2']==""&&$_GET['eby']=="" ) 
		 {
            $a= "Displaying Data Expense For : ($fetch9->fullname)";
         } 
        else if(isset($_GET['eby'])&&isset($_GET['efor'])&&$_GET['date1']==""&&$_GET['date2']=="" ) 
		{$a= "Displaying Data  Expense For : ($fetch9->fullname) Created By : ($fetchqwerty->fullname)";} 

        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['efor']==""&&$_GET['eby']=="") 
        {
          $a= "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else{
          $a= "No data to show";
        }
	$contents = "$a \t \n";
	header("Content-Type: application/csv"); 
	header("Content-Type: text/html");
	echo $contents;
	readfile($filename); 
	unlink($filename);
	
exit();
?>

