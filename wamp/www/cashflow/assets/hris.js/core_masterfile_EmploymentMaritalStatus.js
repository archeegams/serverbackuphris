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


   	idMaritalStatuslist();

   	function idMaritalStatuslist() {
   		
   		var idSearchMaritalStatus = $('#idSearchMaritalStatus').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentMaritalStatus.php',
			data: 	{ master_key: "idMaritalStatuslist", idSearchMaritalStatus: idSearchMaritalStatus },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idMaritalStatuslist').empty();
				$('#idMaritalStatuslist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchMaritalStatus').on('input',function(){

		idMaritalStatuslist();

	});

	
	$('#idNewMaritalStatusButton').on('click', function(){

		$('#idNewMaritalStatusModalTitle').html('New Marital Status');
		$('#mcs_id').html('0');
		$('#mcs_particular').val('');
		$('#mcs_status').val('active');
		$('#idNewMaritalStatusModal').modal('show');
	   		
   	});


   	$('#idMaritalStatuslist').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mdes_Key 		= depInfo[0];
   		var mcs_id 			= depInfo[1];
   		var mcs_particular 	= depInfo[2];
   		var mec_Count 		= depInfo[3];
   		var mcs_status 		= depInfo[4];

   		if(mdes_Key === "edit"){

   			$('#mcs_id').html(mcs_id);
			$('#idNewMaritalStatusModalTitle').html('Marital Status : '+mcs_particular);
			$('#mcs_particular').val(mcs_particular);
			$('#mcs_status').val(mcs_status);
			$('#idNewMaritalStatusModal').modal('show');

   		}else if(mdes_Key === "remove"){

   			if(mec_Count == 0){

   				$('#idNewMaritalStatusModalConfirmationRemoveID').html(mcs_id);
				$('#idNewMaritalStatusModalConfirmationRemoveTitle').html('Marital Status : '+mcs_particular);
				$('#idNewMaritalStatusModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewMaritalStatusModalConfirmationRemoveEvent').on('click', function(){

   		var mcs_id = $('#idNewMaritalStatusModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentMaritalStatus.php',
			data: 	{ master_key: "idNewMaritalStatusModalConfirmationRemoveEvent", mcs_id: mcs_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewMaritalStatusModalConfirmationRemove').modal('hide');
		        idMaritalStatuslist();
			}

		});

   	});




   	$('#idNewMaritalStatusModalSave').on('click', function(){

   		var mcs_id 		= $('#mcs_id').html();
		var mcs_particular = $('#mcs_particular').val();
		var mcs_status 	= $('#mcs_status').val();

		if(mcs_particular === "" || mcs_status === "" || mcs_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewMaritalStatusModalConfirmationTitle').html('MaritalStatus : '+mcs_particular);
			$('#idNewMaritalStatusModalConfirmation').modal('show');

		}

   	});

   	$('#idNewMaritalStatusModalConfirmationEvent').on('click',function(){

   		var mcs_id 			= $('#mcs_id').html();
		var mcs_particular 	= $('#mcs_particular').val();
		var mcs_status 		= $('#mcs_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentMaritalStatus.php',
			data: 	{ master_key: "idNewMaritalStatusModalConfirmationEvent", mcs_id:mcs_id, 
					mcs_particular:mcs_particular, mcs_status:mcs_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewMaritalStatusModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewMaritalStatusModal').modal('hide');
					idMaritalStatuslist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewMaritalStatusModal').modal('hide');
					idMaritalStatuslist();

	        	}

			}

		});
	   		
   	});


   	

});