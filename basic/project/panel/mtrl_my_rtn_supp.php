<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['sbmtenqry'])){
    $updt_date = $_POST['updt_date'];
    $curnt_pstn = mysqli_real_escape_string($con,$_POST['curnt_pstn']);
    $smrn_no = $_POST['smrn_no'];
    $created_on = date('Y-m-d H:i:s');

    $sql = mysqli_query($con, "INSERT INTO `prj_rtrn_updates`(`smrn_no`, `updt_date`, `curnt_pstn`, `created_on`, `status`) VALUES ('$smrn_no', '$updt_date', '$curnt_pstn', '$created_on', '1')" );

    //$last_id = mysqli_insert_id($con);

    if($sql){

        $msg="Updated Current Position Successfully.";
    }
    else{ 
        $msg = "Not Added.";
    }

}
?>

<?php

if(isset($_POST['sbmtarv'])){
    $updt_date = $_POST['updt_date'];
    $curnt_pstn = mysqli_real_escape_string($con,$_POST['curnt_pstn']);
    $smrn_no = $_POST['smrn_no'];
    $created_on = date('Y-m-d H:i:s');

    $sql = mysqli_query($con, "INSERT INTO `prj_rtrn_updates`(`smrn_no`, `updt_date`, `curnt_pstn`, `created_on`, `status`) VALUES ('$smrn_no', '$updt_date', '$curnt_pstn', '$created_on', '1')" );

    //$last_id = mysqli_insert_id($con);

    if($sql){

        $msg="Updated Current Position Successfully.";

        $updt_qry = mysqli_query($con,"UPDATE prj_mtrl_rtrn_splr SET arvl_flag = '1' WHERE smrn_no = $smrn_no ");
    }
    else{ 
        $msg = "Not Added.";
    }

}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Material My Return to Supplier Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->


<!-- DATETIMEPICKER CDNs -->
            <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
            
            <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

<!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <script>
          $(document).ready(function() { 
            startclock ();
          })
        </script>

        <!-- <script>
          $(document).ready(function() { 
            startclock ();
            $('#proid').DataTable();
          })
        </script> -->

        <script>
           $(function () {
            $('#datetimepicker1').datetimepicker({
                format:'YYYY-MM-DD',
                widgetPositioning:{
                    horizontal: 'auto',
                    vertical: 'bottom'
                }
            });
          });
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
                        <h4 class="page-header">MATERIAL MY RETURN TO SUPPLIER DETAILS</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
      <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?> 
    <?php if(isset($_GET['msg'])) { echo "<i style=color:#D71313;>".$_GET['msg']."</i>"; } ?>   
  
          <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span>
                                    <button onclick="javascript:location.href='material_rtrn_suplr.php'" class="btn btn-success btn-xs" style="font-weight: bold;">MATERIAL RETURN TO SUPPLIER</button>
                                    <a href="mtrl_my_rtn_supp.php" class="btn btn-default btn-md active"><b>My Returns</b></a>  
                                    <a href="mtrl_my_rtn_supp_accep.php" class="btn btn-primary btn-xs"><b> Acceptance Pending</b></a> 
                                    <a href="mtrl_my_rtn_supp_reject.php" class="btn btn-danger btn-xs"><b>Rejected</b></a>
                                     
                                </span>
                
                                <span style="float:right;">
                                <!-- <form name='search' method='get'>
                                  <input type='text' name='search_by' placeholder='Search Name' autocomplete='off' style="width:95px;" required>
                                  <input type='submit' value='Search' class="btn btn-success btn-xs">
                                </form> -->
                                </span> 
              
                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive" style="overflow: unset;">
                                    <table class="table table-striped" id="proid">
                                        <thead> 
                                            <tr> 
                                                <th>Sl. No</th>
                                                <th>disp. Date</th>
                                                <th>Supplier</th>
                                                <th>Organisation</th>
                                                <th>Godown</th>
                                                <th>Created Date</th>
                                                <th>Operations</th>  
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php
        
            //$search_by = mysqli_real_escape_string($con,$_GET['search_by']);
            $pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
            $SQL="SELECT prj_mtrl_rtn_supp_svp.id,prj_mtrl_rtn_supp_svp.req_date,prj_mtrl_rtn_supp_svp.created_date,prj_organisation.organisation,
            prj_inventory.inventory_name,prj_supplier.supplier_name,prj_mtrl_rtn_supp_svp.appr_stat FROM prj_mtrl_rtn_supp_svp 
            INNER JOIN prj_organisation ON prj_mtrl_rtn_supp_svp.orgId = prj_organisation.id 
            INNER JOIN prj_inventory ON prj_mtrl_rtn_supp_svp.gdwnId = prj_inventory.id 
            INNER JOIN prj_supplier ON prj_mtrl_rtn_supp_svp.suplrId = prj_supplier.id 
            WHERE prj_mtrl_rtn_supp_svp.created_by = '$pm'";
            $result = mysqli_query($con,$SQL);

          
   
$i=1; 
    while($fetchp=mysqli_fetch_object($result))
      {
?>
        <tr> 
            <td><?php echo $i; ?></td> 
            <td><?php echo $fetchp->req_date; ?></td>
            <td><?php echo $fetchp->supplier_name; ?></td>
            <td><?php echo $fetchp->organisation; ?></td>
            <td><?php echo $fetchp->inventory_name; ?></td>
            <td><?php echo $fetchp->created_date; ?></td>
            <td><?php 
           if($fetchp->appr_stat == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                    if($fetchp->appr_stat == '0'){
                      echo "<b style='color:orange;'>Pending</b>";
                    }
                     
                    if($fetchp->appr_stat == '2'){
                      echo "<b style='color:red;'>Rejected </b>";
                    } 
                    
                    if($fetchp->appr_stat == '3'){
                      echo "<b style='color:orange;'>Final Stage Approval Pending </b>";
                    } 
         ?></td>
            
            <td nowrap>
                <a href="vw_mtrl_rtrn_dtls.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                <!-- <a href="vw_material_issue.php?rid=<?php echo $i; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> -->
            </td>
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
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->

       
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
