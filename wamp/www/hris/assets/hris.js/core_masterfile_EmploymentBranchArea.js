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


   	idBranchArealist();

   	function idBranchArealist() {
   		
   		var idSearchBranchArea = $('#idSearchBranchArea').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentBranchArea.php',
			data: 	{ master_key: "idBranchArealist", idSearchBranchArea: idSearchBranchArea },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idBranchArealist').empty();
				$('#idBranchArealist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchBranchArea').on('input',function(){

		idBranchArealist();

	});

	
	$('#idNewBranchAreaButton').on('click', function(){

		$('#idNewBranchAreaModalTitle').html('New Branch Area');
		$('#ba_id').html('0');
		$('#ba_area').val('');
		$('#ba_minimum').val('');
		$('#ba_increase').val('');
		$('#idNewBranchAreaModal').modal('show');
	   		
   	});


   	$('#idBranchArealist').on('click','a',function(){

   		var baInfo 		= $(this).attr('id').split('*+*+*');
   		var baKey 		= baInfo[0];
   		var baID 		= baInfo[1];
   		var baName 		= baInfo[2];
   		var baCount 	= baInfo[3];
   		var baMinimum 	= baInfo[4];
   		var baIncrease 	= baInfo[5];

   		if(baKey === "edit"){

   			$('#ba_id').html(baID);
			$('#idNewBranchAreaModalTitle').html('Area : '+baName);
			$('#ba_area').val(baName);
			$('#ba_minimum').val(baMinimum);
			$('#ba_increase').val(baIncrease);
			$('#comp_status').val(baCount);
			$('#idNewBranchAreaModal').modal('show');

   		}else if(baKey === "remove"){

   			if(baCount == 0){

   				$('#idNewBranchAreaModalConfirmationRemoveID').html(baID);
				$('#idNewBranchAreaModalConfirmationRemoveTitle').html('Area : '+baName);
				$('#idNewBranchAreaModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewBranchAreaModalConfirmationRemoveEvent').on('click', function(){

   		var ba_id = $('#idNewBranchAreaModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentBranchArea.php',
			data: 	{ master_key: "idNewBranchAreaModalConfirmationRemoveEvent", ba_id: ba_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewBranchAreaModalConfirmationRemove').modal('hide');
		        idBranchArealist();
			}

		});

   	});

   	$('#idNewBranchAreaModalSave').on('click', function(){

   		var ba_id 		= $('#ba_id').html();
		var ba_area 	= $('#ba_area').val();
		var ba_minimum 	= $('#ba_minimum').val();
		var ba_increase = $('#ba_increase').val();

		if(ba_area === "" || ba_minimum == 0 || ba_increase == 0){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewBranchAreaModalConfirmationTitle').html('Area : '+ba_area);
			$('#idNewBranchAreaModalConfirmation').modal('show');

		}

   	});

   	$('#idNewBranchAreaModalConfirmationEvent').on('click',function(){

   		var ba_id 		= $('#ba_id').html();
		var ba_area 	= $('#ba_area').val();
		var ba_minimum 	= $('#ba_minimum').val();
		var ba_increase = $('#ba_increase').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentBranchArea.php',
			data: 	{ master_key: "idNewBranchAreaModalConfirmationEvent", ba_id:ba_id, ba_area:ba_area, 
					ba_minimum:ba_minimum, ba_increase:ba_increase, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewBranchAreaModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewBranchAreaModal').modal('hide');
					idBranchArealist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewBranchAreaModal').modal('hide');
					idBranchArealist();

	        	}

			}

		});
	   		
   	});

});