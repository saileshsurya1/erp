<?php 
require_once('../../auth.php');
require_once('../../config.php');
require_once('function.php');

 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Job Order Request Details: Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;">JOB ORDER REQUEST DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php 
          $joid=$_GET['id'];
    			$result = mysqli_query($con,"select * from prj_joborder_req where id='$joid'"); 
				while($fetchp=mysqli_fetch_object($result))
					{
						$prjid = $fetchp->id;
						$dt = $fetchp->dt;
						$orgn = $fetchp->orgn;
						$state = $fetchp->state;
						$vendor = $fetchp->vendor;
						$vendor_code = $fetchp->vendor_code;
						$account_no = $fetchp->account_no;
						$contact_nm = $fetchp->contact_nm;
						$addr = $fetchp->addr;
						$bank_nm = $fetchp->bank_nm;
						$desg = $fetchp->desg;
						$pin = $fetchp->pin;
						$brnch_addr = $fetchp->brnch_addr;
						$mobile = $fetchp->mobile;
						$gst_no = $fetchp->gst_no;
						$ifsc = $fetchp->ifsc;
						$email = $fetchp->email;
						$pan = $fetchp->pan;
						$alternet_mob = $fetchp->alternet_mob;
						$proj_id = $fetchp->proj_id;
						$unqidd = $fetchp->uniqval;	
						$req_by = $fetchp->req_by;	
						$emp_code = $fetchp->emp_code;	
						$uniqval = $fetchp->uniqval;	
            $sub = $fetchp->sub;
            $spcl_cls = $fetchp->spcl_cls;
            $work_durn = $fetchp->work_durn;
            $load_chrg = $fetchp->load_chrg;
            $ref = $fetchp->ref;
						$proj_nm = getDtls($con,'pname','prj_project','id',$proj_id);
   $org = getDtls($con,'organisation','prj_organisation','id',$orgn);
   $st = getDtls($con,'sname','prj_state','id',$state);
   $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendor);
					}
		  
        ?>         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
    </span>   
        <fieldset>
                    <legend>
                      <h5>
                        <b>Job Order Request Details:-</b>
                      </h5><br>
                    </legend>
                
                              <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="proj_nm">Project Name: </label>
                                           <?php echo $proj_nm; ?>
                                    </div>
                                </div>
								
					
								
								
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="dt">Date: </label>
                                        <?php echo $dt; ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="orgn">Organization: </label>
                                        <?php echo $org; ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="req_by">Req By: </label>
                                        <?php echo $req_by; ?>
                                  </div>
                                </div>            
                              </div>

                              <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="emp_code">Emp code: </label>
                                           <?php echo $emp_code; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="sub_work_qty">State: </label>
                                        <?php echo $st; ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="billing">Vendor Name: </label>
                                        <?php echo $vndr; ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="shipping">Vendor Code: </label>
                                        <?php echo $vendor_code; ?>
                                  </div>
                                </div>            
                              </div>

                              <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="contactp">Account No: </label>
                                           <?php echo $account_no; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="contactn">Contact Name: </label>
                                        <?php echo $contact_nm; ?>
                                  </div>
                                </div>
								
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Address: </label>
                                        <?php echo $addr; ?>
                                  </div>
                                </div> 
								
								  <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Bank Name: </label>
                                        <?php echo $bank_nm; ?>
                                  </div>
                                </div> 
								
								  <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Designation: </label>
                                        <?php echo $desg; ?>
                                  </div>
                                </div> 
								
								  <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Pin: </label>
                                        <?php echo $pin; ?>
                                  </div>
                                </div> 
								
									  <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Branch Address: </label>
                                        <?php echo $brnch_addr; ?>
                                  </div>
                                </div> 
								
									  <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Mobile No: </label>
                                        <?php echo $mobile; ?>
                                  </div>
                                </div> 
								
									  <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">GSTIN No.: </label>
                                        <?php echo $gst_no; ?>
                                  </div>
                                </div> 
								
									  <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">IFSC: </label>
                                        <?php echo $ifsc; ?>
                                  </div>
                                </div> 
								
									  <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Email: </label>
                                        <?php echo $email; ?>
                                  </div>
                                </div> 
								
									  <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">PAN: </label>
                                        <?php echo $pan; ?>
                                  </div>
                                </div> 
								
									  <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Alternet mobile no.: </label>
                                        <?php echo $alternet_mob; ?>
                                  </div>
                                </div> 
								

                              </div>

                              <div class="col-lg-12">
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Subject: </label>
                                        <?php echo $sub; ?>
                                  </div>
                                </div>


                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Work Duration: </label>
                                        <?php echo $work_durn." Days"; ?>
                                  </div>
                                </div>

                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Loading & Unloading Charge: </label>
                                        <?php echo "Rs. " .$load_chrg; ?>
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
                          <th>Sub Project</th>
                          <th>Work Descp</th>
                          <th>SAC Code</th>
                          <th>BMS</th>
                          <th>Qty</th>
                          <th>UOM</th>
                          <th>Unit Price</th>
                          <th>Total Amount</th>
                          <th>GST %</th>
                          <th>Total GST</th>
                          <th>Total Value</th>
                        </tr>
                      </thead>

<?php 
  $i = 1;
  $gsttot = 0;
  $totam = 0;
  $unittot = 0;
  $totval = 0;
  $cgst = 0;
  $sgst = 0;
  $sql = mysqli_query($con,"select x.*,y.sub_bms from prj_joborder_req_dtls x, prj_sub_bms y where x.status=1 and x.uniqcode='$uniqval' AND x.bm = y.id ") or die(mysqli_error($con));
 while($row = mysqli_fetch_object($sql))
 {
	$rcid = $row->id;
	$sub_proj_id = $row->sub_proj_id;
	$work_descp = $row->work_descp;
  $ssc_code = $row->ssc_code;
	$bm = $row->sub_bms;
	$qty = $row->qty;
	$uom = $row->uom;
	$unit_price = $row->unit_price;
	$total_amnt = $row->total_amnt;
	$gst_percnt = $row->gst_percent;
	$gst_val = $row->gstval;
	$tot_val = $row->total;   

	$gsttot += $gst_val;
	$totam += $total_amnt;
	$unittot += $unit_price;
	$totval += $tot_val;	
	
    $cgst = ($gsttot/2);
	$sgst = ($gsttot/2);  
	
   $subprojnm = getDtls($con,'spname','prj_subproject','id',$sub_proj_id);

?>
                            
<tbody>
  <tr>
	<td><?php echo $i; ?></td>
	<td><?php echo $subprojnm; ?></td>
	<td><?php echo $work_descp; ?></td>
  <td><?php echo $ssc_code; ?></td>
	<td><?php echo $bm; ?></td>
	<td><?php echo $qty; ?></td>
	<td><?php echo $uom; ?></td>
	<td><?php echo $unit_price; ?></td>
	<td><?php echo $total_amnt; ?></td>
	<td><?php echo $gst_percnt; ?></td>
	<td><?php echo $gst_val; ?></td>
	<td><?php echo $tot_val; ?></td>
  </tr>
</tbody>

	<?php
	  $i++; 
	  }
	  ?>
<tr>
<td colspan="2" style="text-align:center;"><b>IGST Value</b></td>
<td colspan="8"></td>
<td style="text-align:center;">-</td>
<td></td>
</tr>

<tr>
<td colspan="2" style="text-align:center;"><b>CGST Value</b></td>
<td colspan="8"></td>
<td style="text-align:center;"><?php echo $cgst; ?></td>
<td></td>
</tr>

<tr>
<td colspan="2" style="text-align:center;"><b>SGST Value</b></td>
<td colspan="8"></td>
<td style="text-align:center;"><?php echo $sgst; ?></td>
<td></td>
</tr>

<tr>
<td colspan="2" style="text-align:center;"><b>Total</b></td>
<td colspan="5"></td>
<td style="text-align:center;"><?php echo $unittot; ?></td>
<td style="text-align:center;"><?php echo $totam; ?></td>
<td></td>
<td style="text-align:center;"><?php echo $gsttot; ?></td>
<td style="text-align:center;"><?php echo $totval; ?></td>
</tr>

<tr>
<td colspan="2" style="text-align:center;"><b>Amount in words</b></td>
<td style="text-align:right;" colspan="10"><?php echo AmountInWords($totval); ?></td>
</tr>

<tr>
<td colspan="2" style="text-align:center;"><b>Standard Terms & Conditions</b></td>
<td style="text-align:center;" colspan="10">Term & Condition</td>
</tr>
</table>
</fieldset><br><br>

<fieldset>
          <table width="100%" class="table table-bordered">
      <tr>
      <td style="text-align:center;background-color:#d7e4bc;"><p><b>TERMS & CONDITIONS</b></p></td>
        </tr>
      </table>
      
      <table width="100%" style='border:none;' class="table table-bordered">
      <tr>
      <td style="text-align:center;" width="5%"><p>1.</p></td>
      <td style="text-align:left;" width="30%"><p>LATE DEDUCTION</p></td>
      <td style="text-align:left;" width="65%">

            <p>A. Penalty of 0.5% on every forth night basis maximum up to 5% of total value will charged delay in completion of the work. Where as if the work delay due to surya international with any cause i.e. supply of material. Site clearance etc. then that period will be considered as relaxation period and that should be duly certified by project in-charge and project manager.</p>
    
          </td>
        </tr>
      
      <tr>
      <td style="text-align:center;" width="5%"><p>2.</p></td>
      <td style="text-align:left;" width="30%"><p>PAYMENT TERMS</p></td>
      <td style="text-align:left;" width="65%">

            <p>A. 50% of payment will be released within 7 days after receipt of scanned bill from site duly verified by Site Supervisor, Site In-charge and Project Manager.</p>
            <p>B. 40% of payment will be released after 15 days of receipt of original bill at BBSR Office duly verified by Site Supervisor, Site In-charge and Project Manager.</p>
            <!-- <p>C. 5% of payment will be released after final processing, verification and acceptance of bill by end costumer.</p> -->
            <p>C. Remain 10% of payment will be kept as a retention money cum security deposited which will be released after release of payment from end costumer.</p>
            <p>D. Payment will be considered on running bill basis and as per the bill milestone mentioned in the work order.</p>
            <p>E. 10% hold till work completion.</p>
            <p>F. 5% will release after completion of work by Vendor.</p>
            <p>G. 5% will release after 6 month of work completion by vendor or completion by company.</p>
    
          </td>
        </tr>
      
      <tr style="padding-top:100px;">
      <td style="text-align:center;" width="5%"><p>3.</p></td>
      <td style="text-align:left;" width="30%"><p>TAXES & DUTIES</p></td>
      <td style="text-align:left;" width="65%">

    <p>A. Income tax and labour chess will be deducted from your bills as applicable under the existing laws.</p>
    <p>B. GST will be paid extra as applicable, subject to submission of 'GSTIN' along with bill. You shall indemnify and keep us harmless & indemnified against any claims. Loss or damage on account of any non-compliance of statutory provisions in this regard.</p>
    <p>C. In case of GST bill, first the vendor will file the GST return after that company will pay to the vendor.</p>
    
          </td>
        </tr>

        <?php
        $get_ide = $_GET['id'];
          $othq = mysqli_query($con,"SELECT job_req_no FROM prj_joborder_req WHERE id = '$get_ide' ");
          $ftoq = mysqli_fetch_object($othq);

          if($ftoq->job_req_no == '144' || $ftoq->job_req_no == '145'){ 
        ?>

        <tr style="padding-top:100px;">
      <td style="text-align:center;" width="5%"><p>4.</p></td>
      <td style="text-align:left;" width="30%"><p>OTHERS</p></td>
      <td style="text-align:left;" width="65%">

    <p>A. If work is not Satisfactory will hold max 5% of respectively work value.</p>
    <p>B. After material receive by vendor in case material stolen or not returning to Godown then 1/3rd amount penalty As per  purchase value & transportation.</p>
    
          </td>
        </tr>
      <?php } ?>
      
      <tr>
      <td style="text-align:center;" width="5%"><p><?php if($ftoq->job_req_no == '141' || $ftoq->job_req_no == '143'){echo "5.";}else{echo "4.";} ?></p></td>
      <td style="text-align:left;" width="30%"><p>SPECIAL CLAUSE IF ANY</p></td>
      <td style="text-align:left;" width="65%">

            <p>
              <?php 
                $getid = $_GET['id'];
                $qry = mysqli_query($con,"SELECT * FROM `prj_joborder_req` WHERE id = $getid ");
                $ftchq = mysqli_fetch_object($qry);
                echo $ftchq->spcl_cls; 
              ?>
            </p>

          </td>
        </tr>
      
      </table>
        </fieldset>

              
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
