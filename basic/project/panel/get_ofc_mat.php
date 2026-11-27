<?php include("../../config.php"); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: get_ofc_mat.php <self page name>
# About Page: This page is used to add material details in office_material.php page.
        
# Creation By: Prabhat Pani 
# Creation Date: 2021-08-15

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-18

# Linked Page(s): office_material.php
# Database Tables: 

-->

<?php 
if(isset($_POST['sb_spl'])){
	$sb_no = $_POST['sb_no'];
	$sb_spl = $_POST['sb_spl'];
  $unq = $_POST['unq'];
}
  $mtqr = mysqli_query($con,"SELECT * FROM prj_material WHERE status = '1' ");
?>

<script>
  $(document).ready(function() {
    var max_field      = 150; //Maximum input boxes allowed
    var wrap         = $(".fieldLabour"); //Fields wrapper
    var add_material      = $(".addnew"); //Add button ID
   
    var y = 1; //initlal text box count
    $(add_material).click(function(f){ //on add input button click
      f.preventDefault();
      if(y < max_field){ //max input box allowed
        y++; //text box increment
      
        $(wrap).append('<div class="appendLabour col-lg-12"><input type="hidden" name="sub_sply[]" id="sub_sply" value="<?php echo $sb_spl; ?>"><input type="hidden" name="sub_wrk[]" id="sub_wrk" value="<?php echo $sb_no; ?>"><div class="col-lg-3"><div class="form-group"><select class="form-control" name="mat_name[]" id="mat_name'+y+'" data-id="'+y+'"><option value="">Select Material Name</option><?php while ($row = mysqli_fetch_object($mtqr)) { echo '<option value="' . $row->id .'">' . $row->material_name."</option>";}?></select></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="uom[]" id="uom'+y+'" class="form-control" readonly></div></div><button id="addrem" class="btn btn-danger btn-xs removenew" style="margin-top:5px;">X</button></div>'); //add input box
      }else{
        alert('Maximum '+max_field+' groups are allowed.');
      }

      $('#mat_name'+y).selectize({
        sortField: 'text'
      });

      $("#mat_name"+y).change(function() { 
        var dataId = $(this).attr("data-id");
        //var k = y-1;
        // alert(y);
        var material_id = $("#mat_name"+dataId).val();
        if(material_id != "") {
          $.ajax({
            url:"getuomnew.php",
            data:{m_id:material_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#uom"+dataId).val(resp);
            }
          });
        }
      });
    });
   
    $(wrap).on("click",".removenew", function(f){ //user click on remove text
        f.preventDefault();
    $(this).parent('.appendLabour').remove(); y--;
    });
  });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $("#mat_name").change(function() { 
      //var k = y-1;
      var material_id = $(this).val();
      if(material_id != "") {
        $.ajax({
          url:"getuomnew.php",
          data:{m_id:material_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#uom").val(resp);
          }
        });
      }
    });
  });
</script>

<script>
  $(document).ready(function() {
    $('#mat_name').selectize({
      sortField: 'text'
    });
  })
</script>

<input type="hidden" name="unqd" id="unqd" value="<?php echo $unq; ?>">
<fieldset>
  <div class="fieldLabour" style="margin-top:25px;">
    <input type="hidden" name="sub_sply[]" id="sub_sply" value="<?php echo $sb_spl; ?>">
    <input type="hidden" name="sub_wrk[]" id="sub_wrk" value="<?php echo $sb_no; ?>">
    
    <div class="col-lg-12">
      <div class="col-lg-3">
        <div class="form-group">
          <label>Material</label>
          <select class="form-control" name="mat_name[]" id="mat_name">
            <option value="">Select Material Name</option>
            <?php 
              $mtqr = mysqli_query($con,"SELECT * FROM prj_material WHERE status = '1' ");
              while ($row = mysqli_fetch_object($mtqr)) { 
                echo "<option value='" . $row->id ."'>" . $row->material_name."</option>";
              }
            ?>
          </select>
        </div>
      </div>

      <div class="col-lg-2">
        <div class="form-group">
          <label>UOM</label>
          <input type="text" name="uom[]" id="uom" class="form-control" readonly>
        </div>
      </div>

      <div class="col-lg-1">
        <div class="form-group">
          <button class="btn btn-primary btn-xs addnew" style="margin-top:25px;">+</button>
        </div>
      </div>
    </div>
  </div>
</fieldset>