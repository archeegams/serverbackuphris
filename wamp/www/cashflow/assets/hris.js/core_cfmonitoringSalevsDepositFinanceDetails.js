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
	    	$('#confirmedLock').modal('hide');

	    }
   	}

   	$('#dataloadingTitle').html("Please Wait!");
	$('#dataloading').modal('show');

	idcashFlowsvsdSE();

   	function idcashFlowsvsdSE(){

   		var svsd_branchID 	= $('#svsd_branchID').html();
   		var svsd_periodDate = $('#svsd_periodDate').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_cfmonitoringSalevsDepositFinanceDetails.php',
			data: 	{ master_key: "idcashFlowsvsdSE", svsd_branchID:svsd_branchID, svsd_periodDate:svsd_periodDate },
			success: function(data){
				// alert(data);
				// console.log(data);
				idcashFlowSvsDlist();
			}

		});

   	}

   	idBankName();

   	function idBankName() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idBankName"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#svsd_mbnID').empty();
				$('#svsd_mbnID').append(data);
			}

		});

   	}

   	idcashFlowSvsDlist();

   	function idcashFlowSvsDlist(){

   		var svsd_branchID 	= $('#svsd_branchID').html();
   		var svsd_periodDate = $('#svsd_periodDate').html();
   		
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_cfmonitoringSalevsDepositFinanceDetails.php',
			data: 	{ master_key: "idcashFlowSvsDlist", svsd_branchID:svsd_branchID, svsd_periodDate:svsd_periodDate },
			success: function(data){
				// alert(data);
				// console.log(data);
				var svsdInfo = data.split("#*#*#");
				$('#idcashFlowSvsDlist').empty();
				$('#idcashFlowSvsDlist').append(svsdInfo[0]);
				$('#totalEndBalance').html('ENDING CASH BALANCE : '+svsdInfo[1]);
				$('#svsdse_balanceEnding').html(svsdInfo[2]);
				// $('#svsdse_status').html(svsdInfo[3]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idcashFlowSvsDlist').on('click','a',function(){

   		var svsdInfo 		= $(this).attr('id').split('*+*+*');
   		var svsd_Key 		= svsdInfo[0];
   		var svsd_id 		= svsdInfo[1];
   		var mcfh_id 		= svsdInfo[2];
   		var mcfh_Name 		= svsdInfo[3];
   		var svsd_amount 	= svsdInfo[4];
   		var mbn_particular 	= svsdInfo[5];
   		var mcfh_groupby 	= svsdInfo[6];
   		var x = document.getElementById("bankNameDiv");

   		if(svsd_Key === "edit"){

   			if(mcfh_groupby === "bank" || mcfh_id == 8){
   				x.style.display = "block";
   			}else{
   				x.style.display = "none";
   			}

   			$('#svsd_id').html(svsd_id);
   			$('#mcfh_id').html(mcfh_id);
			$('#idModalNewCSFTitle').html('CFM : '+mcfh_Name);
			$('#svsd_amount').val(svsd_amount);
			$('#svsd_mbnID').val(mbn_particular);
			$('#idModalNewCSF').modal('show');

		}else if(svsd_Key === "remove"){

   			$('#idModalNewCSFConfirmationRemoveID').html(svsd_id);
			$('#idModalNewCSFConfirmationRemoveTitle').html('Remove '+mcfh_Name+'<br/>with the amount of '+svsd_amount);
			$('#idModalNewCSFConfirmationRemove').modal('show');

		}else if(svsd_Key === "confirmed"){

			$('#confirmedLock').modal('show');
			ErrorTimer = 0;

   		}
	   		
   	});

   	$('#idModalNewCSFSave').on('click', function(){

   		var svsd_id 		= $('#svsd_id').html();
   		var mcfh_id 		= $('#mcfh_id').html();
   		var svsd_branchID 	= $('#svsd_branchID').html();
   		var svsd_periodDate = $('#svsd_periodDate').html();
		var svsd_amount 	= $('#svsd_amount').val();
		var svsd_mbnID 		= $('#svsd_mbnID').children(":selected").attr("id");
		var idModalNewCSFTitle 	= $('#idModalNewCSFTitle').html();

		if(svsd_amount === "" || svsd_amount == null || svsd_amount == "0.00" || svsd_mbnID == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			if(mcfh_id == 1 || mcfh_id == 8 || mcfh_id == 11){

				if(svsd_mbnID == 0){

					$('#idErrorMessage').html('Data-Relation : Please select Bank Name!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

				}else{

					$('#idModalNewCSFConfirmationTitle').html(idModalNewCSFTitle+' with the Amount of '+svsd_amount);
					$('#idModalNewCSFConfirmation').modal('show');

				}

			}else{

				$('#idModalNewCSFConfirmationTitle').html(idModalNewCSFTitle+' with the Amount of '+svsd_amount);
				$('#idModalNewCSFConfirmation').modal('show');

			}

		}

   	});

   	$('#idModalNewCSFConfirmationEvent').on('click',function(){

   		var svsd_id 		= $('#svsd_id').html();
   		var mcfh_id 		= $('#mcfh_id').html();
   		var svsd_branchID 	= $('#svsd_branchID').html();
   		var svsd_periodDate = $('#svsd_periodDate').html();
		var svsd_amount 	= $('#svsd_amount').val();
		var svsd_mbnID 		= $('#svsd_mbnID').children(":selected").attr("id");

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_cfmonitoringSalevsDepositFinanceDetails.php',
			data: 	{ master_key: "idModalNewCSFConfirmationEvent", svsd_id:svsd_id, mcfh_id:mcfh_id, svsd_branchID:svsd_branchID, 
					svsd_amount:svsd_amount, svsd_periodDate:svsd_periodDate, svsd_mbnID:svsd_mbnID},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idModalNewCSFConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idModalNewCSF').modal('hide');
					idcashFlowSvsDlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idModalNewCSF').modal('hide');
					idcashFlowSvsDlist();

	        	}

			}

		});
	   		
   	});


   	$('#idbtnCloseTransaction').on('click', function(){

   		var svsdse_balanceEnding 	= $('#svsdse_balanceEnding').html();
   		var svsdse_status 			= $('#svsdse_status').html();
   		var svsd_branchID 			= $('#svsd_branchID').html();
   		var svsd_periodDate 		= $('#svsd_periodDate').html();
   		
   		// if(svsdse_balanceEnding == 0){

		// 	$('#idErrorMessage').html('Data-Relation : Zero Ending Balance is not Allowed!');
		// 	$('#idErrorModal').modal('show');
		// 	ErrorTimer = 0;

   		// }else{

   			if(svsdse_status === "confirmed"){

				$('#confirmedLock').modal('show');
				ErrorTimer = 0;

   			}else{

   				$('#idModalCloseTransactionTitle').html('Close Transaction is Ready');
				$('#idModalCloseTransaction').modal('show');

   			}

   		// }

   	});

   	$('#idModalCloseTransactionEvent').on('click', function(){

   		var svsdse_balanceEnding 	= $('#svsdse_balanceEnding').html();
   		var svsd_branchID 			= $('#svsd_branchID').html();
   		var svsd_periodDate 		= $('#svsd_periodDate').html();
   		$('#idModalCloseTransaction').modal('hide');
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_cfmonitoringSalevsDepositFinanceDetails.php',
			data: 	{ master_key: "idModalCloseTransactionEvent", svsdse_balanceEnding:svsdse_balanceEnding, svsd_branchID:svsd_branchID, 
					svsd_periodDate:svsd_periodDate },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				idcashFlowSvsDlist();
				window.close();
			}

		});
	   		
	   		
   	});


   	$('#idModalNewCSFConfirmationRemoveEvent').on('click', function(){

   		var svsd_id = $('#idModalNewCSFConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_cfmonitoringSalevsDepositFinanceDetails.php',
			data: 	{ master_key: "idModalNewCSFConfirmationRemoveEvent", svsd_id: svsd_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idModalNewCSFConfirmationRemove').modal('hide');
		        idcashFlowSvsDlist();
			}

		});

   	});























   	// function edep_compID(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_masterfileQuery.php',
	//         data:{ 	master_key:"idCompany", },
	//         success: function(data) {
	//         	$('#edep_compID').empty();
    //             $('#edep_compID').append(data);
	//         }
	//     });

	// }

	// $('#edep_compID').on('change',function(){

	// 	idcashFlowSvsDlist();

	// });

	// function edep_mdepID(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_masterfileQuery.php',
	//         data:{ 	master_key:"idDeparment", },
	//         success: function(data) {
	//         	$('#edep_mdepID').empty();
    //             $('#edep_mdepID').append(data);
	//         }
	//     });

	// }

	// function edep_mdivID(){

	// 	var edep_compID	= $('#edep_compID').children(":selected").attr("id");
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_cfmonitoringSalevsDepositFinanceDetails.php',
	//         data:{ 	master_key:"edep_mdivID", edep_compID:edep_compID },
	//         success: function(data) {
	//         	$('#edep_mdivID').empty();
    //             $('#edep_mdivID').append(data);
	//         }
	//     });

	// }

   	

   	// // $('#idSearchDepartment').on('input',function(){

	// // 	idcashFlowSvsDlist();

	// // });

	
	// $('#idNewDepartmentButton').on('click', function(){

	// 	var edep_compID	= $('#edep_compID').children(":selected").attr("id");

	// 	if(edep_compID == 0){

	// 		$('#idErrorMessage').html('Data-Relation : Please select Company!');
	// 		$('#idErrorModal').modal('show');
	// 		ErrorTimer = 0;

	// 	}else{

	// 		edep_mdivID();
	// 		edep_mdepID();
	// 		$('#idModalNewCSFTitle').html('New Department');
	// 		$('#svsdID').html('0');
	// 		$('#edep_mdepID').val('Select Your Department');
	// 		$('#edep_status').val('active');
	// 		document.getElementById("edep_mdepID").disabled = false;
	// 		$('#idModalNewCSF').modal('show');
	// 	}
			
	   		
   	// });


   	





   	

   

   	

});