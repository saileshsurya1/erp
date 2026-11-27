<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>PR Tracker : Suryam Group</title>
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

  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      


<script>
$(document).ready(function() { 
  startclock ();
$('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});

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
                        <h4 class="page-header" style="color: brown;">PR Tracker</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
<div class="row">
   <div class="col-lg-12">
      <div class="panel panel-default">  
      <div class="panel-heading" >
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
                     <!--<div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-2">
                        <label><b>Date By</b></label>
                        <select name="dt_type" id="dt_type" class="form-control">
                            
                           <option value="pr_dt">PR Date</option>
                           <option value="pr_apprv_dt">PR Approve Date</option>
                           <option value="po_dt">PO Date</option>
                           <option value="disp_dt">Dispatch date</option>
                           <option value="recv_dt">Receive Date</option>                           
                        </select>                       
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label>From Date</label>
                        <div class='input-group date' id='datetimepicker1'>
                           <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php //echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                     </div>

                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label>To Date</label>
                        <div class='input-group date' id='datetimepicker2'>
                           <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php //echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                      </div>-->
                      <div class="form-group col-xs-12 col-sm-6 col-lg-2 text-right">
                        <div style="margin-top: 23px;">
                          <input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary btn-xs">
                           <a href="pr_tracker.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                        </div>
                      </div>
                    </div>
                </form>
                 <a href="pr_tracker.php" class="btn btn-info btn-xs">Completed PR</a>  
                 <a href="pndng_pr_tracker.php" class="btn btn-default btn-md active">Pending PR</a>
                           
                        
               <!-- <form name='search' method='get'>
                  <input type='text' name='search_by' placeholder='Search PR No./Sub Project/Project Type' autocomplete='off' style="width:400px;" required>
                  <input type='submit' value='Search' class="btn btn-success btn-xs">
                </form>-->
                
              <?php if(isset($_GET['search_by'])) { // Show Only if Search Action Performed ?>
                <span style="float:right; padding-right:10px;">
                <button onClick='javascript:location.href="pndng_pr_tracker.php"' class="btn btn-primary btn-xs">Refresh</button>
                </span> 
              <?php } ?>

          
                             </div>
                            <!-- /.panel-heading -->                          
            
          <div class="panel-body" style="padding: 5px;overflow:auto;">
                                    <table class="table table-striped" style="width:100%;" border='2'>
                                                                                <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                      <th>Sl. No</th>
                                       <th>PR No</th>
                                       <th>PR Type</th>
                                       <th>BMS</th>
                                       <th>Sub Project</th>
                                       <th>PR Date</th>
                                       <th>Approve Date</th>
                                       <th>Ageing</th>
                                       <th>PO Date</th>
                                       <th>Ageing</th>
                                       <th>Dispatch Date</th>
                                       <th>Ageing</th>
                                       <th>Receive Date</th>
                                       <th>Ageing</th>
                                       <th>Total Ageing</th>                                       
                                       <th>View</th>             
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

    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM (SELECT x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_order` y,`prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE (x.`project_type` LIKE '$prj_type1' $srch_req_no1 $srch_p_name1  $srch_sp_name1 ) AND y.`id` = x.`project_name` AND y.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` UNION ALL SELECT x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE ( x.`project_type` LIKE '$prj_type1' $srch_req_no1 $srch_p_name1 $srch_sp_name1) AND x.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` UNION ALL SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z, `prj_project` e  WHERE ('CMC' LIKE '$prj_type1' $srch_req_no2  $srch_p_name2  $srch_sp_name3 ) AND x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z, `prj_project` e  WHERE ('RESCOCMC' LIKE '$prj_type1' $srch_req_no3  $srch_p_name2 $srch_sp_name3 ) AND x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`rescopr_no` UNION ALL SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, '' as spname, '' as alias_name, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y, `prj_project` e WHERE ('ASSETS' LIKE '$prj_type1' $srch_req_no4  $srch_p_name4) AND x.`project` = e.`id` AND x.id = y.asset_id AND x.`status`= '1'  GROUP BY x.`aset_pr_no`) AS t");
     $limit = 50;
 } else{
    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM (SELECT x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d WHERE x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` UNION ALL SELECT x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d WHERE x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` UNION ALL SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z  WHERE x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z  WHERE x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`rescopr_no` UNION ALL SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, '' as spname, '' as alias_name, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y WHERE x.id = y.asset_id AND x.`status`= '1'  GROUP BY x.`aset_pr_no`) AS t");
    $limit = 30;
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
                //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection

            //$result = mysqli_query($con,"SELECT SELECT x.*, c.`spname`, d.`alias_name`, a.`approval_date`, b.`fullname` FROM `prj_requisition` x, `prj_order` z, `prj_req_approval` a, `mstr_emp` b, `prj_subproject` c, `prj_sub_bms` d WHERE x.`reqno` LIKE '%$search_by%' AND x.`unique_id` = a.`unique_id` AND x.`req_person` = b.`id` AND x.`project_name` =z.`id` AND x.`sp_id` = c.`id` AND x.`sub_work_new` = d.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` ORDER BY x.`id` DESC LIMIT $start,$limit");

                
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
            

            $result = mysqli_query($con,"SELECT x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_order` y,`prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE (x.`project_type` LIKE '$prj_type1' $srch_req_no1 $srch_p_name1  $srch_sp_name1 ) AND y.`id` = x.`project_name` AND y.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` UNION ALL SELECT x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE ( x.`project_type` LIKE '$prj_type1' $srch_req_no1 $srch_p_name1 $srch_sp_name1) AND x.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` UNION ALL SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z, `prj_project` e  WHERE ('CMC' LIKE '$prj_type1' $srch_req_no2  $srch_p_name2  $srch_sp_name3 ) AND x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z, `prj_project` e  WHERE ('RESCOCMC' LIKE '$prj_type1' $srch_req_no3  $srch_p_name2 $srch_sp_name3 ) AND x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`rescopr_no` UNION ALL SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, '' as spname, '' as alias_name, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y, `prj_project` e WHERE ('ASSETS' LIKE '$prj_type1' $srch_req_no4  $srch_p_name4) AND x.`project` = e.`id` AND x.id = y.asset_id AND x.`status`= '1'  GROUP BY x.`aset_pr_no`  ORDER BY `created_on` DESC LIMIT $start,$limit");
                

          }
        else // For Normal
          {

            $result = mysqli_query($con,"SELECT x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d WHERE x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` UNION ALL SELECT x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d WHERE  x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` UNION ALL SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z  WHERE x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z  WHERE x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`rescopr_no` UNION ALL SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, '' as spname, '' as alias_name, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y WHERE x.id = y.asset_id AND x.`status`= '1'  GROUP BY x.`aset_pr_no` ORDER BY `created_on` DESC LIMIT $start,$limit");
                        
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

            $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$fetch->reqno' AND x.`mrn_id` = a.`id` AND a.mrn_status = '3'");
                                             if (mysqli_num_rows($qry6) > 0)
                                             {
                                             while($fetchs = mysqli_fetch_object($qry6)){
                                                $invs = implode(",", $fetchs->mrn_id);
                                             } 

                                             $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';

                                            $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$fetch->reqno' AND x.`mrn_id` = a.`id`");
                                            $row2 = mysqli_fetch_object($qry7);
                                            $tot_shrt1 = $row2->all_shrt; 
                                             }
                                             else{
                                                $tot_shrt1 = 0;
                                                 $qryinvs = '';
                                                
                                             }  
                                             $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'a.`unique_id` = y.`unique_id`')  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` $qryinvs AND  y.`pr_no` = '$fetch->reqno'");
                                             $ftc8 = mysqli_fetch_object($qrt8);

                                             $tot_recv1 = $ftc8->dsq + $tot_shrt1;


            

                            if($ftc2->fnq > 0 && ($tot_recv1<$ftc2->fnq)){

                                


                            
                ?>
    <tr>
    <td><?php echo $i+1; ?></td>
    <td><?php echo $fetch->reqno;?></td>
    <td><?php echo $fetch->project_type;?></td>
    <td><?php if(isset($fetch->alias_name)){ echo $fetch->alias_name; } else { echo 'No BMS available'; } ?></td>
    <td><?php echo $fetch->spname; ?></td>
    <td><?php echo date('d-m-Y',strtotime($fetch->created_on));?></td>    
    <td><?php echo date('d-m-Y',strtotime($fetch->approve_date));?></td>
    <td><?php
    $start_dte = new DateTime($fetch->created_on);
                $end_dte = new DateTime($fetch->approve_date);
                $interval = $start_dte->diff($end_dte);
                echo $interval->days + 1 ." days"; 
                ?>
                </td>  
    <td>        
        <?php       

            $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$fetch->reqno'") ;            
            $ftc1 = mysqli_fetch_object($qrt2);

            $qrt3 = mysqli_query($con,"SELECT x.`created_on` FROM `prj_po_order` x, `prj_quote_material_vitual_table` y  WHERE x.`status`='1' AND x.`unique_id` = y.`unique_id` AND y.`pr_no` = '$fetch->reqno'");
              $ftc3 = mysqli_fetch_object($qrt3);
              if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){
              echo date('d-m-Y',strtotime($ftc3->created_on));
              }
              ?>
          </td>
          <td>
              <?php
              if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){
                $start_dte = new DateTime($fetch->approve_date);
                $end_dte = new DateTime($ftc3->created_on);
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
    <td>
                                          <?php
                                           $qrt7 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'a.`unique_id` = y.`unique_id`')  AND  y.`pr_no` = '$fetch->reqno'");
                                             $ftc7 = mysqli_fetch_object($qrt7);  
                                             
                                            
                                           
                                             
                                             $qry5 = mysqli_query($con,"SELECT x.`created_on` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`status`='1' AND y.`pr_no` = '$fetch->reqno' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = x.`inv_no`,'x.`unique_id` = y.`unique_id`')  ORDER BY x.`created_on` DESC LIMIT 1 ");
                                             $ftc5 = mysqli_fetch_object($qry5);

                                             if(($ftc7->dsq>=$ftc2->fnq) && isset($ftc5->created_on)){ 

                                              echo date('d-m-Y',strtotime($ftc5->created_on));
                                          }
                                             ?>
                                         </td>
                                         <td>
                                            <?php
                                              if(($ftc7->dsq>=$ftc2->fnq) && isset($ftc5->created_on)){ 
                                             
                                                 $start_dte = strtotime($ftc3->created_on);
                                                 $end_dte = strtotime($ftc5->created_on);
                                                 $interval = $start_dte->diff($end_dte);
                echo $interval->days + 1 ." days";
                                                      }else{
            $to_dte = date('Y-m-d h:i:s');
            $start_dte = new DateTime($ftc3->created_on);
            $end_dte = new DateTime($to_dte);            
           $interval = $start_dte->diff($end_dte);
            echo $interval->days + 1 ." days"; 
            }    
                                                
                                             ?>
                                       </td>

                                       <td>
                                          <?php
                                             
                                             $qry4 = mysqli_query($con,"SELECT c.`updt_dt` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_mrn_updates` c WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'a.`unique_id` = y.`unique_id`')  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND c.`unique_id` = b.`id` AND y.`pr_no` = '$fetch->reqno'  ORDER BY c.`id` DESC LIMIT 1");
                                             
                                             $ftc4 = mysqli_fetch_object($qry4);
                                            if(($tot_recv1>=$ftc2->fnq) && isset($ftc4->updt_dt)){
                                              echo date('d-m-Y',strtotime($ftc4->updt_dt));
                                          } 
                                             ?>
                                         
                                         </td>
                                         <td>
                                            <?php
                                             
                                             if(($tot_recv1>=$ftc2->fnq) && isset($ftc4->updt_dt)){
                                                 $start_dte = strtotime($ftc5->created_on);
                                                 $end_dte = strtotime($ftc4->updt_dt);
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
                                       <td>
                                            <?php
                                             
                                             if(($tot_recv1>=$ftc2->fnq) && isset($ftc4->updt_dt)){
                                                 $start_dte = strtotime($fetch->created_on);
                                                 $end_dte = strtotime($ftc4->updt_dt);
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
                                       <td></td>


    
</tr>
<?php $i++; } }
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