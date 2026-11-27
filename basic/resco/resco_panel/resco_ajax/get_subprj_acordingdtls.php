  <?php 
  require_once('../../../auth.php');
  require_once('../../../config.php');
  ?>
    <?php 
      if(isset($_GET['sub_p_id'])){ 
        $sub_p_id = $_GET['sub_p_id'];
        $project = $_GET['project'];
        ?>
        <input type="hidden" name="project" id="project" value="<?php echo $project;?>">
        <input type="hidden" name="sub_p_id" id="sub_p_id" value="<?php echo $sub_p_id;?>">
        <?php
      }
      if(isset($_GET['sub_pedit'])){ 
        $hiden_id = $_GET['hiden_id'];
        $sub_pedit = $_GET['sub_pedit'];
        $project = $_GET['project'];
        ?>
        <input type="hidden" name="project" id="project" value="<?php echo $project;?>">
        <input type="hidden" name="sub_pedit" id="sub_pedit" value="<?php echo $sub_pedit;?>">
        <?php
      } 
    ?>
    <script>
      $("#mat_name").change(function()
        { 
          var mat_name_id = $("#mat_name").val();
          //alert (mat_name_id);
          if( mat_name_id != '')
          {
            $.ajax({
              url:"resco_ajax/get_material_dtls.php",
              data:{mat_name_id:mat_name_id},
              type:'GET',
              success:function(hulk)
              {
                var sd = $.trim(hulk);
                var info = sd.split("#");
                var uom_name=info[0];
                $("#uom").val(uom_name);
                var hsn_code_nm=info[1];
                $("#hsn").val(hsn_code_nm);
              }
            });
          }
          else{
            $("#mat_name").val('');
            $("#uom").val('');
            $("#hsn").val('');
            $("#itemdesc").val('');
            $("#qty").val('');
          }
        });
    </script>
    <script type="text/javascript">
      function updateSelect() 
      {
        var selectedValue = [];
        $("select[name^='mat_name']").each(function(index, element) {
          var value = $(element).val();
          if (value.length > 0) {
            selectedValue.push(value);
          }
        });

        $("select[name^='mat_name'] option").attr("disabled", false);
        $("select[name^='mat_name'] option").not(":selected").each(function(index, element) {
          if (selectedValue.indexOf($(element).val()) !== -1) {
            $(element).attr("disabled", true);
          }
        });
      }

      var y =100;
      $(".add_append_button").click(function(e){ //on add input button click
      e.preventDefault();
      $(".append_feild").append('<tr id="append" class="tot_fields_wrap">'
        +'<td><div class="form-group material" id="material"><select class="form-control mat_name"  id="mat_name'+y+'" data-id="'+y+'" name="mat_name[]" required><?php echo '<option value="">'."--Select-Material--".'</option>'; if(isset($_GET['sub_p_id'])){ $get_mtrial = mysqli_query($con, "SELECT x.*,x.id as xid, y.* FROM resco_material_add x LEFT JOIN prj_material y ON x.material = y.id WHERE x.project_id ='$project' AND x.subproject_id = '$sub_p_id' ORDER BY y.`material_name` ASC"); if(mysqli_num_rows($get_mtrial) > 0){ while($ftch_mtrial = mysqli_fetch_object($get_mtrial)){ echo '<option value="'. $ftch_mtrial->id . '">' . $ftch_mtrial->material_name .'</option>'; } } } if(isset($_GET['sub_pedit'])){ $get_mtrial = mysqli_query($con, "SELECT x.*,x.id as xid, y.* FROM resco_material_add x LEFT JOIN prj_material y ON x.material = y.id WHERE x.project_id ='$project' AND x.subproject_id = '$sub_pedit' ORDER BY y.`material_name` ASC"); if(mysqli_num_rows($get_mtrial) > 0){ while($ftch_mtrial = mysqli_fetch_object($get_mtrial)){ echo '<option value="'. $ftch_mtrial->id . '">' . $ftch_mtrial->material_name .'</option>'; } } } ?> </select></div></td>'
        +'<td><div class="form-group"><textarea name="itemdesc[]" id="itemdesc'+y+'" class="form-control itemdesc" rows="1" required></textarea></div></td>'
        +'<td><div class="form-group"><input type="text" name="uom[]" id="uom'+y+'" class="form-control uom" autocomplete="off" required readonly></div></td>'
        +'<td><div class="form-group"><input type="text" name="hsn[]" id="hsn'+y+'" class="form-control hsn" autocomplete="off" required readonly></div></td>'
        +'<td><div class="form-group"><input type="text" name="qty[]" id="qty'+y+'"class="form-control qty" autocomplete="off" required onkeypress="return validateNumber(event);"></div></td>'
        +'<td><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td></tr>');

        $("#mat_name"+y).change(function()
        { 
          var did = $(this).attr("data-id");
          var mat_name_id = $("#mat_name"+did).val();
          //alert (mat_name_id);
          if( mat_name_id != '')
          {
            $.ajax({
              url:"resco_ajax/get_material_dtls.php",
              data:{mat_name_id:mat_name_id},
              type:'GET',
              success:function(hulk)
              {
                var sd = $.trim(hulk);
                var info = sd.split("#");
                var uom_name=info[0];
                $("#uom"+did).val(uom_name);
                var hsn_code_nm=info[1];
                $("#hsn"+did).val(hsn_code_nm);
              }
            });
          }
          else{
            $("#mat_name"+did).val('');
            $("#uom"+did).val('');
            $("#hsn"+did).val('');
            $("#itemdesc"+did).val('');
            $("#qty"+did).val('');
          }
        });
        // //////////not allow duplicat maiterial start////////////
        // $(document).ready(function(){
        //   $("#mat_name"+y).on('change', function(){
        //     var subprjmteril_name = false;
        //     var did = $(this).attr("data-id");
        //     var mat_name = $('#mat_name'+did).val();
        //     var project = $('#project').val();
              <?php //if(isset($_GET['sub_p_id']))
        //     { 
                 ?>
        //       var sub_p = $('#sub_p_id').val();
              <?php
        //     } 
        //     if(isset($_GET['sub_pedit']))
        //     { 
                ?>
        //       var sub_p = $('#sub_pedit').val();
              <?php
        //     } 
               ?>
        //     // alert(project);
        //     // alert(sub_p);
        //     // alert(mat_name);
        //     if (mat_name == '') {

        //       subprjmteril_name = false;
        //       $("#tblmsg").html("");
        //       $("#errortbl").show("");
        //       $(".add_append_button,#unitsbmt").prop('disabled',false);
        //       return;
        //     }
        //     if (mat_name != ''){
        //       $.ajax({
        //         url: 'resco_ajax/getcheck_material_avaibility.php',
        //         type: 'POST',
        //         data: {project:project, sub_p:sub_p, mat_nameid : mat_name},
        //         success: function(response){

        //           if (response == '1' ) {
        //             subprjmteril_name = false;
        //             $("#tblmsg").html("! Sorry... Materials Name Already Taken");
        //             $("#errortbl").show().delay(6000).fadeOut();
        //             $("#itemdesc"+y).prop('disabled',true);
        //             $("#qty"+y).prop('disabled',true);
        //             $(".add_append_button,#msg,#shp_loc,#co_per,#unitsbmt").prop('disabled',true);
        //             $("#con_person").prop('disabled',true).trigger('chosen:updated');

        //           }else if (response == '0') {
        //             subprjmteril_name = true;
        //             // $("#tblmsg").html("! Username Available");
        //             // $("#errortbl").show();
        //             $("#itemdesc"+y).prop('disabled',false); 
        //             $("#qty"+y).prop('disabled',false); 
        //             $(".add_append_button,#msg,#shp_loc,#con_person,#co_per,#unitsbmt").prop('disabled',false);
        //             $("#con_person").prop('disabled',false).trigger('chosen:updated');
        //             $("#errortbl").hide();
        //           }
        //         }
        //       });
        //     }
        //   });
        // });
        /////////////not allow duplicat maiterial end///////////
        y++;
        updateSelect();
      });
      $(".append_feild").on("click",".remove_field", function(e){ //user click on remove text
          e.preventDefault();
          $(this).closest('tr').remove();
      });
    </script>
    
    <div class="table-responsive" style="overflow: unset;">  
      <table class="table table-striped append_feild">
        <thead> 
          <tr> 
            <!-- <th>Slno</th> -->
            <th>Materials</th>
            <th>Description</th>
            <th>UOM</th>
            <th>HSN</th>
            <th>QTY</th>
            <th id="add_append_button"><button class="btn btn-primary btn-xs add_append_button" >+</button></th>
          </tr> 
        </thead>
        <tbody>
          <?php 
          if(isset($_GET['sub_p_id'])){ 
            $sub_p_id = $_GET['sub_p_id'];
            $project = $_GET['project']; ?>
            <tr class="tot_fields_wrap">
              <!-- <td>1</td> -->
              <td style="width: 300px;">
                <div class="form-group material" id="material">
                  <select name="mat_name[]" id="mat_name" class="form-control mat_name" required>
                    <!-- <option value="">--Select-Material--</option> -->
                     <?php 
                        $get_mtrial = mysqli_query($con, "SELECT x.*,x.id as xid, y.* FROM resco_material_add x 
                          LEFT JOIN prj_material y ON x.material = y.id WHERE x.project_id ='$project' AND x.subproject_id = '$sub_p_id' ORDER BY y.`material_name` ASC");
                        
                        echo '<option value="">--Select-Material--</option>';
                        if(mysqli_num_rows($get_mtrial) > 0){
                          while($ftch_mtrial = mysqli_fetch_object($get_mtrial)){
                            echo '<option value="'. $ftch_mtrial->id . '">' . $ftch_mtrial->material_name .'</option>';
                          }
                        }
                        else{
                          echo '<option value="">---No Material---</option>';
                        }
                        ?>
                  </select>
                </div>
                <input type="hidden" name="mat_en[]" id="mat_en" >
              </td>
              <td>
                <div class="form-group">
                  <!-- <label for="itemdesc">Specification</label> -->
                  <textarea name="itemdesc[]" id="itemdesc" class="form-control itemdesc" rows="1" required></textarea>
                </div>
              </td>
              <td> 
                <div class="form-group">
                  <!-- <label for="uom">UOM:</label> -->
                  <input type="text" name="uom[]" id="uom" class="form-control uom"autocomplete="off" required="" readonly> 
                </div>
              </td>
              <td> 
                <div class="form-group">
                  <!-- <label for="uom">UOM:</label> -->
                  <input type="text" name="hsn[]" id="hsn" class="form-control hsn"autocomplete="off" required readonly> 
                </div>
              </td>
              <td> 
                <div class="form-group">
                  <!-- <label for="qty">QTY:</label> -->
                  <!-- <input type="text" name="qty[]" id="qty" class="form-control qty" autocomplete="off" required onkeypress="return isNumber(event)"> -->
                  <input type="text" name="qty[]" id="qty" class="form-control qty" autocomplete="off" required onkeypress="return validateNumber(event);"> 
                </div>
              </td>
            </tr>
          <?php
          }
          ?>
          <?php
          if(isset($_GET['sub_pedit']))
          {
            $data = mysqli_query($con,"SELECT * FROM `resco_pr_req` WHERE  id ='".$_GET['hiden_id']."' ");
            $fetch = mysqli_fetch_object($data);
            $mat_data = mysqli_query($con,"SELECT * FROM `resco_pr_req_details` WHERE `unique_id` = '$fetch->unique_id'");
            $k=1;
            $i = 550;
            if(mysqli_num_rows($mat_data)>0)
            {
              while ($fetch_data = mysqli_fetch_object($mat_data)) 
              { ?>
                <tr>
                  <?php if(isset($_GET['hiden_id'])){ ?>
                    <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $fetch->unique_id; ?>">
                  <?php }?>
                  <td class="col-lg-3 material" id="material">
                    <!-- <div class="col-lg-3">   -->
                      <select name="mat_name[]" id="mat_name<?php echo $i;?>" class="form-control mat_name" required>
                        <?php 
                        $get_mtrial = mysqli_query($con, "SELECT x.*,x.id as xid, y.* FROM resco_material_add x 
                          LEFT JOIN prj_material y ON x.material = y.id WHERE x.project_id ='$project' AND x.subproject_id = '$sub_pedit' ORDER BY y.`material_name` ASC");
                        echo '<option value="">--Select-Material--</option>';
                        if(mysqli_num_rows($get_mtrial) > 0){
                          while($ftch_mtrial = mysqli_fetch_object($get_mtrial)){
                            if(isset($_GET['hiden_id'])){
                            ?>
                              <option value="<?php echo $ftch_mtrial->id;?>" <?php if($ftch_mtrial->id == $fetch_data->material){ echo "selected";}?> ><?php echo $ftch_mtrial->material_name;?></option>
                            <?php
                            }
                            else{
                              echo '<option value="'. $ftch_mtrial->id . '">' . $ftch_mtrial->material_name .'</option>';
                            }
                          }
                        }
                        else{
                          echo '<option value="">---No Material---</option>';
                        }
                        ?>
                      </select>
                      <!-- <script>
                        $("#mat_name<?php //echo $i;?>").chosen();
                      </script> -->
                    <!-- </div> -->
                  </td>
                  <td>
                    <div class="form-group">
                    <!-- <label for="itemdesc">Specification</label> -->
                      <textarea name="itemdesc[]" id="itemdesc<?php echo $i;?>" class="form-control itemdesc" rows="1" required><?php echo $fetch_data->description;?></textarea>
                    </div>
                  </td>
                  <td> 
                    <div class="form-group">
                      <!-- <label for="uom">UOM:</label> -->
                      <input type="text" name="uom[]" id="uom<?php echo $i;?>" class="form-control uom" value="<?php echo $fetch_data->uom;?>" readonly autocomplete="off" required> 
                    </div>
                  </td>
                  <td> 
                    <div class="form-group">
                      <!-- <label for="uom">UOM:</label> -->
                      <input type="text" name="hsn[]" id="hsn<?php echo $i;?>" class="form-control hsn" value="<?php echo $fetch_data->hsn;?>" readonly autocomplete="off" required>
                    </div>
                  </td>
                  <td> 
                    <div class="form-group">
                      <!-- <label for="qty">QTY:</label> -->
                      <!-- <input type="text" name="qty[]" id="qty<?php// echo $i;?>" class="form-control qty" value="<?php //echo $fetch_data->qty;?>" autocomplete="off" required onkeypress="return isNumber(event)"> -->
                      <input type="text" name="qty[]" id="qty<?php echo $i;?>" class="form-control qty" value="<?php echo $fetch_data->qty;?>" autocomplete="off" required onkeypress="return validateNumber(event);"> 
                    </div>
                  </td>
                  <td>
                    <?php if($k>=1) {?>
                    <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                  <?php } ?>
                  </td>
                </tr>
                <script>
                  $(document).ready(function(){
                    $("#mat_name<?php echo $i;?>").change(function(){

                      var mat_name_id = $("#mat_name<?php echo $i;?>").val();

                      if( mat_name_id != '')
                      {
                        $.ajax({
                          url:"resco_ajax/get_material_dtls.php",
                          //data:{prnumb:prno,ponumb:ponum},
                          data:{mat_name_id:mat_name_id},
                          type:'GET',
                          success:function(hulk)
                          {
                            var sd = $.trim(hulk);
                            var info = sd.split("#");
                            var uom_name=info[0];
                            $("#uom<?php echo $i;?>").val(uom_name);
                            var hsn_code_nm=info[1];
                            $("#hsn<?php echo $i;?>").val(hsn_code_nm);
                          }
                        });
                      }
                      else{
                        $("#mat_name<?php echo $i;?>").val('');
                        $("#uom<?php echo $i;?>").val('');
                        $("#hsn<?php echo $i;?>").val('');
                        $("#itemdesc<?php echo $i;?>").val('');
                        $("#qty<?php echo $i;?>").val('');
                      }
                    });
                  });
                </script>
              <?php
              $i++;
              $k++; 
              }
            }
          }
          ?>
        </tbody>
      </table>
      <div class="col-md-12" id="errortbl" style="display:none;" align="center">
        <strong style="color:red;font-size: 14px;" id="tblmsg"></strong>
      </div>
      <script type="text/javascript">
        function validateNumber(event) {
          var key = window.event ? event.keyCode : event.which;
          if (event.keyCode === 8 || event.keyCode === 46) {
              return true;
          } else if ( key < 48 || key > 57 ) {
              return false;
          } else {
              return true;
          }
        };
        // $(function () {
        //   $('#qty').on('input', function(e) {
        //       if (/^(\d+(\.\d{0,2})?)?$/.test($(this).val())) {
        //           // Input is OK. Remember this value
        //           $(this).data('prevValue', $(this).val());
        //       } else {
        //           // Input is not OK. Restore previous value
        //           $(this).val($(this).data('prevValue') || '');
        //       }
        //   }).trigger('input'); // Initialise the `prevValue` data properties
        // });
      </script>

<!--       <script>
        $(document).ready(function(){
          $("#mat_name").on('change', function(){
            var subprjmteril_name = false;
            var mat_name = $('#mat_name').val();
            var project = $('#project').val();
            var sub_p = $('#sub_p_id').val();
            // alert(project);
            // alert(sub_p);
            // alert(mat_name);
            if (mat_name == '') {
              subprjmteril_name = false;
              $("#tblmsg").html("");
              $("#errortbl").show("");
              $(".add_append_button,#unitsbmt").prop('disabled',false);
              return;
            }
            if (mat_name != ''){
              $.ajax({
                url: 'resco_ajax/getcheck_material_avaibility.php',
                type: 'POST',
                data: {project:project, sub_p:sub_p, mat_nameid : mat_name},
                success: function(response){

                  if (response == '1' ) {
                    subprjmteril_name = false;
                    $("#tblmsg").html("! Sorry... Materials Name Already Taken");
                    $("#errortbl").show().delay(6000).fadeOut();
                    $("#itemdesc,#qty,.add_append_button,#msg,#shp_loc,#co_per,#unitsbmt").prop('disabled',true);
                    $("#con_person").prop('disabled',true).trigger('chosen:updated');

                  }else if (response == '0') {
                    subprjmteril_name = true;
                    // $("#tblmsg").html("! Username Available");
                    // $("#errortbl").show();
                    $("#itemdesc,#qty,.add_append_button,#msg,#shp_loc,#con_person,#co_per,#unitsbmt").prop('disabled',false);
                    $("#con_person").prop('disabled',false).trigger('chosen:updated');
                    $("#errortbl").hide();
                  }
                }
              });
            }
          });
        });
    </script>
 -->    
