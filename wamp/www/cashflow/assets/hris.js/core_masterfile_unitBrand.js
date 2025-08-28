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


   	idUnitBrandlist();

   	function idUnitBrandlist() {
   		
   		var idSearchUnitBrand = $('#idSearchUnitBrand').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_unitBrand.php',
			data: 	{ master_key: "idUnitBrandlist", idSearchUnitBrand: idSearchUnitBrand },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idUnitBrandlist').empty();
				$('#idUnitBrandlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchUnitBrand').on('input',function(){

		idUnitBrandlist();

	});

	
	$('#idNewUnitBrandButton').on('click', function(){

		$('#idNewUnitBrandModalTitle').html('New Unit Brand');
		$('#mub_id').html('0');
		$('#mub_particular').val('');
		$('#mub_status').val('active');
		$('#idNewUnitBrandModal').modal('show');
	   		
   	});


   	$('#idUnitBrandlist').on('click','a',function(){

   		var mubInfo 		= $(this).attr('id').split('*+*+*');
   		var mub_Key 		= mubInfo[0];
   		var mub_id 			= mubInfo[1];
   		var mub_particular 	= mubInfo[2];
   		var mub_Count 		= mubInfo[3];
   		var mub_status 		= mubInfo[4];

   		if(mub_Key === "edit"){

   			$('#mub_id').html(mub_id);
			$('#idNewUnitBrandModalTitle').html('Unit Brand : '+mub_particular);
			$('#mub_particular').val(mub_particular);
			$('#mub_status').val(mub_status);
			$('#idNewUnitBrandModal').modal('show');

   		}else if(mub_Key === "remove"){

   			if(mub_Count == 0){

   				$('#idNewUnitBrandModalConfirmationRemoveID').html(mub_id);
				$('#idNewUnitBrandModalConfirmationRemoveTitle').html('Unit Brand : '+mub_particular);
				$('#idNewUnitBrandModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewUnitBrandModalConfirmationRemoveEvent').on('click', function(){

   		var mub_id = $('#idNewUnitBrandModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_unitBrand.php',
			data: 	{ master_key: "idNewUnitBrandModalConfirmationRemoveEvent", mub_id: mub_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewUnitBrandModalConfirmationRemove').modal('hide');
		        idUnitBrandlist();
			}

		});

   	});




   	$('#idNewUnitBrandModalSave').on('click', function(){

   		var mub_id 		= $('#mub_id').html();
		var mub_particular = $('#mub_particular').val();
		var mub_status 	= $('#mub_status').val();

		if(mub_particular === "" || mub_status === "" || mub_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewUnitBrandModalConfirmationTitle').html('Unit Brand : '+mub_particular);
			$('#idNewUnitBrandModalConfirmation').modal('show');

		}

   	});

   	$('#idNewUnitBrandModalConfirmationEvent').on('click',function(){

   		var mub_id 			= $('#mub_id').html();
		var mub_particular 	= $('#mub_particular').val();
		var mub_status 		= $('#mub_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_unitBrand.php',
			data: 	{ master_key: "idNewUnitBrandModalConfirmationEvent", mub_id:mub_id, 
					mub_particular:mub_particular, mub_status:mub_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewUnitBrandModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewUnitBrandModal').modal('hide');
					idUnitBrandlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewUnitBrandModal').modal('hide');
					idUnitBrandlist();

	        	}

			}

		});
	   		
   	});


   	

});