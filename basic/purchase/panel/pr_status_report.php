<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php function amountCalcultion($con, $prNo, $poNo, $unique_id, $invNo){

    $total_amount = 0;

    $qrt12 = mysqli_query($con,"SELECT y.`dispatched_qty_pr` as dsq, y.`matrl_id_pr` as matId FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$prNo' AND  y.`ref_po_no` = '$poNo' AND a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo'");

    while($ftc12 = mysqli_fetch_object($qrt12)){

    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc12->matId' AND z.`po_no` = '$poNo' AND y.`status`='1'");
    $fetchmat = mysqli_fetch_object($ftch_mat);

     $amount = $ftc12->dsq*$fetchmat->rate;
     $gst_amount = ($ftc12->dsq*$fetchmat->rate*$fetchmat->gst_rate)/100;
     $total_amount = $total_amount + ($amount+$gst_amount);
 }
     echo $total_amount;

}

function amountCalcultion1($con, $prNo, $poNo, $unique_id, $invNo){


    $total_amount = 0;

    $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$prNo' AND  x.`po_no` = '$poNo' AND x.`mrn_id` = a.`id`  AND a.`inv_no` = '$invNo' AND a.`unique_id` = '$unique_id' AND a.mrn_status = '3'");
                                             
if (mysqli_num_rows($qry6) > 0)
{
   $qrt8 =  mysqli_query($con,"SELECT x.`mrn_qty_recv` as dsq, x.`mrn_mat_id` as matId FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$prNo' AND  x.`po_no` = '$poNo' AND x.`mrn_id` = a.`id`  AND a.`inv_no` = '$invNo' AND a.`unique_id` = '$unique_id' AND a.mrn_status = '3'");                                       
                                            
}
else{
                                                
$qrt8 = mysqli_query($con,"SELECT y.`dispatched_qty_pr` as dsq, y.`matrl_id_pr` as matId FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND  y.`pr_no` = '$prNo' AND y.`ref_po_no` = '$poNo' AND a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo' ");
          
                                                
}

  while($ftc8 = mysqli_fetch_object($qrt8)){

    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc8->matId' AND z.`po_no` = '$poNo' AND y.`status`='1'");
    $fetchmat = mysqli_fetch_object($ftch_mat);

     $amount = $ftc8->dsq*$fetchmat->rate;
     $gst_amount = ($ftc8->dsq*$fetchmat->rate*$fetchmat->gst_rate)/100;
     $total_amount = $total_amount + ($amount+$gst_amount);
 }
     echo $total_amount;

   

}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>PR Status Report : Suryam Group</title>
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
                    $("#req_no").html('<option value="">------- Select --------</option>');
                                              }
                          });
          });
  $("#p_name").change(function(){ 
         
                var prj = $("#p_name").val();



                var typ = $("#prj_type").val();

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

                var typ = $("#prj_type").val();

              
                  $.ajax({
                    url:"getnewpo1.php",
                    data:{p_id:prj,sp_id:sprj,ptm_typ:typ},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#req_no").html(resp);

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
                        <h4 class="page-header" style="color: brown;">PR Status Report</h4>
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
                     <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-2">
                        <label><b>PR Type</b></label>
                        <select name="prj_type" id="prj_type" class="form-control">
                            <option value="">--Select Project Type--</option>
                           <option value="EPC">EPC</option>
                           <option value="CMC">CMC</option>
                           <option value="RESCOCMC">RESCOCMC</option>
                           <option value="ASSETS">ASSETS</option>
                           <option value="CORPORATE">CORPORATE</option>                           
                        </select>                       
                     </div>                     
                     <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                        <label><b>Project</b></label>
                         <select name="p_name" id="p_name" class="form-control"></select>
                     </div>
                     <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                        <label><b>Sub Project</b></label>
                         <select name="sp_name" id="sp_name" class="form-control"></select>
                     </div>
                     <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-2">
                        <label><b>PR No.</b></label>
                         <select name="req_no" id="req_no" class="form-control"></select>
                     </div>
                     
                      <div class="form-group col-xs-12 col-sm-6 col-lg-2 text-right">
                        <div style="margin-top: 23px;">
                          <input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary btn-xs">
                           <a href="pr_status_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"></span></a>
                        </div>
                      </div>
                    </div>
                </form>
</div><div class="col-xs-12 col-sm-6 col-md-6 col-lg-1">
                <form method="get" action="prstatusdownld_reprt.php" style="margin-top: 23px;"> 
                    <input type="hidden" name="prj_type" value="<?php echo $_GET['prj_type'];?>" />
                    <input type="hidden" name="p_name" value="<?php echo $_GET['p_name'];?>" />
                    <input type="hidden" name="sp_name" value="<?php echo $_GET['sp_name'];?>" />
                    <input type="hidden" name="req_no" value="<?php echo $_GET['req_no'];?>" />
                                    
                                    <input type="submit" name="prdown_treport" value="Download Excel" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                        </div>
                             </div>
                            <!-- /.panel-heading -->                          
            
          <div class="panel-body table-responsive" style="padding: 5px;overflow:auto;">
                                    <table class="table table-striped" style="width:100%;" border='2'>
                                                                                <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                      
                                      <th>Project</th>
                                      <th>Sub Project</th>
                                       <th style="background: #fff9c4;">PR No</th>
                                       <th style="background: #fff9c4;">PR Type</th>                                       
                                       <th style="background: #fff9c4;">PR Date</th>
                                       <th style="background: #fff9c4;">PR Approve Date</th>
                                       <th style="background: #fff9c4;">PR Ageing</th>
                                       <th style="background: #fff9c4;">Quantity</th>
                                       <th style="background: #fff9c4;">Amount</th>
                                       <th style="background: #a7ffeb;">PO No</th>
                                       <th style="background: #a7ffeb;">PO Date</th>
                                       <th style="background: #a7ffeb;">PO Ageing</th>
                                       <th style="background: #a7ffeb;">Total Quantity</th>
                                       <th style="background: #a7ffeb;">PO Amount</th>
                                       <th style="background: #81c784;">Dispatch Date</th>
                                       <th style="background: #81c784;">Dispatch Ageing</th>
                                       <th style="background: #81c784;">Quantity</th>
                                       <th style="background: #81c784;">Amount</th>
                                       <th style="background:#ccff90;">MRN No</th>
                                       <th style="background:#ccff90;">MRN Date</th>                                       
                                       <th style="background:#ccff90;">MRN Ageing</th>
                                       <th style="background:#ccff90;">MRN Quantity</th>
                                       <th style="background:#ccff90;">Amount</th>
                                       <th style="background-color: #cfd8dc;">Total Ageing</th>                                       
                                                   
                                           </tr>
                                        </thead> 
<tbody>
    <?php
    

    // Pagination


    $getUrl = '';
    if(isset($_GET['search'])){
        $getUrl = '?prj_type='.$_GET['prj_type'].'&p_name='.$_GET['p_name'].'&sp_name='.$_GET['sp_name'].'&req_no='.$_GET['req_no'].'&search=SEARCH';
     $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    if(isset($_GET['prj_type']) && $_GET['prj_type']!=''){
                    $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    if($prj_type == "CORPORATE"){
                     $prj_type1='Office';   
                    } 
                    else{
                        $prj_type1=$prj_type;
                     }
                     
                    
                    }
                     
                    
                   

                    if(isset($_GET['p_name']) && $_GET['p_name']!=''){
                    $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    $p_name=$_GET['p_name'];
                   
                    if($prj_type == "EPC" || $prj_type == "CORPORATE"){
                     $srch_p_name1="AND e.`id` = '$p_name'";   
                    }
                     else if($prj_type == "ASSETS"){
                        $srch_p_name4="AND x.`project` = '$p_name'";
                     }
                     else {
                        $srch_p_name2="AND x.`project_id` = '$p_name'";
                     }
               
                }else{
                    
                     $srch_p_name1="";   
                    
                        $srch_p_name4="";
                    
                        $srch_p_name2="";
                      
                    }

                    if(isset($_GET['sp_name']) && $_GET['sp_name']!=''){
                        $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    $sp_name=$_GET['sp_name'];
                    if($prj_type == "EPC" || $prj_type == "CORPORATE"){
                    $srch_sp_name1="AND c.`id` = '$sp_name'";
                }else{$srch_sp_name3="AND y.`id` = '$sp_name'";}
                    }else{
                    $srch_sp_name1="";   
                    
                        $srch_sp_name3="";
                    
                       
                    }

                    if(isset($_GET['req_no']) && $_GET['req_no']!=''){
                        $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    $req_no = mysqli_real_escape_string($con,$_GET['req_no']);
                    if($prj_type == "EPC" || $prj_type == "CORPORATE"){
                     $srch_req_no1="AND x.`reqno` LIKE '%$req_no%'";   
                    }
                     else if($prj_type == "CMC"){
                        $srch_req_no2="AND x.`cmcpr_no` LIKE '%$req_no%'";
                     }else if($prj_type == "RESCOCMC"){
                        $srch_req_no3="AND x.`rescopr_no` LIKE '%$req_no%'";
                     }else if($prj_type == "ASSETS"){
                        $srch_req_no4="AND x.`aset_pr_no` LIKE '%$req_no%'";
                     }
                    
                    }else{
                    $srch_req_no1=""; 
                    $srch_req_no2="";
                    $srch_req_no3="";
                    $srch_req_no4="";  
                    }

    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM (SELECT x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_order` y,`prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE (x.`project_type` LIKE '$prj_type1' $srch_req_no1 $srch_p_name1  $srch_sp_name1 ) AND y.`id` = x.`project_name` AND y.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE ( x.`project_type` LIKE '$prj_type1' $srch_req_no1 $srch_p_name1 $srch_sp_name1) AND x.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z, `prj_project` e  WHERE ('CMC' LIKE '$prj_type1' $srch_req_no2  $srch_p_name2  $srch_sp_name3 ) AND x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z, `prj_project` e  WHERE ('RESCOCMC' LIKE '$prj_type1' $srch_req_no3  $srch_p_name2 $srch_sp_name3 ) AND x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`rescopr_no` UNION ALL SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, '' as spname, '' as alias_name, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y, `prj_project` e WHERE ('ASSETS' LIKE '$prj_type1' $srch_req_no4  $srch_p_name4) AND x.`project` = e.`id` AND x.id = y.asset_id AND x.`status`= '1'  GROUP BY x.`aset_pr_no`) AS t");
     $limit = 40;
 } else{
    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM (SELECT x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d WHERE x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d WHERE x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z  WHERE x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z  WHERE x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`rescopr_no` UNION ALL SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, '' as spname, '' as alias_name, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y WHERE x.id = y.asset_id AND x.`status`= '1'  GROUP BY x.`aset_pr_no`) AS t");
    $limit = 40;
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
                
                    $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    if(isset($_GET['prj_type']) && $_GET['prj_type']!=''){
                    $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    if($prj_type == "CORPORATE"){
                     $prj_type1='Office';   
                    } 
                    else{
                        $prj_type1=$prj_type;
                     }                     
                    
                    }

                    if(isset($_GET['p_name']) && $_GET['p_name']!=''){
                    $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    $p_name=$_GET['p_name'];
                   
                    if($prj_type == "EPC" || $prj_type == "CORPORATE"){
                     $srch_p_name1="AND e.`id` = '$p_name'";   
                    }
                     else if($prj_type == "ASSETS"){
                        $srch_p_name4="AND x.`project` = '$p_name'";
                     }
                     else {
                        $srch_p_name2="AND x.`project_id` = '$p_name'";
                     }
               
                }else{
                    
                     $srch_p_name1="";   
                    
                        $srch_p_name4="";
                    
                        $srch_p_name2="";
                      
                    }

                    if(isset($_GET['sp_name']) && $_GET['sp_name']!=''){
                        $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    $sp_name=$_GET['sp_name'];
                    if($prj_type == "EPC" || $prj_type == "CORPORATE"){
                    $srch_sp_name1="AND c.`id` = '$sp_name'";
                }else{$srch_sp_name3="AND y.`id` = '$sp_name'";}
                    }else{
                    $srch_sp_name1="";   
                    
                        $srch_sp_name3="";
                    
                       
                    }

                    if(isset($_GET['req_no']) && $_GET['req_no']!=''){
                        $prj_type = mysqli_real_escape_string($con,$_GET['prj_type']);
                    $req_no = mysqli_real_escape_string($con,$_GET['req_no']);
                    if($prj_type == "EPC" || $prj_type == "CORPORATE"){
                     $srch_req_no1="AND x.`reqno` LIKE '%$req_no%'";   
                    }
                     else if($prj_type == "CMC"){
                        $srch_req_no2="AND x.`cmcpr_no` LIKE '%$req_no%'";
                     }else if($prj_type == "RESCOCMC"){
                        $srch_req_no3="AND x.`rescopr_no` LIKE '%$req_no%'";
                     }else if($prj_type == "ASSETS"){
                        $srch_req_no4="AND x.`aset_pr_no` LIKE '%$req_no%'";
                     }
                    
                    }else{
                    $srch_req_no1=""; 
                    $srch_req_no2="";
                    $srch_req_no3="";
                    $srch_req_no4="";  
                    }
            

            $result = mysqli_query($con,"SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_order` y,`prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE (x.`project_type` LIKE '$prj_type1' $srch_req_no1 $srch_p_name1  $srch_sp_name1 ) AND y.`id` = x.`project_name` AND y.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE ( x.`project_type` LIKE '$prj_type1' $srch_req_no1 $srch_p_name1 $srch_sp_name1) AND x.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, e.`pname`, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z, `prj_project` e  WHERE ('CMC' LIKE '$prj_type1' $srch_req_no2  $srch_p_name2  $srch_sp_name3 ) AND x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, e.`pname`, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z, `prj_project` e  WHERE ('RESCOCMC' LIKE '$prj_type1' $srch_req_no3  $srch_p_name2 $srch_sp_name3 ) AND x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`rescopr_no` UNION ALL SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, e.`pname`, '' as spname, '' as alias_name, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y, `prj_project` e WHERE ('ASSETS' LIKE '$prj_type1' $srch_req_no4  $srch_p_name4) AND x.`project` = e.`id` AND x.id = y.asset_id AND x.`status`= '1'  GROUP BY x.`aset_pr_no`  ORDER BY `created_on` DESC LIMIT $start,$limit");
                

          }
        else // For Normal
          {

            $result = mysqli_query($con,"SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_order` y, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE y.`id` = x.`project_name` AND y.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE  x.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, e.`pname`, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z, `prj_project` e  WHERE x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' AND x.`project_id` = e.`id` GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, e.`pname`, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z, `prj_project` e  WHERE x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' AND x.`project_id` = e.`id` GROUP BY x.`rescopr_no` UNION ALL SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, e.`pname`, '' as spname, '' as alias_name, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y, `prj_project` e WHERE x.id = y.asset_id AND x.`status`= '1' AND x.`project` = e.`id`  GROUP BY x.`aset_pr_no`  ORDER BY `created_on` DESC LIMIT $start,$limit");
                        
          }        
        
          
    $total_results = mysqli_num_rows($result);
    if($total_results == 0) // Set For Record Not Found 
    {
      $Error_message="NO RECORDS FOUND.";
    }
   
$i=$start;       

                    while($fetch=mysqli_fetch_object($result))

                        {
                            if($fetch->project_type == 'EPC' || $fetch->project_type == 'Office'){
                            $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM `prj_requisition_bom` x, `prj_requisition` y WHERE x.`unique_id` = y.`unique_id`AND x.`reqno` = '".$fetch->reqno."' ");
                        }
                        else if($fetch->project_type =='CMC'){
                            $qrt1 = mysqli_query($con,"SELECT sum(y.`qty`) as `fnq` FROM `main_pr_req` x, `main_pr_req_detail` y WHERE  x.`cmcpr_no` = '".$fetch->reqno."' AND x.`unique_id` = y.`unique_id` GROUP BY x.`cmcpr_no`");
                        }
                        else if($fetch->project_type =='RESCOCMC'){
                            $qrt1 = mysqli_query($con,"SELECT sum(y.`qty`) as `fnq` FROM `resco_pr_req` x, `resco_pr_req_details` y WHERE  x.`rescopr_no` = '".$fetch->reqno."' AND x.`unique_id` = y.`unique_id` GROUP BY x.`rescopr_no`");
                        }
                        else if($fetch->project_type =='ASSETS'){
                            $qrt1 = mysqli_query($con,"SELECT sum(y.`qty`) as `fnq` FROM `aset_pr` x, `aset_pr_detail` y WHERE  x.`aset_pr_no` = '".$fetch->reqno."' AND x.`id` = y.`last_id` GROUP BY x.`aset_pr_no`");
                        }
            $ftc2 = mysqli_fetch_object($qrt1);

           
                                             $totlRow = 2;
                                             $qrt2 = mysqli_query($con,"SELECT COUNT(y.`unique_id`) AS totlPo, a.`po_no` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' GROUP BY y.`unique_id`") ;            
                                            while($ftc1 = mysqli_fetch_object($qrt2)){
                                             $qrt8 = mysqli_query($con,"SELECT COUNT(t.`id`) as totlInv FROM (SELECT y.`id` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'')  AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$fetch->reqno' AND  y.`ref_po_no` = '$ftc1->po_no' GROUP BY y.`unique_id`, IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')) AS t");
                                             $ftc8 = mysqli_fetch_object($qrt8);
                                              if($ftc8->totlInv>0){
                                             
                                                
                                             
                                                $totlRow = $totlRow + $ftc8->totlInv;
                                             }else{
                                                 $totlRow = $totlRow + 1;
                                             }

                                            
                                         }

                            
                ?>

        <?php 

        $qrt6 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as tolPoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' GROUP BY y.`pr_no`") ;
        $ftc6 = mysqli_fetch_object($qrt6);
        
        if(!isset($ftc6->tolPoAmnt)){ $totlRow = 1; }
       
?>
    <tr onClick="window.open('prstatusdetail.php?pr_no=<?php echo $fetch->reqno; ?>&pr_typ=<?php echo $fetch->project_type;?>', '_blank','width=1300,height=750')" style="cursor: pointer;">
    
    <td rowspan="<?php echo $totlRow;?>"><?php echo $fetch->pname; ?></td>
    <td rowspan="<?php echo $totlRow;?>"><?php echo $fetch->spname; ?></td>
    <td rowspan="<?php echo $totlRow;?>" style="background: #fff9c4;"><?php echo $fetch->reqno;?></td>
    <td rowspan="<?php echo $totlRow;?>" style="background: #fff9c4;"><?php echo $fetch->project_type;?></td>
    
    
    <td rowspan="<?php echo $totlRow;?>" style="background: #fff9c4;"><?php echo date('d-m-Y',strtotime($fetch->created_on));?></td>    
    <td rowspan="<?php echo $totlRow;?>" style="background: #fff9c4;"><?php echo date('d-m-Y',strtotime($fetch->approve_date));?></td>

    <td rowspan="<?php echo $totlRow;?>" style="background: #fff9c4;"><?php
    $start_dte = new DateTime($fetch->approve_date);
                $end_dte = new DateTime($fetch->created_on);
                $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days";
                ?>
                </td> 
                <td rowspan="<?php echo $totlRow;?>" style="background: #fff9c4;"><?php echo $ftc2->fnq; ?></td>
          <?php 

          $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_requisition` y  WHERE  x.`unique_id` = y.`unique_id` AND x.`status`='1'  AND y.`reqno` = '$fetch->reqno' GROUP BY y.`reqno`");

                                   $tftch = mysqli_fetch_object($sql_fetchs);

                                           ?>    
        
       <td rowspan="<?php echo $totlRow;?>" style="background: #fff9c4;"><?php echo $tftch->tlvlu;?></td>
        <?php
        if(isset($ftc6->tolPoAmnt)){ 
$ttlPOQty = 0;
$totlPOAmnt = 0;
        $qrt3 = mysqli_query($con,"SELECT  a.`po_no`, a.`created_on` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' GROUP BY y.`unique_id`") ;
            while($ftc5 = mysqli_fetch_object($qrt3)){ 
                
                $qrt13 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc5->po_no' GROUP BY y.`pr_no`") ;
           

           while($ftc13 = mysqli_fetch_object($qrt13)){
                $totlPOAmnt = $totlPOAmnt + $ftc13->PoAmnt;
           }
                 
                $qrt14 = mysqli_query($con,"SELECT SUM(CAST(y.`qty`AS DECIMAL(10,2)))as `dsq` FROM `prj_quote_material_vitual_table` y, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc5->po_no' GROUP BY y.`pr_no`") ;
   

            while($ftc14 = mysqli_fetch_object($qrt14)){
                $ttlPOQty = $ttlPOQty + $ftc14->dsq;
            }
            
              
                

        $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no`, a.`inv_no`, a.`created_on`, a.`unique_id` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$fetch->reqno' AND  y.`ref_po_no` = '$ftc5->po_no' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");
        
         if(mysqli_num_rows($qrt7)>0){ 

            while($ftc7 = mysqli_fetch_object($qrt7)){ 

                $qrt4 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc7->ref_po_no' GROUP BY y.`pr_no`") ;


            $ftc4 = mysqli_fetch_object($qrt4);
            
            

            $qrt12 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$fetch->reqno' AND  y.`ref_po_no` = '$ftc7->ref_po_no' AND a.`unique_id` = '$ftc7->unique_id' AND y.`ref_inv_no` = '$ftc7->inv_no' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");

             $ftc12 = mysqli_fetch_object($qrt12);

            $qrt9 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc7->ref_po_no' GROUP BY y.`pr_no`") ;


            $ftc9 = mysqli_fetch_object($qrt9);

            
            ?>
            <td style="background: #a7ffeb;"><?php echo $ftc7->ref_po_no;?></td>
            <td style="background: #a7ffeb;"><?php if(isset($ftc5->created_on)){echo date('d-m-Y',strtotime($ftc5->created_on));}?></td>
          <td style="background: #a7ffeb;">
              <?php
              if(isset($ftc5->created_on)){
                $start_dte = new DateTime($fetch->approve_date);
                $end_dte = new DateTime($ftc5->created_on);
                $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days"; 
                }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($fetch->approve_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days";
            }  
            
            
              
        ?>
    </td>
    <td style="background: #a7ffeb;"><?php echo $ftc4->dsq;?></td>
    <td style="background: #a7ffeb;"><?php echo $ftc9->PoAmnt;?></td>
    <td style="background: #81c784;"><?php if(isset($ftc7->created_on)){echo date('d-m-Y',strtotime($ftc7->created_on));}?></td>
    <td style="background: #81c784;">
              <?php
              if(isset($ftc7->created_on)){
                $start_dte = new DateTime($ftc5->created_on);
                $end_dte = new DateTime($ftc7->created_on);
                $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days"; 
                }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($ftc5->created_on);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days";
            }           
              
        ?>
    </td>
    <td style="background: #81c784;"><?php echo $ftc12->dsq;?></td>
    <td style="background: #81c784;"><?php echo amountCalcultion($con, $fetch->reqno, $ftc7->ref_po_no, $ftc7->unique_id, $ftc7->inv_no);?></td>
    <td style="background:#ccff90;"><?php echo $ftc7->inv_no;?></td>
    <td style="background:#ccff90;"><?php 

    $qry4 = mysqli_query($con,"SELECT c.`updt_dt` FROM `prj_dispatch` a, `prj_mrn` b, `prj_mrn_updates` c WHERE a.`status`='1' AND b.`status` = '1' AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` = b.`ordr_dt` AND c.`unique_id` = b.`id` AND a.`inv_no` = '$ftc7->inv_no' AND a.`unique_id` = '$ftc7->unique_id'  ORDER BY c.`id` DESC LIMIT 0, 1");
                                           
                                             //$qry4 = mysqli_query($con,"SELECT b.`mrn_dte` FROM `prj_dispatch` a, `prj_mrn` b WHERE a.`status`='1' AND b.`status` = '1' AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` = b.`ordr_dt` AND a.`inv_no` = '$ftc7->inv_no' AND a.`unique_id` = '$ftc7->unique_id' ");
                                             
                                             $ftc11 = mysqli_fetch_object($qry4);
                                            if(isset($ftc11->updt_dt)){
                                              echo date('d-m-Y',strtotime($ftc11->updt_dt));
                                          } 
                                             ?></td><td style="background:#ccff90;">
                                             <?php
                                             
                                             if(isset($ftc11->updt_dt)){
                                                $start_dte = new DateTime($ftc7->created_on);
                                                $end_dte = new DateTime($ftc11->updt_dt);
                                                $interval = $start_dte->diff($end_dte);
                                                echo $interval->days + 1 ." days"; 
                                               
                                                     }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($ftc7->created_on);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days";
            }    
                                                
                                             ?>
                                       </td>

                                       <td style="background:#ccff90;"><?php 
                                       $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$fetch->reqno' AND  x.`po_no` = '$ftc7->ref_po_no' AND x.`mrn_id` = a.`id`  AND a.`inv_no` = '$ftc7->inv_no' AND a.`unique_id` = '$ftc7->unique_id'  AND a.mrn_status = '3'");
                                             if (mysqli_num_rows($qry6) > 0)
                                             {
                                             /*while($fetchs = mysqli_fetch_object($qry6)){
                                                $invs = implode(",", $fetchs->mrn_id);
                                             } 

                                             $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';*/

                                            $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$fetch->reqno' AND  x.`po_no` = '$ftc7->ref_po_no' AND x.`mrn_id` = a.`id` AND a.`inv_no` = '$ftc7->inv_no' AND a.`unique_id` = '$ftc7->unique_id'");
                                            $row2 = mysqli_fetch_object($qry7);
                                            //$tot_shrt1 = $row2->all_shrt; 
                                            echo $tot_recv1 = $row2->all_shrt;
                                             }
                                             else{
                                                $tot_shrt1 = 0;
                                                 $qryinvs = '';
                                                
                                             //}  
                                             $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND  y.`pr_no` = '$fetch->reqno' AND y.`ref_po_no` = '$ftc7->ref_po_no' AND a.`unique_id` = '$ftc7->unique_id' AND y.`ref_inv_no` = '$ftc7->inv_no' ");
                                             $ftc8 = mysqli_fetch_object($qrt8);
                                             echo $tot_recv1 = $ftc8->dsq;
                                         }

                                             //echo $tot_recv1 = $ftc8->dsq + $tot_shrt1; ?>
                                                 
                                             </td>
                                       <td style="background:#ccff90;"><?php echo amountCalcultion1($con, $fetch->reqno, $ftc7->ref_po_no, $ftc7->unique_id, $ftc7->inv_no);?></td>
                                     <td style="background-color: #cfd8dc;">
                                            <?php
                                             
                                             if(isset($ftc11->updt_dt)){
                                                $start_dte = new DateTime($fetch->created_on);
                                                $end_dte = new DateTime($ftc11->updt_dt);
                                                 $interval = $start_dte->diff($end_dte);
                                                echo $interval->days + 1 ." days";
                                                      }else{

           $to_dte = date('Y-m-d h:i:s');
           $start_dte = new DateTime($fetch->created_on);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days";
            }    
                                                
                                             ?>
                                       </td>  
                </tr>                       


    <?php   } }else{
        $qrt4 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc5->po_no' GROUP BY y.`pr_no`") ;


            $ftc4 = mysqli_fetch_object($qrt4);

            

            $qrt9 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as PoAmnt FROM `prj_quote_material_vitual_table` y,`prj_quotation_material` z, `prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno' AND a.`po_no` = '$ftc5->po_no' GROUP BY y.`pr_no`") ;


            $ftc9 = mysqli_fetch_object($qrt9);
            
            ?>
            <td style="background: #a7ffeb;"><?php echo $ftc5->po_no;?></td>
            <td style="background: #a7ffeb;"><?php if(isset($ftc5->created_on)){echo date('d-m-Y',strtotime($ftc5->created_on));}?></td>
          <td style="background: #a7ffeb;">
              <?php
              if(isset($ftc5->created_on)){
                $start_dte = new DateTime($fetch->approve_date);
                $end_dte = new DateTime($ftc5->created_on);
                $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days"; 
                }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($fetch->approve_date);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days";
            }           
              
        ?>
    </td>
    <td style="background: #a7ffeb;"><?php echo $ftc4->dsq;?></td>
    <td style="background: #a7ffeb;"><?php echo $ftc9->PoAmnt;?></td>
    <td style="background: #81c784;">&nbsp;</td>
    <td style="background: #81c784;">
              <?php
              
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($ftc5->created_on);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days";
                     
              
        ?>
    </td>
    <td style="background: #81c784;">&nbsp;</td>
    <td style="background: #81c784;">&nbsp;</td>
    <td style="background:#ccff90;">&nbsp;</td>
    <td style="background:#ccff90;">&nbsp;</td>
    <td style="background:#ccff90;"><?php
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($ftc5->created_on);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days";
              
                                                
                                             ?>
                                       </td>
                                       <td style="background:#ccff90;">&nbsp;</td>
                                       <td style="background:#ccff90;">&nbsp;</td>
                                    <td style="background-color: #cfd8dc;">
                                            <?php
                                             

           $to_dte = date('Y-m-d h:i:s');
           $start_dte = new DateTime($fetch->created_on);
            $end_dte = new DateTime($to_dte);            
            $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days";
              
                                                
                                             ?>
                                       </td>   
                                       
</tr>
<?php }?>

<?php }?>

</tr>
<tr>
    <td style="background: #ffccbc;"><strong>Total</strong></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"><strong><?php echo $ttlPOQty;?></strong></td>
<td style="background: #ffccbc;"><strong><?php echo $totlPOAmnt;?></strong></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
</tr>
<tr>
    <td style="background: #ffccbc;"><strong>Pending</strong></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"><strong><?php echo $ftc2->fnq - $ttlPOQty;?></strong></td>
<td style="background: #ffccbc;"><strong><?php echo $tftch->tlvlu - $totlPOAmnt;?></strong></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
<td style="background: #ffccbc;"></td>
</tr>
<?php //$i++;
 } else{
     echo '<td colspan="16">&nbsp;</td>';
 } }
?>
</tbody>
                                    </table>
                                    <?php 
//Displaying Pagination. 
 
   echo $pagination;
  
?>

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