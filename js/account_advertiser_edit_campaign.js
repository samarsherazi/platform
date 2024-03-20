;jQuery(document).ready(function($) {
    window.addEventListener('yeesshhCampaignDeviceChanged', function (e) {
        $('[name="os"][value="all"]').prop('checked', true);
        updateBasedOnDevice($('[name="dv"]:checked').val());
    });

    $('[name="os"]').on('change', function(e) {
        const deviceType = $('[name="dv"]:checked').val();
        if (deviceType) {
            updateBasedOnDevice(deviceType);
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

    function updateBasedOnDevice(deviceType) {
        let osType = $('[name="os"]:checked').val();
        if (!osType) {
            $('[name="os"][value="all"]').prop('checked', true);
            osType = 'all';
        }
        if (deviceType === '2') { // Desktop
            // Disable/deselect all mobile OSes
            $('#opsys option.mobile__os:not(.pc__os)').addClass('disabledDiv').prop('disabled', true).prop('selected', false);
            if (osType === 'all') {
                // Select all desktop OSes
                $('#opsys option.pc__os').removeClass('disabledDiv').prop('disabled', false).prop('selected', true);
                // Toggle browsers type
                $('[name="br"][value="all"]').prop('checked', true);
                $('#brs').hide();
            } else if (osType === 'selected') {
                // Make all desktop OSes selectable
                $('#opsys option.pc__os').removeClass('disabledDiv').prop('disabled', false);
            }
        } else if (deviceType === '4') { // Mobile
            // Disable/deselect all mobile OSes
            $('#opsys option.pc__os:not(.mobile__os)').addClass('disabledDiv').prop('disabled', true).prop('selected', false);
            if (osType === 'all') {
                // Select all mobile OSes
                $('#opsys option.mobile__os').removeClass('disabledDiv').prop('disabled', false).prop('selected', true);
                // Toggle browsers type
                $('[name="br"][value="all"]').prop('checked', true);
                $('#brs').hide();
            } else if (osType === 'selected') {
                // Make all mobile OSes selectable
                $('#opsys option.mobile__os').removeClass('disabledDiv').prop('disabled', false);
            }
        }
        // Trigger to update on UI
        $('#opsys').trigger('change.select2');
        checkAndFilterBrowserOptions();
    }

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

    // ** REF: https://select2.org/programmatic-control/events
    $("#publishers").on('select2:select', function (e) {
        var data = e.params.data;
        var publisherId = data.id;
        var radioValue = $('[name="pt"]:checked').val();
        if (radioValue == 'selectedexec') var value = 0;
        else var value = 100;

        setTimeout( function () {

            $.ajax('/ajax_set_publisher_by_subid.php', {
                type: 'POST',  // http method
                data: {publisherId: publisherId, campaignId: campaignId, actionId: 'add', blackOrWhiteSelected: value, uniqueId: uniqueId},  // data to submit
                success: function (data, status, xhr) {
                    // ** Done.
                },
                error: function (jqXhr, textStatus, errorMessage) {
                    console.log('Error' + errorMessage);
                }
            });

        }, 1);
    });

    // ** REF: https://stackoverflow.com/a/35807365
    // ** REF: https://stackoverflow.com/a/41641826
    $(".select2").on('select2:unselecting', function(e) {
        $(this).data('unselecting', true);

        var data = e.params.args.data;
        var publisherId = data.id;
        var radioValue = $('[name="pt"]:checked').val();
        if (radioValue == 'selectedexec') var value = 0;
        else var value = 100;

        setTimeout( function () {

            $.ajax('/ajax_set_publisher_by_subid.php', {
                type: 'POST',  // http method
                data: {publisherId: publisherId, campaignId: campaignId, actionId: 'remove', blackOrWhiteSelected: value, uniqueId: uniqueId},  // data to submit
                success: function (data, status, xhr) {
                    // ** Done.
                    var oData = $.parseJSON(data);
                    var allSelected = oData.allSelected;
                    if ( typeof allSelected != "undefined" && allSelected == 1 ) {
                        $("#ptall").prop("checked", true);
                        $("#ptall").focus();
                        setTimeout( function () { $("#pts").hide(); }, 100 );
                    }
                },
                error: function (jqXhr, textStatus, errorMessage) {
                    console.log('Error' + errorMessage);
                }
            });

        }, 1);

    }).on('select2:opening', function(e) {
        if ($(this).data('unselecting')) {
            $(this).removeData('unselecting');
            e.preventDefault();
        }
    });

});

function setPubliserBaW(option) {
    if (option == 'all') {
        document.getElementById('pts').style.display='none';
        decrminbid(0.30);
    } else {
        document.getElementById('pts').style.display = '';
        incrminbid(0.30);
    }

    $.ajax('/ajax_set_publisher_by_subid.php', {
        type: 'POST',  // http method
        data: {publisherId: 'all', campaignId: campaignId, actionId: 'switch', blackOrWhiteSelected: option, uniqueId: uniqueId},  // data to submit
        dataType: 'json',
        success: function (data, status, xhr) {
            // ** Done.
            if (option == 'all') {
                $('#publishers').val(null).trigger('change');
            } else {
                $('#publishers').val(null).trigger('change');
                var publisherList = $('#publishers').find("option");
                $('#publishers').empty();
                $.each( publisherList, function (indexPublisher, oItemPublisher) {
                    var selectedItem = false;
                    $.each( data.items, function( index, oItem ) {
                        if (selectedItem) return;
                        if ( oItem.id == $(oItemPublisher).html() ) selectedItem = true;
                    });

                    var option = new Option($(oItemPublisher).html(), $(oItemPublisher).html(), false, selectedItem);
                    $("#publishers").append(option);
                });
            }
        },
        error: function (jqXhr, textStatus, errorMessage) {
            console.log('Error' + errorMessage);
        }
    });

}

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

    if (adFormat == 116) {
    }

    return !error;
}

function showErrorMessage(message) {
    var oAlert = $('div.container > div.alert.alert-container');
    var oAlertMessage = oAlert.find('p.alert-message');
    var oAlertTitleWarning = oAlert.find('alert-title-warning');
    var oAlertTitleSuccess = oAlert.find('alert-title-success');

    $('div.alert.alert-warning').removeClass('alert-warning');
    $('div.alert.alert-success').removeClass('alert-success');
    $('div.alert.alert-dismissable').hide();

    oAlert.addClass('alert-warning');
    oAlertMessage.html(message);
    oAlert.find('input').focus();
}