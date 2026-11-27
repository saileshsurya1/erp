<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>



<?php

if(isset($_GET['id'])) // Delete query

{

$id = $_GET['id'];

$del="UPDATE `prj_order` SET `status`='0' WHERE `id`=".$id;

$delsql = mysqli_query($con , $del);

if($delsql) { $delmsg="Order Deleted Successfully."; }

}

?>

<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>PO Details : Suryam Group</title>

  <!-- Bootstrap Core CSS -->



    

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









<!-- Data tables-->

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- // -->



<script>

$(document).ready(function() { 

  startclock ();

})

</script>



             <script>

$(document).ready(function() {

   

   

   $('#pro_id').DataTable({

   

    pagingType: "full_numbers",

    stateSave: true

   

   

   });

   

   

} );

</script>



<!-- <script>

    // data table search for each field...

    $(document).ready(function() {

        // Setup - add a text input to each footer cell

        $('#pro_id thead tr').clone(true).appendTo( '#pro_id thead' );

        $('#pro_id thead tr:eq(1) th').each( function (i) {

            var title = $(this).text();

            $(this).html( '<input type="text" placeholder="Search '+title+'" />' );

     

            $( 'input', this ).on( 'keyup change', function () {

                if ( table.column(i).search() !== this.value ) {

                    table

                    .column(i)

                    .search(this.value)

                    .draw();

                }

            } );

        } );

     

        var table = $('#pro_id').DataTable( {

            orderCellsTop: true,

            fixedHeader: true

        } );

    } );

</script>  --> 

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

                        <h4 class="page-header" style="color: brown;">PO Details</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

               

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

                    

                    <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                                <div class="row">

                 <form method="post" class="form-inline col-md-1 pull-right" style="text-align:right;" action="polistdownld_reprt.php"> 

                                    

                                    <input type="submit" name="podown_treport" value="Download" class="btn btn-warning btn-xs"> 

                                

                                </form> 



                                <form method="post" class="form-inline col-md-1 pull-right" style="text-align:right; " action="polistmaterialdownld_report.php"> 

                                    

                                    <input type="submit" name="podown_treport" value="Download with All" class="btn btn-warning btn-xs"> 

                                

                                </form>



                                <span style="float:right;">

                <form name='search' method='get'>

                  <input type='text' name='search_by' placeholder='Search PO/Supplier/Project' autocomplete='off' style="width:200px;" required>

                  <input type='submit' value='Search' class="btn btn-success btn-xs">

                </form>

                </span>

              <?php if(isset($_GET['search_by'])) { // Show Only if Search Action Performed ?>

                <span style="float:right; padding-right:10px;">

                <button onClick='javascript:location.href="po_list.php"' class="btn btn-primary btn-xs">Refresh</button>

                </span> 

              <?php } ?>

                                </div>

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped" style="width:100%;" border='2'>



                                        <thead> 



                                            <tr style="background-color:#a2fc8b;"> 



                                      <th>Sl.no</th>

                                      <th>PO Type</th>

                                      <th>PO No</th>

                                      <th>PO Date</th>

                                      <th>PO Value</th>

                                      <th>Project</th> 

                                      <th>Supplier Name</th>

                                      <th>Generated By</th>

                                      <th>Status</th>

                                      <th>Operations</th>

                                           </tr> 



                                        </thead> 



                                         <tbody>



                                            

<?php

// Pagination

    $getUrl = '';

    if(isset($_GET['search_by'])){

        $getUrl = 'search_by='.$_GET['search_by'];

    }





    

    

    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM `prj_po_order`");

    

    $total_pages = mysqli_fetch_array($query);

    $total_pages = $total_pages['num'];

  

    $limit = 50;                                 // How many items to show per page

    

  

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

      $pagination.= "<a href=\"?page=1&amp;$getUrl\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link

      $pagination.= "<a href=\"?page=$prev&amp;$getUrl\">« Previous</a> &nbsp;&nbsp;&nbsp;";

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

                  $pagination .= '<a href="?page='.$i.'&amp;'.$getUrl.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

          }

             }

    

    else

      {

             for($i = $first_number; $i <= $showing_limit; $i++)

             

              {

                 $pagination .= '<a href="?page='.$i.'&amp;'.$getUrl.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

          }

      }

    

        // Next button

        if ($page < $last_number)

        {

            $pagination.= "<a href=\"?page=$next&amp;$getUrl\">Next »</a> &nbsp;&nbsp;&nbsp;";

        $pagination.= "<a href=\"?page=$lastpage&amp;$getUrl\">Last »|</a>";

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

                //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection

                

                

                



                $result = mysqli_query($con,"SELECT y.*,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name` FROM `prj_po_order` y, `prj_project` z,  `mstr_emp` a,`prj_supplier` b WHERE (y.`po_no` LIKE '%$search_by%' OR z.`pname` LIKE '%$search_by%' OR b.`supplier_name` LIKE '%$search_by%') AND y.`approved_by` = a.`id` AND y.`prj_id` = z.`id`  AND y.`supl_name`=b.`id`  ORDER BY y.`id` DESC limit $start,$limit");  



          }

        else // For Normal

          {



            

                $result = mysqli_query($con,"SELECT y.*,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name` FROM `prj_po_order` y, `prj_project` z,  `mstr_emp` a,`prj_supplier` b WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id`  AND y.`supl_name`=b.`id`  ORDER BY y.`id` DESC limit $start,$limit");        

          }

        

        

          

    $total_results = mysqli_num_rows($result);

    if($total_results == 0) // Set For Record Not Found 

    {

      $Error_message="NO RECORDS FOUND.";

    }

   

$i=$start; 









                



                  



                  



                 







                       // $i=1;



                    while($fetchp=mysqli_fetch_object($result))







                        {



            if( $fetchp->currency == 'INR') { $currencycode = 'Rs.'; $currency = '';} 

          if( $fetchp->currency == 'USD') { $currencycode = '$'; $currency = '(USD)';} 

          if( $fetchp->currency == 'GBP') { $currencycode = '&pound;'; $currency = '(GBP)';}

          if( $fetchp->currency == 'CNY') { $currencycode = '&yen;'; $currency = '(CNY)';} 

          if( $fetchp->currency == 'EURO') { $currencycode = '&euro;'; $currency = '(EURO)';}           

         if( $fetchp->currency == NULL) { $currencycode = 'Rs.'; $currency = '';} 



                ?>





                                        <tr style="background-color:#f5f0f4;"> 



                               

                        <td><?php echo $i; ?></td> 

                        <td>

                          <?php

                            $pt =  $fetchp->po_type;

                            if($pt == 'po_order'){

                              echo "Purchase Order";

                            }if($pt == 'job_order'){

                              echo "Job Order";

                            }if($pt == 'asset_purchase_order'){

                              echo "Asset Purchase Order";

                            }

                          ?>

                        </td>

                        <td><?php echo $fetchp->po_no; ?></td>

                        <td><?php echo $fetchp->apprv_date; ?></td>

                        <td><?php echo $currencycode. ' ' .round($fetchp->total_sum_all). ' ' .$currency; ?></td>

                        <td style="width:250px;"><?php echo $fetchp->pname; ?></td>

                       

                        <td><?php echo $fetchp->supplier_name; ?></td>

                        <td><?php echo $fetchp->fullname; ?></td>

                        <td>

                          <?php

                          if($fetchp->follow_up_status == '4'){

                            echo "<b style='color:red;'>Cancelled</b>";

                          }

                            else{

                            if($fetchp->approve == '1'){

                              echo "<b style='color:green;'>Approved</b>";

                            }

                            if($fetchp->approve == '2'){

                              echo "<b style='color:orange;'>Hold</b>";

                            }

                            if($fetchp->approve == '3'){

                              echo "<b style='color:red;'>Cancelled</b>";

                            } 

                        }

                          ?>

                        </td>

                        <td nowrap>

                          <a target="_blank" class="btn btn-primary btn-xs" href="purchase_order.php?id=<?php echo $fetchp->id; ?>" style="text-decoration: none;"><b>VIEW</b></a>

                          <a target="_blank" class="btn btn-success btn-xs" href="print_po.php?id=<?php echo $fetchp->id; ?>" style="text-decoration: none;"><b>PRINT</b></a>

                          

                        </td>

                    </tr>





<?php $i++; } ?>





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

