<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php 
if(isset($_GET['getid'])){
$getid=$_GET['getid'];
$query = mysqli_query($con,"    SELECT x.*,y.`sname`,z.`dprtmnt`,a.`ordr_no` as ordernmbr FROM `dolr_pymnt_entry` x,`prj_state` y,`dolr_dprtmnt` z,`dolr_ordr_gnrt` a WHERE x.`stateid`=y.`id` and x.`dprtmnt`=z.`id` and x.`status`='1' and x.`ordr_no`=a.`id` and x.`id`='$getid'");
$fetch = mysqli_fetch_object($query);

$editorderid=$fetch->ordr_no; ?>

<?php       }     $ze=0;
 ?>

                  <div class="col-lg-12">
                        <div class="col-lg-3">              
                            <div class="form-group">
                              <label for="ltr_ctg_nm">Order Value :</label>

                               <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="number" step="0.01" class="form-control" name="odrvl" id="odrvl" value="<?php if(isset($_GET['getid'])) { if($fetch->ordr_val!=0){ echo "$fetch->ordr_val";} else{ echo $ze; } }  ?>"  autocomplete="off" placeholder="Enter Order Value" autocomplete="off" >
                              </div> 
                            </div>
                        </div>
                        <div class="col-lg-3">              
                            <div class="form-group">
                              <label>Deduction Percentage:</label>
                              <div class="input-group">
                                <input type="number" step="0.01" class="form-control" name="dedctnprcnt" id="dedctnprcnt" value="<?php if(isset($_GET['getid'])) { if($fetch->dedn_prcnt!=0){ echo "$fetch->dedn_prcnt";} else{ echo $ze;} }  ?>" autocomplete="off" placeholder="Enter Deduction % "s > 
                                <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                              </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label>Deduction Amount :</label>
                              <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="number" step="0.01" class="form-control" name="dedctn" id="dedctn" value="<?php if(isset($_GET['getid'])) { if($fetch->dedn_amnt!=0){ echo "$fetch->dedn_amnt";} else{ echo $ze; } }  ?>" autocomplete="off" placeholder="Enter Deduction Amount" readonly>
                              </div>  
                            </div>
                        </div>
                      
                        <div class="col-lg-3">              
                            <div class="form-group">
                              <label for="ltr_ctg_nm">Collectable Amount :</label>
                                <div class="input-group">
                                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="number" step="0.01" class="form-control" name="coltblamnt" id="coltblamnt" value="<?php if(isset($_GET['getid'])) { if($fetch->coltvamnt!=0){ echo "$fetch->coltvamnt";} else{ echo $ze;} }  ?>" placeholder="Collective Amount Here" readonly>
                                </div>  
                            </div>
                        </div>
                </div>
                 <div class="col-lg-12">
                        <div class="col-lg-3">              
                            <div class="form-group">
                              <label for="ltr_ctg_nm"> DOL % AGST Agreement:</label>
                              <div class="input-group">
                                <input type="number" step="0.01" class="form-control" name="agstprcnt" id="agstprcnt" value="<?php if(isset($_GET['getid'])) { if($fetch->agr_prcnt!=0){ echo "$fetch->agr_prcnt";} else{  echo $ze;} }  ?>" placeholder="Enter Agreement GST %">
                                <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-3">              
                            <div class="form-group">
                              <label for="ltr_ctg_nm">Agreement Amount :</label>                     
                             <div class="input-group">
                                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="number" step="0.01" class="form-control" name="agstamnt" id="agstamnt" value="<?php if(isset($_GET['getid'])) { if($fetch->agr_amnt!=0){ echo "$fetch->agr_amnt";} else{ echo $ze;} }  ?>" placeholder="Agreement Amount Here" readonly>
                                </div>                       
                            </div>
                        </div>
                
                         <div class="col-lg-3">             
                            <div class="form-group">
                              <label for="ltr_ctg_nm">Collection Percentage:</label>
                              <div class="input-group">
                              <input type="number" step="0.01" class="form-control" name="colgstprcnt" id="colgstprcnt" value="<?php if(isset($_GET['getid'])) { if($fetch->col_prcnt!=0){ echo "$fetch->col_prcnt";}else{ echo $ze;} } ?>" autocomplete="off" placeholder="Enter Collection GST %" required>
                              <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                              </div>
                            </div>                            
                        </div> 
                        <div class="col-lg-3">
                            <div class="form-group">
                               <label>Collection Amount:</label>
                                <div class="input-group">
                                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="number" step="0.01" class="form-control" name="colgstamnt" id="colgstamnt" value="<?php if(isset($_GET['getid'])) { if($fetch->col_amnt!=0){ echo "$fetch->col_amnt";} else{ echo $ze;} }  ?>"  placeholder="Collection Amount Here" readonly>
                                </div>
                            </div>
                        </div>
                 </div>
                <div class="col-lg-12"> 
                        <div class="col-lg-3">
                            <div class="form-group">
                               <label>Collection and Agreement Total Amount:</label>
                                <div class="input-group">
                                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="number" step="0.01" class="form-control" name="colagramnt" id="colagramnt" value="<?php if(isset($_GET['getid'])) { if($fetch->col_agr_amnt!=0){ echo "$fetch->col_agr_amnt";} else{ echo $ze;} }  ?>" placeholder="Sum of Collection and Agreement Amount" readonly>
                                </div>
                            </div>
                        </div>                        
                    </div><br>
                    <div class="col-lg-12">

                    <!-- order Number Id get from main dolrasign.php page  -->
                    <input type="hidden"  name="ordernoid" id="ordernoid" value="<?php  if(isset($_GET['ordid'])){ $ordernoid=$_GET['ordid']; echo "$ordernoid"; } if(isset($_GET['getid'])){ echo "$editorderid"; }?>"  placeholder="Collection Amount Here" readonly>
                    <!-- order Number Id get from main dolrasign.php page  -->


                  <table class="table table-bordered">
                    <thead class="thead-dark"> 
                      <tr> 
                        <th style="text-align: center;">Position</th>
                        <th style="text-align: center;">Name</th>
                        <th style="text-align: center;">Percentage</th>
                        <th style="text-align: center;">Calculated Amount</th>
                        <th style="text-align: center;">Action</th>
                      </tr>
                    </thead> 
                  <tbody class="input_fields_wrap">
<?php 
if(isset($_GET['getid'])){
$y=1;
$t=200;
$z=1;
$id=$_GET['getid'];
$sqlquery=mysqli_query($con,"SELECT x.*,y.`postn` as position FROM `dolr_pymnt_entry_detls` x,`dolr_postn` y WHERE x.`postn`=y.id and dlr_pymnt_entry_id='$id'");
while($data=mysqli_fetch_object($sqlquery)){ ?>
<tr id="append">
                        <td style="color: blue;" align="center">
                          <select class="form-control positn" name="pstn[]" id='<?php echo "pstn$t"; ?>' required>
                          <?php
        //testing starts here.........................
                          if(isset($_GET['getid'])) {  
                              echo '<option value="'.$data->postn.'">'.$data->position.'</option>';
                            }
        //testing ends here...  ...   ...    ...    ...    ...
                              echo '<option value="">'."--Select Position--".'</option>';
                              $sqlqwerty=mysqli_query($con,"SELECT y.`postn`,  y.`id` FROM `dolr_ordr_gnrt_postndetls` x,`dolr_postn` y WHERE x.`postn`=y.`id` and `dolr_ordr_gnrt_id`='$fetch->ordr_no'");
                              while($fetchstate=mysqli_fetch_object($sqlqwerty)){
                                echo '<option value="'.$fetchstate->id.'">'.$fetchstate->postn.'</option>';
                              }  ?>
                            </select>
                        </td>
                        <td style="color: blue;" align="center">
                          <input type="text" class="form-control" name="prsnnm[]" id='<?php echo "prsnnm$t"; ?>' value="<?php if(isset($_GET['getid'])) { if($data->prsnnm!=''){ echo "$data->prsnnm";} else{ echo "NA";} }  ?>" placeholder="Enter Name Here" readonly>
                        </td>
                        <td style="color: blue;" align="center">
                          <div class="input-group">
                          <input type="number" step="0.01" class="form-control persum" onkeyup="totlprcnt();" name="prcntg[]" value="<?php if(isset($_GET['getid'])) { if($data->prcnt!=''){ echo "$data->prcnt";} else{ echo $ze;} }  ?>" id='<?php echo "prcntg$t"; ?>'   data-id='<?php echo $t; ?>'  placeholder="Enter Percentage Here" required autocomplete="off"     oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"   >
                          <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                        </div>
                        </td>
                        <td style="color: blue;" align="center">
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" class="form-control amnty"  value="<?php if(isset($_GET['getid'])) { if($data->calcamnt!=''){ echo "$data->calcamnt";} else{ echo $ze;} }  ?>" name="calcamnt[]" id='<?php echo "calcamnt$t"; ?>' value="" placeholder="Amount Here" readonly>
                          </div>
                          </div>
                        </td>
<script type="text/javascript">
$(document).ready(function(){

    $("#prcntg<?php echo $t; ?>").keyup(function(){  
     var coltblamnt = $("#coltblamnt").val();
     var prcntg = $("#prcntg<?php echo $t; ?>").val();
     var calutedamnt=(coltblamnt*prcntg)/100;
     var calutedamnt = calutedamnt.toFixed(2);
    $("#calcamnt<?php echo $t; ?>").val(calutedamnt);
    totalcalctn();
    });

    $("#pstn<?php echo $t; ?>").change(function(){ 
    var pstn = $("#pstn<?php echo $t; ?>").val(); 
    var ordrid = $("#ordernoid").val();
    //alert("bring data"+pstn);
    //alert(" pstn = "+pstn+" ordr = "+ordrid);
    //alert(pstn);
     if( pstn != '')
     {
            $.ajax(
            {
              url:"dolrpsnm.php",
              data:{pstn:pstn,ordrid:ordrid},
              type:'POST',
              success:function(hulk)
              {
                var sd = $.trim(hulk);
                $("#prsnnm<?php echo $t; ?>").val(sd);
              }
            });
      }
    });
});
</script>
                        <td style="color: blue;" align="center">
                          <?php if($z==1){  ?>
                          <button class="btn btn-primary btn-xs add_field_button">+</button>
                          <?php }else{ ?>
                            <button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X 
                            </button>
                          <?php } ?>
                        </td>
                    </tr>
<?php $t++;
      $z++; 
} }?>
                    <?php if(isset($_GET['ordid'])){?>
                    <tr> 
                        <td style="color: blue;" align="center">
                          <select class="form-control positn" name="pstn[]" id="pstn" required>
                            <?php
                            echo '<option value="">'."--Select Position--".'</option>';
                            if(isset($_GET['ordid'])){
                                $orderno=$_GET['ordid'];
                                $sqlqwerty=mysqli_query($con,"SELECT y.`postn`,  y.`id` FROM `dolr_ordr_gnrt_postndetls` x,`dolr_postn` y WHERE x.`postn`=y.`id` and `dolr_ordr_gnrt_id`='$orderno'");
                                while($fetchstate=mysqli_fetch_object($sqlqwerty)){
                                  echo '<option value="'.$fetchstate->id.'">'.$fetchstate->postn.'</option>';
                                }
                            }
                             ?>                           
                          </select>
                        </td>
<!-- code for append start here-->
<!-- code for append end here  -->
                            <td style="color: blue;" align="center">
                          <input type="text" class="form-control" name="prsnnm[]" id="prsnnm" placeholder="Enter Name Here" readonly>
                        </td>
                        <td style="color: blue;" align="center">
                          <div class="input-group">
                          <input type="number" step="0.01" class="form-control persum" onkeyup="totlprcnt();" name="prcntg[]" id="prcntg" placeholder="Enter Percentage Here" required autocomplete="off"   >
                          <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                        </div>

                        </td>
                        <td style="color: blue;" align="center">
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" class="form-control amnty" name="calcamnt[]" id="calcamnt" value="" placeholder="Amount Here" readonly>
                          </div>
                        </td>
                        <td style="color: blue;" align="center">
                          <button class="btn btn-primary btn-xs add_field_button">+</button>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>

                  <tfoot>
                    <td colspan="2" align="center"><b>Total</b></td>
                    <td>
                      <div class="input-group">
                        <input type="text" class="form-control" name="ttlprcnt" id="ttlprcnt"  autocomplete="off" placeholder="Total Percentage Here" value="<?php if(isset($_GET['getid'])) { if($fetch->ttl_prcnt!=0){ echo "$fetch->ttl_prcnt";}else{ echo "NA";} } ?>" readonly>
                        <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                      </div>
                    </td>
                    <td>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" class="form-control" name="ttlamnt" id="ttlamnt" value="<?php if(isset($_GET['getid'])) { if($fetch->ttl_amnt!=0){ echo "$fetch->ttl_amnt";}else{ echo "NA";} } ?>" placeholder="Total Amount Here" readonly>
                        </div>
                    </td>
                    <td>&nbsp;</td>
                  </tfoot>
                  </table>
                  </div>
                </fieldset>
<script type="text/javascript">
function totlprcnt(){
  var totalsum= 0;
  $(".persum").each(function() 
  {
    totalsum += +$(this).val();
  });
  var totalsum = totalsum.toFixed(2);
  $("#ttlprcnt").val(totalsum);   
}
function totalcalctn(){
  var getdata= 0;
  $(".amnty").each(function() 
  {
    getdata += +$(this).val();
  });
  var getdata = getdata.toFixed(2);
  $("#ttlamnt").val(getdata);
  //alert(getdata);
}
function agst_amnt(){
var odrvl = $("#odrvl").val();
var agstprcnt = $("#agstprcnt").val();
 var dou=0;
  if(odrvl!='' && agstprcnt!='')
  {
    var agramnt=(odrvl*agstprcnt)/100;
    var agramnt = agramnt.toFixed(2);
    $("#agstamnt").val(agramnt);  
  }else{
    $("#agstamnt").val(dou);
  }
}
function col_dedtn_amnt(){
var odrvl = $("#odrvl").val();
var dedctnprcnt = $("#dedctnprcnt").val();
    var dou=0;
  if(odrvl!='' && dedctnprcnt!=''){
    var dedtnamnt=(odrvl*dedctnprcnt)/100;
    var dedtnamnt = dedtnamnt.toFixed(2);
    $("#dedctn").val(dedtnamnt);
    var colamnt=odrvl-dedtnamnt;
    var colamnt = colamnt.toFixed(2);
    $("#coltblamnt").val(colamnt); 
  }else{
    $("#dedctn").val(dou);
    $("#coltblamnt").val(dou);
  }
}
function colpercent(){
  var colgstprcnt = $("#colgstprcnt").val();
  var coltblamnt = $("#coltblamnt").val();
  var dou=0;
  if(colgstprcnt!='' && coltblamnt!=''){
    var coltnamnt=(colgstprcnt*coltblamnt)/100;
    var coltnamnt = coltnamnt.toFixed(2);
    $("#colgstamnt").val(coltnamnt);
    var agstamnt = $("#agstamnt").val();
    var coltnagramnt= +agstamnt + +coltnamnt;
    var coltnagramnt = coltnagramnt.toFixed(2);
    $("#colagramnt").val(coltnagramnt);
  }else{
    $("#colgstamnt").val(dou);
    $("#colagramnt").val(dou); 
  }
}
function percent(){
  var coltblamnt = $("#coltblamnt").val();
  var prcntg = $("#prcntg").val();
  var dou=0;
  if(coltblamnt!='' && prcntg!=''){
    var calutedamnt=(coltblamnt*prcntg)/100;
    var calutedamnt = calutedamnt.toFixed(2);
    $("#calcamnt").val(calutedamnt);
    totalcalctn();    
  }else{
    $("#ttlamnt").val(dou);
    $("#calcamnt").val(dou);
  }
}
$("#odrvl").keyup(function(){
  agst_amnt();   //agreement amount
  col_dedtn_amnt(); // collective amount and deduction amount
  colpercent();    //collection amount change
  var coltblamnt = $("#coltblamnt").val();
  $(".persum").each(function()
  {
    var percnt = $(this).val();
    var totalcaltn=(coltblamnt*percnt)/100;
    var totalcaltn = totalcaltn.toFixed(2);
    $(this).closest('#append').find('.amnty').val(totalcaltn);
    //totlprcnt();
  });
  percent();     // only first percentage change
  totlprcnt();
});
$("#dedctnprcnt").keyup(function(){
  agst_amnt();
  col_dedtn_amnt();
  colpercent();
  var coltblamnt = $("#coltblamnt").val();
  $(".persum").each(function() 
  {
    var percnt = $(this).val();
    var totalcaltn=(coltblamnt*percnt)/100;
    var totalcaltn = totalcaltn.toFixed(2);
    $(this).closest('#append').find('.amnty').val(totalcaltn); 
    //totlprcnt();
  });
  percent();
  totlprcnt();
});
$("#agstprcnt").keyup(function(){
  agst_amnt();
  col_dedtn_amnt();
  colpercent();
  percent();
  totlprcnt();
});
$("#colgstprcnt").keyup(function(){
  agst_amnt();
  col_dedtn_amnt();
  colpercent();
  percent();
  totlprcnt();
});
$("#prcntg").keyup(function(){
  agst_amnt();
  col_dedtn_amnt();
  colpercent();
  percent();
  totlprcnt();
});
$("#pstn").change(function(){
  var pstn = $("#pstn").val();
  var ordr= $("#ordernoid").val();
  //alert(" pstn = "+pstn+" ordr = "+ordr);
  if( pstn != ''){
    $.ajax(
    {
      url:"dolrpsnm.php",
      data:{pstn:pstn,ordrid:ordr},
      type:'POST',
      success:function(hulk)
      {
        var sd = $.trim(hulk);
        $("#prsnnm").val(sd);
      }
    });
  }else{
    $("#prsnnm").val("");
  }
});  // ordrno



// $("#ordrno").change(function(){
//   odchange();
//   orderchange();
// })


function orderchange(){
    var ordrno = $("#ordrno").val();

    if( ordrno != '')
    {
      $.ajax(
      {
        url:"dolr_detls.php",
        data:{order:ordrno},
        type:'POST',
        success:function(hulk) 
        {
          var sd = $.trim(hulk);
          var str = sd;
          var orderinfo = str.split("*");
          document.getElementById("ordr_dt").value = orderinfo[0];
          document.getElementById("dprtmnt").value = orderinfo[1];
          document.getElementById("wrktp").value = orderinfo[2];
          document.getElementById("state").value = orderinfo[3];
          document.getElementById("stateid").value = orderinfo[4];
          document.getElementById("dpmntid").value = orderinfo[5];
        }
      });
    }
}




// further use on change order value
// $("#ordrno").change(function(){

//  // var state = $(this).val();
//     var ordrno = $("#ordrno").val();
//     alert(ordrno);
//     // alert(empid);
//     if( ordrno != '')
//     {
//           $.ajax(
//           {
//             url:"checkordo.php",
//             data:{ordr:ordrno},
//             type:'POST',
//             success:function(hulk) 
//             {
//               var sd = $.trim(hulk);
//               $(".positn").html(sd);
//             }
//           });
//           // $.ajax(
//           // {
//           //   url:"checkordo.php",
//           //   data:{odrno:ordrno},
//           //   type:'POST',
//           //   success:function(hulk) 
//           //   {
//           //     var sd = $.trim(hulk);
//           //     $("#bmsid").html(sd);
//           //   }
//           // });
//     }
// })
</script>
<script type="text/javascript">  
$(document).ready(function()
 {
  //var max_fields      = 10; //Maximum input boxes allowed
  var wrapper         = $(".input_fields_wrap"); //Fields wrapper
  var add_button      = $(".add_field_button"); //Add button ID
  var y =100;
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        //odchange();
        // var ordrno = $("#ordrno").val();
        // alert(y);
        
        e.preventDefault(); //max input box allowed
         //   if(x < max_fields){ //max input box allowed
           //   x++;
           $(wrapper).append('<tr id="append">'
            +'<td style="color: blue;" align="center"><select class="form-control positn" name="pstn[]" id="pstn'+y+'" data-id="'+y+'" required><?php echo '<option value="">'."--Select Position--".'</option>';  if(isset($_GET['getid'])){ $odnmbr=$_GET['odnmbr']; $sqlqwerty=mysqli_query($con,"SELECT y.`postn`,  y.`id` FROM `dolr_ordr_gnrt_postndetls` x,`dolr_postn` y WHERE x.`postn`=y.`id` and `dolr_ordr_gnrt_id`='$odnmbr'");  while($fetchstate=mysqli_fetch_object($sqlqwerty)){ echo '<option value="'.$fetchstate->id.'">'.$fetchstate->postn.'</option>'; }  } if(isset($_GET['ordid'])){ $orderno=$_GET['ordid'];  $sqlqwerty=mysqli_query($con,"SELECT y.`postn`,  y.`id` FROM `dolr_ordr_gnrt_postndetls` x,`dolr_postn` y WHERE x.`postn`=y.`id` and `dolr_ordr_gnrt_id`='$orderno'"); while($fetchstate=mysqli_fetch_object($sqlqwerty)){ echo '<option value="'.$fetchstate->id.'">'.$fetchstate->postn.'</option>'; } }  ?></select></td>'
            +'<td style="color: blue;" align="center"><input type="text" class="form-control" name="prsnnm[]" id="prsnnm'+y+'" placeholder="Enter Name Here" required autocomplete="off" readonly></td>'
            +'<td style="color: blue;" align="center"><div class="input-group"><input type="number" class="form-control persum" step="0.01" onkeyup="totlprcnt();" name="prcntg[]" id="prcntg'+y+'" data-id="'+y+'" placeholder="Enter Percentage Here" required autocomplete="off" ><span class="input-group-addon"><i class="fa fa-percent"></i></span></div></td>'
            +'<td style="color: blue;" align="center"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control amnty"  name="calcamnt[]" id="calcamnt'+y+'" placeholder="Amount Here" readonly></div><td align="center"><button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X </button> </td> </tr>'); 
           //add input box
       //  }
       
          $("#prcntg"+y).keyup(function(){        
            var did = $(this).attr("data-id");
            var coltblamnt = $("#coltblamnt").val();
            var prcntg = $("#prcntg"+did).val();
            var calutedamnt=(coltblamnt*prcntg)/100;
            var calutedamnt = calutedamnt.toFixed(2);
            $("#calcamnt"+did).val(calutedamnt);
            totalcalctn();
          });
//       $("#pstn"+y).change(function(){
         
// var did = $(this).attr("data-id");  
// pstnchng(did);
// nwamnt();
// });
          $("#pstn"+y).change(function(){
          //   alert("inside pstn");
             var did = $(this).attr("data-id");
             var pstn = $("#pstn"+did).val();
             var ordr= $("#ordernoid").val();
             //alert(" pstn = "+pstn+" ordr = "+ordr);
            if( pstn != ''){ 
              $.ajax(
              {
                url:"dolrpsnm.php",
                data:{pstn:pstn,ordrid:ordr},
                type:'POST',
                success:function(hulk)
                {
                  var sd = $.trim(hulk);
                 // $("#prsnnm").val(sd);
                  $("#prsnnm"+did).val(sd);
                }
              });
            }
          });
      y++;
    });
   
$(wrapper).on("click","#remove_field", function(e){ //user click on remove text
     e.preventDefault();
    $(this).closest('#append').remove();
    percent();
    totlprcnt();
  });
});
</script>
<!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>        
    </body>
</html>
<!-- 

<?php // $sql = "SELECT y.`postn`,  y.`id` FROM `dolr_ordr_gnrt_postndetls` x,`dolr_postn` y WHERE x.`postn`=y.`id` and `dolr_ordr_gnrt_id`=''"; $res = mysqli_query($con, $sql); if(mysqli_num_rows($res) > 0){ ?> <option value=''>--SELECT--</option><?php // while($row = mysqli_fetch_object($res)){ echo "<option value='".$row->id."'>".$row->postn."</option>"; } }else{ echo "<option value=''>No Records Found</option>"; }echo '<option value="">'."--Select Position--".'</option>'; $sqlqwerty=mysqli_query($con,"SELECT postn,id FROM `dolr_postn` WHERE status='1'"); while($fetchstate=mysqli_fetch_object($sqlqwerty)){ echo '<option value="'.$fetchstate->id.'">'.$fetchstate->postn.'</option>'; } ?>



 -->