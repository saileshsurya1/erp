<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Suppliers report : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
            $(document).ready(function() { 
              startclock ();
            })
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
                        <h4 class="page-header">Suppliers report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->		
					<div class="col-lg-12">
                        <div class="panel panel-default">
                      
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
											<tr> 
												<th>SL.</th>
                                                <th>Supplier</th>
                                                <th>Contact No.</th>
                                                <th>Dr.</th>
                                                <th>Cr.</th>
                                                <th>Closing</th>
                                                <th>GstIn</th>
                                                <th>Details Click</th>
                                              
											</tr>
										</thead> 
                                        <tbody>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT * from prj_supplier WHERE status='1'");
	
	/* supplier_name`, `sup_tin_no`, `supplier_contact`, `supplier_altno`, `contact_person`, `supplier_mail`, `supplier_address`, `suplr_pincode`, `supplier_pan`, `supply_details`, `supplier_bank`, `supplier_account`, `supplier_ifsc`, `created_on`, `status` */



    

        if(isset($_GET['lnaccsearch'])) // For Search
        {
            $lnaccsearch = mysqli_real_escape_string($con,$_GET['lnaccsearch']); // Prevent SQL-Injection

            $result = mysqli_query($con,"SELECT x.*, y.fullname FROM `fin_loan` x, `mstr_emp` y WHERE `laccn` LIKE '%$lnaccsearch%' AND x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");
            
        }
        else 
			// For Normal
            {
            
            $result = mysqli_query($con,"SELECT x.*, y.fullname FROM `fin_loan` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC limit 0,1");
            
        }
            
       
		
		

        $i=0;
        while($fetch=mysqli_fetch_object($result))
    	    {
				$supplier_name = $fetch['supplier_name'];
             $supplier_contact = $fetch['supplier_contact'];
    ?>
        <tr>
			<td><?php echo $i; ?></td>
            <td><?php echo $supplier_name; ?></td>
            <td><?php echo $supplier_contact; ?></td>
            <td><?php echo ""; ?></td>
			<td><?php echo ""; ?></td>
            <td><?php echo ""; ?></td>
            <td><?php echo $fetch->emistdt; ?></td>
            <td><?php echo $fetch->fullname; ?></td>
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
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

   

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

    </body>
</html>
