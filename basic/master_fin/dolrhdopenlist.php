<!-- start -->
<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dollar Assign : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">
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
    <!-- Data tables-->
        <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

<script>
  $(document).ready(function () {
    //Pagination numbers
    $('#dlrtbl').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>

</head>

<body>
   <div id="wrapper">

    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
     <?php require_once('../header.php'); // include Header Portion ?>
     <?php require_once('../menu.php'); // include Menu Portion ?>
    </nav>
        <div id="page-wrapper">
            <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Dollar Head Opening List</h4>
                    </div>

                    <!-- /.col-lg-12 -->
            </div>

            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height: 40px;">
              <div class="col-lg-12">
                <button onClick='javascript:location.href="dolrhdopen.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Dollar Head Opening</button>  
              </div>
            </div>

          <div class="panel-body">
            <div class="table-responsive">
              <table id="dlrtbl" class="table table-striped table-hover table-bordered">
                <thead>
                  <tr> 
                    <th>Sl. No.</th>
                    <th>Dollar Head Name</th>
                    <th>Amount Type</th>
                    <th>Opening Date</th>
                    <th>Amount</th>
                    <th>Edit</th>
                  </tr> 
                </thead>
                <tbody>
                  <?php
                  $result = mysqli_query($con,"SELECT x.*, y.`name`, y.`secname` FROM `dolr_head_opening` x, `dolr_head` y WHERE y.`id`=x.`dolrhd` and x.`status`='1' ORDER BY x.`id` desc");
                  $total_results = mysqli_num_rows($result); 
                  $st = 1;
                  while($fetch=mysqli_fetch_object($result))  
                  {?>
                    <tr>
                      <td><?php echo $st; ?></td>
                      <td><?php echo $fetch->name." ".$fetch->secname; ?></td>
                      <td><?php echo strtoupper($fetch->amnttyp); ?></td>
                      <td><?php echo $fetch->opening_date; ?></td>
                      <td>
                        <?php 
                        if($fetch->amnttyp=='credit'){ 
                          echo "<span class='text-success'><b> $fetch->amount </b></span>";
                        }
                        else{
                          echo "<span class='text-danger'><b> $fetch->amount </b></span>";
                        } ?>
                      </td>
                      <td><a class="btn btn-xs btn-default" href="dolrhdopen.php?id=<?php echo $fetch->id;?>"> EDIT </a></td>
                    </tr> 
                    <?php 
                    $st++;
                  }?>
                </tbody>
              </table>
            </div>
          <!-- /.table-responsive -->
          </div>
              <!-- panel body ends-->
        </div>
      </div>
    </div>

<!-- /row ends here -->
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
<!-- end -->

