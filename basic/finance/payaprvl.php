<!-- /.row -->
<div class="row">
<!-- Body Starts Here -->
	<div class="col-lg-12">
    <div class="panel panel-default">
      <!-- /.panel-heading -->
      <div class="panel-body">
        <div class="container-fluid">
          <ul class="nav nav-tabs" style="font-weight: bolder; font-size: 14px;">
            <li><a data-toggle="tab" href="#pending" onclick="getAmounts('pending')">Pending</a></li>
          <?php // if ($_SESSION['ERP_SESS_ID'] == '215') { ?>
            <li><a data-toggle="tab" href="#holdobj" onclick="getAmounts('holdobj')">Hold / Object</a></li>
          <?php // } ?>
          </ul>

          <div class="tab-content" id="vwAmts">

          </div>
        
        </div>
      </div>
      <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
  </div>
  <!-- //Body Ends Here -->
</div>
<!-- /.row -->

<!-- fetch of Amount Ranges -->
<script type="text/javascript">
  function getAmounts(stat) {
    $.ajax({
      url:"finance/getamounts.php",
      data:{sts:stat},
      type:'POST',
      success:function(result) {
        var res = $.trim(result);
        $("#vwAmts").html(res);
      }
    });
  }
</script>
<!-- End of fetching Amount Ranges -->

