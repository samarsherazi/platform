<?php

$user_id = isset($user_details["id"]) ? $user_details["id"] : isset($q["id"]) ? $q['id'] : 0;

$arPlatformIds = [];
$query = "select platform_user_id, platform_name from user_platform_mapping where mydsp_user_id = " . $user_id;
$a = mysql_query($query);
while($row=mysql_fetch_array($a)){
    $arPlatformIds[$row['platform_name']] = $row['platform_user_id'];
}
$arPlatformIds['mydsp'] = $user_id;

?>
<div id="left-menu">
        <a href="JavaScript:void(0);" class="threedots">
            <svg enable-background="new 0 0 32 32" id="Glyph" version="1.1" viewBox="0 0 32 32" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path d="M13,16c0,1.654,1.346,3,3,3s3-1.346,3-3s-1.346-3-3-3S13,14.346,13,16z" id="XMLID_294_"></path><path d="M13,26c0,1.654,1.346,3,3,3s3-1.346,3-3s-1.346-3-3-3S13,24.346,13,26z" id="XMLID_295_"></path><path d="M13,6c0,1.654,1.346,3,3,3s3-1.346,3-3s-1.346-3-3-3S13,4.346,13,6z" id="XMLID_297_"></path></svg>
        </a>
        <div class="menu_midel">                    
            <ul>
                <li><a
                <?php if($isVipLink == 1): ?>
                    href="https://payments.yeesshh.com/PaymentProcessing/mydsp/Paypal/payment.php?adv_id=<?php echo $arPlatformIds['mydsp'] ?>&p=mydsp"
                <?php else: ?>
                    href="https://payments.yeesshh.com/PaymentProcessing/Paypal/payment.php?adv_id=<?php echo $arPlatformIds['my.yeesshh'] ?>"
                <?php endif ?>

                class="js-btn-tooltip" data-toggle="tooltip" data-placement="right" data-custom-class="tooltip-primary" title="Funds" target="paymentWindow">
                    <svg width="15" height="25" viewBox="0 0 15 25" fill="none" xmlns="https://www.w3.org/2000/svg">
                        <path d="M7.25 1V23.9167" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12.4583 5.1665H4.64583C3.6789 5.1665 2.75157 5.55062 2.06784 6.23434C1.38411 6.91807 1 7.8454 1 8.81234C1 9.77927 1.38411 10.7066 2.06784 11.3903C2.75157 12.0741 3.6789 12.4582 4.64583 12.4582H9.85417C10.8211 12.4582 11.7484 12.8423 12.4322 13.526C13.1159 14.2097 13.5 15.1371 13.5 16.104C13.5 17.0709 13.1159 17.9983 12.4322 18.682C11.7484 19.3657 10.8211 19.7498 9.85417 19.7498H1" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Funds</span>
                    </a>
                </li>
                <li id="account_over_view">
                    <a href="JavaScript:void(0);" class="js-btn-tooltip" data-toggle="tooltip" data-placement="right" data-custom-class="tooltip-primary" title="Account Overview">
                        <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="https://www.w3.org/2000/svg">
                            <path d="M16.6663 16.6668V13.5418M8.33301 16.6668V8.3335V16.6668ZM12.4997 16.6668V11.4585V16.6668Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3.125 21.25V3.75C3.125 3.58424 3.19085 3.42527 3.30806 3.30806C3.42527 3.19085 3.58424 3.125 3.75 3.125H21.25C21.4158 3.125 21.5747 3.19085 21.6919 3.30806C21.8092 3.42527 21.875 3.58424 21.875 3.75V21.25C21.875 21.4158 21.8092 21.5747 21.6919 21.6919C21.5747 21.8092 21.4158 21.875 21.25 21.875H3.75C3.58424 21.875 3.42527 21.8092 3.30806 21.6919C3.19085 21.5747 3.125 21.4158 3.125 21.25V21.25Z" stroke="black" stroke-width="1.5"/>
                        </svg>                                
                        <span>Account Overview</span>
                    </a>
                </li>
                <li id="tracking">
                    <a href="JavaScript:void(0);" class="js-btn-tooltip" data-toggle="tooltip" data-placement="right" data-custom-class="tooltip-primary" title="How To Set Up Tracking">
                    <svg width="27" height="21" viewBox="0 0 27 21" fill="none" xmlns="https://www.w3.org/2000/svg">
                        <path d="M1 10.0909C1 10.0909 5.54545 1 13.5 1C21.4545 1 26 10.0909 26 10.0909C26 10.0909 21.4545 19.1818 13.5 19.1818C5.54545 19.1818 1 10.0909 1 10.0909Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M13.4999 13.4998C15.3827 13.4998 16.909 11.9735 16.909 10.0907C16.909 8.20794 15.3827 6.68164 13.4999 6.68164C11.6171 6.68164 10.0908 8.20794 10.0908 10.0907C10.0908 11.9735 11.6171 13.4998 13.4999 13.4998Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>How To Set Up Tracking</span>
                    </a>
                </li>
                <li id="wizard">
                    <a href="JavaScript:void(0);" class="js-btn-tooltip" data-toggle="tooltip" data-placement="right" data-custom-class="tooltip-primary" title="New Campaign">
                    <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><defs><style>.cls-1{fill:none;stroke:#000;stroke-linecap:round;stroke-linejoin:round;stroke-width:2px;}</style></defs><title/><g id="plus"><line class="cls-1" x1="16" x2="16" y1="7" y2="25"/><line class="cls-1" x1="7" x2="25" y1="16" y2="16"/></g></svg>
                    <span>New Campaign</span>
                    </a>
                </li>
                <li id="leave_a_ticket">
                    <a href="JavaScript:void(0);" class="js-btn-tooltip" data-toggle="tooltip" data-placement="right" data-custom-class="tooltip-primary" title="Leave a Ticket">
                        <svg width="25" height="22" viewBox="0 0 25 22" fill="none" xmlns="https://www.w3.org/2000/svg">
                            <path d="M7.8125 12.5H7.03125C5.30518 12.5 3.90625 13.9014 3.90625 15.6309V18.7441C3.90625 20.4731 5.30518 21.875 7.03125 21.875H7.8125C8.67529 21.875 9.375 21.1738 9.375 20.3096V14.0654C9.375 13.2007 8.67529 12.5 7.8125 12.5ZM17.9688 12.5H17.1875C16.3247 12.5 15.625 13.2007 15.625 14.0654V20.3096C15.625 21.1738 16.3247 21.875 17.1875 21.875H17.9688C19.6948 21.875 21.0938 20.4731 21.0938 18.7441V15.6309C21.0938 13.9019 19.6948 12.5 17.9688 12.5ZM12.5 0C5.51318 0 0.223145 5.81689 0 12.5V17.9688C0 18.4004 0.349609 18.75 0.78125 18.75H1.5625C1.99414 18.75 2.34375 18.4004 2.34375 17.9688V12.5C2.34375 6.90088 6.90088 2.35352 12.5 2.35254C18.0991 2.35352 22.6562 6.90088 22.6562 12.5V17.9688C22.6562 18.4004 23.0059 18.75 23.4375 18.75H24.2188C24.6504 18.75 25 18.4004 25 17.9688V12.5C24.7769 5.81689 19.4868 0 12.5 0Z" fill="black"/>
                        </svg>
                        <span>Leave a Ticket</span>
                    </a>
                </li>
                <li id="profile" <?php echo isset($is_account_profile_page) && $is_account_profile_page ? 'class="active"' : ''; ?>><a href="JavaScript:void(0);" class="js-btn-tooltip" data-toggle="tooltip" data-placement="right" data-custom-class="tooltip-primary" title="Profile">
                    <svg width="19" height="21" viewBox="0 0 19 21" fill="none" xmlns="https://www.w3.org/2000/svg">
                        <path d="M17.6667 19.75V17.6667C17.6667 16.5616 17.2277 15.5018 16.4463 14.7204C15.6649 13.939 14.6051 13.5 13.5 13.5H5.16667C4.0616 13.5 3.00179 13.939 2.22039 14.7204C1.43899 15.5018 1 16.5616 1 17.6667V19.75" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9.33268 9.33333C11.6339 9.33333 13.4993 7.46785 13.4993 5.16667C13.4993 2.86548 11.6339 1 9.33268 1C7.0315 1 5.16602 2.86548 5.16602 5.16667C5.16602 7.46785 7.0315 9.33333 9.33268 9.33333Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Profile</span>
                    </a>
                </li>
                <li id="referal">
                    <a href="JavaScript:void(0);" class="js-btn-tooltip" data-toggle="tooltip" data-placement="right" data-custom-class="tooltip-primary" title="Referral Program">
                        <svg width="17" height="25" viewBox="0 0 17 25" fill="none" xmlns="https://www.w3.org/2000/svg">
                            <path d="M8.29167 15.5833C12.3187 15.5833 15.5833 12.3187 15.5833 8.29167C15.5833 4.26459 12.3187 1 8.29167 1C4.26459 1 1 4.26459 1 8.29167C1 12.3187 4.26459 15.5833 8.29167 15.5833Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4.3444 14.4269L3.08398 23.9165L8.29232 20.7915L13.5007 23.9165L12.2402 14.4165" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Referral Program</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    