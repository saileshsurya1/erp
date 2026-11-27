
<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['m_id'])&& isset($_POST['m_d']))
{
$id = $_POST['m_id']; 
$sub_id = $_POST['m_d'];}?>

<label for="sub_material">Sub Material</label>
 <select name="sub_material" id="sub_material" class="form-control ">

<option value="">--Select-Sub-Project--</option>

<?php
$sub_project = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `pid` = '$id'");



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
                  url:"handover_cmc.php",
                  data:{s_d:project_m,p_id:subproject},
                  type:'POST',
                  success:function(data) {

                  var sd = $.trim(data);
                  $("#handover_listing").html(sd);
                 
     
       }
                });
      }
     
    });

  });
</script>


