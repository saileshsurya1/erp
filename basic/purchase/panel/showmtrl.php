<?php include("../../config.php"); ?>

<?php
if(isset($_POST['r_id'])){

$unique_id=$_POST['r_id'];
	
    $sql_fetchm = mysqli_query($con,"SELECT material_id,sum(qty) as w FROM `prj_quote_material_vitual_table` WHERE `unique_id`=".$unique_id." GROUP   BY material_id");

    $j = 1;



 ?>
<div class="table-responsive">
 <table class="table table-bordered table-hover" style="border: 2px solid grey;">
    

  
  <tr>
    <th>Sl. No</th>
    <th>Materials</th>
    <th>Description</th>
    <th>HSN</th>
    <th>UOM</th>
    <th>Quantity</th>
     <th>Rate</th>
    <th>GST</th>
    <th>Amount</th>
    <th>GST Amount</th>
    <th>Total Amount</th>
     
  </tr>

  <?php
      
    while($show = mysqli_fetch_object($sql_fetchm)){
  ?>

  <tr>
    <td><?php echo $j; ?></td>
    <td>
       <?php $prdct_qry= mysqli_query($con, "SELECT * FROM `prj_material` z WHERE `status`='1' AND `id`=".$show->material_id); 
       $ftch_prdct= mysqli_fetch_object($prdct_qry);?>
      <input type="hidden" class="form-control" id="matid" name="matid[]" readonly value="<?php echo $show->material_id; ?>" > <?php echo $ftch_prdct->material_name; ?>
        <!-- <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $random; ?>"> -->
     

  </td>
  <td>

      <input type="text" name="description[]" id="description" class="form-control" value="" >
      
    </td>
     <td>

      <input type="text" name="hsn_code[]" id="hsn_code" class="form-control" value="<?php echo $ftch_prdct->hsn_code; ?>" readonly>
      
    </td>
     <td>

      <input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $ftch_prdct->uom; ?>" readonly>
      
    </td>  

    <td>

      <input type="text" name="qty[]" id="qty" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" value="<?php echo $show->w; ?>" readonly>
      
    </td>
    <td>
      <!--<input type="text" name="rate[]" id="rate" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" placeholder="Enter Rate" autocomplete="off" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" onkeyup="getValues()" value="0">-->
      <input type="hidden" name="req_type[]" id="req_type"/>
      <input type="hidden" name="req_no[]" id="req_no"/>
      <input type="hidden" name="req_supl[]" id="supl" />
      <input type="hidden" name="req_qty[]" id="req_qty" />
      <input type="text" name="rate[]" id="rate" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" placeholder="Enter Rate" autocomplete="off" onclick="showLpp('<?php echo $j; ?>')" value="0">
      <div class="modal fade" id="modalLpp<?php echo $j; ?>" tabindex="-1" role="dialog" aria-labelledby="lppmodal" aria-hidden="true">
       <div class="modal-dialog" role="document">
        <div class="modal-content" style="width: 850px;">
         <div class="modal-header">
          <h5 class="modal-title" id="lppmodal"><p style="color: darkred;font-size:25px;">LPP - Rate</p></h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>           
              
        <div class="modal-body">

           
                           <fieldset>
<div class="col-lg-12">
               <div class="col-lg-6">              
                                  <div class="form-group">
                                    <label for="trnsprt">Material Name : </label>
                                      <?php 

                                      echo $ftch_prdct->material_name; ?>
                                  </div>
                                </div>
                                     
                 
</div>
        </fieldset><br>
        <fieldset>
                    <legend><h5><b>Material Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                                                                     
                                                <?php $c_date = date('Y-m-d');
      $fetch = mysqli_query($con,"SELECT `duration` FROM `prj_po_llp_duration_master` WHERE `status`='1' ORDER BY `id` DESC");
      $row = mysqli_fetch_array($fetch);

      $lpp_end_dt = date ("Y-m-d", strtotime ($c_date ."-".$row['duration']." days"));
      $ftqry = "SELECT a.`rate`, a.`qty`, z.`created_on`,z.`supl_name`,z.`prj_id`, IF(z.`status` = '1', 'CS Approval', '') AS approval, x.`rfq_no` as req_no  FROM `prj_cs_approval` x, `prj_cs_approval_msg` y, `prj_cs_quotation` z,`prj_cs_quotation_material` a WHERE x.`rfq_no`=y.`rfq_no` AND z.`quote_no`=y.`quote_no` AND z.`unique_id`=a.`unique_id` AND x.`status`='1' AND a.`matid`='$show->material_id' AND z.`created_on` > '$lpp_end_dt' AND y.`id` IN(SELECT max(`id`) FROM  `prj_cs_approval_msg` GROUP BY `rfq_no`) UNION ALL SELECT t.`rate`, t.`qty`,s.`created_on`,s.`supplier` as supl_name,s.`prj_id`, IF(s.`status` = '1', 'Rate Request Approval', '') AS approval, s.`req_no_rr` as req_no FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` AND t.`material_id`='$show->material_id' and s.`status`='1' AND s.`created_on` > '$lpp_end_dt'  ";
      $result = mysqli_query($con,$ftqry); 
                         
              $i = 1;?>
              <thead>
                        <tr id="disp">
                          <th>Sl. No</th>
                          <th>Date</th>
                          <th>Price</th>
                          <th>Supplier Name</th>
                           <th>Project</th>
                        <th>Approval</th>

                        </tr>
                      </thead>

    
                            
                            <tbody>
                       <?php while ($fetchs = mysqli_fetch_object($result)) { ?>
                              <tr onClick="putValue('<?php echo $i; ?>','<?php echo $j; ?>')" style="cursor: pointer;">
                                <td><?php echo $i; ?>
                                <input type="hidden" id="lppRate<?php echo $j; ?><?php echo $i; ?>" value="<?php echo $fetchs->rate; ?>" />
                                <input type="hidden" id="lppQty<?php echo $j; ?><?php echo $i; ?>" value="<?php echo $fetchs->qty; ?>" />
                                <input type="hidden" id="lppSupl<?php echo $j; ?><?php echo $i; ?>" value="<?php echo $fetchs->supl_name; ?>" />
                                <input type="hidden" id="lppReq<?php echo $j; ?><?php echo $i; ?>" value="<?php echo $fetchs->req_no; ?>" />
                                <input type="hidden" id="lppType<?php echo $j; ?><?php echo $i; ?>" value="<?php echo $fetchs->approval; ?>" /></td>
                              
                                <td><?php echo $fetchs->created_on; ?></td>
                                <td><b>RS. : </b><?php echo $fetchs->rate; ?></td>
                                <td><?php echo $fetchs->supl_name; ?></td>
                                <td><?php $prjj = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$fetchs->prj_id);
                                      $prj_ft = mysqli_fetch_object($prjj);

                                      echo $prj_ft->pname;?></td>
                                      <td><?php echo $fetchs->approval; ?></td>
                              </tr>

                        <?php
                          $i++; 
                          }?>
                        
                    
                            </tbody>



                    </table>
                  </fieldset>
                           
        </div>
      </div>
      </div>
</div> 
    </td>
    <td>
     <!--  <input type="text" name="gst_rate[]" id="gst_rate" placeholder="Enter GST" class="form-control" autocomplete="off" onkeyup="getValues()" value="0"> -->
      <select name="gst_rate[]" id="gst_rate" class="form-control" onchange="return getValues();" style="width: 75px;" required>
                    <option value="">--Select--</option>
                     <option value="0">0</option>
                    <option value="5">5</option>
                    <option value="12">12</option>
                    <option value="18">18</option>
                    <option value="28">28</option>                 
      </select>
    </td>
    <td>
      <div class="input-group">
        <span class="input-group-addon currency"><i class="fa fa-rupee<?php echo strtolower($_POST['currency_id']);?>"></i></span>
        <input type="number" name="amount[]" id="amount" class="form-control" placeholder="Enter Amount" onkeyup="return getValues()" readonly value="0">
      </div>
    </td>
    <td>
      <div class="input-group">
        <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
        <input type="number" name="gst_amount[]" id="gst_amount" class="form-control" placeholder="Enter GST Amount" onkeyup="return getValues()" readonly value="0">
      </div>
    </td>
    <td>
      <input type="text" name="total_amount[]" id="total_amount" class="form-control" placeholder="Enter Total Amount" readonly onkeyup="getValues()" value="0">
    </td>

  </tr>

<script>

  function showLpp(p) {
    
    $('#modalLpp'+p).modal('show');    

  }
          function putValue(q, r){
            var rate = 0;
            var req_qty = 0;
            var supl = 0;
            var req_no = '';
            var req_type = '';
           
             rate = document.getElementById('lppRate'+r+q).value;
             req_qty = document.getElementById('lppQty'+r+q).value;
             supl = document.getElementById('lppSupl'+r+q).value;
             req_no = document.getElementById('lppReq'+r+q).value;
             req_type = document.getElementById('lppType'+r+q).value;
            var elms = document.querySelectorAll("[id='rate']");
            var elms1 = document.querySelectorAll("[id='req_qty']");
            var elms2 = document.querySelectorAll("[id='supl']");
            var elms3 = document.querySelectorAll("[id='req_no']");
            var elms4 = document.querySelectorAll("[id='req_type']");
 
  
  elms[r-1].value= rate;
  elms1[r-1].value= req_qty;
  elms2[r-1].value= supl;
  elms3[r-1].value= req_no;
   elms4[r-1].value= req_type;
            
            //document.getElementsByName("rate")[0].value = rate; 
            $('#modalLpp'+r).modal('hide');
            getValues();
              
          }
          
          function getValues() { 
            var qty = 0;
            var rate = 0;
            var gst_percent=0;
			var total_price=0;
			var total_gst_price=0;
			var total_sum_amount=0;
			var inputs = document.getElementsByName('total_amount[]');
			var inputs1 = document.getElementsByName('gst_amount[]');
			var inputs2 = document.getElementsByName('amount[]');			
            var obj = document.getElementsByTagName("*");
            
            for(var i=0; i<obj.length; i++) {
              if(obj[i].id == "qty"){ 
                var qty = obj[i].value;
              }

              if(obj[i].id == "rate"){
                var rate = obj[i].value;
              }

              if(obj[i].id == "gst_rate"){
                var gst_percent= obj[i].value;
              }
              if(obj[i].id == "amount") {
                if(qty > 0 && rate > 0){
                  obj[i].value = (qty*rate).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }

              if(obj[i].id == "gst_amount") {
                if(qty > 0 && rate > 0){
                  obj[i].value = ((qty*rate*gst_percent)/100).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }

              if(obj[i].id == "total_amount") {
                if(qty > 0 && rate > 0){
                  obj[i].value = ((qty*rate)+((qty*rate)*gst_percent/100)).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }
			  
            }
			
			for(var j=0; j<inputs.length; j++) {
			var ip = inputs[j];

			
				total_price += parseFloat(ip.value);
			}
			
			for(var k=0; k<inputs1.length; k++) {
			var ip1 = inputs1[k];

			
				total_gst_price += parseFloat(ip1.value);
				
			}
			for(var l=0; l<inputs.length; l++) {
			var ip2 = inputs2[l];

			
				total_sum_amount += parseFloat(ip2.value);
			}
			
				jQuery("#total_price").val(total_price);
        if (jQuery("#tcs_rate").val() == '') {
                    var tcs_price = 0;
                }else{
				var tcs_price = parseFloat(jQuery("#tcs_rate").val());
				}
				var transport_total =  parseFloat(jQuery("#transport_total").val());
				var inspection_total =  parseFloat(jQuery("#inspection_total").val());
				var transport_gst_amount = parseFloat(jQuery("#transport_gst_amount").val());
				var inspection_gst_amount = parseFloat(jQuery("#inspection_gst_amount").val());
				var inspection_amount = parseFloat(jQuery("#inspection_amount").val());
				var transport_amount = parseFloat(jQuery("#transport_amount").val());
				var tcs_total = ((total_price*tcs_price)/100).toFixed(2);
				jQuery("#tcs_total").val(tcs_total);
				var tcs_total = parseFloat(jQuery("#tcs_total").val());
                var total_sum_gst = (total_gst_price+transport_gst_amount+inspection_gst_amount).toFixed(2);
				
				jQuery("#total_sum_gst").val(total_sum_gst);		
				var total_sum_price = (total_sum_amount+transport_amount+inspection_amount).toFixed(2);
				jQuery("#total_sum_amount").val(total_sum_price);
				var total_sum_all = (total_price+tcs_total+transport_total+inspection_total).toFixed(2); 				
				jQuery("#total_sum_all").val(total_sum_all);				
          }
        </script>

  <?php $j++; } ?>
  <input type="hidden" name="total_price" id="total_price" value="">
  <input type="hidden" name="random" id="random" class="form-control" value="<?php echo $_POST['r_id']; ?>" readonly>
</table>
</div>
<?php } ?>
		<fieldset style="margin-top: 20px;">
          <div class="col-lg-12">
            <div class="col-lg-2">
              <h5><b>TCS</b></h5>
            </div>
            <div class="col-lg-2">
			  <div id="displayform" class="input-group">
				  <?php $result = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' ORDER BY `created_on` DESC");?>
				  <select name="tcs_type" id="tcs_type" class="form-control">
				  <option value="">--Select--</option>
					<?php while($fetch=mysqli_fetch_object($result)){
					?>
					<option value="<?php echo $fetch->id;?>" <?php if(isset($_GET['po_id'])){ if($ftch->tcs_type==$fetch->id){ echo 'selected';}}   ?>><?php echo $fetch->subtypenm; ?></option>
					<?php }?> 
					</select>                
					
				  </div>			
            </div>
            <div class="col-lg-2">
              <div id="displayform" class="input-group">			  
			  <input type="text" name="tcs_rate" id="tcs_rate" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control"  value="<?php if(isset($_GET['po_id'])){ echo $ftch->tcs_rate;}  else{ echo 0 ;} ?>" onkeyup="return getValues()">			                 
                <span class="input-group-addon"><i class="fa fa-percent"></i></span>
              </div>
            </div>
            <div class="col-lg-2">              
            </div>
            <div class="col-lg-2">              
            </div>
            <div class="col-lg-2">
              <div id="displayform" class="input-group">
                <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
                <input type="text" name="tcs_total" value="<?php if(isset($_GET['po_id'])){ echo $ftch->tcs_total;}  else{ echo 0 ;} ?>" id="tcs_total" class="form-control" placeholder="Enter Total Amount" readonly>
              </div>
            </div>
          </div>
          
        </fieldset>
 

        <fieldset style="margin-top: 20px;">
          <div class="col-lg-12">
            <div class="col-lg-2">
              <h5><b>Transportation</b></h5>
            </div>
            <div class="col-lg-2">
              <div id="displayform" class="input-group">
                <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
                <input type="text" name="transport_rate" id="transport_rate" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" autocomplete="off" placeholder="Enter Rate" value="<?php if(isset($_GET['po_id'])){ echo $ftch->transport_rate;}else{ echo 0 ;} ?>">
              </div>
            </div>
            <div class="col-lg-2">
              <div id="displayform" class="input-group">
                <input type="text" name="transport_gst_rate" value="<?php if(isset($_GET['po_id'])){ echo $ftch->transport_gst_rate;}else{ echo 0 ;} ?>" id="transport_gst_rate" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" placeholder="Enter GST Rate">
                <span class="input-group-addon"><i class="fa fa-percent"></i></span>
              </div>
            </div>
            <div class="col-lg-2">
              <div id="displayform" class="input-group">
                <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
                <input type="text" name="transport_amount" value="<?php if(isset($_GET['po_id'])){ echo $ftch->transport_amount;} else{ echo 0 ;} ?>" id="transport_amount" autocomplete="off" class="form-control" placeholder="Enter Amount" readonly>
              </div>
            </div>
            <div class="col-lg-2">
              <div id="displayform" class="input-group">
                <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
                <input type="text" name="transport_gst_amount" value="<?php if(isset($_GET['po_id'])){ echo $ftch->transport_gst_amount;} else{ echo 0 ;} ?>" id="transport_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
              </div>
            </div>
            <div class="col-lg-2">
              <div id="displayform" class="input-group">
                <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
                <input type="text" name="transport_total" value="<?php if(isset($_GET['po_id'])){ echo $ftch->transport_total;} else{ echo 0 ;} ?>" id="transport_total" class="form-control" placeholder="Enter Total Amount" readonly>
              </div>
            </div>
          </div>

          
        </fieldset>

        <fieldset style="margin-top: 20px;">
          <div class="col-lg-12">
            <div class="col-lg-2">
              <h5><b>Inspection</b></h5>
            </div>
            <div class="col-lg-2">
              <div id="displayform" class="input-group">
                <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
                <input type="text" name="inspection_rate" id="inspection_rate" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" autocomplete="off" placeholder="Enter Rate" value="<?php if(isset($_GET['po_id'])){ echo $ftch->inspection_rate;} else{ echo 0 ;} ?>">
              </div>
            </div>
            <div class="col-lg-2">
              <div id="displayform" class="input-group">
                <input type="text" name="inspection_gst_rate" value="<?php if(isset($_GET['po_id'])){ echo $ftch->inspection_gst_rate;} else{ echo 0 ;} ?>" id="inspection_gst_rate" autocomplete="off" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" placeholder="Enter GST Rate">
                <span class="input-group-addon"><i class="fa fa-percent"></i></span>
              </div>
            </div>
            <div class="col-lg-2">
              <div id="displayform" class="input-group">
                <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
                <input type="text" name="inspection_amount" value="<?php if(isset($_GET['po_id'])){ echo $ftch->inspection_amount;} else{ echo 0 ;} ?>" id="inspection_amount" class="form-control" placeholder="Enter Amount" readonly>
              </div>
            </div>
            <div class="col-lg-2">
              <div id="displayform" class="input-group">
                <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
                <input type="text" name="inspection_gst_amount" value="<?php if(isset($_GET['po_id'])){ echo $ftch->inspection_gst_amount;} else{ echo 0 ;} ?>" id="inspection_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
              </div>
            </div>
            <div class="col-lg-2">
              <div id="displayform" class="input-group">
                <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
                <input type="text" name="inspection_total" value="<?php if(isset($_GET['po_id'])){ echo $ftch->inspection_total;}  else{ echo 0 ;} ?>" id="inspection_total" class="form-control" placeholder="Enter Total Amount" readonly>
              </div>
            </div>
          </div>
          
        </fieldset>
		<fieldset style="margin-top: 20px;">
          <div class="col-lg-12">
            <div class="col-lg-6">
              <!--<button id="calculate" class="btn btn-success btn-xs" value="CLICK FOR CALCULATE TOTAL">CLICK FOR CALCULATE TOTAL</button>-->         
            </div>
            <div class="col-lg-2">
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
                  <input type="text" name="total_sum_amount" id="total_sum_amount" class="form-control" value="<?php if(isset($_GET['po_id'])){ echo $ftch->total_sum_amount;} ?>" readonly>
                </div>
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
                  <input type="text" name="total_sum_gst" id="total_sum_gst" value="<?php if(isset($_GET['po_id'])){ echo $ftch->total_sum_gst;} ?>" class="form-control" readonly>
                </div>
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon currency"><i class="fa fa-<?php echo strtolower($_POST['currency_id']);?>"></i></span>
                  <input type="text" name="total_sum_all" id="total_sum_all" value="<?php if(isset($_GET['po_id'])){ echo $ftch->total_sum_all;} ?>" class="form-control" readonly>
                </div>
              </div>
            </div>
          </div>
        </fieldset>
		
		<script>
          $(document).ready(function() {
            $("#transport_rate").keyup(function() {
              
              $b = $("#transport_rate").val();
              if($b==''){
         $tnsamt = 0;
       }else{
             // alert(b);
            $tnsamt = parseFloat($b).toFixed(2);
			}
			$gst = $("#transport_gst_rate").val();
              $new = (($b*$gst)/100).toFixed(2);
              $("#transport_gst_amount").val($new);
             
              $("#transport_amount").val($tnsamt);
            });

            $("#transport_gst_rate").keyup(function() {
              $amount = $("#transport_amount").val();
              $gst = $("#transport_gst_rate").val();
              $new = (($amount*$gst)/100).toFixed(2);
              $("#transport_gst_amount").val($new);
            });

            $("#transport_gst_rate,#transport_rate").keyup(function() {
              $gsa = parseFloat($("#transport_gst_amount").val());
              $amounts = parseFloat($("#transport_amount").val());
              $mix = ($amounts+$gsa).toFixed(2);
              $("#transport_total").val($mix); 
            });
			

          });
        </script>

        <script>
          $(document).ready(function() {
            $("#inspection_rate").keyup(function() {
              $b = $("#inspection_rate").val();
              if($b==''){
         $insamt = 0;
       }else{
              $insamt = parseFloat($b).toFixed(2);
			  }
			  $gst = $("#inspection_gst_rate").val();
              $new = (($b*$gst)/100).toFixed(2);
              $("#inspection_gst_amount").val($new);
              $("#inspection_amount").val($insamt);
            });

            $("#inspection_gst_rate").keyup(function() {
              $amount = $("#inspection_amount").val();
              $gst = $("#inspection_gst_rate").val();
              $new = (($amount*$gst)/100).toFixed(2);
              $("#inspection_gst_amount").val($new);
            });

            $("#inspection_gst_rate,#inspection_rate").keyup(function() {
              $gsa = parseFloat($("#inspection_gst_amount").val());
              $amounts = parseFloat($("#inspection_amount").val());
              $mix = ($amounts+$gsa).toFixed(2);
              $("#inspection_total").val($mix);
			  
            });
          });
        </script>
		
		<script>
          $(document).ready(function() {
            

            $("#tcs_rate").keyup(function() {
              $amount = $("#total_price").val();
              $gst = $("#tcs_rate").val();
              if($gst == ''){
          $new = 0;
        }else{
              $new = (($amount*$gst)/100).toFixed(2);	
              }							  
              $("#tcs_total").val($new);
            });            
          });
        </script>

        <script>
          $(document).ready(function() {
            //$("#calculate").click(function(a) {
		$("#rate,#gst_rate,#transport_rate,#transport_gst_rate,#inspection_rate,#inspection_gst_rate,#tcs_rate").keyup(function(a){
			
              a.preventDefault();
              $totalnew=0;
              $totalgst=0;
              $totalsum =0;
              $trns=0;
              $insp=0;
			  $tcs=0;

              $("[id='amount']").each(function() {
                
                $totalnew += parseFloat($(this).val()); 
              });
			  
			  
			  

              //alert(totalnew);
              $trns = parseFloat($("#transport_amount").val());
              $insp = parseFloat($("#inspection_amount").val());
			  
			  

              $sumnew = ($totalnew+$trns+$insp).toFixed(2);
              //alert($totalnew);
              $("#total_sum_amount").val($sumnew);

              $("[id='gst_amount']").each(function() {
                
                $totalgst += parseFloat($(this).val()); 
              });

              //alert(totalnew);
              $trnsgst = parseFloat($("#transport_gst_amount").val());
              $inspgst = parseFloat($("#inspection_gst_amount").val());

              $sumnew = ($totalgst+$trnsgst+$inspgst).toFixed(2);
             // alert($totalnew);
              $("#total_sum_gst").val($sumnew);

              $("[id='total_amount']").each(function() {
                
                $totalsum += parseFloat($(this).val()); 
              });

              //alert(totalnew);
              $trnstotal = parseFloat($("#transport_total").val());
              $insptotal = parseFloat($("#inspection_total").val());
			  
				$tcstotal = parseFloat($("#tcs_total").val());
              $sumnew = ($totalsum+$trnstotal+$insptotal+$tcstotal).toFixed(2);
             // alert($totalnew);
              $("#total_sum_all").val($sumnew);
            });
          });
        </script>