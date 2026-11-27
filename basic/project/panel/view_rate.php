<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: view_rate.php <self page name>
# About Page: This page is used to view the raised Vendor rate request.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-11-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-12

# Linked Page(s): 
# Database Tables: prj_rate_rqst_archive

-->

<?php
  if(isset($_POST['revise_sbmt'])){

    $bms_id = $_POST["bms_id"];
    $wrk_desc = $_POST["wrk_desc"];
    $uom = $_POST["uom"];
    $unit_rate = $_POST["unit_rate"];
    $cgst = $_POST["cgstn"];
    $sgst = $_POST["sgstn"];
    $igst = $_POST["igstn"];
    $gst_value = $_POST["gst_value"];
    $total_value = $_POST["total_value"];
    $revise_reason = $_POST['revise_reason'];
    $unique_id = $_POST['unique_id'];

    $vr_id = $_POST['vr_id'];

    $ins_qry = "INSERT INTO prj_rate_rqst_archive (unique_id,match_id, bms_id, wrk_desc, uom, unit_rate, cgst, sgst, igst, gst_value, total_value, revise_reason) SELECT unique_id,id, bms_id, wrk_desc, uom, unit_rate, cgst, sgst, igst, gst_value, total_value, revise_reason FROM `prj_rate_rqst` WHERE `id` = $vr_id";
    $sql_ins = mysqli_query($con,$ins_qry);

    $bms_query = mysqli_query($con,"UPDATE `prj_rate_rqst` SET `unique_id`='$unique_id',`bms_id`='$bms_id',`wrk_desc`='$wrk_desc',`uom`='$uom',`unit_rate`='$unit_rate',`cgst`='$cgst',`sgst`='$sgst',`igst`='$igst',`gst_value`='$gst_value',`total_value`='$total_value',`revise_reason`='$revise_reason' WHERE id = $vr_id ");

    if($bms_query){
      $msg="Revised the work value Successfully ";
    }

  } 
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Vendor Rate Request Details: Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;">VENDOR RATE REQUEST DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

        <?php 
          $id=$_GET['id'];
          $sql_fetch = mysqli_query($con,"SELECT * FROM `prj_rate_rqst_prjct` WHERE id = $id AND status='1' ");
          $fetch = mysqli_fetch_object($sql_fetch);
        ?>         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   <?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
    <span style="float:right;">
    <button onClick='javascript:location.href = "vw_rate_rqst.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span>   
        <fieldset>
          <legend>
            <h5>
              <b>Vendor Rate Request Details:-</b>
            </h5><br>
          </legend> 
            <div class="col-lg-12">
              <div class="col-lg-6">              
                  <div class="form-group">
                      <label for="spid">Sub Project Name: </label>
                        <?php 
                          $sql_fetchs = mysqli_query($con,"SELECT z.`spname` FROM `prj_rate_rqst_sp` y, `prj_subproject` z WHERE y.`unique_id` = $fetch->unique_id AND y.sp_id = z.id AND z.status='1' ");
                          $k = 1;
                            while($fetchs = mysqli_fetch_object($sql_fetchs)){
                              echo $k.") ".$fetchs->spname. "</br>";
                              $k++;
                            }
                        ?>
                  </div>
              </div> 
              <div class="col-lg-6">
                <div class="form-group">
                    <label for="spname">Terms: </label>
                      <?php echo $fetch->terms; ?>
                </div>
              </div>           
            </div>
        </fieldset><br>
        
        <fieldset>
                    <legend><h5><b>Work Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                            <th>Sl. No</th>
                            <th>Billing Milestone</th>
                            <th>Work Desc</th>
                            <th>UOM</th>
                            <th>Unit Rate</th>
                            <th>CGST %</th>
                            <th>SGST %</th>
                            <th>IGST %</th>
                            <th>GST Value</th>
                            <th>Total Value</th>
                            <th>Reason for revise</th>
                            <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php 
                        
                        $sql_fetchwrk = mysqli_query($con,"SELECT DISTINCT z.`sub_bms`, y.* FROM `prj_rate_rqst` y, `prj_sub_bms` z WHERE y.`unique_id` ='$fetch->unique_id' AND y.`bms_id` = z.`id`");

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchwrk = mysqli_fetch_object($sql_fetchwrk)) { ?>
                            
                            
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchwrk->sub_bms; ?></td>
                                <td><?php echo $fetchwrk->wrk_desc; ?></td>
                                <td><?php echo $fetchwrk->uom; ?></td>
                                <td><?php echo "Rs. ".$fetchwrk->unit_rate; ?></td>
                                <td><?php echo $fetchwrk->cgst." %"; ?></td>
                                <td><?php echo $fetchwrk->sgst." %"; ?></td>
                                <td><?php echo $fetchwrk->igst." %"; ?></td>
                                <td><?php echo "Rs. ".$fetchwrk->gst_value; ?></td>
                                <td><?php echo "Rs. ".$fetchwrk->total_value; ?></td>
                                <td><?php echo $fetchwrk->revise_reason; ?></td> 
                                <td>
                                  <button id="revise<?php echo $fetchwrk->id; ?>" class="btn btn-warning btn-xs"><strong>Revise</strong></button>
                                </td>
                              </tr>
                            

<script>
  // This Script is Dynamic Hide/Show for "Revise" Table.
  $(document).ready(function(){
    $("#showdetail<?php echo $fetchwrk->id; ?>").hide();

    $("#revise<?php echo $fetchwrk->id; ?>").click(function(){
      $("#showdetail<?php echo $fetchwrk->id; ?>").toggle();
    });

    // $("#closediv<?php echo $fetchwrk->id; ?>").click(function(){
    //   $("#showdetail<?php echo $fetchwrk->id; ?>").hide();
    // });
  });
</script>

<tr> 
  <td colspan='12'>
    <table class="table table-striped" id="showdetail<?php echo $fetchwrk->id; ?>" style="border:2px ridge darkred;">
      <tr>
        <td colspan='9'>
          <form name="revise_form" method="post">
            <input type="hidden" name="enquiry_id" value="<?php echo $fetchwrk->id; ?>"> 
            <div class="col-lg-12">
              <div class="col-lg-2">
                <div class="form-group">
                  <label for="unit_rate">Unit Rate</label>
                  <input type="hidden" name="bms_id" id="bms_id<?php echo $i; ?>" class="form-control" value="<?php echo $fetchwrk->bms_id; ?>" readonly required>
                  <input type="hidden" name="wrk_desc" id="wrk_desc<?php echo $i; ?>" class="form-control" readonly value="<?php echo $fetchwrk->wrk_desc; ?>">

                  <input type="text" name="unit_rate" id="unit_rate<?php echo $i; ?>" class="form-control unitadd" required autocomplete='off' placeholder="Enter Unit rate">
                </div>
              </div>
              <div class="col-lg-1">
                <div class="form-group">
                  <label for="cgst">CGST</label>
                  <input type="text" name="cgst" id="cgst<?php echo $i; ?>" class="form-control"  required autocomplete='off' placeholder="Enter CGST">
                  <input type="hidden" name="cgstn" id="cgstn<?php echo $i; ?>" class="form-control" required readonly>
                </div>
              </div>
              <div class="col-lg-1">
                <div class="form-group">
                  <label for="sgst">SGST</label>
                  <input type="text" name="sgst" id="sgst<?php echo $i; ?>" class="form-control unitsg" required autocomplete='off' placeholder="Enter SGST">
                  <input type="hidden" name="sgstn" id="sgstn<?php echo $i; ?>" class="form-control" required readonly>
                </div>
              </div>
              <div class="col-lg-1">
                <div class="form-group">
                  <label for="igst">IGST</label>
                  <input type="text" name="igst" id="igst<?php echo $i; ?>" class="form-control" required autocomplete='off' placeholder="Enter IGST">
                  <input type="hidden" name="igstn" id="igstn<?php echo $i; ?>" class="form-control" required>
                </div>
              </div>
              <div class="col-lg-2">
                <div class="form-group">
                  <label for="gst_value">GST Value</label>
                  <input type="hidden" name="unique_id" id="unique_id<?php echo $i; ?>" class="form-control" readonly value="<?php echo $fetchwrk->unique_id; ?>">

                  <input type="text" name="gst_value" id="gst_value<?php echo $i; ?>" class="form-control unitgst" required autocomplete='off' readonly>
                </div>
              </div>
              <div class="col-lg-2">
                <div class="form-group">
                  <label for="total_value">Total Value</label>
                  <input type="hidden" name="uom" id="uom<?php echo $i; ?>" class="form-control" readonly value="<?php echo $fetchwrk->uom; ?>">

                  <input type="text" name="total_value" id="total_value<?php echo $i; ?>" class="form-control unitttl" required autocomplete='off' readonly>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="revise_reson">Reason for Change</label>
                  <input type="hidden" name="vr_id" id="vr_id" class="form-control" value="<?php echo $fetchwrk->id; ?>">
                  <textarea name="revise_reason" id="revise_reason" placeholder="Enter reason for changes" class="form-control"></textarea>
                </div>
              </div>
            </div>
            <input type="submit" name="revise_sbmt" id="revise_sbmt" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
          </form>
        </td>
      </tr>

      <tr>
        <th>Sl. No</th>
        <th>Unit Rate</th>
        <th>CGST %</th>
        <th>SGST %</th>
        <th>IGST %</th>
        <th>GST Value</th>
        <th>Total Value</th>
        <th>Reason</th>
        <th></th>
        <!-- <th>
          <button id="closediv<?php echo $fetchwrk->id; ?>" class="btn btn-danger btn-xs" style="float: right;"><strong>Close</strong></button>
        </th> -->
      </tr>
        <?php   
          $qry_archive = mysqli_query($con, "SELECT * FROM `prj_rate_rqst_archive` WHERE `match_id` =". $fetchwrk->id." ORDER BY `id` DESC");
          $p = 1;
          while($ftch_archive = mysqli_fetch_object($qry_archive))
            {
        ?>   

        <tr> 
          <td><?php echo $p; ?></td> 
          <td ><?php echo $ftch_archive->unit_rate; ?></td>
          <td ><?php echo $ftch_archive->cgst; ?></td>
          <td><?php echo $ftch_archive->sgst; ?></td>
          <td><?php echo $ftch_archive->igst; ?></td>
          <td><?php echo $ftch_archive->gst_value; ?></td>
          <td><?php echo $ftch_archive->total_value; ?></td>
          <td><?php echo $ftch_archive->revise_reason; ?></td>
          <td>&nbsp;</td>                       
        </tr> 
        <?php $p++; }  ?>
    </table>
  </td>
</tr>


<script>
    $("#sgst<?php echo $i; ?>").blur(function(){

        var sg = $("#sgst<?php echo $i; ?>").val();
        if(sg != ''){
            $("#igst<?php echo $i; ?>").prop('disabled', true);
            $("#igst<?php echo $i; ?>").val('0');
        }

        var unit_rate = $("#unit_rate<?php echo $i; ?>").val();
        var cgst = parseInt($("#cgst<?php echo $i; ?>").val());
        var sgst = parseInt($("#sgst<?php echo $i; ?>").val());
        var mix = +(cgst+sgst);
        var gstv = (unit_rate*mix)/100;
        var ttl = +unit_rate+gstv;

        $("#gst_value<?php echo $i; ?>").val(gstv);
        $("#total_value<?php echo $i; ?>").val(ttl);

    });
</script>

<script>
    $("#igst<?php echo $i; ?>").blur(function(){

        var ig = $("#igst<?php echo $i; ?>").val();
        if(ig != ''){
            $("#cgst<?php echo $i; ?>").prop('disabled', true);
            $("#sgst<?php echo $i; ?>").prop('disabled', true);
            $("#cgst<?php echo $i; ?>").val('0');
            $("#sgst<?php echo $i; ?>").val('0');
        }

        var unit_ratev = $("#unit_rate<?php echo $i; ?>").val();
        var igst = $("#igst<?php echo $i; ?>").val();
        var gstvi = (unit_ratev*igst)/100;
        var ttliv = +unit_ratev+gstvi;

        $("#gst_value<?php echo $i; ?>").val(gstvi);
        $("#total_value<?php echo $i; ?>").val(ttliv);

    });
</script>

<script>
        $("#igst<?php echo $i; ?>").keyup(function(){
            var b = $("#igst<?php echo $i; ?>").val();
            $("#igstn<?php echo $i; ?>").val(b);
        });
        $("#cgst<?php echo $i; ?>").keyup(function(){
            var b = $("#cgst<?php echo $i; ?>").val();
            $("#cgstn<?php echo $i; ?>").val(b);
        });
        $("#sgst<?php echo $i; ?>").keyup(function(){
            var b = $("#sgst<?php echo $i; ?>").val();
            $("#sgstn<?php echo $i; ?>").val(b);
        });
    </script>

      <?php
        $i++; 
        } ?>
      <!-- <tr>
        <td colspan="4"><b>TOTAL</b></td>
        <td><?php echo "Rs. ".$fetch->total_unit_price; ?></td>
        <td colspan="3"></td>
        <td><?php echo "Rs. ".$fetch->total_gst_value; ?></td>
        <td colspan="2"><?php echo "Rs. ".$fetch->total_amnt; ?></td>
      </tr>
    </table>
  </td>
</tr> -->
</tbody>
</table>
        </fieldset><br><br>


              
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
