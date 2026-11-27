<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
require_once('functions.php'); //function for global access
?>

<?php
if(isset($_GET['punchin_reset'])) // Delete query
{
$id = $_GET['id'];
$apprv_id = $_SESSION['ERP_SESS_ID'];
$del="UPDATE `api_user_punchin` SET `status`='1',`punch_out`='',`punchout_address`='',`punchout_lat`='',`punchout_long`='' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
  if($delsql) {

      $msg="Punchin reset Successfully."; 
      header("Location: userlist.php?msg=$msg");
   }
  }
?>


<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage User list: Suryam Group</title>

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
</script>
<style>
.switch {
  position: relative;
  display: inline-block;
  width: 34px;
  height: 12px;
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 8px;
    width: 8px;
    left: 0px;
    bottom: 2px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #000;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
</style>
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
                        <h4 class="page-header">Manage User list</h4>
                    </div>
                   
                      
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
                <form name='search' method='get'>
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
                </form>
                </span>
              <?php if(isset($_GET['p_name']))  { // Show Only if Search Action Performed ?>
                <span style="float:right; padding-right:10px;">
                <button onClick='javascript:location.href="userlist.php"' class="btn btn-primary btn-xs">Refresh</button>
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
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Active</th>
                        <th>Attendance Status</th>
                        <th>DateTime</th>
                        <th>Tracking</th>
                      </tr> 
                    </thead> 
                     <tbody>
                      
<?php
$date=date('Y-m-d'); 
// pagination
$emplyID = array("1", "2","215","216","272","273","42","219","19","74","6","323","16","175","70","13","316","33","352","14","397","315","90","346","392","393","227","415","337");
$chkcond='';
if (!in_array($_SESSION['ERP_SESS_ID'], $emplyID)) {
  $chkcond="AND x.`id`='".$_SESSION['ERP_SESS_ID']."'";
}

$query = mysqli_query($con , "SELECT COUNT(*) as num from mstr_emp x where x.`status` ='1'   $chkcond");
$pages = mysqli_fetch_array($query);
$pages = $pages['num'];


$limit = 10;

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
      $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
      $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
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
                  $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
             }
    
    else
      {
             for($i = $first_number; $i <= $showing_limit; $i++)
             
              {
                 $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
      }
    
        // Next button
        if ($page < $last_number)
         {
            $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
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

                if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) { 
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

                    if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){  // For Super Admin
                

                $result = mysqli_query($con,"SELECT x.* FROM `mstr_emp` x WHERE  x.`status`='1'  ORDER BY x.`id` DESC limit $start,$limit ");

                  } 

                  else {

                        $id = $_SESSION['ERP_SESS_ID'];

                    $result = mysqli_query($con,"SELECT x.* FROM `mstr_emp` x WHERE   x.`status`='1' AND x.`id`=".$id."  ORDER BY x.`id` DESC limit $start,$limit");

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

                 $result2 = mysqli_query($con,"SELECT x.* FROM `api_user_punchin` x WHERE   x.`date`='$date'  and x.`user_id`='".$fetch->id."'");
                 $fetch2= mysqli_fetch_object($result2);

                 $result3 = mysqli_query($con,"SELECT x.* FROM `api_user_phone_details` x WHERE   x.`date`='$date'  and x.`user_id`='".$fetch->id."'");
                 $fetch3= mysqli_fetch_object($result3);

        ?>
                      <tr> 
                        <td><?php echo $fetch->id; ?></td> 
                        <td><?php echo $fetch->fullname; ?></td> 
                        <td><?php echo $fetch->uemail; ?></td> 
                        
                        <td><?php echo $fetch->contact; ?></td>
                        <td><?php echo getStatusName($fetch->status); ?></td>
                        <td><?php if (isset($fetch2->status)){
                          $status=$fetch2->status;
                                    if($status=='1')
                                      {
                                        echo 'Punched In'.' ('.$fetch3->app_version.')';
                                      } 
                                      else if($status=='2')
                                      {
                                        echo 'Punched Out <label class="switch"><a href="userlist.php?id='.$fetch2->id.'&punchin_reset=1">
                                      <input type="checkbox" checked>
                                      <span class="slider round"></span></a>
                                    </label>';
                                      }
                                      else{
                                        echo '';
                                      }
                                }else
                                { echo '';} 
                            ?></td>
                        <td><?php  if(isset($fetch2->status)){if($fetch2->status==1){ echo date('d M Y , h:i A ', strtotime($fetch2->punch_in));}else if($fetch2->status==2){ echo date('d M Y , h:i A ', strtotime($fetch2->punch_out));}else{ echo '';}}else{ echo'';} ?></td>
                        
                        <td nowrap=""> 
                          
                          <a href="map.php?user_id=<?php echo $fetch->id; ?>&date=<?php echo $date; ?>&name=<?php echo $fetch->fullname; ?>" style="text-decoration:none;" ><i class="fa fa-location-arrow fa-6"></i></a>
                          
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
</script>

 <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
</body>
</html>