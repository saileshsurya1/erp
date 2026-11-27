<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php

$history = "-1";
?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>View Creditor Details: Suryam Group</title>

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

  <link rel="shortcut icon" href="../images/favicon.png" />

  <!--Clock-->
  <script src="../js/clock.js" type="text/javascript"></script>
  <!--//Clock-->

  <script>
    $(document).ready(function() {
      startclock();
    })
  </script>

</head>

<body>
  <div id="wrapper">
    <!-- Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../header.php'); // include Header Portion 
      ?>
      <?php require_once('../menu.php'); // include Menu Portion 
      ?>
    </nav>

    <?php

    $id = $_GET['id'];

    $sql_fetch = mysqli_query($con, "SELECT x.*,y.`typenm`,z.`subtypenm`,a.`sname` FROM `prj_supplier` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=" . $id);

    $fetch = mysqli_fetch_object($sql_fetch);
    ?>

    <div id="page-wrapper">

      <div class="row">
        <div class="col-lg-12">
          <div class="col-lg-12">
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Customer Details</h3>
          </div>
        </div>
        <!-- /.col-lg-12 -->
      </div>
      <!-- /.row -->

      <div class="row">
        <!-- Body Starts Here -->
        <span>
          <a href="mng_crdtr_supplier_pdf_view.php?id=<?php echo $id ?>" class="btn btn-default" target="_blank" title="Download PDF">Download PDF</a>
        </span>

        <span style="float:right;">
          <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
        </span>



        <div class="row">
          <fieldset>
            <legend>
              <h5><b style="color: #148c98; margin-left: 20px;">Details</b></h5>
            </legend>
            <div class="col-lg-12">
              <div class="row">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Type: </label>
                    <?php echo $fetch->typenm; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Sub Type: </label>
                    <?php echo $fetch->subtypenm; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Customer Type: </label>
                    <?php echo $fetch->cstmrtype; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Primary Contact Name: </label>
                    <?php echo $fetch->contact_person; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Company Name: </label>
                    <?php echo $fetch->supplier_name; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Customer Email ID: </label>
                    <?php echo $fetch->supplier_mail; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Customer Work Phone: </label>
                    <?php echo $fetch->supplier_contact; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Customer Mobile Number: </label>
                    <?php echo $fetch->supplier_altno; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Designation: </label>
                    <?php echo $fetch->dsgntn; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Department: </label>
                    <?php echo $fetch->dprtmnt; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Website: </label>
                    <?php echo $fetch->website; ?>
                  </div>
                </div>
              </div>
            </div>
          </fieldset>

          <fieldset>
            <legend>
              <h5><b style="color: #148c98; margin-left: 20px;">Other Details</b></h5>
            </legend>
            <div class="col-lg-12">
              <div class="col-lg-6">
                <div class="form-group">
                  <label>GST Treatment: </label>
                  <?php echo $fetch->gsttreat; ?>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label>GSTIN / UIN: </label>
                  <?php echo $fetch->sup_tin_no; ?>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label>PAN: </label>
                  <?php echo $fetch->supplier_pan; ?>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label>Place Of Supply: </label>
                  <?php echo $fetch->sname; ?>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label>Tax Preference: </label>
                  <?php echo $fetch->taxprefer; ?>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label>Exemption Reason (if mentioned): </label>
                  <?php echo $fetch->exmrsn; ?>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label>GSTIN Attach: </label>
                  <a href="customer_attach/gst_attach/<?php echo $fetch->gstin_attach;  ?>" target="_blank"><?php echo $fetch->gstin_attach; ?></a>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label>Pan Attach: </label>
                  <a href="customer_attach/pan_attach/<?php echo $fetch->pan_attach;  ?>" target="_blank"> <?php echo $fetch->pan_attach; ?></a>
                </div>
              </div>
              <h5><strong style="text-decoration: underline; color: #465213;">Other Attachment</strong></h5>
              <?php
              $attachother = mysqli_query($con, "SELECT * FROM `prj_supplier_otherdocs` WHERE `unique_id`=" . $fetch->unique_id);
              while ($fthother = mysqli_fetch_object($attachother)) {
              ?>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label><?php echo $fthother->document_name; ?>:</label>
                    <a href="customer_attach/other_attach/<?php echo $fthother->doc_attach;  ?>" target="_blank"> <?php echo $fthother->doc_attach; ?></a>
                  </div>
                </div>
              <?php } ?>

            </div>
          </fieldset>

          <fieldset>
            <legend>
              <h5><b style="color: #148c98; margin-left: 20px;">Address</b></h5>
            </legend>
            <div class="col-lg-12">
              <div class="col-lg-6">
                <h5><strong style="text-decoration: underline; color: #465213;">BILLING ADDRESS</strong></h5>
                <div class="row">
                  <div class="col-lg-3">
                    <label>Attention: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->bilattn; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>Country: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->bilcntry; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>Address: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->supplier_address; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>City: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->bilcity; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>State: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo getStateName($con, $fetch->bilstate); ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>Zip Code: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->suplr_pincode; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>Phone: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->bilphone; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>Fax: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->bilfax; ?>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <h5><strong style="text-decoration: underline; color: #465213;">SHIPPING ADDRESS</strong></h5>
                <div class="row">
                  <div class="col-lg-3">
                    <label>Attention: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->shpattn; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>Country: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->shpcntry; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>Address: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->shpadd; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>City: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->shpcity; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>State: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo getStateName($con, $fetch->shpstate);  ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>Zip Code: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->shpzip; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>Phone: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->shpphone; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label>Fax: </label>
                  </div>
                  <div class="col-lg-9">
                    <?php echo $fetch->shpfax; ?>
                  </div>
                </div>
              </div>
            </div>
          </fieldset>
          <?php
          $empappID = array("1", "2", "215", "216", "74", "316", "219", "8", "43", "14", "13");
          if (in_array($_SESSION['ERP_SESS_ID'], $empappID)) {
            if ($fetch->sup_status == 0) { ?>
              <fieldset>
                <div class="col-lg-12">
                  <span class="pull-right">
                    <a href="mngcreditor.php?id=<?php echo $id; ?>&sup_status=1">
                      <button type="button" class="btn btn-success btn-xs" style="font-weight: bold;" onclick="return confirm('Are you sure to Approve?');">Approve</button>
                    </a>
                    <a href="mngcreditor.php?id=<?php echo $id; ?>&sup_status=2">
                      <button type="button" class="btn btn-danger btn-xs" style="font-weight: bold;" onclick="return confirm('Are you sure to reject?');">Reject</button>
                    </a>
                  </span>

                </div>
              </fieldset>
          <?php }
          } ?>


        </div>
        <!-- //Body Ends Here -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->

    <?php require_once('../footer.php');
    function getStateName($con, $stid)
    {
      $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
      $fthst = mysqli_fetch_object($splyqr);
      return $fthst->sname;
    }
    ?>

  </div>
  <!-- /#wrapper -->

  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>

  <!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>

</body>

</html>