<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php

    $history="-1";
?>
    <!-- 
::Page Nomenclature::

# Module Name: Finance Module <view closed Register FD>
# Page Name: view_regv.php <self page name>
# About Page: This page For View FD.
        
# Creation By: Reemarani Prusty <who created the page>
# Creation Date: 2021-10-29 <page creation date>

# Linked Page(s): live_register.php,fd_regstorgsi.php,fd_closedrg.php,registerfd_dateup.php<pages name that link with this page>
# Database Tables: fin_fddtls.
 <tables name that link with this page>
-->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View FD Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<link href="../css/lightbox.css" rel="stylesheet">
    <script src="../js/lightbox.js"></script>
<script>
  lightbox.option({
    'resizeDuration': 200,
    'wrapAround': true
  })
</script>


    </head>
    <body>

                <?php   

            $id=$_GET['id'];

            $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_fddtls` WHERE `id`=".$id);

            $fetch = mysqli_fetch_object($sql_fetch);
          ?>

        <div id="wrapper">

            <div id="page-wrapper" style="margin-left:0;">
              <div class="row">
                <div class="col-lg-12">
                  <div class="col-lg-12">
                    <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">FD Details</h3>
                  </div>
                </div>
                <!-- /.col-lg-12 -->
              </div>
              <!-- /.row -->

              <div class="row">
              <!-- Body Starts Here -->
              <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
    
                <br>

                <div class="row">

                <div class="col-lg-12">
                    <fieldset>

                      <?php $sqlfchcl= mysqli_query($con, "SELECT * FROM `fin_fdregister_status` WHERE `fd_id`='$fetch->id'");

                       $fetchfdrgst = mysqli_fetch_object($sqlfchcl);

                       if(mysqli_num_rows($sqlfchcl) > 0){

                       ?>

                      <div class="col-lg-12">

                        <?php if($fetchfdrgst->reg_status == 2){ ?>

                        <div class="col-lg-12">

                         <div class="col-lg-12"> 

                          <div class="form-group">

                          <label for="canst" style="text-decoration: underline;">Register Status:</label>

                           <font color='Tomato'><b>  <?php  echo "Cancel"; ?></b></font>

                        </div>

                      </div>

                      </div> 

                       <div class="col-lg-12"> 
 
                        <div class="col-lg-12">

                        <div class="form-group">

                          <label for="canclrsn" style="text-decoration: underline;">Cancel Reason:</label>

                          <?php  echo "<font color='Tomato'><b>".$fetchfdrgst->cancel_res."</b></font>"; ?>

                        </div>

                      </div>
                    </div>

                    <?php }  elseif($fetchfdrgst->reg_status == 3){ ?>

                    <div class="col-lg-12"> 
 
                      <div class="col-lg-12">

                        <div class="form-group">

                          <label for="canst" style="text-decoration: underline;">Register Status:</label>

                           <font color='Tomato'><b> <?php  echo "Encashed"; ?></b></font>

                        </div>

                      </div>

                    </div>  

                   <?php  } ?>
                        
                      </div>
                    <?php } ?>

                      <div class="col-lg-12">
                 
                        <div class="col-lg-12">

                          <div class="col-lg-4">

                          <div class="form-group">

                            <label for="orgn">Organisation: </label>

                             <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnist'");
                             
                              $fetorg= mysqli_fetch_object($slctor);

                              echo $fetorg->organisation;

                              ?>
                            
                          </div> 

                        </div> 

                        <div class="col-lg-4">

                          <div class="form-group">

                            <label for="cifno">CIF No/ CRN No:</label>

                            <?php echo $fetch->ciforcrn_no; ?>

                          </div>

                        </div>

                        <div class="col-lg-4">

                          <div class="form-group">

                            <label for="fno">FD No:</label>

                            <?php echo $fetch->fd_no; ?>

                          </div>

                        </div>

                      </div>

                      <div class="col-lg-12">
                        
                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">FD Amount:</label>

                            <?php echo $fetch->fd_amt; ?>

                          </div>

                        </div>

                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">Account No:</label>

                            <?php echo $fetch->accntno; ?>

                          </div>

                        </div>

                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">Bank Name:</label>

                            <?php echo $fetch->fd_banknm; ?>

                          </div>

                        </div>

                      </div>

                      <div class="col-lg-12">

                        <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">Bank IFSC:</label>

                            <?php echo $fetch->bank_ifsc; ?>

                          </div>

                        </div>

                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">FD Date:</label>

                            <?php echo $fetch->fd_date; ?>

                          </div>

                        </div>

                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">FD Exp Date:</label>

                            <?php echo $fetch->fdexpr_date; ?>

                          </div>

                        </div>
                        
                      </div>

                     <div class="col-lg-12">

                        <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">Auto Renew:</label>

                            <?php echo $fetch->autornw_fd; ?>

                          </div>

                        </div>

                         <div class="col-lg-4">

                          <div class="col-lg-6">

                          <div class="form-group">

                            <label for="famt">Days:</label>

                            <?php echo $fetch->fd_days; ?>

                          </div>
                        </div>

                        <div class="col-lg-6">

                          <div class="form-group">

                            <label for="famt">Months:</label>

                            <?php echo $fetch->fd_months; ?>

                          </div>
                        </div>


                        </div>

                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">Annual Rate Of Interest:</label>

                            <?php echo $fetch->fb_rateint; ?>

                          </div>

                        </div>
                        
                      </div>

                       <div class="col-lg-12">

                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="instcdf">Interest Credit Frequency:</label>

                            <?php echo $fetch->instcrdfq; ?>

                          </div>

                        </div>


                        <div class="col-lg-4">

                          <div class="form-group">

                            <label for="fmta">Maturity Amount:</label>

                            <?php echo $fetch->matr_amt; ?>

                          </div>

                        </div>

                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="flrn">Lien:</label>

                            <?php echo $fetch->fd_lien; ?>

                          </div>

                        </div>

                        <div class="col-lg-4">

                          <div class="form-group">

                            <label for="atch">Attachment:</label>

                             <strong><a style="text-decoration: none;" href="dwnldfdatt.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->fd_attch; ?>"><?php echo $fetch->fd_attch; ?></a></strong>

                          </div>

                        </div>
             
                      </div>

                      </div>

                    </fieldset>
                    
                    <div class="col-lg-12">


                  <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                              
                            </div>
                            <!-- .panel-heading -->
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Activation Status</a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse">

                                            <div class="panel-body">

                                             <div class="col-lg-12">

                                               <div class="col-lg-6">

                                                <label style="text-decoration: underline;">Activation Status:</label>

                                                 <div class="form-group">

                                                  <table class="table table-bordered">

                                                      <thead>

                                                        <tr style="color: #900c09;">

                                                          <th>#</th>

                                                          <th>Start Date:</th>

                                                          <th>Expiry Date:</th>

                                                          <th>Created On:</th>
                                                        </tr>

                                                      </thead>
                                                      <?php
                                                      
                                                        $sl = 1;
                                                        $fcrdlqury = mysqli_query($con, "SELECT * FROM `fin_fddate` WHERE `fd_id`='$fetch->id' AND `status`= '1'");
                                                        $cntclm = mysqli_num_rows($fcrdlqury);
                                                        if ($cntclm > 0) {
                                                       while ($getcrdlmt = mysqli_fetch_object($fcrdlqury)) {
                                                      ?>            
                                                      <tbody> 

                                                      <tr>
                                                       
                                                      <td><?php echo $sl; ?></td>

                                                      <td><?php echo $getcrdlmt->start_date; ?></td>

                                                      <td><?php echo $getcrdlmt->expiry_date;  ?></td>

                                                      <td><?php echo $getcrdlmt->created_on;  ?></td>

                                                      </tr>   

                                                     </tbody>

                                                    <?php $sl++; } } else { ?>

                                                    <tbody>

                                                      <tr>

                                                      <td colspan="4" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                                                    </tbody>

                                                  <?php } ?>
                                              </table>

                                           </div>

                                         </div>

                                            </div>                        
                                           </div>
                                        </div>
                                    </div>

                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Used Status</a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="panel-collapse collapse">
                                            <div class="panel-body">        

                                              <div class="col-lg-6">
                                              
                                              <div class="form-group">

                                                <label>Used In</label>
                                                  
                                                   <table class="table table-bordered">
                                                      <thead>
                                                        <tr style="color: #900c09;">

                                                          <th>#</th>

                                                          <th>Date:</th>

                                                          <th>Used In:</th>

                                                          <th>Used No.:</th>

                                                          <th>FD Amount:</th>

                                                          <th>Used:</th>

                                                          <th>Return Amount:</th>

                                                          <th>Balance:</th>

                                                          <th>Status:</th>

                                                        </tr>

                                                      </thead>
                                                                                                            <?php
                                                      
                                                        $sl = 1;

                                                        $slctbgu = mysqli_query($con, "SELECT * FROM `fin_fd_useddetail` WHERE `fd_no`='$fetch->fd_no' ORDER BY `id` DESC");

                                                         $count_bg = mysqli_num_rows($slctbgu);

                                                         if ($count_bg > 0) {
                                                        while ($fetchbgap = mysqli_fetch_object($slctbgu)) {
                                                      
                                                      ?>            
                                                      <tbody>                       
                                                      <tr>
                                                      <td><?php echo $sl; ?></td>
                                                      <td>
                                                      <strong><?php echo $fetchbgap->created_on;  ?></strong>
                                                      </td>
                                                      <td><strong><?php echo 'BG'; ?></strong></td>
                                                      <td><strong><?php echo $fetchbgap->bgdno; ?></strong></td>
                                                      <td><strong><?php echo $fetchbgap->fd_amount ?></strong></td>
                                                      <td><strong><?php echo $fetchbgap->fd_usedamt; ?></strong></td>
                                                      <td><strong><?php 
                                                      if($fetchbgap->regstr_status == 1){

                                                        echo $fetchbgap->fd_usedamt;

                                                      } else{
                                                        echo "0";
                                                      }

                                                       ?></strong></td>
                                                      <td><?php
                                                       if($fetchbgap->regstr_status == 1){ 
                                                      echo $fetchbgap->remaing_fdamt;
                                                      } ?></td>
                                                      <td><?php
                                                       if($fetchbgap->regstr_status == 1){
                                                        echo "Cancel";
                                                      }else if($fetchbgap->regstr_status == 2)
                                                       {
                                                        echo "Renew";
                                                       }
                                                       else if($fetchbgap->regstr_status == 3){

                                                        echo "Encashed";

                                                       }
                                                       else{

                                                        echo "Pending";

                                                       }

                                                       ?></td>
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
                <!-- /.row -->



                  </div>
               
                        
                   

                  </div>
              
                </div>


 

                <!-- //Body Ends Here -->    
                
            </div>
            <!-- /.row -->

        </div>
        <!-- /#page-wrapper -->
      
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
