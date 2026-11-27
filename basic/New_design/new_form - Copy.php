<?php require_once('../config.php'); ?>
<?php  require_once '../new_header.php'; ?>
<!==Country Code Start===>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style type="text/css">
    .iti {
    position: relative;
    display: block;
}
</style>
<!==Country Code End===>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                  <h4 class="m-1">Form Page</h4>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                 <div class="list_icon text-right mt-1">
                     <a href="new_index.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                   </div>
              </div>
           </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <form class="form-row">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Name</label>
                                            <input class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Name Placeholder</label>
                                            <input class="form-control" placeholder="Enter your name">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Department</label>
                                        <select class="form-control">
                                            <option>---Select---</option>
                                            <option>Andhra Pradesh</option>
                                            <option>Arunachal Pradesh</option>
                                            <option>Assam</option>
                                            <option>Bihar</option>
                                        </select>
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <fieldset disabled>
                                             <div class="form-group">
                                                <label for="disabledSelect">Disabled select menu</label>
                                                <select id="disabledSelect" class="form-control">
                                                    <option>Disabled select</option>
                                                </select>
                                            </div>
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Text area</label>
                                            <textarea class="form-control" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                            <label>File input</label>
                                            <input type="file" class="form-control p-1">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <fieldset disabled>
                                           <div class="form-group">
                                                <label for="disabledSelect">Disabled input</label>
                                                <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled>
                                            </div>
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <label>Secrch Text</label>
                                         <div class="form-group input-group">
                                            <input type="text" class="form-control">
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                
                                </form>
                               <form class="form-row">
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Checkboxes</label>
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" value="">Checkbox 1
                                                </label>
                                            </div>
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" value="">Checkbox 2
                                                </label>
                                            </div>
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" value="">Checkbox 3
                                                </label>
                                            </div>
                                        </div>
                                     </div>
                                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Inline Checkboxes</label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox">1
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox">2
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox">3
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Radio Buttons</label>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" name="optionsRadios" id="optionsRadios1" value="option1" checked>Radio 1
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" name="optionsRadios" id="optionsRadios2" value="option2">Radio 2
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" name="optionsRadios" id="optionsRadios3" value="option3">Radio 3
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <form role="form">
                                            <fieldset disabled>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox">Disabled Checkbox
                                                    </label>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Disabled Button</button>
                                            </fieldset>
                                        </form>
                                    </div>
                               </form>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                               <form class="form-row">
                                   <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group has-success">
                                          <label class="control-label" for="inputSuccess">Input with success</label>
                                          <input type="text" class="form-control" id="">
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group has-warning">
                                          <label class="control-label" for="inputWarning">Input with warning</label>
                                          <input type="text" class="form-control" id="">
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group has-error">
                                          <label class="control-label" for="inputError">Input with error</label>
                                          <input type="text" class="form-control" id="" placeholder="Enter your name">
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                          <label for="date">Calendar</label>
                                          <div class="input-group date" id="datetimepicker1">
                                             <input type="text" class="form-control" name="from_date" id="id_0" placeholder="Select Date" value="29-04-2023" autocomplete="off">
                                             <span class="input-group-addon">
                                             <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                             </span>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Email</label>
                                            <input class="form-control" placeholder="Email">
                                        </div>
                                    </div>
                                       <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Phone</label>
                                            <input type="text" id="txtPhone" class="txtbox form-control" />
                                        </div>
                                    </div>
                                       <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                          <label for="date">Date with Time</label>
                                          <div class="input-group date" id="datetimepicker1">
                                             <input type="text" class="form-control" name="from_date" id="id_3" placeholder="Select Date" value="29-04-2023" autocomplete="off">
                                             <span class="input-group-addon">
                                             <i class="fa-duotone fa-calendar-clock"></i>
                                             </span>
                                          </div>
                                       </div>
                                    </div>
                                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                          <label for="date">Month and Year</label>
                                          <div class="input-group date" id="datetimepicker1">
                                             <input type="text" class="form-control" name="from_date" id="id_2" placeholder="Select Date" value="29-04-2023" autocomplete="off">
                                             <span class="input-group-addon">
                                              <i class="fa-duotone fa-calendar-lines"></i>
                                             </span>
                                          </div>
                                       </div>
                                    </div>
                                </form>
                            </div>  
                         </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover order_teb">
                       <thead>
                          <tr>
                           <th>Material</th>
                           <th>HSN</th>
                           <th>Quantity</th>
                           <th>UOM</th>
                           <th>Rate</th>
                           <th>IGST</th>
                           <th>CGST</th>
                           <th>SGST</th>
                           <th>GST Amount</th>
                           <th>Total Amount</th>
                           <th>
                              <button type="button" class="btn btn-primary btn-xs add_field_button">
                              <i class="fa fa-plus fa-fw"></i>
                              </button>
                           </th>
                        </tr>
                       </thead>
                       <tbody>
                          <tr>
                             <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                    <option value="">1000 LTR Water Tank 3 Layer</option>
                                    <option value="">1000 LTR Water Tank 4 Layer</option>
                                    <option value="">1000 LTR Water Tank 5 Layer</option>
                                    <option value="">1000ltr water tank</option>
                                    <option value="">110mm hdpe pipe</option>
                                    <option value="">12 KLPH IRP fittings</option>
                                    <option value="">125 mm HDPE PIPE</option>
                                    <option value="">13X54 TOP</option>
                                    <option value="">140MM HDPE PIPE</option>
                                    <option value="">16 KLPH IRP fittings</option>
                                    <option value="">160MM HDPE PIPE</option>
                                </select>
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                <select class="form-control newselec">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                               <td>
                                <select class="form-control newselec">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                               <td>
                                <select class="form-control newselec">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                             <td>
                                 <input class="form-control" id="" type="text" placeholder="Disabled input" disabled="">
                             </td>
                              <td>
                                 <input class="form-control" id="" type="text" placeholder="Disabled input" disabled="">
                             </td>
                              <td rowspan="7"></td>
                          </tr>
                        <tr>
                            <td>TRANSPORTATION <input type="checkbox" name="material[]" class="checkbtntt" value="transport"></td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                <select class="form-control newselec">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                            <td>
                                <select class="form-control newselec">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                               <td>
                                <select class="form-control newselec">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                             <td>
                                 <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                             </td>
                              <td>
                                 <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                             </td>
                             
                        </tr>
                        <tr>
                             <td>INSURANCE <input type="checkbox" name="material[]" class="checkbtntt" value="insurance"></td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                            <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                               <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                             <td>
                                 <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                             </td>
                              <td>
                                 <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                             </td>
                         
                        </tr>

                        <tr>
                            <td>OTHERS <input type="checkbox" name="material[]" class="checkbtntt" value="others"><input type="text" name="other_name" id="" value="" class="form-control tcc" autocomplete="off" required="" readonly="readonly">
                            </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                 <input type="text" name="" id="" value="" class="form-control" autocomplete="off" required="">
                             </td>
                             <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                            <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                               <td>
                                <select class="form-control">
                                    <option>---Select---</option>
                                     <option value="">--select--</option>
                                     <option value="">IGST@5%</option>
                                     <option value="">IGST@12%</option>
                                     <option value="">IGST@18%</option>
                                     <option value="">IGST@28%</option>
                                     <option value="">GST@0%</option>
                                </select>
                             </td>
                             <td>
                                 <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                             </td>
                              <td>
                                 <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                             </td>
                        
                        </tr>

                        <tr>
                           <td colspan="7"><span style="float: right;">IGST </span>  </td>
                            <td></td>
                            <td>
                                <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                            </td>
                            <td></td>
                        
                        </tr>
                        <tr>
                            <td colspan="7"><span style="float: right;">IGST </span>  </td>
                            <td></td>
                            <td>
                                <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                            </td>
                            <td></td>
                     
                        </tr>
                        <tr>
                            <td colspan="7"><span style="float: right;">IGST </span>  </td>
                            <td></td>
                            <td>
                                <input class="form-control" id="disabledInput" type="text" placeholder="Disabled input" disabled="">
                            </td>
                            <td></td>

                        </tr>
                       </tbody>
                    </table>
                   </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        //countrycode js ------------>
        $(function() {
          $("#country").change(function() {
            let countryCode = $(this).find('option:selected').data('country-code');
            let value = "+" + $(this).val();
            $('#txtPhone').val(value).intlTelInput("setCountry", countryCode);
          });
          
          var code = "+91";
          $('#txtPhone').val(code).intlTelInput();
        });
    </script>
    <!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>

   
  




