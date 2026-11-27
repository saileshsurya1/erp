<?php
//======================================================================================
# Module Name: 
# Page Name: SecurityPurposeScript.php
# About Page: This page is used for Block all type of Devloper option 
# Creation By: Sreedhar Panigrahi
# Creation Date: 2025-07-15
# Modification By: Sreedhar Panigrahi 
# Modification Date: 
# Features : No Inspect, No Copy past, No Selection, No Drag & Drop 
//======================================================================================
?>
<!-- ContextMenu Block Script Sreedhar Own style -->
<script>
    const userId = <?php echo isset($_SESSION['ERP_SESS_ID']) ? (int)$_SESSION['ERP_SESS_ID'] : 'null'; ?>;
    const allowInspect = (userId === 664); // Dev users

    // Block DevTools shortcut keys
    document.addEventListener('keydown', function(e) {
        if (!allowInspect && (
                e.key === 'F12' ||
                (e.ctrlKey && e.shiftKey && ['i', 'j', 'c', 'k'].includes(e.key.toLowerCase())) ||
                (e.ctrlKey && e.key.toLowerCase() === 'u')
            )) {
            e.preventDefault();
            e.stopPropagation();
            alert('Developer tools access is disabled.');
            return false;
        }
    });

    // ✅ Right-click is allowed
    // document.addEventListener('contextmenu', function(e) {
    //     if (!allowInspect) {
    //         e.preventDefault();
    //     }
    // });

    // Block copy, paste, cut, selection, drag
    // ['copy', 'cut', 'paste', 'dragstart', 'selectstart'].forEach(evt => {
    //     document.addEventListener(evt, function(e) {
    //         if (!allowInspect) {
    //             e.preventDefault();
    //         }
    //     });
    // });

    // 🔐 DevTools Detection by debugger timing hack
    (function detectDevTools() {
        if (allowInspect) return;

        let detected = false;

        function checkDevTools() {
            const start = performance.now();
            debugger;
            const end = performance.now();
            if (end - start > 100) {
                detected = true;
                document.body.innerHTML = "<h1 style='color:red;text-align:center;padding-top:20%;'>Access to developer tools is blocked. Please refresh the page to continue.</h1>";
            }
        }

        setInterval(checkDevTools, 1000);
    })();
</script>