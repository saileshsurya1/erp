<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
if(isset($_POST['serch_id'])) {

  $serch_id= $_POST['serch_id'];

 // echo $serch_id;

  ?> 


    <legend><h5><b style="color: #148c98;">JV Final Selection:</b></h4></legend>

                <div class="col-lg-4">

                <div class="form-group">
                 
                 <label for="jvasignf">JV Selection</label>
                <?php 
               // $sid= $_GET['srch_id'];
                 ?>
                 <input type="hidden" name="shid" id="shid" value="<?php echo $serch_id; ?>">
                 
                 <select name="jvasignf" id="jvasignf" class="form-control">
                 <?php 
              
                  $slctfsln= mysqli_query($con, "SELECT x.*,y.*,y.`id` AS yid  FROM `tend_jv_agremnt_assign` x, `tend_jv_client_basic_info` y WHERE x.`jv_company`=y.`id` AND x.`finals_status`='1' AND x.`srch_id`='$serch_id'");
                 
                  $fetchs_fslcton= mysqli_fetch_object($slctfsln);

                  if(mysqli_num_rows($slctfsln)> 0){

                  echo "<option value='".$fetchs_fslcton->yid."'>".$fetchs_fslcton->cmp_name."</option>";
                }
                 ?>

                  <option value="">--Select Name--</option>
                  <?php 
                  

                  $sqlfsl= mysqli_query($con, "SELECT x.*, y.*, y.`id` as basic_id FROM `tend_jv_agremnt_assign` x, `tend_jv_client_basic_info` y WHERE x.`jv_company`=y.`id` AND x.`status`='1' AND x.`srch_id`='$serch_id' ORDER BY x.`id` ASC");
                 

                 while ($getjvflctn = mysqli_fetch_object($sqlfsl))

                          { 
                            echo '<option value="'. $getjvflctn->basic_id . '">' . $getjvflctn->cmp_name .'</option>';
                          }
                  
                   ?>
                 </select>

                 </div> 

                </div> 
                 <?php 
              
                  $slctfslctin= mysqli_query($con, "SELECT * FROM `tend_jv_agremnt_assign` WHERE `finals_status`='1' AND `srch_id`='$serch_id'");
                  $fetch_fslcton= mysqli_fetch_object($slctfslctin);

                 ?>
                <div class="col-lg-3">

                  <div class="form-group">
                   
                      <label for="jvasignf"> Selected JV</label>

                 <input type="text" name="finalslct_nm" id="finalslct_nm" class="form-control" value="<?php if(mysqli_num_rows($slctfslctin)> 0){ $sljvnm = $fetch_fslcton->jv_company;
                  $slctqjvnam= mysqli_query($con, "SELECT `id`,`cmp_name` FROM `tend_jv_client_basic_info` WHERE `id`='$sljvnm'");

                  $ftchjvsl= mysqli_fetch_object($slctqjvnam);

                  echo $ftchjvsl->cmp_name;

                  } ?>" readonly>
                </div>

                </div>
 
        
               <form name="changers" id="changers" method="post" class="forms-sample" enctype="multipart/form-data">
               

                <input type="hidden" name="finalslct_id" id="finalslct_id" value="<?php if(mysqli_num_rows($slctfslctin)> 0){ echo $fetch_fslcton->jv_company; } ?>">

                  <div id="changersn" class="col-lg-4">
                    
                    <div class="form-group">
                      
                      <label for="chang_resn" style="color: #de140e;">Change Reason</label>
                      
                      <textarea class="form-control" name="chang_resn" id="chang_resn" style="resize: none;"  placeholder="Mention briefly why you want to Change it"></textarea>            

                    </div>

                  </div>
                  <div id="change_rsnft" class="col-lg-1">

                    <input type="submit" name="chngresin" id="changers" value="Submit & Change" class="btn btn-danger mr-2" style="margin-top: 25px; font-weight: bolder;">

                  </div>
               </form>
              <div class="col-lg-12" id="jvslc_dtl">
                
              </div>

<!--For Final Selection -->
<script type="text/javascript">

  function displyChngr(){

     var slctfsl= $('#jvasignf').val();

    var hdslidfsl = $('#finalslct_id').val();
 
  if(hdslidfsl ==''){
        $('#changersn').hide();

      $('#change_rsnft').hide();

   
    }
    else if(slctfsl != hdslidfsl){
      $('#changersn').show();
      $('#chang_resn').attr("required", "true");
      $('#change_rsnft').show();
      $('#userins').hide();
   
    }

   
    else{
       $('#changersn').hide();

      $('#change_rsnft').hide();
    }



  }
</script>

<script type="text/javascript">

  //$(document).ready(function(){

    $('#changersn').hide();
    $('#change_rsnft').hide();
     $("#jvasignf").change(function(){

        

      });


  //})
</script>
<!-- <script type="text/javascript">
   $(document).ready(function(){

});
</script> -->
<!--Final selection change -->

<script type="text/javascript">

  $(document).ready(function(){

    var finals = $("#jvasignf").val();

    var serchid= $("#shid").val();
   
      if(finals != "" && serchid !="") {

        $.ajax({

          url:"getjvfslct.php",

          data:{asign_id:finals,serhid:serchid},

          type:'POST',

          success:function(data) {

             var fdata = $.trim(data);

             $("#jvslc_dtl").html(fdata);

             displyChngr();
             dispSlct();
   
          }
        });
      }
      else{
         $("#jvslc_dtl").html('');
      }

    $("#jvasignf").change(function() { 

    var finals = $("#jvasignf").val();

    var serchid= $("#shid").val();
   
      if(finals != "" && serchid !="") {

        $.ajax({

          url:"getjvfslct.php",

          data:{asign_id:finals,serhid:serchid},

          type:'POST',

          success:function(data) {

             var fdata = $.trim(data);

             $("#jvslc_dtl").html(fdata);

             displyChngr();
   
          }
        });
      }
      else{
         $("#jvslc_dtl").html('');
      }
    });
  });
</script>
<?php
$slcttch=mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `srch_id`='$serch_id' AND `status`='1'");


$fetchtch= mysqli_fetch_object($slcttch);
 if(mysqli_num_rows($slcttch)> 0){
 ?>
<?php if($fetchtch->approval_stage==4){ ?>

<script type="text/javascript">

  function dispSlct(){
$("#jvasignf").prop('disabled', true);

 $('#userins').hide();

 
   }

</script>

<?php } } ?>

<?php

}

?>
