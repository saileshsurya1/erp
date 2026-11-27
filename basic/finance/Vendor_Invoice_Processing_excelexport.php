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
$filename="Vendor_Invoice_Processing_report".date("Y-m-d").".csv";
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
     $dtstmt="AND DATE(a.userdt) BETWEEN '$date1' AND '$date2'";
 }
 else{
     $date1=$bf1year;
     $date2=$edt;	
     $dtstmt="AND 1=1";
 }   

    
                $lineData = array("#","Vendor","Invoice No","Invoice Date","Organisation","Initial","Commercial","Finance","Status");
             
              
              fputcsv($file,$lineData);

                if($type == "Pending"){
                    if($empids == '74' || $empids == '72' || $empids == '536' || $empids == '611') {
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='1' $dtstmt $orgstmt1 AND is_cancel=0 ORDER BY a.id DESC"); 
                            $i=1;      
                            while($fet=mysqli_fetch_object($result))
                            { 
                                $idm = $fet->id;
                                $refno = $fet->refno;
                                $enterby = $fet->enterby;
                                $cdt = $fet->cdt;
                                $empcode = $fet->empcode;
                                $invtype = $fet->invtype;
                                $invno = $fet->invno;
                                $cinvno = $fet->cinvno;
                                $is_cancel = $fet->is_cancel;
                                if($is_cancel==1)$invno=$cinvno;
                                $userdt = $fet->userdt;
                                $vendornm = $fet->vendornm;
                                $projnm = $fet->projnm;
                                $joborder = $fet->joborder;
                                $organisation = $fet->organisation;
                                $org = $fet->org;
                                $uniqid = $fet->uniqid;
                                $status = $fet->status;
                                $chkstat = $fet->chkstat;

                                if($chkstat =="1")$stmsg="Pending";
                                else if($chkstat == "2")$stmsg="Commerce Approved";
                                else if($chkstat == "3")$stmsg="Approved";
                                else if($chkstat == "4")$stmsg="Recheck Request";

                                $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);

                                $a=$vndr;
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
                    }else if($empids == '18' || $empids == '13'){ 
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='2' $dtstmt $orgstmt1 AND is_cancel=0 ORDER BY a.id DESC"); 
                        $i=1; 
                        while($fet=mysqli_fetch_object($result))
                            { 
                                $idr = $fet->id;
                                $refno = $fet->refno;
                                $enterby = $fet->enterby;
                                $cdt = $fet->cdt;
                                $empcode = $fet->empcode;
                                $invtype = $fet->invtype;
                                $invno = $fet->invno;
                                $userdt = $fet->userdt;
                                $vendornm = $fet->vendornm;
                                $projnm = $fet->projnm;
                                $joborder = $fet->joborder;
                                $org = $fet->org;
                                $uniqid = $fet->uniqid;
                                $status = $fet->status;
                                $descp_commer = $fet->descp_commer;
                                $modify_dt_commer = $fet->modify_dt_commer;
                                $chkstat = $fet->chkstat;
    
                                if($chkstat =="1")$stmsg="Pending";
                                else if($chkstat == "2")$stmsg="Commerce Approved";
                                else if($chkstat == "3")$stmsg="Approved";
                                else if($chkstat == "4")$stmsg="Recheck Request";

                                $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);	

                                $results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
                                while($fets=mysqli_fetch_object($results)){ $supplier_name = $fets->supplier_name; }

                                $a=$vndr;
                                $b=$invno;
                                $c=date('d-m-Y', strtotime($userdt));
                                $d=ucwords(strtolower($organisation));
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
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE (a.status='2' OR a.status='3' OR a.is_cancel=1) $dtstmt $orgstmt2 ORDER BY a.id DESC");

                            $i=1;      
                            while($fet=mysqli_fetch_object($result))
                            { 
                            $idg = $fet->id;
                            $refno = $fet->refno;
                            $enterby = $fet->enterby;
                            $cdt = $fet->cdt;
                            $empcode = $fet->empcode;
                            $invtype = $fet->invtype;
                            $invno = $fet->invno;
                            $cinvno = $fet->cinvno;
                            $userdt = $fet->userdt;
                            $vendornm = $fet->vendornm;
                            $projnm = $fet->projnm;
                            $joborder = $fet->joborder;
                            $org = $fet->org;
                            $uniqid = $fet->uniqid;
                            $status = $fet->status;
                            $descp_commer = $fet->descp_commer;
                            $modify_dt_commer = $fet->modify_dt_commer;
                            $modify_dt_financ = $fet->modify_dt_financ;
                            $chkstat = $fet->chkstat;
                            $is_cancel = $fet->is_cancel;
                            $organisation = $fet->organisation;

                            if($is_cancel ==1){
                                $invno=$cinvno;
                                $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                                $stmsg="Cancelled";
                            }else if($chkstat =="1")$stmsg="Pending";
                            else if($chkstat == "2")$stmsg="Commerce Approved";
                            else if($chkstat == "3")$stmsg="Approved";
                            else if($chkstat == "4")$stmsg="Recheck Request";

                            //=====updated======================
                            if ($modify_dt_financ!=NULL && $modify_dt_financ!='' && $modify_dt_financ!='0000-00-00') {
                                $mydate = date('d-m-Y', strtotime($modify_dt_financ));
                            } else {
                                $mydate = '';
                            }
                            if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                                $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                            } else {
                                $modify_dt_commer = '';
                            }
                            //=====updated======================

                            $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);	


                                $a=$vndr;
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
                        $result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE (status='3' OR is_cancel=1) $dtstmt $orgstmt1 ORDER BY id DESC");  
                        $i=1;      
                            while($fet=mysqli_fetch_object($result))
                            { 
                                $idp = $fet->id;
                            $refno = $fet->refno;
                            $enterby = $fet->enterby;
                            $cdt = $fet->cdt;
                            $empcode = $fet->empcode;
                            $invtype = $fet->invtype;
                            $invno = $fet->invno;
                            $cinvno = $fet->cinvno;
                            $userdt = $fet->userdt;
                            $vendornm = $fet->vendornm;
                            $projnm = $fet->projnm;
                            $joborder = $fet->joborder;
                            $org = $fet->org;
                            $uniqid = $fet->uniqid;
                            $status = $fet->status;
                            $descp_commer = $fet->descp_commer;
                            $modify_dt_commer = $fet->modify_dt_commer;
                            $modify_dt_financ = $fet->modify_dt_financ;
                            $chkstat = $fet->chkstat;
                            $is_cancel = $fet->is_cancel;

                            if($is_cancel ==1){
                                $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                                $invno=$cinvno;
                                $stmsg="Cancelled";
                            }else if($chkstat =="1")$stmsg="Pending";
                            else if($chkstat == "2")$stmsg="Commerce Approved";
                            else if($chkstat == "3")$stmsg="Approved";
                            else if($chkstat == "4")$stmsg="Recheck Request";

                            $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);

                            //=====updated======================
                            if ($modify_dt_financ!=NULL && $modify_dt_financ!='' && $modify_dt_financ!='0000-00-00') {
                                $modify_dt_financ = date('d-m-Y', strtotime($modify_dt_financ));
                            } else {
                                $modify_dt_financ = '';
                            }
                            if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                                $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                            } else {
                                $modify_dt_commer = '';
                            }

                                $a=$vndr;
                                $b=$invno;
                                $c=date('d-m-Y', strtotime($userdt));
                                $d=ucwords(strtolower($organisation));
                                $e=date('d-m-Y', strtotime($cdt));
                                $f=$modify_dt_commer;
                                $g=$modify_dt_financ;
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
    $srch_org_id = $_GET['srch_org_id'];
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
    $org = mysqli_query($con,"SELECT x.`organisation` FROM `prj_organisation` x WHERE x.`id` = '$srch_org_id'");
    $orgname = mysqli_fetch_object($org);

        if(isset($_GET['srch_org_id'])&&$_GET['date1']==""&&$_GET['date2']=="" )
         {$msg= "Displaying Data Of :  ($orgname->organisation)";} 
        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['srch_org_id']=="" ) 
        {
          $msg= "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['srch_org_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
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

