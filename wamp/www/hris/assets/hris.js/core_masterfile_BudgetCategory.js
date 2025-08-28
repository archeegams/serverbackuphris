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
   	// $('#dataloadingTitle').html('Please Wait!');
   	idlistofBudgetCategory();

   	function idlistofBudgetCategory() {
   		
   		var idSearchBudgetCategory = $('#idSearchBudgetCategory').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_BudgetCategory.php',
			data: 	{ master_key: "idlistofBudgetCategory", idSearchBudgetCategory: idSearchBudgetCategory },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idlistofBudgetCategory').empty();
				$('#idlistofBudgetCategory').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchBudgetCategory').on('input',function(){

		idlistofBudgetCategory();

	});

	
	$('#idNewBudgetCategoryButton').on('click', function(){

		$('#idNewBudgetCategoryTitle').html('New Budget Category');
		$('#mbc_id').html('0');
		$('#mbc_particular').val('');
		$('#mbc_description').val('');
		$('#mbc_status').val('active');
		$('#mbc_rank').val('middle');
		$('#idNewBudgetCategoryModal').modal('show');
	   		
   	});


   	$('#idlistofBudgetCategory').on('click','a',function(){

   		var budgetcategory 	= $(this).attr('id').split('*+*+*');
   		var mbcKey 			= budgetcategory[0];
   		var mbc_id 			= budgetcategory[1];
   		var mbc_particular 	= budgetcategory[2];
   		var mbc_count 		= budgetcategory[3];
   		var mbc_status 		= budgetcategory[4];
   		var mbc_description = budgetcategory[5];
   		var mbc_rank 		= budgetcategory[6];

   		if(mbcKey === "edit"){

   			$('#mbc_id').html(mbc_id);
			$('#idNewBudgetCategoryTitle').html('Category : '+mbc_particular);
			$('#mbc_particular').val(mbc_particular);
			$('#mbc_status').val(mbc_status);
			$('#mbc_description').val(mbc_description);
			$('#mbc_rank').val(mbc_rank);
			$('#idNewBudgetCategoryModal').modal('show');

   		}else if(mbcKey === "remove"){

   			if(mbc_count == 0){

   				$('#idNewBudgetCategoryModalConfirmationRemoveID').html(mbc_id);
				$('#idNewBudgetCategoryModalConfirmationRemoveTitle').html('Category : '+mbc_particular);
				$('#idNewBudgetCategoryModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewBudgetCategoryModalConfirmationRemoveEvent').on('click', function(){

   		var mbc_id = $('#idNewBudgetCategoryModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_BudgetCategory.php',
			data: 	{ master_key: "idNewBudgetCategoryModalConfirmationRemoveEvent", mbc_id: mbc_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewBudgetCategoryModalConfirmationRemove').modal('hide');
		        idlistofBudgetCategory();
			}

		});

   	});




   	$('#idNewBudgetCategorySave').on('click', function(){

   		var mbc_id 			= $('#mbc_id').html();
		var mbc_particular 	= $('#mbc_particular').val();
		var mbc_description = $('#mbc_description').val();
		var mbc_rank 		= $('#mbc_rank').val();
		var mbc_status 		= $('#mbc_status').val();

		if(mbc_particular === "" || mbc_status === "" || mbc_status == null || mbc_rank === "" || mbc_rank == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewBudgetCategoryModalConfirmationTitle').html('Category : '+mbc_particular);
			$('#idNewBudgetCategoryModalConfirmation').modal('show');

		}

   	});

   	$('#idNewBudgetCategoryModalConfirmationEvent').on('click',function(){

   		var mbc_id 			= $('#mbc_id').html();
		var mbc_particular 	= $('#mbc_particular').val();
		var mbc_description = $('#mbc_description').val();
		var mbc_status 		= $('#mbc_status').val();
		var mbc_rank 		= $('#mbc_rank').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_BudgetCategory.php',
			data: 	{ master_key: "idNewBudgetCategoryModalConfirmationEvent", mbc_id:mbc_id, mbc_description:mbc_description, 
					mbc_particular:mbc_particular, mbc_status:mbc_status, mbc_rank:mbc_rank },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewBudgetCategoryModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewBudgetCategoryModal').modal('hide');
					idlistofBudgetCategory();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewBudgetCategoryModal').modal('hide');
					idlistofBudgetCategory();

	        	}

			}

		});
	   		
   	});


   	

});