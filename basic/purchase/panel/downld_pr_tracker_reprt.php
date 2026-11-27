<?php 
 error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");
 //require_once('function.php');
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
    PR Tracker Report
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
    <?php
    if((isset($_GET['type'])) && $_GET['type']==1){
      $filename="pr_tracker_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['pr_type']) && $_GET['pr_type']!=""){
            $pr_type = $_GET['pr_type'];
            }else{
            $pr_type ="";  
            }
            if(isset($_GET['emp_id']) && $_GET['emp_id']!=""){
            $emp_id = $_GET['emp_id'];
            }else{
            $emp_id ="";  
            }
            
                    

        ?>
        <?php if($_GET['pr_type'] != "" || $_GET['emp_id'] != ""){?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
        if($emp_id!=""){
        $emp_sql = "SELECT id,fullname FROM mstr_emp WHERE id='$emp_id' AND status='1'";
        $result11 = mysqli_query($con,$emp_sql);
        $fetch11=mysqli_fetch_object($result11);
        ?>
        <h5>Request By:(<?php echo $fetch11->fullname;?>)</h5>
        <?php
        }
        if($pr_type!=""){
        ?>
        <h5>PR Type:(<?php echo $pr_type;?>)
        <?php
        }
        }
        ?>
    </h4>
    <table>
     	<thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl. No.</th>
                <th>PR No.</th>
                <th>PR Date</th>
                <th>PR Type</th>
                <th>Request By</th>
                <th>Approved Date</th>
                <th>Complete Date</th>
                <th>Status</th>
                <th>Ageing</th>
            </tr>
        </thead>

    	<tbody>
        <?php
        $i=1;
        $pr_type = $_GET['pr_type'];
        if(isset($_GET['emp_id']) && $_GET['emp_id']!=''){
        $emp_id=$_GET['emp_id'];
        $srch_emp="AND b.id='$emp_id'";
        }else{
        $srch_emp="AND 1=1";   
        }
        if($pr_type=="EPC"){
        $sql="SELECT x.*, a.`approval_date`, b.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `mstr_emp` b WHERE x.`unique_id` = a.`unique_id` AND x.`req_person` = b.`id` $srch_emp AND x.`project_type` in('EPC', 'Office')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` ORDER BY x.`reqno` asc";
        $result = mysqli_query($con,$sql);               




        while($fetch=mysqli_fetch_object($result))

        {
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->reqno;?></td>
            <td><?php echo date('d-m-Y',strtotime($fetch->created_on));?></td>
            <td><?php echo $fetch->project_type;?></td>
            <td><?php echo $fetch->fullname;?></td>
            <td><?php echo date('d-m-Y',strtotime($fetch->approval_date));?></td>   
            <td>
            <?php
            $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM prj_requisition_bom x, prj_requisition y WHERE x.`unique_id` = y.`unique_id`AND y.`project_type` in('EPC', 'Office')  AND x.`unique_id` = '$fetch->unique_id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'EPC' AND y.`pr_no` = '$fetch->reqno'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'EPC' AND x.`pr_no` = '$fetch->reqno' ORDER BY a.`created_on` DESC");
            $ftc3 = mysqli_fetch_object($qrt3);
            if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
            echo date('d-m-Y', strtotime($ftc3->created_on));
            }
            else{
            echo '';
            }
            ?>
            </td>
            <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } ?></td>
            <td>
            <?php
            if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($fetch->approval_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($fetch->approval_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }
            ?>
            </td> 
        </tr>
        <?php $i++; } 
        }else if($pr_type=="CMC"){
        $result = mysqli_query($con,"SELECT x.*, b.`fullname` FROM `main_pr_req` x, `mstr_emp` b WHERE x.`contact_person` = b.`id` $srch_emp AND x.`approval` = '2' GROUP BY x.`cmcpr_no` ORDER BY x.`cmcpr_no` asc");               




        while($fetch=mysqli_fetch_object($result))

        {
        $qrt4 = mysqli_query($con,"SELECT x.`approve_dt` as approve_date FROM main_approval_accept x, main_pr_req y WHERE x.`rel_id` = y.`id` AND x.`id` = '$fetch->id' GROUP BY x.`id` DESC ");
        $ftc4 = mysqli_fetch_object($qrt4);
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->cmcpr_no;?></td>
            <td><?php echo date('d-m-Y',strtotime($fetch->present_date));?></td>
            <td>CMC</td>
            <td><?php echo $fetch->fullname;?></td>
            <td><?php echo date('d-m-Y',strtotime($ftc4->approve_date));?></td>   
            <td>
            <?php
            $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM main_pr_req_detail x, main_pr_req y WHERE x.`rel_id` = y.`id` AND x.`rel_id` = '$fetch->id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'CMC' AND y.`pr_no` = '$fetch->cmcpr_no'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'CMC' AND x.`pr_no` = '$fetch->cmcpr_no' ORDER BY a.`created_on` DESC");
            $ftc3 = mysqli_fetch_object($qrt3);
            if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
            echo date('d-m-Y', strtotime($ftc3->created_on));
            }
            else{
            echo '';
            }

            ?>
            </td>
            <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } ?></td>
            <td>
            <?php
            if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($ftc4->approve_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($ftc4->approve_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }
            ?>
            </td>
        </tr>
        <?php $i++; } 
        } else if($pr_type=="RESCOCMC"){
        $sql = "SELECT x.*,  b.`fullname` FROM `resco_pr_req` x, `mstr_emp` b WHERE x.`contact_person` = b.`id` $srch_emp AND x.`approval` = '2' GROUP BY x.`rescopr_no` ORDER BY x.`rescopr_no` asc";
        $result = mysqli_query($con,$sql);               




        while($fetch=mysqli_fetch_object($result))

        {
        $qrt4 = mysqli_query($con,"SELECT x.`approve_dt` as approve_date FROM resco_approval_accept x, resco_pr_req y WHERE x.`rel_id` = y.`id` AND x.`id` = '$fetch->id' GROUP BY x.`id` DESC ");
        $ftc4 = mysqli_fetch_object($qrt4);

        ?>
        <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $fetch->rescopr_no;?></td>
        <td><?php echo date('d-m-Y',strtotime($fetch->present_date));?></td>
        <td>CMC</td>
        <td><?php echo $fetch->fullname;?></td>
        <td><?php echo date('d-m-Y',strtotime($ftc4->approve_date));?></td>   
        <td>
        <?php
        $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM resco_pr_req_details x, resco_pr_req y WHERE x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetch->unique_id' ");
        $ftc2 = mysqli_fetch_object($qrt1);

        $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'RESCO CMC' AND y.`pr_no` = '$fetch->rescopr_no'") ;            
        $ftc1 = mysqli_fetch_object($qrt2);

        $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'RESCO CMC' AND x.`pr_no` = '$fetch->rescopr_no' ORDER BY a.`created_on` DESC");
        $ftc3 = mysqli_fetch_object($qrt3);
        if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
        echo date('d-m-Y', strtotime($ftc3->created_on));
        }
        else{
        echo '';
        }
        ?>
        </td>
        <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } ?></td>
        <td>
        <?php
        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

        $start_dte = new DateTime($ftc4->approve_date);
        $end_dte = new DateTime($ftc3->created_on);
        $interval = $start_dte->diff($end_dte);
        echo $interval->days." days";
        }else{
        $to_dte = date('Y-m-d h:i:s');
        $start_dte = new DateTime($ftc4->approve_date);
        $end_dte = new DateTime($to_dte);            
        $interval = $start_dte->diff($end_dte);
        echo $interval->days." days";
        }
        ?>
        </td>
        </tr>
        <?php $i++; }  
        }else if($pr_type=="ASSETS"){
        $sql="SELECT x.*, y.`date` as approve_date,  b.`fullname` FROM `aset_pr` x, `aset_req_details` y, `mstr_emp` b WHERE x.`req_by` = b.`id` $srch_emp AND x.`status` = '1' AND x.id = y.asset_id GROUP BY x.`aset_pr_no` ORDER BY x.`aset_pr_no` asc";
        $result = mysqli_query($con,$sql);               




        while($fetch=mysqli_fetch_object($result))

        {
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->aset_pr_no;?></td>
            <td><?php echo date('d-m-Y',strtotime($fetch->created_on));?></td>
            <td>CMC</td>
            <td><?php echo $fetch->fullname;?></td>
            <td><?php echo date('d-m-Y',strtotime($fetch->approve_date));?></td>   
            <td>
            <?php
            $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM aset_pr_detail x, aset_pr y WHERE x.`last_id` = y.`id` AND x.`id` = '$fetch->id' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'ASSETS' AND y.`pr_no` = '$fetch->aset_pr_no'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

            $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'ASSETS' AND x.`pr_no` = '$fetch->aset_pr_no' ORDER BY a.`created_on` DESC");
            $ftc3 = mysqli_fetch_object($qrt3);
            if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
            echo date('d-m-Y', strtotime($ftc3->created_on));
            }
            else{
            echo '';
            }

            ?>
            </td>
            <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } ?></td>
            <td>
            <?php
            if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

            $start_dte = new DateTime($fetch->approve_date);
            $end_dte = new DateTime($ftc3->created_on);
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($fetch->approve_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days." days";
            }
            ?>
            </td>
        </tr>
        <?php $i++; }
        }?>
            
        </tbody>
    </table>
  </div>
 </div>
<?php }?>
</body>

</html>
<?php
//exit;
$content = ob_get_contents();
ob_end_clean();

//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);


//save the file put which location you need folder/filname
$mpdf->Output("$filename".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
//$mpdf->Output();


?>