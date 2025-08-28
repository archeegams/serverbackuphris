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


   	idUnitCategorylist();

   	function idUnitCategorylist() {
   		
   		var idSearchUnitCategory = $('#idSearchUnitCategory').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_unitCategory.php',
			data: 	{ master_key: "idUnitCategorylist", idSearchUnitCategory: idSearchUnitCategory },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idUnitCategorylist').empty();
				$('#idUnitCategorylist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchUnitCategory').on('input',function(){

		idUnitCategorylist();

	});

	
	$('#idNewUnitCategoryButton').on('click', function(){

		$('#idNewUnitCategoryModalTitle').html('New Unit Category');
		$('#muc_id').html('0');
		$('#muc_particular').val('');
		$('#muc_status').val('active');
		$('#idNewUnitCategoryModal').modal('show');
	   		
   	});


   	$('#idUnitCategorylist').on('click','a',function(){

   		var mucInfo 		= $(this).attr('id').split('*+*+*');
   		var muc_Key 		= mucInfo[0];
   		var muc_id 			= mucInfo[1];
   		var muc_particular 	= mucInfo[2];
   		var muc_Count 		= mucInfo[3];
   		var muc_status 		= mucInfo[4];

   		if(muc_Key === "edit"){

   			$('#muc_id').html(muc_id);
			$('#idNewUnitCategoryModalTitle').html('Unit Category : '+muc_particular);
			$('#muc_particular').val(muc_particular);
			$('#muc_status').val(muc_status);
			$('#idNewUnitCategoryModal').modal('show');

   		}else if(muc_Key === "remove"){

   			if(muc_Count == 0){

   				$('#idNewUnitCategoryModalConfirmationRemoveID').html(muc_id);
				$('#idNewUnitCategoryModalConfirmationRemoveTitle').html('Unit Category : '+muc_particular);
				$('#idNewUnitCategoryModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewUnitCategoryModalConfirmationRemoveEvent').on('click', function(){

   		var muc_id = $('#idNewUnitCategoryModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_unitCategory.php',
			data: 	{ master_key: "idNewUnitCategoryModalConfirmationRemoveEvent", muc_id: muc_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewUnitCategoryModalConfirmationRemove').modal('hide');
		        idUnitCategorylist();
			}

		});

   	});




   	$('#idNewUnitCategoryModalSave').on('click', function(){

   		var muc_id 		= $('#muc_id').html();
		var muc_particular = $('#muc_particular').val();
		var muc_status 	= $('#muc_status').val();

		if(muc_particular === "" || muc_status === "" || muc_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewUnitCategoryModalConfirmationTitle').html('Unit Category : '+muc_particular);
			$('#idNewUnitCategoryModalConfirmation').modal('show');

		}

   	});

   	$('#idNewUnitCategoryModalConfirmationEvent').on('click',function(){

   		var muc_id 			= $('#muc_id').html();
		var muc_particular 	= $('#muc_particular').val();
		var muc_status 		= $('#muc_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_unitCategory.php',
			data: 	{ master_key: "idNewUnitCategoryModalConfirmationEvent", muc_id:muc_id, 
					muc_particular:muc_particular, muc_status:muc_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewUnitCategoryModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewUnitCategoryModal').modal('hide');
					idUnitCategorylist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewUnitCategoryModal').modal('hide');
					idUnitCategorylist();

	        	}

			}

		});
	   		
   	});


   	

});