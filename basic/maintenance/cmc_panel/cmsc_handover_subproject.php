
<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['s_id']))
{
$id = $_POST['s_id']; ?>

<label for="sub_project">Sub Project</label>
 <select name="sub_project" id="sub_project" class="form-control sub_project">

<option value="">--Select-Sub-Project--</option>

<?php
$sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid` = '$id' AND `status`='1'");



while($sub_project_name = mysqli_fetch_object($sub_project))
{
	echo "<option value='".$sub_project_name->id."'>".$sub_project_name->spname."</option>";
}
?>
</select>
<?php

}

?>

<script type="text/javascript">
  $(document).ready(function () {
      $('#sub_project').selectize({
          sortField: 'text'
      });
  });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $("#sub_project").change(function(){
      var project_m = $("#project").val();
      var subproject = $("#sub_project").val();
      
      // console.log(project);
      if(project_m != '')
      {
         $.ajax({
                  url:"handover_table.php",
                  data:{s_d:project_m,p_id:subproject},
                  type:'POST',
                  success:function(data) {

                  var sd = $.trim(data);
                 
                  $("#cmc_table").html(sd);
                 
     
       }
                });
      }
     
    });

  });
</script>


