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

   	$('#dataloading').modal('show');
   	idSeriesHeaderlist();

   	function idSeriesHeaderlist() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberApproval.php',
			data: 	{ master_key: "idSeriesHeaderlist"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idSeriesHeaderlist').empty();
				$('#idSeriesHeaderlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});
	}


	$('#idSeriesHeaderlist').on('click','a',function(){

   		var shInformation 	= $(this).attr('id').split('*+*+*');
   		var shKey 			= shInformation[0];
   		var shID 			= shInformation[1];
   		var shCount 		= shInformation[2];
   		var shtmnumber 		= shInformation[3];

   		if(shKey === "unlock"){

			$('#idNewSeriesHeaderModalUnlockID').html(shID);
			$('#idNewSeriesHeaderModalUnlockTitle').html('Unlock '+shtmnumber+' is Ready');
			$('#idNewSeriesHeaderModalUnlock').modal('show');

   		}
	   		
   	});


	$('#idNewSeriesHeaderModalUnlockSave').on('click', function(){

   		var sh_id = $('#idNewSeriesHeaderModalUnlockID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberApproval.php',
			data: 	{ master_key: "idNewSeriesHeaderModalUnlockSave", sh_id: sh_id },
			success: function(data){
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewSeriesHeaderModalUnlock').modal('hide');
		        idSeriesHeaderlist();

			}

		});

   	});

	$('#idSeriesHeaderlist').on('click','button',function(){

   		var shInformation 	= $(this).attr('id').split('*+*+*');
   		var shKey 			= shInformation[0];
   		var shID 			= shInformation[1];
   		var shCount 		= shInformation[2];
   		var shtmnumber 		= shInformation[3];

   		if(shKey === "confirmation"){

			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberApproval.php',
				data: 	{ master_key: "idSeriesHeaderlistConfirmation", shID: shID },
				success: function(data){
					
			        window.open("accountablebookletform_SeriesNumberDetailsApproval.php", "_self");

				}

			});

   		}
	   		
   	});
   

});