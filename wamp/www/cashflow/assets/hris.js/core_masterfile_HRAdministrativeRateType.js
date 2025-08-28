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


   	idRateTypelist();

   	function idRateTypelist() {
   		
   		var idSearchRateType = $('#idSearchRateType').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_HRAdministrativeRateType.php',
			data: 	{ master_key: "idRateTypelist", idSearchRateType: idSearchRateType },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idRateTypelist').empty();
				$('#idRateTypelist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchRateType').on('input',function(){

		idRateTypelist();

	});

	
	$('#idNewRateTypeButton').on('click', function(){

		$('#idNewRateTypeModalTitle').html('New Type');
		$('#mrt_id').html('0');
		$('#mrt_particular').val('');
		$('#mrt_status').val('active');
		$('#idNewRateTypeModal').modal('show');
	   		
   	});


   	$('#idRateTypelist').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mrt_Key 		= depInfo[0];
   		var mrt_id 			= depInfo[1];
   		var mrt_particular 	= depInfo[2];
   		var mrt_Count 		= depInfo[3];
   		var mrt_status 		= depInfo[4];

   		if(mrt_Key === "edit"){

   			$('#mrt_id').html(mrt_id);
			$('#idNewRateTypeModalTitle').html('Type : '+mrt_particular);
			$('#mrt_particular').val(mrt_particular);
			$('#mrt_status').val(mrt_status);
			$('#idNewRateTypeModal').modal('show');

   		}else if(mrt_Key === "remove"){

   			if(mrt_Count == 0){

   				$('#idNewRateTypeModalConfirmationRemoveID').html(mrt_id);
				$('#idNewRateTypeModalConfirmationRemoveTitle').html('HMO : '+mrt_particular);
				$('#idNewRateTypeModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewRateTypeModalConfirmationRemoveEvent').on('click', function(){

   		var mrt_id = $('#idNewRateTypeModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_HRAdministrativeRateType.php',
			data: 	{ master_key: "idNewRateTypeModalConfirmationRemoveEvent", mrt_id: mrt_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewRateTypeModalConfirmationRemove').modal('hide');
		        idRateTypelist();
			}

		});

   	});




   	$('#idNewRateTypeModalSave').on('click', function(){

   		var mrt_id 		= $('#mrt_id').html();
		var mrt_particular = $('#mrt_particular').val();
		var mrt_status 	= $('#mrt_status').val();

		if(mrt_particular === "" || mrt_status === "" || mrt_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewRateTypeModalConfirmationTitle').html('RateType : '+mrt_particular);
			$('#idNewRateTypeModalConfirmation').modal('show');

		}

   	});

   	$('#idNewRateTypeModalConfirmationEvent').on('click',function(){

   		var mrt_id 			= $('#mrt_id').html();
		var mrt_particular 	= $('#mrt_particular').val();
		var mrt_status 		= $('#mrt_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_HRAdministrativeRateType.php',
			data: 	{ master_key: "idNewRateTypeModalConfirmationEvent", mrt_id:mrt_id, 
					mrt_particular:mrt_particular, mrt_status:mrt_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewRateTypeModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewRateTypeModal').modal('hide');
					idRateTypelist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewRateTypeModal').modal('hide');
					idRateTypelist();

	        	}

			}

		});
	   		
   	});


   	

});