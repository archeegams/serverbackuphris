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

   	idActivitieslist();

   	function idActivitieslist() {
   		
   		var idSearchActivities = $('#idSearchActivities').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingActivities.php',
			data: 	{ master_key: "idActivitieslist", idSearchActivities: idSearchActivities },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idActivitieslist').empty();
				$('#idActivitieslist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchActivities').on('input',function(){

		idActivitieslist();

	});

	
	$('#idNewActivitiesButton').on('click', function(){

		$('#idNewActivitiesModalTitle').html('New Activities');
		$('#mtka_id').html('0');
		$('#mtka_particular').val('');
		$('#mtka_numdays').val('0');
		$('#mtka_status').val('active');
		$('#mtka_code').val('');
		$('#idNewActivitiesModal').modal('show');
	   		
   	});


   	$('#idActivitieslist').on('click','a',function(){

   		var mtkaInfo 		= $(this).attr('id').split('*+*+*');
   		var mtka_Key 		= mtkaInfo[0];
   		var mtka_id 		= mtkaInfo[1];
   		var mtka_particular = mtkaInfo[2];
   		var mtka_Count 		= mtkaInfo[3];
   		var mtka_status 	= mtkaInfo[4];
   		var mtka_type 		= mtkaInfo[5];
   		var mtka_code 		= mtkaInfo[6];
   		var mtka_privileges = mtkaInfo[7];
   		var mtka_numdays 	= mtkaInfo[8];


   		if(mtka_Key === "edit"){

   			$('#mtka_id').html(mtka_id);
			$('#idNewActivitiesModalTitle').html(mtka_type + ' : ' + mtka_particular);
			$('#mtka_particular').val(mtka_particular);
			$('#mtka_status').val(mtka_status);
			$('#mtka_type').val(mtka_type);
			$('#mtka_code').val(mtka_code);
			$('#mtka_privileges').val(mtka_privileges);
			$('#mtka_numdays').val(mtka_numdays);
			$('#idNewActivitiesModal').modal('show');

   		}else if(mtka_Key === "remove"){

   			if(mtka_Count == 0){

   				$('#idNewActivitiesModalConfirmationRemoveID').html(mtka_id);
				$('#idNewActivitiesModalConfirmationRemoveTitle').html('Activities : '+mtka_particular);
				$('#idNewActivitiesModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewActivitiesModalConfirmationRemoveEvent').on('click', function(){

   		var mtka_id = $('#idNewActivitiesModalConfirmationRemoveID').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingActivities.php',
			data: 	{ master_key: "idNewActivitiesModalConfirmationRemoveEvent", mtka_id: mtka_id },
			success: function(data){
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewActivitiesModalConfirmationRemove').modal('hide');
		        idActivitieslist();
			}

		});

   	});




   	$('#idNewActivitiesModalSave').on('click', function(){

   		var mtka_id 		= $('#mtka_id').html();
		var mtka_particular = $('#mtka_particular').val();
		var mtka_status 	= $('#mtka_status').val();
		var mtka_type 		= $('#mtka_type').val();
		var mtka_code 		= $('#mtka_code').val();
		var mtka_privileges = $('#mtka_privileges').val();
		var mtka_numdays 	= $('#mtka_numdays').val();

		if(mtka_particular === "" || mtka_status === "" || mtka_status == null 
				|| mtka_type === "" || mtka_type == null || mtka_code === "" || mtka_privileges == null  || mtka_numdays == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewActivitiesModalConfirmationTitle').html('Activities : '+mtka_particular);
			$('#idNewActivitiesModalConfirmation').modal('show');

		}

   	});

   	$('#idNewActivitiesModalConfirmationEvent').on('click',function(){

   		var mtka_id 		= $('#mtka_id').html();
		var mtka_particular = $('#mtka_particular').val();
		var mtka_status 	= $('#mtka_status').val();
		var mtka_type 		= $('#mtka_type').val();
		var mtka_code 		= $('#mtka_code').val();
		var mtka_privileges = $('#mtka_privileges').val();
		var mtka_numdays 	= $('#mtka_numdays').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingActivities.php',
			data: 	{ master_key: "idNewActivitiesModalConfirmationEvent", mtka_id:mtka_id, 
					mtka_particular:mtka_particular, mtka_status:mtka_status, mtka_type:mtka_type, 
					mtka_code:mtka_code, mtka_privileges:mtka_privileges, mtka_numdays:mtka_numdays },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewActivitiesModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewActivitiesModal').modal('hide');
					idActivitieslist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewActivitiesModal').modal('hide');
					idActivitieslist();

	        	}

			}

		});
	   		
   	});


   	

});