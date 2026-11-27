<?php require_once('../../config.php'); ?>

<?php session_start(); ?>



<form method="post" action="purchase/core/process_ext_risk_modal.php">
	<div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <input type="hidden" name="poid" value="<?php echo $_POST['poid'];?>" />
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="form-group">                                    
             <textarea class="form-control" name="up_msg" id="up_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly"></textarea>
          </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="form-group">

        <input type="submit" name="stg2_id" class="btn btn-primary btn-xs" value="SUBMIT" />
</div>
        </div>
  </div>
</form>