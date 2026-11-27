<?php 
 error_reporting(0);
 require_once('../auth.php');
 require_once('../config.php');
 require_once("../tender/mpdf/mpdf.php");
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
if(isset($_GET['type']) && ($_GET['type']=="PI" || $_GET['type']=="EI")){
    if($_GET['type']=="PI"){
    $mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: bold;">
        PI BILL RAISED DETAILS
    </div>');
    }else{
    $mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: bold;">
        EI BILL RAISED DETAILS
    </div>');
    }
}else{
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    BILL COLLECTION DETAILS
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
    if(isset($_GET['type']) && ($_GET['type']=="PI" || $_GET['type']=="EI")){
    if($_GET['type']=="PI"){
      $filename="unexecutive_raised_pidetails_rprt".date("Y-m-d");
    }else{
      $filename="unexecutive_raised_eidetails_rprt".date("Y-m-d");
    }
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
            
        
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php
        if(isset($_GET['prj_id']) && $_GET['prj_id']!=""){
          $prj_id=$_GET['prj_id'];
          $sql_prj = mysqli_query($con,"SELECT p.pname FROM  prj_project p WHERE p.id='$prj_id'");
          $getval = mysqli_fetch_object($sql_prj);
        ?>
        <h5>Project Name:<?php echo $getval->pname;?></h5>
        <?php
        }

        if(isset($_GET['sub_prj_id']) && $_GET['sub_prj_id']!=""){
          $sub_prj_id=$_GET['sub_prj_id'];
          $sql_sprj = mysqli_query($con,"SELECT s.spname FROM prj_subproject s WHERE s.id='$sub_prj_id'");
          $getval1 = mysqli_fetch_object($sql_sprj);
        ?>
        <h5>Sub Project Name:<?php echo $getval1->spname;?></h5>
        <?php
        }
        ?>
        
    </h4>
    <table>
     	<thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>SL NO.</th>
                <th>BILL Type</th>
                <th>BILL NO</th>
                <th>DATE</th>
                <th>VALUE</th>
            </tr>
        </thead>

    	<tbody>
        <?php
        if(isset($_REQUEST['type']) && $_REQUEST['type']=="PI"){
        $sql = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE approve_status='7' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'");
        //echo "SELECT * FROM coll_cmc_billprint WHERE approve_status='7' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'";
        }else{
          $sql = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE approve_status='7' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'");
        }
        
        while($fetch = mysqli_fetch_object($sql)){

        if($fetch->bill_type=="EI"){

        $sql1 = mysqli_query($con,"SELECT id,unique_id,bill_type,EI_inv_no,PI_inv_no FROM coll_cmc_billprint_ei WHERE unique_id='$fetch->unique_id' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'");
          if(mysqli_num_rows($sql1)>0){
          $fetch1 = mysqli_fetch_object($sql1);
            $inv_no=$fetch1->EI_inv_no;
            if($fetch1->PI_inv_no==""){
            $bill_type="Direct EI";
            }else{
            $bill_type="EI";
            }
          }

        }else{
          $inv_no = $fetch->inv_no ;
          $bill_type="PI";
        }
        ?>
        <tr>
            <td><?php echo $i;?></td>
            <td><?php echo $bill_type;?></td>
            <td><?php echo $inv_no;?></td>
            <td><?php echo $fetch->dated;?></td>
            <td>
            <?php
            if(isset($_REQUEST['type']) && $_REQUEST['type']=="PI"){
            $sql_amt = mysqli_query($con,"SELECT SUM(amount) AS sm FROM coll_cmc_amt_details WHERE unique_id='$fetch->unique_id'");
            }else{
            $sql_amt = mysqli_query($con,"SELECT SUM(amount) AS sm FROM coll_cmc_amt_details_ei WHERE unique_id='$fetch->unique_id'");
            }
            $fetch_sum = mysqli_fetch_object($sql_amt);

            if(isset($fetch_sum->sm)){
            $amt = $fetch_sum->sm;
            }else{
            $amt = 0;
            }

            ?>
            <?php echo $amt; ?> 
            </td>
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
      $filename="unexecutive_collection_details_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
            
        
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php
        if(isset($_GET['prj_id']) && $_GET['prj_id']!=""){
          $prj_id=$_GET['prj_id'];
          $sql_prj = mysqli_query($con,"SELECT p.pname FROM  prj_project p WHERE p.id='$prj_id'");
          $getval = mysqli_fetch_object($sql_prj);
        ?>
        <h5>Project Name:<?php echo $getval->pname;?></h5>
        <?php
        }

        if(isset($_GET['sub_prj_id']) && $_GET['sub_prj_id']!=""){
          $sub_prj_id=$_GET['sub_prj_id'];
          $sql_sprj = mysqli_query($con,"SELECT s.spname FROM prj_subproject s WHERE s.id='$sub_prj_id'");
          $getval1 = mysqli_fetch_object($sql_sprj);
        ?>
        <h5>Sub Project Name:<?php echo $getval1->spname;?></h5>
        <?php
        }
        ?>
        
    </h4>
    <table>
        <thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>SL NO.</th>
                <th>BILL NO</th>
                <th>DATE</th>
                <th>VALUE</th>
            </tr>
        </thead>

        <tbody>
        <?php
            $i = 1;
            $totalcoll_amt=0; 
            $sql_ei = mysqli_query($con,"SELECT x.* FROM coll_cmc_billprint_ei x WHERE x.`project_id`='$_REQUEST[prj_id]' AND x.`sp_id`='$_REQUEST[sub_prj_id]' AND x.`approve_status` = '7' AND EI_inv_no!='' AND collection_approve in ('0','1','3','5') group by x.EI_inv_no");
            if(mysqli_num_rows($sql_ei)>0){

            while($fetch_ei = mysqli_fetch_object($sql_ei)){
            $sql_total_coll = mysqli_query($con,"SELECT z.`id`,z.`EI_invoice_no`,z.`coll_amount`,z.`non_collt_total`,z.`collt_total`,z.`coll_date` FROM coll_collection z WHERE z.`EI_invoice_no`='$fetch_ei->EI_inv_no' AND collection_approve in ('0','1','3','5')");

            while($fetch_total_coll = mysqli_fetch_object($sql_total_coll)){?>
            <tr>
                <td><?php echo $i;?></td>
                <td><?php echo $fetch_total_coll->EI_invoice_no;?></td>
                <td><?php echo $fetch_total_coll->coll_date;?></td>
                <td><?php 
                $coll_amt =   $fetch_total_coll->coll_amount;

                $total_coll = $coll_amt ;
                //.$total_coll = $coll_amt + $noncllt_amt + $collt_amt;
                echo $total_coll;
                ?></td>
            </tr>
            <?php  $i++;}}}
            ?>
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