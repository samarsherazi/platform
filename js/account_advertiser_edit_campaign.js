;jQuery(document).ready(function($) {
    $('[name="os"]').on('change', function(e) {
        const $osType = $('[name="os"]:checked'), $device = $('[name="dv"]:checked');
        if ($device.val()) {
            if ($device.val() === '2') { // Desktop
                // Disable/deselect all mobile OSes
                $('#opsys option.mobile__os:not(.pc__os)').addClass('disabledDiv').prop('disabled', true).prop('selected', false);
                if ($osType.val() === 'all') {
                    // Select all desktop OSes
                    $('#opsys option.pc__os').removeClass('disabledDiv').prop('disabled', false).prop('selected', true);
                    // Toggle browsers type
                    $('[name="br"][value="all"]').prop('checked', true);
                    $('#brs').hide();
                } else if ($osType.val() === 'selected') {
                    // Make all desktop OSes selectable
                    $('#opsys option.pc__os').removeClass('disabledDiv').prop('disabled', false);
                }
            } else if ($device.val() === '4') { // Mobile
                // Disable/deselect all mobile OSes
                $('#opsys option.pc__os:not(.mobile__os)').addClass('disabledDiv').prop('disabled', true).prop('selected', false);
                if ($osType.val() === 'all') {
                    // Select all mobile OSes
                    $('#opsys option.mobile__os').removeClass('disabledDiv').prop('disabled', false).prop('selected', true);
                    // Toggle browsers type
                    $('[name="br"][value="all"]').prop('checked', true);
                    $('#brs').hide();
                } else if ($osType.val() === 'selected') {
                    // Make all mobile OSes selectable
                    $('#opsys option.mobile__os').removeClass('disabledDiv').prop('disabled', false);
                }
            }
            // Trigger to update on UI
            $('#opsys').trigger('change.select2');
            checkAndFilterBrowserOptions();
        } else {
            // Select all OS
            $('#opsys option').removeClass('disabledDiv').prop('disabled', false).prop('selected', true);
            $('#opsys').trigger('change.select2');
            // Select all browsers
            $('[name="br"][value="all"]').prop('checked', true);
            $('#browser option').prop('selected', true);
            $('#browser').trigger('change.select2');
        }
    });

    $('#opsys').on('change', function (e) {
        // $('#operatingSystem').select2('data')
        checkAndFilterBrowserOptions();
    });

    $('[name="br"]').on('change', function (e) {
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
        const browserType = $('[name="br"]:checked').val(),
            options = document.getElementById('browser').options;
        for (let i = 0; i < options.length; i++) {
            // Disable/enable based on the browsers ids
            const browserId = parseInt(options[i].value);
            options[i].disabled = browsersIds.indexOf(browserId) === -1;
            if (options[i].disabled) {
                options[i].classList.add('disabledDiv');
                options[i].removeAttribute('selected');
            } else {
                options[i].classList.remove('disabledDiv');
                if (browserType === 'all') {
                    options[i].setAttribute('selected', true);
                }
            }
        }
        // Trigger to update list of items
        $('#browser').trigger('change.select2');
    }
});