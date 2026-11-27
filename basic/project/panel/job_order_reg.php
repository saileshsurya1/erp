<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php 
require_once('../../config.php'); 
require_once('function.php');
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Procurement Request Status: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <link href="../../css/responsive.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>

        <![endif]-->
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

        

        <link rel="shortcut icon" href="../../images/favicon.png" />
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
<!--Data Table-->  
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!--End Data Table-->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
    $(document).ready(function () {
      //Pagination numbers
      $('#dlrtbl').DataTable({
                dom: 'lBfrtip',
                scrollY: 300,
                scrollX: true,
                buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'A2'},
              {extend: 'print',
                  customize: function(win) {
                      $(win.document.body).addClass('white-bg');
                      $(win.document.body).css('font-size', '16px');
                      $(win.document.body).find('table')
                              .addClass('compact')
                              .css('font-size', 'inherit');
          }
            }
        ]
      });
    });
</script>
<!--
        <script>
          $(document).ready(function() {
            startclock ();
            $('#proid').DataTable();
          })
        </script>
-->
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
                <h4 class="page-header">Job Order Register</h4>
            </div>
                    <!-- /.col-lg-12 -->
            <div class="col-lg-12 col-md-12 col-sm-12">
                <form name="form" method="get" onsubmit="return valid_form();">
                  <div class="form-row">
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-3">
                        <label for="orgntn">Organisation</label>
                        <div class="input-group date">
                          <select name="orgntn" id="orgntn" class="form-control">
                            <option value="">Select Organisation</option>
                            <?php
                              $qryorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' ");
                            
                              while ($rorg = mysqli_fetch_object($qryorg)) { 
                                $selected = ( $rorg->id==$_GET['orgntn'] ? ' selected' : '' );
                               echo '<option value="'.$rorg->id.'"'.$selected.'>'.$rorg->organisation.'</option>';
                              }
                            ?>
                          </select>
                        </div>
                     </div>

                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-3">
                        <label for="pid">Project Name</label>
                        <div class="input-group">
                        <select name="project_id" id="project_id"  class="form-control">
                           <option value="">--Select Project--</option>
                           <?php
                            $prj = "SELECT id,pname FROM prj_project"; 
                              $prj_r=mysqli_query($con,$prj); 
                              
                              while ($prj_row = mysqli_fetch_object($prj_r))
                                   { 
                               $selected = ( $prj_row->id==$_GET['project_id'] ? ' selected' : '' );
                               echo '<option value="'.$prj_row->id.'"'.$selected.'>'.$prj_row->pname.'</option>';
                                   }
                              ?>
                        </select>
                        </div>
                     </div>

                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-3">
                        <label for="vendor">Vendor</label>
                        <div class="input-group">
                        <select name="vendor" id="vendor"  class="form-control">
                           <option value="">--Select Vendor--</option>
                           <?php
                            $v_sql = "SELECT id,vendor_name FROM prj_vendor"; 
                              $v_r=mysqli_query($con,$v_sql); 
                              
                              while ($v_row = mysqli_fetch_object($v_r))
                                   { 
                               $selected = ( $v_row->id==$_GET['vendor'] ? ' selected' : '' );
                               echo '<option value="'.$v_row->id.'"'.$selected.'>'.$v_row->vendor_name.'</option>';
                                   }
                              ?>
                        </select>
                        </div>
                     </div>

                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-3">
                        <label for="state">State</label>
                        <div class="input-group">
                        <select name="state" id="state"  class="form-control">
                           <option value="">--Select State--</option>
                           <?php
                            $s_sql = "SELECT id,sname FROM main_state"; 
                              $s_r=mysqli_query($con,$s_sql); 
                              
                              while ($s_row = mysqli_fetch_object($s_r))
                                   { 
                               $selected = ( $s_row->id==$_GET['state'] ? ' selected' : '' );
                               echo '<option value="'.$s_row->id.'"'.$selected.'>'.$s_row->sname.'</option>';
                                   }
                              ?>
                        </select>
                        </div>
                     </div>

                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="frm_dt">From Date</label>
                        <div class='input-group date' id='datetimepicker1'>
                           <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="to_dt">To Date</label>
                        <div class='input-group date' id='datetimepicker2'>
                           <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                      </div>


                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="mast_emp">Job Request By</label>
                        <div class="input-group">
                        <input type="text" class="form-control" autocomplete="off" value="<?php echo isset($_GET['mast_emp']) ? $_GET['mast_emp'] : '' ?>" name="mast_emp" id="mast_emp">
                        </div>
                     </div>

                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="frm_dt">Status</label>
                        <select name="status" id="status"  class="form-control">
                           <option value="">--Select Status--</option>
                           <option value="0" <?php if(isset($_GET['status'])&& $_GET['status']!="" && $_GET['status']==0){echo "selected";}?>>Active</option>
                           <option value="1" <?php if(isset($_GET['status'])&& $_GET['status']!="" && $_GET['status']==1){echo "selected";}?>>Cancelled</option>
                           <option value="2" <?php if(isset($_GET['status'])&& $_GET['status']!="" && $_GET['status']==2){echo "selected";}?>>Closed</option>
                        </select>
                     </div>

                      <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2 text-right">
                        <div style="margin-top: 23px;">
                          <input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary btn-xs">
                           <a href="job_order_reg.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                        </div>
                      </div>
                 </div>
                </form>
            </div>
        </div>
         
                <!-- /.row -->
        <div class="row">
                <!-- Body Starts Here -->    
        <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 40px;">
                  <div class="row">
                    <div class="col-lg-12">
                    <?php 
                    if(isset($_GET['search'])){
                        if(isset($_GET['project_id'])){
                        $project_id = $_GET['project_id'];
                        }else{
                        $project_id ="";  
                        }
                        if(isset($_GET['orgntn'])){
                        $orgntn = $_GET['orgntn'];
                        }else{
                        $orgntn ="";  
                        }

                        if(isset($_GET['vendor'])){
                        $vendor = $_GET['vendor'];
                        }else{
                        $vendor ="";  
                        }

                        if(isset($_GET['mast_emp'])){
                        $mast_emp = $_GET['mast_emp'];
                        }else{
                        $mast_emp ="";  
                        }

                        if(isset($_GET['status'])){
                        $status = $_GET['status'];
                        }else{
                        $status ="";  
                        }

                        if(isset($_GET['date1'])){
                        $date1 = $_GET['date1'];
                        }else{
                        $date1 ="";  
                        }
                        if(isset($_GET['date2'])){
                        $date2 = $_GET['date2'];
                        }else{
                        $date2 ="";  
                        }

                        if(isset($_GET['state'])){
                        $state = $_GET['state'];
                        }else{
                        $state ="";  
                        }
                    ?>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_joreg_reprt.php?project_id=<?php echo $project_id;?>&orgntn=<?php echo $orgntn;?>&state=<?php echo $state;?>&vendor=<?php echo $vendor;?>&mast_emp=<?php echo $mast_emp;?>&date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&status=<?php echo $status;?>"> 
                        <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    </span>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_joreg_reprt_xlxs.php?project_id=<?php echo $project_id;?>&orgntn=<?php echo $orgntn;?>&state=<?php echo $state;?>&vendor=<?php echo $vendor;?>&mast_emp=<?php echo $mast_emp;?>&date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&status=<?php echo $status;?>">
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    
                    </span> 
                    <?php }else{ ?>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_joreg_reprt.php?project_id=&orgntn=&state=&vendor=&mast_emp=&date1=&date2=&status="> 
                        <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    </span>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_joreg_reprt_xlxs.php?project_id=&orgntn=&state=&vendor=&mast_emp=&date1=&date2=&status=">
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    
                    </span>
                    <?php $search="";}?>
                    </div>
                  
                </div>
              </div>
          <!-- /.panel-heading -->
          <div class="panel-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                        <tr>
                            <th>Sl. No</th>
                            <th>PROJECT NAME</th>
                            <th>SUB Project</th>
                            <th>STATE</th>
                            <th>VENDOR NAME</th>
                            <th>JO NO.</th>
                            <th>JO DATE</th>
                            <th>VENDOR ADDRESS</th>
                            <th>CONTACT NO.</th>
                            <th>VENDOR GST NO.</th>
                            <th>VENDOR PAN</th>
                            <th>VENDOR ACC NO</th>
                            <th>BILLING TO</th>
                            <th>GST NO</th>
                            <th>PAN</th>
                            <th>WORK DETAIL</th>
                            <th>UOM</th>
                            <th>QTY</th>
                            <th>RATE</th>
                            <th>AMT</th>
                            <th>GST %</th>
                            <th>GST AMT</th>
                            <th>TTL AMOUNT</th>
                            <th>OTHER AMOUNT</th>
                            <th>GROSS AMOUNT</th>
                            <th>ADVANCED PAYMENT</th>
                            <th>DEDUCTION TERM</th>
                            <th>PAYMENT TERM</th>
                            <th>TAXES & DUTIES</th>
                            <th>SPECIAL CLAUSE</th>
                            <th>JO REQUEST BY</th>
                            <th>STG-1 APV BY</th>
                            <th>DATE</th>
                            <th>TAT</th>
                            <th>AGE</th>
                            <th>STG-2 APV BY</th>
                            <th>DATE</th>
                            <th>TAT</th>
                            <th>AGE</th>
                            <th>Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php

                    if(isset($_GET['search'])){
                    $search = $_GET['search'];
                    $orgntn = $_GET['orgntn'];
                    $state = $_GET['state'];
                    $project_id = $_GET['project_id'];
                    $status = $_GET['status'];
                    $mast_emp = $_GET['mast_emp'];
                    $vendor = $_GET['vendor'];
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                    $date_1 = date("Y-m-d", strtotime($_GET['date1']));
                    $date_2 = date("Y-m-d", strtotime($_GET['date2']));

                    $search='&orgntn='.$orgntn.'&state='.$state.'&project_id='.$project_id.'&status='.$status.'&mast_emp='.$mast_emp.'&vendor='.$vendor.'&date1='.$date1.'&date2='.$date2.'&search='.$search;

                    if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                    //echo "hii";exit;
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                    $dtstmt="AND DATE(A.jondt) BETWEEN '$date1' AND '$date2'";
                    }else{
                    $dtstmt="AND 1=1";
                    }

                    if(isset($_GET['orgntn']) && $_GET['orgntn']!=''){
                    $srch_org_id=$_GET['orgntn'];
                    $orgstmt=" E.id=".$srch_org_id."";
                    }else{
                    $orgstmt="1=1";   
                    }
                    
                    if(isset($_GET['vendor']) && $_GET['vendor']!=''){
                    $srch_vendor_id=$_GET['vendor'];
                    $vendstmt="AND D.id=".$srch_vendor_id."";
                    }else{
                    $vendstmt="AND 1=1";   
                    }

                    if(isset($_GET['mast_emp']) && $_GET['mast_emp']!=''){
                    $srch_emp=$_GET['mast_emp'];
                    $empstmt="AND A.req_by LIKE '%".$srch_emp."%'";
                    }else{
                    $empstmt="AND 1=1";   
                    }

                    if(isset($_GET['state']) && $_GET['state']!=''){
                    $state_id=$_GET['state'];
                    $statehead="AND C.id=".$state_id."";
                    }else{
                    $statehead="AND 1=1"; 
                    }

                    if(isset($_GET['project_id']) && $_GET['project_id']!=''){
                    $prj_id=$_GET['project_id'];
                    $projectsearch="AND B.id=".$prj_id."";
                    }else {
                    $projectsearch="AND 1=1";
                    }

                    if(isset($_GET['status']) && $_GET['status']!=''){
                    $status=$_GET['status'];
                    $statussearch="AND A.jo_status=".$status."";
                    }else {
                    $statussearch="AND 1=1";
                    }

                    $ord_sql="SELECT A.*,B.pname as proj_name,C.sname as state_name,D.vendor_name as vendor_name,E.organisation as orgn_name,F.fullname as emp_name1, G.fullname as emp_name2 FROM prj_joborder_req A 
                      LEFT JOIN prj_project B ON A.proj_id = B.id
                      LEFT JOIN main_state C ON A.state = C.id
                      LEFT JOIN prj_vendor D ON A.vendor = D.id
                      LEFT JOIN prj_organisation E ON A.orgn = E.id
                      LEFT JOIN mstr_emp F ON A.first_stage_approve_by = F.id
                      LEFT JOIN mstr_emp G ON A.second_stage_approve_by = G.id
                      WHERE $orgstmt $statehead $empstmt $projectsearch $vendstmt $statussearch $dtstmt ORDER BY A.id ASC";
                    $result = mysqli_query($con,$ord_sql);

                    }
                    else // For Normal
                    {
                    $ord_sql="SELECT A.*,B.pname as proj_name,C.sname as state_name,D.vendor_name as vendor_name,E.organisation as orgn_name,F.fullname as emp_name1, G.fullname as emp_name2 FROM prj_joborder_req A 
                      LEFT JOIN prj_project B ON A.proj_id = B.id
                      LEFT JOIN main_state C ON A.state = C.id
                      LEFT JOIN prj_vendor D ON A.vendor = D.id
                      LEFT JOIN prj_organisation E ON A.orgn = E.id
                      LEFT JOIN mstr_emp F ON A.first_stage_approve_by = F.id
                      LEFT JOIN mstr_emp G ON A.second_stage_approve_by = G.id
                      WHERE A.status='1' ORDER BY A.id ASC";
                    $result = mysqli_query($con,$ord_sql);

                    
                    
                    }
                    $data_num=mysqli_num_rows($result);

                    $pages = $data_num;

                    $limit = 5;

                    if (isset($_GET['page']))

                    {

                    $page = $_GET['page'];

                    } else {

                    $page = 0;

                    }

                    if($page) 

                    $start = ($page - 1) * $limit;

                    else

                    $start = 0;

                    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.

                    $prev = $page - 1;                          // Previous page is page - 1


                    $first_number = $prev+1;                    // Mid Portion 

                    $showing_limit = $first_number+2;           // Pagination


                    $next = $showing_limit + 1;                 // Next page is page + 1

                    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

                    $last_number = $lastpage-2;

                    $pagination = "";

                    if($lastpage > 1)

                    {   

                    $pagination .= "<div class=\"pagination\">";

                    // Previous button

                    if ($page > 1) 

                    {

                    $pagination.= "<a href=\"?page=1$search\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link

                    $pagination.= "<a href=\"?page=$prev$search\">« Previous</a> &nbsp;&nbsp;&nbsp;";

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
                    if($i!=0){
                    $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                    }

                    }

                    }

                    else

                    {

                    for($i = $first_number; $i <= $showing_limit; $i++)



                    {

                    $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

                    }

                    }



                    // Next button

                    if ($page < $last_number)

                    {

                    $pagination.= "<a href=\"?page=$next$search\">Next »</a> &nbsp;&nbsp;&nbsp;";

                    $pagination.= "<a href=\"?page=$lastpage$search\">Last »|</a>";

                    }

                    else

                    {

                    $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";

                    $pagination.= "<span class=\"disabled\">Last »|</span>";

                    }

                    $pagination.= "</div>\n";       

                    }

                    if($data_num == 0) // Set For Record Not Found 

                    {

                    $Error_message="NO RECORDS FOUND.";

                    }

                    if(isset($_GET['search'])){
                    $orgntn = $_GET['orgntn'];
                    $state = $_GET['state'];
                    $project_id = $_GET['project_id'];
                    $status = $_GET['status'];
                    $vendor = $_GET['vendor'];
                    $date1 = date("Y-m-d", strtotime($_GET['date1']));
                    $date2 = date("Y-m-d", strtotime($_GET['date2']));

                    if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                    //echo "hii";exit;
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                    $dtstmt="AND DATE(A.jondt) BETWEEN '$date1' AND '$date2'";
                    }else{
                    $dtstmt="AND 1=1";
                    }

                    if(isset($_GET['orgntn']) && $_GET['orgntn']!=''){
                    $srch_org_id=$_GET['orgntn'];
                    $orgstmt=" E.id=".$srch_org_id."";
                    }else{
                    $orgstmt="1=1";   
                    }
                    
                    if(isset($_GET['vendor']) && $_GET['vendor']!=''){
                    $srch_vendor_id=$_GET['vendor'];
                    $vendstmt="AND D.id=".$srch_vendor_id."";
                    }else{
                    $vendstmt="AND 1=1";   
                    }

                    if(isset($_GET['mast_emp']) && $_GET['mast_emp']!=''){
                    $srch_emp=$_GET['mast_emp'];
                    $empstmt="AND A.req_by LIKE '%".$srch_emp."%'";
                    }else{
                    $empstmt="AND 1=1";   
                    }

                    if(isset($_GET['state']) && $_GET['state']!=''){
                    $state_id=$_GET['state'];
                    $statehead="AND C.id=".$state_id."";
                    }else{
                    $statehead="AND 1=1"; 
                    }

                    if(isset($_GET['project_id']) && $_GET['project_id']!=''){
                    $prj_id=$_GET['project_id'];
                    $projectsearch="AND B.id=".$prj_id."";
                    }else {
                    $projectsearch="AND 1=1";
                    }

                    if(isset($_GET['status']) && $_GET['status']!=''){
                    $status=$_GET['status'];
                    $statussearch="AND A.jo_status=".$status."";
                    }else {
                    $statussearch="AND 1=1";
                    }

                    $ord_sql1="SELECT A.*,B.pname as proj_name,C.sname as state_name,D.vendor_name as vendor_name,E.organisation as orgn_name,F.fullname as emp_name1, G.fullname as emp_name2 FROM prj_joborder_req A 
                      LEFT JOIN prj_project B ON A.proj_id = B.id
                      LEFT JOIN main_state C ON A.state = C.id
                      LEFT JOIN prj_vendor D ON A.vendor = D.id
                      LEFT JOIN prj_organisation E ON A.orgn = E.id
                      LEFT JOIN mstr_emp F ON A.first_stage_approve_by = F.id
                      LEFT JOIN mstr_emp G ON A.second_stage_approve_by = G.id
                      WHERE $orgstmt $statehead $empstmt $projectsearch $vendstmt $statussearch $dtstmt ORDER BY A.id ASC limit $start,$limit";
                    $result1 = mysqli_query($con,$ord_sql1);

                    }else{
                    $ord_sql1="SELECT A.*,B.pname as proj_name,C.sname as state_name,D.vendor_name as vendor_name,E.organisation as orgn_name,F.fullname as emp_name1, G.fullname as emp_name2 FROM prj_joborder_req A 
                      LEFT JOIN prj_project B ON A.proj_id = B.id
                      LEFT JOIN main_state C ON A.state = C.id
                      LEFT JOIN prj_vendor D ON A.vendor = D.id
                      LEFT JOIN prj_organisation E ON A.orgn = E.id
                      LEFT JOIN mstr_emp F ON A.first_stage_approve_by = F.id
                      LEFT JOIN mstr_emp G ON A.second_stage_approve_by = G.id
                      ORDER BY A.id ASC limit $start,$limit";
                    $result1 = mysqli_query($con,$ord_sql1);
                    }
                    
                    $i = 1;

                    while($nwobj = mysqli_fetch_object($result1)) {
                        $uniqval_val = $nwobj->uniqval;
                        $jondts = $nwobj->jondt;
                        // if($jondt!=0000-00-00){
                        // $jondts = date('d-m-Y',strtotime($jondt));
                        // }else{
                        // $jondts ="";  
                        // }
                        $vendor_contact = getDtls($con,'vendor_contact','prj_vendor','id',$nwobj->vendor);
                        $joborder_type =$nwobj->joborder_type;

                        if($joborder_type==1)
                        {
                            $sql2="select x.*,y.sub_bms from prj_joborder_req_dtls x, prj_sub_bms y where x.uniqcode='$uniqval_val' AND x.bm = y.id GROUP BY x.sub_proj_id";
                            $result2 = mysqli_query($con,$sql2);
                        }
                        else{
                            $sql2="select x.*,y.sub_bms from prj_joborder_req_dtls x, prj_sub_bms_rate y where x.uniqcode='$uniqval_val' AND x.bm = y.id GROUP BY x.sub_proj_id";
                            $result2 = mysqli_query($con,$sql2); 
                        }
                        $sub_proj_no=mysqli_num_rows($result2);
                        $fetchp1=mysqli_fetch_object($result2);
                        $sub_proj_id = $fetchp1->sub_proj_id;
                        $sub_proj = getDtls($con,'spname','prj_subproject','id',$sub_proj_id);
                        

                        $orgn = $nwobj->orgn;
                        $state = $nwobj->state;
                        $adrs = 'Billing Address';

                        
                        if($orgn!="" && $state!="" && $adrs!=""){
                        $cmpnygst = getDtls1($con,'gst_no','pur_address','org_id',$orgn,'sid',$state,'addrss_type',$adrs);

                        $org_pan1 = substr($cmpnygst, 2);
                        $org_pan = substr($org_pan1, 0, -3);
                        }else{
                        $cmpnygst ="";
                        $org_pan ="";  
                        }

                        $uniqval=$nwobj->uniqval;
                        $count_uniqval="select sum(total) as tot from prj_joborder_req_dtls where uniqcode='$uniqval'";
                        
                        
                        $sql1="SELECT * FROM prj_joborder_req_dtls where uniqcode='$uniqval'";
                        $query1=mysqli_query($con,$sql1);
                        $num_row_d=mysqli_num_rows($query1);
                        $ttl_amount=0;
                        while($row=mysqli_fetch_object($query1)){
                            $t_amount=($row->qty * $row->unit_price)+$row->gstval;
                            $ttl_amount=$ttl_amount+$t_amount;
                            $tl_amount=$ttl_amount;
                        }
                        $total_amount=$tl_amount+$nwobj->load_chrg;
                        //print_r($rows);
                        if($num_row_d==0){
                        $num_row1=1; 
                        }else{
                        $num_row1 = $num_row_d;  
                        }
                        $joid=$nwobj->id;
                        $sql_approve="SELECT * from  prj_project_aprrove where prjo_id='$joid' AND status!=0 AND status!=1";
                        $resultapp = mysqli_query($con,$sql_approve);
                        $resultapp_no = mysqli_num_rows($resultapp);
                        if($resultapp_no>0){
                        $stg_1="NA";
                        $stg_2="NA";
                        while($ftchappv = mysqli_fetch_object($resultapp)){
                            if($ftchappv->approve_by==16){
                            $stg_1=$ftchappv->approve_date; 
                            }
                            if($ftchappv->approve_by==18){
                               $stg_2=$ftchappv->approve_date;
                            }
                        }
                        
                        }else{
                        $stg_1="NA";
                        $stg_2="NA";
                        }

                    ?>
                    <tr>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $i+$start; ?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->proj_name;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $sub_proj;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->state_name;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->vendor_name;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->jon;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $jondts;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->addr;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $vendor_contact;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->gst_no;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->pan;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->account_no;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->orgn_name;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $cmpnygst;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $org_pan;?></td>
                        <?php
                        if($uniqval!=""){ 
                        $sql1="SELECT * FROM prj_joborder_req_dtls where uniqcode='$uniqval' LIMIT 0,1";
                        $query1=mysqli_query($con,$sql1);
                        while($row1=mysqli_fetch_object($query1)){
                        $ttl_amt=$row1->total_amnt+$row1->gstval;
                        ?>
                        <td><?php echo $row1->work_descp;?></td>
                        <td><?php echo $row1->uom;?></td>
                        <td><?php echo $row1->qty;?></td>
                        <td><?php echo $row1->unit_price;?></td>
                        <td><?php echo $row1->total_amnt;?></td>
                        <td><?php echo $row1->gst_percent;?></td>
                        <td><?php echo $row1->gstval;?></td>
                        <td><?php echo $ttl_amt;?></td>
                        <?php }}else{?>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <?php }
                        
                        ?>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->load_chrg;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $total_amount;?></td>
                        <td rowspan="<?php echo $num_row1;?>"></td>
                        <td rowspan="<?php echo $num_row1;?>"></td>
                        <td rowspan="<?php echo $num_row1;?>"></td>
                        <td rowspan="<?php echo $num_row1;?>"></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->spcl_cls;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->req_by;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->emp_name1;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $stg_1;?></td>
                        <td rowspan="<?php echo $num_row1;?>"></td>
                        <td rowspan="<?php echo $num_row1;?>"></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->emp_name2;?></td>
                        <td rowspan="<?php echo $num_row1;?>"><?php echo $stg_2;?></td>
                        <td rowspan="<?php echo $num_row1;?>"></td>
                        <td rowspan="<?php echo $num_row1;?>"></td>
                        <td rowspan="<?php echo $num_row1;?>">
                            <?php 
                            if($nwobj->jo_status==0){
                                echo "Active";
                            }elseif($nwobj->jo_status==1){
                                echo "Cancelled";
                            }elseif($nwobj->jo_status==2){
                                echo "Closed";
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                    if($uniqval!=""){  
                        $sql2="SELECT * FROM prj_joborder_req_dtls where uniqcode='$uniqval' LIMIT 1,$num_row1";
                        $query2=mysqli_query($con,$sql2);
                        while($row2=mysqli_fetch_object($query2)){
                            $ttl_amt1=$row2->total_amnt+$row2->gstval;
                        ?>
                    <tr>
                        <td><?php echo $row2->work_descp;?></td>
                        <td><?php echo $row2->uom;?></td>
                        <td><?php echo $row2->qty;?></td>
                        <td><?php echo $row2->unit_price;?></td>
                        <td><?php echo $row2->total_amnt;?></td>
                        <td><?php echo $row2->gst_percent;?></td>
                        <td><?php echo $row2->gstval;?></td>
                        <td><?php echo $ttl_amt1;?></td>
                    </tr>
                    <?php }}else{?>
                    <tr>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                        <td><?php echo "";?></td>
                    </tr>
                    <?php }?>
                    <?php $i++; }?>
                    <?php // Error Message For Record Not Found.

                      if(isset($Error_message))

                        {

                      echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";

                        }

                    ?>
                    </tbody>
                </table>

                
            </div>
            <?php 

                //Displaying Pagination. 

               echo $pagination;


            ?>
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

<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
    }
?>
                                        
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->
<script>
    $(document).ready(function() {
    $('#orgntn').select2();
    });
</script>
<script>
    $(document).ready(function() {
    $('#state').select2();
    });
</script>
<script>
    $(document).ready(function() {
    $('#vendor').select2();
    });
</script>
<script>
    $(document).ready(function() {
    $('#project_id').select2();
    });
</script>
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>
       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
