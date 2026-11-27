<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
   include_once('../workflownotif.php');
   require_once('../new_header.php');
   ?>
<?php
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
    $get_adminvalue =$_SESSION['ERP_SESS_ID']; 
   
    }
   
   if ($afmstrdata->loc_type=="project")
   
   {
   
     $user=$_SESSION['ERP_SESS_ID'];
   
   }
   ?>

      <title>All DPR : Suryam Group</title>
      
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
                       Daily Progress Report (DPR)
                     </h4>
                  </div>
               </div>

               <div class="row">
                  <?php
                     if(isset($_REQUEST['empid'])) // Show only if `search` is made
                      {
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
                          if($_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')
                          {
                              $start_date=$_REQUEST['from_date'];
                              $end_date=$_REQUEST['to_date'];
                              $cond.=" and DATE(a.`pdate`) between '$start_date' and '$end_date' ";
                              $cond2.=" and DATE(`pdate`) between '$start_date' and '$end_date' "; 
                              $search.=' &from_date='.$start_date.'&to_date='.$end_date.'&searchdpr='.SUBMIT;
                          }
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
                                    $eq = "SELECT id,fullname FROM `mstr_emp` WHERE status='1'";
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
                              <!-- //Manipulate Block END -->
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
                        <?php if(isset($_GET['empid']))    { // Show Only if Search Action Performed ?>
                        <button onClick='javascript:location.href="alldpr.php"' class="btn btn-info btn-md mt-4 mb-1"><i class="fa-duotone fa-arrows-rotate"></i></button>
                        <?php } ?>
                     </div>
                  </div>
               <div class="clearfix"></div>

                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <form method="post">
                              <?php 
                                 if($_SESSION['ERP_SESS_ID']==$get_adminvalue) 
                                 
                                 {
                                 
                                   ?>
                              <span> 
                              <a href="alldpr.php" class="btn btn-success"  >ALL<span class="badge" style="background: red;margin-left: 5px;"></span></a>
                              </span>
                              <?php 
                                 $pending_count=mysqli_query($con,"SELECT id FROM main_dpr  WHERE  status='0' GROUP BY pdate, created_by");
                                   $pending_count_admin =mysqli_num_rows($pending_count);
                                     ?>
                              <a href="pending_main_dpr.php" class="btn btn-primary">Pending<span class="badge" style="background: red;margin-left: 5px;"><?php echo $pending_count_admin; ?></span></a>
                              <!-- <button class="btn btn-primary" type="submit" name="pending_dpr" >Pending<span class="badge" style="background: red;margin-left: 5px;"><?php echo $pending_count_admin; ?></span></button>  -->
                              <?php 
                                 $review_count=mysqli_query($con,"SELECT COUNT(DISTINCT p.dpr_id) AS rvnt FROM main_dpr_admin_review p LEFT JOIN main_dpr v ON p.dpr_id=v.id WHERE  p.userID='user' AND v.status='2' AND p.read_status='0' ");
                                 
                                 
                                 
                                 $review_count_admin = $review_count->fetch_object();
                                 
                                 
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
                              <a class="btn btn-warning" href="main_dpr_excel.php?fd=<?=$formdate?>&td=<?=$todate?>">Download</a>
                              <?php
                                 }
                                 
                                 
                                 
                                 if($_SESSION['ERP_SESS_ID']==$user) 
                                 
                                 {
                                 
                                   ?>
                              <span>
                              <a href="my_dpr_check.php" class="btn btn-success btn-md" style="font-weight: bold;">ADD MAINTENANCE DPR</a>
                              </span>
                              <?php
                                 $review=mysqli_query($con,"SELECT COUNT(DISTINCT p.dpr_id) AS rvnt,v.* FROM main_dpr_admin_review p LEFT JOIN main_dpr v ON p.dpr_id=v.id WHERE v.created_by='".$_SESSION['ERP_SESS_ID']."' AND p.userID='admin' AND v.status='2' AND p.read_status='0' ");
                                 
                                 
                                 
                                 $result_review_count = $review->fetch_object();
                                 
                                 if ($result_review_count->rvnt>0 && $result_review_count->by_Approve_ID=='') 
                                 
                                 {
                                 
                                   ?>
                              <button class="btn btn-primary" type="submit" name="review_dpr_admin" >Review<span class="badge" style="background: red;margin-left: 5px;"><?php echo $result_review_count->rvnt; ?></span></button>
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
                                       <th>#</th>
                                       <th>DPR By</th>
                                       <th>DPR Date</th>
                                       <th>Project</th>
                                       <th>Subproject</th>
                                       <th>DPR Submitted On</th>
                                       <th>Status</th>
                                       <th>User IP</th>
                                       <th>Approver IP</th>
                                       <th>Actions</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       // Pagination
                                         $query = mysqli_query($con, "SELECT COUNT(*) as `num`, a.*,b.sname,c.distname,d.blockname,e.gpname,f.villagename,g.fullname,h.pname,i.spname FROM `main_dpr` a, `prj_state` b, `prj_district` c, `prj_block` d, `prj_gpanchayat` e, `prj_village` f, `mstr_emp` g ,`prj_project` h,`prj_subproject` i WHERE a.`sid`= b.`id` AND a.`did`= c.`id` AND a.`bid`= d.`id` AND a.`gid`= e.`id` AND a.`vid`= f.`id` AND a.`created_by`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id` $cond ORDER BY a.`id` DESC");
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
                                                     $result = mysqli_query($con, "SELECT pdate,created_by,projectID,subprojectID,created_on,status,id,ip_address,user_ip_address FROM `main_dpr`  WHERE status='0' AND $cond2  GROUP BY pdate, created_by ORDER BY pdate  limit $start,$limit");
                                                   }
                                                 elseif (isset($_POST['review_dpr_admin'])) 
                                       
                                                   {
                                       
                                                        $result=mysqli_query($con,"SELECT DISTINCT p.pdate,p.created_by,p.projectID,p.subprojectID,p.created_on,p.status,p.id,v.dpr_id,p.ip_address,p.user_ip_address FROM main_dpr p LEFT JOIN main_dpr_admin_review v ON p.id=v.dpr_id WHERE  v.read_status='0' AND v.userID='user' AND p.status='2' GROUP BY p.pdate , p.created_by ORDER BY p.pdate DESC limit $start,$limit");
                                       
                                                   }
                                       
                                                        else
                                       
                                                   {
                                                   $result = mysqli_query($con, "SELECT pdate,created_by,projectID,subprojectID,created_on,status,id,ip_address,user_ip_address FROM `main_dpr`  WHERE status='0' GROUP BY pdate , created_by ORDER BY pdate DESC limit $start,$limit");
                                       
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
                                       
                                                $ldate = date("Y-m-d", strtotime($fetch->pdate)); 
                                       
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
                                       <td><?php echo $ldate = date("Y-m-d", strtotime($fetch->pdate));?></td>
                                       <td>
                                          <?php
                                             $dpr_prj = mysqli_query($con, "SELECT pname FROM `prj_project`  WHERE id='".$fetch->projectID."' ");
                                             
                                             $fetch_dpr=mysqli_fetch_object($dpr_prj);
                                             
                                             echo $fetch_dpr->pname;
                                             
                                             ?> 
                                       </td>
                                       <td>
                                          <?php
                                             $dpr_sprj = mysqli_query($con, "SELECT spname FROM `prj_subproject`  WHERE id='".$fetch->subprojectID."' ");
                                             
                                             $fetch_dprs=mysqli_fetch_object($dpr_sprj);
                                             
                                             echo $fetch_dprs->spname;
                                             
                                             ?> 
                                       </td>
                                       <!--  -->
                                       <td><?php echo $date = date("Y-m-d", strtotime($fetch->created_on));  ?></td>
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
                                        <td><?php echo $fetch->user_ip_address; ?></td>
                                      <td>
                                          <?php if($fetch->ip_address != '') {
                                              echo $fetch->ip_address;
                                          } elseif($fetch->status!=1) {
                                          echo '<span style="color: red;">Not Approved Yet</span>';
                                      } ?>
                                      </td>

                                       <td>
                                          <?php if($_GET['searchdpr']){?>
                                          <a href="dpr_approve.php?id=<?php echo $fetch->id; ?>&pdate=<?php echo $fetch->pdate;?>&created_by=<?php echo $fetch->created_by;?>&searchdpr=SUBMIT">
                                             <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                          </a>
                                          <?php } else{ ?>
                                          <a href="dpr_approve.php?id=<?php echo $fetch->id; ?>&pdate=<?php echo $fetch->pdate;?>&created_by=<?php echo $fetch->created_by;?>">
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
                                 
                                 if(!isset($_GET['dprsearch']))
                                 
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
