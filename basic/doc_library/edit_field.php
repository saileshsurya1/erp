<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); 
  $doc_id = $_POST['doc_id'];
    $dep_id = $_POST['dep_id'];


$res = mysqli_query($con,"select * from doc_library  where id='$doc_id'");
$get_res = mysqli_fetch_object($res);

if(isset($_POST['doc_id']))
{
    $field_name    = $_POST['field_name'];


  
    $created_date   = date("Y-m-d");

   foreach($field_name as $key=>$val)
   {

  

     $vals = $val;
     
   $input_type = $_POST[$vals];

  

$update_records = mysqli_query($con,"UPDATE `doc_field` SET field ='$input_type' where doc_id='$doc_id' and id='$vals'");
$update_records = mysqli_query($con,"UPDATE `doc_formdata` SET fields_data ='$vals'  where dep_id='$dep_id' and doc_id='$doc_id' and fields_data='$vals'");





 

     }
  }

?>
<h5 id="msg" style="color:green;"></h5>
 <span style="float:right;">
          <button class="btn btn-warning btn-xs back"  style="font-weight: bold;">Back to List</button>
        </span>
<form method="post" action="" class="insert_field">
   <div class="col-lg-12">
               <!-- Body Starts Here -->  
            
        <div class="col-lg-6">

                    <div class="col-lg-6">
                    <div class="form-group">
                      <label for="tname">Name of Document</label>                    
                     <input type="text" name="document" id="document" disabled  class="form-control" value="<?=$get_res->doc_name;?>" >
                           <input type="hidden" name="doc_id" value="<?=$doc_id;?>">
                           <input type="hidden" name="dep_id" value="<?=$dep_id;?>">
                           
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      &nbsp;
                    </div>
                  </div>
                </div>
                
                </div>
            </div>
             <div class="col-lg-12">
                <div class="col-lg-6" >
            
                    <table class="table table-striped" border="1px;">

                                        <thead> 

                                            <tr> 

                                                <th  style="width:20px;">sl.no</th>

                                                <th>Fields</th>

                                                
                                            
                                                
                                            </tr> 

                                        </thead> 
                    <tbody>
                   
                    <?php 
                       $get_field = mysqli_query($con,"SELECT * FROM `doc_field` WHERE `doc_id`= '$doc_id'" ); 
                        $i=1;
                         $count = mysqli_num_rows($get_field);                            
                        while($fetch_field=mysqli_fetch_object($get_field)){
                         ?>
                        <tr> 
                          <td><?=$i;?></td> 
                          <td><input type="text" name="<?=$fetch_field->id;?>" value="<?=$fetch_field->field;?>" class="form-control" required ></td>
                          <input type="hidden" name="field_name[]" value="<?=$fetch_field->id;?>">
                           </tr> 
                           <?php
                           $i++;
                            }
                            ?>
                                         
            
                                </tbody>


                            </table>
            <input type="submit" name="submit" id="doc" value="Update" class="btn btn-success mr-2" style="float:right;">
                        </div>
        
            </div>
                
                
                <p style="padding-top:20px;">&nbsp;</p>
                            
                 <!-- //Body Ends Here -->      
       </div>
  </form>

<script>
$(document).ready(function() {
  


 $("#doc").click(function(){
             
            var documents = $("#document").val();
            var fieldno   = $("#fieldno").val();
                                   
            if(documents ==''){

            $('#document').css("border","2px solid #ec1313");
            alert("Enter Name of  Document");
            $('#document').focus();
            return false;
            }
            
             else if( fieldno ==''){
            $('#fieldno').css("border","2px solid #ec1313");
            alert("Enter Number of field");
            $('#fieldno').focus();
            return false;
            }
           
            else {
              return true;
            }

         });


$(".insert_field").submit(function(e){

    e.preventDefault();
    var form = $(this);
    $.ajax({
            type:"POST",
            url:'edit_field.php',
            data:form.serialize(),
            success:function(result){
     $("#showeditdata").html(result);
  $("#msg").html("Field Has Been  Successfuly Added.");


       }
    })
});
});


</script>



<script>

$(document).ready(function() {
  
  $(".back").click(function() {
    var doc_id = <?=$doc_id?>;
    var department_id = <?=$dep_id?>;
    
    //var doc_id= $(document).closest('#viewdetails').find("#doc_id").val();
    //alert(doc_id);

   $.ajax({
          type:'post',
          data:{id:doc_id,did:department_id},
          url:'vew_docdetail.php',
         
          success:function(result){
           
            $('#bind').html(result);
            
          }
        });
 });
 });

</script>