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
    Qoutation Report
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
      $filename="qoutation_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['project_id']) && $_GET['project_id']!=""){
            $project_id = $_GET['project_id'];
            }else{
            $project_id ="";  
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

            if($project_id!=""){
                    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
                    $result10 = mysqli_query($con,$p_sql);
                    $fetch10=mysqli_fetch_object($result10);
            }
            if($supl_name!=""){
                $s_sql="SELECT * FROM prj_supplier WHERE id='$supl_name' AND status='1'";
                    $result11 = mysqli_query($con,$s_sql);
                    $fetch11=mysqli_fetch_object($result11);
                }
                    

        ?>
        <?php if($_GET['project_id'] != "" || $_GET['supl_name'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($project_id!=""){
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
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
        <h5>From Date:(<?php echo $_GET['date1'];?>) To Date:(<?php echo $_GET['date2'];?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
     	<thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl.no</th>
                <th>Dispatch Date</th>
                <th>Invoice No.</th>                                            
                <th>Supplier Name</th>
                <th>Project Name</th>
                <th>Godown Name</th>
            </tr>
        </thead>

    	<tbody>
          <?php
                        
            if(isset($_GET['project_id']) && $_GET['project_id']!=''){
            $project_id = mysqli_real_escape_string($con,$_GET['project_id']);
            $srch_pct_id="x.prj_id='$project_id'";
            }else{
            $srch_pct_id="1=1";   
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
            $dtstmt="AND DATE(x.dispatch_date) BETWEEN '$date1' AND '$date2'";
            }else{
            $dtstmt="AND 1=1";
            }

            $sql="SELECT DISTINCT(x.`unique_id`),x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '0' AND $srch_pct_id $srch_supl_name $dtstmt GROUP BY x.`unique_id` ORDER BY x.`id` DESC";

            $ftqry = mysqli_query($con,$sql);
            
            $i = 1;

           while ($fetchp= mysqli_fetch_object($ftqry)) {
            ?>
            <tr class="cont">

                <td><?php echo $i; ?></td>
                <td><?php echo $fetchp->dispatch_date; ?></td> 
                <td><?php $fetqry = mysqli_query($con,"SELECT `inv_no` FROM `prj_dispatch` WHERE  `status`='1' AND `unique_id`=".$fetchp->unique_id);
                while($fetres = mysqli_fetch_object($fetqry)){
                echo $fetres->inv_no."<br />";
                }
                ?></td>                                           
                <td><?php echo $fetchp->supplier_name;?></td>
                <td><?php echo $fetchp->pname;?></td>
                <td><?php echo $fetchp->inventory_name; ?></td>
            </tr>
            <?php $i++;}?>
        </tbody>
    </table>
  </div>
 </div>
<?php }?>
<?php
    if((isset($_GET['type'])) && $_GET['type']==2){
      $filename="qoutation_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['project_id']) && $_GET['project_id']!=""){
            $project_id = $_GET['project_id'];
            }else{
            $project_id ="";  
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

            if($project_id!=""){
                    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
                    $result10 = mysqli_query($con,$p_sql);
                    $fetch10=mysqli_fetch_object($result10);
            }
            if($supl_name!=""){
                $s_sql="SELECT * FROM prj_supplier WHERE id='$supl_name' AND status='1'";
                    $result11 = mysqli_query($con,$s_sql);
                    $fetch11=mysqli_fetch_object($result11);
                }
                    

        ?>
        <?php if($_GET['project_id'] != "" || $_GET['supl_name'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($project_id!=""){
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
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
        <h5>From Date:(<?php echo $_GET['date1'];?>) To Date:(<?php echo $_GET['date2'];?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
        <thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl.no</th>
                <th>Dispatch Date</th>
                <th>Invoice No.</th>                                            
                <th>Supplier Name</th>
                <th>Project Name</th>
                <th>Godown Name</th>
            </tr>
        </thead>

        <tbody>
          <?php
                        
            if(isset($_GET['project_id']) && $_GET['project_id']!=''){
            $project_id = mysqli_real_escape_string($con,$_GET['project_id']);
            $srch_pct_id="x.prj_id='$project_id'";
            }else{
            $srch_pct_id="1=1";   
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
            $dtstmt="AND DATE(x.dispatch_date) BETWEEN '$date1' AND '$date2'";
            }else{
            $dtstmt="AND 1=1";
            }

            $sql="SELECT DISTINCT(x.`unique_id`),x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '1' AND $srch_pct_id $srch_supl_name $dtstmt GROUP BY x.`unique_id` ORDER BY x.`id` DESC";

            $ftqry = mysqli_query($con,$sql);
            
            $i = 1;

           while ($fetchp= mysqli_fetch_object($ftqry)) {
            ?>
            <tr class="cont">

                <td><?php echo $i; ?></td>
                <td><?php echo $fetchp->dispatch_date; ?></td> 
                <td><?php $fetqry = mysqli_query($con,"SELECT `inv_no` FROM `prj_dispatch` WHERE  `status`='1' AND `unique_id`=".$fetchp->unique_id);
                while($fetres = mysqli_fetch_object($fetqry)){
                echo $fetres->inv_no."<br />";
                }
                ?></td>                                           
                <td><?php echo $fetchp->supplier_name;?></td>
                <td><?php echo $fetchp->pname;?></td>
                <td><?php echo $fetchp->inventory_name; ?></td>
            </tr>
            <?php $i++;}?>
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