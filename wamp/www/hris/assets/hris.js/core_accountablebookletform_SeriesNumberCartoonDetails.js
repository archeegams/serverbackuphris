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
   	idSerialNumberHeader();
   	sn_maID();
   	sn_branchID();
   	idSeriesNumberList();

   	function idSerialNumberHeader() {
   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberCartoonDetails.php',
	        data:{ 	master_key:"idSerialNumberHeader" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                $('#idSerialNumberHeader').html(data);
	        }
	    });
   	}
   	
   	function sn_branchID() {
   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberCartoonDetails.php',
	        data:{ 	master_key:"sn_branchID" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#sn_branchID').empty();
                $('#sn_branchID').append(data);
	        }
	    });
   	}

   	function sn_maID() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idAccountableForm" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#sn_maID').empty();
				$('#sn_maID').append(data);
			}

		});

   	}

   	function idSeriesNumberList() {

   		var idSNSearch 		= $('#idSNSearch').val();
   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberCartoonDetails.php',
			data: 	{ master_key: "idSeriesNumberList", idSNSearch:idSNSearch },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idSeriesNumberList').empty();
				$('#idSeriesNumberList').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}
		});
   	}

   	$('#idSNSearch').on('input',function(){

		idSeriesNumberList();

	});

	$('#idSeriesNumberList').on('click','a',function(){

   		var idSeriesNumber 	= $(this).attr('id').split('*+*+*');
   		var idSNKey 		= idSeriesNumber[0];
   		var idsn_ID 		= idSeriesNumber[1];
   		var idmisscanCount 	= idSeriesNumber[2];
   		var idSNInformation	= idSeriesNumber[3];

   		if(idSNKey === "missingcanceldetails"){

   			$('#idsn_ID').html(idsn_ID);
   			$('#idsn_IDTemp').html('#'+idsn_ID);
   			$('#idsn_Details').html(idSNInformation);
   			listofmissingandcancel();

   		}else if(idSNKey === "missingcancel"){

   			$('#idsn_ID').html(idsn_ID);
			$('#idNewBookletCartoonTitle').html('Booklet Cartoon : '+idmisscanCount);
			$('#idmisscanCount').val(idmisscanCount);
			$('#mc_status').val(mc_status);
			$('#mc_year').val(mc_year);
			$('#idNewBookletCartoonModal').modal('show');

		}else if(idSNKey === "asdasdasd"){




   		}else if(idSNKey === "remove"){

   			if(bookCount == 0){

   				$('#idNewBookletCartoonModalConfirmationRemoveID').html(idsn_ID);
				$('#idNewBookletCartoonModalConfirmationRemoveTitle').html('Booklet Cartoon : '+idmisscanCount);
				$('#idNewBookletCartoonModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idBtnReturnSeries').on('click',function(){

   		var sn_seriesPrefix = $('#sn_seriesPrefix').val();
   		var sn_branchID 	= $('#sn_branchID').children(":selected").attr("id");
   		var sn_maID 		= $('#sn_maID').children(":selected").attr("id");

   		if(sn_branchID == 0 || sn_branchID === "" || sn_maID == 0 || sn_maID === ""){

   			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

   		}else{

   			idNoSeriesNumberList();
   			$('#idModalSeriesNumber').modal('show');
   			// $.ajax({
			// 	type: 	'POST',
			// 	url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberCartoonDetails.php',
			// 	data: 	{ master_key: "idBtnReturnSeries", sn_seriesPrefix:sn_seriesPrefix, sn_branchID:sn_branchID, sn_maID:sn_maID },
			// 	success: function(data){
			// 		// alert(data);
			// 		// console.log(data);
			// 		$('#idSeriesNumberCount').html(data);
			// 		idSeriesNumberList();
			// 	}

			// });

   		}
	   		
	   		
   	});



   	function idNoSeriesNumberList(){
		
		var sn_seriesPrefix = $('#sn_seriesPrefix').val();
   		var sn_branchID 	= $('#sn_branchID').children(":selected").attr("id");
   		var sn_maID 		= $('#sn_maID').children(":selected").attr("id");
		var idModalSNSearch = $('#idModalSNSearch').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberCartoonDetails.php',
	        data:{ 	master_key:"idNoSeriesNumberList", idModalSNSearch:idModalSNSearch, sn_seriesPrefix:sn_seriesPrefix, 
	        		sn_branchID:sn_branchID, sn_maID:sn_maID, },
	        success: function(data) {
	        	// alert(data);
				$('#idNoSeriesNumberList').empty();
            	$('#idNoSeriesNumberList').append(data);
            	$('[data-bs-toggle="tooltip"]').tooltip("hide");

	        }
	    });

	}

	$('#idModalSNSearch').on('input', function() {

		idNoSeriesNumberList();

	});


	$('#idNoSeriesNumberList').on('click','a',function(){

	    var idEmployeeTemp 	= $(this).attr('id');
	    var idEmployee 		= idEmployeeTemp.split("*+*+*");
	    var idEmpsKey 		= idEmployee[0];
	    var Empid			= idEmployee[1];
	    var appID			= idEmployee[2];
	    var EmpName			= idEmployee[3];
	    var EmpImage		= idEmployee[4];

	    $('#employeeParticipantModalConfirmationID').html(appID);
	    $('#employeeParticipantModalConfirmationTitle').html(EmpName);
	    $('#idImagesource').html('<img src="'+EmpImage+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#employeeParticipantModalConfirmation').modal('show');
	    // alert(idEmployeeTemp);
	    
	});


	$('#sn_branchID').change(function(){

		idNoSeriesNumberList();

	});

	$('#sn_maID').change(function(){

		idNoSeriesNumberList();
		
	});

	$('#sn_seriesPrefix').on('input',function(){

		idNoSeriesNumberList();

	});

   	
	function listofmissingandcancel() {

		var sr_snID = $('#idsn_ID').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberCartoonDetails.php',
			data: 	{ master_key: "listofmissingandcancel", sr_snID:sr_snID },
			success: function(data){
				alert(data);
				console.log(data);
				$('#listofmissingandcancel').empty();
				$('#listofmissingandcancel').append(data);
			}

		});

   	}

   	


















   	// function idSeriesNumberCount() {
   		
   	// 	var sn_seriesPrefix = $('#sn_seriesPrefix').val();
   	// 	var sn_branchID 	= $('#sn_branchID').children(":selected").attr("id");
   	// 	var sn_maID 		= $('#sn_maID').children(":selected").attr("id");
   	// 	var idSNSearch 		= $('#idSNSearch').val();
   	// 	var sn_compName 	= $('#sn_compID').val();
   	// 	var sn_branchName 	= $('#sn_branchID').val();
   	// 	if(sn_branchID != 0){

   	// 		$('#idCompanyBranchName').html(sn_compName+' '+ sn_branchName);
   	// 	}else{
   	// 		$('#idCompanyBranchName').html("Company Branch Name");
   	// 	}

	// 	$.ajax({
	// 		type: 	'POST',
	// 		url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberCartoonDetails.php',
	// 		data: 	{ master_key: "idSeriesNumberCount", sn_seriesPrefix:sn_seriesPrefix, sn_branchID:sn_branchID, 
	// 				sn_maID:sn_maID, idSNSearch:idSNSearch,  },
	// 		success: function(data){
	// 			// alert(data);
	// 			// console.log(data);
	// 			$('#idSeriesNumberCount').html(data);
	// 			idSeriesNumberList();
	// 		}

	// 	});

   	// }

   	// function idSeriesNumberList() {
   		
   	// 	var idSeriesNumberCount = $('#idSeriesNumberCount').html();
   	// 	var sn_seriesPrefix = $('#sn_seriesPrefix').val();
   	// 	var sn_branchID 	= $('#sn_branchID').children(":selected").attr("id");
   	// 	var sn_maID 		= $('#sn_maID').children(":selected").attr("id");
   	// 	var idSNSearch 		= $('#idSNSearch').val();
   	// 	var sn_maName 		= $('#sn_maID').val();

   	// 	if(idSeriesNumberCount > 0){

   	// 		if(idSNSearch == ""){

   	// 			$('#dataloading').modal('show');
   	// 			$('#dataloadingTitle').html('Please Wait!');

   	// 		}
   			
   	// 		$.ajax({
	// 			type: 	'POST',
	// 			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberCartoonDetails.php',
	// 			data: 	{ master_key: "idSeriesNumberList", sn_seriesPrefix:sn_seriesPrefix, 
	// 					sn_branchID:sn_branchID, sn_maID:sn_maID, idSNSearch:idSNSearch, 
	// 					idSeriesNumberCount:idSeriesNumberCount, sn_maName:sn_maName },
	// 			success: function(data){
	// 				// alert(data);
	// 				// console.log(data);
	// 				$('#idSeriesNumberList').empty();
	// 				$('#idSeriesNumberList').append(data);
	// 				$('[data-bs-toggle="tooltip"]').tooltip("hide");
	// 				ErrorTimer = 0;
	// 			}
	// 		});

   	// 	}else{

   	// 		$.ajax({
	// 			type: 	'POST',
	// 			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberCartoonDetails.php',
	// 			data: 	{ master_key: "idSeriesNumberCountZero", idSeriesNumberCount:idSeriesNumberCount, idSNSearch:idSNSearch },
	// 			success: function(data){
	// 				// alert(data);
	// 				// console.log(data);
	// 				$('#idSeriesNumberList').empty();
	// 				$('#idSeriesNumberList').append(data);
	// 				$('[data-bs-toggle="tooltip"]').tooltip("hide");
	// 				ErrorTimer = 0;
	// 			}
	// 		});
   	// 	}
			
   	// }

   	



























   	














   	

   	

	
	$('#idNewBookletCartoonButton').on('click', function(){

		$('#idNewBookletCartoonTitle').html('New Booklet Cartoon');
		$('#idsn_ID').html('0');
		$('#idmisscanCount').val('');
		// $('#mc_year').val('');
		$('#mc_status').val('active');
		$('#idNewBookletCartoonModal').modal('show');
	   		
   	});


   	

   	$('#idNewBookletCartoonModalConfirmationRemoveEvent').on('click', function(){

   		var idsn_ID = $('#idNewBookletCartoonModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberCartoonDetails.php',
			data: 	{ master_key: "idNewBookletCartoonModalConfirmationRemoveEvent", idsn_ID: idsn_ID },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewBookletCartoonModalConfirmationRemove').modal('hide');
		        idSeriesNumberList();
			}

		});

   	});




   	$('#idNewBookletCartoonSave').on('click', function(){

   		var idsn_ID 			= $('#idsn_ID').html();
		var idmisscanCount 	= $('#idmisscanCount').val();
		var mc_year 		= $('#mc_year').val();
		var mc_status 		= $('#mc_status').val();

		if(mc_year === "" || mc_year == null || idmisscanCount === "" || mc_status === "" || mc_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewBookletCartoonModalConfirmationTitle').html('BookletCartoon : '+idmisscanCount);
			$('#idNewBookletCartoonModalConfirmation').modal('show');

		}

   	});

   	$('#idNewBookletCartoonModalConfirmationEvent').on('click',function(){

   		var idsn_ID 			= $('#idsn_ID').html();
		var idmisscanCount 	= $('#idmisscanCount').val();
		var mc_year 		= $('#mc_year').val();
		var mc_status 		= $('#mc_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberCartoonDetails.php',
			data: 	{ master_key: "idNewBookletCartoonModalConfirmationEvent", idsn_ID:idsn_ID, mc_year:mc_year, 
					idmisscanCount:idmisscanCount, mc_status:mc_status },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewBookletCartoonModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewBookletCartoonModal').modal('hide');
					idSeriesNumberList();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewBookletCartoonModal').modal('hide');
					idSeriesNumberList();

	        	}

			}

		});
	   		
   	});


   	

});