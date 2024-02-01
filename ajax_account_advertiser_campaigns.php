<?
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));

if($q["id"]=='') { header('location: logout.php'); die(); }
//if($p["id"]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
if($q["status"]=='Banned' || $q["status"]=='Deleted') { header('location: logout.php'); die(); }

?>
                 


            <?php 

            if(!empty($_GET['campaignlist']))
            {
                $campaignlist=$_GET['campaignlist'];
                if( $campaignlist == 'Active'){
                    $status_val=" AND `status`='Active'";
                }
               else if( $campaignlist == 'All Campaigns'){
                    $status_val=" AND `status` != 'Denied'";
                }
               else{
                    $status_val=" AND `status`!= 'Active'";
               }
            } 
            if(($_GET['ends'])!="Set Status")
            {   $ends=$_GET['ends'];
                if(!empty($_GET['selectedid']))
                {
                    $selectedid=$_GET['selectedid'];
                    $arIds = explode(',', $selectedid);
                    // ** Simple Integer validation.
                    foreach($arIds as $k=>$idItem) {
                        $tmpId = ($idItem * 1);
                        if("$tmpId" != "$idItem") unset($arIds[$k]);
                    }
                    $selectedid = implode("', '", $arIds);

                    if( $ends == 'Active' ) {
                        $re = mysql_query("UPDATE `campaigns` SET `status`='Active', `synched` = '0' WHERE `id` in ('$selectedid') and `status`='Paused'");
                    } else if( $ends == 'Paused' ) {
                        $re = mysql_query("UPDATE `campaigns` SET `status`='Paused', `synched` = '0' WHERE `id` in ('$selectedid') and `status`='Active'");
                    }
                }
                
            }
            //$a = mysql_query("SELECT * FROM `campaigns` WHERE `username`='$user' AND `status` != 'Pending' AND `status` != 'Denied' ORDER BY `id` DESC");
            $a = mysql_query("SELECT * FROM `campaigns` WHERE `username`='$user'$status_val ORDER BY `id` DESC");
            while($row=mysql_fetch_array($a)){
            
            if($row["status"]=='Pending') { $status='<span class="badge">Pending</span>'; }
            if($row["status"]=='Out of funds' && $row["daily_limit_cross"]=='0') { $status='<span class="badge">Out of funds</span>'; }
                        if($row["status"]=='Out of funds' && $row["daily_limit_cross"]=='1' ) { $status='<span class="badge bg-yellow">Daily Limit Reached</span>'; }
                        if($row["status"]=='Out of funds' && $row["advertiser_limit_cross"]=='1' ) { $status='<span class="badge bg-yellow">Advertiser Limit Reached</span>'; }

                        if($row["status"]=='Campaign Budget Reached' ) { $status='<span class="badge">Campaign Budget Reached</span>'; }
                        if($row["status"]=='Daily Impression Cap Reached'  ) { $status='<span class="badge bg-yellow">Daily Impression Cap Reached</span>'; }
                        if($row["status"]=='Daily Budget Cap Reached'  ) { $status='<span class="badge bg-yellow">Daily Budget Cap Reached</span>'; }
                        if($row["status"]=='Advertiser Budget Reached' ) { $status='<span class="badge bg-yellow">Advertiser Budget Reached</span>'; }
            if($row["status"]=='Active') { $status='<span class="badge bg-green">Active</span>'; }
            if($row["status"]=='Paused') { $status='<span class="badge bg-orange">Paused</span>'; }
            if($row["status"]=='Denied') { $status='<span class="badge bg-red">Denied</span>'; }
            
            $actions = '';
            if($row["status"]=='Active') { $actions='1'; }
            if($row["status"]=='Paused') { $actions='2'; }
            if($row["status"]=='Pending') { $actions='3'; }
            if($row["status"]=='Denied') { $actions='4'; }

            $checked = "";

            // check box if user has selected this city
            if ($actions == 1) {
                $checked = 'checked="checked" ';
            }

            $budget = number_format($row["budget"],2);

            $campignBudgetCheck  = number_format($row["campaign_budget"],2);
            
            if (($budget == 0) && ($campignBudgetCheck == '0')){
                $budgetval = "No limit";
            }else{
                $budgetval = '$'.$budget; 
            }

            if($row["id"]>0)
            {
                echo '<tr id ="idrow_' . $row["id"] . '">
                <td class="checkbox_list_wrapper"><input type="checkbox" id="dmn" name="dmn" class="dm_checkbox_as"  value="'.$row["id"].'|||'.$actions.'"></td>
                <td style="    text-align: center;" id="cmpid_'. $row["id"] .'">
                    <div class="actiontblbtns">
                        <a class="btn btn-sm btn-default js-btn-tooltip editbtn" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Edit" href="account_advertiser_edit_campaign.php?id='.$row["id"].'"><i class="fa fa-pencil fa-fw"></i></a>
                        <a  class="btn btn-sm btn-default b10 js-btn-tooltip copybtn" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Clone" cidattr='.$row["id"].' href=""><i class="fa fa-copy fa-fw"></i></a>

                        <a  class="btn btn-sm btn-default viewbtn" href="account_advertiser_reports.php?&cid='.$row["id"].'&auto=ok"><i class="fa fa-bar-chart" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Stats" width="18px"></i></a> 



                        <a class="btn btn-sm btn-default js-btn-tooltip deletebtn delwithicon" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" id="'.$row["id"].'" title="Delete"  href="action_campaign_delete.php?id='.$row["id"].'"><i style="color:#f14444;" class="fa fa-times fa-fw"></i></a>

                        ';

//  if($budgetval == 'No limit'){
//                         echo '<a id="b3idrow_' . $row["id"] . '" class="btn btn-sm btn-default disabled" name="adfunds" style="color: grey !important;
//     border-color: grey !important;"><i class="fa fa-plus fa-fw" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Add Funds" width="18px"></i></a>
//                     <a id="b4idrow_' . $row["id"] . '" class="btn btn-sm btn-default disabled" name="rtfunds"  style="color: grey !important;
//     border-color: grey !important;"><i class="fa fa-minus fa-fw" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Retract Funds" width="18px"></i></a>';
//                     } else {
//                         echo '<a id="b3idrow_' . $row["id"] . '" class="btn btn-sm btn-default" name="adfunds" style="color: #00a65a !important;
//     border-color: #00a65a !important;"><i class="fa fa-plus fa-fw" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Add Funds" width="18px"></i></a>
//                     <a id="b4idrow_' . $row["id"] . '" class="btn btn-sm btn-default" name="rtfunds"  style="color: #f39c12 !important;
//     border-color: #f39c12 !important;"><i class="fa fa-minus fa-fw" data-toggle="tooltip" data-placement="top" data-custom-class="tooltip-primary" title="Retract Funds" width="18px"></i></a>';

//                     }


                echo '    

                    </div>
                </td>
                <td class="campainname_id">'.$row["id"].'</td>'
        ;
        echo ' <td class="statuss" id = "'.$row["id"].'">';
        if($row["status"]=="Active"){

            echo '<select id = "'.$row["id"].'" class="pull-left enable_disable_select status_change"><option  disabled selected  value="Active" >Active</option>';
            echo '<option value="Paused">Paused</option></select>';

        } else if ($row['status'] == 'Pending') {
            echo '<select id = "'.$row["id"].'" class="pull-left enable_disable_select">
                    <option disabled>Active</option>
                    <option disabled>Paused</option>';
            echo '<option disabled selected>Pending</option></select>';
        }elseif($row["status"]=="Paused" && $row["previous_status"]!="Out of funds" && $row["previous_status"]!="Denied" ){
            echo '<select id = "'.$row["id"].'" class="pull-left enable_disable_select status_change"><option value="Active">Active</option>';
            echo '<option  disabled selected >Paused</option></select>';

        }elseif($row["status"]=="Out of funds" ||$row["status"]=="Daily Budget Cap Reached" ||$row["status"]=="Daily Impression Cap Reached" ||$row["status"]=="Advertiser Budget Reached" || $row["status"]=="Campaign Budget Reached"  ){
            echo '<select id = "'.$row["id"].'" class="pull-left enable_disable_select status_change"><option disabled selected  >'.$row["status"].'</option>';
            echo '<option value="Paused" >Paused</option></select>';

        }else{
            echo '<select id = "'.$row["id"].'" class="pull-left enable_disable_select">
                    <option disabled>Active</option>';
            echo '<option disabled selected>Paused</option></select>';
            // echo $row["status"];
        }
        //echo $row["status"];
        echo '</td>
                <td class="campaign tblinputfld cmncamptitle"><div class="camptitle">'.$row["title"].'</div><span>'.$row["title"].'</span></td>
                <td class="url cmncampurl"><a href="'.htmlspecialchars_decode($row["url"],ENT_QUOTES).'" target=_blank>'.htmlspecialchars_decode($row["url"],ENT_QUOTES).'</a><span>'.htmlspecialchars_decode($row["url"],ENT_QUOTES).'</span></td>
                <td class="bid tblinputfld">$'.number_format($row["cpm"],2).'</td>';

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
               
                 echo '<td class="viewtoday">'.number_format($row["imp"]).'</td>
                <td class="totalspent">$'.number_format($row["today_spent"],2).'</td>
               
                </tr>';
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
    <script>
        
        $(window).load(function(){
            $('.dm_checkbox_as').each(function(){
                this.checked = false;
                $( this ).attr( 'checked', false );
            });
        })
        $('.dm_checkbox_as').change(function() {


            var campain_id = [];
            var i = 0;

                    $("#websites tbody").find(".dm_checkbox_as").each(function(){
                        if ($(this).prop('checked')==true){ 
                            
                            var id = $(this).val();

                            var arr = id.split('|||');
                            
                            campain_id[i++] = arr[0];


                        }
                    });

                    $('#selected_id_val').attr("val",campain_id);

            $('.top_deletete_button_for_array').removeClass("disabled").prop("href","action_campaign_array_delete.php?id="+campain_id+"");
            
            $('.enable_disable_select_option').prop("disabled", false);

            // $('.enable_disable_select_option').on('change', function() {
                        
            //             var selectenabledisbale = $(this).find(":selected").val() ;

            //             if( selectenabledisbale == 'Yes'){
            //                 location.href = 'action_activate_array_campaign.php?id='+campain_id;
            //             }
            //             else{
            //                 location.href = 'action_pause_array_campaign.php?id='+campain_id;
            //             }
            //         });


            $('.total_number_row_selected').html(i);

            if(campain_id == ""){
                $('.top_deletete_button_for_array').addClass("disabled").prop("href","");
                $('#selected_id_val').attr("val","");
                $('#ends').parent().addClass('disabled');
                $('#ends').attr('disabled', true);
            } else {
                $('#ends').parent().removeClass('disabled');
                $('#ends').attr('disabled', false);
            }




        });
    </script>
    <script type="text/javascript">

$('.view_columns_button_all').on('change', function() {


    

    if ($(this).prop('checked')==true){ 
        
        $('.view_columns_button_inner_div_checkbox').prop( 'checked', true );
    }
    else{


        $('.view_columns_button_inner_div_checkbox').prop( 'checked', false );

    }


});
</script>



<script type="text/javascript">

$('.view_columns_button_inner_div_checkbox').on('change', function() {

    $('.view_columns_button_all').prop( 'checked', false );

});


$('.view_button_onclick').on('click', function() {

   var names = []; 

   var i = 0;
    
    $('.view_columns_button_inner_div_checkbox').each(function(){

           

        if ($(this).prop('checked')==false){ 

            var hidevalue = $(this).val();


            names[i] = hidevalue;

            i++;

            $('#websites').find('.'+hidevalue).hide();

        }
        else{
            var hidevalue = $(this).val();


                

                


            $('#websites').find('.'+hidevalue).show();

           

        }

        

    });
    
    localStorage.setItem("names", JSON.stringify(names));

});



</script>

<script type="text/javascript">


$( document ).ready(function() {
 
var storedNames = JSON.parse(localStorage.getItem("names"));



if(storedNames != null){
     for(var i=0;i<storedNames.length;i++){
  
      $('#websites').find('.'+storedNames[i]).hide();
      $('.view_columns_button_all').prop( 'checked', false );

      $('.view_columns_button_inner_div_checkbox').each(function(){

            var val = $(this).val();

            if( val == storedNames[i]){
                $(this).prop( 'checked', false );
            }


      });
    }

}

$('.tree__toggleIcon').click(function(){
    $(this).parents('li').toggleClass('remove')
});


$(".b10").click(function(e) {
            let cid1 = $(this).attr('cidattr');
            if (cid1 != undefined && cid1 != null) {
                    
                    window.location = 'wizard.php?id=' + cid1 + '&platform=myDsp' ;
                    e.preventDefault();

                }

});
});


</script>