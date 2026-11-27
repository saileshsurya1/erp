<?php 
require_once('../auth.php');
require_once('../config.php');
require_once('function.php');

 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Voucher Show: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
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
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
         <div class="row">
         	<div class="col-md-10">
         	    <h4 class="page-header"><b>Transport Voucher Details</b></h4>
         	</div>
         	<div class="col-md-2" style="padding-top: 35px;" align="right">
         	    <button class="btn btn-warning"  onclick="history.back()">Back</button>
         	</div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php 
          $joid=$_GET['id'];
		  $stat=$_GET['stat'];
		  
    			//$result = mysqli_query($con,"select * from transport_entry where id='$joid'");
    			$result = mysqli_query($con,"SELECT a.*, b.fullname AS cancel_by_empname FROM transport_entry a LEFT JOIN mstr_emp b ON a.cancel_by=b.id WHERE a.id='$joid'");   
				while($fetchp=mysqli_fetch_object($result))
					{
						
						
						$idd = $fetchp->id;
						$refno = $fetchp->refno;
						$enterby = $fetchp->enterby;
						$cdt = $fetchp->cdat;
						$empcode = $fetchp->empcode;
						$invtype = $fetchp->invtype;
						$invno = $fetchp->invno;
						$userdt = $fetchp->userdate;
						$transporter = $fetchp->transporter;
						$projnm = $fetchp->project;
						$subproj = $fetchp->subproj;
						$uniqid = $fetchp->uniqids;
						$status = $fetchp->status;
						$billstate = $fetchp->billstate;
						$orgn = $fetchp->org;
						$is_rcm_applicable = $fetchp->is_rcm_applicable;
						$descpp = $fetchp->descpp;
						$is_cancel = $fetchp->is_cancel;		
						if($is_cancel==1){
							$cancel_by_empname = $fetchp->cancel_by_empname;
							$cancel_date = date("d-m-Y",strtotime($fetchp->cancel_date));
							$invno=$fetchp->cinvno;
						}						
						
						$descp_commer = $fetchp->descp_commr;
						$descp_finance = $fetchp->descp_fin;
						$modify_dt_commer = $fetchp->descp_commr_dt;
						$modify_dt_financ = $fetchp->descp_fin_dt;

						//=====updated======================
						if ($modify_dt_financ!=NULL && $modify_dt_financ!='' && $modify_dt_financ!='0000-00-00') {
						    $modify_dt_financ = date('d-m-Y', strtotime($modify_dt_financ));
						} else {
						    $modify_dt_financ = '';
						}
						if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
						    $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
						} else {
						    $modify_dt_commer = '';
						}
						//=====updated======================
						
						if($is_rcm_applicable == '1')
						{
							$rcm = "Yes";
						}
						else if($is_rcm_applicable == '0')
						{
							$rcm = "NO";
						}
						else
						{
							$rcm = "Normal";
						}
					
						
   $proj_nm = getDtls($con,'pname','prj_project','id',$projnm);
   $org = getDtls($con,'organisation','prj_organisation','id',$orgn);
   $subprj = getDtls($con,'spname','prj_subproject','id',$subproj);
   $stt = getDtls($con,'sname','prj_state','id',$billstate);
   $transp = getDtls($con,'transport_name','prj_transport','id',$transporter);
					}
		  
        ?>         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   

        <fieldset>
                    <legend>                      	
                        <div class="col-lg-12">
                        	<h5><font size="3"><b><?php echo $org; ?></b></font></h5>
                            <div class="form-group">                                                          
                               <font size="5"><b><?php echo $transp; ?></b></font>
                            </div>
                      	</div>
                    </legend>

                    <?php 
                    if($is_cancel==1){ ?>
                    	<div class="col-lg-12" align="center" style="padding: 10px;margin-bottom: 10px;background-color: peachpuff;">
                    		<strong style="color:red;font-size:12px;">CANCELLED BY <?=$cancel_by_empname?> ON <?=$cancel_date?></strong>
                    	</div>
                    <?php } ?>
                
                              
                            
								
							
						 	<div class="col-lg-12"> 
                   
                                <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="invno">Invoice No. : </label>
                                           <?php echo $invno; ?>
                                    </div>
                                </div> 
								
							  <div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="userdt">Invoice Date: </label>
                                        <?php echo date('d-m-Y',strtotime($userdt)); ?>
                                  </div>
                                </div>                            
                                <div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="invtype">Invoice Type: </label>
                                        <?php echo $invtype; ?>
                                  </div>
                                </div>            
                              
                            
                                  <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="proj_nm">Project Name: </label>
                                           <?php echo $proj_nm; ?>
                                    </div>
                                </div>     
								
								<div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="subprj">Sub Project Name: </label>
                                           <?php echo $subprj; ?>
                                    </div>
                                </div>
								
								<div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="rcm">Is RCM: </label>
                                           <?php echo $rcm; ?>
                                    </div>
                                </div> 
								
								   <div class="col-lg-4">
                                  <div class="form-group">
                                      <label for="cdt">Date: </label>
                                        <?php echo date('d-m-Y',strtotime($cdt)); ?>
                                  </div>
                                </div>

								

                                <?php if(($status=='2' && $is_cancel==0) || ($status=='1' && $is_cancel==1)){ ?>

								<div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="joborder">Commercial Date: </label>
                                           <?php echo $modify_dt_commer; ?>
                                    </div>
                                </div>
								
								<?php 
								}
								if(($status == '3' && $is_cancel==0) || ($status=='2' && $is_cancel==1)){ ?>
								
								 <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="joborder">Commercial Date: </label>
                                           <?php echo $modify_dt_commer; ?>
                                    </div>
                                </div>
								
								 <div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="joborder">Finance Date: </label>
                                           <?php echo $modify_dt_financ; ?>
                                    </div>
                                </div>
								
								<?php 
								}
								?>								
								
								 	<div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="proj_nm">Billing State: </label>
                                           <?php echo $stt; ?>
                                    </div>
                                </div>

								<div class="col-lg-4">              
                                    <div class="form-group">
                                        <label for="enterby">Entered By: </label>
                                           <?php echo $enterby; ?>
                                    </div>
                                </div>           

                             </div>
                                

                              
        </fieldset><br>
        
        <fieldset>
                    <legend><h5><b>Voucher Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>

                        <tr id="disp">
                          <th>Sl. No</th>
                            <th>Transporting Charge</th>
                            <th>HSN</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total Amount</th>
                            <th>IGST</th>
                            <th>IGST Amount</th>
                            <th>CGST</th>
                            <th>CGST Amount</th>
                            <th>SGST</th>
                            <th>SGST Amount</th>
                            <th>Total Value</th>
                        </tr>
                      </thead>

<?php 
  $i = 1;
  $gsttot = 0;
  $totam = 0;
  $totls = 0;

  $sql = mysqli_query($con,"select * from transport_details where status=1 and uniqids='$uniqid'") or die(mysqli_error($con));
 while($row = mysqli_fetch_object($sql))
 {
	 
	 			//`id`, `uniqids`, `transportig_charg`, `hsn`, `qty`, `rt`, `amnt`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `totalamnt`, `edt`, `udt`, `eby`, `status`  
	 
	 
	 
	$rcid = $row->id;
	$transportig_charg = $row->transportig_charg;
	$hsn = $row->hsn;
	$qty = $row->qty;
	$unit_price = $row->rt;
	$total_amnt = $row->amnt;
	$igst = $row->igst;
	$igstamnt = $row->igstamnt;
	$cgst = $row->cgst;   
	$cgstamnt = $row->cgstamnt;   
	$sgst = $row->sgst;   
	$sgstamnt = $row->sgstamnt;   
	$totl = $row->totalamnt;   


    $totam += $total_amnt;
    $totls += $totl;
	
	 if (is_numeric($transportig_charg)) {
   			$getbmsqr = mysqli_query($con, "Select * FROM `fin_grouping_subtype` where id='$transportig_charg'"); 
							while ($fthbms = mysqli_fetch_object($getbmsqr))
								{  
								$transportig_charg = $fthbms->subtypenm;
								} 
  }
	
	
	
/*	$gsttot += $gst_val;
	
	$unittot += $unit_price;
	$totval += $tot_val; 
	
    $cgst = ($gsttot/2);
	$sgst = ($gsttot/2);  */	
	
   //$subprojnm = getDtls($con,'spname','prj_subproject','id',$sub_proj_id);

?>
                            
<tbody>
  <tr>
	<td><?php echo $i; ?></td>
	<td><?php echo $transportig_charg; ?></td>
	<td><?php echo $hsn; ?></td>
	<td><?php echo $qty; ?></td>
	<td><?php echo $unit_price; ?></td>
	<td><?php echo $total_amnt; ?></td>
	<td style="text-align:center;"><?php echo $igst; ?>&nbsp; %</td>
	<td><?php echo $igstamnt; ?></td>
	<td style="text-align:center;"><?php echo $cgst; ?>&nbsp; %</td>
	<td><?php echo $cgstamnt; ?></td>
	<td style="text-align:center;"><?php echo $sgst; ?>&nbsp; %</td>
	<td><?php echo $sgstamnt; ?></td>
	<td><?php echo $totl; ?></td>

  </tr>
</tbody>

	<?php
	  $i++; 
	  }
	  ?>
<tr>

<td style="text-align:left;" colspan="5"><b>Total Amount :- </b></td>
<td style="text-align:left;" colspan="8"><?php echo number_format($totam, 2); ?></td>
</tr>

<tr>

<td style="text-align:left;" colspan="12"><b>Grand Total :- </b></td>
<td style="text-align:left;" colspan=""><?php echo number_format($totls, 2); ?></td>
</tr>




</table>
</fieldset><br><br>

	<div class="col-lg-12">              
	<div class="form-group">
	<label for="joborder"><h5><b>Narration: </b></h5></label>
	</div>
	</div>

	<div class="col-lg-12">              
	<div class="form-group">
	<label for="">Initial Description : </label>
	<?php echo $descpp; ?>
	</div>
	</div>
	
	<?php  if(($status=='2' && $is_cancel==0) || ($status=='1' && $is_cancel==1)){ ?>
	    <div class="col-lg-12">              
            <div class="form-group">
                <label for="">Commercial : </label>
                   <?php echo $descp_commer; ?>
            </div>
        </div>
	<?php  }
	if(($status == '3' && $is_cancel==0) || ($status=='2' && $is_cancel==1)){ ?>
	  	<div class="col-lg-12">              
            <div class="form-group">
                <label for="">Commercial : </label>
                   <?php echo $descp_commer; ?>
            </div>
        </div>
	    <div class="col-lg-12">              
            <div class="form-group">
                <label for="">Finance : </label>
                   <?php echo $descp_finance; ?>
            </div>
        </div>
	<?php  } ?>

              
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
