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


   	idEmploymentTypelist();

   	function idEmploymentTypelist() {
   		
   		var idSearchEmploymentType = $('#idSearchEmploymentType').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentType.php',
			data: 	{ master_key: "idEmploymentTypelist", idSearchEmploymentType: idSearchEmploymentType },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idEmploymentTypelist').empty();
				$('#idEmploymentTypelist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchEmploymentType').on('input',function(){

		idEmploymentTypelist();

	});

	
	$('#idNewEmploymentTypeButton').on('click', function(){

		$('#idNewEmploymentTypeModalTitle').html('New Employment Type');
		$('#met_id').html('0');
		$('#met_particular').val('');
		$('#met_status').val('active');
		$('#idNewEmploymentTypeModal').modal('show');
	   		
   	});


   	$('#idEmploymentTypelist').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mdes_Key 		= depInfo[0];
   		var met_id 			= depInfo[1];
   		var met_particular 	= depInfo[2];
   		var mes_Count 		= depInfo[3];
   		var met_status 		= depInfo[4];

   		if(mdes_Key === "edit"){

   			$('#met_id').html(met_id);
			$('#idNewEmploymentTypeModalTitle').html('Employment Type : '+met_particular);
			$('#met_particular').val(met_particular);
			$('#met_status').val(met_status);
			$('#idNewEmploymentTypeModal').modal('show');

   		}else if(mdes_Key === "remove"){

   			if(mes_Count == 0){

   				$('#idNewEmploymentTypeModalConfirmationRemoveID').html(met_id);
				$('#idNewEmploymentTypeModalConfirmationRemoveTitle').html('Employment Type : '+met_particular);
				$('#idNewEmploymentTypeModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewEmploymentTypeModalConfirmationRemoveEvent').on('click', function(){

   		var met_id = $('#idNewEmploymentTypeModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentType.php',
			data: 	{ master_key: "idNewEmploymentTypeModalConfirmationRemoveEvent", met_id: met_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewEmploymentTypeModalConfirmationRemove').modal('hide');
		        idEmploymentTypelist();
			}

		});

   	});




   	$('#idNewEmploymentTypeModalSave').on('click', function(){

   		var met_id 		= $('#met_id').html();
		var met_particular = $('#met_particular').val();
		var met_status 	= $('#met_status').val();

		if(met_particular === "" || met_status === "" || met_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewEmploymentTypeModalConfirmationTitle').html('EmploymentType : '+met_particular);
			$('#idNewEmploymentTypeModalConfirmation').modal('show');

		}

   	});

   	$('#idNewEmploymentTypeModalConfirmationEvent').on('click',function(){

   		var met_id 			= $('#met_id').html();
		var met_particular 	= $('#met_particular').val();
		var met_status 		= $('#met_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentType.php',
			data: 	{ master_key: "idNewEmploymentTypeModalConfirmationEvent", met_id:met_id, 
					met_particular:met_particular, met_status:met_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewEmploymentTypeModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewEmploymentTypeModal').modal('hide');
					idEmploymentTypelist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewEmploymentTypeModal').modal('hide');
					idEmploymentTypelist();

	        	}

			}

		});
	   		
   	});


   	

});