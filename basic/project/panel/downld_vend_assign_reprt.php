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
    Project Vendor Assign Report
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

			$vndr_id = $_GET['vndr_id'];
            $pct_id = $_GET['pct_id'];
            $spct_id = $_GET['spct_id'];
            if($vndr_id!=""){
				    $result9 = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
				    $fetch9=mysqli_fetch_object($result9);
            }

            if($pct_id!=""){
                    $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$pct_id'");
                    $fetch10=mysqli_fetch_object($result10);
            }

            if($spct_id!=""){
                    $result11 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$spct_id'");
                    $fetch11=mysqli_fetch_object($result11);
            }

        ?>
        <?php if($vndr_id!="" || $pct_id!="" || $spct_id!=""){?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($vndr_id!=""){
        ?>
        <h5>Vendor Name:(<?php echo $fetch9->vendor_name;?>)</h5>
        <?php
            }
        if($pct_id!=""){ 
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
        <?php
            }
        if($spct_id!=""){
        ?>
        <h5>Sub Project Name:(<?php echo $fetch11->spname;?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
		 	<thead style="border:1px solid; border-collapse: none;">
        <tr>
            <th>SL. NO.</th>
            <th>JO NO.</th>
            <th>PROJ</th>
            <th>SUB PROJ</th>
            <th>DIST</th>
            <th>BLOCK</th>
            <th>GP</th>
            <th>VILLAGE</th>
            <th>HABITAT</th>
            <th>BM</th>
            <th>UNIT</th>
            <th>STATUS</th>
        </tr>
      </thead>

			<tbody>
      <?php
      //1st
        if(isset($_GET['vndr_id']) && $_GET['vndr_id']!=''){
        $s_vndr_id=$_GET['vndr_id'];
        $srch_vndr_id="x.`vendor_id`='$s_vndr_id'";
        }else{
        $srch_vndr_id="1=1";   
        }

        if(isset($_GET['pct_id']) && $_GET['pct_id']!=''){
        $s_pct_id=$_GET['pct_id'];
        $srch_pct_id="AND e.project_name='$s_pct_id'";
        }else{
        $srch_pct_id="AND 1=1";   
        }

        if(isset($_GET['spct_id']) && $_GET['spct_id']!=''){
        $s_spct_id=$_GET['spct_id'];
        $srch_spct_id="AND x.spj_id='$s_spct_id'";
        }else{
        $srch_spct_id="AND 1=1";   
        }

        $sql1="SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id AND $srch_vndr_id AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` $srch_pct_id $srch_spct_id GROUP BY y.habitat order by x.vendor_jo ";
        $ftqry = mysqli_query($con,$sql1);

        $count1=mysqli_num_rows($ftqry);
        $i = 1;
        while ($fetch= mysqli_fetch_object($ftqry)) {
      ?>
        <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $fetch->vendor_jo ?></td>
        <td>
        <?php
        $pro = $fetch->project_name; 
        echo $projnm = getDtls($con,'pname','prj_project','id',$pro);



        ?>

        </td>
            <td> 
            <?php 
            $sub_proj = $fetch->spj_id;
            $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_proj'") or die($con);
            $get_subprj = mysqli_fetch_object($get_subname);
            echo $sub_name =  $get_subprj->spname;
            ?>   
            </td>
            <td><?php echo $fetch->distname; ?></td>
            <td><?php echo $fetch->blockname; ?></td>
            <td><?php echo $fetch->gpname; ?></td>
            <td><?php echo $fetch->villagename; ?></td>
            <td><?php echo $fetch->habitat; ?></td>
            <td><?php
            $wd = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$fetch->bms' ");
            $sub_bmsname = mysqli_fetch_object($wd);
            echo $sub_bmsname->sub_bms;
            ?></td>
            <td><?php echo $fetch->qty; ?></td>

            <td>
            <?php  $status = $fetch->status;?>
            <?php  if($status=='0'){?> 
            <span style="font-size:11px; color:red;">CANCEL</span>
            <?php }?>    
            <?php  
            if($status=='2'){

            echo '<span style="font-size:11px; color:red;">CLOSE</span>';
            }        

            ?>

            <?php 
            if($status=='1'){

            $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$pro' AND sub_prj_id = '$sub_proj' AND sub_work = '$fetch->bms' AND vendor_name = '$vndr_id' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and work_percent=100"); 

            $get_data = mysqli_num_rows($workqry); 

            if($get_data>0){

            echo '<span style="font-size:11px; color:red;">COMPLETED</span>';
            }else{

            echo '<span style="font-size:11px; color:green;">PROGRESS</span>';
            }

            }
            ?>


            </td>

        </tr> 
        <?php $i++; }?>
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

            $vndr_id = $_GET['vndr_id'];
            $pct_id = $_GET['pct_id'];
            $spct_id = $_GET['spct_id'];
            if($vndr_id!=""){
                    $result9 = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr_id'");
                    $fetch9=mysqli_fetch_object($result9);
            }

            if($pct_id!=""){
                    $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$pct_id'");
                    $fetch10=mysqli_fetch_object($result10);
            }

            if($spct_id!=""){
                    $result11 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$spct_id'");
                    $fetch11=mysqli_fetch_object($result11);
            }

        ?>
        <?php if($vndr_id!="" || $pct_id!="" || $spct_id!=""){?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($vndr_id!=""){
        ?>
        <h5>Vendor Name:(<?php echo $fetch9->vendor_name;?>)</h5>
        <?php
            }
        if($pct_id!=""){ 
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
        <?php
            }
        if($spct_id!=""){
        ?>
        <h5>Sub Project Name:(<?php echo $fetch11->spname;?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
            <thead style="border:1px solid; border-collapse: none;">
        <tr>
            <th>SL. NO.</th>
            <th>JO NO.</th>
            <th>PROJ</th>
            <th>SUB PROJ</th>
            <th>DIST</th>
            <th>BLOCK</th>
            <th>GP</th>
            <th>VILLAGE</th>
            <th>HABITAT</th>
            <th>BM</th>
            <th>UNIT</th>
            <th>STATUS</th>
        </tr>
      </thead>

            <tbody>
      <?php
      //1st
        if(isset($_GET['vndr_id']) && $_GET['vndr_id']!=''){
        $s_vndr_id=$_GET['vndr_id'];
        $srch_vndr_id="x.`vendor_id`='$s_vndr_id'";
        }else{
        $srch_vndr_id="1=1";   
        }

        if(isset($_GET['pct_id']) && $_GET['pct_id']!=''){
        $s_pct_id=$_GET['pct_id'];
        $srch_pct_id="AND e.project_name='$s_pct_id'";
        }else{
        $srch_pct_id="AND 1=1";   
        }

        if(isset($_GET['spct_id']) && $_GET['spct_id']!=''){
        $s_spct_id=$_GET['spct_id'];
        $srch_spct_id="AND x.spj_id='$s_spct_id'";
        }else{
        $srch_spct_id="AND 1=1";   
        }

        $sql1="SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id AND $srch_vndr_id AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` AND x.status='2' $srch_pct_id $srch_spct_id GROUP BY y.habitat order by x.vendor_jo ";
        $ftqry = mysqli_query($con,$sql1);

        $count1=mysqli_num_rows($ftqry);
        $i = 1;
        while ($fetch= mysqli_fetch_object($ftqry)) {
      ?>
        <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $fetch->vendor_jo ?></td>
        <td>
        <?php
        $pro = $fetch->project_name; 
        echo $projnm = getDtls($con,'pname','prj_project','id',$pro);



        ?>

        </td>
            <td> 
            <?php 
            $sub_proj = $fetch->spj_id;
            $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_proj'") or die($con);
            $get_subprj = mysqli_fetch_object($get_subname);
            echo $sub_name =  $get_subprj->spname;
            ?>   
            </td>
            <td><?php echo $fetch->distname; ?></td>
            <td><?php echo $fetch->blockname; ?></td>
            <td><?php echo $fetch->gpname; ?></td>
            <td><?php echo $fetch->villagename; ?></td>
            <td><?php echo $fetch->habitat; ?></td>
            <td><?php
            $wd = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$fetch->bms' ");
            $sub_bmsname = mysqli_fetch_object($wd);
            echo $sub_bmsname->sub_bms;
            ?></td>
            <td><?php echo $fetch->qty; ?></td>

            <td>
            <?php  $status = $fetch->status;?>
            <?php  if($status=='0'){?> 
            <span style="font-size:11px; color:red;">CANCEL</span>
            <?php }?>    
            <?php  
            if($status=='2'){

            echo '<span style="font-size:11px; color:red;">CLOSE</span>';
            }        

            ?>

            <?php 
            if($status=='1'){

            $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$pro' AND sub_prj_id = '$sub_proj' AND sub_work = '$fetch->bms' AND vendor_name = '$vndr_id' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and work_percent=100"); 

            $get_data = mysqli_num_rows($workqry); 

            if($get_data>0){

            echo '<span style="font-size:11px; color:red;">COMPLETED</span>';
            }else{

            echo '<span style="font-size:11px; color:green;">PROGRESS</span>';
            }

            }
            ?>


            </td>

        </tr> 
        <?php $i++; }?>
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