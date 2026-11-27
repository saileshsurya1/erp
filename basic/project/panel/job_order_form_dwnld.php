<?php
require_once('../../auth.php');
require_once('../../config.php'); 
require_once('function.php');
include_once("mpdf/mpdf.php");

$empid = $_SESSION['ERP_SESS_ID'];
$jid = $_GET['jid'];

$result = mysqli_query($con,"select x.*,y.organisation from prj_joborder_req x, prj_organisation y where x.id='$jid' AND x.orgn = y.id "); 
while($fetchp=mysqli_fetch_object($result))
	{
		$jobid = $fetchp->id;
		$apv_dt = $fetchp->apv_dt;
		$proj_id = $fetchp->proj_id;
		$job_req_no = $fetchp->job_req_no;
		$dt = $fetchp->dt;
		$dts = date('d-m-Y',strtotime($dt));
		$orgn = $fetchp->orgn;
		$organisation = $fetchp->organisation;
		$req_by = $fetchp->req_by;
		$emp_code = $fetchp->emp_code;
		$state = $fetchp->state;
		$vendor = $fetchp->vendor;
		$vendor_code = $fetchp->vendor_code;
		$account_no = $fetchp->account_no;
		$contact_nm = $fetchp->contact_nm;
		$addr = $fetchp->addr;
		$bank_nm = $fetchp->bank_nm;
		$desg = $fetchp->desg;
		$country = $fetchp->country;
		$pin = $fetchp->pin;
		$brnch_addr = $fetchp->brnch_addr;
		$mobile = $fetchp->mobile;
		$gst_no = $fetchp->gst_no;
		$ifsc = $fetchp->ifsc;
		$email = $fetchp->email;
		$pan = $fetchp->pan;
		$alternet_mob = $fetchp->alternet_mob;
		$uniqval = $fetchp->uniqval;
		$status = $fetchp->status;
		$sub = $fetchp->sub;
		$ref = $fetchp->ref;
		$jon = $fetchp->jon;
		$jondt = $fetchp->jondt;
		$adrs = 'Billing Address';
		
			$projnm = getDtls($con,'pname','prj_project','id',$fetchp->proj_id);
			$vendor = getDtls($con,'vendor_name','prj_vendor','id',$fetchp->vendor);
			$orgns = getDtls($con,'organisation','prj_organisation','id',$fetchp->orgn);
			//$orgns_gst = getDtls($con,'gst_no','pur_address','org_id',$fetchp->orgn);
			$cmpnygst = getDtls2($con,'gst_no','pur_address','org_id',$orgn,'addrss_type',$adrs);
			
			$addr1 = getDtls1($con,'addrs_1','pur_address','org_id',$orgn,'sid',$state,'addrss_type',$adrs);
			$addr2 = getDtls1($con,'addrs_2','pur_address','org_id',$orgn,'sid',$state,'addrss_type',$adrs);
			$addr3 = getDtls1($con,'addrs_3','pur_address','org_id',$orgn,'sid',$state,'addrss_type',$adrs);
			
			$vendor_contact_name = getDtls($con,'contact_name','prj_vendor','id',$fetchp->vendor);
			$vendor_desg = getDtls($con,'desgn','prj_vendor','id',$fetchp->vendor);
			$vendor_contact = getDtls($con,'vendor_contact','prj_vendor','id',$fetchp->vendor);
			$vendor_mail = getDtls($con,'vendor_mail','prj_vendor','id',$fetchp->vendor);
			
			$org_full_addr = $addr1." ".$addr2." ".$addr3 ;
			
			$org_pan1 = substr($cmpnygst, 2);
			$org_pan = substr($org_pan1, 0, -3);
			
			$cmpnystate = substr($cmpnygst, 0, 2);
			$vendorgst = substr($gst_no, 0, 2);
			
			if($vendorgst == $cmpnystate)
			{
				$gstdata = '1';
			}
			else
			{
				$gstdata = '2';
			}
	
	}

$mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 'Arial',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page

// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}'); 
 
ob_start();
?>
<style>
	table {
	  border-collapse: collapse;
	}

	table, td, th {
	  border: 1px solid black;
	}
</style>
<div id="page_print">
 <div id="print_header">
 </div>
 <div id="print_body">

	<div class="full_page">
		<!--<span class="heading">PO Lines & Shipments </span>-->
	    <table width="100%">
		 <tr>
			<td style="text-align:center;background-color:#d7e4bc;"><h4>JOB ORDER</h4></td>
		 </tr>
		 <tr>
			<td style="text-align:center;background-color:#d7e4bc;"><p><b><?php echo strtoupper($organisation); ?></b></p></td>
		 </tr>
		  <tr>
			<td style="text-align:center;background-color:#d7e4bc;"><p style="font-size:80%;"><b>2ND LANE, GANDHI NAGAR, BERHAMPUR - 760001</b></p></td>
		 </tr>
	    </table>
			<table width="100%">
			 <tr class="line_header">
			<td style="text-align:left;" width="15%"><p>Job Order No.</p></td>
			<td style="text-align:center;" width="10%"><p><?php echo $jon; ?></p></td>
			<td style="text-align:left;" width="10%"><p>Date</p></td>
			<td style="text-align:center;" width="10%"><p><?php echo date('d-m-Y',strtotime($jondt)); ?></p></td>
			<td style="text-align:left;" width="15%"><p>Jr No</p></td>
			<td style="text-align:center;" width="10%"><p><?php echo $job_req_no; ?></p></td>
			<td style="text-align:left;" width="15%"><p>Date</p></td>
			<td style="text-align:center;" width="10%"><p><?php echo $dts; ?></p></td>
		     </tr>
			</table>
		<table width="100%">
		 <tr>
			<td style="text-align:center;background-color:#d7e4bc;" width="50%"><h4>VENDOR DETAILS</h4></td>
			<td style="text-align:center;background-color:#d7e4bc;" width="50%"><h4>POINT OF CONTACT</h4></td>
		 </tr>
	    </table>
			<table width="100%">
			<tr class="line_header">
			<td style="text-align:left;" width="15%"><p>Name.</p></td>
			<td style="text-align:left;" width="35%"><p><?php echo $vendor; ?></p></td>
			<td style="text-align:left;" width="15%"><p>Name</p></td>
			<td style="text-align:left;" width="35%"><p><?php echo $vendor_contact_name; ?></p></td>
		    </tr>
			<tr class="line_header">
			<td style="text-align:left;" width="15%"><p>Address.</p></td>
			<td style="text-align:left;" width="35%"><p><?php echo $addr; ?></p></td>
			<td style="text-align:left;" width="15%"><p>Designation</p></td>
			<td style="text-align:left;" width="35%"><p><?php echo $vendor_desg ; ?></p></td>
		    </tr>
		
			</table>
			<table width="100%">
			<tr>
			<td style="text-align:left;" width="10%"><p>GSTIN</p></td>
			<td style="text-align:left;" width="15%"><p><?php echo $gst_no; ?></p></td>
			<td style="text-align:left;" width="10%"><p>PAN</p></td>
			<td style="text-align:left;" width="15%"><p><?php echo $pan; ?></p> </td>
			<td style="text-align:left;" width="10%"><p>Cell</p></td>
			<td style="text-align:left;" width="15%"><p><?php echo $vendor_contact; ?></p></td>
			<td style="text-align:left;" width="10%"><p>Email</p></td>
			<td style="text-align:left;" width="15%"><p><?php echo $vendor_mail; ?></p></td>
		    </tr>
			</table>
		<table width="100%">
		 <tr>
			<td style="text-align:center;background-color:#d7e4bc;" width="50%"><h4>BILLING DETAILS</h4></td>
			<td style="text-align:left;" width="10%"><p>Ref:</p></td>
			<td style="text-align:left;" width="40%"><h4><p><?php echo $ref; ?></p></h4></td>
		 </tr>
	    </table>
		<table width="100%">
			<tr>
			<td style="text-align:left;" width="15%"><p>Organization</p></td>
			<td style="text-align:left;" width="35%"><p><?php echo $orgns; ?></p></td>
			<td style="text-align:left;" width="10%" rowspan="3">PAN</td>
			<td style="text-align:left;" width="40%" rowspan="3"><p><?php echo $org_pan; ?></p></td>
		    </tr>
			
			<tr>
			<td style="text-align:left;" width="15%"><p>Address</p></td>
			<td style="text-align:left;" width="35%"><p><?php echo $org_full_addr; ?></p></td>
		    </tr>
				
			<tr>
			<td style="text-align:left;" width="10%"><p>GSTIN No.</p></td>
			<td style="text-align:left;" width="20%"><p><?php echo $cmpnygst; ?></p></td>
			
		    </tr>
		  </table>
		  
		  <table width="100%">
		  <tr>
		  <td style="text-align:center;background-color:#d7e4bc;"><h4>WORK DETAILS</h4></td>
		  </tr>
	      </table>
		  	<table width="100%">
			<tr>
			<th style="text-align:center;" width="10%"><p>Sl.No.</p></th>
			<th style="text-align:center;" width="10%"><p>Works</p></th>
			<th style="text-align:center;" width="10%"><p>SAC Code</p></th>
			<th style="text-align:center;" width="10%"><p>B.M.</p></th>
			<th style="text-align:center;" width="10%"><p>Sub Proj</p></th>
			<th style="text-align:center;" width="10%"><p>Qty</p></th>
			<th style="text-align:center;" width="10%"><p>UOM</p></th>
			<th style="text-align:center;" width="10%"><p>Rate</p></th>
			<th style="text-align:center;" width="10%"><p>GST %</p></th>
			<th style="text-align:center;" width="10%"><p>GST Amt.</p></th>
			<th style="text-align:center;" width="10%"><p>Amount</p></th>
		    </tr>
			<?php
			$cnt = 0;
			$gsttot = 0;
			$totam = 0;
			$unittot = 0;
			$totval = 0;
			$cgst = 0;
			$sgst = 0;
			
            $result1 = mysqli_query($con,"select x.*,y.sub_bms from prj_joborder_req_dtls x, prj_sub_bms y where x.uniqcode='$uniqval' AND x.bm = y.id "); 
			while($fetchp1=mysqli_fetch_object($result1))
				{
                    
					//$jobid = $fetchp1->id;
					$sub_proj_id = $fetchp1->sub_proj_id;
					$work_descp = $fetchp1->work_descp;
					$ssc_code = $fetchp1->ssc_code;
					$bm = $fetchp1->sub_bms;
					$qty = $fetchp1->qty;
					$uom = $fetchp1->uom;
					$unit_price = $fetchp1->unit_price;
					$total_amnt = $fetchp1->total_amnt;		
					$gst_percent = $fetchp1->gst_percent;		
					$gstval = $fetchp1->gstval;		
					$total = $fetchp1->total;		
					
					$gsttot += $gstval;
					$totam += $total_amnt;
					$unittot += $unit_price;
					$totval += $total;
					
				
					//$projnm = getDtls($con,'pname','prj_project','id',$proj_id);
					$subprojnm = getDtls($con,'spname','prj_subproject','id',$sub_proj_id);
					$cgst = ($gsttot/2);
					$sgst = ($gsttot/2);
	
				    $sub_proj = getDtls($con,'spname','prj_subproject','id',$sub_proj_id);	

                    $cnt++;					
			?>
			<tr>
			<td style="text-align:center;" width="10%"><p><?php echo $cnt; ?></p></td>
			<td style="text-align:left;" width="10%"><p><?php echo $work_descp; ?></p></td>
			<td style="text-align:left;" width="10%"><p><?php echo $ssc_code; ?></p></td>
			<td style="text-align:left;" width="10%"><p><?php echo $bm; ?></p></td>
			<td style="text-align:left;" width="10%"><p><?php echo $sub_proj; ?></p></td>
			<td style="text-align:center;" width="10%"><p><?php echo $qty; ?></p></td>
			<td style="text-align:center;" width="10%"><p><?php echo $uom; ?></p></td>
			<td style="text-align:center;" width="10%"><p><?php echo $unit_price; ?></p></td>
			<td style="text-align:center;" width="10%"><p><?php echo $gst_percent; ?></p></td>
			<td style="text-align:center;" width="10%"><p><?php echo $gstval; ?></p></td>
			<td style="text-align:center;" width="10%"><p><?php echo $total; ?></p></td>
		    </tr>
			<?php
				}
				if($gstdata == "1")
				{
					?>
						<tr>
						<td></td>
						<td style="text-align:center;"><b>IGST</b></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td style="text-align:center;"><?php echo $gsttot; ?></td>
						<td></td>
						</tr>
					<?php
				}
				else
				{
					?>
					<tr>
			<td></td>
			<td style="text-align:center;"><b>CGST</b></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td style="text-align:center;"><?php echo $cgst; ?></td>
			<td></td>
			</tr>
			<tr>
			<td></td>
			<td style="text-align:center;"><b>SGST</b></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td style="text-align:center;"><?php echo $sgst; ?></td>
			<td></td>
			</tr>
					<?php
				}
			?>
			

			<tr>
			<td></td>
			<td style="text-align:center;"><b>Total</b></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td style="text-align:center;"><?php echo $unittot; ?></td>

			<td></td>
			<td style="text-align:center;"><?php echo $gsttot; ?></td>
			<td style="text-align:center;"><?php echo $totval; ?></td>
			</tr>
			<tr>
			<td></td>
			<td style="text-align:center;"><b>In words</b></td>
			<td style="text-align:right;" colspan="9"><?php echo AmountInWords($totval); ?></td>
			</tr>
		
			</table>

			<?php
				$get_ide = $_GET['jid'];

				$fjb = mysqli_query($con,"SELECT * FROM prj_joborder_req WHERE id = '$get_ide' ");
				$ftjbe = mysqli_fetch_object($fjb); 
			?>


			<table width="100%" style='border:none;'>
			<tr>
			
			<td style="text-align:left;" width="30%"><p>Work Duration</p></td>
			<td style="text-align:left;" width="65%">

            <p><?php echo $ftjbe->work_durn; ?></p>
		
	        </td>
		    </tr>
		    </table>

		    <table width="100%" style='border:none;'>
			<tr>
			
			<td style="text-align:left;" width="30%"><p>Loading & Unloading Charges</p></td>
			<td style="text-align:left;" width="65%">

            <p><?php echo $ftjbe->load_chrg; ?></p>
		
	        </td>
		    </tr>
		    </table>
				
			
			<table width="100%">
			<tr>
			<td style="text-align:center;background-color:#d7e4bc;"><p><b>TERMS & CONDITIONS</b></p></td>
		    </tr>
			</table>
			
			<table width="100%" style='border:none;'>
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
            		$getid = $_GET['jid'];
            		$qry = mysqli_query($con,"SELECT * FROM `prj_joborder_req` WHERE id = $getid ");
            		$ftchq = mysqli_fetch_object($qry);
            		echo $ftchq->spcl_cls; 
            	?>
            </p>

	        </td>
		    </tr>
			
			</table>
			
		<table width="100%">
			<tr>
				<td style="text-align: center;width: 100%;">
					<p>
						Note :- RATE IS VARIABLE DECIDED BY PROJECT MANAGER.
					</p>
				</td>
			</tr>
		 <tr>
			<td style="text-align:center;" width="100%">
			<p><b>You will not execute any work other than mentioned in work order. No such bill will be entrained by us unless and until required approval isobtained from approving authority.</b></p>
			
			</td>
		 </tr>
	    </table>
		
		<table width="100%" >
	
		  <tr >
		  
			<td width="100%" style="padding-top:100px;">
			<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Project Incharge </b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Project Manager </b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>H.O. </b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Site Accountant </b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Supplier Acceptance </b></p>
		
			</td>
			
		 </tr>
	    </table>
		
		
		
		
	</div>
 </div>
</div>
<?php
$html = ob_get_contents();
ob_end_clean();
//echo $html;
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('JoPDF-'.date("Ymdhis").'.pdf', 'D'); 
exit;
?>
