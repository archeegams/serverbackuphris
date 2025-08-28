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
			url: 	'../assets/hris.php/core_masterfile_EmploymentDesignationType.php',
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

		$('#idNewDesignationModalTitle').html('New Designation Type');
		$('#mpost_id').html('0');
		$('#mpost_particular').val('');
		$('#mpost_status').val('active');
		$('#idNewDesignationModal').modal('show');
	   		
   	});


   	$('#idDesignationlist').on('click','a',function(){

   		var mpostInfo 			= $(this).attr('id').split('*+*+*');
   		var mpost_Key 			= mpostInfo[0];
   		var mpost_id 			= mpostInfo[1];
   		var mpost_particular 	= mpostInfo[2];
   		var mpost_Count 		= mpostInfo[3];
   		var mpost_status 		= mpostInfo[4];

   		if(mpost_Key === "edit"){

   			$('#mpost_id').html(mpost_id);
			$('#idNewDesignationModalTitle').html('Designation Type : '+mpost_particular);
			$('#mpost_particular').val(mpost_particular);
			$('#mpost_status').val(mpost_status);
			$('#idNewDesignationModal').modal('show');

   		}else if(mpost_Key === "remove"){

   			if(mpost_Count == 0){

   				$('#idNewDesignationModalConfirmationRemoveID').html(mpost_id);
				$('#idNewDesignationModalConfirmationRemoveTitle').html('Designation Type : '+mpost_particular);
				$('#idNewDesignationModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewDesignationModalConfirmationRemoveEvent').on('click', function(){

   		var mpost_id = $('#idNewDesignationModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDesignationType.php',
			data: 	{ master_key: "idNewDesignationModalConfirmationRemoveEvent", mpost_id: mpost_id },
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

   		var mpost_id 		= $('#mpost_id').html();
		var mpost_particular = $('#mpost_particular').val();
		var mpost_status 	= $('#mpost_status').val();

		if(mpost_particular === "" || mpost_status === "" || mpost_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewDesignationModalConfirmationTitle').html('Designation Type : '+mpost_particular);
			$('#idNewDesignationModalConfirmation').modal('show');

		}

   	});

   	$('#idNewDesignationModalConfirmationEvent').on('click',function(){

   		var mpost_id 		= $('#mpost_id').html();
		var mpost_particular = $('#mpost_particular').val();
		var mpost_status 	= $('#mpost_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDesignationType.php',
			data: 	{ master_key: "idNewDesignationModalConfirmationEvent", mpost_id:mpost_id, 
					mpost_particular:mpost_particular, mpost_status:mpost_status,},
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