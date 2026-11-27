<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
    if(isset($_GET['apv_id'])) // Approve query
    {
      $id = $_GET['apv_id'];
      $usr = $_SESSION['ERP_SESS_ID'];

      if ($_SESSION['ERP_SESS_ID'] == '74') {

        $updt="UPDATE `prj_drawing_apv` SET `first_stg_apv`='1',`first_stg_apv_by`=$usr WHERE `id`=".$id;
        $updsql = mysqli_query($con , $updt);
        //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
        $delmsg="Approved Successfully."; ?>
        <script type="text/javascript">
          setTimeout(function(){location.href="vw_drwng_apv.php?id=<?php echo $id ?>&msg=<?php echo $delmsg; ?>"} , 100);
        </script>
   <?php   } ?>
    <?php  if ($_SESSION['ERP_SESS_ID'] == '16') {

        $updt="UPDATE `prj_drawing_apv` SET `secnd_stg_apv`='1',`secnd_stg_apv_by`=$usr WHERE `id`=".$id;
        $updsql = mysqli_query($con , $updt); 
        $delmsg="Approved Successfully.";
        ?>
        //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
        //header( "refresh:0;url=vw_drwng_apv.php?id=$id" );
        

        <script type="text/javascript">
          setTimeout(function(){location.href="vw_drwng_apv.php?id=<?php echo $id ?>&msg=<?php echo $delmsg; ?>"} , 100);
        </script>
  <?php    }
      
        // if($updsql) { $delmsg="Approved Successfully."; }
    }
?>

<?php
    if(isset($_GET['rchk_id'])) // Recheck query
    {
      $id = $_GET['rchk_id'];
      $usr = $_SESSION['ERP_SESS_ID'];

      if ($_SESSION['ERP_SESS_ID'] == '74') {

        $updt="UPDATE `prj_drawing_apv` SET `first_stg_apv`='3',`first_stg_apv_by`=$usr WHERE `id`=".$id;
        $updsql = mysqli_query($con , $updt);
        //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
        $delmsg="Rechecked Successfully."; ?>
  <?php    } ?>

  <script type="text/javascript">
          setTimeout(function(){location.href="vw_drwng_apv.php?id=<?php echo $id ?>&msg=<?php echo $delmsg; ?>"} , 100);
        </script>

  <?php
      if ($_SESSION['ERP_SESS_ID'] == '16') {

        $updt="UPDATE `prj_drawing_apv` SET `first_stg_apv`='3', `secnd_stg_apv`='3', `secnd_stg_apv_by`=$usr WHERE `id`=".$id;
        $updsql = mysqli_query($con , $updt);
        //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
        //header( "refresh:0;url=vw_drwng_apv.php?id=$id" );
        $delmsg="Rechecked Successfully."; ?>

        <script type="text/javascript">
          setTimeout(function(){location.href="vw_drwng_apv.php?id=<?php echo $id ?>&msg=<?php echo $delmsg; ?>"} , 100);
        </script>
  <?php    }
      
        // if($updsql) { $delmsg="Rechecked Successfully."; }
    }
?>

<?php
    if(isset($_GET['cncl_id'])) // Cancel query
    {
      $id = $_GET['cncl_id'];
      $usr = $_SESSION['ERP_SESS_ID'];

      if ($_SESSION['ERP_SESS_ID'] == '74') {

        $updt="UPDATE `prj_drawing_apv` SET `first_stg_apv`='2',`first_stg_apv_by`=$usr WHERE `id`=".$id;
        $updsql = mysqli_query($con , $updt);
        //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
        $delmsg="Cancelled Successfully."; ?>
        <script type="text/javascript">
          setTimeout(function(){location.href="vw_drwng_apv.php?id=<?php echo $id ?>&msg=<?php echo $delmsg; ?>"} , 100);
        </script>
     <?php } ?>
    <?php  if ($_SESSION['ERP_SESS_ID'] == '16') {

        $updt="UPDATE `prj_drawing_apv` SET `secnd_stg_apv`='2',`secnd_stg_apv_by`=$usr WHERE `id`=".$id;
        $updsql = mysqli_query($con , $updt);
        //include_once('Telegram/RateRqstApvTlgrm.php'); // Telegram Notification
        //header( "refresh:0;url=vw_drwng_apv.php?id=$id" );
        $delmsg="Cancelled Successfully."; ?>
        <script type="text/javascript">
          setTimeout(function(){location.href="vw_drwng_apv.php?id=<?php echo $id ?>&msg=<?php echo $delmsg; ?>"} , 100);
        </script>
    <?php  }
      
        // if($updsql) { $delmsg="Cancelled Successfully."; }
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Drawing Details: Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;">DRAWING DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
      <?php 
        $ide = $_GET['id'];
        $sql_fetchs = mysqli_query($con,"SELECT z.`pname`,x.`spname`,y.* FROM `prj_drawing_apv` y, `prj_project` z, `prj_subproject` x WHERE y.`id` = $ide AND y.`prj_id` = z.`id` AND y.`sub_prj_id` = x.`id` AND y.`status`='1' ");
        $ftchs = mysqli_fetch_object($sql_fetchs);
      ?>
                <!-- Body Starts Here --> 
    <?php if(isset($_GET['msg'])) {$msg = $_GET['msg']; echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
    <span style="float:right;">
      
    <button onClick='javascript:location.href="drawing_approval.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span>   
    <fieldset>
      
      <legend>
        <h5>
          <b>Drawing Details:-</b>
          
        </h5>

      </legend> 
      
      <div class="col-lg-12">
        <div class="col-lg-3">              
            <div class="form-group">
                <label for="spid">DR No: </label>
                <?php
                  echo $ftchs->dr_no;
                ?>
            </div>
        </div>
        <div class="col-lg-3">              
            <div class="form-group">
                <label for="spid">Req Date: </label>
                <?php 
                  echo $ftchs->req_date;
                ?>
            </div>
        </div>
        <div class="col-lg-3">              
            <div class="form-group">
                <label for="spid">Project Name: </label>
                <?php 
                  echo $ftchs->pname;
                ?>
            </div>
        </div> 
        <div class="col-lg-3">
          <div class="form-group">
              <label for="spname">Sub Project: </label>
              <?php echo $ftchs->spname; ?>
          </div>
        </div>           
      </div>

      <div class="col-lg-12">
        <div class="col-lg-3">              
            <div class="form-group">
                <label for="spid">Name: </label>
                <?php 
                  echo $ftchs->drawing_name;
                ?>
            </div>
        </div>
        <div class="col-lg-3">              
            <div class="form-group">
                <label for="spid">Desc: </label>
                <?php 
                  echo $ftchs->drawing_desc;
                ?>
            </div>
        </div>
        <div class="col-lg-3">              
            <div class="form-group">
                <label for="spid">Original Attach: </label>
                <?php $gtid = $_GET['id']; ?>
                <a href="downloaddrwng.php?id=<?php echo $gtid; ?>&&download_file=<?php echo $ftchs->draw_attach; ?>"><?php echo $ftchs->draw_attach; ?></a>
            </div>
        </div> 
        
        </div>           
      </div>

      <div class="col-lg-12" style="margin-top: 20px;">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Sl.No</th>
              <th>Follow-up Date</th>
              <th>Name</th>
              <th>Status</th>
              <th>Attachments</th>
              <th>Remarks</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $gide = $_GET['id'];
              $unq = mysqli_query($con,"SELECT unique_id FROM prj_drawing_apv WHERE id = $gide ");
              $ftunq = mysqli_fetch_object($unq);
              $uqd = $ftunq->unique_id;
              $flo = mysqli_query($con,"SELECT x.*, y.`fullname` FROM `prj_drawing_flwup` x, `mstr_emp` y WHERE x.`unique_id` = '$uqd' AND x.`person_name` = y.`id` ");
              $fp = 1;
              while($ftflw = mysqli_fetch_object($flo)){ 
            ?>
            <tr>
              <td><?php echo $fp; ?></td>
              <td><?php echo $ftflw->flwp_date; ?></td>
              <td><?php echo $ftflw->fullname; ?></td>
              <td><?php echo $ftflw->flwp_status; ?></td>
              <td>
                <a href="downloaddrwng.php?id=<?php echo $gide; ?>&&download_file=<?php echo $ftflw->flwp_attach; ?>"><?php echo $ftflw->flwp_attach; ?></a>
              </td>
              <td><?php echo $ftflw->flwp_remarks; ?></td>
            </tr>
            <?php $fp++; } ?>
          </tbody>
        </table>
      </div>

      <div class="col-lg-12" style="margin-top: 100px;">
        <?php $gtw = $_GET['id']; ?>
        <?php if($ftchs->first_stg_apv == '0' && $_SESSION['ERP_SESS_ID'] == '74'){ ?>
          <a href="vw_drwng_apv.php?apv_id=<?php echo $gtw; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>APPROVE</b></a>
          <a href="vw_drwng_apv.php?rchk_id=<?php echo $gtw; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>RECHECK</b></a>
          <a href="vw_drwng_apv.php?cncl_id=<?php echo $gtw; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>CANCEL</b></a>
        <?php } ?>

        <?php if($ftchs->secnd_stg_apv == '0' && $_SESSION['ERP_SESS_ID'] == '16'){ ?>
          <a href="vw_drwng_apv.php?apv_id=<?php echo $gtw; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>APPROVE</b></a>
          <a href="vw_drwng_apv.php?rchk_id=<?php echo $gtw; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>RECHECK</b></a>
          <a href="vw_drwng_apv.php?cncl_id=<?php echo $gtw; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>CANCEL</b></a>
        <?php } ?>
      </div>
    </fieldset>
        
              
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
