<?php 
 //error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");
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
    Purchase Register Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();       
?>

<html lang="en">

    <head>

</head>
<!-- <body onload="window.print();"> -->
    <body>
    <div class="panel-body">
                <div class="table-responsive">
                        <?php 
                        $prj_id = $_GET['prj_id'];
                        $date1 = date("Y-m-d", strtotime($_GET['date1']));
                        $date2 = date("Y-m-d", strtotime($_GET['date2']));
                        $prj = mysqli_query($con,"SELECT x.`pname` FROM `prj_project` x WHERE x.`id` = '$prj_id'");
                        $prjname = mysqli_fetch_object($prj);
                        ?>
                        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <?php if(isset($_GET['prj_id'])&&$_GET['date1']==""&&$_GET['date2']=="" )
                        {echo "Displaying Data Of : ($prjname->pname)";} 
                        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['prj_id']=="" ) 
                        {
                        echo "Displaying From Date : ($date1) To Date : ($date2) ";
                        }
                        else if(isset($_GET['prj_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
                        echo "Displaying Data Of : ($prjname->pname) From Date :($date1) To :($date2)";
                        }else{
                        echo "No data to show";
                        }
                        ?></h4>
   
                  <table class="table table-striped table-bordered" id="bnkaccs" >
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>PROJECT NAME</th>
                        <th>DATE</th>
                        <th>DETAILS</th>
                        <th>CS REQUEST DT</th>
                        <th>CS REQUEST BY</th>
                        <th>WARRANTY PERIOD</th>
                        <th>STG-1 APV</th>
                        <th>STG-2 APV</th>
                        <th>FINAL APV</th>
                        <th>PO TERM</th>
                        <th>STG-1 APV DT</th>
                        <th>STG-2 APV DT</th>
                        <th>STG-3 APV DT</th>
                        <th>PO DATE</th>
                        <th>PO NO</th>
                        <th>PO ACCEPTANCE DT</th>
                        <th>PAY REQ DT</th>
                        <th>PAY REQ BY</th>
                        <th>STG-1 APV DATE</th>
                        <th>STG-2 APV DATE</th>
                        <th>STG-3 APV DATE</th>
                        <th>PR OFF DT</th>
                        <th>MAT DESPATCH DT</th>
                        <th>MATERIAL REACHED DT</th>
                        <th>MRN</th>
                        <th>GODOWN NAME</th>
                        <th>TAT</th>
                        <th>AGE</th>
                        <th>SUPPLIER INVOICE PROCESSING</th>
                       
                       
                      </tr>
                    </thead>
                    <tbody>
                        <?php
                        $srch_org_id = $_GET['srch_org_id'];
                        $dept_id = $_GET['dept_id'];
                        $prj_id = $_GET['prj_id'];
                        $sub_id = $_GET['sub_id'];
                        $status = $_GET['status'];
                        $date_1=$_GET['date1'];
                        $date_2=$_GET['date2'];

                        $date1 = date("Y-m-d", strtotime($_GET['date1']));
                        $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                        $edt = date('Y-m-d');
                        $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));

                        $search='&prj_id='.$prj_id.'&date1='.$date_1.'&date2='.$date_2.'&search='.$search;

                        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                            $date1=$_GET['date1'];
                            $date2=$_GET['date2'];
                            $dtstmt="AND DATE(z.created_on) BETWEEN '$date1' AND '$date2'";
                        }
                        else{
                            $date1=$bf1year;
                            $date2=$edt;	
                            $dtstmt="AND 1=1";

                        }
                        if(isset($_GET['prj_id']) && $_GET['prj_id']!=''){
                            $prj_id=$_GET['prj_id'];
                            $projectsearch="AND x.id=".$prj_id."";
                          }else $projectsearch="AND 1=1";
                         
  
                          $test = "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id` as mtid, x.`id` as pjid,s.id as cid  FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a,prj_supplier s WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1' AND s.`id` = y.`client_name` AND z.`fnl_aprv` = '1' AND z.`first_aprv_status` = '1' AND z.`second_aprv_status` = '1' $projectsearch $dtstmt ORDER BY z.`id` DESC";
                          $query=mysqli_query($con,$test);

                    
                
                         $i=$start+1;
                         while($fth=mysqli_fetch_object($query))
                         {      
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $fth->pname; ?></td>
                            <td><?php echo $fth->created_on; ?></td>
                            <td>
                                    <table border="1px solid" style="width:70%">
                                    <tr>
                                      <th>BMS NAME</th>
                                      <th>Material Details</th>
                                      <th>PROCUREMENT REQUEST(DATE)</th>
                                      <th>COMPANY PR NO</th>
                                      <th>PROJECT PR NO</th>
                                      <th>REQUEST DT(ENTRY DT)</th>
                                      <th>REQUEST BY</th>
                                      <th>STG APV DT</th>
                                      <th>STG APV BY</th>
                                      
                                    </tr>
                                        <tr>
                                        <?php
                                    
                                     $vwb = "SELECT DISTINCT z.*,x.`project_name`,y.unique_id as unid,prj_bms_supply_mstr.bms_supply FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z,prj_bms_supply_mstr WHERE x.`id` = $fth->mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id` AND prj_bms_supply_mstr.id =z.main_bms_id";
                                              // $result = $con -> query($vwb);
                                              //   $rs = $result -> fetch_all(MYSQLI_ASSOC);
                                              //   print_r($rs);exit;
                                        $bmsqry=mysqli_query($con,$vwb);
                                         
                                     
                                        $r=1;
                                        while($fetchbms=mysqli_fetch_object($bmsqry)) {?>
                                            <tr>
                                            <td><?php echo $fetchbms->bms_supply;?></td>
                                            <?php $r++; ?>
                                            <script>
                                            $(document).ready(function() {
                                            $('#bnkaccs1<?=$i.'_'.$r?>').DataTable({
                                                scrollY: 100,
                                                scrollX: true,
                                                pageLength:4,
                                                searching:false
                                            
                                            }); 
                                            });
                                            </script>
                                            <td>
                                                <table id="bnkaccs1<?=$i.'_'.$r?>">
                                                    <thead>
                                                            <tr>
                                                                <th>MATERIAL NAME</th>
                                                                <th>RATE</th>
                                                                <th>UOM</th>
                                                                <th>QTY</th>
                                                                <th>AMT</th>
                                                            </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 

                                                           $ftqry = "SELECT y.*,a.`material_name`,a.`uom`,a.`id` as mtide,z.`supplier_name` FROM `prj_bill_material` x,`prj_material_info` y,`prj_material` a, `prj_supplier` z WHERE x.`id` = $fth->mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $fetchbms->id AND y.`material_name` = a.`id` AND y.`supplier` = z.`id` AND y.`update_status` = '1'  ";
                                                           $query3=mysqli_query($con,$ftqry);
                                                            //  $result = $con -> query($ftqry);
                                                            //  $rs = $result -> fetch_all(MYSQLI_ASSOC);
                                                            //  print_r($rs);exit;

                                                            $sql_fetchm ="SELECT SUM(y.final_qty) as fnl FROM `prj_requisition` x, `prj_requisition_bom` y, `mstr_emp` b, `prj_material` c, `prj_req_approval` d WHERE x.project_name= $fth->pjid AND x.unique_id = y.unique_id AND x.unique_id = d.unique_id AND d.approve = '0' AND x.sub_work = $fetchbms->id AND x.req_person = b.id AND y.material_name = $fth->mtid AND x.status='1'";

                                                            // $result = $con -> query($sql_fetchm);
                                                            //  $rs = $result -> fetch_all(MYSQLI_ASSOC);
                                                            //  print_r($rs);
                                                            $prjrqqry=mysqli_query($con,$sql_fetchm);
                                                            $prjqty = mysqli_fetch_object($prjrqqry);

                                                           $sql_fetchpo = "SELECT x.`quotn_id`,y.`material_name`,b.* FROM `pur_po_terms` x, `prj_quotation` a, `prj_quotation_material` b, `prj_material` y WHERE x.`prj_id` = $fth->pjid AND x.`quotn_id` =a.`quote_no` AND b.`unique_id` = $fetchbms->unid AND b.`matid` = $fth->mtid AND b.`status`='1' ";
                                                           $purchaseqqry=mysqli_query($con,$sql_fetchpo);
                                                           $purchasedetails = mysqli_fetch_object($purchaseqqry);

                                                            $dispatchdate = "SELECT x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b,WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=$fth->pjid AND x.unique_id=$fetchbms->unid AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '1'  ORDER BY x.`id` DESC";
                                                            $dispatchdatesql = mysqli_query($con,$dispatchdate); 
                                                            $dispatchdateqry = mysqli_fetch_object($dispatchdatesql);

                                                            $suppliermrn="SELECT x.*,y.`inventory_name`,z.`supplier_name` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z WHERE x.`suplr_name_id` =$fth->cid AND x.unique_id=$fetchbms->unid  AND x.`godwn_id` = y.`id` ORDER BY x.`id` DESC";
                                                            $suppliermrnsql = mysqli_query($con,$suppliermrn); 
                                                            $suppliermrnqry = mysqli_fetch_object($suppliermrnsql);

                                                           $inv_mtrl_qry="SELECT x.dispatched_qty FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE z.`status`='1' AND x.`unique_id`= $fetchbms->unid" ;
                                                           $inv_mtrlsql = mysqli_query($con,$inv_mtrl_qry); 
                                                           $inv_mtrlqry = mysqli_fetch_object($inv_mtrlsql);
                                                            // $result = $con -> query($sql_fetchpo);
                                                            // $rs = $result -> fetch_all(MYSQLI_ASSOC);
                                                            // print_r($rs);exit;

                                      
                                                            $cnt=1;
                                                            while($fetch=mysqli_fetch_object($query3)) {
                                                            ?>
                                                             <tr>
                                                                <td><?php echo $fetch->material_name; ?></td>
                                                                <td><?php echo $fetch->per_pc; ?></td>
                                                                <td><?php echo $fetch->uom; ?></td>
                                                                <td><?php echo $fetch->qty; ?></td>
                                                                <td><?php echo $fetch->total_pc; ?></td>
                                                            </tr>
                                                            <?php  $cnt++; }
                                                            ?>
                                                    </tbody>
                                                </table>
                                            </td>
                                            <?php                      
                                            $qry4="SELECT c.sub_work,c.req_date,c.created_on,c.reqno,c.placed_by,c.sp_id,c.id as reqid FROM prj_requisition c
                                            WHERE  c.`project_name` = $fth->pjid
                                            AND c.sub_work = $fetchbms->id"; 
                                             $reqdata=mysqli_query($con,$qry4);
                                             $reqquery=mysqli_fetch_object($reqdata);
                                            ?>
                                            <td><?php echo $reqquery->req_date; ?></td>
                                            <td><?php echo $reqquery->reqno; ?> </td>
                                            <td> </td>
                                            <td><?php echo $reqquery->created_on; ?> </td>
                                            <?php 
                                            $qryrq="SELECT m.fullname FROM mstr_emp m
                                            WHERE  m.`id` = $reqquery->placed_by";
                                            $reqempby=mysqli_query($con,$qryrq);
                                            $reqempbyquery=mysqli_fetch_object($reqempby);?>
                                            <td><?php echo $reqempbyquery->fullname; ?> </td>
                                            <?php
                                            $ft_apv = mysqli_query($con,"SELECT a.`fullname`,x.approval_date FROM `prj_req_approval` x, `mstr_emp` a WHERE x.`reqno` = $reqquery->reqno AND x.`approved_by` = a.`id` ");
                                            $aprvd = mysqli_fetch_object($ft_apv);
                                            ?>
                                            <td><?php echo $aprvd->approval_date; ?> </td>
                                            <td><?php echo $aprvd->fullname; ?> </td>
                                          
                                            
                                        </tr>
                                        <?php }?>
                                        
                                        </tr>
                                        
                                    </table>
                            </td>
                            <?php 
                       
                        $sql3="SELECT x.*,y.`pname`,a.`fullname`,b.cs_status FROM prj_cs_approval x
                        LEFT JOIN prj_project y ON x.prjct_id = y.id
                        LEFT JOIN prj_cs_quotation z ON x.rfq_no = z.rfq_no
                        LEFT JOIN mstr_emp a ON x.raised_by_id = a.id
                        LEFT JOIN prj_cs_approval_msg b ON x.rfq_no = b.rfq_no
                        WHERE x.prjct_id = $fth->pjid";


                        $newpp=mysqli_query($con,$sql3);
                        $fetchpurchase = mysqli_fetch_object($newpp);
                        ?>
                        <td><?php echo $fetchpurchase->req_date; ?> </td>
                        <td><?php echo $fetchpurchase->fullname; ?> </td>
                        
                       
                        <td> </td>
                        <?php $csstatus=$fetchpurchase->cs_status ?>   
                        <td>
                        <?php if($csstatus == 1){
                        $newpp2 = mysqli_query($con,"SELECT a.`fullname` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='1'");
                         $aprvd1 = mysqli_fetch_object($newpp2);
                            ?>
                            <?php echo $aprvd1->fullname; ?>
                         <?php  } ?>                
                         </td>
                         <td>
                        <?php if($csstatus == 2){
                        $newpp2 = mysqli_query($con,"SELECT a.`fullname` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='2'");
                         $aprvd1 = mysqli_fetch_object($newpp2);
                            ?>
                            <?php echo $aprvd1->fullname; ?>
                         <?php  } ?>                
                         </td>
                         <td>
                        <?php if($csstatus == 3){
                        $newpp2 = mysqli_query($con,"SELECT a.`fullname` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='3 '");
                         $aprvd1 = mysqli_fetch_object($newpp2);
                            ?>
                            <?php echo $aprvd1->fullname; ?>
                         <?php  } ?>                
                         </td>
                        
                        <td> </td>
                        <td>
                        <?php if($csstatus == 1){
                        $newpp2 = mysqli_query($con,"SELECT b.`status_dt` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='1'");
                         $aprvd1 = mysqli_fetch_object($newpp2);
                            ?>
                            <?php echo $aprvd1->status_dt; ?>
                         <?php  } ?>                
                         </td>
                         <td>
                        <?php if($csstatus == 2){
                        $newpp2 = mysqli_query($con,"SELECT b.`status_dt` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='2'");
                         $aprvd1 = mysqli_fetch_object($newpp2);
                            ?>
                            <?php echo $aprvd1->status_dt; ?>
                         <?php  } ?>                
                         </td>
                         <td>
                        <?php if($csstatus == 3){
                        $newpp2 = mysqli_query($con,"SELECT b.`status_dt` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='3 '");
                         $aprvd1 = mysqli_fetch_object($newpp2);
                            ?>
                            <?php echo $aprvd1->status_dt; ?>
                         <?php  } ?>                
                         </td>
                         <?php 
                          $result2 = mysqli_query($con,"SELECT y.po_no,DATE(y.created_on) as apprv_date  FROM `prj_po_order` y WHERE y.`prj_id` = $fth->pjid");
                          $fetch3 = mysqli_fetch_object($result2);
                        ?>
                        <td><?php echo $fetch3->apprv_date; ?> </td>
                        <td><?php echo $fetch3->po_no; ?> </td>
                       
                        <td> </td>
                        <?php 
                         $qrypay="SELECT f.payreq_dt,f.payreq_by_id as payby,f.pay_request_id as payreq FROM fin_all_pay_request f,fin_payment_request_supplier s
                         WHERE s.payreq_id = $reqquery->reqid AND  S.`prjctnm` = $fth->pjid ";
                         $payreqdata=mysqli_query($con,$qrypay);
                         $payreqquery=mysqli_fetch_object($payreqdata);

                              $sql5 = "SELECT a.`fullname` FROM  `mstr_emp` a WHERE a.`id`='$payreqquery->payby'";
                              $qry5=mysqli_query($con,$sql5);
                              $reqby = mysqli_fetch_object($qry5);
                        
                         ?>
                        <td><?php echo $payreqquery->payreq_dt; ?></td>
                        <td><?php echo $reqby->fullname; ?></td>
                        <?php 
                        $sql6 = "SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq'";
                        $qry5=mysqli_query($con,$sql6);
                        $fetch4 = mysqli_fetch_object($qry5);
                        ?>
                        <?php if($fetch4->reqaprvstg == 1){
                        $qry6 = mysqli_query($con,"SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq' AND a.`reqaprvstg`='1'");
                         $apprv_st = mysqli_fetch_object($qry6);
                         $aprvsts=$apprv_st->created_on;
                         $apdate = date('Y:m:d', strtotime($aprvsts));
                        ?>
                        <?php  } ?>  

                        <?php if($fetch4->reqaprvstg == 2){
                        $qry6 = mysqli_query($con,"SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq' AND a.`reqaprvstg`='2'");
                         $apprv_st = mysqli_fetch_object($qry6);
                         $aprvsts=$apprv_st->created_on;
                         $apdate2 = date('Y:m:d', strtotime($aprvsts));
                        ?>
                        <?php  } ?> 
                        <?php if($fetch4->reqaprvstg == 3){
                        $qry6 = mysqli_query($con,"SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq' AND a.`reqaprvstg`='3'");
                         $apprv_st = mysqli_fetch_object($qry6);
                         $aprvsts=$apprv_st->created_on;
                         $apdate3 = date('Y:m:d', strtotime($aprvsts));
                        ?>
                        <?php  } ?> 
                        <td> <?php echo $apdate; ?></td>
                        <td><?php echo $apdate2; ?> </td>
                        <td><?php echo $apdate3; ?> </td>

                        <td> </td>
                        <?php 
                        //$qry7 = mysqli_query($con,"SELECT a.`dispatch_date`,a.`arrval_date`,a.inv_no invno FROM  `prj_dispatch` a WHERE a.`prj_id`='$fth->pjid'");
                        $qry7 = mysqli_query($con,"SELECT x.* FROM `prj_dispatch` x,`prj_supplier` y,`prj_inventory` z , `prj_organisation` a WHERE  x.`suplr_name_id`='$fth->cid' AND x.`godwn_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`status`='1' GROUP BY x.`unique_id`");
                        $dispatch = mysqli_fetch_object($qry7);
                         ?>
                        <td><?php echo $dispatch->dispatch_date; ?> </td>
                        <td><?php echo $dispatch->arrval_date; ?> </td>
                        <?php
                             $sql7=mysqli_query($con,"SELECT a.inv_no FROM prj_dispatch a
                             LEFT JOIN prj_project y ON a.prj_id = y.id
                             WHERE a.prj_id = '$fth->pjid'
                             GROUP BY a.prj_id"); 
                             $mrn=mysqli_fetch_object($sql7);

                             $sql10="SELECT a.mrn_status FROM prj_mrn a
                             WHERE a.inv_no = '$mrn->inv_no'";
                             $mrnst=mysqli_query($con,$sql10);
                             $mrn_status = mysqli_fetch_object($mrnst);
                                
                           
                             $sql8="SELECT a.mrn_no FROM prj_mrn a
                             WHERE a.inv_no = '$mrn->inv_no'
                             Group BY a.inv_no";
                             $mrnname=mysqli_query($con,$sql8);

                             $sql9="SELECT y.inventory_name FROM prj_mrn a
                             LEFT JOIN prj_inventory y ON a.godwn_id = y.id
                             WHERE a.inv_no = '$mrn->inv_no'
                             Group BY a.inv_no";
                             $godownname=mysqli_query($con,$sql9);

                        ?>
                        <td>
                            <?php 
                            $cnt=1;
                            while($fetchmrn=mysqli_fetch_object($mrnname)) {
                                echo $fetchmrn->mrn_no;
                                $cnt++; }
                            ?>
                        </td>
                        <td> 
                            <?php 
                                $cnt=1;
                                while($fetchgdwn=mysqli_fetch_object($godownname)) {
                                echo $fetchgdwn->inventory_name;
                                $cnt++; }
                            ?>
                        </td>
                        <td> </td>
                        <td> </td>
                        <td><?php if ($mrn_status->mrn_status == '0'){ echo 'No';} else if($mrn_status->mrn_status ==  1) { echo 'Recheck';}else if($mrn_status->mrn_status ==  2){echo 'Submitted';} else{ echo 'Approved';} ?></td>                           
                            
                            
                        </tr>
                        <?php $i++; } ?>
                    </tbody>
                  </table>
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
$mpdf->Output("Purchase_register_pdfdownload_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>