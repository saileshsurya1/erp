<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
$dep_id  = mysqli_real_escape_string($con,$_POST['dep_id']);
$doc_id  = mysqli_real_escape_string($con,$_POST['doc_id']);

if(isset($_POST['view']))
{


  $total_count    = count($_POST['view']);



$created_date   = date("Y-m-d");
  $total_count    = count($_POST['view']);


for ($j=0; $j<$total_count; $j++) {

    $view_name = $_POST['view'][$j];
    $insert_data = mysqli_query($con,"INSERT INTO doc_viewtouser(dep_id,doc_id,view_name,created_date) VALUES('$dep_id','$doc_id','$view_name','$created_date')");


//to chack view user exit or not
}
}

$sqlv="select * from doc_viewtouser where dep_id='$dep_id' and  doc_id='$doc_id'order by id desc";
$res_empv=mysqli_query($con,$sqlv);
$countempv=mysqli_num_rows($res_empv);
if($countempv>0)
{
while($rows=mysqli_fetch_assoc($res_empv)){
 $view_nameemp[]  = $rows['view_name'];
 }
$value2 = implode(",", $view_nameemp);
$eqv = "SELECT * FROM `mstr_emp` WHERE `status`='1' and id NOT IN($value2) order by `fullname` ASC";

}else{

$eqv = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
}

 function empname($con,$emp_id){

     $empname = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id' ");
            $fthe = mysqli_fetch_object($empname);
            return $fthe->fullname;


 }

?>
  <script type="text/javascript">
  $(document).ready(function () {
      $('#view').selectize({
          sortField: 'text'
      });
  });
</script> 
 
 
      <form method="post" id="view_assign" >
           <input type="hidden" name="dep_id" value="<?=$dep_id ?>" id="dep_id">
            <input type="hidden" name="doc_id" value="<?=$doc_id;?>" id="doc_id"> 

            <div class="input_fields_wraps">
                 <div class="col-lg-12">
                             <div class="col-lg-6">
                    <div class="form-group">
                      <label for="tname">View</label>
                       <select name="view[]" id="view" class="form-control" required>
                                <option value=''>Type to Select Name</option>
                                 <?php
                                

                                $efq=mysqli_query($con,$eqv); 

                                 while ($egq = mysqli_fetch_object($efq))
                                 { 
                                echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                                 }
                                ?>
                        </select>
                  </div>  
                  </div>
                  <div class="col-lg-1">
                    <div class="form-group">
                      <button class="btn btn-primary btn-xs add_field_buttons">+</button>
                    </div>
                  </div>
                  <input type="submit" name="submit" id="submit" value="SAVE" class="btn btn-success mr-2" style="float:left;">
               
             </div>
  

              </div>
               </form>
             
              <div class="col-lg-12" >
              <div class="col-lg-6">
                <h5> View Listing</h5>
                <?php
                
                if($countempv>0){
                ?>
                     <table>
                    <?php

                    $sqlview="select * from doc_viewtouser where dep_id='$dep_id' and  doc_id='$doc_id'order by id desc";
                    $ress=mysqli_query($con,$sqlview);
                    $countemp=mysqli_num_rows($ress);

                    while($row=mysqli_fetch_assoc($ress)){
                        ?>
                        <tr id="rows<?php echo $row['id']?>">
                            <td width="95%"><?=empname($con,$row['view_name'])?></td>
                            
                            <td><button type="button" class="btn btn-danger btn-xs view_del"  data-id="<?php echo $row['id']?>">X</button></td>
                        </tr>
                       
                 <?php
                    }
                  
                    ?>
                        
                </table>
                <?php }else { 
                    echo "No data found";
                } ?>
                <br>
                <br>
               

            </div>
                </div> 
             
        


<script >
$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wraps"); //Fields wrapper
    var view_add_button      = $(".add_field_buttons");
  
    var x = 1; //initlal text box count
    $(view_add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           

           $(wrapper).append(' <div class="col-lg-12"  id="append"><div class="col-lg-6"><div class="form-group"><select name="view[]" id="view'+x+'" class="form-control" required><option value="">Type to Select Name</option><?php $efq=mysqli_query($con,$eqv); while ($egq = mysqli_fetch_object($efq)) { echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>'; } ?> </select></div></div><button class="btn btn-danger btn-xs view_remove_field" style="margin-top:3px;">X</button></div>'); 



            
        }  

        $('#view'+x).selectize({
                sortField: 'text'
                    });
        

 
        
    });

   
    $(wrapper).on("click",".view_remove_field", function(e){ //user click on remove text
         $(this).closest('#append').remove();
    })
});
</script>

<script>

$(document).ready(function() {


$("#view_assign").submit(function(e) {
      e.preventDefault();
   
      var form = $(this);
   // alert(dep_id);

   $.ajax({
          type:"POST",
          url:'viewdata.php',
          data:form.serialize(), 
        
          success:function(result){
          $("#viewget_data").html(result);
          
        }
        });
 });


$(".view_del").click(function() {
   var view_delid = $(this).data('id');

  
   $.ajax({
          type:'POST',
          data:{id:view_delid},
          url:'viewdelete.php',
         
          success:function(result){
           jQuery('#rows'+view_delid).hide();
           loaddatav();
          
          }
        });
  
            
       }); 


 });
function loaddatav()
{
    var doc_id=$('#doc_id').val();
    var dep_id=$('#dep_id').val();
      $.ajax({
          type:"POST",
          url:'viewdata.php',
          data:{dep_id:dep_id,doc_id:doc_id}, 
        
          success:function(result){
          $("#viewget_data").html(result);
          
        }
        });
}
</script>
</script>
