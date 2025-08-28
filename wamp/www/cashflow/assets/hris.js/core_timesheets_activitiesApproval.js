$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });
   	
   	// var ErrorTimer = setInterval(timerIncrement, 1000);
	// function timerIncrement(){
    //  	ErrorTimer++;
    //  	if(ErrorTimer == 2){
	//     	$('#dataloading').modal('hide');
	//     	$('#idErrorModal').modal('hide');
	//     	$('#idActivityApproved').modal('hide');
	// 		$('#idActivityDisapproved').modal('hide');
	// 		$('#idActivityCancel').modal('hide');
	//     }
   	// }

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');

	    }
   	}

   	getPendingActivities();

	function getPendingActivities(){
		
		$('#dataloading').modal('show');
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
	        data:{ 	master_key:"getPendingActivities", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#getPendingActivities').empty();
                $('#getPendingActivities').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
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
	    var idCompanyID 	= idActivitiesTem[4];
	    var idBranchID 		= idActivitiesTem[5];
	    var ntka_mtkaID 	= idActivitiesTem[6];
	    $('#idActivitiesID').html(idActivitiesID);
	    $('#idActEmpID').html(idActEmpID);
	    $('#idBranchID').html(idBranchID);
	    $('#idCompanyID').html(idCompanyID);
	    $('#ntka_mtkaID').html(ntka_mtkaID);

	    if(idActivitiesKey === "Approved"){

	    	$('#idActivityApprovedTitle').html("For Approval");
		    $.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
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
		        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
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
		        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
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
   		var ntka_mtkaID 	= $('#ntka_mtkaID').html();
   		var idActEmpID 		= $('#idActEmpID').html();
   		var idBranchID 		= $('#idBranchID').html();
   		var idCompanyID 	= $('#idCompanyID').html();
   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
	        data:{ 	master_key:"idActivityApprovedConfirmed", idActivitiesID:idActivitiesID, idActEmpID:idActEmpID, 
	        		idBranchID:idBranchID, idCompanyID:idCompanyID, ntka_mtkaID:ntka_mtkaID},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idActivityApproved').modal('hide');
                $('#loadingTitle').html(data);
                $('#dataloading').modal('show');
                ErrorTimer = 0;
                getPendingActivities();
                $('#idBranchID').html("0");
   				$('#idCompanyID').html("0");
	        }
	    });

   	});



   	$('#idActivityDisapprovedConfirmed').on('click', function(){

   		var idActivitiesID 			= $('#idActivitiesID').html();
   		var ntka_mtkaID 			= $('#ntka_mtkaID').html();
   		var idActEmpID 				= $('#idActEmpID').html();
   		var DSta_approvedParticular = $('#DSta_approvedParticular').val();
   		if(DSta_approvedParticular === ""){

   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;

   		}else{

		    $('#idActivityDisapprovedConfirmationTitle').html("Disapproval is Ready");
			$('#idActivityDisapprovedConfirmation').modal('show');

   		}

   	});


   	$('#idActivityDisapprovedConfirmationSave').on('click', function(){

   		var idActivitiesID 			= $('#idActivitiesID').html();
   		var ntka_mtkaID 			= $('#ntka_mtkaID').html();
   		var idActEmpID 				= $('#idActEmpID').html();
   		var DSta_approvedParticular = $('#DSta_approvedParticular').val();
   		if(DSta_approvedParticular === ""){

   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;

   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
		        data:{ 	master_key:"idActivityDisapprovedConfirmed", idActivitiesID:idActivitiesID, 
		        		DSta_approvedParticular:DSta_approvedParticular, idActEmpID:idActEmpID, 
		        		ntka_mtkaID:ntka_mtkaID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	$('#idActivityDisapprovedConfirmation').modal('hide');
		        	$('#idActivityDisapproved').modal('hide');
	                ErrorTimer = 0;
	                getPendingActivities();
		        }
		    });

   		}

   	});


   	$('#idActivityCancellationConfirmed').on('click', function(){

   		var idActivitiesID 			= $('#idActivitiesID').html();
   		var ntka_mtkaID 			= $('#ntka_mtkaID').html();
   		var idActEmpID 				= $('#idActEmpID').html();
   		var Cta_approvedParticular 	= $('#Cta_approvedParticular').val();
   		if(Cta_approvedParticular === ""){

   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;
   			
   		}else{

   			$('#idActivityCancelConfirmationTitle').html("Cancellation is Ready");
			$('#idActivityCancelConfirmation').modal('show');

   		}
	   		

   	});

   	$('#idActivityCancelConfirmationSave').on('click', function(){

   		var idActivitiesID 			= $('#idActivitiesID').html();
   		var ntka_mtkaID 			= $('#ntka_mtkaID').html();
   		var idActEmpID 				= $('#idActEmpID').html();
   		var Cta_approvedParticular 	= $('#Cta_approvedParticular').val();
   		if(Cta_approvedParticular === ""){

   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;
   			
   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
		        data:{ 	master_key:"idActivityCancellationConfirmed", idActivitiesID:idActivitiesID, 
		        		Cta_approvedParticular:Cta_approvedParticular, idActEmpID:idActEmpID, ntka_mtkaID:ntka_mtkaID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	$('#idActivityCancelConfirmation').modal('hide');
		        	$('#idActivityCancel').modal('hide');
	                ErrorTimer = 0;
	                getPendingActivities();
		        }
		    });

   		}
	   		

   	});



});