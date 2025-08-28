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

   	selectlistofmasterfileholidays();
   	selectlistofmasterfileYears();
   	showlistofmasterfileholidays();

   	function selectlistofmasterfileholidays(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfileholidays", },
	        success: function(data) {
	        	$('#selectlistofmasterfileholidays').empty();
                $('#selectlistofmasterfileholidays').append(data);
	        }
	    });

	}

	function selectlistofmasterfileYears(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfileYears", },
	        success: function(data) {
	        	$('#selectlistofmasterfileYears').empty();
                $('#selectlistofmasterfileYears').append(data);
	        }
	    });

	}

	$('#selectlistofmasterfileYears').change(function(){

		var getYear = $('#selectlistofmasterfileYears').val();
		$('#getYear').html(getYear);
   		showlistofmasterfileholidays();

   	});


   	function showlistofmasterfileholidays() {
   		
   		var getYear = $('#getYear').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_holidays.php',
			data: 	{ master_key: "showlistofmasterfileholidays", getYear:getYear },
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



	$('#btnNewHoliday').on('click', function(){

		$('#modalmastefileholdayTitle').html('New Holiday');
		$('#tthol_id').html('0');
		$('#thol_particular').val('');
		$('#thol_status').val('active');
		$('#modalmastefileholday').modal('show');
	   		
   	});


   	$('#showlistofmasterfileholidays').on('click','a',function(){

   		var arrtholiday 	= $(this).attr('id').split('*+*+*');
   		var arrKeys 		= arrtholiday[0];
   		var tthol_id 		= arrtholiday[1];
   		var thol_particular = arrtholiday[2];
   		var tthol_type 		= arrtholiday[3];
   		var edit_periodDate = arrtholiday[4];
   		var tthol_status 	= arrtholiday[5];

   		if(arrKeys === "edit"){

   			$('#tthol_id').html(tthol_id);
			$('#modalmastefileholdayTitle').html('Holiday : ' + thol_particular);
			$('#selectlistofmasterfileholidays').val(thol_particular);
			$('#tthol_type').val(tthol_type);
			$('#ta_periodStart').val(edit_periodDate);
			$('#tthol_status').val(tthol_status);
			$('#modalmastefileholday').modal('show');

   		}else if(arrKeys === "remove"){

   			$('#modalmastefileholdayConfirmationRemoveID').html(tthol_id);
			$('#modalmastefileholdayConfirmationRemoveTitle').html('Holiday : '+thol_particular+', '+edit_periodDate);
			$('#modalmastefileholdayConfirmationRemove').modal('show');

   		}
	   		
   	});

   	$('#modalmastefileholdayConfirmationRemoveEvent').on('click', function(){

   		var tthol_id = $('#modalmastefileholdayConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_holidays.php',
			data: 	{ master_key: "modalmastefileholdayConfirmationRemoveEvent", tthol_id: tthol_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalmastefileholdayConfirmationRemove').modal('hide');
		        showlistofmasterfileholidays();
			}

		});

   	});




   	$('#modalmastefileholdaySave').on('click', function(){

   		var tthol_id 		= $('#tthol_id').html();
   		var tthol_mholID 	= $('#selectlistofmasterfileholidays').children(":selected").attr("id");
   		var tthol_mholName 	= $('#selectlistofmasterfileholidays').val();
		var tthol_type 		= $('#tthol_type').val();
		var tthol_status 	= $('#tthol_status').val();
		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var tthol_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		if(tthol_periodDate === "" || tthol_status === "" || tthol_status == null || tthol_mholID == 0 || tthol_type == null || tthol_type == 0){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalmastefileholdayConfirmationTitle').html('Holiday : '+tthol_mholName+', '+pdTempStart);
			$('#modalmastefileholdayConfirmation').modal('show');

		}

   	});

   	$('#modalmastefileholdayConfirmationEvent').on('click',function(){

   		var tthol_id 		= $('#tthol_id').html();
   		var tthol_mholID 	= $('#selectlistofmasterfileholidays').children(":selected").attr("id");
   		var tthol_mholName 	= $('#selectlistofmasterfileholidays').val();
		var tthol_type 		= $('#tthol_type').val();
		var tthol_status 	= $('#tthol_status').val();
		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var tthol_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_holidays.php',
			data: 	{ master_key: "modalmastefileholdayConfirmationEvent", tthol_id:tthol_id, tthol_mholID:tthol_mholID, 
					tthol_type:tthol_type, tthol_status:tthol_status, tthol_periodDate:tthol_periodDate,},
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