<?php 
  require_once('../../config.php');
  include "dbFunctions.php";
  $db = new Dbfunctions($con);
?>
<?php
if(isset($_POST['s_nm'])) {
$nm = $_POST['s_nm'];
  $sql = "SELECT * from hr_assign_department where empname_id=$nm";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) 
  {
    $row = mysqli_fetch_object($res);
     $empcode = $row->emp_cre_id;   
     $dept = $row->department_id;   
  }else{
     $empcode = "NA";
     $dept = "NA";   
  }
  $deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$nm' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$nm')");
  $fetchdept = mysqli_fetch_object($deptquery);
  $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
  $fetchdptnm = mysqli_fetch_object($dptnmquery);
  $department = $fetchdptnm->dept_name;
  echo $empcode.'*'.$department.'*'.$fetchdept->department_id;
}
?>
<?php
if(isset($_POST['actoid'])) {
  $nm = $_POST['actoid'];

  $sql = "SELECT crdt_amt_spcl from prj_credit_lmt_empl where emp_name_spcl=$nm and `second_is_approve`='1'";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) 
  {
    $row = mysqli_fetch_object($res);
    $crdlmt = $row->crdt_amt_spcl;   
  }else{

     $crdlmt = "NA";
     $sql = "SELECT x.id as empID,x.date_of_joining,x.total_ctc, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$nm' UNION (SELECT x.id as empID,x.date_of_joining,x.total_ctc, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$nm')";
     $res = mysqli_query($con, $sql);
     $row = mysqli_fetch_object($res);
     $ctc = $row->total_ctc;
     $doj = $row->date_of_joining;

    $from=date_create(date('Y-m-d'));
    $to=date_create($doj);
    $diff=date_diff($to,$from);
    $days = $diff->format('%a');

    $timestamp = (86400 * $days) / 31556926;
    $expyr = number_format(floor($timestamp*100)/100,2);

    $sql1 = "SELECT * FROM prj_credit_lmt_empl WHERE '$expyr'>=`s_period` ORDER BY `s_period` DESC LIMIT 1";
    //echo "SELECT * FROM prj_credit_lmt_empl WHERE '$expyr'>=`s_period` ORDER BY `s_period` DESC LIMIT 1";
    $res1 = mysqli_query($con, $sql1);
    if(mysqli_num_rows($res1) > 0) 
    {
      $row1 = mysqli_fetch_object($res1);
      $percentage = $row1->s_age;   
      $crdlmt = $row1->s_age*$ctc;
    }else{
      $crdlmt = "0";
    }
  }
	$crd_limit = number_format((float)$crdlmt, 2, '.', '');
  $sql = "SELECT opnbalamt from fin_opening_balance WHERE seltypname=$nm";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) 
  {
    $row = mysqli_fetch_object($res);
     $opnbal = $row->opnbalamt;   
  }else{
     $opnbal = "NA";
  }
  $from_date="";
  $to_date= date("Y-m-d");
  $orgns="1000";
  $cust_id=$_POST['actoid'];
  $fmfd=date("d-m-Y",strtotime($from_date));
  $fmtd=date("d-m-Y",strtotime($to_date));
  //echo"<br>from_date=".$from_date;
  //==============use function=========
    $en_ledgdtls=$db->getEmpLedgerstatement($from_date,$to_date,$orgns,$cust_id);
    $ledgdtls=json_decode($en_ledgdtls,true);
    $fromdate=$ledgdtls['fromdate'];
    $todate=$ledgdtls['todate'];
    $organisation=$ledgdtls['organisation'];
    $companynm=$ledgdtls['companynm'];
    $ob=$ledgdtls['ob'];

    if(isset($ledgdtls['filter_ledg_array'])){
      $filter_ledg_array=$ledgdtls['filter_ledg_array'];    
    }
          if(count($filter_ledg_array)>0){
            $sl=0;
            $all_dr=0;
            $all_cr=0;
            $all_bal=0;
              foreach ($filter_ledg_array as $key => $custrec) {
                $type=$custrec['type'];
                $id=$custrec['id'];
                $invoice_no=$custrec['invoice_no'];
                 if($type==6 || $type==5 || $type==3 || $type==2){
                  $particular_name=$custrec['particular_name'];
                  $reference=$invoice_no;
                }else{
                  $particular_name=$invoice_no;
                  $reference='';
                }
                $all_dr+=$dr=$custrec['dr'];
                if($dr=="")$dr='0.00';
                $all_cr+=$cr=$custrec['cr'];
                if($cr=="")$cr='0.00';
                $all_bal+=$bal=$custrec['bal'];
                $dr=number_format((float)$dr, 2, '.', '');
                $cr=number_format((float)$cr, 2, '.', '');
                $bal=number_format((float)$bal, 2, '.', '');
                $createddate=$custrec['createddate'];
                $createddate=date("d-m-Y",strtotime($createddate));
                $sl++;
                if($type==7){ 
                }else{
                 } 
              }
              $all_dr=number_format((float)$all_dr, 2, '.', '');
              $all_cr=number_format((float)$all_cr, 2, '.', '');
              $all_bal=number_format((float)$all_bal, 2, '.', '');
             }else{
              $bal="0.00";
             }
  echo $crd_limit.'*'.$bal;
}

?>