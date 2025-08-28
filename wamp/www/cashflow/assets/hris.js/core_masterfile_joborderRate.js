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
   	$('#dataloadingTitle').html("Please Wait!");

   	idUnitBrand();
   	idRateList();

   	function idUnitBrand() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idUnitBrand"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idUnitBrand').empty();
				$('#idUnitBrand').append(data);
			}

		});

   	}


   	$('#idUnitBrand').change(function(){

		var mum_mubID = $('#idUnitBrand').children(":selected").attr("id");
   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfile_joborderRate.php',
	        data:{ 	master_key:"idUnitModel", mum_mubID:mum_mubID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	            $('#idUnitModel').empty();
				$('#idUnitModel').append(data);
				idRateList();
	        }
	    });

   	});

   	$('#idUnitModel').change(function(){

   		$('#dataloadingTitle').html("Please Wait!");
   		$('#dataloading').modal('show');
	    idRateList();

   	});

   	$('#idNewRate').on('click', function(){

   		var idUnitModel = $('#idUnitModel').children(":selected").attr("id");
   		var idModelName = $('#idUnitModel').val();
   		// alert(idUnitModel);
   		if(idUnitModel == 0){

   			$('#idErrorMessage').html('Data-Relation : Please select Model!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

   		}else{

   			$('#idModelRateFormTitle').html('Model : '+idModelName);
   			$('#idModelRateForm').modal('show');

   		}
	   		
   	});

   	$('#idSearchRateList').on('input',function(){

		idRateList();

	});

   	function idRateList() {
   		
   		var idSearchRateList	= $('#idSearchRateList').val();
   		var idUnitModel 		= $('#idUnitModel').children(":selected").attr("id");

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_joborderRate.php',
			data: 	{ master_key:"idRateList", idSearchRateList:idSearchRateList, idUnitModel:idUnitModel },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idRateList').empty();
				$('#idRateList').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idRateList').on('click','a',function(){

   		var rateInfo 	= $(this).attr('id').split('*+*+*');
   		var rateKey 	= rateInfo[0];
   		var rateID 		= rateInfo[1];
   		var rateJoName 	= rateInfo[2];
   		var rateMoNmae 	= rateInfo[3];
   		var rateCount 	= rateInfo[4];
   		var rateAmount 	= rateInfo[5];
   		var rateTime 	= rateInfo[6];

   		if(rateKey === "edit"){

   			$('#mjr_id').html(rateID);
			$('#idModelRateFormTitle').html(rateMoNmae+' • '+rateJoName);
			$('#ba_area').val(rateJoName);
			$('#ba_minimum').val(rateMoNmae);
			$('#comp_status').val(rateCount);
			$('#mjr_rate').val(rateAmount);
			$('#mjr_duration').val(rateTime);
			$('#idModelRateForm').modal('show');

   		}else if(rateKey === "remove"){

   			if(rateCount == 0){

   				$('#idModelRateRemoveID').html(rateID);
				$('#idModelRateRemoveTitle').html(rateMoNmae+' • '+rateJoName);
				$('#idModelRateRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : Not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});


   	$('#idModelRateRemoveSave').on('click', function(){

   		var mjr_id = $('#idModelRateRemoveID').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_joborderRate.php',
			data: 	{ master_key: "idModelRateRemoveSave", mjr_id: mjr_id },
			success: function(data){
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idModelRateRemove').modal('hide');
		        idRateList();
			}

		});

   	});

















   	$('#idModelRateFormSave').on('click', function(){

   		var mjr_id 		= $('#mjr_id').html();
		var ba_area 	= $('#ba_area').val();
		var ba_minimum 	= $('#ba_minimum').val();
		var ba_increase = $('#ba_increase').val();

		if(ba_area === "" || ba_minimum == 0 || ba_increase == 0){

			$('#idErrorMessage').html('Data-Relation : Empty fields Not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idModelRateConfirmationTitle').html('Area : '+ba_area);
			$('#idModelRateConfirmation').modal('show');

		}

   	});

   	$('#idModelRateConfirmationSave').on('click',function(){

   		var mjr_id 		= $('#mjr_id').html();
		var ba_area 	= $('#ba_area').val();
		var ba_minimum 	= $('#ba_minimum').val();
		var ba_increase = $('#ba_increase').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_joborderRate.php',
			data: 	{ master_key: "idModelRateConfirmationSave", mjr_id:mjr_id, ba_area:ba_area, 
					ba_minimum:ba_minimum, ba_increase:ba_increase, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idModelRateConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idModelRateForm').modal('hide');
					idRateList();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate Not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idModelRateForm').modal('hide');
					idRateList();

	        	}

			}

		});
	   		
   	});














   	

});