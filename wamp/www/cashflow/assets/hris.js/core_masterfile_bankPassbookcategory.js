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

   	$('#dataloadingTitle').html("Please Wait!");
	$('#dataloading').modal('show');

   	listofmasterfilepassbookcategory();

   	function listofmasterfilepassbookcategory() {
   		
   		var mpbcategorysearch = $('#mpbcategorysearch').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankPassbookcategory.php',
			data: 	{ master_key: "listofmasterfilepassbookcategory", mpbcategorysearch: mpbcategorysearch },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#listofmasterfilepassbookcategory').empty();
				$('#listofmasterfilepassbookcategory').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#mpbcategorysearch').on('input',function(){

		listofmasterfilepassbookcategory();

	});

	
	$('#idmpbcategoryNewbtn').on('click', function(){

		$('#idmpassbookcategoryModalTitle').html('New Bank Passbook Type');
		$('#mpbc_id').html('0');
		$('#mpbc_particular').val('');
		$('#mpbc_status').val('active');
		$('#idmpassbookcategoryModal').modal('show');
	   		
   	});


   	$('#listofmasterfilepassbookcategory').on('click','a',function(){

   		var mpbcategory 	= $(this).attr('id').split('*+*+*');
   		var mpbc_Key 		= mpbcategory[0];
   		var mpbc_id 		= mpbcategory[1];
   		var mpbc_particular = mpbcategory[2];
   		var mpbc_historycnt = mpbcategory[3];
   		var mpbc_status 	= mpbcategory[4];

   		if(mpbc_Key === "edit"){

   			$('#mpbc_id').html(mpbc_id);
			$('#idmpassbookcategoryModalTitle').html('Type : '+mpbc_particular);
			$('#mpbc_particular').val(mpbc_particular);
			$('#mpbc_status').val(mpbc_status);
			$('#idmpassbookcategoryModal').modal('show');

   		}else if(mpbc_Key === "remove"){

   			if(mpbc_historycnt == 0){

   				$('#idmpassbookcategoryModalConfirmationRemoveID').html(mpbc_id);
				$('#idmpassbookcategoryModalConfirmationRemoveTitle').html('Type : '+mpbc_particular);
				$('#idmpassbookcategoryModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idmpassbookcategoryModalConfirmationRemoveEvent').on('click', function(){

   		var mpbc_id = $('#idmpassbookcategoryModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankPassbookcategory.php',
			data: 	{ master_key: "idmpassbookcategoryModalConfirmationRemoveEvent", mpbc_id: mpbc_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idmpassbookcategoryModalConfirmationRemove').modal('hide');
		        listofmasterfilepassbookcategory();
			}

		});

   	});




   	$('#idmpassbookcategoryModalSave').on('click', function(){

   		var mpbc_id 		= $('#mpbc_id').html();
		var mpbc_particular = $('#mpbc_particular').val();
		var mpbc_status 	= $('#mpbc_status').val();

		if(mpbc_particular === "" || mpbc_status === "" || mpbc_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idmpassbookcategoryModalConfirmationTitle').html('Back Name : '+mpbc_particular);
			$('#idmpassbookcategoryModalConfirmation').modal('show');

		}

   	});

   	$('#idmpassbookcategoryModalConfirmationEvent').on('click',function(){

   		var mpbc_id 		= $('#mpbc_id').html();
		var mpbc_particular = $('#mpbc_particular').val();
		var mpbc_status 	= $('#mpbc_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankPassbookcategory.php',
			data: 	{ master_key: "idmpassbookcategoryModalConfirmationEvent", mpbc_id:mpbc_id, 
					mpbc_particular:mpbc_particular, mpbc_status:mpbc_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idmpassbookcategoryModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idmpassbookcategoryModal').modal('hide');
					listofmasterfilepassbookcategory();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idmpassbookcategoryModal').modal('hide');
					listofmasterfilepassbookcategory();

	        	}

			}

		});
	   		
   	});


   	

});