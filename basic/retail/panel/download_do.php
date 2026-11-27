<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once('mpdf/mpdf.php');


 $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 '7',     // font size - default 0
 'calibri',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 800;">
    <h3>DISPATCH ORDER</h3>
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();
 ?>

<?php 
$id=$_GET['doid'];
 $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,c.`cusmail`,y.`shipping_contperson`,y.`shipping_phone`,y.`organisation`,f.`factory_name`,f.`email`,x.`factory_contact`,x.`factory_cell`,y.`ref_id`,y.`po_date` FROM `rtl_dolist` x,`mstr_emp` z,fin_customers c,rtl_add_so y,crmwtp_factory f WHERE x.`created_by`=z.`id` AND x.`status`='1' AND c.`id`=x.`customer_id` AND x.`customer_id`=y.`customer` and x.`id`='$id' and x.`po_no`=y.`po_no` and x.`factory`=f.`id`");
  $row=mysqli_fetch_object($result);

  //$result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,y.`shipping_contperson`,y.`shipping_phone`,y.`organisation`,f.`factory_name`,x.`factory_contact`,x.`factory_cell`,y.`ref_id`,y.`po_date` FROM `rtl_dolist` x,`mstr_emp` z,fin_customers c,rtl_add_so y,crmwtp_factory f WHERE x.`created_by`=z.`id` AND x.`status`='1' AND c.`id`=x.`customer_id` and x.`id`='$id' and x.`po_no`=y.`po_no` and x.`factory`=f.`id`");
 // $row=mysqli_fetch_object($result);
 ?>

  <div id="wrapper">


            <div id="page-wrapper" style="border: 1px solid black; ">
				 
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" >
                        <fieldset>
                           <div class="col-xs-12">
                             <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="cmpny_nme"><span class='org'>Organisation : </span></label>
                                      <?php echo getCompanyName($con,$row->organisation); ?>
                                    
                                </div>
                            </div>
                             
                            
                           <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="po_no"><span class='org'>Customer PO : </span></label>
                                       <?php echo $row->po_no; ?>

                                    
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="cmpny_nme"><span class='org'>Factory Name :</span> </label>
                                      <?php echo $row->factory_name; ?>
                                    
                                </div>
                            </div>
                            
                            
                            
                            
                          </div>
                          <div class="col-xs-12">
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="date"><span class='org'>Date :</span> </label>

                                       <?php echo $row->date; ?>


                                </div>
                            </div>
                            
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="customer_id"><span class='org'>Customer Name : </span></label>
                                     <?php echo $row->companynm; ?>
                                    
                                </div>
                            </div>
                          
                            
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="po_date"><span class='org'>Contact person :</span> </label>
                                        <?php echo $row->factory_contact; ?>

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-xs-12">
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="enter_by"><span class='org'>Enter By :</span></label>
                                      <?php echo $row->fullname; ?>
                                    
                                </div>
                            </div>
                            
                              <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="compny_addrss"><span class='org'>Contact Person : </span></label>

                                        <?php echo $row->shipping_contperson; ?>


                                </div>
                            </div>
                            
                              <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="group_subtype"><span class='org'>Cell : </span></label>
                                      <?php echo $row->factory_cell; ?>
                                    
                                </div>
                            </div>
                            
                          </div>
                          <div class="col-xs-12">
                             <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="date"><span class='org'>DO No :</span> </label>

                                       <?php echo $row->so_no; ?>


                                </div>
                            </div>
                            
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="group_subtype"><span class='org'>Cell : </span></label>
                                      <?php  echo $row->shipping_phone; ?>
                                    
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="date"><span class='org'>Email:</span> </label>

                                       <?php echo $row->email; ?>


                                </div>
                            </div>
                            
                              
                          </div>
                          <div class="col-xs-12">
                             <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="enter_by"><span class='org'>DO Date : </span></label>
                                      <?php echo $row->so_date; ?>
                                    
                                </div>
                            </div>
                             
                          
                             <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="date"><span class='org'>Email:</span> </label>

                                       <?php echo $row->cusmail; ?>


                                </div>
                            </div>
                              
                          </div>
                          <div class="col-xs-12">
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="enter_by"><span class='org'>SO NO :</span> </label>
                                      <?php echo $row->ref_id; ?>
                                    
                                </div>
                            </div>
                            
                             
                          
                            
                              
                          </div>
                          <div class="col-xs-12">
                            <div class="col-xs-4">
                                <div class="form-group">
                                    <label for="date"><span class='org'>SO Date :</span> </label>

                                       <?php echo $row->po_date; ?>


                                </div>
                            </div>
                            
                             
                          
                             
                              
                          </div>
                         
                         
                            <div class="col-xs-12">

                                 <div class="table-responsive">
                                    <table class="table table-bordered" >
                                      <thead> 

                                            <tr> 
                                               <th>SlNo</th>
                                              <th>Material</th>
                                             
                                              <th>HSN</th>
                                               <th>UOM</th>
                                              <th>Qty Ord</th>
                                              <th>DO Issued</th>
                                              <th>Qty Pend</th>
                                              <th>Qty Appv</th>

                                            </tr> 

                                            

                                        </thead> 


                                         <tbody>
                                          <?php
                                          $po_no=$row->po_no;
                                          $customer_id=$row->customer_id;
                                          $soid=$row->id;
                                         $result = mysqli_query($con,"SELECT x.*,c.*,m.`model_name`,s.`qty_apprv` FROM `rtl_add_so` x,rtl_so_items c,crmwtp_product_details m, rtl_doitems s  WHERE  x.`po_no`=s.`po_no` AND x.`status`='1'  AND c.`po_id`=x.`id` AND c.`material_id`=m.`id` and s.`material_id`=m.`id` and s.`so_id`='$soid' and x.customer='$customer_id' ORDER BY x.`id` DESC ");
                                        $i=1;
                                         while ($row3=mysqli_fetch_object($result)) {

                                        $customer=$row3->customer;
                                        $matid=$row3->material_id;
                                        $sql2 = "SELECT SUM(x.qty_apprv) as total_issue FROM `rtl_doitems`x, rtl_dolist y  WHERE y.`po_no`='$po_no' and x.material_id='$matid' and y.customer_id='$customer' and x.so_id=y.id  ";

                                          //$sql2 = "SELECT SUM(qty_apprv) as total_issue FROM `rtl_doitems`  WHERE `po_no`='$po_no' and material_id='$matid'  ";
                                            $res2 = mysqli_query($con, $sql2);
                                            $row2 = mysqli_fetch_object($res2);

                                          

                                        ?>


                                        <tr>
                                            <td><?php echo $i; ?></td>

                                             <td> 
                                              <?php echo $row3->model_name ?>
                                             </td>
                                             
                                             
                                             <td><?php echo $row3->hsn ?></td>
                                             <td><?php echo $row3->uom ?></td>
                                             <td><?php echo $row3->qty ?><input type="hidden" name="qty_ord[]" id="qty_ord" class="form-control" value=""></td>
                                            <td><?php echo $row2->total_issue ?><input type="hidden" name="qty_issue[]" id="qty_issue" class="form-control" style="width: 100px;"></td>
                                           
                                            <td><?php echo $qty_pend= $row3->qty-$row2->total_issue; ?> 
                                            <input type="hidden" name="qty_pend[]" id="qty_pend<?php echo $i;?>" class="form-control" value="<?php echo $qty_pend; ?>"></td>
                                            <td><?php echo $row3->qty_apprv; ?></td>

                                        </tr>
                                        <?php $i++; } ?>

                                             </tbody>
                                            </table>

                                    </div>

                                  </div> 
                            
                            
                            <div class="col-xs-12">
                              <div class="col-xs-10">
                                <div class="form-group">
                                    <label for="customer_id"><span class='org'>Delivery Schedule:</span>  </label>
                                    <?php echo  $row->delivery_schdl; ?>
                                </div>
                            </div>
                            
                            </div>
                           
                    
</fieldset>

                         
                        
                      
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
        function getStateName($con,$stid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->sname;
          }
          function getCompanyName($con,$comid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$comid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->organisation;
          }
          function getCompanyAddress($con,$addrid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `pur_address` WHERE `id`='$addrid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->addrs_1.' ,'.$fthst->addrs_2.' ,'.$fthst->addrs_2;
          }
         
        ?>
        </div>
        <!-- /#wrapper -->
<?php 
 $content = ob_get_contents();
  ob_end_clean();
  $stylesheet  = '';
  $stylesheet .= file_get_contents('../../css/bootstrap.css'); // external css
  $stylesheet .= file_get_contents('../../css/startmin.css'); // external css
  $stylesheet .= file_get_contents('../../css/bootstrap.min.css'); // external css
  $stylesheet .= file_get_contents('../../css/metisMenu.min.css'); // external css
  $stylesheet .= file_get_contents('../../css/timeline.css'); // external css
  $stylesheet .= file_get_contents('../../css/morris.css'); // external css
  $stylesheet .= file_get_contents('../../css/font-awesome.min.css'); // external css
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
.org{
  font-weight:bold;
}
';
$combinedCss = $stylesheet . $customCss;

$mpdf->WriteHTML($combinedCss, 1);
//$mpdf->SetFontSize(20);
  // external css
  //$mpdf->WriteHTML($stylesheet,1);
//call watermark content aand image
/*$mpdf->SetWatermarkText($row->organisation);
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;*/
$mpdf->WriteHTML($content,2);



//save the file put which location you need folder/filname
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output($row->so_no.".pdf", 'D');


//out put in browser below output function
//$mpdf->Output(); ?>
