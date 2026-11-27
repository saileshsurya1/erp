
<?php require_once('../config.php');?>
<?php require_once('../auth.php'); ?>

<?php
if(isset($_POST['proj_id']) && isset($_POST['sp_id']))
$prj_id = $_POST['proj_id'];
$sub_prj_id = $_POST['sp_id'];
//echo "Devil";
$cll_gst = $_REQUEST['clnt_gst'];
  $sstt_gst  = $_REQUEST['st_gst'];
?>
<?php
if(isset($_POST['type'])){
  $type = $_POST['type'];
}
if(isset($_POST['edit_id'])){
  $edit_id = $_POST['edit_id'];
  $ttl_amount  = $_POST['ttl_amount'];
}
if(isset($edit_id )){
$ttl_amount  = $_POST['ttl_amount'];
?>
<div class="col-lg-12"  id="sst">
  
  
<div class="table-responsive">
<table class="table table-striped" >
  <thead style="background: #7fffca70;">
    <tr>
        <th>SL.NO</th>
        <th>DIST</th>
        <th>BLOCK</th>
        <th>GP</th>
        <th>VILL</th>
        <th>HABITAT</th>
        <th>UNIT</th>
        <th>TOTAL UNIT</th>
        <th>Taxble Amount</th>
        <th>RATE</th>
        <th>IGST</th>
        <th>CGST</th>                  
        <th>SGST</th>
        <th>GST VALUE</th>
        <th>AMOUNT</th>
        <th>DETAILS</th>
    </tr>
  </thead>
  <tbody>
    <?php
    //for  mode
    $query2 = mysqli_query($con,"SELECT main_time,select_main_mode FROM prj_valuation  WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id'");
    if(mysqli_num_rows($query2) > 0){
    $fetch_perioud =  mysqli_fetch_object($query2);
    if(isset($fetch_perioud->main_time)){
    $cmc_per  = $fetch_perioud->main_time;
    //echo  $cmc_per ;
    $mode = $fetch_perioud->select_main_mode;

    }

    }else{
    $query2 = mysqli_query($con,"SELECT cmc_per,mode FROM main_valuation_add  WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id'");
    $fetch_perioud =  mysqli_fetch_object($query2);
    if(isset($fetch_perioud->cmc_per)){
    $cmc_per  = $fetch_perioud->cmc_per;
    //echo  $cmc_per;
    $mode = $fetch_perioud->mode;

    }


    }


    //for time period
    if(isset($mode)){ 
    //echo $mode; 
    if( $mode == 'Monthly')
    {
    $time_period = 1;
    }
    else if( $mode == 'Quaterly')
    {
    $time_period = 3;
    }
    else if( $mode == 'Half Yearly')
    {
    $time_period = 6;
    }
    else if( $mode == 'Yearly')
    {
    $time_period = 12;
    }
    }

    //for no of period
    if(isset($mode)){
    if($mode == 'Monthly'){

    $count_per = ($cmc_per * 12)/1;
    //echo $count_per;
    }
    else if($mode == 'Quaterly')
    {
    $count_per = ($cmc_per * 12)/3;
    //echo $count_per;
    }
    else if($mode == 'Half Yearly')
    {
    $count_per = ($cmc_per * 12)/6;
    //echo $count_per;
    }
    else if($mode == 'Yearly')
    {
    $count_per = ($cmc_per * 12)/12;
    //echo $count_per;
    }
    }


    ?>

    <?php
    $y  =1;
    $res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE   y.sp_name = '$sub_prj_id' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");
    $count = mysqli_num_rows($res);
    if($count > 0){
    $res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE   y.sp_name = '$sub_prj_id' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");

    }else{
    $res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM main_prj_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE  z.project_id = '$prj_id' AND z.subprj_id = '$sub_prj_id' AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");

    }

    while ($fetch = mysqli_fetch_object($res)) {
    if(isset($edit_id)){
    $query_amt="SELECT y.* FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=y.unique_id AND y.habitate='$fetch->habitatname' AND x.id='$edit_id'";
    $sql_tt = mysqli_query($con,$query_amt);
    //echo "SELECT y.* FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=y.unique_id AND y.habitate='$fetch->habitatname' AND x.id='$edit_id'";
    $fch = mysqli_fetch_object($sql_tt);
    }
    ?>
    <tr>
      <td><?php echo $y;?>
      <input type="hidden" name="cmc_amt_id[]" id="cmc_amt_id" value="<?php if(isset($fch->id)){echo $fch->id;} ?>">
      <input type="checkbox" name="chkc[]" value="<?php echo $y;?>" id="ch<?php echo $y;?>" class="chcl" <?php if(isset($fch->habitate)){if($fetch->habitatname ==  $fch->habitate){ echo "checked";}}?>>   
      </td>

      <td><?php echo $fetch->distname;?>
      <input type="hidden" name="dist<?php echo $y;?>" id="dist<?php echo $y;?>" value="<?php echo $fetch->distid;?>">
      </td>
      <td><?php echo $fetch->blockname;?>
      <input type="hidden" name="block<?php echo $y;?>" id="block<?php echo $y;?>" value="<?php echo $fetch->blockid;?>">
      </td>
      <td><?php echo $fetch->gpname;?>
      <input type="hidden" name="gpname<?php echo $y;?>" id="gpname<?php echo $y;?>" value="<?php echo $fetch->gpid;?>">
      </td>
      <td><?php echo $fetch->villagename;?>
      <input type="hidden" name="village<?php echo $y;?>" id="village<?php echo $y;?>" value="<?php echo $fetch->vllgid;?>">
      </td>
      <td><?php $habitate=$fetch->habitatname; echo $habitate?>
      <input type="hidden" name="habitate<?php echo $y;?>" class="form-control habit" id="habitate<?php echo $y;?>" value="<?php echo $fetch->habitatname;?>">
      </td>
      <td><?php $unt =  $fetch->qty;echo $unt;?>
      <input type="hidden" name="unit<?php echo $y;?>" id="unit<?php echo $y;?>" value="<?php echo $unt;?>">
      </td>
      <td>
      <input type="text" name="total_unit<?php echo $y;?>" id="total_unit<?php echo $y;?>" class="form-control tu<?php echo $y;?>" value="<?php if(isset($fch->total_unit)){ echo $fch->total_unit;}?>">
      </td>
      <td>
      <input type="text" name="tax_amount<?php echo $y;?>" id="tax_amount<?php echo $y;?>" class="form-control tax_amount<?php echo $y;?>"  value="<?php if (isset($fch->amount) && isset($fch->gst_val)){ $tax_amount=$fch->amount-$fch->gst_val;}else{$tax_amount="";}  echo $tax_amount;?>" >
      </td>
      <td>
      <?php
      $result1 = mysqli_query($con,"SELECT main_basic FROM prj_valuation WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id'");
      if(mysqli_num_rows($result1) > 0){
      $fetch_rate = mysqli_fetch_object($result1);
      $rate =  $fetch_rate->main_basic;
      }else{
      $result1 = mysqli_query($con,"SELECT basic_amount FROM main_valuation_add WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id'");
      $fetch_rate = mysqli_fetch_object($result1);
      $rate =  $fetch_rate->basic_amount;
      }

      ?>
      <input type="text" name="rate<?php echo $y;?>" class="form-control" id="rate<?php echo $y;?>" value="<?php echo $rate;?>">
      </td>
      <td>
      <select class="form-control si<?php echo $y;?>" name="igst<?php echo $y;?>" id="igst<?php echo $y;?>">
      <?php if(isset($edit_id)){

      $sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM coll_cmc_billprint x,coll_cmc_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.igst =z.id AND y.habitate = '$fetch->habitatname'");
      $fetch_updt = mysqli_fetch_object($sql_udpt);

      echo '<option value="'. $fetch_updt->igst . '">' . $fetch_updt->gstslab .'</option>';


      }
      ?>
      <option value="">SELECT IGST</option>
      <?php
      $sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";
      $res_igst = mysqli_query($con,$sql_igst);
      while ($fetch_igst = mysqli_fetch_object($res_igst)) {?>
      <option value="<?php echo $fetch_igst->id;?>"><?php echo $fetch_igst->gstslab;?></option>
      <?php
      }
      ?>
      </select>
      </td>
      <script type="text/javascript">
      $('#igst').css('pointer-events','none');
      </script>
      <td>
      <select class="form-control c<?php echo $y;?>" name="cgst<?php echo $y;?>" id="cgst<?php echo $y;?>"> 
      <?php if(isset($edit_id)){

      $sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM coll_cmc_billprint x,coll_cmc_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.cgst =z.id AND y.habitate = '$fetch->habitatname'");
      $fetch_updt = mysqli_fetch_object($sql_udpt);

      echo '<option value="'. $fetch_updt->cgst . '">' . $fetch_updt->gstslab .'</option>';

      }
      ?>
      <option value="">SELECT CGST</option>
      <?php
      $sql_cgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output'";
      $res1 = mysqli_query($con,$sql_cgst);
      while($fetch_cgst = mysqli_fetch_object($res1)) {?>
      <option value="<?php echo $fetch_cgst->id;?>"><?php echo $fetch_cgst->gstslab;?></option>
      <?php
      }
      ?>
      </select>
      </td> 
      <td>
      <select class="form-control s<?php echo $y;?>" name="sgst<?php echo $y;?>" id="sgst<?php echo $y;?>">
      <?php if(isset($edit_id)){

      $sql_udpt = mysqli_query($con,"SELECT x.*,y.*,z.gstslab FROM coll_cmc_billprint x,coll_cmc_amt_details y,fin_gst_slab z  WHERE x.id='$edit_id' AND x.unique_id=y.unique_id AND y.cgst =z.id AND y.habitate = '$fetch->habitatname'");
      $fetch_updt = mysqli_fetch_object($sql_udpt);

      echo '<option value="'. $fetch_updt->sgst . '">' . $fetch_updt->gstslab .'</option>';

      }
      ?>
      <option value="">SELECT SGST</option>
      <?php
      $sql_sgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'";
      $res2 = mysqli_query($con,$sql_sgst);
      while($fetch_sgst = mysqli_fetch_object($res2)) {?>
      <option value="<?php echo $fetch_sgst->id;?>"><?php echo $fetch_sgst->gstslab;?></option>
      <?php
      }
      ?>
      </select>
      </td>
      <td>
      <input type="text" name="gst_val<?php echo $y;?>" id="gg<?php echo $y;?>" class="form-control gst_val<?php echo $y;?>"  readonly value="<?php if(isset($fch->gst_val)){ echo $fch->gst_val;}?>" >
      </td>
      <td>
      <input type="text" name="amount<?php echo $y;?>" id="amount<?php echo $y;?>" class="form-control amount<?php echo $y;?>" readonly value="<?php if(isset($fch->amount)){ echo $fch->amount;}?>">
      </td>
      <td><input type="button" name="add[]" id="add<?php echo $y;?>" class="btn btn-primary" value="DETAILS" style="border-radius: 3rem;"></td> 
    <tr>
      <script>

      $('#ch<?php echo $y;?>').change(function(){
      if($('#ch<?php echo $y;?>').is(":checked")){
      $('#add<?php echo $y;?>').prop('disabled', false);

      }else{
      $('#add<?php echo $y;?>').prop('disabled', true);
      $('#total_unit<?php echo $y;?>').val('');
      }
      });

      $(document).ready(function(){

      if($('#ch<?php echo $y;?>').is(":checked")){
      $('#add<?php echo $y;?>').prop('disabled', false);

      }else{
      $('#add<?php echo $y;?>').prop('disabled', true);
      $('#total_unit<?php echo $y;?>').val('');
      }

      $('#showdetail<?php echo $y;?>').hide();
      $('#add<?php echo $y;?>').click(function(){
      $('#showdetail<?php echo $y;?>').slideToggle('2000');


      });
      });
      </script>
      
            <td colspan="16">
              <div class="table-responsive" >
                <div id="showdetail<?php echo $y;?>">
                  <div class="row">
                    <div class="col-md-2">
                    <!-- <label>BASIC PREVIOUSLY RAISE %</label> -->
                    <input type="hidden" name="basic_prev_prcnt<?php echo $y;?>" id="basic_prev_prcnt<?php echo $y;?>" class="form-control" value="0" readonly>
                    </div>
                    <div class="col-md-2">
                    <!-- <label>BASIC BALANCE %</label> -->
                    <input type="hidden" name="basic_bal_prcnt<?php echo $y;?>" id="basic_bal_prcnt<?php echo $y;?>" class="form-control" value="100" readonly>
                    </div>
                    <div class="col-md-2">
                    <!-- <label>BASIC REQUEST %</label> -->
                    
                    <input type="hidden" name="req_basic_pay<?php echo $y;?>" id="req_basic_pay<?php echo $y;?>" class="form-control req_basic_pay" value="<?php if(isset($fch->basic_req_prcnt)){ echo $fch->basic_req_prcnt;}?>" onkeyup="calculate_amount(this.id, '<?php echo $fetch->habitatname;?>');" readonly>
                    
                    </div>
                    <div class="col-md-2">
                    <!-- <label>GST PREVIOUSLY RAISE %</label> -->
                    <input type="hidden" name="gst_prev_prcnt<?php echo $y;?>" id="gst_prev_prcnt<?php echo $y;?>" class="form-control" value="0" readonly>
                    </div>
                    <div class="col-md-2">
                    <!-- <label>GST BALANCE %</label> -->
                    <input type="hidden" name="gst_bal_prcnt<?php echo $y;?>" id="gst_bal_prcnt<?php echo $y;?>" class="form-control" value="100" readonly>
                    </div>
                    <div class="col-md-2">
                    <!-- <label>GST REQUEST %</label> -->
                   
                    <input type="hidden" name="req_gst_pay<?php echo $y;?>" id="req_gst_pay<?php echo $y;?>" class="form-control req_gst_pay" value="100" readonly>
                    
                    </div>
                  </div>
                <table class="table table-striped sstbl" border="4">
                
                  <thead>
                    <tr>
                      <th>SLNO</th>
                      <th>PERIOD</th>
                      <th>UNIT</th>
                      <th>PASS</th>
                      <th>BILLED</th>
                      <th>YET TO PASS</th>
                      <th>UNBILLED</th>
                      <th>RAISE</th>
                      
                    </tr>
                  </thead>
                  <tbody>

                  <?php  

                  //for to get complete date
                  $sql_comp_dt = mysqli_query($con,"SELECT x.*,y.date FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = '$prj_id' AND x.sub_project = '$sub_prj_id' AND y.habitat = '$fetch->habitatname' AND x.status = '1' AND x.unique_id=y.unique_id ORDER BY y.id DESC LIMIT 1");
                  //echo"SELECT x.*,y.date FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = '$prj_id' AND x.sub_project = '$sub_prj_id' AND y.habitat = '$fetch->habitatname' AND x.status = '1' ORDER BY y.id DESC LIMIT 1";
                  if(mysqli_num_rows($sql_comp_dt) > 0 ){
                  $fetch_comp_dt = mysqli_fetch_object($sql_comp_dt);
                  if(isset($fetch_comp_dt->date)){
                  $compl_dt = $fetch_comp_dt->date;
                  //echo $compl_dt;
                  }
                  }else{
                  $sql_comp_dt = mysqli_query($con,"SELECT * FROM main_prj_add WHERE project_id ='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$fetch->habitatname' ORDER BY id DESC LIMIT 1");
                  //echo"SELECT * FROM main_prj_add WHERE project_id ='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$fetch->habitatname' ORDER BY id DESC LIMIT 1";
                  if(mysqli_num_rows($sql_comp_dt) > 0 ){
                  $fetch_comp_dt = mysqli_fetch_object($sql_comp_dt);
                  if(isset($fetch_comp_dt->start_date)){
                  $compl_dt = $fetch_comp_dt->start_date;
                  // echo $compl_dt;
                  }
                  }else{
                  $compl_dt = '';
                  }


                  }

                  //adding cmc period mode wise to complete date

                  if($compl_dt != ''){
                  $date = new DateTime($compl_dt);
                  $date->modify('+'.$cmc_per.'Year');
                  $last_date = $date->format('Y-m-d');
                  //echo $last_date;
                  //echo $compl_dt;
                  }else{

                  $last_date = '';

                  }
                  $today_date = date('Y-m-d');

                  if($today_date < $last_date){

                  $date = new DateTime($compl_dt);

                  for($j = 0;$j < $count_per;$j++){



                  $date->modify('+'.$time_period.'month');
                  $modewise = $date->format('Y-m-d');
                  //$last_date = new DateTime($date);
                  $arr[] = $modewise;


                  }
                  //print_r($arr);
                  $k = 1;
                  foreach ($arr as $key => $value) {
                  $list_sql="SELECT z.*,x.* FROM coll_cmc_billprint x,coll_cmc_list_details z WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=z.unique_id AND z.habitate LIKE '%$habitate%' AND z.period='$value' AND x.id='$edit_id'";
                  $sql_list = mysqli_query($con,$list_sql);
                  //echo "SELECT z.* FROM coll_cmc_billprint x,coll_cmc_list_details z WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id' AND x.unique_id=z.unique_id AND z.habitate='$fetch->habitatname' AND z.period='$value' AND x.id='$edit_id'";
                  $fetch_list = mysqli_fetch_object($sql_list);
                  ?>

                  <tr>
                    <td><?php echo $k;?><input type="checkbox" name="check[]" id="check<?php echo $y.$k; ?>" class="chk" value="<?php echo $y.$k;?>" <?php if(isset($fetch_list->habitate)){if($fetch->habitatname.$k == $fetch_list->habitate){echo "checked";}}?>></td>
                    <td><?php echo $value;?>
                    <input type="hidden" name="period_dt<?php echo $y.$k;?>" id="period_dt" value="<?php echo $value;?>">
                    </td>
                    <td><?php echo $unt;?>
                    <input type="hidden" name="unit_pr<?php echo $y.$k;?>" id="unit_pr" value="<?php echo $unt;?>">
                    </td>
                    <td>
                    <?php
                    $sql_passed = mysqli_query($con,"SELECT SUM(conversion) AS sm_convert FROM main_bill_conversion WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$fetch->habitatname' AND period_date='$value'");
                    $fetch_passed = mysqli_fetch_object($sql_passed);
                    if(isset($fetch_passed->sm_convert)){
                    $total_conversion = $fetch_passed->sm_convert;
                    echo  $total_conversion;
                    }else{
                    $total_conversion = '0';
                    echo $total_conversion;
                    }

                    ?>
                    <input type="hidden" name="passed<?php echo $y.$k;?>" id="pass<?php echo $y.$k;?>" value="<?php echo $total_conversion;?>">
                    </td>

                    <td>
                    <input type="hidden" name="habit<?php echo $y.$k;?>" value="<?php echo $fetch->habitatname.$k;?>">
                    <?php

                    if(isset($fetch_list->unique_id)){
                    $habitate_real=$fetch_list->habitate;
                    $sql_bill="SELECT  SUM(raised_unit) AS sm_raisd FROM coll_cmc_list_details  WHERE period='$value' AND habitate='$habitate_real' AND unique_id='$fetch_list->unique_id' AND app_status='0'";
                    $sql_billed = mysqli_query($con,$sql_bill);
                    $fetch_billed = mysqli_fetch_object($sql_billed);
                    //echo "SELECT  SUM(raised_unit) AS sm_raisd FROM coll_cmc_list_details  WHERE period='$value'  AND habitate='$fetch->habitatname' AND unique_id='$fetch_list->unique_id'";
                    if(isset($fetch_billed->sm_raisd)){
                    $billed = $fetch_billed->sm_raisd;
                    //echo $billed;
                    }else{
                    $billed = '0';
                    }
                    }

                    //echo "SELECT  SUM(raised_unit) AS sm_raisd FROM coll_cmc_list_details  WHERE period='$value'  AND habitate='$fetch->habitatname' AND unique_id='$fetch_list->unique_id'";
                    else{
                    $billed = '0';
                    //echo $billed;
                    }
                    if(isset($fetch_list->habitate) && isset($fetch_list->unique_id)){
                    $query1="SELECT SUM(raised_unit) AS sm_raisd FROM coll_cmc_list_details WHERE period='$value' AND habitate='$fetch_list->habitate' AND unique_id!='$fetch_list->unique_id' AND app_status='0'";
                    $sql_final = mysqli_query($con,$query1);
                    }else{
                    $query2="SELECT SUM(raised_unit) AS sm_raisd FROM coll_cmc_list_details WHERE period='$value' AND habitate='$fetch->habitatname$k' AND app_status='0'";
                    $sql_final = mysqli_query($con,$query2);
                    }
                    $fetch_final = mysqli_fetch_object($sql_final);

                    if(mysqli_num_rows($sql_final) > 0){?>
                    <input type="hidden" name="billeddorg" value="<?php if(isset($fetch_final->sm_raisd)){echo $fetch_final->sm_raisd;}?>" id="billeddorg<?php echo $y.$k;?>">


                    <input type="hidden" name="billedd" value="<?php if(isset($fetch_final->sm_raisd)){echo $fetch_final->sm_raisd;}?>" id="billed<?php echo $y.$k;?>">

                    <?php }else{?>
                    <input type="hidden" name="billedd" value="<?php if(isset($billed)){echo $billed;}?>" id="billed<?php echo $y.$k;?>">
                    <?php }

                    ?> 


                    <span id="t_billed<?php echo $y.$k;?>"></span>
                    </td>
                    <td>
                    <?php
                    $yet_to_pass = $unt - $total_conversion;
                    if(isset($yet_to_pass)){
                    echo $yet_to_pass; 
                    }else{
                    $yet_to_pas = 0;
                    echo $yet_to_pass;
                    }
                    ?>
                    <input type="hidden" name="yet_to_pass<?php echo $y.$k;?>" id="yet_to_pass" value="<?php echo $yet_to_pass;?>">
                    </td>
                    <td>
                    <?php
                    if($billed != ''){
                    $pending = $total_conversion - $billed;
                    //echo $pending;
                    }else{
                    $pending = '0';
                    //echo $pending;
                    }

                    ?>
                    <input type="hidden" name="pending_unit" id="pnding_unt<?php echo $y.$k;?>" value="<?php echo $pending;?>">
                    <input type="hidden" name="originalpending_unit" id="originalpending_unit<?php echo $y.$k;?>" value="">

                    <span id="t_pending<?php echo $y.$k;?>"></span>
                    </td>
                    <td>
                    <!--  <?php
                    if( $fetch_list->first_approve_status == 1 AND $fetch_list->first_approve_status== 1){
                    echo "hello";
                    }
                    ?> -->
                    <input type="text" name="bill_unit<?php echo $y.$k;?>" class="form-control bu<?php echo $y;?>" style="width:50px;" id="biu<?php echo $y.$k?>" value="<?php if(isset($billed)){echo $billed;}?>">

                    </td>
                    
                    <script>
                    $('#ch<?php echo $y;?>').change(function(){
                    if($('#ch<?php echo $y;?>').is(":checked")){
                    
                    Reset_details('<?php echo $y;?>');
                    }else{
                    $('#total_unit<?php echo $y;?>').val('');
                    $('#biu<?php echo $y.$k;?>').val('');
                    $('#check<?php echo $y.$k; ?>').prop('checked', false);
                    $('#biu<?php echo $y.$k;?>').prop("readonly",true);
                    $('#cgst<?php echo $y;?>').val(''); 
                    $('#sgst<?php echo $y;?>').val('');
                    $('#igst<?php echo $y;?>').val('');
                    $('#gg<?php echo $y;?>').val('');
                    $('#amount<?php echo $y;?>').val('');
                    }
                    });

                    function Reset_details(habitate){
                      var a=1;
                      $('.chk').each(function(){
                      var unt = $('#biu'+habitate+a).val();
                     
                      var passed = $('#pass'+habitate+a).val();
                      pass1 = Number(passed);


                      var blll = $('#billeddorg'+habitate+a).val();
                      //alert(blll);
                      var total_billed = Number(blll) + Number(unt) ;
                      $('#t_billed'+habitate+a).text(total_billed);
                      $('#billed'+habitate+a).val(total_billed);
                      ttl = $('#billed'+habitate+a).val();
                      var total_pending = Number(passed) - Number(ttl) ;
                      $('#t_pending'+habitate+a).text(total_pending);
                      $('#pnding_unt'+habitate+a).text(total_pending);

                      a++;
                      });
                    }
                    </script>

                    <script>
                    $(document).ready(function(){

                    if($("#check<?php echo $y.$k;?>").attr("checked")){
                    $('#biu<?php echo $y.$k;?>').prop("readonly",false);
                    }else{
                    $('#biu<?php echo $y.$k;?>').prop("readonly",true);
                    $('#biu<?php echo $y.$k;?>').val('');
                    }
                    $("#check<?php echo $y.$k;?>").change(function() {
                    //var unt_rse = $('#unt_raised<?php echo $fetch->habitatname.$k;?>').val();
                    var pend = $('#pnding_unt<?php echo $y.$k;?>').val();
                    if($(this).is(":checked")){
                    //alert($(this).val());
                    $('#biu<?php echo $y.$k;?>').prop("readonly",false);
                    }else{
                    $('#biu<?php echo $y.$k;?>').prop("readonly",true);
                    var nqt = $('#biu<?php echo $y.$k;?>').val(); //bill unit value

                    var ttlv = $('#total_unit<?php echo $y;?>').val(); //total unit value

                    var minv = ttlv-nqt;
                    $('#total_unit<?php echo $y;?>').val(minv);
                    $('#biu<?php echo $y.$k;?>').val('');

                    }

                    if(pend == '0'){
                    $('#biu<?php echo $y.$k;?>').prop("disabled",true);
                    }

                    });

                    var bll = $('#billeddorg<?php echo $y.$k;?>').val();
                    var bilunt = $('#biu<?php echo $y.$k;?>').val();

                    //alert(bll);
                    var tbl = Number(bll) + Number(bilunt) ;
                    $('#t_billed<?php echo $y.$k;?>').text(tbl);
                    $('#billed<?php echo $y.$k;?>').val(tbl);
                    var passed = $('#pass<?php echo $y.$k;?>').val();
                    var bld = $('#t_billed<?php echo $y.$k;?>').text();

                    var total_pending = Number(passed) - Number(bld);
                    //alert(b);

                    $('#t_pending<?php echo $y.$k;?>').text(total_pending);
                    $('#pnding_unt<?php echo $y.$k;?>').val(total_pending);

                    //previous pending 
                    var prv_billed = $('#billeddorg<?php echo $y.$k;?>').val();

                    prv_pending =  Number(passed) - Number(prv_billed);
                    $('#originalpending_unit<?php echo $y.$k;?>').val(prv_pending);

                    });



                    $('#biu<?php echo $y.$k;?>').keyup(function(){
                    var unt = $('#biu<?php echo $y.$k;?>').val();

                    //alert(unt);
                    var orgbilled = $('#billed<?php echo $y.$k;?>').val();
                    var orgpending = $('#pnding_unt<?php echo $y.$k;?>').val();
                    //alert(unt);
                    var pndg = $('#pnding_unt<?php echo $y.$k;?>').val();
                    pndg1 = Number(pndg);
                    //alert(pndg1);
                    unt1 = Number(unt);
                    var passed = $('#pass<?php echo $y.$k;?>').val();
                    pass1 = Number(passed);
                    var prv_pending = $('#originalpending_unit<?php echo $y.$k;?>').val();
                    if(unt1 > pass1){

                    $('#t_billed<?php echo $y.$k;?>').text(0);
                    $('#t_pending<?php echo $y.$k;?>').text(orgpending);
                    alert("Unit Cannot be Grater than quantity");
                    $('#biu<?php echo $y.$k;?>').val('');
                    $('#billed<?php echo $y.$k;?>').val(0);
                    var b =$('#billed<?php echo $y.$k;?>').val();
                    var total_pending = Number(passed) - Number(b) ;
                    $('#t_pending<?php echo $y.$k;?>').text(total_pending);

                    }
                    else if(unt1 > prv_pending){
                    $('#biu<?php echo $y.$k;?>').val('');
                    alert("Unit Cannot be Grater than Bill Pending");
                    }
                    else{





                    var blll = $('#billeddorg<?php echo $y.$k;?>').val();
                    //alert(blll);
                    var total_billed = Number(blll) + Number(unt) ;
                    $('#t_billed<?php echo $y.$k;?>').text(total_billed);
                    $('#billed<?php echo $y.$k;?>').val(total_billed);
                    ttl = $('#billed<?php echo $y.$k;?>').val();
                    var total_pending = Number(passed) - Number(ttl) ;
                    $('#t_pending<?php echo $y.$k;?>').text(total_pending);
                    $('#pnding_unt<?php echo $y.$k;?>').text(total_pending);


                    }



                    }); 

                    </script>
                    <script>
                      $(document).ready(function(){
                        $('#biu<?php echo $y.$k?>').keyup(function(){
                          //alert($(this).val());
                         var total = 0;
                          $('.bu<?php echo $y;?>').each(function(){
                            if($(this).val() !=''){
                              var sum =  $(this).val();
                              //alert(sum);
                              total +=parseInt(sum);

                            }
                          });
                          alert
                          $('#total_unit<?php echo $y;?>').val(total);
                          get_calculate_amount('<?php echo $y;?>');
                          //Get_grand_total('<?php echo $habitate;?>');
                        });
                      });
                    </script>
                    <script type="text/javascript">
    
                    function calculate_amount(get_id,habitatname)
                    {

                    // alert(get_id+' '+habitatname);

                    //alert(check_det_val)
                    var rate = $('#rate'+<?php echo $y;?>).val();
                    var gst_val = $('#gst_val'+<?php echo $y;?>).val();

                    var req_basic_prcnt = $('#req_basic_pay'+habitatname).val();

                    //total unit
                    var total_unit = $('.tu'+habitatname).val();
                    //alert(total_unit);

                    // console.log(total_unit+' '+rate+' '+req_basic_prcnt);

                    var tax_amnt = total_unit * rate * (req_basic_prcnt/100);
                    //alert('tax_amount'+habitatname);
                    //$('#total_unit'+habitatname).val(total_unit);
                    $('.tax_amount'+habitatname).val(tax_amnt);



                    $('.si'+habitatname).val('');
                    $('.c'+habitatname).val('');
                    $('.s'+habitatname).val('');
                    $('.gst_val'+habitatname).val('');
                    $('.amount'+habitatname).val('');
                    }

                    function get_calculate_amount(habitatname)
                    {

                    // alert(get_id+' '+habitatname);

                    //alert(check_det_val)
                    var rate = $('#rate'+<?php echo $y;?>).val();
                    var gst_val = $('#gst_val'+<?php echo $y;?>).val();

                    var req_basic_prcnt = $('#req_basic_pay'+habitatname).val();

                    //total unit
                    var total_unit = $('.tu'+habitatname).val();
                    //alert(total_unit);

                    // console.log(total_unit+' '+rate+' '+req_basic_prcnt);

                    var tax_amnt = total_unit * rate * (req_basic_prcnt/100);
                    //alert('tax_amount'+habitatname);
                    //$('#total_unit'+habitatname).val(total_unit);
                    $('.tax_amount'+habitatname).val(tax_amnt);



                    $('.si'+habitatname).val('');
                    $('.c'+habitatname).val('');
                    $('.s'+habitatname).val('');
                    $('.gst_val'+habitatname).val('');
                    $('.amount'+habitatname).val('');
                    }

                    $('#igst<?php echo $y;?>').change(function(){
                    var igst = $(this).val();
                    //alert(igst);
                    if( igst != ''){

                    $('#cgst<?php echo $y;?>').css("pointer-events","none"); 
                    $('#sgst<?php echo $y;?>').css("pointer-events","none"); 
                    total_unit = $('#total_unit<?php echo $y;?>').val();
                    rate = $('#tax_amount<?php echo $y;?>').val();
                    //alert(rate);
                    $.ajax({
                    url:'cmc_get_gstvalue.php',
                    data:{igst_val:igst,tunit:total_unit,rate_vlu:rate},
                    type:'POST',
                    success:function(cat){
                    //alert(cat);
                    var ss = $.trim(cat);
                    var de = ss;
                    spl = de.split("*");
                    $('#gg<?php echo $y;?>').val(spl[0]);
                    $('#amount<?php echo $y;?>').val(spl[1]);
                    Get_grand_total();
                    }
                    });

                    }else{

                    $('#gg<?php echo $y;?>').val('');
                    $('#amount<?php echo $y;?>').val(''); 
                    }

                    });

                  $('#cgst<?php echo $y;?>,#sgst<?php echo $y;?>').change(function(){
                  var a = $('#cgst<?php echo $y;?>').val();
                  var b = $('#sgst<?php echo $y;?>').val();
                  //alert(a);
                  
                  if( a != '' && b != ''){
                  
                  $('#igst<?php echo $y;?>').css("pointer-events","none"); 
                  total_unit = $('#total_unit<?php echo $y;?>').val();
                  rate = $('#rate<?php echo $y;?>').val();
                  cgst = $('#cgst<?php echo $y;?>').val();
                  sgst = $('#sgst<?php echo $y;?>').val();
                  $.ajax({
                  url:'cmc_get_gstvalue.php',
                  data:{cgst_val:cgst,sgst_val:sgst,tunit:total_unit,rate_vlu:rate},
                  type:'POST',
                  success:function(bat){
                  var ss = $.trim(bat);
                  var de = ss;
                  spl = de.split("*");
                  $('#gg<?php echo $y;?>').val(spl[0]);
                  $('#amount<?php echo $y;?>').val(spl[1]);
                  }
                  });
                  }else{
                  $('#gg<?php echo $y;?>').val('');
                  $('#amount<?php echo $y;?>').val('');
                  }
                  
                  });
                  

                    </script>
                  </tr>

        <?php $k++;}
        unset($arr);
        }
     
  ?>
                       

        </tbody>
      </table>
    </div>
    </div>
            </td>
          </tr>

    </tr>

<?php $y++; }?>
<input type="hidden" id="g_total_amnt" class="form-control" name="g_total_amnt" value="<?php echo $ttl_amount;?>" readonly>
<script type="text/javascript">

  function Get_grand_total(){
  var c=1;
  let checked_CMC = [];
  $('input[name="chkc[]"]:checked').each(function(){

  var CMC_name=$(this).val();
  //alert(t_unit);
  checked_CMC.push({
  
  'total_unit': $('input[name="total_unit'+c+'"]').val(),
  'rate': $('input[name="rate'+c+'"]').val(),
  'gst_val': $('input[name="gst_val'+c+'"]').val(),
  'basic_amount': $('input[name="tax_amount'+c+'"]').val(),
  'amount': $('input[name="amount'+c+'"]').val(),
  });
  c++;
  //console.log(checked_CMC);
  });
  var temp_data = { "checked_CMC":checked_CMC  };

  $.ajax({
  url:'ajax_Collection/get_grand_total.php',
  data:temp_data,
  type:'POST',
  success:function(cat){
  //alert(cat);
  var ss = $.trim(cat);
  var de = ss;
  spl = de.split("*");

  $('#g_total_amnt').val(spl[2]);
  }
  });

  } 
</script>
<script type="text/javascript">

function Gat_details_valid(){

  
}
</script>
</tbody>
</table>
</div>
</div>
<?php } ?>