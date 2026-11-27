<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); 
require_once('../../new_header.php');?>

<title>Manage Rate Chart : Suryam Group</title>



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
        /*table sticky Deenabandhu*/
   #pro_id thead{
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
   }
   .table-responsive {
      overflow-x: unset;
      }
     @media (min-width: 320px) and (max-width: 767px){
        #pro_id thead{
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
       }
    }
     /*table sticky End*/
.table-responsive {
    overflow-x: unset;
}
        .h-7{
            height: 28px;
        }
        
     </style>



            <div id="page-wrapper">

            <section class="top-sec">
               <form name="search" method="post" action="rate_chart_downld.php">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
                    
                    
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">

                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                           </div>
                            
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                                 <h5 class="fw-bolder m-0 pt-1 text-center">Manage Rate Chart</h5>
                               </div>
                             
                             <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                              <div class="list_icon text-right mr-1">
                              <a class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF" onclick="pdfWithRateChart()"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>                               
                              <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon"
                                       data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                          class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                 </div>                                
                             </div>
                          </div>
                
            
                <!-- Body Starts Here -->
                
                    <div class="panel-body p-0">
                     
                        <div class="panel-heading p-1">
                            
                        <div class="form-row">
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             
                                    <div class="input-group">
                                        <input type="text" name="yearpicker" class="form-control" id="yearpicker" value="<?php echo date('Y');?>" placeholder="Select Year">
                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                    </div> 
                                          </div>
                                       </div>
                                       
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="mtrl_id" id="mtrl_id" class="form-control select2">
                                                <option value="">Select Material</option>
                                                <?php 
                                                   $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_material` WHERE status='1' ");
                                                      while ($fetch = mysqli_fetch_object($sql_fetchs)) {
                                                      echo "<option value='" . $fetch->id."'>" . $fetch->material_name."</option>"; 
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        </div>
                                       
                                       
                                       
                                        
                                       
                                       <div class="col-lg-1 col-md-2 col-sm-4 col-xs-6">
                                <div class="text-center">
                                    <input type="button" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                </div>
                                </div> 
                                       <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                          <div class="num_rows mb-1">
                                             <!--Show Numbers Of Rows -->
                                             <select class="form-control" name="state" id="maxRows" onChange="load_data()"
        >
                                                        <option value="10" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                        <option value="25" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                        <option value="50" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                        <option value="100" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                        <option value="200" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                        
                                                    </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                          <div class="input-group mb-1 custom-search-form">
                                            <input type="text" class="form-control" name="search_input_all" id="search_input_all" onblur="load_data('', 0)" placeholder="Search...">
                                            <span class="input-group-btn">
                                              <button class="btn btn-primary" type="button">
                                                  <i class="fa fa-search"></i>
                                              </button>
                                            </span>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-4 col-sm-2 col-xs-6">
                                            <div class="pull-right">
                                              <a class="btn btn-bitbucket pull-left mr-2" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                             <span class="pull-left table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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

                             </form>        

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped table-bordered table-hover w-100" id="pro_id">

                                        <thead> 

                                            <tr class="bg-dark"> 
                                                <th>Sl. No.</th>

                                                <th class="sorting" id="material">Material</th>
                                                <th>JANUARY</th>
                                                <th>FEBRUARY</th>
                                                <th>MARCH</th>
                                                 <th>APRIL</th>                                      
                                                <th>MAY</th>
                                                <th>JUNE</th>
                                                <th>JULY</th>
                                                <th>AUGUST</th>
                                                <th>SEPTEMBER</th>
                                                <th>OCTOBER</th>
                                                <th>NOVEMBER</th>
                                                <th>DECEMBER</th>                                   
                                                
                                            </tr> 

                                        </thead> 

                                        <tbody>



<?php                        
                        
                        //$result = "SELECT * FROM (SELECT a.`matid`, b.`material_name`,z.`created_on` FROM `prj_cs_approval` x, `prj_cs_approval_msg` y, `prj_cs_quotation` z,`prj_cs_quotation_material` a, `prj_material` b WHERE x.`rfq_no`=y.`rfq_no` AND x.`status`='1' AND z.`quote_no`=y.`quote_no` AND z.`unique_id`=a.`unique_id` AND b.`id` = a.`matid` AND y.`id` IN(SELECT max(`id`) FROM  `prj_cs_approval_msg` GROUP BY `rfq_no`)  UNION  SELECT t.`material_id` as matid, b.`material_name`, s.`created_on` FROM `pur_rate_request` s,`pur_rate_request_materials` t, `prj_material` b WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages`  AND s.`status`='1' AND b.`id` = t.`material_id`) AS ts WHERE 1";

                                     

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

            </div>

            <!-- /#page-wrapper -->

        <?php require_once('../../new_footer.php'); ?>

        <script>
    //tooltip mouseover PDF / xsl
    $(function () {
    $('[data-toggle="tooltip"]').tooltip()
    });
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

function load_data(current, start){
                var limit = $('#maxRows').val();
                var pgNm = "rate_chart";  
                $('#pro_id td, #pro_id th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
                if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
                
    
// Search panel section..............


    var fdt = $('#yearpicker').val();
    
    var mtrl_id = $('#mtrl_id').val();
    
    var altbsurch = $("#search_input_all").val();
    
   var query2 = ''; var query3 = '';
    
    
   if(fdt!=''){
          query2 += " AND YEAR(z.`created_on`) = '"+fdt+"'";
          query3 += " AND YEAR(s.`created_on`) = '"+fdt+"'";
        } 
        if(mtrl_id!=''){
          query2 += " AND a.`matid`= '"+mtrl_id+"'";
          query3 += " AND t.`material_id`= '"+mtrl_id+"'";
        } 
        
       if(altbsurch !=""){
           query2 += " AND ( YEAR(z.`created_on`) LIKE '%"+altbsurch+"%' OR  b.`material_name` LIKE '%"+altbsurch+"%')";
           query3 += " AND ( YEAR(s.`created_on`) LIKE '%"+altbsurch+"%' OR  b.`material_name` LIKE '%"+altbsurch+"%')";
       } 

        query2 += " GROUP BY a.`matid`";
        query3 += " GROUP BY t.`material_id`";
    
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
                sortby1 = " ORDER BY z.`created_on` DESC";
                sortby2 = " ORDER BY s.`created_on` DESC";
            }
            
    if(field=='material'){
    query += " ORDER BY b.`material_name`";
    query += " ORDER BY b.`material_name`";
    } 
    
    
    
    query += sortby;
    

    var query = "WITH LatestApprovalMsg AS (SELECT rfq_no, MAX(id) AS max_id FROM prj_cs_approval_msg GROUP BY rfq_no) SELECT a.matid, b.material_name, z.created_on FROM prj_cs_approval x JOIN LatestApprovalMsg lam ON x.rfq_no = lam.rfq_no JOIN prj_cs_approval_msg y ON lam.max_id = y.id JOIN prj_cs_quotation z ON z.quote_no = y.quote_no JOIN prj_cs_quotation_material a ON z.unique_id = a.unique_id JOIN prj_material b ON b.id = a.matid WHERE x.status = '1' " + query2 + " UNION ALL SELECT t.material_id AS matid, b.material_name, s.created_on FROM pur_rate_request s JOIN pur_rate_request_materials t ON s.unique_id = t.unique_id JOIN prj_material b ON b.id = t.material_id WHERE s.no_of_stgs = s.current_no_of_stages AND s.status = '1' " + query3;  
          
         
           $.ajax({
                url:"get_data_table.php",
                method:"POST",                   
                data:{query:query,page:current,limit:limit,start:start,pageName:pgNm,yr:fdt},                     
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },                  
                success:function(data)
                {
                    var obj = jQuery.parseJSON(data);
                    //var obj = JSON.stringify(data);
                    console.log(obj['tbl']);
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
            $('#pro_id th').addClass('text-uppercase text-center');  
            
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
            function pdfWithRateChart(){
            var fdt = $('#yearpicker').val();
            
            var mtrl_id = $('#mtrl_id').val();
    
    var altbsurch = $("#search_input_all").val();
            var query = "<?php //echo $result.' ORDER BY ts.`created_on` DESC'; ?>";
            window.location.replace("<?php echo SITE_URL; ?>/basic/purchase/panel/rate_chart_list_pdf_report.php?mtrl_id="+mtrl_id+"&yearpicker="+fdt+"&search_input_all="+altbsurch);
         }  
             
</script>