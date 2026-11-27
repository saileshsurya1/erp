<?php 
   require_once('../auth.php');
   require_once('../config.php'); 
   include "dbFunctions.php";
   $db = new Dbfunctions($con);
   
   $debid = $_REQUEST['debid'];
   $srch_head = $db->shownamefromidAlt("user_type","debit_notes","id=$debid");
   //$srch_head = $_REQUEST['srch_head'];
   if($srch_head==1)$usertype_name="Supplier";
   else if($srch_head==2)$usertype_name="Vendor";
   else if($srch_head==3)$usertype_name="Transporter";
   $creditqry=$db->getRecordsfromDatabase("*","debit_note_items","debitnote_id=$debid","id ASC","");
   $crednoteqry=$db->getRecordsfromDatabase("*","debit_notes","id=$debid AND user_type=$srch_head","","");
   $credcnt=$creditqry->num_rows;
   
   if($credcnt>0){
   	while($crenoterec=$crednoteqry->fetch_assoc()){
   		$cn_no=$crenoterec['cn_no'];
         $dn_type=$crenoterec['dn_type'];
         if($dn_type==1)$dbtpe="Quantity Return";
         else if($dn_type==2)$dbtpe="Rate difference";
         else if($dn_type==3)$dbtpe="Cash Discount";
         $inv_id=$crenoterec['inv_id'];
   		$cust_id=$crenoterec['user_id'];
   		$prj_id=$crenoterec['prj_id'];
   		$sub_prj_id=$crenoterec['sub_prj_id'];
   		$creditnote_no=$crenoterec['debit_note_no'];
   		if($creditnote_no=="")$cnno="XXXXXXXXXXXX";
   		else $cnno=$creditnote_no;
   		$total_amt=$crenoterec['total_amt'];
   		$total_amt_frmt=number_format((float)$total_amt, 2, '.', '');
   		$narration=$crenoterec['narration'];
   		$narr2=$crenoterec['narr2'];
   		$narr3=$crenoterec['narr3'];
   		$return_date=$crenoterec['return_date'];
   		$to_org_id=$crenoterec['org_id'];
   		$head_id=$crenoterec['user_type'];
   		$status=$crenoterec['status'];
   		$created_by=$crenoterec['created_by'];
   		$ini_app_by=$crenoterec['ini_app_by'];
   		$ini_app_dt=$crenoterec['ini_app_dt'];
   		$format_ini_app_dt=date("d M Y",strtotime($ini_app_dt));
   		$ini_app_byname=$db->shownamefromidAlt("fullname","mstr_emp","id=$ini_app_by");
   		$format_return_date=date("d M Y",strtotime($return_date));
   		$approved_by=$crenoterec['approved_by'];
   		$updated=$crenoterec['updated'];
   		$format_updated=date("d M Y",strtotime($updated));
   		$approved_byname=$db->shownamefromidAlt("fullname","mstr_emp","id=$approved_by");
   		if($status==1){
   			$stname="Finally Approved by ".$approved_byname." on ".$format_updated;
   			$ststyle="success";
   		}else if($status==2){
   			$stname="Initially Approved by ".$ini_app_byname." on ".$format_ini_app_dt;
   			$ststyle="success";
   		}else if($status==-1){
   			$stname="! Pending";
   			$ststyle="warning";    			
   		}else{
   			if($approved_by!='')$stname="! Cancelled by ".$approved_byname." on ".$format_updated;
   			else $stname="! Cancelled by ".$ini_app_byname." on ".$format_ini_app_dt;
   			$ststyle="danger";
   		}
   
   		//==============
   			if($srch_head==1){
   				$compdtlqry2=$db->getRecordsfromDatabase("supplier_name,supplier_address,sup_tin_no,bilstate","prj_supplier","id=$cust_id","","");
       			while($compdtlrec2=$compdtlqry2->fetch_assoc()){
       				$user_sid=$compdtlrec2['bilstate'];
       				$user_name=$compdtlrec2['supplier_name'];
       				$user_address=$compdtlrec2['supplier_address'];
       				$gstin=$compdtlrec2['sup_tin_no'];
       			}
   				$invoice_no=$db->shownamefromidAlt("challan_no","fin_inv_proc_supplier","id=$inv_id");
   				$po_no=$db->shownamefromidAlt("po_no","fin_inv_proc_supplier","id=$inv_id");
   				$billstate=$db->shownamefromidAlt("sid","pur_address","id IN(SELECT bill_addrss_id FROM prj_po_order WHERE po_no = '$po_no')");
   				//$billstate=$db->shownamefromidAlt("billstate","fin_voucher","id=$inv_id");
   			}
   			else if($srch_head==2){
   				$compdtlqry2=$db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no,bilstate","prj_vendor","id=$cust_id","","");
       			while($compdtlrec2=$compdtlqry2->fetch_assoc()){
       				$user_sid=$compdtlrec2['bilstate'];
       				$user_name=$compdtlrec2['vendor_name'];
       				$user_address=$compdtlrec2['vendor_address'];
       				$gstin=$compdtlrec2['tin_no'];
       			}
   				$invoice_no=$db->shownamefromidAlt("invno","fin_voucher","id=$inv_id");
   				$billstate=$db->shownamefromidAlt("billstate","fin_voucher","id=$inv_id");
   			}
   			else if($srch_head==3){
   				$compdtlqry2=$db->getRecordsfromDatabase("transport_name,transport_address,gstin,bilstate","prj_transport","id=$cust_id","","");
       			while($compdtlrec2=$compdtlqry2->fetch_assoc()){
       				$user_sid=$compdtlrec2['bilstate'];
       				$user_name=$compdtlrec2['transport_name'];
       				$user_address=$compdtlrec2['transport_address'];
       				$gstin=$compdtlrec2['gstin'];
       			}
   				$invoice_no=$db->shownamefromidAlt("invno","transport_entry","id=$inv_id");
   				$billstate=$db->shownamefromidAlt("billstate","transport_entry","id=$inv_id");
   				//$prjname=$db->shownamefromidAlt("pname","prj_project","id=$prj_id");
   				//$prjname=ucwords(strtolower($prjname));
   				$subprjname=$db->shownamefromidAlt("spname","prj_subproject","id=$sub_prj_id");
   				$subprjname=ucwords(strtolower($subprjname));
   			}
   
   			$compdtlqry=$db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no","pur_address","sid=$billstate AND org_id=$to_org_id AND addrss_type='Billing Address' AND status='1'","","");
   			$orgadd=array();
   			while($compdtlrec=$compdtlqry->fetch_assoc()){
   				$sid=$compdtlrec['sid'];
   				$gst_no=$compdtlrec['gst_no'];
   				$orgadd[]=$compdtlrec['addrs_1'];
   				$orgadd[]=$compdtlrec['addrs_2'];
   				$orgadd[]=$compdtlrec['addrs_3'];
   			}
   			$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
   			$orgadd=array_filter($orgadd);
   			$orgaddress=implode(',', $orgadd);    			
   
   			$fullname=$db->shownamefromidAlt("fullname","mstr_emp","id=$created_by");
   			$user_state=$db->shownamefromidAlt("sname","prj_state","id=$user_sid");
   			$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
   		//==============
   		
   	}
   } ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Debit Note : Suryam Group</title>
      <link href="../css/bootstrap.min.css" rel="stylesheet">
         <link href="../css/metisMenu.min.css" rel="stylesheet">
         <link href="../css/timeline.css" rel="stylesheet">
         <link href="../css/startmin.css" rel="stylesheet">
         <link href="../css/morris.css" rel="stylesheet">
         <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <link rel="shortcut icon" href="images/favicon.png" />
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap.min.css">
      <!-- <script src="../js/jquery.min.js"></script> -->
      <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
      <script src="../js/bootstrap.min.js"></script>
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <script src="../js/clock.js" type="text/javascript"></script>
      <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
      <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap.min.js"></script>
      <!-- date picker -->
      <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
      <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
      <!-- date picker -->
    
      <style type="text/css">
         td{
            font-weight: normal;
         }
         .alright{
            text-align: right !important;
         }
      </style>
      <script>
         $(document).ready(function() { 
           startclock ();
         });
         if ( window.history.replaceState ) {
             window.history.replaceState( null, null, window.location.href );
         }
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php');  ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row py-2">
                    <div class="col-lg-8">
                        <h4><b>Debit Note (<?=$dbtpe?>)</b></h4>
                    </div>
                    <div class="col-lg-4">
                     <div class="buttons-group float-right">
                    <?php if(isset($_POST['srcpage']) && $_POST['srcpage']=="pendappr"){ ?>
                           <button type="submit" class="btn btn-primary m-1" onclick="history.back()">Back</button>
                   <?php }else{ ?>
                     <a class="btn btn-primary m-1" href="add_debit_note.php" role="button">Add Debit Note</a>

                        <a class="btn btn-primary m-1" href="debit_notes.php" role="button">Debit Note List</a>
                   <?php } ?>
                       </div>
                   </div>
                </div>
               <!-- Debit note details -->
               <style type='text/css'>
                  .addrs{width: 30%;word-wrap: break-word;vertical-align: top;}
               </style>
               <div class="row">
                     <div class="col-md-12">
                        <!-- <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
                           <strong><?=$stname?></strong>
                        </div> -->
                        <div class="float-right mb-2">
                        <div class="d-inline-block">
                            <form method="POST" action="pdfdownload2.php">
                              <input type="hidden" name="action" value="vDbnDtl">
                              <input type="hidden" name="usrtype" value="<?=$srch_head?>">
                              <input type="hidden" name="debid" value="<?=$debid?>">
                              <input type="hidden" name="dn_type" value="<?=$dn_type?>">
                              <input type="hidden" name="inv_id" value="<?=$inv_id?>">
                              <button type="submit" class="btn btn-default" style="font-weight:600">PDF Download</button>
                           </form>
                        </div>
                        <div class="d-inline-block">
                           <form method="POST" action="excelexport.php">
                              <input type="hidden" name="action" value="vDbnDtl">
                              <input type="hidden" name="usrtype" value="<?=$srch_head?>">
                              <input type="hidden" name="debid" value="<?=$debid?>">
                              <input type="hidden" name="dn_type" value="<?=$dn_type?>">
                              <input type="hidden" name="inv_id" value="<?=$inv_id?>">
                              <button type="submit" class="btn btn-default" style="font-weight:600">Export to Excel</button>
                           </form>
                        </div>
                        <div class="d-inline-block">
                           <button onclick="printit()" class="btn btn-default" style="font-weight:600">Print</button>
                        </div>
                     </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="panel panel-success" id="divtoprint">
                        <!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
                        <div class="panel-body p-2">
                           <div class="table-responsive">
                           <table class="table table-bordered" style="margin-bottom:2px; width:100%;">
                              <thead>
                                 <tr>
                                    <td colspan="3"><strong>Debit Note (<?=$dbtpe?>)</strong></td>
                                 </tr>
                              </thead>
                              <tbody>
                                 <tr>
                                    <td class="addrs">
                                       <strong>Debit Note No : </strong><?=$cnno?><br>
                                       <strong>Credit Note No : </strong><?=$cn_no?><br>
                                       <strong>Debit Note Date : </strong><?=$format_return_date?><br>
                                       <strong>Invoice No : </strong><?=$invoice_no?><br>
                                       <!-- <strong>Challan No : </strong><?=$challan_no?><br> -->
                                       <strong>Entered By : </strong><?=$fullname?><br>
                                       <!-- <strong>Project : </strong><?=$prjname?><br> -->
                                       <?php if($srch_head==3){ ?><strong>Sub Project : </strong><?=$subprjname?><?php } ?>
                                    </td>
                                    <td class="addrs">
                                       <strong>Organisation</strong><br>
                                       <?=$organisation?><br>
                                       <?=$orgaddress?><br>
                                       <!-- <?=$orgstatename?><br> -->
                                       <strong>GST No : </strong><?=$gst_no?>
                                    </td>
                                    <td>
                                       <strong><?=$usertype_name?></strong><br>
                                       <?=$user_name?><br>
                                       <?=$user_address?><br>
                                       <!-- <?=$user_state?><br> -->
                                       <strong>GST No : </strong><?=$gstin?>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-bordered" style="width:100%;">
                              <thead>
                                 <tr class="success">
                                    <?php if($dn_type==3){ ?>
                                       <th align="center">Particulars</th>
                                       <th align="center">HSN</th>
                                    <?php }else{ ?>
                                       <th align="center">S/N</th>
                                       <?php if($srch_head==1){ ?>
                                       <th align="center">Particulars</th>
                                       <th align="center">HSN</th>
                                       <th align="center">UOM</th>
                                       <?php }else if($srch_head==2){ ?>
                                       <th align="center">Sub Project</th>
                                       <th align="center">B.M.</th>
                                       <?php }else if($srch_head==3){ ?>
                                       <th align="center">Transporting</th>
                                       <th align="center">HSN</th>
                                       <?php } ?>
                                       <?php if($dn_type==1){ ?>
                                          <th class="alright">Quantity Returned</th>
                                          <th class="alright">Rate per Quantity</th>
                                       <?php }else if($dn_type==2){ ?>
                                          <th class="alright">Quantity</th>
                                          <th class="alright">Rate Difference</th>
                                       <?php }
                                    } ?>

                                    <th class="alright">Taxable Value</th>
                                    <th class="alright">IGST</th>
                                    <th class="alright">CGST</th>
                                    <th class="alright">SGST</th>
                                    <th class="alright">Amount</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                 $sl = 0;
                                 $tot_qnt=0;
                                 
                                 if($credcnt>0){
                                 	$tot_taxable=0;
                                 	$tot_igst=0;
                                 	$tot_cgst=0;
                                 	$tot_sgst=0;
                                 	while($creditrec=$creditqry->fetch_assoc()){
                                 		$id=$creditrec['id'];
                                 		$creditnote_id=$creditrec['debitnote_id'];
                                 		$mat_id=$creditrec['mat_id'];

                                       if($dn_type==3){
                                          $colsppn=7;
                                          $model_name=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$mat_id");
                                          $hsn=$creditrec['hsn'];
                                       }else{
                                          if($srch_head==1){
                                             $colsppn=11;
                                             $model_name=$db->shownamefromidAlt("descp","fin_inv_proc_meterial","id=$mat_id");
                                             $uom=$creditrec['uom']; 
                                          }
                                          else if($srch_head==2){
                                             $colsppn=10;
                                             if($dn_type==3)$colsppn-=4;
                                             $sub_mat_id=$creditrec['sub_mat_id'];
                                             $model_name=$db->shownamefromidAlt("spname","prj_subproject","id=$mat_id");
                                             $sub_model_name=$db->shownamefromidAlt("sub_bms","prj_sub_bms","id=$sub_mat_id");
                                          }
                                          else if($srch_head==3){
                                             $colsppn=10;
                                             if($dn_type==3)$colsppn-=5;
                                             $model_name=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$mat_id");
                                             $hsn=$creditrec['hsn'];
                                          }

                                          if($dn_type==1){
                                             $ret_qty=$creditrec['ret_qty'];
                                             $rate_per_qty=$creditrec['rate_per_qty'];
                                          }else if($dn_type==2){
                                             $qty=$creditrec['qty'];
                                             $rt_diff=$creditrec['rt_diff'];
                                          }
                                       }
                                    		
                                 		$model_name=ucwords(strtolower($model_name));
                                 		$tot_taxable+=$ret_qty_amt=$creditrec['ret_qty_amt'];
                                 		$igst=$creditrec['igst'];
                                 		if($igst>0){
                                 			$igst_amnt=($igst/100)*$ret_qty_amt;
                                 			$tot_igst+=$igst_amnt=number_format((float)$igst_amnt, 2, '.', '');
                                 		}else $igst_amnt='0.00';
                                 		$cgst=$creditrec['cgst'];
                                 		if($cgst>0){
                                 			$cgst_amnt=($cgst/100)*$ret_qty_amt;
                                 			$tot_cgst+=$cgst_amnt=number_format((float)$cgst_amnt, 2, '.', '');
                                 		}else $cgst_amnt='0.00';
                                 		$sgst=$creditrec['sgst'];
                                 		if($sgst>0){
                                 			$sgst_amnt=($sgst/100)*$ret_qty_amt;
                                 			$tot_sgst+=$sgst_amnt=number_format((float)$sgst_amnt, 2, '.', '');
                                 		}else $sgst_amnt='0.00';
                                 		$total=$creditrec['total'];
                                 		$tot_qnt+=$total;
                                 		$sl++;
                                 		?>
                                       <tr>
                                          <?php if($dn_type==3){ ?>
                                             <td><?=$model_name?></td>
                                             <td><?=$hsn?></td>
                                          <?php }else{ ?>
                                             <td><?=$sl?></td>
                                             <td><?=$model_name?></td>
                                             <?php if($srch_head==2){ ?>
                                             <td><?=$sub_model_name?></td>
                                             <?php }else if($srch_head==1 || $srch_head==3){ ?>
                                             <td><?=$hsn?></td>
                                             <?php }if($srch_head==1){ ?>
                                             <td><?=$uom?></td>
                                             <?php }
                                             if($dn_type==1){ ?>
                                                <td class="alright"><?=$ret_qty?></td>
                                                <td class="alright">&#8377;<?=$rate_per_qty?></td>
                                             <?php }else if($dn_type==2){ ?>
                                                <td class="alright"><?=$qty?></td>
                                                <td class="alright">&#8377;<?=$rt_diff?></td>
                                             <?php }
                                          } ?>

                                          <td class="alright">&#8377;<?=$ret_qty_amt?></td>
                                          <td class="alright">
                                             &#8377;<?php if($igst>0)echo $igst_amnt."<br>@".(int)$igst."%";
                                                else echo $igst; ?>
                                          </td>
                                          <td class="alright">
                                             &#8377;<?php if($cgst>0)echo $cgst_amnt."<br>@".(int)$cgst."%";
                                                else echo $cgst; ?>
                                          </td>
                                          <td class="alright">
                                             &#8377;<?php if($sgst>0)echo $sgst_amnt."<br>@".(int)$sgst."%";
                                                else echo $sgst; ?>
                                          </td>
                                          <td class="alright">&#8377;<?=$total?></td>
                                       </tr>
                                    <?php }
                                    $tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
                                    $tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
                                    $tot_igst=number_format((float)$tot_igst, 2, '.', '');
                                    $tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
                                    $tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
                                    $tot_qnt_frmt=number_format((float)$tot_qnt, 2, '.', '');
                                    $tot_gst=number_format((float)$tot_gst, 2, '.', '');
                                    ?>
                                    <tr>
                                       <td colspan="<?=$colsppn-5?>" class="alright"><strong>Total</strong></td>
                                       <td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
                                       <td class="alright"><strong>&#8377;<?=$tot_igst?></strong></td>
                                       <td class="alright"><strong>&#8377;<?=$tot_cgst?></strong></td>
                                       <td class="alright"><strong>&#8377;<?=$tot_sgst?></strong></td>
                                       <td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
                                    </tr>
                                    <tr>
                                       <td colspan="<?=$colsppn-1?>" class="alright"><strong>Total Taxable</strong></td>
                                       <td class="alright"><strong>&#8377;<?=$tot_taxable?></strong></td>
                                    </tr>
                                    <tr>
                                       <td colspan="<?=$colsppn-1?>" class="alright"><strong>Total GST</strong></td>
                                       <td class="alright"><strong>&#8377;<?=$tot_gst?></strong></td>
                                    </tr>
                                    <tr>
                                       <td colspan="<?=$colsppn-1?>" class="alright"><strong>Total Amount</strong></td>
                                       <td class="alright"><strong>&#8377;<?=$tot_qnt_frmt?></strong></td>
                                    </tr>
                                    <tr>
                                       <td colspan="<?=$colsppn?>"><strong>Narration : </strong><?=$narration?></td>
                                    </tr>
                                    <?php if($status==1){ ?>
                                       <tr>
                                          <td colspan="<?=$colsppn?>"><strong>Narration 2 : </strong><?=$narr2?></td>
                                       </tr>
                                       <tr>
                                          <td colspan="<?=$colsppn?>"><strong>Narration 3 : </strong><?=$narr3?></td>
                                       </tr>
                                       <tr>
                                          <td colspan="<?=$colsppn?>">
                                             <div class="alert alert-warning" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                                <strong>Initially Approved by <?=$ini_app_byname?> on <?=$format_ini_app_dt?></strong>
                                             </div>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td colspan="<?=$colsppn?>">
                                             <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                                <strong><?=$stname?></strong>
                                             </div>
                                          </td>
                                       </tr>
                                    <?php }
                                    else if($status==2){ ?>
                                       <tr>
                                          <td colspan="<?=$colsppn?>"><strong>Narration 2 : </strong><?=$narr2?></td>
                                       </tr>
                                       <tr>
                                          <td colspan="<?=$colsppn?>">
                                             <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                                <strong><?=$stname?></strong>
                                             </div>
                                          </td>
                                       </tr>
                                    <?php }
                                    else if($status==3){ 
                                    	if($approved_by!=''){ ?>
                                          <tr>
                                             <td colspan="<?=$colsppn?>"><strong>Narration 2 : </strong><?=$narr2?></td>
                                          </tr>
                                          <tr>
                                             <td colspan="<?=$colsppn?>"><strong>Narration 3 : </strong><?=$narr3?></td>
                                          </tr>
                                          <tr>
                                             <td colspan="<?=$colsppn?>">
                                                <div class="alert alert-warning" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                                   <strong>Initially Approved by <?=$ini_app_byname?> on <?=$format_ini_app_dt?></strong>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="<?=$colsppn?>">
                                                <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                                   <strong><?=$stname?></strong>
                                                </div>
                                             </td>
                                          </tr>
                                       <?php }else{ ?>
                                          <tr>
                                             <td colspan="<?=$colsppn?>"><strong>Narration 2 : </strong><?=$narr2?></td>
                                          </tr>
                                          <tr>
                                             <td colspan="<?=$colsppn?>">
                                                <div class="alert alert-<?=$ststyle?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                                   <strong><?=$stname?></strong>
                                                </div>
                                             </td>
                                          </tr>
                                       <?php }
                                    } ?>
                                    <?php if($status==-1 && $_SESSION['ERP_SESS_ID']==541){ //Manoj ojha ?>
                                       <tr class="noprint">
                                          <td colspan="<?=$colsppn?>">
                                             <form name="apprform" method="POST">
                                                <div class="form-group">
                                                   <label for="narr2">Narration 2</label>
                                                   <textarea name="narr2" id="narr2" class="form-control"></textarea>
                                                </div>
                                                <div class="form-group" style="padding:0px;">
                                                   <div class="col-md-8">
                                                      <div id="errordiv" style="display:none;">
                                                         <strong style="color:red;font-size: 12px;" id="errormsg"></strong>
                                                      </div>
                                                   </div>
                                                   <div class="col-md-2" align="right" style="padding: 0px;">
                                                      <input type="button" class="btn btn-danger" style="font-weight:600;" name="cnclDN" value="Cancel" onclick="approveDebitnote(<?=$debid?>,<?=$srch_head?>,<?=$status?>,3)">
                                                   </div>
                                                   <div class="col-md-2" align="right" style="padding: 0px;">
                                                      <input type="button" class="btn btn-success" style="font-weight:600;" name="approveDN" value="Initial Approve" onclick="approveDebitnote(<?=$debid?>,<?=$srch_head?>,<?=$status?>,2)">
                                                   </div>
                                                </div>
                                             </form>
                                          </td>
                                       </tr>
                                    <?php }
                                    else if($status==2 && $_SESSION['ERP_SESS_ID']==18){ //sisirkumar ?>
                                       <tr class="noprint">
                                          <td colspan="<?=$colsppn?>">
                                             <form name="apprform" method="POST">
                                                <div class="form-group">
                                                   <label for="narr2">Narration 3</label>
                                                   <textarea name="narr3" id="narr3" class="form-control"></textarea>
                                                </div>
                                                <div class="form-group" style="padding:0px;">
                                                   <div class="col-md-8">
                                                      <div id="errordiv" style="display:none;">
                                                         <strong style="color:red;font-size: 12px;" id="errormsg"></strong>
                                                      </div>
                                                   </div>
                                                   <div class="col-md-2" align="right" style="padding: 0px;">
                                                      <input type="button" class="btn btn-danger" style="font-weight:600;" name="cnclDN" value="Cancel" onclick="approveDebitnote(<?=$debid?>,<?=$srch_head?>,<?=$status?>,3)">
                                                   </div>
                                                   <div class="col-md-2" align="right" style="padding: 0px;">
                                                      <input type="button" class="btn btn-success" style="font-weight:600;" name="approveDN" value="Final Approve" onclick="approveDebitnote(<?=$debid?>,<?=$srch_head?>,<?=$status?>,1)">
                                                   </div>
                                                </div>
                                             </form>
                                          </td>
                                       </tr>
                                    <?php }
                                 }else{ ?>
                                    <tr>
                                       <td colspan="<?=$colsppn?>" align="center">
                                          <strong style="color:red;">! No Record Found</strong>
                                       </td>
                                    </tr>
                                 <?php } ?>
                              </tbody>
                           </table>
                           </div>
                        </div>
                     </div>
                </div>
               <!-- Debit note details -->
            </section>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>

      <script src="../js/metisMenu.min.js"></script>
         <script src="../js/startmin.js"></script>
      <script type="text/javascript">
         function printit(){
         	var divToPrint=document.getElementById('divtoprint');
         	var newWin=window.open('','Print-Window');
         	newWin.document.open();
         	newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;} .addrs{width: 30%;word-wrap: break-word;vertical-align: top;}</style><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>');
         	newWin.document.close();
         	setTimeout(function(){newWin.close();},10);
         }
         
         function approveDebitnote(debid,srch_head,custs,sts){
         	var narr='';
         	if(custs==-1)narr=$("#narr2").val();
         	else if(custs==2)narr=$("#narr3").val();
         	var ststxt='';
         	if(custs==-1 && narr==""){
         		$("#errormsg").html("! Narration 2 Required");
         		$("#errordiv").show();
         		$("#narr2").focus();
         		return false;
         	}else if(custs==2 && narr==""){
         		$("#errormsg").html("! Narration 3 Required");
         		$("#errordiv").show();
         		$("#narr3").focus();
         		return false;
         	}else{
         		$("#errormsg").html("");
         		$("#errordiv").hide();
         		if(sts==2)ststxt="Initially Approve";
         		else if(sts==1)ststxt="Finally Approve";
         		else if(sts==3)ststxt="Cancel";
         		var isconfirm=confirm("Are you sure to "+ststxt+" the Debit Note ?");
         		if(isconfirm==true){
         			$.ajax({
         				url: "util2.php",
         				type: "POST",
         				data: {action : "DbnApproval",debid:debid,srch_head:srch_head,narr:narr,custs:custs,sts:sts},
         				success: function(res){
         				    //$(".modal-body").html(res);
         				    //$('#myModal').modal('toggle');
         				    location.reload();
         				    document.location = 'debit_notes.php';
         				}
         			});
         		}	
         	}			
         }
      </script>
   </body>
</html>