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

	    }
   	}


   	showlistofmasterfiledutyhours();

   	function showlistofmasterfiledutyhours() {
   		
   		var searchschedule = $('#searchschedule').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_timekeepingDutyhours.php',
			data: 	{ master_key: "showlistofmasterfiledutyhours", searchschedule: searchschedule },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#showlistofmasterfiledutyhours').empty();
				$('#showlistofmasterfiledutyhours').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#searchschedule').on('input',function(){

		showlistofmasterfiledutyhours();

	});

	
	$('#idnewSchedule').on('click', function(){

		periodtotalhours();
		$('#modalmastefiledutyhoursTitle').html('New Time Schedule');
		$('#tdh_id').html('0');
		$('#tdh_particular').val('');
		$('#tdh_hours').val(0);
		$('#tdh_status').val('active');
		$('#modalmastefiledutyhours').modal('show');
	   		
   	});


   	$('#showlistofmasterfiledutyhours').on('click','a',function(){

   		var tdhInfo 		= $(this).attr('id').split('*+*+*');
   		var tdh_Key 		= tdhInfo[0];
   		var tdh_id 			= tdhInfo[1];
   		var tdh_particular 	= tdhInfo[2];
   		var tdh_timein 		= tdhInfo[3];
   		var tdh_timeout 	= tdhInfo[4];
   		var tdh_break 		= tdhInfo[5];
   		var tdh_hours 		= tdhInfo[6];
   		var tdh_status 		= tdhInfo[7];
   		var tdh_privileges 	= tdhInfo[8];
   		var historycnt 		= tdhInfo[9];

   		if(tdh_Key === "edit"){

   			$('#tdh_id').html(tdh_id);
			$('#modalmastefiledutyhoursTitle').html('Duty Hours : ' + tdh_particular);
			$('#tdh_particular').val(tdh_particular);
			$('#tuo_periodStartTime').val(tdh_timein);
			$('#tuo_periodEndTime').val(tdh_timeout);
			$('#tdh_break').val(tdh_break);
			$('#tdh_hours').val(tdh_hours);
			$('#tdh_status').val(tdh_status);
			$('#tdh_privileges').val(tdh_privileges);
			$('#modalmastefiledutyhours').modal('show');

   		}else if(tdh_Key === "remove"){

   			if(historycnt == 0){

   				$('#modalmastefiledutyhoursConfirmationRemoveID').html(tdh_id);
				$('#modalmastefiledutyhoursConfirmationRemoveTitle').html('Schedule : '+tdh_particular);
				$('#modalmastefiledutyhoursConfirmationRemove').modal('show');

   			}else{

   				$('#modalerrorhandlermessage').html('Data-Relation : I apologize, but you are not permitted to remove!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#modalmastefiledutyhoursConfirmationRemoveEvent').on('click', function(){

   		var tdh_id = $('#modalmastefiledutyhoursConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_timekeepingDutyhours.php',
			data: 	{ master_key: "modalmastefiledutyhoursConfirmationRemoveEvent", tdh_id: tdh_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalmastefiledutyhoursConfirmationRemove').modal('hide');
		        showlistofmasterfiledutyhours();
			}

		});

   	});



   	$('#modalmastefiledutyhoursSave').on('click', function(){

   		var tdh_id 			= $('#tdh_id').html();
		var tdh_particular 	= $('#tdh_particular').val();
		var tdh_timein 		= $('#tuo_periodStartTime').val();
		var tdh_timeout 	= $('#tuo_periodEndTime').val();
		var tdh_break 		= $('#tdh_break').val();
		var tdh_hours 		= $('#tdh_hours').val();
		var tdh_status 		= $('#tdh_status').val();
		var tdh_privileges 	= $('#tdh_privileges').val();

		if(tdh_particular === "" || tdh_timein === "" || tdh_timeout === "" || tdh_status === "" || tdh_status == null 
				|| tdh_hours == null || tdh_hours === "" || tdh_privileges == null || tdh_privileges === ""){

			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalmastefiledutyhoursConfirmationTitle').html('Holiday : '+tdh_particular);
			$('#modalmastefiledutyhoursConfirmation').modal('show');

		}

   	});

   	$('#modalmastefiledutyhoursConfirmationEvent').on('click',function(){

   		var tdh_id 			= $('#tdh_id').html();
		var tdh_particular 	= $('#tdh_particular').val();
		var tdh_timein 		= $('#tuo_periodStartTime').val();
		var tdh_timeout 	= $('#tuo_periodEndTime').val();
		var tdh_break 		= $('#tdh_break').val();
		var tdh_hours 		= $('#tdh_hours').val();
		var tdh_status 		= $('#tdh_status').val();
		var tdh_privileges 	= $('#tdh_privileges').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_timekeepingDutyhours.php',
			data: 	{ master_key: "modalmastefiledutyhoursConfirmationEvent", tdh_id:tdh_id, tdh_particular:tdh_particular, 
					tdh_timein:tdh_timein, tdh_timeout:tdh_timeout, tdh_break:tdh_break, tdh_hours:tdh_hours, tdh_status:tdh_status, 
					tdh_privileges:tdh_privileges},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#modalmastefiledutyhoursConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modalmastefiledutyhours').modal('hide');
					showlistofmasterfiledutyhours();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalmastefiledutyhours').modal('hide');
					showlistofmasterfiledutyhours();

	        	}

			}

		});
	   		
   	});


   	$('#tdh_break').change(function(){
   		periodtotalhours();
   	});

   	$('#tuo_periodStartTime').on('input', function() {
		periodtsecondTime();
	});

   	$('#tuo_periodEndTime').on('input', function() {
		periodtotalhours();
	});

   	function periodtotalhours(){
		
		var tuo_periodStartDate = "2025-03-25";
		var tuo_periodStartTime = $('#tuo_periodStartTime').val();
		var tuo_periodEndTime 	= $('#tuo_periodEndTime').val();
		var tdh_break 			= $('#tdh_break').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfile_timekeepingDutyhours.php',
	        data:{ 	master_key:"periodtotalhours", tuo_periodStartDate:tuo_periodStartDate, tuo_periodStartTime:tuo_periodStartTime, 
	        		tuo_periodEndTime:tuo_periodEndTime, tdh_break:tdh_break},
	        success: function(data) {
	        	$('#tdh_hours').val(data);
	        }
	    });

	}

	function periodtsecondTime(){
		
		var tuo_periodStartTime = $('#tuo_periodStartTime').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfile_timekeepingDutyhours.php',
	        data:{ 	master_key:"periodtsecondTime", tuo_periodStartTime:tuo_periodStartTime },
	        success: function(data) {
	        	// alert(data);
	        	$('#tuo_periodEndTime').val(data);
	        	periodtotalhours();
	        }
	    });

	}
   	

});