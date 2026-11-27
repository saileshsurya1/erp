<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
 include "fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
?>

  
<?php
$filename="bg_register_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

			$enteredid=$_SESSION['ERP_SESS_ID'];
      $tdatel= date('Y-m-d');
                  
                  $srch_org_id = $_GET['srch_org_id'];
                  $state_id = $_GET['state_id'];
                  $status = $_GET['status'];
                  //echo $srch_org_id;exit;
                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                  $date2 = date("Y-m-d", strtotime($_GET['date2']));    
                  $edt = date('Y-m-d');
                  $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));

                  if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                    //echo "hii";exit;
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                  }else{
                    $date1=$bf1year;
                    $date2=$edt;	
                  }
                  $dtstmt="AND DATE(A.bgd_dt) BETWEEN '$date1' AND '$date2'";

                  if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
                    $srch_org_id=$_GET['srch_org_id'];
                    $orgstmt=" A.orgnstion=".$srch_org_id."";
                  }else $orgstmt="1=1";
                  
                  if(isset($_GET['state_id']) && $_GET['state_id']!=''){
                    $state_id=$_GET['state_id'];
                    $statesrch="AND A.state_bg=".$state_id."";
                  }else $statesrch="AND 1=1";

                  $tdatel= date('Y-m-d');

                     $query = mysqli_query($con, "SELECT A.*,B.amount_used as amountused,C.fd_no as fdnumber,D.canceldt as canceldate
                     FROM fin_bgdtls A
                     LEFT JOIN fin_bgapndtls B ON A.id = B.bg_id
                     LEFT JOIN fin_fddtls C ON B.document_number = C.id
                     LEFT JOIN fin_emdgregister_status D ON A.id = D.emd_id
                     LEFT JOIN prj_organisation Org ON A.orgnstion = Org.id
                     WHERE $orgstmt $statesrch $dtstmt 
                     ORDER BY A.id DESC");


                $lineData = array("#","Organisation","Issued To","State","Type","Bg Amount","FD Amount Against BG","Claim Expire Date","Purpose","BG Number","FD Number Against BG","Bank Name","Prepare Date","Expired Date","Cancel Date","Prepared By","Dept.","Status");
              
              
              fputcsv($file,$lineData);
               
                  $i=1;      
                  while($fetch=mysqli_fetch_object($query))
                  {    
                    $date1=date_create(date("Y-m-d"));
                    $date2=date_create($fetch->bgexpr_dt);
                    $diff=date_diff($date1,$date2);
                    $expirediff=$diff->format("%R%a");
                    $diffrencedate=$fetch->bgexpr_dt < $expirediff;
                    $finstatus=$fetch->status;   
                          //echo $expirediff;

                              if(isset($_GET['status']) && $_GET['status']== "Live" ) {

                                if($expirediff >= 0){
                        

                                $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                $ftporg= mysqli_fetch_object($orgp);
                                $bds=$fetch->state_bg;
                                $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                $fetchst = mysqli_fetch_object($sqry);
                                $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                $fetche= mysqli_fetch_object($emps);

                                $a = $ftporg->organisation;
                                $b = $fetch->isuedto;
                                $c = $fetchst->sname;
                                $d = "BG";
                                $e = $fetch->bg_amnt;
                                $f =$fetch->amountused;
                                if($fetch->bgclaim_dt == "0000-00-00"){
                                  $r= "";
                                }else{
                                  $r= $fetch->bgclaim_dt;
                                }
                                $g = $fetch->purpose_bg;
                                $h = $fetch->bgdoc_no;
                                $j= $fetch->fdnumber;
                                $k= $fetch->bg_bnknm;
                                $l=$fetch->bgd_dt;
                                $m=$fetch->bgexpr_dt;
                                $n=$fetch->canceldate;
                                $o=$fetche->fullname;
                                $p=$fetch->dept_bg;
                                if($finstatus == 0){
                                  $st= "Inactive";
                                }
                                if($finstatus == 1){
                                  $st= "1st Approve";
                                }
                                if($finstatus == 2){
                                  $st= "2nd Approve";
                                }
                                if($finstatus == 3){
                                  $st= "Used";
                                }
                                if($finstatus == 4){
                                  $st= "Return";
                                }
                                if($finstatus == 5){
                                  $st= "Enchashed";
                                }
                                if($finstatus == 6){
                                  $st= "1st Cancel";
                                }
                                if($finstatus == 7){
                                  $st= "2nd Cancel";
                                }
                                if($finstatus == 8){
                                  $st= "Recheck";
                                }
                                if($finstatus == 9){
                                  $st= "2nd Recheck";
                                }
                                $q="LIVE";
                                
                                
                          $lineData = array($i,$a,$b,$c,$d,$e,$f,$r,$g,$h,$j,$k,$l,$m,$n,$o,$p,$q);

                          fputcsv($file,$lineData); 
                                
                          $i++; 
                            }
                          }
                          if(isset($_GET['status']) && $_GET['status']== "Expired" ) {

                            if($expirediff < 0){

                              $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                              $ftporg= mysqli_fetch_object($orgp);
                              $bds=$fetch->state_bg;
                              $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                              $fetchst = mysqli_fetch_object($sqry);
                              $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                              $fetche= mysqli_fetch_object($emps);

                              $a = $ftporg->organisation;
                              $b = $fetch->isuedto;
                              $c = $fetchst->sname;
                              $d = "BG";
                              $e = $fetch->bg_amnt;
                              $f =$fetch->amountused;
                              if($fetch->bgclaim_dt == "0000-00-00"){
                                $r= "";
                              }else{
                                $r= $fetch->bgclaim_dt;
                              }
                              $g = $fetch->purpose_bg;
                              $h = $fetch->bgdoc_no;
                              $j= $fetch->fdnumber;
                              $k= $fetch->bg_bnknm;
                              $l=$fetch->bgd_dt;
                              $m=$fetch->bgexpr_dt;
                              $n=$fetch->canceldate;
                              $o=$fetche->fullname;
                              $p=$fetch->dept_bg;
                              if($finstatus == 0){
                                $st= "Inactive";
                              }
                              if($finstatus == 1){
                                $st= "1st Approve";
                              }
                              if($finstatus == 2){
                                $st= "2nd Approve";
                              }
                              if($finstatus == 3){
                                $st= "Used";
                              }
                              if($finstatus == 4){
                                $st= "Return";
                              }
                              if($finstatus == 5){
                                $st= "Enchashed";
                              }
                              if($finstatus == 6){
                                $st= "1st Cancel";
                              }
                              if($finstatus == 7){
                                $st= "2nd Cancel";
                              }
                              if($finstatus == 8){
                                $st= "Recheck";
                              }
                              if($finstatus == 9){
                                $st= "2nd Recheck";
                              }
                              $q="Expired";
                              
                              
                        $lineData = array($i,$a,$b,$c,$d,$e,$f,$r,$g,$h,$j,$k,$l,$m,$n,$o,$p,$q);

                      fputcsv($file,$lineData); 
                            
                      $i++; 
                        }
                      }
                      if(isset($_GET['status']) && $_GET['status']== "Cancelled" ) {

                        if($fetch->status == 6 || $fetch->status == 7){

                          $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                $ftporg= mysqli_fetch_object($orgp);
                                $bds=$fetch->state_bg;
                                $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                $fetchst = mysqli_fetch_object($sqry);
                                $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                $fetche= mysqli_fetch_object($emps);

                                $a = $ftporg->organisation;
                                $b = $fetch->isuedto;
                                $c = $fetchst->sname;
                                $d = "BG";
                                $e = $fetch->bg_amnt;
                                $f =$fetch->amountused;
                                if($fetch->bgclaim_dt == "0000-00-00"){
                                  $r= "";
                                }else{
                                  $r= $fetch->bgclaim_dt;
                                }
                                $g = $fetch->purpose_bg;
                                $h = $fetch->bgdoc_no;
                                $j= $fetch->fdnumber;
                                $k= $fetch->bg_bnknm;
                                $l=$fetch->bgd_dt;
                                $m=$fetch->bgexpr_dt;
                                $n=$fetch->canceldate;
                                $o=$fetche->fullname;
                                $p=$fetch->dept_bg;
                                $q="Cancelled";
                                
                                
                          $lineData = array($i,$a,$b,$c,$d,$e,$f,$r,$g,$h,$j,$k,$l,$m,$n,$o,$p,$q);

                  fputcsv($file,$lineData); 
                        
                  $i++; 
                    }
                  }
                    if(isset($_GET['status']) && $_GET['status']== "Encashed" ) {

                      if($fetch->status == 5){

                        $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                $ftporg= mysqli_fetch_object($orgp);
                                $bds=$fetch->state_bg;
                                $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                $fetchst = mysqli_fetch_object($sqry);
                                $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                $fetche= mysqli_fetch_object($emps);

                                $a = $ftporg->organisation;
                                $b = $fetch->isuedto;
                                $c = $fetchst->sname;
                                $d = "BG";
                                $e = $fetch->bg_amnt;
                                $f =$fetch->amountused;
                                if($fetch->bgclaim_dt == "0000-00-00"){
                                  $r= "";
                                }else{
                                  $r= $fetch->bgclaim_dt;
                                }
                                $g = $fetch->purpose_bg;
                                $h = $fetch->bgdoc_no;
                                $j= $fetch->fdnumber;
                                $k= $fetch->bg_bnknm;
                                $l=$fetch->bgd_dt;
                                $m=$fetch->bgexpr_dt;
                                $n=$fetch->canceldate;
                                $o=$fetche->fullname;
                                $p=$fetch->dept_bg;
                                $q="Encashed";
                                
                                
                          $lineData = array($i,$a,$b,$c,$d,$e,$f,$r,$g,$h,$j,$k,$l,$m,$n,$o,$p,$q);

                fputcsv($file,$lineData); 
                      
                $i++; 
                  }
                }
                if(isset($_GET['status']) && $_GET['status']== "ALL" ) {


                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                            $ftporg= mysqli_fetch_object($orgp);
                            $bds=$fetch->state_bg;
                            $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                            $fetchst = mysqli_fetch_object($sqry);
                            $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                            $fetche= mysqli_fetch_object($emps);

                            $a = $ftporg->organisation;
                            $b = $fetch->isuedto;
                            $c = $fetchst->sname;
                            $d = "BG";
                            $e = $fetch->bg_amnt;
                            $f =$fetch->amountused;
                            if($fetch->bgclaim_dt == "0000-00-00"){
                              $r= "";
                            }else{
                              $r= $fetch->bgclaim_dt;
                            }
                            $g = $fetch->purpose_bg;
                            $h = $fetch->bgdoc_no;
                            $j= $fetch->fdnumber;
                            $k= $fetch->bg_bnknm;
                            $l=$fetch->bgd_dt;
                            $m=$fetch->bgexpr_dt;
                            $n=$fetch->canceldate;
                            $o=$fetche->fullname;
                            $p=$fetch->dept_bg;
                            if($finstatus == 0){
                              $st= "Inactive";
                            }
                            if($finstatus == 1){
                              $st= "1st Approve";
                            }
                            if($finstatus == 2){
                              $st= "2nd Approve";
                            }
                            if($finstatus == 3){
                              $st= "Used";
                            }
                            if($finstatus == 4){
                              $st= "Return";
                            }
                            if($finstatus == 5){
                              $st= "Enchashed";
                            }
                            if($finstatus == 6){
                              $st= "1st Cancel";
                            }
                            if($finstatus == 7){
                              $st= "2nd Cancel";
                            }
                            if($finstatus == 8){
                              $st= "Recheck";
                            }
                            if($finstatus == 9){
                              $st= "2nd Recheck";
                            }
                            $q=$st;
                            
                            
                      $lineData = array($i,$a,$b,$c,$d,$e,$f,$r,$g,$h,$j,$k,$l,$m,$n,$o,$p,$q);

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

