<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
$filename="journal_report_excel".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";
			
		$whrcon="";
			if ($_GET['orgnstn']) {
        $orgnstn = $_GET['orgnstn'];
        $whrcon .=" AND j.organisation='".$orgnstn."' ";
      }
      if ($_GET['projectnm']) {
        $projectnm = $_GET['projectnm'];
        $whrcon .=" AND j.project='".$projectnm."' ";
      }
      if ($_GET['subproject']) {
        $subproject = $_GET['subproject'];
        $whrcon .=" AND j.subproject='".$subproject."' ";
      }
      if ($_GET['expres']) {
        $expres = $_GET['expres'];
        $whrcon .=" AND b.expense_reasons='".$expres."' ";
      }
      if ($_GET['eid']) {
        $eid = $_GET['eid'];
        $whrcon .=" AND j.employee_name='".$eid."' ";
      }
      if ($_GET['date1'] && $_GET['date1']) {
        $date1 = date("Y-m-d", strtotime($_GET['date1']));
        $date2 = date("Y-m-d", strtotime($_GET['date2']));
        $whrcon .="  AND DATE(j.`dt`) BETWEEN '$date1' AND '$date2' ";
      }
      if ($_GET['hiddt']) {
        $hiddt = $_GET['hiddt'];
      }else{
        $hiddt = " ";
      }  
			$enteredid=$_SESSION['ERP_SESS_ID'];

		  if($_GET['hiddt']!=''){
        $result = mysqli_query($con,"SELECT j.`id`,j.`ref_no`,j.`employee_name`,j.`project`,j.`subproject`,j.`dt`,j.`finl_aprvl`,j.`organisation`,b.id AS expdid,b.`journal_id`,b.`amount`,b.`expense_reasons`,b.`expense_reasons_subgroup`,b.`exp_dt` FROM `exp_journal_entry` j, `exp_journal_expenditure` b WHERE j.`id`=b.`journal_id` AND j.`status`='1' AND j.`finl_aprvl`='1' ".$whrcon." ORDER BY j.`id` DESC");
      }
      else{
        $result = mysqli_query($con,"SELECT j.`id`,j.`ref_no`,j.`employee_name`,j.`project`,j.`subproject`,j.`dt`,j.`finl_aprvl`,j.`organisation`,b.id AS expdid,b.`journal_id`,b.`amount`,b.`expense_reasons`,b.`expense_reasons_subgroup`,b.`exp_dt` FROM `exp_journal_entry` j, `exp_journal_expenditure` b WHERE j.`id`=b.`journal_id` AND j.`status`='1' AND j.`finl_aprvl`='1' ORDER BY j.`id` DESC");
      }
    
    $lineData = array("#","Ref No","Expense date","Expense For","Expense Head","Amount","Project","Sub Project","Organization","Department");


fputcsv($file,$lineData);
 
	$i=1;      
	while($fetch=mysqli_fetch_object($result))
	{    
		$a = $fetch->ref_no;
		$b = $fetch->dt;
		$empname=mysqli_query($con,"SELECT id,fullname from `mstr_emp` where id = '$fetch->employee_name' and status='1'");
    $fetchempname=mysqli_fetch_object($empname);
		$prjquery = mysqli_query($con,"SELECT `pname` from `prj_project` WHERE `id`='$fetch->project'");
    $fetchprj = mysqli_fetch_object($prjquery);
    $d = $fetchprj->pname;
    $sprjquery = mysqli_query($con,"SELECT `spname` from `prj_subproject` WHERE `id`='$fetch->subproject'");
	  $fetchsprj = mysqli_fetch_object($sprjquery);
	  $e = $fetchsprj->spname;
	  $orgjquery = mysqli_query($con,"SELECT `organisation` from `prj_organisation` WHERE `id`='$fetch->organisation'");
    $fetchorg = mysqli_fetch_object($orgjquery);
    $f = $fetchorg->organisation;

		$expenditure = mysqli_query($con,"SELECT x.*,y.* FROM exp_journal_expenditure x ,fin_grouping_subtype y WHERE journal_id='$fetch->id' AND y.`id`=x.`expense_reasons` ORDER BY x.`id` ");
		$expendituredata=mysqli_fetch_object($expenditure);
		$column=$expendituredata->col_nm;
		$subqry=mysqli_query($con,"SELECT $column from $expendituredata->lnkwith WHERE id='$fetch->expense_reasons_subgroup'");
		$submitdt=mysqli_fetch_object($subqry);

		$subrsn=$submitdt->$column;

    @$deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetchempname->id' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetchempname->id')");
   	$fetchdept = mysqli_fetch_object($deptquery);

   	@$dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
    $fetchdptnm = mysqli_fetch_object($dptnmquery);
		
		if($fetch->apprvl_stg=='1'){
		$h="Pending by Project Coordinator"; 
		}else if($fetch->apprvl_stg=='2' && $fetch->finl_aprvl=='0'){
		$h="Pending by Department Head";
		}else if($fetch->apprvl_stg=='3' && $fetch->finl_aprvl=='0'){
		$h="Pending by Commercial Employee";
		}else if($fetch->apprvl_stg=='4' && $fetch->finl_aprvl=='0'){
		$h="Pending by Commercial Head";
		}else if($fetch->apprvl_stg=='5' && $fetch->finl_aprvl=='0'){
		$h="Pending by Financial Employee";
		}else if($fetch->apprvl_stg=='6' && $fetch->finl_aprvl=='0'){
		$h="Pending by Financial Head";
		}else if($fetch->finl_aprvl=='1'){
		$h="Approved";
		} 

		@$lineData = array($i,$a,$b,$fetchempname->fullname,$subrsn,$fetch->amount,$d,$e,$f,$fetchdptnm->dept_name);
		@$eid = $fetch->employee_name;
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

