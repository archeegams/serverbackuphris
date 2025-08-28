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

   	$('#dataloadingTitle').html("Please Wait!");
	$('#dataloading').modal('show');

	idCompany();
	idBranchlist();

	function idCompany() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idCompany"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idCompany').empty();
				$('#idCompany').append(data);
			}

		});

   	}

   	$('#idCompany').change(function(){

   		var idCompanyName 	= $('#idCompany').val();
   		var idCompany 		= $('#idCompany').children(":selected").attr("id");
   		$('#dataloadingTitle').html("Please Wait!");
		$('#dataloading').modal('show');
		if(idCompany == 0){
			$('#companyName').html("Company Branch List");
		}else{
			$('#companyName').html(idCompanyName + " Branch List");
		}
		
   		idBranchlist();

   	});


   	function idBranchlist() {
   		
   		var idSearchBranchName 	= $('#idSearchBranchName').val();
   		var idCompany 			= $('#idCompany').children(":selected").attr("id");
   		var idCompanyName 		= $('#idCompany').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_branch.php',
			data: 	{ master_key: "idBranchlist", idSearchBranchName: idSearchBranchName, idCompany:idCompany, 
					idCompanyName:idCompanyName },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idBranchlist').empty();
				$('#idBranchlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchBranchName').on('input',function(){

		idBranchlist();

	});


   	$('#idBranchlist').on('click','a',function(){

		var idCompanyName 	= $('#idCompany').val();
   		var branchInfo 		= $(this).attr('id').split('*+*+*');
   		var branchKey 		= branchInfo[0];
   		var branch_mbrID 	= branchInfo[1];
   		var branchNamelg 	= branchInfo[2];
   		var branchcompID 	= branchInfo[3];
   		var branch_status 	= branchInfo[4];
   		var branchID 		= branchInfo[5];
   		
   		if(branchKey === "pending"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_masterfile_branch.php',
				data: 	{ master_key: "idBranchlistpending", branchID:branchID, branchcompID:branchcompID },
				success: function(data){
					// alert(data);
					// console.log(data);
					$('#dataloadingTitle').html("Successfully Registered " +branchNamelg +" Branch");
					$('#dataloading').modal('show');
					idBranchlist();
				}

			});

		}else if(branchKey === "active"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_masterfile_branch.php',
				data: 	{ master_key: "idBranchlistactive", branchID:branchID, branch_mbrID:branch_mbrID },
				success: function(data){
					// alert(data);
					// console.log(data);
					$('#dataloadingTitle').html("Successfully Deactivate " +branchNamelg +" Branch");
					$('#dataloading').modal('show');
					idBranchlist();
				}

			});

		}else if(branchKey === "inactive"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_masterfile_branch.php',
				data: 	{ master_key: "idBranchlistinactive", branchID:branchID, branch_mbrID:branch_mbrID },
				success: function(data){
					// alert(data);
					// console.log(data);
					$('#dataloadingTitle').html("Successfully Activate " +branchNamelg +" Branch");
					$('#dataloading').modal('show');
					idBranchlist();
				}

			});

   		// }else if(branchKey === "remove"){

   		// 	if(mpn_Count == 0){

   		// 		$('#idNewModalBankNameConfirmationRemoveID').html(mbb_id);
		// 		$('#idNewModalBankNameConfirmationRemoveTitle').html('PitNumber : '+mbn_particular);
		// 		$('#idNewModalBankNameConfirmationRemove').modal('show');

   		// 	}else{

   		// 		$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
		// 		$('#idErrorModal').modal('show');
		// 		ErrorTimer = 0;

   		// 	}

   		}
	   		
   	});



});