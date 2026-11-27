<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">       

        <title>Invoice List : Suryam Group</title>
  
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

           $('#po_no').keyup(function(){                  
                    var search = $(this).val();                    
                    $('table tbody tr').hide();
                   
                    /*var len = $('table tbody tr:not(.notfound) td:nth-child(4):contains("'+search+'")').length; 
                                                        
                    if(len > 0){
                      $('table tbody tr:not(.notfound) td:contains("'+search+'")').each(function(){
                          $(this).closest('tr').show();
                      });
                    }else{
                      $('.notfound').show();
                    }  */

                    $.ajax({
                 type: 'POST',                 
                 data: { poid : search },                 
                    url:"get_powise_invoice.php",
                    success:function(response) {
                      var resp = $.trim(response);
                      
                      $('table tbody').html(resp);
                    }
                  });                       
                }); 
        } );

        
        </script>
        <style>
        .notfound{
            display: none;
          }
      </style>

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
                        <h4 class="page-header">Invoice List</h4>
                            
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                    
                    <div class="col-lg-12">
<div class="panel panel-default">

                            <div class="panel-heading" >
                                <div class="row">                       
                            <div class="col-lg-4">
                        
                <form name='search' method='get'>
                  <input type='text' name='search_by' placeholder='Search Invoice No./Supplier/Godown' autocomplete='off' style="width:200px;" required>
                  <input type='submit' value='Search' class="btn btn-success btn-xs">
                </form>
                
              <?php if(isset($_GET['search_by'])) { // Show Only if Search Action Performed ?>
                <span style="float:right; padding-right:10px;">
                <button onClick='javascript:location.href="invoicelist.php"' class="btn btn-primary btn-xs">Refresh</button>
                </span> 
              <?php } ?>

          </div>
              <div class="col-lg-3">
                            
                                <input type="text" name="po_no" id="po_no" class="form-control" placeholder="Search by PO Number" />
                                                    
                     
                            </div>
                        </div>
                             </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">                      
                            
                                <div class="table-responsive">
                                    <table class="table table-striped" style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                               <th>Sl. No.</th>
                                               <th>Invoice Date</th>
                                               <th>Invoice Name</th>
											   <th>PO No.</th>
                                                <th>Organisation</th>
                                                <th>Godown Name</th>
                                                <th>Supplier Name</th>
                                                                                                 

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
                
                //$result = mysqli_query($con,"SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, b.`pname`, c.`organisation`, a.`unique_id` as unqId FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `prj_dispatch` a, `prj_project` b, `prj_organisation` c WHERE (x.`inv_no` LIKE '%$search_by%' OR z.`supplier_name` LIKE '%$search_by%' OR y.`inventory_name` LIKE '%$search_by%') AND x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`inv_no`= x.`inv_no` AND a.`suplr_name_id`= x.`suplr_name_id` AND a.`org_name_id` = c.`id` AND b.`id` = a.`prj_id` AND x.`status`='1' AND a.`status`='1'  GROUP BY a.`unique_id` ORDER BY x.`id` DESC limit $start,$limit");

                 $result = mysqli_query($con,"SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, c.`organisation`, a.`unique_id` as unqId FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `prj_dispatch` a, `prj_organisation` c WHERE (x.`inv_no` LIKE '%$search_by%' OR z.`supplier_name` LIKE '%$search_by%' OR y.`inventory_name` LIKE '%$search_by%') AND x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`inv_no`= x.`inv_no` AND a.`suplr_name_id`= x.`suplr_name_id` AND a.`ordr_dte`= x.`ordr_dt` AND a.`org_name_id` = c.`id` AND x.`status`='1' AND a.`status`='1'  ORDER BY x.`id` DESC limit $start,$limit");

          }
        else // For Normal
          {

            //$result = mysqli_query($con,"SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, b.`pname`, c.`organisation`, a.`unique_id` as unqId FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `prj_dispatch` a, `prj_project` b, `prj_organisation` c WHERE  x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`inv_no`= x.`inv_no` AND a.`suplr_name_id`= x.`suplr_name_id` AND a.`org_name_id` = c.`id` AND b.`id` = a.`prj_id` AND x.`status`='1' AND a.`status`='1'  GROUP BY a.`unique_id` ORDER BY x.`id` DESC limit $start,$limit");

            $result = mysqli_query($con,"SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, c.`organisation`, a.`unique_id` as unqId FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `prj_dispatch` a, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`inv_no`= x.`inv_no` AND a.`suplr_name_id`= x.`suplr_name_id` AND a.`ordr_dte`= x.`ordr_dt` AND a.`org_name_id` = c.`id` AND x.`status`='1' AND a.`status`='1'  ORDER BY x.`id` DESC limit $start,$limit");
                        
          }
        
        
          
    $total_results = mysqli_num_rows($result);
    if($total_results == 0) // Set For Record Not Found 
    {
      $Error_message="NO RECORDS FOUND.";
    }
   
$i=$start; 

                
                        
                    while($fetch=mysqli_fetch_object($result))
                        {
                           
                            $po_array = array();
 //echo "SELECT DISTINCT(`po_no`) FROM `prj_dispatch_initial_po_material` WHERE `ref_inv_no` ='$fetch->inv_no' AND `unique_id` = '$fetch->unique_id' AND `status` = '1' AND `dispatched_qty` > 0"; exit;
                            $results1 = mysqli_query($con,"SELECT DISTINCT(`po_no`) FROM `prj_dispatch_initial_po_material` WHERE `ref_inv_no`= '$fetch->inv_no' AND `unique_id`= '$fetch->unqId' AND `dispatched_qty` > 0"); 
                            while($fet1=mysqli_fetch_object($results1)){

                                $po_details = mysqli_query($con,"SELECT `id` FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$fet1->po_no'");
                           
                                $pr_ftch= mysqli_fetch_object($po_details);

                                $poIds = '<a class="openpomodal" data-toggle="modal" data-target="#poopenmodal"  data-poid="'.$pr_ftch->id.'" style="cursor: pointer; ">'.$fet1->po_no.'</a>';
                                $po_array[] = trim($poIds);
                            }
                            $po_string=implode(",", $po_array);
                            $po_string=trim($po_string);
                            
							
                ?>

                                        <tr style="background-color:#f5f0f4;"> 

                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetch->invc_dte; ?></td>
                                                <td><?php echo $fetch->inv_no; ?></td>
                                                <td><?php echo $po_string; ?></td>
                                                <td><?php echo $fetch->organisation; ?></td>
                                                <td><?php echo $fetch->inventory_name; ?></td>
                                                <td><?php echo $fetch->supplier_name; ?></td>
                                                

                                        </tr> 

<?php $i++; }?>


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
            <div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title">PO Details</h4>
               </div>
               <div class="modal-body">
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
               </div>
            </div>
            <!-- /.modal-content -->
         </div>
         <!-- /.modal-dialog -->
      </div>
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <script type="text/javascript">
         $('.openpomodal').on('click',function() {
           var poid = $(this).data("poid");
            $.ajax({
                 type: 'POST',
                 url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",
                 data: { poid : poid },
                 cache: false,
                 success: function(html){
                   $("#poopenmodal").find(".modal-body").empty();
                   $("#poopenmodal").find(".modal-body").append(html);
               }
             });
         });
      </script>       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>