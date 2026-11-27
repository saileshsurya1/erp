<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title> Approved Tenders </title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
      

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
        <!--//Clock-->
		<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <link href="../css/startmin.css" rel="stylesheet">
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>
		
		

		<script>
$(document).ready(function() {
   
   
   $('#tend_tbl').DataTable({
   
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
                        <h4 class="page-header">Approved Tenders</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
				
									
		
                 
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='tend_tbl' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                                        
                           <th>#</th>
                            <th>TENDER NO.</th>
							<th>BIDDING</th>
							<th>ASSIGN DATE</th>
							<th>COSTING</th>
							<th>TARGET DATE OF COSTING</th>
							<th>TESTING</th>
							<th>TARGET DATE OF TESTING</th>
							<th>ASSIGNMENT</th>
							<!--<th>RAISE PAYMENT</th>-->
							<!--<th>PAYMENT STATUS</th>-->
							
                                                

                                            </tr> 
                               
                                        </thead> 

                                         <tbody>
										 
										 
   <?php
										 


      $result = mysqli_query($con,"SELECT x.*,y. `fullname` FROM  `tend_approve_tenders` x,`mstr_emp` y  WHERE x.`bid_by_id`=y.`id` AND x.`status`='1' ORDER BY x.`id` DESC"); 
	  
		$i=1;
    while($fetch=mysqli_fetch_object($result))
	  {
										 
										 
										 
		?>								 
										

                                        <tr style="background-color:#f5f0f4;">


                                                  <td><?php echo $i; ?></td>
                                                  <td><?php echo $fetch->tend_num; ?> </td>
                                                 <td><?php 
												 $bid= $fetch->bid_by_id; 
												 $bdiqr= mysqli_query($con, "select * FROM mstr_emp where id='$bid'");
												$fthbid = mysqli_fetch_object($bdiqr);
												echo $fthbid->fullname;
												?></td>
												<td>
												<?php echo $fetch->assign_date;?>
												</td>
                                                 <td><?php 
												 if($fetch->cost_by_id == 0){
												 echo "NA";
												 }
												 else{
												 //echo $fetch->cost_by_id
                                                       $cid= $fetch->cost_by_id; 
												 $cstqr= mysqli_query($con, "select * FROM mstr_emp where id='$cid'");
												$fthcst = mysqli_fetch_object($cstqr);
												echo $fthcst->fullname;
												 }
												 ?>
                           
                         </td>
												 <td><?php echo $fetch->trgcst_date; ?></td>
                                                  <td><?php //echo $fetch->test_by_id 
												  if($fetch->test_by_id == 0){
												 echo "NA";
												  }
												 else{
												 //echo $fetch->cost_by_id
                                                       $tid= $fetch->test_by_id; 
												 $tstqr= mysqli_query($con, "select * FROM mstr_emp where id='$tid'");
												$fthtst = mysqli_fetch_object($tstqr);
												echo $fthtst->fullname;
												 }
												  
												  ?></td>
												  <td><?php echo $fetch->trgtst_date; ?></td>
												  
                          <td>
												   <?php if($fetch->cost_by_id == 0 && $fetch->test_by_id == 0) { ?>
												   <a onClick="window.open('tend_assign.php?id=<?php echo $fetch->id; ?>', '_blank','width=700,height=500,height=500,top=50,left=350')" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Assign</b></a>
													<?php } else { 
													 //echo "Already Assigned";
                           ?>
                           <a onClick="window.open('tend_assign.php?tid=<?php echo $fetch->id; ?> && cstid=<?php echo $fetch->cost_by_id; ?>', '_blank','width=700,height=500,top=50,left=350')" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Re-Assign</b></a>

												<?php	 } ?>
                        <?php if ($fetch->cost_by_id !=0){ ?>
                          <a href="vwapvtnda.php?id=<?php echo $fetch->id; ?>" class="btn btn-warning btn-xs"><b>View</b></a> 
                     <?php } ?>
												   </td>
                                                   
												 
                                             

                                        </tr> 





                                     
<?php	 $i++;} ?>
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
		  
		
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->      

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
 </body>		  
	</html>
		  
        