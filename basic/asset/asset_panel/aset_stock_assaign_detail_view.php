<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_GET['aset_no'])) // Delete query
{
 $asset = $_GET['aset_no'];
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Asset Assigned Stock : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <!-- New added css by kalyani 1-9-22-->
        <link href="../../css/custom-menu.css" rel="stylesheet" type="text/css">
        <link href="../../css/responcive.css" rel="stylesheet" type="text/css">
        <!-- New added css by kalyani 1-9-22-->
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
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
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
               
               <?php require_once('../../header.php'); // include Header Portion ?>
               
               <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Asset Assignment Details</h4>
                    </div>
                </div>
                <div class="row" >
                      <div class="col-lg-12" >
                        <?php if(isset($_GET['pg']) && $_GET['pg'] == 'pndng'){ ?>
                        <span><button onClick='javascript:location.href="<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                        </span>
                        <?php }else{?>
                            <span><button onClick='javascript:location.href="aset_assaignment_listing.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                        <?php } ?>

                       <!-- <span><button onClick='javascript:location.href="aset_assaignment_listing.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                       </span> -->


                 <?php
                 $quter = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE auto_serial = '$asset'");
                 $ftch_des = mysqli_fetch_object($quter);
                 ?>
                 <h4 class="page-header"><?php echo $ftch_des->description."(".$ftch_des->auto_serial.")" ." ". "current details";?></h4>
                
                    </div>
                    
                  
                </div>
         
               
                <!-- /.row -->
                <div class="row">
                <fieldset>
                        <!-- <legend>
		                    <h5><b>Current Details:-</b></h5>
		                </legend> -->
                        <?php 
                         $result = mysqli_query($con,"SELECT x.*, y.sub_type,z.* FROM  aset_stock_entry  x, aset_item_creation  y, vw_aset_stock_assaignment z WHERE  z.asset_no = '$asset' AND x.item_name = y.id AND x.auto_serial = z.asset_no ORDER BY z.id DESC limit 1"); 
                  
        
                         while($fetch=mysqli_fetch_object($result))
                             {
                        ?>
                        <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
				                    <label for="employee_name">Employee Name: </label>
				                    <?php echo $fetch->fullname; ?>
			                    </div>
		                    </div>
		                    <div class="col-lg-4">
			                    <div class="form-group">
				                    <label for="department">Current Location: </label>
				                    <?php echo $fetch->project_site; ?>
			                    </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="designation">Assigned Date: </label>
                                    <?php echo $fetch->assaign_dt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="designation">Recovery Date: </label>
                                    <?php
                                    $id = $fetch->assaign_to;
                                    $recovery_dt = mysqli_query($con,"SELECT IF(`status` = '1', 'Using', '') AS used FROM `aset_stock_assaignment` WHERE `assaign_to` = '$id' AND `asset_no` = '$asset' AND `status` = '1' UNION ALL SELECT x.recovery_date as used FROM `aset_recovery` x, `aset_stock_assaignment` y WHERE y.`assaign_to` = '$id' AND y.`asset_no` = '$asset' AND x.`asset_no` = y.`asset_no` AND y.`status` = '0'");  
                                    $recovery_data = mysqli_fetch_object($recovery_dt);
                                    echo $recovery_data->used;
                                    ?> 
                                </div>
                            </div>
                            <?php 
                            if($fetch->sub_type == '6' )
                            {
                                $quest = mysqli_query($con, "SELECT * FROM aset_km_reading WHERE  asset_no_id = '".$fetch->id."' ");
                                if(mysqli_num_rows($quest) > 0)
                                {
                                    while($ftch_data = mysqli_fetch_object($quest))
                                    {
                            ?>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="designation">K.M Reading: </label>
                                        <?php echo $ftch_data->km_reading; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="designation">Reading date: </label>
                                        <?php echo $ftch_data->reading_date; ?>
                                    </div>
                                </div>
                                <?php 
                             }
                            }
                        }
                            ?>
		                </div>
                        <?php }?>
	                </fieldset>
               
                                    <?php 
                                    $aprvl_matrix_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Assignment'");
                                    $aprvl_matrix_data = mysqli_fetch_object($aprvl_matrix_qry);
                                    $aset_stock_agnmnt_id_qry= mysqli_query($con,"SELECT status FROM `aset_stock_assaignment` WHERE `asset_no`='$asset' ORDER BY apprve_date DESC LIMIT 1");
                                    $aset_stock_agnmnt = mysqli_fetch_object($aset_stock_agnmnt_id_qry);
// echo $aprvl_matrix_data->frstgemp.$aset_stock_agnmnt->status;
                                    if ($aprvl_matrix_data->frstgemp == $_SESSION['ERP_SESS_ID'] && $aset_stock_agnmnt->status == '3') {
                                        
                                    
                                    ?>
                                    <div class="row">
                                        <div class="col-md-6">&nbsp;</div>
                                        <div class="col-md-6 text-right">
                                            <input type="hidden" name="apprver_id" id="apprver_id" value="<?php echo $_SESSION['ERP_SESS_ID'];?>">
                                            <input type="hidden" name="aset_no" id="aset_no" value="<?php echo $asset;?>">
                                            <input type="button" value="Approve" id="apprv" onclick="confirm('Do you want to approve it?')" class="btn btn-success">
                                            <input type="button" value="Reject" id="reject" onclick="confirm('Do you want to reject?')" class="btn btn-danger">
                                        </div>
                                    </div>
                                    <?php }elseif ($aset_stock_agnmnt->status == '4' && $aprvl_matrix_data->scstgemp == $_SESSION['ERP_SESS_ID']) {
                                        ?>
                                         <div class="row">
                                         <div class="col-md-6">&nbsp;</div>
                                         <div class="col-md-6 text-right">
                                             <input type="hidden" name="apprver_id" id="apprver_id" value="<?php echo $_SESSION['ERP_SESS_ID'];?>">
                                             <input type="hidden" name="aset_no" id="aset_no" value="<?php echo $asset;?>">
                                             <input type="button" value="Approve" id="apprv2" onclick="confirm('Do you want to approve it?')" class="btn btn-success">
                                             <input type="button" value="Reject" onclick="confirm('Do you want to reject?')" id="reject2" class="btn btn-danger">
                                         </div>
                                     </div>
                                     <?php
                                      }
                                    
                                    ?>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['spname']))
    {
   echo $pagination;
    } 
?>
<script>
    $(document).ready(function(){
        $('#apprv').click(function () {
            var apprver_id = $('#apprver_id').val();
            var aset_no = $('#aset_no').val();
            var stage = 1;
            $.ajax({
            url:"stock_assgn_aprvl.php",
            method:"POST",
            data:{apprver_id:apprver_id,aset_no:aset_no,stage:stage},
            dataType:"JSON",
            success:function (res) {
                console.log(res.msg);
                if (res.msg == 'Success') {
                    alert("1st stage approval completed.");
                    window.location.reload();
                }
            }
            });
        });
        $('#apprv2').click(function (e) {
            var apprver_id = $('#apprver_id').val();
            var aset_no = $('#aset_no').val();
            var stage=2;
            $.ajax({
            url:"stock_assgn_aprvl.php",
            method:"POST",
            data:{apprver_id:apprver_id,aset_no:aset_no,stage:stage},
            dataType:"JSON",
            success:function (res) {
                if (res.msg == 'Success') {
                    alert("2nd stage approval completed.");
                    window.location.reload();
                }
            }
            });
        });
        $('#reject').click(function () {
            var apprver_id = $('#apprver_id').val();
            var aset_no = $('#aset_no').val();
            var stage = 1;
            $.ajax({
            url:"stock_assgn_reject.php",
            method:"POST",
            data:{apprver_id:apprver_id,
                aset_no:aset_no,
                stage:stage
            },
            dataType:"JSON",
            success:function (res) {
                if (res.msg == 'Success') {
                    alert("Rejected from 1st stage.");
                    window.location.reload();
                }
            }
            });
        });
        $('#reject2').click(function () {
            var apprver_id = $('#apprver_id').val();
            var aset_no = $('#aset_no').val();
            var stage = 2;
            $.ajax({
            url:"stock_assgn_reject.php",
            method:"POST",
            data:{apprver_id:apprver_id,
                aset_no:aset_no,
                stage:stage
            },
            dataType:"JSON",
            success:function (res) {
                if (res.msg == 'Success') {
                    alert("Rejected from 2nd stage.");
                    window.location.reload();
                }
            }
            });
        });
        
        
    });
</script>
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

<?php
}
?>

