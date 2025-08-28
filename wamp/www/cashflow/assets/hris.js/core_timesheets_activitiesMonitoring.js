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
	    }
   	}

   	getActiveActivities();
   	masterfile_timekeepingremarks();

	function getActiveActivities(){
		
		$('#loadingTitle').html("Please Wait");
		$('#dataloading').modal('show');
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesMonitoring.php',
	        data:{ 	master_key:"getActiveActivities", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var idPendingActivities = data.split("*#*#*");
	        	$('#getActiveActivities').empty();
                $('#getActiveActivities').append(idPendingActivities[0]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                $('#idHeaderActivityCount').html('Employee Activities for Monitoring <code> '+ 
                						idPendingActivities[1] +' Activities"</code>.');
                ErrorTimer = 0;
	        }
	    });

	}


	function masterfile_timekeepingremarks(){
		
		$('#dataloading').modal('show')
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesMonitoring.php',
	        data:{ 	master_key:"masterfile_timekeepingremarks", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#ta_tarID').empty();
                $('#ta_tarID').append(data);
	        }
	    });

	}

	$('#getActiveActivities').on('click','a',function(){

		var idPosting  	= $(this).attr('id');
	    var idPostingT 	= idPosting.split("*+*+*");
	    var idPostKey 	= idPostingT[0];
	    var idPostID 	= idPostingT[1];
	    var idPostTac 	= idPostingT[2];
	    $('#idActivitiesID').html(idPostID);

	    if(idPostKey === "posting"){

	    	// $('#idNewPostingActivitiesTitle').html("For Posting");
		    $.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesMonitoring.php',
		        data:{ 	master_key:"idNewPostingActivitiesModal", idPostKey:idPostKey, 
		        		idPostID:idPostID, idPostTac:idPostTac },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	    			var idPostingModalT = data.split("*+*+*");
	                $('#idNewPostingActivities').empty();
	                $('#idNewPostingActivities').append(idPostingModalT[0]);
	                $('#hr_remark').val(idPostingModalT[2]);
	                $('#hr_particular').val(idPostingModalT[3]);
	                $('#ta_tarID').val(idPostingModalT[4]);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	                $('#hr_remark').empty();
                	$('#hr_remark').append(idPostingModalT[5]);
		        }
		    });
	    	$('#idNewPosting').modal('show');

	    }else if(idPostKey === "cancel"){

	    	$('#idActivityCancelTitle').html("For Cancellation");
	    	$('#hr_particularcancel').val('');
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesMonitoring.php',
		        data:{ 	master_key:"idNewPostingActivitiesModal", idPostKey:idPostKey, 
		        		idPostID:idPostID, idPostTac:idPostTac },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	var idPostingModalT = data.split("*+*+*");
	                $('#idNewPostingActivitiesCancellation').empty();
	                $('#idNewPostingActivitiesCancellation').append(idPostingModalT[0]);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
		    $('#idActivityCancel').modal('show');

	    }


	});


	$('#idNewPostingActivitiesConfirm').on('click',function(){

	    var idActivitiesID 	= $('#idActivitiesID').html();
	    var hr_particular 	= $('#hr_particular').val();
	    var ta_mtkrID 		= $('#ta_tarID').children(":selected").attr("id");
	    var hr_remark 		= $('#hr_remark').val();
	    if(ta_mtkrID == 0){

	    	$('#idErrorMessage').html("Data-Relation : Empty fields are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;

	    }else{

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesMonitoring.php',
		        data:{ 	master_key:"idNewPostingActivitiesConfirm", idActivitiesID:idActivitiesID, 
		        		hr_particular:hr_particular, ta_mtkrID:ta_mtkrID, hr_remark:hr_remark },
		        success: function(data) {
	                $('#loadingTitle').html(data);
	                $('#dataloading').modal('show');
	                $('#idNewPosting').modal('hide');
	                ErrorTimer = 0;
	                getActiveActivities();
		        }
		    });


	    }


	});

	$('#idNewPostingActivitiesCancel').on('click', function(){

   		var idActivitiesID 	= $('#idActivitiesID').html();
   		var hr_particular 	= $('#hr_particularcancel').val();
   		if(hr_particular === ""){

   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;
   			
   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesMonitoring.php',
		        data:{ 	master_key:"idNewPostingActivitiesCancel", idActivitiesID:idActivitiesID, 
		        		hr_particular:hr_particular },
		        success: function(data) {
		        	// alert(data);
		        	$('#loadingTitle').html(data);
	                $('#dataloading').modal('show');
	                $('#idActivityCancel').modal('hide');
	                ErrorTimer = 0;
	                getActiveActivities();
		        }
		    });

   		}
	   		

   	});









});