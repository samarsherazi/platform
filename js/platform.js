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

function hideErrorMessage() {
    var oAlert = $('div.container > div.alert.alert-container');
    var oAlertMessage = oAlert.find('p.alert-message');
    var oAlertTitleWarning = oAlert.find('alert-title-warning');
    var oAlertTitleSuccess = oAlert.find('alert-title-success');

    $('div.alert.alert-warning').removeClass('alert-warning');
    $('div.alert.alert-success').removeClass('alert-success');
    $('div.alert.alert-dismissable').hide();
}