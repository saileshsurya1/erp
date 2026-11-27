<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['rmv'])) // Delete query
{
$id = $_POST['POId'];
$createdby_id = $_SESSION['ERP_SESS_ID'];

    $up_msg = addslashes($_POST['up_msg']);
 $created_on = date('Y-m-d H:i:s');   

$del = "UPDATE `pur_po_terms` SET `status` = '0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`, `status`) VALUES ('$up_msg', 'Canceled', '$createdby_id', '$id', '$created_on', '1')");

if($delsql) { $delmsg="Record Deleted Successfully."; ?>

<script type="text/javascript">
    window.setTimeout(function () { 
        window.location = 'view_po_terms.php';
    }, 1000); 
  
  </script>

<?php }
}
if(isset($_POST['rck'])) // Delete query
{
$id = $_POST['POId'];
$createdby_id = $_SESSION['ERP_SESS_ID'];

    $up_msg = addslashes($_POST['up_msg']);
 $created_on = date('Y-m-d H:i:s');   

$del = "UPDATE `pur_po_terms` SET `recheck_flag` = '1', `stg1_approve`='0', `stg1_approved_by` ='0', `stg2_approve`='0', `stg2_approved_by` ='0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`, `status`) VALUES ('$up_msg', 'Rechecked', '$createdby_id', '$id', '$created_on', '1')");

if($delsql) { $delmsg="PO Term is Rechecked Successfully."; ?>

<script type="text/javascript">
    window.setTimeout(function () { 
        window.location = 'view_po_terms.php';
    }, 1000); 
  
  </script>

<?php }
}
?>

<?php
if(isset($_POST['stg1'])) // Delete query
{
$id = $_POST['POId'];


$up_msg = addslashes($_POST['up_msg']);
 $created_on = date('Y-m-d H:i:s');
$stg1_approve = $_SESSION['ERP_SESS_ID'];
$del = "UPDATE `pur_po_terms` SET `stg1_approve` = '1', `stg1_approved_by`='$stg1_approve' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`, `status`) VALUES ('$up_msg', 'Stage 1 Approval', '$stg1_approve', '$id', '$created_on', '1')");

if($delsql) { $apvmsg="Stage 1 Approved Successfully."; ?>

<script type="text/javascript">
    window.setTimeout(function () { 
        window.location = 'view_po_terms.php';
    }, 1000); 
  
  </script>

<?php }
}
?>

<?php
if(isset($_POST['stg2'])) // Delete query
{
$id = $_POST['POId'];


$up_msg = addslashes($_POST['up_msg']);
 $created_on = date('Y-m-d H:i:s');
$stg2_approve = $_SESSION['ERP_SESS_ID'];
$del = "UPDATE `pur_po_terms` SET `stg2_approve` = '1', `stg2_approved_by`='$stg2_approve' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`, `status`) VALUES ('$up_msg', 'Stage 2 Approval', '$stg2_approve', '$id', '$created_on', '1')");


if($delsql) { 
include_once('potrmsapprvlntfcn.php'); 
  $apvmsg="Stage 2 Approved Successfully."; ?>

<script type="text/javascript">
    window.setTimeout(function () { 
        window.location = 'view_po_terms.php';
    }, 1000); 
  
  </script>

<?php }
}
?>

<?php
if(isset($_POST['fnl'])) // Delete query
{
$id = $_POST['POId'];


$up_msg = addslashes($_POST['up_msg']);
 $created_on = date('Y-m-d H:i:s');
$fnl_approve = $_SESSION['ERP_SESS_ID'];
$del = "UPDATE `pur_po_terms` SET `final_approve` = '1', `final_approved_by`='$fnl_approve' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg` (`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`, `status`) VALUES ('$up_msg', 'Final Approval', '$fnl_approve', '$id', '$created_on', '1')");
if($delsql) { 
include_once('pofnlapprvlnfcn.php'); 
  $apvmsg="Final Stage Approved Successfully."; ?>

<script type="text/javascript">
    window.setTimeout(function () { 
        window.location = 'view_po_terms.php';
    }, 1000); 
  
  </script>

<?php }
}
?>

<?php

    if (isset($_GET['po_id'])) { // This one for Approval 

     
        
        $uid = $_GET['po_id'];
        $approved_by = $_SESSION['ERP_SESS_ID'];
        $appupd = mysqli_query($con,"UPDATE `prj_quotation` SET `approve` = '1', `approved_by` = '$approved_by' WHERE `quote_no` =".$uid);
        $msg_po = "PO Generated Successfully.";

        $terms = mysqli_query($con,"UPDATE `pur_po_terms` SET `po_flag` = '1' WHERE `quotn_id` =".$uid);

        

        $sel = mysqli_query($con, "SELECT * FROM `prj_quotation` WHERE `quote_no` = '$uid'");
        $ftch = mysqli_fetch_object($sel);
        $sel1 = mysqli_query($con, "SELECT `currency` FROM `pur_po_terms` WHERE `quotn_id` = '$uid'");
        $ftch1 = mysqli_fetch_object($sel1);


  $ptrm_type = $ftch->ptrm_type;
        $unique_id = $ftch->unique_id;
        $po_type = $ftch->po_type;
      
        $quote_no = $ftch->quote_no;
        $rfq_no = $ftch->rfq_no;
        $prj_id = $ftch->prj_id;
        $sp_id = $ftch->sp_id;
        $org_id = $ftch->org_id;

        

                 $last_id_qry = mysqli_query($con,"SELECT `po_no` FROM `prj_po_order` WHERE `org_id` ='$org_id' order by `id` DESC limit 1;");
      $count = mysqli_num_rows($last_id_qry);
         if( $org_id == '1') {                              
        if($count >= 1 ) {
          $get_last_id = mysqli_fetch_object($last_id_qry);
          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
          $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '1321';
          }
        $po_no = 'A/'.$inc_id;
}else if($org_id == '2'){
          if($count >= 1 ){
            $get_last_id = mysqli_fetch_object($last_id_qry);

          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
             $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '2404';
          }
          $po_no = 'B/'.$inc_id;
} else if($org_id == '4'){
        if($count >= 1 ){
            $get_last_id = mysqli_fetch_object($last_id_qry);

          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
             $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '1';
          }
          $po_no = 'C/'.$inc_id;
} else if($org_id == '5'){
        if($count >= 1 ){
            $get_last_id = mysqli_fetch_object($last_id_qry);

          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
             $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '1';
          }
          $po_no = 'E/'.$inc_id;
} else{
    if($count >= 1 ){
            $get_last_id = mysqli_fetch_object($last_id_qry);

          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
             $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '1';
          }
          foreach(range('A','Z') as $key => $v){
    if($org_id==$key+1){ $po_no = $v.'/'.$inc_id; }
}
           

    
 
          
}

      
        $gst_no = $ftch->gst_no;
        $project_contact = $ftch->project_contact;
        $phone_no = $ftch->phone_no;
        $mail_id = $ftch->mail_id;
        $supl_name = $ftch->supl_name;
        $supl_address = $ftch->supl_address;
        $supl_gst = $ftch->supl_gst;
        $supl_mail = $ftch->supl_mail;
        $supl_contact = $ftch->supl_contact;
        $bill_addrss_id = $ftch->bill_addrss_id;
        $ship_org_id = $ftch->ship_org_id;
        $ship_addrss_id = $ftch->ship_addrss_id;
        $dist_id = $ftch->dist_id;
        $address = $ftch->address;
        $rfrnce = $ftch->rfrnce;
        $rspn_prsn_id = $ftch->rspn_prsn_id;
        $rspnbl_cntct_no = $ftch->rspnbl_cntct_no;
        $rspnbl_cntct_altrnt = $ftch->rspnbl_cntct_altrnt;
        $transport_rate = $ftch->transport_rate;
        $transport_gst_rate = $ftch->transport_gst_rate;
        $transport_amount = $ftch->transport_amount;
        $transport_gst_amount = $ftch->transport_gst_amount;
        $transport_total = $ftch->transport_total;
        $inspection_rate = $ftch->inspection_rate;
        $inspection_gst_rate = $ftch->inspection_gst_rate;
        $inspection_amount = $ftch->inspection_amount;
        $inspection_gst_amount = $ftch->inspection_gst_amount;
        $inspection_total = $ftch->inspection_total;
        $tcs_rate = $ftch->tcs_rate;
        $tcs_type = $ftch->tcs_type;
        $tcs_total = $ftch->tcs_total;
        $inspection_total = $ftch->inspection_total;
        $total_sum_amount = $ftch->total_sum_amount;
        $total_sum_gst = $ftch->total_sum_gst;
        $total_sum_all = $ftch->total_sum_all;
        $warranty = $ftch->warranty;
        $other_terms = addslashes($ftch->other_terms);
        $delivery_schedule = $ftch->delivery_schedule;
        $created_on = date('Y-m-d H:i:s');
        $approve = $ftch->approve;
        $approved_by = $_SESSION['ERP_SESS_ID'];
        $status = $ftch->status;
        $follow_up_status = '7';
        $currency_id = $ftch1->currency;
        $insQuery = mysqli_query($con,"INSERT INTO `prj_po_order`(`ptrm_type`,`unique_id`, `po_type`, `po_no`, `quote_no`, `rfq_no`, `prj_id`,`sp_id`, `org_id`, `gst_no`, `project_contact`, `phone_no`, `mail_id`, `supl_name`, `supl_address`, `supl_gst`, `supl_mail`, `supl_contact`, `bill_addrss_id`,`ship_org_id` ,`ship_addrss_id`,`dist_id`,`address`,`rfrnce`,`rspn_prsn_id`,`rspnbl_cntct_no`,`rspnbl_cntct_altrnt`, `currency`, `transport_rate`, `transport_gst_rate`, `transport_amount`, `transport_gst_amount`, `transport_total`, `inspection_rate`, `inspection_gst_rate`, `inspection_amount`, `inspection_gst_amount`, `inspection_total`, `tcs_type`, `tcs_rate`, `tcs_total`, `total_sum_amount`, `total_sum_gst`, `total_sum_all`, `warranty`, `other_terms`, `delivery_schedule`, `created_on`, `approve`, `approved_by`, `follow_up_status`,`status`) VALUES ('$ptrm_type','$unique_id', '$po_type', '$po_no', '$quote_no', '$rfq_no', '$prj_id','$sp_id', '$org_id', '$gst_no', '$project_contact', '$phone_no', '$mail_id', '$supl_name', '$supl_address', '$supl_gst', '$supl_mail', '$supl_contact', '$bill_addrss_id','$ship_org_id' ,'$ship_addrss_id','$dist_id','$address','$rfrnce','$rspn_prsn_id','$rspnbl_cntct_no','$rspnbl_cntct_altrnt', '$currency_id', '$transport_rate', '$transport_gst_rate', '$transport_amount', '$transport_gst_amount', '$transport_total', '$inspection_rate', '$inspection_gst_rate', '$inspection_amount', '$inspection_gst_amount', '$inspection_total','$tcs_type', '$tcs_rate', '$tcs_total', '$total_sum_amount', '$total_sum_gst', '$total_sum_all', '$warranty', '$other_terms', '$delivery_schedule', '$created_on', '$approve', '$approved_by', '$follow_up_status','$status')");


        $supupd = mysqli_query($con,"UPDATE `prj_supplier` SET `status` = '1' WHERE `id` =".$supl_name);
        include_once('pogenrtdntfcn.php');    ?>

<script type="text/javascript">
    window.setTimeout(function () { 
        window.location = 'view_po_terms.php';
    }, 1000); 
  
</script>
<?php  }
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>PO Terms Details: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>
    </head>
    <body>

        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
        <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">PO TERMS DETAILS</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
      <?php if($_GET['rmvmsg']==1) { echo "<b style=color:red;>Record is Deleted Successfully.</b>"; } ?>
       <?php if($_GET['rckmsg']==1) { echo "<b style=color:orange;>PO Term is Recheked Successfully.</b>"; } ?>
      <?php if($_GET['apvmsg']==1) { echo "<b style=color:green;>Stage 1 Approved Successfully.</b>"; } ?>
      <?php if($_GET['apvmsg']==2) { echo "<b style=color:green;>Stage 2 Approved Successfully.</b>"; } ?>
      <?php if($_GET['apvmsg']==2) { echo "<b style=color:green;>Stage 3 Approved Successfully.</b>"; } ?>
      <?php if(isset($msg_po)) { echo "<b style=color:green;>".$msg_po."</b>"; } ?>   
          <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span>
                                    <button onClick='javascript:location.href="po_terms_mnl.php"' class="btn btn-success btn-xs" style="font-weight: bold;">PO TERMS</button>
                                    <button onClick='javascript:location.href="addnl_po_terms_mnl.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADDITIONAL PO TERMS</button>
                                    <button onClick='javascript:location.href="addnl_po_terms_mnl_ldgr.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADDITIONAL PO TERMS WITHOUT LEDGER</button>
                                    <!-- <a href="dpr_check.php" class="btn btn-success btn-xs">ADD DAILY REPORT</a> --> 
                                </span>
                
                <span style="float:right;">
                <form name='search' method='get'>
                  <input type='text' name='search_by' placeholder='Search By Supplier/Project' autocomplete='off' style="width:200px;" required>
                  <input type='submit' value='Search' class="btn btn-success btn-xs">
                </form>
                </span> 
              <?php if(isset($_GET['search_by'])) { // Show Only if Search Action Performed ?>
                <span style="float:right; padding-right:10px;">
                <button onClick='javascript:location.href="view_po_terms.php"' class="btn btn-primary btn-xs">Refresh</button>
                </span> 
              <?php } ?>
                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
                                          <tr> 
                                                <th>Sl. No</th>
                                                <th>RFQ No</th>
												<th>Project Type</th>
                                                <th>Project Name</th>
                                                <th>Reference</th>
                                                
                                                <th>Supplier Name</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Operations</th>  
                                          </tr> 
                                        </thead> 
                                        <tbody>


<?php
// Pagination

$getUrl = '';

    if(isset($_GET['search_by'])){

        $getUrl = 'search_by='.$_GET['search_by'];

    }
    
    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM `pur_po_terms` x  ORDER BY `created_on` DESC");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 100;                                 // How many items to show per page
    
  
  if(isset($_GET['page'])) { 
    $page = $_GET['page'];
  } else {
    $page = 0;
  }
  
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
   
   
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
  
    $first_number = $prev+1;                    // Mid Portion 
    $showing_limit = $first_number+2;           // Pagination
  
    $next = $showing_limit + 1;               // Next page is page + 1
  
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
    // Previous button
    if ($page > 1) 
     {
      $pagination.= "<a href=\"?page=1&amp;$getUrl\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
      $pagination.= "<a href=\"?page=$prev&amp;$getUrl\">« Previous</a> &nbsp;&nbsp;&nbsp;";
     }
    else
     {
        $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
        $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

     }
    
    
    if ($page > $last_number)
         {
          for($i = $last_number; $i <= $last_number+2; $i++)
             
              {
                  $pagination .= '<a href="?page='.$i.'&amp;'.$getUrl.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
             }
    
    else
      {
             for($i = $first_number; $i <= $showing_limit; $i++)
             
              {
                 $pagination .= '<a href="?page='.$i.'&amp;'.$getUrl.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
      }
    
        // Next button
        if ($page < $last_number)
        {
            $pagination.= "<a href=\"?page=$next&amp;$getUrl\">Next »</a> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<a href=\"?page=$lastpage&amp;$getUrl\">Last »|</a>";
        }
        else
        {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<span class=\"disabled\">Last »|</span>";
        }
    
      
     $pagination.= "</div>\n";       
    }
        if(isset($_GET['search_by'])) // For Search
          {
            $search_by = mysqli_real_escape_string($con,$_GET['search_by']);
                //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
                $result = mysqli_query($con,"SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,b.`rfrnce` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b WHERE (y.`pname` LIKE '%$search_by%' OR a.`supplier_name` LIKE '%$search_by%') AND x.`prj_id` = y.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` ORDER BY x.`created_on` DESC limit $start,$limit");

          }
        else // For Normal
          {

            $test = "SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,b.`rfrnce`,b.`po_term_type` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b WHERE x.`prj_id` = y.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id`  ORDER BY x.`created_on` DESC limit $start,$limit";

            $result = mysqli_query($con,$test);
                        
          }
        
        
          
    $total_results = mysqli_num_rows($result);
    if($total_results == 0) // Set For Record Not Found 
    {
      $Error_message="NO RECORDS FOUND.";
    }
   
$i=$start; 
    while($fetchp=mysqli_fetch_object($result))
      {
?>
  <tr <?php if($fetchp->po_term_type=='1' || $fetchp->po_term_type=='2') { echo "style='background-color:#ff6f005e;'"; }?>> 
    <td><?php echo $i; ?></td> 
    <td><?php echo $fetchp->rfq_no; ?></td>
	<td><?php echo $fetchp->ptrm_type; ?></td>
    <td><?php echo $fetchp->pname; ?></td>
    <td><?php echo $fetchp->rfrnce; ?></td>
    
    <td><?php echo $fetchp->supplier_name; ?></td>
    <td><?php echo $fetchp->cdate; ?></td>
     <td><?php if($fetchp->status =='0'){
        echo 'Cancelled';
    } else {
        if($fetchp->recheck_flag =='1'){
      echo 'Rechecked';
     } else if($fetchp->stg1_approve =='0'){
      echo 'Pending';
     } else if($fetchp->stg1_approve =='1' && $fetchp->stg2_approve =='0' && $fetchp->final_approve =='0'){
      echo 'Stage 1 Approval';
     }
     else  if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->final_approve =='0'){
      echo 'Stage 2 Approval';
     }
      else  if($fetchp->final_approve =='1'  && $fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1'){
      echo 'Final Approval';
     }}
 ?></td> 
<!-- -->
                                                
    <td nowrap>        
      <a href="view_list_terms.php?id=<?php echo $fetchp->quotn_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>VIEW</b></a>
      <?php if($fetchp->status =='1'){
 if( $fetchp->stg1_approved_by =='0' && $_SESSION['ERP_SESS_ID'] == $fetchp->maker_id){
if($fetchp->po_term_type=='2'){ ?>
<a href="addnl_po_terms_mnl_ldgr.php?po_id=<?php echo $fetchp->id; ?>&&q_id=<?php echo $fetchp->quotn_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" ><b>EDIT</b></a>
     <?php } else{?> <a href="po_terms_mnl.php?po_id=<?php echo $fetchp->id; ?>&&q_id=<?php echo $fetchp->quotn_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" ><b>EDIT</b></a> 
    <?php }} if(!$fetchp->po_term_type=='2'){ if ( $fetchp->stg1_approve =='0' && ($_SESSION['ERP_SESS_ID'] ==16 || $_SESSION['ERP_SESS_ID'] ==6)){ ?>

       <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-success btn-xs term_stg1_pomodal" data-toggle="modal" data-target="#modalpo_term_stg1" data-poid="<?php echo $fetchp->id; ?>"><b>APPROVE</b></a>
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-warning btn-xs rechkpomodal" data-toggle="modal" data-target="#modalpo_rechk" data-poid="<?php echo $fetchp->id; ?>"><b>RECHECK</b> </a>
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-danger btn-xs cancelpomodal" data-toggle="modal" data-target="#modalpo_cancel" data-poid="<?php echo $fetchp->id; ?>"><b>CANCEL</b> </a>
    <?php } else if( $fetchp->stg2_approve =='0' && $fetchp->stg1_approve =='1' &&  $_SESSION['ERP_SESS_ID'] == 23){?>
   <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-success btn-xs term_stg2_pomodal" data-toggle="modal" data-target="#modalpo_term_stg2" data-poid="<?php echo $fetchp->id; ?>"><b>APPROVE</b></a>
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-warning btn-xs rechkpomodal" data-toggle="modal" data-target="#modalpo_rechk" data-poid="<?php echo $fetchp->id; ?>"><b>RECHECK</b> </a>
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-danger btn-xs cancelpomodal" data-toggle="modal" data-target="#modalpo_cancel" data-poid="<?php echo $fetchp->id; ?>"><b>CANCEL</b> </a>
    <?php } else if($fetchp->final_approve =='0' && $fetchp->stg2_approve =='1' && ($_SESSION['ERP_SESS_ID'] == 1 || $_SESSION['ERP_SESS_ID'] ==12)){?>
         <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-success btn-xs apprv_pomodal" data-toggle="modal" data-target="#modalpo_term_apprv" data-poid="<?php echo $fetchp->id; ?>"><b>APPROVE</b></a>
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-warning btn-xs rechkpomodal" data-toggle="modal" data-target="#modalpo_rechk" data-poid="<?php echo $fetchp->id; ?>"><b>RECHECK</b> </a>
      <a href="javascript:void(0)" style="text-decoration:none;" class="btn btn-danger btn-xs cancelpomodal" data-toggle="modal" data-target="#modalpo_cancel" data-poid="<?php echo $fetchp->id; ?>"><b>CANCEL</b> </a>

<?php } } if($fetchp->final_approve =='1' && $fetchp->po_flag =='0'){?>
      <a href="?po_id=<?php echo $fetchp->quotn_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Generate PO?');" >
        <b>GENERATE PO</b>
      </a> 
      <?php }else if($fetchp->final_approve =='1' && $fetchp->po_flag =='1'){?>
           <span style="color:darkred;"><b>PO Generated</b></span>
           <?php }} ?>                 
    </td>
  </tr> 
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['report_submit_by']))
    {
   echo $pagination;
    } 
?>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>



        <script type="text/javascript">
    $('.rechkpomodal').on('click',function() {

           var poid = $(this).data("poid");

            $.ajax({

                 type: 'POST',

                 url: "core/pur_po_term_recheck.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#modalpo_rechk").find(".modal-body").empty();

                   $("#modalpo_rechk").find(".modal-body").append(html);

               }

             });

         });

    $('.cancelpomodal').on('click',function() {

           var poid = $(this).data("poid");

            $.ajax({

                 type: 'POST',

                 url: "core/pur_po_term_del.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#modalpo_cancel").find(".modal-body").empty();

                   $("#modalpo_cancel").find(".modal-body").append(html);

               }

             });

         });
    $('.term_stg1_pomodal').on('click',function() {

           var poid = $(this).data("poid");

            $.ajax({

                 type: 'POST',

                 url: "core/pur_po_term_stg1.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#modalpo_term_stg1").find(".modal-body").empty();

                   $("#modalpo_term_stg1").find(".modal-body").append(html);

               }

             });

         });

    $('.term_stg2_pomodal').on('click',function() {

           var poid = $(this).data("poid");

            $.ajax({

                 type: 'POST',

                 url: "core/pur_po_term_stg2.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#modalpo_term_stg2").find(".modal-body").empty();

                   $("#modalpo_term_stg2").find(".modal-body").append(html);

               }

             });

         });

    $('.apprv_pomodal').on('click',function() {

           var poid = $(this).data("poid");

            $.ajax({

                 type: 'POST',

                 url: "core/pur_po_term_aprvl.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#modalpo_term_apprv").find(".modal-body").empty();

                   $("#modalpo_term_apprv").find(".modal-body").append(html);

               }

             });

         });


  </script>

  <div class="modal fade" id="modalpo_rechk" tabindex="-1" role="dialog">

         <div class="modal-dialog">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  

               </div>

               <div class="modal-body">

               </div>

               

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>

      <div class="modal fade" id="modalpo_cancel" tabindex="-1" role="dialog">

         <div class="modal-dialog">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  

               </div>

               <div class="modal-body">

               </div>

               

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>

      <div class="modal fade" id="modalpo_term_stg1" tabindex="-1" role="dialog">

         <div class="modal-dialog">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  

               </div>

               <div class="modal-body">

               </div>

               

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>

      <div class="modal fade" id="modalpo_term_stg2" tabindex="-1" role="dialog">

         <div class="modal-dialog">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  

               </div>

               <div class="modal-body">

               </div>

               

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>

      <div class="modal fade" id="modalpo_term_apprv" tabindex="-1" role="dialog">

         <div class="modal-dialog">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  

               </div>

               <div class="modal-body">

               </div>

               

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>

    </body>
</html>
