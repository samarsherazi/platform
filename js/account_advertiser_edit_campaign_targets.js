function lscript(url) {
    document.getElementById("imgscript").src = url;
}

function onClick(e) {
    var grid = $("#publishers_view").data("kendoGrid");
    var row = $(e.target).closest("tr");
    var dataItem = grid.dataItem(row);
    var objectID = dataItem.PublisherID;

    if (row.hasClass("k-state-selected")) {
        //we are removing a selection and we will need to remove it from the array also
        //if (arrayPosition != -1) {
        if (typeof selectedPublisherCampaigns[objectID] != "undefined") {
            delete selectedPublisherCampaigns[objectID];
            console.log("437");
        }
    } else {
        //a new selection
        if (typeof selectedPublisherCampaigns[objectID] == "undefined") {
            //this id is not in the array so we proceed to add it
            selectedPublisherCampaigns[objectID] = dataItem.BidAdjustment;
            console.log("444");
        }
    }

    //updating the hidden field with the last value of the array
    document.getElementById('publishercampaigns').value = JSON.stringify(selectedPublisherCampaigns);
};

function onClickAll(e) {

    e = window.event;
    var checked = $(e.target).context.checked; //detecting whether we have checked all or not

    // Get reference to Grid object
    var grid = $("#publishers_view").data("kendoGrid");

    grid.tbody.find("tr").each(function() { //looping each visible row
        var $this = $(this);

        var row = $this.closest("tr");
        var dataItem = grid.dataItem(row);
        var arrayPosition = selectedPublisherCampaigns.indexOf(dataItem.ProductID);

        if (arrayPosition != -1) {
            //the ID exists in the array
            if (checked === false) {
                //the user has selected to remove all selections, we proceed to remove this id from the array
                selectedPublisherCampaigns.splice(arrayPosition, 1);
            }
        } else {
            //the ID does no exist in the array, this is the first time it's being selected
            if (checked === true) {
                //the user has select to add all selections, we proceed to add this id into the array
                selectedPublisherCampaigns.push(dataItem.ProductID);
            }
        }

    });

    //updating the hidden field with the last value of the array
    document.getElementById('publishercampaigns').value = selectedPublisherCampaigns;


};




$('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
    checkboxClass: 'icheckbox_minimal-red',
    radioClass: 'iradio_minimal-red'
});

$(function() {
    $('input[name="startend"]').daterangepicker({
        "autoUpdateInput": false,
        "locale": {
            "format": "YYYY/MM/DD",
            "cancelLabel": 'Clear'
        },
        //"minDate": "<?=date('Y/m/d');?>",
        //startDate: "2019/04/01",
        //endDate: "2019/04/10"
    });

    $('input[name="startend"]').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('YYYY/MM/DD') + ' - ' + picker.endDate.format(
            'YYYY/MM/DD'));
    });

    $('input[name="startend"]').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
    });


});


$('#devicetype').change(function() { // when one changes
    $("#devicebrand").prop("disabled", false);
    $("#dball").attr("disabled", false);
    $("#dbselected").attr("disabled", false);
})

$(document).ready(function() {
    $("#publishers_view").kendoGrid({
        dataSource: {
            pageSize: 30,
            transport: {
                read:  {
                    url: "/services/campaign_publishers.php?type=campaign_publisher&cid=" + campaignId + "&bid=" + campaignCPM + "&option=4",
                    dataType: "jsonp"
                }
            },
            schema: {
                model: {
                    id: "PublisherID",
                    fields: {
                        BidAdjustment: {
                            editable: true,
                            type: "number",
                            defaultValue: targetSetDefault,
                            validation: {
                                required: true,
                                min: 1,
                                BidAdjustmentvalidation: function(input) {

                                    if (input.is("[name='BidAdjustment']") && input.val() < 1) {
                                        input.attr("data-BidAdjustmentvalidation-msg",
                                            "Min value is 1");
                                        return /^[A-Z]/.test(input.val());
                                    }else if (input.is("[name='BidAdjustment']") && input.val() > 999) {
                                        input.attr("data-BidAdjustmentvalidation-msg",
                                            "Max value is 999");
                                        return /^[A-Z]/.test(input.val());
                                    }


                                    return true;
                                }
                            }

                        },
                        PublisherID: { type: "number", validation: { min: 1 } },
                        Enabled: { editable: true,checked:false },
                        CalculatedBid: {  type: "number",  defaultValue: campaignCPM }
                    }

                }
            }
        },
        pageable: true,
        dataBound: function(e) {

            var grid = this;
            var rows = grid.items();
            $(rows).each(function(e) {
                var row = this;
                var dataItem = grid.dataItem(row);
                // console.log("dataItem IDDD ---->",dataItem.id)
                // console.log("selectedPublisherCampaigns IDDD ---->",selectedPublisherCampaigns)
                if (typeof selectedPublisherCampaigns[dataItem.id] != "undefined") {
                    grid.select(row);
                }

            });

        },
        /**/
        scrollable: false,
        persistSelection: true,
        sortable: true,
        editable: true,
        toolbar: [{
            name: "create",
            text: "Add new targeting"
        }, "cancel"],
        //filterable: true,
        //change: onChange,

        /**/
        columns: [
            //{  },
            {
                field: "PublisherID",
                headerTemplate: '<center>PublisherID</center>',
                editable: isEditable,
                attributes: {
                    style: "text-align:right;"
                },
                editor: PublisherDropDownEditor
            },
            { field: "Enabled", headerTemplate:'<b>Enabled</b>', selectable: true, width: "50px",attributes:{class:"checkbox2", style:"text-align:center;"}},
            { field: "BidAdjustment",
                headerTemplate:'<center>Bid Adjustment</center>',
                template: '#=kendo.format("{0:p0}", BidAdjustment / 100)#',
                attributes:{
                    style:"text-align:right;"
                },
                editor: function(container, options) {
                    $('<input class="k-input k-textbox" name="' + options.field + '" data-bind="value:' + options.field + '">')
                        .appendTo(container)
                        .kendoNumericTextBox({
                            format: "n0",
                            decimals: 0,
                            min: 1,
                            max: 999
                        });
                },
                validation: {
                    required: true,
                    min: 1,
                    max: 999
                }
            },
            { field: "CalculatedBid",
                editor: function(cont, options) {
                    $("<span>" + options.model.CalculatedBid + "</span>").appendTo(cont);
                }, headerTemplate:'<center>Calculated Bid</center>',template: '#=kendo.format("{0:c2}", CalculatedBid )#',attributes:{style:"text-align:right;"}}],
        /**/
        /**/
        save: function(data) {
            if (data.values.BidAdjustment) {
                var test = data.model.set("CalculatedBid", ((data.values.BidAdjustment *
                    campaignCPM) / 100));

                if (typeof selectedPublisherCampaigns[data.model.get("PublisherID")] !=
                    "undefined") {
                    selectedPublisherCampaigns[data.model.get("PublisherID")] = data.values
                        .BidAdjustment;
                }
                document.getElementById('publishercampaigns').value = JSON.stringify(
                    selectedPublisherCampaigns);
            }
        },

    });
    var grid = $("#publishers_view").data("kendoGrid");
    grid.tbody.on("click", ".k-checkbox", onClick);
    document.getElementById('publishercampaigns').value = selectedPublisherCampaigns;

    // ** By default, all selected.
    setTimeout( function() {
        $('.checkbox2 > input').each( function () {
            $(this).trigger('click');
        });
    }, 100)
});


function isEditable(e) {
    var dataSource = $("#publishers_view").data("kendoGrid").dataSource;
    // If the id(ProductID) is null, then it is editable.
    return isEmpty(e.PublisherID);
}

function isEmpty(obj) {
    for (var key in obj) {
        if (obj.hasOwnProperty(key))
            return false;
    }
    return true;
}



function PublisherDropDownEditor(container, options) {

    $('<input required name="' + options.field + '"/>')
        .appendTo(container)
        .kendoDropDownList({
            autoBind: false,
            dataTextField: "PublisherID",
            dataValueField: "PublisherID",
            dataSource: {
                type: "jsonp",
                transport: {
                    read:  {
                        url: "/services/campaign_publishers.php?type=publisher_whitelisted&cid=" + campaignId + "&option=1",
                        dataType: "jsonp"
                    }
                }
            }
        });
}
