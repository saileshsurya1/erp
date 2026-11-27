<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); 

include_once('../../workflownotif.php');

?>



<?php

error_reporting(0);

$slid = $_SESSION['ERP_SESS_ID'];



$qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");



$res = mysqli_fetch_object($qry);

$m_ref = $res->mstr_ref_id;

if($m_ref == 0)

{

  $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$slid'");                                           

} 

else 

{

  $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id AND y.ref_id='$m_ref'");

}

$afmstrdata =mysqli_fetch_object($ftchmstrdata);

$get_adminvalue=$user='';

if (($afmstrdata->loc_type=="office"))

{

  $get_adminvalue=$_SESSION['ERP_SESS_ID'];

}

if (($afmstrdata->loc_type=="project"))

{

  $user=$_SESSION['ERP_SESS_ID'];

}





?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>RESCO DPR LIST : Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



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

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->

        

         <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

         <!-- Data tables-->

          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

        <!-- // -->

        

        <!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">

        <script src="../../js/bootstrap.min.js"></script>

        

        <link rel="shortcut icon" href="../../images/favicon.png" />

        <!--Clock-->

        <script src="../../js/clock.js" type="text/javascript"></script>

        <!--//Clock-->

        <script>

        $(document).ready(function() { 

          startclock ();

        })

        </script>



<style type="text/css">

  input[type="submit"]

  {

    /*margin: 10px 0;*/

    color: #fff;

    font-weight: bold;

    text-transform: uppercase;

  }



  b{

    color: #000;

    letter-spacing: 1px;

    font-size: 13px;

  }

  .project_detail>div

  {

    margin: 5px auto;

  }

  .project_detail h5

  {

    margin: 0 5px;

  }

  .project_detail

  {

    background: #d7d5d682;

  }

  .heading_detail_unit

  {

    background: #800000;

  }

  .project_detail, .heading_detail_unit, .detail_unit

  {

    margin: 10px auto;

  }

  .detail_unit>div

  {

   margin: 10px auto; 

  }

  .heading_detail_unit h4

  {

    font-size: 16px;

    font-weight: 500;

    letter-spacing: 1px;

    color: #fff;

  }

  .modal-header button

  {

    background: red;

    opacity: 1;

    padding: 5px;

    border-radius: 3px;

  }

</style>

        <script>

         function myPopup(myURL, title, myWidth, myHeight) {

            

            var left = (screen.width - myWidth) / 2;

            var top = (screen.height - myHeight) / 4;

            var myWindow = window.open(myURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + myWidth + ', height=' + myHeight + ', top=' + top + ', left=' + left);

         }

      </script>

    </head>

    <body>



        <div id="wrapper">



            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

               

               <?php require_once('../../header.php'); // include Header Portion ?>

               

               <?php require_once('../../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">

                <div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">RESCO DPR LIST</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

     <?php

        if(isset($_REQUEST['empid'])) // Show only if `search` is made

                        {

                            //Dynamic Search Section start

                            $cond='';

                            $cond2='';

                            $search ='';

                            if($_REQUEST['empid']){

                                    $empid=$_REQUEST['empid'];

                                    $cond="AND a.adminId='$empid' ";

                                    $cond2=" adminId='$empid' ";

                                    $search='&empid='.$empid.'&searchdpr='.SUBMIT; 

                             }

                            if($_REQUEST['from_date']!='' and $_REQUEST['to_date']!='')

                            {

                                 $start_date=$_REQUEST['from_date'];

                                 $end_date=$_REQUEST['to_date'];

                                $cond.=" and DATE(a.`rdate`) between '$start_date' and '$end_date' ";

                                $cond2.=" and DATE(`rdate`) between '$start_date' and '$end_date' "; 

                             

                                $search.=' &from_date='.$start_date.'&to_date='.$end_date.'&searchdpr='.SUBMIT;

                            }

                          }

                            ?>

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->



                    <div class="col-lg-12">

                      <form method="get">

                         <div class="col-lg-4">  

                       <div class="form-group">

                      <label for="empid">Employee Name</label>  

                        <select name="empid" id="empid" class="form-control" required>                  

                            <option selected value="">Select Employee</option>

                            

                             <?php

                                    $eq = "SELECT x.id as empID, y.fullname as name,x.department_id,x.location_id,z.loc_type,y.id FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='19' AND x.location_id =z.id AND z.loc_type='project' UNION (SELECT x.id as empID, x.emp_name as name,x.department_id,x.location_id,z.loc_type,y.id FROM hr_employee_service_register x, mstr_emp y,hr_location z  WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='19' AND x.location_id =z.id AND z.loc_type='project') ORDER By name ASC";

                                    $efq=mysqli_query($con,$eq); 



                                    while ($egq = mysqli_fetch_object($efq))

                                            { 

                                                $select='';

                                                if($egq->id==$_REQUEST['empid']){

                                                    $select='selected';

                                                }

                                        echo '<option value="'. $egq->id . '"'.$select.'>' . $egq->name .'</option>';

                                            }                                           

                                            ?>

                            

                                      

                                     </select>

                                     <!-- //Manipulate Block END -->

                                        </div>

                              </div>

                        <div class="col-lg-2">

                          <label>

                            From Date:

                            <input type="date" name="from_date" class="form-control" placeholder="From Date">

                          </label>

                        </div>

                        <div class="col-lg-2">

                          <label>

                            To Date:

                            <input type="date" name="to_date" class="form-control" placeholder="To Date">

                          </label>

                        </div>

                        <div class="col-lg-2">

                          <input type="submit" name="searchdpr" id="searchdpr" value="SUBMIT" class="btn btn-success mr-2" style="float: right; margin-right: 20px;">

                        </div>

                      </form>

                       <?php if(isset($_GET['searchdpr']))    { // Show Only if Search Action Performed ?>

                                <span style="float:left; padding-right:15px;">

                                <button onClick='javascript:location.href="resco_dpr_list.php"' class="btn btn-info btn-md">Refresh</button>

                                </span>

                            <?php } ?>

                    </div>    

                

                    <div class="col-lg-12">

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

                      $pending_count=mysqli_query($con,"SELECT * FROM resco_dpr  WHERE  status='0' GROUP BY rdate,adminId");

                      $pending_count_admin = mysqli_num_rows($pending_count);

                    ?>

                    <a href="pending_resco_dpr.php" class="btn btn-primary">Pending<span class="badge" style="background: red;margin-left: 5px;"><?php echo $pending_count_admin; ?></span></a>

                    <?php 

                      $review_count=mysqli_query($con,"SELECT COUNT(DISTINCT p.rescoid) AS rvnt FROM resco_dpr_review p LEFT JOIN resco_dpr v ON p.rescoid=v.rescoID WHERE  p.userID='user' AND p.read_status='0' ");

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



                                  <a class="btn btn-warning" href="resco_dpr_excel.php?fd=<?=$formdate?>&td=<?=$todate?>">Download</a>

                                   <span>

                                    <a href="resco_dpr.php" class="btn btn-success btn-md" style="font-weight: bold;float: right;">ADD RESCO DPR</a>

                                  </span>

                                  <?php

                                }



                                if($_SESSION['ERP_SESS_ID']==$user) 

                                {

                                  ?>

                                  <span>

                                    <a href="resco_dpr.php" class="btn btn-success btn-md" style="font-weight: bold;">ADD RESCO DPR</a>

                                  </span>

 <?php
$user_pending=mysqli_query($con,"SELECT COUNT(DISTINCT rescoID) AS rvnts FROM  resco_dpr  WHERE adminId='".$_SESSION['ERP_SESS_ID']."' AND status='0' ");
$result_pending_count=$user_pending->fetch_object();
if($result_pending_count>0){
 ?>
    <button class="btn btn-primary" type="submit" name="pendingusr_dpr" >Pending<span class="badge" style="background: red;margin-left: 5px;"><?php echo $result_pending_count->rvnts; ?></span></button>

                      <?php
}
                        $review=mysqli_query($con,"SELECT COUNT(DISTINCT p.rescoid) AS rvnt,v.* FROM resco_dpr_review p LEFT JOIN resco_dpr v ON p.rescoid=v.rescoID WHERE v.adminId='".$_SESSION['ERP_SESS_ID']."' AND p.userID='admin' AND p.read_status='0' ");

                         $result_review_count = $review->fetch_object();

                        if ($result_review_count->rvnt>0 && $result_review_count->by_Approve_ID=='') 

                              {

                      ?>

                      <button class="btn btn-primary" type="submit" name="review_dpr" >Review<span class="badge" style="background: red;margin-left: 5px;"><?php echo $result_review_count->rvnt; ?></span></button>

                      <?php

                            }

                          }

                      ?>

                </form>

                <!-- <span style="float:right;">

                                <form name='search' method='get'>

                                    <input type='text' name='dprsearch' placeholder='Search By Name' autocomplete='off' style="width:120px;" required>

                                    <input type='submit' value='Search' class="btn btn-success btn-xs">

                                </form>

                                </span> -->

                <?php// if(isset($_GET['dprsearch'])) { // Show Only if Search Action Performed ?>

                               <!--  <span style="float:right; padding-right:10px;">

                                  <button onClick='javascript:location.href="resco_dpr_list.php"' class="btn btn-primary btn-xs">Refresh</button>

                                </span> -->

                <?php //} ?>

              </div> 



                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped">

                                        <thead> 

                                            <tr> 

                                                <th>SlNO</th>

                                                <th>DPR by</th>

                                                <th>DPR Date</th>

                                                <th>Project</th>

                                                <th>Sub Project</th>

                                                

                                                <th>Status</th>

                                                <th>DPR Submitted On</th>

                                                <th>Operation</th>

                                            </tr> 

                                        </thead> 

                                        <tbody>

                          <?php

$query = mysqli_query($con, "SELECT COUNT(*) as `num`, a.*,g.fullname,h.pname,i.spname FROM `resco_dpr` a, `mstr_emp` g ,`prj_project` h,`prj_subproject` i WHERE a.`adminId`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id` $cond ORDER BY a.`rescoID` DESC");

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

                                $result = mysqli_query($con, "SELECT * FROM `resco_dpr` WHERE $cond2 AND rescoID IN ( SELECT MAX(rescoID) FROM resco_dpr GROUP BY rdate, adminId) GROUP BY `rdate`,`adminId` ORDER BY rdate DESC limit $start,$limit ");

                              }

                               elseif (isset($_POST['all_dpr'])) 

                              {

                                $result = mysqli_query($con, "SELECT * FROM resco_dpr WHERE rescoID IN ( SELECT MAX(rescoID) FROM resco_dpr GROUP BY rdate,adminId) ORDER BY rdate DESC limit $start,$limit");

                              }

                             elseif (isset($_POST['pending_dpr'])) 

                              {

                            $result = mysqli_query($con, "SELECT * FROM `resco_dpr`  WHERE status='0' GROUP BY rdate,adminId ORDER BY rdate DESC limit $start,$limit");

                              }

                            elseif (isset($_POST['review_dpr_admin'])) 

                              {

                           $result=mysqli_query($con,"SELECT DISTINCT p.*,v.rescoid FROM resco_dpr p LEFT JOIN resco_dpr_review v ON p.rescoID=v.rescoid WHERE  v.read_status='0' AND v.userID='user' limit $start,$limit");

                              }

                            else

                              {

                             $result = mysqli_query($con, "SELECT * FROM resco_dpr WHERE rescoID IN ( SELECT MAX(rescoID) FROM resco_dpr GROUP BY rdate,adminId) ORDER BY rdate DESC limit $start,$limit");



                              }

                             }

                      if ($_SESSION['ERP_SESS_ID']==$user) 

                            {

                         if (isset($_REQUEST['searchdpr'])) 

                             {

                              $result = mysqli_query($con, "SELECT * FROM `resco_dpr`  WHERE `adminId`=".$_SESSION['ERP_SESS_ID']." AND DATE(rdate) BETWEEN '".$_REQUEST['from_date']."' AND '".$_REQUEST['to_date']."' GROUP BY rdate ORDER BY rdate DESC limit $start,$limit ");

                              }
                                elseif (isset($_POST['pendingusr_dpr'])) 

            {

                $result=mysqli_query($con,"SELECT * FROM `resco_dpr`  WHERE status='0' AND `adminId`=".$_SESSION['ERP_SESS_ID']."  GROUP BY rdate, adminId ORDER BY rdate DESC limit $start,$limit ");

            }

                                elseif (isset($_POST['review_dpr'])) 

                              {

                                $result=mysqli_query($con,"SELECT DISTINCT p.*,v.rescoid FROM resco_dpr p LEFT JOIN resco_dpr_review v ON p.rescoID=v.rescoid WHERE p.adminId='".$_SESSION['ERP_SESS_ID']."' AND v.read_status='0' AND v.userID='admin' GROUP BY rdate limit $start,$limit");

                              }

                              else

                              {

                                 $result = mysqli_query($con, "SELECT * FROM `resco_dpr`  WHERE `adminId`=".$_SESSION['ERP_SESS_ID']." AND  rescoID IN  ( SELECT MAX(rescoID) FROM resco_dpr GROUP BY rdate,adminId)   ORDER BY rdate DESC limit $start,$limit");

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

                  $rdate = date("Y-m-d", strtotime($fetch->rdate)); 

                 $result2 = mysqli_query($con,"SELECT x.* FROM `api_user_punchin` x WHERE  x.`date`='".$fetch->rdate."' AND   x.`user_id`='".$fetch->adminId."'");

                 $fetch2= mysqli_fetch_object($result2);



                 $result3 = mysqli_query($con,"SELECT x.* FROM `api_user_phone_details` x WHERE  x.`date`='".$fetch->rdate."' AND  x.`user_id`='".$fetch->adminId."'");

                 $fetch3= mysqli_fetch_object($result3);

                    

                       ?>

                       <tr>

                            <td><?php echo $i;?></td>

                            <td>

                               <?php

                                  $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch->adminId."' ");

                                  $fetch_dpr_by=mysqli_fetch_object($dpr_by);

                                  echo $fetch_dpr_by->fullname;

                                ?>

                            </td>

                            <td>

                              <?php echo $rdate = date("Y-m-d", strtotime($fetch->rdate));?>

                            </td>

                            <td>

                              <?php 

                                  $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$fetch->projectID'");

                                    $fetch_prj = mysqli_fetch_object($project);

                                    echo $fetch_prj->pname;

                              ?>

                            </td>

                             <td>

                                <?php

                                    $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$fetch->SubprojectID'");

                                    $fetch_subprj = mysqli_fetch_object($sub_project);

                                    echo $fetch_subprj->spname;

                                ?>

                              </td>

                              <td>

                                  <?php

                                     $status='';

                                      if ($fetch->status==0) 

                                         {

                                          echo  $status="<h5><span class='label label-default'>Pending</span></h5>";

                                          }

                                      if ($fetch->status==1) 

                                          {

                                          echo  $status="<h5><span class='label label-info'>Approved</span></h5>";

                                          }

                                      if ($fetch->status==2) 

                                          {

                                           echo  $status="<h5><span class='label label-warning'>Review</span></h5>";

                                          }

                                     if ($fetch->status==3) 

                                          {

                                          echo  $status="<h5><span class='label label-danger'>Cancelled</span></h5>";

                                          }

                                    ?>

                                  </td>

                                  <td>

                                    <?php

                                      echo $date = date("Y-m-d", strtotime($fetch->created_date));

                                    ?>

                                  </td>

                                 

                                  <td>

                        <?php if($_GET['searchdpr']){?>

                        <a href="resco_dpr_approve.php?id=<?php echo $fetch->rescoID; ?>&pdate=<?php echo $fetch->rdate; ?>&created_by=<?php echo $fetch->adminId; ?>&searchdpr=SUBMIT" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a>

                        <?php } else{ ?>

                        <a href="resco_dpr_approve.php?id=<?php echo $fetch->rescoID; ?>&pdate=<?php echo $fetch->rdate; ?>&created_by=<?php echo $fetch->adminId; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a>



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

<!-- /.row -->

</div>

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

