<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>View Bank Account: Suryam Group</title>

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

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
		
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
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-align: center;">View Bank Account</h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <?php	
          $id=$_GET['id'];
          $sql_fetch = mysqli_query($con,"SELECT a.*, b.fullname FROM `fin_bankaccount` a, `mstr_emp` b WHERE a.`created_by`=b.`id` AND a.`status`='1' AND a.`id`=".$id);
          $fetch = mysqli_fetch_object($sql_fetch);

          $bnkid = $fetch->bnkname;
          //acc_type=='1'(bank) and acc_type=='2'(working capital)
          if ($fetch->acc_type=='1') 
          {
            $bnkqr = mysqli_query($con, "SELECT x.*, y.organisation FROM `fin_bank` x, `prj_organisation` y WHERE x.`orgname`=y.`id` AND x.`id`='$bnkid'");
            $fthbnk = mysqli_fetch_object($bnkqr);

            $acc_type="Bank Account"; 
            $bankname=$fthbnk->bnkname;
            $branch_name=$fthbnk->branch;
            $accntnum=$fthbnk->accnum;
            $orgns=$fthbnk->organisation;
            $ifsc=$fthbnk->ifsc;
          }

          if ($fetch->acc_type=='2') 
          {
            $working_cap = mysqli_query($con, "SELECT x.*, y.organisation FROM `fin_work_capital` x, `prj_organisation` y WHERE x.`org_id`=y.`id` AND x.`id`='$bnkid'");
            $res_workig = mysqli_fetch_object($working_cap);

            $acc_type="Working Capital Account";
            $bankname=$res_workig->alies_name;
            $branch_name=$res_workig->bnkloc;
            $accntnum=$res_workig->bnkaccno;
            $orgns=$res_workig->organisation;
            $ifsc=$res_workig->ifsc;
          }
        ?>

        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
  		<span style="float:right;">
  		  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
  		</span>
			<fieldset style="margin-left: 10px;">
        <legend><h5><b style="color: #148c98;">Details :</b></h5></legend>	
    			<div class="col-lg-12">
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Account Name: </label>
                <?php echo $fetch->accnm; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Account Type: </label>
                <?php echo $acc_type; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Bank Under Organisation: </label>
                <?php echo $orgns; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Bank Name: </label>
                <?php echo $bankname; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Branch Name: </label>
                <?php echo $branch_name; ?>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-group">
                <label>IFSC Code: </label>
                <?php echo $ifsc; ?>
              </div>
            </div>
<!--             <div class="col-lg-6">              
              <div class="form-group">
                <label>Bank Location: </label>
                <?php //echo $fthbnk->lname; ?>
              </div>
            </div> -->
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Bank Account Number: </label>
                <?php echo $accntnum; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Total Running Amount In The Account: </label>
                &#8377; <?php echo $fetch->accamount; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Description: </label>
                <?php echo $fetch->accdesc; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Created By: </label>
                <?php echo $fetch->fullname; ?>
              </div>
            </div>
            <div class="col-lg-6">              
              <div class="form-group">
                <label>Created On: </label>
                <?php echo $fetch->created_on; ?>
              </div>
            </div>
    			</div>			
				</fieldset>
							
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
