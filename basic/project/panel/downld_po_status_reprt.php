<?php 
 error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");
 require_once('function.php');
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
    Procurement Order Status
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
      $filename="po_status_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
            if(isset($_GET['project_id'])){
            $project_id = $_GET['project_id'];
            }else{
            $project_id ="";  
            }
            if(isset($_GET['date1'])){
            $date_1 = $_GET['date1'];
            }else{
            $date_1 ="";  
            }
            if(isset($_GET['date2'])){
            $date_2 = $_GET['date2'];
            }else{
            $date_2 ="";  
            }
            if(isset($_GET['status'])){
            $status = $_GET['status'];
            }else{
            $status ="";  
            }

            if($project_id!=""){
                    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
                    $result10 = mysqli_query($con,$p_sql);
                    $fetch10=mysqli_fetch_object($result10);
            }

        ?>
        <?php if($project_id!="" || $date_1!="" || $date_2!="" || $status!=""){?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($project_id!=""){
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
        <?php
        }if($date_1!="" && $date_2!=""){
        ?>
        <h5>Start Date:(<?php echo $date_1;?>) To Date:(<?php echo $date_2;?>)</h5>
        <?php
        }if($status!=""){
        ?>
        <h5>Status :(<?php if($_GET['status']==1){ echo "Completed";}elseif($_GET['status']==2){echo "Progress";}elseif($_GET['status']==3){echo "Pending";}elseif($_GET['status']==4){echo "ALL";}?>)</h5>
        <?php
        }
        ?>
    </h4>
    <table>
		 	<thead style="border:1px solid; border-collapse: none;">
        <tr>
            <th>Sl. No</th>
            <th>PO No</th>
            <th>Date</th>
            <th>Project</th>
            <th>Complete Date</th>
            <th>Ageing</th>
            <th>Status</th>
        </tr>
      </thead>

			<tbody>
      <?php
      //1st

        if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $project_id=$_GET['project_id'];
        $srch_pct_id="x.prj_id='$project_id'";
        }else{
        $srch_pct_id="1=1";   
        }
        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";
        }
        $sql="SELECT x.po_no, x.created_on, x.prj_id, y.*, z.material_name as mat, a.pname FROM prj_po_order x, prj_dispatch_initial_po_material y, prj_material z, prj_project a WHERE x.po_no=y.po_no AND y.modl_id=z.id AND x.prj_id=a.id AND $srch_pct_id $dtstmt GROUP BY x.po_no ORDER BY x.po_no asc";

        $result = mysqli_query($con,$sql);
        }

        //$count1=mysqli_num_rows($ftqry1);
        $i = 1;
        while($nwobj = mysqli_fetch_object($result)) {
        $qrt1 = mysqli_query($con,"SELECT SUM(ordr_qty) as ttl_ordr FROM prj_dispatch_initial_po_material WHERE po_no = '$nwobj->po_no' ");
        $ftc2 = mysqli_fetch_object($qrt1);

        $qrt2 = mysqli_query($con,"SELECT SUM(dispatched_qty) as ttl_disp FROM prj_dispatch_initial_po_material WHERE po_no = '$nwobj->po_no'");
        $ftc1 = mysqli_fetch_object($qrt2);

        if(isset($_GET['status']) && $_GET['status']!="" && $_GET['status']!=4){
        if($_GET['status']==1){
        $srch_status=$ftc1->ttl_disp>=$ftc2->ttl_ordr;
        }
        if($_GET['status']==2){
        $srch_status=$ftc1->ttl_disp<$ftc2->ttl_ordr && $ftc1->ttl_disp!=0;
        }
        if($_GET['status']==3){
        $srch_status=$ftc1->ttl_disp==0;
        }
        }else{
        $srch_status="1=1";   
        }
        if($srch_status){
        //echo $srch_status;
        ?>
        <tr class="cont">

            <td><?php echo $i;?></td>
            <td><?php echo $nwobj->po_no; ?></td>
            <td><?php echo $nwobj->created_on; ?></td>
            <td><?php echo $nwobj->pname; ?></td>
            <td>
            <?php
                
                $qry3 = mysqli_query($con,"SELECT x.created_on FROM prj_dispatch x, prj_dispatch_initial_po_material y WHERE y.po_no = '$nwobj->po_no' AND x.`unique_id` = y.`unique_id` ORDER BY x.created_on DESC LIMIT 1 ");
                $ftc3 = mysqli_fetch_object($qry3);

                if(isset($ftc3->created_on)){echo $ftc3->created_on;}else{echo '';}
            ?>
            </td>
            <td>
                <?php
                if(isset($nwobj->created_on) && isset($ftc3->created_on)){
                    $start_dte = strtotime($nwobj->created_on);
                    $end_dte = strtotime($ftc3->created_on);
                    $sec = $end_dte-$start_dte;
                    $res = ceil($sec/86400);
                    
                        echo $res." days";
                    }else{
                        $start_dte = strtotime($nwobj->created_on);
                        $enddate=date('Y-m-d H:i:s');
                        $end_dte = strtotime($enddate);
                        $sec = $end_dte-$start_dte;
                        $res = ceil($sec/86400);
                            echo $res." days";
                        //echo '';
                    }
                ?>
            </td>
            <td>
                <?php  
                if($ftc1->ttl_disp>=$ftc2->ttl_ordr){
                echo "<b id='green' style='color:green;font-weight:bold;'>" ."Completed"."</b>"; 
                }elseif($ftc1->ttl_disp<$ftc2->ttl_ordr && $ftc1->ttl_disp!=0){
                echo "<b id='orange' style='color:orange;font-weight:bold;'>" ."Progress"; 
                } elseif($ftc1->ttl_disp==0) { echo "<b id='red' style='color:red;font-weight:bold;'>" ."Pending"; 
                } 
                ?>
            </td>
        </tr>
        <?php $i++;} } ?>
      </tbody>
    </table>
  </div>
 </div>
<?php }?>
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
$mpdf->Output("$filename".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
//$mpdf->Output();


?>