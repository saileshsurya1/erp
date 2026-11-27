    <?php include("../../config.php"); ?>

    <?php
    error_reporting(0); // Enable error reporting

    $id = $_POST['prid'];
    $s_id = $_POST['spr_id'];
    $vndrn = $_POST['vndrn'];
    $hab_nmd = $_POST['hab_nmd'];
    $sub_id = $_POST['sub_id'];
    $i=1;
    ?>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <div class="col-lg-12 table-responsive">
     <button type="button" class="btn btn-primary btn-xs" id="add_mtrl"><strong>+</strong></button>
     <br/><br/>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Material Name</th>
                    <th>UOM</th>
                    <th>Total Qty</th>
                    <th>Used Qty</th>
                    <th>Damage</th>
                    <th>Theft</th>
                    <th>Pending</th>
                    <th>LPP</th>
                    <th></th>
                </tr>
            </thead>
            <?php  if(isset($_POST['prid']) && isset($_POST['spr_id'])) { ?>
            <tbody id="nw_tbl">
                <tr>
                    <input type="hidden" name="project1[]" id="project" class="form-control" value="<?php echo $id; ?>">
                    <input type="hidden" name="subproject1[]" id="subproject" class="form-control" value="<?php echo $s_id; ?>">
                    <input type="hidden" name="vendor1[]" id="vendor" class="form-control" value="<?php echo $vndrn; ?>">
                    <input type="hidden" name="sino[]" id="sino" class="form-control" value="<?php echo $i; ?>">
                    <td>
                        <select name="material1[]" id="material1" class="form-control material select2">
                            <option value="">SELECT MATERIAL</option>
                            <?php
                                $sql =  mysqli_query($con, "SELECT DISTINCT z.*,z.material_name,z.id as sid FROM prj_material_info x, prj_material z, prj_order a WHERE x.project_id = a.id AND a.project_name = '$id' AND x.sub_id = '$s_id' AND x.material_name = z.id AND x.aprv_status='1' GROUP BY z.id");
                                while($row = mysqli_fetch_object($sql)) {
                                    $get_sdata[] = $row->sid;
                                    //echo "<option value='" . $row->id . "'>" . $row->material_name . "</option>";
                                }
                                $sql1 = mysqli_query($con,"SELECT a.*,a.id as mid FROM prj_requisition x,prj_requisition_bom y,prj_order z,prj_material a WHERE x.req_type='Additional' AND x.unique_id = y.unique_id AND x.sp_id='$s_id' AND y.material_name=a.id AND z.project_name='$id' AND x.project_name=z.id GROUP BY a.id");
                                while($rows = mysqli_fetch_object($sql1)) {
                                    $get_sdata[] = $rows->mid;
                                }
                                $sql12= mysqli_query($con,"SELECT prj_material.*,prj_material.id AS matid FROM prj_quote_material_vitual_table LEFT JOIN prj_po_order ON prj_quote_material_vitual_table.unique_id = prj_po_order.unique_id LEFT JOIN  prj_quotation ON prj_quote_material_vitual_table.unique_id = prj_quotation.unique_id LEFT JOIN prj_material ON prj_quote_material_vitual_table.material_id = prj_material.id WHERE prj_quotation.po_term_type = '2' AND prj_po_order.status = '1' AND prj_po_order.prj_id = '$id' AND FIND_IN_SET('$s_id', prj_po_order.sp_id) GROUP BY prj_material.id");
                                 while($rows12 = mysqli_fetch_object($sql12)) {
                                    $get_sdata[] = $rows12->matid;
                                }
                                foreach($get_sdata as $val)
                                  {
                                    $sql31=mysqli_query($con,"SELECT *   FROM prj_material  WHERE  id =  $val GROUP BY id"); 
                                    $rowss = mysqli_fetch_object($sql31);
                                    $get_sname = $rowss->material_name;
                                    echo '<option value="' . $val . '">' . $get_sname . "</option>";
                                  }
                            ?>
                        </select>
                    </td>
                    <td>
                        <input type="text" name="uom1[]" id="uoms" placeholder="UOM" autocomplete="off" readonly class="form-control uoms" value="">
                    </td>
                    <td>
                        

                        <input type="text" name="ttl_qty1[]" id="ttl_qty" class="form-control qty-calculation ttl_qty" style="width: 100px;" value="<?php echo ($stock_qty)?$stock_qty:0;  ?>" readonly required>

                    </td>  
                    <td>
                        <input type="text" name="used_quantity1[]" id="used_quantity" class="form-control qty-calculation used_quantity"  placeholder="Enter Used Quantity" style="width: 100px;" onKeyPress="return validateNumber(event)">
                    </td>
                    <td>
                        <input type="text" name="quantity_dmg1[]" id="quantity_dmg" class="form-control qty-calculation quantity_dmg"  placeholder="Enter Damaged Quantity" style="width: 100px;" onKeyPress="return validateNumber(event)">
                    </td>
                    <td>
                        <input type="text" name="theft_qty1[]" id="theft_qty" class="form-control qty-calculation theft_qty" placeholder="Enter Theft Quantity" style="width: 100px;"  onKeyPress="return validateNumber(event)">
                    </td>
                    <td>
                        <input type="text" name="pndng_qty1[]" id="pndng_qty" class="form-control pndng_qty" placeholder="Enter Pending Quantity" style="width: 100px;" >
                    </td>
                    <td>
                        <input type="text" name="mat_lpp1[]" id="mat_lpp" class="form-control mat_lpp" style="width: 100px;" readonly  placeholder="LPP Amount">
                    </td>
                    <td>
                    </td>
                </tr>
            </tbody>
            <?php $i++; }?>
        </table>
    </div>
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>
    <script>
$(document).ready(function() {
    var selectedMaterials = []; // Array to store selected materials

    // Event handler for material selection
    $(document).on("change", "select.material", function() {
        var selectedMaterial = $(this).val(); // Get the selected material
        var previousMaterial = $(this).data("previous-material");

        // Remove previously selected material from the array if it's different from the current selection
        if (previousMaterial && previousMaterial !== selectedMaterial) {
            var previousIndex = selectedMaterials.indexOf(previousMaterial);
            if (previousIndex !== -1) {
                selectedMaterials.splice(previousIndex, 1); // Remove the previous material from the array
            }
        }

        // Check if the selected material is already in the array
        if (selectedMaterial !== "" && selectedMaterials.includes(selectedMaterial)) {
            alert("Material already selected! Please choose a different material.");
            var lastSelectedRow = $(this).closest("tr");
            $(this).val(""); // Clear the selected material
            $('.uoms', lastSelectedRow).val(""); // Clear UOM in the last selected row
            $('.ttl_qty', lastSelectedRow).val(""); // Clear TTL_QTY in the last selected row
            $('.mat_lpp', lastSelectedRow).val(""); // Clear LPP in the last selected row
             lastSelectedRow.remove();
              previousMaterial = []; 
            $(this).data("previous-material", ""); // Clear previous material data
        } else {
            // Add the selected material to the array
            if (selectedMaterial !== "") {
                selectedMaterials.push(selectedMaterial);
            }
            $(this).data("previous-material", selectedMaterial); // Store the current material as previous material
        }
    });

    // Event handler for removing rows
    $(document).on("click", ".btn-danger", function() {
        var removedMaterial = $(this).closest("tr").find("select.material").val();
        var index = selectedMaterials.indexOf(removedMaterial);
        if (index !== -1) {
            selectedMaterials.splice(index, 1); // Remove the material from the array
        }
        $(this).closest("tr").remove(); // Remove the row from the table
    });
});


function calculateAndValidate() {
            var $row = $(this).closest("tr");
            var ttl_qty = parseFloat($row.find(".ttl_qty").val()) || 0;
            var used_quantity = parseFloat($row.find(".used_quantity").val()) || 0;
            var quantity_dmg = parseFloat($row.find(".quantity_dmg").val()) || 0;
            var theft_qty = parseFloat($row.find(".theft_qty").val()) || 0;
            var pending_qty = ttl_qty - (used_quantity + quantity_dmg + theft_qty);
            $row.find(".pndng_qty").val(pending_qty);
        }

    $(document).ready(function() {
        var x = 2;
        var z = 2;
 $("#nw_tbl").on("change", "select[id^='material']", function() {
    var $row = $(this).closest("tr");
    $row.find(".qty-calculation").val(""); // Clear the values of dmg_qty, used_qty, theft_qty
    $row.find(".pndng_qty").val("");
     $row.find(".uoms").val("");
      $row.find(".mat_lpp").val("");
});
        $(".qty-calculation").keyup(calculateAndValidate);

  $("#nw_tbl").on("click", "#rmv", function() {
            $(this).closest("tr").remove();
            calculateAndValidate();
             //previousMaterial = [];
        });
           function initializeSelect245(element) {
                $(element).select2();
            }

            $("#add_mtrl").click(function(e) {
                $('#nw_tbl').append(
                    '<tr>' +
                '<input type="hidden" name="project1[]" id="project' + x + '" data-id="' + x + '" class="form-control" value="<?php echo $id; ?>"><input type="hidden" name="subproject1[]" id="subproject' + x + '" data-id="' + x + '" class="form-control" value="<?php echo $s_id; ?>"><input type="hidden" name="vendor1[]" id="vendor' + x + '" data-id="' + x + '" class="form-control" value="<?php echo $vndrn; ?>"><td><select class="form-control material" name="material1[]" id="material' + x + '" data-id="' + x + '" required>    <option value="">SELECT MATERIAL</option><?php $sql23 =  mysqli_query($con,"SELECT DISTINCT z.*,z.material_name,z.id as sid FROM prj_material_info x, prj_material z, prj_order a WHERE x.project_id = a.id AND a.project_name = '$id' AND x.sub_id = '$s_id' AND x.material_name = z.id AND x.aprv_status='1' GROUP BY z.id"); while($row = mysqli_fetch_object($sql23)) { $get_sdata[] = $row->sid;} $sql12 = mysqli_query($con,"SELECT a.*,a.id as mid FROM prj_requisition x,prj_requisition_bom y,prj_order z,prj_material a WHERE x.req_type='Additional' AND x.unique_id = y.unique_id AND x.sp_id='$s_id' AND y.material_name=a.id AND z.project_name='$id' AND x.project_name=z.id GROUP BY a.id"); while($rows = mysqli_fetch_object($sql12)) { $get_sdata[] = $rows->mid;}$sql12= mysqli_query($con,"SELECT prj_material.*,prj_material.id AS matid FROM prj_quote_material_vitual_table LEFT JOIN prj_po_order ON prj_quote_material_vitual_table.unique_id = prj_po_order.unique_id LEFT JOIN  prj_quotation ON prj_quote_material_vitual_table.unique_id = prj_quotation.unique_id LEFT JOIN prj_material ON prj_quote_material_vitual_table.material_id = prj_material.id WHERE prj_quotation.po_term_type = '2' AND prj_po_order.status = '1' AND prj_po_order.prj_id = '$id' AND FIND_IN_SET('$s_id', prj_po_order.sp_id) GROUP BY prj_material.id");while($rows12 = mysqli_fetch_object($sql12)) {$get_sdata[] = $rows12->matid;}foreach($get_sdata as $val){$sql31=mysqli_query($con,"SELECT *   FROM prj_material  WHERE  id =  $val GROUP BY id");$rowss = mysqli_fetch_object($sql31);$get_sname = $rowss->material_name;echo '<option value="' . $val . '">' . $get_sname . "</option>";}?></select></td>' + '<td><input type="text" name="uom1[]" id="uoms' + x + '" data-id="' + x + '" class="form-control uoms" readonly value="" placeholder="UOM"></td>' +'<td><input type="text" name="ttl_qty1" id="ttl_qty' + x + '" data-id="' + x + '" class="form-control qty-calculation ttl_qty" style="width: 100px;" value="<?php echo ($stock_qty)?$stock_qty:0;  ?>" readonly required></td> ' + '<td><input type="text" name="used_quantity1[]" id="used_quantity' + x + '" data-id="' + x + '" placeholder="Enter Used Quantity" autocomplete="off" required class="form-control qty-calculation used_quantity" value="" style="width: 100px;" onKeyPress="return validateNumber(event)"></td>' + '<td><input type="text" name="quantity_dmg1[]" id="quantity_dmg' + x + '" data-id="' + x + '" placeholder="Enter Damaged Quantity" autocomplete="off"  class="form-control qty-calculation quantity_dmg" value="" style="width: 100px;" onKeyPress="return validateNumber(event)"></td>' + '<td><input type="text" name="theft_qty1[]" id="theft_qty' + x + '" data-id="' + x + '" placeholder="Enter Theft Quantity" autocomplete="off"  class="form-control qty-calculation theft_qty" value="" style="width: 100px;" onKeyPress="return validateNumber(event)"></td>' +
                '<td><input type="text" name="pndng_qty1[]" id="pndng_qty' + x + '" data-id="' + x + '" placeholder="Enter Pending Quantity" autocomplete="off"  class="form-control pndng_qty" value="" style="width: 100px;"></td>' + '<td><input type="text" name="mat_lpp1[]" id="mat_lpp' + x + '" data-id="' + x + '" placeholder="LPP Amount" readonly autocomplete="off"  class="form-control mat_lpp" value="" style="width: 100px;"></td>' + '<td><button type="button" class="btn btn-danger btn-xs" id="rmv" data-id="' + x + '"><strong>X</strong></button></td>' + '</tr>'); 
           initializeSelect245("#material" + x);
            $(".qty-calculation").keyup(calculateAndValidate);

                x++;

                 
                       // $("#nw_tbl").on("click", "#rmv", function() {
                       // $(this).closest("tr").remove();
                       // });

                 $("#material"+z).change(function() {
                        var data_id = $(this).attr("data-id");
                        var material = $("#material" + data_id).val();
                        if (material != "") {
                            $.ajax({
                                url: "matdpr_uom.php",
                                data: {
                                    material: material
                                },
                                type: 'POST',
                                success: function(response) {
                                    var resp = $.trim(response);
                                    // alert("#uoms"+data_id);
                                    $("#uoms"+data_id).val(resp);
                                }
                            });
                        }
                    });
                
                  $("#material"+z).change(function() {
                     var data_ide = $(this).attr("data-id");
                 var material = $("#material" + data_ide).val();
                if (material != "") {
                    $.ajax({
                        url: "matdpr_lpp.php",
                        data: {
                            material: material
                        },
                        type: 'POST',
                        success: function(response) {
                            var resp = $.trim(response);
                            $("#mat_lpp"+data_ide).val(resp);
                        }
                    });
                }
            });
                    $("#material"+z).change(function() {
                    var data_idess = $(this).attr("data-id");
                var material = $("#material" + data_idess).val();
                var project = $("#project" + data_idess).val();
                var subproject = $("#subproject" + data_idess).val();
                var vendor = $("#vendor" + data_idess).val();
                if (material != "") {
                    $.ajax({
                        url: "matdpr_stock.php",
                        data: {
                            material: material,project:project,subproject:subproject,vendor:vendor
                        },
                        type: 'POST',
                        success: function(response) {
                            var resp = $.trim(response);
                            $("#ttl_qty"+data_idess).val(resp);
                        }
                    });
                }
            });
                    $(".qty-calculation").keyup(calculateAndValidate);
                z++;
            });
        });
    </script>

    <script>

        $(document).ready(function() {
            $("#material1").change(function() {
                var material = $(this).val();
                if (material != "") {
                    $.ajax({
                        url: "matdpr_uom.php",
                        data: {
                            material: material
                        },
                        type: 'POST',
                        success: function(response) {
                            var resp = $.trim(response);
                            $("#uoms").val(resp);
                        }
                    });
                }
            });
            
            $("#material1").change(function() {
                var material = $(this).val();
                if (material != "") {
                    $.ajax({
                        url: "matdpr_lpp.php",
                        data: {
                            material: material
                        },
                        type: 'POST',
                        success: function(response) {
                            var resp = $.trim(response);
                            $("#mat_lpp").val(resp);
                        }
                    });
                }
            });
            $("#material1").change(function() {
                var material = $(this).val();
                var project = $("#project").val();
                var subproject = $("#subproject").val();
                var vendor = $("#vendor").val();
                if (material != "") {
                    $.ajax({
                        url: "matdpr_stock.php",
                        data: {
                            material: material,project:project,subproject:subproject,vendor:vendor
                        },
                        type: 'POST',
                        success: function(response) {
                            var resp = $.trim(response);
                            $("#ttl_qty").val(resp);
                        }
                    });
                }
            });
        });
    </script>
    <script type="text/javascript">
              function validateNumber(event){
                var key = window.event ? event.keyCode : event.which;
                if (event.keyCode === 8 || event.keyCode === 46) {
                    return true;
                } else if ( key < 48 || key > 57 ) {
                    return false;
                } else {
                    return true;
                }
            };
        </script>
  




