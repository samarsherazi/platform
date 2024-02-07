;jQuery(document).ready(function($) {
    $('[name="br"]').on('change', function (e) {
        checkAndFilterBrowserOptions();
    });

    $('#opsys').on('change', function (e) {
        // $('#operatingSystem').select2('data')
        checkAndFilterBrowserOptions();
    });

    function checkAndFilterBrowserOptions() {
        const OSes = $('#opsys').select2('data').map(d => parseInt(d.id));
        // Get all allowed browsers IDs
        const tmpBrowsersIds = [];
        for (const osId of OSes) {
            if (yeesshhOSBrowsers[osId]) {
                tmpBrowsersIds.push(...yeesshhOSBrowsers[osId]);
            }
        }
        const browsersIds = tmpBrowsersIds.filter((v, i) => tmpBrowsersIds.indexOf(v) === i);
        // Filter browsers based on selected OS
        filterBrowsersOptions(browsersIds);
    }

    /**
     * Enable disable browsers options
     *
     * @param browsersIds
     */
    function filterBrowsersOptions(browsersIds) {
        if ($('[name="dv"]:checked').val() && $('[name="br"]:checked').val() === 'selected') {
            const options = document.getElementById('browser').options;
            for (let i = 0; i < options.length; i++) {
                // Disable or enable based on the class
                const browserId = parseInt(options[i].value);
                options[i].disabled = browsersIds.indexOf(browserId) === -1;
                if (options[i].disabled) {
                    options[i].classList.add('disabledDiv');
                    options[i].removeAttribute('selected');
                } else {
                    options[i].classList.remove('disabledDiv');
                }
            }
            // Trigger to update list of items
            $('#browser').trigger('change.select2');
        }
    }
});