<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
 include "fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
?>

  
<?php
$filename="lc_due_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

			$enteredid=$_SESSION['ERP_SESS_ID'];
			$srch_org_id = $_GET['srch_org_id'];
            $date1 = $_GET['date1'];
            $date2 = $_GET['date2'];
            $type = $_REQUEST['type2'];
            //echo $type;exit;

            if($type == "#tab-primary-1" ){
                if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                    $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                        FROM fin_lcasgn_dtls A 
                        LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                        LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                        LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                        LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                        LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                        WHERE A.paid_status='0' AND org.id=".$srch_org_id." AND DATE(invcdt) BETWEEN '$date1' AND '$date2' AND A.rcrdstatus IN ('0')
                        ORDER BY A.id DESC");
    
                  }
                  else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                  {  
                      
                    $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                        FROM fin_lcasgn_dtls A
                        LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                        LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                        LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                        LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                        LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                        WHERE A.paid_status='0' AND org.id=".$srch_org_id." AND A.rcrdstatus IN ('0')
                        ORDER BY A.id DESC");
  
                  }
                  else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                    $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                        FROM fin_lcasgn_dtls A
                        LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                        LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                        LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                        LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                        LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                        WHERE A.paid_status='0' AND DATE(invcdt) BETWEEN '$date1' AND '$date2' AND A.rcrdstatus IN ('0')
                        ORDER BY A.id DESC");
                  }
                  else{
                    $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                        FROM fin_lcasgn_dtls A
                        LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                        LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                        LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                        LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                        LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                        WHERE A.paid_status='0' AND A.rcrdstatus IN ('0')
                        ORDER BY A.id DESC");

                  }
    
                $lineData = array("#","Organisation","Loan Type","Invoice Number","Due Date","Invoice Date","Amount","Supplier","Lc Number","Credit Days","Status");
              
              
              fputcsv($file,$lineData);
               
                  $i=1;      
                  while($fetch=mysqli_fetch_object($live_result))
                  {    
                    $invc_no = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE unique_id = '".$fetch->PO_uniq_id."' order by `id` desc");
                    $data_invc_no=mysqli_fetch_object($invc_no);

                              $a = $fetch->organisation;
                              $b=$fetch->limits_type;
                            
                              $c=$data_invc_no->inv_no;
                              $duedte= date('d-m-Y', strtotime($data_invc_no->invc_dte. ' + '.$fetch->cday.' days'));
                              $d=$duedte;
                              $invcdt=$data_invc_no->invc_dte;
                              $invdate= date('d-m-Y', strtotime($invcdt));
                              $e=$invdate;
                              $f=$fetch->invcamnt;

                                if($fetch->rcrdstatus=='0')
                                {
                                    if($duedte > $prsntdate)
                                    {
                                    $status= "OVERDUE";
                                    }
                                    else
                                    {
                                    $status= "LIVE";
                                    }
                                }
                                else
                                {
                                    if($fetch->rcrdstatus=='1'){
                                    $status= "Complete";
                                    }else{
                                    $status= "CANCELLED";
                                    }
                                } 
                            
                                $g=$fetch->supplier_name;
                                $h=$fetch->lcnum;
                                $k=$fetch->cday;
                                $j=$status;
              
                                $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$k,$j);
                                
              
                  fputcsv($file,$lineData); 
                  $i++; 
                          }

                }
                if($type == "#tab-primary-99" ){

                    if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                FROM fin_lcasgn_dtls A
                                LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                WHERE A.paid_status='1' OR A.rcrdstatus='2'
                                AND org.id=".$srch_org_id." AND DATE(invcdt) BETWEEN '$date1' AND '$date2'
                                ORDER BY A.id DESC");
        
                      }
                      else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                      {  
                        $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                FROM fin_lcasgn_dtls A
                                LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                WHERE A.paid_status='1' AND org.id=".$srch_org_id." OR A.rcrdstatus='2'
                                ORDER BY A.id DESC");
      
                      }
                      else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                       
                        $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                        FROM fin_lcasgn_dtls A
                        LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                        LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                        LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                        LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                        LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                        WHERE A.paid_status='1' OR A.rcrdstatus='2'
                        AND DATE(invcdt) BETWEEN '$date1' AND '$date2'
                        ORDER BY A.id DESC");
                      
                      }
                      else{
                        $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                FROM fin_lcasgn_dtls A
                                LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                WHERE A.paid_status='1' OR A.rcrdstatus='2'
                                ORDER BY A.id DESC");
                        
                      }

        
                      $lineData = array("#","Organisation","Loan Type","Invoice Number","Due Date","Invoice Date","Amount","Supplier","Lc Number","Credit Days","Status");
                  
                  
                  fputcsv($file,$lineData);
                   
                      $i=1;      
                      while($fetch=mysqli_fetch_object($close_result))
                      {    
                    $invc_no = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE unique_id = '".$fetch->PO_uniq_id."' order by `id` desc");
                    $data_invc_no=mysqli_fetch_object($invc_no);
                    
                        $a = $fetch->organisation;
                        $b=$fetch->limits_type;
                      
                        $c=$data_invc_no->inv_no;
                        $duedte= date('d-m-Y', strtotime($data_invc_no->invc_dte. ' + '.$fetch->cday.' days'));
                        $d=$duedte;
                        $invcdt=$data_invc_no->invc_dte; 
                        $invdate =date('d-m-Y', strtotime($invcdt));
                        $e=$invdate;
                        $f=$fetch->invcamnt;

                          if($fetch->rcrdstatus=='0')
                          {
                              if($duedte > $prsntdate)
                              {
                              $status= "OVERDUE";
                              }
                              else
                              {
                              $status= "LIVE";
                              }
                          }
                          else
                          {
                              if($fetch->rcrdstatus=='1'){
                              $status= "Complete";
                              }else{
                              $status= "CANCELLED";
                              }
                          } 
                      
                          $g=$fetch->supplier_name;
                          $h=$fetch->lcnum;
                          $k=$fetch->cday;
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

