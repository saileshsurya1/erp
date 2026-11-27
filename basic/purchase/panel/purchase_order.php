<?php 

error_reporting(E_ALL);

require_once('../../config.php');  

session_start();

?>





<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Purchase Order: Suryam Group</title>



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



        <style>

          .glyphicon{

            line-height: 0 !important;

          }

          #signs{

            margin-top: 40px;

            text-align: center;

          }

          @media print {

            #printPageButton {

              display: none;

            }

          }

        </style>

		

		 <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>



        <!-- DATETIMEPICKER CDNs -->

          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

         <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

       

          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

          <link href='https://fonts.googleapis.com/css?family=Helvetica' rel='stylesheet'>

        <!-- DATETIMEPICKER CDNs -->

        <link rel="shortcut icon" href="images/favicon.png" />



    </head>

    <body>



        <div id="wrapper" style="margin-top: 40px;">



            <!-- Navigation -->

            <!-- <nav class="navbar navbar-fixed-top" role="navigation">  -->  

               

			    <!-- <div class="navbar-header">

            <img src="../panel/images/logo.png" class="navbar-brand" style="height: 70px; width: 175px;">

          </div> -->

          <span style="float:right;">

            <!-- <a  class="btn btn-warning btn-xs" id="printPageButton" onclick="javascript:window.print();" style="font-weight: bold;">Print</a> -->

          </span>

                                     

           <!--  </nav>

 -->



            <div id="page-wrapper" style="margin-left: 0px; ">

				      <div class="row" style="margin-top: -55px;">

                

              </div>

              

        <!-- <?php	

          //$id=$_GET['id'];

          //$sql_fetch = mysqli_query($con,"SELECT x.*,y.*, x.id as mat_id FROM `prj_order` x , `prj_project` y WHERE x.id = $id AND x.project_name = y.id AND x.status='1' ");

          //$fetch = mysqli_fetch_object($sql_fetch);

        ?>	 -->		   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here --> 

                   

		<!-- <span style="float:right;">

		  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>

		</span> -->	 	

				

				

    <div class="container" style="width: 85%;">



     <table class="table table-bordered table-hover table-responsive" style="border: 1px solid black;">

        <?php

          $ide = $_GET['id'];

          $vw = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`suplr_pincode` FROM `prj_po_order` x, `prj_organisation` y,`prj_supplier` z WHERE x.`id`=$ide AND x.`supl_name`=z.`id` AND x.`org_id` = y.`id` AND x.`status`='1'");

          $fetchp = mysqli_fetch_object($vw); 

          if( $fetchp->currency == 'INR') { $currencycode = 'Rs.'; $currency1 = 'Rupees '; $currency = '';} 

          if( $fetchp->currency == 'USD') { $currencycode = '$'; $currency1 = 'US Dollar '; $currency = '(USD)';} 

          if( $fetchp->currency == 'GBP') { $currencycode = '&pound;'; $currency1 = 'Pound Sterling '; $currency = '(GBP)';}

          if( $fetchp->currency == 'CNY') { $currencycode = '&yen;'; $currency1 = 'Chinese Yuan '; $currency = '(CNY)';} 

          if( $fetchp->currency == 'EURO') { $currencycode = '&euro;'; $currency1 = 'Euro '; $currency = '(EURO)';}           

         if( $fetchp->currency == NULL) { $currencycode = 'Rs.'; $currency1 = 'Rupees '; $currency = '';}

        ?>

        <tr >

          <td colspan="10" ><center style="font-size: 25px;font-weight: 600;"><strong><b><?php echo strtoupper($fetchp->organisation); ?></b></strong></center></td>

        </tr>

        <?php $adqry = mysqli_query($con, "SELECT x.*,z.`sname`,a.`distname` FROM `pur_address` x,`prj_state` z,`prj_district` a,`prj_po_order` b,`prj_organisation` c WHERE x.`id`= b.`bill_addrss_id` AND x.`sid`=z.`id` AND c.`id` = x.`org_id` AND x.`did`=a.`id`  AND b.`id`='$ide'");

                                        $adftch = mysqli_fetch_object($adqry);?>                                      

                                           

        <tr>

          <td colspan="10"><!--<center>Regd. Office: H/O-M Shivaji, 2nd Lane Gandhi Nagar, Berhampur, Odisha, India</center><br>

          <center>Branch Office: A/24, BDA HIG DUPLEX, ANANTA VIHAR, PHASE II, POKHARIPUT - 751020</center><br>-->

          <center><?php echo $adftch->addrs_1.', '.$adftch->addrs_2.', '.$adftch->addrs_3.', '.$adftch->distname.', ('.$adftch->sname.'), PIN- '.$adftch->pin_code.', GST- '.$adftch->gst_no;?></center><br />

          <center>Email: surya.group114@gmail.com, paresh.tutu5@gmail.com, Mob: 7440012146,7440012105</center>

        </td>

        </tr>





        <tr>

          <td colspan="10">

            <center>

              <b style="font-size: 14px;">

                <?php

                  if($fetchp->po_type == 'po_order'){

                  echo "<strong><b>PURCHASE ORDER</b></strong>"; 

                } else if($fetchp->po_type == 'job_order'){

                  echo "<strong><b>JOB ORDER</b></strong>";

                }

                 else if($fetchp->po_type == 'asset_purchase_order'){

                   echo "<strong><b>ASSET PURCHASE ORDER</b></strong>";

                  }

                ?>







              </b>

            </center>

          </td>

        </tr>



        <tr >

          <td colspan="5"><b>

            <?php

              if($fetchp->po_type == 'po_order'){

                echo "PO No: ";

              }

              else if($fetchp->po_type == 'job_order'){

                  echo "JO No: ";

                }

                 else if($fetchp->po_type == 'asset_purchase_order'){

                   echo "PO No: ";

                  }

                  

            ?>

            </b><?php echo $fetchp->po_no; ?>

          </td>

          <td colspan="5"><b>Date: </b><?php  echo date('d-m-Y',strtotime($fetchp->created_on)) ?></td>

        </tr>

        <tr>

          <td colspan="10"><b>REF: </b><?php echo $fetchp->rfrnce; ?></td>

         

        </tr>

        <tr>

           <?php $nw_qry = mysqli_query($con,"SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`=".$fetchp->supl_name);



                    $new_ftch = mysqli_fetch_object($nw_qry); ?>

          <td colspan="10"><b>Supplier Name: </b><?php echo $new_ftch->supplier_name; ?></td>

        </tr>

        <tr>

          <td colspan="10">

            <b>

              Address: </b><?php echo $fetchp->supl_address; ?><br>

            <b>GST No: </b><?php echo $fetchp->supl_gst; ?><br>

            <b>Pin: </b><?php echo $fetchp->suplr_pincode; ?>

          </td>

        </tr>

        <tr>

          <td colspan="5"><b>Supplier Point of Contact: </b><?php echo $new_ftch->contact_person; ?><br>

            <b>Email: </b><?php echo $new_ftch->supplier_mail; ?></td>

            <td colspan="5"><b>Contact No.: </b><?php echo $new_ftch->supplier_contact; ?><br>

            <b>Alt. Contact No.: </b><?php echo $new_ftch->supplier_altno; ?></td>

        </tr>

        <tr>

          <td colspan="4">

            <b> Billing Details: </b>

              <p> <?php $id = $_GET['id'];

                                        $adqry = mysqli_query($con, "SELECT x.*,z.`sname`,a.`distname`,c.`organisation` FROM `pur_address` x,`prj_state` z,`prj_district` a,`prj_po_order` b,`prj_organisation` c WHERE x.`id`= b.`bill_addrss_id` AND x.`sid`=z.`id` AND c.`id` = x.`org_id` AND x.`did`=a.`id`  AND b.`id`='$id'");

                                        $adftch = mysqli_fetch_object($adqry);?>

                                        <?php echo $adftch->organisation; ?><br>

                                           State :<?php echo $adftch->sname;?> <br>

                                           District : <?php echo $adftch->distname; ?><br>

                                           <?php echo $adftch->addrs_1; ?><br>

                                           <?php echo $adftch->addrs_2; ?><br>

                                           <?php echo $adftch->addrs_3; ?><br>

                                           <?php echo $adftch->pin_code; ?><br>

                                          <b>GST No. : </b><?php echo $adftch->gst_no; ?></p>

                                        

          </td>

          <td colspan="5">

            <b>Shipping Details:</b>

              <p style="margin-top: 10px;">                                  <?php $id = $_GET['id'];

               $nw_org = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `id`=".$fetchp->ship_org_id);

 $nw_org_ft = mysqli_fetch_object($nw_org); 

                                         $orgqry = mysqli_query($con,"SELECT y.* FROM `prj_state` y WHERE  y.`id`=".$fetchp->ship_addrss_id);



                    $orgfch = mysqli_fetch_object($orgqry); echo $nw_org_ft->organisation; ?><br> State :<?php echo $orgfch->sname; ?>,



                    <?php $dstqry = mysqli_query($con,"SELECT y.* FROM `prj_district` y WHERE  y.`id`=".$fetchp->dist_id);



                    $dstfch = mysqli_fetch_object($dstqry); ?>  District :<?php echo $dstfch->distname;?><br>



                    <?php  $adsqry = mysqli_query($con,"SELECT y.* FROM `pur_address` y WHERE  y.`id`=".$fetchp->address);



                    $adsfch = mysqli_fetch_object($adsqry); echo $adsfch->addrs_1;  ?><br><?php echo $adsfch->addrs_2; ?>,<?php echo $adsfch->addrs_3; ?>,<?php echo $adsfch->pin_code; ?>

                    <br>

                                          <b>GST No.</b><?php echo $adsfch->gst_no; ?><br>

                                           <?php $snqry =mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=".$fetchp->rspn_prsn_id);



            $ftprsn_id = mysqli_fetch_object($snqry);?>

           <b>Responsible Person : </b><?php echo $ftprsn_id->fullname; ?><br>

           <b>Contact No. : </b><?php echo $fetchp->rspnbl_cntct_no; ?>, <?php echo $fetchp->rspnbl_cntct_altrnt; ?>

           </p> 

          </td>

        </tr>

<?php



function AmountInWords($amount, $currency_id)

{

   $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;

   // Check if there is any number after decimal

   $amt_hundred = null;

   $count_length = strlen($num);

   $x = 0;

   $string = array();

   $change_words = array(0 => '', 1 => 'One', 2 => 'Two',

     3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',

     7 => 'Seven', 8 => 'Eight', 9 => 'Nine',

     10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',

     13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',

     16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',

     19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',

     40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',

     70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');

    $here_digits = array('', 'Hundred','Thousand','Lakh', 'Crore');

    while( $x < $count_length ) {

      $get_divider = ($x == 2) ? 10 : 100;

      $amount = floor($num % $get_divider);

      $num = floor($num / $get_divider);

      $x += $get_divider == 10 ? 1 : 2;

      if ($amount) {

       $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;

       $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;

       $string [] = ($amount < 21) ? $change_words[$amount].' '. $here_digits[$counter]. $add_plural.' 

       '.$amt_hundred:$change_words[floor($amount / 10) * 10].' '.$change_words[$amount % 10]. ' 

       '.$here_digits[$counter].$add_plural.' '.$amt_hundred;

        }

   else $string[] = null;

   }

   $implode_to_Rupees = implode('', array_reverse($string));

   $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 

   " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';

   return ($implode_to_Rupees ?$currency_id. '' . $implode_to_Rupees : '') . $get_paise;

}



 ?>

        <tr>

          <td><center><b>Sl. No</b></center></td>

          <td><center><b>Description</b></center></td>

          <td><center><b>HSN</b></center></td>

          <td><center><b>Qty</b></center></td>

          <td><center><b>UOM</b></center></td>

          <td><center><b>Rate</b></center></td>

          <td><center><b>Amount</b></center></td>

          <td><center><b>GST</b></center></td>

          <td><center><b>Total Amount</b></center></td>

        </tr>



        <?php

          $i=1;

          $unq_id = $fetchp->unique_id;

          $ftch_mat = mysqli_query($con,"SELECT y.*,z.`material_name`,y.`matid` FROM `prj_quotation_material` y, `prj_material` z WHERE y.`unique_id` = $unq_id AND y.`matid` = z.`id` AND y.`status`='1' ");

          while($fetchmat = mysqli_fetch_object($ftch_mat)){

        ?>

      

        <tr>

          <td><?php echo $i; ?></td>

          <td><?php echo $fetchmat->material_name; ?><br><?php echo $fetchmat->description; ?></td>

          <td><?php echo $fetchmat->hsn_code; ?></td>

          <td><?php echo $fetchmat->qty; ?></td>

          <td><?php echo $fetchmat->uom; ?></td>

          <td><?php echo $currencycode. ' ' .$fetchmat->rate. ' ' .$currency; ?></td>

          <td style="text-align: right;"><?php echo $currencycode. ' ' .$fetchmat->amount. ' ' .$currency; ?></td>

          <td><?php echo $fetchmat->gst_rate; ?></td>

             <td><?php echo $currencycode. ' ' .round($fetchmat->total_amount, 2). ' ' .$currency; ?></td>

        </tr>



      <?php $i++; } ?>

	  <tr>

        <td colspan="5"><b>TCS Charges@<?php echo $fetchp->tcs_rate;?></b></td>

       <td></td>

       <?php $result = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' AND `id` = ".$fetchp->tcs_type);

       $fetch=mysqli_fetch_object($result);

       ?>

        <td><?php echo $fetch->subtypenm; ?></td> 

		<td></td>		

        <td><?php echo $currencycode. ' ' .$fetchp->tcs_total. ' ' .$currency; ?></td>

      </tr>

	  

      <tr>

        <td colspan="5"><b>Transportation Charges</b></td>

       

        <td><?php echo $currencycode. ' ' .$fetchp->transport_rate. ' ' .$currency; ?></td>

        <td><?php echo $currencycode. ' ' .$fetchp->transport_amount. ' ' .$currency; ?></td>

        <td><?php echo $fetchp->transport_gst_rate.' %'; ?></td>

        <td><?php echo $currencycode. ' ' .$fetchp->transport_total. ' ' .$currency; ?></td>

      </tr>



      <tr>

        <td colspan="5"><b>Inspection Charges</b></td>

        

        <td><?php echo $currencycode. ' ' .$fetchp->inspection_rate. ' ' .$currency; ?></td>

        <td><?php echo $currencycode. ' ' .$fetchp->inspection_amount. ' ' .$currency; ?></td>

        <td><?php echo $fetchp->inspection_gst_rate.' %'; ?></td>

        <td><?php echo $currencycode. ' ' .$fetchp->inspection_total. ' ' .$currency; ?></td>

      </tr>



      <tr>

        <td colspan="5"><b>Warranty: </b><?php echo $fetchp->warranty.' Years'; ?></td>

        <td colspan="3"><b>Subtotal</b></td>

        <td><?php echo $currencycode. ' ' .$fetchp->total_sum_all. ' ' .$currency;?></td>

      </tr>

      <tr>

        <td colspan="10">

          <b>

            Payment Terms:

          </b>



        </td>



      </tr>

      <tr>

        

        <td colspan="3">

         <?php  $ftch_term = mysqli_query($con,"SELECT * FROM  `pur_po_terms`  WHERE `unique_id` = ".$fetchp->unique_id);

    $fetcht = mysqli_fetch_object($ftch_term); ?>

            <b>Lc: </b><?php echo $fetcht->lc; ?>

          

        </td>

        <?php if($fetcht->lc == 'Yes') {?>

        <td colspan="3">

          <b>LC Amount: </b><?php echo $currencycode. ' ' .$fetcht->lc_amnt. ' ' .$currency; ?>

        </td>

         <td colspan="4">

          <b>LC Days: </b><?php echo $fetcht->lc_days; ?>

        </td>
</tr><tr>
        <td colspan="3">

        

            <b>Cheque Amount: </b><?php echo $currencycode. ' ' .$fetcht->chque_amnt. ' ' .$currency; ?>

          

        </td>

        <td colspan="6">

          <b>Cheque Days: </b><?php echo $fetcht->chque_days; ?>

        </td>



      </tr>



                  <tr>

        

        <td colspan="3">

        

            <b>Credit Amount: </b><?php echo $currencycode. ' ' .$fetcht->crdt_amnt. ' ' .$currency; ?>

          

        </td>

        <td colspan="6">

          <b>Credit Days: </b><?php echo $fetcht->crdt_days; ?>

        </td>

          

  

      </tr>

       <tr>

        

        <td colspan="3">

        

            <b>Advance Amount: </b><?php echo $currencycode. ' ' .$fetcht->advnc_amt. ' ' .$currency; ?>

          

        </td>

        <td colspan="3">

          <b>Interim Amount: </b><?php echo $currencycode. ' ' .$fetcht->intrm_amt. ' ' .$currency; ?>

        </td>

         <td colspan="4">

          <b>Final Amount: </b><?php echo $currencycode. ' ' .$fetcht->final_amt. ' ' .$currency; ?>

        </td>

  

      </tr>

        <?php } else {?>

            <td colspan="3">

        

            <b>Cheque Amount: </b><?php echo $currencycode. ' ' .$fetcht->chque_amnt. ' ' .$currency; ?>

          

        </td>

        <td colspan="4">

          <b>Cheque Days: </b><?php echo $fetcht->chque_days; ?>

        </td>

      </tr>



                  <tr>

        

        <td colspan="3">

        

            <b>Credit Amount: </b><?php echo $currencycode. ' ' .$fetcht->crdt_amnt. ' ' .$currency; ?>

          

        </td>

        <td colspan="3">

          <b>Credit Days: </b><?php echo $fetcht->crdt_days; ?>

        </td>

          <td colspan="4">

          

        </td>

  

      </tr>

       <tr>

        

        <td colspan="3">

        

            <b>Advance Amount: </b><?php echo $currencycode. ' ' .$fetcht->advnc_amt. ' ' .$currency; ?>

          

        </td>

        <td colspan="3">

          <b>Interim Amount: </b><?php echo $currencycode. ' ' .$fetcht->intrm_amt. ' ' .$currency; ?>

        </td>

         <td colspan="4">

          <b>Final Amount: </b><?php echo $currencycode. ' ' .$fetcht->final_amt. ' ' .$currency; ?>

        </td>

  

      </tr>

<?php } ?>

      <tr>

        <td colspan="10"><b>Other Terms: </b><?php echo $fetchp->other_terms ?></td>

      

    

      </tr>

      <tr>

        <td colspan="10"><b>Expected Delivery Date: </b><?php echo $fetchp->delivery_schedule; ?></td>

       

       

      </tr>



      <tr>

        <td colspan="6"><b>Amount In Words: </b><span  class="word_amnt" id="word_amnt"> </span><?php echo AmountInWords(round($fetchp->total_sum_all), $currency1); ?> Only</td>

        <td colspan="2"><b>Total</b></td>

        <td><?php echo '<b>'.$currencycode. '</b> ' .round($fetchp->total_sum_all). ' ' .$currency; ?></td>

      </tr>



      <tr>

        <td colspan="10">

          

            <p><b><u>Terms and Conditions :</u></b></p>

          

            

 - Suppliers Invoice indicating, description and specification of the goods, quantity, unit price, total value, date of delivery should strictly match with our order.<br>

 

 - Management reserves the right to inspect the Goods on or after the Delivery Date & Delivery Location. , at its sole discretion and may reject all or any portion of the Goods if detected defective or not conforming to the standard.<br>



 - The price of any item mentioned in this order should not exceed the PO price.<br>



 

 - Suppliers Invoice indicating, description and specification of the goods, quantity, unit price,total value, date of delivery.<br>

 

 - Material is subject to acceptance of the end client, incase rejected the same will be replaced by supplier at his cost.<br>

 

 - Please notify us immediately if you are unable to deliver as specified. All transit risk/Insurance is covered by supplier.<br>

 

 - Delay of delivery from the date of commencement without any prior intimation may lead to cancel P.O and charged interest @1% per month.<br>

 

 - Material should be as per specification mentioned in our Purchase Order pledge to the supplier.<br>

 

 - Our reserves the right to inspect the Goods on or after the Delivery Date & Delivery Location.,at its sole option, may reject all or any portion of the Goods if it determines the Goods are defective or nonconforming. If it requires replacement of the Goods.<br>



 

 - Unless otherwise specified in the Order, risk of loss of the Goods remains with Seller and title will not pass to Buyer until the Goods are delivered to and accepted by us at the Delivery Location.<br>



 

 - If Seller fails to deliver the Goods or Services in full, on the Delivery Date, we may terminate the Order immediately and Seller shall indemnify to us against any losses,damages, and reasonable costs and expenses attributable to Sellers failure to deliver.<br>



 

 - Material text Report/Warranty Certificate/Inspection Report will be submitted with each supply.<br>

 

 - Manufacturer’s warranty certificate should be with dispatched material.<br>

 

 - Please mention purchase order reference no. on your invoice / bills / challan.<br>

 

 - All statutory deductions will be applicable.<br>

 

 - Any sort of dispute, subject to Bhubaneswar, Odisha Jurisdiction only.<br>

 

        </td>

      </tr>



      <tr>

        <td colspan="2"><p id="signs">Purchase Officer</p></td>

        <td colspan="2"><p id="signs">Purchase Manager</p></td>

        <td colspan="2"><p id="signs">Finance Manager</p></td>

       <?php  if($fetchp->org_id == '1'){ ?>

        <td colspan="2"><p id="signs">Managing Partner</p></td>

        <?php }else { ?>

           <td colspan="2"><p id="signs">Managing Director</p></td>

         <?php }?>

        <td colspan="2"><p id="signs">Supplier Acceptance</p></td>

      </tr>



      </table>               

    </div>

        

          </div>

        </div>

							

				 <!-- //Body Ends Here -->    	

                </div>

                <!-- /.row -->

            </div>

            <!-- /#page-wrapper -->

            <!-- Footer Section -->

        

            <!-- //End Footer Section -->

        </div>

        <!-- /#wrapper -->



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



       

    </body>

</html>

