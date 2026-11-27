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
if((isset($_GET['type'])) && $_GET['type']==1){
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Short Supply Invoice Report
</div>');
}else{
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Pending Short Supply Invoice Report
</div>'); 
}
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
      $filename="short_supply_invoice_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['godown_id']) && $_GET['godown_id']!=""){
            $godown_id = $_GET['godown_id'];
            }else{
            $godown_id ="";  
            }
            if(isset($_GET['supl_name']) && $_GET['supl_name']!=""){
            $supl_name = $_GET['supl_name'];
            }else{
            $supl_name ="";  
            }
            if(isset($_GET['date1']) && $_GET['date1']!=""){
            $date1 = $_GET['date1'];
            }else{
            $date1 ="";  
            }
            if(isset($_GET['date2']) && $_GET['date2']!=""){
            $date2 = $_GET['date2'];
            }else{
            $date2 ="";  
            }

            if($godown_id!=""){
                    $p_sql="SELECT * FROM prj_inventory WHERE id='$godown_id' AND status='1'";
                    $result10 = mysqli_query($con,$p_sql);
                    $fetch10=mysqli_fetch_object($result10);
            }
            if($supl_name!=""){
                $s_sql="SELECT * FROM prj_supplier WHERE id='$supl_name' AND status='1'";
                    $result11 = mysqli_query($con,$s_sql);
                    $fetch11=mysqli_fetch_object($result11);
                }
                    

        ?>
        <?php if($_GET['godown_id'] != "" || $_GET['supl_name'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($godown_id!=""){
        ?>
        <h5>Godown Name:(<?php echo $fetch10->inventory_name;?>)</h5>
        <?php
        }
        if($supl_name!=""){
        ?>
        <h5>Supplier Name:(<?php echo $fetch11->supplier_name;?>)
        <?php
        }
        ?>
        <?php
        if($_GET['date1'] != "" && $_GET['date2'] != ""){
        ?>
        <h5>From MRN Date:(<?php echo $_GET['date1'];?>) To MRN Date:(<?php echo $_GET['date2'];?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
        <thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl. No.</th>
                <th>MRN No.</th>
                <th>MRN Date</th>
                <th>Invoice Date</th>
                <th>Invoice No.</th>
                <th>Supplier Name</th>
                <th>Godown</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
          <?php
                        
            if(isset($_GET['godown_id']) && $_GET['godown_id']!=''){
            $godown_id = mysqli_real_escape_string($con,$_GET['godown_id']);
            $srch_gd_id="x.godwn_id='$godown_id'";
            }else{
            $srch_gd_id="1=1";   
            }

            if(isset($_GET['supl_name']) && $_GET['supl_name']!=''){
            $supl_name=$_GET['supl_name'];
            $srch_supl_name="AND x.suplr_name_id='$supl_name'";
            }else{
            $srch_supl_name="AND 1=1";   
            }

            if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
            //echo "hii";exit;
            $date1=$_GET['date1'];
            $date2=$_GET['date2'];
            $dtstmt="AND DATE(x.mrn_dte) BETWEEN '$date1' AND '$date2'";
            }else{
            $dtstmt="AND 1=1";
            }

            $sql="SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_shot_mrn_pr` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`inv_no` = x.`inv_no` AND b.`mrn_id` = x.`id` AND x.`mrn_status` = 3 AND $srch_gd_id $srch_supl_name $dtstmt GROUP BY x.`id` ORDER BY x.`id` DESC";

            $ftqry = mysqli_query($con,$sql);
            
            $i = 1;

            while ($fetch=mysqli_fetch_object($ftqry)) {

            if ((($fetch->godown_keeper == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_mngr == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_incharge == $_SESSION['ERP_SESS_ID'])) || (in_array($_SESSION['ERP_SESS_ID'], $emp_ar))){
            $sql_fetchm = mysqli_query($con, "SELECT sum(y.`shrt_excs`) as `all_fnl` FROM `prj_shot_mrn_pr` y WHERE  y.`mrn_id` = " . $fetch->id . " GROUP BY y.`mrn_id`");
            $show = mysqli_fetch_object($sql_fetchm);

            $shrt_nw_qry1 = mysqli_query($con, "SELECT SUM(p.`totl`) as smrn_qty_disp,p.`status` FROM (SELECT x.`smrn_qty_disp` as totl,  a.`status` FROM `prj_smrn_material_received` x,`prj_smrn` a WHERE x.`unique_id` = a.`unique_id` AND a.`status` <> 0 AND a.`ref_mrn_id` ='" . $fetch->id . "' GROUP BY x.`smrn_matid`) AS p");
            $row2 = mysqli_fetch_object($shrt_nw_qry1);

            $shrt_nw_qry = mysqli_query($con, "SELECT SUM(x.`mrn_qty_recv`)as`all_shrt` FROM `prj_shot_smrn_pr` x,`prj_smrn` a  WHERE x.`smrn_id` = a.`id` AND a.`status` <> 0 AND a.`ref_mrn_id` ='" . $fetch->id . "' GROUP BY  x.`mrn_id`");
            $row1 = mysqli_fetch_object($shrt_nw_qry);
            if (mysqli_affected_rows($con) > 0)
            {

            $tot_shrt = $row2->smrn_qty_disp - $row1->all_shrt; 

            if ($row2->status == 3 && $tot_shrt <= 0)
            {
            $status = "Completed";
            }
            else
            {
            //$tot_shrt= $show->all_fnl;
            $status = "Pending";
            }
            }
            else
            {
            $status = "Pending";
            }

            if ($show->all_fnl > 0)
            {
            ?>
            <tr class="cont">
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->mrn_no; ?></td>
                <td><?php if($fetch->mrn_dte == '0000-00-00'){ echo 'NA';} else{ echo $fetch->mrn_dte;} ?></td>
                <td><?php echo $fetch->invc_dte; ?></td>
                <td><?php echo $fetch->inv_no; ?></td>
                <td><?php echo $fetch->supplier_name; ?></td>
                <td><?php echo $fetch->inventory_name; ?></td>
                <td><?php echo $status;?></td>
            </tr>
            <?php $i++;}}}?>
        </tbody>
    </table>
  </div>
 </div>
<?php }?>
<?php
    if((isset($_GET['type'])) && $_GET['type']==2){
      $filename="short_supply_invoice_rprt1".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['godown_id']) && $_GET['godown_id']!=""){
            $godown_id = $_GET['godown_id'];
            }else{
            $godown_id ="";  
            }
            if(isset($_GET['supl_name']) && $_GET['supl_name']!=""){
            $supl_name = $_GET['supl_name'];
            }else{
            $supl_name ="";  
            }
            if(isset($_GET['date1']) && $_GET['date1']!=""){
            $date1 = $_GET['date1'];
            }else{
            $date1 ="";  
            }
            if(isset($_GET['date2']) && $_GET['date2']!=""){
            $date2 = $_GET['date2'];
            }else{
            $date2 ="";  
            }

            if($godown_id!=""){
                    $p_sql="SELECT * FROM prj_inventory WHERE id='$godown_id' AND status='1'";
                    $result10 = mysqli_query($con,$p_sql);
                    $fetch10=mysqli_fetch_object($result10);
            }
            if($supl_name!=""){
                $s_sql="SELECT * FROM prj_supplier WHERE id='$supl_name' AND status='1'";
                    $result11 = mysqli_query($con,$s_sql);
                    $fetch11=mysqli_fetch_object($result11);
                }
                    

        ?>
        <?php if($_GET['godown_id'] != "" || $_GET['supl_name'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($godown_id!=""){
        ?>
        <h5>Godown Name:(<?php echo $fetch10->inventory_name;?>)</h5>
        <?php
        }
        if($supl_name!=""){
        ?>
        <h5>Supplier Name:(<?php echo $fetch11->supplier_name;?>)
        <?php
        }
        ?>
        <?php
        if($_GET['date1'] != "" && $_GET['date2'] != ""){
        ?>
        <h5>From MRN Date:(<?php echo $_GET['date1'];?>) To MRN Date:(<?php echo $_GET['date2'];?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
        <thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl. No.</th>
                <th>MRN No.</th>
                <th>MRN Date</th>
                <th>Invoice Date</th>
                <th>Invoice No.</th>
                <th>Supplier Name</th>
                <th>Godown</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
          <?php
                        
            if(isset($_GET['godown_id']) && $_GET['godown_id']!=''){
            $godown_id = mysqli_real_escape_string($con,$_GET['godown_id']);
            $srch_gd_id="x.godwn_id='$godown_id'";
            }else{
            $srch_gd_id="1=1";   
            }

            if(isset($_GET['supl_name']) && $_GET['supl_name']!=''){
            $supl_name=$_GET['supl_name'];
            $srch_supl_name="AND x.suplr_name_id='$supl_name'";
            }else{
            $srch_supl_name="AND 1=1";   
            }

            if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
            //echo "hii";exit;
            $date1=$_GET['date1'];
            $date2=$_GET['date2'];
            $dtstmt="AND DATE(x.mrn_dte) BETWEEN '$date1' AND '$date2'";
            }else{
            $dtstmt="AND 1=1";
            }

            $sql="SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_shot_mrn_pr` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`inv_no` = x.`inv_no` AND b.`mrn_id` = x.`id` AND x.`mrn_status` = 3 AND $srch_gd_id $srch_supl_name $dtstmt GROUP BY x.`id` ORDER BY x.`id` DESC";

            $ftqry = mysqli_query($con,$sql);
            
            $i = 1;

            while ($fetch= mysqli_fetch_object($ftqry)) {

            if ((($fetch->godown_keeper == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_mngr == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_incharge == $_SESSION['ERP_SESS_ID'])))
            {
            $sql_fetchm = mysqli_query($con, "SELECT sum(y.`shrt_excs`) as `all_fnl` FROM `prj_shot_mrn_pr` y WHERE  y.`mrn_id` = " . $fetch->id . " GROUP BY y.`mrn_id`");
            $show1 = mysqli_fetch_object($sql_fetchm);

            $shrt_nw_qry1 = mysqli_query($con, "SELECT SUM(p.`totl`) as smrn_qty_disp,p.`status` FROM (SELECT x.`smrn_qty_disp` as totl,  a.`status` FROM `prj_smrn_material_received` x,`prj_smrn` a WHERE x.`unique_id` = a.`unique_id` AND a.`status` <> 0 AND a.`ref_mrn_id` ='" . $fetch->id . "' GROUP BY x.`smrn_matid`) AS p");
            $row2 = mysqli_fetch_object($shrt_nw_qry1);

            $shrt_nw_qry = mysqli_query($con, "SELECT SUM(x.`mrn_qty_recv`)as`all_shrt` FROM `prj_shot_smrn_pr` x,`prj_smrn` a  WHERE x.`smrn_id` = a.`id` AND a.`status` <> 0 AND a.`ref_mrn_id` ='" . $fetch->id . "' GROUP BY  x.`mrn_id`");
            
            $row1 = mysqli_fetch_object($shrt_nw_qry);

            $show = false;
            if (mysqli_affected_rows($con) > 0)
            {
            $tot_shrt = $row2->smrn_qty_disp - $row1->all_shrt;
            //if ($tot_shrt > 0)
            if ($row2->status <> 3 || ($row2->status == 3 && $tot_shrt > 0))
            {
            $show = true;
            }
            }
            else
            {
            if ($show1->all_fnl > 0)
            {
            $show = true;
            }
            }
            if ($show)
            {
            ?>
            <tr class="cont">
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->mrn_no; ?></td>
                <td><?php if($fetch->mrn_dte == '0000-00-00'){ echo 'NA';} else{ echo $fetch->mrn_dte;} ?></td>
                <td><?php echo $fetch->invc_dte; ?></td>
                <td><?php echo $fetch->inv_no; ?></td>
                <td><?php echo $fetch->supplier_name; ?></td>
                <td><?php echo $fetch->inventory_name; ?></td>
                <td><?php echo $status;?></td>
            </tr>
            <?php $i++;}}}?>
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