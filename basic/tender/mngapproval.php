<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
	if(isset($_POST['aprvcrschk'])) { // Cross Check Approval

		$crschk_form = mysqli_real_escape_string($con, $_POST['crschk_form']);
		$tenum = mysqli_real_escape_string($con, $_POST['tenum']);
        $frmnm = mysqli_real_escape_string($con, $_POST['frmnm']);

		$crschkqry = mysqli_query($con, "UPDATE `tend_crosscheck` SET `is_crosschk`='1' WHERE `crschk_form`='$crschk_form' AND `tndr_num`='$tenum' AND `fnames`='$frmnm'");

		if ($crschkqry) {
			$msg = $crschk_form." Details Has Been Cross Checked";
		}
  }
?>

<?php
	if(isset($_POST['aprv'])) { // Final Approval

    $aprvl_form = mysqli_real_escape_string($con, $_POST['aprvl_form']);
    $tender_num =  mysqli_real_escape_string($con, $_POST['tender_num']);
    $formnm = mysqli_real_escape_string($con, $_POST['formnm']);

    $fnlqry = mysqli_query($con, "UPDATE `tend_approval` SET `is_approved`='1',`rjct_rsn`='' WHERE `aprvl_form`='$aprvl_form' AND `tender_num`='$tender_num' AND `frm_names`='$formnm'");

    if ($fnlqry) {
      $msg = "<p style='color: #4cae4c; font-weight: bold;'>".$aprvl_form." Form Has Been Approved</p>";
    }
  }
?>

<?php
	if(isset($_POST['rejection'])) { // Reject An Approval

        $aprvl_form = mysqli_real_escape_string($con, $_POST['tend_name']);
		$tender_num =  mysqli_real_escape_string($con, $_POST['tend_number']);
        $formnm = mysqli_real_escape_string($con, $_POST['formnm']);
		$rjct_rsn =  mysqli_real_escape_string($con, $_POST['rjct_rsn']);

		$updaprv = mysqli_query($con, "UPDATE `tend_approval` SET `is_approved`='2', `rjct_rsn`='$rjct_rsn' WHERE `aprvl_form`='$aprvl_form' AND `tender_num`='$tender_num' AND `frm_names`='$formnm'");

		if ($updaprv) {
			$msg = "<p style='color: #33D15B; font-weight: bold;'>".$aprvl_form." Form Has Been Rejected</p>";
		}
		else {
			$msg = "<p style='color: #bf0808; font-weight: bold;'>".$aprvl_form." Form can not be Rejected</p>";
		}
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Manage Approval System: Suryam Group</title>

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

    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> -->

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
		
		<link rel="shortcut icon" href="../images/favicon.png" />

    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

<!-- Cross Check Validation -->
<script>
  // Form Validation
  $(document).ready(function(){
    
    $("#vwcrschk,#aprvcrschk").click(function(){
      var crschk_form = $("#crschk_form").val();
      var tenum = $("#tenum").val();

      if( crschk_form ==''){
        $('#crschk_form').css("border","2px solid #ec1313");
        alert("Select Form Name");
        $('#crschk_form').focus();
        return false;
      }

      else if( tenum ==''){
        $('#crschk_form').css("border","1px solid #D3D3D3");

        $('#tenum').css("border","2px solid #ec1313");
        alert("Select Valid Tender Number");
        $('#tenum').focus();
        return false;
      }

      else {
        return true;
      }
    });
  });
</script>
<!-- End of Cross Check Validation -->

<!-- Approval Validation -->
<script>
  // Form Validation
  $(document).ready(function(){
    
    $("#vwaprv,#aprv").click(function(){
      
      var aprvl_form = $("#aprvl_form").val();
      var tender_num = $("#tender_num").val();


      if( aprvl_form ==''){
        $('#aprvl_form').css("border","2px solid #ec1313");
        alert("Select Form Name");
        $('#aprvl_form').focus();
        return false;
      }

      else if( tender_num ==''){
        $('#aprvl_form').css("border","1px solid #D3D3D3");

        $('#tender_num').css("border","2px solid #ec1313");
        alert("Select Valid Tender Number");
        $('#tender_num').focus();
        return false;
      }

      else {
        return true;
      }
    });
  });
</script>
<!-- End of Approval Validation -->

<!-- Dynamic Fetch of Tender Number in Cross Check -->
<script>
  $(document).ready(function() {
    $("#crschk_form").change(function() { 
      var crschk = $(this).val();
      if(crschk != "") {
        $.ajax({
          url:"tendnum.php",
          data:{crschk_form:crschk},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#tenum").html(resp);
          }
        });
      } else {
        $("#tenum").html("<option value=''>Select Valid Cross Check Form</option>");
      }
    });
  });
</script>
<!-- END -->

<!-- Dynamic Fetch of Names According To Tender Number in Cross Check -->
<script>
  $(document).ready(function() {
    $("#tenum").change(function() { 
      var tnnum = $(this).val();
      if(tnnum != "") {
        $.ajax({
          url:"formdtls.php",
          data:{tenum:tnnum},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#frmnm").html(resp);
          }
        });
      } else {
        $("#frmnm").html("<option value=''>Select Valid Cross Check Form</option>");
      }
    });
  });
</script>
<!-- END -->

<!-- Dynamic Fetch of Tender Number in Approval -->
<script>
  $(document).ready(function() {
    $("#aprvl_form").change(function() { 
      var aprvl = $(this).val();
      if(aprvl != "") {
        $.ajax({
          url:"tendnum.php",
          data:{aprvl_form:aprvl},
          type:'POST',
          success:function(response) {
            var rspns = $.trim(response);
            $("#tender_num").html(rspns);
          }
        });
      } else {
        $("#tender_num").html("<option value=''>Select Valid Final Form</option>");
      }
    });
  });
</script>
<!-- END -->

<!-- Dynamic Fetch of Names According To Tender Number in Approval -->
<script>
  $(document).ready(function() {
    $("#tender_num").change(function() { 
      var tnnm = $(this).val();
      if(tnnm != "") {
        $.ajax({
          url:"formdtls.php",
          data:{tender_num:tnnm},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#formnm").html(resp);
          }
        });
      } else {
        $("#formnm").html("<option value=''>Select Valid Final Form</option>");
      }
    });
  });
</script>
<!-- END -->

<!-- Form Views in Cross Check -->
<script type="text/javascript">
  function viewDtls() {
    var crschk_form = $("#crschk_form").val();
    var tenum = $("#tenum").val();
    var frmnm = $("#frmnm").val();

    if(crschk_form == "Searching") { var sloc='vwsearching.php';}
    if(crschk_form == "Tech Bidding") { var tbloc='vwtechbid.php';}
    if(crschk_form == "Costing") { var cloc='vwcosting.php';}
    if(crschk_form == "Testing") { var tloc='vwtesting.php';}
    if(crschk_form == "Financial") { var floc='vwfinancial.php';}
    if(crschk_form == "JV Consortium") { var jvloc='vwjv.php';}
    if(crschk_form == "Document Upgradation") { var duloc='vwdocsupgrd.php';}
    if(crschk_form == "Order Entry") { var oeloc='vworderentry.php';}

    if(crschk_form == "Searching" && tenum != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tend_num:tenum},
        type:'POST',
        success:function(response) {
          var sid = $.trim(response);
          window.location = sloc+"?id="+sid;
        }
      });
    }

    else if(crschk_form == "Tech Bidding" && tenum != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tnd_num:tenum},
        type:'POST',
        success:function(response) {
          var bid = $.trim(response);
          window.location = tbloc+"?id="+bid;
        }
      });
    }

    else if(crschk_form == "Costing" && tenum != "" && frmnm != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tndrnum:tenum, cstngnm:frmnm},
        type:'POST',
        success:function(response) {
          var cid = $.trim(response);
          window.location = cloc+"?id="+cid;
        }
      });
    }

    else if(crschk_form == "Testing" && tenum != "" && frmnm != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tndrnm:tenum, tstngnm:frmnm},
        type:'POST',
        success:function(response) {
          var tid = $.trim(response);
          window.location = tloc+"?id="+tid;
        }
      });
    }

    else if(crschk_form == "Financial" && tenum != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tndr_nm:tenum},
        type:'POST',
        success:function(response) {
          var fid = $.trim(response);
          window.location = floc+"?id="+fid;
        }
      });
    }

    else if(crschk_form == "JV Consortium" && tenum != "" && frmnm != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tndnm:tenum, jvcnnm:frmnm},
        type:'POST',
        success:function(response) {
          var jvid = $.trim(response);
          window.location = jvloc+"?id="+jvid;
        }
      });
    }

    else if(crschk_form == "Document Upgradation" && tenum != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tnd_nm:tenum},
        type:'POST',
        success:function(response) {
          var duid = $.trim(response);
          window.location = duloc+"?id="+duid;
        }
      });
    }

    else if(crschk_form == "Order Entry" && tenum != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tnum:tenum},
        type:'POST',
        success:function(response) {
          var oeid = $.trim(response);
          window.location = oeloc+"?id="+oeid;
        }
      });
    }

    else {
      return false;
    }
  }
</script>

<script type="text/javascript">
  function vwDtls() {
    var aprvl_form = $("#aprvl_form").val();
    var tender_num = $("#tender_num").val();
    var formnm = $("#formnm").val();

    if(aprvl_form == "Searching") { var sloc='vwsearching.php';}
    if(aprvl_form == "Tech Bidding") { var tbloc='vwtechbid.php';}
    if(aprvl_form == "Costing") { var cloc='vwcosting.php';}
    if(aprvl_form == "Testing") { var tloc='vwtesting.php';}
    if(aprvl_form == "Financial") { var floc='vwfinancial.php';}
    if(aprvl_form == "JV Consortium") { var jvloc='vwjv.php';}
    if(aprvl_form == "Document Upgradation") { var duloc='vwdocsupgrd.php';}
    if(aprvl_form == "Order Entry") { var oeloc='vworderentry.php';}

    if(aprvl_form == "Searching" && tender_num != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tend_num:tender_num},
        type:'POST',
        success:function(response) {
          var sid = $.trim(response);
          window.location = sloc+"?id="+sid;
        }
      });
    }

    else if(aprvl_form == "Tech Bidding" && tender_num != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tnd_num:tender_num},
        type:'POST',
        success:function(response) {
          var bid = $.trim(response);
          window.location = tbloc+"?id="+bid;
        }
      });
    }

    else if(aprvl_form == "Costing" && tender_num != "" && formnm != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tndrnum:tender_num, cstngnm:formnm},
        type:'POST',
        success:function(response) {
          var cid = $.trim(response);
          window.location = cloc+"?id="+cid;
        }
      });
    }

    else if(aprvl_form == "Testing" && tender_num != "" && formnm != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tndrnm:tender_num, tstngnm:formnm},
        type:'POST',
        success:function(response) {
          var tid = $.trim(response);
          window.location = tloc+"?id="+tid;
        }
      });
    }

    else if(aprvl_form == "Financial" && tender_num != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tndr_nm:tender_num},
        type:'POST',
        success:function(response) {
          var fid = $.trim(response);
          window.location = floc+"?id="+fid;
        }
      });
    }

    else if(aprvl_form == "JV Consortium" && tender_num != "" && formnm != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tndnm:tender_num, jvcnnm:formnm},
        type:'POST',
        success:function(response) {
          var jvid = $.trim(response);
          window.location = jvloc+"?id="+jvid;
        }
      });
    }

    else if(aprvl_form == "Document Upgradation" && tender_num != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tnd_nm:tender_num},
        type:'POST',
        success:function(response) {
          var duid = $.trim(response);
          window.location = duloc+"?id="+duid;
        }
      });
    }

    else if(aprvl_form == "Order Entry" && tender_num != "") {
      $.ajax({
        url:"get_ids.php",
        data:{tnum:tender_num},
        type:'POST',
        success:function(response) {
          var oeid = $.trim(response);
          window.location = oeloc+"?id="+oeid;
        }
      });
    }

    else {
      return false;
    }
  }
</script>

<script>
  function checkForm() {
    if ((document.getElementById('crschk_form').value == 'Costing') || (document.getElementById('crschk_form').value == 'Testing') || (document.getElementById('crschk_form').value == 'JV Consortium')) {

      document.getElementById('fnms').style.display = '';
    }

    else if ((document.getElementById('aprvl_form').value == 'Costing') || (document.getElementById('aprvl_form').value == 'Testing') || (document.getElementById('aprvl_form').value == 'JV Consortium')) {

      document.getElementById('frms').style.display = '';
    }

    else {
      document.getElementById('fnms').style.display = 'none';
      document.getElementById('frms').style.display = 'none';
    }
  }
</script>

<script>
  function showReject() {
    if (document.getElementById('tender_num').value != '') {
      document.getElementById('rjct').style.display = '';
    }

    else {
      document.getElementById('rjct').style.display = 'none';
    }
  }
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
                <h4 class="page-header">Manage Approval System</h4>
            	</div>
          	</div>
			  
            <!-- /.row -->
            <div class="row">
            <!-- Body Starts Here -->
              <div class="col-lg-12">
                <?php if (isset($msg)) {
                  echo "<center><i><strong>".$msg."</strong></i></center>";
                } ?>
                <div class="panel tabbed-panel panel-success">
                  <div class="panel-heading clearfix">
                    <div class="panel-title pull-left"><strong>Approval System</strong></div>
                    <div class="pull-right">
                      <ul class="nav nav-tabs">
                        <li class="active"><a href="#tab-success-1" data-toggle="tab"><strong>Cross Check Approval</strong></a></li>
                        <li><a href="#tab-success-2" data-toggle="tab"><strong>Form Approval</strong></a></li>
                      </ul>
                    </div>
                  </div>
                  <div class="panel-body">
                    <div class="tab-content">
                      <div class="tab-pane fade in active" id="tab-success-1">
                        <div class="jumbotron">
                          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="row">
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="crschk_form" style="color: #bb7614;">Select Form For Cross Check</label>
                                  <select class="form-control" name="crschk_form" id="crschk_form" onchange="checkForm()" required>
                                    <option value="">--- Select Form ---</option>
                                    <option value="Searching">Searching</option>
                                    <option value="Tech Bidding">Tech Bidding</option>
                                    <option value="Costing">Costing</option>
                                    <option value="Testing">Testing</option>
                                    <option value="Financial">Financial</option>
                                    <option value="JV Consortium">JV-Consortium - Tech Tie Up</option>
                                    <option value="Document Upgradation">Document Upgradation</option>
                                    <option value="Order Entry">Order Entry</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="tenum" style="color: #bb7614;">Tender Number</label>
                                  <select class="form-control" name="tenum" id="tenum" required>
                                    <option value="">--- Select Tender Number ---</option>
                                  </select>  
                                </div>
                              </div>
                              <div class="col-lg-3" id="fnms" style="display: none;">
                                <div class="form-group">
                                  <label for="frmnm" style="color: #bb7614;">Select Name</label>
                                  <select class="form-control" name="frmnm" id="frmnm">
                                    <option value="">--- Select Name ---</option>
                                  </select>  
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label style="color: #bb7614;">Operations</label><br>
                                  <a href="" class="btn btn-primary" name="vwcrschk" id="vwcrschk" onclick="return viewDtls()">View Details</a>
                                  <input type="submit" value="Approve" class="btn btn-success" name="aprvcrschk" id="aprvcrschk" style="text-decoration: none;" onClick="return confirm('View All The Details Before Cross Check Approval. Are you sure you want to Approve it ?');">
                                </div>
                              </div>
                            </div>
                          </form>
                        </div>
                      </div>

                      <div class="tab-pane fade" id="tab-success-2">
                        <div class="jumbotron">
                          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="row">
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="aprvl_form" style="color: #00707b;">Select Form For Final Approval</label>
                                  <select class="form-control" name="aprvl_form" id="aprvl_form" onchange="checkForm()" required>
                                    <option value="">--- Select Form ---</option>
                                    <option value="Searching">Searching</option>
                                    <option value="Tech Bidding">Tech Bidding</option>
                                    <option value="Costing">Costing</option>
                                    <option value="Testing">Testing</option>
                                    <option value="Financial">Financial</option>
                                    <option value="JV Consortium">JV-Consortium - Tech Tie Up</option>
                                    <option value="Document Upgradation">Document Upgradation</option>
                                    <option value="Order Entry">Order Entry</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="tender_num" style="color: #00707b;">Tender Number</label>
                                  <select class="form-control" name="tender_num" id="tender_num" onchange="showReject()" required>
                                    <option value="">--- Select Tender Number ---</option>
                                  </select>  
                                </div>
                              </div>
                              <div class="col-lg-3" id="frms" style="display: none;">
                                <div class="form-group">
                                  <label for="formnm" style="color: #00707b;">Select Name</label>
                                  <select class="form-control" name="formnm" id="formnm">
                                    <option value="">--- Select Name ---</option>
                                  </select>  
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label style="color: #00707b;">Operations</label><br>
                                  <a href="" class="btn btn-primary" name="vwaprv" id="vwaprv" onclick="return vwDtls()">View</a>
                                  <input type="submit" value="Approve" class="btn btn-success" name="aprv" id="aprv" style="text-decoration:none;" onClick="return confirm('View All The Details Before Final Approval. Are you sure you want to Approve it ?');">
                                  <button name='rjct' id='rjct' class='btn btn-warning' onClick="return value_assign();" style="display: none"><strong style="color: #9a0101;">Reject</strong></button>
                                </div>
                              </div>
                            </div>
                          </form>

                        <!-- Start diivision for Tender Rejection-->
                          <script type="text/javascript">
                            jQuery(document).ready(function(){
                              jQuery('#rjct').on('click', function(event) {
                                jQuery('#reject').toggle('show');
                                event.preventDefault();
                              });
                            });
                          </script>

                          
                          <div id="reject" style="margin-top: 20px; display: none;">
                            <form method="post" class="forms-sample">
                              <div class="row">
                                <div class="col-lg-8">
                                  <div class="form-group">
                                    <input type="hidden" name="tend_name" id="tend_name">
                                    <input type="hidden" name="tend_number" id="tend_number">
                                    <label for="rjct_rsn" style="color: #d9534f;">Reason For Rejection</label>
                                    <textarea class="form-control" name="rjct_rsn" id="rjct_rsn" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to reject/decline it"></textarea>
                                  </div>
                                </div>
                                <div class="col-lg-4">
                                  <input type="submit" name="rejection" id="rejection" value="Submit & Reject" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder;">
                                </div>
                              </div>
                            </form>
                          </div>
                          <!-- End of diivision for Tender Rejection-->
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.panel -->
              </div>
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
        <script>          
          function value_assign()
          {
            var aprvl_form = $("#aprvl_form").val();
            var tender_num = $("#tender_num").val();
            $("#tend_name").val(aprvl_form);
            $("#tend_number").val(tender_num);
          }
        </script>
    </body>
</html>
