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

        <title>View Followup Details: Suryam Group</title>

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

    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php require_once('../header.php'); // include Header Portion ?>
         <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>
<?php
 $id= $_GET['id'];
 $sel = mysqli_query($con, "SELECT * FROM `tend_techbid_flowup` WHERE tech_id=". $id);

 $fetch =mysqli_fetch_object($sel);

 ?>
          

            <div id="page-wrapper">
           <div class="row">
                    
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">View Tech Biding Followup Details</h3>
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


                <div class="row">
                    <div class="col-lg-12">
                        <fieldset>
                         <div class="col-lg-12">
                           <input type="checkbox" id="chkbxt" name="chkbxt" class="checkt" <?php if(isset($fetch->chkbxt) && $fetch->chkbxt==1){ echo 'checked disabled'; } ?>  style="margin-top:27px;float:left;">
                            <label style="float:left; margin-top:27px;margin-right:27px;color: #752c2c;">Technical Status:</label>
                        <div class="col-lg-4">
                          <div class="form-group">
                           <label for="qfist">Qualified Status</label>
                            <select class="form-control  " name="qfist" id="qfist" readonly>
                              <?php
                              if($fetch->qfist != ""){
                                echo '<option value="'. $fetch->qfist . '">' . $fetch->qfist .'</option>';
                              }
                                ?>
                              <option value="">--- Select Qualified ---</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="form-group">
                             <label for="tchdate">Date</label>
                        <input type="text" name="tchdate" id="tchdate" class="form-control" value="<?php if(isset($fetch->tchdate)){ echo $fetch->tchdate;} ?>"  placeholder="YYYY-MM-DD" autocomplete="off" readonly>
                          </div>
                        </div>
                        
                      </div>
                             <div class="col-lg-12">
                          
                           <input type="checkbox" id="chkbxf" name="chkbxf" class="checkf" <?php if(isset($fetch->chkbxf) && $fetch->chkbxf==2){ echo 'checked disabled';} ?> style="margin-top:27px;float: left;">
                           <label style="float:left; margin-top:27px;margin-right:27px;color: #752c2c;">Financial Status:</label>
                        <div class="col-lg-4">
                          <div class="form-group">
                            
                           <label for="qfistf">Qualified Status</label>
                            <select class="form-control" name="qfistf" id="qfistf" readonly>
                                <?php
                                if($fetch->qfistf != ""){
                                echo '<option value="'. $fetch->qfistf . '">' . $fetch->qfistf .'</option>';
                              }
                                ?>
                              <option value="">--- Select Qualified ---</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="form-group">
                             <label for="fincdate">Date</label>
                         <input type="text" name="fincdate" id="fincdate" class="form-control" value="<?php if(isset($fetch->fincdate)){ echo $fetch->fincdate;}?>" placeholder="YYYY-MM-DD" autocomplete="off" readonly>
                          </div>
                        </div>
                        
                      </div>
                          <div class="col-lg-12">
                           <input type="checkbox" id="chktnd" name="chktnd" class="chktnd" <?php if(isset($fetch->chktnd) && $fetch->chktnd==3){ echo 'checked disabled';} ?> style="margin-top:27px;float: left;">
                               <label style="float:left; margin-top:27px;margin-right:40px;color: #752c2c;">Tender Status:</label>

                        <div class="col-lg-4">
                          <div class="form-group">
                           <label for="qfistnd">Qualified Status</label>
                            <select class="form-control" name="qfistnd" id="qfistnd" readonly>
                               <?php
                              if($fetch->qfistnd != ""){
                                echo '<option value="'. $fetch->qfistnd . '">' . $fetch->qfistnd .'</option>';
                              }
                                ?>
                              <option value="">--- Select Qualified ---</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="form-group">
                             <label for="tndate">Date</label>
                         <input type="text" name="tndate" id="tndate" class="form-control" value="<?php if(isset($fetch->tndate)){ echo $fetch->tndate;} ?>" placeholder="YYYY-MM-DD" autocomplete="off" readonly>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-12">
                           <?php if(isset($fetch->chktnd) && $fetch->chktnd==3) {
                            $quftndap = mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid_flowup` x, `tend_techbid_apnd_folwup` y WHERE x.`tnd_num`=y.`tend_numm` AND x.`id`= '$fetch->id'");
                           
                          $count_tqfs = mysqli_num_rows($quftndap);
                          if($count_tqfs > 0) {
                              $x = 1;
                              while($gtqfs=mysqli_fetch_object($quftndap)) {
                             $checkvlue=$gtqfs->chkbxval;
                                ?>
                  <div class="col-lg-12">
                     <input type="checkbox" id="chkbx" name="chkbx<?php echo $x; ?>[]" class="check" value="<?php echo $x;?>" <?php if($checkvlue==$x){ echo 'checked';} ?> style="margin-top:25px;float: left;">
                   <div class="col-lg-2">  
                      <div class="form-group">
                        <label></label>
                          <input type="text" name="lno[]" id="lno" placeholder="" class="form-control" value="<?php echo $gtqfs->lno; ?>" autocomplete="off" readonly> 
                      </div>
                  </div>
                   <div class="col-lg-3">
                     <div class="form-group">
                        <label>Name</label>
                           <input type="text" name="tlname[]" id="tlname" placeholder="Name" class="form-control" value="<?php echo $gtqfs->tlname; ?>" autocomplete="off" readonly>
                       </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                       <label>Value</label>
                        <input type="text" name="tlvalue[]" id="tlvalue" placeholder="Value" class="form-control" value="<?php echo $gtqfs->tlvalue ?>" autocomplete="off" readonly>
                      </div>
                 </div>

          
                </div>


                     <?php $x++; } } } ?>
                        
                      </div>


                       <div class="col-lg-6">
                                    <div class="form-group">
                                      <label style="text-decoration: underline;">Chart Box: </label>
                                      <table class="table table-bordered">
                                        <thead>
                                          <tr style="color: #900c09;">
                                            <th>#</th>
                                            <th>Creation Date</th>
                                            <th>Message By</th>
                                            <th>Message</th>
                                          </tr>
                                        </thead>
                                        <?php
                                          $sl = 1;
                                          $tdocsq = mysqli_query($con, "SELECT x.*, y.fullname, DATE(x.create_on) as cdate FROM `tend_techbid_followup_msg` x, `mstr_emp` y where x.msg_by = y.id AND `tech_id` =". $fetch->id." ORDER BY `id` DESC");

                                          $count_tdocs = mysqli_num_rows($tdocsq);

                                          if ($count_tdocs > 0) {
                                             while ($tdfetch = mysqli_fetch_object($tdocsq)) {
                                        ?>
                                        <tbody>
                                          <tr>
                                            <td><?php echo $sl; ?></td>
                                            <td> <?php echo $tdfetch->cdate; ?>   
                                            </td>
                                            <td> <?php echo $tdfetch->fullname; ?></td>
                                            <td> <?php echo $tdfetch->flowup_msg; ?> </td>
                                          </tr>
                                        </tbody>
                                        <?php
                                            $sl++;
                                            }
                                          }
                                        ?>
                                      </table>
                                    </div>
                                  </div>
 
                        </fieldset>
                                 
                    

                    </div>
        
                </div>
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

