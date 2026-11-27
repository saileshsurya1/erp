<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Expense Register : Suryam Group</title>

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->

      <!-- jQuery -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <link href="../css/custom-menu.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
       <link href="../css/startmin.css" rel="stylesheet">

      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
     
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <script>
         $(document).ready(function() { 
         startclock ();
         })
      </script>
      <script>
         $(document).ready(function() {
           $('#dlrtbl').DataTable( {
             dom: 'lBfrtip',
             scrollY: 400,
             scrollX: true,
             "bInfo": false, //Dont display info e.g. "Showing 1 to 4 of 4 entries"
             "paging": false,//Dont want paging                
             "bPaginate": false,//Dont want paging 
             buttons: [
               {extend: 'copy'},
               {extend: 'csv'},
               {extend: 'excel'},
               {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
               {extend: 'print',
               customize: function(win) {
               $(win.document.body).addClass('white-bg');
               $(win.document.body).css('font-size', '10px');
               $(win.document.body).find('table')
               .addClass('compact')
               .css('font-size', 'inherit');
         
               
               }
               }
             ]
           } );
         } );
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="page-header alert-success p-3">Expense Register</h4>
                  </div>
                  <div class="col-lg-12 col-md-12">
                     <form name="form" method="get" class="forms-sample">
                        <div class="form-row">
                           <div class="form-group col-lg-3 col-md-6 col-xs-6">
                              <label for="frm_dt">Organization</label>
                              <div class='input-group date'>
                                 <select id="orgnstn" name="orgnstn" class="form-control">
                                    <option value="">---- All ----</option>
                                    <?php 
                                       $pq = "SELECT * FROM `prj_organisation` where status='1'";
                                       $pfq=mysqli_query($con,$pq);
                                       while ($pgq = mysqli_fetch_object($pfq)) {
                                       $selected = ( $pgq->id==$_GET['orgnstn'] ? ' selected' : '' );
                                       echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->organisation.'</option>';
                                       } ?>
                                 </select>
                              </div>
                           </div>
                           <div class="form-group col-lg-3 col-md-6 col-xs-6">
                              <label for="frm_dt">Project</label>
                              <div class='input-group date'>
                                 <select id="projectnm" name="projectnm" class="form-control">
                                    <option value="">---- All ----</option>
                                    <?php 
                                       $pq = "SELECT * FROM `prj_project` where status='1'";
                                       $pfq=mysqli_query($con,$pq);
                                       while ($pgq = mysqli_fetch_object($pfq)) {
                                       $selected = ( $pgq->id==$_GET['projectnm'] ? ' selected' : '' );
                                       echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->pname.'</option>';
                                       } ?>
                                 </select>
                              </div>
                           </div>
                           <div class="form-group col-lg-3 col-md-6 col-xs-6" id="subprj" style="display: none;">
                              <label for="frm_dt">Sub-project</label>
                              <div class='input-group date'>
                                 <select id="subprojectid" name="subproject" class="form-control">
                                    <option value="">---- All ----</option>
                                    <?php 
                                       if ($_GET['projectnm']) {
                                         $pq = "SELECT * FROM `prj_subproject` where `pid`=".$_GET['projectnm'];
                                         $pfq=mysqli_query($con,$pq);
                                         while ($pgq = mysqli_fetch_object($pfq)) {
                                         $selected = ( $pgq->id==$_GET['subproject'] ? ' selected' : '' );
                                         echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->spname.'</option>';
                                       }
                                       } ?>
                                 </select>
                              </div>
                           </div>
                           <div class="form-group col-lg-3 col-md-6 col-xs-6">
                              <label for="frm_dt">Expense Head</label>
                              <div class='input-group date'>
                                 <select class="form-control validchk1" name="expres" id="expres1" data-id="1">
                                    <option value="">--All--</option>
                                    <?php $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype`  WHERE `status`='1'");
                                       while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                         $selected = ( $fthbms->id==$_GET['expres'] ? ' selected' : '' );
                                         echo '<option value="'.$fthbms->id.'"'.$selected.'>'.$fthbms->subtypenm.'</option>';
                                       } ?>
                                 </select>
                              </div>
                           </div>
                           <div class="form-group col-lg-3 col-md-6 col-xs-6">
                              <label><b>Expense For</b></label>
                              <select name="eid" id="eid" class="form-control ">
                                 <option value="">--All--</option>
                                 <?php
                                    $pq = "SELECT id,fullname FROM mstr_emp"; 
                                    $pfq=mysqli_query($con,$pq); 
                                    
                                    while ($pgq = mysqli_fetch_object($pfq))
                                    { 
                                    $selected = ( $pgq->id==$_GET['eid'] ? ' selected' : '' );
                                    echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->fullname.'</option>';
                                    }
                                    ?>
                              </select>
                           </div>
                           <div class="form-group col-lg-3 col-md-6 col-xs-6">
                              <label for="frm_dt">From Date</label>
                              <div class='input-group date' id='datetimepicker1'>
                                 <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                                 <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                           </div>
                           <div class="form-group col-lg-3 col-md-6 col-xs-6">
                              <label for="to_dt">To Date</label>
                              <div class='input-group date' id='datetimepicker2'>
                                 <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                                 <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                           </div>
                           <div class="form-group col-lg-3 col-md-6 col-xs-6 text-right">
                              <div style="margin-top: 23px;">
                                 <input type="submit" id="search"  value="SEARCH" class="btn btn-primary btn-xs">
                                 <a href="journalregister.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                              </div>
                           </div>
                           <input type="hidden" name="hiddt" value="1">
                        </div>
                     </form>
                  </div>
               </div>
               <div class ="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel panel-default" style="margin-bottom: 0;">
                        <div class="panel-heading" style="height: 40px;">
                           <?php 
                              if(isset($_GET['hiddt'])){ 
                              $orgnstn = $_GET['orgnstn'];
                              $projectnm = $_GET['projectnm'];
                              $subproject = $_GET['subproject'];
                              $expres = $_GET['expres'];
                              $emid = $_GET['eid'];
                              $hiddt = $_GET['hiddt'];
                              $date_1 = $_GET['date1'];
                              $date_2 = $_GET['date2'];
                              ?>  
                           <form method="post" class="form-inline" action="downld_journal_reprt_xlxs.php?orgnstn=<?php echo $orgnstn ?>&projectnm=<?php echo $projectnm ?>&subproject=<?php echo $subproject ?>&expres=<?php echo $expres ?>&eid=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&hiddt=<?php echo $hiddt ?>"> 
                              <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                           </form>
                           <?php } ?>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel-body p-3">
                        <div class="table-responsive">
                           <table id="dlrtbl" class="table table-hover table-bordered w-100">
                              <thead>
                                 <tr>
                                    <th>Slno</th>
                                    <th>Ref No.</th>
                                    <th>Expense date</th>
                                    <th>Expense For</th>
                                    <th>Expense Head</th>
                                    <th>Sub Category</th>
                                    <th>Amount</th>
                                    <th>Project</th>
                                    <th>Sub Project</th>
                                    <th>Organization</th>
                                    <th>Department</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                    $whrcon=""; 
                                    if ($_GET['orgnstn']) {
                                      $orgnstn = $_GET['orgnstn'];
                                      $whrcon .=" AND j.organisation='".$orgnstn."' ";
                                    }
                                    if ($_GET['projectnm']) {
                                      $projectnm = $_GET['projectnm'];
                                      $whrcon .=" AND j.project='".$projectnm."' ";
                                    }
                                    if ($_GET['subproject']) {
                                      $subproject = $_GET['subproject'];
                                      $whrcon .=" AND j.subproject='".$subproject."' ";
                                    }
                                    if ($_GET['expres']) {
                                      $expres = $_GET['expres'];
                                      $whrcon .=" AND b.expense_reasons='".$expres."' ";
                                    }
                                    if ($_GET['eid']) {
                                      $eid = $_GET['eid'];
                                      $whrcon .=" AND j.employee_name='".$eid."' ";
                                    }
                                    if ($_GET['date1'] && $_GET['date1']) {
                                      $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                      $date2 = date("Y-m-d", strtotime($_GET['date2']));
                                      $whrcon .="  AND DATE(j.`dt`) BETWEEN '$date1' AND '$date2' ";
                                    }
                                    if ($_GET['hiddt']) {
                                      $hiddt = $_GET['hiddt'];
                                    }else{
                                      $hiddt = " ";
                                    }
                                    $enteredid=$_SESSION['ERP_SESS_ID'];
                                    $orgnstn = $_GET['orgnstn'];
                                    $projectnm = $_GET['projectnm'];
                                    $subproject = $_GET['subproject'];
                                    $expres = $_GET['expres'];
                                    $eid = $_GET['eid'];
                                    $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                    $date2 = date("Y-m-d", strtotime($_GET['date2']));
                                    
                                    if($_GET['hiddt']!=''){
                                      $result1 = mysqli_query($con,"SELECT j.`id`,j.`ref_no`,j.`employee_name`,j.`project`,j.`subproject`,j.`dt`,j.`finl_aprvl`,j.`organisation`,b.id AS expdid,b.`journal_id`,b.`amount`,b.`expense_reasons`,b.`expense_reasons_subgroup`,b.`exp_dt` FROM `exp_journal_entry` j, `exp_journal_expenditure` b WHERE j.`id`=b.`journal_id` AND j.`status`='1' AND j.`finl_aprvl`='1' ".$whrcon." ORDER BY j.`id` DESC");
                                    }
                                    else{
                                      $result1 = mysqli_query($con,"SELECT j.`id`,j.`ref_no`,j.`employee_name`,j.`project`,j.`subproject`,j.`dt`,j.`finl_aprvl`,j.`organisation`,b.id AS expdid,b.`journal_id`,b.`amount`,b.`expense_reasons`,b.`expense_reasons_subgroup`,b.`exp_dt` FROM `exp_journal_entry` j, `exp_journal_expenditure` b WHERE j.`id`=b.`journal_id` AND j.`status`='1' AND j.`finl_aprvl`='1' ORDER BY j.`id` DESC");
                                    }
                                    
                                    $total_results = mysqli_num_rows($result1); 
                                    $total_pages = mysqli_fetch_array($result1);
                                    $total_pages = $total_results;
                                    $limit = 30;                                // How many items to show per page        
                                    if(isset($_GET['page'])) { 
                                    $page = $_GET['page'];
                                    } else {
                                    $page = 1;
                                    }        
                                    if($page) 
                                    $start = ($page - 1) * $limit;          // First item to display on this page
                                    else
                                    $start = 1;                             // If no page var is given, set start to 
                                    
                                    /* Setup page vars for display. */
                                    if ($page == 1) $page = 1;                  // If no page var is given, default to 1.
                                    $prev = $page - 1;                         // Previous page is page - 1        
                                    $first_number = $prev+1;                    // Mid Portion 
                                    $showing_limit = $first_number+2;           // Pagination        
                                    $next = $showing_limit + 1;                 // Next page is page + 1        
                                    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
                                    $last_number = $lastpage-2;
                                    $pagination = "";
                                    if($lastpage > 1)
                                    {   
                                    $pagination .= "<div class=\"pagination\">";           
                                    // Previous button
                                    if ($page > 1) 
                                    {
                                      if ($_GET['hiddt']) {
                                        $pagination.= "<a href=\"?page=1&orgnstn=$orgnstn&projectnm=$projectnm&subproject=$subproject&expres=$expres&eid=$emid&date1=$date_1&date2=$date_2&hiddt=$hiddt\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                                        $pagination.= "<a href=\"?page=$prev&orgnstn=$orgnstn&projectnm=$projectnm&subproject=$subproject&expres=$expres&eid=$emid&date1=$date_1&date2=$date_2&hiddt=$hiddt\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                                      }else{
                                        $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                                        $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                                      }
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
                                      if ($_GET['hiddt']) {
                                        $pagination .= '<a href="?page='.$i.'&orgnstn='.$orgnstn.'&projectnm='.$projectnm.'&subproject='.$subproject.'&expres='.$expres.'&eid='.$emid.'&date1='.$date_1.'&date2='.$date_2.'&hiddt='.$hiddt.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                      }else{
                                        $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                      }
                                    }
                                    }        
                                    else
                                    {
                                    for($i = $first_number; $i <= $showing_limit; $i++)
                                    {
                                      if ($_GET['hiddt']) {
                                        $pagination .= '<a href="?page='.$i.'&&orgnstn='.$orgnstn.'&projectnm='.$projectnm.'&subproject='.$subproject.'&expres='.$expres.'&eid='.$emid.'&date1='.$date_1.'&date2='.$date_2.'&hiddt='.$hiddt.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                      }else{
                                          $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                      }
                                    }
                                    }        
                                    // Next button
                                    if ($page < $last_number)
                                    {  
                                      if ($_GET['hiddt']) {
                                        $pagination.= "<a href=\"?page=$next&orgnstn=$orgnstn&projectnm=$projectnm&subproject=$subproject&expres=$expres&eid=$emid&date1=$date_1&date2=$date_2&hiddt=$hiddt\">Next »</a> &nbsp;&nbsp;&nbsp;";
                                        $pagination.= "<a href=\"?page=$lastpage&orgnstn=$orgnstn&projectnm=$projectnm&subproject=$subproject&expres=$expres&eid=$emid&date1=$date_1&date2=$date_2&hiddt=$hiddt\">Last »|</a>";
                                      }else{
                                        $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
                                        $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
                                      }
                                    }
                                    else
                                    {
                                    $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                                    $pagination.= "<span class=\"disabled\">Last »|</span>";
                                    } 
                                    $pagination.= "</div>\n";       
                                    }
                                    
                                    $i=$start;
                                    if($_GET['hiddt']!=''){
                                      $result = mysqli_query($con,"SELECT j.`id`,j.`ref_no`,j.`employee_name`,j.`project`,j.`subproject`,j.`dt`,j.`finl_aprvl`,j.`organisation`,b.id AS expdid,b.`journal_id`,b.`amount`,b.`expense_reasons`,b.`expense_reasons_subgroup`,b.`exp_dt` FROM `exp_journal_entry` j, `exp_journal_expenditure` b WHERE j.`id`=b.`journal_id` AND j.`status`='1' AND j.`finl_aprvl`='1' ".$whrcon." ORDER BY j.`id` DESC limit $start,$limit");
                                    }
                                    else{
                                      $result = mysqli_query($con,"SELECT j.`id`,j.`ref_no`,j.`employee_name`,j.`project`,j.`subproject`,j.`dt`,j.`finl_aprvl`,j.`organisation`,b.id AS expdid,b.`journal_id`,b.`amount`,b.`expense_reasons`,b.`expense_reasons_subgroup`,b.`exp_dt` FROM `exp_journal_entry` j, `exp_journal_expenditure` b WHERE j.`id`=b.`journal_id` AND j.`status`='1' AND j.`finl_aprvl`='1' ORDER BY j.`id` DESC limit $start,$limit");
                                    }
                                    $st=1;
                                    while($fetch=mysqli_fetch_object($result))  
                                    {
                                    ?>
                                 <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->ref_no; ?></td>
                                    <td><?php echo $fetch->exp_dt; ?></td>
                                    <td>
                                       <?php        
                                          $empname=mysqli_query($con,"SELECT id,fullname from `mstr_emp` where id = '$fetch->employee_name'");
                                          $fetchempname=mysqli_fetch_object($empname);
                                          echo $fetchempname->fullname;
                                          ?>
                                    </td>
                                    <td>
                                       <?php 
                                          $exprsnquery = mysqli_query($con,"SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$fetch->expense_reasons'");
                                          $fetchexprsn = mysqli_fetch_object($exprsnquery);
                                          echo $fetchexprsn->subtypenm;
                                          ?>
                                    </td>
                                    <td>
                                       <?php 
                                          $expenditure = mysqli_query($con,"SELECT x.*,y.* FROM exp_journal_expenditure x ,fin_grouping_subtype y WHERE journal_id='$fetch->id' AND y.`id`=x.`expense_reasons` ORDER BY x.`id` ");
                                            $expendituredata=mysqli_fetch_object($expenditure);
                                            $column=$expendituredata->col_nm;
                                            $subqry=mysqli_query($con,"SELECT $column from $expendituredata->lnkwith WHERE id='$fetch->expense_reasons_subgroup'");
                                            $submitdt=mysqli_fetch_object($subqry);
                                          
                                          echo $subrsn=$submitdt->$column;
                                          ?>
                                    </td>
                                    <td>&#x20B9;<?php echo $fetch->amount; ?></td>
                                    <td>
                                       <?php
                                          $prjquery = mysqli_query($con,"SELECT `pname` from `prj_project` WHERE `id`='$fetch->project'");
                                           $fetchprj = mysqli_fetch_object($prjquery);
                                           echo $fetchprj->pname;
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          $sprjquery = mysqli_query($con,"SELECT `spname` from `prj_subproject` WHERE `id`='$fetch->subproject'");
                                          $fetchsprj = mysqli_fetch_object($sprjquery);
                                          echo $fetchsprj->spname;
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          $orgjquery = mysqli_query($con,"SELECT `organisation` from `prj_organisation` WHERE `id`='$fetch->organisation'");
                                            $fetchorg = mysqli_fetch_object($orgjquery);
                                            echo $fetchorg->organisation;
                                          ?>
                                    </td>
                                    <td>
                                       <?php 
                                          $deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetchempname->id' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetchempname->id')");
                                          $fetchdept = mysqli_fetch_object($deptquery);
                                          $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
                                           $fetchdptnm = mysqli_fetch_object($dptnmquery);
                                           echo $fetchdptnm->dept_name;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php $i++; 
                                    }
                                    // Error Message For Record Not Found.
                                    ?>
                              </tbody>
                           </table>
                           <?php
                              //Displaying Pagination.
                              if(!isset($_GET['colname']) || isset($_GET['fname']))
                              {
                              echo $pagination;
                              }
                              ?>
                        </div>
                        <!-- /.table-responsive -->
                     </div>
                     <!-- panel body ends-->
                  </div>
               </div>
            </section>
            <?php require_once('../footer.php'); ?>
         </div>
         <!-- /#wrapper -->
        
         <!-- Metis Menu Plugin JavaScript -->
         <script src="../js/metisMenu.min.js"></script>
         <!-- Custom Theme JavaScript -->     
         <script src="../js/startmin.js"></script>

         <script type="text/javascript">
            $("#projectnm").change(function(){
              var projectnm = $("#projectnm").val();
              if( projectnm != ''){
                $.ajax({
                  url:"projectnm.php",
                  data:{pnm:projectnm},
                  type:'POST',
                  success:function(hulk) {
                    var pd = $.trim(hulk);
                    $("#subprojectid").html(pd);
                    $("#subprj").show();
                  }
                });
              }
            })
         </script>
         <script>
            $(document).ready(function() {
              $('#eid').select2();
            });
         </script>
         <script>
            $(function () {
              $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
            });
         </script>
         <script>
            $(function () {
              $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
            });
         </script>
      </div>
   </body>
</html>