<!-- First Modal -->
<div class="modal fade" id="myModal2" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="background-color: #fafafa;">
      <div class="modal-header">
        <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
        <h4 class="modal-title" id="invdtlmodhead">Invoice Note Details</h4>
      </div>
      <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Second Modal -->
<div class="modal fade" id="myModal69" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
        <h4 class="modal-title" id="invdtlmodhead3">Vendor Invoice Note Details</h4>
      </div>
      <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy3"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function(){
    // Clear contents when close button is clicked
    $(".modal").on('hidden.bs.modal', function () {
        $(this).find(".modal-title").empty();
        $(this).find(".modal-body").empty();
    });
});
</script>
