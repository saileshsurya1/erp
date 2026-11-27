<?php include("../../config.php"); ?>
<?php  error_reporting(0);?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: getbms_all.php <self page name>
# About Page: This page is used to fetch all the BMS from rate_rqst.php as per the Project and Sub Project.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-11-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-12

# Linked Page(s): rate_rqst.php
# Database Tables: 

-->
        
<!-- jQuery -->
<script src="../../js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="../../js/bootstrap.min.js"></script>

<script>
    $(document).ready(function() {
      $("#bms").change(function() { 
        var bms = $(this).val();
            //var project = $("#project").val();

        if(bms != "") {
          $.ajax({
            url:"vndr_subms.php",
            data:{bms:bms},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#subbms").html(resp);
            }
          });
        } else {
          $("#subbms").html("<option value=''>Select A BMS First</option>");
        }
      });
    });
  </script>
  <script>
            $(document).ready(function() {
                $("#subbms<?php echo $i; ?>").change(function() { //alert("HELLO");
                var subbms = $(this).val();
                var bms = $("#bms").val();
                if(subbms != "") {
                  $.ajax({
                    url:"adtnl_vndr_dtls.php",
                    data:{bms:bms,p_id:subbms},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#uom<?php echo $i; ?>").val(resp);
                    }
                  });
                }

});
           
            });
</script>
<script>
            $(document).ready(function() {
                $("#subbms<?php echo $i; ?>").change(function() { //alert("HELLO");
                var subbms = $(this).val();
                var bms = $("#bms").val();
                if(subbms != "") {
                  $.ajax({
                    url:"adtnl_vndr_desc.php",
                    data:{bms:bms,p_id:subbms},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#wrk_desc<?php echo $i; ?>").val(resp);
                    }
                  });
                }
});
            });
</script>
<script>
      $(document).ready(function() {
  var x = 2;
  var y= 2;
  var z= 2;
        $("#add_mtrl").click(function(e){ 

    
    $('#nw_tbl > tbody:last-child').append(


            '<tr>'// need to change closing tag to an opening `<tr>` tag.
           
            +'<td><select class="form-control" name="bms[]" id="bms'+x+'" data-id="'+x+'" required><option value="">-- SELECT BMS --</option><?php $qry = "SELECT x.`unique_id`,y.*,z.* ,y.`id` as yid,z.`id` as zid FROM `prj_manpower_tow_rate` x,`prj_bms_work_mstr_rate` y,`prj_sub_bms_rate` z WHERE x.`unique_id`=y.`unique_id` AND y.`id`= z.`main_bms_id` AND z.`bms_type`='Work' GROUP BY y.`bms_work`"; $fqry = mysqli_query($con, $qry); while ($getqry = mysqli_fetch_object($fqry)) { echo '<option value="'. $getqry->yid. '">' . $getqry->bms_work .'</option>'; }?></select></td>'
            +' <td><select name="subbms[]" id="subbms'+x+'" data-id="'+x+'" class="form-control"><option value="">--Select--</option></select></td>'
            +'<td> <textarea name="wrk_desc[]" id="wrk_desc'+x+'" data-id="'+x+'" class="form-control" readonly value="" ></textarea></td>'
            +'<td> <input type="text" name="uom[]" id="uom'+x+'" data-id="'+x+'" class="form-control" readonly value="" ></td>'
            +'<td> <input type="text" name="qty[]" id="qty" placeholder="QTY" autocomplete="off" required="" class="form-control" value="" onkeyup="return getValues();"></td>'
            +'<td> <input type="text" name="rate[]" id="rate" placeholder="Rate" autocomplete="off" required="" class="form-control" value="" onkeyup="return getValues();"></td>'
            +'<td> <input type="text" name="amnt[]" id="amnt" placeholder="Amount" autocomplete="off" readonly class="form-control amnt" value="" onkeyup="return getValues();"></td>'
            +'<td> <select name="gst[]" id="gst" class="form-control" onchange="return getValues();" style="width: 75px;" required=""><option value="">--Select--</option><option value="0">0</option><option value="5">5</option><option value="12">12</option><option value="18">18</option> <option value="28">28</option> </select></td>'
            +'<td> <input type="text" name="gst_amnt[]" id="gst_amnt" placeholder="GST Amount" autocomplete="off" readonly class="form-control gst_amnt" value=""></td>'
            +'<td> <input type="text" name="ttl_amnt[]" id="ttl_amnt" placeholder="Total Amount" autocomplete="off" readonly class="form-control ttl_amnt" value=""></td>'
            +'<td> <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>'
            +'</tr>');
                                       
      x++;  

       $("#bms"+z).change(function() { 
         var dataID = $(this).attr("data-id");
                   var bms = $("#bms"+dataID).val();
                   console.log(bms);
                  if(bms != "") {
         
                   $.ajax({
                    url:"vndr_subms.php",
                     data:{bms:bms},
                     type:'POST',
                     success:function(response) {
                         var resp = $.trim(response);
                          $("#subbms"+dataID).html(resp);
                            // y++;
                     }
                   });
                 }
                 else {
               $("#subbms"+y).html("<option value=''>Select A Godown First</option>");
             }
               });
   $("#subbms"+z).change(function() { 

    var dataId = $(this).attr("data-id");
               
                var subbms = $("#subbms"+dataId).val();

               var bms = $("#bms"+dataId).val();
                  $.ajax({
                    url:"adtnl_vndr_dtls.php",
                    data:{bms:bms,p_id:subbms},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#uom"+dataId).val(resp);
                 
                    }
                  });
                 }); 

       $("#subbms"+z).change(function() { 

           var data_Id = $(this).attr("data-id");
                // alert(data_Id);
                var subbms = $("#subbms"+data_Id).val();
               var bms = $("#bms"+data_Id).val();
                  $.ajax({
                    url:"adtnl_vndr_desc.php",
                    data:{bms:bms,p_id:subbms},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#wrk_desc"+data_Id).val(resp);
                 
                    }
                  });
                 }); 
     z++;
     });
   $("#nw_tbl").on("click", "#rmv", function() {
   $(this).closest("tr").remove();
// for calculation removal part
          var cal_sum = 0;
          var cal_gst = 0;
          var cal_grss = 0;
    

          $(".amnt").each(function(){

              cal_sum += +$(this).val();

          });
          $(".gst_amnt").each(function(){

              cal_gst += +$(this).val();

          });
          $(".ttl_amnt").each(function(){

              cal_grss += +$(this).val();

          });
         

          $(".sum_ttl_amnt").val(cal_sum.toFixed(2));
            $(".ttl_gst_amnt").val(cal_gst.toFixed(2));
           $(".final_amount").val(cal_grss.toFixed(2));
  // end
});

     });
    </script>
<?php
     if(isset($_POST['prid'])) {
            $pid = $_POST['prid'];
            $spide = $_POST['spr_id'];
            $vnm = $_POST['v_nm'];
?>
<table class="table table-bordered table-hover addMaterial" id="nw_tbl">
        <thead>
          <tr>
            
            <th style="width: 120px;">BMS Name</th>
            <th style="width: 120px;">SUBBMS Name</th>
            <th style="width: 150px;">Work Desc</th>                            
            <th>UOM</th>
            <th>Quantity</th>
            <th>Unit Rate</th>
            <th>Amount</th>
            <th style="width: 100px;">GST(IN %)</th>
            <th>GST Value</th>
            <th>Total Value</th>
          
          </tr>
        </thead>
    
    <tbody>

        <tr >
          
                        <input type="hidden" name="sino[]" id="sino" class="form-control" value="<?php echo $i; ?>"></td>

            <td>
  
                      
                  <select name="bms[]" id="bms" class="form-control bms">
                        <option value="">SELECT BMS</option>
                        <?php

                          $qry = "SELECT x.`unique_id`,y.*,z.* ,y.`id` as yid,z.`id` as zid FROM `prj_manpower_tow_rate` x,`prj_bms_work_mstr_rate` y,`prj_sub_bms_rate` z WHERE x.`unique_id`=y.`unique_id` AND y.`id`= z.`main_bms_id` AND z.first_stage_aprrove='1' AND z.sec_stage_approve='1' AND z.`bms_type`='Work' GROUP BY y.`bms_work`";
                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->yid . '">' . $getqry->bms_work .'</option>';
                          }
                        ?>
                      </select>
                  
               
        </td>
<td>  <select name="subbms[]" id="subbms" class="form-control">
                    <option value="">--Select--</option>
                  
                </select></td>
 <td> <textarea name="wrk_desc[]" id="wrk_desc"  placeholder="Description" class="form-control" readonly value="" ></textarea></td>
 <td> <input type="text" name="uom[]" id="uom" placeholder="UOM" autocomplete="off" readonly class="form-control" value=""></td>
 <td> <input type="text" name="qty[]" id="qty" placeholder="QTY" autocomplete="off" required="" class="form-control" value="" onKeyPress="return validateNumber(event)" onkeyup="return getValues();"></td>
 <td> <input type="text" name="rate[]" id="rate" placeholder="Rate" autocomplete="off" required="" onKeyPress="return validateNumber(event)" class="form-control" value="" onkeyup="return getValues();"></td>
 <td> <input type="text" name="amnt[]" id="amnt" placeholder="Amount" autocomplete="off" readonly class="form-control amnt" value="" onkeyup="return getValues();"></td>
  <td > <select name="gst[]" id="gst" class="form-control" onchange="return getValues();" style="width: 75px;" required="">
                    <option value="">--Select--</option>
                    <option value="0">0</option>
                    <option value="5">5</option>
                    <option value="12">12</option>
                    <option value="18">18</option>
                    <option value="28">28</option>
                  
                </select></td>
 <td> <input type="text" name="gst_amnt[]" id="gst_amnt" placeholder="GST Amount" autocomplete="off" readonly class="form-control gst_amnt" value=""></td>
  <td> <input type="text" name="ttl_amnt[]" id="ttl_amnt" placeholder="Total Amount" autocomplete="off" readonly class="form-control ttl_amnt" value=""></td>
    <td>  <button type="button" class="btn btn-primary btn-xs" id="add_mtrl"><strong>+</strong></button></td>

  </tr>
    </tbody>
    <?php
                $i++; 
                } 
            ?>
 <script type="text/javascript">
  function validateNumber(event) {
    var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
        return true;
    } else if ( key < 48 || key > 57 ) {
        return false;
    } else {
        return true;
    }
};
</script>
 <script>
          
          function getValues() {
         var gst = 0;
            
            var obj = document.getElementsByTagName("*");
            
            for(var i=0; i<obj.length; i++) {



               if(obj[i].name == "qty[]"){ 
                var qty = obj[i].value;
                }
              if(obj[i].name == "rate[]"){
                var rate = obj[i].value;
               }
                 if(obj[i].name == "gst[]"){
                var gst = obj[i].value;
               }

           if(obj[i].name == "amnt[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = (qty * rate).toFixed(2);
                  var amount = obj[i].value;
               
                }
                else{
                  obj[i].value =0 ;
                }
              }
                   if(obj[i].name == "gst_amnt[]") {
                if(amount > 0 && gst >= 0){
                  obj[i].value = (amount * gst/100).toFixed(2);
                  var amount_g = obj[i].value;
              
                }
                else{
                  obj[i].value =0 ;
                }
              }

                      if(obj[i].name == "ttl_amnt[]") {
                if(rate > 0 && amount_g >= 0 && gst >= 0){
                  obj[i].value =(parseFloat(amount) + parseFloat(amount_g));
                 // var amount_g = obj[i].value;
               
                }
                else{
                  obj[i].value =0 ;
                }
              }
        
            
            }
          }
        </script>    
    

            
            <tr>
            
            </tr>
        </table> 
         <div class="col-lg-12" style="margin-top: 50px;">
                       
                        <div class="col-lg-3">
                              <div class="form-group">
                                <label for="sum_ttl_amnt">Sum Total Amount</label>
                                  <input type="text" name="sum_ttl_amnt" id="sum_ttl_amnt" placeholder="Sum Total Amount" readonly="" autocomplete="off" class="form-control sum_ttl_amnt" value="<?php if(isset($_GET['id'])){ echo $result->sum_ttl_amnt;} ?>">
                              </div>
                        </div>
                        <div class="col-lg-3" >
                              <div class="form-group">
                                <label for="ttl_gst_amnt">Total GST Amount</label>
                                <input type="text" name="ttl_gst_amnt" id="ttl_gst_amnt" placeholder="Total GST Amount" readonly="" autocomplete="off" class="form-control ttl_gst_amnt" value="<?php if(isset($_GET['id'])){ echo $result->ttl_gst_amnt;} ?>">
                              </div>
                        </div>
                        <div class="col-lg-3">
                              <div class="form-group">
                                <label for="final_amount">Final Amount</label>
                                <input type="text" name="final_amount" id="final_amount" placeholder="Final Amount" readonly="" autocomplete="off" class="form-control final_amount" value="<?php if(isset($_GET['id'])){ echo $result->final_amount;} ?>">
                              </div>
                        </div>
                         
                        <div class="col-lg-6">
                              <div class="form-group">
                                <label for="final_amount">STANDARD TERMS AND CONDITIONS</label>
                                <textarea name="terms" id="terms" placeholder="Enter Terms and Conditions" class="form-control"></textarea>                              </div>
                              </div>
                        </div>
                        <div class="col-lg-6">
                              <div class="form-group">
                                <label for="final_amount">MESSAGE</label>
                                <textarea name="remark" id="remark" placeholder="Enter Message" class="form-control"></textarea>
                              </div>
                        </div>
                        <div class="row">
                          <div class="col-lg-4">
                              <div class="form-group">
                                  <label for="project_name"><b>Purchase Meet No</b></label>
                                  <input type="text" name="pur_meet_no" id="pur_meet_no" placeholder="Purchase Meet No." class="form-control" required="">
                              </div>
                          </div>
                          <div class="col-lg-4">
                              <div class="form-group">
                                  <label for="project_name"><b>Purchase Meet Serial No</b></label>
                                  <input type="text" name="pur_meet_sl_no" id="pur_meet_sl_no" placeholder="Purchase Meet Serial No" class="form-control" required="">
                              </div>
                          </div>
                          <div class="col-lg-4">
                              <div class="form-group">
                                  <label for="project_name"><b>Purchase Meet Date</b></label>
                                  <input type="date" name="pur_meet_date" id="pur_meet_date" placeholder="Purchase Meet Date" class="form-control" required="">
                              </div>
                          </div>
                          <div class="col-lg-4">
                              <div class="form-group">
                                  <label for="project_name"><b>WhatsApp Attachment</b></label>
                                  <input type="file" name="pur_wts_atch[]" id="pur_wts_atch" class="form-control" multiple="multiple">
                              </div>
                          </div>
                          <div class="col-lg-4">
                              <div class="form-group">
                                  <label for="project_name"><b>Attachment</b></label>
                                  <input type="file" name="pur_atch[]" id="pur_atch" class="form-control" multiple="multiple" required="">
                              </div>
                          </div>
                        </div>
                </div> 

<script>
  $(document).on("keyup", "input[type='text']", function() { //input type added due to multiple field key up......

          var cal_sum = 0;
          var cal_gst = 0;
          var cal_grss = 0;
    

          $(".amnt").each(function(){

              cal_sum += +$(this).val();

          });
          $(".gst_amnt").each(function(){

              cal_gst += +$(this).val();

          });
          $(".ttl_amnt").each(function(){

              cal_grss += +$(this).val();

          });
         

          $(".sum_ttl_amnt").val(cal_sum.toFixed(2));
            $(".ttl_gst_amnt").val(cal_gst.toFixed(2));
           $(".final_amount").val(cal_grss.toFixed(2));
        

      });

</script>
<script>

  $(document).on("change", "select", function() {

         
          var cal_gst = 0;
          var cal_grss = 0;
    


          $(".gst_amnt").each(function(){

              cal_gst += +$(this).val();

          });
          $(".ttl_amnt").each(function(){

              cal_grss += +$(this).val();

          });
         
            $(".ttl_gst_amnt").val(cal_gst.toFixed(2));
           $(".final_amount").val(cal_grss.toFixed(2));



      });

</script>
   
 <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".qtyadd").each(function(){
                sum += +$(this).val();

            });
            $("#totalqty").val(sum);
        });
    </script>
    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitadd").each(function(){
                sum += +$(this).val();

            });
            $("#unit").val(sum);
        });
    </script>

    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitgst").each(function(){
                sum += +$(this).val();

            });
            $("#gstl").val(sum);
        });
    </script>

    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitttl").each(function(){
                sum += +$(this).val();

            });
            $("#ttlamt").val(sum);
        });
    </script>
