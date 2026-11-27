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
    Project Village Assign Report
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
      $filename="work_reg_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php

			$project = $_GET['project'];
            $subproj = $_GET['subproj'];
            $bm = $_GET['bm'];
            

            if($project!=""){
                    $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$project' AND status='1'");
                    $fetch10=mysqli_fetch_object($result10);
            }

            if($subproj!=""){
                    $result11 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$subproj' AND status='1'");
                    $fetch11=mysqli_fetch_object($result11);
            }
            if($bm!=""){
                    $result12 = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE id = '$bm' AND bms_type = 'Work'");
                    $fetch12=mysqli_fetch_object($result12);
            }

        ?>
        <?php if($project!="" || $subproj!="" || $bm!=""){?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($project!=""){
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
        <?php
            }
        if($subproj!=""){ 
        ?>
        <h5>Sub Project Name:(<?php echo $fetch11->spname;?>)</h5>
        <?php
            }
        if($bm!=""){
        ?>
        <h5>BM:(<?php echo $fetch12->sub_bms;?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
		 	<thead style="border:1px solid; border-collapse: none;">
        <tr>
            <th>S/N</th>
            <th>DIST</th>
            <th>BLOCK</th>
            <th>GP</th>
            <th>HABITAT</th>
            <th>BM</th>
            <th>UNIT</th>
            <th>ASSIGNED</th>
            <th>PENDING</th>
            
        </tr>
      </thead>

			<tbody>
      <?php
      //1st

        if(isset($_GET['project']) && $_GET['project']!=''){
        $s_pct_id=$_GET['project'];
        $srch_pct_id="z.project_name='$s_pct_id'";
        }else{
        $srch_pct_id="AND 1=1";   
        }

        if(isset($_GET['subproj']) && $_GET['subproj']!=''){
        $s_spct_id=$_GET['subproj'];
        $srch_spct_id="AND y.sp_name='$s_spct_id'";
        }else{
        $srch_spct_id="AND 1=1";   
        }
        if(isset($_GET['bm']) && $_GET['bm']!=''){
        $s_bm=$_GET['bm'];
        $srch_bms="AND f.bms='$s_bm'";
        }else{
        $srch_bms="AND 1=1";   
        }

        $sql1="SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, f.bms,f.qty as assigqty,g.sub_bms,d.`villagename`,z.id FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d ,prj_vendor_assign e,prj_vndr_bms_assign f,prj_sub_bms g WHERE $srch_pct_id $srch_spct_id AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND  d.`id`=x.`vid` AND e.project_id = z.id AND e.`unique_id`=f.`unique_id` AND f.bms=g.id  AND x.`habitatname`=f.`habitat` $srch_bms group by x.`habitatname`,f.bms ";
        $ftqry = mysqli_query($con,$sql1);

        $count1=mysqli_num_rows($ftqry);
        $i = 1;
        while ($get_val= mysqli_fetch_object($ftqry)) {

        ?>
        <tr>
        <td><?=$i;?></td>
            <td><?=$get_val->distname?></td>
            <td><?=$get_val->blockname?></td>
            <td><?=$get_val->gpname?></td>
            <td><?=$get_val->habitatname?></td>
            <td><?=$get_val->sub_bms?></td>
            <td>

            <?php 
            //Fetch Bom labour work expense  vendor qty

            $sql_work_qty = mysqli_query($con,"SELECT a.*  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$get_val->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` =  '$project' "); 
            if(mysqli_num_rows($sql_work_qty)>0)
            {
            $sql_work_qty = mysqli_query($con,"SELECT SUM(a.vendor_qty) as total_vendor_qty  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$get_val->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` = '$project' "); 

            $row_work_qty=mysqli_fetch_object($sql_work_qty);
            $work_qty=$row_work_qty->total_vendor_qty;
            }
            else
            {
            $work_qty=1;
            }
            $qty = $get_val->qty;
            echo $unit = $work_qty*$qty;
            ?>     
            </td>
            <td><?=$get_val->assigqty?></td>
            <td><?php $pend = $unit - $get_val->assigqty; ?><?php echo $pend;?>  </td>
          </tr> 


        <?php 

        $i++;
        } 


        ?>
      </tbody>
    </table>
  </div>
 </div>
<?php }?>
<?php
    if((isset($_GET['type'])) && $_GET['type']==2){
      $filename="work_reg_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
            $project = $_GET['project'];
            $subproj = $_GET['subproj'];
            $bm = $_GET['bm'];
            $pend = $_GET['pend'];

            if($project!=""){
                    $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$project' AND status='1'");
                    $fetch10=mysqli_fetch_object($result10);
            }

            if($subproj!=""){
                    $result11 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$subproj' AND status='1'");
                    $fetch11=mysqli_fetch_object($result11);
            }
            if($bm!=""){
                    $result12 = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE id = '$bm' AND bms_type = 'Work'");
                    $fetch12=mysqli_fetch_object($result12);
            }

        ?>
        <?php if($project!="" || $subproj!="" || $bm!="" || $pend!=""){?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($project!=""){
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
        <?php
            }
        if($subproj!=""){ 
        ?>
        <h5>Sub Project Name:(<?php echo $fetch11->spname;?>)</h5>
        <?php
            }
        if($bm!=""){
        ?>
        <h5>BM:(<?php echo $fetch12->sub_bms;?>)</h5>
        <?php
            }
        if($pend!=""){
        ?>
        <h5>Option:Pending</h5>
        <?php
            }
        }
        ?>
        
    </h4>
    <table>
            <thead style="border:1px solid; border-collapse: none;">
        <tr>
            <th>S/N</th>
            <th>DIST</th>
            <th>BLOCK</th>
            <th>GP</th>
            <th>HABITAT</th>
            <th>BM</th>
            <th>UNIT</th>
            <th>ASSIGNED</th>
            <th>PENDING</th>
        </tr>
      </thead>

            <tbody>
      <?php
      //1st
        if(isset($_GET['project']) && $_GET['project']!=''){
        $s_pct_id=$_GET['project'];
        $srch_pct_id="z.project_name='$s_pct_id'";
        }else{
        $srch_pct_id="AND 1=1";   
        }

        if(isset($_GET['subproj']) && $_GET['subproj']!=''){
        $s_spct_id=$_GET['subproj'];
        $srch_spct_id="AND y.sp_name='$s_spct_id'";
        }else{
        $srch_spct_id="AND 1=1";   
        }
        if(isset($_GET['bm']) && $_GET['bm']!=''){
        $s_bm=$_GET['bm'];
        $srch_bms="AND f.bms='$s_bm'";
        }else{
        $srch_bms="AND 1=1";   
        }

        $sql1="SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, f.bms,f.qty as assigqty,g.sub_bms,d.`villagename`,z.id FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d ,prj_vendor_assign e,prj_vndr_bms_assign f,prj_sub_bms g WHERE $srch_pct_id $srch_spct_id AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND  d.`id`=x.`vid` AND e.project_id = z.id AND e.`unique_id`=f.`unique_id` AND f.bms=g.id  AND x.`habitatname`=f.`habitat` $srch_bms  group by x.`habitatname`,f.bms ";
        $ftqry = mysqli_query($con,$sql1);

        $count1=mysqli_num_rows($ftqry);
        $i = 1;
        while ($get_val= mysqli_fetch_object($ftqry)) {

        $sql_work_qty = mysqli_query($con,"SELECT a.*  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$get_val->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` =  '$project' "); 
        if(mysqli_num_rows($sql_work_qty)>0)
        {
        $sql_work_qty = mysqli_query($con,"SELECT SUM(a.vendor_qty) as total_vendor_qty  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$get_val->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` = '$project' "); 

        $row_work_qty=mysqli_fetch_object($sql_work_qty);
        $work_qty=$row_work_qty->total_vendor_qty;
        }
        else
        {
        $work_qty=1;
        }
        $qty = $get_val->qty;
        $unit = $work_qty*$qty;
        $pend = $unit - $get_val->assigqty;
        if($pend>0)
        {


        ?>


        <tr>
          <td><?=$i;?></td>
          <td><?=$get_val->distname?></td>
          <td><?=$get_val->blockname?></td>
          <td><?=$get_val->gpname?></td>
          <td><?=$get_val->habitatname?></td>
          <td><?=$get_val->sub_bms?></td>
          <td>


          <?php 
          //Fetch Bom labour work expense  vendor qty

          $sql_work_qty = mysqli_query($con,"SELECT a.*  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$get_val->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` =  '$project' "); 
          if(mysqli_num_rows($sql_work_qty)>0)
          {
          $sql_work_qty = mysqli_query($con,"SELECT SUM(a.vendor_qty) as total_vendor_qty  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$get_val->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` = '$project' "); 

          $row_work_qty=mysqli_fetch_object($sql_work_qty);
          $work_qty=$row_work_qty->total_vendor_qty;
          }
          else
          {
          $work_qty=1;
          }
          $qty = $get_val->qty;
          echo $unit = $work_qty*$qty;
          ?>

          </td>
          <td><?=$get_val->assigqty?></td>
          <td><?php $pend = $unit - $get_val->assigqty; ?><?php echo $pend;?>  </td>
          
        </tr> 



        <?php 
        }
        $i++;
        } 


        ?>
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