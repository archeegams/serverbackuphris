$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#modalerrorhandler').modal('hide');
	    	$('#dataloading').modal('hide');
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	$('#dataloading').modal('show');
	getApplicant();
	apptl_aremarkID();
	app_schlID();
	app_schYear();
	app_atypeID();

	function getApplicant(){
		
		var idSearchApplicant = $('#idSearchApplicant').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"getApplicant", idSearchApplicant:idSearchApplicant},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#getApplicant').empty();
                $('#getApplicant').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function apptl_aremarkID(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"apptl_aremarkID", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#apptl_aremarkID').empty();
                $('#apptl_aremarkID').append(data);
	        }
	    });

	}

	$('#idSearchApplicant').on('input', function() {

		getApplicant();

	});

	$('#getApplicant').on('click','a',function(){

	    var idApplicantInfo = $(this).attr('id');
	    var idApplicant 	= idApplicantInfo.split("*+*+*");
	    var idKey 			= idApplicant[0];
	    var idAppID 		= idApplicant[1];
	    var idAppName 		= idApplicant[2];
	    var idAppDate 		= idApplicant[3];
	    var idAppPosition 	= idApplicant[4];
	    var idAppRemark 	= idApplicant[5];
	    var imagesource 	= idApplicant[6];
	    // var imagesource 	= idApplicant[9];
	    $('#idApplicantInfo').html(idApplicantInfo);
	    $('#tmpPosition').html(idAppPosition);
	    $('#idAppID').html(idAppID);
	    $('#idAppName').html('<h5>'+ idAppName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-info ms-1"></i></h5>');

	    $('#idAppPosition').html(idAppPosition+' • '+idAppRemark);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg '+
	    					'rounded-circle object-fit-cover border-0 img-thumbnail '+
	    					'user-profile-image">');

	    getTimeline();
	    getApplicantInfo();
	    getApplicant();
	  
	});


	function getApplicantInfo(){
		
		var idAppID = $('#idAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"getApplicantInfo", idAppID:idAppID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var getApplicantInfo 	= data.split("*+*+*");
	        	var idschl_particular 	= getApplicantInfo[0];
			    var idschd_particular 	= getApplicantInfo[1];
			    var idapp_schYear 		= getApplicantInfo[2];
			    var idapp_schName 		= getApplicantInfo[3];
			    var idapp_mobile 		= getApplicantInfo[4];
			    var idapp_about 		= getApplicantInfo[5];
			    var idapp_gender 		= getApplicantInfo[6];
			    var idatype_particular 	= getApplicantInfo[7];
			    var idcomp_name 		= getApplicantInfo[8];

			    $('#idapp_schYear').html('<p class="mb-0"><i class="bi bi-calendar '+
			    				'align-baseline me-1"></i> '+ idapp_schYear+'</p>');
			    $('#idschd_particular').html(idschd_particular);
			    $('#idapp_schName').html('<p class="mb-0"><i class="bi bi-buildings '+
			    				'align-baseline me-1"></i> ' +idapp_schName+'</p>');
			    $('#idapp_about').html(idapp_about);

			    $('#idapp_mobile').html('<p class="mb-0"><i class="bi bi-telephone-forward '+
			    				'align-baseline me-1"></i> ' +idapp_mobile+'</p>');

			    $('#idapp_gender').html('<p class="mb-0"><i class="bi bi-person-check '+
			    				'align-baseline me-1"></i> ' +idapp_gender+'</p>');

			    $('#idatype_particular').html('<p class="mb-0"><i class="bi bi-send-check '+
			    				'align-baseline me-1"></i> ' +idatype_particular+'</p>');

			    $('#idcomp_name').html('<p class="mb-0"><i class="bi bi-building '+
			    				'align-baseline me-1"></i> ' +idcomp_name+'</p>');

	        }
	    });

	}

	$('#getApplicant').on('click','button',function(){

	    var idApplicantInfo = $(this).attr('id');
	    var idApplicant 	= idApplicantInfo.split("*+*+*");
	    var idKey 			= idApplicant[0];
	    var idAppID 		= idApplicant[1];
	    var idAppName 		= idApplicant[2];
	    var idAppDate 		= idApplicant[3];
	    var idAppPosition 	= idApplicant[4];
	    var idAppRemark 	= idApplicant[5];
	    var imagesource 	= idApplicant[6];
	    var idAppHiredCount = idApplicant[7];
	    var idAppTLCount 	= idApplicant[8];
	   	
	   	if(idKey === "edit"){

	   		$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_recruitment_applicant.php',
		        data:{ 	master_key:"idConfirmationRemoveApplicantEdit", idAppID:idAppID },
		        success: function(data) {
		        	var idApplicantInfo = data.split("*+*+*");
		        	$('#app_id').html(idApplicantInfo[0]);
		        	$('#app_fname').val(idApplicantInfo[1]);
		        	$('#app_lname').val(idApplicantInfo[2]);
		        	$('#app_gender').val(idApplicantInfo[3]);
		        	$('#app_schlID').val(idApplicantInfo[14]);
		        	$('#app_schdID').html(idApplicantInfo[5]);
		        	$('#app_schYear').val(idApplicantInfo[6]);
		        	$('#idSearchAchievement').val(idApplicantInfo[15]);
		        	$('#app_schName').val(idApplicantInfo[7]);
		        	$('#cleave-phone').val(idApplicantInfo[8]);
		        	$('#app_appliedDate').val(idApplicantInfo[10]);
		        	$('#app_appliedFor').html(idApplicantInfo[9]);
		        	$('#idSearchPosition').val(idApplicantInfo[16]);
		        	$('#app_atypeID').val(idApplicantInfo[17]);
		        	$('#app_about').val(idApplicantInfo[11]);
		        }
		    });
			$('#idNewApplicantFormTitle').html('Applicant : '+idAppName);

	   	}else if(idKey === "remove"){

	   		if(idAppTLCount == 0){

	   			$('#idConfirmationRemoveApplicantTitle').html('Deletion is Ready');
	   			$('#idConfirmationRemoveApplicantName').html('Applicant : '+idAppName);
	   			$('#idConfirmationRemoveApplicantID').html(idAppID);
	   			$('#idConfirmationRemoveApplicant').modal('show');

	   		}else{

	   			$('#modalerrorhandlermessage').html("Error : Can't Remove due to Data-Relation");
	   			$('#modalerrorhandler').modal('show');
	   			ErrorTimer = 0;

	   		}

	   	}
	  
	});


	$('#idApplicantSaveUpdate').on('click', function(){

		var app_id 				= $('#app_id').html();
    	var app_fname 			= $('#app_fname').val();
    	var app_lname 			= $('#app_lname').val();
    	var app_gender 			= $('#app_gender').val();
    	var app_schlID 			= $('#app_schlID').children(":selected").attr("id");
    	var app_schdID 			= $('#app_schdID').html();
    	var app_schYear 		= $('#app_schYear').val();
    	var idSearchAchievement = $('#idSearchAchievement').val();
    	var app_schName 		= $('#app_schName').val();
    	var app_mobile 			= $('#cleave-phone').val();
    	var app_appliedDate 	= $('#app_appliedDate').val();
    	var app_appliedFor 		= $('#app_appliedFor').html();
    	var idSearchPosition 	= $('#idSearchPosition').val();
    	var app_atypeID 		= $('#app_atypeID').children(":selected").attr("id");
    	var app_about 			= $('#app_about').val();

    	if(app_fname === "" 
    		|| app_lname === "" 
    			|| app_gender === null 
    				|| app_schlID === null 
    					|| app_schYear === null 
    						|| idSearchAchievement === "" 
    							|| app_schName === "" 
    								|| app_mobile === ""
    									|| app_appliedDate === "" 
    										|| app_appliedFor == 0
    											|| idSearchPosition === "" 
    												|| app_atypeID === null 
    													|| app_about === ""){

    		$('#modalerrorhandlermessage').html("Error : Please complete the Details!");
   			$('#modalerrorhandler').modal('show');
   			ErrorTimer = 0;

    	}else{

    		$('#idConfirmationUpdateApplicantName').html('Applicant : '+app_fname+' '+app_lname);
			$('#idConfirmationUpdateApplicantTitle').html("Alteration is Ready");
			$('#idConfirmationUpdateApplicant').modal('show');

    	}

		

	});

	$('#idConfirmationUpdateApplicantEvent').on('click', function(){
		
		var app_id 				= $('#app_id').html();
    	var app_fname 			= $('#app_fname').val();
    	var app_lname 			= $('#app_lname').val();
    	var app_gender 			= $('#app_gender').val();
    	var app_schlID 			= $('#app_schlID').children(":selected").attr("id");
    	var app_schdID 			= $('#app_schdID').html();
    	var app_schYear 		= $('#app_schYear').val();
    	var idSearchAchievement = $('#idSearchAchievement').val();
    	var app_schName 		= $('#app_schName').val();
    	var app_mobile 			= $('#cleave-phone').val();
    	var app_appliedDate 	= $('#app_appliedDate').val();
    	var app_appliedFor 		= $('#app_appliedFor').html();
    	var idSearchPosition 	= $('#idSearchPosition').val();
    	var app_atypeID 		= $('#app_atypeID').children(":selected").attr("id");
    	var app_about 			= $('#app_about').val();
    	// alert(app_atypeID);
    	$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"idConfirmationUpdateApplicantEvent", app_id:app_id, 
	        		app_fname:app_fname, app_lname:app_lname, app_gender:app_gender, 
	        		app_schlID:app_schlID, app_schdID:app_schdID, app_schYear:app_schYear, 
	        		idSearchAchievement:idSearchAchievement, app_schName:app_schName, 
	        		app_mobile:app_mobile, app_appliedDate:app_appliedDate, 
	        		app_appliedFor:app_appliedFor, idSearchPosition:idSearchPosition, 
	        		app_atypeID:app_atypeID, app_about:app_about },
	        success: function(data) {
	        	// alert(data);
	        	if(data == 2){
	        		
	        		$('#modalerrorhandlermessage').html("Error : Applicant Already Registered!");
		   			$('#modalerrorhandler').modal('show');
		   			ErrorTimer = 0;

	        	}else{

	        		$('#idConfirmationUpdateApplicant').modal('hide');
	        		$('[data-bs-dismiss="offcanvas"]').click();
	        		$('#dataloadingTitle').html(data);
		        	$('#dataloading').modal('show');
	        		getApplicant();
	        		getTimeline();
	    			getApplicantInfo();
	        		ErrorTimer = 0;

	        	}
	        	
	        }
	    });

	});


	$('#idConfirmationRemoveApplicantEvent').on('click', function() {
		
		var idConfirmationRemoveApplicantID = $('#idConfirmationRemoveApplicantID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"idConfirmationRemoveApplicantEvent", 
	        		idConfirmationRemoveApplicantID:idConfirmationRemoveApplicantID  },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idConfirmationRemoveApplicantTitle').html(data);
	        	getApplicant();
	        	getTimeline();
	    		getApplicantInfo();
	        	$('#idConfirmationRemoveApplicant').modal('hide');
	        }
	    });
		
	});



	function getTimeline(){
		
		var idAppID 	= $('#idAppID').html();
		var tmpPosition = $('#tmpPosition').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"getTimeline", idAppID:idAppID, tmpPosition:tmpPosition },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#applicanttimeline').empty();
                $('#applicanttimeline').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}


	$('#idNewRemark').on('click', function() {
		
		var idAppID = $('#idAppID').html();
		$('#apptl_appIDTemp').val(idAppID);
		$('#apptl_particular').val('');
		$('#idSearchInterviewer').val('');
		$('#apptl_recommendBy').html('0');
		$('#apptl_id').html('0');
		$('#apptl_aremarkID').val('For Initial Interview');
		document.getElementById("apptl_aremarkID").disabled = false;
		if(idAppID == 0){

			$('#modalerrorhandlermessage').html("Data-Relation : Please select Applicant!");
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_recruitment_applicant.php',
		        data:{ 	master_key:"getApplicantEmployeeStatus", idAppID:idAppID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	if(data == 1 || data == 21){

		        		$('#modalerrorhandlermessage').html("Data-Relation : Applicant is Already Active!");
						$('#modalerrorhandler').modal('show');
						ErrorTimer = 0;

		        	}else{

		        		$('#apptl_id').html('0');
						$('#idActivityTitle').html("New Remark Posting");
						$('#idNewRemarkModal').modal('show');

		        	}
		        }
		    });

		}
		
	});


	function getInterviewer(){
		
		var idSearchInterviewer = $('#idSearchInterviewer').val();
		var x = document.getElementById("getInterviewerDiv");

		if(idSearchInterviewer === ""){

			$('#getInterviewer').empty();
			x.style.display = "none";
			$('#apptl_recommendBy').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_recruitment_applicant.php',
		        data:{ 	master_key:"getInterviewer", idSearchInterviewer:idSearchInterviewer},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getInterviewer').empty();
						x.style.display = "none";
						$('#apptl_recommendBy').html('0');
					}else{
						x.style.display = "block";
						$('#getInterviewer').empty();
	                	$('#getInterviewer').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchInterviewer').on('input', function() {

		getInterviewer();

	});


	$('#getInterviewer').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var idEmpStatus 	= idInterview[3];
	    var idEmpImage 		= idInterview[4];
	    $('#idSearchInterviewer').val(idEmpName);
	    $('#apptl_recommendBy').html(idEmpID);
	    var x = document.getElementById("getInterviewerDiv");
	    x.style.display = "none";
	   
	});


	$('#apptl_SaveUpdate').on('click', function() {
		
		var apptl_id 			= $('#apptl_id').html();
		var idAppID 			= $('#idAppID').html();
		var apptl_aremarkID 	= $('#apptl_aremarkID').children(":selected").attr("id");
		var apptl_interviewAt 	= $('#apptl_interviewAt').val();
		var apptl_particular 	= $('#apptl_particular').val();
		var apptl_recommendBy 	= $('#apptl_recommendBy').html();

		if(idAppID == 0 
			|| apptl_interviewAt === '' 
				|| apptl_particular === '' 
					|| apptl_recommendBy == 0 
						|| apptl_aremarkID === null){

			$('#modalerrorhandlermessage').html("Data-Relation : please complete the requirements");
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idConfirmation').modal('show');

		}

	});

	$('#idConfirmationEvent').on('click', function() {
		
		var apptl_id 			= $('#apptl_id').html();
		var empd_id 			= $('#empd_id').html();
		var idAppID 			= $('#idAppID').html();
		var apptl_aremarkID 	= $('#apptl_aremarkID').children(":selected").attr("id");
		var apptl_aremarkIDName = $('#apptl_aremarkID').val();
		// var apptl_interviewAt 	= $('#apptl_interviewAt').val();
		var pdTemp 				= new Date($('#apptl_interviewAt').val());
		var getMonthaddday 		= pdTemp.getMonth() + 1;
		var apptl_interviewAt 	= pdTemp.getFullYear()+'-'+getMonthaddday+'-'+pdTemp.getDate();
		var apptl_particular 	= $('#apptl_particular').val();
		var apptl_recommendBy 	= $('#apptl_recommendBy').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"idConfirmationEvent", apptl_id:apptl_id, idAppID:idAppID, 
	        		apptl_interviewAt:apptl_interviewAt, apptl_particular:apptl_particular, 
	        		apptl_recommendBy:apptl_recommendBy, apptl_aremarkID:apptl_aremarkID, 
	        		apptl_aremarkIDName:apptl_aremarkIDName, empd_id:empd_id },
	        success: function(data) {
	        	// alert(data);
		        console.log(data);
		        if(data == 1){
		        	
		        	$('#idNewRemarkModal').modal('hide');
		        	$('#idConfirmation').modal('hide');
		        	$('#dataloadingTitle').html("Successfully Transmitted!");
		        	$('#dataloading').modal('show');
		        	ErrorTimer = 0;
		        	getTimeline();
	    			getApplicantInfo();
	    			getApplicant();

		        }else if(data == 2){

		        	$('#idNewRemarkModal').modal('hide');
		        	$('#idConfirmation').modal('hide');
		        	$('#dataloadingTitle').html("Successfully Altered!");
		        	$('#dataloading').modal('show');
		        	ErrorTimer = 0;
		        	getTimeline();
	    			getApplicantInfo();
	    			getApplicant();

		        }else{

		        	$('#modalerrorhandlermessage').html(data);
		        	$('#modalerrorhandler').modal('show');
		        	$('#idConfirmation').modal('hide');
		        	ErrorTimer = 0;

		        }
       			
	        }
	    });

	});


	$('#applicanttimeline').on('click','a',function(){

	    var applicanttimeline = $(this).attr('id');
	    var apptimeline = applicanttimeline.split("*+*+*");
	    var idKey 		= apptimeline[0];
	    var idapptl_id 	= apptimeline[1];
	    var empd_id 	= apptimeline[2];

	    if(idKey === "edit"){

	    	// if(empd_id == 0){

	    		$('#apptl_id').html(idapptl_id);
	    		$('#empd_id').html(empd_id);
		    	$('#idActivityTitle').html("Alteration Remark Posting");
		    	var apptl_aremarkID 	= "";
			    var apptl_interviewAt 	= "";
		    	$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_recruitment_applicant.php',
			        data:{ 	master_key:"applicanttimelineAlterInformation", idapptl_id:idapptl_id, },
			        success: function(data) {
			        	// alert(data);
				        // console.log(data);
				        var idRemarkInformation = data.split("*+*+*");
				        $('#apptl_appIDTemp').val(idRemarkInformation[0]);
				        $('#apptl_interviewAt').val(idRemarkInformation[1]);
				        $('#apptl_aremarkID').val(idRemarkInformation[2]);
				        $('#apptl_particular').val(idRemarkInformation[3]);
				        $('#apptl_recommendBy').html(idRemarkInformation[4]);
				        $('#idSearchInterviewer').val(idRemarkInformation[5]);
				        document.getElementById("apptl_aremarkID").disabled = true;

				        $('#idConfirmationTitle').html('Application Details, '+idRemarkInformation[2]+' this coming '+idRemarkInformation[1]);
		    			$('#idNewRemarkModal').modal('show');
				        
			        }
			    });

			    

	    	// }else{

	    	// 	$('#modalerrorhandlermessage').html("Data-Relation : Sorry can't Alter Already Hired!");
	        // 	$('#modalerrorhandler').modal('show');
	        // 	ErrorTimer = 0;

	    	// }

	    }else if(idKey === "remove"){

	    	if(empd_id == 0){

	    		$('#idConfirmationRemoveTitle').html('Deletion is Ready');
		    	$('#idConfirmationRemoveID').html(idapptl_id);
		    	$('#idConfirmationRemove').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html("Data-Relation : Sorry can't Delete Already Hired!");
	        	$('#modalerrorhandler').modal('show');
	        	ErrorTimer = 0;

	    	}
	    	
	    }
	   
	});

	$('#idConfirmationRemoveEvent').on('click', function() {
		
		var apptl_id = $('#idConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"idConfirmationRemoveEvent", apptl_id:apptl_id, },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#idConfirmationRemove').modal('hide');
		        $('#dataloading').modal('show');
		        $('#dataloadingTitle').html(data);
		        ErrorTimer = 0;
		        getTimeline();
	    		getApplicantInfo();
       			getApplicant();
	        }
	    });

	});


	$('#applicanttimeline').on('click','button',function(){

	    var applicanttimeline 	= $(this).attr('id');
	    var apptimeline 		= applicanttimeline.split("*+*+*");
	    var idKey 				= apptimeline[0];
	    var AppID 				= apptimeline[1];
	    var tlAppID 			= apptimeline[2];
	    var empd_id 			= apptimeline[3];
	    var emps_id 			= apptimeline[4];
	    var empd_Title			= apptimeline[5];
	    var alterdate			= apptimeline[6];
	    var mpos_id				= apptimeline[7];
	    var mpos_particular 	= apptimeline[8];
	    var designationcnt 		= apptimeline[9];
	    var EmpID 				= apptimeline[10];


	    var x 					= document.getElementById("collgHiredPosition");
	    x.style.display 		= "none";

	    if(idKey === "workstatus"){

	    	if(designationcnt == 0){

	    		// if(empd_apptlID == 0 || me_empdID == 0){

		    		$('#empd_apptlID').html(tlAppID);
		    		$('#empd_appID').html(AppID);
		    		$('#HiredEmpID').html(EmpID);
		    		$('#empd_appIDTemp').val(AppID);
			    	$('#idNewWorkStatusTitle').html("Employee Work Status Information");
			    	// $('#empd_mposID').html(idmposID);
			    	$('#empd_effectiveDate').val(alterdate);
			    	$('#empd_remark').html(empd_Title);
			    	// $('#idPosType').html(idmposType);
			    	// if(idmposType != ""){
			    	// 	empd_mdepID();
			    	// }else{
			    	// 	$('#empd_mdepID').val("Select Your Department");
			    	// }
				    empd_companyID();
			    	$('#idNewWorkStatusModal').modal('show');

			    // }else{

		    		// $('#modalerrorhandlermessage').html("Data-Relation : Sorry can't Alter Already "+ empd_Title + "!");
		        	// $('#modalerrorhandler').modal('show');
		        	// ErrorTimer = 0;

		    	// }

	    	}else{

	    		$('#modalerrorhandlermessage').html("Data-Relation : Sorry can't Alter Already "+ empd_Title + "!");
	        	$('#modalerrorhandler').modal('show');
	        	ErrorTimer = 0;

	    	}
		    	

	    }
	   
	});


	function getHiredPosition(){
		
		var idSearchHiredPosition = $('#idSearchHiredPosition').val();
		var x 		= document.getElementById("getHiredPositionDiv");
		var comp_id = $('#empd_companyID').children(":selected").attr("id");

		if(idSearchHiredPosition === ""){

			$('#getHiredPosition').empty();
			x.style.display = "none";
			$('#empd_mposID').html('0');

		}else{

			$('#empd_mposID').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_recruitment_applicant.php',
		        data:{ 	master_key:"getHiredPosition", idSearchHiredPosition:idSearchHiredPosition, comp_id:comp_id },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getHiredPosition').empty();
						x.style.display = "none";
						$('#empd_mposID').html('0');
					}else{
						x.style.display = "block";
						$('#getHiredPosition').empty();
	                	$('#getHiredPosition').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchHiredPosition').on('input', function() {

		getHiredPosition();

	});


	$('#getHiredPosition').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idEmpID 		= idPosition[1];
	    var idPosParticular = idPosition[2];
	    var idUserPrivilege	= idPosition[3];
	    $('#idSearchHiredPosition').val(idPosParticular);
	    $('#empd_mposID').html(idEmpID);
	    $('#idUserPrivilege').html(idUserPrivilege);
	    // $('#idPosType').html(idPosType);
	    var x = document.getElementById("getHiredPositionDiv");
	    x.style.display = "none";
	    empd_mdepID();
	    // if(idPosType === "Support Group"){
	    // 	empd_mdepID();
	    // 	var departmentDiv = document.getElementById("getDepartmentDiv");
	    // 	departmentDiv.style.display = "block";
	    // }else{
	    // 	$('#empd_mdepID').val("Select Your Department");
	    // 	var departmentDiv = document.getElementById("getDepartmentDiv");
	    // 	departmentDiv.style.display = "none";
	    // }

	});

	function empd_mdepID(){
		// var idPosType = $('#idPosType').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"empd_mdepID" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#empd_mdepID').empty();
                $('#empd_mdepID').append(data);
	        }
	    });

	}

	function empd_companyID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"empd_companyID", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#empd_companyID').empty();
                $('#empd_companyID').append(data);
                empd_mdepID();
	        }
	    });

	}

	$('#empd_companyID').change(function(){

		var x = document.getElementById("collgHiredPosition");
		var comp_id = $(this).children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"empd_branchID", comp_id:comp_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#empd_branchID').empty();
                $('#empd_branchID').append(data);
	        }
	    });

	    if(comp_id == 0){
	    	x.style.display = "none";
	    }else{
	    	x.style.display = "block";
	    }

	});


	function getreportedTo(){
		
		var idSearchreportedTo = $('#idSearchreportedTo').val();
		var x = document.getElementById("getreportedToDiv");

		if(idSearchreportedTo === ""){

			$('#getreportedTo').empty();
			x.style.display = "none";
			$('#empd_reportedTo').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_recruitment_applicant.php',
		        data:{ 	master_key:"getreportedTo", idSearchreportedTo:idSearchreportedTo},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getreportedTo').empty();
						x.style.display = "none";
						$('#empd_reportedTo').html('0');
					}else{
						x.style.display = "block";
						$('#getreportedTo').empty();
	                	$('#getreportedTo').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchreportedTo').on('input', function() {

		getreportedTo();

	});


	$('#getreportedTo').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var idEmpStatus 	= idInterview[3];
	    var idEmpImage 		= idInterview[4];
	    $('#idSearchreportedTo').val(idEmpName);
	    $('#empd_reportedTo').html(idEmpID);
	    var x = document.getElementById("getreportedToDiv");
	    x.style.display = "none";
	   
	});


	function getreportedTo2(){
		
		var idSearchreportedTo2 = $('#idSearchreportedTo2').val();
		var x = document.getElementById("getreportedTo2Div");

		if(idSearchreportedTo2 === ""){

			$('#getreportedTo2').empty();
			x.style.display = "none";
			$('#empd_reportedTo2').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_recruitment_applicant.php',
		        data:{ 	master_key:"getreportedTo2", idSearchreportedTo2:idSearchreportedTo2},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getreportedTo2').empty();
						x.style.display = "none";
						$('#empd_reportedTo2').html('0');
					}else{
						x.style.display = "block";
						$('#getreportedTo2').empty();
	                	$('#getreportedTo2').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchreportedTo2').on('input', function() {

		getreportedTo2();

	});


	$('#getreportedTo2').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var idEmpStatus 	= idInterview[3];
	    var idEmpImage 		= idInterview[4];
	    $('#idSearchreportedTo2').val(idEmpName);
	    $('#empd_reportedTo2').html(idEmpID);
	    var x = document.getElementById("getreportedTo2Div");
	    x.style.display = "none";
	   
	});

	$('#mdep_SaveUpdate').on('click', function() {

		var empd_appID 			= $('#empd_appID').html();
		var empd_apptlID 		= $('#empd_apptlID').html();
		var empd_companyID 		= $('#empd_companyID').children(":selected").attr("id");
		var empd_branchID 		= $('#empd_branchID').children(":selected").attr("id");
		var empd_mposID 		= $('#empd_mposID').html();
		var empd_mdepID 		= $('#empd_mdepID').children(":selected").attr("id");
		var empd_effectiveDate 	= $('#empd_effectiveDate').val();
		var empd_remark 		= $('#empd_remark').html();
		var empd_reportedTo 	= $('#empd_reportedTo').html();
		var empd_reportedTo2 	= $('#empd_reportedTo2').html();

		if(empd_appID == 0 ||
				empd_mposID == 0 || 
					empd_apptlID == 0 || 
						empd_branchID == 0 || 
							empd_branchID === null || 
								empd_mdepID == 0 || 
									empd_mdepID === null || 
										empd_effectiveDate === "" || 
											empd_remark === "" || 
												empd_reportedTo == 0){

			$('#modalerrorhandlermessage').html("Data-Relation : please complete the requirements!");
        	$('#modalerrorhandler').modal('show');
        	ErrorTimer = 0;

        }else if(empd_reportedTo2 === empd_reportedTo){

			$('#modalerrorhandlermessage').html("Data-Relation : direct manager must not the same");
        	$('#modalerrorhandler').modal('show');
        	ErrorTimer = 0;

		}else{

			var idAppName = $('#idAppName').html();
			$('#idNewConfirmationWorkStatusName').html(idAppName);
			$('#idNewConfirmationWorkStatusTitle').html('Work Status is Ready');
			$('#idNewConfirmationWorkStatus').modal('show');

		}
		

	});

	$('#idNewConfirmationWorkStatusEvent').on('click', function() {

		var empd_appID 			= $('#empd_appID').html();
		var empd_apptlID 		= $('#empd_apptlID').html();
		var empd_companyID 		= $('#empd_companyID').children(":selected").attr("id");
		var empd_branchID 		= $('#empd_branchID').children(":selected").attr("id");
		var empd_mposID 		= $('#empd_mposID').html();
		var empd_mdepID 		= $('#empd_mdepID').children(":selected").attr("id");
		var empd_effectiveDate 	= $('#empd_effectiveDate').val();
		var empd_remark 		= $('#empd_remark').html();
		var empd_reportedTo 	= $('#empd_reportedTo').html();
		var empd_reportedTo2 	= $('#empd_reportedTo2').html();
		var idUserPrivilege 	= $('#idUserPrivilege').html();
		var HiredEmpID 			= $('#HiredEmpID').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"idNewConfirmationWorkStatusEvent", empd_appID:empd_appID, 
	        		empd_apptlID:empd_apptlID, empd_branchID:empd_branchID, empd_mposID:empd_mposID, 
	        		empd_mdepID:empd_mdepID, empd_effectiveDate:empd_effectiveDate, 
	        		empd_remark:empd_remark, empd_reportedTo:empd_reportedTo, 
	        		empd_reportedTo2:empd_reportedTo2, idUserPrivilege:idUserPrivilege, HiredEmpID:HiredEmpID, 
	        		empd_companyID:empd_companyID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	if(data === "success"){

		        	$('#idNewWorkStatusModal').modal('hide');
		        	$('#dataloadingTitle').html("Successfully Transmitted");
		        	$('#dataloading').modal('show');
		        	$('#idNewConfirmationWorkStatus').modal('hide');
		        	ErrorTimer = 0;
		        	getTimeline();

	        	}else if(data === "error"){

	        		$('#modalerrorhandlermessage').html("Data-Relation : Duplicate Designation not Allowed!");
		        	$('#modalerrorhandler').modal('show');
		        	$('#idNewConfirmationWorkStatus').modal('hide');
		        	ErrorTimer = 0;
		        	getTimeline();

	        	}        	
	        	

	        }
	    });

	});
	
	


	// for applicant codes here------------------------------------------->

	$('#idNewApplicant').on('click', function() {
		
		$('#app_id').html('0');
    	$('#app_fname').val('');
    	$('#app_lname').val('');
    	$('#app_schdID').html('0');
    	$('#idSearchAchievement').val('');
    	$('#app_schName').val('');
    	$('#cleave-phone').val('');
    	$('#app_appliedDate').val('');
    	$('#app_appliedFor').html('0');
    	$('#idSearchPosition').val('');
    	$('#app_about').val('');
		$('#idNewApplicantFormTitle').html('New Applicant Information');

	});

	function app_schlID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"app_schlID" },
	        success: function(data) {
	            $('#app_schlID').empty();
				$('#app_schlID').append(data);
	        }
	    });
	}

	function app_schYear(){

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_recruitment_applicant.php',
			data:{	master_key:"app_schYear" },
			success: function(data) {
	            $('#app_schYear').empty();
				$('#app_schYear').append(data);
	        }
		});

	}

	function getAchievement(){
		
		var app_schlID 			= $('#app_schlID').children(":selected").attr("id");
		var idSearchAchievement = $('#idSearchAchievement').val();
		var x = document.getElementById("getAchievementDiv");

		if(idSearchAchievement === ""){

			$('#getAchievement').empty();
			x.style.display = "none";
			$('#app_schdID').html('0');

		}else{

			$('#app_schdID').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_recruitment_applicant.php',
		        data:{ 	master_key:"getAchievement", idSearchAchievement:idSearchAchievement, 
		        		app_schlID:app_schlID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getAchievement').empty();
						x.style.display = "none";
						$('#app_schdID').html('0');
					}else{
						x.style.display = "block";
						$('#getAchievement').empty();
	                	$('#getAchievement').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchAchievement').on('input', function() {

		getAchievement();

	});


	$('#getAchievement').on('click','a',function(){

	    var idAchievementInfo 	= $(this).attr('id');
	    var idAchievement 		= idAchievementInfo.split("*+*+*");
	    var idKey 				= idAchievement[0];
	    var idEmpID 			= idAchievement[1];
	    var idEmpName 			= idAchievement[2];
	    $('#idSearchAchievement').val(idEmpName);
	    $('#app_schdID').html(idEmpID);
	    var x = document.getElementById("getAchievementDiv");
	    x.style.display = "none";
	   
	});


	function getPosition(){
		
		var idSearchPosition = $('#idSearchPosition').val();
		var x = document.getElementById("getPositionDiv");

		if(idSearchPosition === ""){

			$('#getPosition').empty();
			x.style.display = "none";
			$('#app_appliedFor').html('0');

		}else{

			$('#app_appliedFor').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_recruitment_applicant.php',
		        data:{ 	master_key:"getPosition", idSearchPosition:idSearchPosition },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getPosition').empty();
						x.style.display = "none";
						$('#app_appliedFor').html('0');
					}else{
						x.style.display = "block";
						$('#getPosition').empty();
	                	$('#getPosition').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchPosition').on('input', function() {

		getPosition();

	});


	$('#getPosition').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idEmpID 		= idPosition[1];
	    var idEmpName 		= idPosition[2];
	    $('#idSearchPosition').val(idEmpName);
	    $('#app_appliedFor').html(idEmpID);
	    var x = document.getElementById("getPositionDiv");
	    x.style.display = "none";
	   
	});

	function app_atypeID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_recruitment_applicant.php',
	        data:{ 	master_key:"app_atypeID" },
	        success: function(data) {
	            $('#app_atypeID').empty();
				$('#app_atypeID').append(data);
				ErrorTimer = 0;
	        }
	    });
	}



});