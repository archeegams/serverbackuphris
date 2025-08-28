$(document).ready(function(){

	var ErrorTimer = setInterval(timerIncrement, 2000);
	function timerIncrement(){
     	ErrorTimer++;
     	idNotification();
   	}

   	function idNotification(){

     	$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/check_notification.php',
	        data:{ 	master_key:"idNotification" },
	        success: function(data) {
	        	// if()
	            // alert(data);
	            // if(data == 0){
	            // 	$('#idNotificationUnread').html('0');
	            // 	$('#idNotificationCounter').html('<span class="position-absolute topbar-badge'+
		        //     		' fs-3xs translate-middle badge rounded-pill bg-danger"></span>');
	            // }else{
	            // 	$('#idNotificationUnread').html(data);
	            // 	$('#idNotificationCounter').html('<span class="position-absolute topbar-badge'+
	            // 		' fs-3xs translate-middle badge rounded-pill bg-danger" >'+
	            // 		'<span class="notification-badge" >'+data+'</span>'+
	            // 		'<span class="visually-hidden">unread messages</span></span>');
	            	
	            // }
	        }
	    });


   	}


});