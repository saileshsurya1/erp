<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage MRN : Suryam Group</title>

  <!-- Bootstrap Core CSS -->



    

    <!-- Bootstrap Core CSS -->



        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->



        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->



        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->



       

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



        <link href="../../css/startmin.css" rel="stylesheet">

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

       retrieve: true,

    paging: true,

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

                <section class="top-sec">

                <div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">Manage MRN</h4>

                            

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

               

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

                    

                    <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                                

                            <a href="mngmrn.php" class="btn btn-default btn-md active">ALL</a>  

                            <a href="pndng_mrn.php" class="btn btn-info btn-xs">My Pending</a>

                            <a href="followup_mrn.php" class="btn btn-info btn-xs">MRN Follow Up </a>

                            <a style="float:right; padding-left:10px;" href="mrndownld_reprt.php" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-xl" style="color:#28c76f;"></i></a> 

                            <span style="float:right;">

                <form name='search' method='get'>

                  <input type='text' name='search_by' placeholder='Search Invoice No./Supplier/Godown' autocomplete='off' style="width:200px;" required>

                  <input type='submit' value='Search' class="btn btn-success btn-xs">

                </form>

                </span>



              <?php if(isset($_GET['search_by'])) { // Show Only if Search Action Performed ?>

                <span style="float:right; padding-right:10px;">

                <button onClick='javascript:location.href="mngmrn.php"' class="btn btn-primary btn-xs">Refresh</button>

                </span>



              <?php } ?>

                           

                                

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped" style="width:100%;" border='2'>



                                        <thead> 



                                            <tr style="background-color:#a2fc8b;"> 



                                               <th>Sl. No.</th>

                                               <th>Supplier Name</th>

											   <th>Organisation Name</th>
											   
											   <th>PO No</th>
											   
											   <th>PR No</th>

                                                <th>Invoice Name</th>

                                                <th>Godown Name</th>



                                                <th>Arrival Date</th>

                                                <th>Contact No.</th>

                                                 <th>MRN No.</th>

                                                 <th>MRN Date</th>

                                                 <th>MRN Status</th>
                                                 
                                                 <th>Responsible Person</th>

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

    

    $query = mysqli_query($con, "SELECT COUNT(*) as num FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1'");

    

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

                

                

                $result = mysqli_query($con,"SELECT x.*,y.`inventory_name`,z.`supplier_name`, a.`fullname` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a WHERE (x.`inv_no` LIKE '%$search_by%' OR z.`supplier_name` LIKE '%$search_by%' OR y.`inventory_name` LIKE '%$search_by%') AND x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id`=x.`rspnb_prsn_id` ORDER BY x.`id` DESC limit $start,$limit");   



          }

        else // For Normal

          {



            

                $result = mysqli_query($con,"SELECT x.*,y.`inventory_name`,z.`supplier_name`, a.`fullname` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id`=x.`rspnb_prsn_id`  ORDER BY x.`id` DESC limit $start,$limit");         

          }

        

        

          

    $total_results = mysqli_num_rows($result);

    if($total_results == 0) // Set For Record Not Found 

    {

      $Error_message="NO RECORDS FOUND.";

    }

   

$i=$start; 









               



                  



                  



                 







                       // $i=1;



                    while($fetch=mysqli_fetch_object($result))







                        {

							//$results = mysqli_query($con,"SELECT c.`organisation` FROM `prj_mrn` x, `prj_dispatch` a,`prj_po_order` b,`prj_organisation` c WHERE x.`suplr_name_id` = ".$fetch->suplr_name_id." AND x.`godwn_id` = ".$fetch->godwn_id." AND a.`inv_no`= '".$fetch->inv_no."' AND a.`ref_unq_id` =b.`unique_id` AND b.`org_id` = c.`id` AND x.`status`='1' AND x.`id`=".$fetch->id);



                            $results = mysqli_query($con,"SELECT c.`organisation` FROM `prj_mrn` x, `prj_dispatch` a,`prj_organisation` c WHERE x.`suplr_name_id` = ".$fetch->suplr_name_id." AND x.`godwn_id` = ".$fetch->godwn_id." AND a.`inv_no`= '".$fetch->inv_no."' AND a.`ordr_dte` =x.`ordr_dt` AND a.`org_name_id` = c.`id` AND x.`status`='1' AND x.`id`=".$fetch->id);

$fetchs = mysqli_fetch_object($results);







                ?>





                                        <tr style="background-color:#f5f0f4;"> 



                                                <td><?php echo $i; ?></td>

                                                <td><?php echo $fetch->supplier_name; ?></td>

												<td><?php echo $fetchs->organisation; ?></td>
												
												<td><?php
												$pr_no = array();
												$po_no = array();
												$po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE y.`ref_inv_no` = '$fetch->inv_no' AND x.`suplr_name_id` = '$fetch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetch->unique_id' AND x.`status` = '1' AND y.`dispatched_qty_pr` <> '' GROUP BY y.`pr_no`");
					while ($ft_po = mysqli_fetch_object($po_qry)){
					    array_push($pr_no, $ft_po->pr_no);
					    array_push($po_no, $ft_po->ref_po_no);
					}
					echo implode('<br />', $po_no);
												?></td>
												<td><?php	echo implode('<br />', $pr_no);?></td>

                                                <td><?php echo $fetch->inv_no; ?></td>

                                                <td><?php echo $fetch->inventory_name; ?></td>

                                                <td><?php echo $fetch->arrival_dte; ?></td>

                                                <td><?php echo $fetch->dispatch_cntact_no; ?></td>

                                                <td><?php if($fetch->mrn_status == '0' ){ echo 'NA';} else { echo $fetch->mrn_no; }?></td>

                                                <td><?php if($fetch->mrn_dte == '0000-00-00'){ echo 'NA';} else{ echo $fetch->mrn_dte;} ?></td>

                                                <td><?php if ($fetch->mrn_status == '0'){ echo 'No';} else if($fetch->mrn_status ==  1) { echo 'Recheck';}else if($fetch->mrn_status ==  2){echo 'Submitted';} else{ echo 'Approved';} ?></td>
                                                
                                                <td><?php echo $fetch->fullname; ?></td>


                                                <td nowrap="">

                                                    <?php if($fetch->mrn_status == '0') {?>

                                  



                                                       <a href="vw_intial_mrn.php?id=<?php echo $fetch->id; ?>&u_id=<?php echo $fetch->unique_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>

                                                <?php } else{?>

                                                   

                                                    <a href="viewmrn.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>

                                                   

                                                    

                                                    <?php } ?>

                                                    <?php if($fetch->mrn_status == '3') {?>

                                                     <a href="printmrn.php?id=<?php echo $fetch->id; ?>" target="_blanck" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Print</b></a>

                                                         <?php } ?>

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

            </section>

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

