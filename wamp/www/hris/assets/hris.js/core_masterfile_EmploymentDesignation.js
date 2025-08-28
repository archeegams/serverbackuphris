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


   	idDesignationlist();

   	function idDesignationlist() {
   		
   		var idSearchDesignation = $('#idSearchDesignation').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDesignation.php',
			data: 	{ master_key: "idDesignationlist", idSearchDesignation: idSearchDesignation },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idDesignationlist').empty();
				$('#idDesignationlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchDesignation').on('input',function(){

		idDesignationlist();

	});

	
	$('#idNewDesignationButton').on('click', function(){

		$('#idNewDesignationModalTitle').html('New Designation');
		$('#mpos_id').html('0');
		$('#mpos_particular').val('');
		$('#mpos_status').val('active');
		$('#idNewDesignationModal').modal('show');
	   		
   	});


   	$('#idDesignationlist').on('click','a',function(){

   		var mposInfo 			= $(this).attr('id').split('*+*+*');
   		var mpos_Key 			= mposInfo[0];
   		var mpos_id 			= mposInfo[1];
   		var mpos_particular 	= mposInfo[2];
   		var mpos_Count 			= mposInfo[3];
   		var mpos_status 		= mposInfo[4];

   		if(mpos_Key === "edit"){

   			$('#mpos_id').html(mpos_id);
			$('#idNewDesignationModalTitle').html('Designation : '+mpos_particular);
			$('#mpos_particular').val(mpos_particular);
			$('#mpos_status').val(mpos_status);
			$('#idNewDesignationModal').modal('show');

   		}else if(mpos_Key === "remove"){

   			if(mpos_Count == 0){

   				$('#idNewDesignationModalConfirmationRemoveID').html(mpos_id);
				$('#idNewDesignationModalConfirmationRemoveTitle').html('Designation : '+mpos_particular);
				$('#idNewDesignationModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewDesignationModalConfirmationRemoveEvent').on('click', function(){

   		var mpos_id = $('#idNewDesignationModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDesignation.php',
			data: 	{ master_key: "idNewDesignationModalConfirmationRemoveEvent", mpos_id: mpos_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewDesignationModalConfirmationRemove').modal('hide');
		        idDesignationlist();
			}

		});

   	});




   	$('#idNewDesignationModalSave').on('click', function(){

   		var mpos_id 		= $('#mpos_id').html();
		var mpos_particular = $('#mpos_particular').val();
		var mpos_status 	= $('#mpos_status').val();

		if(mpos_particular === "" || mpos_status === "" || mpos_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewDesignationModalConfirmationTitle').html('Designation : '+mpos_particular);
			$('#idNewDesignationModalConfirmation').modal('show');

		}

   	});

   	$('#idNewDesignationModalConfirmationEvent').on('click',function(){

   		var mpos_id 		= $('#mpos_id').html();
		var mpos_particular = $('#mpos_particular').val();
		var mpos_status 	= $('#mpos_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDesignation.php',
			data: 	{ master_key: "idNewDesignationModalConfirmationEvent", mpos_id:mpos_id, 
					mpos_particular:mpos_particular, mpos_status:mpos_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewDesignationModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDesignationModal').modal('hide');
					idDesignationlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDesignationModal').modal('hide');
					idDesignationlist();

	        	}

			}

		});
	   		
   	});


   	

});