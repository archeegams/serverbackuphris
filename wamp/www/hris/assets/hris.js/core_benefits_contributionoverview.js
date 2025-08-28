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
   	selectlistofmasterfilegovernment();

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
	});


	function selectlistofmasterfilegovernment(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilegovernment" },
	        success: function(data) {
	        	$('#selectlistofmasterfilegovernment').empty();
                $('#selectlistofmasterfilegovernment').append(data);
	        }
	    });

	}


	function listofmasterfilecompany() {
   		
   		var mgovID 	= $('#selectlistofmasterfilegovernment').children(":selected").attr("id");
   		var pdYear 	= $('#listofmasterfileYears').val();
   		var pdMonth = $('#listofmasterfileMonths').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_benefits_contributionoverview.php',
			data: 	{ master_key: "listofmasterfilecompany", mgovID:mgovID, pdYear:pdYear, pdMonth:pdMonth, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#listofmasterfilecompany').empty();
				$('#listofmasterfilecompany').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idbtngenerate').on('click',function(){

		var mgovID 	= $('#selectlistofmasterfilegovernment').children(":selected").attr("id");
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


   	$('#listofmasterfilecompany').on('click','a',function(){

	    var arrcomplist = $(this).attr('id').split("*+*+*");
	    var compKey 	= arrcomplist[0];
	    var compID		= arrcomplist[1];
	    var compName 	= arrcomplist[2];
	    var compStatus	= $('#selectlistofmasterfilegovernment').val();
	    var compgovID	= arrcomplist[4];
	    var comppcYear 	= arrcomplist[5];
	    var comppcMonth	= arrcomplist[6];

	    if(compKey === "print"){

	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_benefits_contributionoverview.php',
		        data:{ 	master_key:"printcontribution", compID:compID, compName:compName, compStatus:compStatus, 
		        		compgovID:compgovID, comppcYear:comppcYear, comppcMonth:comppcMonth, },
		        success: function(data){
					// alert(data);
					// console.log(data);
					if(compgovID == 0){
						window.open( "../reports/printlistofemployeecontributionOverviewAll.php", "_blank");
					}else{
						window.open( "../reports/printlistofemployeecontributionOverview.php", "_blank");
					}
						
				}

			});
		    	
	    }

	});



});