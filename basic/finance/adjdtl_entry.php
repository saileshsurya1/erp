<?php 
   require_once('../auth.php');
   require_once('../config.php');   
   ?>
<script>
   $(document).ready(function() {
       var max_fields      = 100; 
       var wrapper         = $("#aptbl"); 
       var add_button      = $(".addv");
       var x = 1;    
       $(add_button).click(function(e){ 
      
           e.preventDefault();
         
          if(x < max_fields){ 
                    x++; 
            
            $(wrapper).append('<tr id="demo"><td><select name="dbcd[]" id="dbcd" class="form-control dbcd" required><option value="">---Select---</option><option value="1">Debit</option><option value="2">Credit</option></select></td><td><select name="ityp[]" id="ityp'+x+'" class="form-control" required onchange="getName(this.value , '+x+')"><option value="">---Select---</option><?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'"); while ($fthbms = mysqli_fetch_object($getbmsqr)) { ?> <option value="<?php echo $fthbms->id; ?>"><?php echo $fthbms->subtypenm; ?></option> <?php } ?></select></td><td><div class="getnm'+x+'"><select name="nm[]" id="nm" class="form-control" onchange="get_prjdtls(this.value, '+x+');" required><option value="">---Select---</option></select></div><div class="row" style="margin-top: 10px;display:none;" id="show_epc_resco'+x+'"><div class="col-md-3"><select name="trans_for[]" id="trans_for'+x+'" class="form-control" onchange="show_rescodtls(this.value,'+x+')"><option value="">---Select---</option><option value="1">EPC</option><option value="2">RESCO</option></select></div><div id="showresco_dtls'+x+'" style="display:none;"><div class="col-md-3"><select name="prj[]" id="prj'+x+'" class="form-control" onchange="get_subprjdtls(this.value, '+x+')"><option value="">---Select---</option></select></div><div class="col-md-3"><select name="subprj[]" id="subprj'+x+'" class="form-control" onchange="get_untnmdtls(this.value, '+x+')"><option value="">---Select---</option></select></div><div class="col-md-3"><select name="unit[]" id="unit'+x+'" class="form-control"><option value="">---Select---</option></select></div></div></div></td><td><input type="text" name="dbet[]" id="dbet" class="form-control dbet" onkeypress="return event.charCode >= 48 && event.charCode <= 57" readonly onkeyup="getValues()" style="text-align: right;"></td><td><input type="text" name="crdt[]" id="crdt" class="form-control crdt" onkeypress="return event.charCode >= 48 && event.charCode <= 57" readonly onkeyup="getValues()" style="text-align: right;"></td><td style="text-align:center;"><button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 5px;"><i class="fa fa-times" aria-hidden="true"></i></button></td></tr>');
            
            //getName(ityp,x);

         }
         else{
               alert('Maximum '+max_fields+' groups are allowed.');
            }
            
               $(".dbcd").change(function(){
               var status = $(this).val();
               
               if(status=="1")
               {
            
                 $(this).closest('tr').find(".dbet").attr("readonly", false); 
                 $(this).closest('tr').find(".crdt").attr("readonly", true); 
                 $(this).closest('tr').find(".crdt").val(''); 
                 
               }
               else
               {
                  
                 $(this).closest('tr').find(".dbet").attr("readonly", true); 
                 $(this).closest('tr').find(".dbet").val(''); 
                 $(this).closest('tr').find(".crdt").attr("readonly", false);
               }
                
   
              });
               

   
               $(wrapper).on("click","#remove_field", function(e){ 
                   e.preventDefault(); 
                       $(this).closest('#demo').remove(); 
                       x--;
                       if($("#dbet_tot").val()>0 || $("#crdt_total").val()>0){
                        getValues();
                       }
              });

         });
        
   });
   
</script>
<script>
   function getName(ityp , str)
   {
      //For Epc debtor(coded by puja)
      $('#show_epc_resco'+str).hide();
      if(ityp == 12){ 
         $('#show_epc_resco'+str).show();
      } 
      /*****************************/

      if(ityp != "")
      {
         $('.getnm'+ str+' select#nm').load('get_nm.php?ityp='+ityp).fadeIn('fast');
      }
      
      
   }
   
   //For Epc debtor(coded by puja) start - 02-05-23----
   function show_rescodtls(resco_val, str)
   {
      let partic_type = $('#ityp'+str).val();

      $('#showresco_dtls'+str).hide();
      if(resco_val == 2 && partic_type==12){ 
         $('#showresco_dtls'+str).show();
      } 
   }

   function get_prjdtls(headnm, str){   ///get project
      var orgns=$("#org").val();
      if(orgns ==""){
         alert('Please Select Organization..............');

         $('#org').css("border","2px solid #ec1313");

         $('#org').focus();
         $('#nm').val('');  
      }
      if(headnm !='' && orgns!=''){
         $.ajax({
            url : 'ajaxapi/adjust_entry_ajax/adjentry_resco_dtls.php',
            data: {action:"show_prjdtls", headnm:headnm,orgns:orgns},
            type:'POST',
            success:function(response){
               var resp = $.trim(response);
               $('#prj'+str).html(resp);
            }
         });
         //get_subprjdtls($('#prj'+str).val(), str);
      }
      else{
         $('#prj'+str).html("<option value=''>--Select Project--</option>");
         $('#subprj'+str).html("<option value=''>--Select Sub Project--</option>");
         $('#unit'+str).html('<option value="">-- Select UNIT Name --</option>');
      }
   }

   function get_subprjdtls(prjval, str){   ///get sub project
      var client_id = $('.getnm'+ str+' select#nm').val();
      if(prjval!='' && client_id !=''){
         $.ajax({
            url : 'ajaxapi/adjust_entry_ajax/adjentry_resco_dtls.php',
            data: {action:"show_subprjdtls", project_id:prjval, client_id:client_id},
            type:'POST',
            success:function(result){
               var resp = $.trim(result);
               $('#subprj'+str).html(resp);
            }
         });
        //get_untnmdtls();
      }else{
         $('#subprj'+str).html("<option value=''>--Select Sub Project--</option>");
         $('#unit'+str).html('<option value="">-- Select UNIT Name --</option>');
      }
   }
   function get_untnmdtls(subprjval, str){   ///get unit name
      //alert(subprjval);
      var project_id = $('#prj'+str).val();
      if(project_id!='' && subprjval !=''){
         $.ajax({
            url : 'payment_assign/get_prj_subprj_unt_forpayasgn.php',
            data: {action:"show_unitdtls", project_id:project_id, subprj_id:subprjval},
            type:'POST',
            success:function(result){
               var resp = $.trim(result);
               $('#unit'+str).html(resp);
            }
         });
      }else{
        $('#unit'+str).html('<option value="">-- Select UNIT Name --</option>');
      }
   }
   /**For Epc debtor(coded by puja) end - 02-05-23----****/

   $(function(){
   
    $("#dbcd").change(function(){
      var status = this.value;
      if(status=="1")
      {
        $("#dbet").attr("readonly", false); 
         $("#crdt").attr("readonly", true); 
         $("#crdt").val(''); 
      }
      else
      {
        $("#dbet").attr("readonly", true); 
        $("#dbet").val(''); 
         $("#crdt").attr("readonly", false);
      }
        
   
     });
   
   });
   
   
</script>
<div class="col-lg-12 col-md-12 col-sm-12">
   <div class="table-responsive">
      <table id="aptbl" width="100%" class="table table-bordered" border="1" style="margin-bottom: 0px;">
         <tr>
            <th width="10%" style="text-align:center;">Debit/Credit</th>
            <th width="15%" style="text-align:center;">Particulars</th>
            <th width="50%" style="text-align:center;">Head</th>
            <th width="10%" style="text-align:center;">Debit</th>
            <th width="10%" style="text-align:center;">Credit</th>
            <th style="text-align:center;">Action</th>
         </tr>    
         <tr>        
            <td>
               <select name="dbcd[]" id="dbcd" class="form-control dbcd" required >
                  <option value="">---Select---</option>
                  <option value="1">Debit</option>
                  <option value="2">Credit</option>
               </select>
            </td>       
            <td>
               <select name="ityp[]" id="ityp1" class="form-control" required onchange="getName(this.value , 1)">
                  <option value="">---Select---</option>
                  <?php       
                  $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'");
                  while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                     $subtypenm=$fthbms->subtypenm;
                     $subtypenm=ucwords(strtolower($subtypenm)); ?>
                     <option value="<?php echo $fthbms->id; ?>"><?=$subtypenm?></option>
                  <?php } ?>
               </select>
            </td>       
            <td>
               <div class="getnm1">
                  <select name="nm[]" id="nm" class="form-control" onchange="get_prjdtls(this.value, 1);" required>
                     <option value="">---Select---</option>
                  </select>
               </div>
               <!--- coded by puja -1-06-23 start---->
               <div class="row" style="margin-top: 10px; display:none;" id="show_epc_resco1">
                  <div class="col-md-3">
                     <select class="form-control" name="trans_for[]" id="trans_for1" onchange="show_rescodtls(this.value, 1)">
                        <option value="">---Select---</option>
                        <option value="1">EPC</option>
                        <option value="2">RESCO</option>
                     </select>
                  </div>
                  <div id="showresco_dtls1" style="display:none;">
                     <div class="col-md-3">
                        <select name="prj[]" id="prj1" class="form-control" onchange="get_subprjdtls(this.value, 1)">
                           <option value="">---Select---</option>
                        </select>
                     </div>
                     <div class="col-md-3">
                        <select name="subprj[]" id="subprj1" class="form-control" onchange="get_untnmdtls(this.value, 1)" >
                           <option value="">---Select---</option>
                        </select>
                     </div>
                     <div class="col-md-3">
                        <select name="unit[]" id="unit1" class="form-control" >
                           <option value="">---Select---</option>
                        </select>
                     </div>
                  </div>
               </div>
               <!--- coded by puja -1-06-23 end---->
            </td>       
            <td> 
               <input type="text" name="dbet[]" id="dbet" class="form-control " onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" readonly style="text-align: right;">
            </td>       
               <td> 
               <input type="text" name="crdt[]" id="crdt" class="form-control " onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" readonly style="text-align: right;">
            </td>
            <td style="text-align:center;">
               <button id="addrem" class="btn btn-xs btn-primary addv"><i class="fa fa-plus" aria-hidden="true"></i></button>
            </td>       
         </tr> 
      </table>
      <table class="table table-bordered">
         <tr>
            <td align="right" style="padding-top: 15px;width: 74.99%;"><strong>Total</strong></td>
            <td style="width: 10%;"><input type="text" readonly style="text-align: right;" class="form-control" name="dbet_tot" id="dbet_tot" required></td>         
            <td style="width: 10%;"><input type="text" readonly style="text-align: right;" class="form-control" name="crdt_total" id="crdt_total" required></td>     
            <td></td>
         </tr>
      </table>
   </div>
</div>
<script>
   function getValues(){
   
       var totamtsd = 0;
       var totamtsc = 0;
   var dbets;
   var crdts;
   
       var obj = document.getElementsByTagName("input");
       
       for(var i=0; i<obj.length; i++) {
   
        if(obj[i].name == "dbet[]"){
   if(obj[i].value>0){
       dbets = parseFloat(obj[i].value);
   }
   else{
       dbets=0;
   }
   
   totamtsd  = totamtsd + parseFloat(dbets); 
         }
   
     if(obj[i].name == "crdt[]"){ 
   if(obj[i].value>0){
       crdts = parseFloat(obj[i].value);
   }
   else{
      crdts=0;
   }
   
   totamtsc  = totamtsc + parseFloat(crdts);
         }
   
       }
   
       document.getElementById('dbet_tot').value  = parseFloat(totamtsd);
   document.getElementById('crdt_total').value  = parseFloat(totamtsc);
   
   }
</script>
