<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
    $history="-1";
?>
<!-- 
::Page Nomenclature::

# Module Name: Finance Module <View DD>
# Page Name: vwdd_reg.php <self page name>
# About Page: This page For Approval View DD.
        
# Creation By: Reemarani Prusty <who created the page>
# Creation Date: 2021-11-17 <page creation date>

# Linked Page(s): dd_register.php,dd_abtns.php,dd_operation.php,registerdd_chek.php,downloadddl.php,downloadscl.php,vwdd_reg.php <pages name that link with this page>
# Database Tables: fin_ddtls.
#Link Master tables: fin_bank,mst_emp.
 <tables name that link with this page>
-->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View DD Details: Suryam Group</title>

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

            $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_ddtls` WHERE `id`=".$id);

            $fetch = mysqli_fetch_object($sql_fetch);
          ?>

        <div id="wrapper">

            <div id="page-wrapper" style="margin-left:0;">
              <div class="row">
                <div class="col-lg-12">
                  <div class="col-lg-12">
                    <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">DD Details</h3>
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

                      <?php 
                      // $sqlfchcl= mysqli_query($con, "SELECT * FROM `fin_ddregister_status` WHERE `dd_id`='$fetch->id'");

                      //  $fetchddrgst = mysqli_fetch_object($sqlfchcl);

                      //  if(mysqli_num_rows($sqlfchcl) > 0){

                       ?>

                    <!--   <div class="col-lg-12"> -->

                        <?php //if($fetchddrgst->enqry_status == 1){ ?>

  <!--                       <div class="col-lg-12">

                         <div class="col-lg-12"> 

                          <div class="form-group">

                          <label for="canst" style="text-decoration: underline;">Register Status:</label>

                           <font color='Tomato'><b>  <?php  echo "Cancel"; ?></b></font>

                        </div>

                      </div>

                      </div>  -->
<!-- 
                       <div class="col-lg-12"> 
 
                        <div class="col-lg-12">

                        <div class="form-group">

                          <label for="canclrsn" style="text-decoration: underline;">Cancel Reason:</label>

                          <?php  echo "<font color='Tomato'><b>".$fetchddrgst->cncel_resn."</b></font>"; ?>

                        </div>

                      </div>
                    </div> -->

                    <?php //}  elseif($fetchddrgst->reg_status == 2){ ?>
<!-- 
                    <div class="col-lg-12"> 
 
                      <div class="col-lg-12">

                        <div class="form-group">

                          <label for="canst" style="text-decoration: underline;">Register Status:</label>

                           <font color='Tomato'><b> <?php  echo "Encashed"; ?></b></font>

                        </div>

                      </div>

                    </div> -->  

                   <?php  //} elseif ($fetchddrgst->reg_status == 3) { ?>

<!-- 
                    <div class="col-lg-12"> 
 
                      <div class="col-lg-12">

                        <div class="form-group">

                          <label for="canst" style="text-decoration: underline;">Register Status:</label>

                           <font color='Tomato'><b> <?php  echo "Withdraw"; ?></b></font>

                        </div>

                      </div>

                    </div>  --> 
                     
                  <?php  //} ?>

                    <?php //} ?>
                        
                      <!-- </div> -->
                  

                      <div class="col-lg-12">
                 
                        <div class="col-lg-12">

                          <div class="col-lg-4">

                          <div class="form-group">

                            <label for="orgn">Organisation: </label>

                             <?php $slctor= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgns_dd'");
                             
                              $fetorg= mysqli_fetch_object($slctor);

                              echo $fetorg->organisation;

                              ?>
                            
                          </div> 

                        </div> 

                        <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">DD Date:</label>

                            <?php echo $fetch->dd_date; ?>

                          </div>

                        </div>

                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">DD Exp Date:</label>

                            <?php echo $fetch->ddexpr_date; ?>

                          </div>

                        </div>


                      </div>

                      <div class="col-lg-12">
                        
                        <div class="col-lg-4">

                          <div class="form-group">

                            <label for="fno">DD No:</label>

                            <?php echo $fetch->dd_no; ?>

                          </div>

                        </div>  
                        
                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">DD Amount:</label>

                            <?php echo $fetch->dd_amt; ?>

                          </div>

                        </div>

                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">Beneficiary:</label>

                            <?php echo $fetch->benfry_dd; ?>

                          </div>

                        </div>

                      </div>

                      <div class="col-lg-12">

                       <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">Payable Branch:</label>

                            <?php echo $fetch->pbranch_dd; ?>

                          </div>

                        </div>

                        <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">Account No:</label>

                            <?php echo $fetch->dd_accntno; ?>

                          </div>

                        </div>

                      <div class="col-lg-4">
   
                          <div class="form-group">

                            <label for="cifno">Bank Name:</label>

                            <?php echo $fetch->dd_banknm; ?>

                          </div>

                        </div>
                        
                      </div>

                     <div class="col-lg-12">
                       <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">Bank IFSC:</label>

                            <?php echo $fetch->dd_bnkifsc; ?>

                          </div>

                        </div>


                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="famt">CIF No/ CRN No:</label>

                            <?php echo $fetch->dd_ciforcrno; ?>

                          </div>

                        </div>

                         <div class="col-lg-4">

                          <div class="form-group">

                            <label for="fmta">Purpose:</label>

                            <?php echo $fetch->purpose_dd; ?>

                          </div>

                        </div>

                       <div class="col-lg-4">

                          <div class="form-group">

                            <label for="ddatch">Attachment:</label>

                             <strong><a style="text-decoration: none;" href="dwnlddattch.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->dd_attch; ?>"><?php echo $fetch->dd_attch; ?></a></strong>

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
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Register Status</a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse">

                                            <div class="panel-body">

                                             <div class="col-lg-12">

                                               <div class="col-lg-6">

                                                <label style="text-decoration: underline;">Register Status:</label>

                                                 <div class="form-group">

                                                  <table class="table table-bordered">

                                                      <thead>

                                                        <tr style="color: #900c09;">

                                                          <th>Status:</th>

                                                          <th>Reason:</th>

                                                          <th>Created By:</th>

                                                          <th>Created On:</th>

                                                        </tr>

                                                      </thead>
                                                      <?php
                                                      
                                                       
                                                      $sqlfchcl= mysqli_query($con, "SELECT * FROM `fin_ddregister_status` WHERE `dd_id`='$fetch->id'");

                                                      $fetchddrgst = mysqli_fetch_object($sqlfchcl);

                                                      if(mysqli_num_rows($sqlfchcl) > 0){

                                                      
                                                      ?>            
                                                      <tbody> 

                                                      <tr>
                                                       
                                                      <td><?php 
                                                      if($fetchddrgst->enqry_status == 1){ ?>

                                                       <font color='Red'><b><?php echo "Cancel"; ?></b></font>

                                                    <?php  } else if($fetchddrgst->enqry_status == 2){ ?>

                                                     <font color='Red'><b><?php echo "Encashed"; ?> </b></font>

                                                    <?php  } else if($fetchddrgst->enqry_status == 3){ ?>

                                                       <font color='Red'><b><?php  echo "Withdraw"; ?> </b></font>

                                                    <?php  }
                                                      ?></td>

                                                      <td><?php

                                                       if($fetchddrgst->enqry_status == 1){

                                                       echo $fetchddrgst->cncel_resn;

                                                       }  ?></td>

                                                      <td>
                                                      <?php 
                                                      $crtby = $fetchddrgst->created_by;

                                                      $sqlrg= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$crtby'");

                                                      $fetempd= mysqli_fetch_object($sqlrg);

                                                      echo $fetempd->fullname;

                                                        ?></td>

                                                      <td><?php echo $fetchddrgst->created_on;  ?></td>

                                                      </tr>   

                                                     </tbody>

                                                    <?php }  else { ?>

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

                                                          <th>Status:</th>

                                                        </tr>

                                                      </thead>
                                                              
                                                      <tbody>                       
                                                      <tr>
                                                      <td><?php //echo $sl; ?></td>
                                                      <td>
                                                      <strong></strong>
                                                      </td>
                                                      <td><strong></strong></td>
                                                      </tr>                     
                                                     </tbody>
                                                    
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
