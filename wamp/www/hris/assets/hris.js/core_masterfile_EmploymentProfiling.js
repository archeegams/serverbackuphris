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


   	idProfilinglist();

   	function idProfilinglist() {
   		
   		var idSearchProfiling = $('#idSearchProfiling').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentProfiling.php',
			data: 	{ master_key: "idProfilinglist", idSearchProfiling: idSearchProfiling },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idProfilinglist').empty();
				$('#idProfilinglist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchProfiling').on('input',function(){

		idProfilinglist();

	});

	
	$('#idNewProfilingButton').on('click', function(){

		$('#idNewProfilingModalTitle').html('New Profiling');
		$('#prof_id').html('0');
		$('#prof_particular').val('');
		$('#prof_status').val('active');
		$('#idNewProfilingModal').modal('show');
	   		
   	});


   	$('#idProfilinglist').on('click','a',function(){

   		var depInfo 			= $(this).attr('id').split('*+*+*');
   		var mdep_Key 			= depInfo[0];
   		var prof_id 			= depInfo[1];
   		var prof_particular 	= depInfo[2];
   		var mdep_Count 			= depInfo[3];
   		var prof_status 		= depInfo[4];

   		if(mdep_Key === "edit"){

   			$('#prof_id').html(prof_id);
			$('#idNewProfilingModalTitle').html('Profiling : '+prof_particular);
			$('#prof_particular').val(prof_particular);
			$('#prof_status').val(prof_status);
			$('#idNewProfilingModal').modal('show');

   		}else if(mdep_Key === "remove"){

   			if(mdep_Count == 0){

   				$('#idNewProfilingModalConfirmationRemoveID').html(prof_id);
				$('#idNewProfilingModalConfirmationRemoveTitle').html('Profiling : '+prof_particular);
				$('#idNewProfilingModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewProfilingModalConfirmationRemoveEvent').on('click', function(){

   		var prof_id = $('#idNewProfilingModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentProfiling.php',
			data: 	{ master_key: "idNewProfilingModalConfirmationRemoveEvent", prof_id: prof_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewProfilingModalConfirmationRemove').modal('hide');
		        idProfilinglist();
			}

		});

   	});




   	$('#idNewProfilingModalSave').on('click', function(){

   		var prof_id 		= $('#prof_id').html();
		var prof_particular = $('#prof_particular').val();
		var prof_status 	= $('#prof_status').val();

		if(prof_particular === "" || prof_status === "" || prof_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewProfilingModalConfirmationTitle').html('Profiling : '+prof_particular);
			$('#idNewProfilingModalConfirmation').modal('show');

		}

   	});

   	$('#idNewProfilingModalConfirmationEvent').on('click',function(){

   		var prof_id 		= $('#prof_id').html();
		var prof_particular = $('#prof_particular').val();
		var prof_status 	= $('#prof_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentProfiling.php',
			data: 	{ master_key: "idNewProfilingModalConfirmationEvent", prof_id:prof_id, 
					prof_particular:prof_particular, prof_status:prof_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewProfilingModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewProfilingModal').modal('hide');
					idProfilinglist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewProfilingModal').modal('hide');
					idProfilinglist();

	        	}

			}

		});
	   		
   	});


   	

});