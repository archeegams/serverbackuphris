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


   	idTrackingHeaderlist();

   	function idTrackingHeaderlist() {
   		
   		var idSearchTrackingHeader = $('#idSearchTrackingHeader').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingTrackingHeader.php',
			data: 	{ master_key: "idTrackingHeaderlist", idSearchTrackingHeader: idSearchTrackingHeader },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idTrackingHeaderlist').empty();
				$('#idTrackingHeaderlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchTrackingHeader').on('input',function(){

		idTrackingHeaderlist();

	});

	
	$('#idNewTrackingHeaderButton').on('click', function(){

		$('#idNewTrackingHeaderModalTitle').html('New Category');
		$('#mtkth_id').html('0');
		$('#mtkth_particular').val('');
		$('#mtkth_status').val('active');
		// $('#mtkth_attlog').val('Regular');
		$('#idNewTrackingHeaderModal').modal('show');
	   		
   	});


   	$('#idTrackingHeaderlist').on('click','a',function(){

   		var mtkthInfo 			= $(this).attr('id').split('*+*+*');
   		var mtkth_Key 			= mtkthInfo[0];
   		var mtkth_id 			= mtkthInfo[1];
   		var mtkth_particular 	= mtkthInfo[2];
   		var mtkth_privileges 	= mtkthInfo[3];
   		var mtkth_Count 		= mtkthInfo[4];
   		var mtkth_status 		= mtkthInfo[5];
   		var mtkth_attlog 		= mtkthInfo[6];

   		if(mtkth_Key === "edit"){

   			$('#mtkth_id').html(mtkth_id);
			$('#idNewTrackingHeaderModalTitle').html(mtkth_attlog + ' : ' + mtkth_particular);
			$('#mtkth_particular').val(mtkth_particular);
			$('#mtkth_privileges').val(mtkth_privileges);
			$('#mtkth_status').val(mtkth_status);
			$('#mtkth_attlog').val(mtkth_attlog);
			$('#idNewTrackingHeaderModal').modal('show');

   		}else if(mtkth_Key === "remove"){

   			if(mtkth_Count == 0){

   				$('#idNewTrackingHeaderModalConfirmationRemoveID').html(mtkth_id);
				$('#idNewTrackingHeaderModalConfirmationRemoveTitle').html('Category : '+mtkth_particular);
				$('#idNewTrackingHeaderModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewTrackingHeaderModalConfirmationRemoveEvent').on('click', function(){

   		var mtkth_id = $('#idNewTrackingHeaderModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingTrackingHeader.php',
			data: 	{ master_key: "idNewTrackingHeaderModalConfirmationRemoveEvent", mtkth_id: mtkth_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewTrackingHeaderModalConfirmationRemove').modal('hide');
		        idTrackingHeaderlist();
			}

		});

   	});




   	$('#idNewTrackingHeaderModalSave').on('click', function(){

   		var mtkth_id 			= $('#mtkth_id').html();
		var mtkth_particular 	= $('#mtkth_particular').val();
		var mtkth_status 		= $('#mtkth_status').val();
		var mtkth_attlog 		= $('#mtkth_attlog').val();
		var mtkth_privileges 	= $('#mtkth_privileges').val();
		

		if(mtkth_particular === "" || mtkth_status === "" || mtkth_status == null || 
			mtkth_attlog === "" || mtkth_attlog == null || 
				mtkth_privileges === "" || mtkth_privileges == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewTrackingHeaderModalConfirmationTitle').html('Category : '+mtkth_particular);
			$('#idNewTrackingHeaderModalConfirmation').modal('show');

		}

   	});

   	$('#idNewTrackingHeaderModalConfirmationEvent').on('click',function(){

   		var mtkth_id 			= $('#mtkth_id').html();
		var mtkth_particular 	= $('#mtkth_particular').val();
		var mtkth_status 		= $('#mtkth_status').val();
		var mtkth_attlog 		= $('#mtkth_attlog').val();
		var mtkth_privileges 	= $('#mtkth_privileges').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingTrackingHeader.php',
			data: 	{ master_key: "idNewTrackingHeaderModalConfirmationEvent", mtkth_id:mtkth_id, 
					mtkth_particular:mtkth_particular, mtkth_status:mtkth_status, mtkth_attlog:mtkth_attlog, 
					mtkth_privileges:mtkth_privileges },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewTrackingHeaderModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewTrackingHeaderModal').modal('hide');
					idTrackingHeaderlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewTrackingHeaderModal').modal('hide');
					idTrackingHeaderlist();

	        	}

			}

		});
	   		
   	});


   	

});