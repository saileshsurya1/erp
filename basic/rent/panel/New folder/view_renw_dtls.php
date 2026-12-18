<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
    $id = $_GET['id'];
    
    $up_ftch = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`id`='$id'");
    
    $fetch = mysqli_fetch_object($up_ftch);
    }
    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>View Details : Suryam Group</title>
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
        <script>
            $(document).ready(function() { 
              startclock ();
            })
        </script>
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
                <?php require_once('../../header.php'); // include Header Portion ?>
                <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">View Details</h4>
                        <span style="float:right;">
                        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
                        </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->    
                    <fieldset>
                        <legend>
                            <h5><b>Basic info:-</b></h5>
                        </legend>
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Created By: </label>
                                    <?php echo $fetch->fullname; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Price">Rent Code: </label>
                                    <?php echo $fetch->rent_code; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Req No.: </label>
                                    <?php echo $fetch->req_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Price">Organisation: </label>
                                    <?php echo $fetch->organisation; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Project Name: </label>
                                    <?php echo $fetch->pname; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Sub Project: </label>
                                    <?php echo $fetch->spname; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Requirement: </label>
                                    <?php echo $fetch->requirement; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Purpose: </label>
                                    <?php echo $fetch->purpose; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <?php if($fetch->requirement == 'Machine') {?>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Machine Type: </label>
                                    <?php echo $fetch->machine_type; ?>
                                </div>
                            </div>
                            <?php } else{?>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">House Type: </label>
                                    <?php echo $fetch->house_type; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">House Position: </label>
                                    <?php echo $fetch->house_position; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Locality: </label>
                                    <?php echo $fetch->locality; ?>
                                </div>
                            </div>
                        </div>
                        <?php } ?>  
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Owner: </label>
                                    <?php echo $fetch->companynm; ?>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="Product">Contact No.: </label>
                                    <?php echo $fetch->owner_cntct_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="Product">Alt. Contact No.: </label>
                                    <?php echo $fetch->owner_alt_no; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Email: </label>
                                    <?php echo $fetch->owner_email; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Address: </label>
                                    <?php echo $fetch->owner_addrs; ?>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>
                            <h5><b>Rent:-</b></h5>
                        </legend>
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Rent Start Date: </label>
                                    <?php echo $fetch->rent_start_dt; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Rent End Date: </label>
                                    <?php echo $fetch->rent_end_dt; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">SD Amount: </label>
                                    <?php echo $fetch->sd_amount; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Shape: </label>
                                    <?php echo $fetch->shape; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Payment Date: </label>
                                    <?php echo $fetch->pymnt_dt; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Due Date: </label>
                                    <?php echo $fetch->due_dt; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Place: </label>
                                    <?php echo $fetch->rent_place; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="Product">Increment: </label>
                                    <?php echo $fetch->increment; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="Product">Rent Agreement No.: </label>
                                    <?php echo $fetch->agrmnt_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="Product">Agreement Date: </label>
                                    <?php echo $fetch->agrmnt_dt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="Product">Agreement Attach: </label>
                                    <a href="rent_attachment/<?php echo $fetch->agrmnt_attach;  ?>" target="_blank"><?php echo $fetch->agrmnt_attach; ?></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="Product">Pan No.: </label>
                                    <?php echo $fetch->pan_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="Product">Pan Attach: </label>
                                    <a href="rent_attachment/<?php echo $fetch->pan_attach;  ?>" target="_blank"><?php echo $fetch->pan_attach; ?></a>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>
                            <h5><b>Terms & Conditions:-</b></h5>
                        </legend>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr id="disp">
                                    <th>Sl. No</th>
                                    <th>Terms & Conditions</th>
                                </tr>
                            </thead>
                            <?php 
                                $sql_fetchs = mysqli_query($con,"SELECT * FROM `rent_entry_terms_cndtn` WHERE `unique_id`=".$fetch->unique_id);
                                
                                $i = 1;
                                // $fetchs = mysqli_fetch_object($sql_fetchs);
                                
                                while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            <tbody>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetchs->terms_condtn; ?></td>
                                </tr>
                            </tbody>
                            <?php
                                $i++; 
                                } ?>
                        </table>
                    </fieldset>
                    <fieldset>
                       <legend>
                          <h5><strong>EMI Payment Schedule</strong></h5>
                       </legend>
                       <div class="col-lg-6">
                          <table class="table table-bordered table-hover">
                             <thead>
                                <tr>
                                   <th>Sl No.</th>
                                   <th>Due Date</th>
                                   <th>Amount</th>
                                   <th>Status</th>
                                </tr>
                             </thead>
                             <tbody>
                                <?php 
                                   $rent_stdt = $fetch->rent_start_dt;
                                   $rent_lstdt = $fetch->rent_end_dt;
                                   
                                   $stdt = strtotime($rent_stdt);
                                   $lstdt = strtotime($rent_lstdt);
                                   
                                   $diff = abs($lstdt - $stdt);
                                   
                                   $repay_mode = $fetch->pay_mode;
                                   
                                   if ($repay_mode == "Annually") { 
                                     $cnt = floor($diff / (365*60*60*24));
                                   }
                                   
                                   else if ($repay_mode == "Half Yearly") { 
                                     $cnt = floor($diff / (6*30*60*60*24));
                                   }
                                   
                                   else if ($repay_mode == "Quarterly") { 
                                     $cnt = floor($diff / (3*30*60*60*24));
                                   }
                                   
                                   else if ($repay_mode == "Month") { 
                                     $cnt = floor($diff / (30*60*60*24));
                                   }
                                   
                                   else if ($repay_mode == "Week") { 
                                     $cnt = floor($diff / (7*60*60*24));
                                   }
                                   
                                   else { 
                                     $cnt = floor($diff / (60*60*24));
                                   }
                                   
                                   $x = 1;
                                   for ($k=1; $k <= $cnt; $k++) { 
                                   ?>
                                <tr>
                                   <td><?php echo $x; ?></td>
                                   <td>
                                      <?php 
                                         if ($repay_mode == "Annually") { 
                                           $newDate = date("Y-m-d", strtotime("+1 year", $stdt));
                                         }
                                         
                                         else if ($repay_mode == "Half Yearly") { 
                                           $newDate = date("Y-m-d", strtotime("+6 month", $stdt));
                                         }
                                         
                                         else if ($repay_mode == "Quarterly") { 
                                           $newDate = date("Y-m-d", strtotime("+3 month", $stdt));
                                         }
                                         
                                         else if ($repay_mode == "Month") { 
                                           $newDate = date("Y-m-d", strtotime("+1 month", $stdt));
                                         }
                                         
                                         else if ($repay_mode == "Week") { 
                                           $newDate = date("Y-m-d", strtotime("+7 days", $stdt));
                                         }
                                         
                                         else { 
                                           $newDate = date("Y-m-d", strtotime("+1 days", $stdt));
                                         }
                                         echo $newDate;
                                         ?>
                                   </td>
                                   <td>
                                      <?php echo $fetch->rent_rate; ?>
                                   </td>
                                   <td><?php echo "Not Paid"; ?></td>
                                </tr>
                                <?php 
                                   $stdt = strtotime($newDate);
                                   $x++;
                                   }
                                   ?>
                             </tbody>
                          </table>
                       </div>
                    </fieldset>
                    <?php
                        //$empappID = array("1", "2","215","216","74","219");
                        $empappID = array("18");
                                     if (in_array($_SESSION['ERP_SESS_ID'], $empappID)) {
                         if($fetch->ent_status==0){ ?>
                    <fieldset>
                        <div class="col-lg-12">
                            <span class="pull-right">
                            <a href="mng_rent_dtls.php?id=<?php echo $id; ?>&ent_status=1">
                            <button type="button" class="btn btn-success btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Approve?');">Approve</button>
                            </a> 
                            <a href="mng_rent_dtls.php?id=<?php echo $id; ?>&ent_status=2">
                            <button type="button" class="btn btn-danger btn-xs" style="font-weight: bold;" onclick="return confirm('Are you sure to reject?');">Reject</button>
                            </a>
                            </span>
                        </div>
                    </fieldset>
                    <?php } } ?>
                    <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
            <?php require_once('../../footer.php'); ?>
        </div>
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
    </body>
</html>