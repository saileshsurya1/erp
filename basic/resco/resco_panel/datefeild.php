<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<input type='text' id="spname_first" name='spname_first' placeholder='Period-start' id="spname" autocomplete="off" style="width: 50px;">&nbsp

 <input type='text' id="spname_last" name='spname_last' placeholder='Period-end' id="spname" autocomplete="off" style="width: 50px;">&nbsp &nbsp &nbsp
 <script>
    $(document).ready(function() { 
        startclock ();

        $('#spname_first, #spname_last').datetimepicker({

            format:'YYYY-MM-DD',

            widgetPositioning:{
                horizontal: 'auto',
                vertical: 'bottom'
            }
        });
    });
</script>