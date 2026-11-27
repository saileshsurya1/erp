<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
  if(isset($_POST['approve'])){

   $bulk_id= $_GET['bulk_id']; 
  $upaprv=mysqli_query($con, "UPDATE `tend_bulk_files` SET `approval_list`='2' WHERE id =$bulk_id");
  // For Approve approval_list status is 2
  if($upaprv){
    $msg = "Bulk files Has Been Approve";
     header("Location:bulk_pending.php?msg=$msg");

  }
  else{
   $msg = "Bulk files can't be Approve";
   }
  }
?>
<?php 
  if(isset($_POST['rejecth'])){

  $bulk_id= $_GET['bulk_id']; 
  $uprject=mysqli_query($con, "DELETE FROM `tend_bulk_files` WHERE id =$bulk_id");
  if($uprject){ 
    $dtlsc= mysqli_query($con, "DELETE FROM `tend_sview_bulk_apv` WHERE bulk_id =$bulk_id");

    $msg = "Bulk files has been Rejected";
     header("Location:bulk_pending.php?msg=$msg");
  }
  else{

   $msg = "Bulk files can't be Rejected";
   }
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>View Pending Bulk Files : Suryam Group</title>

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
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script> -->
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
           
             <h4 class="page-header" style="color: #752c2c;">View Pending Bulk Files</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
        <span style="float:right;">
          <a href="bulk_pending.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
        </span>
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            <?php 
                $id= $_GET['bulk_id'];
            $slh=mysqli_query($con, "SELECT * FROM `tend_bulk_files` WHERE `id`='$id'");
              $fetcpj=mysqli_fetch_object($slh); 

            ?>
            <fieldset style="margin-left: 10px;">
              <br><br>
               <div class="col-lg-12">
                                   
                                    <div class="form-group">
                                      <label style="text-decoration: underline;"></label>
                                      <table class="table table-bordered">
                                        <thead>
                                          <tr style="color: #900c09;">
                                            <th>#</th>
                                            <th>TDR</th>
                                            <th>Tendering Authority</th>
                                            <th>Tender Brief/Name of Work</th>
                                            <th>Document Fees</th>
                                            <th>EMD</th>
                                            <th>Tender Amount</th>
                                            <th>Location</th>
                                            <th>State</th>
                                            <th>Due Date</th>
                                            <th>Tender No</th>
                                          </tr>
                                        </thead>
                                        <?php
                                          $id=$_GET['bulk_id'];
                                          $slno = 1;
                                          $que = mysqli_query($con, "SELECT * FROM `tend_sview_bulk_apv` WHERE  `bulk_id`='$id'");

                                          $count = mysqli_num_rows($que);

                                          if ($count > 0) {
                                             while ($vwresult = mysqli_fetch_object($que)) {
                                        ?>
                                        <tbody>
                                          <tr>
                                            <td><?php echo $slno; ?></td>
                                            <td><?php echo $vwresult->tdr; ?></td>
                                            <td><?php echo $vwresult->tender_authour; ?></td>
                                            <td><?php echo $vwresult->tend_brief; ?></td>
                                            <td><?php echo $vwresult->b_documentfees; ?></td>
                                            <td><?php echo $vwresult->b_emd; ?></td>
                                            <td><?php echo $vwresult->tend_bamount; ?></td>
                                            <td><?php echo $vwresult->bulk_location; ?></td>
                                            <td><?php echo $vwresult->b_state; ?></td>
                                            <td><?php echo $vwresult->b_due_date; ?></td>
                                            <td><?php echo $vwresult->b_tenderno; ?></td>
                                          </tr>
                                        </tbody>
                                        <?php
                                            $slno++;
                                            }
                                          }
                                        ?>
                                      </table>
                                    </div>
                                
               </div>      
            </fieldset><br>
             <input type="submit" name="rejecth" id="rejecth" value="Reject" style="float: right;" class="btn btn-danger btn-xs">
            <input type="submit" name="approve" id="approve" value="Approve" style="float: right;" class="btn btn-success btn-xs">
           
        </form>
        
        <p style="padding-top:20px;">&nbsp;</p>
              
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
