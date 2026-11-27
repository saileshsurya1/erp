<?php
    require_once('../auth.php');
   require_once('../config.php');
   require_once '../new_header.php'; 
  ?>
  <div id="page-wrapper">
      <section class="top-sec">
        <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">SO Company 
                 <span class="float-right list_icon mt-1">
                     <a href="user_so_details.php?so_type=user_all"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                  <div class="panel-body p-1">
                      <div class="col-lg-4 col-md-6 col-sm-8 col-xs-12">
                        <div class="form-group ">
                            <label for="po_comp"><span>Choose Company</span></label>
                            <select name="po_comp" id="po_comp" class="form-control select2">
                              <option value="">--Select--</option>
                              <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
                                 while ($roworg = mysqli_fetch_object($orgn)) { 
                                     echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                                  } ?>
                            </select>
                        </div>
                      </div>
                   </div>
                </div>
            </div>
        </div>
      </section>
  </div>
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>
  <script>
    $(document).ready(function() {
      $("#po_comp").change(function() { 
        var sals = $(this).val();
        if(sals != "") {
          window.location.href = "new_addpo_order.php?po_comp="+sals;
        }
      });
    });
  </script>


   
  




