<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
 $doc_id = mysqli_real_escape_string($con,$_POST['doc_id']);
 $dep_id = mysqli_real_escape_string($con,$_POST['dep_id']);

   function docname($con,$doc_id){

     $docname = mysqli_query($con, "SELECT * FROM `doc_library` WHERE `id`='$doc_id' ");
            $fthe = mysqli_fetch_object($docname);
            return $fthe->doc_name;

 }
 function getdepartment($con,$dep_id){

     $deptname = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `id`='$dep_id' and status='1'");
            $fthd = mysqli_fetch_object($deptname);
            return $fthd->dept_name;

 }
?>
 <h4> Entry Details:</h4>
  <u><h5><?=docname($con,$doc_id);?>  (<?=getdepartment($con,$dep_id);?> Department)</h5></u>
<h5 id="msg" style="color:green;"></h5>
<span style="float:right;">
          <button class="btn btn-warning btn-xs back"   style="font-weight: bold;">Back to List</button>
 </span>
<form method="post" action="" enctype="multipart/form-data"  id="entry_doc">
	<input type="hidden" name="doc_id" value="<?php echo $doc_id; ?>">
	<input type="hidden" name="dep_id" value="<?php echo $dep_id; ?>" >
<div class="col-lg-12">   
 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="margin-bottom: 30px;">
      <label for="orgnstn_id">Organisation</label>
      <select name="orgnstn_id" class="form-control" id="orgnstn_id" required>
      <option value="">--Select--</option>
      <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
      while ($roworg = mysqli_fetch_object($orgn))
       { 
       echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
        } 
        ?>     
  </select>
 </div>
</div>

<?php 
 $get_field = mysqli_query($con,"SELECT * FROM `doc_field` WHERE `doc_id`= '$doc_id' order by sequence");  
 while($fetch_field=mysqli_fetch_object($get_field)){?>
<div class="col-lg-12">
 
  <div class="col-lg-3">
      <label for="staticEmail"><?=$fetch_field->field;?></label>
      <input type="hidden" name="field_name[]" value="<?=$fetch_field->id;?>">
      <input type="hidden" name="field_type[]" value="<?=$fetch_field->fieldtype;?>">
  </div>
    <div class="col-sm-4">
    <?php if($fetch_field->fieldtype == 'Text') {?> 
     <input type="text" class="form-control" name="<?=$fetch_field->id;?>" required autocomplete="off">

      <?php } else if($fetch_field->fieldtype == 'Attachment') {?>
       <input type="file" class="form-control"  name="<?=$fetch_field->id;?>" required>

     <?php } else if($fetch_field->fieldtype == 'Date') {?>
      <input type="date" class="form-control"  name="<?=$fetch_field->id;?>" autocomplete="off" required>

      <?php } else if($fetch_field->fieldtype == 'Time') {?>
      <input type="datetime-local" class="form-control" required name="<?=$fetch_field->id;?>" autocomplete="off">

     <?php } else if($fetch_field->fieldtype == 'Number') {?>
      <input type="text" onkeyup="if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,'')"  class="form-control" required name="<?=$fetch_field->id;?>" autocomplete="off">

      <?php } else if($fetch_field->fieldtype == 'Float') {?>
      <input type="text" id="type_float" class="form-control" onkeypress="return isNumberKey(event)" name="<?=$fetch_field->id;?>" required autocomplete="off">
     <?php } ?> 

     <br>
    </div>
</div>
 <?php } ?>   
<div class="col-lg-12">
<div class="col-sm-8">
<input type="submit" name="submit" value="SAVE" id="save" class="btn btn-success mr-2" style="float:right;">
</div>
</div>
</form>

 <script>
 function isNumberKey(evt)
       {
         var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
       }
      
 </script>

<script>
$(document).ready(function() {

$("#entry_doc").submit(function(e){
    e.preventDefault();
 var formData = new FormData(this);
     
    // alert(formdata);
  
    $.ajax({
    	type:"POST",
    	url:'entry_doclibrarydata.php',

    	data:formData,
      contentType: false,
      cache: false,
      processData:false,

    	success: function(result){
      

     $("#entry_doc")['0'].reset();
     $("#msg").html("Form Has Been  Successfuly Submitted. ");
 
     //  }
     
       

    	}

     });
 });


$(".back").click(function(){

 var doc_id = <?php echo $doc_id ?>;
 var dep_id = <?php echo $dep_id?>;
 $.ajax({
 	  type:"POST",
 	  url:'vew_doclibraylist.php',
 	  data:{doc_id:doc_id,dep_id:dep_id},
 	  success:function(result){
 	  	$("#bind").html(result);

 	  }
 });
});

 });

 </script>
