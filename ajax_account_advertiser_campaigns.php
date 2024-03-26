<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';
// User type check
$isVIP = 0;
if ($user_details["myDSP"] && $user_details['couponCategory']) {
    $isVIP = 1;
}

if(isset($_POST['action']) && $_POST['action'] == 'export_to_csv') {
    if (isset($_POST['filter'])) {
        $separator = ",";
        $inner_join_query = '';
        $status_val = '';
        $order_by = ' ORDER BY `campaigns`.`id` DESC';

        if ($_POST['filter']['campaigns_option'] == 'Active') {
            $status_val = " AND `campaigns`.`status`='Active'";
        } else if ($_POST['filter']['campaigns_option'] == 'All Campaigns') {
            $status_val = " AND `campaigns`.`status` != 'Denied'";
        } else {
            $status_val = "";
        }

        if(isset($_POST['filter']['sorting'])){
            if(isset($_POST['filter']['sorting']['asc'])){
                $order_by = " ORDER BY `campaigns`.`".return_db_column($_POST['filter']['sorting']['asc'])."` ASC";
            }elseif (isset($_POST['filter']['sorting']['desc'])) {
                $order_by = " ORDER BY `campaigns`.`".return_db_column($_POST['filter']['sorting']['desc'])."` DESC";
            }
        }

        $query = "SELECT `campaigns`.* FROM `campaigns`{$inner_join_query} WHERE `campaigns`.`username`='$username'{$status_val} $order_by;";
        $a = mysql_query($query);
        if($a){
            $result = array();
            $iterator = 0;
            while($row = mysql_fetch_assoc($a)){
                if(isset($_POST['filter']['ids'])){
                   if (array_key_exists($row['id'], $_POST['filter']['ids'])) {
                       $result[$iterator]['ID'] = $row[return_db_column('ID')];
                       $result[$iterator]['Status'] = $row[return_db_column('Status')];
                       foreach ($_POST['filter']['column_options'] as $key => $value) {
                           if($value == 'true'){
                               switch (true){
                                   case $key == 'campaign':
                                       $result[$iterator]['Campaign Name'] = '"'.str_replace('"','""',$row[return_db_column($key)]).'"';
                                       break;
                                   case $key == 'url':
                                       $result[$iterator]['URL'] = '"'.str_replace('"','""',$row[return_db_column($key)]).'"';
                                       break;
                                   case $key == 'bid':
                                       $result[$iterator]['Bid'] = '"$'. str_replace('"','""',number_format($row[return_db_column($key)], 2)).'"';
                                       break;
                                   case $key == 'viewtoday':
                                       $result[$iterator]['Views Today'] =  '"'.str_replace('"','""',number_format($row[return_db_column($key)])).'"';
                                       break;
                                   case $key == 'totalspent':
                                       $result[$iterator]['Total Spent'] =   '"'.str_replace('"','""',number_format($row[return_db_column($key)], 2)).'"';
                                       break;
                                   default:
                                       break;
                               }
                           }
                       }
                       $iterator++;
                   }
                }
                else {
                    $result[$iterator]['ID'] = $row[return_db_column('ID')];
                    $result[$iterator]['Status'] = $row[return_db_column('Status')];
                    foreach ($_POST['filter']['column_options'] as $key => $value) {
                        if ($value == 'true') {
                            switch (true) {
                                case $key == 'campaign':
                                    $result[$iterator]['Campaign Name'] = '"'.str_replace('"','""',$row[return_db_column($key)]).'"';
                                    break;
                                case $key == 'url':
                                    $result[$iterator]['URL'] = '"'.str_replace('"','""',$row[return_db_column($key)]).'"';
                                    break;
                                case $key == 'bid':
                                    $result[$iterator]['Bid'] = '"$' . str_replace('"','""',number_format($row[return_db_column($key)], 2)).'"';
                                    break;
                                case $key == 'viewtoday':
                                    $result[$iterator]['Views Today'] = '"'.str_replace('"','""',number_format($row[return_db_column($key)])).'"';
                                    break;
                                case $key == 'totalspent':
                                    $result[$iterator]['Total Spent'] = '"'.str_replace('"','""',number_format($row[return_db_column($key)], 2)).'"';
                                    break;
                                default:
                                    break;
                            }
                        }
                    }
                    $iterator++;
                }

            }
        }
        $csvContent = implode($separator, array_keys($result[0]))."\n";
        // Write data rows
        foreach ($result as $row) {
            $csvContent .= implode($separator, $row)."\n";
        }

        // Step 3: Send headers
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="advertiser-campaigns.csv"');

        // Step 4: Output CSV data
        echo $csvContent;
        exit;
    }
}

$arSelectedIds = [];
if (!empty($_GET['selectedid'])) {
    $selectedid = $_GET['selectedid'];
    $arIds = explode(',', $selectedid);
    // ** Simple Integer validation.
    foreach ($arIds as $k => $idItem) {
        $tmpId = ($idItem * 1);
        if ("$tmpId" != "$idItem") continue;
        $arSelectedIds[] = $idItem;
    }
}
if (!empty($_GET['campaignlist'])) {
    $campaignlist = $_GET['campaignlist'];
    if ($campaignlist == 'Active') {
        $status_val = " AND `campaigns`.`status`='Active'";
    } else if ($campaignlist == 'All Campaigns') {
        $status_val = " AND `campaigns`.`status` != 'Denied'";
    } else {
        $status_val = " AND `campaigns`.`status`!= 'Active'";
    }
}
$idListToUpdate = false;
$newStatus = false;
// ** Bulk Update
if (($_GET['ends']) != "Set Status") {
    $newStatus = $_GET['ends'];
    if (!empty($arSelectedIds)) {
        $idListToUpdate = implode("', '", $arSelectedIds);
    }
}
// ** Row Update. If it's defined, use it instead bulk update.
$onlyOneId = $_GET['onlyOneId'];
if (!$onlyOneId || $onlyOneId == 'undefined') $onlyOneId = 0;
$forceAction = $_GET['forceAction'];
if (!$forceAction || $forceAction == 'undefined') $forceAction = false;
if ($onlyOneId) {
    $idListToUpdate = $onlyOneId;
    $newStatus = $forceAction;
}
if ($idListToUpdate) {
    if ($newStatus == 'Active' && $user_details['money'] > 0) {
        $re = mysql_query("UPDATE `campaigns` SET `status`='Active', `synched` = '0' WHERE `id` in ('$idListToUpdate') and `status`='Paused' and `username` = '{$username}'");

        $query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_ACTIVE . " where id in ('{$idListToUpdate}') and `status`='Active' and `username` = '{$username}' and status_adv != " . _CAMPAIGN_STATUS_ACTIVE;
        mysql_query($query);
    } else if ($newStatus == 'Paused') {
        if ($user_details['money'] > 0) $re = mysql_query("UPDATE `campaigns` SET `status`='Paused', `synched` = '0' WHERE `id` in ('$idListToUpdate') and `status` in ('Active', 'Advertiser Budget Reached', 'Out of funds', 'No Funds') and `username` = '{$username}'");
        else $re = mysql_query("UPDATE `campaigns` SET `status`='Paused', `synched` = '0' WHERE `id` in ('$idListToUpdate') and `status` = 'Active' and `username` = '{$username}'");

        $query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_PAUSED . " where id in ('{$idListToUpdate}') and `status`='Paused' and `username` = '{$username}' and status_adv != " . _CAMPAIGN_STATUS_PAUSED;
        mysql_query($query);
    }
}

if ($isVIP && !empty($_GET['traffic_type'])) {
    $inner_join_query = " INNER JOIN `campaign_sub_categories` ON `campaign_sub_categories`.`campaign_id`=`campaigns`.`id` AND `campaign_sub_categories`.`sub_category_id`={$_GET['traffic_type']}";
} else {
    $inner_join_query = '';
}
$query = "SELECT `campaigns`.* FROM `campaigns`{$inner_join_query} WHERE `campaigns`.`username`='$username'{$status_val} ORDER BY `campaigns`.`id` DESC;";
//$a = mysql_query("SELECT * FROM `campaigns` WHERE `username`='$username' AND `status` != 'Pending' AND `status` != 'Denied' ORDER BY `id` DESC");
$a = mysql_query($query);
while ($row = mysql_fetch_array($a)) {
    if ($row["status"] == 'Pending') {
        $status = '<span class="badge">Pending</span>';
    }
    if ($row["status"] == 'Out of funds' && $row["daily_limit_cross"] == '0') {
        $status = '<span class="badge">Out of funds</span>';
    }
    if ($row["status"] == 'Out of funds' && $row["daily_limit_cross"] == '1') {
        $status = '<span class="badge bg-yellow">Daily Limit Reached</span>';
    }
    if ($row["status"] == 'Out of funds' && $row["advertiser_limit_cross"] == '1') {
        $status = '<span class="badge bg-yellow">Advertiser Limit Reached</span>';
    }
    if ($row["status"] == 'Campaign Budget Reached') {
        $status = '<span class="badge">Campaign Budget Reached</span>';
    }
    if ($row["status"] == 'Daily Impression Cap Reached') {
        $status = '<span class="badge bg-yellow">Daily Impression Cap Reached</span>';
    }
    if ($row["status"] == 'Daily Budget Cap Reached') {
        $status = '<span class="badge bg-yellow">Daily Budget Cap Reached</span>';
    }
    if ($row["status"] == 'Advertiser Budget Reached') {
        $status = '<span class="badge bg-yellow">Advertiser Budget Reached</span>';
    }
    if ($row["status"] == 'Active') {
        $status = '<span class="badge bg-green">Active</span>';
    }
    if ($row["status"] == 'Paused') {
        $status = '<span class="badge bg-orange">Paused</span>';
    }
    if ($row["status"] == 'Denied') {
        $status = '<span class="badge bg-red">Denied</span>';
    }
    $actions = '';
    if ($row["status"] == 'Active') {
        $actions = '1';
    }
    if ($row["status"] == 'Paused') {
        $actions = '2';
    }
    if ($row["status"] == 'Pending') {
        $actions = '3';
    }
    if ($row["status"] == 'Denied') {
        $actions = '4';
    }
    $checked = "";
    // check box if user has selected this city
    if ($actions == 1) {
        $checked = 'checked="checked" ';
    }
    $budget = number_format($row["budget"], 2);
    $campignBudgetCheck = number_format($row["campaign_budget"], 2);
    if (($budget == 0) && ($campignBudgetCheck == '0')) {
        $budgetval = "No limit";
    } else {
        $budgetval = '$' . $budget;
    }
    if ($row["id"] > 0) {
        $statusChecked = in_array($row['id'], $arSelectedIds) ? 'checked' : '';
        $rowClassStatus = ($statusChecked == 'checked') ? 'selected' : '';
        echo '<tr id ="idrow_' . $row["id"] . '" class="campaign-row ' . $rowClassStatus . '">
                <td class="checkbox_list_wrapper"><input type="checkbox" id="dmn" name="dmn" class="dm_checkbox_as not-event-yet"  value="' . $row["id"] . '|||' . $actions . '" data-id="' . $row["id"] . '" ' . $statusChecked . '></td>
                <td style="    text-align: center;" id="cmpid_' . $row["id"] . '">
                    <div class="actiontblbtns">
                        <a class="btn btn-sm btn-default js-btn-tooltip editbtn" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Edit" href="account_advertiser_edit_campaign.php?id=' . $row["id"] . '"><i class="fa fa-pencil fa-fw"></i></a>
                        <a  class="btn btn-sm btn-default b10 js-btn-tooltip copybtn" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Clone" cidattr=' . $row["id"] . ' href=""><i class="fa fa-copy fa-fw"></i></a>
                        <a  class="btn btn-sm btn-default viewbtn" href="account_advertiser_reports.php?&cid=' . $row["id"] . '&auto=ok"><i class="fa fa-bar-chart" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Stats" width="18px"></i></a> 
                        <a class="btn btn-sm btn-default js-btn-tooltip deletebtn delwithicon" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" id="' . $row["id"] . '" title="Delete"  href="action_campaign_delete.php?id=' . $row["id"] . '"><i style="color:#f14444;" class="fa fa-times fa-fw"></i></a>
                        ';
        echo '    
                    </div>
                </td>
                <td class="campainname_id">' . $row["id"] . '</td>';
        echo ' <td class="statuss" id = "' . $row["id"] . '" data-id="' . $row["id"] . '">';
        if ($row["status"] == "Active") {
            echo '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select status_change not-event-yet"><option  disabled selected  value="Active" >Active</option>';
            echo '<option value="Paused">Paused</option></select>';
        } else if ($row['status'] == 'Pending') {
            echo '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select">
                    <option disabled>Active</option>
                    <option disabled>Paused</option>';
            echo '<option disabled selected>Pending</option></select>';
        } elseif ($row["status"] == "Paused" && $row["previous_status"] != "Out of funds" && $row["previous_status"] != "Denied") {
            echo '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select status_change not-event-yet"><option value="Active">Active</option>';
            echo '<option  disabled selected >Paused</option></select>';
        } elseif ($row["status"] == "Out of funds" || $row["status"] == "Daily Budget Cap Reached" || $row["status"] == "Daily Impression Cap Reached" || $row["status"] == "Advertiser Budget Reached" || $row["status"] == "Campaign Budget Reached") {
            echo '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select status_change not-event-yet"><option disabled selected  >' . $row["status"] . '</option>';
            echo '<option value="Paused" >Paused</option></select>';
        } else {
            echo '<select id = "' . $row["id"] . '" class="pull-left enable_disable_select">
                    <option disabled>Active</option>';
            echo '<option disabled selected>Paused</option></select>';
            // echo $row["status"];
        }
        //echo $row["status"];
        echo '</td>
                <td class="campaign tblinputfld cmncamptitle"><div class="camptitle">' . $row["title"] . '</div><span>' . $row["title"] . '</span></td>
                <td class="url cmncampurl"><a href="' . htmlspecialchars_decode($row["url"], ENT_QUOTES) . '" target=_blank>' . htmlspecialchars_decode($row["url"], ENT_QUOTES) . '</a><span>' . htmlspecialchars_decode($row["url"], ENT_QUOTES) . '</span></td>
                <td class="bid tblinputfld">$' . number_format($row["cpm"], 2) . '</td>';
        // if (($budget == 0) && ($campignBudgetCheck == '0')){
        //     echo '<td class="budget tblinputfld" id="budgetval' . $row["id"] . '">No limit</td>';
        // }else{
        //     echo '<td class="budget tblinputfld" id="budgetval' . $row["id"] . '">$'.number_format($row["budget"],2).'</td>';
        // }
        // if($row["campaign_budget"] == '1'){                       
        //    echo '<td class="budget tblinputfld">$'.number_format($row["budget"],2).'</td>';
        // }else{
        //    echo '<td class="budget tblinputfld">No limit</td>';
        // } 
        echo '<td class="viewtoday">' . number_format($row["imp"]) . '</td>
                <td class="totalspent">$' . number_format($row["today_spent"], 2) . '</td>
               
                </tr>';
    }
}

function return_db_column($name)
{
    switch (true){
        case $name === 'ID' || $name === 'idd':
            return 'id';
        case $name === 'Status' || $name === 'Statuss':
            return 'status';
        case $name === 'campaign' || $name === 'CampaignNamee':
            return 'title';
        case $name === 'url' || $name === 'urll':
            return 'url';
        case $name === 'bid' || $name === 'Bidd':
            return "cpm";
        case $name === 'viewtoday' || $name === 'ViewsTodayy':
            return "imp"    ;
        case $name === 'totalspent' || $name === 'TotalSpentt':
            return "today_spent";
        default:
            return '';
    }
}
?>
<script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
<script src='plugins/fastclick/fastclick.min.js'></script>
<script src="dist/js/app.min.js" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script>
<script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
<script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
<script src="//cdn.datatables.net/plug-ins/1.10.24/dataRender/ellipsis.js" type="text/javascript"></script>
<script type="text/javascript" src="fnon.min.js"></script>
<script type="text/javascript">
    $('.view_columns_button_all').on('change', function () {
        if ($(this).prop('checked') == true) {
            $('.view_columns_button_inner_div_checkbox').prop('checked', true);
        } else {
            $('.view_columns_button_inner_div_checkbox').prop('checked', false);
        }
    });
</script>
<script type="text/javascript">
    $('.view_columns_button_inner_div_checkbox').on('change', function () {
        $('.view_columns_button_all').prop('checked', false);
    });
    $('.view_button_onclick').on('click', function () {
        var names = [];
        var i = 0;
        $('.view_columns_button_inner_div_checkbox').each(function () {
            if ($(this).prop('checked') == false) {
                var hidevalue = $(this).val();
                names[i] = hidevalue;
                i++;
                $('#websites').find('.' + hidevalue).hide();
            } else {
                var hidevalue = $(this).val();
                $('#websites').find('.' + hidevalue).show();
            }
        });
        localStorage.setItem("names", JSON.stringify(names));
    });
</script>
<script type="text/javascript">
    $(document).ready(function () {
        var storedNames = JSON.parse(localStorage.getItem("names"));
        if (storedNames != null) {
            for (var i = 0; i < storedNames.length; i++) {
                $('#websites').find('.' + storedNames[i]).hide();
                $('.view_columns_button_all').prop('checked', false);
                $('.view_columns_button_inner_div_checkbox').each(function () {
                    var val = $(this).val();
                    if (val == storedNames[i]) {
                        $(this).prop('checked', false);
                    }
                });
            }
        }
        $('.tree__toggleIcon').click(function () {
            $(this).parents('li').toggleClass('remove')
        });
        $(".b10").click(function (e) {
            let cid1 = $(this).attr('cidattr');
            if (cid1 != undefined && cid1 != null) {
                window.location = 'wizard.php?id=' + cid1 + '&platform=myDsp';
                e.preventDefault();
            }
        });
    });
</script>