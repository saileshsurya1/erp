<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<!--
    ::Page Nomenclature::
    # Module Name: Master
    # Page Name: Manage Project Type (mngproject_type.php)
    # About Page: This page is used manage Project types what are used in different modules.
    # Creation By: Satya
    # Creation Date: 25/03/2023
    # Modification By:    ---/.Not Yet./---
    # Modification Date: ---/.Not Yet./---
    # Linked Page(s): 
    # Database Tables: module_project_type.sql 
  -->

<!-- // Delete query -->
<?php
if(isset($_GET['id'])) 
{
$id = $_GET['id'];
$del="UPDATE `module_project_type` SET `status`='0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { 
  $delmsg="Segment Type Deleted Successfully.";
  echo"<script>";
  echo"document.location='mng_segment.php?success=".$delmsg."'";
  echo"</script>"; 
}
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Segment : Suryam Group</title>
      <!-- Bootstrap Core CSS -->                <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->                    <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->                    <link href="../css/timeline.css" rel="stylesheet">     
      <!-- Morris Charts CSS -->              <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->                  <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- Custom CSS -->                   <link href="../css/startmin.css" rel="stylesheet">	
      <!-- jQuery -->                     <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript --> <script src="../js/bootstrap.min.js"></script>
      <!--Clock-->                      <script src="../js/clock.js" type="text/javascript"></script>

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->

    <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <!-- // -->
    <!-- SweetAlert -->
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script> 
      <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css'></link>  
      <link rel="shortcut icon" href="../images/favicon.png" />
    <!-- Clock -->
      <script>
        $(document).ready(function() { 
          startclock ();
        })
      </script>
    <!-- DataTable -->
      <script>
        $(document).ready(function() {  
          startclock ();
          $('#datatable').DataTable();
        })
      </script>
  </head>
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #1d4575;">      
			  <?php require_once ('../header.php'); // include Header Portion ?>
			  <?php require_once('../menu.php');   // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
				<div class="row"><div class="col-lg-12"><h4 class="page-header">Manage Project Type</h4></div></div>    <!-- /.row -->
        <div class="row">    
          <!-- Body Starts Here -->   
          <!-- SweetAlert --> 
          <span>                 <!-- // Check if a success message should be displayed -->
            <?php if (isset($_GET['success'])) { ?>
              <script>
                swal.fire({
                  title:'Done',
                  text: 'Response will be close in 3 sec automatically', 
                  icon: 'success',
                  timer: 3000,
                  timerProgressBar: true,
                  showConfirmButton: false,
                  allowOutsideClick: false
                }).then((result) => {         // Redirected into the same page
                  if (result.dismiss === Swal.DismissReason.timer) {
                    // Redirect to homepage
                    window.location.href = 'mngproject_type.php';
                  }
                });
              </script>
            <?php } ?>
          </span>
        <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                <span><button onClick='javascript:location.href="add_prjtype.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD PROJECT TYPE</button></span>
							</div>                            <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped" role="grid" id="datatable">
                    <thead> 
											<tr> 
												<th>SL.NO.</th>
												<th>PROJECT TYPE</th>
												<th>CREATED ON</th>
												<th>ACTION</th>
											</tr> 
										</thead> 
                    <tbody>
                      <?php
                      $result = mysqli_query($con,"SELECT * FROM `module_project_type` WHERE `status`='1' ORDER BY `prj_type` ASC");
                      $total_results = mysqli_num_rows($result);

                      if($total_results == 0){ $Error_message="NO RECORDS FOUND."; }           // Set For Record Not Found 
                    
                      $i=1; 
                      while($fetch=mysqli_fetch_object($result)) {  ?>
                        <tr> 
                          <td><?php echo $i; ?></td> 
                          <td><?php echo $fetch->prj_type; ?></td>
                          <td><?php echo $fetch->created_on; ?></td>
                          <td>
                            <a href="add_prjtype.php?id=<?php echo $fetch->id; ?>" class="btn btn-warning btn-xs"><b>Edit</b></a>
                            <a href="mngproject_type.php?id=<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a>
                          </td>
                        </tr> 
                      <?php $i++; } ?>
                    </tbody>
                  </table>
                </div>       <!-- //.table-responsive -->
              </div>        <!-- //.panel-body -->
            </div>         <!-- //.panel -->
          </div>					<!-- //.Body Ends Here -->    	
        </div>           <!-- //.row -->
      </div>            <!-- //.page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>            <!-- //.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->        <script src="../js/startmin.js"></script>
  </body>
</html>

