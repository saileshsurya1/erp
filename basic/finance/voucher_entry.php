<?php 
   require_once('../auth.php');
   require_once('../config.php'); 
   require_once('function.php');
   require_once('dbFun.php');
   $db = new Dbfun($con); 
   $empid = $_SESSION['ERP_SESS_ID'];
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Voucher Entry For Vendor : Suryam Group</title>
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

      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->

   <!-- fa-fa udpate version icons -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   <!-- //fa-fa update version icons -->
     


      <script>
         $(document).ready(function() { 
         	startclock();
         });
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <h4 class="page-header alert-success p-3">Voucher Entry For Vendor</h4>
                  </div>
               </div>

               <div class="row">
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>		
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel panel-default">

                        <div class="panel-heading">
                           <div class="col-lg-1 col-sm-1 col-xs-1 m-0 p-0">
                              <?php //if($empid!=541){ ?>
                              <span>
                              <button onClick='javascript:location.href="voucher_entrys.php"' class="btn btn-success fw-bolder">Entry</button> 
                              </span>
                              <?php //} ?>
                           </div>
                           <div class="col" style="text-align: right;">

                              <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all fields" href="all_vouchers_entry_excel_downlod.php?action=voucher_entry_with_details"><i class="fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                              <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" href="all_vouchers_entry_excel_downlod.php?action=voucher_entry"><i class="fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                           </div>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body p-2">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="table-responsive">
                              <table id='proid' class="table table-bordered table-striped">
                                 <thead class="text-center">
                                    <tr class="bg-dark">
                                       <th>S/N</th>
                                       <th>Invoice No.</th>
                                       <th>Invoice Date</th>
                                       <th>Invoice Amount</th>
                                       <th>Vendor Name</th>
                                       <th>Project Name</th>
                                       <th>Job Order</th>
                                       <th class="text-center">Status</th>
                                       <th class="text-center" style="width:10%">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php	  
                                       //$result = mysqli_query($con,"select * from fin_voucher where status='1'"); 
                                       $result = mysqli_query($con,"select * from fin_voucher order by updated desc, id desc"); 
                                       
                                       $total_results = mysqli_num_rows($result);
                                       if($total_results == 0){ $Error_message="NO RECORDS FOUND."; }
                                       
                                       $cnt = 1;
                                       while($fetchp=mysqli_fetch_object($result))
                                       {
                                       	//`refno`, `enterby`, `cdt`, `empcode`, `invtype`, `userdt`, `vendornm`, `projnm`, `joborder`, `uniqid`, `status`
                                       
                                       	$vchr_id = $fetchp->id;
                                          $totl=$db->shownamefromidAlt("SUM(totl)","fin_voucher_details","voucher_id=$vchr_id");
                                          $refno = $fetchp->refno;
                                       	$enterby = $fetchp->enterby;
                                       	$cdt = $fetchp->cdt;
                                       	$empcode = $fetchp->empcode;
                                       	$invtype = $fetchp->invtype;
                                       	$userdt = $fetchp->userdt;
                                       	$invno = $fetchp->invno;
                                       	$cinvno = $fetchp->cinvno;
                                       	$is_cancel = $fetchp->is_cancel;
                                       	$vendornm = $fetchp->vendornm;
                                       	$projnm = $fetchp->projnm;
                                       	$joborder = $fetchp->joborder;
                                       	$status = $fetchp->status;
                                          //$status = $fetchp->chkstat;
                                       	$uniqid = $fetchp->uniqid;
                                       
                                       	if($status==3){
                                       	  $invno=$cinvno;
                                          	$stname="Cancelled";
                                          	$ststyle="style='color:red';";
                                       	}else if($status==0){
                                          	$stname="Raised";
                                          	$ststyle="style='color:orange';";
                                       	}else if($status==2){
                                          	$stname="Passed";
                                          	$ststyle="style='color:limegreen';";
                                       	}else if($status==1){
                                          	$stname="Approved";
                                          	$ststyle="style='color:darkgreen';";
                                       	}else if($status==4){
                                          	$stname="Recheck Request";
                                          	$ststyle="style='color:brown';";									    			
                                       	}
                                       
                                       	$cdt = date('d-m-Y',strtotime($cdt));
                                       	$userdt = date('d-m-Y',strtotime($userdt));
                                       
                                       	$projnm = getDtls($con,'pname','prj_project','id',$projnm);
                                       	$vendor = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
                                       
                                       	$matt = mysqli_query($con,"SELECT * FROM `prj_joborder_req` WHERE id='$joborder'");
                                       	while ($rowms = mysqli_fetch_object($matt)){ $jon = $rowms->jon;}	
                                       	?>
                                    <tr>
                                       <td><?php echo $cnt; ?></td>
                                       <td><?php echo $invno; ?></td>
                                       <td><?php echo $userdt; ?></td>
                                       <td><?php echo $totl; ?></td>
                                       <td><?php echo ucwords(strtolower($vendor)); ?></td>
                                       <td><?php echo ucwords(strtolower($projnm)); ?></td>
                                       <td><?php echo $jon; ?></td>
                                       <td class="text-center"><strong <?=$ststyle?>><?=$stname?></strong></td>
                                       <td class="text-center">
                                          <?php if($status==4 && $empid==$empcode){ ?>
                                             <a href="edit_voucher.php?recheckid=<?php echo $vchr_id; ?>" class="btn btn-danger fw-bolder">Edit</a>
                                          <?php } ?>
                                          <a href="vw_voucher.php?vchr_id=<?php echo $vchr_id; ?>" class="btn btn-success fw-bolder" style="float: left;">View</a>
                                       </td>
                                    </tr>
                                    <?php 
                                       $cnt++;
                                       }
                                       ?>
                                    <?php // Error Message For Record Not Found.
                                       if(isset($Error_message))
                                       {
                                       	echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
                                       }
                                       ?>
                                 </tbody>
                              </table>
                              <!-- /.table-responsive -->
                              <div class="modal fade" id="empModal" role="dialog">
                                 <div class="modal-dialog  modal-lg" >
                                    <!-- Modal content-->
                                    <div class="modal-content">
                                       <div class="modal-header">
                                          <h4 class="modal-title">Voucher Details</h4>
                                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                                       </div>
                                       <div class="modal-body"></div>
                                       <div class="modal-footer">
                                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           </div>
                           <div id="loadtb"></div>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
      <script>
         $(document).ready(function() {
         	$('#proid').DataTable();
         	$('#detls').click(function(){
         		var userid = $(this).data('id');
         		$.ajax({
         			url: 'vw_details.php',
         			type: 'post',
         			data: {userid: userid},
         			success: function(response){ 
         				$('.modal-body').html(response);
         				$('#empModal').modal('show'); 
         			}
         		});
         	});
         });
      </script>
   </body>
</html>