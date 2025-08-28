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


   	idYearslist();

   	function idYearslist() {
   	
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingYears.php',
			data: 	{ master_key: "idYearslist", },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idYearslist').empty();
				$('#idYearslist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idYearslist').on('click','button',function(){

   		var mtkyInfo 			= $(this).attr('id').split('*+*+*');
   		var mtky_Key 			= mtkyInfo[0];
   		var mtky_id 			= mtkyInfo[1];
   		var mtky_Year 			= mtkyInfo[2];

   		if(mtky_Key === "createTable"){

   			$('#idCreateTableConfirmationYear').html(mtky_Year);
			$('#idCreateTableConfirmationTitle').html('Table Name : '+mtky_id);
			$('#idCreateTableConfirmationTabbleName').html(mtky_id);
			$('#idCreateTableConfirmation').modal('show');

   		}else if(mtky_Key === "generateAttlog"){
   			alert(mtky_Key);
   			// if(mtky_Count == 0){

   			// 	$('#idNewYearsModalConfirmationRemoveID').html(mtky_id);
			// 	$('#idNewYearsModalConfirmationRemoveTitle').html('Years : '+mtky_year);
			// 	$('#idNewYearsModalConfirmationRemove').modal('show');

   			// }else{

   			// 	$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
			// 	$('#idErrorModal').modal('show');
			// 	ErrorTimer = 0;

   			// }

   		}
	   		
   	});

   	$('#idCreateTableConfirmationEvent').on('click', function(){

   		var mtky_tableName 	= $('#idCreateTableConfirmationTabbleName').html();
   		var mtky_year 		= $('#idCreateTableConfirmationYear').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingYears.php',
			data: 	{ master_key: "idCreateTableConfirmationEvent", mtky_tableName: mtky_tableName, mtky_year:mtky_year },
			success: function(data){
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idCreateTableConfirmation').modal('hide');
		        idYearslist();
			}

		});

   	});




   	$('#idNewYearsModalSave').on('click', function(){

   		var mtky_id 		= $('#mtky_id').html();
		var mtky_year = $('#mtky_year').val();
		var mtky_status 	= $('#mtky_status').val();

		if(mtky_year === "" || mtky_status === "" || mtky_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewYearsModalConfirmationTitle').html('Years : '+mtky_year);
			$('#idNewYearsModalConfirmation').modal('show');

		}

   	});

   	$('#idNewYearsModalConfirmationEvent').on('click',function(){

   		var mtky_id 		= $('#mtky_id').html();
		var mtky_year = $('#mtky_year').val();
		var mtky_status 	= $('#mtky_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingYears.php',
			data: 	{ master_key: "idNewYearsModalConfirmationEvent", mtky_id:mtky_id, 
					mtky_year:mtky_year, mtky_status:mtky_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewYearsModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewYearsModal').modal('hide');
					idYearslist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewYearsModal').modal('hide');
					idYearslist();

	        	}

			}

		});
	   		
   	});


   	

});