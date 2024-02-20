//change background color
$(document).ready(function () {
  var url1 = window.location.href;
  var geturl = url1.indexOf("wizard");
  
  if (url1 == 'https://platform.yeesshh.com/dashboard.php') {
    $('#account_over_view').addClass('active');
    $('#wizard').removeClass('active');
  } else if (geturl > 0) {
    $('#wizard').addClass('active');
    $('#account_over_view').removeClass('active');
  } else {
    $('#wizard').removeClass('active');
    $('#account_over_view').removeClass('active');
  }
});
$(document).ready(function () {
  setInterval(function () {
    if ($('#wizard').hasClass('active')) {
      $('#main-content').css("background-color", '#fff');
      $('body').addClass('whitebg');
    } else {
      $('#main-content').css("background-color", '#f3f3f4');
      $('body').removeClass('whitebg');
    }
  }, 500);
});
//add footer static to make footer fixed to static

  setInterval(function () {
    if ($(document).height() > $(window).height()) {
      $('.main-footer').addClass('footer-static');
    }else{
      $('.main-footer').removeClass('footer-static');
    }
  }, 500);

   

$(".other_tracking_sec").hide();
$(".other_tracking").click(function () {
  $(".other_tracking_sec").show();
});
$(".close").click(function () {
  $(".other_tracking_sec").hide();
});
$(".mainwizardpage div#left-menu a.threedots").click(function () {
  $(".mainwizardpage div#left-menu").toggleClass('showmenutext');
  $(".mainwizardpage #main-content").toggleClass('active');
});
$('#account_over_view').click(function () {
  $('.referal_data').hide();
  $('.leave_a_ticket').hide();
  $('#full_campaing_list').show();
  $('.back_button').hide();
  $('.profile').hide();
  $('.tracking').hide();
  $(this).addClass('active');
  $('#tracking').removeClass('active');
  $('#referal').removeClass('active');
  $('#leave_a_ticket').removeClass('active');
  $('#profile').removeClass('active');
  $('#page-container').removeClass('profile-active');

  if($('#isMyDSPField').val() == 0){
    window.location.href = 'https://platform.yeesshh.com/dashboard.php';
    return;
  }

  var url = window.location.href;
  if (url != 'https://platform.yeesshh.com/dashboard.php') {
    window.location.href = 'https://platform.yeesshh.com/dashboard.php'; //Will take you to Google.
  }
});
$('#wizard').click(function () {
  $('.referal_data').hide();
  $('.leave_a_ticket').hide();
  $('#full_campaing_list').show();
  $('.back_button').hide();
  $('.profile').hide();
  $('#leave_a_ticket').removeClass('active');
  $('.tracking').hide();
  $('#account_over_view').removeClass('active');
  $('#tracking').removeClass('active');
  $('#referal').removeClass('active');
  $('#account_over_view').removeClass('active');
  $('#profile').removeClass('active');
  $('#page-container').removeClass('profile-active');
  $('#referal').removeClass('active');

  $(this).addClass('active');
  var url = window.location.href;
  if (url != 'https://platform.yeesshh.com/wizard.php') {
    window.location.href = 'https://platform.yeesshh.com/wizard.php'; //Will take you to Google.
  }

});

$('.back_to_wizard').click(function () {
  $('#wizard').addClass('active');
  $('.referal_data').hide();
  $('.leave_a_ticket').hide();
  $('.full_campaing_list').show();
  $('.tracking').hide();
  $('.profile').hide();
  $('#referal').removeClass('active');
  $('#leave_a_ticket').removeClass('active');
  $('#profile').removeClass('active');
  $('#account_over_view').removeClass('active');
  $('#page-container').removeClass('profile-active');
  $('#tracking').removeClass('active');
  $('.back_button').hide();
  $('#main-content').css("background-color", '#fff !important');
      $('body').addClass('whitebg');
});

$('#tracking').click(function () {
  $('.referal_data').hide();
  $('.leave_a_ticket').hide();
  $('#full_campaing_list').hide();
  $('.back_button').show();
  $('.tracking').show();
  $('.profile').hide();
  $(this).addClass('active');
  $('#referal').removeClass('active');
  $('#leave_a_ticket').removeClass('active');
  $('#profile').removeClass('active');
  $('#account_over_view').removeClass('active');
  $('#wizard').removeClass('active');
  $('#page-container').removeClass('profile-active');

  $.ajax({
    url: 'tracking-setup.php',
    success: function (data) {

      data = $(data).find('.wizardrgttabcntn');
      $('.tracking').append().html(data);
      $('.wizardrgttabcntn').wrapAll("<div class='col-md-12' />");
    }
  });
});

$('#leave_a_ticket').click(function () {
  $('.referal_data').hide();
  $('.leave_a_ticket').show();
  $('#full_campaing_list').hide();
  $('.profile').hide();
  $('.back_button').show();
  $('.tracking').hide();
  $(this).addClass('active');
  $('#referal').removeClass('active');
  $('#tracking').removeClass('active');
  $('#profile').removeClass('active');
  $('#account_over_view').removeClass('active');
  $('#wizard').removeClass('active');
  setTimeout(() => {
    jQuery('body iframe#hs-form-iframe-0').attr('style','position: static; border: none; display: block; overflow: hidden; width: 100%; height: 100%;');
    jQuery('body iframe#hs-form-iframe-0').attr('height','100%');
    jQuery('body iframe#hs-form-iframe-0').contents().find('head').append('<link rel="stylesheet" type="text/css" href="/wizard-v2/additional_pages/css/ticketcustom.css"> <link rel="stylesheet" type="text/css" href="/wizard-v2/additional_pages/css/style-test-10102022.css"> <link rel="stylesheet" type="text/css" href="./wizard-v2/fonts/stylesheet.css"> <link rel="stylesheet" type="text/css" href="./wizard-v2/web-fonts/stylesheet.css"> ');
  }, 100);
});

$('#profile').click(function () {
  if ($('#profile').hasClass('active')) {
    return;
  }
  $('.profile').show();
  $('.leave_a_ticket').hide();
  $('#full_campaing_list').hide();
  $('.back_button').show();
  $('.referal_data').hide();
  $('.tracking').hide();
  $('#page-container').addClass('profile-active');
  $(this).addClass('active');
  $('#tracking').removeClass('active');
  $('#leave_a_ticket').removeClass('active');
  $('#referal').removeClass('active');
  $('#account_over_view').removeClass('active');
  $('#wizard').removeClass('active');
  $.ajax({
    url: 'account_profile.php',
    success: function (data) {
      // Important to not duplicate data
      $('.profile_data').remove();
      data = $(data).find('.profile_data');
      $('.row.profile').html(data);
      $('.profile_data').wrapAll("<div class='col-md-12' />");
    }
  });
});


$('#referal').click(function () {
  $('.referal_data').show();
  $('.leave_a_ticket').hide();
  $('#full_campaing_list').hide();
  $('.back_button').show();
  $('.profile').hide();
  $('.tracking').hide();
  $(this).addClass('active');
  $('#tracking').removeClass('active');
  $('#leave_a_ticket').removeClass('active');
  $('#profile').removeClass('active');
  $('#wizard').removeClass('active');
  $('#account_over_view').removeClass('active');

  $.ajax({
    url: 'referral.php',
    success: function (data) {
      data = $(data).find('.wizardrgttabcnt');
      $('.referal_data').append().html(data);
      $('.wizardrgttabcnt').wrapAll("<div class='col-md-12' />");
    }
  });

});

// Leave A Tiket Ajex 
$.ajax({
  url: 'leave-a-ticket.php',
  success: function (data) {
    data = $(data).find('.mainleavetckt');
    $('.leave_a_ticket').append().html(data);
    $('.mainleavetckt').wrapAll("<div class='col-md-12' />");

  }
});
$(document).on("click",".Change_profile_data",function(e) {
  var resP =  $(".profile_change_form").serialize();
  $.ajax({
    type: "POST",
    url: "account_profile.php",
    data:resP,
    success: function (data) {
      // console.log(data);
      data = $(data).find('#profile_error_message');
      $('#Show_profile_error_message').append().html(data);

    }

  });
  return false;
});


$(document).on("click",".submit_passowrd",function(e) {
  var resP =  $(".password_change_form").serialize();
  $.ajax({
    type: "POST",
    url: "account_profile.php",
    data:resP,
    success: function (data) {
      // console.log(data);
      data = $(data).find('#show_password_errors');
      $('#Show_profile_error_message2').append().html(data);
    }

  });
  return false;
});
