<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');

$dep_id  = mysqli_real_escape_string($con,$_POST['dep_id']);
$doc_id  = mysqli_real_escape_string($con,$_POST['doc_id']);

if(isset($_POST['entryto']))
{

$total_count    = count($_POST['entryto']);
$created_date   = date("Y-m-d");
$total_count    = count($_POST['entryto']);


for ($j=0; $j<$total_count; $j++) {

    $entry_name = $_POST['entryto'][$j];
    $insert_data = mysqli_query($con,"INSERT INTO doc_entrytouser(dep_id,doc_id,entry_name,created_date) VALUES('$dep_id','$doc_id','$entry_name','$created_date')");


//to chack assignto user exit or not
}
}

$sql="select * from doc_entrytouser where dep_id='$dep_id' and  doc_id='$doc_id' order by id desc";
$res_emp=mysqli_query($con,$sql);
$countemp=mysqli_num_rows($res_emp);
if($countemp>0)
{
while($rows=mysqli_fetch_assoc($res_emp)){
 $entryemp[]  = $rows['entry_name'];
 }
$value1 = implode(",", $entryemp);
$eq = "SELECT * FROM `doc_viewtouser` WHERE dep_id='$dep_id' and  doc_id='$doc_id' and view_name NOT IN($value1) order by `id` ASC";

}else{

$eq = "SELECT * FROM `doc_viewtouser` WHERE dep_id='$dep_id' and  doc_id='$doc_id' order by `id` ASC";

}

 function empname($con,$emp_id){

     $empname = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id' ");
            $fthe = mysqli_fetch_object($empname);
            return $fthe->fullname;


 }

?>
  <script type="text/javascript">
  $(document).ready(function () {
      $('#entryto').selectize({
          sortField: 'text'
      });
  });
</script> 
 
   <form method="post" id="entry_assign" class="entassign">
           <input type="hidden" name="dep_id" value="<?=$dep_id ?>" id="dep_id">
            <input type="hidden" name="doc_id" value="<?=$doc_id;?>" id="doc_id"> 

            <div class="input_fields_wrap">
                 <div class="col-lg-12">
                             <div class="col-lg-6">
                    <div class="form-group">
                      <label for="tname">Entry</label>
                       <select name="entryto[]" id="entryto" class="form-control" required>
                                <option value=''>Type to Select Name</option>
                                 <?php
                                

                                $efq=mysqli_query($con,$eq); 

                                 while ($egq = mysqli_fetch_object($efq))
                                 { 
                               echo '<option value="'. $egq->view_name . '">' .empname($con,$egq->view_name).'</option>';
                                 }
                                ?>
                        </select>
                  </div>  
                  </div>
                  <div class="col-lg-1">
                    <div class="form-group">
                     <button class="btn btn-primary btn-xs add_field_button">+</button>
                    </div>
                  </div>
                  <input type="submit" name="submit" id="submit" value="SAVE" class="btn btn-success mr-2" style="float:left;">
               
             </div>
  

              </div>
               </form>
             
    <div class="col-lg-12" >

       <div class="col-lg-6">
                <h5> Entry Listing</h5>
          <?php
                $sql="select *  from doc_entrytouser where dep_id='$dep_id' and  doc_id='$doc_id' order by id desc";
                $res=mysqli_query($con,$sql);
                $count=mysqli_num_rows($res);
                if($count>0){
                ?>
                   
                     <table id="row_data">
                    <?php
                    while($row=mysqli_fetch_assoc($res)){
                        ?>
                        <tr id="row<?php echo $row['id']?>">
                            <td width="95%"><?=empname($con,$row['entry_name'])?></td>
                            <td><button type="button" class="btn btn-danger btn-xs entry_del"  data-id="<?php echo $row['id']?>">X</button></td>
                        </tr>
                        
                 <?php
                    }
                  
                    ?>
                        
                </table>
                <?php }else { 
                    echo "No data found";
                }
             ?>
             <br>
            <br>
         </div>
     </div>



<script >
$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var entry_add_button      = $(".add_field_button");
  
    var x = 1; //initlal text box count
    $(entry_add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
           

           $(wrapper).append('<div class="col-lg-12"  id="append"><div class="col-lg-6"><div class="form-group"><select name="entryto[]" id="entryto'+x+'"  class="form-control" required><option value="">Type to Select Name</option><?php $efq=mysqli_query($con,$eq); while ($egq = mysqli_fetch_object($efq)) { echo '<option value="'. $egq->view_name . '">' .empname($con,$egq->view_name).'</option>'; } ?> </select></div></div><button class="btn btn-danger btn-xs entryremove_field" style="margin-top:3px;">X</button></div>'); 
            
        }   
        $('#entryto'+x).selectize({
                sortField: 'text'
                    });
        
    });

   
    $(wrapper).on("click",".entryremove_field", function(e){ //user click on remove text
         $(this).closest('#append').remove();x--;
    })
});
</script>

<script>

$(document).ready(function() {


$("#entry_assign").submit(function(e) {
      e.preventDefault();
   
      var form = $(this);
   // alert(dep_id);

   $.ajax({
          type:"POST",
          url:'entrydata.php',
          data:form.serialize(), 
        
          success:function(result){
          $("#entryget_data").html(result);
          //$("select[name='entryto[]']").val('');

       // $("select[name='entryto[]']").each(function() { //loop through all the select elements
        //var val = this.value;

        // var select = $(this).selectize();
        
         //select[0].selectize.removeItem(val);
        // 3. Refresh the select
          //select[0].selectize.refreshItems();

         
        }
    });
 });

 });


function loaddata()
{
    var doc_id='<?php echo $dep_id; ?>';
    var dep_id='<?php echo $dep_id; ?>';
      $.ajax({
          type:"POST",
          url:'entrydata.php',
          data:{dep_id:dep_id,doc_id:doc_id}, 
        
          success:function(result){
          $("#entryget_data").html(result);
          
        }
        });
}

$(document).ready(function() {

$(".entry_del").click(function() {
   var ent_delid = $(this).data('id');
   $.ajax({
          type:'POST',
          data:{id:ent_delid},
          url:'delete.php',
         
          success:function(result){
           jQuery('#row'+ent_delid).hide();
           loaddata();
        
          }
        });
  
            
       }); 

 }); 
</script>