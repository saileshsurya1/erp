<?php 
require_once('../config.php');

include_once('../approvalmatrixfunction.php');
if (session_id() == ""){
      session_start(); 
    }
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<?php
if(isset($_POST['type']) && $_POST['type']==1) {
if( isset($_POST['client_id']) )
{
$i=0; $tot_colection = 0;
$client_id = $_POST['client_id'];
$paymnt_id = $_POST['paymnt_id'];
$pay_collec_id = $_POST['pay_collec_id'];
$paid_val = (float)$_POST['paid_val'];

if($_POST['query1']!=""){
$cond1 = $_POST['query1'];
}else{
$cond1 ="";	
}
if($_POST['query2']!="")
{
$cond2 = $_POST['query2'];
}else{
$cond2 ="";	
}

?>

<?php

$result1="SELECT DISTINCT bpr_ei.type, bpr_ei.EI_inv_no, bpr_ei.EI_invoice_date, bpr_ei.tot_EI_amnt, prj.pname, subprj.spname
FROM coll_cmc_billprint_ei AS bpr_ei
LEFT JOIN prj_project AS prj ON bpr_ei.project_id = prj.id
LEFT JOIN prj_subproject AS subprj ON bpr_ei.sp_id = subprj.id
WHERE bpr_ei.client_id='".$client_id."' AND bpr_ei.approve_status='7' AND bpr_ei.EI_inv_no!='' AND bpr_ei.collection_approve='0' $cond1 UNION SELECT DISTINCT pr_ei.type, pr_ei.EI_inv_no, pr_ei.EI_invoice_date, pr_ei.tot_EI_amnt, prj.pname, subprj.spname
FROM prj_billprint_ei AS pr_ei
LEFT JOIN prj_project AS prj ON pr_ei.project_id = prj.id
LEFT JOIN prj_subproject AS subprj ON pr_ei.sp_id = subprj.id
WHERE pr_ei.client_id='".$client_id."' AND pr_ei.approve_status='7' AND pr_ei.EI_inv_no!='' AND pr_ei.collection_approve='0' $cond2";

$bprint_ei = mysqli_query($con,$result1);

$limit = $_POST['limit'];
$page = 1;
if(isset($_POST['page'])){
if($_POST['page'] > 1)
{
  $start = (($_POST['page'] - 1) * $limit);
  $page = $_POST['page'];
}else{
  $start = 0;
}
} else if(isset($_SESSION['pgNum']) && isset($_POST['page'])){
  if($_POST['start']==0){
    $start = 0;
  }else{
  $start = (($_SESSION['pgNum'] - 1) * $limit);
  $page = $_SESSION['pgNum'];
}
  
}else{
  $start = 0;
}


$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

$filter_query = $result1 . ' LIMIT '.$start.', '.$limit.'';

$statement = mysqli_query($con, $result1);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
//$statement->execute();

if($total_data > 0)
{
while( $fetch_EI = mysqli_fetch_object($bprint_ei) )
{
$i++;

$sql_collect =  mysqli_query($con,"SELECT cash_rcv FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' AND collection_approve='0' AND type='".$fetch_EI->type."' AND payment_id='".$paymnt_id."' AND pay_collec_id='".$pay_collec_id."'");
$collect_num=mysqli_num_rows($sql_collect);


if($fetch_EI->type==2){
//for work supply total EI amount 
$EI_inv_WS = mysqli_query($con,"SELECT bpr_ei.id AS bpr_ei_ID, bpr_ei.unique_id, amt_ei.*
FROM coll_cmc_billprint_ei AS bpr_ei
RIGHT JOIN coll_cmc_amt_details_ei AS amt_ei ON bpr_ei.unique_id = amt_ei.unique_id
WHERE bpr_ei.EI_inv_no='".$fetch_EI->EI_inv_no."' AND bpr_ei.approve_status='7' AND bpr_ei.collection_approve='0'");

$EI_WSamt = $EI_trlamt = 0;

foreach ($EI_inv_WS as $key => $EI_inv_WSval) 
{
// echo "<pre>";
// print_r($EI_inv_val);
$EI_WSamt += $EI_inv_WSval['amount'];
}
$tot_EI_amnt=$EI_WSamt;
$invoice_amount=$EI_WSamt;
}else{

$tot_EI_amnt = $fetch_EI->tot_EI_amnt;
$invoice_amount=$tot_EI_amnt;

}
// $val1=0;
// $val2=0;


$sq_rcv =  mysqli_query($con,"SELECT SUM(coll_amount) AS col_cash_amt FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' AND check_sts='1'");
$col_num=mysqli_num_rows($sq_rcv);

if($col_num>0){
$col_row=mysqli_fetch_object($sq_rcv);
$col_cash=$col_row->col_cash_amt;
}else{
$col_cash=0;
}


echo "SELECT * FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."'";
$sql_collect_temp =  mysqli_query($con,"SELECT * FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."'");
foreach ($sql_collect_temp as $key => $collect_amt) 
{
$tot_colection += $collect_amt['cash_rcv'];
}
?>
<tr>
    <td>
    <label class="checkbox-inline">
    <?php if(mysqli_num_rows($sql_collect_temp)>0){?>
    <input type="checkbox" id="check_deduct<?= $i ?>" value="<?= $i ?>" onclick="enable_deduct_link('<?= $i ?>');" <?php echo "checked";?>> <?= $i ?>
    <?php }else{?>
    <input type="checkbox" id="check_deduct<?= $i ?>" value="<?= $i ?>" onclick="enable_deduct_link('<?= $i ?>');"> <?= $i ?>
    <input type="hidden" name="ei_inv_no<?= $i ?>" value="<?= $fetch_EI->EI_inv_no;?>" id="ei_inv_no<?= $i ?>">
    <?php }?>
    </label>
    </td>
    <td><?= $fetch_EI->pname ?></td>
    <td><?= $fetch_EI->spname ?></td>
    <td>
    <?php if($fetch_EI->type==1){echo "Regular";}else{echo "Maintenance";} ?>
    </td>
    <td><?= $fetch_EI->EI_inv_no ?></td>
    <td><?= $fetch_EI->EI_invoice_date ?></td>
    <td>
    <?php 
    if($fetch_EI->type==2){
    //for work supply total EI amount 
    $EI_inv_WS = mysqli_query($con,"SELECT bpr_ei.id AS bpr_ei_ID, bpr_ei.unique_id, amt_ei.*
    FROM coll_cmc_billprint_ei AS bpr_ei
    RIGHT JOIN coll_cmc_amt_details_ei AS amt_ei ON bpr_ei.unique_id = amt_ei.unique_id
    WHERE bpr_ei.EI_inv_no='".$fetch_EI->EI_inv_no."' AND bpr_ei.approve_status='7' AND bpr_ei.collection_approve='0'");

    $EI_WSamt = $EI_trlamt = 0;

    foreach ($EI_inv_WS as $key => $EI_inv_WSval) 
    {
    // echo "<pre>";
    // print_r($EI_inv_val);
    $EI_WSamt += $EI_inv_WSval['amount'];
    }
    $total_amt=$EI_WSamt;
    echo $invoice_value=number_format($EI_WSamt,2);;
    }else{

    $tot_EI_amnt = $fetch_EI->tot_EI_amnt;
    echo $invoice_value=number_format($tot_EI_amnt,2);

    }



    ?>
    </td>
    <td>
    <?php 
    if($fetch_EI->type==2){
    $tot_rcvd = 0; $tot_deduct = 0;

    //for received amount (first check in PI table to know direct EI or not)
    $query_rcv="SELECT bpr_ei.*, bpr.unique_id
    FROM coll_cmc_billprint_ei AS bpr_ei
    RIGHT JOIN coll_cmc_billprint AS bpr ON bpr_ei.unique_id = bpr.unique_id
    WHERE EI_inv_no='".$fetch_EI->EI_inv_no."' AND bpr_ei.approve_status='7' AND bpr_ei.collection_approve='0'";
    $EI_rcvd_amt = mysqli_query($con,$query_rcv);

    
    $sql_collect = mysqli_query($con,"SELECT cash_rcv, deduction FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' AND check_sts='1'");
    foreach ( $sql_collect as $key => $tot_collect ) 
    {
    // echo "<pre>";
    // print_r($tot_collect);
    $tot_rcvd += $tot_collect['cash_rcv'];
    $tot_deduct += $tot_collect['deduction'];
    }
    echo $total_rcvd = number_format((float)$tot_rcvd, 2, '.', '');

    }else{
    $tot_rcvd = 0; $tot_deduct = 0;

    $rcvd_deduct_amt = mysqli_query($con,"SELECT EI_inv_no, SUM(EI_rcvd_amt) AS rcvd_amnt, SUM(EI_deduct_amt) AS deduct_amnt FROM prj_billprint_ei_dtl WHERE EI_inv_no='".$fetch_EI->EI_inv_no."' ");                    
    $fetch_rd_amnt = mysqli_fetch_object($rcvd_deduct_amt);

    $tot_rcvd = ($fetch_rd_amnt->rcvd_amnt!='') ? $fetch_rd_amnt->rcvd_amnt : 0 ;
    $tot_deduct = ($fetch_rd_amnt->deduct_amnt!='') ? $fetch_rd_amnt->deduct_amnt : 0 ;

    $total_rcvd=number_format((float)$tot_rcvd, 2, '.', '');

    $sql_collect = "SELECT SUM(cash_rcv) AS rcvd_amnt, SUM(deduction) AS tot_deduct FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."'";
    $sql_coll = mysqli_query($con,$sql_collect);

    $fetch_coll_amnt = mysqli_fetch_object($sql_coll);

    echo $coll_rcvd = number_format((float)$fetch_coll_amnt->rcvd_amnt, 2, '.', '');

    }
    ?>
    </td>
    <td>
    <?php
    if($collect_num>0 ){
        if($fetch_EI->type!=2){
        echo $totl_deduct= number_format((float)$fetch_coll_amnt->tot_deduct, 2, '.', ''); 
        }else{
        echo number_format((float)$tot_deduct, 2, '.', '');
        }
    }else{
        echo "0.00";
    }
    ?>
    </td>
    <td>
    <?php
    $EI_collect =  mysqli_query($con,"SELECT SUM(cash_rcv) AS tot_cashrcv_EI FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' AND collection_approve='0' AND check_sts='1'");
    $res_collect_EI = mysqli_fetch_object($EI_collect);

    $tot_cashrcv_EI = $res_collect_EI->tot_cashrcv_EI;

    if($fetch_EI->type==2){


    if ( $EI_rcvd_amt->num_rows>0 ) 
    {
    $sq="SELECT SUM(cash_rcv) AS tot_cashrcv_EI, SUM(deduction) AS tot_deduction_EI FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' AND collection_approve='0' AND type='".$fetch_EI->type."' AND payment_id='".$paymnt_id."' AND pay_collec_id='".$pay_collec_id."'";
    $EI_collect =  mysqli_query($con,$sq);
    $res_collect_EI = mysqli_fetch_object($EI_collect);

    $tot_deduct_collec = $res_collect_EI->tot_deduction_EI;
    $tot_cashrcv_collec = $res_collect_EI->tot_cashrcv_EI;

    $tot_collection = $tot_deduct_collec + $tot_cashrcv_collec;

    
    if(mysqli_num_rows($sql_collect_temp)>0){
    ?>
    <a href="cmc_collection_ei.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>&client_id=<?= $client_id ?>&paid_val=<?php echo $paid_val;?>" class="btn btn-danger" id="link_id<?= $i ?>">Deduct Mapping</a>
    <?php
        }else{
    ?>
    <a href="cmc_collection_ei.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>&client_id=<?= $client_id ?>&paid_val=<?php echo $paid_val;?>" class="btn btn-danger" id="link_id<?= $i ?>" disabled>Deduct Mapping</a>
    <?php
        }
    }
    else
    {
    if ( $tot_colection == $paid_val ) 
    {
    echo "pending amount 0";
    }
    else
    {
    if(mysqli_num_rows($sql_collect_temp)>0){
    ?>
    <a href="cmc_collection_ei.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>&client_id=<?= $client_id ?>&paid_val=<?php echo $paid_val;?>" class="btn btn-danger" id="link_id<?= $i ?>" disabled>Deduct Mapping</a>
    <?php
        }else{
    ?>
    <a href="cmc_collection_ei.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>&client_id=<?= $client_id ?>&paid_val=<?php echo $paid_val;?>" class="btn btn-danger" id="link_id<?= $i ?>">Deduct Mapping</a>
    <?php
        }
    }
    }
    }else{

    $EI_collect =  mysqli_query($con,"SELECT SUM(cash_rcv) AS tot_cashrcv_EI, SUM(deduction) AS tot_deduction_EI FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' AND collection_approve='0' AND type='".$fetch_EI->type."' AND payment_id='".$paymnt_id."' AND pay_collec_id='".$pay_collec_id."' AND check_sts='1'");
    $res_collect_EI = mysqli_fetch_object($EI_collect);

    $tot_deduct_collec = $res_collect_EI->tot_deduction_EI;
    $tot_cashrcv_collec = $res_collect_EI->tot_cashrcv_EI;

    $tot_collection = $tot_deduct_collec + $tot_cashrcv_collec;

    
    if(mysqli_num_rows($sql_collect_temp)>0){
    ?>
    <a href="collection.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>&client_id=<?= $client_id ?>&paid_val=<?php echo $paid_val;?>" class="btn btn-danger" id="link_id<?= $i ?>">Deduct Mapping</a>
    <?php
        }else{
    ?>
    <a href="collection.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>&client_id=<?= $client_id ?>&paid_val=<?php echo $paid_val;?>" class="btn btn-danger" id="link_id<?= $i ?>" disabled>Deduct Mapping</a>
    <?php
        }
    }
    ?>

    </td>
    <script type="text/javascript">
    if ( $('#check_deduct<?php echo $i?>').is(':checked') ) 
    {
    $('#link_id<?php echo $i?>').removeAttr("disabled");
    } 
    else 
    {
    $('#link_id<?php echo $i?>').attr("disabled","disabled");
    }
    $("button[data-number=<?php echo $i;?>]").click(function(){
    $('#exampleModal<?php echo $i;?>').modal('hide');
    }); 

    </script>
    
</tr>
<?php
}
?>

<?php
}
else
{
?>
<tr>
    <td colspan="9" style="color: red;font-weight: bold;">NO DATA FOUND</td>
</tr>
<?php
}

}
?>
<script type="text/javascript">
function enable_deduct_link(i)
{
    if ( $('#check_deduct'+i).is(':checked') ) 
    {
        $('#link_id'+i).removeAttr("disabled");
        var ei_inv_no=$('#ei_inv_no'+i).val();
        var pay_collec_id=$('#pay_collec_id').val();
        //alert("2");
        $.ajax({
            url:"ajax_Collection/collect_rmv.php",
            method:"POST",                   
            data:{type:1,ei_inv_no:ei_inv_no,pay_collec_id:pay_collec_id},
            dataType: 'text',
            success:function(data)
            {
            $('#tot_colection').html(data);
            }
        });
    } 
    else 
    {
        $('#link_id'+i).attr("disabled","disabled");
        var ei_inv_no=$('#ei_inv_no'+i).val();
        var pay_collec_id=$('#pay_collec_id').val();
        //alert("1");
        $.ajax({
            url:"ajax_Collection/collect_rmv.php",
            method:"POST",                   
            data:{type:2,ei_inv_no:ei_inv_no,pay_collec_id:pay_collec_id},
            dataType: 'text',
            success:function(data)
            {
            $('#tot_colection').html(data);
            load_data();
            }
        });
    } 
}
</script>

<?php
}

if(isset($_POST['type']) && $_POST['type']==2) {
if( isset($_POST['client_id']) )
{

$client_id = $_POST['client_id'];
$paymnt_id = $_POST['paymnt_id'];
$pay_collec_id = $_POST['pay_collec_id'];
$paid_val = (float)$_POST['paid_val'];

if($_POST['query1']!=""){
$cond1 = $_POST['query1'];
}else{
$cond1 ="";	
}
if($_POST['query2']!="")
{
$cond2 = $_POST['query2'];
}else{
$cond2 ="";	
}

$result1="SELECT DISTINCT bpr_ei.type, bpr_ei.EI_inv_no, bpr_ei.EI_invoice_date, bpr_ei.tot_EI_amnt, prj.pname, subprj.spname
FROM coll_cmc_billprint_ei AS bpr_ei
LEFT JOIN prj_project AS prj ON bpr_ei.project_id = prj.id
LEFT JOIN prj_subproject AS subprj ON bpr_ei.sp_id = subprj.id
WHERE bpr_ei.client_id='".$client_id."' AND bpr_ei.approve_status='7' AND bpr_ei.EI_inv_no!='' AND bpr_ei.collection_approve IN ('0','2','5','8') $cond1 UNION SELECT DISTINCT pr_ei.type, pr_ei.EI_inv_no, pr_ei.EI_invoice_date, pr_ei.tot_EI_amnt, prj.pname, subprj.spname
FROM prj_billprint_ei AS pr_ei
LEFT JOIN prj_project AS prj ON pr_ei.project_id = prj.id
LEFT JOIN prj_subproject AS subprj ON pr_ei.sp_id = subprj.id
WHERE pr_ei.client_id='".$client_id."' AND pr_ei.approve_status='7' AND pr_ei.EI_inv_no!='' AND pr_ei.collection_approve IN ('0','2','5','8') $cond2";

$statement = mysqli_query($con, $result1);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

$limit=$_SESSION['maxRow'];
$start=$_SESSION['pgNum'];


$page = 1;
if(isset($_POST['page'])){
if($_POST['page'] > 1)
{
  $start = (($_POST['page'] - 1) * $limit);
  $page = $_POST['page'];
}else{
  $start = 0;
}
} else if(isset($_SESSION['pgNum']) && isset($_POST['page'])){
  if($_POST['start']==0){
    $start = 0;
  }else{
  $start = (($_SESSION['pgNum'] - 1) * $limit);
  $page = $_SESSION['pgNum'];
}
  
}else{
  $start = 0;
}
if($total_data>0){
$end = $limit * $page;
if($end<=$total_data){
$string = "Showing ". $start ." to ". $end ." of ". $total_data ." records";
}else{
$string = "Showing ". $total_data ." to ". $total_data ." of ". $total_data ." records"; 
//$string = "";
}
$output1 = '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($total_data/$limit);
$previous_link = '';
$next_link = '';
$page_link = '';
$page_array=array();
//echo $total_links;

if($total_links > 4)
{
  if($page < 5)
  {
    for($count = 1; $count <= 5; $count++)
    {
      $page_array[] = $count;
    }
    $page_array[] = '...';
    $page_array[] = $total_links;
  }
  else
  {
    $end_limit = $total_links - 5;
    if($page > $end_limit)
    {
      $page_array[] = 1;
      $page_array[] = '...';
      for($count = $end_limit; $count <= $total_links; $count++)
      {
        $page_array[] = $count;
      }
    }
    else
    {
      $page_array[] = 1;
      $page_array[] = '...';
      for($count = $page - 1; $count <= $page + 1; $count++)
      {
        $page_array[] = $count;
      }
      $page_array[] = '...';
      $page_array[] = $total_links;
    }
  }
}
else
{
  for($count = 1; $count <= $total_links; $count++)
  {
    $page_array[] = $count;
  }
}

for($count = 0; $count < count($page_array); $count++)
{ 
  if($page == $page_array[$count])
  {
    $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
    </li>
    ';

    $previous_id = $page_array[$count] - 1;
    if($previous_id > 0)
    {
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
    }
    else
    {
      $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
      </li>
      ';
    }
    $next_id = $page_array[$count] + 1;
    if($next_id >= $total_links)
    {
      $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
      </li>
        ';
    }
    else
    {
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
    }
  }
  else
  {
    if($page_array[$count] == '...')
    {
      $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
    }
    else
    {
      $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>
      ';
    }
  }  
}

$output1 .= $previous_link . $page_link . $next_link;
echo $output1 .= '</ul>
        </nav>
    </div>
</div>';
}}}
?>