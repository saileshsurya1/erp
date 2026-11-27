<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
 include "fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
?>

  
<?php
$filename="Working_Capital_rgstr_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

    $enteredid=$_SESSION['ERP_SESS_ID'];
    
   
    
                $lineData = array("#","ORGANISATION","LOAN TYPE","INST TYPE","INST NAME","SANCTION ID","Expired Date","LOAN AC NO","LOAN SUB TYPE","SANCTIONED AMT","UTILIZED LIMIT","RATE OF INT","CREATED BY","LOAN STATUS");
             

              fputcsv($file,$lineData);
              
              if(isset($_GET['srch_org_id'])) 
              {
                $orgid = $_GET['srch_org_id'];
              }
              else
              {
                $orgid = '';
              }
          
                  $tday = date('Y-m-d');
                  $type=$_GET['type'];
                  //echo $type;exit;
                  $session_id = $_SESSION['ERP_SESS_ID'];
                  $empId = array('43');
                  $empId1 = array('8');
                  if ($type =='active_data') 
                  {
                    $result = mysqli_query($con,"SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid` AND y.`org_id`='$orgid' AND x.`firstg_apv`='1' AND x.`scndstg_apv`='2' AND x.`do_exp` >= '$tday' ORDER BY y.`id` DESC");
          
                  }
                  if ($type =='expire_data') 
                  {
                    $result = mysqli_query($con,"SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid` AND y.`org_id`='$orgid' AND x.`firstg_apv`='1' AND x.`scndstg_apv`='2' AND x.`do_exp` < '$tday' ORDER BY y.`id` DESC");
                  }
               
                  $i=1;      
                  while($fetch=mysqli_fetch_object($result))
                  {    

                            $getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                            $fthorg = mysqli_fetch_object($getorg);
                            $a= $fthorg->organisation;
                            $b = $fetch->loantype;
                            $c = $fetch->intitnfrom_typ;
                            $d = $fetch->bnkname;
                            $e = $fetch->sanc_id;
                            $f=$fetch->do_exp; 
                            $g = $fetch->bnkaccno;
                            $h=$fetch->loansub_typ;
                            $j= $fetch->lmt_amt;
                            $k="";
                            $l=$fetch->rtofintrst;

                            $getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
                            $ftch_crtby = mysqli_fetch_object($getcretby);
                            $m= $ftch_crtby->fullname;
                            if ($type =='active_data') 
                            {
                            $n= "ACTIVE";
                            }
                            if ($type =='expire_data') 
                            {
                                $n= "CLOSE";
                            }

                               
                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$j,$k,$l,$m,$n);
                                              
                                fputcsv($file,$lineData); 
                                $i++; 
                          }
            
           
    fclose($file);
	header("Content-Description: File Transfer");
	header("Content-Disposition: attachment; filename=".$filename);
    $srch_org_id = $_GET['srch_org_id'];

    $organisation2=$db->shownamefromidAlt("organisation","prj_organisation","id=$srch_org_id");

        if(isset($_GET['srch_org_id'])&&$_GET['srch_org_id']!=""){
            $msg= "Displaying Data Of : ($organisation2)";
        }
        else{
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

