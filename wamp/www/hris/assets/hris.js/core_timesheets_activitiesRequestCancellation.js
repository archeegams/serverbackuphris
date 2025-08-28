$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });
   	
   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');

	    }
   	}
   		
   	$('#dataloading').modal('show');

   	showlistofmasterfilependingactivities();

	function showlistofmasterfilependingactivities(){
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesRequestCancellation.php',
	        data:{ 	master_key:"showlistofmasterfilependingactivities", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofmasterfilependingactivities').empty();
                $('#showlistofmasterfilependingactivities').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

	$('#showlistofmasterfilependingactivities').on('click','a',function(){

	    var idActivities  		= $(this).attr('id');
	    var idActivitiesTem 	= idActivities.split("*+*+*");
	    var filingActivityKey 	= idActivitiesTem[0];
	    var filingActivityID 	= idActivitiesTem[1];
	    var idActivitiesRem 	= idActivitiesTem[2];
	    var filingEmpID 		= idActivitiesTem[3];
	    var idCompanyID 		= idActivitiesTem[4];
	    var idBranchID 			= idActivitiesTem[5];
	    var ntkarca_mtkaID 		= idActivitiesTem[6];
	    $('#filingActivityID').html(filingActivityID);
	    $('#filingEmpID').html(filingEmpID);
	    $('#idBranchID').html(idBranchID);
	    $('#idCompanyID').html(idCompanyID);
	    $('#ntkarca_mtkaID').html(ntkarca_mtkaID);

	    if(filingActivityKey === "Approved"){

	    	$('#modalapprovingactivitiesTitle').html("For Approval");
		    $.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesRequestCancellation.php',
		        data:{ 	master_key:"showapprovingactivitiesdetails", ntkarca_mtkaID:ntkarca_mtkaID, filingActivityID:filingActivityID, 
		        		filingEmpID:filingEmpID },
		        success: function(data) {
	                $('#listofmasterfileapprovedactivities').empty();
	                $('#listofmasterfileapprovedactivities').append(data);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
		    $('#modalapprovingactivities').modal('show');

	    }else if(filingActivityKey === "Disapproved"){

	    	$('#modaldisapprovingactivitiesTitle').html("For Disapproval");
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesRequestCancellation.php',
		        data:{ 	master_key:"showapprovingactivitiesdetails", ntkarca_mtkaID:ntkarca_mtkaID, filingActivityID:filingActivityID, 
		        		filingEmpID:filingEmpID },
		        success: function(data) {
	                $('#listofmasterfiledisapprovedactivities').empty();
	                $('#listofmasterfiledisapprovedactivities').append(data);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
		    $('#modaldisapprovingactivities').modal('show');

	    // }else if(filingActivityKey === "Cancel"){

	    // 	$('#idActivityCancelTitle').html("For Cancellation");
	    // 	$.ajax({
		//         type: 	'POST',
		//         url: 	'../assets/hris.php/core_timesheets_activitiesRequestCancellation.php',
		//         data:{ 	master_key:"showapprovingactivitiesdetails", ntkarca_mtkaID:ntkarca_mtkaID, 
		//         		filingActivityID:filingActivityID, filingEmpID:filingEmpID },
		//         success: function(data) {
		//         	// alert(data);
		//         	// console.log(data);
	    //             $('#idActivityCancellationActivities').empty();
	    //             $('#idActivityCancellationActivities').append(data);
	    //             $('[data-bs-toggle="tooltip"]').tooltip("hide");
		//         }
		//     });
		//     $('#idActivityCancel').modal('show');

	    }
	  
	});

	$('#modalapprovingactivitiesconfirmation').on('click', function(){

   		var filingActivityID 	= $('#filingActivityID').html();
   		var ntkarca_mtkaID 		= $('#ntkarca_mtkaID').html();
   		var filingEmpID 		= $('#filingEmpID').html();
   		var idBranchID 			= $('#idBranchID').html();
   		var idCompanyID 		= $('#idCompanyID').html();
   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesRequestCancellation.php',
	        data:{ 	master_key:"modalapprovingactivitiesconfirmation", filingActivityID:filingActivityID, filingEmpID:filingEmpID, 
	        		idBranchID:idBranchID, idCompanyID:idCompanyID, ntkarca_mtkaID:ntkarca_mtkaID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalapprovingactivities').modal('hide');
                $('#dataloadingTitle').html(data);
                $('#dataloading').modal('show');
                $('#idBranchID').html("0");
   				$('#idCompanyID').html("0");
                showlistofmasterfilependingactivities();
	        }
	    });

   	});


   	$('#modaldisapprovingactivitiesConfirmed').on('click', function(){

   		var filingActivityID 	= $('#filingActivityID').html();
   		var ntkarca_mtkaID 		= $('#ntkarca_mtkaID').html();
   		var filingEmpID 		= $('#filingEmpID').html();
   		var dapproveparticular 	= $('#dapproveparticular').val();
   		if(dapproveparticular === ""){
   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;
   		}else{
   			$('#modaldisapprovingactivitiesConfirmationTitle').html("Disapproval is Ready");
			$('#modaldisapprovingactivitiesConfirmation').modal('show');
   		}
	   		
   	});

   	$('#modaldisapprovingactivitiesConfirmationSave').on('click', function(){

   		var filingActivityID 	= $('#filingActivityID').html();
   		var ntkarca_mtkaID 		= $('#ntkarca_mtkaID').html();
   		var filingEmpID 		= $('#filingEmpID').html();
   		var dapproveparticular = $('#dapproveparticular').val();
   		if(dapproveparticular === ""){

   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;

   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesRequestCancellation.php',
		        data:{ 	master_key:"modaldisapprovingactivitiesConfirmationSave", filingActivityID:filingActivityID, 
		        		dapproveparticular:dapproveparticular, filingEmpID:filingEmpID, 
		        		ntkarca_mtkaID:ntkarca_mtkaID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#modaldisapprovingactivitiesConfirmation').modal('hide');
		        	$('#dataloadingTitle').html(data);
		        	$('#dataloading').modal('show');
		        	$('#modaldisapprovingactivities').modal('hide');
	                showlistofmasterfilependingactivities();
		        }
		    });

   		}
	   		

   	});

   	$('#idActivityCancellationConfirmed').on('click', function(){

   		var filingActivityID 			= $('#filingActivityID').html();
   		var ntkarca_mtkaID 			= $('#ntkarca_mtkaID').html();
   		var filingEmpID 				= $('#filingEmpID').html();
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

   		var filingActivityID 			= $('#filingActivityID').html();
   		var ntkarca_mtkaID 			= $('#ntkarca_mtkaID').html();
   		var filingEmpID 				= $('#filingEmpID').html();
   		var Cta_approvedParticular 	= $('#Cta_approvedParticular').val();
   		if(Cta_approvedParticular === ""){

   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;
   			
   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesRequestCancellation.php',
		        data:{ 	master_key:"idActivityCancellationConfirmed", filingActivityID:filingActivityID, 
		        		Cta_approvedParticular:Cta_approvedParticular, filingEmpID:filingEmpID, 
		        		ntkarca_mtkaID:ntkarca_mtkaID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#idActivityCancelConfirmation').modal('hide');
		        	$('#dataloadingTitle').html(data);
		        	$('#dataloading').modal('show');
		        	$('#idActivityCancel').modal('hide');
	                showlistofmasterfilependingactivities();
		        }
		    });

   		}
	   		

   	});



});