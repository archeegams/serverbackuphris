$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	$('#dataloading').modal('show');

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	employmenttrainingparticipantsUpcoming();
   	employmenttrainingparticipantsHistory();

   	function employmenttrainingparticipantsUpcoming(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_trainingdev_programsEmployee.php',
	        data:{ 	master_key:"employmenttrainingparticipantsUpcoming", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#employmenttrainingparticipantsUpcoming').empty();
                $('#employmenttrainingparticipantsUpcoming').append(data);
	        }
	    });

	}

   	function employmenttrainingparticipantsHistory(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_trainingdev_programsEmployee.php',
	        data:{ 	master_key:"employmenttrainingparticipantsHistory", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#employmenttrainingparticipantsHistory').empty();
                $('#employmenttrainingparticipantsHistory').append(data);
                ErrorTimer = 0;
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}



























   	employmenttrainingdetails();
   	emptd_mtdID();
   	getEmployee();

   	

	function emptd_mtdID(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_trainingdev_programsEmployee.php',
	        data:{ 	master_key:"emptd_mtdID", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#emptd_mtdID').empty();
                $('#emptd_mtdID').append(data);
	        }
	    });

	}

	$('#employmenttrainingdetailsBtn').on('click',function(){

	   
	    $('#emptd_id').html('0');
	    $('#emptp_emptdID').html('0');
	    $('#emped_address').val('');
		$('#emptd_scope').val('');
		$('#emptd_speaker').val('');
		$('#emptd_address').val('');
		$('#mtd_particular').html('Training • Seminar Title');
		$('#employmenttrainingparticipants').empty();
		$('#employmenttrainingparticipants').append('<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" '+
											'data-simplebar-track="dark"><div><div class="card rounded-0 border-bottom border-top border-dashed">'+
											'<div class="card rounded-0 border-0 shadow-none mb-0"><div class="card-body">'+
											'<div class="text-center py-5"><i class="ph-magnifying-glass fs-1 text-primary"></i>'+
											'<h5 class="mt-2">" Uh oh, No Participant Found "</h5>'+
											'<p class="text-muted mb-0">We did not find any Participant for this Training and '+
											'Seminar Programs.</p></div></div></div></div></div></div>');
		$('#emptd_status').val('active');
	    $('#employmenttrainingdetailsTitle').html('New Employee Programs • Events');
	    $('#employmenttrainingdetailsModal').modal('show');
	   
	});

	$('#employmenttrainingdetailsSave').on('click',function(){

		var emptd_id 			= $('#emptd_id').html();
		var emptd_mtdID 		= $('#emptd_mtdID').children(":selected").attr("id");
		var emptd_mtdIDName 	= $('#emptd_mtdID').val();

		var pdTempStart 		= new Date($('#empws_periodStart').val());
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var empws_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 			= new Date($('#empws_periodEnd').val());
		var getmonthEnd 		= pdTempEnd.getMonth() + 1;
		var empws_periodEnd 	= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		var emptd_scope 		= $('#emptd_scope').val();
		var emptd_speaker 		= $('#emptd_speaker').val();
		var emptd_address 		= $('#emptd_address').val();
		var emptd_status 		= $('#emptd_status').val();
		
		if(emptd_mtdID == 0 || emptd_mtdID == null
				|| pdTempStart === ""
					|| pdTempEnd === ""
						|| emptd_scope === "" 
							|| emptd_speaker === ""
								|| emptd_address === "" 
									|| emptd_status === ""){ 

			$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#employmenttrainingdetailsModalConfirmationTitle').html(emptd_mtdIDName+" is Ready");
			$('#employmenttrainingdetailsModalConfirmation').modal('show');

		}

	});

	$('#employmenttrainingdetailsModalConfirmationEvent').on('click',function(){

		var emptd_id 			= $('#emptd_id').html();
		var emptd_mtdID 		= $('#emptd_mtdID').children(":selected").attr("id");

		var pdTempStart 		= new Date($('#empws_periodStart').val());
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var emptd_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 			= new Date($('#empws_periodEnd').val());
		var getmonthEnd 		= pdTempEnd.getMonth() + 1;
		var emptd_periodEnd 	= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		var emptd_scope 		= $('#emptd_scope').val();
		var emptd_speaker 		= $('#emptd_speaker').val();
		var emptd_address 		= $('#emptd_address').val();
		var emptd_status 		= $('#emptd_status').val();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_trainingdev_programsEmployee.php',
	        data:{ 	master_key:"employmenttrainingdetailsModalConfirmationEvent", emptd_id:emptd_id, emptd_mtdID:emptd_mtdID, 
	        		emptd_periodStart:emptd_periodStart, emptd_periodEnd:emptd_periodEnd, emptd_scope:emptd_scope, 
	        		emptd_speaker:emptd_speaker, emptd_address:emptd_address, emptd_status:emptd_status, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#employmenttrainingdetailsModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#employmenttrainingdetailsModal').modal('hide');
					employmenttrainingdetails();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#employmenttrainingdetailsModal').modal('hide');
					employmenttrainingdetails();

	        	}

	        }
	    });

	});

	$('#employmenttrainingdetails').on('click','button',function(){

	    var idTrainingDivTemp 	= $(this).attr('id');
	    var idTrainingDiv 		= idTrainingDivTemp.split("*+*+*");
	    var idEmpsKey 			= idTrainingDiv[0];
	    var emptd_id			= idTrainingDiv[1];
	    var emptd_mtdID			= idTrainingDiv[2];
	    var d_participant		= idTrainingDiv[3];

	    if(idEmpsKey === "remove"){

	    	if(d_participant == 0){

	    		$('#employmenttrainingdetailsModalConfirmationRemoveID').html(emptd_id);
			    $('#employmenttrainingdetailsModalConfirmationRemoveTitle').html('#'+emptd_id+' Deletion is Ready');
			    $('#employmenttrainingdetailsModalConfirmationRemove').modal('show');
	    		
	    	}else{

	    		$('#idErrorMessage').html("Sorry Can't Delete due to Data-Relation!");
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

	    	}
	    	
	    }else if(idEmpsKey === "edit"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_trainingdev_programsEmployee.php',
		        data:{ 	master_key:"employmenttrainingdetailsEdit", emptd_id:emptd_id, },
		        success: function(data) {
		        	// alert(data);
			        // console.log(data);
			        var idEducation = data.split("*+*+*");
			        $('#emptd_id').html(idEducation[0]);
			        $('#emptd_mtdID').val(idEducation[1]);
			        $('#emptd_scope').val(idEducation[2]);
			        $('#empws_periodStart').val(idEducation[3]);
			        $('#empws_periodEnd').val(idEducation[4]);
			        $('#emptd_speaker').val(idEducation[5]);
			        $('#emptd_address').val(idEducation[6]);
			        $('#emptd_status').val(idEducation[7]);

			        // document.getElementById("apptl_aremarkID").disabled = true;
		        }
		    });
	    	// $('#empr_id').html(idempr_id);
			$('#employmenttrainingdetailsTitle').html("Alter Employee Programs • Events #"+emptd_id);
			$('#employmenttrainingdetailsModal').modal('show');

	    }
	    
	});


	$('#employmenttrainingdetailsModalConfirmationRemoveEvent').on('click', function() {
		
		var emptd_id = $('#employmenttrainingdetailsModalConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_trainingdev_programsEmployee.php',
	        data:{ 	master_key:"employmenttrainingdetailsRemove", emptd_id:emptd_id  },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
	        	$('#employmenttrainingdetailsModalConfirmationRemove').modal('hide');
	        	employmenttrainingdetails();
	        }
	    });
		
	});


	$('#employmenttrainingdetails').on('click','a',function(){

	    var idTrainingDivTemp 	= $(this).attr('id');
	    var idTrainingDiv 		= idTrainingDivTemp.split("*+*+*");
	    var idEmpsKey 			= idTrainingDiv[0];
	    var emptd_id			= idTrainingDiv[1];
	    var programName			= idTrainingDiv[2];
	    var periodDate			= idTrainingDiv[3];

	    $('#emptp_emptdID').html(emptd_id);
	    $('#mtd_particular').html(programName+' ('+periodDate+')');
	    employmenttrainingparticipants();
	    
	});

	function employmenttrainingparticipants(){

		var emptp_emptdID = $('#emptp_emptdID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_trainingdev_programsEmployee.php',
	        data:{ 	master_key:"employmenttrainingparticipants", emptp_emptdID:emptp_emptdID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#employmenttrainingparticipants').empty();
                $('#employmenttrainingparticipants').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}


	$('#employmenttrainingdetailsParticipant').on('click',function(){

	    var emptp_emptdID = $('#emptp_emptdID').html();
	    if(emptp_emptdID == 0){

	    	$('#idErrorMessage').html("Data-Relation : Please select Programs & Development");
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

	    }else{

	    	$('#employeeParticipantModalTitle').html('New Employee Programs • Events');
	    	$('#idSearchEmployee').val('');
	    	$('#employeeParticipantModal').modal('show');
	    	getEmployee();
	    	// $('#idSearchEmployee').focus();

	    }
	    
	   
	});

	function getEmployee(){
		
		var idSearchEmployee = $('#idSearchEmployee').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_trainingdev_programsEmployee.php',
	        data:{ 	master_key:"getEmployee", idSearchEmployee:idSearchEmployee},
	        success: function(data) {
                if(data == 0){
					$('#EmpID').html('0');
				}else{
					$('#getEmployee').empty();
                	$('#getEmployee').append(data);
                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
				}

	        }
	    });

	}

	$('#idSearchEmployee').on('input', function() {

		getEmployee();

	});


	$('#getEmployee').on('click','a',function(){

	    var idEmployeeTemp 	= $(this).attr('id');
	    var idEmployee 		= idEmployeeTemp.split("*+*+*");
	    var idEmpsKey 		= idEmployee[0];
	    var Empid			= idEmployee[1];
	    var appID			= idEmployee[2];
	    var EmpName			= idEmployee[3];
	    var EmpImage		= idEmployee[4];

	    $('#employeeParticipantModalConfirmationID').html(appID);
	    $('#employeeParticipantModalConfirmationTitle').html(EmpName);
	    $('#idImagesource').html('<img src="'+EmpImage+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#employeeParticipantModalConfirmation').modal('show');
	    // alert(idEmployeeTemp);
	    
	});

	$('#employeeParticipantModalConfirmationEvent').on('click',function(){

		var emptp_appID 	= $('#employeeParticipantModalConfirmationID').html();
		var emptp_emptdID 	= $('#emptp_emptdID').html();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_trainingdev_programsEmployee.php',
	        data:{ 	master_key:"employeeParticipantModalConfirmationEvent", emptp_appID:emptp_appID, 
	        		emptp_emptdID:emptp_emptdID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#employeeParticipantModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					employmenttrainingparticipants();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate Participant not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	// }else if(data === "altered"){

	        	// 	$('#loadingTitle').html('Successfully Altered');
				// 	$('#dataloading').modal('show');
				// 	ErrorTimer = 0;
				// 	employmenttrainingparticipants();

	        	}

	        }
	    });

	});

	$('#employmenttrainingparticipants').on('click','button',function(){

	    var idEmployeeTemp 	= $(this).attr('id');
	    var idEmployee 		= idEmployeeTemp.split("*+*+*");
	    var idEmpsKey 		= idEmployee[0];
	    var emptp_id		= idEmployee[1];
	    var emptp_appID		= idEmployee[2];
	    var mtrainingdev	= idEmployee[3];
	    var EmpName			= idEmployee[4];
	    var EmpImage		= idEmployee[5];
	    var EmpRemark		= idEmployee[6];

	    if(idEmpsKey === "remove"){

	    	
	    	$('#employeeParticipantModalConfirmationRemoveTraining').html(mtrainingdev);
	    	$('#employeeParticipantModalConfirmationRemoveName').html(EmpName);
	    	$('#employeeParticipantModalConfirmationRemoveID').html(emptp_id);
	    	$('#idImagesourceRemove').html('<img src="'+EmpImage+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    	$('#employeeParticipantModalConfirmationRemove').modal('show');

	    }else if(idEmpsKey === "edit"){

	    	$('#employeeParticipantModalConfirmationEditTraining').html(mtrainingdev);
	    	$('#employeeParticipantModalConfirmationEditTitle').html('Remark : '+EmpRemark);
	    	$('#employeeParticipantModalConfirmationEditName').html(EmpName);
	    	$('#employeeParticipantModalConfirmationEditID').html(emptp_id);
	    	$('#emptp_remarks').val(EmpRemark);
	    	$('#idImagesourceEdit').html('<img src="'+EmpImage+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    	$('#employeeParticipantModalConfirmationEdit').modal('show');


	    }else if(idEmpsKey === "canel"){
 

	    }
	    // alert(idEmployeeTemp);
	    
	});

	$('#employeeParticipantModalConfirmationRemoveEvent').on('click',function(){

		var emptp_id 	= $('#employeeParticipantModalConfirmationRemoveID').html();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_trainingdev_programsEmployee.php',
	        data:{ 	master_key:"employeeParticipantModalConfirmationRemoveEvent", emptp_id:emptp_id },
	        success: function(data) {
	        	$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
	        	$('#employeeParticipantModalConfirmationRemove').modal('hide');
	        	employmenttrainingparticipants();
	        }
	    });

	});


});