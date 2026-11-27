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
                $srch_supl_name="AND x.supl_name LIKE '%".$supl_name."%'";
                $s_sql="SELECT x.*,y.`pname`,a.`prj_type` FROM `prj_cs_quotation_original` x, `prj_project` y,`prj_rfq` z,`mstr_rate_rqst_type` a WHERE x.`prj_id` = y.`id` AND z.`prj_type`= a.`id` AND x.`rfq_no`= z.`id` $srch_supl_name AND x.`status`='1' ORDER BY x.`id` DESC LIMIT 0,1";
                    $result11 = mysqli_query($con,$s_sql);
                    $fetch11=mysqli_fetch_object($result11);
                }else{
                $srch_supl_name="AND 1=1";
                $s_sql="SELECT x.*,y.`pname`,a.`prj_type` FROM `prj_cs_quotation_original` x, `prj_project` y,`prj_rfq` z,`mstr_rate_rqst_type` a WHERE x.`prj_id` = y.`id` AND z.`prj_type`= a.`id` AND x.`rfq_no`= z.`id` $srch_supl_name AND x.`status`='1' ORDER BY x.`id` DESC LIMIT 0,1";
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
        <h5>Supplier Name:(<?php echo $fetch11->supl_name;?>)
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
                <th>Sl. No</th>
                <th>Quotation No</th>
                <th>Project Type</th>
                <th>Project Name</th>                                            
                <th>Supplier Name</th>
                <th>Date Of Quotation</th>
            </tr>
        </thead>

    	<tbody>
          <?php
                        
            if(isset($_GET['project_id']) && $_GET['project_id']!=''){
            $project_id=$_GET['project_id'];
            $srch_pct_id="x.prj_id='$project_id'";
            }else{
            $srch_pct_id="1=1";   
            }

            if(isset($_GET['supl_name']) && $_GET['supl_name']!=''){
            $supl_name=$_GET['supl_name'];
            $srch_supl_name="AND x.supl_name LIKE '%".$supl_name."%'";
            }else{
            $srch_supl_name="AND 1=1";   
            }

            if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
            //echo "hii";exit;
            $date1=$_GET['date1'];
            $date2=$_GET['date2'];
            $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
            }else{
            $dtstmt="AND 1=1";
            }

            $sql="SELECT x.*,y.`pname`,a.`prj_type` FROM `prj_cs_quotation_original` x, `prj_project` y,`prj_rfq` z,`mstr_rate_rqst_type` a WHERE x.`prj_id` = y.`id` AND z.`prj_type`= a.`id` AND x.`rfq_no`= z.`id` AND $srch_pct_id $srch_supl_name $dtstmt AND x.`status`='1' ORDER BY x.`id` DESC";

            $ftqry = mysqli_query($con,$sql);
            
            $i = 1;

           while ($fetchp= mysqli_fetch_object($ftqry)) {
            ?>
            <tr class="cont">

                <td><?php echo $i; ?></td> 
                <td><?php echo $fetchp->quote_no; ?></td>
                <td><?php echo $fetchp->prj_type; ?></td>
                <td><?php echo $fetchp->pname; ?></td>
                
                <td><?php echo $fetchp->supl_name; ?></td>
                <td><?php echo $fetchp->created_on; ?></td>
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