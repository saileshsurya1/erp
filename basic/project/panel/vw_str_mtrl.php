<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 
    if (isset($_POST['apvsbmt'])) { // This one for Approval 

        $req_no = $_POST['req_no'];
        $to_str = $_POST['to_str'];
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $random = date('Ymdhis');

        $ins_qry = mysqli_query($con,"INSERT INTO `prj_str_slct` (`unique_id`, `req_no`, `to_store`, `created_on`, `created_by`) VALUES ('$random', '$req_no', '$to_str', '$created_on', '$created_by')");

        if($ins_qry){
            $choose_matrl = count($_POST['choose_mat']);

            for($i=0; $i < $choose_matrl ; $i++) { 

                $mat_id = $_POST['mat_id'][$i];
                $uom = $_POST['uom'][$i];
                $reqd_qty = $_POST['reqd_qty'][$i];

                $new_query = "INSERT INTO `prj_str_slct_mtrl` (`unique_id`, `mat_id`, `uom`, `reqd_qty`) VALUES ('$random','$mat_id','$uom','$reqd_qty')";
                $new_sql = mysqli_query($con, $new_query);
            }
        }

        if($ins_qry){
            $msg = 'Dispatched Successfully';
        } 
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Store to Store Dispatch Details: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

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

        <!-- SELECTIZE CDNs -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!-- SELECTIZE CDNs -->
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<style>
  #disp th{
    text-align: center;
  }
</style>

<script>
    $(document).ready(function () {
        $('#to_str').selectize({
            sortField: 'text'
        });
        $('#choose_all_mat').click(function() {
            //alert("HELLO");
            $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
        });
    });
</script>

<script>
    $(document).keypress(function(event){
        if (event.which == '13') {
            event.preventDefault();
        }
    });
</script>

<script>
    $('#choose_mat<?php echo $i; ?>').click(function(){
      var isuq = $("#blnc_qty<?php echo $i; ?>").val();
      if (($("#choose_mat<?php echo $i; ?>").is(":checked")) && isuq != 0 ) {
        $('#issued_qty<?php echo $i; ?>').removeAttr('readonly');
      } 

      else{
        $('#issued_qty<?php echo $i; ?>').attr('readonly', 'readonly');
      }
    });

    $('#choose_all_mat').click(function(){
      var isuq = $("#blnc_qty<?php echo $i; ?>").val();
        if (($("#choose_all_mat").is(":checked")) && isuq != 0 ) {
          $('.issu_qty').removeAttr('readonly');
        } 

        else{
          $('.issu_qty').attr('readonly', 'readonly');
        }
      
    });
</script>
<!-- <script>
    $(document).ready(function () { 
        $("#apvsbmt").click(function(){
            //alert("HELLO");
            var ide = '<?php echo $fetchs->id ;?>';
            var dataId = $('#reqd_qty'+ide).attr("data-id");
            var rq_val = $('#reqd_qty'+ide).val();
            var lft = $('#lft'+dataId).val();
            if(rq_val > lft){
                alert("Entered Qty cannot be greater than "+lft+" Nos");
            }
        });
    });
</script> -->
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
                        <h5 class="page-header" style="color: brown;">STORE TO STORE DISPATCH DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
             
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span>   
            <?php 
                if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
            ?>
                <fieldset>
                    <legend><h5><b>Store to Store dispatch Details:-</b></h5></legend>
                    <?php
                        $gtid = $_GET['id'];
                        $ftqr = mysqli_query($con,"SELECT x.*,y.`fullname`, z.`inventory_name` FROM `prj_str_dsptch` x, `mstr_emp` y, `prj_inventory` z WHERE x.`id` = $gtid AND x.`req_by_id` = y.`id` AND x.`frm_str` = z.`id` ");
                        $nwqr = mysqli_fetch_object($ftqr); 
                    ?>
                    <div class="col-lg-12">
                        <div class="col-lg-3">
                            <label>Req No: </label>
                            <?php echo $nwqr->req_no; ?>
                        </div>
                        <div class="col-lg-3">
                            <label>Req Date: </label>
                            <?php echo $nwqr->req_dt; ?>
                        </div>
                        <div class="col-lg-3">
                            <label>Req By: </label>
                            <?php echo $nwqr->fullname; ?>
                        </div>
                        <div class="col-lg-3">
                            <label>From Store: </label>
                            <?php echo $nwqr->inventory_name; ?>
                        </div>
                    </div>
                </fieldset>

                <form name="form" method="post" class="forms-sample">
                    <fieldset>
                        <input type="hidden" name="req_no" id="req_no" class="form-control" value="<?php echo $nwqr->req_no; ?>">
                        <table class="table table-bordered table-hover" style="margin-top: 25px;">
                          <thead>
                            <tr id="disp">
                                <th><input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat" style="float: left;">Sl. No</th>
                                <th>Material Name</th>
                                <th>UOM</th>
                                <th>Already Assigned</th>
                                <th>Required Qty</th>
                            </tr>
                          </thead>

                          <?php 
                            $sql_fetchs = mysqli_query($con,"SELECT y.*, z.`material_name`,z.`id` FROM `prj_str_mtrl` y, `prj_material` z WHERE y.`unique_id` = '$nwqr->unique_id' AND y.`mtrl_name` = z.`id` ");

                            $i = 1;
                            // $fetchs = mysqli_fetch_object($sql_fetchs);

                            while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                                
                                <tbody>
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $i; ?>" name="choose_mat[]" value="<?php echo $fetchs->id; ?>">
                                            &nbsp;<?php echo $i; ?>
                                        </td>
                                        <td>
                                            <?php echo $fetchs->material_name; ?>
                                            <input type="hidden" name="mat_id[]" id="mat_id" value="<?php echo $fetchs->id; ?>">
                                        </td>
                                        <td>
                                            <?php echo $fetchs->uom; ?>
                                            <input type="hidden" name="uom[]" id="uom" value="<?php echo $fetchs->uom; ?>">
                                        </td>
                                        <td>
                                            <?php
                                                $gtid = $_GET['id'];

                                                $rq = mysqli_query($con,"SELECT req_no FROM prj_str_dsptch WHERE id = '$gtid' ");
                                                $ftrq = mysqli_fetch_object($rq);
                                                $rqst_no = $ftrq->req_no;

                                                $mtrq = mysqli_query($con,"SELECT y.`reqd_qty` FROM `prj_str_slct` x, `prj_str_slct_mtrl` y WHERE x.`req_no` = '$rqst_no' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetchs->id' ");
                                                $ftmt = mysqli_fetch_object($mtrq);
                                                //echo $ftmt->reqd_qty;

                                                if(isset($fetchs->reqd_qty)){$rqd = $fetchs->reqd_qty;}else{$rqd = 0;}
                                                if(isset($ftmt->reqd_qty)){$alrqd = $ftmt->reqd_qty;}else{$alrqd = 0;}

                                                $lft_qty = $rqd - $alrqd;
                                            ?>
                                            <input type="hidden" name="lft" id="lft<?php echo $fetchs->id; ?>" value="<?php echo $lft_qty; ?>">
                                            <input type="text" name="alrd_assgn[]" id="alrd_assgn" class="form-control" readonly value="<?php if(isset($ftmt->reqd_qty)){ echo $ftmt->reqd_qty;}else{echo 0;} ?>">
                                        </td>
                                        <td>
                                            <input type="text" name="reqd_qty[]" id="reqd_qty<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->reqd_qty; ?>" class="form-control" data-id="<?php echo $fetchs->id; ?>">
                                        </td>
                                    </tr>
                                </tbody>

                                <script type="text/javascript">
                                    var ide = '<?php echo $fetchs->id ;?>';
                                    $('#reqd_qty'+ide).keyup(function(){
                                        var dataId = $(this).attr("data-id");
                                        var rq_val = parseFloat($(this).val());
                                        var lft = parseFloat($('#lft'+dataId).val());
                                        if(rq_val > lft){
                                            alert("Entered Qty cannot be greater than "+lft+" Nos");
                                        }
                                    });  
                                </script>

                            <?php $i++; } ?>
                        </table>

                        <div class="col-lg-12">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="fto_str">To Store</label>
                                    <select name="to_str" id="to_str" class="form-control">
                                        <?php
                                            if(isset($_GET['id'])){
                                                $inc = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id = '$nwqr->to_str' ");
                                                $ftinc = mysqli_fetch_object($inc); 
                                                echo "<option value='" . $ftinc->id ."'>" . $ftinc->inventory_name."</option>";
                                            }
                                        ?>
                                        <option value="">Select Store</option>
                                        <?php 
                                            $sel = "SELECT * from prj_inventory WHERE status= '1'";
                                            $res = mysqli_query($con,$sel);
                                            while ($row = mysqli_fetch_object($res)) { 
                                                echo "<option value='" . $row->id ."'>" . $row->inventory_name."</option>";
                                            } 
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <?php if($nwqr->aprv_status == 0){ ?>
                                <!-- <a href="?apv_id=<?php echo $_GET['id']; ?>" style="text-decoration:none;float: right;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');"><b>APPROVE</b></a> -->
                                <input type="submit" name="apvsbmt" id="apvsbmt" value="SUBMIT" class="btn btn-success mr-2" style="float:right;font-weight: bold;">
                            <?php } ?>
                        </div>
                    </fieldset>
                </form>


              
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
