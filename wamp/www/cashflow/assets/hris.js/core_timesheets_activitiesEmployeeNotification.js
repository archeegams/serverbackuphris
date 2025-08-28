$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });
   	
   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');
	    	$('#idActivityApproved').modal('hide');
			$('#idActivityDisapproved').modal('hide');
			$('#idActivityCancel').modal('hide');
	    }
	    // console.log(ErrorTimer);
   	}

   	getPendingActivities();

	function getPendingActivities(){
		
		$('#dataloading').modal('show');
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesEmployeeNotification.php',
	        data:{ 	master_key:"getPendingActivities", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#getPendingActivities').empty();
                $('#getPendingActivities').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
                idNotification();
	        }
	    });

	}

	$('#getPendingActivities').on('click','a',function(){

	    var idActivities  	= $(this).attr('id');
	    var idActivitiesTem = idActivities.split("*+*+*");
	    var idActivitiesKey = idActivitiesTem[0];
	    var idActivitiesID 	= idActivitiesTem[1];
	    var idActivitiesRem = idActivitiesTem[2];
	    var idActEmpID 		= idActivitiesTem[3];
	    $('#idActivitiesID').html(idActivitiesID);
	    $('#idActEmpID').html(idActEmpID);

	    if(idActivitiesKey === "Approved"){

	    	$('#idActivityApprovedTitle').html("For Approval");
		    $.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesEmployeeNotification.php',
		        data:{ 	master_key:"getPendingActivitiesModal", idActivitiesKey:idActivitiesKey, 
		        		idActivitiesID:idActivitiesID, idActivitiesRem:idActivitiesRem },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#idActivityApprovedActivities').empty();
	                $('#idActivityApprovedActivities').append(data);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
		    $('#idActivityApproved').modal('show');

	    }else if(idActivitiesKey === "Disapproved"){

	    	$('#idActivityDisapprovedActivities').html("For Disapproval");
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesEmployeeNotification.php',
		        data:{ 	master_key:"getPendingActivitiesModal", idActivitiesKey:idActivitiesKey, 
		        		idActivitiesID:idActivitiesID, idActivitiesRem:idActivitiesRem },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#idActivityDisapprovedActivities').empty();
	                $('#idActivityDisapprovedActivities').append(data);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
		    $('#idActivityDisapproved').modal('show');

	    }else if(idActivitiesKey === "Cancel"){

	    	$('#idActivityCancelTitle').html("For Cancellation");
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesEmployeeNotification.php',
		        data:{ 	master_key:"getPendingActivitiesModal", idActivitiesKey:idActivitiesKey, 
		        		idActivitiesID:idActivitiesID, idActivitiesRem:idActivitiesRem },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#idActivityCancellationActivities').empty();
	                $('#idActivityCancellationActivities').append(data);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
		    $('#idActivityCancel').modal('show');

	    }
	  
	});

	$('#idActivityApprovedConfirmed').on('click', function(){

   		var idActivitiesID 	= $('#idActivitiesID').html();
   		var idActEmpID 		= $('#idActEmpID').html();
   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesEmployeeNotification.php',
	        data:{ 	master_key:"idActivityApprovedConfirmed", idActivitiesID:idActivitiesID, idActEmpID:idActEmpID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                $('#loadingTitle').html(data);
                $('#dataloading').modal('show');
                ErrorTimer = 0;
                getPendingActivities();
	        }
	    });

   	});

   	$('#idActivityDisapprovedConfirmed').on('click', function(){

   		var idActivitiesID 			= $('#idActivitiesID').html();
   		var idActEmpID 				= $('#idActEmpID').html();
   		var DSta_approvedParticular = $('#DSta_approvedParticular').val();
   		if(DSta_approvedParticular === ""){

   			alert("Data-Relation : Empty Reason not allowed!");

   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesEmployeeNotification.php',
		        data:{ 	master_key:"idActivityDisapprovedConfirmed", idActivitiesID:idActivitiesID, 
		        		DSta_approvedParticular:DSta_approvedParticular, idActEmpID:idActEmpID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#loadingTitle').html(data);
	                $('#dataloading').modal('show');
	                ErrorTimer = 0;
	                getPendingActivities();
		        }
		    });

   		}
	   		

   	});

   	$('#idActivityCancellationConfirmed').on('click', function(){

   		var idActivitiesID 			= $('#idActivitiesID').html();
   		var idActEmpID 				= $('#idActEmpID').html();
   		var Cta_approvedParticular 	= $('#Cta_approvedParticular').val();
   		if(Cta_approvedParticular === ""){

   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;
   			
   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesEmployeeNotification.php',
		        data:{ 	master_key:"idActivityCancellationConfirmed", idActivitiesID:idActivitiesID, 
		        		Cta_approvedParticular:Cta_approvedParticular, idActEmpID:idActEmpID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#loadingTitle').html(data);
	                ErrorTimer = 0;
	                getPendingActivities();
		        }
		    });

   		}
	   		

   	});



});