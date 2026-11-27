<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dollar Assign View: Suryam Group</title>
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
		<link rel="shortcut icon" href="../../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script type="text/javascript">
    function calc() {
   //   alert("boom");
      var totalsum= 0;
      $(".sum").each(function() 
      {
        totalsum += +$(this).val();
      });
      $("#total_amount").val(totalsum);
    }
  </script>




  <!-- JS CHECK on submit starts ###### -->


  <!-- JS CHECK on submit ends ##### -->
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
					    <h4 class="page-header">View Details</h4>
						
                    </div><!-- 
                    <?php //if(isset($msg)) { echo $msg; } ?> -->
                </div>   

            <?php    $id=$_GET['id'];
                      
          $query = mysqli_query($con,"SELECT x.*,y.`ordr_no` as orderno,z.`sname`,a.`dprtmnt` as dept FROM `dolr_pymnt_entry` x,`dolr_ordr_gnrt` y,`prj_state` z,`dolr_dprtmnt` a WHERE x.`stateid`=z.`id` and x.`dprtmnt`=a.`id` and x.`ordr_no`=y.`id` and x.`status`='1' and x.`id`='$id'");
          $fetch = mysqli_fetch_object($query); ?>
                <!-- /.row -->
                <div class="row">
                  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <span style="float:right;">
                    <?php if(isset($msg)){ ?>
                       <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                     <?php }else{ ?>
                      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                    <?php } ?>
                   </span>    
					<div class="col-lg-12">
             <legend><h5><b>Basic Info:-</b></h5></legend>
              <div class="panel-body">
                <div class="table-responsive">
                   <div class="col-lg-12">
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Order No. : </label>
                            <?php echo $fetch->orderno; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Order Date : </label>
                            <?php echo $fetch->ordr_dt; ?>
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>State : </label>
                            <?php
                            if($fetch->stateid!=0){
                            echo $fetch->sname;
                            }else{
                            echo "NA";
                            } ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                               <label>Work Type  : </label>
                         <?php  echo $fetch->wrktyp; ?>
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Department Name :  </label>
                            <?php
                            echo $fetch->dept; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                             <label>Order Value: </label>
                             &#x20B9;<?php echo $fetch->ordr_val; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                             <label>Deduction Percentage :  </label>
                             <?php echo $fetch->dedn_prcnt."%"; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Deduction Amount:  </label>
                           &#x20B9;<?php echo $fetch->dedn_amnt; ?>
                         
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                             <label>Collective Amount:</label>
                              &#x20B9;<?php
                              echo $fetch->coltvamnt; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Agreement Percentage: </label>
                           <?php echo $fetch->agr_prcnt."%"; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Agreement Amount: </label>
                           &#x20B9;<?php if($fetch->agr_amnt!=0)
                           {
                              echo $fetch->agr_amnt;
                           }else{
                              echo 0;
                           } ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Collection Percentage: </label>
                           <?php echo $fetch->col_prcnt."%"; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Collection Amount:  </label>
                           &#x20B9;<?php echo $fetch->col_amnt; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Collection and Agreement Total Amount: </label>
                           &#x20B9;<?php echo $fetch->col_agr_amnt; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Total Percentage: </label>
                           <?php echo $fetch->ttl_prcnt."%"; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                           <label>Total Amount : </label>
                           <span>&#8377;</span><?php echo $fetch->ttl_amnt; ?>
                            </div>
                        </div>                        
                      </div>
                    </div>
                                </div>
                                <!-- /.table-responsive -->
                            </div>

                    <legend><h5><b>Payment Info:-</b></h5></legend>
                    <table class="table table-bordered" width="100%">                        
                        <tr>
                          <th width="25%" style="background-color: #85929E;color: white;">Position:</th>
                          <th width="25%" style="background-color: #85929E;color: white;">Name :</th>
                          <th width="25%" style="background-color: #85929E;color: white;">Percentage : </th>
                          <th width="25%" style="background-color: #85929E;color: white;">Calculated Amount :</th>
                        </tr>
                        <?php                     
                        $sqlquery=mysqli_query($con,"SELECT * from dolr_pymnt_entry_detls WHERE dlr_pymnt_entry_id='$id'");
                        while($data=mysqli_fetch_object($sqlquery)){ ?>
                      <tr>
                        <td><?php
                          $sqlqwerty=mysqli_query($con,"SELECT postn,id FROM `dolr_postn` WHERE id='$data->postn'");
                              $fetchstate=mysqli_fetch_object($sqlqwerty);
                              echo $fetchstate->postn; ?>
                        </td>
                        <td> <?php    echo $data->prsnnm;   ?></td>
                        <td><?php    echo $data->prcnt." % "; ?></td>                        
                        <td>&#x20B9; <?php  echo $data->calcamnt; ?></td><!-- new -->
                      </tr>
                      <?php  } ?>
                      <tr>
                        <td colspan="2" align="center"> <b><?php  echo "Total" ?></b></td> 
                        <td>  <?php  echo $fetch->ttl_prcnt." % "; ?></td>
                        <td> &#x20B9; <?php  echo $fetch->ttl_amnt; ?></td>
                        <td colspan="3">&nbsp;</td>
                      </tr>
                      </table>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- ############################################### -->
        <script type="text/javascript">
             
        </script>
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
    </body>
</html>
