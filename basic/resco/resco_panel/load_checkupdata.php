 <?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['p_id']) && isset($_POST['s_id']))
{
  $p_id = $_POST['p_id'];
  $s_id = $_POST['s_id'];
   $unique = $_POST['unique'];
?>
  
<div class="col-lg-4">

                           <input type="hidden" name="pro_name" id="pro_name" value="<?php echo $p_id?>">
                           <input type="hidden" name="subpro_name" id="subpro_name" value="<?php echo $s_id?>">
                           <input type="hidden" name="unique" id="unique" value="<?php echo $unique ; ?>">
                                             
                                         
                                            <div class="form-group">
                                             <label for="person_assigned1">Person Assigned</label>
                                            <select name="person_assigned1" id="person_assigned1" class="form-control operator">
                                              <option value="">--SELECT--</option>
                                              <?php
                                              $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' ";
                                              $efq=mysqli_query($con,$eq); 
                                               while ($egq = mysqli_fetch_object($efq))
                            {
                              echo '<option value="'. $egq->id . '">'.$egq->fullname.'</option>';
                            }
                                              ?>
                                            </select>
                                 <script type="text/javascript">
  $(document).ready(function () {
      $('#person_assigned1').selectize({
          sortField: 'text'
      });
  });
</script>
                                            </div>
                                          </div>
                                               <div class="col-lg-4">
                                              
                                          
                                            <div class="form-group">
                                            <label for="mode1">Mode</label>
                                               <select name="mode1" id="mode1" class="form-control">
                                              <option value="">--SELECT--</option>
                                               <option value="Daily">Daily</option>
                                               <option value="Weekly">Weekly</option>
                                                <option value="fortnight">fortnight</option>
                                              <option value="Monthly">Monthly</option>
                                              <option value="Quaterly">Quaterly</option>
                                               <option value="Half Yearly">Half yearly</option>
                                              <option value="Yearly">Yearly</option>
                                            </select>
                                            </div>
                                          </div>
                                          <div class="col-lg-12">
                                           <div class="col-lg-4">
                                            
                                          
                                            <div class="form-group">
                                            <label for="initial_month1">1st Month</label>
                                               <input type="text" name="initial_month1" id="initial_month1" class="form-control">
                                            </div>
                                             
                                          </div>
                                        </div>
                                          <script type="text/javascript">
                                $(document).ready(function () {
                                $('#initial_month1').datetimepicker({

                                    format:'YYYY-MM-DD',
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                  });
                                });
                                </script>
                                <script type="text/javascript">
                                    
                                     $(document).ready(function () {

      $("#initial_month1").blur(function(){
        var project = $('#pro_name').val();
        var subproject = $('#subpro_name').val();
        var mode = $('#mode1').val();
        var initial_date = $('#initial_month1').val();
        var unique = $('#unique').val();
        if(mode != '')
        {
        $.ajax({
            url:"check_slot_list.php",
           data:{p_id:project,s_id:subproject,mode:mode,date:initial_date,unique:unique},
            type:'POST',
            success:function(data) {
             
              var sd = $.trim(data);
              $("#check_slot_list").html(sd);
            
            }
          });
        

      }

      }); 
    });
                                </script>
                                 <?php
                                        }
                                        ?>
                                        