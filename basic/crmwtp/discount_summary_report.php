<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['sordr_apprv'])) // Delete query
{
$id = $_GET['sordr_apprv'];
$apprv_id = $_SESSION['ERP_SESS_ID'];
$del="UPDATE `crmwtp_sales_order` SET `approved_by_id`='$apprv_id',`so_status`='Approved' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { $msg="Sales Order Approved Successfully."; }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Discount list: Suryam Group</title>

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


<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({

           format:'YYYY-MM-DD'
    });
    $('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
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
                        <h4 class="page-header">
                          
                        Manage Discount list
                        <span style="float:right;">
                            <a href="discountlist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span>
                      </h4>
                    </div>
                    <div class="col-lg-12 panel-heading">
                        <button onClick='javascript:location.href="discount_approval.php"' class="btn btn-info btn-xs" style="font-weight: bold;">Request</button> 
                        <button onClick='javascript:location.href="approval_discountlist.php"' class="btn btn-danger btn-xs" style="font-weight: bold;">Pending</button>
                        <button onClick='javascript:location.href="discount_summary_report.php"' class="btn btn-default btn-md active" style="font-weight: bold;">Discount list</button> 
                        <!-- <button type="button" onClick='javascript:location.href="priceexpirylist_report.php"' class="btn btn-danger btn-xs" style="font-weight: bold;">Expiry list</button>  -->
                    </div>
                    <?php
                    $cond=''; 
                    if (isset($_GET['submit'])) {
                          $from_date=$_GET['from_date'];
                            $to_date=$_GET['to_date'];
                           
                            $sid=$_GET['product_category'];
                             
                          ?>
                          <?php
                          
                          if($from_date!='' and $to_date!=''){
                            $cond.="AND x.request_date between '$from_date' and '$to_date'";
                            $search.='&from_date='.$from_date.'&to_date='.$to_date;
                          }
                          if($sid!='')
                          {
                            $cond.="AND x.category_id ='$sid'";
                            $search='&product_category='.$sid;
                          }
                         
                        }
                     ?>
                      <form name="form" method="get" class="forms-sample">  
                     <div class="col-lg-12">
                      <div class="col-lg-4">
                        <div class="form-group">
                            <label for="product_category">Prduct Category</label>
                              <select name="product_category" id="product_category"  class="form-control" required="">

                               
                            <option value="">--Select--</option>
                             <?php
                            
                                        $qry = "SELECT * FROM `crmwtp_subprdct` x WHERE x.`status`='1' order by sub_prdct_nme  ";
                                        $res = mysqli_query($con,$qry );
                                        
                                        while ($restat = mysqli_fetch_object($res))
                                        {
                                          
                                         if($restat->id == $sid) {$select='selected';}else{ $select='';}
                                            echo '<option value="'. $restat->id .'" '.$select.'>'. $restat->sub_prdct_nme .'</option> ';
                                        }
                                    ?>
                            </select>

                            
                        </div>
                      </div>
                      <div class="col-lg-3">   
                        <div class="form-group"> 
                            <label for="date">From Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                <input type="text" class="form-control" name="from_date" id="from_date"  placeholder="Select Date" value="<?php echo ($_REQUEST['from_date'])?$_REQUEST['from_date']:date('Y-m-01');?>" autocomplete="off">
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
                                <input type="text" class="form-control" name="to_date" id="to_date"  placeholder="Select Date" value="<?php echo ($_REQUEST['to_date'])?$_REQUEST['to_date']:date('Y-m-d');?>" autocomplete="off">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <input type="submit" name="submit" id="search" value="Get Details" class="btn btn-success btn-xs" style="margin-top:23px;">

                    </div>
                      </form>
                    <!-- /.col-lg-12 -->
                    <div class="row">
                      <?php if(isset($msg)) { echo "<i style=color:#D71313;>".$msg."</i>"; } ?>
                      <div class="col-lg-12">
                <div class="panel panel-default">
                  <div class="panel-heading">
                <span>&nbsp;
                </span>
                
                <span style="float:right;">
                <form name='search' method='get'>
                  <input type='text' name='c_name' placeholder='Search Request No' autocomplete='off' style="width:160px;" required>
                  <input type='submit' value='Search' class="btn btn-success btn-xs">
                </form>
                </span>
              <?php if(isset($_GET['c_name']))  { // Show Only if Search Action Performed ?>
                <span style="float:right; padding-right:10px;">
                <button onClick='javascript:location.href="discount_summary_report.php"' class="btn btn-primary btn-xs">Refresh</button>
                </span>
              <?php } ?>
              </div>
              <!-- panel heading ends-->
              <div class="panel-body">
                 <div class="table-responsive">
                  <table class="table table-striped">
                    <thead> 
                      <tr> 
                        <th>#</th>
                        <th>Request No</th>
                        <th>Request Date</th>
                        <th>Customer</th>
                        <th>Discount%</th>
                        <th>Sub Category</th>
                        <th>Customer Type</th>
                        <th>Requested By</th>
                        <th>Validity</th>
                        <th>Status</th>
                        <th>View</th>
                      </tr> 
                    </thead> 
                     <tbody>
                      
<?php 
// pagination
$emplyID = array("1", "2","215","216","272","273","42","219","19","74","6","323","16","175","70");
$query = mysqli_query($con , "SELECT COUNT(*) as num FROM `crmwtp_discount_list` x,`crmwtp_subprdct` y,`mstr_emp` z WHERE x.`category_id`=y.`id` AND x.`requested_by`=z.`id` AND x.`status`='1'  AND x.`request_status`='3' $cond  ");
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
if(isset($_GET['c_name'])) // For Search

                 {

            
                $c_name = mysqli_real_escape_string($con,$_GET['c_name']); // Prevent SQL-Injection

                if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) { 

                $result = mysqli_query($con,"SELECT x.*,y.`sub_prdct_nme`,z.`fullname` FROM `crmwtp_discount_list` x,`crmwtp_subprdct` y,`mstr_emp` z WHERE x.`category_id`=y.`id` AND x.`requested_by`=z.`id` AND x.`status`='1'  AND x.`request_status`='3'AND  x.`request_no` LIKE '%$c_name%' $cond ");
               
                     }

                     else {

                        $id = $_SESSION['ERP_SESS_ID'];
                             $result = mysqli_query($con,"SELECT x.*,y.`sub_prdct_nme`,z.`fullname` FROM `crmwtp_discount_list` x,`crmwtp_subprdct` y,`mstr_emp` z WHERE x.`category_id`=y.`id` AND x.`requested_by`=z.`id` AND x.`status`='1' AND x.`request_status`='3' AND x.`requested_by`=".$id." AND x.`request_no` LIKE '%$c_name%' $cond ");

                     }

                 }

                 else // For Normal

                  {

                    if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){  // For Super Admin
                

                $result = mysqli_query($con,"SELECT x.*,y.`sub_prdct_nme`,z.`fullname` FROM `crmwtp_discount_list` x,`crmwtp_subprdct` y,`mstr_emp` z WHERE x.`category_id`=y.`id` AND x.`requested_by`=z.`id` AND x.`status`='1' AND x.`request_status`='3' $cond  ORDER BY x.`id` DESC limit $start,$limit ");

                  } 

                  else {

                        $id = $_SESSION['ERP_SESS_ID'];

                    $result = mysqli_query($con,"SELECT x.*,y.`sub_prdct_nme`,z.`fullname` FROM `crmwtp_discount_list` x,`crmwtp_subprdct` y,`mstr_emp` z WHERE x.`category_id`=y.`id` AND x.`requested_by`=z.`id` AND x.`status`='1' AND x.`request_status`='3' AND x.`requested_by`=".$id." $cond  ORDER BY x.`id` DESC limit $start,$limit");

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

        ?>
                                      <tr> 
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->request_no; ?></td> 
                        <td><?php echo $fetch->request_date; ?></td>
                        <td><?php echo getCustomerName($con,$fetch->customer_id); ?></td>
                        <td><?php echo $fetch->discount; ?></td>
                        <td><?php echo $fetch->sub_prdct_nme; ?></td> 
                        <td><?php  if($fetch->customer_type==1){ echo 'Existing'; }else{ echo 'New';} ?></td> 
                        <td><?php echo $fetch->fullname; ?></td>
                        <td><?php echo $fetch->valid_upto; ?></td>
                        <td><?php echo getStatusName($con,$fetch->request_status) ; ?></td>
                     
                        <td nowrap=""> 
                          <a href="discountlist_report.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                          
                        </td>
                        
                        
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
 if(!isset($_GET['c_name']))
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



                    </div>
            </div>




     </div>
        <!-- /#page-wrapper -->

<?php require_once('../footer.php');
function getStatusName($con='',$status)
{
  if($status=='1')
  {
    return 'Pending';
  } 
  else if($status=='2')
  {
    return 'Canceled';
  }
  else if($status=='3')
  {
    return 'Approved';
  }

} 
function getCustomerName($con,$custid)
  {
    $splyqr = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `id`='$custid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->companynm;
  }
 ?>

   </div>

<!-- /#wrapper -->


 <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
</body>
</html>