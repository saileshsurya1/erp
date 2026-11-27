<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');

if (isset($_GET['upid'])) {
    $uid = $_GET['upid'];
    $appupd = mysqli_query($con, "UPDATE `prj_bill_material` SET `purchase_status` = '1' WHERE id = $uid");
    $msg = "All BOM Updated Successfully.";
    header("refresh:3;url=bom_entry.php");
}
?>
<title>Manage BOM : Suryam Group</title>
<link rel="shortcut icon" href="images/favicon.png" />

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
        #pro_id th,
        #pro_id td {
            white-space: nowrap;
        }
        #pro_id th.sorting:after, #pro_id th.sorting.asc:after, #pro_id th.sorting.desc:after {                 
            float: none;
            font-family: "Font Awesome 6 Pro";
            color: rgba(50,50,50,.5);
            margin-left: 0.5em;
        }
            #pro_id th.sorting:after{
            content: "\f0dc"; 
            }
        #pro_id th.sorting.asc:after {
            content: "\f0de";
            
        }
        #pro_id th.sorting.desc:after {
            content: "\f0dd";
            
        }
        #pro_id th.actv,
        #pro_id td.actv {
            display: table-cell; white-space: nowrap;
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
        
     </style>

        <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h5 class="alert-success p-3">Manage BOM
                        <div class="float-right mr-1">                         
                            <a href="#" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></a>                               
                        </div>
                        </h5>
                    </div>
                </div> 
              
                <div class="row">
                <!-- Body Starts Here -->    
                <?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>"; } ?>		
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <div class="form-row">
                            
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="pname" id="pname" onkeyup="showHint(this.value)" onchange="showHint(this.value)" onclick="showHint(this.value)" class="form-control select2">
                                        <option value="">Project Name</option>
                                        <?php $fetchdept = mysqli_query($con,"SELECT `id`, `pname` FROM `prj_project` WHERE `status`='1'"); 
                                        while($fetchdeptrs = mysqli_fetch_object($fetchdept))
                                        { ?>
                                        <option value="<?php echo $fetchdeptrs->id; ?>" ><?php echo $fetchdeptrs->pname; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" id="sprojectname">
                                <div class="form-group mb-1" >
                                <!-- <select name="spname" id="spname" class="form-control select2">
                                       
                                    </select>   -->
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <div class="input-group">
                                        <input type="text" name="fdate" class="form-control" id="id_0" value="" placeholder="Date From">
                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <div class="input-group">
                                        <input type="text" name="edate" class="form-control" id="id_1" value="" placeholder="Date To">
                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                <div class="text-center">
                                    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                </div>
                                </div>
                                <a href="" type="button" class="btn btn-info"><span class="glyphicon glyphicon-refresh"></span></a>
                            </div>
                        </div>
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                        
                            </div>
                            <div class=" col-lg-8 col-md-8 col-sm-6 col-xs-12 mt-1">
                                    <div class="panel-title">
                                        <form class="" name="search" method="get" action="">
                                                <div class="form-row">
                                                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-3"></div>
                                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-3">
                                                        <div class="num_rows">
                                                            <!--Show Numbers Of Rows -->
                                                            <select class="form-control" name="state" id="maxRows" onChange="load_data()"
                >
                                                                <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                                <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                                <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                                <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                                <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                                
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3">                                                    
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
                                <strong class="text-success p-3"><?php if(isset($_GET['msg'])) { echo $_GET['msg']; } ?></strong>                     
                            </div>  
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped w-100"  id='pro_id'>
                                    <thead>
                                        <tr class="bg-dark">
                                            <th>Sl.no</th>
                                            <th id="pname">Project Name</th>
                                            <th id="spname">Sub Project Name</th>
                                            <th id="date">Date</th>
                                            <th style="text-align:center;">Operations</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                <?php
                                // Pagination

                                $test = "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id` FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1'";
                                ?>

                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </section>
        </div>
            <!-- /#page-wrapper -->
            
    <?php require_once('../../new_footer.php'); ?>
         <script>       
            // Table column filter dynamic             
            $(document).ready(function () {                 

                //GET ALL COLUMN NAMES
              let th = $('#pro_id th').map(function () {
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
                    $('#pro_id td, #pro_id th').show(); 
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                  } else {
                    $('#pro_id td, #pro_id th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                  } 
                  $('#pro_id td, #pro_id th').toggle(status);
                } else {
                  $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
              }
              $form.on('change', toggleColumn);
              
            });
             $(".table_filtericon").click("on", function(){
                $(".table_column_filter").toggleClass("open");
            });     
        </script>
        <script>
            function load_data(current, start) { 
                var limit = $('#maxRows').val();
                var pgNm = "bom_prj";
                $('#pro_id td, #pro_id th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);

                if (start != "") {
                    var start = "<?php echo $_SESSION['pgNum'];?>";
                }
                var query = "<?php echo $test;?>";
//alert(query);
                // Search panel section..............
                
            var fdt = $('#id_0').val();
                var tdt = $('#id_1').val();
                var pname = $('#pname').val();
                var spname = $('#spname').val();
               


            if(fdt!='' && tdt!=''){
                query += " AND date(z.`created_on`) BETWEEN '"+fdt+"' AND '"+tdt+"'";
            } else if(fdt!=''){ 
                query += " AND date(z.`created_on`) = '"+fdt+"'";
            } else if(tdt!=''){
                query += " AND date(z.`created_on`) = '"+tdt+"'";
            }
 
            if(pname!=''){
                query += " AND y.`project_name` = '"+pname+"'";
            }
            if(spname!=''){
                query += " AND z.`sub_id` = '"+spname+"'";
            }
            
            var ascsortfield, ascsortfield, sortby, field = '';
            ascsortfield = $(".asc").attr('id');
            descsortfield = $(".desc").attr('id');
            
            if(ascsortfield){
                sortby = " ASC";
                field = ascsortfield;
            } else if(descsortfield){
                sortby =  " DESC";
                field = descsortfield; 
            } else{
                sortby = " ORDER BY x.`id` ASC";
            }
 
            if(field=='pname'){
                query += " ORDER BY x.`pname` ";
            } 
            if(field=='spname'){
                query += "  ORDER BY a.`spname`";
            }
            if(field=='date'){
                query += "  ORDER BY `x`.`created_on`";
            }
        
            query += sortby;
            
               console.log(query);
            $.ajax({
                    url:"bom_view_data_table.php",
                    method:"POST",                   
                    data:{query:query,page:current,limit:limit,start:start,pageName:pgNm},                    
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                  
                    success:function(data)
                    {
                        var obj = jQuery.parseJSON(data);
                        //var obj = JSON.stringify(data);
                        //console.log(obj['tbl']);
                        $('tbody').html(obj['tbl']);
                        $('#rows_count').html(obj['pgHtml']);
                    }
                })
            
            }
            
            function navPage(current){
            $('li.page-item').removeClass('active');
            
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
        }        

        $(document).ready(function(){
            load_data(); 
            $('#pro_id th').addClass('sorting');  
        }); 
        $('#pro_id th').on("click", function(){                 
                if ($(this).hasClass("desc")){
                $('#pro_id th').removeClass('desc');
                $('#pro_id th').removeClass('asc');
                    $(this).addClass('asc');
                    
                } else{
                    $('#pro_id th').removeClass('desc');
                    $('#pro_id th').removeClass('asc');
                    $(this).addClass('desc');

                
                }
                load_data(); 
            });        

      </script>
      <script>
        function showHint(str) {
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("sprojectname").innerHTML = this.responseText;
            }
            };
            xmlhttp.open("GET", "bom_view_ajax.php?q=" + str, true);
            xmlhttp.send();
        } 
      </script>
 


