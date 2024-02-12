(function() {
    'use strict';

    $("#checkall_box").click(function () {
        clickOnSelectAll( this.checked );
    });

    fetchData();
})();

function fetchData(){
    $(".customloader").css("display","block");
    $("#websites_wrapper").hide();
    var selected_id_val = $('#selected_id_val').attr("val");
    var campaignlist = $('#campaignlist').val();
    var ends = $('#ends').val();

    if (typeof table != 'undefined') var currentPage = table.page();
    else var currentPage = 0;
    $.ajax({
        cache:false,
        type:"GET",
        url: "ajax_account_advertiser_campaigns.php?campaignlist="+campaignlist+"&ends="+ends+"&selectedid="+selected_id_val,
        error: function (jqXHR, textStatus, errorThrown) {
            $('#ends').parent().addClass('disabled');
            $('#ends').attr('disabled', true);
            $('#ends').val('Set Status');
            $("#checkall_box").attr('checked', false);
            $('.top_deletete_button_for_array').addClass("disabled").prop("href","");
            $('.total_number_row_selected').html(0);
        },
        success: function(result){
            $(".customloader").hide();
            $("#websites_wrapper").show();
            $('#websites').DataTable().destroy();
            $('#websites').find('tbody').empty();
            $('#websites').find('tbody').append(result);
            statusChange();
            table =  $('#websites').DataTable({
                "bFilter": true,
                "bSort": true,
                "bInfo": false,
                "bAutoWidth": true,
                "aaSorting": [],
                "aoColumnDefs": [{
                    'bSortable': false,
                    'aTargets': [0]
                }, {
                    'targets': 4 //, // the target for this configuration, 0 it's the first column
                    // 'render': $.fn.dataTable.render.ellipsis(20)
                }],
                "aoColumns": [{}, {}, {}, {}, {"sType": "string"}, {}, {
                    "sType": "currency"
                },  {"sType": "numeric"}, {}
                ],
                language: {
                    searchPlaceholder: "Search"
                },
            }).draw();
            statusChange();
            refreshSelectedIdsFromRows(currentPage);
            refreshPaginatorEvents();
            refreshRowEvents();
            $('#ends').val('Set Status');
        }
    });

}

function refreshSelectedIdsFromRows(currentPage) {
    var oTable = $('#websites').dataTable();
    oTable.fnPageChange( currentPage );

    var selected_id_val = [];
    table.rows().every(function (rowIdx, tableLoop, rowLoop) {
        var data = this.node();
        if ($(data).find('input.dm_checkbox_as').prop('checked')) {
            var id = $(data).find('input.dm_checkbox_as').data('id');
            selected_id_val.push(id);
        }
    });
    $('#selected_id_val').attr("val", selected_id_val);
    var total = selected_id_val.length;
    $('.total_number_row_selected').html(total);

    // ** todo: ????
    $('.enable_disable_select_option').prop("disabled", false);

    if (total > 0) {
        $('.top_deletete_button_for_array').removeClass("disabled").prop("href","action_campaign_array_delete.php?id="+selected_id_val+"");
        $('#ends').parent().removeClass('disabled');
        $('#ends').attr('disabled', false);
    } else {
        $('.top_deletete_button_for_array').addClass("disabled").prop("href","");
        $('#selected_id_val').attr("val","");
        $('#ends').parent().addClass('disabled');
        $('#ends').attr('disabled', true);
    }
}

function clickOnSelectAll( valueChecked ) {
    table.rows().every(function (rowIdx, tableLoop, rowLoop) {
        var data = this.node();
        $(data).find('input.dm_checkbox_as').prop('checked', valueChecked);
    });

    var currentPage = table.page();
    refreshSelectedIdsFromRows(currentPage);
}

function refreshPaginatorEvents() {
    $('#websites').on( 'page.dt', function () {
        setTimeout( function () { refreshRowEvents(); }, 1000 );
    } );
}

function refreshRowEvents() {
    $('.dm_checkbox_as.not-event-yet').change(function() {
        $(this).removeClass('not-event-yet');
        $("#checkall_box").prop('checked', false)
        refreshSelectedIdsFromRows(table.page());
    });
}