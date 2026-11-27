<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
   $history="-1";
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>View Testing Details: Suryam Group</title>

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
            startclock ();
          })
        </script>
<!-- For supply Button-->
  <script type="text/javascript">
  $(document).ready(function() {
    $("#supply").click(function() { 
      var sup = $("#supply").val();
  
      if(sup != "") {
        $.ajax({
          url:"supply_ajx.php",
          data:{t_id:sup},
          type:'POST',
          success:function(data) {
             var sd = $.trim(data);
             $("#stuv").html(sd);
   
          }
        });
       
      }
    });
  });
</script>
<!-- For Return Button-->
  <script type="text/javascript">
  $(document).ready(function() {
    $("#return").click(function() { 
      var rtn = $(this).val();
      if(rtn != "") {
        $.ajax({
          url:"return_ajx.php",
          data:{rt_id:rtn},
          type:'POST',
          success:function(data) {
             var sdr = $.trim(data);
             $("#stuv").html(sdr);
   
          }
        });
      }
    });
  });
</script>
<!-- For testing Button-->
  <script type="text/javascript">
  $(document).ready(function() {
    $("#testing").click(function() { 
      var tst = $(this).val();
      //alert(tst);
      if(tst != "") {
        $.ajax({
          url:"testing_ajx.php",
          data:{ts_id:tst},
          type:'POST',
          success:function(data) {
             var sdtst = $.trim(data);
             $("#stuv").html(sdtst);
   
          }
        });
      }
    });
  });
</script>
<!-- For handover Button-->
  <script type="text/javascript">
  $(document).ready(function() {
    $("#handover").click(function() { 
      var handov = $(this).val();
      //alert(handov);
      if(handov != "") {
        $.ajax({
          url:"handover_ajax.php",
          data:{hdo_id:handov},
          type:'POST',
          success:function(data) {
             var sdhd = $.trim(data);
             $("#stuv").html(sdhd);
   
          }
        });
      }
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

            <?php   

              $id=$_GET['id'];

              $sql_fetch = mysqli_query($con, "SELECT x.*, y.*,z.`tndrnum`,`tndorg`,`onsubdt`,`offsubdt`,`bidcmpny`,a.`tend_num`,`assign_date`,`trgtst_date` FROM `tend_testing` x, `tend_searching` y, `tend_techbid` z, `tend_approve_tenders` a WHERE x.`srch_id`=y.`id` AND x.`techbid_id`=z.`id` AND x.`tndrnum`=a.`tend_num` AND x.`unique_code`=y.`unique_code` AND x.`status`='1' AND x.`id`=".$id);
           

              $fetch = mysqli_fetch_object($sql_fetch);
            ?>

            <div id="page-wrapper">
          		<div class="row">
                <div class="col-lg-12">
                  <div class="col-lg-12">
                    <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Testing Details</h3>
                  </div>
                </div>
                <!-- /.col-lg-12 -->
              </div>
              <!-- /.row -->

              <div class="row">
              <!-- Body Starts Here -->

            		<span style="float:right;">
                  <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
            		</span>

                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

                <div class="row">
                  <div class="col-lg-12">
                    <fieldset>
                      <legend><h5><b style="color: #148c98; margin-left: 20px;">Tender Details</b></h5></legend>
                      <div class="col-lg-12">
                        <div class="col-lg-12">
                          <div class="form-group">
                            <label for="tname" style="text-decoration: underline;">Tender Name: </label>
                            <?php echo $fetch->tndrname; ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-12">    
                        <div class="col-lg-6 col-md-6 col-sm-6">
                          <div class="form-group">
                            <label for="tcode">Tender Code: </label>
                            <?php echo $fetch->tndrcode; ?>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                          <div class="form-group">
                            <label for="tnum">Tender Number: </label>
                            <?php echo $fetch->tndrnum; ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-12">
                        <div class="col-lg-3 col-md-6">
                          <div class="form-group">
                            <label for="onsublast">Submission Last Date (Online): </label>
                            <?php echo $fetch->onsubdt; ?>
                          </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                          <div class="form-group">
                            <label for="offsublast">Submission Last Date (Offline): </label>
                            <?php echo $fetch->offsubdt; ?>
                          </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                          <div class="form-group">
                            <label for="bdnm">Bidder Name:</label>
                            <?php
                                            $tstorg = $fetch->bidcmpny;
                                            $orgqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$tstorg' AND `status`='1'");
                                            $fthcebid = mysqli_fetch_object($orgqr);
                                            echo $fthcebid->organisation;
                                        ?>
                          </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                          <div class="form-group">
                            <label for="teng">Testing Eng: </label>
                            <?php
                            $tssteng= $fetch->testengg;
                               $tsstqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$tssteng' AND `status`='1'");
                                $fthnm = mysqli_fetch_object($tsstqr);
                                echo $fthnm->fullname;

                             ?>

                          </div>
                        </div>
                      </div>
                      <div class="col-lg-12">
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="asgndt">Assign Date:</label>
                            <?php echo $fetch->assign_date; ?>
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="trgdt">Target Date:</label>
                            <?php echo $fetch->trgtst_date; ?>
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="cmpdt">Completion Date:</label>
                            <?php echo $fetch->cmplindt_t; ?>
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="aging">Ageing:</label>
                            <?php echo $fetch->aging; ?>
                          </div>
                        </div>
                      </div>
                                  <div class="col-lg-9">
                                    <div class="form-group">
                                        <label style="text-decoration: underline;">MNRE Guide Line:</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>MNRE Guide Line</th>
                                                     <th>Attachment</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $mnreqr = mysqli_query($con, "SELECT * FROM `tend_testing_mgl` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_mnre = mysqli_num_rows($mnreqr);

                                                if ($count_mnre > 0) {
                                                   while ($getmnre = mysqli_fetch_object($mnreqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                               <td><?php echo $getmnre->mirgud_l; ?></td>
                  
                                                    <td>
                                   <strong><a style="text-decoration: none;" href="dwnldmnre.php?id=<?php echo $getmnre->id; ?>&&download_file=<?php echo $getmnre->m_uplode; ?>"><?php echo $getmnre->m_uplode; ?></a></strong>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div> 
                    </fieldset>
                    <fieldset>
                      <div class="col-lg-12">
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="trept">Test Report Available:</label>
                             <?php echo $fetch->treq; ?>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <div class="form-group">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                    <th>Date</th>
                                                    <th>Report</th>
                                                     <th>Attachment</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $traqr = mysqli_query($con, "SELECT * FROM `tend_testing_t_report` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_tra = mysqli_num_rows($traqr);

                                                if ($count_tra > 0) {
                                                   while ($getra = mysqli_fetch_object($traqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                               <td><?php echo $getra->dtr; ?></td>
                                               <td><?php echo $getra->reqp; ?></td>
                                                    <td>
                                   <strong><a style="text-decoration: none;" href="dwnldreport.php?id=<?php echo $getra->id; ?>&&download_file=<?php echo $getra->requp; ?>"><?php echo $getra->requp; ?></a></strong>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="4" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                </div>
                           </div>
                         </div>
                         <div class="col-lg-12">
                          <div class="col-lg-3">
                            <div class="form-group">
                              <label for="tron">Test Required:</label>
                              <?php echo $fetch->tstrq; ?>
                            </div>
                          </div>
                  <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <!-- .panel-heading -->
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Testing Price Approval</a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse ">
                                 <div class="panel-body">
                                   <div class="col-lg-8">
                                    <div class="form-group">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                <th>#</th>
                                                <th>Material</th>
                                                <th>Test Price</th>
                                                <th>Timining</th>
                                                <th>Lab</th>
                                                <th>Lab Test</th>
                                                <th>Contact Name</th>
                                                <th>Designation</th>
                                                <th>Cell</th>
                                                <th>Mail</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                $sl = 1;
                                                $tpaqr = mysqli_query($con, "SELECT * FROM `tend_testing_pri_aprv` WHERE `unq_code`='$fetch->unique_code'");
                                                $count_tpa = mysqli_num_rows($tpaqr);

                                                if ($count_tpa > 0) {
                                                   while ($getpa = mysqli_fetch_object($tpaqr)) {
                                            ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $sl; ?></td>
                                               <td><?php echo $getpa->mtrt; ?></td>
                                               <td><?php echo $getpa->t_price; ?></td>
                                               <td><?php echo $getpa->tming; ?></td>
                                               <td><?php echo $getpa->labt; ?></td>
                                               <td><?php echo $getpa->labty; ?></td>
                                               <td><?php echo $getpa->cntnm; ?></td>
                                               <td><?php echo $getpa->degnt; ?></td>
                                               <td><?php echo $getpa->cellt; ?></td>
                                               <td><?php echo $getpa->mailt; ?></td>

                                                </tr>

                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } ?>
                                            <tbody style="width:500px;">
                      
                                           <tr>
                                             <th colspan="2" style="color: #900c09;">Total</th>
                                            <th ><?php echo $fetch->tst_price; ?> </th>
                                             <th colspan="8"></th> 
                                          </tr>
                                            </tbody>
                                            
                                        </table>
                                </div>
                           </div>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Material Approval</a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="panel-collapse collapse">
                                            <div class="panel-body">
                                            <div class="col-lg-8">
                                    <div class="form-group">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                 <th>Material</th>
                                                 <th>Test INC GST</th>
                                                 <th>Manufacture</th>
                                                 <th>Quote/SPE</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                
                                                $tpaqr = mysqli_query($con, "SELECT DISTINCT x.`apnd_id` FROM `tend_testing_maprvr` x, `tend_testing` y WHERE x.`unq_code`= y.`unique_code` AND y.`id`= '$id' group by x.`apnd_id`");
                                                $count_tpa = mysqli_num_rows($tpaqr);

                                                if ($count_tpa > 0) {
                                                   while ($getpa = mysqli_fetch_object($tpaqr)) {
                                                         
              
                    $apndstg = $getpa->apnd_id;           
                        $gtstgqr1 = mysqli_query($con, "SELECT x.* FROM `tend_testing_maprvr` x,`tend_testing` a WHERE x.`apnd_id`='$apndstg' AND a.`unique_code` =x.`unq_code` AND a.`id`=".$id);
                          $c = 1;
                                $ttlapnd = mysqli_num_rows($gtstgqr1);
                                //echo $ttlapnd;
                                if ($ttlapnd > 0) {
                                  while ($fthvmrap = mysqli_fetch_object($gtstgqr1)){
                  // echo $fthvpbi->id;
            
                                            ?>
                                            <tbody>
                                                <tr>
                                               <td><?php echo $fthvmrap->mtrilap; ?></td>
                                               <td><?php echo $fthvmrap->tstin_gst; ?></td>
                                               <td><?php echo $fthvmrap->manuf; ?></td>
                                               <td><strong><a style="text-decoration: none;" href="dwnldmtrapv.php?id=<?php echo $fthvmrap->id; ?>&&download_file=<?php echo $fthvmrap->qtup; ?>"><?php echo $fthvmrap->qtup; ?></a></strong></td>
                                              

                                                </tr>

                                            </tbody>
                                            <?php
                                                }
                                               }  ?>
                                               <?php
                                               $apndstgtol = $getpa->apnd_id;           
                  $gtstgqrtol = mysqli_query($con, "SELECT x.*  FROM `tend_testing_mtrap_tol` x,`tend_testing` a WHERE x.`apnd`='$apndstgtol' AND a.`unique_code` =x.`unq_code` AND a.`id`=".$id);
                  while ($fthtolv = mysqli_fetch_object($gtstgqrtol)){ 
                  ?>
                                            <tbody style="width:500px;">
                                           <tr>
                                             <th style="color: #900c09;">Total</th>
                                            <th ><?php echo $fthtolv->tst_tol_gst; ?> </th>
                                             <th colspan="8"></th> 
                                          </tr>
                                            </tbody>
                                            <?php } } } ?>
                                        </table>
                                </div>
                           </div>
                                  
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- .panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                         </div>
                                            <?php
$fetchbutt = mysqli_query($con,"SELECT x .`id`,`final_approval` FROM `tend_testing` x WHERE x.`status`='1' AND x.`id`=".$id);

$fetchbut = mysqli_fetch_object($fetchbutt);
                     ?>
              <?php if ($fetchbut->final_approval==1){ ?>       
          
               <button type="button" id="supply" value="<?php echo $fetchbut->id; ?>" class="btn btn-info btn-xs">Supply</button>
               <button type="button" id="return" value="<?php echo $fetchbut->id; ?>" class="btn btn-warning btn-xs">Return</button>
                <button type="button" id="testing" value="<?php echo $fetchbut->id; ?>" class="btn btn-primary btn-xs">Testing</button>
              <button type="button" id="handover" value="<?php echo $fetchbut->id; ?>" class="btn btn-success btn-xs">Report Hand Over</button>
                 <?php } ?> 

                         <div id="stuv"></div>
                  </div>
                  <div id="pqrs"></div>
                  </div>

                    </fieldset>
  
                 
                  <?php
               $apvtstqr= mysqli_query($con, "SELECT x.*, x.id as tstid, y.* FROM `tend_testing` x, `tend_final_approval` y, `tend_techbid` z WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Testing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND y.`empid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' AND  x.`unique_code`=z.`unique_code` AND x.`id`=".$id);
               if(mysqli_num_rows($apvtstqr) > 0) {
               $row = mysqli_fetch_object($apvtstqr);
         ?> 
         <?php if ($row->empid == $_SESSION['ERP_SESS_ID']) { ?>
          <button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $row->tstid; ?>" style="margin-right:15px;float: right;">Recheck</button>
          <a href="aprvtesting.php?stgaprvl=<?php echo $row->tstid; ?>" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl" onClick="return confirm('Are You Sure You Want To Approve?');" style="margin-right:15px;float: right;">Approve</a>


             <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#rjctaprvl<?php echo $row->tstid; ?>').on('click', function(event) {
                          jQuery('#reject<?php echo $row->tstid; ?>').toggle('show');
                        });
                      });
                    </script>
           

       
         <?php } } ?>
                      
                </div>
				<!-- //Body Ends Here -->    
        
                     <div id="reject<?php echo $row->tstid; ?>" style="display: none;">
                                    <form method="post" class="forms-sample" action="aprvtesting.php">
                                    <div class="row">
                                        <input type="hidden" name="tstid" id="tstid" value="<?php echo $row->tstid; ?>">
                                        <input type="hidden" name="stg_id" id="stg_id" value="<?php echo $row->approval_stage; ?>">
                                        <div class="col-lg-2" style="float: right;">
                                  <input type="submit" name="rejection" id="rejection" value="Submit & Recheck" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                                </div>
                            <div class="col-lg-6" style="float: right;">
                                  <div class="form-group">
                                    <label for="rjctn" style="color: #de140e;">Recheck Reason</label>
                                    <textarea class="form-control" name="rjctn" id="rjctn" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to recheck it"></textarea>
                                  </div>
                                </div>
                                
                                    </div>
                                  </form>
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

    </body>
</html>

