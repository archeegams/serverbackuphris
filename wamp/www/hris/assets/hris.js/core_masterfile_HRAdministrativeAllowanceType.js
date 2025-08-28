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


   	idAllowancelist();

   	function idAllowancelist() {
   		
   		var idSearchAllowance = $('#idSearchAllowance').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_HRAdministrativeAllowanceType.php',
			data: 	{ master_key: "idAllowancelist", idSearchAllowance: idSearchAllowance },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idAllowancelist').empty();
				$('#idAllowancelist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchAllowance').on('input',function(){

		idAllowancelist();

	});

	
	$('#idNewAllowanceButton').on('click', function(){

		$('#idNewAllowanceModalTitle').html('New Allowance');
		$('#mac_id').html('0');
		$('#mac_particular').val('');
		$('#mac_status').val('active');
		$('#mac_type').val('allowances');
		$('#idNewAllowanceModal').modal('show');
	   		
   	});


   	$('#idAllowancelist').on('click','a',function(){

   		var macInfo 		= $(this).attr('id').split('*+*+*');
   		var mac_Key 		= macInfo[0];
   		var mac_id 			= macInfo[1];
   		var mac_particular 	= macInfo[2];
   		var mac_Count 		= macInfo[3];
   		var mac_status 		= macInfo[4];
   		var mac_type 		= macInfo[5];

   		if(mac_Key === "edit"){

   			$('#mac_id').html(mac_id);
			$('#idNewAllowanceModalTitle').html(mac_type + ' : ' + mac_particular);
			$('#mac_particular').val(mac_particular);
			$('#mac_status').val(mac_status);
			$('#mac_type').val(mac_type);
			$('#idNewAllowanceModal').modal('show');

   		}else if(mac_Key === "remove"){

   			if(mac_Count == 0){

   				$('#idNewAllowanceModalConfirmationRemoveID').html(mac_id);
				$('#idNewAllowanceModalConfirmationRemoveTitle').html('Allowance : '+mac_particular);
				$('#idNewAllowanceModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewAllowanceModalConfirmationRemoveEvent').on('click', function(){

   		var mac_id = $('#idNewAllowanceModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_HRAdministrativeAllowanceType.php',
			data: 	{ master_key: "idNewAllowanceModalConfirmationRemoveEvent", mac_id: mac_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewAllowanceModalConfirmationRemove').modal('hide');
		        idAllowancelist();
			}

		});

   	});

   	$('#idNewAllowanceModalSave').on('click', function(){

   		var mac_id 			= $('#mac_id').html();
		var mac_particular 	= $('#mac_particular').val();
		var mac_status 		= $('#mac_status').val();
		var mac_type 		= $('#mac_type').val();

		if(mac_particular === "" || mac_status === "" || mac_status == null || mac_type === "" || mac_type == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewAllowanceModalConfirmationTitle').html('Allowance : '+mac_particular);
			$('#idNewAllowanceModalConfirmation').modal('show');

		}

   	});

   	$('#idNewAllowanceModalConfirmationEvent').on('click',function(){

   		var mac_id 			= $('#mac_id').html();
		var mac_particular 	= $('#mac_particular').val();
		var mac_status 		= $('#mac_status').val();
		var mac_type 		= $('#mac_type').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_HRAdministrativeAllowanceType.php',
			data: 	{ master_key: "idNewAllowanceModalConfirmationEvent", mac_id:mac_id, 
					mac_particular:mac_particular, mac_status:mac_status, mac_type:mac_type },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewAllowanceModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewAllowanceModal').modal('hide');
					idAllowancelist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewAllowanceModal').modal('hide');
					idAllowancelist();

	        	}

			}

		});
	   		
   	});


   	

});