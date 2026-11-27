<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 

$dep_id  = mysqli_real_escape_string($con,$_POST['dep_id']);
$doc_id  = mysqli_real_escape_string($con,$_POST['doc_id']);

function empname($con,$emp_id){

     $empname = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id' ");
            $fthe = mysqli_fetch_object($empname);
            return $fthe->fullname;

 }


if(isset($_POST['down']))
{

$total_count    = count($_POST['down']);

$created_date   = date("Y-m-d");
  $total_count    = count($_POST['down']);


for ($j=0; $j<$total_count; $j++) {

    $download_name = $_POST['down'][$j];
    $insert_data = mysqli_query($con,"INSERT INTO doc_downloadtouser(dep_id,doc_id,download_name,created_date) VALUES('$dep_id','$doc_id','$download_name','$created_date')");

//to chack view user exit or not
}
}

$sqld="select * from doc_downloadtouser where dep_id='$dep_id' and  doc_id='$doc_id'order by id desc";
$res_empd=mysqli_query($con,$sqld);
$countempd=mysqli_num_rows($res_empd);
if($countempd>0)
{
while($rows=mysqli_fetch_assoc($res_empd)){
 $download_nameemp[]  = $rows['download_name'];
 }
$value3 = implode(",", $download_nameemp);
$eqd = "SELECT * FROM `doc_viewtouser` WHERE dep_id='$dep_id' and  doc_id='$doc_id' and view_name NOT IN($value3) order by `id` ASC";

}else{

$eqd = "SELECT * FROM `doc_viewtouser` WHERE dep_id='$dep_id' and  doc_id='$doc_id'order by `id` ASC";
}
 
?>
  <script type="text/javascript">
  $(document).ready(function () {
      $('#down').selectize({
          sortField: 'text'
      });
  });
</script> 
     
      <form method="post" id="download_assign" >
           <input type="hidden" name="dep_id" value="<?=$dep_id ?>" id="dep_id">
            <input type="hidden" name="doc_id" value="<?=$doc_id;?>" id="doc_id"> 

           <div class="input_fields_wrapss">
                 <div class="col-lg-12">
                             <div class="col-lg-6">
                    <div class="form-group">
                      <label for="tname">Download</label>
                      <select name="down[]" id="down" class="form-control" required>
                                <option value=''>Type to Select Name</option>
                                 <?php
                                

                                $efq=mysqli_query($con,$eqd); 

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
                      <button class="btn btn-primary btn-xs add_field_buttonss">+</button>
                    </div>
                  </div>
                  <input type="submit" name="submit" id="submit" value="SAVE" class="btn btn-success mr-2" style="float:left;">
               
             </div>
  

              </div>
               </form>
             
              <div class="col-lg-12" >
              <div class="col-lg-6">
                <h5> Download Listing</h5>
                <?php
                
                if($countempd>0){
                ?>
                     <table>
                    <?php

                    $sqldown="select * from doc_downloadtouser where dep_id='$dep_id' and  doc_id='$doc_id'order by id desc";
                    $resd=mysqli_query($con,$sqldown);
                  $countemp=mysqli_num_rows($resd);

                    while($row=mysqli_fetch_assoc($resd)){
                        ?>
                        <tr id="rows<?php echo $row['id']?>">
                            <td width="95%"><?=empname($con,$row['download_name'])?></td>
                            
                            <td><button type="button" class="btn btn-danger btn-xs down_del"  data-id="<?php echo $row['id']?>">X</button></td>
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
             
         
        


<script>

$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrapss"); //Fields wrapper
    var down_add_button      = $(".add_field_buttonss");
  
    var x = 1; //initlal text box count
    $(down_add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           

           $(wrapper).append('<div class="col-lg-12"  id="append"><div class="col-lg-6"><div class="form-group"><select name="down[]" id="down'+x+'" class="form-control" required><option value="">Type to Select Name</option><?php $efq=mysqli_query($con,$eqd); while ($egq = mysqli_fetch_object($efq)) {  echo '<option value="'. $egq->view_name . '">' .empname($con,$egq->view_name).'</option>'; } ?> </select></div></div><button class="btn btn-danger btn-xs down_remove_field" style="margin-top:3px;">X</button></div>'); 

         } 


          $('#down'+x).selectize({
                sortField: 'text'
                    });
          
        
    });

   
    $(wrapper).on("click",".down_remove_field", function(e){ //user click on remove text
         $(this).closest('#append').remove();
    })




});
</script>


<script>

$(document).ready(function() {



$("#download_assign").submit(function(e) {
      e.preventDefault();
   
      var form = $(this);
  

   $.ajax({
          type:"POST",
          url:'downloadget_data.php',
          data:form.serialize(), 
        
          success:function(result){
          $("#getdownload_data").html(result);
          
        }
        });
 });


$(".down_del").click(function() {
   var down_delid = $(this).data('id');

  
   $.ajax({
          type:'POST',
          data:{id:down_delid},
          url:'downdelete.php',
         
          success:function(result){
           jQuery('#rows'+down_delid).hide();
          // v();
          loaddatad();
    
          }
        });     
   
 });


 });
function loaddatad()
{
    var doc_id=$('#doc_id').val();
    var dep_id=$('#dep_id').val();
      $.ajax({
          type:"POST",
          url:'downloadget_data.php',
          data:{dep_id:dep_id,doc_id:doc_id}, 
        
          success:function(result){
          $("#getdownload_data").html(result);
          
        }
        });
}
</script>
