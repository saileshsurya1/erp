<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
 include "fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
?>

  
<?php
$filename="Cheque_request_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

			$enteredid=$_SESSION['ERP_SESS_ID'];
			$srch_org_id = $_GET['srch_org_id'];
            $date1 = $_GET['date1'];
            $date2 = $_GET['date2'];
            $type = $_REQUEST['type2'];

            if($type == "#all" ){
                if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `id` DESC");
                  }
                  else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                  {  
                      
                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `id` DESC");
  
                  }
                  else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2'  ORDER BY `id` DESC");
                  }
                  else{
                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` ORDER BY `id` DESC");

                  }
    
                  $lineData = array("#","Sanction Id","Letter No.","Financial Inst Name","Branch","Fin Inst Type","Organisation","Sanc Amt","Date of Sanc","Date of Exp","Status");
              
              
              fputcsv($file,$lineData);
               
                  $i=1;      
                  while($fetch=mysqli_fetch_object($result))
                  {    
                              $a = $fetch->sanc_id;
                              $b=$fetch->letter_no;
                                if ($fetch->fin_inst_type == 'Bank') {
                                    $bnkid = $fetch->bank_nbfc_id;
                                    $bnkqr = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$bnkid' AND `status`='1'");
                                    $fthbnk = mysqli_fetch_object($bnkqr);
                                    $bank= $fthbnk->bankname;
                                } else {
                                    $nbfcid = $fetch->bank_nbfc_id;
                                    $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                    $fthnbfc = mysqli_fetch_object($nbfcqr);
                                    $bank= $fthnbfc->nbfcname;
                                } 
                              $c=$bank;
                              $d=$fetch->branch_name;
                              $e=$fetch->fin_inst_type;

                              $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                              $fthorg = mysqli_fetch_object($nbfcqr);
                              $org= $fthorg->organisation;
                              
                              $f=$org;

                               if($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0){
                                $status= "Waiting For Approval";
                                } elseif ($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0) {
                                $status= "First Stage(Approve)";
                                }
                                elseif($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 3 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0)
                                {
                                $status= "First Stage(Recheck)";
                                }
                                elseif ($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 5 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0) {
                                $status= "First Stage(Cancel)";
                                }
                                elseif ($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 2 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0) {
                                $status= "Second Stage(Approve)";
                                }
                                elseif($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 4 && $fetch->scndstg_cancl == 0){
                                $status= "Second Stage(Recheck)";
                                }
                                elseif($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 6){
                                $status= "Second Stage(Cancel)";
                                }
                            
                                $g=$fetch->sanc_amt;
                                $h=$fetch->do_sanc;
                                $k=$fetch->do_exp;
                                $j=$status;
              
                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$k,$j);
                                
              
                  fputcsv($file,$lineData); 
                  $i++; 
                          }

                }
                if($type == "#pending" ){

                    if($_SESSION['ERP_SESS_ID']=='43'){
                        if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                    
                          $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' 
                          AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                        }
                        else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                        {  
                            
                          $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' 
                          AND fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `sanc_id` ASC");
        
                        }
                        else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                          $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' 
                           AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                        }
                        else{
                          $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' ORDER BY `sanc_id` ASC");
    
                        }
                       }
                       else if ($_SESSION['ERP_SESS_ID']=='8') {
                        if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                    
                          $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1'
                           AND '$date2' ORDER BY `sanc_id` ASC");
                        }
                        else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                        {  
                          $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' AND fin_loan_sanction.org_id=".$srch_org_id."  ORDER BY `sanc_id` ASC");
        
                        }
                        else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                          $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1'
                           AND '$date2' ORDER BY `sanc_id` ASC");
                        }
                        else{
                          $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' ORDER BY `sanc_id` ASC");
    
                        }
                       }
        
                      $lineData = array("#","Sanction Id","Letter No.","Financial Inst Name","Branch","Fin Inst Type","Organisation","Sanc Amt","Date of Sanc","Date of Exp","Status");
                  
                  
                  fputcsv($file,$lineData);
                   
                      $i=1;      
                      while($fetch=mysqli_fetch_object($result))
                      {    
                                  $a = $fetch->sanc_id;
                                  $b=$fetch->letter_no;
                                    if ($fetch->fin_inst_type == 'Bank') {
                                        $bnkid = $fetch->bank_nbfc_id;
                                        $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid' AND `status`='1'");
                                        $fthbnk = mysqli_fetch_object($bnkqr);
                                        $bank= $fthbnk->bnkname;
                                    } else {
                                        $nbfcid = $fetch->bank_nbfc_id;
                                        $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                        $fthnbfc = mysqli_fetch_object($nbfcqr);
                                        $bank= $fthnbfc->nbfcname;
                                    }
                                  $c=$bank;
                                  $d=$fetch->branch_name;
                                  $e=$fetch->fin_inst_type;
                                  $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                  $fthorg = mysqli_fetch_object($nbfcqr);
                                  $org= $fthorg->organisation;
                                  
                                  $f=$org;
                                  $status= "Pending";
                                    
                                
                                    $g=$fetch->sanc_amt;
                                    $h=$fetch->do_sanc;
                                    $k=$fetch->do_exp;
                                    $j=$status;
                  
                                    $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$k,$j);
                                    
                  
                      fputcsv($file,$lineData); 
                      $i++; 
                              }
    
                    }
                    if($type == "#recheck" ){

                        if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        
                            $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' AND `scndstg_rechk`='4' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                          }
                          else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                          {  
                            $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' AND `scndstg_rechk`='4' AND fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `sanc_id` ASC");  
                        
          
                          }
                          else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                            $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' AND `scndstg_rechk`='4' AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                          }
                          else{
                            $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' AND `scndstg_rechk`='4' ORDER BY `sanc_id` ASC");
      
                          }
            
                          $lineData = array("#","Sanction Id","Letter No.","Financial Inst Name","Branch","Fin Inst Type","Organisation","Sanc Amt","Date of Sanc","Date of Exp","Status");
                      
                      
                      fputcsv($file,$lineData);
                       
                          $i=1;      
                          while($fetch=mysqli_fetch_object($result))
                          {    
                                      $a = $fetch->sanc_id;
                                      $b=$fetch->letter_no;
                                        if ($fetch->fin_inst_type == 'Bank') {
                                            $bnkid = $fetch->bank_nbfc_id;
                                            $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid' AND `status`='1'");
                                            $fthbnk = mysqli_fetch_object($bnkqr);
                                            $bank= $fthbnk->bnkname;
                                        } else {
                                            $nbfcid = $fetch->bank_nbfc_id;
                                            $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                            $fthnbfc = mysqli_fetch_object($nbfcqr);
                                            $bank= $fthnbfc->nbfcname;
                                        }
                                      $c=$bank;
                                      $d=$fetch->branch_name;
                                      $e=$fetch->fin_inst_type;
        
                                      $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                      $fthorg = mysqli_fetch_object($nbfcqr);
                                      $org= $fthorg->organisation;
                                      
                                      $f=$org;
        
                                      $status= "Recheck";
                                    
                                        $g=$fetch->sanc_amt;
                                        $h=$fetch->do_sanc;
                                        $k=$fetch->do_exp;
                                        $j=$status;
                      
                                        $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$k,$j);
                                        
                      
                          fputcsv($file,$lineData); 
                          $i++; 
                                  }
        
                        }
                        if($type == "#live" ){

                            if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        
            
                                $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                                }
                                else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                                {  
                                
                                $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' AND fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `sanc_id` ASC");
                            
                
                                }
                                else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                                $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                                }
                                else{
                                $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' ORDER BY `sanc_id` ASC");
            
                                }
                
                              $lineData = array("#","Sanction Id","Letter No.","Financial Inst Name","Branch","Fin Inst Type","Organisation","Sanc Amt","Date of Sanc","Date of Exp","Status");
                          
                          
                          fputcsv($file,$lineData);
                           
                              $i=1;      
                              while($fetch=mysqli_fetch_object($result))
                              {    
                                          $a = $fetch->sanc_id;
                                          $b=$fetch->letter_no;
                                            if ($fetch->fin_inst_type == 'Bank') {
                                                $bnkid = $fetch->bank_nbfc_id;
                                                $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid' AND `status`='1'");
                                                $fthbnk = mysqli_fetch_object($bnkqr);
                                                $bank= $fthbnk->bnkname;
                                            } else {
                                                $nbfcid = $fetch->bank_nbfc_id;
                                                $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                                $fthnbfc = mysqli_fetch_object($nbfcqr);
                                                $bank= $fthnbfc->nbfcname;
                                            }
                                          $c=$bank;
                                          $d=$fetch->branch_name;
                                          $e=$fetch->fin_inst_type;
            
                                          $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                          $fthorg = mysqli_fetch_object($nbfcqr);
                                          $org= $fthorg->organisation;
                                          
                                          $f=$org;
            
                                          $status= "Approved";
                                        
                                            $g=$fetch->sanc_amt;
                                            $h=$fetch->do_sanc;
                                            $k=$fetch->do_exp;
                                            $j=$status;
                          
                                            $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$k,$j);
                                            
                          
                              fputcsv($file,$lineData); 
                              $i++; 
                                      }
            
                            }
                            if($type == "#closed" ){

                                if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                    
                                  }
                                  else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                                  {  
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' AND fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `sanc_id` ASC");
                                   }
                                  else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                                
                                  }
                                  else{
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' ORDER BY `sanc_id` ASC");
              
                                  }
                    
                                  $lineData = array("#","Sanction Id","Letter No.","Financial Inst Name","Branch","Fin Inst Type","Organisation","Sanc Amt","Date of Sanc","Date of Exp","Status");
                              
                              
                              fputcsv($file,$lineData);
                               
                                  $i=1;      
                                  while($fetch=mysqli_fetch_object($result))
                                  {    
                                              $a = $fetch->sanc_id;
                                              $b=$fetch->letter_no;
                                                if ($fetch->fin_inst_type == 'Bank') {
                                                    $bnkid = $fetch->bank_nbfc_id;
                                                    $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid' AND `status`='1'");
                                                    $fthbnk = mysqli_fetch_object($bnkqr);
                                                    $bank= $fthbnk->bnkname;
                                                } else {
                                                    $nbfcid = $fetch->bank_nbfc_id;
                                                    $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                                    $fthnbfc = mysqli_fetch_object($nbfcqr);
                                                    $bank= $fthnbfc->nbfcname;
                                                }
                                              $c=$bank;
                                              $d=$fetch->branch_name;
                                              $e=$fetch->fin_inst_type;
                
                                              $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                              $fthorg = mysqli_fetch_object($nbfcqr);
                                              $org= $fthorg->organisation;
                                              
                                              $f=$org;
                
                                              $status= "Closed";
                                            
                                                $g=$fetch->sanc_amt;
                                                $h=$fetch->do_sanc;
                                                $k=$fetch->do_exp;
                                                $j=$status;
                              
                                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$k,$j);
                                                
                              
                                  fputcsv($file,$lineData); 
                                  $i++; 
                                          }
                
                                }
            
           
    fclose($file);
	header("Content-Description: File Transfer");
	header("Content-Disposition: attachment; filename=".$filename);
    $srch_org_id = $_GET['srch_org_id'];
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
    //echo $srch_org_id;exit;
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

