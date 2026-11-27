<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['gstsbmt'])) // Add query
  { 
    $sbtyp = mysqli_real_escape_string($con, $_POST['sbtyp']);
    $taxtyp = mysqli_real_escape_string($con, $_POST['taxtyp']);
    $iotyp = mysqli_real_escape_string($con, $_POST['iotyp']);
    $gstslab = mysqli_real_escape_string($con, $_POST['gstslab']);
    $intstrate = mysqli_real_escape_string($con, $_POST['intstrate']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');

    $query="INSERT INTO `fin_gst_slab` (`sbtyp`, `taxtyp`, `iotyp`, `gstslab`, `intstrate`, `created_by`, `created_on`, `status`) VALUES ('$sbtyp', '$taxtyp', '$iotyp', '$gstslab', '$intstrate', '$created_by', '$created_on', '1')";

    $sql = mysqli_query($con , $query);
    if($sql) {
      $msg="GST Slab Details Added Successfully"; 
    }
  }
?>

<?php 
  if(isset($_POST['upgstsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $sbtyp = mysqli_real_escape_string($con, $_POST['sbtyp']);
    $taxtyp = mysqli_real_escape_string($con, $_POST['taxtyp']);
    $iotyp = mysqli_real_escape_string($con, $_POST['iotyp']);
    $gstslab = mysqli_real_escape_string($con, $_POST['gstslab']);
    $intstrate = mysqli_real_escape_string($con, $_POST['intstrate']);

    $up="UPDATE `fin_gst_slab` SET `sbtyp`='$sbtyp', `taxtyp`='$taxtyp', `iotyp`='$iotyp', `gstslab`='$gstslab', `intstrate`='$intstrate' WHERE `id`='$id'";

    $upsql = mysqli_query($con, $up);
    if($upsql) { $msg="GST Slab Details Updated Successfully"; }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_gst_slab` WHERE `id`='$id'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update GST Slab Details"; } else { echo "Add GST Slab Details" ;} ?> : Suryam Group</title>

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
    	
      $("#gstsbmt").click(function(){
        
        var taxtyp = $("#taxtyp").val();
        var iotyp = $("#iotyp").val();
        var gstslab = $("#gstslab").val();
        var intstrate = $("#intstrate").val();

        // Checking for Blank Fields.
        var numbers = /^[0-9]+\.?[0-9]*$/;

        if(taxtyp ==''){
          $('#taxtyp').css("border","2px solid #ec1313");
          alert("Select The Tax Type");
          $('#taxtyp').focus();
          return false;
        }

        else if (iotyp == '') {
          $('#taxtyp').css("border","1px solid #D3D3D3");

          $('#iotyp').css("border","2px solid #ec1313");
          alert("Pick The I/O Type");
          $('#iotyp').focus();
          return false;
        }

        else if (gstslab == '') {
          $('#taxtyp, #iotyp').css("border","1px solid #D3D3D3");

          $('#gstslab').css("border","2px solid #ec1313");
          alert("Select Amount Type");
          $('#gstslab').focus();
          return false;
        }

        else if (intstrate == '' || !intstrate.match(numbers)) {
          $('#taxtyp, #iotyp, #gstslab').css("border","1px solid #D3D3D3");

          $('#intstrate').css("border","2px solid #ec1313");
          alert("Mention The Exact Opening Balance Amount In Numbers or Decimals");
          $('#intstrate').focus();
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
        $("#opnbalfor").change(function() {
          var openbalfor = $(this).val();
          
          if(openbalfor != '') {
            $.ajax({
              url:"get_names.php",
              data:{opnbaltyp:openbalfor},
              type:'POST',
              success:function(response) {
                var resp = $.trim(response);
                $("#seltypname").html(resp);
              }
            });
          }
          else {
            $("#seltypname").html('<option>Select A Valid Type</option>');
          }
        });
      });
    </script>

    <?php if (isset($_GET['id'])) { ?>
      <script>
      $(document).ready(function() {
        getnm();
        function getnm() {
          var openbalfor = $("#opnbalfor").val();
        
          if(openbalfor != '') {
            $.ajax({
              url:"get_names.php",
              data:{opnbaltyp:openbalfor, typid:<?php echo $row->seltypname; ?>},
              type:'POST',
              success:function(response) {
                var resp = $.trim(response);
                $("#seltypname").html(resp);
              }
            });
          }
          else {
            $("#seltypname").html('<option>Select A Valid Type</option>');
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
          <div class="col-lg-12">
            <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update GST Slab Details"; } else { echo "Add GST Slab Details";} ?></h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
			  <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->  
  				<span style="float:right;">
  					<button onClick='javascript:location.href="mnggstslab.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
  				</span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				    <fieldset>
              <!-- <legend><h5><b>&nbsp;</b></h5></legend> -->
              <div class="col-lg-12" style="margin-left: 10px; margin-top: 40px;">
                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="sbtyp">Sub Type</label><br>
                      <select class="form-control" name="sbtyp" id="sbtyp" readonly>
                      <?php
                        $gstqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`='5'");
                        $fthqr = mysqli_fetch_object($gstqr);

                        echo "<option value='".$fthqr->id."'>".$fthqr->subtypenm."</option>";
                      ?>
                      </select>
                    </div>
                  </div>
                </div>
                
                <div class="row">
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="taxtyp">Tax Type</label><br>
                      <select class="form-control" name="taxtyp" id="taxtyp">
                      <?php
                        if (isset($_GET['id'])) {
                          echo "<option value='".$row->taxtyp."'>".$row->taxtyp."</option>";
                        }
                      ?>
                        <option value="">--- Pick Type of Tax ---</option>
                        <option value="Central">Central</option>
                        <option value="State">State</option>
                        <option value="Integrated">Integrated</option>
                        <option value="Cess">Cess</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="iotyp">I/O Type</label>
                      <select class="form-control" name="iotyp" id="iotyp">
                      <?php
                        if (isset($_GET['id'])) {
                          echo "<option value='".$row->iotyp."'>".$row->iotyp."</option>";
                        }
                      ?>
                        <option value="">--- Amount Type ---</option>
                        <option value="Input">Input</option>
                        <option value="Output">Output</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="gstslab">GST Slab</label><br>
                      <input type="text" class="form-control" name="gstslab" id="gstslab" value="<?php if (isset($_GET['id'])) { echo $row->gstslab; } ?>" placeholder="Ex: IGST @9%" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="intstrate">Rate of Interest</label><br>
                      <div class="input-group">
                      <input type="text" name="intstrate" id="intstrate" class="form-control" placeholder="Ex: 9" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->intstrate; } ?>">
                      <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                    </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-12">
                    <div class="form-group">
                      <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upgstsbmt"; } else { echo "gstsbmt"; } ?>" id="gstsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
                    </div>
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
