<?php require_once('../config.php');?>
<?php require_once('../auth.php'); ?>
<?php
   if(isset($_POST['proj_id']) && isset($_POST['sp_id']))
   $prj_id = $_POST['proj_id'];
   $sub_prj_id = $_POST['sp_id'];
   $bill_frm = $_POST['bill_frm'];
   //echo "Devil";
   $cll_gst = $_REQUEST['clnt_gst'];
     $sstt_gst  = $_REQUEST['st_gst'];
   ?>
<?php
   if(isset($_POST['type'])){
     $type = $_POST['type'];
   }
   if(isset($_POST['edit_id'])){
     $edit_id = $_POST['edit_id'];
   }
   if(!isset($edit_id )){
   ?>
<style type="text/css">
   table.table.table-striped.get_cmc_formcon tbody td .form-control {
   min-width: 120px!important;
   }
   /*table.table.table-striped.get_cmc_formcon{  
   position: absolute;
   overflow-y: scroll;
   height: 250px;*/
   }
</style>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="sst">
   <div class="table-responsive">
      <table class="table table-striped" >
         <thead style="background: #7fffca70;">
            <tr>
               <th>SL.NO</th>
               <th>DIST</th>
               <th>BLOCK</th>
               <th>GP</th>
               <th>VILL</th>
               <th>HABITAT</th>
               <th>UNIT</th>
               <th>TOTAL UNIT</th>
               <th>Taxble Amount</th>
               <th>RATE</th>
               <th>IGST</th>
               <th>CGST</th>
               <th>SGST</th>
               <th>GST VALUE</th>
               <th>AMOUNT</th>
               <th>DETAILS</th>
            </tr>
         </thead>
         <tbody>
            <?php
               //for  mode
               
               $query2 = mysqli_query($con,"SELECT cmc_per,mode FROM main_valuation_add  WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id'");
               $fetch_perioud =  mysqli_fetch_object($query2);
               if(isset($fetch_perioud->cmc_per)){
               $cmc_per  = $fetch_perioud->cmc_per;
               //echo  $cmc_per;
               $mode = $fetch_perioud->mode;
               
               }
               
               
               //for time period
               if(isset($mode)){ 
               //echo $mode; 
               if( $mode == 'Monthly')
               {
               $time_period = 1;
               }
               else if( $mode == 'Quaterly')
               {
               $time_period = 3;
               }
               else if( $mode == 'Half Yearly')
               {
               $time_period = 6;
               }
               else if( $mode == 'Yearly')
               {
               $time_period = 12;
               }
               }
               
               //for no of period
               if(isset($mode)){
               if($mode == 'Monthly'){
               
               $count_per = ($cmc_per * 12)/1;
               //echo $count_per;
               }
               else if($mode == 'Quaterly')
               {
               $count_per = ($cmc_per * 12)/3;
               //echo $count_per;
               }
               else if($mode == 'Half Yearly')
               {
               $count_per = ($cmc_per * 12)/6;
               //echo $count_per;
               }
               else if($mode == 'Yearly')
               {
               $count_per = ($cmc_per * 12)/12;
               //echo $count_per;
               }
               }
               
               
               ?>
            <?php
               $h=0;
               $i  = 1;
               $ress = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE y.sp_name = '$sub_prj_id' AND y.sid='$bill_frm' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");
               $count = mysqli_num_rows($ress);
               if($count > 0){
               $res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE y.sp_name = '$sub_prj_id'  AND y.sid='$bill_frm' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");
               
               }else{
               $res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM main_prj_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE  z.project_id = '$prj_id' AND z.subprj_id = '$sub_prj_id' AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");
               
               }
               
               while ($fetch = mysqli_fetch_object($res)) {
               
               ?>
            <tr>
               <td><?php echo $i; ?>
                  <input type="checkbox" name="chkc[]" value="<?php echo $i;?>" id="ch<?php echo $i;?>" class="chcl">   
               </td>
               <td><?php echo $fetch->distname;?>
                  <input type="hidden" name="dist<?php echo $i;?>" id="dist<?php echo $i;?>" value="<?php echo $fetch->distid;?>">
               </td>
               <td><?php echo $fetch->blockname;?>
                  <input type="hidden" name="block<?php echo $i;?>" id="block<?php echo $i;?>" value="<?php echo $fetch->blockid;?>">
               </td>
               <td><?php echo $fetch->gpname;?>
                  <input type="hidden" name="gpname<?php echo $i;?>" id="gpname<?php echo $i;?>" value="<?php echo $fetch->gpid;?>">
               </td>
               <td><?php echo $fetch->villagename;?>
                  <input type="hidden" name="village<?php echo $i;?>" id="village<?php echo $i;?>" value="<?php echo $fetch->vllgid;?>">
               </td>
               <td><?php echo $fetch->habitatname;?>
                  <input type="hidden" name="habitate<?php echo $i;?>" id="habitate<?php echo $i;?>" value="<?php echo $fetch->habitatname;?>">
               </td>
               <td><?php $unt =  $fetch->qty;echo $unt;?>
                  <input type="hidden" name="unit<?php echo $i;?>" id="unit<?php echo $i;?>" value="<?php echo $unt;?>">
               </td>
               <td>
                  <input type="text" name="total_unit<?php echo $i;?>" id="total_unit<?php echo $i;?>" class="form-control tu<?php echo $i;?>" readonly>
               </td>
               <td>
                  <input type="text" name="tax_amount<?php echo $i;?>" id="tax_amount<?php echo $i;?>" class="form-control tax_amount<?php echo $i;?>" value="" readonly>
               </td>
               <td>
                  <?php
                     
                         $result1 = mysqli_query($con,"SELECT basic_amount FROM main_valuation_add WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id'");
                         if(mysqli_num_rows($result1) > 0){
                         $fetch_rate = mysqli_fetch_object($result1);
                        $rate =  $fetch_rate->basic_amount;
                      }else{
                       $rate=0;
                        // echo $rate;
                      }
                     
                     ?>
                  <input type="text" name="rate<?php echo $i;?>" id="rate<?php echo $i;?>" value="<?php echo $rate;?>" class="form-control">
               </td>
               <td>
                  <select class="form-control si<?php echo $i;?>" name="igst<?php echo $i;?>" id="igst<?php echo $i;?>">
                     <option value="">SELECT IGST</option>
                     <?php
                        $sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";
                        $res_igst = mysqli_query($con,$sql_igst);
                        while ($fetch_igst = mysqli_fetch_object($res_igst)) {?>
                     <option value="<?php echo $fetch_igst->id;?>"><?php echo $fetch_igst->gstslab;?></option>
                     <?php
                        }
                        ?>
                  </select>
               </td>
               <td>
                  <select class="form-control c<?php echo $i;?>" name="cgst<?php echo $i;?>" id="cgst<?php echo $i;?>">
                     <option value="">SELECT CGST</option>
                     <?php
                        $sql_cgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output'";
                        $res1 = mysqli_query($con,$sql_cgst);
                        while($fetch_cgst = mysqli_fetch_object($res1)) {?>
                     <option value="<?php echo $fetch_cgst->id;?>"><?php echo $fetch_cgst->gstslab;?></option>
                     <?php
                        }
                        ?>
                  </select>
               </td>
               <td>
                  <select class="form-control s<?php echo $i;?>" name="sgst<?php echo $i;?>" id="sgst<?php echo $i;?>">
                     <option value="">SELECT SGST</option>
                     <?php
                        $sql_sgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'";
                        $res2 = mysqli_query($con,$sql_sgst);
                        while($fetch_sgst = mysqli_fetch_object($res2)) {?>
                     <option value="<?php echo $fetch_sgst->id;?>"><?php echo $fetch_sgst->gstslab;?></option>
                     <?php
                        }
                        ?>
                  </select>
               </td>
               <td>
                  <input type="text" name="gst_val<?php echo $i;?>" id="gg<?php echo $i;?>" class="form-control gst_val<?php echo $i;?>"  readonly >
               </td>
               <input type="hidden" name="uniq_no<?php echo $i;?>" value="<?php echo $i;?>">
               <td><input type="text" name="amount<?php echo $i;?>" id="amount<?php echo $i;?>" class="form-control amount<?php echo $i;?>" readonly ></td>
               <td>
                  <input type="button" name="add[]" id="add<?php echo $i;?>" class="btn btn-primary" value="DETAILS" style="border-radius: 3rem;">
               </td>
               <script type="text/javascript">
                  $('#igst').css('pointer-events','none');
               </script>
               <script>
                  $(document).ready(function(){
                  $('#igst<?php echo $i;?>').change(function(){
                  var igst = $(this).val();
                  //alert(igst);
                  if( igst != ''){
                  
                  $('#cgst<?php echo $i;?>').css("pointer-events","none"); 
                  $('#sgst<?php echo $i;?>').css("pointer-events","none"); 
                  total_unit = $('#total_unit<?php echo $i;?>').val();
                  rate = $('#tax_amount<?php echo $i;?>').val();
                  //alert(rate);
                  //alert(total_unit);
                  $.ajax({
                  url:'cmc_get_gstvalue.php',
                  data:{igst_val:igst,tunit:total_unit,rate_vlu:rate},
                  type:'POST',
                  success:function(cat){
                  var ss = $.trim(cat);
                  var de = ss;
                  spl = de.split("*");
                  //alert(spl[0]);
                  $('#gg<?php echo $i;?>').val(spl[0]);
                  $('#amount<?php echo $i;?>').val(spl[1]);
                  }
                  });
                  
                  }else{
                  $('#cgst<?php echo $i;?>').css("pointer-events",""); 
                  $('#sgst<?php echo $i;?>').css("pointer-events","");
                  $('#gg<?php echo $i;?>').val('');
                  $('#amount<?php echo $i;?>').val(''); 
                  }
                  
                  });
                  
                  
                  $('#cgst<?php echo $i;?>,#sgst<?php echo $i;?>').change(function(){
                  var a = $('#cgst<?php echo $i;?>').val();
                  var b = $('#sgst<?php echo $i;?>').val();
                  //alert(a);
                  
                  if( a != '' && b != ''){
                  
                  $('#igst<?php echo $i;?>').css("pointer-events","none"); 
                  total_unit = $('#total_unit<?php echo $i;?>').val();
                  rate = $('#rate<?php echo $i;?>').val();
                  cgst = $('#cgst<?php echo $i;?>').val();
                  sgst = $('#sgst<?php echo $i;?>').val();
                  $.ajax({
                  url:'cmc_get_gstvalue.php',
                  data:{cgst_val:cgst,sgst_val:sgst,tunit:total_unit,rate_vlu:rate},
                  type:'POST',
                  success:function(bat){
                  var ss = $.trim(bat);
                  var de = ss;
                  spl = de.split("*");
                  $('#gg<?php echo $i;?>').val(spl[0]);
                  $('#amount<?php echo $i;?>').val(spl[1]);
                  }
                  });
                  }else{
                  $('#igst<?php echo $i;?>').css("pointer-events","");
                  $('#gg<?php echo $i;?>').val('');
                  $('#amount<?php echo $i;?>').val('');
                  }
                  
                  });
                  
                  });
                  
                  
               </script>
               <script>
                  $(document).ready(function(){
                    var clnt_gst = '<?php echo $cll_gst;?>';
                    var st_gst = '<?php echo $sstt_gst;?>';
                    //alert(st_gst);
                    var a = clnt_gst.slice(0, 2);
                    var b = st_gst.slice(0, 2);
                    //alert(b);
                  
                  if(a == b){
                  //alert("hello");
                  $('#igst<?php echo $i;?>').css("pointer-events","none");
                  $('#igst<?php echo $i;?>').val('');
                  
                  $('#ch<?php echo $i;?>').change(function(){
                  
                       
                           $("#tsksbmt").click(function(){
                            $(".si<?php echo $i;?>").prop('required',false);
                            $("#total_unit<?php echo $i;?>").prop('required',false);
                            if($('#ch<?php echo $i;?>').is(":checked")){
                              $(".s<?php echo $i;?>").prop('required',true);
                         var tunt = $('.tu<?php echo $i;?>').val();
                        if(tunt ==''){
                      
                    $('.tu<?php echo $i;?>').css("border","2px solid #ec1313");
                        alert("Please Select Total Unit");
                        $('.tu<?php echo $i;?>').focus();
                        return false;
                  }
                    else {
                  return true;
                  
                  }
                  }
                  else{
                        $(".s<?php echo $i;?>").prop('required',false);
                        $('.tu<?php echo $i;?>').css("border","2px solid #D3D3D3");
                        //$('.tu<?php echo $fetch->habitatname;?>').blur();
                        
                       }
                  });
                    });
                  
                  
                  
                  }else if( a != b){
                  
                  //alert("ksfkhello");
                  $('#cgst<?php echo $i;?>').val(''); 
                  $('#sgst<?php echo $i;?>').val('');
                  $('#igst<?php echo $i;?>').val('');
                  $('#ch<?php echo $i;?>').change(function(){
                         
                           $("#tsksbmt").click(function(){
                            if($('#ch<?php echo $i;?>').is(":checked")){
                              $(".si<?php echo $i;?>").prop('required',true);
                         var tunt = $('.tu<?php echo $i;?>').val();
                        if(tunt ==''){
                      
                    $('.tu<?php echo $i;?>').css("border","2px solid #ec1313");
                        alert("Please Select Total Unit");
                        $('.tu<?php echo $i;?>').focus();
                        return false;
                  }
                    else {
                  return true;
                  
                  }
                  }
                  else{
                        $(".si<?php echo $i;?>").prop('required',false);
                        $('.tu<?php echo $i;?>').css("border","2px solid #D3D3D3");
                        //$('.tu<?php echo $fetch->habitatname;?>').blur();
                        
                       }
                  });
                      
                    })
                  
                  
                  }
                  
                  });
               </script></tr>
            <tr>
               <script>
                  $('#add<?php echo $i;?>').prop('disabled', true);
                      $('#ch<?php echo $i;?>').change(function(){
                      if($('#ch<?php echo $i;?>').is(":checked")){
                      $('#add<?php echo $i;?>').prop('disabled', false);
                  
                      }else{
                      $('#add<?php echo $i;?>').prop('disabled', true);
                      $('#total_unit<?php echo $i;?>').val('');
                      }
                      });
                  $(document).ready(function(){
                  $('#showdetail<?php echo $i;?>').hide();
                  $('#add<?php echo $i;?>').click(function(){
                    $('#showdetail<?php echo $i;?>').slideToggle('2000');
                    
                  
                  });
                  });
                  
                      $('#ch<?php echo $i;?>').change(function(){
                          $('#add_bill').click(function(){
                            $(".si<?php echo $i;?>").prop('required',false);
                            if($('#ch<?php echo $i;?>').is(":checked")){
                            $(".s<?php echo $i;?>").prop('required',true);
                            var tunt = $('.tu<?php echo $i;?>').val();
                              if(tunt ==''){
                  
                              $('.tu<?php echo $i;?>').css("border","2px solid #ec1313");
                              alert("Please Select Total Unit");
                              $('.tu<?php echo $i;?>').focus();
                              return false;
                              }
                              else {
                              return true;
                  
                              }
                            }
                            else{
                            $(".s<?php echo $i;?>").prop('required',false);
                            $('.tu<?php echo $i;?>').css("border","2px solid #D3D3D3");
                            //$('.tu<?php echo $fetch->habitatname;?>').blur();
                  
                            }
                          });
                        });
               </script>
               <td colspan="16">
                  <div class="table-responsive" >
                     <div id="showdetail<?php echo $i;?>">
                        <div class="row">
                           <div class="col-md-2">
                              <!-- <label>BASIC PREVIOUSLY RAISE %</label> -->
                              <input type="hidden" name="basic_prev_prcnt<?php echo $i;?>" id="basic_prev_prcnt<?php echo $i;?>" class="form-control" value="0" readonly>
                           </div>
                           <div class="col-md-2">
                              <!-- <label>BASIC BALANCE %</label> -->
                              <input type="hidden" name="basic_bal_prcnt<?php echo $i;?>" id="basic_bal_prcnt<?php echo $i;?>" class="form-control" value="100%" readonly>
                           </div>
                           <div class="col-md-2">
                              <!-- <label>BASIC REQUEST %</label> -->
                              <input type="hidden" name="req_basic_pay<?php echo $i;?>" id="req_basic_pay<?php echo $i?>" class="form-control req_basic_pay" value="100" onkeyup="calculate_amount(this.id, '<?php echo $i;?>');" readonly>
                           </div>
                           <div class="col-md-2">
                              <!-- <label>GST PREVIOUSLY RAISE %</label> -->
                              <input type="hidden" name="gst_prev_prcnt<?php echo $i;?>" id="gst_prev_prcnt<?php echo $i;?>" class="form-control" value="0" readonly>
                           </div>
                           <div class="col-md-2">
                              <!-- <label>GST BALANCE %</label> -->
                              <input type="hidden" name="gst_bal_prcnt<?php echo $i;?>" id="gst_bal_prcnt<?php echo $i;?>" class="form-control" value="100%" readonly>
                           </div>
                           <div class="col-md-2">
                              <!-- <label>GST REQUEST %</label> -->
                              <input type="hidden" name="req_gst_pay<?php echo $i;?>" id="req_gst_pay<?php echo $i;?>" class="form-control req_gst_pay" value="100" readonly>
                           </div>
                        </div>
                        <table class="table table-striped sstbl"  border="4">
                           <thead style="background: linear-gradient(to right, rgb(99, 99, 99), rgb(162, 171, 88));">
                              <tr>
                                 <th>SLNO</th>
                                 <th>PERIOD</th>
                                 <th>UNIT</th>
                                 <th>PASS</th>
                                 <th>BILLED</th>
                                 <th>YET TO PASS</th>
                                 <th>UNBILLED</th>
                                 <th>RAISE</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php  
                                 //for to get complete date
                                 $habitat=$fetch->habitatname;
                                 $cde = mysqli_query($con,"SELECT x.*,y.*,z.* FROM main_prj_details x,main_prj y,main_valuation_add z WHERE y.project='$prj_id' AND y.sub_project = '$sub_prj_id' AND y.project=z.project_id AND y.sub_project= z.subproject_id AND x.habitat='$habitat' AND x.unique_id = y.unique_id ");
                                 $last = mysqli_query($con,"SELECT x.*,y.*,z.* FROM main_prj x,main_prj_details y,main_valuation_add z WHERE x.id = y.p_id AND x.project = '$prj_id' AND x.sub_project = '$sub_prj_id' AND x.project=z.project_id AND x.sub_project= z.subproject_id AND  y.habitat = '$habitat'ORDER BY y.id DESC LIMIT 1");
                                 if(mysqli_num_rows($last) > 0)
                                 {                           
                                 $fetch_last = mysqli_fetch_object($last);
                                 $last_date = $fetch_last->date ;
                                 }
                                 if(mysqli_num_rows($cde)>0){
                                 // echo"SELECT x.*,y.*,z.*,a.omdate FROM main_valuation_add x,main_prj_details y,main_prj z,main_accept a WHERE z.project='$p_id' AND z.sub_project = '$s_id' AND z.unique_id = y.unique_id AND y.habitat ='$habitat' AND x.project_id = z.project and x.subproject_id = z.sub_project AND x.project_id = a.p_id and x.subproject_id = a.s_id AND y.habitat=a.habitat order by y.id DESC LIMIT 1";
                                 $result = mysqli_query($con,"SELECT x.*,y.*,z.*,a.omdate FROM main_valuation_add x,main_prj_details y,main_prj z,main_accept a WHERE z.project='$prj_id' AND z.sub_project = '$sub_prj_id' AND z.unique_id = y.unique_id AND y.habitat ='$habitat' AND x.project_id = z.project and x.subproject_id = z.sub_project AND x.project_id = a.p_id and x.subproject_id = a.s_id AND y.habitat=a.habitat AND a.omdate!='0000-00-00' order by y.id DESC LIMIT 1");
                                 }
                                 else{
                                 // echo"SELECT x.*,y.*,a.omdate FROM main_valuation_add x,main_prj_add y,main_accept a WHERE x.project_id='$p_id' AND x.subproject_id = '$s_id'AND y.habitatname='$habitat' AND x.project_id = y.project_id and x.subproject_id = y.subprj_id AND x.project_id = a.p_id and x.subproject_id = a.s_id AND y.habitatname=a.habitat";
                                 $result = mysqli_query($con,"SELECT x.*,y.*,a.omdate FROM main_valuation_add x,main_prj_add y,main_accept a WHERE x.project_id='$prj_id' AND x.subproject_id = '$sub_prj_id'AND y.habitatname='$habitat' AND x.project_id = y.project_id and x.subproject_id = y.subprj_id AND x.project_id = a.p_id and x.subproject_id = a.s_id AND y.habitatname=a.habitat AND a.omdate!='0000-00-00'  LIMIT 1");
                                 }
                                 while($fetch1=mysqli_fetch_object($result))
                                 {
                                 
                                 $mode_alt = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$prj_id' AND `subproject_id` = '$sub_prj_id' AND status = '1'");
                                 if(mysqli_num_rows($cde)>0)
                                 {
                                 $last_date=$fetch1->omdate;
                                 }
                                 else{
                                 $last_date=$fetch1->omdate;
                                 }
                                 if(mysqli_num_rows($mode_alt)>0)
                                 {
                                 $fetch_mode = mysqli_fetch_object($mode_alt);
                                 // echo $fetch_mode->mode;

                                 if( $fetch_mode->mode == 'Monthly')
                                 {
                                 $time_period = 1;
                                 }
                                 else if( $fetch_mode->mode == 'Quarterly')
                                 {
                                 $time_period = 3;
                                 }
                                 else if( $fetch_mode->mode == 'Half Yearly')
                                 {
                                 $time_period = 6;
                                 }
                                 else if( $fetch_mode->mode == 'Yearly')
                                 {
                                 $time_period = 12;
                                 }
                                 $duration = $fetch_mode->cmc_per;
                                 $date = new DateTime($last_date);
                                 $date->modify('+'.$duration.'Year');
                                 $last_dur = $date->format('Y-m-d');
                                 $today_date = date('Y-m-d');
                                 if($today_date < $date)
                                 {
                                 if($fetch_mode->mode == 'Monthly')
                                 {
                                 $count = ($duration*12)/1;
                                 }
                                 else if($fetch_mode->mode == 'Quarterly')
                                 {
                                 $count = ($duration*12)/3;
                                 }
                                 else if($fetch_mode->mode == 'Half Yearly')
                                 {
                                 $count = ($duration*12)/6;
                                 }
                                 else if($fetch_mode->mode == 'Yearly')
                                 {
                                 $count = ($duration*12)/12;
                                 }

                                 for($a = 0;$a < $count;$a++)
                                 {
                                 $date = new DateTime($last_date);

                                 $date->modify('+'.$time_period.'month');
                                 $last_date = $date->format('Y-m-d');
                                 // $last_date = new DateTime($date);

                                 // $today_date = date('Y-m-d');

                                 $arr[] = $last_date;
                                 }
                                 $count_all= count($arr);
                                 $today_date = date('Y-m-d');
                                 // $today_date = new DateTime("2021-05-24");

                                 }
                                 }
                                 else{
                                 $last_dur = '0000-00-00';
                                 $arr[]=0;
                                 $count_all= 0;
                                 $arr_normal[] = 0;
                                 $today_date = date('Y-m-d');
                                 }


                                 // $max = 1200;
                                 $newNumbers = array_filter(
                                 $arr,
                                 function ($value) use($today_date) {
                                 return ($value <= $today_date );
                                 }
                                 );

                                 if(!empty($newNumbers))
                                 {
                                 $count = count($newNumbers);
                                 }
                                 else{
                                 $count = 0;
                                 // $newNumbers[]=0;
                                 }
                                 //print_r($newNumbers);


                                 }                


                                 ?> 
                                 <?php
                                 
                                 if(empty($newNumbers))
                                 {
                                 $count = 0;
                                 $qty = 0;
                                 $convert = 0;
                                 $pending = 0;
                                 }
                                 else{
                                 $k = 1;
                                 foreach ($newNumbers as $value) {
                                 ?>
                              <?php
                                 $sql_passed = mysqli_query($con,"SELECT SUM(conversion) AS sm_convert FROM main_bill_conversion WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$fetch->habitatname' AND period_date='$value'");
                                 $fetch_passed = mysqli_fetch_object($sql_passed);
                                 if(isset($fetch_passed->sm_convert)){
                                 $total_conversion = $fetch_passed->sm_convert;
                                 }else{
                                 $total_conversion = '0';
                                 }
                                 $habitate_name=$fetch->habitatname.$k;
                                 $h=$h+1;
                                 ?>
                              <tr>
                                 <td>
                                    <?php echo $k;
                                       if($total_conversion != 0){
                                       ?>
                                    <input type="checkbox" name="check[]" id="check<?php echo $h.$i.$k; ?>" class="chk" value="<?php echo $h.$i.$k;?>">
                                    <?php }else{?>
                                    <input type="checkbox" name="check[]" id="check<?php echo $h.$i.$k; ?>" class="chk" value="<?php echo $h.$i.$k;?>" disabled>
                                    <?php }?>
                                 </td>
                                 <td>
                                    <?php echo $value;?>
                                    <input type="hidden" name="period_dt<?php echo $h.$i.$k;?>" id="period_dt" value="<?php echo $value;?>">
                                 </td>
                                 <td><?php echo $unt;?>
                                    <input type="hidden" name="unit_pr<?php echo $h.$i.$k;?>" id="unit_pr" value="<?php echo $unt;?>">
                                 </td>
                                 <td>
                                    <?php echo $total_conversion;?>
                                    <input type="hidden" name="passed<?php echo $h.$i.$k;?>" id="pass<?php echo $i.$k;?>" value="<?php echo $total_conversion;?>">
                                 </td>
                                 <td>
                                    <input type="hidden" name="unique_no<?php echo $h.$i.$k;?>" value="<?php echo $i;?>">
                                    <input type="hidden" name="habit<?php echo $h.$i.$k;?>" value="<?php echo $fetch->habitatname.$k?>">
                                    <?php
                                       $billed_sql="SELECT  SUM(x.raised_unit) AS sm_raisd FROM coll_cmc_list_details x,coll_cmc_billprint y  WHERE x.period='$value' AND x.unique_no='$i' AND x.habitate='$habitate_name' AND y.approve_status !='3' AND y.approve_status !='6' AND y.approve_status !='9' AND x.app_status !='1' AND x.unique_id=y.unique_id AND y.project_id='$prj_id' AND y.sp_id='$sub_prj_id'";
                                       $sql_billed = mysqli_query($con,$billed_sql);
                                       //echo "ELECT  SUM(x.raised_unit) AS sm_raisd FROM coll_cmc_list_details x,coll_cmc_billprint y WHERE x.period='$value' AND x.unique_id=y.unique_id AND x.habitate='$fetch->habitatname'";
                                       $fetch_billed = mysqli_fetch_object($sql_billed);
                                       if(isset($fetch_billed->sm_raisd)){
                                       $billed = $fetch_billed->sm_raisd;
                                       //echo $billed;
                                       }else{
                                       $billed = '0';
                                       //echo $billed;
                                       }
                                       ?> 
                                    <input type="hidden" name="billedd" value="<?php if(isset($billed)){echo $billed;}?>" id="billed<?php echo $h.$i.$k;?>">
                                    <span id="t_billed<?php echo $h.$i.$k;?>"></span>
                                 </td>
                                 <td>
                                    <?php
                                       $yet_to_pass = $unt - $total_conversion;
                                       if(isset($yet_to_pass)){
                                       echo $yet_to_pass; 
                                       }else{
                                       $yet_to_pas = '0';
                                       echo $yet_to_pass;
                                       }
                                       ?>
                                    <input type="hidden" name="yet_to_pass<?php echo $h.$i.$k;?>" id="yet_to_pass" value="<?php echo $yet_to_pass;?>">
                                 </td>
                                 <td>
                                    <?php
                                       if($billed != ''){
                                       $pending = $total_conversion - $billed;
                                       //echo "hiii";
                                       }else{
                                       $pending = '0';
                                       //echo "hiii";
                                       }
                                       
                                       ?>
                                    <input type="hidden" name="pending_unit" id="pnding_unt<?php echo $h.$i.$k;?>" value="<?php echo $pending;?>">
                                    <span id="t_pending<?php echo $h.$i.$k;?>"></span>
                                 </td>
                                 <td>
                                    <?php
                                       $sql_list = mysqli_query($con,"SELECT z.*,x.* FROM coll_cmc_billprint x,coll_cmc_list_details z WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=z.unique_id AND z.habitate='$fetch->habitatname' AND z.period='$value' AND z.app_status=1");
                                       
                                       //echo "SELECT z.*,x.* FROM coll_cmc_billprint x,coll_cmc_list_details z WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=z.unique_id AND z.habitate='$fetch->habitatname' AND z.period='$value'";
                                       $cnt = mysqli_num_rows($sql_list);
                                       
                                       
                                       if($cnt > 0){
                                       $fetch_list = mysqli_fetch_object($sql_list);
                                       if($fetch_list->approve_status == '1'){
                                       $cnt = 1;
                                       //echo $cnt;
                                       }else{
                                       if($fetch_list->approve_status == '4'){
                                       $cnt = 1;
                                       //echo $cnt;
                                       }else{
                                       $cnt = 2;
                                       //echo $cnt;
                                       }
                                       }
                                       }else{
                                       $cnt = 0;
                                       //echo $cnt;
                                       }
                                       // $cnt = 1;
                                       //   echo  $cnt;
                                       // }else{
                                       //  $cnt = 2;
                                       //   echo  $cnt;
                                       // }
                                       
                                       ?>
                                    <input type="text" name="bill_unit<?php echo $h.$i.$k;?>" class="form-control bu<?php echo $i;?>" style="width:50px;" id="biu<?php echo $h.$i.$k?>">
                                 </td>
                                 <script type="text/javascript">
                                    function calculate_amount(get_id, habitatname)
                                    {
                                     
                                      // alert(get_id+' '+habitatname);
                                      
                                      //alert(check_det_val)
                                      var rate = $('#rate'+<?php echo $i;?>).val();
                                      var gst_val = $('#gst_val'+<?php echo $i;?>).val();
                                    
                                      var req_basic_prcnt = $('#req_basic_pay'+habitatname).val();
                                    
                                      //total unit
                                      var total_unit = $('.tu'+habitatname).val();
                                      //alert(total_unit);
                                      
                                        // console.log(total_unit+' '+rate+' '+req_basic_prcnt);
                                    
                                      var tax_amnt = total_unit * rate * (req_basic_prcnt/100);
                                      //alert('tax_amount'+habitatname);
                                      //$('#total_unit'+habitatname).val(total_unit);
                                      $('.tax_amount'+habitatname).val(tax_amnt);
                                    
                                      
                                    
                                        $('.si'+habitatname).val('');
                                        $('.c'+habitatname).val('');
                                        $('.s'+habitatname).val('');
                                        $('.gst_val'+habitatname).val('');
                                        $('.amount'+habitatname).val('');
                                    }
                                 </script>
                                 <script>
                                    $('#ch<?php echo $i;?>').change(function(){
                                    if($('#ch<?php echo $i;?>').is(":checked")){
                                    $('#biu<?php echo $h.$i.$k?>').val();
                                    }else{
                                    $('#biu<?php echo $h.$i.$k;?>').val('');
                                    }
                                    });
                                    
                                    $(document).ready(function(){
                                    var bll = $('#billed<?php echo $h.$i.$k;?>').val();
                                    //alert(bll);
                                    $('#t_billed<?php echo $h.$i.$k;?>').text(bll);
                                    
                                    var pend = $('#pnding_unt<?php echo $h.$i.$k;?>').val();
                                    $('#t_pending<?php echo $h.$i.$k;?>').text(pend);
                                    });
                                    
                                 </script>
                                 <script>
                                    $(document).ready(function(){
                                    
                                    $('#biu<?php echo $h.$i.$k;?>').prop("readonly",true);
                                    $("#check<?php echo $h.$i.$k;?>").change(function() {
                                    //var unt_rse = $('#unt_raised<?php echo $fetch->habitatname.$k;?>').val();
                                    var pend = $('#pnding_unt<?php echo $h.$i.$k;?>').val();
                                    if($(this).is(":checked")){
                                    //alert($(this).val());
                                    $('#biu<?php echo $h.$i.$k;?>').prop("readonly",false);
                                    
                                    }else{
                                    $('#biu<?php echo $h.$i.$k;?>').prop("readonly",true);
                                    var nqt = $('#biu<?php echo $h.$i.$k;?>').val(); //bill unit value
                                    
                                    var ttlv = $('#total_unit<?php echo $i;?>').val(); //total unit value
                                    
                                    var minv = ttlv-nqt;
                                    $('#total_unit<?php echo $i;?>').val(minv);
                                    $('#biu<?php echo $h.$i.$k;?>').val('');
                                    
                                    }
                                    
                                    if(pend == '0'){
                                    $('#biu<?php echo $h.$i.$k;?>').prop("disabled",true);
                                    }
                                    
                                    }); 
                                    
                                    $('#biu<?php echo $h.$i.$k;?>').keyup(function(){
                                    var unt = $('#biu<?php echo $h.$i.$k;?>').val();
                                    
                                    var orgbilled = $('#billed<?php echo $h.$i.$k;?>').val();
                                    var orgpending = $('#pnding_unt<?php echo $h.$i.$k;?>').val();
                                    //alert(unt);
                                    //var req_basic=$('#req_basic_pay<?php echo $fetch->habitatname;?>').val('');
                                    var pndg = $('#pnding_unt<?php echo $h.$i.$k;?>').val();
                                    pndg1 = Number(pndg);
                                    //alert(pndg1);
                                    unt1 = Number(unt);
                                    var passed = $('#pass<?php echo $h.$i.$k;?>').val();
                                    pass1 = Number(passed);
                                    if(unt1 > pass1){
                                    //alert("Unit Cannot be Grater than quantity");
                                    $('#biu<?php echo $h.$i.$k;?>').val('');
                                    $('#t_billed<?php echo $h.$i.$k;?>').text(orgbilled);
                                    $('#t_pending<?php echo $h.$i.$k;?>').text(orgpending);
                                    alert("Unit Cannot be Grater than quantity");
                                    
                                    }
                                    else if(unt1 > pndg1){
                                    
                                    $('#biu<?php echo $h.$i.$k;?>').val('');
                                    $('#t_billed<?php echo $h.$i.$k;?>').text(orgbilled);
                                    $('#t_pending<?php echo $h.$i.$k;?>').text(orgpending);
                                    alert("Unit Cannot be Grater than Bill Pending");
                                    
                                    }else{
                                    
                                    
                                    var billed = $('#billed<?php echo $h.$i.$k;?>').val();
                                    var total_billed = Number(billed) + Number(unt) ;
                                    $('#t_billed<?php echo $h.$i.$k;?>').text(total_billed);
                                    
                                    var t_pending = $('#pnding_unt<?php echo $h.$i.$k;?>').val();
                                    var total_pending = Number(t_pending) - Number(unt) ;
                                    $('#t_pending<?php echo $h.$i.$k;?>').text(total_pending);
                                    }
                                    
                                    
                                    }); 
                                    
                                    });
                                 </script>
                                 <script>
                                    $(document).ready(function(){
                                    $('#biu<?php echo $h.$i.$k?>').keyup(function(){
                                    //alert($(this).val());
                                    var total = 0;
                                    $('.bu<?php echo $i;?>').each(function(){
                                    if($(this).val() !=''){
                                    var sum =  $(this).val();
                                    total +=parseInt(sum);
                                    
                                    }
                                    });
                                    $('#total_unit<?php echo $i;?>').val(total);
                                    get_calculate_amount('<?php echo $i;?>');
                                    $('#igst<?php echo $i;?>').val('');
                                    $('#gg<?php echo $i;?>').val('');
                                    $('#amount<?php echo $i;?>').val(''); 
                                    
                                    
                                    });
                                    });
                                    
                                    function get_calculate_amount(habitatname)
                                    {
                                    
                                    // alert(get_id+' '+habitatname);
                                    
                                    //alert(check_det_val)
                                    var rate = $('#rate'+<?php echo $i;?>).val();
                                    var gst_val = $('#gst_val'+<?php echo $i;?>).val();
                                    
                                    var req_basic_prcnt = $('#req_basic_pay'+habitatname).val();
                                    
                                    //total unit
                                    var total_unit = $('.tu'+habitatname).val();
                                    //alert(total_unit);
                                    
                                    // console.log(total_unit+' '+rate+' '+req_basic_prcnt);
                                    
                                    var tax_amnt = total_unit * rate * (req_basic_prcnt/100);
                                    //alert('tax_amount'+habitatname);
                                    //$('#total_unit'+habitatname).val(total_unit);
                                    $('.tax_amount'+habitatname).val(tax_amnt);
                                    
                                    
                                    
                                    $('.si'+habitatname).val('');
                                    $('.c'+habitatname).val('');
                                    $('.s'+habitatname).val('');
                                    $('.gst_val'+habitatname).val('');
                                    $('.amount'+habitatname).val('');
                                    }
                                 </script>
                              </tr>
                              <?php $k++;}
                                 unset($arr);
                                 }
                                 
                                 ?>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </td>
            </tr>
            
            <?php $i++; }?>
         </tbody>
      </table>
   </div>
</div>
<?php }else{ ?>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="sst">
   <div class="table-responsive">
      <table class="table table-striped" >
         <thead style="background: #7fffca70;">
            <tr>
               <th>SL.NO</th>
               <th>DIST</th>
               <th>BLOCK</th>
               <th>GP</th>
               <th>VILL</th>
               <th>HABITAT</th>
               <th>UNIT</th>
               <th>TOTAL UNIT</th>
               <th>Taxble Amount</th>
               <th>RATE</th>
               <th>IGST</th>
               <th>CGST</th>
               <th>SGST</th>
               <th>GST VALUE</th>
               <th>AMOUNT</th>
               <th>DETAILS</th>
            </tr>
         </thead>
         <tbody>
            <?php
               //for  mode
               
               $query2 = mysqli_query($con,"SELECT cmc_per,mode FROM main_valuation_add  WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id'");
               $fetch_perioud =  mysqli_fetch_object($query2);
               if(isset($fetch_perioud->cmc_per)){
               $cmc_per  = $fetch_perioud->cmc_per;
               //echo  $cmc_per;
               $mode = $fetch_perioud->mode;
               
               }
               
               
               //for time period
               if(isset($mode)){ 
               //echo $mode; 
               if( $mode == 'Monthly')
               {
               $time_period = 1;
               }
               else if( $mode == 'Quaterly')
               {
               $time_period = 3;
               }
               else if( $mode == 'Half Yearly')
               {
               $time_period = 6;
               }
               else if( $mode == 'Yearly')
               {
               $time_period = 12;
               }
               }
               
               //for no of period
               if(isset($mode)){
               if($mode == 'Monthly'){
               
               $count_per = ($cmc_per * 12)/1;
               //echo $count_per;
               }
               else if($mode == 'Quaterly')
               {
               $count_per = ($cmc_per * 12)/3;
               //echo $count_per;
               }
               else if($mode == 'Half Yearly')
               {
               $count_per = ($cmc_per * 12)/6;
               //echo $count_per;
               }
               else if($mode == 'Yearly')
               {
               $count_per = ($cmc_per * 12)/12;
               //echo $count_per;
               }
               }
               
               
               ?>
            <?php
               $h = 0;
               $y  =1;
               $res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE   y.sp_name = '$sub_prj_id' AND y.sid='$bill_frm' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");
               $count = mysqli_num_rows($res);
               if($count > 0){
               $res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE   y.sp_name = '$sub_prj_id' AND y.sid='$bill_frm' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");
               
               }else{
               $res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM main_prj_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE  z.project_id = '$prj_id' AND z.subprj_id = '$sub_prj_id' AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");
               
               }
               
               while ($fetch = mysqli_fetch_object($res)) {
               if(isset($edit_id)){
               $sql_tt = mysqli_query($con,"SELECT y.* FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=y.unique_id AND y.habitate='$fetch->habitatname' AND x.id='$edit_id'");
               //echo "SELECT y.* FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=y.unique_id AND y.habitate='$fetch->habitatname' AND x.id='$edit_id'";
               $fch = mysqli_fetch_object($sql_tt);
               }
               ?>
            <tr>
               <td><?php echo $y;?>
                  <input type="checkbox" name="chkc[]" value="<?php echo $y;?>" id="ch<?php echo $y;?>" class="chcl" <?php if(isset($fch->habitate)){if($fetch->habitatname ==  $fch->habitate){ echo "checked";}}?>>   
               </td>
               <td><?php echo $fetch->distname;?>
                  <input type="hidden" name="dist<?php echo $y;?>" id="dist<?php echo $y;?>" value="<?php echo $fetch->distid;?>">
               </td>
               <td><?php echo $fetch->blockname;?>
                  <input type="hidden" name="block<?php echo $y;?>" id="block<?php echo $y;?>" value="<?php echo $fetch->blockid;?>">
               </td>
               <td><?php echo $fetch->gpname;?>
                  <input type="hidden" name="gpname<?php echo $y;?>" id="gpname<?php echo $y;?>" value="<?php echo $fetch->gpid;?>">
               </td>
               <td><?php echo $fetch->villagename;?>
                  <input type="hidden" name="village<?php echo $y;?>" id="village<?php echo $y;?>" value="<?php echo $fetch->vllgid;?>">
               </td>
               <td><?php $habitate=$fetch->habitatname; echo $habitate?>
                  <input type="hidden" name="habitate<?php echo $y;?>" class="form-control habit" id="habitate<?php echo $y;?>" value="<?php echo $fetch->habitatname;?>">
               </td>
               <td><?php $unt =  $fetch->qty;echo $unt;?>
                  <input type="hidden" name="unit<?php echo $y;?>" id="unit<?php echo $y;?>" value="<?php echo $unt;?>">
               </td>
               <td>
                  <input type="text" name="total_unit<?php echo $y;?>" id="total_unit<?php echo $y;?>" class="form-control tu<?php echo $y;?>" value="<?php if(isset($fch->total_unit)){ echo $fch->total_unit;}?>">
               </td>
               <td>
                  <input type="text" name="tax_amount<?php echo $y;?>" id="tax_amount<?php echo $y;?>" class="form-control tax_amount<?php echo $y;?>"  value="<?php if (isset($fch->amount) && isset($fch->gst_val)){ $tax_amount=$fch->amount-$fch->gst_val;}else{$tax_amount="";}  echo $tax_amount;?>" >
               </td>
               <td>
                  <?php
                     
                     $result1 = mysqli_query($con,"SELECT basic_amount FROM main_valuation_add WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id'");
                     $fetch_rate = mysqli_fetch_object($result1);
                     $rate =  $fetch_rate->basic_amount;
                     
                     ?>
                  <input type="text" name="rate<?php echo $y;?>" class="form-control" id="rate<?php echo $y;?>" value="<?php echo $rate;?>">
               </td>
               <td>
                  <select class="form-control si<?php echo $y;?>" name="igst<?php echo $y;?>" id="igst<?php echo $y;?>">
                     <?php if(isset($edit_id)){
                        $sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM coll_cmc_billprint x,coll_cmc_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.igst =z.id AND y.habitate = '$fetch->habitatname'");
                        if(mysqli_num_rows($sql_udpt)>0){
                        $fetch_updt = mysqli_fetch_object($sql_udpt);
                        
                        echo '<option value="'. $fetch_updt->igst . '">' . $fetch_updt->gstslab .'</option>';
                        }
                        
                        
                        }
                        ?>
                     <option value="">SELECT IGST</option>
                     <?php
                        $sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";
                        $res_igst = mysqli_query($con,$sql_igst);
                        while ($fetch_igst = mysqli_fetch_object($res_igst)) {?>
                     <option value="<?php echo $fetch_igst->id;?>"><?php echo $fetch_igst->gstslab;?></option>
                     <?php
                        }
                        ?>
                  </select>
               </td>
               <script type="text/javascript">
                  $('#igst').css('pointer-events','none');
               </script>
               <td>
                  <select class="form-control c<?php echo $y;?>" name="cgst<?php echo $y;?>" id="cgst<?php echo $y;?>">
                     <?php if(isset($edit_id)){
                        $sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM coll_cmc_billprint x,coll_cmc_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.cgst =z.id AND y.habitate = '$fetch->habitatname'");
                        if(mysqli_num_rows($sql_udpt)>0){
                        $fetch_updt = mysqli_fetch_object($sql_udpt);
                        
                        echo '<option value="'. $fetch_updt->cgst . '">' . $fetch_updt->gstslab .'</option>';
                        }
                        
                        }
                        ?>
                     <option value="">SELECT CGST</option>
                     <?php
                        $sql_cgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output'";
                        $res1 = mysqli_query($con,$sql_cgst);
                        while($fetch_cgst = mysqli_fetch_object($res1)) {?>
                     <option value="<?php echo $fetch_cgst->id;?>"><?php echo $fetch_cgst->gstslab;?></option>
                     <?php
                        }
                        ?>
                  </select>
               </td>
               <td>
                  <select class="form-control s<?php echo $y;?>" name="sgst<?php echo $y;?>" id="sgst<?php echo $y;?>">
                     <?php if(isset($edit_id)){
                        $sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM coll_cmc_billprint x,coll_cmc_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.sgst =z.id AND y.habitate = '$fetch->habitatname'");
                        if(mysqli_num_rows($sql_udpt)>0){
                        $fetch_updt = mysqli_fetch_object($sql_udpt);
                        
                        echo '<option value="'. $fetch_updt->sgst . '">' . $fetch_updt->gstslab .'</option>';
                        }
                        
                        }
                        ?>
                     <option value="">SELECT SGST</option>
                     <?php
                        $sql_sgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'";
                        $res2 = mysqli_query($con,$sql_sgst);
                        while($fetch_sgst = mysqli_fetch_object($res2)) {?>
                     <option value="<?php echo $fetch_sgst->id;?>"><?php echo $fetch_sgst->gstslab;?></option>
                     <?php
                        }
                        ?>
                  </select>
               </td>
               <td>
                  <input type="text" name="gst_val<?php echo $y;?>" id="gg<?php echo $y;?>" class="form-control gst_val<?php echo $y;?>"  readonly value="<?php if(isset($fch->gst_val)){ echo $fch->gst_val;}?>" >
               </td>
               <td>
                  <input type="hidden" name="uniq_no<?php echo $y;?>" value="<?php echo $y;?>">
                  <input type="text" name="amount<?php echo $y;?>" id="amount<?php echo $y;?>" class="form-control amount<?php echo $y;?>" readonly value="<?php if(isset($fch->amount)){ echo $fch->amount;}?>">
               </td>
               <td><input type="button" name="add[]" id="add<?php echo $y;?>" class="btn btn-primary" value="DETAILS" style="border-radius: 3rem;"></td>
            <tr>
               <script type="text/javascript">
                  $('#igst').css('pointer-events','none');
               </script>
               <script>
                  $(document).ready(function(){
                  
                  
                  
                  $('#igst<?php echo $y;?>').change(function(){
                  var igst = $('#igst<?php echo $y;?>').val();
                  //alert(igst);
                  if( igst != ''){
                  
                  $('#cgst<?php echo $y;?>').css("pointer-events","none"); 
                  $('#sgst<?php echo $y;?>').css("pointer-events","none"); 
                  total_unit = $('#total_unit<?php echo $y;?>').val();
                  rate = $('#tax_amount<?php echo $y;?>').val();
                  //alert(rate);
                  $.ajax({
                  url:'cmc_get_gstvalue.php',
                  data:{igst_val:igst,tunit:total_unit,rate_vlu:rate},
                  type:'POST',
                  success:function(cat){
                  var ss = $.trim(cat);
                  var de = ss;
                  spl = de.split("*");
                  $('#gg<?php echo $y;?>').val(spl[0]);
                  $('#amount<?php echo $y;?>').val(spl[1]);
                  }
                  });
                  
                  }else{
                  $('#cgst<?php echo $y;?>').css("pointer-events",""); 
                  $('#sgst<?php echo $y;?>').css("pointer-events",""); 
                  $('#gg<?php echo $y;?>').val('');
                  $('#amount<?php echo $y;?>').val(''); 
                  }
                  
                  });
                  
                  
                  $('#cgst<?php echo $y;?>,#sgst<?php echo $y;?>').change(function(){
                  var a = $('#cgst<?php echo $y;?>').val();
                  var b = $('#sgst<?php echo $y;?>').val();
                  //alert(a);
                  
                  if( a != '' && b != ''){
                  
                  $('#igst<?php echo $y;?>').css("pointer-events","none"); 
                  total_unit = $('#total_unit<?php echo $y;?>').val();
                  rate = $('#rate<?php echo $y;?>').val();
                  cgst = $('#cgst<?php echo $y;?>').val();
                  sgst = $('#sgst<?php echo $y;?>').val();
                  $.ajax({
                  url:'cmc_get_gstvalue.php',
                  data:{cgst_val:cgst,sgst_val:sgst,tunit:total_unit,rate_vlu:rate},
                  type:'POST',
                  success:function(bat){
                  var ss = $.trim(bat);
                  var de = ss;
                  spl = de.split("*");
                  $('#gg<?php echo $y;?>').val(spl[0]);
                  $('#amount<?php echo $y;?>').val(spl[1]);
                  }
                  });
                  }else{
                  $('#gg<?php echo $y;?>').val('');
                  $('#amount<?php echo $y;?>').val('');
                  }
                  
                  });
                  
                  });
                  
                  
               </script>
               <script>
                  $(document).ready(function(){
                  var clnt_gst = '<?php echo $cll_gst;?>';
                  var st_gst = '<?php echo $sstt_gst;?>';
                  //alert(st_gst);
                  var a = clnt_gst.slice(0, 2);
                  var b = st_gst.slice(0, 2);
                  //alert(b);
                  
                  if(a == b){
                  //alert("hello");
                  //alert("hello");
                  //$('#igst<?php echo $y;?>').css("pointer-events","none");
                  //$('#igst<?php echo $y;?>').val('');
                  $('#cgst<?php echo $y;?>').css("pointer-events","none"); 
                  $('#sgst<?php echo $y;?>').css("pointer-events","none"); 
                  $('#cgst<?php echo $y;?>').val(''); 
                  $('#sgst<?php echo $y;?>').val('');
                  
                  $('#ch<?php echo $y;?>').change(function(){
                  
                  
                  $("#tsksbmt").click(function(){
                  $(".si<?php echo $y;?>").prop('required',false);
                  if($('#ch<?php echo $y;?>').is(":checked")){
                  $(".s<?php echo $y;?>").prop('required',true);
                  var tunt = $('.tu<?php echo $y?>').val();
                  if(tunt ==''){
                  
                  $('.tu<?php echo $y;?>').css("border","2px solid #ec1313");
                  alert("Please Select Total Unit");
                  $('.tu<?php echo $y;?>').focus();
                  return false;
                  }
                  else {
                  return true;
                  
                  }
                  }
                  else{
                  $(".s<?php echo $y;?>").prop('required',false);
                  $('.tu<?php echo $y;?>').css("border","2px solid #D3D3D3");
                  //$('.tu<?php echo $fetch->habitatname;?>').blur();
                  
                  }
                  });
                  
                  });
                  
                  
                  
                  }else if( a != b){
                  
                  //alert("ksfkhello");
                  $('#cgst<?php echo $y;?>').css("pointer-events","none"); 
                  $('#sgst<?php echo $y;?>').css("pointer-events","none"); 
                  $('#cgst<?php echo $y;?>').val(''); 
                  $('#sgst<?php echo $y;?>').val('');
                  $('#ch<?php echo $y;?>').change(function(){
                  
                  
                  
                  
                  $("#tsksbmt").click(function(){
                  if($('#ch<?php echo $y;?>').is(":checked")){
                  $(".si<?php echo $y;?>").prop('required',true);
                  var tunt = $('.tu<?php echo $y;?>').val();
                  if(tunt ==''){
                  
                  $('.tu<?php echo $y;?>').css("border","2px solid #ec1313");
                  alert("Please Select Total Unit");
                  $('.tu<?php echo $y;?>').focus();
                  return false;
                  }
                  else {
                  return true;
                  
                  }
                  }
                  else{
                  $(".si<?php echo $y;?>").prop('required',false);
                  $('.tu<?php echo $y;?>').css("border","2px solid #D3D3D3");
                  //$('.tu<?php echo $fetch->habitatname;?>').blur();
                  
                  }
                  });
                  
                  })
                  
                  
                  }
                  
                  });
               </script> 
            <tr>
               <script>
                  $(document).ready(function(){
                    $('#showdetail<?php echo $y;?>').hide();
                    $('#add<?php echo $y;?>').click(function(){
                    $('#showdetail<?php echo $y;?>').slideToggle('2000');
                  
                  
                    });
                  });
               </script>
               <?php if(isset($edit_id)){?>
               <script>
                  $(document).ready(function(){
                    if($('#ch<?php echo $y;?>').is(":checked")){
                    $('#add<?php echo $y;?>').prop('disabled', false);
                  
                    }else{
                    $('#add<?php echo $y;?>').prop('disabled', true);
                    $('#total_unit<?php echo $y;?>').val('');
                    }
                  });
                  $('#ch<?php echo $y;?>').change(function(){
                  if($('#ch<?php echo $y;?>').is(":checked")){
                  $('#add<?php echo $y;?>').prop('disabled', false);
                  
                  }else{
                  $('#add<?php echo $y;?>').prop('disabled', true);
                  //$('#total_unit<?php echo $y;?>').val('');
                  }
                  });
                  $('#ch<?php echo $y;?>').change(function(){
                    $('#add_bill').click(function(){
                      $(".si<?php echo $y;?>").prop('required',false);
                      if($('#ch<?php echo $y;?>').is(":checked")){
                      $(".s<?php echo $y;?>").prop('required',true);
                      var tunt = $('.tu<?php echo $y;?>').val();
                        if(tunt ==''){
                  
                        $('.tu<?php echo $y;?>').css("border","2px solid #ec1313");
                        alert("Please Select Total Unit");
                        $('.tu<?php echo $y;?>').focus();
                        return false;
                        }
                        else {
                        return true;
                  
                        }
                      }
                      else{
                      $(".s<?php echo $y;?>").prop('required',false);
                      $('.tu<?php echo $y;?>').css("border","2px solid #D3D3D3");
                      //$('.tu<?php echo $fetch->habitatname;?>').blur();
                  
                      }
                    });
                  });
               </script>
               <?php }?>
               <td colspan="16">
                  <div class="table-responsive" >
                     <div id="showdetail<?php echo $y;?>">
                        <div class="row">
                           <div class="col-md-2">
                              <!-- <label>BASIC PREVIOUSLY RAISE %</label> -->
                              <input type="hidden" name="basic_prev_prcnt<?php echo $y;?>" id="basic_prev_prcnt<?php echo $y;?>" class="form-control" value="0" readonly>
                           </div>
                           <div class="col-md-2">
                              <!-- <label>BASIC BALANCE %</label> -->
                              <input type="hidden" name="basic_bal_prcnt<?php echo $y;?>" id="basic_bal_prcnt<?php echo $y;?>" class="form-control" value="100%" readonly>
                           </div>
                           <div class="col-md-2">
                              <!-- <label>BASIC REQUEST %</label> -->
                              <input type="hidden" name="req_basic_pay<?php echo $y;?>" id="req_basic_pay<?php echo $y;?>" class="form-control req_basic_pay" value="<?php if(isset($fch->basic_req_prcnt)){echo $fch->basic_req_prcnt;}else{?>100<?php }?>" onkeyup="calculate_amount(this.id, '<?php echo $y;?>');" readonly>
                           </div>
                           <div class="col-md-2">
                              <!-- <label>GST PREVIOUSLY RAISE %</label> -->
                              <input type="hidden" name="gst_prev_prcnt<?php echo $y;?>" id="gst_prev_prcnt<?php echo $y;?>" class="form-control" value="0" readonly>
                           </div>
                           <div class="col-md-2">
                              <!-- <label>GST BALANCE %</label> -->
                              <input type="hidden" name="gst_bal_prcnt<?php echo $fetch->habitatname;?>" id="gst_bal_prcnt<?php echo $y;?>" class="form-control" value="100%" readonly>
                           </div>
                           <div class="col-md-2">
                              <!-- <label>GST REQUEST %</label> -->
                              <input type="hidden" name="req_gst_pay<?php echo $y;?>" id="req_gst_pay<?php echo $y;?>" class="form-control req_gst_pay" value="100" readonly>
                           </div>
                        </div>
                        <table class="table table-striped sstbl" border="4">
                           <thead style="background: linear-gradient(to right, rgb(99, 99, 99), rgb(162, 171, 88));">
                              <tr>
                                 <th>SLNO</th>
                                 <th>PERIOD</th>
                                 <th>UNIT</th>
                                 <th>PASS</th>
                                 <th>BILLED</th>
                                 <th>YET TO PASS</th>
                                 <th>UNBILLED</th>
                                 <th>RAISE</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php  
                                 $habitat=$fetch->habitatname;
                                 $cde = mysqli_query($con,"SELECT x.*,y.*,z.* FROM main_prj_details x,main_prj y,main_valuation_add z WHERE y.project='$prj_id' AND y.sub_project = '$sub_prj_id' AND y.project=z.project_id AND y.sub_project= z.subproject_id AND x.habitat='$habitat' AND x.unique_id = y.unique_id ");
                                 $last = mysqli_query($con,"SELECT x.*,y.*,z.* FROM main_prj x,main_prj_details y,main_valuation_add z WHERE x.id = y.p_id AND x.project = '$prj_id' AND x.sub_project = '$$sub_prj_id' AND y.project=z.project_id AND y.sub_project= z.subproject_id AND  y.habitat = '$habitat'ORDER BY y.id DESC LIMIT 1");
                                 if(mysqli_num_rows($last) > 0)
                                 {                           
                                 $fetch_last = mysqli_fetch_object($last);
                                 $last_date = $fetch_last->date ;
                                 }
                                 if(mysqli_num_rows($cde)>0){
                                 $result = mysqli_query($con,"SELECT x.*,y.*,z.*,a.update_date FROM main_valuation_add x,main_prj_details y,main_prj z,main_accept a WHERE z.project='$prj_id' AND z.sub_project = '$sub_prj_id' AND z.unique_id = y.unique_id AND y.habitat ='$habitat' AND x.project_id = z.project and x.subproject_id = z.sub_project AND x.project_id = a.p_id and x.subproject_id = a.s_id AND y.habitat=a.habitat order by y.id DESC LIMIT 1");
                                 }
                                 else{
                                 $result = mysqli_query($con,"SELECT x.*,y.*,a.update_date FROM main_valuation_add x,main_prj_add y,main_accept a WHERE x.project_id='$prj_id' AND x.subproject_id = '$sub_prj_id'AND y.habitatname='$habitat' AND x.project_id = y.project_id and x.subproject_id = y.subprj_id AND x.project_id = a.p_id and x.subproject_id = a.s_id AND y.habitatname=a.habitat  LIMIT 1");
                                 }
                                 while($fetch1=mysqli_fetch_object($result))
                                 {
                                 
                                 $mode_alt = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$prj_id' AND `subproject_id` = '$sub_prj_id' AND status = '1'");
                                 if(mysqli_num_rows($cde)>0)
                                 {
                                 $last_date=$fetch1->update_date;
                                 }
                                 else{
                                 $last_date=$fetch1->update_date;
                                 }
                                 if(mysqli_num_rows($mode_alt)>0)
                                 {
                                 $fetch_mode = mysqli_fetch_object($mode_alt);

                                 if( $fetch_mode->mode == 'Monthly')
                                 {
                                 $time_period = 1;
                                 }
                                 else if( $fetch_mode->mode == 'Quarterly')
                                 {
                                 $time_period = 3;
                                 }
                                 else if( $fetch_mode->mode == 'Half Yearly')
                                 {
                                 $time_period = 6;
                                 }
                                 else if( $fetch_mode->mode == 'Yearly')
                                 {
                                 $time_period = 12;
                                 }
                                 $duration = $fetch_mode->cmc_per;
                                 $date = new DateTime($last_date);
                                 $date->modify('+'.$duration.'Year');
                                 $last_dur = $date->format('Y-m-d');
                                 $today_date = date('Y-m-d');
                                 if($today_date < $date)
                                 {
                                 if($fetch_mode->mode == 'Monthly')
                                 {
                                 $count = ($duration*12)/1;
                                 }
                                 else if($fetch_mode->mode == 'Quarterly')
                                 {
                                 $count = ($duration*12)/3;
                                 }
                                 else if($fetch_mode->mode == 'Half Yearly')
                                 {
                                 $count = ($duration*12)/6;
                                 }
                                 else if($fetch_mode->mode == 'Yearly')
                                 {
                                 $count = ($duration*12)/12;
                                 }

                                 for($a = 0;$a < $count;$a++)
                                 {
                                 $date = new DateTime($last_date);

                                 $date->modify('+'.$time_period.'month');
                                 $last_date = $date->format('Y-m-d');

                                 $arr[] = $last_date;
                                 }
                                 $count_all= count($arr);
                                 $today_date = date('Y-m-d');

                                 }
                                 }
                                 else{
                                 $last_dur = '0000-00-00';
                                 $arr[]=0;
                                 $count_all= 0;
                                 $arr_normal[] = 0;
                                 $today_date = date('Y-m-d');
                                 }

                                 $newNumbers = array_filter(
                                 $arr,
                                 function ($value) use($today_date) {
                                 return ($value <= $today_date );
                                 }
                                 );

                                 if(!empty($newNumbers))
                                 {
                                 $count = count($newNumbers);
                                 }
                                 else{
                                 $count = 0;
                                 }


                                 }                


                                 ?> 
                                 <?php
                                 
                                 if(empty($newNumbers))
                                 {
                                 $count = 0;
                                 $qty = 0;
                                 $convert = 0;
                                 $pending = 0;
                                 }
                                 else{
                                 $k = 1;
                                 foreach ($newNumbers as $value) {
                                 $list_sql="SELECT z.*,x.* FROM coll_cmc_billprint x,coll_cmc_list_details z WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=z.unique_id AND z.habitate='$fetch->habitatname$k' AND z.period='$value' AND x.id='$edit_id'";
                                 $sql_list = mysqli_query($con,$list_sql);
                                 $fetch_list = mysqli_fetch_object($sql_list);
                                 $h=$h+1;
                                 ?>
                              <tr>
                                 <td><?php echo $k;?><input type="checkbox" name="check[]" id="check<?php echo $h.$y.$k; ?>" class="chk" value="<?php if(isset($fetch_list->habitate)){echo $h.$y.$k;}else{echo $h.$y.$k;}?>" <?php if(isset($fetch_list->habitate)){if($fetch->habitatname.$k == $fetch_list->habitate){echo "checked";}}?>></td>
                                 <td><?php echo $value;?>
                                    <input type="hidden" name="period_dt<?php echo $h.$y.$k;?>" id="period_dt" value="<?php echo $value;?>">
                                 </td>
                                 <td><?php echo $unt;?>
                                    <input type="hidden" name="unit_pr<?php echo $h.$y.$k;?>" id="unit_pr" value="<?php echo $unt;?>">
                                 </td>
                                 <td>
                                    <?php
                                       $sql_passed = mysqli_query($con,"SELECT SUM(conversion) AS sm_convert FROM main_bill_conversion WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$fetch->habitatname' AND period_date='$value'");
                                       $fetch_passed = mysqli_fetch_object($sql_passed);
                                       if(isset($fetch_passed->sm_convert)){
                                       $total_conversion = $fetch_passed->sm_convert;
                                       echo  $total_conversion;
                                       }else{
                                       $total_conversion = '0';
                                       echo $total_conversion;
                                       }
                                       
                                       ?>
                                    <input type="hidden" name="passed<?php echo $h.$y.$k;?>" id="pass<?php echo $y.$k;?>" value="<?php echo $total_conversion;?>">
                                 </td>
                                 <td>
                                    <input type="hidden" name="unique_no<?php echo $h.$y.$k;?>" value="<?php echo $y;?>">
                                    <input type="hidden" name="habit<?php echo $h.$y.$k;?>" value="<?php echo $fetch->habitatname.$k;?>">
                                    <?php
                                       if(isset($fetch_list->unique_id)){
                                       $habitate_real=$fetch_list->habitate;
                                       $sql_bill="SELECT  SUM(raised_unit) AS sm_raisd FROM coll_cmc_list_details  WHERE period='$value' AND unique_no='$y' AND habitate='$habitate_real' AND unique_id='$fetch_list->unique_id' AND app_status='0'";
                                       $sql_billed = mysqli_query($con,$sql_bill);
                                       $fetch_billed = mysqli_fetch_object($sql_billed);
                                       //echo "SELECT  SUM(raised_unit) AS sm_raisd FROM coll_cmc_list_details  WHERE period='$value'  AND habitate='$fetch->habitatname' AND unique_id='$fetch_list->unique_id'";
                                       if(isset($fetch_billed->sm_raisd)){
                                       $billed = $fetch_billed->sm_raisd;
                                       //echo $billed;
                                       }else{
                                       $billed = '0';
                                       }
                                       }
                                       
                                       //echo "SELECT  SUM(raised_unit) AS sm_raisd FROM coll_cmc_list_details  WHERE period='$value'  AND habitate='$fetch->habitatname' AND unique_id='$fetch_list->unique_id'";
                                       else{
                                       $billed = '0';
                                       //echo $billed;
                                       }
                                       if(isset($fetch_list->habitate) && isset($fetch_list->unique_id)){
                                       $query1="SELECT SUM(raised_unit) AS sm_raisd FROM coll_cmc_list_details WHERE period='$value' AND habitate='$fetch_list->habitate' AND unique_id!='$fetch_list->unique_id' AND app_status='0'";
                                       $sql_final = mysqli_query($con,$query1);
                                       }else{
                                       $query2="SELECT SUM(raised_unit) AS sm_raisd FROM coll_cmc_list_details WHERE period='$value' AND habitate='$fetch->habitatname$k' AND app_status='0'";
                                       $sql_final = mysqli_query($con,$query2);
                                       }
                                       $fetch_final = mysqli_fetch_object($sql_final);
                                       
                                       if(mysqli_num_rows($sql_final) > 0){?>
                                    <input type="hidden" name="billeddorg" value="<?php if(isset($fetch_final->sm_raisd)){echo $fetch_final->sm_raisd;}?>" id="billeddorg<?php echo $h.$y.$k;?>">
                                    <input type="hidden" name="billedd" value="<?php if(isset($fetch_final->sm_raisd)){echo $fetch_final->sm_raisd;}?>" id="billed<?php echo $h.$y.$k;?>">
                                    <?php }else{?>
                                    <input type="hidden" name="billedd" value="<?php if(isset($billed)){echo $billed;}?>" id="billed<?php echo $h.$y.$k;?>">
                                    <?php }
                                       ?> 
                                    <span id="t_billed<?php echo $h.$y.$k;?>"></span>
                                 </td>
                                 <td>
                                    <?php
                                       $yet_to_pass = $unt - $total_conversion;
                                       if(isset($yet_to_pass)){
                                       echo $yet_to_pass; 
                                       }else{
                                       $yet_to_pas = 0;
                                       echo $yet_to_pass;
                                       }
                                       ?>
                                    <input type="hidden" name="yet_to_pass<?php echo $h.$y.$k;?>" id="yet_to_pass" value="<?php echo $yet_to_pass;?>">
                                 </td>
                                 <td>
                                    <?php
                                       if($billed != ''){
                                       $pending = $total_conversion - $billed;
                                       //echo $pending;
                                       }else{
                                       $pending = '0';
                                       //echo $pending;
                                       }
                                       
                                       ?>
                                    <input type="hidden" name="pending_unit" id="pnding_unt<?php echo $y.$k;?>" value="<?php echo $pending;?>">
                                    <input type="hidden" name="originalpending_unit" id="originalpending_unit<?php echo $h.$y.$k;?>" value="">
                                    <span id="t_pending<?php echo $h.$y.$k;?>"></span>
                                 </td>
                                 <td>
                                    <!--  <?php
                                       if( $fetch_list->first_approve_status == 1 AND $fetch_list->first_approve_status== 1){
                                       echo "hello";
                                       }
                                       ?> -->
                                    <input type="text" name="bill_unit<?php echo $y.$k;?>" class="form-control bu<?php echo $y;?>" style="width:50px;" id="biu<?php echo $h.$y.$k?>" value="<?php if(isset($billed)){echo $billed;}?>">
                                 </td>
                                 <script>
                                    $('#ch<?php echo $y;?>').change(function(){
                                    if($('#ch<?php echo $y;?>').is(":checked")){
                                    
                                    Reset_details('<?php echo $y;?>');
                                    }else{
                                    $('#total_unit<?php echo $y;?>').val('');
                                    $('#biu<?php echo $h.$y.$k;?>').val('');
                                    $('#check<?php echo $h.$y.$k; ?>').prop('checked', false);
                                    $('#biu<?php echo $h.$y.$k;?>').prop("readonly",true);
                                    $('#cgst<?php echo $y;?>').val(''); 
                                    $('#sgst<?php echo $y;?>').val('');
                                    $('#igst<?php echo $y;?>').val('');
                                    $('#gg<?php echo $y;?>').val('');
                                    $('#amount<?php echo $y;?>').val('');
                                    }
                                    });
                                    
                                    function Reset_details(habitate){
                                      var a=1;
                                      $('.chk').each(function(){
                                      var unt = $('#biu'+habitate+a).val();
                                     
                                      var passed = $('#pass'+habitate+a).val();
                                      pass1 = Number(passed);
                                    
                                    
                                      var blll = $('#billeddorg'+habitate+a).val();
                                      //alert(blll);
                                      var total_billed = Number(blll) + Number(unt) ;
                                      $('#t_billed'+habitate+a).text(total_billed);
                                      $('#billed'+habitate+a).val(total_billed);
                                      ttl = $('#billed'+habitate+a).val();
                                      var total_pending = Number(passed) - Number(ttl) ;
                                      $('#t_pending'+habitate+a).text(total_pending);
                                      $('#pnding_unt'+habitate+a).text(total_pending);
                                    
                                      a++;
                                      });
                                    }
                                 </script>
                                 <script>
                                    $(document).ready(function(){
                                    
                                    if($("#check<?php echo $h.$y.$k;?>").attr("checked")){
                                    $('#biu<?php echo $h.$y.$k;?>').prop("readonly",false);
                                    }else{
                                    $('#biu<?php echo $h.$y.$k;?>').prop("readonly",true);
                                    $('#biu<?php echo $h.$y.$k;?>').val('');
                                    }
                                    $("#check<?php echo $h.$y.$k;?>").change(function() {
                                    //var unt_rse = $('#unt_raised<?php echo $fetch->habitatname.$k;?>').val();
                                    var pend = $('#pnding_unt<?php echo $h.$y.$k;?>').val();
                                    if($(this).is(":checked")){
                                    //alert($(this).val());
                                    $('#biu<?php echo $h.$y.$k;?>').prop("readonly",false);
                                    }else{
                                    $('#biu<?php echo $h.$y.$k;?>').prop("readonly",true);
                                    var nqt = $('#biu<?php echo $h.$y.$k;?>').val(); //bill unit value
                                    
                                    var ttlv = $('#total_unit<?php echo $y;?>').val(); //total unit value
                                    
                                    var minv = ttlv-nqt;
                                    $('#total_unit<?php echo $y;?>').val(minv);
                                    $('#biu<?php echo $h.$y.$k;?>').val('');
                                    
                                    }
                                    
                                    if(pend == '0'){
                                    $('#biu<?php echo $h.$y.$k;?>').prop("disabled",true);
                                    }
                                    
                                    });
                                    
                                    var bll = $('#billeddorg<?php echo $h.$y.$k;?>').val();
                                    var bilunt = $('#biu<?php echo $h.$y.$k;?>').val();
                                    
                                    //alert(bll);
                                    var tbl = Number(bll) + Number(bilunt) ;
                                    $('#t_billed<?php echo $h.$y.$k;?>').text(tbl);
                                    $('#billed<?php echo $h.$y.$k;?>').val(tbl);
                                    var passed = $('#pass<?php echo $h.$y.$k;?>').val();
                                    var bld = $('#t_billed<?php echo $h.$y.$k;?>').text();
                                    
                                    var total_pending = Number(passed) - Number(bld);
                                    //alert(b);
                                    
                                    $('#t_pending<?php echo $h.$y.$k;?>').text(total_pending);
                                    $('#pnding_unt<?php echo $h.$y.$k;?>').val(total_pending);
                                    
                                    //previous pending 
                                    var prv_billed = $('#billeddorg<?php echo $h.$y.$k;?>').val();
                                    
                                    prv_pending =  Number(passed) - Number(prv_billed);
                                    $('#originalpending_unit<?php echo $h.$y.$k;?>').val(prv_pending);
                                    
                                    });
                                    
                                    
                                    
                                    $('#biu<?php echo $h.$y.$k;?>').keyup(function(){
                                    var unt = $('#biu<?php echo $h.$y.$k;?>').val();
                                    
                                    //alert(unt);
                                    var orgbilled = $('#billed<?php echo $h.$y.$k;?>').val();
                                    var orgpending = $('#pnding_unt<?php echo $h.$y.$k;?>').val();
                                    //alert(unt);
                                    var pndg = $('#pnding_unt<?php echo $h.$y.$k;?>').val();
                                    pndg1 = Number(pndg);
                                    //alert(pndg1);
                                    unt1 = Number(unt);
                                    var passed = $('#pass<?php echo $h.$y.$k;?>').val();
                                    pass1 = Number(passed);
                                    var prv_pending = $('#originalpending_unit<?php echo $h.$y.$k;?>').val();
                                    if(unt1 > pass1){
                                    
                                    $('#t_billed<?php echo $h.$y.$k;?>').text(0);
                                    $('#t_pending<?php echo $h.$y.$k;?>').text(orgpending);
                                    alert("Unit Cannot be Grater than quantity");
                                    $('#biu<?php echo $h.$y.$k;?>').val('');
                                    $('#billed<?php echo $h.$y.$k;?>').val(0);
                                    var b =$('#billed<?php echo $h.$y.$k;?>').val();
                                    var total_pending = Number(passed) - Number(b) ;
                                    $('#t_pending<?php echo $h.$y.$k;?>').text(total_pending);
                                    
                                    }
                                    else if(unt1 > prv_pending){
                                    $('#biu<?php echo $h.$y.$k;?>').val('');
                                    alert("Unit Cannot be Grater than Bill Pending");
                                    }
                                    else{
                                    
                                    
                                    
                                    
                                    
                                    var blll = $('#billeddorg<?php echo $h.$y.$k;?>').val();
                                    //alert(blll);
                                    var total_billed = Number(blll) + Number(unt) ;
                                    $('#t_billed<?php echo $h.$y.$k;?>').text(total_billed);
                                    $('#billed<?php echo $h.$y.$k;?>').val(total_billed);
                                    ttl = $('#billed<?php echo $h.$y.$k;?>').val();
                                    var total_pending = Number(passed) - Number(ttl) ;
                                    $('#t_pending<?php echo $h.$y.$k;?>').text(total_pending);
                                    $('#pnding_unt<?php echo $h.$y.$k;?>').text(total_pending);
                                    
                                    
                                    }
                                    
                                    
                                    
                                    }); 
                                    
                                 </script>
                                 <script>
                                    $(document).ready(function(){
                                      $('#biu<?php echo $h.$y.$k?>').keyup(function(){
                                        //alert($(this).val());
                                      //var req_basic=$('#req_basic_pay<?php echo $fetch->habitatname;?>').val('');
                                       var total = 0;
                                        $('.bu<?php echo $y;?>').each(function(){
                                          if($(this).val() !=''){
                                            var sum =  $(this).val();
                                            //alert(sum);
                                            total +=parseInt(sum);
                                    
                                          }
                                        });
                                        alert
                                        $('#total_unit<?php echo $y;?>').val(total);
                                        get_calculate_amount('<?php echo $y;?>');
                                        //Get_grand_total('<?php echo $habitate;?>');
                                      });
                                    });
                                 </script>
                                 <script type="text/javascript">
                                    function calculate_amount(get_id,habitatname)
                                    {
                                    
                                    // alert(get_id+' '+habitatname);
                                    
                                    //alert(check_det_val)
                                    var rate = $('#rate'+<?php echo $y;?>).val();
                                    var gst_val = $('#gst_val'+<?php echo $y;?>).val();
                                    
                                    var req_basic_prcnt = $('#req_basic_pay'+habitatname).val();
                                    
                                    //total unit
                                    var total_unit = $('.tu'+habitatname).val();
                                    //alert(total_unit);
                                    
                                    // console.log(total_unit+' '+rate+' '+req_basic_prcnt);
                                    
                                    var tax_amnt = total_unit * rate * (req_basic_prcnt/100);
                                    //alert('tax_amount'+habitatname);
                                    //$('#total_unit'+habitatname).val(total_unit);
                                    $('.tax_amount'+habitatname).val(tax_amnt);
                                    
                                    
                                    
                                    $('.si'+habitatname).val('');
                                    $('.c'+habitatname).val('');
                                    $('.s'+habitatname).val('');
                                    $('.gst_val'+habitatname).val('');
                                    $('.amount'+habitatname).val('');
                                    }
                                    
                                    function get_calculate_amount(habitatname)
                                    {
                                    
                                    // alert(get_id+' '+habitatname);
                                    
                                    //alert(check_det_val)
                                    var rate = $('#rate'+<?php echo $y;?>).val();
                                    var gst_val = $('#gst_val'+<?php echo $y;?>).val();
                                    
                                    var req_basic_prcnt = $('#req_basic_pay'+habitatname).val();
                                    
                                    //total unit
                                    var total_unit = $('.tu'+habitatname).val();
                                    //alert(total_unit);
                                    
                                    // console.log(total_unit+' '+rate+' '+req_basic_prcnt);
                                    
                                    var tax_amnt = total_unit * rate * (req_basic_prcnt/100);
                                    //alert('tax_amount'+habitatname);
                                    //$('#total_unit'+habitatname).val(total_unit);
                                    $('.tax_amount'+habitatname).val(tax_amnt);
                                    
                                    
                                    
                                    $('.si'+habitatname).val('');
                                    $('.c'+habitatname).val('');
                                    $('.s'+habitatname).val('');
                                    $('.gst_val'+habitatname).val('');
                                    $('.amount'+habitatname).val('');
                                    }
                                    
                                    $('#igst<?php echo $y;?>').change(function(){
                                    var igst = $(this).val();
                                    //alert(igst);
                                    if( igst != ''){
                                    
                                    $('#cgst<?php echo $y;?>').css("pointer-events","none"); 
                                    $('#sgst<?php echo $y;?>').css("pointer-events","none"); 
                                    total_unit = $('#total_unit<?php echo $y;?>').val();
                                    rate = $('#tax_amount<?php echo $y;?>').val();
                                    //alert(rate);
                                    $.ajax({
                                    url:'cmc_get_gstvalue.php',
                                    data:{igst_val:igst,tunit:total_unit,rate_vlu:rate},
                                    type:'POST',
                                    success:function(cat){
                                    var ss = $.trim(cat);
                                    var de = ss;
                                    spl = de.split("*");
                                    $('#gg<?php echo $y;?>').val(spl[0]);
                                    $('#amount<?php echo $y;?>').val(spl[1]);
                                    Get_grand_total('<?php echo $y;?>');
                                    }
                                    });
                                    
                                    }else{
                                    
                                    $('#gg<?php echo $y;?>').val('');
                                    $('#amount<?php echo $y;?>').val(''); 
                                    }
                                    
                                    });
                                 </script>
                              </tr>
                              <?php $k++;}
                                 unset($arr);
                                 }
                                 
                                 ?>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </td>
            </tr>
            </tr>
            <?php $y++; }?>
         </tbody>
      </table>
   </div>
</div>
<?php } ?>