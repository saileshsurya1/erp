<?php
include("../../config.php");

session_start();

    $prjid = $_POST['prid'];
    $reid = $_POST['rid'];
    $psn_id = $_POST['pro'];
    //$unq = $_POST['unq_id'];
    if(isset($_POST['prid'])) { 
        $newpp = mysqli_query($con, "SELECT x.*,y.`pname`,z.`created_on` as rfq_dt FROM `prj_cs_quotation` x,`prj_project` y,`prj_rfq` z WHERE x.`prj_id` = y.`id` AND x.`rfq_no`='$reid' AND x.`rfq_no`=z.`rfq_no`");
        $fets = mysqli_fetch_object($newpp);
        

               $cnt_rw = mysqli_num_rows($newpp);


        // }
?>
  <?php if($cnt_rw <= 0) {?>
      <fieldset>
 <div class="col-lg-12" style="margin-bottom: 20px;margin-top: 20px;">

               <span style="float: right;">
                <a href="rfq_quote_mnl.php?rfq_no=<?php echo $reid; ?>" class="btn btn-xs btn-warning" ><b style="color:black;">ADD SUPPLIER</b></a>
            </span>
</div>
</fieldset>
<?php } else {?>
  <fieldset>
        <legend>Quotation Details</legend>

        <!-- Nav tabs -->
<form name="form" method="POST" class="forms-sample">


        




 <div class="col-lg-12">
          <div class="col-lg-4">
            <label for="prj">Project Name: </label>
            <span><?php echo $fets->pname; ?></span>
            <input type="hidden" name="prjct_id" id="prjct_id" value="<?php echo $fets->prj_id; ?>">
          </div>

        </div>

        <div class="col-lg-12" style="margin-bottom: 20px;margin-top: 20px;">


          
          <div class="col-lg-3">
            <label for="req">RFQ No</label>
            <span><?php echo $fets->rfq_no; ?></span>
             <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $fets->rfq_no; ?>">
          </div>
          <div class="col-lg-3">
            <label for="req">RFQ Date</label>
            <span><?php echo $fets->rfq_dt; ?></span>
            <input type="hidden" name="rfq_date" id="rfq_date" value="<?php echo $fets->rfq_dt; ?>">
          </div>
                         <div class="col-lg-3">
            
            
            <input type="hidden" name="req_no" id="req_no" value="">
          </div>
          <div class="col-lg-3">
           
           
            <input type="hidden" name="req_date" id="req_date" value="">
          </div>
        </div>  
 <div class="col-lg-12" style="margin-bottom: 20px;margin-top: 20px;">

               <span style="float: right;">
                <a href="rfq_quote_mnl.php?rfq_no=<?php echo $reid; ?>" class="btn btn-xs btn-warning" ><b style="color:black;">ADD SUPPLIER</b></a>
            </span>
</div>


                            <table class="table table-bordered table-hover" style="margin-top: 20px;" >
                 
 
                            
                            <tbody>
                              <tr>

                                <td><b>Supplier Name</b></td>
                                                  <?php
                   
                    $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchmX = mysqli_fetch_object($new)){?>
                <td> <?php echo $fetchmX->supl_name; ?></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                                 

                              <tr><td><b>Mail ID</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td> <?php echo $fetchml->supl_mail; ?></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                                                            <tr><td><b>Address</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td> <?php echo $fetchml->supl_address; ?></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                              <tr><td><b>Contact No</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td> <?php echo $fetchml->supl_contact; ?></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                              <tr><td><b>Quote No</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td> <?php echo $fetchml->quote_no; ?></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                                     <tr>

                             <td>

<table border="0" >
    <tbody><tr>
        <th style="
    width: 500px;
">Mat name</th>
                <th style="
    width: 80px;
">Qnty</th>
                <th style="
    width: 80px;
">UOM</th>
                <th>LPP</th>
        </tr>

        <?php  $new = mysqli_query($con, "SELECT z.`material_name`,z.`uom`,y.`qty`,y.`material_id` FROM `prj_material` z,`prj_rfq` x,`prj_item_req_all` y WHERE x.`unique_id`=y.`unique_id` AND x.`rfq_no`=$reid AND y.`material_id`=z.`id` ");
       
                    while($fetchml = mysqli_fetch_object($new)){  ?>

                      <tr>

        <td><?php echo "<li>".$fetchml->material_name."</li>"?></td>
         <td><?php echo $fetchml->qty; ?></td>
        <td><?php echo $fetchml->uom; ?></td>

<td>
        <?php
$m_id = $fetchml->material_id;
$test2 = "SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id' ) as L  ORDER BY L.created_on DESC "; 
 $result2 = mysqli_query($con,$test2);

if($rw = mysqli_num_rows($result2) > 0){
   $fetchp2=mysqli_fetch_object($result2);
                                                  $rate_ft = mysqli_query($con,"SELECT a.`rate` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT t.`rate` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id'");
if($rww = mysqli_num_rows($rate_ft) > 0){

   $rt=mysqli_fetch_object($rate_ft);
   echo $rt->rate; 
}

  } ?>
       </td>
        </tr>

                    <?php } ?>

</tbody></table>


</td>
 <?php   $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    //$fetchmX1 = mysqli_fetch_object($new);
                    while($fetchmX = mysqli_fetch_object($new)){ ?>
                                                            <td>
 
<table border="0" >

    <tbody>

      <tr>
        <th style="width: 300px;">Rate</th>
                <th style="width: 300px;">Amount</th>
                
        </tr>

   <tr>      
<?php 
                        $newPa = mysqli_query($con, "SELECT y.`material_name`,x.* FROM `prj_cs_quotation_material` x,`prj_material` y  WHERE x.`matid`=y.`id` AND x.`unique_id` =".$fetchmX->unique_id);
                       // $k = 1;
                        while($fetchmPa = mysqli_fetch_object($newPa)) {?> 
                     
        <td><?php echo "<li><b>RS. </b>".$fetchmPa->rate."</li>" ?></td>
        <td><?php echo "<li><b>RS. </b>".$fetchmPa->amount."</li>" ?></td>
   
        </tr>

                    <?php  }?>

</tbody>

</table>
<?php } ?>
</td>
</tr>
                                                        <tr><td><b>Transporter Details</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td> Transport Amount : Rs. <?php echo "<b>".$fetchml->transport_amount."</b>"; ?><br>
                  Transport GST : Rs. <?php echo "<b>".$fetchml->transport_gst_amount."</b>"; ?><br>
                  Transport Total : Rs. <?php echo "<b>".$fetchml->transport_total."</b>"; ?><br></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                 <tr><td><b>Inspection Details</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td> Inspection Amount : Rs. <?php echo "<b>".$fetchml->inspection_amount."</b>"; ?><br>
                  Inspection GST : Rs. <?php echo "<b>".$fetchml->inspection_gst_amount."</b>"; ?><br>
                  Inspection Total : Rs. <?php echo "<b>".$fetchml->inspection_total."</b>"; ?><br></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                                     <tr><td><b>Total Amount</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td> Sum Amount : Rs. <?php echo "<b>".$fetchml->total_sum_amount."</b>"; ?><br>
                  Total GST : Rs. <?php echo "<b>".$fetchml->total_sum_gst."</b>"; ?><br>
                  Total Amount : Rs. <?php echo "<b>".$fetchml->total_sum_all."</b>"; ?><br></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                                                                   <tr><td><b>Warranty</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td><?php echo $fetchml->warranty; ?> <br></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                              <tr><td><b>Delivery Schedule</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td><?php echo $fetchml->delivery_schedule; ?><br></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                                        <tr><td><b>Pay Terms</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td><!-- <?php //echo $fetchml->unique_id; ?>
 -->                  
                  <?php $nw_qry = mysqli_query($con,"SELECT * FROM `prj_cs_quotation_payterm` WHERE `unique_id`=".$fetchml->unique_id);
                  while($nw_ft= mysqli_fetch_object($nw_qry)) {?>

                    <?php echo "<li>".$nw_ft->pay_terms."</li>"; }?>
                </td>

                
                <?php  }?>
                                
       
                      
                              </tr>
                               <tr><td><b>Other Conditions</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td><?php echo $fetchml->other_terms; ?><br></td>

                
                <?php } ?>
                                
       
                      
                              </tr>

                              <tr><td><b>Operations</b></td>

<?php  $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                    while($fetchml = mysqli_fetch_object($new)){

                               $nw_ft = mysqli_query($con,"SELECT * FROM `prj_cs_approval` WHERE `rfq_no` =".$fetchml->rfq_no);

                               $nww_ftch = mysqli_fetch_object($nw_ft);

                               $cnt_nw = mysqli_num_rows($nw_ft); 
?>
                        <?php if($cnt_nw <= 0) {?>
                <td>  <a href="rfq_quote_mnl.php?id=<?php echo $fetchml->id;?>"  style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;"  class="btn btn-danger btn-xs">Edit</a>

            <input type="checkbox" class="form-check-input ckbox" name="quote_no" id="quote_no"  value="<?php echo $fetchml->quote_no; ?>"  >
                  </td>
<script>
$("input:checkbox").on('click', function() {
  // in the handler, 'this' refers to the box clicked on
  var $box = $(this);
  if ($box.is(":checked")) {
    // the name of the box is retrieved using the .attr() method
    // as it is assumed and expected to be immutable
    var group = "input:checkbox[name='" + $box.attr("name") + "']";
    // the checked state of the group/box on the other hand will change
    // and the current value is retrieved using .prop() method
    $(group).prop("checked", false);
    $box.prop("checked", true);

    $("#vw").show();
  } else {
    $box.prop("checked", false);
     $("#vw").hide();
  }
});
</script>
<?php } else if($cnt_nw >= 0 && $nww_ftch->canceled_flag != '1' && $nww_ftch->apprval_flag == 0){?>
                               <td>  <a href="rfq_quote_mnl.php?id=<?php echo $fetchml->id;?>"  style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;"  class="btn btn-danger btn-xs">Edit</a>

            
                  </td>  

  
       
                  <?php }  else { ?>
<td>
<?php  if($nww_ftch->canceled_flag != 1  && $nww_ftch->apprval_flag != 4 ){?>


<?php if($nww_ftch->apprval_flag == 1 && ($_SESSION['ERP_SESS_ID'] == 16 || $_SESSION['ERP_SESS_ID']==74) ) {?>
<input type="checkbox" class="form-check-input ckbox" name="quote_no" id="quote_no"  value="<?php echo $fetchml->quote_no; ?>"  >
                  <script>
$("input:checkbox").on('click', function() {
  // in the handler, 'this' refers to the box clicked on
  var $box = $(this);
  if ($box.is(":checked")) {
    // the name of the box is retrieved using the .attr() method
    // as it is assumed and expected to be immutable
    var group = "input:checkbox[name='" + $box.attr("name") + "']";
    // the checked state of the group/box on the other hand will change
    // and the current value is retrieved using .prop() method
    $(group).prop("checked", false);
    $box.prop("checked", true);

    $("#vw").show();
  } else {
    $box.prop("checked", false);
     $("#vw").hide();
  }
});
</script>
<?php } else if($nww_ftch->apprval_flag == 2 && ($_SESSION['ERP_SESS_ID'] == 18 || $_SESSION['ERP_SESS_ID']==74) ){?>


<input type="checkbox" class="form-check-input ckbox" name="quote_no" id="quote_no"  value="<?php echo $fetchml->quote_no; ?>"  >
                  <script>
$("input:checkbox").on('click', function() {
  // in the handler, 'this' refers to the box clicked on
  var $box = $(this);
  if ($box.is(":checked")) {
    // the name of the box is retrieved using the .attr() method
    // as it is assumed and expected to be immutable
    var group = "input:checkbox[name='" + $box.attr("name") + "']";
    // the checked state of the group/box on the other hand will change
    // and the current value is retrieved using .prop() method
    $(group).prop("checked", false);
    $box.prop("checked", true);

    $("#vw").show();
  } else {
    $box.prop("checked", false);
     $("#vw").hide();
  }
});
</script>

<?php } else if($nww_ftch->apprval_flag == 3 && ($_SESSION['ERP_SESS_ID'] == 202 || $_SESSION['ERP_SESS_ID']==74)) {?>

<input type="checkbox" class="form-check-input ckbox" name="quote_no" id="quote_no"  value="<?php echo $fetchml->quote_no; ?>"  >
                  <script>
$("input:checkbox").on('click', function() {
  // in the handler, 'this' refers to the box clicked on
  var $box = $(this);
  if ($box.is(":checked")) {
    // the name of the box is retrieved using the .attr() method
    // as it is assumed and expected to be immutable
    var group = "input:checkbox[name='" + $box.attr("name") + "']";
    // the checked state of the group/box on the other hand will change
    // and the current value is retrieved using .prop() method
    $(group).prop("checked", false);
    $box.prop("checked", true);

    $("#vw").show();
  } else {
    $box.prop("checked", false);
     $("#vw").hide();
  }
});
</script>
<?php } else{?>

<b>In Progress.</b>

<?php }} else if($nww_ftch->canceled_flag == 1){?>
<b>CS Canceled.</b>
<?php } else if($nww_ftch->apprval_flag >= 4 ){?>
<b>CS Approved.</b>
<?php } ?>
</td>
                  <?php } }?>  
                     

                 
            

                              </tr>

                              <tr><td><b>Download</b></td>

<?php $d_load = mysqli_query($con,"SELECT * FROM `prj_cs_quotation_original` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ") ;

while($dld_ft = mysqli_fetch_object($d_load)){?>

           <td>  <a href="dnload_cs_orgnl_quote.php?id=<?php echo $dld_ft->id;?>" target="blanck" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;" ><img src="images/pdf.png"   width="20" height="20"></a>

          
                  </td>
<?php } ?>

                              </tr>

                            </tbody>

                    
                    </table>





            <?php   } ?>



        <div class="col-lg-12" id="vw" style="display:none;">

                    <div class="col-lg-3">
              
              <div class="form-group">
                <label for="dtls_msg">Message</label>
          <textarea name="dtls_msg" id="dtls_msg" placeholder="Message" autocomplete="off" class="form-control" required=""></textarea>
              </div>
            </div>

 
              <div class="col-lg-3"  >
              
              <div class="form-group">
                <!-- <label for="msg">Approve</label> -->
               <input type="submit" name="cssbmt" id="cssbmt" value= "Approve"  class="btn btn-success mr-2" style="float:right;" >
              </div>
            </div>

              <div class="col-lg-3"  >
              
              <div class="form-group">
                <!-- <label for="msg">Approve</label> -->
               
               <input type="submit" name="cnclcs" id="cnclcs" value= "Cancel"  class="btn btn-danger mr-2" style="float:right;" >
              </div>
            </div>
                   
                        
        </div>
  </form>     
 <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
    

  
  <tr style="background-color:#a2fc8b;">
    <th>Sl. No</th>
     <th>Quote No.</th>
    <th>Status</th>
    <th>By</th>
    <th>Date</th>
    <th>Messgae</th>
     
    
  </tr>

<?php
 $sql_fetchm = mysqli_query($con,"SELECT *,y.`fullname` FROM `prj_cs_approval_msg` x,`mstr_emp` y WHERE x.`prsn_id`=y.`id` AND x.`rfq_no`='$reid' ");

    $j = 1;
  while($show = mysqli_fetch_object($sql_fetchm)){
 ?>

  <tr>
    <td><?php echo $j; ?></td>
    <td><?php echo $show->quote_no; ?></td>
    <td><?php   

    if($show->cs_status == '1'){

      echo 'INITIATED';

    }
    else if($show->cs_status == '2'){
      echo 'CHECKED';
    }
    else if($show->cs_status == '3'){
      echo 'PASSED';
    }
    else{
      echo 'APPROVED';
    }?>
      
    </td>
    <td><?php echo $show->fullname; ?></td>
    <td><?php echo $show->status_dt; ?></td>
    <td><?php echo $show->dtls_msg; ?></td>
  </tr>


    <?php $j++; } ?>
</table>
   <!-- </div> -->
</fieldset>             

  
<?php } ?>

