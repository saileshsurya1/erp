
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
    .table_column_filter{
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
    }
  .table_column_filter.open{
        display:block;
    }

    /* #listing_tableID th,
    #listing_tableID td {
        display: none;
    } */

    #listing_tableID th.actv,
    #listing_tableID td.actv {
        display: table-cell;
    }
    /**.table_column_filter */
    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }
    .table_column_filter .toggles span {
      font-size: 12px;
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
                            <h5 class="fw-bolder m-0 pt-1 text-center">Report Page Design</h5>
                            <marquee><p class="mb-0 text-danger">Report Page Design Report Page Design</p></marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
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
                                                      <input type="text" name="ddate" class="form-control" id="id_1" value="" placeholder="To Date">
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
                                             <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                <div class="text-center">
                                                    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control">
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows">
                                                           <option value="10">10</option>
                                                           <option value="25">25</option>
                                                           <option value="50">50</option>
                                                           <option value="100">100</option>
                                                           <option value="200">200</option>
                                                           <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                  </div>
                                             </div>
                                             <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                <div class="form-group input-group">
                                                      <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                             </div>
                                             <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                  <div class="dropdown">
                                                 <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                </span>
                                                <div class="table_column_filter">
                                                    <div class="toggles">
                                                        <label>
                                                            <input type="checkbox" value="all" >
                                                            <span>All</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                             </div>
                                           </div>
                                      </form>
                                   </div>
                               </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sorting"style="width: 40px;">SN</th>
                                                <th class="text-center sorting">First Name</th>
                                                <th class="text-center sorting">Last Name</th>
                                                <th class="text-center sorting">Handle</th>
                                                <th class="text-center sorting">Elizabeth Alvarado</th>
                                                <th class="text-center sorting">Elizabeth1</th>
                                                <th class="text-center sorting">Elizabeth2</th>
                                                <th class="text-center sorting">Contact List</th>
                                                <th class="text-center sorting">Elizabeth3</th>
                                                <th class="text-center sorting">Contact</th>
                                                <th class="text-center sorting">Status</th>
                                                <th class="text-center sorting">QTY</th>
                                                <th class="text-center sorting">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                              <tr>
                                                <td>2</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                              <tr>
                                                <td>3</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                               <tr>
                                                <td>4</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                               <tr>
                                                <td>5</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                               <tr>
                                                <td>6</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>7</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>8</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>9</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>10</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>11</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>12</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>13</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>14</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>15</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>16</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>17</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>18</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>19</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>20</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>21</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>22</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>23</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>24</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>25</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>26</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>27</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>28</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>29</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                            <tr>
                                                <td>30</td>
                                                <td>Brandon Green</td>
                                                <td>Green</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Michael Coleman</td>
                                                <td>Elizabeth</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Elizabeth Alvarado</td>
                                                <td>Internet Explorer 1</td>
                                                <td class="text-center">
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i>
                                                    </a>
                                                    <a class="mx-2" href="#">
                                                      <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                                    </a>
                                                </td>
                                                <td>458</td>
                                                <td>15000</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                     <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                      <div class="rows_count">Showing 01 to 10 of 91 entries</div>
                                   </div>
                                   <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                                        <div class='pagination-container'>
                                          <nav>
                                             <ul class="pagination">
                                                <li class="page-item disabled">
                                                  <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                                                </li>
                                                <li class="page-item  active"><a class="page-link" href="#">1</a></li>
                                                <li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>
                                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                <li class="page-item"><a class="page-link" href="#">Next</a></li>
                                              </ul>
                                          </nav>
                                        </div>
                                   </div>
                                </div>
                           </div>
                           <div class="tab-pane fade" id="listing_reqtab2"></div>
                           <div class="tab-pane fade" id="tab-info-3"></div>
                           <div class="tab-pane fade" id="tab-info-4"></div>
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


// Table column filter dynamic 
$(document).ready(function () {
  //GET ALL COLUMN NAMES
  let th = $('#listing_tableID th').map(function () {
      return $(this).text();
  }).get();
  // APPEND COLUMN NAMES TO FILTER
  $('.table_column_filter .toggles').append(
      $.map(th, function (ele) {
          return `<label>
                      <input type="checkbox" value="${ele}">
                      <span>${ele}</span>
                  </label>`;
      }).join('')
  );
  // CHECK ALL CHECKBOXES WHEN PAGE LOAD
  $('.table_column_filter .toggles :checkbox').prop('checked', true);

  let $form = $('.table_column_filter .toggles :checkbox');
  function toggleColumn(event) {
    let value = event.target.value;
    let status = event.target.checked;
    // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
    if (value == 'all') {
      if (status){
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
      } else {
        $('#listing_tableID td, #listing_tableID th').hide();
        $('.table_column_filter .toggles :checkbox').prop('checked', false);
      }
      $('#listing_tableID td, #listing_tableID th').toggle(status);
    } else {
      $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
    }
  }
  $form.on('change', toggleColumn);
});

$(".table_filtericon").click("on", function(){
    $(".table_column_filter").toggleClass("open");
});
</script>


