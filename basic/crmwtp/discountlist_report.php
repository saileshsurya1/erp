<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if (isset($_GET['id'])) {
  $sql22=mysqli_query($con,"SELECT category_id,id FROM crmwtp_discount_list WHERE id='".$_GET['id']."'");
  $res22=mysqli_fetch_object($sql22);
   $catid=$res22->category_id;
   $pid=$res22->id;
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
                        <h4 class="page-header">
                          <button type="button" id="maxim" class="btn btn-default" onclick="fullscreen();" title="click here to fullscreen">
                              <i class="fa fa-arrow-left"></i>
                            </button>
                             <button type="button" id="minim" class="btn btn-default" onclick="miniscreen();" title="click here to smallscreen" style="display: none;">
                              <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </button>
                          Manage Discount list <span style="float:right;">
                            <a href="discountlist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span></h4>
                    </div>
                    <div class="col-lg-12 panel-heading">
                        <button onClick='javascript:location.href="discount_approval.php"' class="btn btn-info btn-xs" style="font-weight: bold;">Request</button> 
                        <button onClick='javascript:location.href="approval_discountlist.php"' class="btn btn-danger btn-xs" style="font-weight: bold;">Pending</button>
                        <button onClick='javascript:location.href="discount_summary_report.php"' class="btn btn-default btn-md active" style="font-weight: bold;">Discount list</button>  
                       <!--  <button type="button" onClick='javascript:location.href="priceexpirylist_report.php"' class="btn btn-danger btn-xs" style="font-weight: bold;">Expiry list</button>  -->
                        <span style="float:right; padding-right:10px;">
                        <?php 
                        if (isset($_GET['id'])) {
                           
                            $sid=$_GET['id'];
                             $search='id='.$sid;
                          ?>
                          <?php
                          $cond='';
                         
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
                                <form method="post" class="form-inline" action="discount_list_print_reprt.php?<?php echo $search; ?>" target="_blank"> 
                                    
                                    <input type="submit" name="smtprint_treport" value="Print" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                            <div class="col-lg-4">
                                <form method="post" class="form-inline" action="discount_list_pdf_report.php?<?php echo $search; ?>" target="_blank"> 
                                    
                                    <input type="submit" name="smtpdf_treport" value="Pdf" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                             <div class="col-lg-4">
                                <form method="post" class="form-inline" action="discount_list_downld_reprt.php?<?php echo $search; ?>"> 
                                    
                                    <input type="submit" name="smtdown_treport" value="Download" class="btn btn-warning btn-xs"> 
                                
                                </form> 
                            </div>
                            <?php }
                         ?>
                       </span>
                    </div>
                    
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
                  <input type="hidden" name="id" value="<?php echo $pid;?>">
                </form>

                </span>

              <?php if(isset($_GET['p_name']))  { // Show Only if Search Action Performed ?>

                <span style="float:right; padding-right:10px;">

                <button onClick='javascript:location.href="pricelist_report.php?id=<?php echo $pid;?>"' class="btn btn-primary btn-xs">Refresh</button>

                </span>

              <?php } ?>
                
               
              </div>
              <!-- panel heading ends-->
              <div class="panel-body">
                 <div class="table-responsive">
                  <table class="table table-striped">
                    <thead> 
                      <tr>
                        <td colspan="7"></td>
                        <td colspan="3">TOTAL AMOUNT WO GST</td>
                        <td></td>
                        <td colspan="3">TOTAL AMOUNT WITH GST</td>
                      </tr>
                      <tr> 
                        <th>#</th>
                        <th>Material</th>
                        <th>Uom</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>Discount</th>
                        <th>Discount Rate</th>
                        <th>B Discount</th>
                        <th>A Discount</th>
                        <th>Total Discount</th>
                        <th>GST</th>
                        <th>B Discount</th>
                        <th>A Discount</th>
                        <th>Total</th>
                      </tr> 
                    </thead> 
                     <tbody id="product_list">
                      
<?php 
if(isset($_GET['id'])){

$query = mysqli_query($con , "SELECT count(*) as num FROM `crmwtp_product_details` x,crmwtp_discount_list_details y,crmwtp_discount_list z WHERE z.`id` = '$pid' and x.id=y.material_id and y.discount_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc");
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
  $sql="SELECT x.model_name,x.id as pid,y.*,z.approved_date FROM `crmwtp_product_details` x,crmwtp_discount_list_details y,crmwtp_discount_list z WHERE z.`id` = '$pid' and x.id=y.material_id and y.discount_request_id=z.id and z.request_status='3' and z.status='1' $cond order by y.id desc limit $start,$limit "; 
$result=mysqli_query($con,$sql);
$i=1;
 while($fetch=mysqli_fetch_object($result))
              {


     ?>
        <tr> 
          <td><?php echo $i; ?>
          <input type="hidden" name="product_id[]" value="<?php echo $fetch->id; ?>" class="form-control">
            
          </td> 
          <td><p style="width: 200px;"><?php echo $fetch->model_name; ?></p></td>
          <td><?php echo $fetch->uom; ?></td> 
          <td><?php echo $fetch->qty; ?></td> 
          <td><?php echo $fetch->rate; ?></td> 
          <td><?php echo $fetch->discount; ?></td> 
          <td><?php echo @$fetch->discount_rate; ?></td> 
          <td><?php echo @$fetch->before_discount_wog; ?></td> 
          <td><?php echo @$fetch->after_discount_wog; ?></td> 
          <td><?php echo @$fetch->total_discount_wog; ?></td> 
          <td><?php echo @$fetch->gst; ?></td> 
          <td><?php echo @$fetch->before_discount_wg; ?></td> 
          <td><?php echo @$fetch->after_discount_wg; ?></td> 
          <td><?php echo @$fetch->total_discount_wg; ?></td> 
          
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
  echo "<tr align='center'><td colspan='21'> $Error_message </td></tr>";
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
<script type="text/javascript">
  function fullscreen()
  {
    $('.sidebar').hide();
    $('#page-wrapper').css("margin-left","0px");
    $('#maxim').hide();
    $('#minim').show();
  } 
  function miniscreen()
  {
    $('.sidebar').show();
    $('#page-wrapper').css("margin-left","200px");
    $('#minim').hide();
    $('#maxim').show();
  }
</script>

 <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
</body>
</html>