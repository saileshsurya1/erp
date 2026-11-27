<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['price_apprv'])) // Delete query
{
$id = $_GET['price_apprv'];
$apprv_id = $_SESSION['ERP_SESS_ID'];
$del="UPDATE `crmwtp_price_list` SET `approved_by_id`='$apprv_id',`request_status`='3' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { $msg="Price list Approved Successfully."; }
}

if(isset($_POST['update'])){
   
   $request_date = $_POST['date'];
   $product_category = mysqli_escape_string($con, $_POST['product_category']);
   $requested_by = $_SESSION['ERP_SESS_ID'];
   $request_no=rand();


$insqry = "INSERT INTO `crmwtp_price_list`(`request_no`, `request_date`, `category_id`, `requested_by`, `request_status`, `status`) VALUES ('$request_no', '$request_date', '$product_category', '$requested_by', '1', '1')";

$sql = mysqli_query($con,$insqry);

if($sql){

$price_request_id=mysqli_insert_id($con);

      if(isset($_POST['product_id'])){

      $nm = count($_POST['product_id']);

    
      for ($i=0; $i <$nm ; $i++) { 

         $product_id=$_POST['product_id'][$i];
         $uom=$_POST['uom'][$i];
         $min_rate=$_POST['min_rate'][$i];
         $max_rate=$_POST['max_rate'][$i];
         $specification=$_POST['specification'][$i];

      


        $quote_qry = mysqli_query($con,"INSERT INTO `crmwtp_price_list_details`(`price_request_id`, `material_id`, `specification`, `uom`, `min_rate`, `max_rate`, `created_by`, `status`) VALUES ('$price_request_id', '$product_id', '$specification','$uom', '$min_rate', '$max_rate',  '$requested_by', '1')");
      }
    }
}

if ($sql){

    $msg = "Price List updated  Successfully.";
}
else{

    $msg = "Price Request list  updated .";
}

}
if (isset($_POST['id'])) {
  $sql22=mysqli_query($con,"SELECT category_id FROM crmwtp_price_list WHERE id='".$_POST['id']."'");
  $res22=mysqli_fetch_object($sql22);
   $catid=$res22->category_id;
}


 ?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Price list: Suryam Group</title>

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
<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({

           format:'YYYY-MM-DD',
      
      widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
       
    }
    });
    $('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>
<style type="text/css">
  label{
    text-align: center;
}
.glyphicon{
    line-height: 0 !important;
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
                        <h4 class="page-header">Manage Price list <span style="float:right;">
                            <a href="pricelist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span></h4>
                    </div>
                    <div class="col-lg-12 panel-heading">
                        <button type="button" onClick='javascript:location.href="request_pricelist.php"' class="btn btn-info btn-xs" style="font-weight: bold;">Request</button> 
                        <button type="button" onClick='javascript:location.href="revise_pricelist.php"' class="btn btn-primary btn-xs" style="font-weight: bold;">Revise</button>
                        <button type="button" onClick='javascript:location.href="approval_pricelist.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Approval</button>
                        <button type="button" onClick='javascript:location.href="price_summary_report.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Price list</button> 
                       <!--  <button type="button" onClick='javascript:location.href="priceexpirylist_report.php"' class="btn btn-default btn-md active" style="font-weight: bold;">Expiry list</button> --> 
                        <span style="float:right; padding-right:10px;">
                        <?php 
                        if (isset($_GET['submit'])) {
                          $from_date=$_GET['from_date'];
                            $to_date=$_GET['to_date'];
                           
                            $sid=$_GET['product_category'];
                             $search='&product_category='.$sid;
                          ?>
                          <?php
                          $cond='';
                          if($from_date!='' and $to_date!=''){
                            $cond.="AND y.valid_upto between '$from_date' and '$to_date'";
                            $search.='&from_date='.$from_date.'&to_date='.$to_date;
                          }
                          if(isset($_GET['p_name'])) {
                             $p_name=$_GET['p_name'];
                          if($p_name!=''){
                            $cond.="AND x.model_name like '%$p_name%'";
                            $search.='&p_name='.$p_name;
                          }
                          }
                        }
                        $emplyID = array("1", "2","215","216","42","219","19","74","6","323","16","175","70","316");  

                         if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){ 

                            ?>
                                 <div class="col-lg-4">
                                <form method="post" class="form-inline" action="expiry_price_list_print_reprt.php?<?php echo $search; ?>" target="_blank"> 
                                    
                                    <input type="submit" name="smtprint_treport" value="Print" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                            <div class="col-lg-4">
                                <form method="post" class="form-inline" action="expiry_price_list_pdf_report.php?<?php echo $search; ?>" target="_blank"> 
                                    
                                    <input type="submit" name="smtpdf_treport" value="Pdf" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                             <div class="col-lg-4">
                                <form method="post" class="form-inline" action="expiry_price_list_downld_reprt.php?<?php echo $search; ?>"> 
                                    
                                    <input type="submit" name="smtdown_treport" value="Download" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                            <?php }
                         ?>
                       </span>
                    </div>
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

                <form action="?<?php echo $search;?>" name='search' method='get'>

                  <input type='text' name='p_name' id='p_name' placeholder='Search Material' autocomplete='off' style="width:150px;" required>

                  <input type='submit' name="submit" id='search2' value='Search' class="btn btn-success btn-xs">
                  <input type="hidden" name="product_category" value="<?php echo $sid;?>">
                  <input type="hidden" name="from_date" value="<?php echo $from_date;?>">
                  <input type="hidden" name="to_date" value="<?php echo $to_date;?>">
                </form>

                </span>

              <?php if(isset($_GET['p_name']))  { // Show Only if Search Action Performed ?>

                <span style="float:right; padding-right:10px;">

                <button onClick='javascript:location.href="priceexpirylist_report.php"' class="btn btn-primary btn-xs">Refresh</button>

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
                        <th>Approved Date</th>
                        <th>Material</th>
                        <th>Specification</th>
                        <th>Uom</th>
                         <th>Valid Upto</th>
                        <th>Min rate</th>
                        <th>Max rate</th>
                        <th>LP Min</th>
                        <th>LP Max</th>
                       
                      </tr> 
                    </thead> 
                     <tbody id="product_list">
                      
<?php 
if(isset($_GET['submit'])){

$query = mysqli_query($con , "SELECT count(*) as num FROM `crmwtp_product_details` x,crmwtp_price_list_details y,crmwtp_price_list z WHERE z.`category_id` = '$sid' and x.id=y.material_id and y.price_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc");
$pages = mysqli_fetch_array($query);

 $pages = $pages['num'];

$limit = 30;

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
 $sql="SELECT x.model_name,x.id as pid,y.*,z.attachment,z.approved_date FROM `crmwtp_product_details` x,crmwtp_price_list_details y,crmwtp_price_list z WHERE z.`category_id` = '$sid' and x.id=y.material_id and y.price_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc limit $start,$limit "; 
$result=mysqli_query($con,$sql);
$i=1;
$attachment='';
 while($fetch=mysqli_fetch_object($result))
              {


    if($attachment!=$fetch->attachment and $fetch->attachment!='')
    {
      ?>

        <tr>
          <td colspan="10" class="text-right"><a href="download_attachment.php?id=<?php echo $fetch->id; ?>&download_file=<?php echo $fetch->attachment;?>" target="_blank">Attachment</a></td>
        </tr>
      <?php
      $attachment=$fetch->attachment;
       } ?>
        <tr> 
              <td><?php echo $i; ?>
              <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
                
              </td>
               <td><?php echo $fetch->approved_date; ?></td> 
              <td><?php echo $fetch->model_name; ?></td>
              <td><?php echo $fetch->specification; ?>
                
              </td>
              <td><?php echo $fetch->uom; ?></td> 
              <td><?php echo $fetch->valid_upto; ?></td> 
              <td><?php echo $fetch->min_rate; ?></td> 
              <td><?php echo $fetch->max_rate; ?></td> 
              <td><?php echo @$fetch->lp_min; ?></td> 
              <td><?php echo @$fetch->lp_max; ?></td> 
          </tr> 
       <?php 
       $i++;

          }
        }
        else{
       $Error_message="NO RECORDS FOUND.";
      }
        ?>
                 
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='10'> $Error_message </td></tr>";
    }

?>
                                        </tbody>
                                    </table>

<?php 

//Displaying Pagination. 

if(isset($_GET['submit'])){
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

<?php require_once('../footer.php'); ?>

   </div>
<!-- /#wrapper -->


 <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
</body>
</html>