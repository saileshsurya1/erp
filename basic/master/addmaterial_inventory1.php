<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php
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
         alert("Stock Entry submitteds Successfully");
         window.location.href = "mngmaterial_inventory.php";
       </script>
       ';
     }
   }
   
   ?>
   <?php require_once('../new_header.php'); ?>
   <title><?php if(isset($_GET['id'])) { echo "Update Stock Entry :"; } else { echo "Add Stock Entry :" ;} ?> : Suryam Group</title>
     <style>
         label {
         text-align: center;
         }
         .glyphicon {
         line-height: 0 !important;
         }
         @media (min-width: 320px) and (max-width: 1199px) {
            .form-control {
                display: block;
                width: max-content;
              /* width: 100%;*/
                height: 28px;
                padding: 5px 12px;
                font-size: 12px;
                line-height: 1.42857143;
                color: #555;
                background-color: #fff;
                background-image: none;
                border: 1px solid #ccc;
                border-radius: 4px;
                -webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
                box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
                -webkit-transition: border-color ease-in-out .15s,-webkit-box-shadow ease-in-out .15s;
                -o-transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
                transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
            }
         }
      </style>
      <script>
         $(document).ready(function() { 
           startclock ();
         });
         
         $(document).ready(function() {
           $("#gst").change(function(){
             var qty = $("#quantity").val();
             var rate = $("#rate").val();
         
             var gst = $(this).val();
             var mix = qty*rate;
             var clc = (mix*gst)/100;
         
             var ttl = (mix+clc).toFixed(2);
         
             $("#amnt").val(ttl);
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
           var y= 2;
           //var z= 2;
           $("#add_mtrl").click(function(e){ 
         
             $('#nw_tbl > tbody:last-child').append(
         
               '<tr>'
              
               +'<td> <select name="material_name[]" id="material_name'+x+'" data-id="'+x+'" class="form-control" required><option value="">Select Material</option><?php while ($fetinv = mysqli_fetch_object($ress)){echo '<option value="' . $fetinv->id .'">' . addslashes($fetinv->material_name).'</option>';} ?></select></td>'
               +' <td> <div class="date" id="datetimepicker1'+x+'"><input type="date" class="form-control" name="entry_date[]" required></div></td>'
               +'<td> <input type="number" name="quantity[]" id="quantity'+x+'" class="form-control" required></td>'
               +'<td> <input type="text" name="rate[]" id="rate'+x+'" class="form-control" required></td>'
               +'<td><select name="gst[]" id="gst'+x+'" class="form-control gsty" required><option value="">Select GST</option><option value="5">5%</option><option value="12">12%</option><option value="18">18%</option><option value="28">28%</option></select></td>'
               +'<td><input type="text" name="amnt[]" id="amnt'+x+'" class="form-control qtyunit" readonly></td>'
               +'<td style="text-align:center;"> <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>'
               +'</tr>');
               
               $('#material_name'+x).select2({
                 sortField: 'text'
               });
               $('#gst'+x).change(function(){
         
                 var z = x-1;
                 var qty = $('#quantity'+z).val();
                 var rate = $('#rate'+z).val();
         
                 var gst = $(this).val();
                 var mix = qty*rate;
                 var clc = (mix*gst)/100;
                 var ttl = (mix+clc).toFixed(2);
         
                 $('#amnt'+z).val(ttl);
               });
                                          
               x++;  
               //z++;
         
             });
         
             $("#nw_tbl").on("click", "#rmv", function() {
             $(this).closest("tr").remove();
         
           });
         
         });
      </script>
 
         <div id="page-wrapper">
         <section class="top-sec">           
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12">
                  <h4 class="alert-success p-3 fw-bolder">Add Materials in Inventory :</h4>
                  <div class="list_icon text-right mb-2">
                     <a onClick='javascript:location.href="mngmaterial_inventory.php"'><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                  </div>
              </div>
            </div>
            <div class="row">
               <form name="form" method="post" class="forms-sample">
                  
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <?php
                        $new = "SELECT * FROM `prj_project` WHERE status ='1' ";
                        $ress = mysqli_query($con,$new);
                        ?>
                     <div class="form-group">
                        <label for="orgn_id">Project Name</label>
                        <select name="prj_id" id="prj_id" data-live-search="true" data-live-search-style="startsWith" class="selectpicker form-control" onchange="get_subprjdtls(); get_org();">
                           <option value="">Select Project Name</option>
                           <?php while ($fetnew = mysqli_fetch_array($ress)) { ?>
                           <?php echo "<option value='" . $fetnew['id'] ."'>" . $fetnew['pname']."</option>";
                              } ?>
                        </select>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="orgn_id">Sub-project Name</label>
                        <select name="subprj_id" id="subprj_id" data-live-search="true" data-live-search-style="startsWith" class="selectpicker form-control">
                           <option value="">Select Sub-project Name</option>
                           
                        </select>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <?php
                        $new = "SELECT * FROM `prj_organisation` WHERE status ='1' ";
                        $ress = mysqli_query($con,$new);
                        ?>
                     <div class="form-group">
                        <label for="orgn_id">Organisation Name</label>
                        <select name="orgn_id" id="orgn_id" data-live-search="true" data-live-search-style="startsWith" class="selectpicker form-control">
                           <option value="">Select Organisation Name</option>
                           <?php while ($fetnew = mysqli_fetch_array($ress)) { ?>
                           <?php echo "<option value='" . $fetnew['id'] ."'>" . $fetnew['organisation']."</option>";
                              } ?>
                        </select>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <?php
                        $newm = "SELECT * FROM `prj_inventory` WHERE status ='1' ";
                        $resm = mysqli_query($con,$newm);
                        ?>
                     <div class="form-group">
                        <label for="material_name">Godown Name</label>
                        <select name="godown" id="godown" data-live-search="true" data-live-search-style="startsWith" class="form-control select2">
                           <option value="">Select Godown</option>
                           <?php while ($fetnew = mysqli_fetch_array($resm)) { ?>
                           <?php echo "<option value='" . $fetnew['id'] ."'>" . $fetnew['inventory_name']."</option>";
                              } ?>
                        </select>
                     </div>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                     <div class="table-responsive">
                        <table class="table table-bordered table-hover w-100" id="nw_tbl">
                           <thead>
                              <tr class="bg-dark">
                                 <th style="width: 200px;">Material Name</th>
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
                                    <select name="material_name[]" id="material_name" data-live-search="true" data-live-search-style="startsWith" class="form-control" required>
                                       <option value="">Select Material</option>
                                       <?php while ($fetmt = mysqli_fetch_object($ressm)) { ?> 
                                       <option value="<?=$fetmt->id?>"><?=$fetmt->material_name?></option>
                                       <?php } ?>
                                    </select>
                                 </td>
                                 <td>
                              
                                
                                    <div class='date' id='datetimepicker1'> 
                                       <input type="date" class="form-control" name="entry_date[]" id="entry_date" required>                                                 
                                    </div>
                                 
                                 </td>
                                 <td>
                                    <input type="number" name="quantity[]" id="quantity" class="form-control" required>
                                 </td>
                                 <td>
                                    <input type="text" name="rate[]" id="rate" class="form-control" required>
                                 </td>
                                 <td>
                                    <select name="gst[]" id="gst" class="form-control gsty" required>
                                       <?php if (isset($_GET['id'])) { 
                                          echo "<option value='" . $row->id."'>" . $row->inventory_name."</option>";
                                          } ?>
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
               <p style="padding-top:20px;">&nbsp;</p>
               <!-- //Body Ends Here -->      
            </div>
         </section>
      </div>
         <!-- /#page-wrapper -->

         <?php require_once('../new_footer.php'); ?>

                <!----deenabandhu Select2 09/10/23---->
      <script type="text/javascript">
         $(function(){    
          $('#material_name').select2();
            });
      </script>
   <!----deenabandhu End Select2 09/10/23---->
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