<?php include("../../config.php"); ?>

<?php
error_reporting(0); // Enable error reporting

$id = $_POST['prid'];
$s_id = $_POST['spr_id'];
$vndrn = $_POST['vndrn'];
$hab_nmd = $_POST['hab_nmd'];
$sub_id = $_POST['sub_id'];
$data_id_mat=$_POST['data_id_mat'];
$j=1;
?>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

     <!-- <script>
        $(function(){    

    $('#material<?php echo $data_id_mat;?><?php echo $j; ?>').select2();

      });</script> -->
<div class="col-lg-12 table-responsive">
    <p style="color: red; font-weight: bold;">Additional Material Consumption</p><br/>
    <button type="button" class="btn btn-primary btn-xs" id="add_mtrl<?php echo $data_id_mat;?>"><strong>+</strong></button>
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
        <tbody id="nw_tbl<?php echo $data_id_mat;?>">
            <tr>
                <input type="hidden" name="project<?php echo $data_id_mat;?>[]" id="project<?php echo $data_id_mat;?><?php echo $j; ?>" class="form-control" value="<?php echo $id; ?>">
                <input type="hidden" name="subproject<?php echo $data_id_mat;?>[]" id="subproject<?php echo $data_id_mat;?><?php echo $j; ?>" class="form-control" value="<?php echo $s_id; ?>">
                <input type="hidden" name="vendor<?php echo $data_id_mat;?>[]" id="vendor<?php echo $data_id_mat;?><?php echo $j; ?>" class="form-control" value="<?php echo $vndrn; ?>">
                <input type="hidden" name="sino[]" id="sino<?php echo $data_id_mat;?><?php echo $j; ?>" class="form-control" value="<?php echo $data_id_mat;?><?php echo $j; ?>">
                <td>
                    <select name="material<?php echo $data_id_mat;?>[]" id="material<?php echo $data_id_mat;?>1" class="form-control material<?php echo $data_id_mat;?>">
                        <option value="">SELECT MATERIAL</option>
                        <?php
                            $sql = mysqli_query($con, "SELECT DISTINCT z.*,z.material_name,z.id as sid FROM prj_material_info x, prj_material z, prj_order a WHERE x.project_id = a.id AND a.project_name = '$id' AND x.sub_id = '$s_id' AND x.material_name = z.id AND x.aprv_status='1' GROUP BY z.id");
                            while($row = mysqli_fetch_object($sql)) {
                                $get_sdata[] = $row->sid;
                            }

                            $sql1 = mysqli_query($con, "SELECT a.*,a.id as mid FROM prj_requisition x,prj_requisition_bom y,prj_order z,prj_material a WHERE x.req_type='Additional' AND x.unique_id = y.unique_id AND x.sp_id='$s_id' AND y.material_name=a.id AND z.project_name='$id' AND x.project_name=z.id GROUP BY a.id");

                            while($rows = mysqli_fetch_object($sql1)) {
                                $get_sdata[] = $rows->mid;
                            }
                            $sql12= mysqli_query($con,"SELECT prj_material.*,prj_material.id AS matid FROM prj_quote_material_vitual_table LEFT JOIN prj_po_order ON prj_quote_material_vitual_table.unique_id = prj_po_order.unique_id LEFT JOIN  prj_quotation ON prj_quote_material_vitual_table.unique_id = prj_quotation.unique_id LEFT JOIN prj_material ON prj_quote_material_vitual_table.material_id = prj_material.id WHERE prj_quotation.po_term_type = '2' AND prj_po_order.status = '1' AND prj_po_order.prj_id = '$id' AND FIND_IN_SET('$s_id', prj_po_order.sp_id) GROUP BY prj_material.id");
                                 while($rows12 = mysqli_fetch_object($sql12)) {
                                    $get_sdata[] = $rows12->matid;
                                }
                            foreach($get_sdata as $val) {
                                $sql31=mysqli_query($con,"SELECT * FROM prj_material WHERE id =  $val GROUP BY id "); 
                                $rowss = mysqli_fetch_object($sql31);
                                $get_sname = $rowss->material_name;
                                echo '<option value="' . $val . '">' . $get_sname . "</option>";
                            }
                        ?>
                    </select>
                </td>
                <td>
                    <input type="text" name="uom<?php echo $data_id_mat;?>[]" id="uoms<?php echo $data_id_mat;?><?php echo $j; ?>" placeholder="UOM" autocomplete="off" readonly class="form-control uoms" value="">
                </td>
                <td>
                    <input type="text" name="ttl_qty<?php echo $data_id_mat;?>[]" id="ttl_qty<?php echo $data_id_mat;?><?php echo $j; ?>" class="form-control ttl_qty" style="width: 100px;" readonly>
                </td>  
                <td>
                    <input type="text" name="used_quantity<?php echo $data_id_mat;?>[]" id="used_quantity<?php echo $data_id_mat;?><?php echo $j; ?>" class="form-control qty-calculation used_quantity" placeholder="Enter Used Quantity" style="width: 100px;" onKeyPress="return validateNumber(event)">
                </td>
                <td>
                    <input type="text" name="quantity_dmg<?php echo $data_id_mat;?>[]" id="quantity_dmg<?php echo $data_id_mat;?><?php echo $j; ?>" class="form-control qty-calculation quantity_dmg" placeholder="Enter Damaged Quantity" style="width: 100px;" onKeyPress="return validateNumber(event)">
                </td>
                <td>
                    <input type="text" name="theft_qty<?php echo $data_id_mat;?>[]" id="theft_qty<?php echo $data_id_mat;?><?php echo $j; ?>" class="form-control qty-calculation theft_qty" placeholder="Enter Theft Quantity" style="width: 100px;" onKeyPress="return validateNumber(event)">
                </td>
                <td>
                    <input type="text" name="pndng_qty<?php echo $data_id_mat;?>[]" id="pndng_qty<?php echo $data_id_mat;?><?php echo $j; ?>" class="form-control pndng_qty" placeholder="Pending Quantity" style="width: 100px;" readonly>
                </td>
                <td>
                    <input type="text" name="mat_lpp<?php echo $data_id_mat;?>[]" id="mat_lpp<?php echo $data_id_mat;?><?php echo $j; ?>" class="form-control mat_lpp" style="width: 100px;" readonly>
                </td>
                <td>
                    <!--<button type="button" class="btn btn-primary btn-xs" id="add_mtrl<?php echo $data_id_mat;?>"><strong>+</strong></button>-->
                </td>
            </tr>
        </tbody>
        <?php $j++; }?>
    </table>
</div>
<script src="../../js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="../../js/bootstrap.min.js"></script>
<script>
$(document).ready(function() { 
    var selectedMaterials = []; // Array to store selected materials

    // Event handler for material selection
    $(document).on("change", "select.material<?php echo $data_id_mat;?>", function() {
        var selectedMaterial = $(this).val(); // Get the selected material
        
        // Check if the selected material has already been selected
        if (selectedMaterial !== "") {
            var previousMaterial = $(this).data("previous-material<?php echo $data_id_mat;?>");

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
                $('.mat_lpp', lastSelectedRow).val("");
                lastSelectedRow.remove(); // Remove the last selected row entirely     
                $(this).data("previous-material<?php echo $data_id_mat;?>", ""); // Clear previous material data
            } else {
                // Add the selected material to the array
                if (selectedMaterial !== "") {
                    selectedMaterials.push(selectedMaterial);
                }
                $(this).data("previous-material<?php echo $data_id_mat;?>", selectedMaterial); // Store the current material as previous material
            }
        }
    });

    // Event handler for removing rows
    $(document).on("click", ".btn-danger", function() {
        var removedMaterial = $(this).closest("tr").find("select.material<?php echo $data_id_mat;?>").val();
        var index = selectedMaterials.indexOf(removedMaterial);
        if (index !== -1) {
            selectedMaterials.splice(index, 1); // Remove the material from the array
        }
        $(this).closest("tr").remove(); // Remove the row from the table
    });
});

    $(document).ready(function() {
        var x = 2;
        var z = 2;
        function calculateAndValidate() {
            var $row = $(this).closest("tr");
            var ttl_qty = parseFloat($row.find(".ttl_qty").val()) || 0;
            var used_quantity = parseFloat($row.find(".used_quantity").val()) || 0;
            var quantity_dmg = parseFloat($row.find(".quantity_dmg").val()) || 0;
            var theft_qty = parseFloat($row.find(".theft_qty").val()) || 0;
            var pending_qty = ttl_qty - (used_quantity + quantity_dmg + theft_qty);
            $row.find(".pndng_qty").val(pending_qty);
        }
        $("#nw_tbl<?php echo $data_id_mat;?>").on("change", "select[id^='material<?php echo $data_id_mat;?>']", function() {
                var $row = $(this).closest("tr");
                $row.find(".qty-calculation").val(""); // Clear the values of dmg_qty, used_qty, theft_qty
                 $row.find(".pndng_qty").val("");
                 $row.find(".mat_lpp").val("");
                $row.find(".uoms").val("");

        });
        $(".qty-calculation").keyup(calculateAndValidate);
        $("#nw_tbl<?php echo $data_id_mat;?>").on("click", "#rmv<?php echo $data_id_mat;?>", function() {
            $(this).closest("tr").remove();
            calculateAndValidate();
        });
        function initializeSelect24(element) {
                $(element).select2();
            }
        $("#add_mtrl<?php echo $data_id_mat;?>").click(function(e) {
            $('#nw_tbl<?php echo $data_id_mat;?>').append(
                '<tr>' +
               '<input type="hidden" name="project<?php echo $data_id_mat;?>[]" id="project<?php echo $data_id_mat;?>' + x + '" data-id="' + x + '" class="form-control" value="<?php echo $id; ?>"><input type="hidden" name="subproject<?php echo $data_id_mat;?>[]" id="subproject<?php echo $data_id_mat;?>' + x + '" data-id="' + x + '" class="form-control" value="<?php echo $s_id; ?>"><input type="hidden" name="vendor<?php echo $data_id_mat;?>[]" id="vendor<?php echo $data_id_mat;?>' + x + '" data-id="' + x + '" class="form-control" value="<?php echo $vndrn; ?>"><td><select class="form-control material<?php echo $data_id_mat;?>" name="material<?php echo $data_id_mat;?>[]" id="material<?php echo $data_id_mat;?>' + x + '" data-id="' + x + '"><option value="">SELECT MATERIAL</option><?php $sql23 =  mysqli_query($con,"SELECT DISTINCT z.*,z.material_name,z.id as sid FROM prj_material_info x, prj_material z, prj_order a WHERE x.project_id = a.id AND a.project_name = '$id' AND x.sub_id = '$s_id' AND x.material_name = z.id AND x.aprv_status='1' GROUP BY z.id"); while($row = mysqli_fetch_object($sql23)) { $get_sdata[] = $row->sid;} $sql12 = mysqli_query($con, "SELECT a.*,a.id as mid FROM prj_requisition x,prj_requisition_bom y,prj_order z,prj_material a WHERE x.req_type='Additional' AND x.unique_id = y.unique_id AND x.sp_id='$s_id' AND y.material_name=a.id AND z.project_name='$id' AND x.project_name=z.id GROUP BY a.id"); while($rows = mysqli_fetch_object($sql12)) { $get_sdata[] = $rows->mid;}$sql123= mysqli_query($con,"SELECT prj_material.*,prj_material.id AS matid FROM prj_quote_material_vitual_table LEFT JOIN prj_po_order ON prj_quote_material_vitual_table.unique_id = prj_po_order.unique_id LEFT JOIN  prj_quotation ON prj_quote_material_vitual_table.unique_id = prj_quotation.unique_id LEFT JOIN prj_material ON prj_quote_material_vitual_table.material_id = prj_material.id WHERE prj_quotation.po_term_type = '2' AND prj_po_order.status = '1' AND prj_po_order.prj_id = '$id' AND FIND_IN_SET('$s_id', prj_po_order.sp_id) GROUP BY prj_material.id");while($rows123 = mysqli_fetch_object($sql123)) {$get_sdata[] = $rows123->matid;}foreach($get_sdata as $val){$sql31=mysqli_query($con,"SELECT * FROM prj_material WHERE id =  $val GROUP BY id");$rowss = mysqli_fetch_object($sql31);$get_sname = $rowss->material_name;echo '<option value="' . $val . '">' . $get_sname . "</option>";}?></select></td>' + '<td><input type="text" name="uom<?php echo $data_id_mat;?>[]" id="uoms<?php echo $data_id_mat;?>' + x + '" data-id="' + x + '" class="form-control uoms" readonly value="" placeholder="UOM"></td>' +'<td><input type="text" name="ttl_qty<?php echo $data_id_mat;?>" id="ttl_qty<?php echo $data_id_mat;?>' + x + '" data-id="' + x + '" class="form-control ttl_qty" style="width: 100px;" value="<?php echo ($stock_qty)?$stock_qty:0;  ?>" readonly></td> ' + '<td><input type="text" name="used_quantity<?php echo $data_id_mat;?>[]" id="used_quantity<?php echo $data_id_mat;?>' + x + '" data-id="' + x + '" placeholder="Enter Used Quantity" autocomplete="off" class="form-control qty-calculation used_quantity" value="" onKeyPress="return validateNumber(event)" style="width: 100px;"></td>' + '<td><input type="text" name="quantity_dmg<?php echo $data_id_mat;?>[]" id="quantity_dmg<?php echo $data_id_mat;?>' + x + '" data-id="' + x + '" placeholder="Enter Damaged Quantity" autocomplete="off"  class="form-control qty-calculation quantity_dmg" value="" onKeyPress="return validateNumber(event)" style="width: 100px;"></td>' + '<td><input type="text" name="theft_qty<?php echo $data_id_mat;?>[]" id="theft_qty<?php echo $data_id_mat;?>' + x + '" data-id="' + x + '" placeholder="Enter Theft Quantity" autocomplete="off"  class="form-control qty-calculation theft_qty" value="" style="width: 100px;" onKeyPress="return validateNumber(event)"></td>' + '<td><input type="text" name="pndng_qty<?php echo $data_id_mat;?>[]" id="pndng_qty<?php echo $data_id_mat;?>' + x + '" data-id="' + x + '" placeholder="Enter Pending Quantity" autocomplete="off"  class="form-control pndng_qty" value="" style="width: 100px;"></td>' + '<td><input type="text" name="mat_lpp<?php echo $data_id_mat;?>[]" id="mat_lpp<?php echo $data_id_mat;?>' + x + '" data-id="' + x + '" placeholder="LPP Amount" readonly autocomplete="off"  class="form-control mat_lpp" value="" style="width: 100px;"></td>' + '<td><button type="button" class="btn btn-danger btn-xs" id="rmv<?php echo $data_id_mat;?>"><strong>X</strong></button></td>' +
                '</tr>'
            );
            initializeSelect24("#material<?php echo $data_id_mat;?>" + x);
            $(".qty-calculation").keyup(calculateAndValidate);
            x++;
            $("#material<?php echo $data_id_mat;?>"+z).change(function() {
                var data_id = $(this).attr("data-id");
                var material = $("#material<?php echo $data_id_mat;?>" + data_id).val();
                if (material != "") {
                    $.ajax({
                        url: "matdpr_uom.php",
                        data: {
                            material: material
                        },
                        type: 'POST',
                        success: function(response) {
                            var resp = $.trim(response);
                            $("#uoms<?php echo $data_id_mat;?>"+data_id).val(resp);
                        }
                    });
                }
            });
            $("#material<?php echo $data_id_mat;?>"+z).change(function() {
                var data_ide = $(this).attr("data-id");
                var material = $("#material<?php echo $data_id_mat;?>" + data_ide).val();
                if (material != "") {
                    $.ajax({
                        url: "matdpr_lpp.php",
                        data: {
                            material: material
                        },
                        type: 'POST',
                        success: function(response) {
                            var resp = $.trim(response);
                            $("#mat_lpp<?php echo $data_id_mat;?>"+data_ide).val(resp);
                        }
                    });
                }
            });
             $("#material<?php echo $data_id_mat;?>"+z).change(function() {
                var data_idesss = $(this).attr("data-id");
                var material = $("#material<?php echo $data_id_mat;?>" + data_idesss).val();
                var project = $("#project<?php echo $data_id_mat;?>" + data_idesss).val();
                var subproject = $("#subproject<?php echo $data_id_mat;?>" + data_idesss).val();
                var vendor = $("#vendor<?php echo $data_id_mat;?>" + data_idesss).val();
                if (material != "") {
                    $.ajax({
                        url: "matdpr_stock.php",
                        data: {
                            material: material,project:project,subproject:subproject,vendor:vendor
                        },
                        type: 'POST',
                        success: function(response) {
                            var resp = $.trim(response);
                            $("#ttl_qty<?php echo $data_id_mat;?>"+data_idesss).val(resp);
                        }
                    });
                }
            });
            z++;
        });
    });
</script>
<script>
    $(document).ready(function() {
    // Event handler for material change
    $("#material<?php echo $data_id_mat;?>1").change(function() {
        var material = $(this).val();
        if (material != "") {
            // Make AJAX request
            $.ajax({
                url: "matdpr_uom.php",
                data: { material: material },
                type: 'POST',
                success: function(response) {
                    var resp = $.trim(response);
                    $("#uoms<?php echo $data_id_mat;?>1").val(resp);
                },
                error: function(xhr, status, error) {
                    console.error("AJAX request failed:", error);
                }
            });
        }
    });
        $("#material<?php echo $data_id_mat;?>1").change(function() {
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
                        $("#mat_lpp<?php echo $data_id_mat;?>1").val(resp);
                    }
                });
            }
        });
        $("#material<?php echo $data_id_mat;?>1").change(function() {
            var material = $(this).val();
            var project = $("#project<?php echo $data_id_mat;?>1").val();
            var subproject = $("#subproject<?php echo $data_id_mat;?>1").val();
            var vendor = $("#vendor<?php echo $data_id_mat;?>1").val();
            if (material != "") {
                $.ajax({
                    url: "matdpr_stock.php",
                    data: {
                        material: material,project:project,subproject:subproject,vendor:vendor
                    },
                    type: 'POST',
                    success: function(response) {
                        var resp = $.trim(response);
                        $("#ttl_qty<?php echo $data_id_mat;?>1").val(resp);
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