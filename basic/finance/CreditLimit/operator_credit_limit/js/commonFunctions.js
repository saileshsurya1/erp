// for browser back || used in from , edit , view
function handleBrowserBack(formId) {
    (function() {
        history.pushState({
            preventBack: true
        }, '', location.href);

        window.addEventListener('popstate', function() {
            const form = document.getElementById(formId);

            if (form) {
                form.submit();
            }
        });
    })();
}