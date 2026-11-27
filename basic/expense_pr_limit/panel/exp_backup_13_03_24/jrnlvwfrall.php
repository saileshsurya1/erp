<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Expenses : Suryam Group</title>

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
						
                    </div>
                    <?php if(isset($msg)) { echo $msg; } ?>
                </div>   

            <?php    $id=$_GET['id'];
            // echo "$id";

          $query = mysqli_query($con,"select x.*, b.pname from `exp_journal_entry` x, `prj_project` b where x.project=b.id AND x.id='$id'");

          $fetch = mysqli_fetch_object($query);
          ?>
                <!-- /.row -->
                <div class="row">

                    <span style="float:right;">
                         <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                     </span>    
					<div class="col-lg-12">
                        <?php
                          // $sqlqwerty=mysqli_query($con,"select x.fullname from `mstr_emp` x ,`exp_journal_entry` y where x.id=y.entered_by and y.req_no='$id'");
                          //   // echo "select x.fullname from `mstr_emp` x ,`exp_journal_entry` y where x.id=y.entered_by and y.ref_no='$id'";
                           
                          //   $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                        ?>
                        
                         <legend><h5><b>Basic Info:-</b></h5></legend>
                            <div class="panel-body">
                                <div class="table-responsive">
                                   <div class="col-lg-12">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                           <label>Reference No. : </label>
                                            <?php echo $fetch->ref_no; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                           <label>Created On. : </label>
                                            <?php echo $fetch->created_on; ?>
                                            </div>
                                        </div>


                                        <div class="col-lg-6">
                                            <div class="form-group">
                                           <label>Entered by : </label>
                                       <?php     
                                        $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$fetch->entered_by'");
                                        $fetchqwerty=mysqli_fetch_object($sqlqwerty);   ?>
                                            <?php echo "$fetchqwerty->fullname"; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                               <label>Entered By Empcode : </label>
                                                <?php if($fetch->entered_by_empcode=='0'){ echo "NA";}else{ echo "$fetch->entered_by_empcode";} ?>
                                            </div>
                                        </div>


                                        <div class="col-lg-6">
                                            <div class="form-group">
                                           <label>Employee Name :  </label>
                                           <?php     
                                        $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$fetch->employee_name'");
                                        $fetchqwerty=mysqli_fetch_object($sqlqwerty);   ?>
                                            <?php echo "$fetchqwerty->fullname"; ?>
                                         
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                             <label>Employee's Employee Code :  </label>
                                             <?php if($fetch->enteredfor_empcode=='0'){ echo "NA";}else{ echo "$fetch->enteredfor_empcode";} ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                             <label>Employee Type :  </label>
                                             <?php if($fetch->emp_type!='0'){ echo "Office Employee"; }else{ echo "Site Employee"; } ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                           <label>Project Coordinator:  </label>
                                           <?php     
                                            if($fetch->prj_co!=0){
                                          $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$fetch->prj_co'");
                                        $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo "$fetchqwerty->fullname";
                                        }else{
                                          echo "NA";
                                        }  ?>
                                         
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                             <label>Department Head :  </label>
                                       <?php    
                                       if($fetch->dept_head!=0){ 
                                              $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$fetch->dept_head'");
                                              $fetchqwerty=mysqli_fetch_object($sqlqwerty);   
                                               echo "$fetchqwerty->fullname";
                                              }else{
                                                echo "NA";
                                              }  ?>
                                            </div>
                                        </div>

                                    

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                           <label>Project name : </label>
                                           <?php echo $fetch->pname; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                              <label>  Sub Project Name :  </label>
                                              <?php  $subprojectid=$fetch->subproject;
                                                      if($subprojectid==0){ ?>
                                                        <td> <?php echo "NA"; ?></td>
                                                    <?php       } else{
                                                 $sqlsubprojnm=mysqli_query($con,"select spname from `prj_subproject` where id=$subprojectid");
                                                 $fetchsubprojnm=mysqli_fetch_object($sqlsubprojnm);
                                                 ?>
                                                <?php echo $fetchsubprojnm->spname; ?> 
                                                <?php } ?>
                                            </div>
                                        </div>


                                        <div class="col-lg-6">
                                            <div class="form-group">
                                               <label>Bill Milestone :  </label>
                                                <?php
                                                                 $billmilestoneid=$fetch->billing_milestone;
                                                                 if($billmilestoneid==0){ ?>
                                                                    <?php echo "NA"; ?>
                                                       <?php       }else{  
                                                                 $sqlbill=mysqli_query($con,"select sub_bms from `prj_sub_bms` where id=$billmilestoneid");
                                                                 $fetchbillmilestone=mysqli_fetch_object($sqlbill); ?>
                                                                
                                                                <?php echo $fetchbillmilestone->sub_bms; ?>
                                                                <?php } ?> 
                                            </div>
                                        </div>
                                        
                                    </div>
                                    

                                    </div>

                                    <legend><h5><b>Expense Info:-</b></h5></legend>
                                    <table class="table table-bordered">
                                      <thead>
                                        <tr>    
                                                <th><label>Expense Reasons :</label></th>
                                                <th><label>Amount : </label></th>
                                                 <th><label>Attachment :</label></th>
                                               </tr>
                                            <?php
                                                $jrnlid=$fetch->id;
                                              //  select x.*,y.subtypenm from exp_journal_expenditure x ,fin_grouping_subtype y where journal_id='$jrnlid' and y.id=x.expense_reasons ORDER BY x.id
                                                $expenditure = mysqli_query($con,"select x.*,y.subtypenm from exp_journal_expenditure x ,fin_grouping_subtype y where journal_id='$jrnlid' and y.id=x.expense_reasons ORDER BY x.id ");
                                                while($expendituredata = mysqli_fetch_object($expenditure)) {  ?>
                                            <tr>
                                              <td> <?php echo $expendituredata->subtypenm; ?></td>
                                               <td>&#x20B9; <?php echo $expendituredata->amount; ?></td>
                                               <td> <?php echo $expendituredata->attachment; ?></td>                                                                           
                                            </tr>
                                            <?php } ?>
                                            <tr>
                                              <td> <?php echo "Total Amount" ?></td> 
                                              <td colspan='2'>&#x20B9; <?php echo $fetch->total_amount; ?></td>
                                            </tr>
										                  </thead> 
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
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

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

		
    </body>
</html>
