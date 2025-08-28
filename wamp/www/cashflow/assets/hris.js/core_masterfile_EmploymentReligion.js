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


   	idReligionlist();

   	function idReligionlist() {
   		
   		var idSearchReligion = $('#idSearchReligion').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentReligion.php',
			data: 	{ master_key: "idReligionlist", idSearchReligion: idSearchReligion },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idReligionlist').empty();
				$('#idReligionlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchReligion').on('input',function(){

		idReligionlist();

	});

	
	$('#idNewReligionButton').on('click', function(){

		$('#idNewReligionModalTitle').html('New Religion');
		$('#mreg_id').html('0');
		$('#mreg_particular').val('');
		$('#mreg_status').val('active');
		$('#idNewReligionModal').modal('show');
	   		
   	});


   	$('#idReligionlist').on('click','a',function(){

   		var mregInfo 		= $(this).attr('id').split('*+*+*');
   		var mreg_Key 		= mregInfo[0];
   		var mreg_id 		= mregInfo[1];
   		var mreg_particular = mregInfo[2];
   		var mreg_Count 		= mregInfo[3];
   		var mreg_status 	= mregInfo[4];

   		if(mreg_Key === "edit"){

   			$('#mreg_id').html(mreg_id);
			$('#idNewReligionModalTitle').html('Religion : '+mreg_particular);
			$('#mreg_particular').val(mreg_particular);
			$('#mreg_status').val(mreg_status);
			$('#idNewReligionModal').modal('show');

   		}else if(mreg_Key === "remove"){

   			if(mreg_Count == 0){

   				$('#idNewReligionModalConfirmationRemoveID').html(mreg_id);
				$('#idNewReligionModalConfirmationRemoveTitle').html('Religion : '+mreg_particular);
				$('#idNewReligionModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewReligionModalConfirmationRemoveEvent').on('click', function(){

   		var mreg_id = $('#idNewReligionModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentReligion.php',
			data: 	{ master_key: "idNewReligionModalConfirmationRemoveEvent", mreg_id: mreg_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewReligionModalConfirmationRemove').modal('hide');
		        idReligionlist();
			}

		});

   	});




   	$('#idNewReligionModalSave').on('click', function(){

   		var mreg_id 			= $('#mreg_id').html();
		var mreg_particular 	= $('#mreg_particular').val();
		var mreg_status 		= $('#mreg_status').val();

		if(mreg_particular === "" || mreg_status === "" || mreg_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewReligionModalConfirmationTitle').html('Religion : '+mreg_particular);
			$('#idNewReligionModalConfirmation').modal('show');

		}

   	});

   	$('#idNewReligionModalConfirmationEvent').on('click',function(){

   		var mreg_id 			= $('#mreg_id').html();
		var mreg_particular 	= $('#mreg_particular').val();
		var mreg_status 		= $('#mreg_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentReligion.php',
			data: 	{ master_key: "idNewReligionModalConfirmationEvent", mreg_id:mreg_id, 
					mreg_particular:mreg_particular, mreg_status:mreg_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewReligionModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewReligionModal').modal('hide');
					idReligionlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewReligionModal').modal('hide');
					idReligionlist();

	        	}

			}

		});
	   		
   	});


   	

});