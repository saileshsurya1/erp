<?php
require_once('../../auth.php');
require_once('../../config.php');
?>
<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcLimitentry.php <self page name>
# About Page: This page is used for lc Limit addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-09-08 <page creation date>
# Modification By: Sambit Kumar Pati <who recently modified this page>
# Modification Date: 18/09/2021 <page modification date>
# Linked Page(s): lcLimitlist.php, get_lcr_dtls.php  <pages name that link with this page> 
# Database Tables: mstr_emp , fin_lce ,fin_lce_aprv ,fin_lce_aprv, fin_lce ,fin_lcr ,prj_organisation, fin_bank,mstr_emp <tables name that link with this page>
-->

<?php
$created_by = $_SESSION['ERP_SESS_ID'];
$current_date = date("Y-m-d H:i:s");
$todaydate = date("Y-m-d");
$edt = date('d-m-Y');
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id='$empid'") or die(mysqli_error($con));
while ($rrs = mysqli_fetch_array($sq)) {
    $cnnn = $rrs['fullname'];
}

if (isset($_POST['submit'])) // Add query
{
  $orgid = mysqli_real_escape_string($con, $_POST['orgid']);
  // $bnk =mysqli_real_escape_string($con , $_POST['bnk']);                             
  // $accnum =mysqli_real_escape_string($con , $_POST['accnum']);
  $lmt = mysqli_real_escape_string($con, $_POST['lmt']);
  $lclmtdt = date('Y-m-d', strtotime($_POST['lclmtdt']));

  $sanctionid = mysqli_real_escape_string($con, $_POST['sanctionid']);
  $sanctionid_name = mysqli_real_escape_string($con, $_POST['sanction_id_name']);


  $sqs = mysqli_query($con, "SELECT count(*) as rds from fin_lclimit where orgid='" . $orgid . "' AND sanctionID='" . $sanctionid . "' ");
  $rsm = mysqli_fetch_object($sqs);
  if ($rsm->rds > 0) {
    $warning_msg = "LC Limit Already Exist With This Sanction ID and Organisation...";
  } else {
    $update_data = mysqli_query($con, "UPDATE `fin_lclimit` SET status ='0' WHERE sanc_id_name ='" . $sanctionid_name . "' AND status = '1' ") or die(mysqli_error($con));
    $mainins = mysqli_query($con, "INSERT INTO `fin_lclimit`(orgid,lmt , dt, sanctionID, sanc_id_name, created_by) VALUES ('$orgid','$lmt', '$todaydate', '$sanctionid', '$sanctionid_name', '$created_by')") or die(mysqli_error($con));
    $last_id = mysqli_insert_id($con);

    $hstryins = mysqli_query($con, "INSERT INTO `fin_lclimit_hstry`(fin_lclimit_id,orgid ,lmt , dt, sanctionID, created_by) VALUES ('$last_id','$orgid', '$lmt', '$todaydate', '$sanctionid', '$created_by')") or die(mysqli_error($con));
    $update_sublimit_data = mysqli_query($con, "UPDATE `lclimitentry_type` SET status ='0' WHERE sanc_id_name ='" . $sanctionid_name . "' AND status = '1' ") or die(mysqli_error($con));
    /********trupti*******/
    if (!empty($_POST['primary_checked_limit'])) {
      $primary_checked_limit = mysqli_real_escape_string($con, $_POST['primary_checked_limit']);
      $primary_lc_limit = mysqli_real_escape_string($con, $_POST['primary_lc_limit']);

      if (isset($_POST['primary_account_num'])) {
        $primary_account_num = mysqli_real_escape_string($con, $_POST['primary_account_num']);
        $primary_amt_lc_limit = mysqli_real_escape_string($con, $_POST['primary_amt_lc_limit']);

        $sub_limit = mysqli_query($con, "INSERT INTO `lclimitentry_type`(fin_lclimit_id ,limits ,account_no ,lc_limit,lc_limit_amnt ,limit_type ,sanction_id, sanc_id_name,status) VALUES ('" . $last_id . "','" . $primary_checked_limit . "', '" . $primary_account_num . "', '" . $primary_lc_limit . "', '" . $primary_amt_lc_limit . "', 'primary_limit', '" . $sanctionid . "', '" . $sanctionid_name . ",1')");
      } else {
        $primary_fin_bankacc = mysqli_real_escape_string($con, $_POST['bank_primary_account_num']);
        $bank_primary_amt_lc_limit = mysqli_real_escape_string($con, $_POST['bank_primary_amt_lc_limit']);

        $sub_limit = mysqli_query($con, "INSERT INTO `lclimitentry_type`(fin_lclimit_id ,limits ,account_no ,lc_limit,lc_limit_amnt ,limit_type ,sanction_id, sanc_id_name,status) VALUES ('" . $last_id . "','" . $primary_checked_limit . "', '" . $primary_fin_bankacc . "', '" . $primary_lc_limit . "', '" . $bank_primary_amt_lc_limit . "', 'primary_limit', '" . $sanctionid . "', '" . $sanctionid_name . "',1)");
      }
    }

    if (!empty($_POST['sub_limit'])) {
        
      foreach ($_POST['sub_limit'] as $key => $limit_value) {

        $sub_limit_accno = 'sub_limit_accno_' . $limit_value;
        $sub_limit_fin_bank_acc = 'sub_limit_bank_accno_' . $limit_value;
        $lc_limit = 'lc_limit_' . $limit_value;
        $lc_limit_amnt = 'lc_limit_amnt_' . $limit_value;
        
        if (isset($_POST[$sub_limit_accno])) {
          $sub_limit = mysqli_query($con, "INSERT INTO `lclimitentry_type`(fin_lclimit_id ,limits ,account_no ,lc_limit,lc_limit_amnt ,limit_type ,sanction_id, sanc_id_name,status) VALUES ('" . $last_id . "','" . $limit_value . "', '" . $_POST[$sub_limit_accno] . "', '" . $_POST[$lc_limit] . "','" . $_POST[$lc_limit_amnt] . "', 'sub_limit', '" . $sanctionid . "', '" . $sanctionid_name . "',1)");
        }

        if (isset($_POST[$sub_limit_fin_bank_acc])) {
          $sub_limit = mysqli_query($con, "INSERT INTO `lclimitentry_type`(fin_lclimit_id ,limits ,fin_bankacc_id ,lc_limit,lc_limit_amnt ,limit_type ,sanction_id, sanc_id_name,status) VALUES ('" . $last_id . "','" . $limit_value . "', '" . $_POST[$sub_limit_fin_bank_acc] . "', '" . $_POST[$lc_limit] . "','" . $_POST[$lc_limit_amnt] . "', 'sub_limit', '" . $sanctionid . "', '" . $sanctionid_name . "',1)");
        }
      }
    }
    /*********************/

    if ($hstryins) {
      $msg = "LC Limit Submitted Successfully  ...";
      echo "<script>
                    window.location.href = 'lclimitlist.php';
            </script>";
    }
  }
}


if (isset($_POST['update'])) // Add query
{
    $id = $_GET['id'];
    // $orgid =mysqli_real_escape_string($con , $_POST['orgid']);
    // $bnk =mysqli_real_escape_string($con , $_POST['bnk']);
    // $accnum =mysqli_real_escape_string($con , $_POST['accnum']);
    $lmt = mysqli_real_escape_string($con, $_POST['lmt']);
    // $lclmtdt = date('Y-m-d',strtotime($_POST['lclmtdt']));

    $sanctionid = mysqli_real_escape_string($con, $_POST['sanc_id']);
    $sanctionid_name = mysqli_real_escape_string($con, $_POST['sanction_id_name']);

    /********trupti*******/

    $get_all_limit = mysqli_query($con, "SELECT count(*) as all_limit from lclimitentry_type where fin_lclimit_id='" . $id . "' AND  sanc_id_name='" . $_GET['sanction_name'] . "' ");
    $res_all_limit = mysqli_fetch_object($get_all_limit);
    if ($res_all_limit->all_limit > 0) {
        $delet_limit = mysqli_query($con, "DELETE FROM lclimitentry_type WHERE fin_lclimit_id='" . $id . "' AND  sanc_id_name='" . $_GET['sanction_name'] . "'");

        $query = mysqli_query($con, "UPDATE `fin_lclimit` SET lmt='" . $lmt . "', sanctionID = '" . $sanctionid . "' WHERE id='" . $id . "' ") or die(mysqli_error($con));

        if (!empty($_POST['primary_checked_limit'])) {
            $primary_checked_limit = mysqli_real_escape_string($con, $_POST['primary_checked_limit']);
            $primary_lc_limit = mysqli_real_escape_string($con, $_POST['primary_lc_limit']);

            if (isset($_POST['primary_account_num'])) {
                $primary_account_num = mysqli_real_escape_string($con, $_POST['primary_account_num']);

                $sub_limit = mysqli_query($con, "INSERT INTO `lclimitentry_type`(fin_lclimit_id ,limits ,account_no ,lc_limit ,limit_type ,sanction_id,sanc_id_name) VALUES ('" . $id . "','" . $primary_checked_limit . "', '" . $primary_account_num . "', '" . $primary_lc_limit . "', 'primary_limit', '" . $sanctionid . "', '" . $sanctionid_name . "')");
            } else {
                $primary_fin_bankacc = mysqli_real_escape_string($con, $_POST['bank_primary_account_num']);

                $sub_limit = mysqli_query($con, "INSERT INTO `lclimitentry_type`(fin_lclimit_id ,limits ,fin_bankacc_id ,lc_limit ,limit_type ,sanction_id,sanc_id_name) VALUES ('" . $id . "','" . $primary_checked_limit . "', '" . $primary_fin_bankacc . "', '" . $primary_lc_limit . "', 'primary_limit', '" . $sanctionid . "', '" . $sanctionid_name . "')");
            }
        }

        if (!empty($_POST['sub_limit'])) {
            foreach ($_POST['sub_limit'] as $key => $limit_value) {

                $sub_limit_accno = 'sub_limit_accno_' . $limit_value;
                $sub_limit_fin_bank_acc = 'sub_limit_bank_accno_' . $limit_value;
                $lc_limit = 'lc_limit_' . $limit_value;

                if (isset($_POST[$sub_limit_accno])) {
                    $sub_limit = mysqli_query($con, "INSERT INTO `lclimitentry_type`(fin_lclimit_id ,limits ,account_no ,lc_limit ,limit_type ,sanction_id,sanc_id_name) VALUES ('" . $id . "','" . $limit_value . "', '" . $_POST[$sub_limit_accno] . "', '" . $_POST[$lc_limit] . "', 'sub_limit', '" . $sanctionid . "', '" . $sanctionid_name . "')");
                }

                if (isset($_POST[$sub_limit_fin_bank_acc])) {
                    $sub_limit = mysqli_query($con, "INSERT INTO `lclimitentry_type`(fin_lclimit_id ,limits ,fin_bankacc_id ,lc_limit ,limit_type ,sanction_id,sanc_id_name) VALUES ('" . $id . "','" . $limit_value . "', '" . $_POST[$sub_limit_fin_bank_acc] . "', '" . $_POST[$lc_limit] . "', 'sub_limit', '" . $sanctionid . "', '" . $sanctionid_name . "')");
                }
            }
        }
    }

    /*********************/

    if ($query) {
        $msg = "LC Limit Updated Successfully  ...";
        echo "<script>
                    window.location.href = 'lclimitlist.php';
            </script>";
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LC Processing : Suryam Group</title>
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
<script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
<![endif]-->
    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
    <!-- Calendar -->
    <script type="text/javascript" src="../../calendar/datepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css" />
    <!-- //Calendar -->

    <!-- Used For Auto Typing Search -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <!-- // Used For Auto Typing Search-->
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->
    <script>
        $(document).ready(function() {
            startclock();
        })
    </script>

    <style>
        .glyphicon {
            line-height: 0 !important;
        }
    </style>



</head>

<body>
    <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../../header.php'); // include Header Portion 
            ?>
            <?php require_once('../../menu.php'); // include Menu Portion 
            ?>
        </nav>
        <!-- EMPLOYEE DATA RETRIEVE FROM SESSION VARIABLE --------->
        <div id="page-wrapper">

            <section class="top-sec">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <h4 class="page-header alert-success p-3"><?php if (isset($_GET['id'])) {
                                                                        echo "Update LC Limit Details :";
                                                                    } else {
                                                                        echo "LC Limit Details Entry :";
                                                                    } ?></h4>
                        <?php
                        if (isset($msg)) {
                            echo "<b style=color:green;>" . $msg . "</b>";
                            echo "<br>";
                        }
                        if (isset($warning_msg)) {
                            echo "<b style=color:red;>" . $warning_msg . "</b>";
                            echo "<br>";
                        }
                        ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <a href="lclimitlist.php" class="btn btn-warning btn-xs float-right">Back to List</a>
                    </div>
                </div>
                <?php
                $query = mysqli_query($con, "SELECT DISTINCT x.`bnk`, z.`bnkname` FROM `fin_lclimit` x,`fin_bank` z WHERE x.`bnk`=z.`id` and x.`status`='1' ORDER BY x.`id` DESC");
                while ($fetcheddata = mysqli_fetch_object($query)) {
                    $bnk = $fetcheddata->bnk;
                    $bnkname = $fetcheddata->bnkname;
                    // echo "bnk = $bnk bnkname = $bnkname <br>";
                }
                ?>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <?php
                            if (isset($_GET['id'])) {
                                $id = $_GET['id'];

                                $readonly = "readonly";
                                $disabled = "disabled";
                                //echo "id = ".$id;
                                // $query = mysqli_query($con,"SELECT x.*, y.`organisation`, z.`bnkname`, z.`accnum` as acnumber, a.`fullname` FROM `fin_lclimit` x,`prj_organisation` y,`fin_bank` z,`mstr_emp` a WHERE x.`orgid`=y.`id` and x.`bnk`=z.`id` and x.`created_by`=a.`id` and x.`status`='1' and x.`id`='$id' ORDER BY x.`id` DESC");
                                $query = mysqli_query($con, "SELECT x.orgid, x.sanctionID, x.dt, x.created_by, y.organisation, z.fin_inst_type, z.bank_nbfc_id, z.do_sanc, a.*,b.fullname FROM fin_lclimit x, prj_organisation y, fin_loan_sanction z, lclimitentry_type a, mstr_emp b WHERE x.orgid=y.id AND x.sanctionID=z.id AND x.id=a.fin_lclimit_id AND x.created_by=b.id AND x.id='" . $id . "' ORDER BY x.id DESC");
                                $fetcheddata = mysqli_fetch_object($query);
                                // echo "<pre>";
                                // print_r($fetcheddata);
                            } else {
                                $readonly = "";
                                $disabled = "";
                            }
                            ?>
                            <input type="hidden" name="rcrdid" id="rcrdid" value="<?php if (isset($_GET['id'])) {
                                                                                        echo $id;
                                                                                    } ?>">
                            <input type="hidden" name="sanc_id" id="sanc_id" value="<?php if (isset($_GET['sanctionID'])) {
                                                                                        echo $_GET['sanctionID'];
                                                                                    } ?>">
                            <input type="hidden" name="sanction_id_name" id="sanction_id_name" value="<?php if (isset($_GET['sanction_name'])) {
                                                                                                            echo $_GET['sanction_name'];
                                                                                                        } ?>">
                            <div class="fieldVendor">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="org">Organisation :</label>
                                            <select name="orgid" id="orgid" class="form-control select2" onchange="getSanctionID();" <?php echo $disabled; ?>>
                                                <option value="">---Select Org---</option>
                                                <?php
                                                $sqs = mysqli_query($con, "SELECT * from prj_organisation where status='1'") or die(mysqli_error($con));
                                                while ($rsm = mysqli_fetch_array($sqs)) {
                                                    $idds = $rsm['id'];
                                                    $organisation = $rsm['organisation'];
                                                    if (isset($_GET['id'])) {
                                                ?>
                                                        <option value="<?php echo $idds; ?>" <?php if ($fetcheddata->orgid == $idds) {
                                                                                                    echo "selected";
                                                                                                } ?>><?php echo $organisation; ?></option>
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <option value="<?php echo $idds; ?>"><?php echo $organisation; ?></option>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="sanctionid">Sanction ID :</label>
                                            <select id="sanctionid" name="sanctionid" class="form-control select2" onchange="getInstituteName(this.value);" <?php echo $disabled; ?>>
                                                <option value="">No SANCTION ID</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="institute_name">Institute Name :</label>
                                            <input type="text" class="form-control" name="institute_name" id="institute_name" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">Date :</label>
                                            <div class="input-group">
                                                <input type="text" name="lclmtdt" placeholder="Select Date" id="lclmtdt" class="form-control" value="" autocomplete="off" readonly>
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="org">Limit :</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="text" step="0.01" name="lmt" id="lmt" class="form-control" placeholder="9699.99" value="" autocomplete="off" onkeypress="return ssd(this, event);" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <h4 class="text-center fw-bolder">Limit Type</h4>
                                    </div>
                                </div>


                                <div class="row" style="background: #b3b3b366;" id="all_limit">
                                </div>
                                <!--       <div class="row">
                           <div class="col-lg-4">
                             <div class="form-group">
                             <label for="org">Bank :</label>
                               <select name="bnk" id="bnk"  class="form-control">
                             <?php
                                if (isset($_GET['id'])) { // 
                                    echo "<option value='$fetcheddata->bnk'>$fetcheddata->bnkname</option>";
                                    $deptmntqry = mysqli_query($con, "SELECT * FROM `fin_bank` WHERE status='1' AND orgname='$fetcheddata->orgid'");
                                    $deptcnt = mysqli_num_rows($deptmntqry);
                                    if ($deptcnt > 0) {
                                        echo "<option value=''>--Select Bank--</option>";
                                        while ($data = mysqli_fetch_object($deptmntqry)) {
                                            echo "<option value='$data->id'>$data->bnkname</option>";
                                        }
                                    } else {
                                        echo "<option>No Records Found</option>";
                                    }
                                } else { ?>
                                         <option value="">-- Select Bank --</option><?php } ?>
                                       </select>
                                     </div>
                                   </div>
                           
                           
                                   <div class="col-lg-4">
                                    <div class="form-group">
                                      <label for="org">Account Number</label>
                                      <input type="hidden" name="accnum" id="accnum" placeholder="Account ID Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                echo $fetcheddata->accnum;
                                                                                                                            } ?>" class="form-control" readonly>
                                      <input type="text" name="accnoshow" id="accnoshow" placeholder="Account Number Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $fetcheddata->acnumber;
                                                                                                                                    } ?>" class="form-control" readonly>
                                    </div>
                                  </div>
                           
                           
                               </div> -->
                                <div class="col-lg-12"><br>
                                    <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                    echo "update";
                                                                } else {
                                                                    echo "submit";
                                                                } ?>" id="<?php if (isset($_GET['id'])) {
                                                                                                                                                echo "update";
                                                                                                                                            } else {
                                                                                                                                                echo "submit";
                                                                                                                                            } ?>" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                                                echo "UPDATE";
                                                                                                                                                                                                                            } else {
                                                                                                                                                                                                                                echo "SUBMIT";
                                                                                                                                                                                                                            } ?>" class="btn btn-success mr-2 float-right">
                                </div>
                        </form>
                    </div>
                    <p style="padding-top:20px;">&nbsp;</p>
                </div>
            </section>
        </div>
        <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../footer.php'); ?>
    </div>
    <!-- /#wrapper -->


    <script type="text/javascript">
        /*$("#orgid").change(function(){
      var orgid = $("#orgid").val();
      var str="<option value=''>--Select Bank--</option>";  
      if( orgid != ''){
        $.ajax(
        {
          url:"get_lclimit_dtls.php",
          data:{orgid:orgid},
          type:'POST',
          success:function(hulk)
          {
            var sd = $.trim(hulk);
            var str = sd;
            $("#bnk").html(str);
            document.getElementById("accnoshow").value = '';
            document.getElementById("accnum").value = '';
          }
        });
      }else{
        $("#bnk").html(str);
        document.getElementById("accnoshow").value = '';
        document.getElementById("accnum").value = '';
      }
    })
    $("#bnk").change(function(){
      var bnk = $("#bnk").val();
      var orgid=$("#orgid").val();
      if( bnk != '')
      {
        $.ajax(
        {
          url:"get_lclimit_dtls.php",
          data:{bnk:bnk,organid:orgid},
          type:'POST',
          success:function(hulk)
          {
            var sd = $.trim(hulk);
            var str = sd;
            var acc=str.split("*");
            document.getElementById("accnoshow").value = acc[0];
            document.getElementById("accnum").value = acc[1];
          }
        });
      }else{
        document.getElementById("accnoshow").value = '';
        document.getElementById("accnum").value = '';
      }      
    }) */

        function ssd(txt, evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode == 46) {
                //Check if the text already contains the . character
                if (txt.value.indexOf('.') === -1) {
                    return true;
                } else {
                    return false;
                }
            } else {
                if (charCode > 31 && (charCode < 48 || charCode > 57))
                    return false;
            }
            return true;
        }

        $(function() {
            $("#orgid").chosen();
            $("#").chosen();
        });

        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            return !(charCode > 31 && (charCode < 48 || charCode > 57));
        }

        /*trupti*/

        $(document).ready(function() {
            getSanctionID();
            getInstituteName();
        });

        function getSanctionID() {
            var org_id = $('#orgid').val(),
                sanc_id = $('#sanc_id').val();
            var sanc_name = $('#sanction_id_name').val();
            // alert(sanc_name);
            let sanctionhtml = '';

            $.ajax({
                url: "ajax_LC_Processing/ajax_get_sanctionID.php",
                data: {
                    orgid: org_id
                },
                dataType: "json",
                type: 'POST',
                beforeSend: function() {
                    // alert(this.data);return false;
                },
                success: function(data) {
                    sanctionhtml += '<option value="">--Select Sanction ID--</option>';
                    $.each(data.arr_sanctID_all, function() {
                        // alert(this.sanctionID);
                        if (this.nody == "1") {
                            if (sanc_id !== '' && sanc_name == this.sanc_id_name) {
                                //for edit part
                                sanctionhtml += '<option value="' + this.sanctionID + '" selected>' + this.sanc_id_name + '</option>';
                            } else {
                                sanctionhtml += '<option value="' + this.sanctionID + '">' + this.sanc_id_name + '</option>';
                            }
                        }

                        if (this.nody == "0") {
                            sanctionhtml += '<option value="">No Sanction ID...</option>';
                        }

                        $('#sanctionid').html(sanctionhtml);
                        $('#institute_name').val('');
                        $('#all_limit').html('');
                    });
                }
            });
        }

        function getInstituteName(sanct_id) {
            var organisation = $('#orgid').val();
            if (sanct_id == undefined) {
                sanct_id = $('#sanc_id').val(); //get hidden value for edit
            }

            $.ajax({
                url: "ajax_LC_Processing/ajax_get_institute.php",
                dataType: "json",
                data: {
                    sanction_id: sanct_id,
                    orgid: organisation
                },
                type: 'POST',
                beforeSend: function() {
                    // alert(this.data);return false;
                },
                success: function(data) {

                    $.each(data.arr_loansanction_all, function() {

                        if (this.nody == "1") {
                            $('#institute_name').val(this.institute_type);
                            $('#lclmtdt').val(this.sanc_date);
                            $('#sanction_id_name').val(this.sanc_name);

                        }

                        if (this.nody == "0") {
                            $('#institute_name').val('');
                            $('#lclmtdt').val('');
                            $('#sanction_id_name').val('');
                        }

                        get_all_loantype(this.sanc_name, sanct_id);

                    });

                }
            });
        }

        function get_all_loantype(sanctionid_name, sanct_id) {
            // alert(sanct_id);
            var organisation = $('#orgid').val();
            var rcrdid = $('#rcrdid').val();

            $.ajax({
                url: "ajax_LC_Processing/ajax_get_loantype.php",
                dataType: "html",
                data: {
                    sanction_id: sanct_id,
                    orgid: organisation,
                    sanctionid_name: sanctionid_name,
                    rcrdid: rcrdid
                },
                type: 'POST',
                beforeSend: function() {
                    // alert(this.data);return false;
                },
                success: function(data) {
                    $('#all_limit').html(data);
                }
            });
        }
    </script>

    <script>
        $(function() {
            $('#lclmtdt').datetimepicker({
                format: 'YYYY-MM-DD'
            });
        });

        $(document).ready(function() {

            $("#submit, #update").click(function() {
                var orgid = $("#orgid").val();
                var sanctionid = $("#sanctionid").val();
                var bank_name = $("#institute_name").val();
                // var bnk = $("#bnk").val();
                // var accnum = $("#accnum").val();
                var lmt = $("#lmt").val();
                var lclmtdt = $("#lclmtdt").val();

                var error = 0;

                $(".checked_limit:checked").each(function(i, e) {

                    var checked_limit = $(this).val();

                    if (checked_limit == 'LC') {
                        var primary_accnt_val = $("#primary_limit select[name='bank_primary_account_num']").val();
                        if (primary_accnt_val == '') {
                            error += 1;
                            $("select[name='bank_primary_account_num']").css('border', '1px solid red');
                        } else {
                            $("select[name='bank_primary_account_num']").css('border', '1px solid green');
                        }
                    } else {
                        var sublimit_accnt_val = $("select[name='sub_limit_bank_accno_" + checked_limit + "']").val();
                        if (sublimit_accnt_val == '') {
                            error += 1;
                            $("select[name='sub_limit_bank_accno_" + checked_limit + "']").css('border', '1px solid red');
                        } else {
                            $("select[name='sub_limit_bank_accno_" + checked_limit + "']").css('border', '1px solid red');
                        }
                    }

                });


                if (orgid == '') {
                    error += 1;
                    $("#orgid_chosen").css('border', '1px solid red');
                } else {
                    $("#orgid_chosen").css('border', '1px solid green');
                }

                if (sanctionid == '') {
                    error += 1;
                    $("#sanctionid").css('border', '1px solid red');
                } else {
                    $("#sanctionid").css('border', '1px solid green');
                }

                if (bank_name == '') {
                    error += 1;
                    $("#institute_name").css('border', '1px solid red');
                } else {
                    $("#institute_name").css('border', '1px solid green');
                }

                if (lclmtdt == '') {
                    error += 1;
                    $("#lclmtdt").css('border', '1px solid red');
                } else {
                    $("#lclmtdt").css('border', '1px solid green');
                }

                if (lmt == '' || lmt == 0) {
                    error += 1;
                    $("#lmt").css('border', '1px solid red');
                } else {
                    $("#lmt").css('border', '1px solid green');
                }

                // if( bnk ==''){
                //   alert("Choose Bank ");
                //   $("#bnk").focus();
                //   return false;
                // }

                // if( accnum ==''){
                //   alert("Account Number Cannot be empty . ......");
                //   $("#accnum").focus();
                //   return false;
                // }

                // if(lmt ==''){
                //   alert("Enter limit......");
                //   $("#lmt").focus();
                //   return false;
                // }


                // if( lclmtdt ==''){
                //   alert("Select Date .......");
                //   $("#lclmtdt").focus();
                //   return false;
                // }

                if (error > 0) {
                    return false;
                }

            });

            /*$("#update").click(function(){
              var orgid = $("#orgid").val();  
              var bnk = $("#bnk").val();
              var accnum = $("#accnum").val();
              var lmt = $("#lmt").val();
              var lclmtdt = $("#lclmtdt").val();

              if( orgid ==''){
                alert("Choose Organisation ");
                $("#orgid").focus();
                return false;
              }

              if( bnk ==''){
                alert("Choose Bank ");
                $("#bnk").focus();
                return false;
              }

              if( accnum ==''){
                alert("Account Number Cannot be empty . ......");
                $("#accnum").focus();
                return false;
              }

              if(lmt ==''){
                alert("Enter limit......");
                $("#lmt").focus();
                return false;
              }


              if( lclmtdt ==''){
                alert("Select Date .......");
                $("#lclmtdt").focus();
                return false;
              }

            });*/
        });
    </script>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>
</body>

</html>