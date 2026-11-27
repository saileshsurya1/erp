<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
 include "fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
?>

  
<?php
$filename="Supplier_Invoice_Processing_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

        $orgid=$_GET['srch_org_id'];
        $to_dt = $_GET['date2'];  
        $from_dt = $_GET['date1'];
        $type = $_GET['type'];
        //echo $type;exit;
        


        $empids = $_SESSION['ERP_SESS_ID'];
        $edt = date('Y-m-d');
        
        if($orgid==""){
            $orgstmt1="";
            $orgstmt2="";
            $orgstmt3="";
        }else{
            $orgstmt1="AND org_id=$orgid";
            $orgstmt2="AND a.org_id=$orgid";
            $orgstmt3="AND b.org_id=$orgid";
        }
        $date1 = date("Y-m-d", strtotime($_GET['date1']));
        $date2 = date("Y-m-d", strtotime($_GET['date2']));  
        $edt = date('Y-m-d');
        $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));
    
        if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') {

            if(isset($_GET['date1']) && $_GET['date1'] !='' && isset($_GET['date2']) && $_GET['date2'] !=''){
                $date1=$_GET['date1'];
                $date2=$_GET['date2'];
                $dtstmt="AND DATE(a.invc_dte) BETWEEN '$date1' AND '$date2'";
            }
            else{
                $date1=$bf1year;
                $date2=$edt;	
                $dtstmt="AND 1=1";
            } 
          }else{
            if(isset($_GET['date1']) && $_GET['date1'] !='' && isset($_GET['date2']) && $_GET['date2'] !=''){
                $date1=$_GET['date1'];
                $date2=$_GET['date2'];
                $dtstmt="AND DATE(a.challan_dt) BETWEEN '$date1' AND '$date2'";
            }
            else{
                $date1=$bf1year;
                $date2=$edt;	
                $dtstmt="AND 1=1";
            } 
          } 

               if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') { 

                $lineData = array("#","Supplier","Invoice No","Invoice Date","Organisation","Initial","Commercial","Finance","Status");
               }else{
                $lineData = array("#","Supplier","Invoice No","Invoice Date","Invoice AMOUNT","Organisation","Initial","Commercial","Finance","Status");
               }
              
              fputcsv($file,$lineData);

                if($type == "Pending"){
                    if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') {
                        $qry ="SELECT x.*,y.inventory_name,z.supplier_name,a.invc_dte,a.dispatch_date, b.org_id as orgnstn, b.bill_addrss_id as billaddr, c.organisation FROM prj_mrn x,prj_inventory y,prj_supplier z,prj_dispatch a, prj_po_order b, prj_organisation c WHERE x.suplr_name_id = z.id AND x.godwn_id = y.id AND x.inv_no = a.inv_no AND a.ref_unq_id= b.unique_id $dtstmt $orgstmt3 AND b.org_id=c.id AND x.is_supplier_assign='0' AND x.is_cancel=0 AND x.mrn_status='3' AND x.status = '1' GROUP BY x.id ORDER BY x.id DESC";
                        $result=mysqli_query($con,$qry);
                            $i=1;      
                            while($fet=mysqli_fetch_object($result))
                            { 
                                $idm = $fet->id;
                                $supplier_name = $fet->supplier_name;
                                $challan_no = $fet->inv_no;
                                $challan_dt = $fet->invc_dte;
                                $chalandate=date('d-m-Y', strtotime($challan_dt));
                                $dispatch_dt = $fet->dispatch_date;
                                $unique_id = $fet->unique_id;
                                $mrn_dte = $fet->mrn_dte;
                                $organisation = $fet->organisation;
                                $stmsg="Pending";
                                $a=$supplier_name;
                                $b=$challan_no;
                                $c=$chalandate;
                                $d=ucwords(strtolower($organisation));
                                $e=date('d-m-Y', strtotime($mrn_dte));
                                $f="";
                                $g="";
                                $h=$stmsg;
                                    
                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);
                                fputcsv($file,$lineData); 
                                $i++; 

                            }
                    }else if($empids == '18'){
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id WHERE a.status='2' $dtstmt $orgstmt2 ORDER BY a.id DESC"); 
                        $i=1; 
                        while($fet=mysqli_fetch_object($result))
                            { 
                                $totalamt= "SELECT SUM(a.totl) as `total_amount` FROM fin_inv_proc_meterial a 
                                WHERE a.inv_supplier_id=$fet->id
                                ORDER BY a.id DESC";
                                $totalamtqry=mysqli_query($con,$totalamt); 
                                $totalamtsql=mysqli_fetch_object($totalamtqry);
                                $j = $totalamtsql->total_amount;

                                $ide = $fet->id;
                                $suplr_id = $fet->suplr_id;
                                $challan_no = $fet->challan_no;
                                $challan_dt = $fet->challan_dt;
                                $dispatch_dt = $fet->dispatch_dt;
                                $descp_commer_dt = $fet->descp_commer_dt;
                                $descp_finance_dt = $fet->descp_finance_dt;
                                $status = $fet->status;
                                $organisation = $fet->organisation;
                                $supplier_name = "";
                                $stmsg="Commerce Approved";

                                $results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
                                while($fets=mysqli_fetch_object($results)){ $supplier_name = $fets->supplier_name; }

                                $a=$supplier_name;
                                $b=$challan_no;
                                $c=date('d-m-Y', strtotime($challan_dt));
                                $d=ucwords(strtolower($organisation));
                                $e=date('d-m-Y', strtotime($dispatch_dt));
                                $f=date('d-m-Y', strtotime($descp_commer_dt));
                                $g="";
                                $h=$stmsg;
                                 if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') {    
                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);
                                 }else{
                                    $lineData = array($i,$a,$b,$c,$j,$d,$e,$f,$g,$h);
                                 }
                                fputcsv($file,$lineData); 
                                $i++; 

                            }

                    }else{
                        echo "!!Only for Authorised Users !!";
                    }
                }
                if($type == "Complete"){
                    if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') {
                        $result = mysqli_query($con,"SELECT a.*, b.organisation, c.supplier_name FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id LEFT JOIN prj_supplier c ON a.suplr_id=c.id WHERE (a.status='2' OR a.status='3') $dtstmt $orgstmt2 ORDER BY a.id DESC"); 
                            $i=1;      
                            while($fet=mysqli_fetch_object($result))
                            { 
                                $idq = $fet->id;
                                $suplr_id = $fet->suplr_id;
                                $challan_no = $fet->challan_no;
                                $challan_dt = $fet->challan_dt;
                                //$transit_ref_no = $fet->transit_ref_no;
                                $dispatch_dt = $fet->dispatch_dt;
                                $descp_commer_dt = $fet->descp_commer_dt;
                                $descp_finance_dt = $fet->descp_finance_dt;
                                $status = $fet->status;
                                $organisation = $fet->organisation;
                                $supplier_name = $fet->supplier_name;
                                if($status==2){
                                    $stsname="Commerce Approved";
                                }
                                if($status==3){
                                    $stsname="Approved";
                                }

                                $a=ucwords(strtolower($supplier_name));
                                $b=$challan_no;
                                $c=date('d-m-Y', strtotime($challan_dt));
                                $d=ucwords(strtolower($organisation));
                                $e=date('d-m-Y', strtotime($dispatch_dt));
                                $f=date('d-m-Y', strtotime($descp_commer_dt));
                                if ($descp_finance_dt != '0000-00-00' && $descp_finance_dt!=NULL && $descp_finance_dt!='') {
                                    $findate= date('d-m-Y', strtotime($descp_finance_dt));
                                    }else $findate= "";
                                $g=$findate;
                                $h=$stsname;
                                    
                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);
                                fputcsv($file,$lineData); 
                                $i++; 

                            }
                    }else if($empids == '18') {
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id WHERE a.status='3' $dtstmt $orgstmt2 ORDER BY a.descp_finance_dt DESC");
                        $i=1;      
                            while($fet=mysqli_fetch_object($result))
                            {
                                $totalamt= "SELECT SUM(a.totl) as `total_amount` FROM fin_inv_proc_meterial a 
                                WHERE a.inv_supplier_id=$fet->id
                                ORDER BY a.id DESC";
                                $totalamtqry=mysqli_query($con,$totalamt); 
                                $totalamtsql=mysqli_fetch_object($totalamtqry);
                                $j = $totalamtsql->total_amount;
                                 
                                $idt = $fet->id;
                                $suplr_id = $fet->suplr_id;
                                $challan_no = $fet->challan_no;
                                $challan_dt = $fet->challan_dt;
                                //$transit_ref_no = $fet->transit_ref_no;
                                $dispatch_dt = $fet->dispatch_dt;
                                $descp_commer_dt = $fet->descp_commer_dt;
                                $descp_finance_dt = $fet->descp_finance_dt;
                                $status = $fet->status;
                                $organisation = $fet->organisation;
                                $supplier_name = "";
                                $stmsg="Approved";

                                $results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
                                while($fets=mysqli_fetch_object($results)) {
                                $supplier_name = $fets->supplier_name;
                                }

                                $a=ucwords(strtolower($supplier_name));
                                $b=$challan_no;
                                $c=date('d-m-Y', strtotime($challan_dt));
                                $d=ucwords(strtolower($organisation));
                                $e=date('d-m-Y', strtotime($dispatch_dt));
                                $f=date('d-m-Y', strtotime($descp_commer_dt));
                                $g=date('d-m-Y', strtotime($descp_finance_dt));
                                $h=$stmsg;
                                    
                                if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') {    
                                    $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h);
                                     }else{
                                        $lineData = array($i,$a,$b,$c,$j,$d,$e,$f,$g,$h);
                                     }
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

