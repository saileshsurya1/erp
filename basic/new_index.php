<?php require_once('auth.php'); ?>
<?php require_once('config.php'); ?>
<?php require_once 'new_header.php' ?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
      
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
        /*Deenabandhu*/
        .dropdown-filter-dropdown {
        position:relative;
        display:inline-block;
        }
        .dropdown-filter-icon:hover {
            cursor:pointer;
        }
        .checkbox-container {
            max-height: 400px;
            overflow-y: scroll;
        }
        .dropdown-filter-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            padding-bottom:5px;
            padding-top:5px;
            padding-right:5px;
            padding-left:5px;
            top: 26px;
        }
        .dropdown-filter-content div {
            margin-top:5px;
            margin-left:5px;
            margin-right:5px;
            margin-bottom:5px;
        }
        .dropdown-filter-content div.dropdown-filter-search {
            margin-bottom:10px;
            margin-top:10px;
        }
        .dropdown-filter-content div.dropdown-filter-sort {
            padding-top:5px;
            padding-bottom:5px;
        }
        .dropdown-filter-content div.dropdown-filter-sort:hover {
            background-color:#e1e5e7;
            cursor:pointer;
        }
        .dropdown-filter-content div.dropdown-filter-sort span {
            margin-right:5px;
            margin-left:5px;
            margin-top:5px;
            margin-bottom:5px;
            color:#000000;
        }
        .pagination > li {
          float:left;
          list-style-type: none;
          cursor: pointer;
        }
    @media (min-width: 320px) and (max-width: 767px){
        #listing_tableID thead{
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
       }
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
                              <li class=""><a href="#listing_reqtab3" data-toggle="tab" aria-expanded="false">Approval</a></li>
                              <li class=""><a href="#listing_reqtab4" data-toggle="tab" aria-expanded="false">Price list</a></li>
                           </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Listing Design</h5>
                            <marquee><p class="mb-0 text-danger">Listing Design Listing Design</p></marquee>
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
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">Assigned By</label> -->
                                                   <select name="assignby" class="form-control select2">
                                                      <option value="">Assigned By</option>
                                                      <option value="">Deenabandhu Dakua</option>
                                                      <option value="">Sitesh Moharana</option>
                                                      <option value="">Sitesh Moharana</option>
                                                      <option value="">Chinmayee Majhi</option>
                                                      <option value="">Puja Verma</option>
                                                      <option value="">Sradha Suman</option>
                                                      <option value="">Souvik Paik</option>
                                                      <option value="">Miki Pradhan</option>
                                                    
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">Assigned To</label> -->
                                                   <select name="assignto" class="form-control select2">
                                                      <option value="">Assigned To</option>
                                                      <option value="">Deenabandhu Dakua</option>
                                                      <option value="">Sitesh Moharana</option>
                                                      <option value="">Sitesh Moharana</option>
                                                      <option value="">Chinmayee Majhi</option>
                                                      <option value="">Puja Verma</option>
                                                      <option value="">Sradha Suman</option>
                                                      <option value="">Souvik Paik</option>
                                                      <option value="">Miki Pradhan</option>
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                <div class="text-center">
                                                    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control">
                                                </div>
                                             </div>
                                             <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1">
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
                                             <div class="col-lg-2 col-md-2 col-sm-3 col-xs-9">
                                                <div class="form-group input-group">
                                                      <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                             </div>

                                             <div class="col-lg-1 col-md-2 col-sm-3 col-xs-3 p-0">
                                                <div class="mr-3"> 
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
                                                <th class="sorting">SN</th>
                                                <th class="text-center sorting">Sradha</th>
                                                <th class="text-center sorting">PI INVOICE DATE</th>
                                                <th class="text-center sorting">RWQ NO</th>
                                                <th class="text-center sorting">PI INVOICE DATE 2</th>
                                                <th class="text-center sorting">PLATFORM</th>
                                                <th class="text-center sorting">STATUS</th>
                                                <th class="text-center sorting">PLATFORM 2</th>
                                                <th class="text-center sorting">PLATFORM 3</th>
                                                <th class="text-center sorting">STATUS</th>
                                                <th class="text-center sorting">OPERATIONS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td class="text-center"><span class='badgecancelled' style='--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;'>Rejected</span></td>
                                                <td class="text-center">
                                                   <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button>
                                                   <button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td>2</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td class="text-center"><span class='badgereview' style='--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;--width100;'>Passed</span></td>
                                                <td class="text-center">
                                                   <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button>
                                                   <button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td class="text-center"><span class='badgepending' style='--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;'>Pending</span></td>
                                                <td class="text-center">
                                                   <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button>
                                                   <button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>4</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td class="text-center"><span class='badgepending' style='--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;'>Recheck</span></td>
                                                <td class="text-center">
                                                   <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button>
                                                   <button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>5</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td class="text-center"><span class='badgeapproved' style='--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;'>Approved</span></td>
                                                <td class="text-center">
                                                   <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button>
                                                   <button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </td>
                                            </tr>
                                             <tr>
                                                <td>6</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td class="text-center"><span class='badgecancelled' style='--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;'>Rejected</span></td>
                                                <td class="text-center">
                                                   <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button>
                                                   <button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>7</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td class="text-center"><span class='badgereview' style='--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;--width100;'>Passed</span></td>
                                                <td class="text-center">
                                                   <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button>
                                                   <button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </td>
                                            </tr>
                                             <tr>
                                                <td>8</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td class="text-center"><span class='badgepending' style='--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;'>Pending</span></td>
                                                <td class="text-center">
                                                   <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button>
                                                   <button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </td>
                                            </tr>
                                             <tr>
                                                <td>9</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td class="text-center"><span class='badgepending' style='--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;'>Recheck</span></td>
                                                <td class="text-center">
                                                   <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button>
                                                   <button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>10</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td class="text-center"><span class='badgeapproved' style='--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;'>Approved</span></td>
                                                <td class="text-center">
                                                   <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button>
                                                   <button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                                                </td>
                                            </tr>
                                           <tr>
                                                <td>11</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>12</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                           <tr>
                                                <td>13</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>14</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td>15</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                                <tr>
                                                <td>16</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td>17</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td>18</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>19</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                                <tr>
                                                <td >20</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td>21</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td>22</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>23</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>24</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>25</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td>26</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                              <tr>
                                                <td>27</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                               <tr>
                                                <td>28</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>29</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>30</td>
                                                <td></td>
                                                <td>C Internet Explorer 1</td>
                                                <td>Win XP SP2+ 1</td>
                                                <td>Internet Explorer 1</td>
                                                <td>Internet Explorer2</td>
                                                <td>Internet Explorer3</td>
                                                <td>#EquipD.SubmitBy</td>
                                                <td>Engine Version</td>
                                                <td>Operation</td>
                                                <td class="text-center">
                                                   <a href="new_view.php" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                               <div class="rows_count"></div>
                            </div>

                                   <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                                        <div class='pagination-container'>
                                          <nav>
                                             <ul class="pagination">
                                                <!--<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>-->
                                                <!--<li class="page-item active"><a class="page-link" href="#">1</a></li>-->
                                                <!--<li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>-->
                                                <!--<li class="page-item"><a class="page-link" href="#">3</a></li>-->
                                                <!--<li class="page-item"><a class="page-link" href="#">Next</a></li>-->
                                              </ul>
                                               <ul class="pagination1"></ul>
                                          </nav>
                                        </div>
                                   </div>

                                </div>
                           </div>
                           <div class="tab-pane fade" id="listing_reqtab2"></div>
                           <div class="tab-pane fade" id="listing_reqtab3"></div>
                           <div class="tab-pane fade" id="listing_reqtab4"></div>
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
//tooltip mouseover PDF / xsl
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
$(document).on('click',function(e){
    $(".table_column_filter").removeClass("open");
});
</script>


