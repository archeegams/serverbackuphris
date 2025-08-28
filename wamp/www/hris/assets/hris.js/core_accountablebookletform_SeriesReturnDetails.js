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

   	// $('#dataloading').modal('show');
   	// $('#datadataloadingTitle').html('Please Wait!');
   	sn_maID();
   	idSerialNumberHeader();
   	sn_branchID();
   	idSeriesNumberList();

   	function idSerialNumberHeader() {
   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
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
	        url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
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
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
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
   			$('#snrm_seriesNumber').html(idSNInformation);
   			$('#idsn_Details').html('Series Number : '+idSNInformation);
   			listofseriesremark();

   		}else if(idSNKey === "missingcancel"){

   			$('#idsn_ID').html(idsn_ID);
   			$('#snrm_snID').html(idsn_ID);
   			$('#snrm_id').html('0');
			$('#snrm_seriesNumber').html(idSNInformation);
			$('#snrm_number').val('');
			$('#snrm_notation').val('');
			$('#idModalMissingCancelledTitle').html('Series Number : '+idSNInformation);
			$('#idModalMissingCancelled').modal('show');

		}else if(idSNKey === "unreturned"){

			$('#idModalUnreturnID').html(idsn_ID);
			$('#idModalUnreturnTitle').html('Unreturn SN# '+idSNInformation);
			$('#idModalUnreturn').modal('show');

   		}else if(idSNKey === "remove"){

   			if(bookCount == 0){

   				$('#idModalMissingCancelledRemoveID').html(idsn_ID);
				$('#idModalMissingCancelledRemoveTitle').html('Booklet Cartoon : '+idmisscanCount);
				$('#idModalMissingCancelledRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idModalUnreturnConfirmed').on('click', function(){

   		var snrt_snID = $('#idModalUnreturnID').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
			data: 	{ master_key: "idModalUnreturnConfirmed", snrt_snID: snrt_snID },
			success: function(data){
   				$('#datadataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idModalUnreturn').modal('hide');
		        idSeriesNumberList();
			}

		});

   	});

   	$('#idBtnReturnSeries').on('click',function(){

   		var sn_seriesPrefix = $('#sn_seriesPrefix').val();
   		var sn_branchID 	= $('#sn_branchID').children(":selected").attr("id");
   		var sn_maID 		= $('#sn_maID').children(":selected").attr("id");

   		if(sn_branchID == 0 || sn_branchID === "" || sn_maID == 0 || sn_maID === ""){

   			$('#idErrorMessage').html('Data-Relation : Please Fill-in Accountable Information!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

   		}else{

   			idNoSeriesNumberList();
   			$('#idModalSeriesNumber').modal('show');
   			// $.ajax({
			// 	type: 	'POST',
			// 	url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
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
	        url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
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

	    var idNoSNListTemp 	= $(this).attr('id');
	    var idNoSNListArray = idNoSNListTemp.split("*+*+*");
	    var idNoSNListKey 	= idNoSNListArray[0];
	    var idNoSNListID	= idNoSNListArray[1];
	    var idNoSNListBoxID	= idNoSNListArray[2];

	    $('#dataloading').modal('show');
   		$('#datadataloadingTitle').html('Please Wait!');
	    $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
	        data:{ 	master_key:"idNoSeriesNumberListReturn", idNoSNListKey:idNoSNListKey, idNoSNListID:idNoSNListID, idNoSNListBoxID:idNoSNListBoxID },
	        success: function(data) {
	        	// alert(data);

	        	if(data === "success"){

	        		$('#datadataloadingTitle').html('Successfully Return Series Number');
					idSeriesNumberList();
					idNoSeriesNumberList();

	        	}else if(data === "duplicate"){

	        		$('#datadataloadingTitle').html('Data-Relation : Duplicate not Allowed!');
					ErrorTimer = 0;

	        	}
	        }
	    });

	    // $('#employeeParticipantModalConfirmationID').html(appID);
	    // $('#employeeParticipantModalConfirmationTitle').html(EmpName);
	    // $('#idImagesource').html('<img src="'+EmpImage+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    // $('#employeeParticipantModalConfirmation').modal('show');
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

   	
	function listofseriesremark() {

		var snrm_snID 		= $('#idsn_ID').html();
		var idSNInformation = $('#snrm_seriesNumber').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
			data: 	{ master_key: "listofseriesremark", snrm_snID:snrm_snID, idSNInformation:idSNInformation },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#listofseriesremark').empty();
				$('#listofseriesremark').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#listofseriesremark').on('click','a',function(){

   		var idSeriesRemark 	= $(this).attr('id').split('*+*+*');
   		var snrm_key 		= idSeriesRemark[0];
   		var snrm_id 		= idSeriesRemark[1];
   		var snrm_number 	= idSeriesRemark[2];
   		var snrm_notation 	= idSeriesRemark[3];
   		var snrm_remark		= idSeriesRemark[4];
   		var snrm_snumber	= idSeriesRemark[5];
   		var snrm_snID		= idSeriesRemark[6];

   		if(snrm_key === "snrmEdit"){

   			$('#snrm_id').html(snrm_id);
			$('#snrm_seriesNumber').html(snrm_snumber);
			$('#idModalMissingCancelledTitle').html('Series Number : '+snrm_snumber);
			$('#snrm_remark').val(snrm_remark);
			$('#snrm_number').val(snrm_number);
			$('#snrm_notation').val(snrm_notation);
			$('#snrm_snID').html(snrm_snID);
			$('#idModalMissingCancelled').modal('show');

   		}else if(snrm_key === "snrmRemove"){

   			$('#idModalMissingCancelledRemoveID').html(snrm_id);
   			$('#idModalMissingCancelledRemoveSNID').html(snrm_snID);
   			$('#idModalMissingCancelledRemoveNumber').html(snrm_number);
			$('#idModalMissingCancelledRemoveTitle').html('#'+snrm_number+' is Ready for Deletion');
			$('#idModalMissingCancelledRemove').modal('show');

   		}
	   		
   	});


   	$('#idModalMissingCancelledRemoveSave').on('click', function(){

   		var snrm_id 	= $('#idModalMissingCancelledRemoveID').html();
   		var snrm_number = $('#idModalMissingCancelledRemoveNumber').html();
   		var snrm_snID 	= $('#idModalMissingCancelledRemoveSNID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
			data: 	{ master_key: "idModalMissingCancelledRemoveSave", snrm_id:snrm_id, snrm_number:snrm_number, snrm_snID:snrm_snID },
			success: function(data){
				
				$('#datadataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idModalMissingCancelledRemove').modal('hide');
		        listofseriesremark();
		        idSeriesNumberList();
			}

		});

   	});

   	$('#idModalMissingCancelledSave').on('click', function(){

   		var totalsrnumbererror 	= 0;
		var snrm_id 			= $('#snrm_id').html();
		var snrm_snID 			= $('#snrm_snID').html();
		var snrm_remark 		= $('#snrm_remark').val();
		var snrm_number 		= $('#snrm_number').val();
		var snrm_notation 		= $('#snrm_notation').val();
   		var snrm_seriesNumber 	= $('#snrm_seriesNumber').html();
		var snsplit 			= snrm_seriesNumber.split(' - ');


		for (var i=parseInt(snsplit[0]); i<=parseInt(snsplit[1]); i++) {
			if(i == parseInt(snrm_number)){
				totalsrnumbererror = totalsrnumbererror + 1;
			}
		}


		if(snrm_snID == 0 
			|| snrm_remark == null || snrm_remark == 0 
				|| snrm_number == 0 || snrm_notation === ""){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else if(totalsrnumbererror == 0){

			$('#idErrorMessage').html('Data-Relation : Error, Number is not the Queue');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idModalMissingCancelledConfirmTitle').html(snrm_remark+' #'+snrm_number);
			$('#idModalMissingCancelledConfirm').modal('show');

		}

   	});

   	$('#idModalMissingCancelledConfirmSave').on('click',function(){

   		var snrm_seriesNumber 	= $('#snrm_seriesNumber').html();
		var snrm_id 			= $('#snrm_id').html();
		var snrm_snID 			= $('#snrm_snID').html();
		var snrm_remark 		= $('#snrm_remark').val();
		var snrm_number 		= $('#snrm_number').val();
		var snrm_notation 		= $('#snrm_notation').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
			data: 	{ master_key: "idModalMissingCancelledConfirmSave", snrm_id:snrm_id, snrm_snID:snrm_snID, snrm_remark:snrm_remark, 
					snrm_number:snrm_number, snrm_notation:snrm_notation, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idModalMissingCancelledConfirm').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idModalMissingCancelled').modal('hide');
					$('#idsn_ID').html(snrm_snID);
		   			$('#idsn_IDTemp').html('#'+snrm_snID);
		   			$('#snrm_seriesNumber').html(snrm_seriesNumber);
		   			$('#idsn_Details').html('Series Number : '+snrm_seriesNumber);
					idSeriesNumberList();
					listofseriesremark();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idModalMissingCancelled').modal('hide');
					idSeriesNumberList();
					listofseriesremark();

	        	}

			}

		});
	   		
   	});

   	


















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
	// 		url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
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
   	// 			$('#datadataloadingTitle').html('Please Wait!');

   	// 		}
   			
   	// 		$.ajax({
	// 			type: 	'POST',
	// 			url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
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
	// 			url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturnDetails.php',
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

   	



























   	














   	

   	

	
	$('#idNewSeriesBoxesButton').on('click', function(){

		$('#idModalMissingCancelledTitle').html('New Booklet Cartoon');
		$('#idsn_ID').html('0');
		$('#idmisscanCount').val('');
		// $('#snbx_year').val('');
		$('#snbx_status').val('active');
		$('#idModalMissingCancelled').modal('show');
	   		
   	});


   	

   	




   	


   	

});