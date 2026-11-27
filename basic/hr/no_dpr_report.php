<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NO DPR REPORT :: Suryam Group</title>
     <link href="../css/bootstrap.min.css" rel="stylesheet">
     <link href="../css/metisMenu.min.css" rel="stylesheet">
     <link href="../css/timeline.css" rel="stylesheet">
     <link href="../css/startmin.css" rel="stylesheet">
      <link href="../css/morris.css" rel="stylesheet">
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <script src="../js/jquery.min.js"></script>
      <script src="../js/bootstrap.min.js"></script>
      <script src="../js/clock.js" type="text/javascript"></script><!--//Clock-->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">   
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12"><!-- Dee -->
                     <h4 class="page-header alert-success p-3">NO DPR REPORT</h4><!--Dee -->
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <form name="form" method="get" class="forms-sample">
                         <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="Employee">Employee Name</label>
                                    <select id="empnm" name="empnm" class="form-control">
                                          <option value="">---- Select ----</option>
                                       <?php 
                                          $pq = "SELECT x.id as empID, y.fullname as name,y.id as yid,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.location_id=z.id AND z.loc_type='project' UNION (SELECT x.id as empID, x.emp_name as name,y.id as yid,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.location_id=z.id AND z.loc_type='project')";
                                             $pfq=mysqli_query($con,$pq); ?>
                                       
                                          <?php 
                                           while ($pgq = mysqli_fetch_object($pfq))
                                            { 
                                                $select='';
                                                if($pgq->yid==$_REQUEST['empnm']){
                                                    $select='selected';
                                                }
                                        echo '<option value="'. $pgq->yid . '"'.$select.'>' . $pgq->name .'</option>';
                                            }   
                                             ?>
                                       </select>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="Employee">Location</label>
                                     <select id="lname" name="lname" class="form-control">
                                          <option value="">---- Select ----</option>
                                          <?php 
                                          $pqr = "SELECT lname,id as lid FROM hr_location ORDER BY id ASC";
                                             $pfqr=mysqli_query($con,$pqr); ?>
                                       
                                          <?php 
                                           while ($pgqr = mysqli_fetch_object($pfqr))
                                            { 
                                                $select='';
                                                if($pgqr->lid==$_REQUEST['lname']){
                                                    $select='selected';
                                                }
                                        echo '<option value="'. $pgqr->lid . '"'.$select.'>' . $pgqr->lname .'</option>';
                                            }   
                                             ?>
                                       </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="Employee">Department</label>
                                     <select id="dept_name" name="dept_name" class="form-control">
                                          <option value="">---- Select ----</option>
                                          <?php 
                                          $pqrs = "SELECT dept_name,id as did FROM hr_department ORDER BY id ASC";
                                             $pqrs=mysqli_query($con,$pqrs); ?>
                                       
                                          <?php 
                                           while ($pgqrs = mysqli_fetch_object($pqrs))
                                            { 
                                                $select='';
                                                if($pgqrs->did==$_REQUEST['dept_name']){
                                                    $select='selected';
                                                }
                                        echo '<option value="'. $pgqrs->did . '"'.$select.'>' . $pgqrs->dept_name .'</option>';
                                            }   
                                             ?>
                                       </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="frm_dt">From Date</label>
                                    <div class='input-group date' id='datetimepicker1'>
                                       <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                                       <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="to_dt">To Date</label>
                                    <div class='input-group date' id='datetimepicker2'>
                                       <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                                       <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 mt-2 text-right">
                                 <div class="form-group">
                                    <input type="submit" id="search" name="search"  value="SEARCH" class="btn btn-primary btn-xs">
                                    <a href="no_dpr_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                                 </div>
                              </div>

                              <input type="hidden" name="hiddt" value="1">
                       
                       
                     </form>
                     <?php 
                                       if(isset($_GET['search'])){ 
                                       
                                       $empnm1 = $empnm = $_GET['empnm'];
                                       $lname1 = $lname = $_GET['lname'];
                                       $dept_name1 = $dept_name = $_GET['dept_name'];
                                       //$hiddt = $_GET['hiddt'];
                                       $date_11 = $date_1 = $_GET['date1'];
                                       $date_21 = $date_2 = $_GET['date2'];
                                       ?>

                                    <form method="post" class="form-inline" action="downld_no_dpr_reprt_xlxs.php?empnm=<?php echo $empnm ?>&lname=<?php echo $lname ?>&dept_name=<?php echo $dept_name ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&hiddt=<?php echo $hiddt ?>&search=SEARCH"> 
                                       <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 mt-2 text-right">
                                      <div class="form-group">
                                       <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;float: left;">
                                    </div>
                                 </div>
                                    </form>
                                    <?php  }
                                    else{ 
                                    $empnm1 = '';
                                       $lname1 = '';
                                       $dept_name1 = '';
                                       //$hiddt = '$_GET['hiddt']';
                                       $date_11 = '';
                                       $date_21 = '';
                                    
                                    
                                    ?>
                                       <form method="post" class="form-inline" action="all_download_excel.php"> 
                                 <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 mt-2 text-right">
                                    <div class="form-group">
                                       <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;float: left;">
                                    </div>
                                 </div>
                                    </form>  
                                   <?php  }?>
                  </div>
               </div>
               <div class="row">
                   
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                           <div class="panel-heading">
                              <div class="row">
                                 <div class="col-lg-4">
                                    <?php
                                       if(isset($_GET['dprsearch'])){
                                         if($_GET['dprsearch'] == ''){
                                               $dprsearch = 10;
                                           }
                                           else{
                                               $dprsearch = $_GET['dprsearch'];
                                           }
                                       }
                                       else{
                                           $dprsearch = 10;
                                       }
                                        $search ='&dprsearch='.$dprsearch;
                                       if(isset($_GET['search'])){
                                          $search.= '&date1='.$_GET['date1'].'&date2='.$_GET['date2'];
                                           $search =$search.'&search=SEARCH';
                                           
                                                 if($_GET['empnm'] != ''){
                                                   $empnm = "y.id = '".$_GET['empnm']."'";
                                                    $search.='&empnm='.$_GET['empnm'];
                                                 }
                                                 else
                                                 {
                                                   $empnm = '1=1';
                                                 }
                                                
                                               }else{
                                                 $empnm = '1=1';
                                               }
                                               if(isset($_GET['search'])){
                                                 $search =$search.'&search=SEARCH';
                                                 if($_GET['lname'] != ''){
                                                   $lname = "a.id = '".$_GET['lname']."'";
                                                     $search.='&lname='.$_GET['lname'];
                                                 }
                                                 else
                                                 {
                                                   $lname = '1=1';
                                                 }
                                                
                                               }else{
                                                 $lname = '1=1';
                                               }
                                                if(isset($_GET['search'])){
                                                    $search =$search.'&search=SEARCH';
                                                 if($_GET['dept_name'] != ''){
                                                    $dept_name= "z.id = '".$_GET['dept_name']."'";
                                                      $search.='&dept_name='.$_GET['dept_name'];exit;
                                                 }
                                                 else
                                                 {
                                                   $dept_name = '1=1';
                                                 }
                                                
                                               }else{
                                                 $dept_name = '1=1';
                                               }
                                       ?>  
                                
                                 </div>
                                 <div class="col-lg-8">
                                       <div class="text-right">
                                          <form name='search' method='get' class="form-inline">

                                             <div class="form-group">
                                                   <select name="dprsearch">
                                                      <option value="10">10</option>
                                                      <option value="25">25</option>
                                                      <option value="50">50</option>
                                                      <option value="100">100</option>
                                                   </select>
                                             </div>
                                             <div class="form-group">
                                                 <input type='hidden' value="<?php echo $empnm1;?>" name="empnm">
                                                 <input type='hidden' value="<?php echo $lname1;?>" name="lname">
                                                 <input type='hidden' value="<?php echo $dept_name1;?>" name="dept_name">
                                                 <input type='hidden' value="<?php echo $date_11;?>" name="date1">
                                                 <input type='hidden' value="<?php echo $date_21;?>" name="date2">
                        
                                               <input type='submit' name="search" value='Search' class="btn btn-success btn-xs">
                                            </div>
                                          </form>
                                                 <?php if(isset($_GET['dprsearch'])) { // Show Only if Search Action Performed ?>
                                          <button onClick='javascript:location.href="no_dpr_report.php"' class="btn btn-primary btn-xs">Refresh</button>
                                             <?php } ?>
                                             
                                         
                                       </div><!---text-right--->
                                 </div>
                              </div>
                           </div>
                           <div class="panel-body">
                        
                              <div class="table-responsive">
                                 <table class="table table-striped">
                                    <thead>
                                       <tr>
                                          <th>SLNO</th>
                                          <th>Employee Name</th>
                                          <th>Department</th>
                                          <th>Location</th>
                                          <th>Reporting Authority</th>
                                          <th>Total Days</th>
                                         
                                          <?php   

                                             function checkdates1($con,$fromdate,$todate,$created_by){
                                                $sql = "SELECT dpr_date,created_by FROM prj_dpr WHERE created_by = '$created_by'AND dpr_date  BETWEEN '$fromdate' AND '$todate'
                                                      UNION
                                                      SELECT pdate,created_by FROM main_dpr WHERE created_by = '$created_by' AND pdate BETWEEN '$fromdate' AND '$todate'
                                                       UNION
                                                      SELECT rdate,adminId FROM resco_dpr WHERE adminId = '$created_by' AND rdate BETWEEN '$fromdate' AND '$todate'
                                                     UNION
                                                      SELECT dpr_date,created_by FROM coll_dpr WHERE created_by = '$created_by' AND dpr_date BETWEEN '$fromdate' AND '$todate'
                                                       UNION
                                                      SELECT pdate,created_by FROM additional_dpr WHERE created_by = '$created_by' AND pdate BETWEEN '$fromdate' AND '$todate'
                                                     ";
                                                $searchEmp=mysqli_query($con,$sql);
                                                
                                                $num_row=mysqli_num_rows($searchEmp);
                                               echo $num_row;
                                             }


                                             function checkdates($con,$mydate,$created_by){
                                               $searchEmp=mysqli_query($con,"SELECT dpr_date,created_by,status FROM prj_dpr WHERE created_by = '$created_by'AND dpr_date='$mydate'
                                                   UNION
                                                   SELECT pdate,created_by,status FROM main_dpr WHERE created_by = '$created_by' AND pdate='$mydate'
                                                    UNION
                                                   SELECT rdate,adminId,status FROM resco_dpr WHERE adminId = '$created_by' AND rdate='$mydate'
                                                  UNION
                                                   SELECT dpr_date,created_by,status FROM coll_dpr WHERE created_by = '$created_by' AND dpr_date='$mydate'
                                                    UNION
                                                   SELECT pdate,created_by,status FROM additional_dpr WHERE created_by = '$created_by' AND pdate='$mydate'
                                                  ");
                                             $num_row=mysqli_num_rows($searchEmp);
                                             $fetch=mysqli_fetch_object($searchEmp);
                                             if($num_row>0 && $fetch->status=='1'){
                                             echo "<p style='background-color: green;'>YES</p>";
                                             }
                                             elseif($num_row>0){
                                             echo "<p style='color: green;'>YES</p>";
                                             }else{
                                             echo "<p style='color: red;'>NO</p>";
                                             }
                                             }
                                             
                                             if(!isset($_GET['search']) ||($_GET['date1'] == '' && $_GET['date2'] == '')){
                                             $month = date('m'); // Get current month in two digits format
                                             $year = date('Y'); // Get current year in four digits format
                                             $num_days = date('t', strtotime("$year-$month-01")); // Get number of days in the current month
                                             $pdate1= date('Y-m-d', strtotime("$year-$month-01")); // Get number of days in the current month
                                             $pdate2= date('Y-m-d', strtotime("$year-$month-$num_days"));

                                             //echo $fsf = checkdates1($con,$fromdate,$todate,$created_by);
                                             }
                                             else{
                                             $date1=date_create($_GET['date1']);
                                             $date2=date_create($_GET['date2']);
                                             $pdate1= $_GET['date1'];
                                             $pdate2= $_GET['date2'];
                                             $diff=date_diff($date1,$date2);
                                             $num_days =  1+$diff->format("%a");
                                             $i = 0;
                                             //echo $fsf = checkdates1($con,$date1,$date2,$created_by);
                                             }
                                             for ($day = 1; $day <= $num_days; $day++) { ?>
                                          <th>  
                                             <?php if(!isset($_GET['search']) ||($_GET['date1'] == '' && $_GET['date2'] == '')){  
                                                echo $mydate=date('Y-m-d', strtotime("$year-$month-$day"));
                                                } else{   
                                                 $givenDate = $_GET['date1'];
                                                 $timestampForGivenDate = strtotime ( $givenDate );
                                                 $englishText = '+'.$i.' day';
                                                 $requireDateFormat = "Y-m-d";
                                                 echo $mydate=date($requireDateFormat,strtotime ( $englishText , $timestampForGivenDate )) ;
                                                 $i = $i+1;
                                                }
                                                } ?> 
                                          </th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php
                                          // Pagination
                                       $query = mysqli_query($con, "SELECT COUNT(*) as `num`, y.id as empID, y.fullname as name,x.department_id,x.reporting_person , z.dept_name,a.lname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id=z.id AND x.location_id=a.id AND a.loc_type='project' AND ($empnm AND $lname AND $dept_name) UNION (SELECT COUNT(*) as `num1`,y.id as empID, x.emp_name as name ,x.department_id,x.reporting_person , z.dept_name,a.lname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND  x.department_id=z.id  AND x.location_id=a.id AND a.loc_type='project' AND ($empnm AND $lname AND $dept_name))");
                                              $pages = mysqli_fetch_array($query);
                                          
                                           $pages = $pages['num'];
                                          if($_GET['dprsearch']==10)
                                          {
                                           $limit = 10; 
                                          }
                                          
                                          elseif($_GET['dprsearch']==25)
                                          {
                                           $limit = 25; 
                                          }
                                          elseif($_GET['dprsearch']==50)
                                          {
                                           $limit = 50; 
                                          }
                                          elseif($_GET['dprsearch']==100)
                                          {
                                           $limit = 100; 
                                          }
                                          else
                                          {
                                            $limit=10;
                                          }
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
                                          
                                                            $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                          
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
                                               $QUERY = "SELECT y.id as empID, y.fullname as name,x.department_id,x.reporting_person , z.dept_name,a.lname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id=z.id AND x.location_id=a.id AND a.loc_type='project' AND ($empnm AND $lname AND $dept_name) UNION (SELECT y.id as empID, x.emp_name as name ,x.department_id,x.reporting_person , z.dept_name,a.lname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND  x.department_id=z.id  AND x.location_id=a.id AND a.loc_type='project' AND ($empnm AND $lname AND $dept_name)) limit $start,$limit";
                                            
                                                                      $result = mysqli_query($con,$QUERY) ;
                                                                  
                                                           
                                            
                                              $total_results = mysqli_num_rows($result);
                                              if($total_results == 0) // Set For Record Not Found 
                                              {
                                                $Error_message="NO RECORDS FOUND.";
                                              }
                                             
                                          $i=$start; 
                                              while($fetch=mysqli_fetch_object($result))
                                                {

                                          ?>
                                       <tr>
                                          <td><?php echo $i; ?></td>
                                          <td>
                                             <?php echo $fetch->name;
                                                ?>
                                          </td>
                                          <td><?php echo $fetch->dept_name; ?></td>
                                          <td><?php echo $fetch->lname; ?></td>
                                          <td><?php
                                             $created_by=$fetch->empID;
                                             $rpersonid=$fetch->reporting_person;
                                             $ftchhdname=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$rpersonid'");
                                             $ftchhdnamers=mysqli_fetch_object($ftchhdname);
                                              echo $ftchhdnamers->fullname;

                                              
                                             ?>
                                          </td>
                                            <td>
                                             <?php 
                                                $fsf = checkdates1($con,$pdate1,$pdate2,$created_by);
                                                ?>
                                            </td>
                                          <?php 
                                             if(isset($_GET['search'])){
                                               $j = 0;
                                             }
                                             for ($day = 1; $day <= $num_days; $day++) { 
                                               if(!isset($_GET['search']) ||($_GET['date1'] == '' && $_GET['date2'] == '')){ 
                                              $mydate=date('Y-m-d', strtotime("$year-$month-$day"));
                                              }else{
                                               $givenDate = $_GET['date1'];
                                               $timestampForGivenDate = strtotime ( $givenDate );
                                               $englishText = '+'.$j.' day';
                                               $requireDateFormat = "Y-m-d";
                                               $mydate = date($requireDateFormat,strtotime ( $englishText , $timestampForGivenDate )) ;
                                               $j = $j+1;
                                              } 
                                               ?>
                                          <td><?php echo checkdates($con,$mydate,$created_by);  ?> </td>
                                          <?php } ?>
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
                           
                           </div>
                     </div>
                  </div>
               </div>
             
            </section>
         </div>   
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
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
   </body>
</html>