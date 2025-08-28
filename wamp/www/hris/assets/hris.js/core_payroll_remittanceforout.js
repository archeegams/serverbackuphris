$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#modalerrorhandler').modal('hide');
	    	$('#dataloading').modal('hide');
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	// showlistofmasterfileemployeehmo();
   	// listofmasterfileHMO();
   	listofmasterfileYears();
   	listofmasterfileMonths();
   	listofmasterfilePeriodPayroll();
   	selectlistofmasterfilepayrollforout();

   	function listofmasterfileYears(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileYears" },
	        success: function(data) {
	        	$('#listofmasterfileYears').empty();
                $('#listofmasterfileYears').append(data);
	        }
	    });

	}

	$('#listofmasterfileYears').change(function(){
		var idTodayYear = $('#listofmasterfileYears').val();
		$('#idTodayYear').html(idTodayYear);
		listofmasterfileMonths();
		listofmasterfilePeriodPayroll();
	});


	function listofmasterfileMonths(){
		var idTodayYear = $('#listofmasterfileYears').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileMonths", idTodayYear:idTodayYear },
	        success: function(data) {
	        	$('#listofmasterfileMonths').empty();
                $('#listofmasterfileMonths').append(data);
	        }
	    });

	}

	$('#listofmasterfileMonths').change(function(){

		var idTodayMonth = $('#listofmasterfileMonths').val();
		$('#idTodayMonth').html(idTodayMonth);
		listofmasterfilePeriodPayroll();

	});

	function listofmasterfilePeriodPayroll(){
		var idTodayYear 	= $('#idTodayYear').html();
		var idTodayMonth 	= $('#idTodayMonth').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfilePeriodPayroll", idTodayYear:idTodayYear, idTodayMonth:idTodayMonth, },
	        success: function(data) {
	        	// alert(data)
	        	// console.log(data);
	        	$('#listofmasterfilePeriodPayroll').empty();
                $('#listofmasterfilePeriodPayroll').append(data);
	        }
	    });

	}


	function selectlistofmasterfilepayrollforout(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilepayrollforout" },
	        success: function(data) {
	        	$('#selectlistofmasterfilepayrollforout').empty();
                $('#selectlistofmasterfilepayrollforout').append(data);
	        }
	    });

	}


	function listofmasterfilecompany() {
   		
   		var mdfoID 	= $('#selectlistofmasterfilepayrollforout').children(":selected").attr("id");
   		var dpyroll = $('#listofmasterfilePeriodPayroll').val();
   		var pdYear 	= $('#listofmasterfileYears').val();
   		var pdMonth = $('#listofmasterfileMonths').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_payroll_remittanceforout.php',
			data: 	{ master_key: "listofmasterfilecompany", mdfoID:mdfoID, pdYear:pdYear, pdMonth:pdMonth, dpyroll:dpyroll },
			success: function(data){
				// alert(data);
				// console.log(data);
				var arrData = data.split("#*#*#");
				$('#listofmasterfilecompany').empty();
				$('#listofmasterfilecompany').append(arrData[0]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				$('#grandtotal').html(arrData[1]);
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idbtngenerate').on('click',function(){

		var mdfoID 	= $('#selectlistofmasterfilepayrollforout').children(":selected").attr("id");
		var dpyroll = $('#listofmasterfilePeriodPayroll').children(":selected").attr("id");
   		var pdYear 	= $('#listofmasterfileYears').val();
   		var pdMonth = $('#listofmasterfileMonths').val();

		if(pdMonth == 0){

			$('#modalerrorhandlermessage').html('Data-Relation :  please select govt agency, year and month to generated!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#dataloadingTitle').html('Please wait!');
			$('#dataloading').modal('show');
			listofmasterfilecompany();

		}

	});

   	$('#idbtngenerateall').on('click',function(){

	    var compID		= 1;
	    var compName 	= "All";
	    var compStatus	= $('#selectlistofmasterfilepayrollforout').val();
	    var compgovID	= $('#selectlistofmasterfilepayrollforout').children(":selected").attr("id");
	    var comppcYear 	= $('#listofmasterfileYears').val();
	    var comppcMonth	= $('#listofmasterfileMonths').val();
	    var compdpyroll = $('#listofmasterfilePeriodPayroll').val();

	    $.ajax({
        	type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_remittanceforout.php',
	        data:{ 	master_key:"printremittanceall", compID:compID, compName:compName, compStatus:compStatus, 
	        		compgovID:compgovID, comppcYear:comppcYear, comppcMonth:comppcMonth, compdpyroll:compdpyroll},
	        success: function(data){
				// alert(data);
				// console.log(data);
				window.open( "../reports/printlistofemployeeremittanceOverviewAll.php", "_blank");
			}
		});

	});

   	$('#listofmasterfilecompany').on('click','a',function(){

	    var arrcomplist = $(this).attr('id').split("*+*+*");
	    var compKey 	= arrcomplist[0];
	    var compID		= arrcomplist[1];
	    var compName 	= arrcomplist[2];
	    var compStatus	= $('#selectlistofmasterfilepayrollforout').val();
	    var compgovID	= arrcomplist[4];
	    var comppcYear 	= arrcomplist[5];
	    var comppcMonth	= arrcomplist[6];
	    var compdpyroll	= arrcomplist[7];

	    if(compKey === "print"){

	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_remittanceforout.php',
		        data:{ 	master_key:"printremittance", compID:compID, compName:compName, compStatus:compStatus, 
		        		compgovID:compgovID, comppcYear:comppcYear, comppcMonth:comppcMonth, compdpyroll:compdpyroll},
		        success: function(data){
					// alert(data);
					// console.log(data);
					if(compgovID == 0){
						window.open( "../reports/printlistofemployeecontributionOverviewAll.php", "_blank");
					}else{
						window.open( "../reports/printlistofemployeeremittanceOverview.php", "_blank");
					}
						
				}

			});
		    	
	    }

	});



});