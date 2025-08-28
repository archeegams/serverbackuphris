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
   	shInformation();
   	shd_maID();
   	idNewSeriesNumberList();

   	function shd_maID() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idAccountableForm" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#shd_maID').empty();
				$('#shd_maID').append(data);
			}

		});

   	}

   	function shInformation() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberDetails.php',
			data: 	{ master_key: "shInformation" },
			success: function(data){
				// alert(data);
				// console.log(data);
				var shInformation = data.split('*+*+*');
				$('#sh_serial').html(shInformation[0]);
				$('#sh_periodDate').html(shInformation[1]);
				$('#shInformationCompany').html(shInformation[2]);
				$('#shd_shID').html(shInformation[3]);
				// $('#sh_compID').empty();
				// $('#sh_compID').append(data);
				// $('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}


   	$('#idNewSeriesNumberNewBtn').on('click', function(){

		$('#idNewSeriesNumberTitle').html('New Series Number Accountable');
		$('#shd_id').html('0');
		$('#sh_compID').val('Select Your Company');
		$('#sh_branchID').val('Select Your Branch');
		$('#idNewSeriesNumber').modal('show');
	   		
   	});

   	$('#idNewSeriesNumberPubBtn').on('click', function(){

   		$shd_counter = $('#shd_counter').html();

   		if($shd_counter == 0){

   			$('#idErrorMessage').html('Data-Relation : Zero Entry not Allowed to Publish');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

   		}else{

   			$('#idNewSeriesNumberPublishTitle').html('Series Number Publish is Ready');
			$('#idNewSeriesNumberPublish').modal('show');
   		}
			
	   		
   	});

   	$('#idNewSeriesNumberPublishSave').on('click', function(){

   		var shd_shID = $('#shd_shID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberDetails.php',
			data: 	{ master_key: "idNewSeriesNumberPublishSave", shd_shID: shd_shID },
			success: function(data){
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewSeriesNumberPublish').modal('hide');
		        window.open("accountablebookletform_SeriesNumber.php", "_self");

			}

		});

   	});


   	$('#idNewSeriesNumberSave').on('click', function(){

   		var shd_id 				= $('#shd_id').html();
   		var shd_shID 			= $('#shd_shID').html();
		var shd_maID 			= $('#shd_maID').children(":selected").attr("id");
		var shd_seriesPrefix 	= $('#shd_seriesPrefix').val();
		var shd_seriesStart 	= $('#shd_seriesStart').val();
		var shd_seriesEnd 		= $('#shd_seriesEnd').val();

		if(shd_seriesStart === "" || shd_seriesEnd === "" || shd_maID == 0 || shd_maID == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields are not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewSeriesNumberConfirmationTitle').html('Series Number '+ shd_seriesStart +'-'+shd_seriesEnd+' is Ready');
			$('#idNewSeriesNumberConfirmation').modal('show');

		}

   	});

   	$('#idNewSeriesNumberConfirmationSave').on('click',function(){

   		var shd_id 				= $('#shd_id').html();
   		var shd_shID 			= $('#shd_shID').html();
		var shd_maID 			= $('#shd_maID').children(":selected").attr("id");
		var shd_seriesPrefix 	= $('#shd_seriesPrefix').val();
		var shd_seriesStart 	= $('#shd_seriesStart').val();
		var shd_seriesEnd 		= $('#shd_seriesEnd').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberDetails.php',
			data: 	{ master_key: "idNewSeriesNumberConfirmationSave", shd_id:shd_id, shd_shID:shd_shID, shd_maID:shd_maID, 
					shd_seriesPrefix:shd_seriesPrefix, shd_seriesStart:shd_seriesStart, shd_seriesEnd:shd_seriesEnd, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewSeriesNumberConfirmation').modal('hide');
	        	if(data === "success"){
	        		
	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewSeriesNumber').modal('hide');
					idNewSeriesNumberList();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewSeriesNumber').modal('hide');
					idNewSeriesNumberList();

				}else if(data === "error"){

	        		$('#idErrorMessage').html('Data-Relation : Error, Double check Series Number');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}

			}

		});
	   		
   	});


   	function idNewSeriesNumberList() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberDetails.php',
			data: 	{ master_key: "idNewSeriesNumberList", },
			success: function(data){
				// alert(data);
				// console.log(data);
				var idSeriesNumberList = data.split('#*#*#');
				$('#idNewSeriesNumberList').empty();
				$('#idNewSeriesNumberList').append(idSeriesNumberList[0]);
				$('#shd_counter').html(idSeriesNumberList[1]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});
	}

	$('#idNewSeriesNumberList').on('click','a',function(){

   		var shdInformation 		= $(this).attr('id').split('*+*+*');
   		var shKey 				= shdInformation[0];
   		var shdID 				= shdInformation[1];
   		var shID 				= shdInformation[2];
   		var shd_maID 			= shdInformation[3];
   		var shd_seriesPrefix 	= shdInformation[4];
   		var shd_seriesStart 	= shdInformation[5];
   		var shd_seriesEnd 		= shdInformation[6];

   		if(shKey === "edit"){

			$('#idNewSeriesNumberTitle').html(shd_maID);
			$('#shd_id').html(shdID);
			$('#shd_maID').val(shd_maID);
			$('#shd_seriesPrefix').val(shd_seriesPrefix);
			$('#shd_seriesStart').val(shd_seriesStart);
			$('#shd_seriesEnd').val(shd_seriesEnd);
			$('#idNewSeriesNumber').modal('show');

   		}else if(shKey === "remove"){

			$('#idNewSeriesNumberRemoveID').html(shdID);
			$('#idNewSeriesNumberRemoveTitle').html('Deletion #'+shdID+ ' is Ready');
			$('#idNewSeriesNumberRemove').modal('show');

		}else if(shKey === "cancelgenerated"){
			// diri ko last touch
			$('#idNewSeriesNumberRemoveID').html(shdID);
			$('#idNewSeriesNumberRemoveTitle').html('Deletion #'+shdID+ ' is Ready');
			$('#idNewSeriesNumberRemove').modal('show');

   		}
	   		
   	});


	$('#idNewSeriesNumberRemoveSave').on('click', function(){

   		var shd_id = $('#idNewSeriesNumberRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberDetails.php',
			data: 	{ master_key: "idNewSeriesNumberRemoveSave", shd_id: shd_id },
			success: function(data){

				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewSeriesNumberRemove').modal('hide');
		        idNewSeriesNumberList();

			}

		});

   	});

});