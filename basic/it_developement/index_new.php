
text/x-generic new_index.php ( HTML document, ASCII text )

<?php require_once('config.php'); ?>
<?php require_once 'new_header.php' ?>
<style type="text/css">
    .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }
    .dropdown-menu{
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
    }   

    #listing_tableID th,
    #listing_tableID td {
        display: none;
    }

    #listing_tableID th.actv,
    #listing_tableID td.actv {
        display: table-cell;
    }

</style>
    <div id="page-wrapper"> 
        <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                           <ul class="nav nav-tabs">
                              <li class="active"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true">Request</a></li>
                              <li class=""><a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false">Revise</a></li>
                              <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false">Approval</a></li>
                              <li class=""><a href="#tab-info-4" data-toggle="tab" aria-expanded="false">Price list</a></li>
                           </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder text-center">Listing Design</h5>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="new_report.php" class="btn btn-primary btn-xs fw-bolder">Report page</a>
                               <a href="new_form.php" class="btn btn-primary btn-xs fw-bolder">Form page</a>
                                <a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                     </div>
                     <div class="panel-body p-0">
                        <div class="tab-content">
                           <div class="tab-pane fade active in" id="listing_reqtab">
                               <div class="panel-heading">
                                   <div class="row">
                                      <form class="" name="search" method="get" action="">
                                           <div class="form-row">
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                 <div class="form-group mb-1">
                                                   <!-- <label>Department</label> -->
                                                   <select class="form-control">
                                                       <option>Department</option>
                                                       <option>2</option>
                                                       <option>3</option>
                                                       <option>4</option>
                                                       <option>5</option>
                                                   </select>
                                                 </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">Form Date</label> -->
                                                   <div class="input-group">
                                                      <input type="text" name="ddate" class="form-control" id="id_0" value="" placeholder="Form Date">
                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">To Date</label> -->
                                                   <div class="input-group">
                                                      <input type="text" name="ddate" class="form-control" id="id_0" value="" placeholder="To Date">
                                                      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">Assigned By</label> -->
                                                   <select name="assignby" class="form-control selectized">
                                                      <option value="" selected="selected">Assigned By</option>
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">Assigned To</label> -->
                                                   <select name="assignto" class="form-control selectized">
                                                      <option value="" selected="selected">Assigned To</option>
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4">
                                                <div class="text-center">
                                                    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control">
                                                </div>
                                             </div>
                                              <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4">
                                                <div class="text-center">
                                                    <a class="btn btn-bitbucket"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                </div>
                                             </div>

                                             <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class  ="form-control" name="state" id="maxRows">
                                                           <option value="10">10</option>
                                                           <option value="25">25</option>
                                                           <option value="50">50</option>
                                                           <option value="100">100</option>
                                                           <option value="200">200</option>
                                                           <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                  </div>
                                             </div>
                                             <div class="col-lg-1 col-md-4 col-sm-2 col-xs-4">
                                                <div class="form-group input-group">
                                                      <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                             </div>
                                           </div>
                                      </form>
                                   </div>
                                   
                               </div>
                                <div class="table-responsive">
                                       <div class="row">
                                          <div class="col-lg-12 col-md-12 col-sm-12">
                                            <div class="dropdown">
                                                 <span class="d-block" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                </span>
                                                <div class="dropdown-menu">
                                                    <div class="toggles">
                                                        <label>
                                                            <span>All</span>
                                                            <input type="checkbox" name="" class="checkAll" value="" >
                                                        </label>
                                                        <label>
                                                            <span>Brandname</span>
                                                            <input type="checkbox" name="toggle[]" value="sn">
                                                        </label>
                                                        <label>
                                                            <span>makeModelNo</span>
                                                            <input type="checkbox" name="toggle[]" value="pi">
                                                        </label>
                                                        <label>
                                                            <span>serialNumber</span>
                                                            <input type="checkbox" name="toggle[]" value="invoicenum">
                                                        </label>
                                                        <label>
                                                            <span>assetTag</span>
                                                            <input type="checkbox" name="toggle[]" value="rwqno">
                                                        </label>
                                                        <label>
                                                            <span>locationFrom</span>
                                                            <input type="checkbox" name="toggle[]" value="piinvoicedate">
                                                        </label>
                                                        <label>
                                                            <span>value</span>
                                                            <input type="checkbox" name="toggle[]" value="status">
                                                        </label>
                                                        <label>
                                                            <span>lastModified</span>
                                                            <input type="checkbox" name="toggle[]" value="platform">
                                                        </label>
                                                        <label>
                                                            <span>value</span>
                                                            <input type="checkbox" name="toggle[]" value="engineversion">
                                                        </label>
                                                        <label>
                                                            <span>lastModified</span>
                                                            <input type="checkbox" name="toggle[]" value="operations">
                                                        </label>
                                                         <label>
                                                            <span>View</span>
                                                            <input type="checkbox" name="toggle[]" value="viewp">
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                          </div>
                                      </div>
                                    <table class="table table-striped table-bordered table-hover w-100 table-one" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sn">SN</th>
                                                <th class="text-center pi">PI INVOICE DATE</th>
                                                <th class="invoicenum">RWQ NO</th>
                                                <th class="text-center rwqno">PI INVOICE DATE</th>
                                                <th class="text-center piinvoicedate">PLATFORM</th>
                                                <th class="text-center status">STATUS</th>
                                                <th class="text-center platform">PLATFORM</th>
                                                <th class="text-center engineversion">PLATFORM</th>
                                                <th class="text-center operations">ENGINE VERSION</th>
                                                <th class="text-center viewp">OPERATIONS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="sn">1</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td class="sn">2</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="sn">3</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="sn">4</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="sn">5</td>
                                               <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                             <tr>
                                                <td class="sn">6</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="sn">7</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                             <tr>
                                                <td class="sn">8</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                             <tr>
                                                <td class="sn">9</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="sn">10</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                           <tr>
                                                <td class="sn">11</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="sn">12</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                           <tr>
                                                <td class="sn">13</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="sn">14</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td class="sn">15</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                                <tr>
                                                <td class="sn">16</td>
                                                <td class="pi">C Internet Explorer 1</td>
                                                <td class="invoicenum">Win XP SP2+ 1</td>
                                                <td class="rwqno">Internet Explorer 1</td>
                                                <td class="piinvoicedate">Internet Explorer 1</td>
                                                <td class="status">Internet Explorer 1</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td class="sn">17</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td class="sn">18</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="sn">19</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                                <tr>
                                                <td class="sn">20</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td class="sn">21</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td class="sn">22</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="sn">23</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="sn">24</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                                <tr>
                                                <td class="sn">25</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td class="sn">26</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td class="sn">27</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                               <tr>
                                                <td class="sn">28</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="sn">29</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="sn">30</td>
                                                <td class="pi">#Model#</td>
                                                <td class="invoicenum">#SNo#</td>
                                                <td class="rwqno">#ATag#</td>
                                                <td class="piinvoicedate">#LFrom#</td>
                                                <td class="status">#CValue#</td>
                                                <td class="platform">#EquipD.SubmitBy</td>
                                                <td class="engineversion">Engine Version</td>
                                                <td class="operations">Operation</td>
                                                <td class="text-center viewp">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                      <div class="rows_count">Showing 1 to 10 of 91 entries</div>
                                   </div>
                                   <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                                        <div class='pagination-container'>
                                          <nav>
                                             <ul class="pagination">
                                              <li class="page-item disabled">
                                                  <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                                                </li>
                                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                                <li class="page-item" aria-current="page">
                                                  <a class="page-link" href="#">2</a>
                                                </li>
                                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                <li class="page-item">
                                                  <a class="page-link" href="#">Next</a>
                                                </li>
                                              </ul>
                                          </nav>
                                        </div>
                                   </div>
                                </div>
                           </div>
                           <div class="tab-pane fade" id="listing_reqtab2">
                            
                           </div>
                           <div class="tab-pane fade" id="tab-info-3">
                           </div>
                           <div class="tab-pane fade" id="tab-info-4">
                           </div>
                        </div>
                     </div>
                  </div>
             </div>
           </div>
           
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('new_footer.php'); ?>

<script>
$(function () {
   $('[data-toggle="tooltip"]').tooltip()
});
// $("#data_Tbl").dataTable();
 $('.checkAll').change(function() {
            if (this.checked) {
                $('#listing_tableID th, #listing_tableID td').addClass('actv');
                $('.toggles :checkbox').prop('checked', false);
                
            } else {
                $('#listing_tableID th, #listing_tableID td').removeClass('actv');
                $('.toggles :checkbox').prop('checked', true); 
            }
        });
        $(document).ready(function () {
            $('#listing_tableID th, #listing_tableID td').addClass('actv');
            $('.toggles :checkbox').prop('checked', true);
          
            let $form = $('.toggles');

            function toggleColumn(event) {
                let $checkbox = $(event.target);
                let value = $checkbox.val();
                let $target = $(`.${value}`);
                if ($checkbox.is(':checked')) {
                    $target.addClass('actv');
                } else {
                    $target.removeClass('actv');
                    $('.checkAll:checkbox').prop('checked', false);
                }
            }
            $form.on('change', toggleColumn);
        });

</script>


