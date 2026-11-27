<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
require_once('mpdf/mpdf.php');


 $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    <h3>PROFORMA INVOICE</h3>
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();
 ?>


<?php 
$id=$_GET['id'];
  $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,c.`prmcontnm`,s.`subtypenm` FROM `crmwtp_po_details` x,`mstr_emp` z,fin_customers c, fin_grouping_subtype s WHERE  x.`created_by`=z.`id` AND x.`status`='1'  AND c.`id`=x.`customer` AND s.`id`=x.`subtype` AND x.`id`=".$id." ORDER BY x.`id` DESC ");
  $row=mysqli_fetch_object($result);
 ?>
  <div id="wrapper">


            <div id="page-wrapper">
				
			           
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset>

                          <?php if($row->organisation=='SURYA INDUSTRIES'){ $logo='surya_industry_logo.png';}else{$logo='surya_internationa_logo.png';}?>
                          <div class="col-xs-12">
                            <div class="col-xs-2">
                                <div class="form-group">
                                    <img src="images/<?php echo $logo;?>" width="170px">
                                </div>
                            </div>
                           
                            <div class="col-xs-8 txtcntr">
                                <div class="form-group">

                                    <span style="text-align:center;color:#2e5f77;"><h5><?php echo $row->organisation; ?></h5></span>
                                     <span style="text-align:center;color:#2e5f77;"><h6><?php echo $row->company_address; ?></h6></span>
                              
                                </div>
                            </div>
                             <div class="col-xs-2">&nbsp;</div>
                            
                          </div>
                                
                           
                          <div class="col-xs-12">
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="cmpny_nme">Company Name:</label>
                                      <?php echo $row->organisation; ?>
                                    
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="enter_by">Enter By :</label>
                                      <?php echo $row->fullname; ?>
                                    
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="date">Date:</label>

                                       <?php echo $row->date; ?>


                                </div>
                            </div>
                            
                            
                            
                          </div>
                          <div class="col-xs-12">
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="compny_addrss">Company Address:</label>

                                        <?php echo $row->company_address; ?>


                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="po_no">PO No</label>
                                       <?php echo $row->po_no; ?>

                                    
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="po_date">PO Date</label>
                                        <?php echo $row->po_date; ?>

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-xs-12">
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="compny_addrss">Transporter:</label>
                                          <?php echo $row->transporter; ?>
                                       


                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="lr_no">LR No</label>
                                       <?php echo $row->lr_no; ?>

                                    
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="vehicle_no">Vehicle no</label>
                                      <?php echo $row->vehicle_no; ?>
                                         

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-xs-12">
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="mode">Mode:</label>
                                        <?php echo $row->mode; ?>
                                      


                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="driver_name">Driver Name</label>
                                        <?php echo $row->driver_name; ?>
                                      

                                    
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="driver_no">Driver No</label>
                                          <?php echo $row->driver_contno; ?>
                                        

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                           <div class="col-xs-12">
                              <div class="col-xs-3">
                                <div class="form-group">
                                    <label for="customer_id">PAY TERMS  </label>
                                    
                                </div>
                            </div>
                             <div class="col-xs-9">
                                <div class="form-group">
                                  <?php echo  $row->pay_terms; ?>
                                    
                                </div>
                            </div>
                            </div>
                            <div class="col-xs-12">
                              <div class="col-xs-3">
                                <div class="form-group">
                                    <label for="customer_id">DELIVERY SCHEDULE </label>
                                    
                                </div>
                            </div>
                             <div class="col-xs-9">
                                <div class="form-group">
                                  <?php echo  $row->delivery_schedule; ?>
                                    
                                </div>
                            </div>
                            </div>
                            <div class="col-xs-12">
                              <div class="col-xs-3">
                                <div class="form-group">
                                    <label for="customer_id">OTHER TERMS & CONDITIONS  </label>
                                    
                                </div>
                            </div>
                             <div class="col-xs-9">
                                <div class="form-group">
                                  <?php echo  $row->terms_conditions; ?>
                                    
                                </div>
                            </div>
                            </div>
                          <div class="col-xs-12">
                             <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="group_subtype">Ref Id</label>
                                      <?php echo $row->ref_id; ?>
                                    
                                </div>
                            </div>
                              <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="group_subtype">Sub Type</label>
                                      <?php echo $row->subtypenm; ?>
                                    
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="customer_id">Customer Name</label>
                                     <?php echo $row->prmcontnm; ?>
                                    
                                </div>
                            </div>
                          </div>
                          <?php 
                          $sql_fetch = mysqli_query($con,"SELECT x.*, y.fullname, z.sname,a.subgrpnm,b.subtypenm FROM `fin_customers` x, `mstr_emp` y, `prj_state` z,fin_grouping_subgroup a, fin_grouping_subtype b WHERE x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`='1' AND x.`group_type`=a.`id` AND x.`group_subtype`=b.`id` AND x.`id`=".$row->customer);

                            $fetch = mysqli_fetch_object($sql_fetch);
                           ?>
                         
                            <div class="col-xs-12" id="add_resp">
                             
                                <div class="form-group">

                                    <div class="col-xs-12">
                                        <div class="col-xs-6">
                                          <h5><strong style="text-decoration: underline; color: #465213;">BILLING ADDRESS</strong></h5>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>Attention: </label>
                                            </div>
                                            <div class="col-xs-9">
                                              <?php echo $fetch->bilattn; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>Country: </label>
                                            </div>
                                            <div class="col-xs-9">
                                              <?php echo $fetch->bilcntry; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>Address: </label>
                                            </div>
                                            <div class="col-xs-9">
                                              <?php echo $fetch->biladd; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>City: </label>
                                            </div>
                                            <div class="col-xs-9">
                                              <?php echo $fetch->bilcity; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>State: </label>
                                            </div>
                                            <div class="col-xs-9">
                                              <?php echo $fetch->bilstate; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>Zip Code: </label>
                                            </div>
                                            <div class="col-xs-9">
                                              <?php echo $fetch->bilzip; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>Phone: </label>
                                            </div>
                                            <div class="col-xs-9">
                                              <?php echo $fetch->bilphone; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>Fax: </label>
                                            </div>
                                            <div class="col-xs-9">
                                              <?php echo $fetch->bilfax; ?>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="col-xs-6">
                                          <h5><strong style="text-decoration: underline; color: #465213;">SHIPPING ADDRESS</strong></h5>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>Contact Person: </label>
                                            </div>
                                            <div class="col-xs-9">
                                              <?php echo $row->shipping_contperson; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>Country: </label>
                                            </div>
                                            <div class="col-xs-9">
                                              <?php echo $row->shipping_country; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>Address: </label>
                                            </div>
                                            <div class="col-xs-9">
                                             <?php echo $row->shipping_address; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>City: </label>
                                            </div>
                                            <div class="col-xs-9">
                                              <?php echo $row->shipping_city; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>State: </label>
                                            </div>
                                            <div class="col-xs-9">
                                           <?php echo $row->shipping_state; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>Zip Code: </label>
                                            </div>
                                            <div class="col-xs-9">
                                             <?php echo $row->shipping_pin; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>Phone: </label>
                                            </div>
                                            <div class="col-xs-9">
                                              <?php echo $row->shipping_phone; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-xs-3">
                                              <label>Fax: </label>
                                            </div>
                                            <div class="col-xs-9">
                                            <?php echo $row->shipping_fax; ?>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                </div>
                            </div>
                            <div class="col-xs-12">

                                 <div class="table-responsive">
                                    <table class="table table-bordered" >
                                      <thead> 

                                            <tr> 
                                                <th>Material</th>
                                                <th>UOM</th>
                                                <th>HSN</th>
                                                <th>Quantity</th>
                                                <th>Rate</th>
                                                <th>IGST</th>
                                                <th>CGST</th>
                                                <th>SGST</th>
                                                <th>GST Amount</th>
                                                <th>Total Amount</th>

                                            </tr> 

                                            

                                        </thead> 


                                         <tbody>
                                          <?php
                                          $total_igst = 0;
                                          $total_cgst = 0;
                                          $total_sgst = 0;
                                          $total_gst = 0;
                                          $total_amt = 0;
                                    $result2 = mysqli_query($con,"SELECT x.* FROM `crmwtp_po_items` x WHERE   x.`status`='1'  AND  x.`po_id`=".$id." ORDER BY x.`id` ASC ");
                                             while($row2=mysqli_fetch_object($result2))
                                             {
                                           ?>
                                            <tr> 
                                                <th><?php if($row2->material_type==2){ echo  $row2->material_id;}else{ echo  getMaterialName($con,$row2->material_id);} ?></th>
                                                <th><?php echo  $row2->uom; ?></th>
                                                <th><?php echo  $row2->hsn; ?></th>
                                                <th><?php echo  $row2->qty; ?></th>
                                                <th><?php echo  $row2->rate; ?></th>
                                                <th><?php echo  $row2->igst; ?></th>
                                                <th><?php echo  $row2->cgst; ?></th>
                                                <th><?php echo  $row2->sgst; ?></th>
                                                <th><?php echo  $row2->total_gst; ?></th>
                                                <th><?php echo  $row2->total_amt; ?></th>

                                            </tr> 
                                         <?php 
                                              $total_igst+=$row2->igst_amt;
                                              $total_cgst+=$row2->cgst_amt;
                                              $total_sgst+=$row2->sgst_amt;
                                              $total_gst+=$row2->total_gst;
                                              $total_amt+=$row2->total_amt;
                                            
                                            } ?>
                                        
                                     
                                     <tr>
                                        <td colspan="7" ><span style="float: right;">TOTAL</span>   </td>
                                        <td></td>
                                        <td><?php echo $total_gst; ?></td>
                                        <td><?php echo $total_amt; ?></td>
                                     </tr>
                                     <tr>
                                        <td colspan="2" ><span style="float: right;">AMOUNT IN WORDS</span>   </td>
                                        <td colspan="8"><?php echo $convert=getIndianCurrency($total_amt); ?></td>
                                     </tr>

                                             </tbody>
                                            </table>

                                    </div>

                                  </div>
                                  
                            
                            <div class="col-xs-12">
                              <div class="col-xs-2">
                                <div class="form-group">
                                    <label for="customer_id">IGST  </label>
                                    
                                </div>
                            </div>
                             <div class="col-xs-9">
                                <div class="form-group">
                                  <?php echo  $total_igst; ?>
                                    
                                </div>
                            </div>
                            </div>
                            <div class="col-xs-12">
                              <div class="col-xs-2">
                                <div class="form-group">
                                    <label for="customer_id">CGST</label>
                                    
                                </div>
                            </div>
                             <div class="col-xs-9">
                                <div class="form-group">
                                  <?php echo  $total_cgst; ?>
                                    
                                </div>
                            </div>
                            </div>
                            <div class="col-xs-12">
                              <div class="col-xs-2">
                                <div class="form-group">
                                    <label for="customer_id">SGST </label>
                                    
                                </div>
                            </div>
                             <div class="col-xs-9">
                                <div class="form-group">
                                  <?php echo  $total_sgst; ?>
                                    
                                </div>
                            </div>
                            </div>
                            <div class="col-xs-12">
                              <div class="col-xs-2">
                                <div class="form-group">
                                    <label for="customer_id">TOTAL GST </label>
                                    
                                </div>
                            </div>
                             <div class="col-xs-9">
                                <div class="form-group">
                                  <?php echo  $total_gst; ?>
                                    
                                </div>
                            </div>
                            </div>
                    
</fieldset>

                         <div class="col-xs-12">
                                  <div class="col-xs-9">
                                      <div class="form-group">
                                      
                                          
                                          
                                      </div>
                                  </div>
                                  <div class="col-xs-3">
                                <div class="form-group pull-right">
                                          <label for="customer_id">For <?php echo $row->organisation; ?> </label>
                                         <div>
                                          <br>
                                           Authorised Signatory
                                         </div>
                                        
                                    </div>
                                </div>
                             
                                  
                                  
                            </div>
                        
                        
                    </form>

    
      


					

				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php 
        function getMaterialName($con,$id)
        {

            $query = mysqli_query($con,"SELECT model_name  FROM crmwtp_product_details WHERE id='$id' order by id DESC limit 1;");

          $row = mysqli_fetch_object($query);
          return $row->model_name;

        }
        function getIndianCurrency($number)
          {
              $decimal = round($number - ($no = floor($number)), 2) * 100;
              $hundred = null;
              $digits_length = strlen($no);
              $i = 0;
              $str = array();
              $words = array(0 => '', 1 => 'one', 2 => 'two',
                  3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
                  7 => 'seven', 8 => 'eight', 9 => 'nine',
                  10 => 'ten', 11 => 'eleven', 12 => 'twelve',
                  13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
                  16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
                  19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
                  40 => 'forty', 50 => 'fifty', 60 => 'sixty',
                  70 => 'seventy', 80 => 'eighty', 90 => 'ninety');
              $digits = array('', 'hundred','thousand','lakh', 'crore');
              while( $i < $digits_length ) {
                  $divider = ($i == 2) ? 10 : 100;
                  $number = floor($no % $divider);
                  $no = floor($no / $divider);
                  $i += $divider == 10 ? 1 : 2;
                  if ($number) {
                      $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                      $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                      $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
                  } else $str[] = null;
              }
              $Rupees = implode('', array_reverse($str));
              $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
              return ($Rupees ? $Rupees . 'Rupees ' : '') . $paise;
          }
        ?>
        </div>
        <!-- /#wrapper -->


<?php 
 $content = ob_get_contents();
  ob_end_clean();
  $stylesheet  = '';
  $stylesheet .= file_get_contents('css/bootstrap.css'); // external css
  $stylesheet .= file_get_contents('css/startmin.css'); // external css
  $stylesheet .= file_get_contents('css/bootstrap.min.css'); // external css
  $stylesheet .= file_get_contents('../css/metisMenu.min.css'); // external css
  $stylesheet .= file_get_contents('../css/timeline.css'); // external css
  $stylesheet .= file_get_contents('../css/morris.css'); // external css
  $stylesheet .= file_get_contents('../css/font-awesome.min.css'); // external css
  $customCss = '
.row {
    margin-left: 0; 
    margin-right: 0; 

}

.row .col-xs-1, .row .col-xs-2, .row .col-xs-3, .row .col-xs-4, .row .col-xs-5, .row .col-xs-6, .row .col-xs-7, .row .col-xs-8, .row .col-xs-9, .row .col-xs-10, .row .col-xs-11, .row .col-xs-12 {
    padding-left: 0;
    padding-right: 0;
}
.txtcntr{
  text-align:center;
}
';

$combinedCss = $stylesheet . $customCss;

$mpdf->WriteHTML($combinedCss, 1);
  // external css
  //$mpdf->WriteHTML($stylesheet,1);
//call watermark content aand image
/*$mpdf->SetWatermarkText($row->organisation);
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;*/
$mpdf->WriteHTML($content,2);



//save the file put which location you need folder/filname
$mpdf->Output($row->pi_no.".pdf", 'I');


//out put in browser below output function
$mpdf->Output(); ?>