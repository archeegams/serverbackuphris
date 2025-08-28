$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');
	    	$('#idErrorModal').modal('hide');
	    }else if(ErrorTimer == 10){
            showlistofmasterfilependingactivities();
        }
   	}

   	$('#dataloadingTitle').html("Please Wait");
	$('#dataloading').modal('show');

   	showlistofmasterfilependingactivities();
   	showlistofmasterfiletimekeepingremarks();

	function showlistofmasterfilependingactivities(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesPosting.php',
	        data:{ 	master_key:"showlistofmasterfilependingactivities", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var idPendingActivities = data.split("*#*#*");
	        	$('#showlistofmasterfilependingactivities').empty();
                $('#showlistofmasterfilependingactivities').append(idPendingActivities[0]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                $('#idHeaderActivityCount').html('Employee Activities for Posting <code> '+ idPendingActivities[1] +' Activities"</code>.');
                ErrorTimer = 0;
	        }
	    });

	}


	function showlistofmasterfiletimekeepingremarks(){
		
		$('#dataloading').modal('show')
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showlistofmasterfiletimekeepingremarks", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#ta_tarID').empty();
                $('#ta_tarID').append(data);
	        }
	    });

	}

	$('#showlistofmasterfilependingactivities').on('click','a',function(){

		var idPosting  		= $(this).attr('id');
	    var idPostingT 		= idPosting.split("*+*+*");
	    var idPostKey 		= idPostingT[0];
	    var idPostID 		= idPostingT[1];
	    var idPostTac 		= idPostingT[2];
	    var idPostmtkaID 	= idPostingT[3];
	    $('#idActivitiesID').html(idPostID);

	    if(idPostKey === "posting"){

		    $.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesPosting.php',
		        data:{ 	master_key:"idPostingInformation", idPostKey:idPostKey, 
		        		idPostID:idPostID, idPostTac:idPostTac, idPostmtkaID:idPostmtkaID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	    			var idPostingModalT = data.split("*+*+*");

	    			if(idPostmtkaID == 21 || idPostmtkaID == 22){

	    				// $('#showpostingoverundertimemodalTitle').html(idPostingModalT[2] + ' Posting');
	    				$('#showpostingoverundertimemodalTitle').html("HR Posting Event");
	    				$('#showpostingoverundertimemodalDetails').empty();
		                $('#showpostingoverundertimemodalDetails').append(idPostingModalT[0]);
		                $('#tuo_consume').val(idPostingModalT[1]);
		                $('#tuo_consumeOrig').html(idPostingModalT[1]);
		                $('#tuo_postedRemark').html(idPostingModalT[3]);
		                $('#tou_id').html(idPostingModalT[4]);
		                $('#tou_mtkaID').html(idPostingModalT[5]);
		                $('#tuo_postedNotation').val('');
	                	$('#showpostingoverundertimemodal').modal('show');
		                $('[data-bs-toggle="tooltip"]').tooltip("hide");

	    			}else if(idPostmtkaID == 10){



					}else{

						$('#showpostingTitle').html("HR Posting Event");
						$('#showpostingmasterfileactivities').empty();
		                $('#showpostingmasterfileactivities').append(idPostingModalT[0]);
		                $('#hr_remark').val(idPostingModalT[2]);
		                $('#hr_particular').val(idPostingModalT[3]);
		                // $('#ta_tarID').val(idPostingModalT[4]);
		                $('#hr_remark').empty();
	                	$('#hr_remark').append(idPostingModalT[5]);
	                	$('#showpostingactivitymodal').modal('show');
		                $('[data-bs-toggle="tooltip"]').tooltip("hide");

					}
	               
		        }
		    });
	    	

	    }else if(idPostKey === "cancel"){

	    	$('#idActivityCancelTitle').html("For Cancellation");
	    	$('#hr_particularcancel').val('');
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesPosting.php',
		        data:{ 	master_key:"idPostingInformation", idPostKey:idPostKey, 
		        		idPostID:idPostID, idPostTac:idPostTac },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	var idPostingModalT = data.split("*+*+*");
	                $('#showpostingmasterfileactivitiesCancellation').empty();
	                $('#showpostingmasterfileactivitiesCancellation').append(idPostingModalT[0]);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
		    $('#idActivityCancel').modal('show');

	    }


	});


	$('#showpostingactivitymodalSave').on('click',function(){

	    var idActivitiesID 	= $('#idActivitiesID').html();
	    var hr_particular 	= $('#hr_particular').val();
	    var ta_mtkrID 		= $('#ta_tarID').children(":selected").attr("id");
	    var hr_remark 		= $('#hr_remark').val();
	    if(ta_mtkrID == 0){

	    	$('#idErrorMessage').html("Data-Relation : Empty fields are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;

	    }else{

	    	$('#showpostingactivitymodalConfirmationTitle').html("Ready for Posting Event");
	    	$('#showpostingactivitymodalConfirmation').modal('show');

	    }

	});


	$('#showpostingactivitymodalConfirmationSave').on('click',function(){

	    var idActivitiesID 	= $('#idActivitiesID').html();
	    var hr_particular 	= $('#hr_particular').val();
	    var ta_mtkrID 		= $('#ta_tarID').children(":selected").attr("id");
	    var hr_remark 		= $('#hr_remark').val();

	    $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesPosting.php',
	        data:{ 	master_key:"showpostingactivitymodalSave", idActivitiesID:idActivitiesID, 
	        		hr_particular:hr_particular, ta_mtkrID:ta_mtkrID, hr_remark:hr_remark },
	        success: function(data) {
                $('#dataloadingTitle').html(data);
                $('#dataloading').modal('show');
                $('#showpostingactivitymodal').modal('hide');
                $('#showpostingactivitymodalConfirmation').modal('hide');
                showlistofmasterfilependingactivities();
	        }
	    });

	});



	$('#tuo_breakDeduction').change(function(){

   		periodTiemConsume();

   	});

   	function periodTiemConsume(){
		
		var tuo_breakDeduction 	= $('#tuo_breakDeduction').val();
		var tuo_consumeOrig 	= $('#tuo_consumeOrig').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesPosting.php',
	        data:{ 	master_key:"periodTiemConsume", tuo_breakDeduction:tuo_breakDeduction, tuo_consumeOrig:tuo_consumeOrig,},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#tuo_consume').val(data);
	        	
	        }
	    });

	}

	$('#showpostingoverundertimemodalSave').on('click',function(){

	    var tou_id 				= $('#tou_id').html();
	    var tou_mtkaID 			= $('#tou_mtkaID').html();
	    var tuo_postedRemark 	= $('#tuo_postedRemark').html();
	    var tuo_consume 		= $('#tuo_consume').val();
	    var tuo_breakDeduction 	= $('#tuo_breakDeduction').val();
	    var tuo_postedNotation 	= $('#tuo_postedNotation').val();

	    if(tou_id == 0 || tuo_consume == 0 || tuo_breakDeduction == null){

	    	$('#idErrorMessage').html("Data-Relation : Empty fields are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;

	    }else{

	    	$('#showpostingoverundertimemodalConfirmationTitle').html("Ready for Posting Event");
	    	$('#showpostingoverundertimemodalConfirmation').modal('show');

	    }

	});

	$('#showpostingoverundertimemodalConfirmationSave').on('click',function(){

	    var tou_id 				= $('#tou_id').html();
	    var tou_mtkaID 			= $('#tou_mtkaID').html();
	    var tuo_postedRemark 	= $('#tuo_postedRemark').html();
	    var tuo_consume 		= $('#tuo_consume').val();
	    var tuo_breakDeduction 	= $('#tuo_breakDeduction').val();
	    var tuo_postedNotation 	= $('#tuo_postedNotation').val();

	    $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesPosting.php',
	        data:{ 	master_key:"showpostingoverundertimemodalConfirmationSave", tou_id:tou_id, tuo_postedRemark:tuo_postedRemark, 
	        		tuo_consume:tuo_consume, tuo_breakDeduction:tuo_breakDeduction, tuo_postedNotation:tuo_postedNotation, 
	        		tou_mtkaID:tou_mtkaID },
	        success: function(data) {
                $('#dataloadingTitle').html(data);
                $('#dataloading').modal('show');
                $('#showpostingoverundertimemodalConfirmation').modal('hide');
                $('#showpostingoverundertimemodal').modal('hide');
                showlistofmasterfilependingactivities();
	        }
	    });

	});







});