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


   	idHolidaylist();

   	function idHolidaylist() {
   		
   		var idSearchHoliday = $('#idSearchHoliday').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingHolidays.php',
			data: 	{ master_key: "idHolidaylist", idSearchHoliday: idSearchHoliday },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idHolidaylist').empty();
				$('#idHolidaylist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchHoliday').on('input',function(){

		idHolidaylist();

	});

	
	$('#idNewHolidayButton').on('click', function(){

		$('#idNewHolidayModalTitle').html('New Holiday');
		$('#mtkh_id').html('0');
		$('#mtkh_particular').val('');
		$('#mtkh_status').val('active');
		// $('#mtkh_type').val('Regular');
		$('#idNewHolidayModal').modal('show');
	   		
   	});


   	$('#idHolidaylist').on('click','a',function(){

   		var mtkhInfo 		= $(this).attr('id').split('*+*+*');
   		var mtkh_Key 		= mtkhInfo[0];
   		var mtkh_id 		= mtkhInfo[1];
   		var mtkh_particular = mtkhInfo[2];
   		var mtkh_Count 		= mtkhInfo[3];
   		var mtkh_status 	= mtkhInfo[4];
   		var mtkh_type 		= mtkhInfo[5];

   		if(mtkh_Key === "edit"){

   			$('#mtkh_id').html(mtkh_id);
			$('#idNewHolidayModalTitle').html(mtkh_type + ' : ' + mtkh_particular);
			$('#mtkh_particular').val(mtkh_particular);
			$('#mtkh_status').val(mtkh_status);
			$('#mtkh_type').val(mtkh_type);
			$('#idNewHolidayModal').modal('show');

   		}else if(mtkh_Key === "remove"){

   			if(mtkh_Count == 0){

   				$('#idNewHolidayModalConfirmationRemoveID').html(mtkh_id);
				$('#idNewHolidayModalConfirmationRemoveTitle').html('Holiday : '+mtkh_particular);
				$('#idNewHolidayModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewHolidayModalConfirmationRemoveEvent').on('click', function(){

   		var mtkh_id = $('#idNewHolidayModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingHolidays.php',
			data: 	{ master_key: "idNewHolidayModalConfirmationRemoveEvent", mtkh_id: mtkh_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewHolidayModalConfirmationRemove').modal('hide');
		        idHolidaylist();
			}

		});

   	});




   	$('#idNewHolidayModalSave').on('click', function(){

   		var mtkh_id 		= $('#mtkh_id').html();
		var mtkh_particular = $('#mtkh_particular').val();
		var mtkh_status 	= $('#mtkh_status').val();
		var mtkh_type 		= $('#mtkh_type').val();

		if(mtkh_particular === "" || mtkh_status === "" || mtkh_status == null || mtkh_type === "" || mtkh_type == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewHolidayModalConfirmationTitle').html('Holiday : '+mtkh_particular);
			$('#idNewHolidayModalConfirmation').modal('show');

		}

   	});

   	$('#idNewHolidayModalConfirmationEvent').on('click',function(){

   		var mtkh_id 		= $('#mtkh_id').html();
		var mtkh_particular = $('#mtkh_particular').val();
		var mtkh_status 	= $('#mtkh_status').val();
		var mtkh_type 		= $('#mtkh_type').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingHolidays.php',
			data: 	{ master_key: "idNewHolidayModalConfirmationEvent", mtkh_id:mtkh_id, 
					mtkh_particular:mtkh_particular, mtkh_status:mtkh_status, mtkh_type:mtkh_type },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewHolidayModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewHolidayModal').modal('hide');
					idHolidaylist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewHolidayModal').modal('hide');
					idHolidaylist();

	        	}

			}

		});
	   		
   	});


   	

});