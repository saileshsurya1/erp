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
    Purchase Register Report BMS WISE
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
                                                                <th>GST</th>
                                                                <th>GST AMT</th>
                                                                <th>TTL AMT</th>
                                                                <th>REQUEST  QTY</th> 
                                                                <th>PO QTY</th> 
                                                                <th>RATE</th>
                                                                <th>DIFFERENCE</th>
                                                                <th>DATE OF PURCHASE</th>
                                                                <th>DATE OF DESPATCHED</th>
                                                                <th>DATE OF RECEIVED</th>
                                                                <th>RECVD QTY</th>
                                                                <th>RECEIVED AT</th>
                                                                <th>RECEIVED BY</th>
                                                                <th>AMT</th>
                                                                <th>GST</th>
                                                                <th>GST AMT</th>
                                                                <th>TTL AMT</th>
                                                                <th>BAL QTY</th>
                                                                <th>BAL AMT</th>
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
                                                                <td><?php echo $fetch->gst_percent; ?></td>
                                                                <td><?php echo $fetch->gst_value; ?></td>
                                                                <td><?php echo $fetch->total_amount; ?></td>
                                                                <td><?php echo $prjqty->fnl; ?></td>
                                                                <td><?php echo $purchasedetails->qty; ?></td>
                                                                <td><?php echo $purchasedetails->rate; ?></td>
                                                                <td><?php echo $prjqty->fnl-$purchasedetails->qty; ?></td>
                                                                <!-- <td><?php //echo $dispatchdateqry->dispatch_date; ?></td> -->
                                                                <td>N/A</td>
                                                                <td><?php echo $dispatchdateqry->dispatch_date;?></td>
                                                                <td><?php echo $suppliermrnqry->arrival_dte; ?></td>
                  
                                                                <td><?php echo $inv_mtrlqry->dispatched_qty; ?></td>
                                                                <td>N/A</td>
                                                                <td>N/A</td>
                                                                <td><?php echo $amt=$purchasedetails->rate*$inv_mtrlqry->dispatched_qty; ?></td>
                                                                <td><?php echo $purchasedetails->gst_rate; ?></td>
                                                                <td><?php echo $gstamt=$amt*$purchasedetails->gst_rate; ?></td>
                                                                <td><?php echo $amt+$gstamt; ?></td>
                                                                <td><?php echo $balqty=$purchasedetails->qty-$inv_mtrlqry->dispatched_qty; ?></td>
                                                                <td><?php echo $fetch->total_pc+$balqty;?></td>
                                                            </tr>
                                                            <?php  $cnt++; }
                                                            ?>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <?php }?>
                                        
                                        </tr>
                                        
                                    </table>
                            </td>
                     
                            
                            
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