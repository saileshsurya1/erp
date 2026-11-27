<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
if(isset($_POST['s_d'])) {

 $asset_no = $_POST['s_d'];
 $query = mysqli_query($con, "SELECT * FROM `aset_stock_entry` WHERE auto_serial = '$asset_no' AND status='1'");
 $fetch = mysqli_fetch_object($query);
 $query2 = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE asset_no = '$asset_no' AND status = '1'");
 $query3 = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE asset_no = '$asset_no' ORDER BY id DESC LIMIT 1");
 $data= mysqli_fetch_object($query3);
  if(mysqli_num_rows($query2) > 0) {  
      echo "<i style=color:#D71313;>"."ASSET ALREADY ASSIGNED"."</i>";
  } else{         
    ?>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>    
<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
  <div class="form-group">
    <label for="used">USED:</label>
        <select name="used" id="used" class="form-control select2">
            <option value="0">--Select--</option>
            <option value="1">Old</option>
            <option value="2">New</option>
        </select>
      </div>
    </div>
<div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
      <label for="aset_name">Asset Name:</label>
      <input type="text" name="aset_name" id="aset_name" class="form-control" value="<?php echo htmlspecialchars($fetch->description); ?>" readonly>
    </div>
  </div>
  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">

      <label for="ass_ser">Serial NO:</label>
      <input type="text" name="ass_ser" id= "ass_ser "class="form-control" value="<?php echo $fetch->serial_no ; ?>" readonly>

    </div>
  </div>
  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
      <label for="ass_qty">QTY:</label>
       <input type="text" name="ass_qty" id="ass_qty"class="form-control" value="<?php echo $fetch->qty ; ?>" readonly>
    </div>
  </div>
  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
      <label for="ass_godown">Godown:</label>
      <input type="text" name="ass_godown" id="ass_godown" class="form-control" value="<?php echo $fetch->godowo ; ?>" readonly>
    </div>
  </div>
</div>
<div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
       <label for="ass_to">Assign To:</label>
       <select name="ass_to" id="ass_to" class="form-control select2">
          <option value=''>Type to Select Name</option> -->
          <?php
             $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
             $efq=mysqli_query($con,$eq); 
             
             while ($egq = mysqli_fetch_object($efq))
                 { 
               echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                 }
             ?>
       </select>
    </div>
  </div>
  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
      <label for="pdate"> Assign Date:</label>
        <input type="text" name="from_date" id="from_date" placeholder="YYYY-MM-DD"  class="form-control datepicker" autocomplete="off">
    </div>
  </div>
  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
      <label for="psite"> Project Site:</label>
       <input type="text" name="site" id="site"   class="form-control" autocomplete="off" >
    </div>
  </div>
</div>
<div class="col-lg-12">
  <div id="km_run"></div>
</div>
<div class="col-lg-12" >
   <input type="submit" name="itemsbmt"  id="itemsbmt"
 value="SUBMIT" class="btn btn-success mr-2"  class="btn btn-success mr-2" style="float: right;" >
</div> 
<?php } } //} ?>
<script type="text/javascript">
   $(function(){    
    $('.select2').select2();
      });
   $(document).ready(function(){
         var asset = $("#ass_no").val();
         console.log(asset) ;
        $('#from_date').datetimepicker({

          format:'YYYY-MM-DD',
          
          widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'
        }
        });
          $.ajax({
            url:"km_run.php",
            data:{i_dv:asset},
            type:'POST',
            success:function(data) {
             
              var sd = $.trim(data);
              $("#km_run").html(sd);
              loaddate();
            }
          });
         

 //For validation         
  $("#itemsbmt").click(function(){
    var asset_no = $("#ass_no").val();
    var subtype = $("#used").val();
    var assaign_to = $("#ass_to").val();
    var assaign_date = $("#pdate").val();
    var project_site = $('#psite').val();
    var km_read = $("#km_read").val();
    var km_read_date = $("#read_date").val();
    if( asset_no ==''){
    $('#ass_no').css("border","2px solid #ec1313");
    alert("Please provide required asset no");
    $('#ass_no').focus();
    return false;
    }
    if( subtype =='0'){
      $('#ass_no').css("border","1px solid #D3D3D3");
    $('#used').css("border","2px solid #ec1313");
    alert("Please provide the entered asset is new or old");
    $('#used').focus();
    return false;
    }
    if( assaign_to ==''){
      $('#ass_no,#used').css("border","1px solid #D3D3D3");
    $('.form-control-select').css("border","2px solid #ec1313");
    alert("Provide assign to");
    $('.form-control-select').focus();
    return false;
    }
    if( assaign_date ==''){
      $('#ass_no,#used').css("border","1px solid #D3D3D3");
       $('.form-control-select').css("border","1px solid #D3D3D3");
    $('#pdate').css("border","2px solid #ec1313");
    alert("Mention the date of asset assign");
    $('#pdate').focus();
    return false;
    }
    if( project_site ==''){
      $('#ass_no,#ass_to,#used,#pdate').css("border","1px solid #D3D3D3");
      $('.form-control-select').css("border","1px solid #D3D3D3");
    $('#psite').css("border","2px solid #ec1313");
    alert("Provide the location in which project is alerted");
    $('#psite').focus();
    return false;
    }
    if( km_read ==''){
      $('#ass_no,#ass_to,#used,#pdate,#psite').css("border","1px solid #D3D3D3");
      $('.form-control-select').css("border","1px solid #D3D3D3");
    $('#km_read').css("border","2px solid #ec1313");
    alert("Provide the vechile last runed km reading");
    $('#km_read').focus();
    return false;
    }
    if( km_read_date ==''){
      $('#ass_no,#ass_to,#pdate,#used,#psite,#km_read').css("border","1px solid #D3D3D3");
      $('.form-control-select').css("border","1px solid #D3D3D3");
    $('#read_date').css("border","2px solid #ec1313");
    alert("Provide the vechile last runned km reading updated date");
    $('#read_date').focus();
    return false;
    }
    else {
        return true;
    }
  });
 });
</script>