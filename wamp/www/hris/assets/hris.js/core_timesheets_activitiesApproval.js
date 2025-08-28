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

   	$('#dataloadingTitle').html("Please Wait!");
    $('#dataloading').modal('show');
   	showlistofmasterfilependingactivities();

	function showlistofmasterfilependingactivities(){
		
		// $('#dataloading').modal('show');
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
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

	    var arrtactivities  	= $(this).attr('id');
	    var arractivitiesinfo 	= arrtactivities.split("*+*+*");
	    var filingActivityKey 	= arractivitiesinfo[0];
	    var filingActivityID 	= arractivitiesinfo[1];
	    var factivityremark 	= arractivitiesinfo[2];
	    var filingEmpID 		= arractivitiesinfo[3];
	    var fcompanyID 			= arractivitiesinfo[4];
	    var fbranchID 			= arractivitiesinfo[5];
	    var ntka_mtkaID 		= arractivitiesinfo[6];
	    var periodStart 		= arractivitiesinfo[7];
	    var periodEnd 			= arractivitiesinfo[8];
	    var periodDate 			= arractivitiesinfo[9];
	    var periodAttlog 		= arractivitiesinfo[10];
	    $('#filingActivityID').html(filingActivityID);
	    $('#filingEmpID').html(filingEmpID);
	    $('#fcompanyID').html(fcompanyID);
	    $('#fbranchID').html(fbranchID);
	    $('#ntka_mtkaID').html(ntka_mtkaID);
	    $('#periodStart').html(periodStart);
	    $('#periodEnd').html(periodEnd);
	    $('#periodDate').html(periodDate);
	    $('#periodAttlog').html(periodAttlog);
	    
	    if(filingActivityKey === "Approved"){

	    	$('#modalapprovingactivitiesTitle').html("Approval of Activity");
	    	$('#approvereason').val("");
		    $.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
		        data:{ 	master_key:"showapprovingactivitiesdetails", filingActivityID:filingActivityID, ntka_mtkaID:ntka_mtkaID, 
		        		filingEmpID:filingEmpID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#listofmasterfileapprovedactivities').empty();
	                $('#listofmasterfileapprovedactivities').append(data);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
		    $('#modalapprovingactivities').modal('show');

	    }else if(filingActivityKey === "Disapproved"){

	    	$('#modaldisapprovingactivitiesTitle').html("Disapproval of Activity");
	    	$('#dapprovereason').val("");
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
		        data:{ 	master_key:"showapprovingactivitiesdetails", filingActivityID:filingActivityID, ntka_mtkaID:ntka_mtkaID, 
		        		filingEmpID:filingEmpID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#listofmasterfiledisapprovedactivities').empty();
	                $('#listofmasterfiledisapprovedactivities').append(data);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
		    $('#modaldisapprovingactivities').modal('show');

	    // }else if(filingActivityKey === "Cancel"){

	    // 	$('#showcancelledactivitiesmodalTitle').html("For Cancellation");
	    // 	$.ajax({
		//         type: 	'POST',
		//         url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
		//         data:{ 	master_key:"showapprovingactivitiesdetails", filingActivityKey:filingActivityKey, 
		//         		filingActivityID:filingActivityID, ntka_mtkaID:ntka_mtkaID },
		//         success: function(data) {
		//         	// alert(data);
		//         	// console.log(data);
	    //             $('#showcancelledactivitiesmodallationActivities').empty();
	    //             $('#showcancelledactivitiesmodallationActivities').append(data);
	    //             $('[data-bs-toggle="tooltip"]').tooltip("hide");
		//         }
		//     });
		//     $('#showcancelledactivitiesmodal').modal('show');

	    }
	  
	});

	$('#modalapprovingactivitiesConfirmation').on('click', function(){

   		var filingActivityID 	= $('#filingActivityID').html();
   		var ntka_mtkaID 	= $('#ntka_mtkaID').html();
   		var filingEmpID 	= $('#filingEmpID').html();
   		var fbranchID 		= $('#fbranchID').html();
   		var fcompanyID 		= $('#fcompanyID').html();
   		var idParticular 	= $('#approvereason').val();
   		var periodStart 	= $('#periodStart').html();
   		var periodEnd 		= $('#periodEnd').html();
   		var periodDate 		= $('#periodDate').html();
   		var periodAttlog 	= $('#periodAttlog').html();
   		
   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
	        data:{ 	master_key:"modalapprovingactivitiesConfirmation", filingActivityID:filingActivityID, filingEmpID:filingEmpID, 
	        		fbranchID:fbranchID, fcompanyID:fcompanyID, ntka_mtkaID:ntka_mtkaID, idParticular:idParticular, 
	        		periodStart:periodStart, periodEnd:periodEnd, periodDate:periodDate, periodAttlog:periodAttlog },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalapprovingactivities').modal('hide');
                $('#dataloadingTitle').html(data);
                $('#dataloading').modal('show');
                $('#fbranchID').html("0");
   				$('#fcompanyID').html("0");
                showlistofmasterfilependingactivities();
	        }
	    });

   	});



   	$('#modaldisapprovingactivitiesConfirmed').on('click', function(){

   		var filingActivityID 	= $('#filingActivityID').html();
   		var ntka_mtkaID 		= $('#ntka_mtkaID').html();
   		var filingEmpID 		= $('#filingEmpID').html();
   		var dapprovereason 		= $('#dapprovereason').val();
   		if(dapprovereason === ""){
   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;
   		}else{
		    $('#modaldisapprovingactivitiesConfirmationTitle').html("Disapproval of Activity is Ready");
			$('#modaldisapprovingactivitiesConfirmation').modal('show');
   		}

   	});


   	$('#modaldisapprovingactivitiesConfirmationSave').on('click', function(){

   		var filingActivityID 			= $('#filingActivityID').html();
   		var ntka_mtkaID 			= $('#ntka_mtkaID').html();
   		var filingEmpID 			= $('#filingEmpID').html();
   		var dapprovereason 	= $('#dapprovereason').val();
   		if(dapprovereason === ""){

   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;

   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
		        data:{ 	master_key:"modaldisapprovingactivitiesConfirmationSave", filingActivityID:filingActivityID, 
		        		dapprovereason:dapprovereason, filingEmpID:filingEmpID, 
		        		ntka_mtkaID:ntka_mtkaID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	$('#dataloadingTitle').html(data);
               		$('#dataloading').modal('show');
		        	$('#modaldisapprovingactivitiesConfirmation').modal('hide');
		        	$('#modaldisapprovingactivities').modal('hide');
	                showlistofmasterfilependingactivities();
		        }
		    });

   		}

   	});


   	// $('#showcancelledactivitiesmodallationConfirmed').on('click', function(){

   	// 	var filingActivityID 		= $('#filingActivityID').html();
   	// 	var ntka_mtkaID 		= $('#ntka_mtkaID').html();
   	// 	var filingEmpID 		= $('#filingEmpID').html();
   	// 	var cancelledparticular = $('#cancelledparticular').val();

   	// 	if(cancelledparticular === ""){

   	// 		$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	//     	$('#idErrorModal').modal('show');
	//     	ErrorTimer = 0;
   			
   	// 	}else{

   	// 		$('#showcancelledactivitiesmodalConfirmationTitle').html("Cancellation is Ready");
	// 		$('#showcancelledactivitiesmodalConfirmation').modal('show');

   	// 	}
	   		

   	// });

   	// $('#showcancelledactivitiesmodalConfirmationSave').on('click', function(){

   	// 	var filingActivityID 		= $('#filingActivityID').html();
   	// 	var ntka_mtkaID 		= $('#ntka_mtkaID').html();
   	// 	var filingEmpID 		= $('#filingEmpID').html();
   	// 	var cancelledparticular = $('#cancelledparticular').val();
   	// 	if(cancelledparticular === ""){

   	// 		$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	//     	$('#idErrorModal').modal('show');
	//     	ErrorTimer = 0;
   			
   	// 	}else{

   	// 		$.ajax({
	// 	        type: 	'POST',
	// 	        url: 	'../assets/hris.php/core_timesheets_activitiesApproval.php',
	// 	        data:{ 	master_key:"showcancelledactivitiesmodallationConfirmed", filingActivityID:filingActivityID, 
	// 	        		cancelledparticular:cancelledparticular, filingEmpID:filingEmpID, ntka_mtkaID:ntka_mtkaID },
	// 	        success: function(data) {
	// 	        	// alert(data);
	// 	        	// console.log(data);
	// 	        	$('#dataloadingTitle').html(data);
    //            		$('#dataloading').modal('show');
	// 	        	$('#showcancelledactivitiesmodalConfirmation').modal('hide');
	// 	        	$('#showcancelledactivitiesmodal').modal('hide');
	//                 showlistofmasterfilependingactivities();
	// 	        }
	// 	    });

   	// 	}

   	// });



});