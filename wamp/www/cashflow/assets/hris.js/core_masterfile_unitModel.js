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


   	idUnitBrand();
   	idUnitCategory();
   	idUnitModellist();

   	function idUnitCategory() {
   		
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idUnitCategory" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mum_mucID').empty();
				$('#mum_mucID').append(data);
			}

		});

   	}

   	function idUnitBrand() {
   		
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idUnitBrand" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mum_mubID').empty();
				$('#mum_mubID').append(data);
			}

		});

   	}

   	function idUnitModellist() {
   		
   		var idSearchUnitModel = $('#idSearchUnitModel').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_unitModel.php',
			data: 	{ master_key: "idUnitModellist", idSearchUnitModel: idSearchUnitModel },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idUnitModellist').empty();
				$('#idUnitModellist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchUnitModel').on('input',function(){

		idUnitModellist();

	});

	
	$('#idNewUnitModelButton').on('click', function(){

		$('#idNewUnitModelModalTitle').html('New UnitModel');
		$('#mum_id').html('0');
		$('#mum_particular').val('');
		$('#mum_status').val('active');
		// $('#mum_mubID').val('Regular');
		$('#idNewUnitModelModal').modal('show');
	   		
   	});


   	$('#idUnitModellist').on('click','a',function(){

   		var mumInfo 		= $(this).attr('id').split('*+*+*');
   		var mum_Key 		= mumInfo[0];
   		var mum_id 			= mumInfo[1];
   		var mum_particular 	= mumInfo[2];
   		var mum_Count 		= mumInfo[3];
   		var mum_status 		= mumInfo[4];
   		var mum_mubID 		= mumInfo[5];
   		var mum_mucID 		= mumInfo[6];

   		if(mum_Key === "edit"){

   			$('#mum_id').html(mum_id);
			$('#idNewUnitModelModalTitle').html(mum_mubID + ' : ' + mum_particular);
			$('#mum_particular').val(mum_particular);
			$('#mum_status').val(mum_status);
			$('#mum_mubID').val(mum_mubID);
			$('#mum_mucID').val(mum_mucID);
			$('#idNewUnitModelModal').modal('show');

   		}else if(mum_Key === "remove"){

   			if(mum_Count == 0){

   				$('#idNewUnitModelModalConfirmationRemoveID').html(mum_id);
				$('#idNewUnitModelModalConfirmationRemoveTitle').html('UnitModel : '+mum_particular);
				$('#idNewUnitModelModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewUnitModelModalConfirmationRemoveEvent').on('click', function(){

   		var mum_id = $('#idNewUnitModelModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_unitModel.php',
			data: 	{ master_key: "idNewUnitModelModalConfirmationRemoveEvent", mum_id: mum_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewUnitModelModalConfirmationRemove').modal('hide');
		        idUnitModellist();
			}

		});

   	});




   	$('#idNewUnitModelModalSave').on('click', function(){

   		var mum_id 			= $('#mum_id').html();
		var mum_particular 	= $('#mum_particular').val();
		var mum_status 		= $('#mum_status').val();
		var mum_mubID 		= $('#mum_mubID').children(":selected").attr("id");
		var mum_mucID 		= $('#mum_mucID').children(":selected").attr("id");

		if(mum_particular === "" 
			|| mum_status === "" 
				|| mum_status == null 
					|| mum_mubID == 0 || mum_mubID == null 
						|| mum_mucID == 0 || mum_mucID == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewUnitModelModalConfirmationTitle').html('UnitModel : '+mum_particular);
			$('#idNewUnitModelModalConfirmation').modal('show');

		}

   	});

   	$('#idNewUnitModelModalConfirmationEvent').on('click',function(){

   		var mum_id 			= $('#mum_id').html();
		var mum_particular 	= $('#mum_particular').val();
		var mum_status 		= $('#mum_status').val();
		var mum_mubID 		= $('#mum_mubID').children(":selected").attr("id");
		var mum_mucID 		= $('#mum_mucID').children(":selected").attr("id");

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_unitModel.php',
			data: 	{ master_key: "idNewUnitModelModalConfirmationEvent", mum_id:mum_id, 
					mum_particular:mum_particular, mum_status:mum_status, mum_mubID:mum_mubID, mum_mucID:mum_mucID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewUnitModelModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewUnitModelModal').modal('hide');
					idUnitModellist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewUnitModelModal').modal('hide');
					idUnitModellist();

	        	}

			}

		});
	   		
   	});


   	

});