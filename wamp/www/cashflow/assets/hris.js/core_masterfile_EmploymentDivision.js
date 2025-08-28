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


   	idDeparmentlist();

   	function idDeparmentlist() {
   		
   		var idSearchDivision = $('#idSearchDivision').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDivision.php',
			data: 	{ master_key: "idDeparmentlist", idSearchDivision: idSearchDivision },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idDeparmentlist').empty();
				$('#idDeparmentlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchDivision').on('input',function(){

		idDeparmentlist();

	});

	
	$('#idNewDivisionButton').on('click', function(){

		$('#idNewDivisionModalTitle').html('New Division');
		$('#mdiv_id').html('0');
		$('#mdiv_particular').val('');
		$('#mdiv_status').val('active');
		$('#idNewDivisionModal').modal('show');
	   		
   	});


   	$('#idDeparmentlist').on('click','a',function(){

   		var depInfo 			= $(this).attr('id').split('*+*+*');
   		var mdep_Key 			= depInfo[0];
   		var mdiv_id 			= depInfo[1];
   		var mdiv_particular 	= depInfo[2];
   		var mdep_Count 			= depInfo[3];
   		var mdiv_status 		= depInfo[4];

   		if(mdep_Key === "edit"){

   			$('#mdiv_id').html(mdiv_id);
			$('#idNewDivisionModalTitle').html('Division : '+mdiv_particular);
			$('#mdiv_particular').val(mdiv_particular);
			$('#mdiv_status').val(mdiv_status);
			$('#idNewDivisionModal').modal('show');

   		}else if(mdep_Key === "remove"){

   			if(mdep_Count == 0){

   				$('#idNewDivisionModalConfirmationRemoveID').html(mdiv_id);
				$('#idNewDivisionModalConfirmationRemoveTitle').html('Division : '+mdiv_particular);
				$('#idNewDivisionModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewDivisionModalConfirmationRemoveEvent').on('click', function(){

   		var mdiv_id = $('#idNewDivisionModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDivision.php',
			data: 	{ master_key: "idNewDivisionModalConfirmationRemoveEvent", mdiv_id: mdiv_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewDivisionModalConfirmationRemove').modal('hide');
		        idDeparmentlist();
			}

		});

   	});




   	$('#idNewDivisionModalSave').on('click', function(){

   		var mdiv_id 		= $('#mdiv_id').html();
		var mdiv_particular = $('#mdiv_particular').val();
		var mdiv_status 	= $('#mdiv_status').val();

		if(mdiv_particular === "" || mdiv_status === "" || mdiv_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewDivisionModalConfirmationTitle').html('Division : '+mdiv_particular);
			$('#idNewDivisionModalConfirmation').modal('show');

		}

   	});

   	$('#idNewDivisionModalConfirmationEvent').on('click',function(){

   		var mdiv_id 		= $('#mdiv_id').html();
		var mdiv_particular = $('#mdiv_particular').val();
		var mdiv_status 	= $('#mdiv_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDivision.php',
			data: 	{ master_key: "idNewDivisionModalConfirmationEvent", mdiv_id:mdiv_id, 
					mdiv_particular:mdiv_particular, mdiv_status:mdiv_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewDivisionModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDivisionModal').modal('hide');
					idDeparmentlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDivisionModal').modal('hide');
					idDeparmentlist();

	        	}

			}

		});
	   		
   	});


   	

});