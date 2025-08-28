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
   	$('#dataloadingTitle').html('Please Wait!');
   	sh_compID();
   	idSeriesHeaderlist();

   	function idSeriesHeaderlist() {
   		
   		var idNewSeriesHeaderSearch = $('#idNewSeriesHeaderSearch').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumber.php',
			data: 	{ master_key: "idSeriesHeaderlist", idNewSeriesHeaderSearch: idNewSeriesHeaderSearch },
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

	$('#idNewSeriesHeaderSearch').on('input',function(){

		idSeriesHeaderlist();

	});


   	function sh_compID() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idCompany" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#sh_compID').empty();
				$('#sh_compID').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#sh_compID').change(function(){

		var comp_id = $(this).children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumber.php',
	        data:{ 	master_key:"sh_branchID", comp_id:comp_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#sh_branchID').empty();
                $('#sh_branchID').append(data);
	        }
	    });

	});


   	$('#idNewSeriesHeaderNewBtn').on('click', function(){

		$('#idNewSeriesHeaderModalTitle').html('New Series Transmittal');
		$('#sh_id').html('0');
		$('#sh_compID').val('SELECT COMPANY');
		$('#sh_branchID').val('Select Your Branch');
		$('#idNewSeriesHeaderModal').modal('show');
	   		
   	});

   	$('#idNewSeriesHeaderModalSave').on('click', function(){

   		var sh_id 			= $('#sh_id').html();
		var sh_compID 		= $('#sh_compID').children(":selected").attr("id");
		var sh_branchID 	= $('#sh_branchID').children(":selected").attr("id");

		var pdTempStart 	= new Date($('#empr_periodDate').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var sh_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var sh_notation 	= $('#sh_notation').val();

		if(sh_compID == 0 || sh_compID == null || sh_branchID == 0 || sh_branchID == null || sh_periodDate === ""){

			$('#idErrorMessage').html('Data-Relation : Empty fields are not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewSeriesHeaderModalConfirmationTitle').html('Transmittal Header is Ready');
			$('#idNewSeriesHeaderModalConfirmation').modal('show');

		}

   	});

   	$('#idNewSeriesHeaderModalConfirmationSave').on('click',function(){

   		var sh_id 			= $('#sh_id').html();
		var sh_compID 		= $('#sh_compID').children(":selected").attr("id");
		var sh_branchID 	= $('#sh_branchID').children(":selected").attr("id");

		var pdTempStart 	= new Date($('#empr_periodDate').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var sh_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var sh_notation 	= $('#sh_notation').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumber.php',
			data: 	{ master_key: "idNewSeriesHeaderModalConfirmationSave", sh_id:sh_id, sh_compID:sh_compID, 
					sh_branchID:sh_branchID, sh_periodDate:sh_periodDate, sh_notation:sh_notation, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewSeriesHeaderModalConfirmation').modal('hide');
	        	if(data === "success"){
	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewSeriesHeaderModal').modal('hide');
					idSeriesHeaderlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewSeriesHeaderModal').modal('hide');
					idSeriesHeaderlist();

	        	}

			}

		});
	   		
   	});

   
   	$('#idSeriesHeaderlist').on('click','a',function(){

   		var shInformation 	= $(this).attr('id').split('*+*+*');
   		var shKey 			= shInformation[0];
   		var shID 			= shInformation[1];
   		var shCount 		= shInformation[2];
   		var shtmnumber 		= shInformation[3];
   		var shtmgenerated 	= shInformation[4];

   		if(shKey === "edit"){

   			// $('#ma_id').html(ma_id);
			// $('#idNewSeriesHeaderModalTitle').html('Booklet Form : '+ma_particular);
			// $('#ma_particular').val(ma_particular);
			// $('#ma_status').val(ma_status);
			// $('#ma_code').val(ma_code);
			// $('#idNewSeriesHeaderModal').modal('show');

		}else if(shKey === "addDetails" || shKey === "cancelposted"){

			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumber.php',
				data: 	{ master_key: "addDetails", shID:shID },
				success: function(data){
					window.open( "accountablebookletform_SeriesNumberDetails.php", "_self");
				}

			});

		}else if(shKey === "print"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumber.php',
				data: 	{ master_key: "idSeriesHeaderlistprint", shID:shID },
				success: function(data){
					window.open( "../reports/printaccountableformTransmittal.php", "_blank");
				}

			});

   		}else if(shKey === "cancel"){

   			if(shtmgenerated == 0){

   				$('#idNewSeriesHeaderModalCancelID').html(shID);
				$('#idNewSeriesHeaderModalCancelTitle').html('Cancellation '+shtmnumber+' is Ready');
				$('#idNewSeriesHeaderModalCancel').modal('show');

   			}else{

   				$('#idErrorMessage').html("Data-Relation : Sorry, unfortunately some data was previously Generated");
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

				

   		}
	   		
   	});

	$('#idNewSeriesHeaderModalCancelSave').on('click', function(){

   		var sh_id = $('#idNewSeriesHeaderModalCancelID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumber.php',
			data: 	{ master_key: "idNewSeriesHeaderModalCancelSave", sh_id: sh_id },
			success: function(data){
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewSeriesHeaderModalCancel').modal('hide');
		        idSeriesHeaderlist();

			}

		});

   	});



   	

});