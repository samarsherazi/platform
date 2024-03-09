;jQuery(document).ready(function ($) {
    // Advertiser
    $("#advertiser").change(function (e) {
        const $this = $(this), isVIP = $this.find(':selected').data('isvip');
        if (isVIP) {
            $("#ad-format").val(116).change();
        } else {
            $("#ad-format").val(1).change();
        }
    });
    // Ad format
    $("#ad-format").select2().change(function (e) {
        const $this = $(this), adFormat = parseInt($this.val()),
            $trafficType = $('#traffic-type'), $trafficTypeFieldRow = $trafficType.closest('.row.form-group'),
            $category = $('#category'), $categoryFieldRow = $category.closest('.row.form-group');
        // Update value in the hidden input - important, disabled data isn't sending with request
        $('input[name="ad_format"]').val(adFormat);
        if (adFormat === 1) { // Pop
            // Remove all traffic types and hide the row
            $trafficType.val(null).trigger('change');
            $trafficTypeFieldRow.hide();
            // Show category row
            $categoryFieldRow.show();
            $('label.adFormat-class.adFormat-116').removeClass('active');
            $('label.adFormat-class.adFormat-1').addClass('active');
        } else if (adFormat === 116) { // Branded
            // Select all traffic types by default and show the row
            $trafficType.find('option').prop('selected', true);
            $trafficType.trigger('change');
            $trafficTypeFieldRow.show();
            // Hide category row
            $categoryFieldRow.hide();
            $('label.adFormat-class.adFormat-116').addClass('active');
            $('label.adFormat-class.adFormat-1').removeClass('active');
        }
    });
    // Traffic type
    var select2 = $("#traffic-type").select2();
    select2.on( 'change', function () { $('div.alert-traffic-type').hide(); });
});

function onSubmitForm() {
    var error = false;

    var adFormat = $("#ad-formats > input[name='ad_format']").val();

    var value = $('#traffic-type').select2('data');
    if (adFormat == 116 && value == '') {
        $('div.alert-traffic-type').show();
        $('#traffic-type').select2('focus');
        error = true;
    }

    return !error;
}