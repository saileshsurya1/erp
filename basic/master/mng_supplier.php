<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">       

        <title>Manage Supplier : Suryam Group</title>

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
        <script src="../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->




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

 
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
               <?php require_once('../header.php'); // include Header Portion ?>
               
               <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Manage Supplier</h4>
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
                                    <div class="col-lg-1">
                                        <span><button onClick='javascript:location.href="add_supplier.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD SUPPLIER</button></span>
                                    </div>
                                    <div class="col-lg-6">
                                        <a href="mng_supplier.php" class="btn btn-default btn-md active">All</a>
                                        <a href="#" class="btn btn-info btn-xs">My Pending</a>
                                        <a href="#" class="btn btn-info btn-xs">Approved</a>
                                    </div>

                                  <div class="col-lg-2">                            
                                            <select name="material_type" class="form-control" id="material_type" onchange="showlist()">
                                                <option>Select Type</option>
                                                <option>Category</option>
                                                <option>Sub Category</option>
                                                <option>Group</option>
                                                <option>Sub Group</option>
                                            </select>
                                        </div>
                                <div class="col-lg-2">
                                    <select name="material_type" class="form-control" id="material_type">
                                    </select>
                                </div>                                                   
                     
                            </div>
                 
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                                       
                                                <th>Sl. No.</th>
                                                <th>Supplier</th>
                                                <th>Contact No.</th>
                                                <th>Email ID</th>                                                
                                                <th>Operations</th> 
                                                <th>Master Link</th> 
                                           

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

                                            
<?php 
                    $result = mysqli_query($con,"SELECT * FROM `pur_supplier` where `status`='1' ORDER BY `id` "); 
    $i = 1;
    while($fetch=mysqli_fetch_object($result))
        {
?>
                            <tr>
                                <td><?php echo $i; ?></td> 
                                <td><?php echo $fetch->supplier_name; ?></td>
                                <td><?php echo $fetch->supplier_contact; ?></td>
                                <td><?php echo str_replace(',','/n',$fetch->supplier_mail); ?></td>                                
                                <td>
                                    
                                    <a href="vw_supplier.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View and Update</b></a>
                                   
                                </td>
                                <td></td>
                            </tr>
<?php $i++; } ?>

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
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
