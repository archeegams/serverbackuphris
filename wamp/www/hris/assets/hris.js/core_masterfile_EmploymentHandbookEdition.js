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

   	// $('#dataloading').modal('show');
   	// $('#dataloadingTitle').html('Please Wait!');

   	idHandbookEditionlist();

   	function idHandbookEditionlist() {
   		
   		var idHandbookEditionSearch = $('#idHandbookEditionSearch').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentHandbookEdition.php',
			data: 	{ master_key: "idHandbookEditionlist", idHandbookEditionSearch: idHandbookEditionSearch },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idHandbookEditionlist').empty();
				$('#idHandbookEditionlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idHandbookEditionSearch').on('input',function(){

		idHandbookEditionlist();

	});

	
	$('#idHandbookEditionNewBtn').on('click', function(){

		$('#idHandbookEditionModalTitle').html('New Edition');
		$('#hbe_id').html('0');
		$('#hbe_particular').val('');
		$('#hbe_status').val('active');
		$('#idHandbookEditionModal').modal('show');
	   		
   	});


   	$('#idHandbookEditionlist').on('click','a',function(){

   		var hbeInfo 		= $(this).attr('id').split('*+*+*');
   		var hbe_Key 		= hbeInfo[0];
   		var hbe_id 			= hbeInfo[1];
   		var hbe_particular 	= hbeInfo[2];
   		var hbe_Count 		= hbeInfo[3];
   		var hbe_status 		= hbeInfo[4];

   		if(hbe_Key === "edit"){

   			$('#hbe_id').html(hbe_id);
			$('#idHandbookEditionModalTitle').html('Edition : '+hbe_particular);
			$('#hbe_particular').val(hbe_particular);
			$('#hbe_status').val(hbe_status);
			$('#idHandbookEditionModal').modal('show');

   		}else if(hbe_Key === "remove"){

   			if(hbe_Count == 0){

   				$('#idHandbookEditionModalRemoveID').html(hbe_id);
				$('#idHandbookEditionModalRemoveTitle').html('Edition : '+hbe_particular);
				$('#idHandbookEditionModalRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idHandbookEditionModalRemoveEvent').on('click', function(){

   		var hbe_id = $('#idHandbookEditionModalRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentHandbookEdition.php',
			data: 	{ master_key: "idHandbookEditionModalRemoveEvent", hbe_id: hbe_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idHandbookEditionModalRemove').modal('hide');
		        idHandbookEditionlist();
			}

		});

   	});




   	$('#idHandbookEditionModalSave').on('click', function(){

   		var hbe_id 			= $('#hbe_id').html();
		var hbe_particular 	= $('#hbe_particular').val();
		var hbe_status 		= $('#hbe_status').val();

		if(hbe_particular === "" || hbe_status === "" || hbe_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idHandbookEditionModalConfirmationTitle').html('Edition : '+hbe_particular);
			$('#idHandbookEditionModalConfirmation').modal('show');

		}

   	});

   	$('#idHandbookEditionModalConfirmationEvent').on('click',function(){

   		var hbe_id 			= $('#hbe_id').html();
		var hbe_particular 	= $('#hbe_particular').val();
		var hbe_status 		= $('#hbe_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentHandbookEdition.php',
			data: 	{ master_key: "idHandbookEditionModalConfirmationEvent", hbe_id:hbe_id, 
					hbe_particular:hbe_particular, hbe_status:hbe_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idHandbookEditionModal').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idHandbookEditionModalConfirmation').modal('hide');
					idHandbookEditionlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idHandbookEditionModalConfirmation').modal('hide');
					idHandbookEditionlist();

	        	}

			}

		});
	   		
   	});


   	

});