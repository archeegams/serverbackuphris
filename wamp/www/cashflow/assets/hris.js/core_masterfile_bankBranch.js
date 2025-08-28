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
	idBankName();
	idCompany();
   	idBankBranchlist();

   	function idBankName() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idBankName"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mbb_mbnID').empty();
				$('#mbb_mbnID').append(data);
			}

		});

   	}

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

   		$('#dataloadingTitle').html("Please Wait!");
		$('#dataloading').modal('show');
   		idBankBranchlist();

   	});

   	function idBankBranchlist() {
   		
   		var idSearchBankBranch 	= $('#idSearchBankBranch').val();
   		var idCompany 			= $('#idCompany').children(":selected").attr("id");
   		var idCompanyName 		= $('#idCompany').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankBranch.php',
			data: 	{ master_key: "idBankBranchlist", idSearchBankBranch: idSearchBankBranch, idCompany:idCompany, 
					idCompanyName:idCompanyName },
			success: function(data){
				// alert(data);
				// console.log(data);
				// var mbb = data.split('#*#*#');
				// $('#idBankBranchlist').empty();
				// $('#idBankBranchlist').append(mbb[0]);
				// var mbb = data.split('#*#*#');
				$('#idBankBranchlist').empty();
				$('#idBankBranchlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchBankBranch').on('input',function(){

		idBankBranchlist();

	});

	$('#idBankBranchlist').on('click','a',function(){

		var idCompanyName 	= $('#idCompany').val();
   		var mbbInfo 		= $(this).attr('id').split('*+*+*');
   		var mbbKey 			= mbbInfo[0];
   		var mbb_id 			= mbbInfo[1];
   		var mbn_particular 	= mbbInfo[2];
   		var branch_name 	= mbbInfo[3];
   		var mbb_status 		= mbbInfo[4];
   		var branch_id 		= mbbInfo[5];
   		
   		if(mbbKey === "edit"){

   			$('#mbb_id').html(mbb_id);
   			$('#branch_id').html(branch_id);
			$('#idNewModalBankNameTitle').html(branch_name + ' • ' + idCompanyName);
			$('#mbb_status').val(mbb_status);
			$('#mbb_mbnID').val(mbn_particular);
			$('#idNewModalBankName').modal('show');

   		}else if(mbbKey === "remove"){

   			if(mpn_Count == 0){

   				$('#idNewModalBankNameConfirmationRemoveID').html(mbb_id);
				$('#idNewModalBankNameConfirmationRemoveTitle').html('PitNumber : '+mbn_particular);
				$('#idNewModalBankNameConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewModalBankNameSave').on('click', function(){

   		var mbb_id 		= $('#mbb_id').html();
   		var branch_id 	= $('#branch_id').html();
		var mbb_mbnID 	= $('#mbb_mbnID').children(":selected").attr("id");
		var mbb_mbnName = $('#mbb_mbnID').val();
		var mbb_status 	= $('#mbb_status').val();
		var branchBank 	= $('#idNewModalBankNameTitle').html();

		if(mbb_mbnID == 0 || mbb_mbnID == null || mbb_status === "" || mbb_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewModalBankNameConfirmationTitle').html(branchBank+' : '+mbb_mbnName);
			$('#idNewModalBankNameConfirmation').modal('show');

		}

   	});

   	$('#idNewModalBankNameConfirmationEvent').on('click',function(){

   		var mbb_id 		= $('#mbb_id').html();
   		var branch_id 	= $('#branch_id').html();
		var mbb_mbnID 	= $('#mbb_mbnID').children(":selected").attr("id");
		var mbb_status 	= $('#mbb_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankBranch.php',
			data: 	{ master_key: "idNewModalBankNameConfirmationEvent", mbb_id:mbb_id, branch_id:branch_id, 
					mbb_mbnID:mbb_mbnID, mbb_status:mbb_status, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewModalBankNameConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewModalBankName').modal('hide');
					idBankBranchlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewModalBankName').modal('hide');
					idBankBranchlist();

	        	}

			}

		});
	   		
   	});


   	$('#idNewModalBankNameConfirmationRemoveEvent').on('click', function(){

   		var mbb_id = $('#idNewModalBankNameConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankBranch.php',
			data: 	{ master_key: "idNewModalBankNameConfirmationRemoveEvent", mbb_id: mbb_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewModalBankNameConfirmationRemove').modal('hide');
		        idBankBranchlist();
			}

		});

   	});




   	

   	


   	

});