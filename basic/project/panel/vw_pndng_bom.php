<?php require_once('../../auth.php'); ?>
 <!-- authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<?php 
  if (isset($_GET['upid'])) { // This one for Approval 
        
    $uid = $_GET['upid'];
        
    $appupd = mysqli_query($con,"UPDATE `prj_bill_material` SET `project_status` = '1' WHERE id = $uid");
    $msg = "All BOM Updated Successfully.";
    header( "refresh:3;url=vw_all_bom.php" );
  }
?>

<?php 
  if (isset($_GET['fnlid'])) { // This one for Approval 
        
    $uid = $_GET['fnlid'];
        
    $appupd = mysqli_query($con,"UPDATE `prj_bill_material` SET `fnl_aprv` = '1' WHERE id = $uid");
    $msg = "All BOM Approved Successfully.";
    header( "refresh:3;url=vw_all_bom.php" );
  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>BOM Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->
        		
        <link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
        $(document).ready(function() { 
          startclock ();
          $('#proid').DataTable();
        })
        </script>

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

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
                        <h4 class="page-header">Manage BOM</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
			<?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>"; } ?>		
	<div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <span> 
                    <a href="vw_all_bom.php" class="btn btn-info btn-xs"><b>All BOM</b></a>  
                    <a href="vw_pndng_bom.php" class="btn btn-default btn-md active"><b>Pending BOM</b></a>
                </span>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="table-responsive">
                    <!-- <span style="float: right;">
                        From Year: <input type="text" name="frdt" id="frdt" placeholder="From">
                        To Year: <input type="text" name="todt" id="todt" placeholder="To">
                    </span><br><br> -->
            <table id='proid' class="table table-striped" width="100%">
                <thead> 
        			<tr> 
        				<th>Sl.no</th>
        				<th>Project Name</th>
                        <th>Sub Project Name</th>
        				<th>Date</th>
                        <th>Status</th>
                        <th style="text-align:center;">Operations</th>
        			</tr> 
        		</thead> 
                <tbody>


<?php
    // Pagination

    $test = "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id`, y.`id` as pjid,z.* FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND ( z.`fnl_aprv` = '0' OR z.`purchase_status` = '0' OR z.`first_aprv_status` = '0' OR z.`second_aprv_status` = '0' ) ORDER BY z.`id` DESC";
    $result = mysqli_query($con,$test); // Modified later		
		
    $cnt = 1;

    while($fetchp=mysqli_fetch_object($result))
    {
?>
	<tr>
	    <td><?php echo $cnt; ?></td>
		<td><?php echo $fetchp->pname; ?></td>
        <td><?php echo $fetchp->spname; ?></td>
        <td><?php echo $fetchp->created_on; ?></td>
        <td>
            <?php
                if($fetchp->purchase_status == '0'){
                    echo "<b style='color:cadetblue;'>Pending with Purchase Team</b>";
                } 
                elseif($fetchp->fnl_aprv == '0'){
                    echo "<b style='color:red;'>Pending with Project Team</b>";
                }
                elseif($fetchp->first_aprv_status == '0'){
                    echo "<b style='color:orange;'>Pending for 1st Stage Approval</b>";
                }
                elseif($fetchp->second_aprv_status == '0'){
                    echo "<b style='color:green;'>Pending for 2nd Stage Approval</b>";
                }
            ?>
        </td>
        
		<td nowrap style="text-align:center;">
            <a href="view_bom_dtls.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>VIEW</b></a>

            <?php
                $st1 = mysqli_query($con,"SELECT COUNT(`material_name`) as smat FROM `prj_material_info` WHERE `project_id` = '$fetchp->pjid'");
                $ft1 = mysqli_fetch_object($st1);
                $smt1 = $ft1->smat;
                //echo $smt1;

                $st2 =  mysqli_query($con,"SELECT COUNT(material_name) as smat FROM prj_material_info WHERE project_id = '$fetchp->pjid' AND update_status = '1' ");
                $ft2 = mysqli_fetch_object($st2);

                $smt2 = $ft2->smat;
                //echo $smt2;


                if(($smt1 == $smt2) && ($fetchp->project_status == '0')){
            ?>

                <a href="vw_all_bom.php?upid=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>APPROVE</b></a>

            <?php } ?>

            <?php if($fetchp->fnl_aprv == '0' && $fetchp->purchase_status == '1'){ ?>
                <a href="vw_all_bom.php?fnlid=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>FINAL APPROVE</b></a>
            <?php } ?>

		</td>
	</tr> 
<?php $cnt++; } ?>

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
