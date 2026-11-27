<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 
function amountCalcultion1($con, $sp_id, $sub_work, $pos, $matrl_id){
           $pos = explode(',', $pos); 
           $total_amount = 0;                              
               foreach($pos as $poNo){ 
    $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id` AND x.`mrn_id` = a.`id`  AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$sp_id' AND y.`sub_work` = '$sub_work' AND x.`mrn_mat_id` = '$matrl_id' AND a.mrn_status = '3' AND x.`po_no` = '$poNo'");
                                             
if (mysqli_num_rows($qry6) > 0)
{
$invs = array();
                                        while($fetchs = mysqli_fetch_object($qry6)){
                                                
                                                array_push($invs, $fetchs->mrn_id);
                                             } 
                                             $invs = implode(",", $invs);
                                             $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';


   $qrt8 =  mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as dsq, x.`mrn_mat_id` as matId FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE   x.`mrn_id` = a.`id`  AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$sp_id' AND y.`sub_work` = '$sub_work' AND x.`mrn_mat_id` = '$matrl_id' AND a.mrn_status = '3'  AND y.`ref_po_no` = '$poNo'");                                       
        $tot_shrt1 = $row8->dsq;                                    
}
else{

    $tot_shrt1 = 0;
    $qryinvs = '';
}
                                            
//$qrt8 = mysqli_query($con,"SELECT y.`dispatched_qty_pr` as dsq, y.`matrl_id_pr` as matId FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND y.`pr_no` = x.`reqno` AND x.`sp_id` = '$sp_id' AND x.`sub_work` = '$sub_work' AND y.`matrl_id_pr` = '$matrl_id' ");

$qrt18 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`sp_id` = '$sp_id' AND x.`sub_work` = '$sub_work' AND y.`matrl_id_pr` = '$matrl_id' AND y.`ref_po_no` = '$poNo' $qryinvs");
                                             $ftc18 = mysqli_fetch_object($qrt18);
          
    $tot_recv1 = $ftc18->dsq + $tot_shrt1;                                            


  //while($ftc8 = mysqli_fetch_object($qrt8)){

    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` a, `prj_requisition` x, `prj_quote_material_vitual_table` z WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND x.`sp_id` = '$sp_id' AND x.`sub_work` = '$sub_work' AND y.`matid` = '$matrl_id' AND y.`status`='1' AND  y.`unique_id` = z.`unique_id` AND z.`material_id` = y.`matid` AND x.`reqno` = z.`pr_no` AND a.`follow_up_status` NOT IN('4', '8') AND a.`po_no` = '$poNo'");
    $fetchmat = mysqli_fetch_object($ftch_mat);

     $amount = $tot_recv1*$fetchmat->rate;
     $gst_amount = ($tot_recv1*$fetchmat->rate*$fetchmat->gst_rate)/100;
     $total_amount = $total_amount + ($amount+$gst_amount);
 //}
     

  } 
  return $total_amount;
  //echo "Rs. " . number_format($total_amount,2);
}

function amountCalcultion2($con, $p_id, $sp_id, $pos, $matrl_id){
           $pos = explode(',', $pos); 
           $total_amount = 0;                              
               foreach($pos as $poNo){

    $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y, `prj_project` d, `prj_order` c  WHERE  x.`mrn_id` = a.`id` AND x.`mrn_id` = a.`id`  AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$sp_id' AND d.`id` = '$p_id' AND x.`mrn_mat_id` = '$matrl_id' AND a.mrn_status = '3' AND x.`po_no` = '$poNo' AND c.`id` = y.`project_name` AND d.`id` = c.`project_name`");
                                             
if (mysqli_num_rows($qry6) > 0)
{
$invs = array();
                                        while($fetchs = mysqli_fetch_object($qry6)){
                                                
                                                array_push($invs, $fetchs->mrn_id);
                                             } 
                                             $invs = implode(",", $invs);
                                             $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';


   $qrt8 =  mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as dsq, x.`mrn_mat_id` as matId FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y, `prj_project` d, `prj_order` c  WHERE   x.`mrn_id` = a.`id`  AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$sp_id' AND d.`id` = '$p_id' AND x.`mrn_mat_id` = '$matrl_id' AND a.mrn_status = '3'  AND y.`ref_po_no` = '$poNo' AND c.`id` = y.`project_name` AND d.`id` = c.`project_name`");                                       
        $tot_shrt1 = $row8->dsq;                                    
}
else{

    $tot_shrt1 = 0;
    $qryinvs = '';
}
                                            
//$qrt8 = mysqli_query($con,"SELECT y.`dispatched_qty_pr` as dsq, y.`matrl_id_pr` as matId FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND y.`pr_no` = x.`reqno` AND x.`sp_id` = '$sp_id' AND x.`sub_work` = '$sub_work' AND y.`matrl_id_pr` = '$matrl_id' ");

$qrt18 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x, `prj_project` d, `prj_order` c WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`sp_id` = '$sp_id' AND d.`id` = '$p_id' AND y.`matrl_id_pr` = '$matrl_id' AND y.`ref_po_no` = '$poNo' $qryinvs AND c.`id` = x.`project_name` AND d.`id` = c.`project_name`");
                                             $ftc18 = mysqli_fetch_object($qrt18);
          
    $tot_recv1 = $ftc18->dsq + $tot_shrt1;                                            


  //while($ftc8 = mysqli_fetch_object($qrt8)){

    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` a, `prj_requisition` x, `prj_quote_material_vitual_table` z, `prj_project` d, `prj_order` c WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND x.`sp_id` = '$sp_id' AND d.`id` = '$p_id' AND y.`matid` = '$matrl_id' AND y.`status`='1' AND  y.`unique_id` = z.`unique_id` AND z.`material_id` = y.`matid` AND x.`reqno` = z.`pr_no` AND a.`follow_up_status` NOT IN('4', '8') AND a.`po_no` = '$poNo' AND c.`id` = x.`project_name` AND d.`id` = c.`project_name`");
    $fetchmat = mysqli_fetch_object($ftch_mat);

     $amount = $tot_recv1*$fetchmat->rate;
     $gst_amount = ($tot_recv1*$fetchmat->rate*$fetchmat->gst_rate)/100;
     $total_amount = $total_amount + ($amount+$gst_amount);
 //}
     

  } 
  return $total_amount;
  //echo "Rs. " . number_format($total_amount,2);
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>BOM Status Report : Suryam Group</title>
    <!-- Bootstrap Core CSS -->

    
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


        <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

         <script src="../../js/bootstrap.min.js"></script>       
    

        <link rel="shortcut icon" href="images/favicon.png" />

        <!--Clock-->

        <script src="../../js/clock.js" type="text/javascript"></script>

       <!-- <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>-->




<script>
$(document).ready(function() { 
  startclock ();
 // $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});

  $("#prj_type").change(function(){ 
         
                var prj = $("#p_name").val();
                var typ = $(this).val();

                
                  $.ajax({
                    url:"get_rqston_prj.php",
                    data:{ptm_typ:typ},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#p_name").html(resp);
                      $("#sp_name").html('<option value="">------- Select --------</option>');
                    $("#bms").html('<option value="">------- Select --------</option>');
                                              }
                          });
          });
  $("#p_name").change(function(){ 
         
                var prj = $("#p_name").val();



                var typ = "EPC";

              if(typ=="ASSETS"){
                 $.ajax({
                    url:"getnewpo1.php",
                    data:{p_id:prj,ptm_typ:typ,sp_id:1},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#sp_name").html('');
                      $("#req_no").html(resp);

                                              }
                          });
              }else{
                $.ajax({
                    url:"getnewpo1.php",
                    data:{p_id:prj,ptm_typ:typ},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#sp_name").html(resp);

                                              }
                          });

              }

                                                });
  $("#sp_name").change(function(){ 
         
                var prj = $("#p_name").val();

                var sprj = $("#sp_name").val();

                var typ = "EPC";

              
                  $.ajax({
                    url:"getnewpo1.php",
                    data:{p_id:prj,sp_id:sprj,ptm_typ1:typ},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#bms").html(resp);

                                              }
                          });
                                                });

})

</script>
<style type="text/css">
    .table-striped td{ white-space:nowrap; }
   
    .table-responsive {
      overflow: scroll;
      height: 50em;
    }
.table-responsive th {
      position: sticky;
      top: 0;
      white-space: nowrap;
      z-index: 10;
      background-color:#a2fc8b;
    }
    .table-responsive tbody tr:nth-child(1) th{
        top: 2.5em;
        background: antiquewhite;
    }

    .table-responsive tbody tr:last-child td {
      /*position: sticky;
      bottom: 0;
      white-space: nowrap;*/
      background: #d43f3a;
      font-weight: 600;
    color: #fff;
    }

</style>

    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               <?php require_once('../../header.php'); // include Header Portion ?>
               <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="color: brown;">BOM Status Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
<div class="row">
   <div class="col-lg-12">
      <div class="panel panel-default">  
      <div class="panel-heading" >
        <div class="row">
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-11">
        <form name="form" method="get" onsubmit="return valid_form();">
                  <div class="form-row">                                        
                     <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                        <label><b>Project</b></label>
                         <select name="p_name" id="p_name" class="form-control">
                             <?php $prjc = mysqli_query($con,"SELECT DISTINCT y.* FROM `prj_order` x, `prj_project` y, `prj_requisition` z WHERE z.`project_name` = x.`id` AND x.`project_name` = y.`id` AND x.`status` = '1' AND z.`project_type` = 'EPC' ");
 ?>
        <option value="">------- Select --------</option>
        <?php     while ($rowt = mysqli_fetch_object($prjc)) { 
            if($rowt->id == $_GET['p_name']) {$selOptn = "selected";} else{$selOptn="";}
                    echo "<option value='" . $rowt->id ."' ".$selOptn.">" . $rowt->pname."</option>";
                  }  ?>    
                         </select>
                     </div>
                     <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                        <label><b>Sub Project</b></label>
                         <select name="sp_name" id="sp_name" class="form-control">
                          <?php   if($_GET['sp_name']){
 $subproid1 = $_GET['sp_name'];
       $sql_fetchs1 = mysqli_query($con,"SELECT `spname` FROM `prj_subproject` WHERE `id` = '$subproid1' ");                       
         $row1 = mysqli_fetch_array($sql_fetchs1); 
         echo "<option value='".$subproid1."'>".$row1['spname']."</option>"; }?>
                         </select>
                     </div>                     
                      <div class="form-group col-xs-12 col-sm-6 col-lg-2 text-right">
                        <div style="margin-top: 23px;">
                          <input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary btn-xs">
                           <a href="bom_status_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                        </div>
                      </div>
                    </div>
                </form>
                </div><div class="col-xs-12 col-sm-6 col-md-6 col-lg-1">
                    <?php if(isset($_GET['search'])){?>
                <form method="get" action="bomstatusdownld_reprt.php" style="margin-top: 23px;"> 
                    
                    <input type="hidden" name="p_name" value="<?php echo $_GET['p_name'];?>" />
                    <input type="hidden" name="sp_name" value="<?php echo $_GET['sp_name'];?>" />
                                    <input type="submit" name="bomdown_treport" value="Download Excel" class="btn btn-warning btn-xs">
                                </form> 
                            <?php }?>
                            
                            </div>
                        </div>
                             </div>
                            <!-- /.panel-heading -->                          
            
          <div class="panel-body table-responsive" style="padding: 5px;overflow:auto;">
               <table class="table table-striped" style="width:100%;" border='2'>
        <thead> 
            <tr><th colspan="10"></th><th colspan="6">PR Details</th><th colspan="6">PO Details</th><th colspan="6">MRN Details</th><th colspan="4">GAP PR - PO</th><th colspan="4">GAP PO - MRN</th></tr>
                                            
        </thead> 
<tbody>
    <tr style="background-color:#a2fc8b;"> 
                                      
                                      <th>BMS</th>
                                      <th>SUB BMS</th>
                                      <th>Materials</th>
                                       <th>UOM</th>
                                       <th>Unit/Quantity</th> 
                                       <th>Total Unit</th>                                                                             
                                       <th>Total Quantity</th>
                                       <th>Rate</th>
                                       <th>GST Rate</th>
                                       <th>Total Rate</th>
                                                                              
                                       
                                       <th>Quantity</th>
                                       <th>Amount</th>
                                       <th>Amount Balance</th>
                                       <th>Amount Balance %</th>
                                       <th>Balance Quantity</th>
                                       <th>Balance Quantity %</th>
                                       
                                       
                                       <th>Quantity</th>
                                       <th>Amount</th>
                                       <th>Amount Balance</th>
                                       <th>Amount Balance %</th>
                                       <th>Balance Quantity</th>
                                       <th>Balance Quantity %</th>
                                       
                                       
                                       <th>Quantity</th>
                                       <th>Amount</th>
                                       <th>Amount Balance</th>
                                       <th>Amount Balance %</th>
                                       <th>Balance Quantity</th>
                                       <th>Balance Quantity %</th>

                                       <th>Quantity</th>
                                       <th>Quantity %</th>
                                       <th>Amount</th>
                                       <th>Amount %</th>

                                       <th>Quantity</th>
                                       <th>Quantity %</th>
                                       <th>Amount</th>
                                       <th>Amount %</th>
                                           </tr>
    <?php    

    // Pagination

    $getUrl = '';
    if(isset($_GET['search'])){
        $getUrl = '?p_name='.$_GET['p_name'].'&sp_name='.$_GET['sp_name'].'&search=SEARCH';

                    if(isset($_GET['p_name']) && $_GET['p_name']!=''){
                    
                    $p_name=$_GET['p_name'];                  
                   
                     $srch_p_name1="z.`project_id` = '$p_name'";
               
                }else{
                    
                     $srch_p_name1=""; 
                      
                    }

                    if(isset($_GET['sp_name']) && $_GET['sp_name']!=''){
                       
                    $sp_name=$_GET['sp_name'];
                   
                    $srch_sp_name1="AND z.`sproject_id` = '$sp_name'";
                
                    }else{
                    $srch_sp_name1="";
                       
                    } 
    
    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM (SELECT DISTINCT z.* FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z,`prj_order` w WHERE ($srch_p_name1  $srch_sp_name1 ) AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id` AND x.`project_name` = w.`id` ORDER BY z.id DESC) AS t");
     $limit = 100;
 } else{
    
     //$query = mysqli_query($con, "SELECT COUNT(*) as num FROM (SELECT DISTINCT z.* FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z,`prj_order` w WHERE x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id` AND x.`project_name` = w.`id` ORDER BY z.id DESC) AS t");
    //$limit = 10;
 }
    
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
                                    // How many items to show per page
    
  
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
        if(isset($_GET['search'])) // For Search
          {
            $search_by = mysqli_real_escape_string($con,$_GET['search_by']);               
                    

                    if(isset($_GET['p_name']) && $_GET['p_name']!=''){
                    
                    $p_name=$_GET['p_name'];                   
                    
                     $srch_p_name1="z.`project_id` = '$p_name'";   
                    
               
                }else{
                    
                     $srch_p_name1=""; 
                      
                    }

                    if(isset($_GET['sp_name']) && $_GET['sp_name']!=''){
                       
                    $sp_name=$_GET['sp_name'];
                    
                    $srch_sp_name1="AND z.`sproject_id` = '$sp_name'";
                
                    }else{
                    $srch_sp_name1="";                     
                       
                    }

            $vwb = mysqli_query($con,"SELECT DISTINCT z.*,w.`project_name`, x.sub_id, x.`project_name` as pId FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z,`prj_order` w WHERE ($srch_p_name1  $srch_sp_name1 )  AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id` AND x.`project_name` = w.`id`  ORDER BY z.id DESC LIMIT $start,$limit");              

          }
        else // For Normal
          {

              //$vwb = mysqli_query($con,"SELECT DISTINCT z.*,w.`project_name`, x.sub_id, x.`project_name` as pId FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z,`prj_order` w WHERE  x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id` AND x.`project_name` = w.`id`  ORDER BY z.id DESC LIMIT $start,$limit");
                        
          }
          
    $total_results = mysqli_num_rows($result);
    if($total_results == 0) // Set For Record Not Found 
    {
      $Error_message="NO RECORDS FOUND.";
    }
  
$i=$start;       
$totalsumtotalm = 0;
$totlBomPRAmnt = 0;
$totlBomPOAmnt = 0;
$totlBomMrnAmnt = 0;
$totlAmtPRBalnc = 0;
$totlAmtPOBalnc = 0;
$totlAmtMRNBalnc = 0;
                    while($ftvw = mysqli_fetch_object($vwb)) 

                        {
                             $subproid = $ftvw->sub_id;
                            $projid =  $ftvw->project_name;
           
                                             $totlRow = 0;



          $mtqr = mysqli_query($con,"SELECT COUNT(x.`material_name`) AS totlMtrl FROM `prj_material_info` x, `prj_material` y WHERE x.`sub_id` = $subproid AND x.`sub_work` = '$ftvw->id' AND x.`material_name` = y.`id`");
                if(mysqli_num_rows($mtqr)>0){ 
                                            $ftc17 = mysqli_fetch_object($mtqr);
                                            $totlRow = $ftc17->totlMtrl; 
                                                
                                              } else{
                                               $totlRow = $totlRow + 1; 

                                             }   
                ?>        
    <tr>
    
    <td rowspan="<?php echo $totlRow;?>">
        <?php
                            $mibm = mysqli_query($con,"SELECT `bms_supply`,`bms_supply_alias`,`bms_supply_uom` FROM prj_bms_supply_mstr WHERE id = $ftvw->main_bms_id; ");
                            $ftmb = mysqli_fetch_object($mibm);
                            echo $ftmb->bms_supply;
                          ?>                              
                          </td>
    <td rowspan="<?php echo $totlRow;?>"><?php echo $ftvw->sub_bms; ?></td>
    
             <?php  
            if($totlRow>0){
             

             $mtqr = mysqli_query($con,"SELECT x.*, y.`material_name`, y.`uom`, y.`id` as mtrid FROM `prj_material_info` x, `prj_material` y WHERE x.`sub_id` = $subproid AND x.`sub_work` = '$ftvw->id' AND x.`material_name` = y.`id`");

             
          
        while($ftqry = mysqli_fetch_object($mtqr)){?>

        <td><?php echo $ftqry->material_name; ?></td>
        <td><?php echo $ftqry->uom; ?></td>
        <td><?php if($ftqry->qty != '' ){ $qtn = $ftqry->qty; echo round($qtn,2); }else{$qtn = '0'; echo $qtn;} ?></td>
        <td>
        <?php          
          //$unt = mysqli_query($con,"SELECT SUM(y.`qty`) as tunit FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = $ftvw->pId AND x.`unique_id` = y.`unique_id`");


        $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $projid AND  FIND_IN_SET('$subproid',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");
        

              

                           
                         while ($fetchs2 = mysqli_fetch_object($sql_fetchs)) {

        
        $unt = mysqli_query($con,"SELECT SUM(y.qty) as tunit FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`project_id` = $projid AND x.`subprj_id`=$subproid AND x.`id` = y.`prj_vill_id` AND y.`bm_type`='Supply'  AND y.`bm`='$fetchs2->id'");
          $funt = mysqli_fetch_object($unt);
          $unty = $funt->tunit;
      
  }
          echo $unty;
        ?>
        </td>
        <td>
          <?php
            $vrty = $ftqry->qty * $unty;
            if(isset($vrty)){
              echo round($vrty,2); 
            }else{
              echo 0;
            }
            
          ?>
        </td> 
        <td>
       <?php $sums = $ftqry->per_pc;
                          echo "Rs. " . number_format($sums,2); ?>
    </td>

    <td>
        <?php
                            $sums1 = ($sums * $ftqry->gst_percent)/100;

                           echo "Rs. " . number_format($sums1,2); ?>
                </td> 
                <td>
                    <?php
                             
                            $sumtotalm = ($vrty)*($sums+$sums1);

                            $totalsumtotalm = $totalsumtotalm + $sumtotalm;

                            
                            echo "Rs. " .number_format($sumtotalm,2); 
                            
                           
                           ?>
                </td>

<?php
            $totlPRAmnt = 0;
             $ttlPRQty = 0;
             $ttlPOQty = 0;
             $totlPOAmnt = 0;
             $tot_recv1 = 0;
  

                $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM `prj_requisition_bom` x, `prj_requisition` y, `prj_req_approval` a WHERE  y.`unique_id` = a.`unique_id` AND x.`unique_id` = y.`unique_id` AND y.`sp_id` = '$subproid' AND y.`sub_work` = '$ftvw->id' AND x.`material_name` = '$ftqry->mtrid' AND y.`status`='1' AND y.`project_type` IN('EPC')  AND a.`approve` NOT IN('0','2')");
                      
          while($ftc2 = mysqli_fetch_object($qrt1)){
                $ttlPRQty = $ttlPRQty + $ftc2->fnq;
            }             
            

            $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_requisition` y, `prj_req_approval` a  WHERE y.`unique_id` = a.`unique_id` AND x.`unique_id` = y.`unique_id` AND y.`sp_id` = '$subproid' AND y.`sub_work` = '$ftvw->id'  AND x.`material_name` = '$ftqry->mtrid' AND y.`status`='1'  AND y.`project_type` IN('EPC')  AND a.`approve` NOT IN('0','2')");

                                    while($tftch = mysqli_fetch_object($sql_fetchs)){
                                  
                $totlPRAmnt = $ttlPRQty + $tftch->tlvlu;

                $totlBomPRAmnt = $totlBomPRAmnt + $totlPRAmnt;
           } 
                  
                ?>                
                              
<td style="background: #fff9c4;"><?php echo $ttlPRQty; ?></td>
<td style="background: #fff9c4;">
<?php 

                                   echo "Rs. " . number_format($totlPRAmnt,2);

                                ?>
</td>
    
<td style="background: #fff9c4;">
<?php


     $amtPRBalnc = ($sumtotalm) - $totlPRAmnt;  
     $totlAmtPRBalnc = $totlAmtPRBalnc +  $amtPRBalnc;                           
echo "Rs. " . number_format($amtPRBalnc,2);

                                ?>
</td>
<td style="background: #fff9c4;">
    <?php echo  number_format($amtPRBalnc /($sumtotalm)*100,2); ?>
</td>
<td style="background: #fff9c4;">
<?php echo $balncPRQty =  $vrty - $ttlPRQty;?>
</td>
<td style="background: #fff9c4;">
<?php echo  number_format(($balncPRQty/$vrty)*100,2);?>
</td>
               <?php
                
                $qrt13 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a, `prj_requisition` x WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND x.`reqno` = y.`pr_no` AND a.`follow_up_status` NOT IN('4', '8') AND x.`sp_id` = '$subproid' AND x.`sub_work` = '$ftvw->id' AND y.`material_id` = '$ftqry->mtrid' GROUP BY y.`pr_no`") ;
           

           while($ftc13 = mysqli_fetch_object($qrt13)){
                $totlPOAmnt = $totlPOAmnt + $ftc13->PoAmnt;
                $totlBomPOAmnt = $totlBomPOAmnt + $totlPOAmnt;
           }
                 
              
                $qrt14 = mysqli_query($con,"SELECT SUM(CAST(y.`qty`AS DECIMAL(10,2)))as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a, `prj_requisition` x WHERE  y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND x.`reqno` = y.`pr_no` AND a.`status`='1' AND a.`follow_up_status` NOT IN('4', '8') AND x.`sp_id` = '$subproid' AND x.`sub_work` = '$ftvw->id' AND y.`material_id` = '$ftqry->mtrid' GROUP BY y.`pr_no`") ;
   

            while($ftc14 = mysqli_fetch_object($qrt14)){
                $ttlPOQty = $ttlPOQty + $ftc14->dsq;
            }

?>
        <td style="background: #81c784;"><?php echo $ttlPOQty;?></td>
    <td style="background: #81c784;"><?php echo "Rs. " . number_format($totlPOAmnt,2);?></td>
    <td style="background: #81c784;">
<?php

     $amtPOBalnc = $totlPRAmnt - $totlPOAmnt; 
     $totlAmtPOBalnc =  $totlAmtPOBalnc +  $amtPOBalnc;                          
echo "Rs. " . number_format($amtPOBalnc,2);

                                ?>
</td>
<td style="background: #81c784;">
<?php echo number_format(($amtPOBalnc/$totlPRAmnt)*100,2);?>
</td>
<td style="background: #81c784;">
<?php echo  $balncPOQty = $ttlPRQty - $ttlPOQty;?>
</td>
<td style="background: #81c784;">
<?php echo number_format($balncPOQty/$ttlPRQty,2);?>
</td>


    

                                       <td style="background:#ccff90;">
                                        <?php 

                                       $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id`  AND a.mrn_status = '3' AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$subproid' AND y.`sub_work` = '$ftvw->id' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                                             if (mysqli_num_rows($qry6) > 0)
                                             {
$invs = array();                                              while($fetchs = mysqli_fetch_object($qry6)){
                                                
                                                 array_push($invs, $fetchs->mrn_id);
                                             } 
                                             $invs = implode(",", $invs);
                                             $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';
                                             
                                            $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id` AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$subproid' AND y.`sub_work` = '$ftvw->id' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                                            $row2 = mysqli_fetch_object($qry7);
                                            
                                            $tot_shrt1 = $row2->all_shrt;
                                             }
                                             else{
                                                $tot_shrt1 = 0;
                                                 $qryinvs = '';
                                                
                                            }
                                             $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`sp_id` = '$subproid' AND x.`sub_work` = '$ftvw->id' AND y.`matrl_id_pr` = '$ftqry->mtrid' $qryinvs");
                                             $ftc8 = mysqli_fetch_object($qrt8);
                                            
                                         echo $tot_recv1 = $ftc8->dsq + $tot_shrt1;

                                         $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a, `prj_requisition` x WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND x.`reqno` = y.`pr_no` AND x.`sp_id` = '$subproid' AND x.`sub_work` = '$ftvw->id' AND y.`matrl_id_pr` = '$ftqry->mtrid' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");
$pos = array();
            while($ftc7 = mysqli_fetch_object($qrt7)){
               
                array_push($pos, $ftc7->ref_po_no);
             }
 $pos = implode(",", $pos);
                                             ?>
                                                 
                                             </td>
                                       <td style="background:#ccff90;"><?php $tot_recvAmnt = amountCalcultion1($con, $subproid, $ftvw->id, $pos, $ftqry->mtrid); echo "Rs. " . number_format($tot_recvAmnt,2);?></td>
                                     <td style="background: #ccff90;">
<?php

$totlBomMrnAmnt = $totlBomMrnAmnt + $tot_recvAmnt;

     $amtMRNBalnc = $totlPOAmnt - $tot_recvAmnt;
     $totlAmtMRNBalnc = $totlAmtMRNBalnc + $amtMRNBalnc;                              
echo "Rs. " . number_format($amtMRNBalnc,2);

                                ?>
</td>
<td style="background:#ccff90;">
<?php echo number_format(($amtMRNBalnc/$totlPOAmnt)*100,2);?>
</td>
<td style="background: #ccff90;">
<?php echo  $balncMRnQty = $ttlPOQty - $tot_recv1;?>
</td>
<td style="background: #ccff90;">
<?php echo number_format(($balncMRnQty/$ttlPOQty)*100,2);?>
</td>
<td style="background: #a7ffeb;"><?php echo $ttlPRQty - $ttlPOQty;?></td>
<td style="background: #a7ffeb;"><?php echo number_format(($ttlPOQty/$ttlPRQty)*100,2);?></td>
<td style="background: #a7ffeb;"><?php echo "Rs. " . number_format($totlPRAmnt - $totlPOAmnt,2);?></td>
<td style="background: #a7ffeb;"><?php echo number_format(($totlPOAmnt/$totlPRAmnt)*100,2);?></td>
<td style="background-color: #cfd8dc;"><?php echo $ttlPOQty - $tot_recv1;?></td>
<td style="background-color: #cfd8dc;"><?php echo number_format(($tot_recv1/$ttlPOQty)*100,2);?></td>
<td style="background-color: #cfd8dc;"><?php echo "Rs. " . number_format($totlPOAmnt - $tot_recvAmnt,2);?></td>
<td style="background-color: #cfd8dc;"><?php echo number_format(($tot_recvAmnt/$totlPOAmnt)*100,2);?></td>

</tr><tr>

<?php } } 
else { echo '<td colspan="29"></td>';} }
?>
</tr>           
  
    <tr style="background-color:#a2fc8b;">
        <th colspan="37">Additional Material</strong></th>
    </tr>
    <?php 
    $p_name1 = $_GET['p_name'];
    $sp_name1 = $_GET['sp_name']; 
    $mtrs1 = array();
           
           $mtqr1 = mysqli_query($con,"SELECT DISTINCT x.`material_name` as mtrid FROM `prj_material_info` x, `prj_order` z, `prj_project` b WHERE x.`sub_id` = '$sp_name1' AND b.`id` = '$p_name1' AND z.`id` = x.`project_id` AND b.`id` = z.`project_name`");
           while($ftqry1 = mysqli_fetch_object($mtqr1)){
            array_push($mtrs1, $ftqry1->mtrid);            
           }
           $mtrs1 = implode(",", $mtrs1);

              $qrt2 = mysqli_query($con,"SELECT DISTINCT x.`material_name` as mtrid, c.`material_name`, c.`uom`  FROM `prj_requisition_bom` x, `prj_requisition` y, `prj_order` z, `prj_project` b, `prj_req_approval` a, `prj_material` c WHERE  y.`unique_id` = a.`unique_id` AND x.`unique_id` = y.`unique_id` AND y.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND x.`material_name` NOT IN($mtrs1) AND y.`status`='1' AND y.`project_type` IN('EPC')  AND a.`approve` NOT IN('0','2') AND z.`id` = y.`project_name` AND b.`id` = z.`project_name` AND x.`material_name` = c.`id`");             
          
        while($ftqry2 = mysqli_fetch_object($qrt2)){?>
            <tr>
            <td colspan="2"></td>
        <td><?php echo $ftqry2->material_name; ?></td>
        <td><?php echo $ftqry2->uom; ?></td>
        <td colspan="6"></td>        

<?php
            $totlPRAmnt = 0;
             $ttlPRQty = 0;
             $ttlPOQty = 0;
             $totlPOAmnt = 0;
             $tot_recv1 = 0;
  

                $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM `prj_requisition_bom` x, `prj_requisition` y, `prj_order` z, `prj_project` b, `prj_req_approval` a WHERE  y.`unique_id` = a.`unique_id` AND x.`unique_id` = y.`unique_id` AND y.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND x.`material_name` = '$ftqry2->mtrid' AND y.`status`='1' AND y.`project_type` IN('EPC')  AND a.`approve` NOT IN('0','2') AND z.`id` = y.`project_name` AND b.`id` = z.`project_name`");
                      
          while($ftc2 = mysqli_fetch_object($qrt1)){
                $ttlPRQty = $ttlPRQty + $ftc2->fnq;
            }

            $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_requisition` y, `prj_order` z, `prj_project` b, `prj_req_approval` a  WHERE y.`unique_id` = a.`unique_id` AND x.`unique_id` = y.`unique_id` AND y.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND x.`material_name` = '$ftqry2->mtrid' AND y.`status`='1'  AND y.`project_type` IN('EPC')  AND a.`approve` NOT IN('0','2') AND z.`id` = y.`project_name` AND b.`id` = z.`project_name`");

                                    while($tftch = mysqli_fetch_object($sql_fetchs)){
                                  
                $totlPRAmnt = $ttlPRQty + $tftch->tlvlu;

                $totlBomPRAmnt = $totlBomPRAmnt + $totlPRAmnt;
           } 
 ?>
                              
<td style="background: #fff9c4;"><?php echo $ttlPRQty; ?></td>
<td style="background: #fff9c4;">
<?php
 echo "Rs. " . number_format($totlPRAmnt,2);
?>
</td>    
<td style="background: #fff9c4;">
<?php                                  
echo "Rs. " . number_format(0,2);
?>
</td>
<td style="background: #fff9c4;">
    <?php echo  number_format(0,2); ?>
</td>
<td style="background: #fff9c4;">
<?php echo $balncPRQty =  0;?>
</td>
<td style="background: #fff9c4;">
<?php echo  number_format(0,2);?>
</td>
               <?php
                
                $qrt13 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a, `prj_requisition` x, `prj_project` b, `prj_order` c WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND x.`reqno` = y.`pr_no` AND a.`follow_up_status` NOT IN('4', '8') AND x.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND y.`material_id` = '$ftqry2->mtrid' AND c.`id` = x.`project_name` AND b.`id` = c.`project_name` GROUP BY y.`pr_no`") ;
           

           while($ftc13 = mysqli_fetch_object($qrt13)){
                $totlPOAmnt = $totlPOAmnt + $ftc13->PoAmnt;
                $totlBomPOAmnt = $totlBomPOAmnt + $totlPOAmnt;
           }
                 
              
                $qrt14 = mysqli_query($con,"SELECT SUM(CAST(y.`qty`AS DECIMAL(10,2)))as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a, `prj_requisition` x, `prj_project` b, `prj_order` c WHERE  y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND x.`reqno` = y.`pr_no` AND a.`status`='1' AND a.`follow_up_status` NOT IN('4', '8') AND x.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND y.`material_id` = '$ftqry2->mtrid' AND c.`id` = x.`project_name` AND b.`id` = c.`project_name` GROUP BY y.`pr_no`") ;
   

            while($ftc14 = mysqli_fetch_object($qrt14)){
                $ttlPOQty = $ttlPOQty + $ftc14->dsq;
            }

?>
        <td style="background: #81c784;"><?php echo $ttlPOQty;?></td>
    <td style="background: #81c784;"><?php echo "Rs. " . number_format($totlPOAmnt,2);?></td>
    <td style="background: #81c784;">
<?php

     $amtPOBalnc = $totlPRAmnt - $totlPOAmnt;   
     $totlAmtPOBalnc =  $totlAmtPOBalnc +  $amtPOBalnc;                           
echo "Rs. " . number_format($amtPOBalnc,2);

                                ?>
</td>
<td style="background: #81c784;">
<?php echo number_format(($amtPOBalnc/$totlPRAmnt)*100,2);?>
</td>
<td style="background: #81c784;">
<?php echo  $balncPOQty = $ttlPRQty - $ttlPOQty;?>
</td>
<td style="background: #81c784;">
<?php echo number_format($balncPOQty/$ttlPRQty,2);?>
</td>
<td style="background:#ccff90;">
                                        <?php 

                                        $invs = array();

                                       $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y, `prj_project` b, `prj_order` c  WHERE  x.`mrn_id` = a.`id`  AND a.mrn_status = '3' AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND x.`mrn_mat_id` = '$ftqry2->mtrid' AND c.`id` = y.`project_name` AND b.`id` = c.`project_name`");
                                             if (mysqli_num_rows($qry6) > 0)
                                             {
                                              while($fetchs = mysqli_fetch_object($qry6)){
                                                
                                                array_push($invs, $fetchs->mrn_id); 
                                             } 

                                             $invs = implode(",", $invs);

                                             $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';
                                             
                                            $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y, `prj_project` b, `prj_order` c  WHERE  x.`mrn_id` = a.`id` AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$sp_name1' AND b.`id` = '$p_name1' AND x.`mrn_mat_id` = '$ftqry2->mtrid' AND c.`id` = y.`project_name` AND b.`id` = c.`project_name`");
                                            $row2 = mysqli_fetch_object($qry7);
                                            
                                            $tot_shrt1 = $row2->all_shrt;
                                             }
                                             else{
                                                $tot_shrt1 = 0;
                                                 $qryinvs = '';
                                                
                                            }
                                             $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x, `prj_project` d, `prj_order` c WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`sp_id` = '$sp_name1' AND d.`id` = '$p_name1' AND y.`matrl_id_pr` = '$ftqry2->mtrid' $qryinvs AND c.`id` = x.`project_name` AND d.`id` = c.`project_name`");
                                             $ftc8 = mysqli_fetch_object($qrt8);
                                            
                                         echo $tot_recv1 = $ftc8->dsq + $tot_shrt1;

                                         $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a, `prj_requisition` x, `prj_project` d, `prj_order` c WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND x.`reqno` = y.`pr_no` AND x.`sp_id` = '$sp_name1' AND d.`id` = '$p_name1' AND y.`matrl_id_pr` = '$ftqry2->mtrid' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'') AND c.`id` = x.`project_name` AND d.`id` = c.`project_name`");
$pos = array();
            while($ftc7 = mysqli_fetch_object($qrt7)){
                
                 array_push($pos, $ftc7->ref_po_no); 
             }

               $pos = implode(",", $pos);                              ?>
                                                 
</td>
<td style="background:#ccff90;"><?php $tot_recvAmnt = amountCalcultion2($con, $p_name1, $sp_name1, $pos, $ftqry2->mtrid);echo "Rs. " . number_format($tot_recvAmnt,2);?></td>
 <td style="background: #ccff90;">
<?php

$totlBomMrnAmnt = $totlBomMrnAmnt + $tot_recvAmnt;

     $amtMRNBalnc = $totlPOAmnt - $tot_recvAmnt;
     $totlAmtMRNBalnc = $totlAmtMRNBalnc + $amtMRNBalnc;                             
echo "Rs. " . number_format($amtMRNBalnc,2);

                                ?>
</td>
<td style="background:#ccff90;">
<?php echo number_format(($amtMRNBalnc/$totlPOAmnt)*100,2);?>
</td>
<td style="background: #ccff90;">
<?php echo  $balncMRnQty = $ttlPOQty - $tot_recv1;?>
</td>
<td style="background: #ccff90;">
<?php echo number_format(($balncMRnQty/$ttlPOQty)*100,2);?>
</td>
<td style="background: #a7ffeb;"><?php echo $ttlPRQty - $ttlPOQty;?></td>
<td style="background: #a7ffeb;"><?php echo number_format(($ttlPOQty/$ttlPRQty)*100,2);?></td>
<td style="background: #a7ffeb;"><?php echo "Rs. " . number_format($totlPRAmnt - $totlPOAmnt,2);?></td>
<td style="background: #a7ffeb;"><?php echo number_format(($totlPOAmnt/$totlPRAmnt)*100,2);?></td>
<td style="background-color: #cfd8dc;"><?php echo $ttlPOQty - $tot_recv1;?></td>
<td style="background-color: #cfd8dc;"><?php echo number_format(($tot_recv1/$ttlPOQty)*100,2);?></td>
<td style="background-color: #cfd8dc;"><?php echo "Rs. " . number_format($totlPOAmnt - $tot_recvAmnt,2);?></td>
<td style="background-color: #cfd8dc;"><?php echo number_format(($tot_recvAmnt/$totlPOAmnt)*100,2);?></td>
</tr>
<?php } 
?>
 <tr>
                                    <td colspan="9"></td>
                                    <td><?php echo "Rs. " . number_format($totalsumtotalm,2);?></td>
                                    <td></td>
                                    <td><?php echo "Rs. " . number_format($totlBomPRAmnt,2);?></td>
                                    <td colspan="5"><?php echo "Rs. " . number_format($totlAmtPRBalnc,2);?></td>
                                    <td><?php echo "Rs. " . number_format($totlBomPOAmnt,2);?></td>
                                    <td><?php echo "Rs. " . number_format($totlAmtPOBalnc,2);?></td>
                                    <td colspan="4"></td>
                                    <td><?php echo "Rs. " . number_format($totlBomMrnAmnt,2);?></td>
                                    <td><?php echo "Rs. " . number_format($totlAmtMRNBalnc,2);?></td>
                                    <td colspan="11"></td>
                                </tr>
</tbody>

                               
                           
       

                                   
    <thead> 
        <tr><th colspan="10"></th><th colspan="6"></th><th colspan="6">JO Details</th><th colspan="6">WORK Completition Details</th><th colspan="4"></th><th colspan="4">GAP JO - WORK</th></tr>
    </thead> 
<tbody>
    <tr style="background-color:#a2fc8b;"> 
                                      
                                      <th>BMS</th>
                                      <th>SUB BMS</th>
                                      <th>Vendor Work</th>
                                       <th>UOM</th>
                                       <th>Unit/Quantity</th>                                       
                                       
                                       <th>Total Unit</th>                                                                             
                                       <th>Total Quantity</th> 
                                       <th>Rate</th>  
                                       <th><font color="antiquewhite">GST Rate</font></th>                                    
                                       <th>Total Cost</th>

                                       <th><font color="antiquewhite">Quantity</font></th>
                                       <th><font color="antiquewhite">Amount</font></th>
                                       <th><font color="antiquewhite">Amount Balance</font></th>
                                       <th><font color="antiquewhite">Amount Balance %</font></th>
                                       <th><font color="antiquewhite">Balance Quantity</font></th>
                                       <th><font color="antiquewhite">Balance Quantity %</font></th>
                                       
                                       <th>Quantity</th>
                                       <th>Amount</th>
                                       <th>Amount Balance</th>
                                       <th>Amount Balance %</th>
                                       <th>Balance Quantity</th>
                                       <th>Balance Quantity %</th>
                                       
                                       
                                       <th>Quantity</th>
                                       <th>Amount</th>
                                       <th>Amount Balance</th>
                                       <th>Amount Balance %</th>
                                       <th>Balance Quantity</th>
                                       <th>Balance Quantity %</th>

                                       <th><font color="antiquewhite">Quantity</font></th>
                                       <th><font color="antiquewhite">Quantity %</font></th>
                                       <th><font color="antiquewhite">Amount</font></th>
                                       <th><font color="antiquewhite">Amount %</font></th>
                                       

                                       <th>Quantity</th>
                                       <th>Quantity %</th>
                                       <th>Amount</th>
                                       <th>Amount %</th>                    
                                                   
                                           </tr>
    <?php 

            $vwb = mysqli_query($con,"SELECT DISTINCT z.*, w.`project_name`, x.sub_id, x.`project_name` as pId FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y, `prj_sub_bms` z, `prj_order` w WHERE ($srch_p_name1  $srch_sp_name1)  AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = z.`id` AND x.`project_name` = w.`id`  ORDER BY z.id DESC LIMIT $start,$limit");
      
$totalsumtotalm1 = 0;

$totlBomJOAmnt = 0;
$totlBomWCAmnt = 0;

$totlAmtJOBalnc = 0;
$totlAmtWCBalnc = 0;
                    while($ftvw = mysqli_fetch_object($vwb)) 

                        {
                             $subproid = $ftvw->sub_id;
                            $projid =  $ftvw->project_name;           
                                            
                ?>        
    <tr>    
    <td>
        <?php
                            $mibm = mysqli_query($con,"SELECT `bms_work`,`bms_work_alias`,`bms_work_uom` FROM prj_bms_work_mstr WHERE id = $ftvw->main_bms_id; ");
                            $ftmb = mysqli_fetch_object($mibm);
                            echo $ftmb->bms_work;
                          ?>                              
    </td>
        <td><?php echo $ftvw->sub_bms; ?></td> 
        <td><?php echo $ftvw->alias_name; ?></td>
        <td><?php echo $ftmb->bms_work_uom; ?></td>
        <?php $mtqr = mysqli_query($con,"SELECT y.`vendor_qty` FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`sub_id` = $subproid AND y.`sub_work_lbr` = '$ftvw->id' AND x.`unique_id` = y.`unique_id` ORDER BY y.`id` DESC");

             
          
        $ftqry = mysqli_fetch_object($mtqr);?>
        <td><?php if($ftqry->vendor_qty != '' ){ $qtn = $ftqry->vendor_qty; echo round($qtn,2); }else{$qtn = '0'; echo $qtn;} ?></td>
        <td>
        <?php          
          //$unt = mysqli_query($con,"SELECT SUM(y.`qty`) as tunit FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = $ftvw->pId AND x.`unique_id` = y.`unique_id`");

          $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $projid AND  FIND_IN_SET('$subproid',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");
        

              

                           
                         while ($fetchs2 = mysqli_fetch_object($sql_fetchs)) {

        
        $unt = mysqli_query($con,"SELECT SUM(y.qty) as tunit FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`project_id` = $projid AND x.`subprj_id`=$subproid AND x.`id` = y.`prj_vill_id` AND y.`bm_type`='Work'  AND y.`bm`='$fetchs2->id'");
          $funt = mysqli_fetch_object($unt);
          $unty = $funt->tunit;
      }
          echo $unty;
        ?>
        </td>
        <td>
          <?php
            $vrty = $ftqry->vendor_qty * $unty;
            if(isset($vrty)){
              echo round($vrty,2); 
            }else{
              echo 0;
            }
            
          ?>
        </td> 
        <td>
        <?php 
        
         $resultvnd = mysqli_query($con,"SELECT y.* FROM `prj_bill_material` x, `prj_bom_labour` y,`prj_order` w WHERE w.`project_name`='$projid' AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = $ftvw->id AND x.`project_name` = w.`id`");        
          
                $rowbasvnd = mysqli_fetch_object($resultvnd);

                

                $sumvnd = $rowbasvnd->vendor_rate;
                
                $sumvndttl = $rowbasvnd->vendor_total * $vrty;
                 
                 
          echo "Rs. " . number_format($sumvnd,2); ?>
        </td>
        <td>&nbsp;</td>
        <td>
          <?php echo "Rs. " . number_format($sumvndttl,2); 
          $totalsumtotalm1 = $totalsumtotalm1 + $sumvndttl;?>
        </td> 
           <td colspan="6"></td>   

<?php
           
             $ttlJOQty = 0;
             $totlJOAmnt = 0;
             $tot_wc1 = 0;
             
                $qrt13 = mysqli_query($con,"SELECT SUM(CAST(x.`total_amnt` AS DECIMAL(10,2))) as JoAmnt FROM `prj_joborder_req_dtls` x, `prj_sub_bms` y, `prj_joborder_req` z WHERE x.`status`='1' AND x.`sub_proj_id` = '$subproid' AND x.`bm` = '$ftvw->id' AND x.`bm` = y.`id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve_by` ='1' AND z.`uniqval` = x.`uniqcode` AND z.`jo_status` = '0'") ;
                
           

           while($ftc13 = mysqli_fetch_object($qrt13)){
                $totlJOAmnt = $totlJOAmnt + $ftc13->JoAmnt;
                $totlBomJOAmnt = $totlBomJOAmnt + $totlJOAmnt;
           }
                 
              
                $qrt14 = mysqli_query($con,"SELECT SUM(CAST(x.`qty` AS DECIMAL(10,2))) as dsq from `prj_joborder_req_dtls` x, `prj_sub_bms` y, `prj_joborder_req` z WHERE x.`status`='1' AND x.`sub_proj_id` = '$subproid' AND x.`bm` = '$ftvw->id' AND x.`bm` = y.`id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve_by` ='1' AND z.`uniqval` = x.`uniqcode` AND z.`jo_status` = '0'") ;
   

            while($ftc14 = mysqli_fetch_object($qrt14)){
                $ttlJOQty = $ttlJOQty + $ftc14->dsq;
            }

?>
    <td style="background: #81c784;"><?php echo $ttlJOQty;?></td>
    <td style="background: #81c784;"><?php echo "Rs. " . number_format($totlJOAmnt,2);?></td>
    <td style="background: #81c784;">
<?php

     $amtJOBalnc = $sumvndttl - $totlJOAmnt; 
     $totlAmtJOBalnc =  $totlAmtJOBalnc +  $amtJOBalnc;                          
echo "Rs. " . number_format($amtJOBalnc,2);

                                ?>
</td>
<td style="background: #81c784;">
<?php echo number_format(($amtJOBalnc/$totlAmtJOBalnc)*100,2);?>
</td>
<td style="background: #81c784;">
<?php echo  $balncJOQty = $vrty - $ttlJOQty;?>
</td>
<td style="background: #81c784;">
<?php echo number_format(($balncJOQty/$vrty)*100,2);?>
</td>


    

                                       <td style="background:#ccff90;">
                                        <?php 
                                       $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE `project_name` = '$projid' AND sub_prj_id = '$subproid' AND sub_work = '$ftvw->id'");
                  
                  $workfth = mysqli_fetch_object($workqry);
                  if(isset($workfth->work)){
                  echo $value = $workfth->work;
                  }else{
                  echo $value = 0;
                  }
                                            
                                        

                                         
                                             ?>
                                                 
                                             </td>
                                       <td style="background:#ccff90;"><?php $tot_recvAmnt = $sumvnd * $value; echo "Rs. " . number_format($tot_recvAmnt,2);?></td>
                                     <td style="background: #ccff90;">
<?php

$totlBomWCAmnt = $totlBomWCAmnt + $tot_recvAmnt;

     $amtWCBalnc = $totlPOAmnt - $tot_recvAmnt;
     $totlAmtWCBalnc = $totlAmtWCBalnc + $amtWCBalnc;                              
echo "Rs. " . number_format($amtWCBalnc,2);

                                ?>
</td>
<td style="background:#ccff90;">
<?php echo number_format(($amtWCBalnc/$totlJOAmnt)*100,2);?>
</td>
<td style="background: #ccff90;">
<?php echo  $balncWCQty = $ttlJOQty - $value;?>
</td>
<td style="background: #ccff90;">
<?php echo number_format(($balncWCQty/$ttlJOQty)*100,2);?>
</td>
<td colspan="4"></td>
<td style="background-color: #cfd8dc;"><?php echo $ttlJOQty - $value;?></td>
<td style="background-color: #cfd8dc;"><?php echo number_format(($value/$ttlJOQty)*100,2);?></td>
<td style="background-color: #cfd8dc;"><?php echo "Rs. " . number_format($totlJOAmnt - $tot_recvAmnt,2);?></td>
<td style="background-color: #cfd8dc;"><?php echo number_format(($tot_recvAmnt/$totlJOAmnt)*100,2);?></td>

</tr><tr>

<?php }  

?>
</tr>
 <tr>
                                    <td colspan="9"></td>
                                    <td><?php echo "Rs. " . number_format($totalsumtotalm1,2);?></td>
                                    <td colspan="7"></td>
                                    <td><?php echo "Rs. " . number_format($totlBomJOAmnt,2);?></td>
                                    <td colspan="5"><?php echo "Rs. " . number_format($totlAmtJOBalnc,2);?></td>
                                    <td><?php echo "Rs. " . number_format($totlBomJOAmnt,2);?></td>
                                    <td><?php echo "Rs. " . number_format($totlAmtJOBalnc,2);?></td>
                                    <td colspan="11"></td>
                                    
                                    
                                </tr>
</tbody>          
           
    

                               
                            
       

                                    </table>

                                </div>
                                <!-- /.table-responsive -->
      </div>
   </div>
</div>            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
    </body>
</html>