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
       

        <title>Material Return to Supplier Details: Suryam Group</title>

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
                        <h4 class="page-header">MATERIAL RETURN TO SUPPLIER DETAILS</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
      <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   
          <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span>
                                    <button onclick="javascript:location.href='material_rtrn_suplr.php'" class="btn btn-success btn-xs" style="font-weight: bold;">MATERIAL RETURN TO SUPPLIER</button>
                                    <!-- <a href="dpr_check.php" class="btn btn-success btn-xs">ADD DAILY REPORT</a> --> 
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
                                                <th>SMRN No</th>
                                                <th>Date</th>
                                                <th>Issued By</th>
                                                <th>Supplier</th>
                                                <th>Consignment No</th>
                                                <th>Vehicle No</th>
                                                <th>Status</th>
                                                <th>Operations</th>  
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php
        
            //$search_by = mysqli_real_escape_string($con,$_GET['search_by']);
            //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
            $result = mysqli_query($con,"SELECT x.*, d.`fullname`, e.`supplier_name` FROM `prj_mtrl_rtrn_splr` x, `mstr_emp` d, `prj_supplier` e WHERE x.`created_by` = d.`id` AND x.`suplr_id` = e.`id` ORDER BY x.`smrn_no` DESC");

          
   
$i=1; 
    while($fetchp=mysqli_fetch_object($result))
      {
?>
        <tr> 
            <td><?php echo $i; ?></td> 
            <td><?php echo $fetchp->smrn_no; ?></td>
            <td><?php echo $fetchp->req_date; ?></td>
            <td><?php echo $fetchp->fullname; ?></td>
            <td><?php echo $fetchp->supplier_name; ?></td>
            <td><?php echo $fetchp->cnsgn_no; ?></td>
            <td><?php echo $fetchp->vhcl; ?></td>
            <td></td>
            
            <td nowrap>
                <a href="vw_mtrl_rtrn_dtls.php?id=<?php echo $i; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                <a href="material_rtrn_suplr.php?id=<?php echo $fetchp->smrn_no; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                <?php $av = $fetchp->arvl_flag; if($av == 0){ ?>
                    <button id="flw_up<?php echo $i; ?>" class="btn btn-success btn-xs"><strong>Followup</strong></button>
                <?php } ?>
            
                <!-- <a href="vw_material_issue.php?rid=<?php echo $i; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> -->
            </td>
        </tr> 



<tr> 
    <td colspan='12'>
    <table class="table table-striped" id="showdetail<?php echo $i; ?>" border='5' bordercolor="darkred">
        <tr>

        <td colspan='6'>

        <form name="reporting" method="post">
    <input type="hidden" name="smrn_no" value="<?php echo $fetchp->smrn_no; ?>"> 
    <input type="hidden" name="mod_by" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> 

    <div class="col-lg-12">
        <div class="col-lg-4">
            <div class="form-group">
                <label for="follow_msg">Date</label>
                <div class='input-group date' id='datetimepicker1'>
                    <input type="text" class="form-control" name="updt_date" id="updt_date" placeholder="Enter Date" autocomplete="off">
                    <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="form-group">
                <label for="e_status">Current Position</label>
                <input type="text" name="curnt_pstn" id="curnt_pstn" class="form-control" placeholder="Update Current Position">
            </div>
        </div>
    <div class="col-lg-4">
    &nbsp;
    </div>
    
</div>
    
<input type="submit" name="sbmtenqry" id="sbmtenqry" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
<input type="submit" name="sbmtarv" id="sbmtarv" value="Reached" class="btn btn-primary mr-2" style="margin-top:5px;float: right;">

        </form>
    </td>
</tr>
        <tr> 
            <th>#</th> 
            <th>Date</th>
            <th>Location</th> 
            <th><button id="cmessage<?php echo $i; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
        </tr>
        

<?php       

$qry_chat = mysqli_query($con, "SELECT * FROM `prj_rtrn_updates` WHERE  `smrn_no` =". $fetchp->smrn_no." ORDER BY `id` DESC");
$p = 1;

while($fch_chat = mysqli_fetch_object($qry_chat))
{

?>   

        <tr> 
        <td><?php echo $p; ?></td> 
        <td ><?php echo $fch_chat->updt_date; ?></td>
        <td ><?php echo $fch_chat->curnt_pstn; ?></td>
        <td>&nbsp;</td>                                             
        </tr> 

<?php $p++; }  ?> 

        </table> 

    </td>           

</tr> 

<script>
    // This Script is Dynamic Hide/Show for "Tracking Report" Table.
    //$(document).ready(function(){
        // var avl = '<?php echo $fetchp->arvl_flag; ?>';
        // if(avl == 0){
            $("#showdetail<?php echo $i; ?>").hide();
                $("#flw_up<?php echo $i; ?>").click(function(){
            
                    $("#showdetail<?php echo $i; ?>").show();
                });
                $("#cmessage<?php echo $i; ?>").click(function(){
                    $("#showdetail<?php echo $i; ?>").hide();
            });
        // }else{
        //     $("#showdetail<?php echo $i; ?>").hide();
        // }
    //});
</script>


        <?php $i++; } ?>
        <?php // Error Message For Record Not Found.
            if(isset($Error_message))
            {
                echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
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
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->

       
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
