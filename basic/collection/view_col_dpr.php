<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
   include_once('../workflownotif.php');
   require_once('../new_header.php');
   error_reporting(0);
   
   // phpinfo();5.6.40
   
   $erpid = $_SESSION['ERP_SESS_ID'];
   
   $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$erpid'");
   
   $res = mysqli_fetch_object($qry);
   
   $m_ref = $res->mstr_ref_id;
   
   if($m_ref == 0)
   
   {
   
      $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$erpid'");
   
   } 
   
   else 
   
   {
   
   $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id  AND y.ref_id='$m_ref'");
   
   }
   
   $afmstrdata =mysqli_fetch_object($ftchmstrdata);
   
   $get_adminvalue=$user='';
   
   if ( ($afmstrdata->loc_type=="office"))
   
   {
   
     $get_adminvalue=$_SESSION['ERP_SESS_ID'];
   }
   
   
   
   if (($afmstrdata->loc_type=="project"))
   
   {
   
     $user=$_SESSION['ERP_SESS_ID'];
   }
   
   ?>

      <title>All COLLECTION DPR : Suryam Group</title>
      <link rel="shortcut icon" href="../images/favicon.png" />
     
      <script>
         function myPopup(myURL, title, myWidth, myHeight) {

            var left = (screen.width - myWidth) / 2;

            var top = (screen.height - myHeight) / 4;

            var myWindow = window.open(myURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + myWidth + ', height=' + myHeight + ', top=' + top + ', left=' + left);
         }
      </script>

      
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="alert-success p-3">
                    Collection Daily Progress Report (DPR)
                  </h4>
               </div>
               </div>
               <div class="row">
                  <?php
                     //Dynamic Search Section start

                     $cond='';

                     $cond2='';

                     $search ='';

                     if($_REQUEST['empid']){
                     
                         $empid=$_REQUEST['empid'];
                     
                         $cond="AND a.created_by='$empid' ";
                     
                         $cond2=" created_by='$empid' ";
                     
                         $search='&empid='.$empid.'&searchdpr='.SUBMIT; 
                     
                      }
                     
                     if($_REQUEST['empid'] AND $_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')
                     
                     
                     
                     {
                         $start_date=$_REQUEST['from_date'];
                     
                         $end_date=$_REQUEST['to_date'];
                     
                         $cond.=" and DATE(a.`dpr_date`) between '$start_date' and '$end_date' ";
                     
                         $cond2.=" and DATE(`dpr_date`) between '$start_date' and '$end_date' "; 
                     
                         $search.=' &from_date='.$start_date.'&to_date='.$end_date.'&searchdpr='.SUBMIT;
                     
                     }
                     
                     elseif($_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')
                      
                     {
                         $start_date=$_REQUEST['from_date'];
                     
                         $end_date=$_REQUEST['to_date'];
                     
                         $cond.=" and DATE(a.`dpr_date`) between '$start_date' and '$end_date' ";
                     
                         $cond2.=" DATE(`dpr_date`) between '$start_date' and '$end_date' "; 
                     
                         $search.=' &from_date='.$start_date.'&to_date='.$end_date.'&searchdpr='.SUBMIT;
                     
                     }
                     
                     ?>
                  <!-- Body Starts Here -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <form method="get">
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="empid">Employee Name</label>  
                              <select name="empid" id="empid" class="form-control select2">
                                 <option selected value="">Select Employee</option>
                                 <?php
                                    $eq = "SELECT id,fullname FROM mstr_emp WHERE status='1'";
                                    
                                    
                                    
                                    $efq=mysqli_query($con,$eq); 
                                    
                                    while ($egq = mysqli_fetch_object($efq))
                                    
                                    
                                    
                                            { 
                                    
                                                $select='';
                                    
                                    
                                    
                                                if($egq->id==$_REQUEST['empid']){
                                    
                                    
                                    
                                                    $select='selected';
                                    
                                                }
                                    
                                        echo '<option value="'. $egq->id . '"'.$select.'>' . $egq->fullname .'</option>';
                                    
                                           }                                           
                                    
                                       ?>
                              </select>
                           </div>
                        </div>
                         <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="date">From Date:</label>
                              <div class="date">
                                 <input type="date" class="form-control" name="from_date" placeholder="From Date">
                                 
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="date">To Date:</label>
                              <div class="date">
                                 <input type="date" class="form-control" name="to_date" placeholder="To Date">
                               
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3">
                           <input type="submit" name="searchdpr" id="searchdpr" value="SUBMIT" class="btn btn-success mt-4">
                        </div>
                        
                     </form>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                           <?php if(isset($_GET['searchdpr']))    { // Show Only if Search Action Performed ?>
                           <button onClick='javascript:location.href="view_col_dpr.php"' class="btn btn-info btn-md mt-4 mb-1"><i class="fa-duotone fa-arrows-rotate"></i></button>
                           <?php } ?>
                        </div> 
                  </div>
                  <div class="clearfix"></div>

                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading" >
                           <form method="post">
                              <?php 
                                 if($_SESSION['ERP_SESS_ID']==$get_adminvalue) 
                                 
                                 {

                                   ?>
                              <span> 
                              <input type="submit" name="all_dpr" class="btn btn-success btn-md" value="All"/>
                              </span>
                              <?php 
                                 $pending_count=mysqli_query($con,"SELECT COUNT(id) AS pndcnt FROM coll_dpr  WHERE  status='0'  GROUP BY dpr_date,created_by");
                                 
                                 
                                 
                                 $pending_count_admin= mysqli_num_rows($pending_count);
                                 
                                 ?>
                              <a href="pending_coll_dpr.php" class="btn btn-primary">Pending<span class="badge" style="background: red;margin-left: 5px;"><?php echo $pending_count_admin; ?></span></a>
                              <?php 
                                 $review_count=mysqli_query($con,"SELECT COUNT(DISTINCT p.dpr_id) AS rvnt FROM coll_dpr_admin_review p LEFT JOIN coll_dpr v ON p.dpr_id=v.id WHERE  p.userID='user' AND p.read_status='0' AND v.status='2' ");
                                 
                                 
                                 $review_count_admin = $review_count->fetch_object();
                                 
                                 
                                 
                                    // print_r($review_count_admin);
                                 
                                 
                                 
                                   // die();
                                 
                                 
                                 
                                 if ($review_count_admin->rvnt>0) 
                                 
                                 
                                 
                                 {
                                 
                                 
                                 
                                   ?>
                              <button class="btn btn-primary" type="submit" name="review_dpr_admin" >Review<span class="badge" style="background: red;margin-left: 5px;"><?php echo $review_count_admin->rvnt; ?></span></button>
                              <?php
                                 }
                                 
                                 
                                 
                                 } 
                                 
                                 
                                 if($_SESSION['ERP_SESS_ID']==$get_adminvalue) 
                                 
                                 
                                 
                                 {
                                 
                                 
                                 if(isset($_GET['from_date'])!='' && isset($_GET['to_date'])!='')
                                 
                                 
                                 
                                 {
                                 
                                 
                                 
                                    $formdate = $_GET['from_date'];
                                 
                                 
                                 
                                    $todate = $_GET['to_date'];
                                 
                                 }
                                 
                                 
                                 
                                 else
                                 
                                 
                                 
                                 {
                                 
                                   $formdate='';
                                 
                                 
                                 
                                   $todate='';
                                 
                                 }
                                 
                                 
                                 ?>
                              <a class="btn btn-warning" href="coll_dpr_excel.php?fd=<?=$formdate?>&td=<?=$todate?>">Download</a>
                              <span>
                              <a href="collection_dpr.php" class="btn btn-success btn-md" style="font-weight: bold;float: right;">ADD COLLECTION DPR</a>
                              </span>
                              <?php
                                 }
                                 
                                 if($_SESSION['ERP_SESS_ID']==$user) 
                                 
                                 {
                                 
                                   ?>
                              <span>
                              <a href="collection_dpr.php" class="btn btn-success btn-md" style="font-weight: bold;">ADD COLLECTION DPR</a>
                              </span>
                              <?php
                                 $user_pending=mysqli_query($con,"SELECT COUNT(DISTINCT id) AS rvnts FROM  coll_dpr  WHERE created_by='".$_SESSION['ERP_SESS_ID']."' AND status='0' ");
                                 
                                 $result_pending_count=$user_pending->fetch_object();
                                 
                                 if($result_pending_count->rvnts>0){
                                 
                                  ?>
                              <button class="btn btn-primary" type="submit" name="pendingusr_dpr" >Pending<span class="badge" style="background: red;margin-left: 5px;"><?php echo $result_pending_count->rvnts; ?></span></button>
                              <?php
                                 }
                                 
                                   // echo "SELECT COUNT(DISTINCT p.dpr_id) AS rvnt FROM coll_dpr_admin_review p LEFT JOIN coll_dpr v ON p.dpr_id=v.id WHERE v.created_by='".$_SESSION['ERP_SESS_ID']."' AND p.userID='admin' AND p.read_status='0' AND v.status!='0'";
                                 
                                   $review=mysqli_query($con,"SELECT COUNT(DISTINCT p.dpr_id) AS rvnt FROM coll_dpr_admin_review p LEFT JOIN coll_dpr v ON p.dpr_id=v.id WHERE v.created_by='".$_SESSION['ERP_SESS_ID']."' AND p.userID='admin' AND p.read_status='0' AND v.status!='0' AND v.status='2'");
                                 
                                    $result_review_count = $review->fetch_object();
                                 
                                   if ($result_review_count->rvnt>0) 
                                 
                                     {
                                 
                                     ?>
                              <button class="btn btn-primary" type="submit" name="review_dpr" >Review<span class="badge" style="background: red;margin-left: 5px;"><?php echo $result_review_count->rvnt; ?></span></button>
                              <?php
                                 }
                                 
                                 }
                                 
                                 
                                 
                                 ?>
                           </form>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table class="table table-striped">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th>SLNO</th>
                                       <th>DPR By</th>
                                       <th>DPR DATE</th>
                                       <th>Project</th>
                                       <th>Subproject</th>
                                       <th>Status</th>
                                       <th>DPR Submitted On</th>
                                       <th>Actions</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       // Pagination
                                       
                                       
                                       
                                         $query = mysqli_query($con, "SELECT COUNT(*) as `num`, a.*,g.fullname,h.pname,i.spname FROM `coll_dpr` a, `mstr_emp` g ,`prj_project` h,`prj_subproject` i WHERE a.`created_by`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id`  $cond ORDER BY a.`id` DESC");
                                       
                                       
                                       
                                       $pages = mysqli_fetch_array($query);
                                       
                                        $pages = $pages['num'];
                                       
                                       
                                       $limit = 15;
                                       
                                       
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
                                       
                                               if ($_SESSION['ERP_SESS_ID']==$get_adminvalue) 
                                       
                                                   {
                                       
                                                   if (isset($_REQUEST['searchdpr'])) 
                                       
                                                   {
                                       
                                                     $result = mysqli_query($con, "SELECT * FROM `coll_dpr` WHERE $cond2 AND id IN ( SELECT MAX(id) FROM coll_dpr GROUP BY dpr_date, created_by) GROUP BY `dpr_date`,`created_by` ORDER BY dpr_date DESC limit $start,$limit");
                                       
                                                     // $result = mysqli_query($con, "SELECT * FROM `coll_dpr` WHERE $cond2 GROUP BY `dpr_date`,`created_by` limit $start,$limit ");
                                       
                                                   }
                                       
                                       
                                                      elseif (isset($_POST['all_dpr'])) 
                                                   {
                                       
                                                      $result = mysqli_query($con, "SELECT * FROM coll_dpr WHERE id IN ( SELECT MAX(id) FROM coll_dpr GROUP BY dpr_date, created_by )ORDER BY dpr_date DESC limit $start,$limit");
                                       
                                                       // $result = mysqli_query($con, "SELECT * FROM `coll_dpr`  GROUP BY id ORDER BY created_on DESC limit $start,$limit ");
                                                   }
                                       
                                                      elseif (isset($_POST['pending_dpr'])) 
                                       
                                                   {
                                       
                                       
                                                      $result = mysqli_query($con, "SELECT * FROM `coll_dpr`  WHERE status='0'  GROUP BY dpr_date, created_by ORDER BY dpr_date DESC limit $start,$limit ");
                                       
                                       
                                                   }
                                       
                                                   elseif (isset($_POST['review_dpr_admin'])) 
                                       
                                                   {
                                       
                                       
                                                      $result=mysqli_query($con,"SELECT DISTINCT p.*,v.dpr_id FROM coll_dpr p LEFT JOIN coll_dpr_admin_review v ON p.id=v.dpr_id WHERE  v.read_status='0' AND v.userID='user' AND p.status!='0' AND p.status='2' GROUP BY dpr_date, created_by ORDER BY p.dpr_date DESC limit $start,$limit  ");
                                       
                                                   }
                                       
                                                      else
                                                   {
                                       
                                                      $result = mysqli_query($con, "SELECT * FROM coll_dpr WHERE id IN ( SELECT MAX(id) FROM coll_dpr GROUP BY dpr_date, created_by )ORDER BY dpr_date DESC limit $start,$limit ");
                                       
                                                   }
                                       
                                       
                                       
                                                   }
                                       
                                                      if ($_SESSION['ERP_SESS_ID']==$user) 
                                       
                                                   {
                                       
                                                      if (isset($_REQUEST['searchdpr'])) 
                                       
                                                   {
                                       
                                       
                                       
                                                       $result = mysqli_query($con, "SELECT * FROM `coll_dpr`  WHERE `created_by`=".$_SESSION['ERP_SESS_ID']." AND $cond2 GROUP BY id limit $start,$limit ");
                                       
                                                   }
                                                   elseif (isset($_POST['pendingusr_dpr'])) 
                                       
                                       
                                                   {
                                       
                                       
                                                      $result=mysqli_query($con,"SELECT * FROM `coll_dpr`  WHERE status='0' AND `created_by`=".$_SESSION['ERP_SESS_ID']."  GROUP BY dpr_date, created_by ORDER BY dpr_date DESC limit $start,$limit ");
                                       
                                                   }
                                       
                                       
                                       
                                                      elseif (isset($_POST['review_dpr'])) 
                                       
                                       
                                                   {
                                       
                                       
                                                      $result=mysqli_query($con,"SELECT DISTINCT p.*,v.dpr_id FROM coll_dpr p LEFT JOIN coll_dpr_admin_review v ON p.id=v.dpr_id WHERE p.created_by='".$_SESSION['ERP_SESS_ID']."' AND v.read_status='0' AND v.userID='admin' AND p.status!='0' AND p.status='2' GROUP BY dpr_date ORDER BY p.dpr_date DESC limit $start,$limit  ");
                                       
                                                   }
                                       
                                       
                                                      else
                                       
                                                   {
                                       
                                       
                                       
                                       
                                                   $result = mysqli_query($con, "SELECT * FROM `coll_dpr`  WHERE `created_by`=".$_SESSION['ERP_SESS_ID']." AND  id IN  ( SELECT MAX(id) FROM coll_dpr GROUP BY dpr_date, created_by) ORDER BY dpr_date DESC limit $start,$limit");
                                       
                                       
                                                   }
                                       
                                       
                                                   }
                                       
                                       
                                                   $total_results = mysqli_num_rows($result);
                                       
                                                if($total_results == 0) // Set For Record Not Found
                                       
                                           {
                                       
                                       
                                             $Error_message="NO RECORDS FOUND";
                                       
                                           }
                                       
                                           $i=$start;
                                       
                                                 while($fetch=mysqli_fetch_object($result))
                                       
                                                    {
                                       
                                              $ldate = date("Y-m-d", strtotime($fetch->dpr_date)); 
                                       
                                       
                                               $result2 = mysqli_query($con,"SELECT x.* FROM `api_user_punchin` x WHERE  x.`date`='".$fetch->dpr_date."' AND   x.`user_id`='".$fetch->created_by."'");
                                       
                                       
                                       
                                               $fetch2= mysqli_fetch_object($result2);
                                       
                                       
                                               $result3 = mysqli_query($con,"SELECT x.* FROM `api_user_phone_details` x WHERE  x.`date`='".$fetch->dpr_date."' AND  x.`user_id`='".$fetch->created_by."'");
                                       
                                       
                                       
                                               $fetch3= mysqli_fetch_object($result3);
                                       
                                         ?>
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td>
                                          <?php
                                             $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch->created_by."' ");
                                             
                                             
                                             
                                             $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                             
                                             
                                             
                                             echo $fetch_dpr_by->fullname;
                                             
                                             
                                             
                                             ?>
                                       </td>
                                       <td><?php echo $ldate = date("Y-m-d", strtotime($fetch->dpr_date));?></td>
                                       <td>
                                          <?php 
                                             $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$fetch->projectID'");
                                             
                                             $fetch_prj = mysqli_fetch_object($project);
                                             
                                             echo $fetch_prj->pname;
                                             
                                             
                                             ?>
                                       </td>
                                       <td>
                                          <?php
                                             $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$fetch->subprojectID'");
                                             
                                             
                                             
                                             $fetch_subprj = mysqli_fetch_object($sub_project);
                                             
                                             echo $fetch_subprj->spname;
                                             
                                             ?>
                                       </td>
                                       <td>
                                          <?php
                                             $status='';
                                             
                                             if ($fetch->status==0) 
                                             
                                              {
                                             
                                              echo  $status="<h5 class='m-0'><span class='badgepending' style='--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;'>Pending</span></h5>";
                                             
                                              }
                                             
                                             if ($fetch->status==1) 
                                             
                                              {
                                             
                                               echo  $status="<h5 class='m-0'><span class='badgeapproved' style='--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;'>Approved</span></h5>";
                                             
                                              }
                                             
                                             
                                             
                                               if ($fetch->status==2) 
                                             
                                             
                                             
                                              {
                                             
                                             
                                             
                                               echo  $status="<h5 class='m-0'><span class='badgereview' style='--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;'>Review</span></h5>";
                                             
                                             
                                             
                                              }
                                             
                                             
                                              if ($fetch->status==3) 
                                             
                                             
                                             
                                              {
                                             
                                               echo  $status="<h5 class='m-0'><span class='badgecancelled' style='--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;'>Cancelled</span></h5>";
                                             
                                             
                                              }
                                             
                                             ?>
                                       </td>
                                       <td>
                                          <?php  
                                             echo $date = date("Y-m-d", strtotime($fetch->created_on)); 
                                             
                                              ?>
                                       </td>
                                       <td>
                                          <?php if($_GET['searchdpr']){?>
                                          <a href="col_dpr_approve.php?id=<?php echo $fetch->id; ?>&pdate=<?php echo $fetch->dpr_date; ?>&created_by=<?php echo $fetch->created_by; ?>&searchdpr=SUBMIT">
                                             <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                          </a>
                                          <?php } else{ ?>
                                          <a href="col_dpr_approve.php?id=<?php echo $fetch->id; ?>&pdate=<?php echo $fetch->dpr_date; ?>&created_by=<?php echo $fetch->created_by; ?>">
                                             <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                          </a>
                                          <?php } ?>
                                       </td>
                                    </tr>
                                    <?php $i++; } ?>
                                    <?php // Error Message For Record Not Found.
                                       if(isset($Error_message))
                                       
                                       {
                                       
                                         echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
                                       
                                       }
                                       
                                       ?>
                                 </tbody>
                              </table>
                              <?php 
                                 //Displaying Pagination.
                                 
                                   echo $pagination;
                                 ?>
                           </div>
                        </div>
                        <!-- /.table-responsive -->
                     </div>
                     <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../new_footer.php'); ?>
      
      <script>
         // Initialize Select2 for the dropdowns
         $(document).ready(function() {
         
           $('.select2').select2();
         
         });
      </script>
