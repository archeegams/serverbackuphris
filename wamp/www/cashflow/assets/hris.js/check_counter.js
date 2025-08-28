$(document).ready(function(){

	var idleTime 		= 0;
	var idNotification 	= 0;

   	var idleInterval = setInterval(timerIncrement, 1000);
   	
   	function timerIncrement(){

     	idleTime++;
     	idNotification++;
     	console.log(idNotification);
     	if(idleTime == 720){
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/check_counter.php',
		        data:{ 	master_key:"getlogout" },
		        success: function(data) {
		            location.href = "../index.php";
		        }
		    });
	    }

	    // if(idNotification == 15){
	    // 	idNotification 	= 0;
	    // 	$.ajax({
		//         type: 	'POST',
		//         url: 	'../assets/hris.php/check_counter.php',
		//         data:{ 	master_key:"idNotification" },
		//         success: function(data) {
		//             // alert(data);
		//             if(data == 0){
		//             	$('#idNotificationUnread').html('0');
		//             	$('#idNotificationCounter').html('<span class="position-absolute topbar-badge'+
		//             		' fs-3xs translate-middle badge rounded-pill bg-danger"></span>');
		//             }else{
		//             	$('#idNotificationUnread').html(data);
		//             	$('#idNotificationCounter').html('<span class="position-absolute topbar-badge'+
		//             		' fs-3xs translate-middle badge rounded-pill bg-danger" >'+
		//             		'<span class="notification-badge" >'+data+'</span>'+
		//             		'<span class="visually-hidden">unread messages</span></span>');
		            	
		//             }
		//         }
		//     });

		//     $.ajax({
		//         type: 	'POST',
		//         url: 	'../assets/hris.php/check_counter.php',
		//         data:{ 	master_key:"idNotificationBtnApproval" },
		//         success: function(data) {
		//             // alert(data);
		//             if(data == 0){
		//             	$('#idNotificationUnreadApproval').html('0');
		//             	$('#idNotificationCounterApproval').html('<span class="position-absolute topbar-badge'+
		// 	            		' fs-3xs translate-middle badge rounded-pill bg-danger"></span>');
		//             }else{
		//             	$('#idNotificationUnreadApproval').html(data);
		//             	$('#idNotificationCounterApproval').html('<span class="position-absolute topbar-badge'+
		//             		' fs-3xs translate-middle badge rounded-pill bg-danger" >'+
		//             		'<span class="notification-badge" >'+data+'</span>'+
		//             		'<span class="visually-hidden">unread messages</span></span>');
		            	
		//             }
		//         }
		//     });


		//     $.ajax({
		//         type: 	'POST',
		//         url: 	'../assets/hris.php/check_counter.php',
		//         data:{ 	master_key:"idNotificationBtnPosting" },
		//         success: function(data) {
		//             // alert(data);
		//             if(data == 0){
		//             	$('#idNotificationUnreadPosting').html('0');
		//             	$('#idNotificationCounterPosting').html('<span class="position-absolute topbar-badge'+
		//             		' fs-3xs translate-middle badge rounded-pill bg-danger"></span>');
		//             }else{
		//             	$('#idNotificationUnreadPosting').html(data);
		//             	$('#idNotificationCounterPosting').html('<span class="position-absolute topbar-badge'+
		//             		' fs-3xs translate-middle badge rounded-pill bg-danger" >'+
		//             		'<span class="notification-badge" >'+data+'</span>'+
		//             		'<span class="visually-hidden">unread messages</span></span>');
		            	
		//             }
		//         }
		//     });

		//     $.ajax({
		//         type: 	'POST',
		//         url: 	'../assets/hris.php/check_counter.php',
		//         data:{ 	master_key:"idNotificationBtnRcancel" },
		//         success: function(data) {
		//             // alert(data);
		//             if(data == 0){
		//             	$('#idNotificationUnreadRcancel').html('0');
		//             	$('#idNotificationCounterRcancel').html('<span class="position-absolute topbar-badge'+
		//             		' fs-3xs translate-middle badge rounded-pill bg-danger"></span>');
		//             }else{
		//             	$('#idNotificationUnreadRcancel').html(data);
		//             	$('#idNotificationCounterRcancel').html('<span class="position-absolute topbar-badge'+
		//             		' fs-3xs translate-middle badge rounded-pill bg-danger" >'+
		//             		'<span class="notification-badge" >'+data+'</span>'+
		//             		'<span class="visually-hidden">unread messages</span></span>');
		            	
		//             }
		//         }
		//     });

		    
	    // }

   	}

   	$(this).mousemove(function(e){
      	idleTime = 0;
   	});

});