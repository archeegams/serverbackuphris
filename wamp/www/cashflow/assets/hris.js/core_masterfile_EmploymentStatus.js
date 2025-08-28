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


   	idEmploymentStatuslist();

   	function idEmploymentStatuslist() {
   		
   		var idSearchEmploymentStatus = $('#idSearchEmploymentStatus').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentStatus.php',
			data: 	{ master_key: "idEmploymentStatuslist", idSearchEmploymentStatus: idSearchEmploymentStatus },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idEmploymentStatuslist').empty();
				$('#idEmploymentStatuslist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchEmploymentStatus').on('input',function(){

		idEmploymentStatuslist();

	});

	
	$('#idNewEmploymentStatusButton').on('click', function(){

		$('#idNewEmploymentStatusModalTitle').html('New Employment Status');
		$('#mes_id').html('0');
		$('#mes_particular').val('');
		$('#mes_status').val('active');
		$('#idNewEmploymentStatusModal').modal('show');
	   		
   	});


   	$('#idEmploymentStatuslist').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mdes_Key 		= depInfo[0];
   		var mes_id 			= depInfo[1];
   		var mes_particular 	= depInfo[2];
   		var mes_Count 		= depInfo[3];
   		var mes_status 		= depInfo[4];

   		if(mdes_Key === "edit"){

   			$('#mes_id').html(mes_id);
			$('#idNewEmploymentStatusModalTitle').html('Employment Status : '+mes_particular);
			$('#mes_particular').val(mes_particular);
			$('#mes_status').val(mes_status);
			$('#idNewEmploymentStatusModal').modal('show');

   		}else if(mdes_Key === "remove"){

   			if(mes_Count == 0){

   				$('#idNewEmploymentStatusModalConfirmationRemoveID').html(mes_id);
				$('#idNewEmploymentStatusModalConfirmationRemoveTitle').html('Employment Status : '+mes_particular);
				$('#idNewEmploymentStatusModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewEmploymentStatusModalConfirmationRemoveEvent').on('click', function(){

   		var mes_id = $('#idNewEmploymentStatusModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentStatus.php',
			data: 	{ master_key: "idNewEmploymentStatusModalConfirmationRemoveEvent", mes_id: mes_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewEmploymentStatusModalConfirmationRemove').modal('hide');
		        idEmploymentStatuslist();
			}

		});

   	});




   	$('#idNewEmploymentStatusModalSave').on('click', function(){

   		var mes_id 		= $('#mes_id').html();
		var mes_particular = $('#mes_particular').val();
		var mes_status 	= $('#mes_status').val();

		if(mes_particular === "" || mes_status === "" || mes_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewEmploymentStatusModalConfirmationTitle').html('EmploymentStatus : '+mes_particular);
			$('#idNewEmploymentStatusModalConfirmation').modal('show');

		}

   	});

   	$('#idNewEmploymentStatusModalConfirmationEvent').on('click',function(){

   		var mes_id 		= $('#mes_id').html();
		var mes_particular = $('#mes_particular').val();
		var mes_status 	= $('#mes_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentStatus.php',
			data: 	{ master_key: "idNewEmploymentStatusModalConfirmationEvent", mes_id:mes_id, 
					mes_particular:mes_particular, mes_status:mes_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewEmploymentStatusModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewEmploymentStatusModal').modal('hide');
					idEmploymentStatuslist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewEmploymentStatusModal').modal('hide');
					idEmploymentStatuslist();

	        	}

			}

		});
	   		
   	});


   	

});