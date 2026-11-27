<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
require_once('functions.php'); //function for global access
error_reporting(0);

$date=date('Y-m-d'); 
// pagination
$emparrID = array("1", "2","215","216","272","273","42","219","19","74","6","323","16","175","70","13","316","33","352","14","397","315","90","346","392","393","227","415","337","174","84");
$chkcond='';
$cond='';
$search='';

if (!in_array($_SESSION['ERP_SESS_ID'], $emparrID)) {
  $chkcond="AND x.`id`='".$_SESSION['ERP_SESS_ID']."'";
}

if(isset($_GET['empid']) and $_GET['empid']!='' and $_GET['empid']!='ALL')
{
  $cond="AND z.`user_id`='".$_GET['empid']."'";
  $search='empid='.$_GET['empid'];
}
if(isset($_GET['from_date']) && isset($_GET['to_date']))
{
  $cond.="AND z.`date` between '".$_GET['from_date']."' and '".$_GET['to_date']."'";
  $search.='&from_date='.$_GET['from_date'].'&to_date='.$_GET['to_date'];
}
else{
  $cond.="and z.date= '$date'";
}
?>


<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Employee Attendance report: Suryam Group</title>

           <!-- Bootstrap Core CSS -->

        <link href="../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->

        <link href="../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->

        

        <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <!-- <script src="../js/bootstrap.min.js"></script> -->


 <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
    

        <link rel="shortcut icon" href="../images/favicon.png" />

        <!--Clock-->

        <script src="../js/clock.js" type="text/javascript"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
 $(function () {
    $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
    //$('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
     var setval=$('#from_date').val();
     if(setval!=''){
       var today = new Date(setval);
      $('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
        }
    $("#from_date").blur(function() {
      var setval=$('#from_date').val();
       var today = new Date(setval);
      $('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD',minDate:today,defaultDate:today});
    });
  }); 
</script>

</head>
<body>
  <div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>
        <div id="page-wrapper">
          <div class="row">
              
                    <div class="col-lg-12">
                        <h4 class="page-header">Attendance report list</h4>
                    </div>
                    <?php if (in_array($_SESSION['ERP_SESS_ID'], $emparrID)) {  ?>
                    <div class="row">
                      <span style="float:right; padding-right:10px;">
                      <div class="col-lg-4">
                                <form method="post" class="form-inline" action="attendancedownld_reprt.php?<?php echo $search; ?>"> 
                                    
                                    <input type="submit" name="smtdown_treport" value="Download" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                          </span>
                      
                    </div>
                  <?php } ?>

                    <form name="form" method="get" class="forms-sample">              
        <div class="col-lg-12">
                   
           <div class="col-lg-4"> 
          <div class="form-group">
                      <label for="empid">Employee Name</label>  
                        <select name="empid" id="empid" class="form-control" >                  
                            <option selected value="">Select Employee</option>
                           <?php if (in_array($_SESSION['ERP_SESS_ID'], $emparrID)){ ?>
                            <option  value="ALL" <?php if($_REQUEST['empid']=='ALL'){ echo 'selected'; }?>>ALL</option>
                        <?php } ?>
                             <?php
                                    $eq = "SELECT *,x.id FROM `mstr_emp` x INNER JOIN api_user_punchin y ON x.id=y.user_id WHERE x.`status`='1' group by y.user_id order by x.`fullname` ASC";
                                    $efq=mysqli_query($con,$eq); 

                                    while ($egq = mysqli_fetch_object($efq))
                                            { 
                                                $select='';
                                                if($egq->id==$_REQUEST['empid']){
                                                    $select='selected';
                                                }
                                        echo '<option value="'. $egq->id . '"'.$select.'>' . $egq->fullname .'('.$egq->designation.')</option>';
                                            }                                           
                                            ?>
                            
                                      
                                     </select>
                                     <!-- //Manipulate Block END -->
                    </div>
          </div>
                    <div class="col-lg-3">   
                        <div class="form-group"> 
                            <label for="date">From Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                <input type="text" class="form-control" name="from_date" id="from_date"  placeholder="Select Date" value="<?php echo ($_REQUEST['from_date'])?$_REQUEST['from_date']:date('Y-m-01');?>" autocomplete="off" required>
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>
                    </div>
                   <div class="col-lg-3">   
                        <div class="form-group"> 
                            <label for="date">To Date</label>
                            <div class='input-group date' id='datetimepicker2'>
                                <input type="text" class="form-control" name="to_date" id="to_date"  placeholder="Select Date" value="<?php echo ($_REQUEST['to_date'])?$_REQUEST['to_date']:date('Y-m-d');?>" autocomplete="off" required>
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>
                    </div>
          
          
          <input type="submit" id="search" value="Get Details" class="btn btn-success btn-xs" style="margin-top:23px;">
                         
        </div>
      </form> 
                   
                      
                    <!-- /.col-lg-12 -->
                    <div class="row">
                     
                      <div class="col-lg-12">
                         <?php if(isset($_GET['msg'])) { $msg = $_GET['msg']; echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                <div class="panel panel-default">
                  <div class="panel-heading">
                    <?php
                  $empappfinID = array("2","74","316","272","280","337","19","33","35","34","70","292");
                  //,"292","6","351","352","353"
                            if (in_array($_SESSION['ERP_SESS_ID'], $empappfinID)) { 
                    ?>
                <span> &nbsp;<!-- <button onClick='javascript:location.href="add_soform.php"' class="btn btn-info btn-xs" style="font-weight: bold;">Raise DO</button> -->

                </span>
              <?php } else{ ?>
                <span>&nbsp;
                </span>
              <?php } ?>
                
                <span style="float:right;">
                <!-- <form name='search' method='get'>
                  <select name='colname' id="colname" required style="width:150px;height: 23.5px;">
                        <option value="">--Select--</option>
                        <option value="emp_code">Emp Code</option>
                        <option value="name">Name</option>
                        <option value="email">Email</option>
                        <option value="mobile">Mobile</option>
                        <option value="status">Status</option>
                        <option value="punch_status">Attendance Status</option>
                    </select>
                    <span id="search_list">
                  <input type='text' name='p_name' placeholder='Search User ' autocomplete='off' style="width:160px;" required>
                    </span>
                  <input type='submit' value='Search' class="btn btn-success btn-xs">
                </form> -->
                </span>
              <?php if(isset($_GET['p_name']))  { // Show Only if Search Action Performed ?>
                <span style="float:right; padding-right:10px;">
                <button onClick='javascript:location.href="attendance_report.php"' class="btn btn-primary btn-xs">Refresh</button>
                </span>
              <?php } ?>
              </div>
              <!-- panel heading ends-->
              <div class="panel-body">
                 <div class="table-responsive">
                  <table class="table table-striped">
                    <thead> 
                      <tr> 
                        <th>EMP. Code</th>
                        <th>Name</th>
                        <th>Report To</th>
                        <th>Office Location</th>
                        <th>Punch-in datetime</th>
                        <th>Punch-in Location</th>
                        <th>Punch-out datetime</th>
                        <th>Punch-out Location</th>
                        <th>Time Out</th>
                        <th>Worked For</th>
                        <th>Total KM</th>
                        <th>No of Visit</th>
                        <th>Tracking</th>
                      </tr> 
                    </thead> 
                     <tbody>
                      
<?php
$query = mysqli_query($con , "SELECT COUNT(*) as num from mstr_emp x,api_user_punchin z where x.`status` ='1' and z.user_id=x.id $cond  $chkcond");
$pages = mysqli_fetch_array($query);
$pages = $pages['num'];


$limit = 20;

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
  
    $next = $showing_limit + 1;               // Next page is page + 1
  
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
                  $pagination .= '<a href="?page='.$i.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
             }
    
    else
      {
             for($i = $first_number; $i <= $showing_limit; $i++)
             
              {
                 $pagination .= '<a href="?page='.$i.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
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
if(isset($_GET['colname'])) // For Search
                 {
            $cond='';
            $search='';
           if($_REQUEST['colname']!='' and $_REQUEST['p_name']!='')
                                {
                      $colname=$_REQUEST['colname'];
                      $p_name=$_REQUEST['p_name'];
                      
                      if($colname=='emp_code'){
                          $filed='x.id';
                          $cond.=" and $filed= '$p_name'";
                      }
                      if($colname=='name'){
                          $filed='x.fullname';
                          $cond.=" and $filed LIKE '%$p_name%'";
                      }
                      if($colname=='email'){
                          $filed='x.uemail';
                          $cond.=" and $filed LIKE  '%$p_name%'";
                      }
                      if($colname=='mobile'){
                          $filed='p.contact';
                          $cond.=" and $filed= '$p_name'";
                      }
                      if($colname=='status'){
                          $filed='x.status';
                          $cond.=" and $filed= '$p_name'";
                      }
                       if($colname=='punch_status'){
                          $filed='y.status';
                          $cond.=" and $filed= '$p_name'";
                      }
                      

                      
                      $search.='&colname='.$colname.'&p_name='.$p_name;
                  }

            
                //$c_name = mysqli_real_escape_string($con,$_GET['c_name']); // Prevent SQL-Injection

                if (in_array($_SESSION['ERP_SESS_ID'], $emparrID)) { 
                $result = mysqli_query($con,"SELECT x.* FROM `mstr_emp` x WHERE  x.`status`='1'   $cond ");

                    if($colname=='punch_status')
                         {
                          $result = mysqli_query($con,"SELECT x.* FROM `mstr_emp` x,api_user_punchin y WHERE  x.`status`='1' AND x.`id`=y.`user_id` and y.`date`='$date'  $cond ");
                         }
               
                     }

                     else {

                        $id = $_SESSION['ERP_SESS_ID'];

                            $result = mysqli_query($con,"SELECT x.* FROM `mstr_emp` x WHERE  x.`status`='1' AND x.`id`=".$id."  $cond ");

                     }



                 }

                 else // For Normal
                 {
                    if (in_array($_SESSION['ERP_SESS_ID'], $emparrID)){  // For Super Admin
                $result = mysqli_query($con,"SELECT x.*,z.date as pdate FROM `mstr_emp` x,api_user_punchin z WHERE  x.`status`='1'  and z.user_id=x.id $cond ORDER BY x.`id` DESC limit $start,$limit ");

                  } 

                  else {

                        $id = $_SESSION['ERP_SESS_ID'];
                    $result = mysqli_query($con,"SELECT x.*,z.date as pdate FROM `mstr_emp` x,api_user_punchin z WHERE   x.`status`='1' AND x.`id`=".$id."  and z.user_id=x.id $cond ORDER BY x.`id` DESC limit $start,$limit");

                  }

                }
          $total_results = mysqli_num_rows($result);
    
          if($total_results == 0) // Set For Record Not Found 
            {
              $Error_message="NO RECORDS FOUND.";
            }

            $i=$start;
            while($fetch=mysqli_fetch_object($result))
              {
                $punchdate=$fetch->pdate;
                 $result2 = mysqli_query($con,"SELECT x.* FROM `api_user_punchin` x WHERE   x.`date`='$punchdate'  and x.`user_id`='".$fetch->id."'");
                 $fetch2= mysqli_fetch_object($result2);

                 $result3 = mysqli_query($con,"SELECT x.* FROM `api_user_profile_details` x WHERE   x.`emp_id`='".$fetch->id."'");
                 $fetch3= mysqli_fetch_object($result3);

        ?>
                <tr> 
                        <td><?php echo $fetch->id; ?></td> 
                        <td><?php echo $fetch->fullname; ?></td> 
                        <td><?php echo getEmployeeName($con,$fetch3->report_to); ?></td> 
                        
                        <td><?php echo ''; ?></td>
                        <td><?php echo $fetch2->punch_in; ?></td>
                        <td><?php echo $fetch2->punchin_address; ?></td>
                        <td><?php if($fetch2->punch_out!='0000-00-00 00:00:00'){ echo $fetch2->punch_out;} ?></td>
                        <td><?php echo $fetch2->punchout_address; ?></td>
                        <td><?php echo ''; ?></td>
                        <td><?php if($fetch2->punch_out!='0000-00-00 00:00:00' and $fetch2->punch_in!=''){
                        $worktime= DateDiffInterval($fetch2->punch_in,$fetch2->punch_out, 'M'); echo convertToHoursMins($worktime, '%02d hr %02d min'); }?></td>
                        <td><?php echo getTotalDistancePointwise($con,$fetch->id,$punchdate); ?></td>
                        <td><?php echo getVisitNoDatewise($con,'3',$punchdate,$fetch->id); ?></td>
                        <td nowrap=""> 
                          
                          <a href="map.php?user_id=<?php echo $fetch->id; ?>&date=<?php echo $punchdate; ?>&name=<?php echo $fetch->fullname; ?>" style="text-decoration:none;" ><i class="fa fa-location-arrow fa-6"></i></a>
                          
                        </td>
                       
                        
                        
                    </tr> 
                  


<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='10'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
if($total_results > 0) // Set For Record Not Found 
  {
//Displaying Pagination. 
 if(!isset($_GET['p_name']))
    {
   echo $pagination;
    } 
  }
?>




                     


                 </div>
                <!-- /.table-responsive -->



      
                
              </div>
              <!-- panel body ends-->
               

                     </div>

                </div>



                    </div>
            </div>




     </div>
        <!-- /#page-wrapper -->
 
<?php require_once('../footer.php');

function getStatusName($status)
{
  if($status=='1')
  {
    return '<span style="background: orange;
    color: white; padding:5px;">Active</span>';
  } 
  else if($status=='0')
  {
    return '<span style="background: red;
    color: white; padding:5px;">Inactive</span>';
  }
  

} 


 ?>

   </div>

<!-- /#wrapper -->
<script type="text/javascript">
     $("#colname").change(function() { 

        var sub = $(this).val();
        //alert(sub);
        if(sub != "") {
          $.ajax({
            url:"get_searchdata.php",
            data:{su_id:sub},
            type:'POST',
            beforeSend: function() {
                 $('#search_list').html('Loading...');
              },
            success:function(response) {
              var resp = $.trim(response);
              $("#search_list").html(resp);
              if(sub=='date'){
              $('#p_name').datetimepicker({format:'YYYY-MM-DD'});
              }
             
            }
          });
        } 
    });


     /**
 * Converts degrees to radians.
 * 
 * @param degrees Number of degrees.
 */
function degreesToRadians(degrees){
    return degrees * Math.PI / 180;
}

/**
 * Returns the distance between 2 points of coordinates in Google Maps
 * 
 * @see https://stackoverflow.com/a/1502821/4241030
 * @param lat1 Latitude of the point A
 * @param lng1 Longitude of the point A
 * @param lat2 Latitude of the point B
 * @param lng2 Longitude of the point B
 */
function getDistanceBetweenPoints(lat1, lng1, lat2, lng2){
    // The radius of the planet earth in meters
    let R = 6378137;
    let dLat = degreesToRadians(lat2 - lat1);
    let dLong = degreesToRadians(lng2 - lng1);
    let a = Math.sin(dLat / 2)
            *
            Math.sin(dLat / 2) 
            +
            Math.cos(degreesToRadians(lat1)) 
            * 
            Math.cos(degreesToRadians(lat1)) 
            *
            Math.sin(dLong / 2) 
            * 
            Math.sin(dLong / 2);

    let c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    let distance = R * c;

    return distance;
}
/*var distanceInMeters = getDistanceBetweenPoints(
    // LatA
    20.2396835,
    // LongA
    85.8085073,
    // LatB
    20.2396835,
    // LongB
   85.8085073
);*/

// Outputs: Distance in Meters:  286476.96153465303
//console.log("Distance in Meters: ", distanceInMeters);

// Outputs: Distance in Kilometers:  286.476961534653
//console.log("Distance in Kilometers: ", (distanceInMeters * 0.001));
</script>

 <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
</body>
</html>