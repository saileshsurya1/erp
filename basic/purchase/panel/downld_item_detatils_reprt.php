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
$filename="item_enquiry_rprt1".date("Y-m-d");
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">

    Item Enquiry Details
</div>');
}else{
$filename="item_enquiry_rprt2".date("Y-m-d");
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">

    Item Enquiry Report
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
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['mid']) && $_GET['mid']!=""){
            $mid = $_GET['mid'];
            }else{
            $mid ="";  
            }

            if($mid!=""){
                    $mat = "SELECT * FROM `prj_material` WHERE id = '$mid' AND status= '1'";
                    $ftchmat = mysqli_query($con,$mat);
                    $fetch10= mysqli_fetch_object($ftchmat);
            }
                    

        ?>
        <?php if($_GET['mid'] != ""){?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($mid!=""){
        ?>
        <h5>Material Name:(<?php echo $fetch10->material_name;?>)</h5>
        <?php
        }
        }
        ?>
    </h4>
    <table>
     	<thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Group</th>
                <th>Wattage</th>
                <th>HSN Code</th>
                <th>GST Rate</th>
                <th>Category</th>
            </tr>
        </thead>

    	<tbody>
          <?php
                        
            if(isset($_GET['mid']) && $_GET['mid']!=''){
            $mtid=$_GET['mid'];
            

            $sql="SELECT * FROM `prj_item_enq` WHERE matid='$mtid' AND status='1'";

            $ftqry = mysqli_query($con,$sql);
            if(mysqli_num_rows($ftqry) > 0){
            $i = 1;

           while ($fetchmt= mysqli_fetch_object($ftqry)) {
            ?>
            <tr class="cont">

                <td>
                <?php if(isset($fetchmt->mat_group)){ echo $fetchmt->mat_group;}?>
                </td>
                <td><?php if(isset($fetchmt->wattage)){ echo $fetchmt->wattage." WP";}?></td>
                <td><?php if(isset($fetchmt->hsn_code)){ echo $fetchmt->hsn_code;}?></td>
                <td><?php if(isset($fetchmt->gst_rate)){ echo $fetchmt->gst_rate." %";}?></td>
                <td>
                <?php if(isset($fetchmt->category)){ echo $fetchmt->category;}?>
                </td>
            </tr>
            <?php $i++;}}}?>
        </tbody>
    </table>
  </div>
 </div>
<?php }?>
<?php
    if((isset($_GET['type'])) && $_GET['type']==2){
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['mid']) && $_GET['mid']!=""){
            $mid = $_GET['mid'];
            }else{
            $mid ="";  
            }

            if($mid!=""){
                    $mat = "SELECT * FROM `prj_material` WHERE id = '$mid' AND status= '1'";
                    $ftchmat = mysqli_query($con,$mat);
                    $fetch10= mysqli_fetch_object($ftchmat);
            }
                    

        ?>
        <?php if($_GET['mid'] != ""){?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($mid!=""){
        ?>
        <h5>Material Name:(<?php echo $fetch10->material_name;?>)</h5>
        <?php
        }
        }
        ?>
    </h4>
    <table>
        <thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl. No</th>
                <th>Supplier Name</th>
                <th>Supplier Address</th>
                <th>Supplier Mail ID</th>
                <th>Supplier Contact</th>
                <th>Pay Conditions</th>
                <th>Ratings</th>
                <th>Remarks</th>
            </tr>
        </thead>

        <tbody>
          <?php
                        
            if(isset($_GET['mid']) && $_GET['mid']!=''){
            $mtid=$_GET['mid'];
            

            $sql="SELECT y.*,z.`supplier_name` FROM `prj_item_enq` x, `prj_item_details` y, `prj_supplier` z WHERE x.`matid` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`suplr_id` = z.`id` AND y.`status`='1'";

            $ftqry = mysqli_query($con,$sql);
            if(mysqli_num_rows($ftqry) > 0){
            $i = 1;

           while ($fetchp= mysqli_fetch_object($ftqry)) {
            ?>
            <tr class="cont">
                <td><?php echo $i; ?></td>
                <td>
                <?php 
                if (isset($fetchm->supplier_name)){ 
                echo $fetchm->supplier_name; 
                } ?>
                </td>
                <td>
                <?php 
                if (isset($fetchm->suplr_add)){ 
                echo $fetchm->suplr_add; 
                } ?>
                </td>
                <td>
                <?php if (isset($fetchm->suplr_mail)) { 
                echo $fetchm->suplr_mail; 
                } 
                ?>
                </td>
                <td>
                <?php if (isset($fetchm->suplr_contact)) { 
                echo $fetchm->suplr_contact; 
                } 
                ?>
                </td>
                <td>
                <?php if (isset($fetchm->pay_cndtn)) { 
                echo $fetchm->pay_cndtn; 
                } 
                ?>
                </td>
                <td>
                <?php if (isset($fetchm->rating)) { 
                echo $fetchm->rating; 
                } 
                ?>
                </td>
                <td>
                <?php if (isset($fetchm->remarks)) { 
                echo $fetchm->remarks; 
                } 
                ?>
                </td>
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