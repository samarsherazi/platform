(function () {
    'use strict';

    $("#checkall_box").click(function () {
        clickOnSelectAll(this.checked);
    });

    $('#campaigns-types-tabs button').click(function (e) {
        const $target = $(e.target);
        if ($target.hasClass('active')) {
            return;
        }
        // Update traffic type value
        $('input[name="traffic_type"]').val($target.data('id') || '');
        $('#campaigns-types-tabs button.active').removeClass('active');
        $target.addClass('active');
        // Update the list
        fetchData();
    });

    fetchData();
})();

function fetchData(onlyOneId, forceAction) {
    $(".customloader").css("display", "block");
    $("#websites_wrapper").hide();
    var selected_id_val = $('#selected_id_val').attr("val");
    var campaignlist = $('#campaignlist').val();
    const trafficType = $('input[name="traffic_type"]').val();
    var ends = $('#ends').val();

    if (typeof table != 'undefined') var currentPage = table.page(); else var currentPage = 0;
    $.ajax({
        cache: false,
        type: "GET",
        url: "ajax_account_advertiser_campaigns.php?campaignlist=" + campaignlist + "&ends=" + ends + "&selectedid=" + selected_id_val + "&onlyOneId=" + onlyOneId + "&forceAction=" + forceAction + (trafficType ? '&traffic_type=' + trafficType : ''),
        error: function (jqXHR, textStatus, errorThrown) {
            $('#ends').parent().addClass('disabled');
            $('#ends').attr('disabled', true);
            $('#ends').val('Set Status');
            $("#checkall_box").attr('checked', false);
            $('.top_deletete_button_for_array').addClass("disabled").prop("href", "");
            $('.total_number_row_selected').html(0);
        },
        success: function (result) {
            $(".customloader").hide();
            $("#websites_wrapper").show();
            $('#websites').DataTable().destroy();
            $('#websites').find('tbody').empty();
            $('#websites').find('tbody').append(result);
            table = $('#websites')
                .on('init.dt', function () {        // ** Must be defined BEFORE the datatable, and in a thread.
                    setTimeout(function () {
                        refreshRowEvents();
                    }, 0);
                })
                .on('search.dt', function () {        // ** Must be defined BEFORE the datatable, and in a thread.
                    setTimeout(function () {
                        refreshRowEvents();
                    }, 0);
                })
                .on('page.dt', function () {        // ** Must be defined BEFORE the datatable, and in a thread.
                    setTimeout(function () {
                        refreshRowEvents();
                    }, 0);
                })
                .DataTable({
                    "bFilter": true,
                    "bSort": true,
                    "bInfo": false,
                    "bAutoWidth": true,
                    "aaSorting": [],
                    "aoColumnDefs": [{
                        'bSortable': false, 'aTargets': [0]
                    }, {
                        'targets': 4 //, // the target for this configuration, 0 it's the first column
                        // 'render': $.fn.dataTable.render.ellipsis(20)
                    }],
                    "aoColumns": [{}, {}, {}, {}, {"sType": "string"}, {}, {
                        "sType": "currency"
                    }, {"sType": "numeric"}, {}],
                    language: {
                        searchPlaceholder: "Search"
                    },
                }).draw();

            // refreshAllEvents(currentPage);

            refreshSelectedIdsFromRows(currentPage);
            refreshPaginatorEvents();
            // refreshRowEvents();
            $('#ends').val('Set Status');
            // Add event for the custom search input
            $('#search-in-datatable').keyup(function () {
                $('#websites_filter input[type="search"]').val($(this).val()).keyup();
            });
        }
    });

}

function refreshSelectedIdsFromRows(currentPage) {
    var oTable = $('#websites').dataTable();
    oTable.fnPageChange(currentPage);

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
        $('.top_deletete_button_for_array').removeClass("disabled").prop("href", "action_campaign_array_delete.php?id=" + selected_id_val + "");
        $('#ends').parent().removeClass('disabled');
        $('#ends').attr('disabled', false);
    } else {
        $('.top_deletete_button_for_array').addClass("disabled").prop("href", "");
        $('#selected_id_val').attr("val", "");
        $('#ends').parent().addClass('disabled');
        $('#ends').attr('disabled', true);
    }
}

function clickOnSelectAll(valueChecked) {
    table.rows().every(function (rowIdx, tableLoop, rowLoop) {
        var data = this.node();
        $(data).find('input.dm_checkbox_as').prop('checked', valueChecked);
    });

    var currentPage = table.page();
    refreshSelectedIdsFromRows(currentPage);
}

function refreshPaginatorEvents() {
    $('#websites').on('page.dt', function () {
        setTimeout(function () {
            refreshRowEvents();
        }, 1000);
    });
}

function refreshRowEvents() {
    $('.dm_checkbox_as.not-event-yet').each(function () {
        $(this).removeClass('not-event-yet');
        $(this).change(function () {
            $("#checkall_box").prop('checked', false)
            refreshSelectedIdsFromRows(table.page());
        });
    });

    $('.campaign-row select.status_change.not-event-yet').each(function () {
        $(this).removeClass('not-event-yet');
        $(this).on('change', function () {
            var selectedValue = $(this).val();
            var campaignId = $(this).parent().data("id");

            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to set the value to ' + selectedValue,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Change to ' + selectedValue
            }).then((result) => {
                if (result.isConfirmed) {
                    fetchData(campaignId, selectedValue);
                } else if (/* Read more about handling dismissals below */
                    result.dismiss === Swal.DismissReason.cancel) {
                    // ** Error
                }
            });
        });
    });
}

jQuery(document).ready(function ($) {
    $('#export-to-csv').click(function () {

        let filter = {};
        filter['column_options'] = {};
        filter['ids'] = {};
        filter['sorting'] = {};
        $('.view_columns_button_inner_div').children("li").each(function (index, item) {
            let input = $(this).children("input");
            filter['column_options'][input.val()] = input.is(':checked');
        })
        $('#campaignlist').children("option").each(function (index, item) {
            let option = $(this);
            if(option.is(':selected')) {
                filter['campaigns_option'] = option.html()
            }
        })

        if($('.sorting_desc').length > 0) {
            filter['sorting']['desc'] = $('.sorting_desc').attr('id');
        }else if($('.sorting_asc').length > 0) {
            filter['sorting']['asc'] = $('.sorting_asc').attr('id');
        } else {
            filter['sorting'] = {};
        }

        let existChecked = false;

        table.rows( {search:'applied'} ).every(function (rowIdx, tableLoop, rowLoop) {
            var data = this.node();
            if ($(data).find('input.dm_checkbox_as').prop('checked')) {
                existChecked = true;
            }
        });

        if($('#search-in-database').val() == '') {
            if(!$('.checkall_box').is(':checked')) {
                table.rows().every(function (rowIdx, tableLoop, rowLoop) {
                    var data = this.node();
                    if ($(data).find('input.dm_checkbox_as').prop('checked')) {
                        var id = $(data).find('input.dm_checkbox_as').data('id');
                        filter['ids'][id] = true;
                    }
                });
            }
        }
        else{
            if(existChecked) {
                table.rows( {search:'applied'} ).every(function (rowIdx, tableLoop, rowLoop) {
                    var data = this.node();
                    if ($(data).find('input.dm_checkbox_as').prop('checked')) {
                        var id = $(data).find('input.dm_checkbox_as').data('id');
                        filter['ids'][id] = true;
                    }
                });
            } else{
                table.rows( {search:'applied'} ).every(function (rowIdx, tableLoop, rowLoop) {
                    var data = this.node();
                    var id = $(data).find('input.dm_checkbox_as').data('id');
                    filter['ids'][id] = true;
                });
            }
        }

        $.ajax({
            cache: false,
            type: "POST",
            url: "ajax_account_advertiser_campaigns.php",
            data: {
                'action' : 'export_to_csv',
                'filter' : filter
            },
            error: function () {

            },
            success: function (result) {
                var blob = new Blob([result], { type: 'text/csv' });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = "advertiser-campaigns.csv";
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    });
});