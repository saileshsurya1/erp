<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
 include "fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
?>

  
<?php
$filename="fd_register_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

			$enteredid=$_SESSION['ERP_SESS_ID'];
      $tdatel= date('Y-m-d');
      $status = $_GET['status'];
      $srch_org_id = $_GET['srch_org_id'];
      $state_id = $_GET['state_id'];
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
      $dtstmt="AND DATE(x.fd_date) BETWEEN '$date1' AND '$date2'";

      if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
        $srch_org_id=$_GET['srch_org_id'];
        $orgstmt=" x.orgnist=".$srch_org_id."";
      }else $orgstmt="1=1";
      
      if(isset($_GET['state_id']) && $_GET['state_id']!=''){
        $state_id=$_GET['state_id'];
        $statesrch="AND B.state=".$state_id."";
      }else $statesrch="AND 1=1";

          
          $query = mysqli_query($con, "SELECT x.*,Org.organisation,D.sname,C.isuedto FROM `fin_fddtls` x 
          LEFT JOIN prj_organisation Org ON x.orgnist = Org.id
          LEFT JOIN fin_fd_useddetail B ON x.id = B.fd_id
          LEFT JOIN prj_state D ON B.state = D.id
          LEFT JOIN fin_bgdtls C ON B.security_no = C.bgdoc_no
          WHERE $orgstmt $statesrch $dtstmt
          ORDER BY x.`id` DESC");


                  $lineData = array("#","Organisation","Bank Name","Bank Ac Number","FD Number","FD Amount","Line(Y/N)","Line Issued In Fav. Of","FD Date","Expiry/Renewal Date","Rate of Interest","Tenure(days)","Raised By","Status");
              
              
              fputcsv($file,$lineData);
               
                  $i=1;      
                  while($fetch=mysqli_fetch_object($query))
                  {    
                          $date1=date_create(date("Y-m-d"));
                          $date2=date_create($fetch->fdexpr_date);
                          $diff=date_diff($date1,$date2);
                          $expirediff=$diff->format("%R%a");
                          $finstatus=$fetch->status;
                          //echo $expirediff;
                          $diffrencedate=$fetch->fdexpr_date < $expirediff;
                              if(isset($_GET['status']) && $_GET['status']== "Live" ) {

                                if($expirediff >= 0 && $fetch->status != 7 && $fetch->status != 6 && $fetch->status != 5){
                        

                                $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                $fetchemp = mysqli_fetch_object($sqlrby);

                                  $a = $fetch->organisation;
                                  $b = $fetch->fd_banknm;
                                  $c = $fetch->accntno;
                                  $d = $fetch->fd_no;
                                  $e = $fetch->fd_amt;
                                  $f =$fetch->fd_lien;
                                  $g = $fetch->isuedto;
                                  $h = $fetch->fd_date;
                                  $j= $fetch->fdexpr_date;
                                  $k= $fetch->fb_rateint;
                                  $l=$fetch->fd_days;
                                  $m=$fetchemp->fullname;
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
                                  if($finstatus == 10){
                                    $st= "Live";
                                  }
                                  $n="LIVE";
                          $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$j,$k,$l,$m,$n);

                          fputcsv($file,$lineData); 
                                
                          $i++; 
                            }
                          }
                          if(isset($_GET['status']) && $_GET['status']== "Expired" ) {

                            if($expirediff < 0 && $fetch->status != 7 && $fetch->status != 6 && $fetch->status != 5){

                            $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                            $fetchemp = mysqli_fetch_object($sqlrby);

                              $a = $fetch->organisation;
                              $b = $fetch->fd_banknm;
                              $c = $fetch->accntno;
                              $d = $fetch->fd_no;
                              $e = $fetch->fd_amt;
                              $f =$fetch->fd_lien;
                              $g = $fetch->isuedto;
                              $h = $fetch->fd_date;
                              $j= $fetch->fdexpr_date;
                              $k= $fetch->fb_rateint;
                              $l=$fetch->fd_days;
                              $m=$fetchemp->fullname;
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
                              if($finstatus == 10){
                                $st= "Expired";
                              }
                              $n="Expired";
                      $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$j,$k,$l,$m,$n);

                      fputcsv($file,$lineData); 
                            
                      $i++; 
                        }
                      }
                      if(isset($_GET['status']) && $_GET['status']== "Cancelled" ) {

                        if($fetch->status == 6 || $fetch->status == 7){

                        $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                        $fetchemp = mysqli_fetch_object($sqlrby);

                          $a = $fetch->organisation;
                          $b = $fetch->fd_banknm;
                          $c = $fetch->accntno;
                          $d = $fetch->fd_no;
                          $e = $fetch->fd_amt;
                          $f =$fetch->fd_lien;
                          $g = $fetch->isuedto;
                          $h = $fetch->fd_date;
                          $j= $fetch->fdexpr_date;
                          $k= $fetch->fb_rateint;
                          $l=$fetch->fd_days;
                          $m=$fetchemp->fullname;
                          $n="Cancelled";
                  $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$j,$k,$l,$m,$n);

                  fputcsv($file,$lineData); 
                        
                  $i++; 
                    }
                  }
                    if(isset($_GET['status']) && $_GET['status']== "Encashed" ) {

                      if($fetch->status == 5){

                      $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                      $fetchemp = mysqli_fetch_object($sqlrby);

                        $a = $fetch->organisation;
                        $b = $fetch->fd_banknm;
                        $c = $fetch->accntno;
                        $d = $fetch->fd_no;
                        $e = $fetch->fd_amt;
                        $f =$fetch->fd_lien;
                        $g = $fetch->isuedto;
                        $h = $fetch->fd_date;
                        $j= $fetch->fdexpr_date;
                        $k= $fetch->fb_rateint;
                        $l=$fetch->fd_days;
                        $m=$fetchemp->fullname;
                        $n="Encashed";
                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$j,$k,$l,$m,$n);

                fputcsv($file,$lineData); 
                      
                $i++; 
                  }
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

