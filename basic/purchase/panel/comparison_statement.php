<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['cssbmt'])){


$prjct_id = $_POST['prjct_id'];
$req_no = $_POST['req_no'];
$req_date = $_POST['req_date'];
$rfq_no = $_POST['rfq_no'];
$rfq_date = $_POST['rfq_date'];
$quote_no = $_POST['quote_no']; 
$dtls_msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);
$prsnid = $_SESSION['ERP_SESS_ID'];
$dt = date('Y-m-d');
$created_on = date('Y-m-d H:i:s');
//$unqe_id = date('Ymdhis');
$selqry = mysqli_query($con,"SELECT * FROM `prj_cs_approval` WHERE `status`='1' AND `rfq_no`=".$rfq_no);
$count_cs = mysqli_num_rows($selqry);

if($count_cs <= 0 ){

$insqry = mysqli_query($con,"INSERT INTO `prj_cs_approval`( `prjct_id`, `req_no`, `req_date`, `rfq_no`, `rfq_date`, `created_on`, `status`,`apprval_flag`,`raised_by_id`,`apprvl_flag_dt`) VALUES ('$prjct_id', '$req_no', '$req_date', '$rfq_no', '$rfq_date', '$created_on', '1','1','$prsnid','$dt') ");

} else {
$last_id_qry = mysqli_query($con,"SELECT `apprval_flag` FROM `prj_cs_approval` WHERE `rfq_no`='$rfq_no' order by `id` DESC limit 1");
$count = mysqli_num_rows($last_id_qry);               
               if($count >= 1) {
              $get_last_id = mysqli_fetch_object($last_id_qry);
              $req_auto_id = $get_last_id->apprval_flag+1;
                }

$insqry = mysqli_query($con,"UPDATE `prj_cs_approval` SET `apprval_flag` = '$req_auto_id',`apprvl_flag_dt`='$dt' WHERE `rfq_no`='$rfq_no' ");
}
if($insqry){

    $selmsg = mysqli_query($con,"SELECT * FROM `prj_cs_approval_msg` WHERE `status`='1' AND `rfq_no`=".$rfq_no);
$cnt = mysqli_num_rows($selmsg);
 if($cnt <= 0){

$msg_ins = mysqli_query($con, "INSERT INTO `prj_cs_approval_msg`(`rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`) VALUES ('$rfq_no','$quote_no','1','$dtls_msg','$prsnid','$dt','$created_on','1')");
}

else {

    $last_st = mysqli_query($con,"SELECT `cs_status` FROM `prj_cs_approval_msg` WHERE `rfq_no`='$rfq_no' order by `id` DESC limit 1");
$count_st = mysqli_num_rows($last_st);
               
               if($count_st >= 1) {
              $get_last_st = mysqli_fetch_object($last_st);
              $req_auto_st = $get_last_st->cs_status+1;

              }
$msg_ins = mysqli_query($con,"INSERT INTO `prj_cs_approval_msg`(`rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`) VALUES ('$rfq_no','$quote_no','$req_auto_st','$dtls_msg','$prsnid','$dt','$created_on','1')");
}

//last id should be here
$last_id = mysqli_insert_id($con);
}
if($insqry){
include_once('tlgrm_cs_aprvl_ntfcn.php'); 
    $msg = "CS Approved Successfully.";
     header("location:comparison_statement.php?msg=".$msg);

}else{

    $msg= "CS Already Approved.";
}
}



 ?>


<?php
if(isset($_POST['cnclcs'])){
$prjct_id = $_POST['prjct_id'];
$req_no = $_POST['req_no'];
$req_date = $_POST['req_date'];
$rfq_no = $_POST['rfq_no'];
$rfq_date = $_POST['rfq_date'];
$quote_no = $_POST['quote_no']; 
$dtls_msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);
$prsnid = $_SESSION['ERP_SESS_ID'];
$dt = date('Y-m-d');
$created_on = date('Y-m-d H:i:s');
//$unqe_id = date('Ymdhis');
$selqry = mysqli_query($con,"SELECT * FROM `prj_cs_approval` WHERE `status`='1' AND `rfq_no`=".$rfq_no);
$count_cs = mysqli_num_rows($selqry);

if($count_cs <= 0 ){

$insqry = mysqli_query($con,"INSERT INTO `prj_cs_approval`( `prjct_id`, `req_no`, `req_date`, `rfq_no`, `rfq_date`, `canceled_flag`,`canceled_dt`,`canceled_resn`,`canceled_by`,`created_on`, `status`) VALUES ('$prjct_id', '$req_no', '$req_date', '$rfq_no', '$rfq_date','1','$dt','$dtls_msg','$prsnid','$created_on', '1') ");

} else {


$insqry = mysqli_query($con,"UPDATE `prj_cs_approval` SET `canceled_flag` = '1',`canceled_dt`='$dt',`canceled_resn`='$dtls_msg',`canceled_by`='$prsnid' WHERE `rfq_no`='$rfq_no' ");
}
$last_id = mysqli_insert_id($con);
echo $last_id;
if($insqry){
include_once('tlgrm_cs_cncl_ntfcn.php'); 
    $msg = "CS Canceled Successfully.";
    header("location:comparison_statement.php?msg=".$msg);
}


} ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Comparison Statement: Suryam Group</title>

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


         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var p_id = $(this).val();
        if(p_id != "") {
          $.ajax({
            url:"getrfq.php",
            data:{prid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#rfq_no").html(resp);
            }
          });
        }
        else{
            $("#rfq_no").html('');
            
        }
        $("#quote").html('');
      });
    });
</script>



<script>
    $(document).ready(function() {
      $("#rfq_no").change(function() { 
        var p_id = $("#project_name").val();
        var rfq_id = $("#rfq_no").val();
        var prsn = $("#prsne_id").val();


        if(rfq_id != "") {
          $.ajax({
            url:"get_quote_details.php",
            data:{prid:p_id,rid:rfq_id,pro:prsn},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#quote").html(resp);
            }
          });
        }
        else if(rfq_id == ''){
            $("#quote").html('');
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

            <div id="page-wrapper" style="height: 1400px;">

                 <div class="row">

          
                    <div class="col-lg-12">
                        <h5 class="page-header" style="color: brown;">COMPARISON STATEMENT</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                    <span style="float:right;">
                     
                       <a href="comparison_statement.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                    </span>
                </div>

            <div class="col-lg-3">
              <?php
                $sel = "SELECT * from prj_project WHERE status= '1' ORDER BY `pname` ASC  ";
                $res = mysqli_query($con,$sel); 
              ?>
              <div class="form-group">
                  <label for="project_name">Project Name</label>
                  <select name="project_name" id="project_name" class="form-control">
                    <option value="">Select Project Name</option>
                  <?php while ($row = mysqli_fetch_array($res)) { ?>
                    <?php echo "<option value='" . $row['id'] ."'>" . $row['pname']."</option>";
                  } ?>
                </select>
            </div>
          </div>

            <div class="col-lg-3">
              <?php
                $sel = "SELECT * from prj_cs_quotation WHERE status='1'";
                $res = mysqli_query($con,$sel); 
              ?>
              <div class="form-group">
                <label for="rfq_no">RFQ No</label>
                <select name="rfq_no" id="rfq_no" class="form-control">
                  <option value="">---------------</option>
                </select>
              </div>
            </div><br><br><br>
            
            <input type="hidden" name="prsne_id" id="prsne_id" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>">

            <div class="col-lg-12 quote" id="quote">
              
            </div>

  <script>
$(document).ready(function(){
    $("#msging").fadeOut(3000);

});
</script>
           <p id="msging"> <?php 
                if(isset($_GET['msg'])) { echo "<b style=color:green;>".$_GET['msg']."</b>";echo "<br>"; }
            ?>
</p>
            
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
