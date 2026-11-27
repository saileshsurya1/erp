<?php
    require_once('../auth.php');
    require_once('../config.php');
    require_once('../new_header.php');
    include_once('../workflownotif.php');
    include_once "../erp_reports/all_activity/function.php";
?>

<title><?php if(isset($_GET['id'])) { echo "Update Stock Entry :"; } else { echo "Add Stock Entry :" ;} ?> : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/letter/panel/common_css/common_css.css" rel="stylesheet">

<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER["REMOTE_ADDR"];
   if(isset($_POST['submit'])) // Add query
   {
        //print_r($_POST);
        $orgn_id = $_POST['orgn_id'];
        $prj_id = $_POST['prj_id'];
        $subprj_id = $_POST['subprj_id'];
        $godown = $_POST['godown']; 
        $created_on = date('Y-m-d H:i:s');
        $unique_id = date('Ymdhis');

        echo $material_name = count($_POST['material_name']);

        for($i=0; $i<$material_name;$i++){

            $mat_name = $_POST['material_name'][$i];
            $entry_date = $_POST['entry_date'][$i];
            $quantity = $_POST['quantity'][$i];
            $rate = $_POST['rate'][$i];
            $gst = $_POST['gst'][$i];
            $amnt = $_POST['amnt'][$i];
            
            $url= $_SERVER['HTTP_HOST'];    
            $url.= $_SERVER['REQUEST_URI'];  

            //$qry_ins = mysqli_query($con,"INSERT INTO `prj_mtrl_inv_dtls`(`unique_id`, `inventory_name`, `entry_date`, `quantity`, `rate`, `gst`, `amnt`) VALUES ('$unique_id','$inventory_name','$entry_date','$quantity','$rate','$gst','$amnt')");

            $sql1="INSERT INTO `prj_opening_stock_transaction_svp`(`openingStock_organisation`, `openingStock_godown`, `openingStock_material`, `openingStock_quantity`, 
            `openingStock_date`, `openingStock_rate`, `openingStock_gst`, `openingStock_totalAmt`, `created_at`) 
            VALUES ('$orgn_id','$godown','$mat_name','$quantity','$entry_date','$rate','$gst','$amnt','$created_on')";

            $res1 = mysqli_query($con,$sql1);

            if($res1){
                $module ="Master Data";
                $sub_module = "Project"; 
                $sub_sub_module = "Stock Entry";
                $sub_sub_module2 = null;
                $sts_dtls = "Raised"; // put action status details
                $module_dtls = "master/mngmaterial_inventory.php";
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);


                $resultQuery = mysqli_query($con, 'SELECT openingStock_id FROM prj_opening_stock_transaction_svp ORDER BY openingStock_id DESC LIMIT 1');
                $row = mysqli_fetch_assoc($resultQuery);
                $refNo = $row['openingStock_id']; 

                $sql2 = "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, 
                `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, 
                `transac_subProject`, `transac_refNo`, `transac_category`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`) 
                VALUES ('$mat_name','$entry_date','$quantity','0','Opening Stock','Opening Stock','NA','NA','NA','$godown','$orgn_id',
                '$prj_id','$subprj_id','$refNo','Add Opening Stock','".$_SESSION['ERP_SESS_ID']."','".$_SESSION['ERP_SESS_ID']."','$created_on','$url')";

                $res2 = mysqli_query($con,$sql2);
            }
                

        }
        
        if($res2) { 
        echo '
        <script type="text/javascript">
            alert("Stock Entry submitted Successfully");
            window.location.href = "mngmaterial_inventory.php";
        </script>
        ';
        }
    }
   
?>

<script>
    $(document).ready(function() {
        $(document).on("submit", "form[name='form']", function(e){
            var prj_id = $("#prj_id").val();
            var subprj_id = $("#subprj_id").val();
            var orgn_id = $("#orgn_id").val();
            var godown = $("#godown").val();

            $("#prj_id, #subprj_id, #orgn_id, #godown").css("border", "1px solid #D3D3D3");
            $("#nw_tbl tbody tr").find("select, input").css("border", "1px solid #D3D3D3");

            if(prj_id === "" || prj_id === null){
                $("#prj_id").css("border", "2px solid #ec1313").focus();
                alert("Please select Project Name");
                e.preventDefault();
                return false;
            }

            if(subprj_id === "" || subprj_id === null){
                $("#subprj_id").css("border", "2px solid #ec1313").focus();
                alert("Please select Sub-Project Name");
                e.preventDefault();
                return false;
            }

            if(orgn_id === "" || orgn_id === null){
                $("#orgn_id").css("border", "2px solid #ec1313").focus();
                alert("Please select Organisation Name");
                e.preventDefault();
                return false;
            }

            if(godown === "" || godown === null){
                $("#godown").css("border", "2px solid #ec1313").focus();
                alert("Please select Godown");
                e.preventDefault();
                return false;
            }

            var tableValid = true;
            var errorMessage = "";
            var rowCount = 0;

            $("#nw_tbl tbody tr").each(function(index) {
                rowCount++;
                var rowNum = index + 1;
                var material = $(this).find("select[name='material_name[]']").val();
                var date = $(this).find("input[name='entry_date[]']").val();
                var quantity = $(this).find("input[name='quantity[]']").val();
                var rate = $(this).find("input[name='rate[]']").val();
                var gst = $(this).find("select[name='gst[]']").val();

                if(material === "" || material === null){
                    $(this).find("select[name='material_name[]']").css("border", "2px solid #ec1313").focus();
                    errorMessage = "Please select Material Name in row " + rowNum;
                    tableValid = false;
                    return false; 
                }

                if(date === "" || date === null){
                    $(this).find("input[name='entry_date[]']").css("border", "2px solid #ec1313").focus();
                    errorMessage = "Please select Date in row " + rowNum;
                    tableValid = false;
                    return false;
                }

                if(quantity === "" || quantity === null || parseFloat(quantity) <= 0){
                    $(this).find("input[name='quantity[]']").css("border", "2px solid #ec1313").focus();
                    errorMessage = "Please enter valid Quantity in row " + rowNum;
                    tableValid = false;
                    return false;
                }

                if(rate === "" || rate === null || parseFloat(rate) <= 0){
                    $(this).find("input[name='rate[]']").css("border", "2px solid #ec1313").focus();
                    errorMessage = "Please enter valid Rate in row " + rowNum;
                    tableValid = false;
                    return false;
                }

                if(gst === "" || gst === null){
                    $(this).find("select[name='gst[]']").css("border", "2px solid #ec1313").focus();
                    errorMessage = "Please select GST in row " + rowNum;
                    tableValid = false;
                    return false;
                }
            });

            if(rowCount === 0){
                alert("Please add at least one material entry");
                e.preventDefault();
                return false;
            }

            if(!tableValid){
                alert(errorMessage);
                e.preventDefault();
                return false;
            }

            if ($("input[name='submit']").length === 0) {
                $('<input type="hidden" name="submit" value="1">').appendTo(this);
            }

            return true; 
        });
    });
</script>

<script>
    $(document).ready(function() { 
        startclock();
    });
    
    // Function to calculate amount
    $(document).ready(function() {
        function calculateAmount(row) {
            var qty = parseFloat(row.find("input[name='quantity[]']").val()) || 0;
            var rate = parseFloat(row.find("input[name='rate[]']").val()) || 0;
            var gst = parseFloat(row.find("select[name='gst[]']").val()) || 0;
            
            var mix = qty * rate;
            var clc = (mix * gst) / 100;
            var ttl = (mix + clc).toFixed(2);
            
            row.find("input[name='amnt[]']").val(ttl);
        }
        
        // For the first row (static)
        $("#quantity, #rate, #gst").on("change keyup", function() {
            var row = $(this).closest("tr");
            calculateAmount(row);
        });
        
        // For dynamically added rows
        $(document).on("change keyup", "input[name='quantity[]'], input[name='rate[]'], select[name='gst[]']", function() {
            var row = $(this).closest("tr");
            calculateAmount(row);
        });
    });
</script>

<?php
    $new = "SELECT * FROM `prj_material` WHERE status ='1' ";
    $ress = mysqli_query($con,$new);
?>

<script>
    $(document).ready(function() {
        var x = 2;
        var y = 2;
        
        $("#add_mtrl").click(function(e){ 
            $('#nw_tbl > tbody:last-child').append(
                '<tr>'
                + '<td> <select name="material_name[]" id="material_name'+x+'" data-id="'+x+'" class="form-control select2"><option value="">Select Material</option><?php while ($fetinv = mysqli_fetch_object($ress)){echo '<option value="' . $fetinv->id .'">' . addslashes($fetinv->material_name).'</option>';} ?></select></td>'
                + ' <td> <div class="date" id="datetimepicker1'+x+'"><input type="date" class="form-control" name="entry_date[]" onkeydown="return false"></div></td>'
                + '<td> <input type="number" name="quantity[]" id="quantity'+x+'" class="form-control" min="0" step="any"></td>'
                + '<td> <input type="number" name="rate[]" id="rate'+x+'" class="form-control" min="0" step="any"></td>'
                + '<td><select name="gst[]" id="gst'+x+'" class="form-control gsty select2"><option value="">Select GST</option><option value="5">5%</option><option value="12">12%</option><option value="18">18%</option><option value="28">28%</option></select></td>'
                + '<td><input type="text" name="amnt[]" id="amnt'+x+'" class="form-control qtyunit" readonly></td>'
                + '<td style="text-align:center;"> <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>'
                + '</tr>'
            );
            
            $('#material_name'+x).select2({
                sortField: 'text'
            });
            
            x++;  
        });
        
        $("#nw_tbl").on("click", "#rmv", function() {
            $(this).closest("tr").remove();
        });
    });
</script>

<script>
    $(document).ready(function(){
        get_subprjdtls();
    });
    //- get dynamic sub project 
    function get_subprjdtls() {
        var prj_id = $("#prj_id").val();
        $("#subprj_id").val('');
        $.ajax({
            url: "getsubprj_ajax.php", 
            method: "POST",
            data: { prj_id:prj_id},
            dataType: "html",
            success: function (data) {
                $("#subprj_id").html(data);
            }
        });
    };
</script>

<script>
    $(document).ready(function(){
        get_org();
    });
    //- get dynamic sub project 
    function get_org() {
        var prj_id = $("#prj_id").val();
        $("#orgn_id").val('');
        $.ajax({
            url: "getorg_ajax.php", 
            method: "POST",
            data: { prj_id:prj_id},
            dataType: "html",
            success: function (data) {
                $("#orgn_id").html(data);
            }
        });
    };
</script>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Add Materials in Inventory
                    <span class="float-right list_icon mt-1">
                        <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-row">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <?php
                                                $new = "SELECT * FROM `prj_project` WHERE status ='1' ";
                                                $ress = mysqli_query($con,$new);
                                            ?>
                                            <label for="orgn_id">Project Name</label>
                                            <select name="prj_id" id="prj_id" data-live-search="true" data-live-search-style="startsWith" class="form-control select2" onchange="get_subprjdtls(); get_org();">
                                                <option value="">Select Project Name</option>
                                                <?php while ($fetnew = mysqli_fetch_array($ress)) { ?>
                                                <?php echo "<option value='" . $fetnew['id'] ."'>" . $fetnew['pname']."</option>";
                                                    } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="orgn_id">Sub-project Name</label>
                                            <select name="subprj_id" id="subprj_id" data-live-search="true" data-live-search-style="startsWith" class="form-control select2">
                                                <option value="">Select Sub-project Name</option>
                                            
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <?php
                                                $new = "SELECT * FROM `prj_organisation` WHERE status ='1' ";
                                                $ress = mysqli_query($con,$new);
                                            ?>
                                            <label for="orgn_id">Organisation Name</label>
                                            <select name="orgn_id" id="orgn_id" data-live-search="true" data-live-search-style="startsWith" class="form-control select2">
                                                <option value="">Select Organisation Name</option>
                                                <?php while ($fetnew = mysqli_fetch_array($ress)) { ?>
                                                <?php echo "<option value='" . $fetnew['id'] ."'>" . $fetnew['organisation']."</option>";
                                                    } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <?php
                                                $newm = "SELECT * FROM `prj_inventory` WHERE status ='1' ";
                                                $resm = mysqli_query($con,$newm);
                                            ?>
                                            <label for="material_name">Godown Name</label>
                                            <select name="godown" id="godown" data-live-search="true" data-live-search-style="startsWith" class="form-control select2">
                                                <option value="">Select Godown</option>
                                                <?php while ($fetnew = mysqli_fetch_array($resm)) { ?>
                                                <?php echo "<option value='" . $fetnew['id'] ."'>" . $fetnew['inventory_name']."</option>";
                                                    } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id="nw_tbl">
                                    <thead>
                                        <tr class="bg-dark">
                                            <th>Material Name</th>
                                            <th>Date</th>
                                            <th>Quantity</th>
                                            <th>Rate / Unit</th>
                                            <th>GST %</th>
                                            <th>Amount</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <?php
                                                $newm = "SELECT * FROM `prj_material` WHERE status ='1' ";
                                                $ressm = mysqli_query($con,$newm); 
                                                ?>
                                                <select name="material_name[]" id="material_name" data-live-search="true" data-live-search-style="startsWith" class="form-control select2">
                                                <option value="">Select Material</option>
                                                <?php while ($fetmt = mysqli_fetch_object($ressm)) { ?> 
                                                <option value="<?=$fetmt->id?>"><?=$fetmt->material_name?></option>
                                                <?php } ?>
                                                </select>
                                            </td>
                                            <td>
                                                <div class='date' id='datetimepicker1'> 
                                                <input type="date" class="form-control" name="entry_date[]" id="entry_date" onkeydown="return false">                                                 
                                                </div>
                                            </td>
                                            <td>
                                                <input type="number" name="quantity[]" id="quantity" class="form-control" min="0" step="any">
                                            </td>
                                            <td>
                                                <input type="number" name="rate[]" id="rate" class="form-control" min="0" step="any">
                                            </td>
                                            <td>
                                                <select name="gst[]" id="gst" class="form-control gsty">
                                                <option value="">Select GST</option>
                                                <option value="5">5%</option>
                                                <option value="12">12%</option>
                                                <option value="18">18%</option>
                                                <option value="28">28%</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="amnt[]" id="amnt" class="form-control qtyunit" readonly>
                                            </td>
                                            <td style="text-align:center;">
                                                <button type="button" class="btn btn-info btn-xs" id="add_mtrl"><strong>+</strong></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <input type="submit" name="submit" id="prjsbmt" value="SUBMIT" class="btn btn-success float-right mr-2">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../new_footer.php'); ?>