<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');
    include_once('../../../approvalmatrixfunction.php');
    // include_once('../../new_header.php');
 ?>
 <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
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
 @media (min-width: 320px) and (max-width: 480px){
  #listing_tableID_pending_tab,#listing_tableID_hold_tab thead{
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
  }

   .top-sec {
        margin-top: 30%;
    }
  }
  .side {
    display: flex; 
    justify-content: flex-end;
  }
  th#act {
      width: 7%;
  }
  table thead .sorting{
          cursor: pointer;
          position: relative;
      }

      table thead .sorting:after{
          content: "\f0dc";
          float: right;
           font-family: "Font Awesome 6 Pro";
          color: rgba(50,50,50,.5);
      }
   
</style>


    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
        <div class="panel tabbed-panel panel-info">
            <div class="panel-heading clearfix p-0">
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2"></div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <h4 class="my-1 p-1 ">Pending Rotational Week Off</h4>
                    <input type="hidden" name="alltabValue" id="alltabValue" value="">
                </div>
            </div>
          <!--...... table.... --> 
          <div class="panel-body p-0">
             <div class="tab-content">
                <div class="tab-pane fade active in" id="listing_reqtab2">
                   <div class="table-responsive">
                   <table class="table table-striped table-bordered table-hover w-100" id="">
                        <thead class="bg-dark">
                            <tr>
                                <th class="sorting">SN</th>
                                <th class="text-center sorting">Req. No</th>
                                <th class="text-center sorting">Org. Name</th>
                                <th class="text-center sorting">No of employee</th>
                                <th class="text-center sorting">Created By</th>
                                <th class="text-center sorting">Status</th>
                                <th class="text-center sorting">Status By</th>
                                <th class="text-center sorting">Created On</th>
                                <th class="text-center sorting">Action</th>
                            </tr>
                        </thead>
                        <tbody id="pendingAprvlMyWeekOffBody">
                        </tbody>
                    </table>
                   </div>
                </div>
             </div>
          </div>
       </div>
    </div>


    
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ajaxy/1.6.1/scripts/jquery.ajaxy.min.js"></script>-->
<script>
    
    getPendingWeekOffBodyFn();
    
//-------------------Approval
function getPendingWeekOffBodyFn(){
    $.ajax({
        url:'<?php echo SITE_URL; ?>/basic/approvals/master/week_off/php_function/searching.php',
        type:'POST',
        data:{action:'approvePending'},
        success:function(values){
            // console.log('SKR_Pending :'+values);
            // return false;
            var json_data = JSON.parse(values);
            if(json_data['valueCheck']!='0'){
                var tag = "";
                for(var i = 0; i < json_data.length; i++){
                    var counterNum = i+1;
                    tag += "<tr>";
                    tag += "<td>"+counterNum+"</td>";
                    tag += "<td>"+json_data[i]['request_no']+"</td>";
                    tag += "<td>"+json_data[i]['orgName']+"</td>";
                    tag += "<td onclick='main_emp_list_fn("+json_data[i]['ids']+")' class='emp_cursor_style' data-toggle='modal' data-target='#exampleModalLong11'>"+json_data[i]['emp_rows_num']+"</td>";
                    tag += "<td>"+json_data[i]['created_by_name']+"</td>";
                    tag += "<td style='font-weight: bold; "+json_data[i]['statusClr']+"'>"+json_data[i]['status']+"</td>";
                    tag += "<td style='font-weight: bold; "+json_data[i]['pendingDataColor']+"'>"+json_data[i]['pendingData']+"</td>";
                    tag += "<td>"+json_data[i]['created_on']+"</td>";
                    tag += "<td><a href='#' onclick='weekoff_view_aprvl_fn("+json_data[i]['ids']+",4)' class='btn btn-primary btn-xs fw-bolder'><b>View</b></a></td>";
                    tag += "</tr>";
                }
            }else{
                var tag = "";
            }
            $('#pendingAprvlMyWeekOffBody').html(tag);
        }
    });
}

function weekoff_view_aprvl_fn(ids, viewid){
    localStorage.setItem('getIds', ids);
    localStorage.setItem('getViewid', viewid);
    location.href='<?php echo SITE_URL; ?>/basic/master_hr/week_off/view_week_off_details.php';
}

</script>

   

