;jQuery(document).ready(function ($) {
    // Advertiser
    var oSelect2 = $("#advertiser").select2({
        allowClear: true
    });
    oSelect2.on( 'change', function (e) {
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
            $trafficType.find('option').each( function () {
                var idOption = $(this).val();
                if (idOption == 0) return;          // ** 'Other' option not by default.
                $(this).prop('selected', true);
            });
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

     $('div.alert div.close-hide').on('click', function () {
         $(this).parent().removeClass('alert-warning').removeClass('alert-success');
     });
});

function onSubmitForm() {
    var error = false;

    var oAlert = $('div.container > div.alert.alert-container');
    var oAlertMessage = oAlert.find('p.alert-message');
    var oAlertTitleWarning = oAlert.find('alert-title-warning');
    var oAlertTitleSuccess = oAlert.find('alert-title-success');

    $('div.alert.alert-warning').removeClass('alert-warning');
    $('div.alert.alert-success').removeClass('alert-success');
    $('div.alert.alert-dismissable').hide();

    var adFormat = $("#ad-formats > input[name='ad_format']").val();

    var trafficTypeValue = $('#traffic-type').select2('data');
    var domainValue = $("textarea[name='domain_targeted']").val();
    var domainRadioValue = $('input[name="dt"]:checked').val();

    if (adFormat == 116) {
        if ( trafficTypeValue == '') {
            // $('div.alert-traffic-type').show();
            // $('#traffic-type').select2('focus');
            error = true;

            oAlert.addClass('alert-warning');
            oAlertMessage.html('Select at least one traffic type');
            oAlert.find('input').focus();
        }

        if (domainValue == '' || domainRadioValue == 'all') {
            // $('div.alert-dts').show();
            // $('#dt').focus();
            error = true;

            oAlert.addClass('alert-warning');
            oAlertMessage.html('Select at least one domain');
            oAlert.find('input').focus();
        }
    }

    var oAdvertiser = $("#advertiser").select2('data');
    if (oAdvertiser == null) {
        error = true;

        oAlert.addClass('alert-warning');
        oAlertMessage.html('Select an advertiser');
        oAlert.find('input').focus();
    }

    return !error;
}