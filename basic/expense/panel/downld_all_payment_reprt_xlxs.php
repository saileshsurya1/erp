<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
error_reporting(0);
$filename="All_Payment_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

				$enteredid=$_SESSION['ERP_SESS_ID'];
				$rfor = $_GET['rfor'];
				$rby = $_GET['rby'];
				$date1 = date("Y-m-d", strtotime($_GET['date1']));
				$date2 = date("Y-m-d", strtotime($_GET['date2']));
				$srch_org_id = $_GET['srch_org_id'];
				$dept_id = $_GET['dept_id'];
				$prj_id = $_GET['prj_id'];
				$sub_id = $_GET['sub_id'];
				$status = $_GET['status'];
				//echo $sup_id;exit;
				$date1 = date("Y-m-d", strtotime($_GET['date1']));
				$date2 = date("Y-m-d", strtotime($_GET['date2']));  
				$edt = date('Y-m-d');
				$bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));


				if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
				//echo "hii";exit;
				$date1=$_GET['date1'];
				$date2=$_GET['date2'];
				$dtstmt="AND DATE(x.req_time) BETWEEN '$date1' AND '$date2'";
				}else $dtstmt="AND 1=1";

				if(isset($_GET['rfor']) && $_GET['rfor']!=''){
				$rfor = $_GET['rfor'];
				$requestfor="AND x.req_for=".$rfor."";
				}else $requestfor="AND 1=1";

				if(isset($_GET['rby']) && $_GET['rby']!=''){
				$rby = $_GET['rby'];
				$requestby="AND x.req_by=".$rby."";
				}else $requestby="AND 1=1";


				$result = mysqli_query($con,"SELECT x.id,x.req_by,x.req_by_emp_code,x.req_no,x.req_time,x.req_for_emp_code,DATE_FORMAT(x.`req_time`,'%Y-%m-%d')as requestdate,x.dr_cr_balnc,x.credit_limit ,x.purpose,x.sub_project_id,x.bill_milestone,x.is_approve_show,x.total_amount,x.created_on,x.amt_range_id,x.nxt_aprvl_stage,   a.fullname,    b.pname from exp_payment_request x, mstr_emp a,prj_project b where x.req_for=a.id AND x.project_id=b.id   AND x.status='1'  $dtstmt $requestfor $requestby  order by x.id desc");
    
    	$lineData = array("#","Request No.","Request By","Request For","Request Date","Total Amount","Purpose","Status","Payment Status");


fputcsv($file,$lineData);
 
	$i=1;      
	while($fetch=mysqli_fetch_object($result))
	{    
        		$a = $fetch->req_no;
				$requestno=$fetch->req_no;
				$sqlqwerty=mysqli_query($con,"SELECT x.fullname from `mstr_emp` x ,`exp_payment_request` y where x.id=y.req_by and y.req_no='$requestno' and x.status='1'");
				$fetchqwerty=mysqli_fetch_object($sqlqwerty);
				$b=$fetchqwerty->fullname;
				$c=$fetch->fullname;
				$d=$fetch->requestdate;
				$e=$fetch->total_amount;
				$f=$fetch->purpose;
				if($fetch->is_approve_show=='1'){
                    $g="Request Raised"; 
                 }else if($fetch->is_approve_show=='2'){
					$g="Awaiting Approval";
                 }else if($fetch->is_approve_show=='3'){
					$g="Approved";
                 }else if($fetch->is_approve_show=='4'){
					$g="Hold";
                 }else if($fetch->is_approve_show=='5'){
					$g="Object";
                 }else if($fetch->is_approve_show=='6'){
					$g="Reject";
                 }
				 
				 $expenditure = mysqli_query($con,"SELECT x.*,y.fullname FROM exp_pyrq_aprvl_rcrd x,mstr_emp y WHERE exp_pyrq_id='$fetch->id'  and x.aprvr_id=y.id ORDER BY x.id DESC LIMIT 1");
				 $apprvrcd=mysqli_fetch_object($expenditure);
				 if ($fetch->is_approve_show == 1 || $fetch->is_approve_show == 2) {
				 $apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(x.fullname) AS frstemp ,y.* from mstr_emp x ,exp_pyrq_payaprv_emp y where x.id IN(y.pyrq_empnm) AND pyrq_amtid='$fetch->amt_range_id' AND pyrq_stage='$fetch->nxt_aprvl_stage'");
				 $apprvdata=mysqli_fetch_object($apprvchk);
				 $h= $apprvdata->frstemp;

				 }if($fetch->is_approve_show == 3){
				 $h= $apprvrcd->fullname;
				 }if($fetch->is_approve_show == 4){
				 $h= $apprvrcd->fullname;
				 }if($fetch->is_approve_show == 5){  
				 $h= $apprvrcd->fullname;
				 }if($fetch->is_approve_show == 6){
				 $h= $apprvrcd->fullname;
				 }

              	$lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);
				  

	fputcsv($file,$lineData); 
	$i++; 
			}
    fclose($file);
	header("Content-Description: File Transfer");
	header("Content-Disposition: attachment; filename=".$filename);
	$rfor = $_GET['rfor'];
				  $rby = $_GET['rby'];
				  $date1 = date("Y-m-d", strtotime($_GET['date1']));
				  $date2 = date("Y-m-d", strtotime($_GET['date2']));
				  $result9 = mysqli_query($con,"SELECT mstr_emp.fullname,exp_payment_request.req_for  FROM `exp_payment_request`
					LEFT JOIN  mstr_emp ON exp_payment_request.req_for = mstr_emp.id
					WHERE exp_payment_request.status='1' AND exp_payment_request.req_for=$rfor ORDER BY exp_payment_request.id desc");
				  $fetch9=mysqli_fetch_object($result9);
				  //echo"<pre>"; print_r($fetch9); exit;
				  $sqlqwerty = mysqli_query($con,"SELECT mstr_emp.fullname,exp_payment_request.req_by  FROM `exp_payment_request`
					LEFT JOIN  mstr_emp ON exp_payment_request.req_by = mstr_emp.id
					WHERE exp_payment_request.status='1' AND exp_payment_request.req_by=$rby ORDER BY exp_payment_request.id desc");
				  $fetchqwerty=mysqli_fetch_object($sqlqwerty);
   if(isset($_GET['rfor'])&&$_GET['rfor']!= "" &&isset($_GET['rby'])&&$_GET['rby']!= ""&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['date1']!=""&&$_GET['date2']!=""){
	$a= "Displaying Data Of Request By: ($fetchqwerty->fullname) Request For : ($fetch9->fullname)  From Date :($date1) To :($date2)";
	}
	else if(isset($_GET['rby'])&&$_GET['rby']!= ""&&isset($_GET['rfor'])&&$_GET['rfor']!= "" ){
		$a= "Displaying Data Request BY : ($fetchqwerty->fullname) Request For : ($fetch9->fullname)";	
	}
	else if(isset($_GET['rfor'])&&$_GET['rfor']!= "" && $_GET['date1']== ""&& $_GET['date2']== ""){
	$a= "Displaying Data Request For : ($fetch9->fullname)";
	}
	else if(isset($_GET['rby'])&&$_GET['rby']!= ""&& $_GET['date1']== ""&& $_GET['date2']== ""){
		$a= "Displaying Data Request BY : ($fetchqwerty->fullname)";
	}
	else if(isset($_GET['date1']) && isset($_GET['date2'])&& $_GET['date1']!= ""&& $_GET['date2']!= ""&&$_GET['rfor']== ""&&$_GET['rby']== ""){
		$a= "Displaying From Date : ($date1) To Date : ($date2) ";	
	} 
	else if(isset($_GET['rfor'])&&$_GET['rfor']!= "" &&$_GET['rby']== ""&&isset($_GET['date1']) && isset($_GET['date2'])&& $_GET['date1']!= ""&& $_GET['date2']!= "" ){
	   $a= "Displaying From Date : ($date1) To Date : ($date2) Request For : ($fetch9->fullname)";
	}
	else if(isset($_GET['rby'])&&$_GET['rby']!= ""&&$_GET['rfor']== ""&&isset($_GET['date1']) && isset($_GET['date2'])&& $_GET['date1']!= ""&& $_GET['date2']!= "" ){
		$a= "Displaying From Date : ($date1) To Date : ($date2) Request BY : ($fetchqwerty->fullname))";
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

