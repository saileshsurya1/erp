<?php 
 //error_reporting(0);
 require_once('../auth.php');
 require_once('../config.php');
 require_once("../tender/mpdf/mpdf.php");
 ?>
<?php

 $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Supplier Invoice Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();    
   $orgid=$_GET['orgid'];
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
      
?>

<html lang="en">

    <head>

</head>
<!-- <body onload="window.print();"> -->
    <body>
    <div class="panel-body">

        <div class="table-responsive">
        <?php 
         $srch_org_id = $_GET['orgid'];
         $date1 = date("Y-m-d", strtotime($_GET['date1']));
         $date2 = date("Y-m-d", strtotime($_GET['date2']));
         $org = mysqli_query($con,"SELECT x.`organisation` FROM `prj_organisation` x WHERE x.`id` = '$srch_org_id'");
         $orgname = mysqli_fetch_object($org);
         ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php if(isset($_GET['orgid'])&&$_GET['date1']==""&&$_GET['date2']=="" )
         {echo "Displaying Data Of : ($orgname->organisation)";} 
        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['orgid']=="" ) 
        {
          echo "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['orgid'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
          echo "Displaying Data Of : ($orgname->organisation) From Date :($date1) To :($date2)";
        }else{
          echo "No data to show";
        }
        ?></h4>
   
         <table class="table table-striped table-bordered" id="tm_table">
                        <thead>
                        <?php if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') { ?>
                        <tr class="bg-dark">
                            <th>Sl. No.</th>
                            <th>Supplier</th>
                            <th>Invoice No</th>
                            <th>Invoice Date</th>
                            <th>Organisation</th>
                            <th>Initial</th>
                            <th>Commercial</th>
                            <th>Finance</th>
                            <th>Status</th>
                        </tr>
                        <?php }else{ ?>
                            <tr class="bg-dark">
                                    <th>Sl. No.</th>
                                    <th>Supplier</th>
                                    <th>Invoice No</th>
                                    <th>Invoice Date</th>
                                    <th>Invoice AMOUNT</th>
                                    <th>Organisation</th>
                                    <th>Initial</th>
                                    <th>Commercial</th>
                                    <th>Finance</th>
                                    <th>Status</th>
                                    <th>Action</th>
                            </tr>
                        <?php } ?>
                    </thead>
                <tbody>
            <?php
                if($type == "Pending"){
            ?>
                    <?php
               //74:sushantm, 72:srimanta, 287:pabitraks, 536:Sasmita Pradhan, 611:Chitta Ranjan Samal //comm exec 
                    if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') { ?>
                    
                        <?php
                            $i=1;
                            $myip=$_SERVER['REMOTE_ADDR'];
                            $qry ="SELECT x.*,y.inventory_name,z.supplier_name,a.invc_dte,a.dispatch_date, b.org_id as orgnstn, b.bill_addrss_id as billaddr, c.organisation FROM prj_mrn x,prj_inventory y,prj_supplier z,prj_dispatch a, prj_po_order b, prj_organisation c WHERE x.suplr_name_id = z.id AND x.godwn_id = y.id AND x.inv_no = a.inv_no AND a.ref_unq_id= b.unique_id $dtstmt $orgstmt3 AND b.org_id=c.id AND x.is_supplier_assign='0' AND x.is_cancel=0 AND x.mrn_status='3' AND x.status = '1' GROUP BY x.id ORDER BY x.id DESC";
                            $result=mysqli_query($con,$qry);
                            //  $result2 = $con -> query($result);
                            //  $rs = $result -> fetch_all(MYSQLI_ASSOC);
                            //  print_r($rs);exit;
                            while($fet=mysqli_fetch_object($result)){
                                $idm = $fet->id;
                                $supplier_name = $fet->supplier_name;
                                $challan_no = $fet->inv_no;
                                $challan_dt = $fet->invc_dte;
                                $dispatch_dt = $fet->dispatch_date;
                                $unique_id = $fet->unique_id;
                                $mrn_dte = $fet->mrn_dte;
                                $organisation = $fet->organisation;
                                $stmsg="<strong style='color:orange;'>Pending</strong>";
                                ?>
                        <tr style="background-color:#f5f0f4;">
                            <td><?=$i?></td>
                            <td><?=ucwords(strtolower($supplier_name))?></td>
                            <td><?=$challan_no?></td>
                            <td><?php echo date('d-m-Y', strtotime($challan_dt)); ?></td>
                            <td><?=ucwords(strtolower($organisation))?></td>
                            <td><?php echo date('d-m-Y', strtotime($mrn_dte)); ?></td>
                            <td></td>
                            <td></td>
                            <td><?=$stmsg?></td>
                    
                        </tr>
                        <?php $i++; 
                            } 
                        ?>
                           </tbody>
                    </table>
                    <?php }
                    else if($empids == '18'){ //18:sisirkumar ?>
                        <?php
                            $i=1;
                            //$result = mysqli_query($con,"SELECT * FROM fin_inv_proc_supplier WHERE status='2' $orgstmt1 ORDER BY id DESC");
                           $sql="SELECT a.*, b.organisation FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id WHERE a.status='2' $dtstmt $orgstmt2 ORDER BY a.id DESC";
                            $result = mysqli_query($con,$sql); 
                            while($fet=mysqli_fetch_object($result)){	
                                $totalamt= "SELECT SUM(a.totl) as `total_amount` FROM fin_inv_proc_meterial a 
                                WHERE a.inv_supplier_id=$fet->id
                                ORDER BY a.id DESC";
                                $totalamtqry=mysqli_query($con,$totalamt); 
                                $totalamtsql=mysqli_fetch_object($totalamtqry);
                                $ttlamount = $totalamtsql->total_amount;

                                $ide = $fet->id;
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
                                $stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                                $results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
                                while($fets=mysqli_fetch_object($results)){ $supplier_name = $fets->supplier_name; } ?>
                        <tr style="background-color:#f5f0f4;">
                            <td><?=$i?></td>
                            <td><?=ucwords(strtolower($supplier_name))?></td>
                            <td><?=$challan_no?></td>
                            <td><?php echo date('d-m-Y', strtotime($challan_dt)); ?></td>
                            <td><?php echo $ttlamount; ?></td>
                            <td><?=ucwords(strtolower($organisation))?></td>
                            <td><?php echo date('d-m-Y', strtotime($dispatch_dt)); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($descp_commer_dt)); ?></td>
                            <td></td>
                            <td><?=$stmsg?></td>
                        
                        </tr>
                        <?php $i++; 
                            } ?>
                           </tbody>
                </table>
            
                    <?php }
                            else{
                            ?>
                            <strong style="color:red;">! Only for Authorised Users</strong>
                    <?php
                    } ?>
            <?php } ?>
            <?php
                if($type == "Complete"){
            ?>
                <?php if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') { ?>

                    <?php
                        $supplier_name = "";
                        $i=1;
                        $result = mysqli_query($con,"SELECT a.*, b.organisation, c.supplier_name FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id LEFT JOIN prj_supplier c ON a.suplr_id=c.id WHERE (a.status='2' OR a.status='3') $dtstmt $orgstmt2 ORDER BY a.id DESC");  
                        while($fet=mysqli_fetch_object($result)) {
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
                            if($status==2)$stsname="<strong style='color:orange;'>Commerce Approved</strong>";
                            if($status==3)$stsname="<strong style='color:green;'>Approved</strong>";
                        
                            /*$results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
                            while($fets=mysqli_fetch_object($results)) {
                                $supplier_name = $fets->supplier_name;
                            }*/
                            ?>
                    <tr style="background-color:#f5f0f4;">
                        <td><?=$i?></td>
                        <td><?=ucwords(strtolower($supplier_name))?></td>
                        <td><?=$challan_no?></td>
                        <td><?php echo date('d-m-Y', strtotime($challan_dt)); ?></td>
                        <td><?=ucwords(strtolower($organisation))?></td>
                        <td><?php echo date('d-m-Y', strtotime($dispatch_dt)); ?></td>
                        <td><?php echo date('d-m-Y', strtotime($descp_commer_dt)); ?></td>
                        <td>
                            <?php if ($descp_finance_dt != '0000-00-00' && $descp_finance_dt!=NULL && $descp_finance_dt!='') {
                            echo date('d-m-Y', strtotime($descp_finance_dt));
                            }else echo ""; ?>
                        </td>
                        <td align="center"><?=$stsname?></td>
            
                    </tr>
                    <?php $i++; } ?>
                        </tbody>
                </table>

                    <?php } else if($empids == '18') { ?>	

                        <?php
                            $i=1;
                            
                            //$result = mysqli_query($con,"SELECT * FROM fin_inv_proc_supplier WHERE status='3' $orgstmt1 ORDER BY descp_finance_dt DESC");
                            $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id WHERE a.status='3' $dtstmt $orgstmt2 ORDER BY a.descp_finance_dt DESC");
                            while($fet=mysqli_fetch_object($result)) {
                                $totalamt= "SELECT SUM(a.totl) as `total_amount` FROM fin_inv_proc_meterial a 
                                WHERE a.inv_supplier_id=$fet->id
                                ORDER BY a.id DESC";
                                $totalamtqry=mysqli_query($con,$totalamt); 
                                $totalamtsql=mysqli_fetch_object($totalamtqry);
                                $ttlamount = $totalamtsql->total_amount;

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
                            $stmsg="<strong style='color:green;'>Approved</strong>";
                            
                            $results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
                            while($fets=mysqli_fetch_object($results)) {
                            $supplier_name = $fets->supplier_name;
                            }
                            ?>
                        <tr style="background-color:#f5f0f4;">
                            <td><?=$i?></td>
                            <td><?=ucwords(strtolower($supplier_name))?></td>
                            <td><?=$challan_no?></td>
                            <td><?php echo date('d-m-Y', strtotime($challan_dt)); ?></td>
                            <td><?php echo $ttlamount; ?></td>
                            <td><?=ucwords(strtolower($organisation))?></td>
                            <td><?php echo date('d-m-Y', strtotime($dispatch_dt)); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($descp_commer_dt)); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($descp_finance_dt)); ?></td>
                            <td><?=$stmsg?></td>
                        </tr>
                    <?php  $i++;}  ?>
                </tbody>
            </table>
            <?php } else{
                ?>
                <div align="center"><strong style="color:red;">! Only for Authorised Users</strong></div>
                <?php
                } ?>	
            <?php } ?>
     </div>
 </div>
 </body>

</html>
<?php
$content = ob_get_contents();
ob_end_clean();

//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);

//save the file put which location you need folder/filname
$mpdf->Output("Supplier_Invoice_Processing_pdfdownload_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>