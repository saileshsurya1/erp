<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['opnbalsbmt'])) // Add query
  { 
    $orgnsn = mysqli_real_escape_string($con, $_POST['orgnsn']);
    $opnbalfor = mysqli_real_escape_string($con, $_POST['opnbalfor']);
    $seltypname = mysqli_real_escape_string($con, $_POST['seltypname']);
    $amt_type = mysqli_real_escape_string($con, $_POST['amt_type']);

    if ($amt_type == "Debit") {
      $opnbalamt = "-".mysqli_real_escape_string($con, $_POST['opnbalamt']);
    }
    else {
      $opnbalamt = mysqli_real_escape_string($con, $_POST['opnbalamt']);
    }

    $opnbal_date = mysqli_real_escape_string($con, $_POST['opnbal_date']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');

    if($seltypname==-1){
        $query="INSERT INTO `fin_opening_balance` (`orgnsn`, `opnbalfor`, `amt_type`, `opnbalamt`, `opnbal_date`, `created_by`, `created_on`, `status`) VALUES ('$orgnsn', '$opnbalfor', '$amt_type', '$opnbalamt', '$opnbal_date', '$created_by', '$created_on', '1')";
    }else if($seltypname>0){
        $query="INSERT INTO `fin_opening_balance` (`orgnsn`, `opnbalfor`, `seltypname`, `amt_type`, `opnbalamt`, `opnbal_date`, `created_by`, `created_on`, `status`) VALUES ('$orgnsn', '$opnbalfor', '$seltypname', '$amt_type', '$opnbalamt', '$opnbal_date', '$created_by', '$created_on', '1')";
    }    

    $sql = mysqli_query($con , $query);
    if($sql) {
      $msg="Opening Balance Details Added Successfully"; 
    }
  }
?>

<?php 
  if(isset($_POST['upopnbalsbmt'])) // Update query
  {
    $id = $_GET['obid'];
    $orgnsn = mysqli_real_escape_string($con, $_POST['orgnsn']);
    $opnbalfor = mysqli_real_escape_string($con, $_POST['opnbalfor']);
    $seltypname = mysqli_real_escape_string($con, $_POST['seltypname']);
    $amt_type = mysqli_real_escape_string($con, $_POST['amt_type']);
    if ($amt_type == "Debit") {
      $opnbalamt = "-".mysqli_real_escape_string($con, $_POST['opnbalamt']);
    }
    else {
      $opnbalamt = mysqli_real_escape_string($con, $_POST['opnbalamt']);
    }
    // $opnbalamt = mysqli_real_escape_string($con, $_POST['opnbalamt']);
    $opnbal_date = mysqli_real_escape_string($con, $_POST['opnbal_date']);

    if($seltypname>0){
        $up="UPDATE `fin_opening_balance` SET `orgnsn`='$orgnsn', `opnbalfor`='$opnbalfor', `seltypname`='$seltypname', `amt_type`='$amt_type', `opnbalamt`='$opnbalamt', `opnbal_date`='$opnbal_date' WHERE `id`='$id'";
    }else{
        $up="UPDATE `fin_opening_balance` SET `orgnsn`='$orgnsn', `opnbalfor`='$opnbalfor', `amt_type`='$amt_type', `opnbalamt`='$opnbalamt', `opnbal_date`='$opnbal_date' WHERE `id`='$id'";
    }
    

    $upsql = mysqli_query($con, $up);
    if($upsql) { $msg="Opening Balance Details Updated Successfully"; }
  }
?>

<?php
  if(isset($_GET['obid'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['obid'];
    $hdid = $_GET['hdid'];
    $nmid = $_GET['nmid'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_opening_balance` WHERE `id`='$id'");
    $row = mysqli_fetch_object($fetch);

    if ($hdid==1 || $hdid==73) { //Supplier
      $gtsplrqr = mysqli_query($con, "SELECT `supplier_name` FROM `prj_supplier` WHERE `id`='$nmid'");
      $fchsplr = mysqli_fetch_object($gtsplrqr);
      $usname=$fchsplr->supplier_name;
    }
    else if ($hdid ==2) { //Vendor
      $gtvndrqr = mysqli_query($con, "SELECT `vendor_name` FROM `prj_vendor` WHERE `id`='$nmid'");
      $fchvndr = mysqli_fetch_object($gtvndrqr);
      $usname=$fchvndr->vendor_name;
    }
    else if ($hdid ==3) { //Transporter
      $gttrnsprtqr = mysqli_query($con, "SELECT `transport_name` FROM `prj_transport` WHERE `id`='$nmid'");
      $fchtrnsprt = mysqli_fetch_object($gttrnsprtqr);
      $usname=$fchtrnsprt->transport_name;
    }
    else if ($hdid == 38 || $hdid == 65 || $hdid == 66 || $hdid == 67 || $hdid == 78) { //Employee
      $gtemp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$nmid'");
      $fchemp = mysqli_fetch_object($gtemp);
      $usname=$fchemp->fullname;
    }
    else if ($hdid ==11) { //Manufacture Debtors
      $gtdbtr = mysqli_query($con, "SELECT `companynm` FROM `fin_customers` WHERE `id`='$nmid'");
      $fchbtr = mysqli_fetch_object($gtdbtr);
      $usname=$fchbtr->companynm;
    }
    else if ($hdid ==10) { //GST
      $gtgst = mysqli_query($con, "SELECT `gstslab` FROM `fin_gst_slab` WHERE `id`='$nmid'");
      $fchgst = mysqli_fetch_object($gtgst);
      $usname=$fchgst->gstslab;
    }else{
        $usname="------N/A------";
        $nmid=-1;
    }

    //echo"<br>nmid=".$nmid;
    //echo"<br>usname=".$usname;

  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title><?php if(isset($_GET['obid'])) { echo "Update Opening Balance Details"; } else { echo "Add Opening Balance Details" ;} ?> : Suryam Group</title>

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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->

        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
        	
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
          $(document).ready(function() { 
            startclock ();
          })
        </script>

        <script>
            // Form Validation
            $(document).ready(function(){
            	
              $("#opnbalsbmt").click(function(){
                
                var orgnsn = $('#orgnsn').val();
                var opnbalfor = $("#opnbalfor").val();
                var seltypname = $("#seltypname").val();
                var opnbalamt = $("#opnbalamt").val();
                var amt_type = $("#amt_type").val();
                var opnbal_date = $("#opnbal_date").val();

                // Checking for Blank Fields.
                var numbers = /^[0-9]+\.?[0-9]*$/;

                if (orgnsn =='') {
                  $('#orgnsn').css("border","2px solid #ec1313");
                  alert("Select The Organisation");
                  $('#orgnsn').focus();
                  return false;
                }

                if(opnbalfor ==''){
                  $('#orgnsn').css("border","1px solid #D3D3D3");

                  $('#opnbalfor').css("border","2px solid #ec1313");
                  alert("Select The Type For Which You Want To Provide Opening Balance");
                  $('#opnbalfor').focus();
                  return false;
                }

                else if (seltypname == '') {
                  $('#orgnsn, #opnbalfor').css("border","1px solid #D3D3D3");

                  $('#seltypname').css("border","2px solid #ec1313");
                  alert("Pick The Respected Type Name");
                  $('#seltypname').focus();
                  return false;
                }

                else if (amt_type == '') {
                  $('#orgnsn, #opnbalfor, #seltypname').css("border","1px solid #D3D3D3");

                  $('#amt_type').css("border","2px solid #ec1313");
                  alert("Select Amount Type");
                  $('#amt_type').focus();
                  return false;
                }

                else if (opnbalamt == '' || !opnbalamt.match(numbers)) {
                  $('#orgnsn, #opnbalfor, #seltypname, #amt_type').css("border","1px solid #D3D3D3");

                  $('#opnbalamt').css("border","2px solid #ec1313");
                  alert("Mention The Exact Opening Balance Amount In Numbers or Decimals");
                  $('#opnbalamt').focus();
                  return false;
                }

                else if (opnbal_date == '') {
                  $('#orgnsn, #opnbalfor, #seltypname, #amt_type, #opnbalamt').css("border","1px solid #D3D3D3");

                  $('#opnbal_date').css("border","2px solid #ec1313");
                  alert("Pick The Date For Which You Have Given The Opening Balance");
                  $('#opnbal_date').focus();
                  return false;
                }

                else {
                	return true;
                }
              });
            });
        </script>

        <script>
          $(document).ready(function() {

            $("#orgnsn").change(function() {

                var orgnsn=$("#orgnsn").val();
                $("#opnbalfor").val("");
                $("#seltypname").val("");
                $("#seltypname").html('<option>--- Pick Name ---</option>');
                
                $.ajax({
                    url:"getuname.php",
                    data:{action:"getvalidhead",orgnsn:orgnsn},
                    type:'POST',
                    success:function(response) {
                        //var resp = $.trim(response);
                        $("#opnbalfor").html(response);
                    }
                });
            });

            $("#opnbalfor").change(function() {
              var openbalfor = $(this).val();
              var orgnsn=$("#orgnsn").val();
              //alert("inside change function="+openbalfor);
              if(openbalfor!='') {
                $.ajax({
                  url:"getuname.php",
                  data:{action:"getuname",opnbaltyp:openbalfor,orgnsn:orgnsn},
                  type:'POST',
                  success:function(response) {
                    //alert(response);
                    //var resp = $.trim(response);
                    $("#seltypname").html(response);
                  }
                });
              }
              else {
                $("#seltypname").html('<option>Select A Valid Balance For</option>');
              }
            });
          });
        </script>

        <?php if (isset($_GET['obid'])) { ?>
          <script>
          $(document).ready(function() {
            getnm();
            function getnm() {
              var openbalfor = $("#opnbalfor").val();
            
              if(openbalfor != '') {
                $.ajax({
                  url:"getuname.php",
                  data:{action:"getuname",opnbaltyp:openbalfor, typid:<?php echo $row->seltypname; ?>},
                  type:'POST',
                  success:function(response) {
                    var resp = $.trim(response);
                    $("#seltypname").html(resp);
                  }
                });
              }
              else {
                $("#seltypname").html('<option>Select A Valid Balance For</option>');
              }
            }
          });
        </script>
        <?php } ?>

        <script>
          $(function () {
            $('#datetimepicker1').datetimepicker({
              format:'YYYY-MM-DD',
            });
          });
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
          <!-- <div class="col-lg-12">
            <h4 class="page-header"><?php if(isset($_GET['obid'])) { echo "Update Opening Balance Details"; } else { echo "Add Opening Balance Details";} ?></h4>
          </div> -->

          <div class="col-md-10">
              <h4 class="page-header"><b><?php if(isset($_GET['obid'])) { echo "Update Opening Balance Details"; } else { echo "Add Opening Balance Details";} ?></b></h4>
          </div>
          <div class="col-md-2" style="padding-top: 35px;" align="right">
              <a class="btn btn-success" href="mngopenbal.php" style="font-weight: 600;">Manage Opening Balance</a>
          </div>
        </div>
			  <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
  				<!-- <span style="float:right;">
  					<button onClick='javascript:location.href="mngopenbal.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
  				</span> -->
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				    <fieldset>
              <!-- <legend><h5><b>&nbsp;</b></h5></legend> -->
              <div class="row" style="margin-left: 10px; margin-top: 20px;">
                <div class="col-lg-12">
                  <p style="color: #9c1111;">* Enter The Details Carefully As <span><strong>These Can Not Be Modified Later</strong></span></p>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
                  <div class="form-group">
                    <label for="orgnsn">Organisation</label><br>
                    <select class="form-control" name="orgnsn" id="orgnsn">

                      <!-- <option value="">Select Organisation</option> -->
                    <?php 

                    if (!isset($_GET['obid'])) {
                      ?><option value="">Select Organisation</option><?php
                    }



                    //if (isset($_GET['obid'])) {
                      $orgid = $row->orgnsn;
                      $orgqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                      while ($fthorg = mysqli_fetch_object($orgqr)) {
                        if($orgid==$fthorg->id)$sell="selected";
                        else $sell="";
                        echo "<option value='".$fthorg->id."' ".$sell.">".$fthorg->organisation."</option>";
                      }
                    //}
                    ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
                  <div class="form-group">
                    <label for="opnbalfor">Add Balance For</label><br>
                    <select class="form-control" name="opnbalfor" id="opnbalfor">
                        <option value="">--- Select Balance For ---</option>
                        <?php
                        /*if (isset($_GET['obid'])) {
                            echo "<option value='".$row->opnbalfor."'>".$row->opnbalfor."</option>";
                        }*/

                        $getbmsqr=mysqli_query($con,"select id,subtypenm FROM fin_grouping_subtype where status='1'");
                        while($fthbms=mysqli_fetch_object($getbmsqr)){
                            $id=$fthbms->id;
                            $subtypenm=$fthbms->subtypenm;
                            if(isset($_GET['hdid']) && $_GET['hdid']==$id)$seltd="selected";
                            else $seltd='';
                            ?>
                            <option value="<?=$id?>" <?=$seltd?>><?=$subtypenm?></option>
                        <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="seltypname">Select Name</label><br>
                    <select class="form-control" name="seltypname" id="seltypname">
                        <?php if(isset($_GET['obid'])){ ?>
                            <option value="<?=$nmid?>"><?=$usname?></option>
                        <?php }else{ ?>
                            <option value="">--- Pick Name ---</option>
                        <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="amt_type">Amount Type</label>
                    <select class="form-control" name="amt_type" id="amt_type">
                    <?php
                      if (isset($_GET['obid'])) {
                        echo "<option value='".$row->amt_type."'>".$row->amt_type."</option>";
                      }
                    ?>
                      <option value="">--- Amount Type ---</option>
                      <option value="Credit">Credit</option>
                      <option value="Debit">Debit</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="opnbalamt">Opening Balance Amount</label><br>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" class="form-control" name="opnbalamt" id="opnbalamt" value="<?php if (isset($_GET['obid'])) { $num = abs($row->opnbalamt); echo $num; } ?>" placeholder="9999.99" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="opnbal_date">Balance As On Date</label><br>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="opnbal_date" id="opnbal_date" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['obid'])) { echo $row->opnbal_date; } ?>" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group">
    						    <input type="submit" name="<?php if(isset($_GET['obid'])) { echo "upopnbalsbmt"; } else { echo "opnbalsbmt" ;} ?>" id="opnbalsbmt" value="<?php if(isset($_GET['obid'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
    				      </div>
                </div>
				      </div>
				    </fieldset> 
					</form>
				
				  <p style="padding-top:20px;">&nbsp;</p>
					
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
