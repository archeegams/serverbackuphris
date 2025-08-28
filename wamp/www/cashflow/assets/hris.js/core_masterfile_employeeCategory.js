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


   	idEmpCategorylist();

   	function idEmpCategorylist() {
   		
   		var idSearchEmpCategory = $('#idSearchEmpCategory').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_employeeCategory.php',
			data: 	{ master_key: "idEmpCategorylist", idSearchEmpCategory: idSearchEmpCategory },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idEmpCategorylist').empty();
				$('#idEmpCategorylist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchEmpCategory').on('input',function(){

		idEmpCategorylist();

	});

	
	$('#idNewEmpCategoryButton').on('click', function(){

		$('#idNewEmpCategoryModalTitle').html('New Employee Category');
		$('#mec_id').html('0');
		$('#mec_particular').val('');
		$('#mec_status').val('active');
		$('#idNewEmpCategoryModal').modal('show');
	   		
   	});


   	$('#idEmpCategorylist').on('click','a',function(){

   		var mecInfo 		= $(this).attr('id').split('*+*+*');
   		var mec_Key 		= mecInfo[0];
   		var mec_id 			= mecInfo[1];
   		var mec_particular 	= mecInfo[2];
   		var mec_Count 		= mecInfo[3];
   		var mec_status 		= mecInfo[4];

   		if(mec_Key === "edit"){

   			$('#mec_id').html(mec_id);
			$('#idNewEmpCategoryModalTitle').html('Employee Category : '+mec_particular);
			$('#mec_particular').val(mec_particular);
			$('#mec_status').val(mec_status);
			$('#idNewEmpCategoryModal').modal('show');

   		}else if(mec_Key === "remove"){

   			if(mec_Count == 0){

   				$('#idNewEmpCategoryModalConfirmationRemoveID').html(mec_id);
				$('#idNewEmpCategoryModalConfirmationRemoveTitle').html('Employee Category : '+mec_particular);
				$('#idNewEmpCategoryModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewEmpCategoryModalConfirmationRemoveEvent').on('click', function(){

   		var mec_id = $('#idNewEmpCategoryModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_employeeCategory.php',
			data: 	{ master_key: "idNewEmpCategoryModalConfirmationRemoveEvent", mec_id: mec_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewEmpCategoryModalConfirmationRemove').modal('hide');
		        idEmpCategorylist();
			}

		});

   	});




   	$('#idNewEmpCategoryModalSave').on('click', function(){

   		var mec_id 			= $('#mec_id').html();
		var mec_particular 	= $('#mec_particular').val();
		var mec_status 		= $('#mec_status').val();

		if(mec_particular === "" || mec_status === "" || mec_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewEmpCategoryModalConfirmationTitle').html('Employee Category : '+mec_particular);
			$('#idNewEmpCategoryModalConfirmation').modal('show');

		}

   	});

   	$('#idNewEmpCategoryModalConfirmationEvent').on('click',function(){

   		var mec_id 			= $('#mec_id').html();
		var mec_particular 	= $('#mec_particular').val();
		var mec_status 		= $('#mec_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_employeeCategory.php',
			data: 	{ master_key: "idNewEmpCategoryModalConfirmationEvent", mec_id:mec_id, 
					mec_particular:mec_particular, mec_status:mec_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewEmpCategoryModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewEmpCategoryModal').modal('hide');
					idEmpCategorylist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewEmpCategoryModal').modal('hide');
					idEmpCategorylist();

	        	}

			}

		});
	   		
   	});


   	

});