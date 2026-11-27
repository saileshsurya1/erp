<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
 include "fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
?>

  
<?php
$filename="Aps_Processing_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

    $enteredid=$_SESSION['ERP_SESS_ID'];
    $today = date("Y-m-d");
    $srch_org_id = $_GET['srch_org_id'];
    //echo $srch_org_id;exit;
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));  
    $edt = date('Y-m-d');
    $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));

    if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        $dtstmt="AND DATE(fin_apsdtls.return_dt) BETWEEN '$date1' AND '$date2'";
        }
        else{
            $date1=$bf1year;
            $date2=$edt;	
            $dtstmt="AND 1=1";

        }

    if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
        $srch_org_id=$_GET['srch_org_id'];
        $orgstmt=" fin_apsdtls.orgnstion=".$srch_org_id."";
    }else $orgstmt=" 1=1";
    
    
   
    
                $lineData = array("#","APS NO.","Organisation","Tender No","State","Dept","Amount","R. Date","Status");
             

              fputcsv($file,$lineData);
              $result = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE $orgstmt $dtstmt ORDER BY `id` DESC"); 
               
                  $i=1;      
                  while($fetch=mysqli_fetch_object($result))
                  {    

                              $a = "aps".$fetch->id;
                              
                              $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                $ftporg= mysqli_fetch_object($orgp);
                              $b = $ftporg->organisation;

                              $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->aps_tender_no'");
                              $fted= mysqli_fetch_object($tend);
  
                              $c = $fted->tndrnum; 

                              $bds=$fetch->state_aps;
                            
                            $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                            
                            $fetchst = mysqli_fetch_object($sqry);
                              $d = $fetchst->sname;
                              $deptid = $fetch->dept_aps;
                              $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                              $fetchst = mysqli_fetch_object($sqry);
                              $e = $fetchst->department;
                              $f=$fetch->aps_amnt;
                              $g=$fetch->return_dt;
                            
                                  if($fetch->status == 0){
                                    $h= "Waiting For Approval";
                                }elseif ($fetch->status == 1) {
                                    $h= "First Stage (Approve)";
                                }elseif ($fetch->status == 2) {
                                    $h= "Approved";
                                }elseif ($fetch->status == 3) {
                                    $h= "Used";
                                }elseif ($fetch->status == 4) {
                                    $h= "Return";
                                }elseif ($fetch->status == 5) {
                                    $h= "Encashed";
                                }elseif ($fetch->status == 6) {
                                    $h= "First Stage(Cancel)";
                                }elseif ($fetch->status == 7) {
                                    $h= "Second Stage(Cancel)";
                                }elseif ($fetch->status == 8) {
                                    $h= "First Stage (Recheck)";
                                }elseif($fetch->status == 9){
                                    $h= "Second Stage(Recheck)";
                                }elseif($fetch->status == 10){
                                    $h= "Cancelled After Approval";
                                }
                             
                                  
                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);
                                              
                                fputcsv($file,$lineData); 
                                $i++; 
                          }
            
           
    fclose($file);
	header("Content-Description: File Transfer");
	header("Content-Disposition: attachment; filename=".$filename);
    $srch_org_id = $_GET['srch_org_id'];
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
    $organisation2=$db->shownamefromidAlt("organisation","prj_organisation","id=$srch_org_id");

        if(isset($_GET['srch_org_id'])&&$_GET['date1']==""&&$_GET['date2']=="" )
         {$msg= "Displaying Data Of : ($organisation2)";} 
        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['srch_org_id']=="" ) 
        {
          $msg= "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['srch_org_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
          $msg= "Displaying Data Of : ($organisation2) From Date :($date1) To :($date2)";
        }else{
          $msg= "No data to show";
        }
	$contents = "$msg \t \n";
	header("Content-Type: application/csv"); 
	header("Content-Type: text/html");
	echo $contents;
	readfile($filename); 
	unlink($filename);
	
exit();
?>

