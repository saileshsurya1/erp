<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
 require_once('function.php'); ?>
<?php
 include "fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
?>

  
<?php
$filename="Transport_Invoice_Processing_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

$vl = '';
 $orgns = $_REQUEST['vl'];

 $orgid=$_GET['orgid'];
 //echo $orgid;exit;
 $type = $_GET['type'];
 //echo $type;exit;
 $to_dt = $_GET['to_dt']; 
 $from_dt = $_GET['from_dt'];


 $empids = $_SESSION['ERP_SESS_ID'];
 $edt = date('Y-m-d');

  if($orgid ==""){
      $orgstmt1="";
      $orgstmt2="";
  }else{
      $orgstmt1="AND org=$orgid";
      $orgstmt2="AND a.org=$orgid";
  }
 
  $date1 = date("Y-m-d", strtotime($_GET['date1']));
  $date2 = date("Y-m-d", strtotime($_GET['date2']));  
  $edt = date('Y-m-d');
  $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));

  if(isset($_GET['date1']) && $_GET['date1'] !='' && isset($_GET['date2']) && $_GET['date2'] !=''){
      $date1=$_GET['date1'];
      $date2=$_GET['date2'];
      $dtstmt="AND DATE(a.userdate) BETWEEN '$date1' AND '$date2'";
  }
  else{
      $date1=$bf1year;
      $date2=$edt;	
      $dtstmt="AND 1=1";
  }   

    
                           
              fputcsv($file,$lineData);

                if($type == "Pending"){
                    if($empids == '74' || $empids == '72' || $empids == '536' || $empids == '611') {
                        $lineData = array("#","Transporter","Invoice No","Invoice Date","Organisation","Initial","Commercial","Finance","Status");
                        fputcsv($file,$lineData);
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM transport_entry a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='1' $dtstmt $orgstmt1 AND a.is_cancel=0 ORDER BY a.id DESC"); 
                            $i=1;      
                            while($fet=mysqli_fetch_object($result))
                            { 
                                  	
                                $idm = $fet->id;
                                $refno = $fet->refno;
                                $cdt = $fet->cdat;
                                $enterby = $fet->enterby;
                                $status = $fet->status;

                                $empcode = $fet->empcode;
                                $invtype = $fet->invtype;
                                $invno = $fet->invno;
                                $userdt = $fet->userdate;
                                $transporter = $fet->transporter;
                                $doc_path = $fet->doc_path;
                                $organisation = $fet->organisation;
                                $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);

                                if($status==1){
                                    $stmsg="Pending";
                                }


                                $a=$trns;
                                $b=$invno;
                                $c=date('d-m-Y', strtotime($userdt));
                                $d=ucwords(strtolower($organisation));
                                $e=date('d-m-Y', strtotime($cdt));
                                $f="";
                                $g="";
                                $h=$stmsg;
                                    
                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);

                                fputcsv($file,$lineData); 
                                $i++; 

                            }
                    }
                    else if($empids == '18' || $empids == '13'){ 
                        $lineData = array("#","Transporter Name","Challan No","Invoice Type","Invoice Date","Initial","Commercial","Finance","Status");
                        fputcsv($file,$lineData);
                        $result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='2' $dtstmt $orgstmt1 AND is_cancel=0");  
                        $i=1; 
                        while($fet=mysqli_fetch_object($result))
                            { 
                                $idr = $fet->id;
                                $refno = $fet->refno;
                                $cdt = $fet->cdat;
                                $enterby = $fet->enterby;
                                $status = $fet->status;
                            
                                $empcode = $fet->empcode;
                                $invtype = $fet->invtype;
                                $invno = $fet->invno;
                                $userdt = $fet->userdate;
                            
                                $transporter = $fet->transporter;
                                $doc_paths = $fet->doc_path;
                            
                                $descp_commer = $fet->descp_commr;
                                $modify_dt_commer = $fet->descp_commr_dt;
                                $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);
    
                                if($status==2){
                                    $stmsg="Commerce Approved"; 
                                }

                                $a=$trns;
                                $b=$invno;
                                $c=$invtype;
                                $d=date('d-m-Y', strtotime($userdt));
                                $e=date('d-m-Y', strtotime($cdt));
                                $f=date('d-m-Y', strtotime($modify_dt_commer));
                                $g="";
                                $h=$stmsg;
                                    
                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);
                                fputcsv($file,$lineData); 
                                $i++; 

                            }

                    }else{
                        echo "!!Only for Authorised Users !!";
                    }
                }
                if($type == "Complete"){
                    if($empids == '74' || $empids == '72' || $empids == '536' || $empids == '611'){
                        $lineData = array("#","Transporter","Invoice No","Invoice Date","Organisation","Initial","Commercial","Finance","Status");
                        fputcsv($file,$lineData);
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM transport_entry a LEFT JOIN prj_organisation b ON a.org=b.id WHERE (a.status='2' OR a.status='3' OR a.is_cancel=1) $dtstmt $orgstmt2 ORDER BY a.id DESC");

                            $i=1;      
                            while($fet=mysqli_fetch_object($result))
                            { 
                                $idg = $fet->id;
                                $refno = $fet->refno;
                                $cdt = $fet->cdat;
                                $enterby = $fet->enterby;
                                $empcode = $fet->empcode;
                                $invtype = $fet->invtype;
                                $invno = $fet->invno;
                                $userdt = $fet->userdate;
                                $status = $fet->status;
                                $transporter = $fet->transporter;
                                $organisation = $fet->organisation;
                                $descp_commer = $fet->descp_commr;
                                $modify_dt_commer = $fet->descp_commr_dt;
                                $descp_fin_dt = $fet->descp_fin_dt;

                                $is_cancel = $fet->is_cancel;
                                
                                if ($descp_fin_dt!=NULL && $descp_fin_dt!='' && $descp_fin_dt!='0000-00-00') {
                                    $mydate = date('d-m-Y', strtotime($descp_fin_dt));
                                } else {
                                    $mydate = '';
                                }
                                if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                                    $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                                } else {
                                    $modify_dt_commer = '';
                                }

                                $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);
                                if($status==1){
                                    $stmsg="Pending";
                                }

                                if($is_cancel==1){
                                    $$stmsg="Cancelled";
                                 } 
                                else if($status==3){ 
                                    $stmsg="Approved";
                                 } 
                                else if($status==2){ 
                                    $stmsg="Commerce Approved";
                                }
                      


                                $a=$trns;
                                $b=$invno;
                                $c=date('d-m-Y', strtotime($userdt));
                                $d=ucwords(strtolower($organisation));
                                $e=date('d-m-Y', strtotime($cdt));
                                $f=$modify_dt_commer;
                                $g=$mydate;
                                $h=$stmsg;
                                    
                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);
                                fputcsv($file,$lineData); 
                                $i++; 

                            }
                    }else if($empids == '18' || $empids == '13'){
                        $lineData = array("#","Transporter Name","Challan No","Invoice Type","Invoice Date","Initial","Commercial","Finance","Status");
                        fputcsv($file,$lineData);
                        $result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='3' $dtstmt $orgstmt1 OR is_cancel=1");   
                        $i=1;      
                            while($fet=mysqli_fetch_object($result))
                            { 
                                $idp = $fet->id;
                                $cdt = $fet->cdat;
                                $invtype = $fet->invtype;
                                $invno = $fet->invno;
                                $userdt = $fet->userdate;
                                $transporter = $fet->transporter;
                                $modify_dt_commer = $fet->descp_commr_dt;
                                $descp_fin_dt = $fet->descp_fin_dt;
                                $is_cancel = $fet->is_cancel;
                                $status = $fet->status;

                                $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);

                                //=====updated======================
                                if ($descp_fin_dt!=NULL && $descp_fin_dt!='' && $descp_fin_dt!='0000-00-00') {
                                    $descp_fin_dt = date('d-m-Y', strtotime($descp_fin_dt));
                                } else {
                                    $descp_fin_dt = '';
                                }
                                if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                                    $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                                } else {
                                    $modify_dt_commer = '';
                                }
                                if($is_cancel==1){
                                    $stmsg="Cancelled";
                                }
                                if($status==3){
                                    $stmsg="Approved";
                                }

                                $a=$trns;
                                $b=$invno;
                                $c=$invtype;
                                $d=date('d-m-Y', strtotime($userdt));
                                $e=date('d-m-Y', strtotime($cdt));
                                $f=date('d-m-Y', strtotime($modify_dt_commer));
                                $g=$descp_fin_dt;
                                $h=$stmsg;
                                    
                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);
                                fputcsv($file,$lineData); 
                                $i++; 

                            }

                    }else{
                        echo "!!Only for Authorised Users !!";
                    }

                }

                  
            
           
    fclose($file);
	header("Content-Description: File Transfer");
	header("Content-Disposition: attachment; filename=".$filename);
    $srch_org_id = $_GET['orgid'];
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
    $org = mysqli_query($con,"SELECT x.`organisation` FROM `prj_organisation` x WHERE x.`id` = '$srch_org_id'");
    $orgname = mysqli_fetch_object($org);

        if(isset($_GET['orgid'])&&$_GET['date1']==""&&$_GET['date2']=="" )
         {$msg= "Displaying Data Of :  ($orgname->organisation)";} 
        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['srch_org_id']=="" ) 
        {
          $msg= "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['orgid'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
          $msg= "Displaying Data Of :  ($orgname->organisation) From Date :($date1) To :($date2)";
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

