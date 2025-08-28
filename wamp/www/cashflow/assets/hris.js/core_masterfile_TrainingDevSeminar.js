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


   	idTrainingDevlist();

   	function idTrainingDevlist() {
   		
   		var idSearchTrainingDev = $('#idSearchTrainingDev').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TrainingDevSeminar.php',
			data: 	{ master_key: "idTrainingDevlist", idSearchTrainingDev: idSearchTrainingDev },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idTrainingDevlist').empty();
				$('#idTrainingDevlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchTrainingDev').on('input',function(){

		idTrainingDevlist();

	});

	
	$('#idNewTrainingDevButton').on('click', function(){

		$('#idNewTrainingDevModalTitle').html('New Application Type');
		$('#mtd_id').html('0');
		$('#mtd_particular').val('');
		$('#mtd_status').val('active');
		$('#idNewTrainingDevModal').modal('show');
	   		
   	});


   	$('#idTrainingDevlist').on('click','a',function(){

   		var mtdInfo 		= $(this).attr('id').split('*+*+*');
   		var mtd_Key 		= mtdInfo[0];
   		var mtd_id 			= mtdInfo[1];
   		var mtd_particular 	= mtdInfo[2];
   		var mtd_Count 		= mtdInfo[3];
   		var mtd_status 		= mtdInfo[4];

   		if(mtd_Key === "edit"){

   			$('#mtd_id').html(mtd_id);
			$('#idNewTrainingDevModalTitle').html('Application Type : '+mtd_particular);
			$('#mtd_particular').val(mtd_particular);
			$('#mtd_status').val(mtd_status);
			$('#idNewTrainingDevModal').modal('show');

   		}else if(mtd_Key === "remove"){

   			if(mtd_Count == 0){

   				$('#idNewTrainingDevModalConfirmationRemoveID').html(mtd_id);
				$('#idNewTrainingDevModalConfirmationRemoveTitle').html('Application Type : '+mtd_particular);
				$('#idNewTrainingDevModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewTrainingDevModalConfirmationRemoveEvent').on('click', function(){

   		var mtd_id = $('#idNewTrainingDevModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TrainingDevSeminar.php',
			data: 	{ master_key: "idNewTrainingDevModalConfirmationRemoveEvent", mtd_id: mtd_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewTrainingDevModalConfirmationRemove').modal('hide');
		        idTrainingDevlist();
			}

		});

   	});




   	$('#idNewTrainingDevModalSave').on('click', function(){

   		var mtd_id 			= $('#mtd_id').html();
		var mtd_particular 	= $('#mtd_particular').val();
		var mtd_status 		= $('#mtd_status').val();

		if(mtd_particular === "" || mtd_status === "" || mtd_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewTrainingDevModalConfirmationTitle').html('Application Type : '+mtd_particular);
			$('#idNewTrainingDevModalConfirmation').modal('show');

		}

   	});

   	$('#idNewTrainingDevModalConfirmationEvent').on('click',function(){

   		var mtd_id 			= $('#mtd_id').html();
		var mtd_particular 	= $('#mtd_particular').val();
		var mtd_status 		= $('#mtd_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TrainingDevSeminar.php',
			data: 	{ master_key: "idNewTrainingDevModalConfirmationEvent", mtd_id:mtd_id, 
					mtd_particular:mtd_particular, mtd_status:mtd_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewTrainingDevModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewTrainingDevModal').modal('hide');
					idTrainingDevlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewTrainingDevModal').modal('hide');
					idTrainingDevlist();

	        	}

			}

		});
	   		
   	});


   	

});