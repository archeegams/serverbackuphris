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

   	listofmasterfilepassbooksubcategory();
   	listofmasterfilePassbookCategory();
   	listofmasterfilePassbookType();
   	listofmasterfilePassbookCategorynoselection();
   	listofmasterfilePassbookTypenoselection();

   	function listofmasterfilePassbookCategory() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilePassbookCategory"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mpbcID').empty();
				$('#mpbcID').append(data);
			}

		});

   	}

   	function listofmasterfilePassbookCategorynoselection() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilePassbookCategorynoselection"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mpbsc_mpbcID').empty();
				$('#mpbsc_mpbcID').append(data);
			}

		});

   	}

   	$('#mpbcID').change(function(){
   		listofmasterfilepassbooksubcategory();
   	});

   	function listofmasterfilePassbookType() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilePassbookType"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mpbtID').empty();
				$('#mpbtID').append(data);
			}

		});

   	}

   	function listofmasterfilePassbookTypenoselection() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilePassbookTypenoselection"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mpbsc_mpbtID').empty();
				$('#mpbsc_mpbtID').append(data);
			}

		});

   	}

   	$('#mpbtID').change(function(){
   		listofmasterfilepassbooksubcategory();
   	});

   	function listofmasterfilepassbooksubcategory() {
   		
   		var mpbscategorysearch 	= $('#mpbscategorysearch').val();
   		var mpbcID 				= $('#mpbcID').children(":selected").attr("id");
		var mpbtID 				= $('#mpbtID').children(":selected").attr("id");

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankPassbooksubcategory.php',
			data: 	{ master_key: "listofmasterfilepassbooksubcategory", mpbscategorysearch: mpbscategorysearch, mpbcID:mpbcID, mpbtID:mpbtID, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#listofmasterfilepassbooksubcategory').empty();
				$('#listofmasterfilepassbooksubcategory').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#mpbscategorysearch').on('input',function(){

		listofmasterfilepassbooksubcategory();

	});

	
	$('#idmpbscategoryNewbtn').on('click', function(){

		$('#idmpassbooksubcategoryModalTitle').html('New Bank Passbook Sub-Category');
		$('#mpbsc_id').html('0');
		$('#mpbsc_particular').val('');
		$('#mpbsc_status').val('active');
		$('#idmpassbooksubcategoryModal').modal('show');
	   		
   	});


   	$('#listofmasterfilepassbooksubcategory').on('click','a',function(){

   		var mpbscInfo 			= $(this).attr('id').split('*+*+*');
   		var mpbsc_Key 			= mpbscInfo[0];
   		var mpbsc_id 			= mpbscInfo[1];
   		var mpbsc_particular 	= mpbscInfo[2];
   		var mpbsc_Count 		= mpbscInfo[3];
   		var mpbsc_status 		= mpbscInfo[4];
   		var mpbsc_mpbcID 		= mpbscInfo[5];
   		var mpbsc_mpbtID 		= mpbscInfo[6];

   		if(mpbsc_Key === "edit"){

   			$('#mpbsc_id').html(mpbsc_id);
			$('#idmpassbooksubcategoryModalTitle').html('Sub-Category : '+mpbsc_particular);
			$('#mpbsc_particular').val(mpbsc_particular);
			$('#mpbsc_status').val(mpbsc_status);
			$('#mpbsc_mpbcID').val(mpbsc_mpbcID);
			$('#mpbsc_mpbtID').val(mpbsc_mpbtID);
			$('#idmpassbooksubcategoryModal').modal('show');

   		}else if(mpbsc_Key === "remove"){

   			if(mpbsc_Count == 0){

   				$('#idmpassbooksubcategoryModalConfirmationRemoveID').html(mpbsc_id);
				$('#idmpassbooksubcategoryModalConfirmationRemoveTitle').html('Sub-Category : '+mpbsc_particular);
				$('#idmpassbooksubcategoryModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idmpassbooksubcategoryModalConfirmationRemoveEvent').on('click', function(){

   		var mpbsc_id = $('#idmpassbooksubcategoryModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankPassbooksubcategory.php',
			data: 	{ master_key: "idmpassbooksubcategoryModalConfirmationRemoveEvent", mpbsc_id: mpbsc_id },
			success: function(data){
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idmpassbooksubcategoryModalConfirmationRemove').modal('hide');
		        listofmasterfilepassbooksubcategory();
			}

		});

   	});




   	$('#idmpassbooksubcategoryModalSave').on('click', function(){

   		var mpbsc_id 		= $('#mpbsc_id').html();
		var mpbsc_particular = $('#mpbsc_particular').val();
		var mpbsc_status 	= $('#mpbsc_status').val();
		var mpbsc_mpbcID 	= $('#mpbsc_mpbcID').children(":selected").attr("id");
		var mpbsc_mpbtID 	= $('#mpbsc_mpbtID').children(":selected").attr("id");

		if(mpbsc_particular === "" || mpbsc_status === "" || mpbsc_status == null 
			|| mpbsc_mpbcID === "" || mpbsc_mpbtID == null || mpbsc_mpbtID === "" || mpbsc_mpbtID == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idmpassbooksubcategoryModalConfirmationTitle').html('Back Name : '+mpbsc_particular);
			$('#idmpassbooksubcategoryModalConfirmation').modal('show');

		}

   	});

   	$('#idmpassbooksubcategoryModalConfirmationEvent').on('click',function(){

   		var mpbsc_id 			= $('#mpbsc_id').html();
		var mpbsc_particular 	= $('#mpbsc_particular').val();
		var mpbsc_status 		= $('#mpbsc_status').val();
		var mpbsc_mpbcID 		= $('#mpbsc_mpbcID').children(":selected").attr("id");
		var mpbsc_mpbtID 		= $('#mpbsc_mpbtID').children(":selected").attr("id");

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankPassbooksubcategory.php',
			data: 	{ master_key: "idmpassbooksubcategoryModalConfirmationEvent", mpbsc_id:mpbsc_id, 
					mpbsc_particular:mpbsc_particular, mpbsc_status:mpbsc_status, mpbsc_mpbcID:mpbsc_mpbcID, 
					mpbsc_mpbtID:mpbsc_mpbtID,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idmpassbooksubcategoryModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idmpassbooksubcategoryModal').modal('hide');
					listofmasterfilepassbooksubcategory();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idmpassbooksubcategoryModal').modal('hide');
					listofmasterfilepassbooksubcategory();

	        	}

			}

		});
	   		
   	});


   	

});