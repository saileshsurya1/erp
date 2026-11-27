<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dollar Assign : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>

        <![endif]-->
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

		

		<link rel="shortcut icon" href="../../images/favicon.png" />
		<!-- Data tables-->
        <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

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
	   <?php require_once('../../header.php'); // include Header Portion ?>
	   <?php require_once('../../menu.php'); // include Menu Portion ?>
    </nav>
        <div id="page-wrapper">
            <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Assign Dollar List</h4>
                    </div>

                    <!-- /.col-lg-12 -->
            </div>

            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height: 40px;">
              <div class="col-lg-12">
                <button onClick='javascript:location.href="dolrasign.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Assign Dollar</button>    
              </div>
            </div>
		<div class="panel-body">
           <div class="table-responsive">
              <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                      <tr> 
                          <th>Serial Number</th>
                          <th>Order Number</th>
                          <th>Order Date</th>
                          <th>Department</th>
                          <th>State</th>
                          <th>Work Type</th>
                          <th>Order Value</th>
                          <th>Collective Amount</th>
                          <th>Deduction Amount</th>
                          <th>Agreement %</th>
                          <th>Agreement Amnt</th>
                          <th>Collection %</th>
                          <th>Collection Amount</th>
                          <th>Operations</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php            

  //$result = mysqli_query($con,"SELECT * FROM `dolr_pymnt_entry` WHERE status='1' ORDER BY `id` desc ");
 $result = mysqli_query($con,"SELECT x.*,y.`ordr_no` as orderno,z.`sname`,a.`dprtmnt` as dept FROM `dolr_pymnt_entry` x,`dolr_ordr_gnrt` y,`prj_state` z,`dolr_dprtmnt` a WHERE x.`stateid`=z.`id` and x.`dprtmnt`=a.`id` and x.`ordr_no`=y.`id` and x.`status`='1'");
  $total_results = mysqli_num_rows($result); 
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        {  ?>
          <tr>
              <td align="center"><?php  echo $st; ?></td>
              <td align="center"><?php  echo $fetch->orderno; ?></td>
              <td align="center"><?php  echo $fetch->ordr_dt; ?></td>
              <td align="center">
                  <?php
                  echo $fetch->dept; ?>
              </td>
              <td align="center">
								<?php
								if($fetch->stateid!=0){
									echo $fetch->sname;
								}else{
									echo "NA";
								} ?>
              </td>
              <td align="center"><?php  echo $fetch->wrktyp; ?></td>
              <td align="center">&#8377; <?php  echo $fetch->ordr_val; ?></td>
              <td align="center">&#8377; <?php echo $fetch->coltvamnt; ?></td>
              <td align="center">&#8377; <?php echo $fetch->dedn_amnt; ?></td>
              <td align="center"><?php echo $fetch->agr_prcnt."%"; ?></td>
              <td align="center">&#8377; <?php echo $fetch->agr_amnt; ?></td>
              <td align="center"><?php echo $fetch->col_prcnt."%"; ?></td>
          	  <td align="center">&#8377; <?php echo $fetch->col_amnt; ?></td>
              <td align="center">
                <?php 
                      $created_by=$fetch->created_by;
                      $sessionid=$_SESSION['ERP_SESS_ID'];
                      if($created_by==$sessionid ){?>
                <a href="dolrasign.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
               <?php } ?>
                
                <a href="viewdlrpymntasign.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
              </td>
          </tr> 
    <?php $st++; 
        }
       // Error Message For Record Not Found.
?>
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



<?php require_once('../../footer.php'); ?>



   </div>

<!-- /#wrapper -->

 <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->     
        <script src="../../js/startmin.js"></script>
</body>

</html>