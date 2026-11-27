<?php 
    require_once('../auth.php');
    require_once('../config.php'); 
    require_once('../new_header_1.php'); //- new header 
?>
    <title>Project File Movement Of Collection: Suryam Group</title>
    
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
        #pro_id th{
            cursor: pointer;
        }

        #pro_id th.sorting:after, #pro_id th.sorting.asc:after, #pro_id th.sorting.desc:after {                 
            float: none;
            margin-left: 0.5em;
            font-family: "Font Awesome 6 Pro";
            color: rgba(50,50,50,.5);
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
        #pro_id thead{
            position: sticky;
            /*top: 50px;*/
            z-index: 999;
            background: #f9f9f9;
        }
        #listing_dtls .table-responsive {
            overflow-x: unset;
        }
         .d_sm_block{
            display:  block;
        }
       .d_sm_none{
            display:  none;
       }
        @media screen and (max-width: 768px) {
            .d_none{
                display:  none !important;
            }
            .d_block{
            display:  block !important;
            } 
            .text_smStart{
                margin-top: .875rem !important;
                font-size: 12px !important;
                text-align: left !important;
            }
        }
    </style>


    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                    <div class="panel tabbed-panel panel-info">
                        <!-- <form method="POST" id="exportForm"> -->
                        <div class="panel-heading clearfix p-0 bg-info">
                            <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 pull-left px-2">
                                <!--  <ul class="nav nav-tabs" id="tab">
                                    <li class="active">
                                        <a href="#.php">All<span class="badge"></span></a>
                                    </li>
                                </ul> -->
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                <h5 class="fw-bolder m-0 pt-1 text-center text_smStart">Project File Movement </h5>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                   <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(2);" target="_blank"></i></a>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="prj_id" id="prj_id" class="form-control select2" onchange="get_subprjdtls(),load_data('', 0);">
                                                <option value="">--Select Project--</option>
                                                <?php
                                                $get_prj = mysqli_query($con,"SELECT project_id, pname FROM ( SELECT y.project_id, p.id, p.pname AS pname FROM coll_bill_followup x 
                                                    INNER JOIN prj_billprint_ei y ON x.bill_approve_id = y.id 
                                                    LEFT JOIN prj_project p ON y.project_id = p.id 
                                                    WHERE x.bill_type = 'EI' 
                                                    UNION 
                                                    SELECT y.project_id, p.id,p.pname AS pname FROM coll_bill_followup x 
                                                    INNER JOIN prj_billprint y ON x.bill_approve_id = y.id 
                                                    LEFT JOIN prj_project p ON y.project_id = p.id 
                                                    WHERE x.bill_type = 'PI' ) AS temp GROUP BY project_id, pname ORDER BY pname");
                                                if($get_prj->num_rows > 0){
                                                    while($ftch_prj = mysqli_fetch_object($get_prj)){
                                                        echo '<option value="'.$ftch_prj->project_id.'">'.$ftch_prj->pname.'</option>';
                                                    }
                                                }
                                                ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12" id="subprojecttname">
                                            <div class="form-group mb-1">
                                                <select name="subprj_id" id="subprj_id" class="form-control select2"  onchange="load_data('', 0);">
                                                    <option value="">--Select Sub-Project--</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="text" name="invic_no" id="invic_no" class="form-control" placeholder="Invoice No." onkeyup="load_data('', 0);"/>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="folowupby" id="folowupby" class="form-control select2" onchange="load_data('', 0);">
                                                    <option value="">--Select Followuped By--</option>
                                                    <?php
                                                    $getemp = mysqli_query($con, "SELECT CASE WHEN x.created_by <> '' THEN m.fullname ELSE '' END AS emp_fullname,m.id FROM `coll_bill_followup` x LEFT JOIN `mstr_emp` m ON x.created_by=m.id WHERE m.id>0 GROUP BY m.id ORDER BY m.fullname ASC");
                                                    if($getemp->num_rows > 0){
                                                        while ($ftch_emp = $getemp->fetch_object()) {
                                                            echo "<option value='".$ftch_emp->id."'>".$ftch_emp->emp_fullname."</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="folowup_with" id="folowup_with" class="form-control select2"  onchange="load_data('', 0);">
                                                    <option value="">--Select Followup With--</option>
                                                    <?php
                                                    $getflowwith = mysqli_query($con, "SELECT x.id,col.jccflowdept,z.mstr_type_value FROM `coll_bill_followup` x INNER JOIN `prj_billprint_ei` y ON x.`bill_approve_id`=y.id LEFT JOIN `coll_jccflowdept` col ON x.`location`=col.id LEFT JOIN `master_type_dtls` z ON (col.jccflowdept=z.id AND z.parent_name='master-jccflowlocation')  GROUP BY col.jccflowdept ORDER BY z.mstr_type_value ASC");
                                                    if($getflowwith->num_rows > 0){
                                                        while ($ftch_flowwith = $getflowwith->fetch_object()) {
                                                            echo "<option value='".$ftch_flowwith->jccflowdept."'>".$ftch_flowwith->mstr_type_value."</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="text" name="rmrk" id="rmrk" class="form-control" placeholder="Remarks/Action" onkeyup="load_data('', 0);"/>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <div class="input-group">
                                                    <input type="text" name="formdate" class="form-control" id="formdate" value="" placeholder="Date From" onblur="load_data('', 0)">
                                                    <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <div class="input-group">
                                                    <input type="text" name="tdate" class="form-control" id="tdate" value="" placeholder="Date To" onblur="load_data('', 0)">
                                                    <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="input-group mb-1 custom-search-form">
                                                <input type="text" class="form-control" id="search_input_all" onblur="load_data('', 0)" placeholder="Search..." autocomplete="off">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-primary" type="button">
                                                    <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-0">
                                            <div class="num_rows mb-1">
                                                <a class="btn btn-info mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-0"></div>
                                        <div class="col-lg-1 col-0">
                                            <div class="num_rows mb-1">
                                                <!--Show Numbers Of Rows -->
                                                <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                    <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                    <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                    <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                    <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                    <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-0">
                                            <div class="pull-right">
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
                                </div>
                            </div>
                        </div>
                        <!-- </form> -->
                        <!-----search table data start------->
                        <div class="panel-body p-0">
                            <!-- <div class="tab-content" id="all_list"> -->
                            <div class="tab-content">
                                <div class="table-responsive" id="listing_dtls">
                                    <table class="table table-striped" id="pro_id">
                                        <thead> 
                                            <tr class="bg-dark">
                                                <th>Sl. No.</th>
                                                <th class="sorting" id="t.pname">Project</th>
                                                <th class="sorting" id="t.spname">Sub Project</th>
                                                <th class="sorting" id="t.inv_date">Invoice Date</th>
                                                <th class="sorting" id="t.all_invno">Invoice No.</th>
                                                <th class="sorting" id="t.mstr_type_value">Bill Type</th>
                                                <th class="sorting" id="t.id">Schedule Date</th>
                                                <th class="sorting" id="t.id">Followuped On</th>
                                                <th class="sorting" id="t.id">Next Followup</th>
                                                <th class="sorting" id="t.id">Clear Date</th>
                                                <th class="sorting" id="t.emp_fullname">Followuped By</th>
                                                <th class="sorting" id="t.mstr_type_value">Followup With</th>
                                                <th class="sorting" id="t.id">Remarks</th>
                                                <th class="sorting" id="t.id">Action</th>
                                                <th>Ageing</th>
                                                <th>Closing Date</th>
                                                <th>Status</th>
                                                <input type="hidden" id="col" name="col" value="">
                                                <input type="hidden" id="ord" name="ord" value="desc">
                                            </tr>
                                        </thead> 
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div><!-- /.table-responsive -->
                                <div id="rows_count"></div>
                            </div>
                        </div>
                        <!-----search table data end------->
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../new_footer.php'); ?>
    <script>  
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });                     
    </script>
    <script>
        $('#formdate,#tdate').datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format: "DD/MM/YYYY",
            //format: "DD/MM/YYYY hh:mm:ss A",
            icons: {
                time:'fa-sharp fa-solid fa-alarm-clock',
                date:'fa-duotone fa-trash-can',
                up:'fa fa-chevron-up',
                down:'fa fa-chevron-down',
                previous:'fa fa-chevron-left',
                next:'fa fa-chevron-right',
                today:'fa fa-chevron-up',
                clear:'fa fa-trash',
                close:'fa fa-close'
            },
        });
    </script>
    <script>       
        // Table column filter dynamic             
        $(document).ready(function () {        
            //GET ALL COLUMN NAMES
            let th = $('#pro_id th').map(function () {
                return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO filterR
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
        $('#pro_id th').on("click", function(){
            var col = $('#col').val();
            var ord = $('#ord').val();
            if (col==""){
                $('#pro_id th').removeClass('desc');
                $('#pro_id th').removeClass('asc');
                $(this).addClass('asc');
                var col = $(this).attr("id") ;

                var ord = "asc"  ;              
                $('#col').val(col)  ;
                $('#ord').val(ord) ;
              
            }else{
                if (col!="" && $(this).hasClass('asc')){
                    $('#pro_id th').removeClass('desc');
                    $('#pro_id th').removeClass('asc');
                    $(this).addClass('desc');
                    var col = $(this).attr("id") ;
                   
                    var ord = "desc"  ;              
                    $('#col').val(col)  ;
                    $('#ord').val(ord) ;
                }else{
                    $('#pro_id th').removeClass('desc');
                    $('#pro_id th').removeClass('asc');
                    $(this).addClass('asc');
                    var col = $(this).attr("id") ;
                    var ord = "asc"  ;              
                    $('#col').val(col)  ;
                    $('#ord').val(ord) ;
                }
            }
            load_data(); 
        });

        function load_data(current, start){ 
            var limit = $('#maxRows').val();
            $('#pro_id td, #pro_id th').show();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            
            //if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
            var prj_id = $('#prj_id').val();
            var subprj_id = $('#subprj_id').val();
            var invic_no = $('#invic_no').val();
            var folowupby = $('#folowupby').val();
            var folowup_with = $('#folowup_with').val();
            var rmrk = $('#rmrk').val();
            var formdate = $('#formdate').val();
            var tdate = $('#tdate').val();
            var col = $('#col').val();
            var ord = $('#ord').val();

            if ((formdate != '' && tdate != '') || (formdate == '' && tdate == '')) {
                $.ajax({
                    url:"ajax_Collection/prj_filemovmnt_list_ajax.php", 
                    method:"POST", 
                    data:{action:"prj_filemovmnt_list",page:current,limit:limit,start:start,prj_id:prj_id,subprj_id:subprj_id,invic_no:invic_no,folowupby:folowupby,folowup_with:folowup_with,rmrk:rmrk,formdate:formdate,tdate:tdate,col:col,ord:ord},                  

                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                 
                    success:function(data)
                    {
                        //console.log(data);
                        var obj = jQuery.parseJSON(data);
                        $('tbody').html(obj['tbl']);
                        $('#rows_count').html(obj['pgHtml']);
                    }
                })
            }else{
                alert("! Please enter from Date and To Date");
            }
        }
        function navPage(current){
            $('li.page-item').removeClass('active');
            
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
        }       

        $(document).ready(function(){
            load_data(); 
            //$('#pro_id th').addClass('sorting');            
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
                url: "ajax_Collection/getsubprj_prj_filemovmnt_ajax.php", 
                method: "POST",
                data: { prj_id:prj_id},
                dataType: "html",
                success: function (data) {
                    $("#subprj_id").html(data);
                }
            });
        }

    </script>
    <script>
        function get_excelpdf(option){
            //alert(option);
            var prj_id = $('#prj_id').val();
            var subprj_id = $('#subprj_id').val();
            var invic_no = $('#invic_no').val();
            var folowupby = $('#folowupby').val();
            var folowup_with = $('#folowup_with').val();
            var rmrk = $('#rmrk').val();
            var formdate = $('#formdate').val();
            var tdate = $('#tdate').val();
            if(option ==2){
                var filemovmnt_list = 'filemovmnt_list';
                window.location.replace("ajax_Collection/prj_filemovmnt_list_excel.php?action=" + filemovmnt_list + "&prj_id=" + prj_id + "&subprj_id=" + subprj_id + "&invic_no=" + invic_no + "&folowupby=" + folowupby + "&folowup_with=" + folowup_with + "&formdate=" + formdate + "&tdate=" + tdate+ "rmrk="+rmrk);
            }
        }
    </script>
    <script>
        $(document).ready(function(){
            load_data();
            $('#search_input_all').on('keyup', function() {
                var value = $(this).val().toLowerCase().trim();
                $('#pro_id tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
