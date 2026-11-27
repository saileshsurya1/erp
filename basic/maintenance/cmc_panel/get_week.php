
<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['s_id']))
{
$year = $_POST['s_id'];
 $weeknumber = idate('W', mktime(0, 0, 0, 12, 28, $year));
 ?>
 <input type="hidden" name="syear" id="syear" value="<?php echo $year;?>">
 <label for="sweek">Week</label>
 <select name="sweek" id="sweek" class="form-control" required style = "width: 100%;">

<option value="">--Select-Week Number--</option>

<?php
echo $weeknumber;
for($i=1;$i<=$weeknumber;$i++)
{
	echo "<option value='".$i."'>".$i."</option>";
}
?>
</select>
<script type="text/javascript">
  $(document).ready(function(){
    $("#sweek").change(function(){

      var year = $("#syear").val();
      var week = $("#sweek").val();
     
     
      
      // console.log(project);
      if(year != '' && week != '')
      {
      $.ajax({
                  url:"loadtable.php",
                  data:{s_d:year,p_id:week},
                  type:'POST',
                  success:function(data) {

                  var sd = $.trim(data);
               
                  $("#vn2").html(sd);
                 
     
       }
                });
      }
     
    });

  });
</script>

<?php
}

?>




