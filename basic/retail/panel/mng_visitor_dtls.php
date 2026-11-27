
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Visitor Details : Suryam Group</title>

        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <link href="../../css/timeline.css" rel="stylesheet">
        

        <link href="../../css/morris.css" rel="stylesheet">

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <script src="../../js/jquery.min.js"></script>

        <script src="../../js/bootstrap.min.js"></script> 

        <link rel="shortcut icon" href="images/favicon.png" />


        <script src="../../js/clock.js" type="text/javascript"></script>




<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <link href="../../css/startmin.css" rel="stylesheet">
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

<script>
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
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
                        <h4 class="page-header">Manage Visit Details [ Visit Per Firm ]</h4>
                   
                    </div>
                </div>
               
                <div class="row">
                <!-- Body Starts Here -->    
                 <?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>"; } ?>    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                
                 <span><button onClick='javascript:location.href="add_visitor.php"' class="btn btn-success btn-xs" style="font-weight: bold;">NEW VISITOR</button></span>
                  <span style="float:right"><button onClick='javascript:location.href="visitor_dtls.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Visitor Details</button></span>

               
            
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                               <th>Sl.No.</th>
                                               <th>Customer</th>
                                                <th>Route</th>
                                                <th>Location</th>
                                                <th>Last Visited Date & Time</th>
                                                <th>Total Visit</th>
                                                <th>Operation</th>

                                                

                                            </tr> 

                                        </thead>
                                         <tbody> 
             <?php   $query=mysqli_query($con,"SELECT x.*,count(*) as firm_visit, y.firm as firmname , w.sname as statename  from rtl_add_visitor x, rtl_add_retailer y, rtl_route z, prj_state w where x.retailer= y.id and x.route=z.id and z.state = w.id  and x.status='1' GROUP BY y.`firm`");
                     $i=1; 
                   while($fetch=mysqli_fetch_object($query))
                   {


                ?>

                                        <tr>
    
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $fetch->firmname; ?></td>
                                                    <td><?php echo "Route No - ".$fetch->route." [ ".$fetch->statename." ] "; ?></td>
                                                    <td><?php echo $fetch->loc; ?></td>
                                                    <td><?php echo $fetch->visitor_date; ?></td>
                                                    <td><?php echo $fetch->firm_visit; ?> </td>
                                               

                                                    <td><a href="view_visitor_dtls.php?id=<?php echo $fetch->id; ?>&retail=<?php echo $fetch->retailer; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                                            </td>
                                                </tr>

                <?php
                    $i++;
                   }

                 ?>
                   
                                    </tbody>                                         

                                    </table>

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


<?php // and x.visitor_id='".$_SESSION['ERP_SESS_ID']."'?>