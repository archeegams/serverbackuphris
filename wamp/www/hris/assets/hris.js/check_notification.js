$(document).ready(function(){

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	if(ErrorTimer == 2){
	    	$('#idNotificationModal').modal('hide');
	    }
   	}

	idNotification();

   	function idNotification(){

     	$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/check_notification.php',
	        data:{ 	master_key:"idNotification" },
	        success: function(data) {
	            // alert(data);
	            if(data == 0){
	            	$('#idNotificationUnread').html('0');
	            	$('#idNotificationCounter').html('<span class="position-absolute topbar-badge'+
		            		' fs-3xs translate-middle badge rounded-pill bg-danger"></span>');
	            }else{
	            	$('#idNotificationUnread').html(data);
	            	$('#idNotificationCounter').html('<span class="position-absolute topbar-badge'+
	            		' fs-3xs translate-middle badge rounded-pill bg-danger" >'+
	            		'<span class="notification-badge" >'+data+'</span>'+
	            		'<span class="visually-hidden">unread messages</span></span>');
	            	
	            }
	        }
	    });

	    $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/check_notification.php',
	        data:{ 	master_key:"idNotificationApproval" },
	        success: function(data) {
	            // alert(data);
	            if(data == 0){
	            	$('#idNotificationUnreadApproval').html('0');
	            	$('#idNotificationCounterApproval').html('<span class="position-absolute topbar-badge'+
		            		' fs-3xs translate-middle badge rounded-pill bg-danger"></span>');
	            }else{
	            	$('#idNotificationUnreadApproval').html(data);
	            	$('#idNotificationCounterApproval').html('<span class="position-absolute topbar-badge'+
	            		' fs-3xs translate-middle badge rounded-pill bg-danger" >'+
	            		'<span class="notification-badge" >'+data+'</span>'+
	            		'<span class="visually-hidden">unread messages</span></span>');
	            	
	            }
	        }
	    });

	    $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/check_notification.php',
	        data:{ 	master_key:"idNotificationPosting" },
	        success: function(data) {
	            // alert(data);
	            if(data == 0){
	            	$('#idNotificationUnreadPosting').html('0');
	            	$('#idNotificationCounterPosting').html('<span class="position-absolute topbar-badge'+
	            		' fs-3xs translate-middle badge rounded-pill bg-danger"></span>');
	            }else{
	            	$('#idNotificationUnreadPosting').html(data);
	            	$('#idNotificationCounterPosting').html('<span class="position-absolute topbar-badge'+
	            		' fs-3xs translate-middle badge rounded-pill bg-danger" >'+
	            		'<span class="notification-badge" >'+data+'</span>'+
	            		'<span class="visually-hidden">unread messages</span></span>');
	            	
	            }
	        }
	    });	

	    $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/check_notification.php',
	        data:{ 	master_key:"idNotificationRcancel" },
	        success: function(data) {
	            // alert(data);
	            if(data == 0){
	            	$('#idNotificationUnreadRcancel').html('0');
	            	$('#idNotificationCounterRcancel').html('<span class="position-absolute topbar-badge'+
	            		' fs-3xs translate-middle badge rounded-pill bg-danger"></span>');
	            }else{
	            	$('#idNotificationUnreadRcancel').html(data);
	            	$('#idNotificationCounterRcancel').html('<span class="position-absolute topbar-badge'+
	            		' fs-3xs translate-middle badge rounded-pill bg-danger" >'+
	            		'<span class="notification-badge" >'+data+'</span>'+
	            		'<span class="visually-hidden">unread messages</span></span>');
	            	
	            }
	        }
	    });	

	    $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/check_notification.php',
	        data:{ 	master_key:"idNotificationFARequestForm" },
	        success: function(data) {
	            // alert(data);
	            if(data == 0){
	            	$('#idNotificationUnreadFARequestForm').html('0');
	            	$('#idNotificationCounterFARequestForm').html('<span class="position-absolute topbar-badge'+
	            		' fs-3xs translate-middle badge rounded-pill bg-danger"></span>');
	            }else{
	            	$('#idNotificationUnreadFARequestForm').html(data);
	            	$('#idNotificationCounterFARequestForm').html('<span class="position-absolute topbar-badge'+
	            		' fs-3xs translate-middle badge rounded-pill bg-danger" >'+
	            		'<span class="notification-badge" >'+data+'</span>'+
	            		'<span class="visually-hidden">unread messages</span></span>');
	            	
	            }
	        }
	    });	

   	}

   	$('#idNotificationBtn').on('click',function(){

   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/check_notification.php',
	        data:{ 	master_key:"idNotificationBtn" },
	        success: function(data) {
	            // alert(data);
	            var idNotif = data.split("*+*+*");
	            if(idNotif[0] == 0){
	            	$('#idNotificationModal').modal('show');
	            	ErrorTimer = 0;
	            }else{
	            	var idNotificationUnread = $('#idNotificationUnread').html();
					window.open("timesheets_activitiesEmployeeNotification.php", "_self");
	            	
	            }
		            
	        }
	    });

	});

	$('#idNotificationBtnApproval').on('click',function(){

   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/check_notification.php',
	        data:{ 	master_key:"idNotificationBtnApproval" },
	        success: function(data) {
	            // alert(data);
	            var idNotif = data.split("*+*+*");
	            if(idNotif[0] == 0){
	            	$('#idNotificationModal').modal('show');
	            	ErrorTimer = 0;
	            }else{

	            	if(idNotif[1] === "employee" 
	            		|| idNotif[1] === "hrdiscipline"
	            			|| idNotif[1] === "hremployment"
	            				|| idNotif[1] === "hrhealthbenefits"
	            					|| idNotif[1] === "hridmaker"
	            						|| idNotif[1] === "hrrecruitment"
	            							|| idNotif[1] === "hrstaff"
	            								|| idNotif[1] === "hrtimekeeping"
	            									|| idNotif[1] === "hrtrainingdevs"
	            										|| idNotif[1] === "internalaccounting"
	            											|| idNotif[1] === "internalaudit"){

	            		// window.open("timesheets_activitiesEmployeeNotification.php", "_self");

	            	}else{

	            		var idNotificationUnread = $('#idNotificationUnread').html();
						window.open("timesheets_activitiesApproval.php", "_self");

	            	}

	            	// if(idNotif[1] === "employee" 
	            	// 		|| idNotif[1] === "hrtimekeeping"
	            	// 			|| idNotif[1] === "hrstaff"){

	            	// 	// window.open("timesheets_activitiesEmployeeNotification.php", "_self");

	            	// }else{

	            		

	            	// }
	            	
	            }
		            
	        }
	    });

	});

	$('#idNotificationBtnPosting').on('click',function(){

   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/check_notification.php',
	        data:{ 	master_key:"idNotificationBtnPosting" },
	        success: function(data) {
	            // alert(data);
	            var idNotif = data.split("*+*+*");
	            if(idNotif[0] == 0){

	            	$('#idNotificationModal').modal('show');
	            	ErrorTimer = 0;

	            }else{

	            	if(idNotif[1] === "hrtimekeeping" 
	            			|| idNotif[1] === "superadministrator" 
	            				|| idNotif[1] === "hrmanager"){

	            		var idNotificationUnreadPosting = $('#idNotificationUnreadPosting').html();
	            		window.open("timesheets_activitiesPosting.php", "_self");

	            	}
	            	
	            }
		            
	        }
	    });

	});


	$('#idNotificationBtnRcancel').on('click',function(){

   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/check_notification.php',
	        data:{ 	master_key:"idNotificationBtnRcancel" },
	        success: function(data) {
	            // alert(data);
	            var idNotif = data.split("*+*+*");
	            if(idNotif[0] == 0){

	            	$('#idNotificationModal').modal('show');
	            	ErrorTimer = 0;

	            }else{

	            	if(idNotif[1] === "employee" 
	            		|| idNotif[1] === "hrdiscipline"
	            			|| idNotif[1] === "hremployment"
	            				|| idNotif[1] === "hrhealthbenefits"
	            					|| idNotif[1] === "hridmaker"
	            						|| idNotif[1] === "hrrecruitment"
	            							|| idNotif[1] === "hrstaff"
	            								|| idNotif[1] === "hrtimekeeping"
	            									|| idNotif[1] === "hrtrainingdevs"
	            										|| idNotif[1] === "internalaccounting"
	            											|| idNotif[1] === "internalaudit"){

	            		// window.open("timesheets_activitiesEmployeeNotification.php", "_self");

	            	}else{

	            		var idNotificationUnreadRcancel = $('#idNotificationUnreadRcancel').html();
	            		window.open("timesheets_activitiesRequestCancellation.php", "_self");

	            	}

	            	
	            }
		            
	        }
	    });

	});

	$('#idNotificationBtnFARequestForm').on('click',function(){

   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/check_notification.php',
	        data:{ 	master_key:"idNotificationBtnFARequestForm" },
	        success: function(data) {
	            // alert(data);
	            var idNotif = data.split("*+*+*");
	            if(idNotif[0] == 0){

	            	$('#idNotificationModal').modal('show');
	            	ErrorTimer = 0;

	            }else{

	            	if(idNotif[1] === "budgetandassethead" 
	            		|| idNotif[1] === "superadministrator" 
	            			|| idNotif[1] === "boardofdirector"){

	            		var idNotificationUnreadFARequestForm = $('#idNotificationUnreadFARequestForm').html();
	            		window.open("budget_approvalofRequestForm.php", "_self");

	            	}
	            	
	            }
		            
	        }
	    });

	});


});