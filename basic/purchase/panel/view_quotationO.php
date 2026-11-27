<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>



<?php

if(isset($_GET['rid'])) // Delete query

{

$id = $_GET['rid'];

$del = "DELETE FROM `prj_cs_quotation_original` WHERE `id`=".$id;

$delsql = mysqli_query($con , $del);



if($delsql) { $delmsg="Report Deleted Successfully."; }

}

?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Quotation Details: Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

		 <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

		

		<link rel="shortcut icon" href="images/favicon.png" />

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>



<script>

    $(document).ready(function() {

      $("#project_name").change(function() { 

        var p_id = $(this).val();

        if(p_id != "") {

          $.ajax({

            url:"getrfq.php",

            data:{prid:p_id},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

              $("#rfq_no").html(resp);

            }

          });

        }

      });

    });

</script>



<script>

    $(document).ready(function() {

      $("#rfq_no").change(function() { 

        var p_id = $("#project_name").val();

        var rfq_id = $("#rfq_no").val();

        if(p_id != "") {

          $.ajax({

            url:"get_quote.php",

            data:{prid:p_id,rid:rfq_id},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

              $("#quote").html(resp);

            }

          });

        }

      });

    });

</script>



    </head>

    <body>



        <div id="wrapper">



            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   

               

			   <?php require_once('../../header.php'); // include Header Portion ?>

               

			   <?php require_once('../../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">



				 <div class="row">



          

                    <div class="col-lg-12">

                        <h5 class="page-header" style="color: brown;">QUOTATION DETAILS</h5>

                    </div>

                    <!-- /.col-lg-12 -->

                    <!-- <span style="float:right;">

                      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>

                    </span> -->

                </div>



            <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

      <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   

          <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                                <span>

                                    <button onClick='javascript:location.href="daily_progress_report.php"' class="btn btn-success btn-xs" style="font-weight: bold; visibility: hidden;">ADD DAILY REPORT</button>

                                    <!-- <a href="dpr_check.php" class="btn btn-success btn-xs">ADD DAILY REPORT</a> --> 

                </span>

                

                <span style="float:right;">

                <form name='search' method='get'>

                  <input type='text' name='search_by' placeholder='Search Project Name' autocomplete='off' style="width:95px;" required>

                  <input type='submit' value='Search' class="btn btn-success btn-xs">

                </form>

                </span> 

              <?php if(isset($_GET['search_by'])) { // Show Only if Search Action Performed ?>

                <span style="float:right; padding-right:10px;">

                <button onClick='javascript:location.href="view_quotation.php"' class="btn btn-primary btn-xs">Refresh</button>

                </span> 

              <?php } ?>

                

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped">

                                        <thead> 

                                          <tr>

                                            <th>Sl. No</th>

                                            <th>Quotation No</th>

											<th>Project Type</th>

                                            <th>Project Name</th>                                            

                                            <th>Supplier Name</th>

                                            <th>Date Of Quotation</th>

                                            <th>Operations</th>

                                          </tr> 

                                        </thead> 

                                        <tbody>





<?php

// Pagination





    

    $query = mysqli_query($con, "SELECT COUNT(*) as num, x.*,y.`pname` FROM `prj_cs_quotation_original` x, `prj_project` y WHERE x.`prj_id` = y.`id` AND x.`status`='1' ORDER BY x.`id`");

    $total_pages = mysqli_fetch_array($query);

    $total_pages = $total_pages['num'];

  

    $limit = 100;                                 // How many items to show per page

    

  

  if(isset($_GET['page'])) { 

    $page = $_GET['page'];

  } else {

    $page = 0;

  }

  

    if($page) 

        $start = ($page - 1) * $limit;          // First item to display on this page

    else

        $start = 0;                             // If no page var is given, set start to 

   

   

    /* Setup page vars for display. */

    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.

    $prev = $page - 1;                          // Previous page is page - 1

  

    $first_number = $prev+1;                    // Mid Portion 

    $showing_limit = $first_number+2;           // Pagination

  

    $next = $showing_limit + 1;               // Next page is page + 1

  

    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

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

        if(isset($_GET['search_by'])) // For Search

          {

            $search_by = mysqli_real_escape_string($con,$_GET['search_by']);

                $pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection

                $result = mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_cs_quotation_original` x, `prj_project` y WHERE y.`pname` LIKE '%$search_by%' AND x.`prj_id` = y.`id` AND x.`status`='1' ORDER BY x.`id` DESC ");



          }

        else // For Normal

          {

            $test = "SELECT x.*,y.`pname`,a.`prj_type` FROM `prj_cs_quotation_original` x, `prj_project` y,`prj_rfq` z,`mstr_rate_rqst_type` a WHERE x.`prj_id` = y.`id` AND z.`prj_type`= a.`id` AND x.`rfq_no`= z.`id` AND x.`status`='1' ORDER BY x.`id` DESC limit $start,$limit";



            $result = mysqli_query($con,$test);

                        

                    }

                 // Modified later

  

    $total_results = mysqli_num_rows($result);

    if($total_results == 0) // Set For Record Not Found 

    {

      $Error_message="NO RECORDS FOUND.";

    }

   

$i=$start; 

    while($fetchp=mysqli_fetch_object($result))

      {

?>

                                      <tr> 

                                                <td><?php echo $i; ?></td> 

                                                <td><?php echo $fetchp->quote_no; ?></td>

												<td><?php echo $fetchp->prj_type; ?></td>

                                                <td><?php echo $fetchp->pname; ?></td>

                                                

                                                <td><?php echo $fetchp->supl_name; ?></td>

                                                <td><?php echo $fetchp->created_on; ?></td>

                                                

                                                <td nowrap>

                                                    <a href="view_quote.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                                                     <!-- <a href="rfq_quote_mnl.php?id=<?php //echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->

                                                    <!-- <a href="view_quotation.php?rid=<?php //echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->

                            

                   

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

 if(!isset($_GET['report_submit_by']))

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

