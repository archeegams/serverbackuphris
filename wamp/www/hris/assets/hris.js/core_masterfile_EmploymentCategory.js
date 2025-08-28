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


   	idEmploymentCategorylist();

   	function idEmploymentCategorylist() {
   		
   		var idSearchEmploymentCategory = $('#idSearchEmploymentCategory').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentCategory.php',
			data: 	{ master_key: "idEmploymentCategorylist", idSearchEmploymentCategory: idSearchEmploymentCategory },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idEmploymentCategorylist').empty();
				$('#idEmploymentCategorylist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchEmploymentCategory').on('input',function(){

		idEmploymentCategorylist();

	});

	
	$('#idNewEmploymentCategoryButton').on('click', function(){

		$('#idNewEmploymentCategoryModalTitle').html('New Employment Category');
		$('#mec_id').html('0');
		$('#mec_particular').val('');
		$('#mec_status').val('active');
		$('#idNewEmploymentCategoryModal').modal('show');
	   		
   	});


   	$('#idEmploymentCategorylist').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mdes_Key 		= depInfo[0];
   		var mec_id 			= depInfo[1];
   		var mec_particular 	= depInfo[2];
   		var mec_Count 		= depInfo[3];
   		var mec_status 		= depInfo[4];

   		if(mdes_Key === "edit"){

   			$('#mec_id').html(mec_id);
			$('#idNewEmploymentCategoryModalTitle').html('Employment Category : '+mec_particular);
			$('#mec_particular').val(mec_particular);
			$('#mec_status').val(mec_status);
			$('#idNewEmploymentCategoryModal').modal('show');

   		}else if(mdes_Key === "remove"){

   			if(mec_Count == 0){

   				$('#idNewEmploymentCategoryModalConfirmationRemoveID').html(mec_id);
				$('#idNewEmploymentCategoryModalConfirmationRemoveTitle').html('Employment Category : '+mec_particular);
				$('#idNewEmploymentCategoryModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewEmploymentCategoryModalConfirmationRemoveEvent').on('click', function(){

   		var mec_id = $('#idNewEmploymentCategoryModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentCategory.php',
			data: 	{ master_key: "idNewEmploymentCategoryModalConfirmationRemoveEvent", mec_id: mec_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewEmploymentCategoryModalConfirmationRemove').modal('hide');
		        idEmploymentCategorylist();
			}

		});

   	});




   	$('#idNewEmploymentCategoryModalSave').on('click', function(){

   		var mec_id 		= $('#mec_id').html();
		var mec_particular = $('#mec_particular').val();
		var mec_status 	= $('#mec_status').val();

		if(mec_particular === "" || mec_status === "" || mec_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewEmploymentCategoryModalConfirmationTitle').html('EmploymentCategory : '+mec_particular);
			$('#idNewEmploymentCategoryModalConfirmation').modal('show');

		}

   	});

   	$('#idNewEmploymentCategoryModalConfirmationEvent').on('click',function(){

   		var mec_id 			= $('#mec_id').html();
		var mec_particular 	= $('#mec_particular').val();
		var mec_status 		= $('#mec_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentCategory.php',
			data: 	{ master_key: "idNewEmploymentCategoryModalConfirmationEvent", mec_id:mec_id, 
					mec_particular:mec_particular, mec_status:mec_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewEmploymentCategoryModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewEmploymentCategoryModal').modal('hide');
					idEmploymentCategorylist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewEmploymentCategoryModal').modal('hide');
					idEmploymentCategorylist();

	        	}

			}

		});
	   		
   	});


   	

});