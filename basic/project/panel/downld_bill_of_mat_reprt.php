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
    Bill Of Material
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
      $filename="bill_of_mat_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
            if(isset($_GET['project_id'])){
            $project_id = $_GET['project_id'];
            }else{
            $project_id ="";  
            }
            if(isset($_GET['sub_prj'])){
            $sub_prj = $_GET['sub_prj'];
            }else{
            $sub_prj ="";  
            }

            if($project_id!=""){
                    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
                    $result10 = mysqli_query($con,$p_sql);
                    $fetch10=mysqli_fetch_object($result10);
            }
            if($sub_prj!=""){
                    $s_sql="SELECT id,spname FROM prj_subproject where id='$sub_prj'";
                    $result11 = mysqli_query($con,$s_sql);
                    $fetch11=mysqli_fetch_object($result11);
            }

        ?>
        <?php if($project_id!="" || $sub_prj!=""){?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($project_id!=""){
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
        <?php
        }
        if($sub_prj!=""){
        ?>
        <h5>Sub Project:(<?php echo $fetch11->spname;?>)
        <?php
        }
        }
        ?>
    </h4>
    <table>
		 	<thead style="border:1px solid; border-collapse: none;">
        <tr>
            <th>SL. NO.</th>
            <th>PROJECT</th>
            <th>SUB PROJECT</th>
            <th>DISPATCHED %</th>
        </tr>
      </thead>

			<tbody>
      <?php
      //1st
        if(isset($_GET['search'])){
                    
        if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $project_id=$_GET['project_id'];
        $srch_pct_id="y.project_name='$project_id'";
        }else{
        $srch_pct_id="1=1";   
        }

        if(isset($_GET['sub_prj']) && $_GET['sub_prj']!=''){
        $sub_prj=$_GET['sub_prj'];
        $srch_sub_prj="AND a.id='$sub_prj'";
        }else{
        $srch_sub_prj="AND 1=1";   
        }

        $sql="SELECT x.`project_name` as proj, y.`id`, y.`project_name`, z.`pname`, z.`id` as pid, a.`spname`, a.`id` as spid FROM prj_bill_material x, prj_order y, prj_project z, prj_subproject a WHERE x.`project_name`=y.`id` AND y.`project_name`=z.`id` AND x.`sub_id`=a.`id` AND $srch_pct_id $srch_sub_prj GROUP BY spid";

        $ftqry = mysqli_query($con,$sql);
        }
        else // For Normal
        {
        $sql="SELECT x.`project_name` as proj, y.`id`, y.`project_name`, z.`pname`, z.`id` as pid, a.`spname`, a.`id` as spid FROM prj_bill_material x, prj_order y, prj_project z, prj_subproject a WHERE x.`project_name`=y.`id` AND y.`project_name`=z.`id` AND x.`sub_id`=a.`id` GROUP BY spid";

        $ftqry = mysqli_query($con,$sql); 

        } 
        $i = 1;

       while ($fetobj= mysqli_fetch_object($ftqry)) {
        ?>
        <tr class="cont">

            <td><?php echo $i; ?></td>
            <td><?php echo $fetobj->pname; ?></td>
            <td><?php echo $fetobj->spname; ?></td>
            <td>
            <?php 
            $mtqr = mysqli_query($con,"SELECT SUM(qty) as sqt FROM `prj_material_info` WHERE `project_id` = '$fetobj->id' AND `sub_id` = '$fetobj->spid'");
            $ftsm = mysqli_fetch_object($mtqr);
            $smqty = $ftsm->sqt;

            $unt = mysqli_query($con,"SELECT SUM(y.`qty`) as tunit FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = '$fetobj->id' AND x.`unique_id` = y.`unique_id`");
            $funt = mysqli_fetch_object($unt);
            $unty = $funt->tunit;

            $ttls = $smqty * $unty;

            $dspq = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dspqr FROM `prj_requisition` x, `prj_dispatch_initial_pr_material` y WHERE x.`project_name` = '$fetobj->id' AND x.`sp_id` = '$fetobj->spid' AND x.`reqno` = y.`pr_no`");
            $ftdsp = mysqli_fetch_object($dspq);
            $ttld = $ftdsp->dspqr;

            $pend = $ttls - $ttld;

            if($ttls != 0){

            $workper = (($ttls - $pend)/$ttls)*100;
            $fre = round($workper,2);
            echo round($fre,2);
            }

            ?>
            </td>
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