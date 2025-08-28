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


   	showlistofmasterfileholidays();

   	function showlistofmasterfileholidays() {
   		
   		var searchholidays = $('#searchholidays').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingHolidays.php',
			data: 	{ master_key: "showlistofmasterfileholidays", searchholidays: searchholidays },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#showlistofmasterfileholidays').empty();
				$('#showlistofmasterfileholidays').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#searchholidays').on('input',function(){

		showlistofmasterfileholidays();

	});

	
	$('#idNewHolidayButton').on('click', function(){

		$('#modalmastefileholdayTitle').html('New Holiday');
		$('#thol_id').html('0');
		$('#thol_particular').val('');
		$('#thol_status').val('active');
		$('#modalmastefileholday').modal('show');
	   		
   	});


   	$('#showlistofmasterfileholidays').on('click','a',function(){

   		var tholInfo 		= $(this).attr('id').split('*+*+*');
   		var thol_Key 		= tholInfo[0];
   		var thol_id 		= tholInfo[1];
   		var thol_particular = tholInfo[2];
   		var thol_Count 		= tholInfo[3];
   		var thol_status 	= tholInfo[4];

   		if(thol_Key === "edit"){

   			$('#thol_id').html(thol_id);
			$('#modalmastefileholdayTitle').html('Holiday : ' + thol_particular);
			$('#thol_particular').val(thol_particular);
			$('#thol_status').val(thol_status);
			$('#modalmastefileholday').modal('show');

   		}else if(thol_Key === "remove"){

   			if(thol_Count == 0){

   				$('#modalmastefileholdayConfirmationRemoveID').html(thol_id);
				$('#modalmastefileholdayConfirmationRemoveTitle').html('Holiday : '+thol_particular);
				$('#modalmastefileholdayConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#modalmastefileholdayConfirmationRemoveEvent').on('click', function(){

   		var thol_id = $('#modalmastefileholdayConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingHolidays.php',
			data: 	{ master_key: "modalmastefileholdayConfirmationRemoveEvent", thol_id: thol_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalmastefileholdayConfirmationRemove').modal('hide');
		        showlistofmasterfileholidays();
			}

		});

   	});




   	$('#modalmastefileholdaySave').on('click', function(){

   		var thol_id 		= $('#thol_id').html();
		var thol_particular = $('#thol_particular').val();
		var thol_status 	= $('#thol_status').val();

		if(thol_particular === "" || thol_status === "" || thol_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalmastefileholdayConfirmationTitle').html('Holiday : '+thol_particular);
			$('#modalmastefileholdayConfirmation').modal('show');

		}

   	});

   	$('#modalmastefileholdayConfirmationEvent').on('click',function(){

   		var thol_id 		= $('#thol_id').html();
		var thol_particular = $('#thol_particular').val();
		var thol_status 	= $('#thol_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingHolidays.php',
			data: 	{ master_key: "modalmastefileholdayConfirmationEvent", thol_id:thol_id, 
					thol_particular:thol_particular, thol_status:thol_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#modalmastefileholdayConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modalmastefileholday').modal('hide');
					showlistofmasterfileholidays();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalmastefileholday').modal('hide');
					showlistofmasterfileholidays();

	        	}

			}

		});
	   		
   	});


   	

});