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
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    CMC UNEXECUTED ORDER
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
      $filename="unexecutive_order_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
            
        
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php
        if(isset($_GET['total_pending_amt']) && $_GET['total_pending_amt']!=""){
        $total_pending_amt=$_GET['total_pending_amt'];
        $total_pend_amt=number_format($total_pending_amt,2);
        ?>
        <h5>BILL PENDING:<?php echo $total_pend_amt;?></h5>
        <?php
        }

        if(isset($_GET['total_coll_pending']) && $_GET['total_coll_pending']!=""){
        $total_coll_pending=$_GET['total_coll_pending'];
        $total_coll_amt=number_format($total_coll_pending,2);
        ?>
        <h5>COLLECTION PENDING:<?php echo $total_coll_amt;?></h5>
        <?php
        }
        ?>
        
    </h4>
    <table>
     	<thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl.no</th>
                <th>PROJECT</th>
                <th>SUB PROJECT</th>
                <th>SUBPROJECT VALUE</th>
                <th>PI RAISED</th>
                <th>PI PENDING</th>
                <th>EI VALUE</th>
                <th>EI PENDING</th>
                <th>COLLECTION</th>
                <th>COLLECTION PENDING</th>
            </tr>
        </thead>

    	<tbody>
        <?php
        $a=1;
        $total_cmc_pending=0;
        $total_cmc_coll_pending=0;
        

        $sql_cmc1 = mysqli_query($con,"SELECT x.*,p.pname,s.spname FROM  prj_project p,prj_subproject s,main_valuation_add x WHERE  x.project_id=p.id AND x.subproject_id=s.id");
            if(mysqli_num_rows($sql_cmc1)>0){

            $total_cmc_pending1=0;
            $total_cmc_coll_pending1=0;

            while($getval_main = mysqli_fetch_object($sql_cmc1))
            {
            ?>
        <tr>
            <td><?php echo $a++;?></td>
            <td><?php echo $getval_main->pname;?><?php  $getval_main->project_id;?></td>
            <td><?php echo $getval_main->spname;?><?php  $getval_main->subproject_id;?></td>
            <td>
            <?php 
            //echo "SELECT x.*,y.sp_name FROM prj_order x,prj_order_details y WHERE x.unique_id =y.unique_id AND x.project_name ='$getval_main->project_id' AND y.sp_name='$getval_main->subproject_id'";
            $results1 = mysqli_query($con,"SELECT x.*,y.sp_name FROM prj_order x,prj_order_details y WHERE x.unique_id =y.unique_id AND x.project_name ='$getval_main->project_id' AND y.sp_name='$getval_main->subproject_id'");
            $fetch_data1 = mysqli_fetch_object($results1);

            if(isset($fetch_data1->unique_id))
            {
            //echo "SELECT SUM(qty) AS cqty FROM  prj_order_add WHERE unique_id='$fetch_data->unique_id'";
            $sqlcmcqty1 = mysqli_query($con,"SELECT SUM(qty) AS cqty FROM  prj_order_add WHERE unique_id='$fetch_data1->unique_id'");
            $fetch_cmcqty1 = mysqli_fetch_object($sqlcmcqty1);
            $totalcmc_qty1 =  $fetch_cmcqty1->cqty; 
            }
            else{
            $totalcmc_qty1=0;
            }
            ?>

            <?php 
            
            $total_cost1 = $getval_main->prjmco;
            echo number_format($total_cost1,2);
            ?>
            </td>


            <td>
            <?php
            $sql_cmcbill_raised1 = mysqli_query($con,"SELECT SUM(y.amount) AS sm_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id");
            //echo "SELECT SUM(y.amount) AS sm_amt,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subproject_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'";exit;
            $fetch_cmcbill_raised1 = mysqli_fetch_object($sql_cmcbill_raised1);

            $sql_cmcbill_raised1_pi = mysqli_query($con,"SELECT SUM(y.amount) AS pi_sm_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id AND x.approve_status='7' AND x.bill_type='PI'");
            $fetch_cmcbill_raised1_pi = mysqli_fetch_object($sql_cmcbill_raised1_pi);

            $sql_cmcbill_raised1_ei = mysqli_query($con,"SELECT SUM(y.amount) AS ei_sm_amts,x.id FROM coll_cmc_billprint_ei x,coll_cmc_amt_details_ei y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id AND x.approve_status='7'");
            $fetch_cmcbill_raised1_ei = mysqli_fetch_object($sql_cmcbill_raised1_ei);

            $sql_cmcbill_raised1_dei = mysqli_query($con,"SELECT SUM(y.amount) AS dei_sm_amts,x.id FROM coll_cmc_billprint_ei x,coll_cmc_amt_details_ei y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id AND x.PI_inv_no!='' AND x.approve_status='7'");
            $fetch_cmcbill_raised1_dei = mysqli_fetch_object($sql_cmcbill_raised1_dei);

            if(isset($fetch_cmcbill_raised1->sm_amts)){
            $cmcbill_raised1 = $fetch_cmcbill_raised1->sm_amts;
            //echo $bill_raised;
            }else{
            $cmcbill_raised1 = 0;
            //echo $bill_raised;
            }
            //echo $total_bill_raised;
            if(isset($fetch_cmcbill_raised1_ei->ei_sm_amts)){
              $ei_bill_raised1 = $fetch_cmcbill_raised1_ei->ei_sm_amts;
            }else{
              $ei_bill_raised1 = 0;
            }

            if(isset($fetch_cmcbill_raised1_pi->pi_sm_amts)){
              $pi_bill_raised1 = $fetch_cmcbill_raised1_pi->pi_sm_amts;
            }else{
              $pi_bill_raised1 = 0;
            }

            if(isset($fetch_cmcbill_raised1_dei->dei_sm_amts)){
              $dei_bill_raised1 = $fetch_cmcbill_raised1_dei->dei_sm_amts;
            }else{
              $dei_bill_raised1 = 0;
            }
            ?>
            <?php echo number_format($cmcbill_raised1,2);?>
            </td>
            <td>  
            <?php
            if(isset($total_cost1) || isset($cmcbill_raised1)){
            $cmcbill_pending1 = $total_cost1 - $cmcbill_raised1;
            echo number_format($cmcbill_pending1,2);
            }
            ?> 
            </td>
            <td>  
            <?php echo number_format($ei_bill_raised1,2);?>
            </td>
            <td>  
            <?php
            if(isset($pi_bill_raised1) || isset($dei_bill_raised1)){
            $ei_cmcbill_pending1 = $pi_bill_raised1 - $dei_bill_raised1;
            echo number_format($ei_cmcbill_pending1,2);
            }
            ?> 
            </td>
            <td>
            <?php
            $totalcoll_amt1=0; 
            $sql_ei = mysqli_query($con,"SELECT x.* FROM coll_cmc_billprint_ei x WHERE x.`project_id`='$getval_main->project_id' AND x.`sp_id`='$getval_main->subproject_id' AND x.`approve_status` = '7' AND EI_inv_no!='' AND collection_approve in ('0','1','3','5') group by x.EI_inv_no");
            if(mysqli_num_rows($sql_ei)){

            while($fetch_ei = mysqli_fetch_object($sql_ei)){
            $sql_total_coll = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_collmt,z.`coll_date` FROM coll_collection z WHERE z.`EI_invoice_no` = '".$fetch_ei->EI_inv_no."' AND collection_approve in ('0','1','3','5')");
            $fetch_total_coll = mysqli_fetch_object($sql_total_coll);
            $totalcoll_amt1 = $totalcoll_amt1 + $fetch_total_coll->sum_collmt;
            }

            }



            //AND x.`orgn`='$org_id' AND z.`coll_date` BETWEEN '$frmdate' AND '$todate'

            $totalcollected1 = $totalcoll_amt1;
            if($totalcollected1!='')
            {
            $totalcollected1 = $totalcoll_amt1;
            }else{
            $totalcollected1=0;
            }
            //$total = $coll_amt + $noncllt_amt + $collt_amt;
            //echo $total;
            ?>
            <?php  echo number_format($totalcollected1,2); ?>
            </td>
            <td>
            <?php
            $cmccoll_pending1 = $cmcbill_raised1 - $totalcollected1;
            //echo round($coll_pending,2);
            echo number_format($cmccoll_pending1,2);
            ?>
            </td>
            <?php 
            $total_cmc_pending1 = $total_cmc_pending1+$cmcbill_pending1;
            $total_cmc_coll_pending1 = $total_cmc_coll_pending1+$cmccoll_pending1;
            ?>
        </tr>
        <?php
        }
        }
        ?>
        <?php
        $total_pending = $total_cmc_pending+$total_cmc_pending1;
        $total_coll_pending = $total_cmc_coll_pending+ $total_cmc_coll_pending1; 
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