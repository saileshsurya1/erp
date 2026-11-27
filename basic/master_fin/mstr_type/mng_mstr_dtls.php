<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>

<!--
  ::Page Nomenclature::
  # Module Name: Master
  # Page Name: Manage Master Details (mng_mstr_dtls.php)
  # About Page: This page is used manage master types Details.
  # Creation By: Satya
  # Creation Date: 29/03/2023
  # Modification By:    ---/.Not Yet./---
  # Modification Date: ---/.Not Yet./---
  # Linked Page(s): add_mstr_type_dtls.php
  # Database Tables: master_type_dtls.sql 
-->

<!-- // Delete query -->
  <?php
    if(isset($_GET['id'])) 
    {
      $id = $_GET['id'];
      $check_status = mysqli_query($con, "SELECT * FROM `master_type_dtls` WHERE id ='".$id."'");
      $ftch_sts = mysqli_fetch_object($check_status);
      if($ftch_sts->status == 1){
        $del="UPDATE `master_type_dtls` SET `status`='0' WHERE `id`=".$id;
        $delsql = mysqli_query($con , $del);
        if($delsql) { 
          $delmsg="Inactive";
          echo"<script>";
          echo"document.location='mng_mstr_dtls.php?success=".$delmsg."'";
          echo"</script>"; 
        }
      }else if($ftch_sts->status == 0){
        $del="UPDATE `master_type_dtls` SET `status`='1' WHERE `id`=".$id;
        $delsql = mysqli_query($con , $del);
        if($delsql) { 
          $delmsg="Activated";
          echo"<script>";
          echo"document.location='mng_mstr_dtls.php?success=".$delmsg."'";
          echo"</script>"; 
        }
      }
    }
  ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Master : Suryam Group</title>
      <!-- Bootstrap Core CSS -->                <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->                    <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->                    <link href="../../css/timeline.css" rel="stylesheet">     
      <!-- Morris Charts CSS -->              <link href="../../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->                  <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- Custom CSS -->                   <link href="../../css/startmin.css" rel="stylesheet">	
      <!-- jQuery -->                     <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript --> <script src="../../js/bootstrap.min.js"></script>
      <!--Clock-->                      <script src="../../js/clock.js" type="text/javascript"></script>

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->

      <!-- Data tables-->
      <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
      <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
      <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
    <!-- // -->
    <!-- SweetAlert -->
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script> 
      <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css'></link>  
      <link rel="shortcut icon" href="../../images/favicon.png" />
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
    <!-- message = status Confirmation -->
      <script>
        function confirmAction(status, id) {
          var message = (status == 0) ? 'Are you sure to activate?' : 'Are you sure to Inactive?';
          if (confirm(message)) {
            location.href = 'mng_mstr_dtls.php?id=' + id;
          }
        }
      </script>
  </head>
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #1d4575;">      
			  <?php require_once ('../../header.php'); // include Header Portion ?>
			  <?php require_once('../../menu.php');   // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
				<div class="row"><div class="col-lg-12"><h4 class="page-header">Manage Master Type Details</h4></div></div>    <!-- /.row -->
        <div class="row">    
          <!-- Body Starts Here -->   
           
          <span>                 <!-- SweetAlert -->
            <?php if (isset($_GET['success'])) { ?>         <!--  Check if a success message should be displayed -->
              <script>
                // document.addEventListener('DOMContentLoaded', function() {
                //   const status = "<?php echo $_GET['success']; ?>";
                //   if (sessionStorage.getItem('sweetAlertDisplayed') !== 'true' && status) { // Check if the Sweet Alert has already been displayed
                    swal.fire({
                      title:'Done',
                      text: 'Your Action Duly Accomplished ☞', 
                      icon: 'success',
                      timerProgressBar: true,
                      showConfirmButton: true,
                      allowOutsideClick: true
                    });
                // sessionStorage.setItem('sweetAlertDisplayed', 'true'); // Set the flag indicating that the Sweet Alert has been displayed
                //   }
                // });
              </script>
            <?php } ?>
          </span>
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                <span><button onClick='javascript:location.href="add_mstr_type_dtls.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD MASTER TYPE DETAILS</button></span>
							</div>                            <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-display" role="grid" id="datatable">
                    <thead> 
                      <tr> 
                        <th>SL.NO.</th>
                        <th>MASTER TYPE</th>
                        <th>DETAILS</th>
                        <th>CREATED ON</th>
                        <th>CREATED BY</th>
                        <th>OPERATION</th>
                      </tr> 
                    </thead> 
                    <tbody>
                      <?php
                      $result = mysqli_query($con,"SELECT * FROM `master_type_dtls` GROUP BY parent_id ORDER BY `created_on` DESC");
                      $total_results = mysqli_num_rows($result);

                      if($total_results == 0){ $Error_message="NO RECORDS FOUND."; }           // Set For Record Not Found 
                    
                      $i=1; 
                      while($fetch=mysqli_fetch_object($result)) {  ?>
                        <tr <?php if ($fetch->status == 0) {echo 'style="background: linear-gradient(137deg, rgba(251,22,2,0.1517857142857143) 1%, rgba(251,250,250,1) 63%);color:#be2020;"';}?>> 
                          <td><?php echo $i; ?></td> 
                          <td>
                            <?php 
                              $mstype = mysqli_query($con,"SELECT * FROM `master_type` WHERE id ='".$fetch->parent_id."'");
                              $fetch_mstype = mysqli_fetch_object($mstype);
                              echo $fetch_mstype->mstr_type;
                            ?>
                          </td>
                          <td>
                            <?php
                              $result2 = mysqli_query($con, "SELECT mstr_type_value FROM `master_type_dtls` WHERE parent_id ='" . $fetch->parent_id . "'");
                              for ($i = 0; $i < 3 && $fetchmt = mysqli_fetch_object($result2); $i++) {  //run the loop for three times only.
                                echo $fetchmt->mstr_type_value;
                                if ($i < 3 && mysqli_num_rows($result2) - 1) {                          // print (,) after each loop execution - 1
                                  echo ', ';
                                }
                              }echo 'etc.';
                              //print (ect.) on exit the loop
                            ?>
                          </td>
                          <td><?php echo $fetch->created_on;?></td>
                          <td>
                            <?php 
                              $creator = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id ='".$fetch->created_by."'");
                              $fetch_creator = mysqli_fetch_object($creator);
                              echo $fetch_creator->fullname;
                            ?>
                          </td>
                          <td>
                          <?php  if($fetch->status == 1) { ?> <a href="vw_mstr_type_dtls.php?id=<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs"><b>View</b></a> <?php }?>
                          <?php  if($fetch->status == 1) { ?> <a href="add_mstr_type_dtls.php?id=<?php echo $fetch->id; ?>" class="btn btn-warning btn-xs"><b>Edit</b></a> <?php }?>
                            <button onclick="confirmAction(<?php echo $fetch->status; ?>, <?php echo $fetch->id; ?>)" class="btn btn-<?php echo ($fetch->status == 0) ? 'success' : 'danger'; ?> btn-xs btn-toggle">
                              <?php echo ($fetch->status == 0) ? 'Activate' : 'Inactive'; ?>
                            </button>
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
      <?php require_once('../../footer.php'); ?>
    </div>            <!-- //.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->        <script src="../../js/startmin.js"></script>
  </body>
</html>