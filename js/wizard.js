;jQuery(document).ready(function($) {
    /**
     * On OS change
     */
    $('#operatingSystem').on('change', function (e) {
        // $('#operatingSystem').select2('data')
        const OSes = $('#operatingSystem').val().map(id => parseInt(id));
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
    });

    /**
     * Enable disable browsers options
     *
     * @param browsersIds
     */
    function filterBrowsersOptions(browsersIds) {
        if (selectedDevice && selectedBrowserType === 'selected') {
            const options = document.getElementById('browser').options;
            for (let i = 0; i < options.length; i++) {
                // Disable or enable based on the class
                const browserId = parseInt(options[i].value);
                options[i].disabled = browsersIds.indexOf(browserId) === -1;
                if (options[i].disabled) {
                    options[i].classList.add('disabledDiv');
                } else {
                    options[i].classList.remove('disabledDiv');
                }
            }
        }
    }

    /**
     * On CPM/CPC (for VIP+COUPON users) change
     */
    $('#wizardpagecpmcehcke').on("input", function () {
        const $this = $(this), $country = $("#country"), cpm$cpc = parseFloat($this.val());
        if (cpm$cpc) {
            $('.c_cpm_budget_erro').html('');
        }

        if (((!yeesshhIsVIP && cpm$cpc > 10) || (yeesshhIsVIP && cpm$cpc > 0.01) || yeesshhIsVIP) && $country.val().length > 1) {
            $country.val(null).trigger("change");
            $('.c_country_erro').text(yeesshhIsVIP ? 'Please limit your targeting to only one country' : 'Due to your CPM bid, please limit your targeting to only one country');
        } else {
            $('.c_country_erro').html('');
        }
    });
});