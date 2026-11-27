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


        <!-- Data tables-->
        <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        
        <link rel="shortcut icon" href="images/favicon.png" />

        <!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->

		<!-- DATETIMEPICKER CDNs -->
		<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

		<link rel="stylesheet" href=
		"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
		<!-- DATETIMEPICKER CDNs -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->

<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>



<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
	$(document).ready(function () {
	  //Pagination numbers
	  $('#paginationSimpleNumbers').DataTable({
		"pagingType": "simple_numbers"
	  });
	});
</script>
<script>
      $(function () {
        $('#datepicker1').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
</script>
<script>
      $(function () {
        $('#datepicker2').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
</script>



    </head>
    <body>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
               <?php require_once('../../header.php'); // include Header Portion ?>
               
               <?php require_once('../../menu.php'); // include Menu Portion ?> 
            </nav>

<!-- EMPLOYEE DATA RETRIEVE FROM SESSION VARIABLE ---------------------------------->
             <div id="page-wrapper">

              <div class="row">
                    <div class="col-lg-12">
                           <h4 class="page-header">Ledger Statement :</h4>
                    </div>
                    <!-- /.col-lg-12 -->
              </div>


              <div class="row">
                  <span style="float:right;">
                    <?php if(isset($msg)) { ?>
                      <a onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                    <?php }else { ?>
                     <a onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                     <?php } ?>
                  </span> 
              </div>
                    <div class="row">
              <!-- Body Starts Here -->   
                      <div class="col-lg-12">
                                  <div class="panel panel-default">
                                    	<div class="panel-heading">
                                        <table width="100%">
                                          <tr>
                                            <td style="text-align:left;" width="12%"></td>
                                            <td style="text-align:center;" width="20%"></td>
                                            <td style="text-align:center;" width="6%"></td>
                                            <td style="text-align:left;" width="10%"></td>
                            				<form name='search' method='get'>         
                                            <td style="text-align:left;" width="10%">
                                              <h5>From date</h5>
                                            </td>
                                            <td style="text-align:center;" width="15%">
                                              <div class="input-group"  id='datepicker1'>
																          <input type="text" name="fdt" id="fdt" class="form-control" value="<?php if(isset($_GET['fdt']) || isset($_GET['tdt'])){ $fdt=$_GET['fdt']; echo $fdt; } ?>" autocomplete="off" placeholder="From Date" required>
											                  	<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
										                	</div>
										                </td>
                                        <td style="text-align:center;" width="10%">
                                          <h5>To date</h5>
                                        </td>
                                        <td style="text-align:center;" width="15%">
                               					 <?php  $empid=$_GET['empid'];    
                              	 						    $org=$_GET['org'];       ?>
                              				 <input type="hidden" name="empid" id="empid"  value="<?php echo $empid; ?>" class="form-control">
                              				 <input type="hidden" name="org" id="org"  value="<?php echo $org; ?>" class="form-control">
                                      <div class="input-group"  id='datepicker2'>

                                      	<input type="text" name="tdt" id="tdt" class="form-control" value="<?php if(isset($_GET['fdt']) || isset($_GET['tdt'])){ $tdt=$_GET['tdt']; echo $tdt; } ?>" autocomplete="off" placeholder="To Date" required>

                                      	<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                      </div>
                                  </td>
                                  <td style="text-align:center;" width="5%"></td>
                                  <td style="text-align:left;" width="5%">
                                    <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-info" onclick="getResult()">
                                  </td>
                            </form>
						                            <?php if(isset($_GET['fdt']) || isset($_GET['tdt']))
																 { ?>
                                    <td style="text-align:left;" width="5%">
                                      <a href="report.php?empid=<?php echo $empid; ?>&org=<?php echo $org; ?>"><button class="btn btn-primary btn-xs">Refresh</button></a>
                                    </td>
													<?php } ?>
                                </tr>
                            </table> 
                
                  </div>
									<div class="panel-body">
											<div>

												<label> Employee Name : </label>
												<?php 

												$empid=$_GET['empid'];
												//  echo $empid;
												$sql=mysqli_query($con,"SELECT * FROM mstr_emp where id='$empid'");
												$data=mysqli_fetch_object($sql);
												$empname=$data->fullname;
												echo $empname;
												?>											
											</div>
											<div>
												<label> Employee Code : </label>
												<?php
													$ecsql=mysqli_query($con,"SELECT * FROM hr_assign_department where empname_id =$empid");
													$cnt=mysqli_num_rows($ecsql);
													//##################  comment #######
													if($cnt>0)
													{
														$ecdata=mysqli_fetch_object($ecsql);
														$ecdata=$ecdata->emp_cre_id;
														echo $ecdata;
													}else{
														$ecdata="NA";
														echo $ecdata;
													}													 
												?>
											</div>

											<div>												
												<label>  Opening Balance : </label>
                    <?php 
                    if (isset($_GET['srcbtn'])) // For Search   srcbtn
                    {
                      $org=$_GET['org'];
                      $obsql=mysqli_query($con,"SELECT * FROM fin_opening_balance where seltypname='$`' and orgnsn='$org'");
                      //echo "SELECT * FROM fin_opening_balance where seltypname='$empid' and orgnsn='$org'";
                      $cnt=mysqli_num_rows($obsql);
                      if($cnt>0){
                        $obdata=mysqli_fetch_object($obsql);
                        $obdata=$obdata->opnbalamt;
                      }else{
                        $obdata=0;
                      }

                      if (isset($_GET['fdt']))
                      {
                          $fdt = $_GET['fdt'];
                      }
                      if (isset($_GET['tdt']))
                      {
                          $tdt = $_GET['tdt'];
                      }
                      if (isset($fdt) && $fdt !== "" && isset($tdt) && $tdt !== "")
                      {
                        $newdate = strtotime ( '-1 day' , strtotime ( $fdt ) );
                        $predate = date ( 'Y-m-j' , $newdate );

                        $prsql=mysqli_query($con, "SELECT sum(amount) as sumamount FROM `exp_employee_ledger` where org='$org' and empname='$empid' and amnttyp='credit' AND dt < '". $fdt . "' " );
                        $rowcnt=mysqli_num_rows($prsql);
                        if($rowcnt>0)
                        {
                          $prdt=mysqli_fetch_object($prsql);
                          $credit=$prdt->sumamount;
                          $debit="0";
                          $obdata=$obdata-$debit+$credit;
                          echo $obdata;
                        }
                      }
                    }else{
                          $org=$_GET['org'];
                          $obsql=mysqli_query($con,"SELECT * FROM fin_opening_balance where seltypname='$empid' and orgnsn='$org'");
                          //echo "SELECT * FROM fin_opening_balance where seltypname='$empid' and orgnsn='$org'";
                          $cnt=mysqli_num_rows($obsql);
                          if($cnt>0){
                            $obdata=mysqli_fetch_object($obsql);
                            $obdata=$obdata->opnbalamt;
                          }else{
                            $obdata=0;
                          }
                          echo $obdata;
                    }
                    ?>											
											</div>
                      <div>
                          <label>  Organisation : </label>
                          <?php 
                            $org=$_GET['org'];
                            $sqll = mysqli_query($con,"SELECT * FROM `prj_organisation` where status='1' and id='$org'");
                            $orgdt = mysqli_fetch_object($sqll);
                            $orgname=$orgdt->organisation;
                            echo $orgname;
                          ?>
                      </div>
									</div>
                                      <div class="panel-body">                              
    <!--##########  ####         ############                ######-->          
                                          <div class="row"> 
                                                <div class="col-lg-12">
                                                  <table id="paginationSimpleNumbers" class="table table-striped table-hover" width="100%">
                                                      <thead class="thead-dark"> 
                                                        <tr>
                                                          <th width="10%" style="background-color: #85929E;color: white;">SL.NO.</th>
                                                          <th width="24%" style="background-color: #85929E;color: white;">Date</th>
                                                          <th width="24%" style="background-color: #85929E;color: white;">Project</th>
                                                          <th width="15%" style="background-color: #85929E;color: white;">Particulars</th>
                                                          <th width="12%" style="background-color: #85929E;color: white;">Dr</th>
                                                          <th width="12%" style="background-color: #85929E;color: white;">Cr</th>
                                                          <th width="12%" style="background-color: #85929E;color: white;">Balance</th>
                                                        </tr>
                                                      </thead> 
                                                      <tbody>
        <?php               $empid=$_GET['empid'];
                       	 		$org=$_GET['org'];
                       			$i=1;

													if (isset($_GET['srcbtn'])) // For Search   srcbtn
													{
													     // Prevent SQL-Injection
													    if (isset($_GET['fdt']))
													    {
													        $fdt = $_GET['fdt'];
													    }
													    if (isset($_GET['tdt']))
													    {
													        $tdt = $_GET['tdt'];
													    }
													    $whr = "";

													    if (isset($fdt) && $fdt !== "" && isset($tdt) && $tdt !== "")
													    {

                                $newdate = strtotime ( '+1 day' , strtotime ( $tdt ) );
                                $ndt = date ( 'Y-m-j' , $newdate );
													        $whr .= "AND x.`dt` BETWEEN '" . $fdt . "' AND '" . $tdt . "' ";
													    }
													    $sql = mysqli_query($con, "SELECT x.* , z.`subtypenm` , z.`col_nm` ,z.`lnkwith` ,b.`pname` from exp_employee_ledger x ,fin_grouping_subtype z,`prj_project` b  where x.`empname`='$empid' and  x.`org`='$org' and z.`id`=x.`expense_reasons` and x.`projectnm`=b.`id`  " . $whr ." order by x.`id` desc ");

                              //echo "SELECT x.* , z.`subtypenm` , z.`col_nm` ,z.`lnkwith` ,b.`pname` from exp_employee_ledger x ,fin_grouping_subtype z,`prj_project` b  where x.`empname`='$empid' and  x.`org`='$org' and z.`id`=x.`expense_reasons` and x.`projectnm`=b.`id` and x.`aprv_status`='7'  " . $whr ." order by x.`id` SC ";
													}else{


                            $sql=mysqli_query($con,"SELECT x.*, z.`subtypenm` , z.`col_nm` ,z.`lnkwith` ,b.`pname` from exp_employee_ledger x ,fin_grouping_subtype z,`prj_project` b  where x.`empname`='$empid' and  x.`org`='$org' and z.`id`=x.`expense_reasons` and x.`projectnm`=b.`id` order by x.`id` desc");

                            //echo "SELECT x.*, z.`subtypenm` , z.`col_nm` ,z.`lnkwith` ,b.`pname` from exp_employee_ledger x ,fin_grouping_subtype z,`prj_project` b  where x.`empname`='$empid' and  x.`org`='$org' and z.`id`=x.`expense_reasons` and x.`projectnm`=b.`id` and x.`aprv_status`='1' order by x.`id` asc <br><br><br>";

														// $sql=mysqli_query($con,"SELECT x.*,y.`expense_reasons` , y.`amount` , y.`expense_reasons_subgroup` , z.`subtypenm` , z.`col_nm` ,z.`lnkwith` ,b.`pname` from exp_journal_expenditure y , fin_grouping_subtype z,`prj_project` b ,exp_journal_entry x where x.`employee_name`='$empid' and x.`id`=y.`journal_id` and x.`organisation`='$org' and z.`id`=y.`expense_reasons` and x.`project`=b.`id` and x.`finl_aprvl`='1' order by x.`id` asc");
													}
													$rows=mysqli_num_rows($sql);
													if($rows>0){
													while($data=mysqli_fetch_object($sql)){ ?>
                              <tr>            
                                <td> 
                                  <?php 
                                    echo $i; 
                              			$i++;
                                  ?>                                                                  
                                </td>
                                <td> <?php echo $data->dt; ?></td>
                                <td><?php echo $data->pname; ?></td>
                                <td> <?php
                                if($data->expense_reasons_subgroup==0){
                                   echo $data->subtypenm;
                                }else{
                                  $colmn=$data->col_nm;
                                  $rsnsql=mysqli_query($con,"SELECT $colmn from $data->lnkwith where id='$data->expense_reasons_subgroup'");
                                  $datarsn=mysqli_fetch_object($rsnsql);
                                  echo $datarsn->$colmn;
                                } ?></td>
                                <td align="right">&#x20B9; <?php $debit="0"; echo $debit; ?></td>
                                <td align="right">&#x20B9; <?php  $credit=$data->amount;
                                                    echo $credit;  ?>  </td>
                                <td align="right">&#x20B9; 
                                  <?php $obdata=$obdata-$debit+$credit; 
                                  $shob=number_format((float)$obdata, 2, '.', '');
                                  echo $shob; ?></td>
                              </tr>  
                						<?php }
                						}else{  ?>
                                							<tr>            
                            <td colspan="6" align="center">  No Records found </td>
                          </tr> 
                                					<?php	} ?>                                                                      
                                      </tbody>
                                    </table>
                                </div>
                              </div>
<!--#######   #########   ##########    ###-- >
                            </div>
        <!--             /.panel-body                 -->
                        </div>
                        <!-- /.panel -->
                      </div>              
                <!-- //Body Ends Here -->     
              </div>
                <!-- /.row -->
          </div>
            <!-- /#page-wrapper -->
        
       </div> 
        <!-- /#wrapper -->
<?php require_once('../../footer.php'); ?>
<!-- Metis Menu Plugin JavaScript -->
<script src="../../js/metisMenu.min.js"></script>
<!-- Custom Theme JavaScript -->
<script src="../../js/startmin.js"></script>
        
    </body>
</html>