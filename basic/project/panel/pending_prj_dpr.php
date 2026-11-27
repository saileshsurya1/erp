<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
   include_once('../../workflownotif.php'); 
   require_once('../../new_header.php');
?>
<title>All DPR : Suryam Group</title>
<style>
    .btn-custom {
        background-color: #681813e8; /* Change to a better color */
        color: white; /* White text color */
        border: none; /* Remove border */
        padding: 5px 10px; /* Smaller padding for a smaller button */
        text-align: center; /* Center text */
        text-decoration: none; /* Remove underline */
        display: inline-block; /* Inline-block display */
        font-size: 14px; /* Adjust font size to be smaller */
        margin: 4px 2px; /* Adjust margin */
        cursor: pointer; /* Pointer cursor on hover */
        border-radius: 5px; /* Slightly rounded corners */
        transition: background-color 0.3s ease; /* Smooth transition */
    }

    .btn-custom:hover {
        background-color: #803732d1; /* Darker blue on hover */
        color: white; /* Ensure text color remains white */
    }
    .btn-warningdemo {
        background-color: #681813e8; /* Change to a better color */
        color: white; /* White text color */
        border: none; /* Remove border */
        padding: 5px 10px; /* Smaller padding for a smaller button */
        text-align: center; /* Center text */
        text-decoration: none; /* Remove underline */
        display: inline-block; /* Inline-block display */
        font-size: 14px; /* Adjust font size to be smaller */
        margin: 4px 2px; /* Adjust margin */
        cursor: pointer; /* Pointer cursor on hover */
        border-radius: 5px; /* Slightly rounded corners */
        transition: background-color 0.3s ease; /* Smooth transition */
    }

    .btn-warningdemo:hover {
        background-color: #803732d1; /* Darker blue on hover */
    }
    .btn-customreview {
        background-color: #3b3da8; /* Better color */
        color: white; /* White text color */
        border: none; /* Remove border */
        padding: 5px 10px; /* Smaller padding for a smaller button */
        text-align: center; /* Center text */
        text-decoration: none; /* Remove underline */
        display: inline-block; /* Inline-block display */
        font-size: 14px; /* Adjust font size to be smaller */
        margin: 4px 2px; /* Adjust margin */
        cursor: pointer; /* Pointer cursor on hover */
        border-radius: 5px; /* Slightly rounded corners */
        transition: background-color 0.3s ease; /* Smooth transition */
    }

    .btn-customreview:hover {
        background-color: #1f1f4b; /* Slightly darker blue on hover */
        color: white; /* Ensure text color remains white */
    }
    .btn-customreview2nd {
            background-color: #af775d; /* Green background color */
            color: white; /* White text color */
            border: none; /* Remove border */
            padding: 5px 10px; /* Smaller padding for a smaller button */
            text-align: center; /* Center text */
            text-decoration: none; /* Remove underline */
            display: inline-block; /* Inline-block display */
            font-size: 14px; /* Adjust font size to be smaller */
            margin: 4px 2px; /* Adjust margin */
            cursor: pointer; /* Pointer cursor on hover */
            border-radius: 5px; /* Slightly rounded corners */
            transition: background-color 0.3s ease; /* Smooth transition */
        }

        .btn-customreview2nd:hover {
            background-color: #844223; /* Darker green on hover */
            color: white;
            /* The text color remains white since it is set in the main class */
        }
.btn-primary1st {
            background-color: #b18014ba; /* Green background color */
            color: white; /* White text color */
            border: none; /* Remove border */
            padding: 5px 10px; /* Smaller padding for a smaller button */
            text-align: center; /* Center text */
            text-decoration: none; /* Remove underline */
            display: inline-block; /* Inline-block display */
            font-size: 14px; /* Adjust font size to be smaller */
            margin: 4px 2px; /* Adjust margin */
            cursor: pointer; /* Pointer cursor on hover */
            border-radius: 5px; /* Slightly rounded corners */
            transition: background-color 0.3s ease; /* Smooth transition */
        }

       .btn-primary1st:hover {
            background-color: #ebae27d1; /* Darker green on hover */
            color: white;
            /* The text color remains white since it is set in the main class */
        }
</style>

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
   
     $get_adminvalue=$_SESSION['ERP_SESS_ID'];
   
   }
   
   if (($afmstrdata->loc_type=="project"))
   
   {
   
     $user=$_SESSION['ERP_SESS_ID'];
   
   }
   
   ?>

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
                  <!-- Body Starts Here -->
                      <?php
                      $cond='';
               
               $cond2='';
               
               $search ='';
               
               if($_REQUEST['empid'] AND $_REQUEST['from_date']=='' and $_REQUEST['to_date']==''){
               
                       $empid=$_REQUEST['empid'];
               
                       $cond="AND a.created_by='$empid' ";
               
                       $cond2="r.created_by='$empid' ";
               
                       $search='&empid='.$empid.'&searchdpr='.SUBMIT; 
                }
                if($_REQUEST['prjid'] AND $_REQUEST['from_date']=='' and $_REQUEST['to_date']==''){
               
                       $prjid=$_REQUEST['prjid'];
               
                       $cond="AND a.`projectID`='$prjid' ";
               
                       $cond2="r.projectID='$prjid' ";
               
                       $search='&prjid='.$prjid.'&searchdpr='.SUBMIT; 
               
                }
               if($_REQUEST['empid']!='' AND $_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')
               
               {
               $empid=$_REQUEST['empid'];
                    $start_date=$_REQUEST['from_date'];
               
                    $end_date=$_REQUEST['to_date'];
               
                   $cond.="AND a.created_by='$empid'  and DATE(a.`dpr_date`) between '$start_date' and '$end_date' ";
               
                   $cond2.="r.created_by='$empid' AND DATE(r.`dpr_date`) between '$start_date' and '$end_date' "; 
               
                   $search.=' &from_date='.$start_date.'&to_date='.$end_date.'&searchdpr='.SUBMIT;
               
               }
             if($_REQUEST['prjid']!='' AND $_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')
               
               {
                  $prjid=$_REQUEST['prjid'];
               
                    $start_date=$_REQUEST['from_date'];
               
                    $end_date=$_REQUEST['to_date'];
               
                   $cond.="AND a.projectID='$prjid' and DATE(a.`dpr_date`) between '$start_date' and '$end_date' ";
               
                   $cond2.="r.projectID='$prjid' AND DATE(r.`dpr_date`) between '$start_date' and '$end_date' "; 
               
                   $search.='&empid='.$empid.'&prjid='.$prjid.' &from_date='.$start_date.'&to_date='.$end_date.'&searchdpr='.SUBMIT;
               
               }
                if($_REQUEST['empid']!='' AND $_REQUEST['prjid']!='' AND $_REQUEST['from_date']=='' and $_REQUEST['to_date']=='')
               
               {
               $empid=$_REQUEST['empid'];
               $prjid=$_REQUEST['prjid'];
                   
                $cond="AND a.created_by='$empid' AND a.`projectID`='$prjid' ";
               
                       $cond2="r.created_by='$empid' AND r.projectID='$prjid' ";
               
                       $search='&empid='.$empid.'&prjid='.$prjid.'&searchdpr='.SUBMIT; 
               
               }
               if($_REQUEST['empid']!='' AND $_REQUEST['prjid']!='' AND $_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')
               
               {
               $empid=$_REQUEST['empid'];
               $prjid=$_REQUEST['prjid'];
                $start_date=$_REQUEST['from_date'];
               
                    $end_date=$_REQUEST['to_date'];    
                $cond="AND a.created_by='$empid' AND a.`projectID`='$prjid ' and DATE(a.`dpr_date`) between '$start_date' and '$end_date' ";
               
                       $cond2="r.created_by='$empid' AND r.projectID='$prjid' AND DATE(r.`dpr_date`) between '$start_date' and '$end_date' ";
               
                       $search='&empid='.$empid.'&prjid='.$prjid.' &from_date='.$start_date.'&to_date='.$end_date.'&searchdpr='.SUBMIT; 
               
               }
               
               if($_REQUEST['from_date']!='' and $_REQUEST['to_date']!='' AND $_REQUEST['empid']=='' AND $_REQUEST['prjid']=='')
               
               {
               
                    $start_date=$_REQUEST['from_date'];
               
                    $end_date=$_REQUEST['to_date'];
               
                   $cond.=" and DATE(a.`dpr_date`) between '$start_date' and '$end_date' ";
               
                   $cond2.=" DATE(r.`dpr_date`) between '$start_date' and '$end_date' "; 
               
                   $search.=' &from_date='.$start_date.'&to_date='.$end_date.'&searchdpr='.SUBMIT;
               
               }
                    ?>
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
                              <!-- //Manipulate Block END -->
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="prjid">Project Name</label>  
                              <select name="prjid" id="prjid" class="form-control select2">
                                 <option selected value="">Select Project</option>
                                 <?php
                                    $eqs = "SELECT id,pname FROM prj_project WHERE status='1'";
                                    
                                    $efqs=mysqli_query($con,$eqs); 
                                    
                                    while ($egqs = mysqli_fetch_object($efqs))
                                    
                                            { 
                                    
                                                $select='';
                                    
                                                if($egqs->id==$_REQUEST['prjid']){
                                    
                                                    $select='selected';
                                    
                                                }
                                    
                                        echo '<option value="'. $egqs->id . '"'.$select.'>' . $egqs->pname .'</option>';
                                    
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
                        <?php if(isset($_GET['empid']) || isset($_GET['prjid'])){ // Show Only if Search Action Performed ?>
                        <button onClick='javascript:location.href="view_prj_dpr.php"' class="btn btn-info btn-md mt-4 mb-1"><i class="fa-duotone fa-arrows-rotate"></i></button>
                        <?php } ?>
                     </div>  
                  </div>
                  <div class="clearfix"></div>
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <form method="post">
                              <?php 
                                 if(($_SESSION['ERP_SESS_ID']==$get_adminvalue)) 
                                 
                                 {
                                 
                                   ?>
                              <span>
                              <a href="view_prj_dpr.php" class="btn btn-success"  >ALL<span class="badge" style="background: red;margin-left: 5px;"></span></a>
                              </span>
                              <?php 
                                   $data_forpm = mysqli_query($con, "SELECT d.`fullname`, p.`project_manager` as pmID,r.* FROM `mstr_emp` d, `prj_project` a, `prj_subproject` c ,`prj_manpower` p, `prj_order` q,`prj_dpr` r , prj_order_details s WHERE  s.unique_id = q.unique_id AND p.`prj_id` = q.`id`  AND p.`project_manager` = d.`id` AND q.`project_name` = a.`id` AND p.`project_manager`='".$_SESSION['ERP_SESS_ID']."' AND a.`id`=r.`projectID` AND c.id=r.`subprojectID` AND c.id = s.sp_name AND r.`status`='0' GROUP BY r.`created_by`,r.`dpr_date`,p.`project_manager`");
                              $get_pm_data = array();
                              while ($rows_pmdata = mysqli_fetch_object($data_forpm)) {
                                  $get_pm_data[] = $rows_pmdata->pmID;
                              }    
                           //$pending_count=mysqli_query($con,"SELECT * FROM prj_dpr  WHERE  status='0' GROUP BY dpr_date,created_by");
                           
                             $pending_count_adminpm =mysqli_num_rows($data_forpm);
                                 if($pending_count_adminpm>0){
                                     ?>
                                     <a href="pending_prj_dpr.php" class="btn btn-primary1st">Pending For 1st Stage Approval
                                  <span class="badge custom-primary1st" style="background: red;margin-left: 5px;"><?php echo $pending_count_adminpm; ?></span>
                              </a>
                              <!-- <button class="btn btn-primary" type="submit" name="pending_dpr" >Pending For 1st Stage Approval<span class="badge" style="background: red;margin-left: 5px;"><?php echo $pending_count_adminpm; ?></span></button>  -->
                              <?php 
                           }


                                 $review_count=mysqli_query($con,"SELECT 
                                                                    COUNT(DISTINCT v.dpr_id) AS rvnt,
                                                                    d.fullname, 
                                                                    p.project_manager AS pmID,
                                                                    y.report_submit_by, 
                                                                    y.created_on AS crton, 
                                                                    y.id AS yid
                                                                FROM 
                                                                    prj_dpr r
                                                                LEFT JOIN 
                                                                    prj_dpr_admin_review v ON r.id = v.dpr_id
                                                                LEFT JOIN 
                                                                    prj_dpr_work y ON y.report_submit_by = r.created_by AND r.id = y.last_dpr_id
                                                                INNER JOIN 
                                                                    prj_order q ON r.projectID = q.project_name
                                                                INNER JOIN 
                                                                    prj_order_details s ON q.unique_id = s.unique_id AND r.subprojectID = s.sp_name
                                                                INNER JOIN 
                                                                    prj_manpower p ON p.prj_id = q.id
                                                                INNER JOIN 
                                                                    mstr_emp d ON p.project_manager = d.id
                                                                WHERE 
                                                                    p.project_manager = '".$_SESSION['ERP_SESS_ID']."'
                                                                    AND r.status = '2'
                                                                    AND v.read_status = '0'
                                                                    AND v.userID = 'user'
                                                                GROUP BY 
                                                                    r.dpr_date, 
                                                                    p.project_manager, 
                                                                    d.fullname, 
                                                                    y.report_submit_by, 
                                                                    y.created_on, 
                                                                    y.id
                                                                ORDER BY 
                                                                    r.dpr_date DESC
                                                                ");

                                 $review_count_admin = $review_count->fetch_object();
                                 
                                 if ($review_count_admin->rvnt>0) 
                                 
                                 {
                                 
                                   ?>
                              <button class="btn btn-customreview" type="submit" name="review_dpr_admin" class="btn btn-customreview" >Review<span class="badge custom-badgereview" style="background: red;margin-left: 5px;"><?php echo $review_count_admin->rvnt; ?></span></button>
                              <?php
                                 }
                                 
                                 } 
                                  if(($_SESSION['ERP_SESS_ID']==$user)) 
                                 
                                 {
                                 
                                   ?>
                              <span>
                              <a href="view_prj_dpr.php" class="btn btn-success"  >ALL<span class="badge" style="background: red;margin-left: 5px;"></span></a>
                              </span>
                              <?php 
                        $data_forpm = mysqli_query($con, "SELECT d.`fullname`, p.`project_manager` as pmID,r.* FROM `mstr_emp` d, `prj_project` a, `prj_subproject` c ,`prj_manpower` p, `prj_order` q,`prj_dpr` r , prj_order_details s WHERE  s.unique_id = q.unique_id AND p.`prj_id` = q.`id`  AND p.`project_manager` = d.`id` AND q.`project_name` = a.`id` AND p.`project_manager`='".$_SESSION['ERP_SESS_ID']."' AND a.`id`=r.`projectID` AND c.id=r.`subprojectID` AND c.id = s.sp_name AND r.`status`='0' GROUP BY r.`created_by`,r.`dpr_date`,p.`project_manager`");
                              $get_pm_data = array();
                              while ($rows_pmdata = mysqli_fetch_object($data_forpm)) {
                                  $get_pm_data[] = $rows_pmdata->pmID;
                              }    
                           //$pending_count=mysqli_query($con,"SELECT * FROM prj_dpr  WHERE  status='0' GROUP BY dpr_date,created_by");
                           
                             $pending_count_adminpm =mysqli_num_rows($data_forpm);
                                 if($pending_count_adminpm>0){
                                     ?>
                                     <button class="btn btn-primary1st" type="submit" name="pending_dpr">Pending For 1st Stage
                                       <span class="badge custom-primary1st" style="background: red;margin-left: 5px;"><?php echo $pending_count_adminpm; ?></span>
                                    </button>
                              <?php 
                           } 
                                 $review_count=mysqli_query($con,"SELECT 
                                                                    COUNT(DISTINCT v.dpr_id) AS rvnt,
                                                                    d.fullname, 
                                                                    p.project_manager AS pmID,
                                                                    y.report_submit_by, 
                                                                    y.created_on AS crton, 
                                                                    y.id AS yid
                                                                FROM 
                                                                    prj_dpr r
                                                                LEFT JOIN 
                                                                    prj_dpr_admin_review v ON r.id = v.dpr_id
                                                                LEFT JOIN 
                                                                    prj_dpr_work y ON y.report_submit_by = r.created_by AND r.id = y.last_dpr_id
                                                                INNER JOIN 
                                                                    prj_order q ON r.projectID = q.project_name
                                                                INNER JOIN 
                                                                    prj_order_details s ON q.unique_id = s.unique_id AND r.subprojectID = s.sp_name
                                                                INNER JOIN 
                                                                    prj_manpower p ON p.prj_id = q.id
                                                                INNER JOIN 
                                                                    mstr_emp d ON p.project_manager = d.id
                                                                WHERE 
                                                                    p.project_manager = '".$_SESSION['ERP_SESS_ID']."'
                                                                    AND r.status = '2'
                                                                    AND v.read_status = '0'
                                                                    AND v.userID = 'user'
                                                                GROUP BY 
                                                                    r.dpr_date, 
                                                                    p.project_manager, 
                                                                    d.fullname, 
                                                                    y.report_submit_by, 
                                                                    y.created_on, 
                                                                    y.id
                                                                ORDER BY 
                                                                    r.dpr_date DESC
                                                                ");

                                 $review_count_admin = $review_count->fetch_object();
                                 
                                 if ($review_count_admin->rvnt>0) 
                                 
                                 {
                                 
                                   ?>
                              <button class="btn btn-customreview" type="submit" name="review_dpr_admin" >Review<span class="badge custom-badgereview" style="background: red;margin-left: 5px;"><?php echo $review_count_admin->rvnt; ?></span></button>
                              <?php
                                 }
                                 
                                 } 
                                 
                                 
                                 if(($_SESSION['ERP_SESS_ID']==$get_adminvalue) OR ($_SESSION['ERP_SESS_ID']==$user)) 
                                 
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
                              <a class="btn btn-warningdemo" href="prj_dpr_excel.php?fd=<?=$formdate?>&td=<?=$todate?>">Download</a>
                              <?php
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
                                       <th>DPR Ref No</th>
                                       <th>DPR By</th>
                                       <th>DPR Date</th>
                                       <th>Project</th>
                                       <th>Subproject</th>
                                       <th>Having Work </th>
                                       <th>DPR Submitted On</th>                                       
                                       <th>User IP</th>
                                       <th>Approver IP</th>
                                       <th>Status</th>
                                       <th>Status With</th>
                                       
                                       <th>Actions</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       // Pagination
                                       
                                       
                                       
                                         $query = mysqli_query($con, "SELECT COUNT(*) as `num`, a.*,g.fullname,h.pname,i.spname FROM `prj_dpr` a, `mstr_emp` g ,`prj_project` h,`prj_subproject` i WHERE  a.`created_by`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id`  $cond ORDER BY a.`id` DESC");
                                       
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
                                       $result = mysqli_query($con, "SELECT 
                                                                    p.`project_manager` AS pmID,r.by_Approve_ID,r.by_Approve_ID_1ststg,
                                                                                       r.id,r.dpr_date,r.projectID,r.subprojectID,r.created_by,r.status,r.dpr_value,r.created_on, 
                                                                                       y.report_submit_by, 
                                                                                       y.created_on AS crton, 
                                                                                       y.id AS yid,y.having_wu,r.ip_address,r.ip_address_2ndstg,r.ip_address_1ststg 
                                                                FROM 
                                                                    prj_dpr r
                                                                LEFT JOIN 
                                                                    prj_dpr_work y ON y.report_submit_by = r.created_by AND r.id = y.last_dpr_id
                                                                INNER JOIN 
                                                                    prj_order q ON r.projectID = q.project_name
                                                                INNER JOIN 
                                                                    prj_order_details s ON q.unique_id = s.unique_id AND r.subprojectID = s.sp_name
                                                                INNER JOIN 
                                                                    prj_manpower p ON p.prj_id = q.id
                                                                INNER JOIN 
                                                                    mstr_emp d ON p.project_manager = d.id AND 
                                                               p.`project_manager` = '".$_SESSION['ERP_SESS_ID']."' 
                                                                                       AND r.status = '0' 
                                                                                       AND r.id IN (
                                                                                         SELECT 
                                                                                           MAX(id) 
                                                                                         FROM 
                                                                                           prj_dpr 
                                                                                         GROUP BY 
                                                                                           dpr_date, 
                                                                                           created_by
                                                                                       ) AND ($cond2)
                                                                GROUP BY 
                                                                                       r.id 
                                                                                     ORDER BY 
                                                                                       r.dpr_date DESC limit $start,$limit");
                                                   }
                                       
                                                    elseif (isset($_POST['review_dpr_admin'])) 
                                       
                                                   {
                                       $result=mysqli_query($con,"SELECT 
                                                                pm.project_manager AS pmID,x.by_Approve_ID,x.by_Approve_ID_1ststg,
                                                                x.id,x.dpr_date,x.projectID,x.subprojectID,x.created_by,x.status,x.dpr_value,x.created_on, 
                                                                y.report_submit_by, 
                                                                y.created_on AS crton, 
                                                                y.id AS yid,
                                                                v.dpr_id,
                                                                v.read_status,y.having_wu,x.ip_address,x.ip_address_2ndstg,x.ip_address_1ststg
                                                            FROM 
                                                                prj_manpower pm 
                                                            INNER JOIN 
                                                                prj_order q ON pm.prj_id = q.id 
                                                            INNER JOIN 
                                                                prj_dpr x ON q.project_name = x.projectID 
                                                            INNER JOIN 
                                                                prj_order_details s ON q.unique_id = s.unique_id AND x.subprojectID = s.sp_name
                                                            LEFT JOIN 
                                                                prj_dpr_work y ON y.report_submit_by = x.created_by AND x.id = y.last_dpr_id 
                                                            LEFT JOIN 
                                                                prj_dpr_admin_review v ON x.id = v.dpr_id
                                                            WHERE 
                                                                pm.project_manager = '".$_SESSION['ERP_SESS_ID']."' 
                                                                AND x.status='2' 
                                                                AND (v.read_status = '0' AND v.userID = 'user')
                                                                AND x.id IN (
                                                                    SELECT 
                                                                        MAX(id) 
                                                                    FROM 
                                                                        prj_dpr 
                                                                    GROUP BY 
                                                                        dpr_date, 
                                                                        created_by
                                                                )
                                                            GROUP BY 
                                                                x.id 
                                                            ORDER BY 
                                                                x.dpr_date DESC limit $start,$limit");            }
                                       
                                                   else{
                                       
                                                     $result = mysqli_query($con, "SELECT 
                                                                    p.`project_manager` AS pmID,r.by_Approve_ID,r.by_Approve_ID_1ststg,
                                                                                       r.id,r.dpr_date,r.projectID,r.subprojectID,r.created_by,r.status,r.dpr_value,r.created_on, 
                                                                                       y.report_submit_by, 
                                                                                       y.created_on AS crton, 
                                                                                       y.id AS yid,y.having_wu,r.ip_address,r.ip_address_2ndstg,r.ip_address_1ststg 
                                                                FROM 
                                                                    prj_dpr r
                                                                LEFT JOIN 
                                                                    prj_dpr_work y ON y.report_submit_by = r.created_by AND r.id = y.last_dpr_id
                                                                INNER JOIN 
                                                                    prj_order q ON r.projectID = q.project_name
                                                                INNER JOIN 
                                                                    prj_order_details s ON q.unique_id = s.unique_id AND r.subprojectID = s.sp_name
                                                                INNER JOIN 
                                                                    prj_manpower p ON p.prj_id = q.id
                                                                INNER JOIN 
                                                                    mstr_emp d ON p.project_manager = d.id AND 
                                                               p.`project_manager` = '".$_SESSION['ERP_SESS_ID']."' 
                                                                                       AND r.status = '0' 
                                                                                       AND r.id IN (
                                                                                         SELECT 
                                                                                           MAX(id) 
                                                                                         FROM 
                                                                                           prj_dpr 
                                                                                         GROUP BY 
                                                                                           dpr_date, 
                                                                                           created_by
                                                                                       )
                                                                GROUP BY 
                                                                                       r.id 
                                                                                     ORDER BY 
                                                                                       r.dpr_date DESC limit $start,$limit");
                                       
                                                   }
                                                                              
                                                   }

                                               if ($_SESSION['ERP_SESS_ID']==$user) 
                                       
                                                   {
                                       
                                                        if (isset($_REQUEST['searchdpr'])) 
                                       
                                                   {
                                       $result = mysqli_query($con, "SELECT 
                                                                    p.`project_manager` AS pmID,r.by_Approve_ID,r.by_Approve_ID_1ststg,
                                                                                       r.id,r.dpr_date,r.projectID,r.subprojectID,r.created_by,r.status,r.dpr_value,r.created_on, 
                                                                                       y.report_submit_by, 
                                                                                       y.created_on AS crton, 
                                                                                       y.id AS yid,y.having_wu,r.ip_address,r.ip_address_2ndstg,r.ip_address_1ststg
                                                                FROM 
                                                                    prj_dpr r
                                                                LEFT JOIN 
                                                                    prj_dpr_work y ON y.report_submit_by = r.created_by AND r.id = y.last_dpr_id
                                                                INNER JOIN 
                                                                    prj_order q ON r.projectID = q.project_name
                                                                INNER JOIN 
                                                                    prj_order_details s ON q.unique_id = s.unique_id AND r.subprojectID = s.sp_name
                                                                INNER JOIN 
                                                                    prj_manpower p ON p.prj_id = q.id
                                                                INNER JOIN 
                                                                    mstr_emp d ON p.project_manager = d.id AND 
                                                               p.`project_manager` = '".$_SESSION['ERP_SESS_ID']."' 
                                                                                       AND r.status = '0' 
                                                                                       AND r.id IN (
                                                                                         SELECT 
                                                                                           MAX(id) 
                                                                                         FROM 
                                                                                           prj_dpr 
                                                                                         GROUP BY 
                                                                                           dpr_date, 
                                                                                           created_by
                                                                                       ) AND ($cond2)
                                                                GROUP BY 
                                                                                       r.id 
                                                                                     ORDER BY 
                                                                                       r.dpr_date DESC limit $start,$limit");
                                       
                                                    
                                       
                                                   }
                                       
                                                    elseif (isset($_POST['review_dpr_admin'])) 
                                       
                                                   {
                                       $result=mysqli_query($con,"SELECT 
                                                                pm.project_manager AS pmID,x.by_Approve_ID,x.by_Approve_ID_1ststg,
                                                                x.id,x.dpr_date,x.projectID,x.subprojectID,x.created_by,x.status,x.dpr_value,x.created_on, 
                                                                y.report_submit_by, 
                                                                y.created_on AS crton, 
                                                                y.id AS yid,
                                                                v.dpr_id,
                                                                v.read_status,y.having_wu,x.ip_address,x.ip_address_2ndstg,x.ip_address_1ststg
                                                            FROM 
                                                                prj_manpower pm 
                                                            INNER JOIN 
                                                                prj_order q ON pm.prj_id = q.id 
                                                            INNER JOIN 
                                                                prj_dpr x ON q.project_name = x.projectID 
                                                            INNER JOIN 
                                                                prj_order_details s ON q.unique_id = s.unique_id AND x.subprojectID = s.sp_name
                                                            LEFT JOIN 
                                                                prj_dpr_work y ON y.report_submit_by = x.created_by AND x.id = y.last_dpr_id 
                                                            LEFT JOIN 
                                                                prj_dpr_admin_review v ON x.id = v.dpr_id
                                                            WHERE 
                                                                pm.project_manager = '".$_SESSION['ERP_SESS_ID']."' 
                                                                AND x.status='2' 
                                                                AND (v.read_status = '0' AND v.userID = 'user')
                                                                AND x.id IN (
                                                                    SELECT 
                                                                        MAX(id) 
                                                                    FROM 
                                                                        prj_dpr 
                                                                    GROUP BY 
                                                                        dpr_date, 
                                                                        created_by
                                                                )
                                                            GROUP BY 
                                                                x.id 
                                                            ORDER BY 
                                                                x.dpr_date DESC limit $start,$limit");            }
                                        elseif (isset($_POST['pending_dpr'])) 
                                       
                                                   {
                                                      $result = mysqli_query($con, "SELECT 
                                                                    p.`project_manager` AS pmID,r.by_Approve_ID,r.by_Approve_ID_1ststg,
                                                                                       r.id,r.dpr_date,r.projectID,r.subprojectID,r.created_by,r.status,r.dpr_value,r.created_on, 
                                                                                       y.report_submit_by, 
                                                                                       y.created_on AS crton, 
                                                                                       y.id AS yid,y.having_wu,r.ip_address,r.ip_address_2ndstg,r.ip_address_1ststg 
                                                                FROM 
                                                                    prj_dpr r
                                                                LEFT JOIN 
                                                                    prj_dpr_work y ON y.report_submit_by = r.created_by AND r.id = y.last_dpr_id
                                                                INNER JOIN 
                                                                    prj_order q ON r.projectID = q.project_name
                                                                INNER JOIN 
                                                                    prj_order_details s ON q.unique_id = s.unique_id AND r.subprojectID = s.sp_name
                                                                INNER JOIN 
                                                                    prj_manpower p ON p.prj_id = q.id
                                                                INNER JOIN 
                                                                    mstr_emp d ON p.project_manager = d.id AND 
                                                               p.`project_manager` = '".$_SESSION['ERP_SESS_ID']."' 
                                                                                       AND r.status = '0' 
                                                                                       AND r.id IN (
                                                                                         SELECT 
                                                                                           MAX(id) 
                                                                                         FROM 
                                                                                           prj_dpr 
                                                                                         GROUP BY 
                                                                                           dpr_date, 
                                                                                           created_by
                                                                                       )
                                                                GROUP BY 
                                                                                       r.id 
                                                                                     ORDER BY 
                                                                                       r.dpr_date DESC limit $start,$limit");
                                                   }
                                                   else{
                                       
                                                     $result = mysqli_query($con, "SELECT 
                                                                    p.`project_manager` AS pmID,r.by_Approve_ID,r.by_Approve_ID_1ststg,
                                                                                       r.id,r.dpr_date,r.projectID,r.subprojectID,r.created_by,r.status,r.dpr_value,r.created_on, 
                                                                                       y.report_submit_by, 
                                                                                       y.created_on AS crton, 
                                                                                       y.id AS yid,y.having_wu,r.ip_address,r.ip_address_2ndstg,r.ip_address_1ststg 
                                                                FROM 
                                                                    prj_dpr r
                                                                LEFT JOIN 
                                                                    prj_dpr_work y ON y.report_submit_by = r.created_by AND r.id = y.last_dpr_id
                                                                INNER JOIN 
                                                                    prj_order q ON r.projectID = q.project_name
                                                                INNER JOIN 
                                                                    prj_order_details s ON q.unique_id = s.unique_id AND r.subprojectID = s.sp_name
                                                                INNER JOIN 
                                                                    prj_manpower p ON p.prj_id = q.id
                                                                INNER JOIN 
                                                                    mstr_emp d ON p.project_manager = d.id AND 
                                                               p.`project_manager` = '".$_SESSION['ERP_SESS_ID']."' 
                                                                                       AND r.id IN (
                                                                                         SELECT 
                                                                                           MAX(id) 
                                                                                         FROM 
                                                                                           prj_dpr 
                                                                                         GROUP BY 
                                                                                           dpr_date, 
                                                                                           created_by
                                                                                       )
                                                                GROUP BY 
                                                                                       r.id 
                                                                                     ORDER BY 
                                                                                       r.dpr_date DESC limit $start,$limit");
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
                                       
                                       ?>
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo $fetch->id; ?></td>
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
                                             $project = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE `id`= '$fetch->projectID'");
                                             
                                             $fetch_prj = mysqli_fetch_object($project);
                                             
                                             echo $fetch_prj->pname;
                                             
                                             ?>
                                       </td>
                                       <td>
                                          <?php
                                             $sub_project = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE `id`= '$fetch->subprojectID'");
                                             
                                             $fetch_subprj = mysqli_fetch_object($sub_project);
                                             
                                             echo $fetch_subprj->spname;
                                             
                                             ?>
                                       </td>
                                        <td>
                                            <?php //echo $fetch->having_wu;
                                            echo $fetch->dpr_value;
                                            if ($fetch->dpr_value == 'YES' && $fetch->having_wu == 'Yes') {
                                                echo "(With Workupdate)";
                                            } elseif ($fetch->dpr_value == 'YES' && $fetch->having_wu == 'No') {
                                                echo "(Without Workupdate)";
                                            }
                                            ?>
                                        </td>
                                       <td><?php echo $date = date("Y-m-d", strtotime($fetch->created_on));  ?></td>
                                       <td><?php echo $fetch->ip_address; ?></td>
                                  <td>
                                    <?php if($fetch->ip_address_2ndstg != '') {
                                        echo $fetch->ip_address_2ndstg;
                                    } elseif($fetch->ip_address_1ststg!='') {
                                        echo $fetch->ip_address_1ststg;
                                } elseif($fetch->status!=1 && $fetch->status!=4 ) {
                                    echo '<span style="color: red;">Not Approved Yet</span>';
                                } ?>
                                </td>
                                       <td>
    <?php
        // Fetch the fullname for the 1st stage approval
        $dpr_1stby = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='".$fetch->by_Approve_ID_1ststg."'");
        $fetch_1stdpr_by = mysqli_fetch_object($dpr_1stby);
        // Fetch the fullname for the 2nd stage approval
        $dpr_2ndby = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='".$fetch->by_Approve_ID."'");
        $fetch_2nddpr_by = mysqli_fetch_object($dpr_2ndby);
        // Fetch project manager and fullname
        $get_pm_id = mysqli_query($con, " SELECT p.project_manager, d.fullname 
                                            FROM mstr_emp d
                                            JOIN prj_manpower p ON p.project_manager = d.id
                                            JOIN prj_order q ON p.prj_id = q.id
                                            JOIN prj_order_details s ON s.unique_id = q.unique_id
                                            JOIN prj_project a ON q.project_name = a.id
                                            JOIN prj_subproject c ON c.id = s.sp_name
                                            JOIN prj_dpr r ON a.id = r.projectID
                                            WHERE a.id = '$fetch->projectID'
                                            AND c.id = '$fetch->subprojectID'
                                            AND r.status = '0'
                                            GROUP BY r.created_by, r.dpr_date, p.project_manager, d.fullname
                                            ORDER BY r.id DESC
                                            LIMIT 1");
        $fetch_get_pm_id = mysqli_fetch_object($get_pm_id);

        // Display the status
        $status = '';
        if ($fetch->status == 0) {
            echo $status = "<h5 class='m-0'><span class='badgepending' style='--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;'>Pending</span></h5>";
        } elseif ($fetch->status == 1) {
            echo $status = "<h5 class='m-0'><span class='badgeapproved' style='--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;'>Approved</span></h5>";
        } elseif ($fetch->status == 2) {
            echo $status = "<h5 class='m-0'><span class='badgereview' style='--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;'>Review</span></h5>";
        } elseif ($fetch->status == 3) {
            echo $status = "<h5 class='m-0'><span class='badgecancelled' style='--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;'>Rejected</span></h5>";
        } elseif ($fetch->status == 4) {
            echo $status = "<h5 class='m-0'><span class='badgeapproved' style='--bg-clr: #b2715dad;--font-clr-white-rglr:#945436;'>1st Stage Approved</span></h5>";
        } elseif ($fetch->status == 5) {
            echo $status = "<h5 class='m-0'><span class='badgecancelled' style='--bg-clr: #c71f5d3d;--font-clr-white-rglr:#992c62d1;'>Rejected</span></h5>";
        }
    ?>
</td>
<td>
    <?php
        $status = '';
        if ($fetch->status == 0) {
            echo $status = "<p class='m-0'><span style='color:#cf8e09;'><b>Pending At " . $fetch_get_pm_id->fullname . "</b></span></p>";
        } elseif ($fetch->status == 1) {
            echo $status = "<p class='m-0'><span style='color:#419f0f;'><b>Final Approved By " . $fetch_2nddpr_by->fullname . "</b></span></p>";
        } elseif ($fetch->status == 2) {
            echo $status = "<p class='m-0'><span style='color:#696cff;'><b>Review</b></span></p>";
        } elseif ($fetch->status == 3) {
            echo $status = "<p class='m-0'><span style='color:#ed063ed6;'><b>Rejected By " . $fetch_2nddpr_by->fullname . "</b></span></p>";
        } elseif ($fetch->status == 4) {
            echo $status = "<p class='m-0'><span style='color:#945436;'><b>Pending At Project Team</b></span></p>";
        } elseif ($fetch->status == 5) {
            echo $status = "<p class='m-0'><span style='color:#992c62d1;'><b>1st Stage Rejected By " . $fetch_1stdpr_by->fullname . "</b></span></p>";
        }
    ?>
</td>
                                       <td>
                                          <?php 
                                             if($_GET['searchdpr']){?>
                                             <a href="prj_dpr_approve.php?id=<?php echo $fetch->id; ?>&wrupid=<?php echo $fetch->yid; ?>&pdate=<?php echo $fetch->dpr_date; ?>&created_by=<?php echo $fetch->created_by; ?>&searchdpr=SUBMIT">
                                                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                             </a>
                                          <?php } elseif($fetch->yid){ ?>

                                          <a href="prj_dpr_approve.php?id=<?php echo $fetch->id; ?>&wrupid=<?php echo $fetch->yid; ?>&pdate=<?php echo $fetch->dpr_date; ?>&created_by=<?php echo $fetch->created_by; ?>">
                                             <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                          </a>
                                          <?php }else{ ?>
                                          <a href="prj_dpr_approve.php?id=<?php echo $fetch->id; ?>&pdate=<?php echo $fetch->dpr_date; ?>&created_by=<?php echo $fetch->created_by; ?>">
                                             <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                                          </a>
                                          <?php } ?>
                                       </td>
                                    </tr>
                                    <!-- view modal -->                  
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
         <?php require_once('../../new_footer.php'); ?>
      
      <script>
         // Initialize Select2 for the dropdowns
         $(document).ready(function() {
           $('.select2').select2();
         });
      </script>
