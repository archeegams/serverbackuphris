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

   	// $('#dataloadingTitle').html('Please Wait!');
	// $('#dataloading').modal('show');

   	idSeriesBoxeslist();
   	idYear();
   	idCompany();
   	snbx_auditedBy();

   	function idYear() {
   	
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idYear", },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#snbx_year').empty();
				$('#snbx_year').append(data);
			}

		});

   	}

   	function snbx_auditedBy() {
   	
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "Auditorlist", },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#snbx_auditedBy').empty();
				$('#snbx_auditedBy').append(data);
			}

		});

   	}

   	function idCompany() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturn.php',
			data: 	{ master_key: "idCompany" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#snbx_compID').empty();
				$('#snbx_compID').append(data);
			}

		});

   	}

   	function idSeriesBoxeslist() {
   		
   		var idSearchSeriesBoxes = $('#idSearchSeriesBoxes').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturn.php',
			data: 	{ master_key: "idSeriesBoxeslist", idSearchSeriesBoxes: idSearchSeriesBoxes },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idSeriesBoxeslist').empty();
				$('#idSeriesBoxeslist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchSeriesBoxes').on('input',function(){

		idSeriesBoxeslist();

	});

	
	$('#idNewSeriesBoxesButton').on('click', function(){

		$('#idNewSeriesBoxesTitle').html('New Box');
		$('#snbx_id').html('0');
		$('#snbx_particular').val('');
		// $('#snbx_year').val('');
		$('#snbx_status').val('active');
		$('#idNewSeriesBoxesModal').modal('show');
	   		
   	});


   	$('#idSeriesBoxeslist').on('click','a',function(){

   		var afInformation 	= $(this).attr('id').split('*+*+*');
   		var maKey 			= afInformation[0];
   		var snbx_id 		= afInformation[1];
   		var snbx_particular = afInformation[2];
   		var bookCount 		= afInformation[3];
   		var snbx_status 	= afInformation[4];
   		var snbx_year 		= afInformation[5];
   		var snbx_compName 	= afInformation[6];
   		var snbx_compID 	= afInformation[7];
   		var snbx_auditedBy 	= afInformation[8];

   		if(maKey === "edit"){

   			$('#snbx_id').html(snbx_id);
			$('#idNewSeriesBoxesTitle').html('Box : '+snbx_particular);
			$('#snbx_particular').val(snbx_particular);
			$('#snbx_status').val(snbx_status);
			$('#snbx_year').val(snbx_year);
			$('#snbx_compID').val(snbx_compName);
			if(snbx_auditedBy === "ERROR"){
				$('#snbx_auditedBy').val("SELECT AUDITOR");
			}else{
				$('#snbx_auditedBy').val(snbx_auditedBy);
			}
			
			$('#idNewSeriesBoxesModal').modal('show');

   		}else if(maKey === "remove"){

   			if(bookCount == 0){

   				$('#idNewSeriesBoxesModalConfirmationRemoveID').html(snbx_id);
				$('#idNewSeriesBoxesModalConfirmationRemoveTitle').html('Box : '+snbx_particular);
				$('#idNewSeriesBoxesModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}else if(maKey === "details"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturn.php',
				data: 	{ master_key: "idSeriesBoxeslistDetails", snbx_id: snbx_id, snbx_compID:snbx_compID, snbx_compName:snbx_compName },
				success: function(data){
					window.open("accountablebookletform_SeriesReturnDetails.php#" + snbx_id, "_self");
				}

			});

   		}else if(maKey === "print"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturn.php',
				data: 	{ master_key: "idSeriesBoxeslistPrint", snbx_id: snbx_id, snbx_compID:snbx_compID, snbx_compName:snbx_compName },
				success: function(data){
					window.open( "../reports/printemploymentBirthday.php", "_blank");
				}

			});

   		}
	   		
   	});

   	$('#idNewSeriesBoxesModalConfirmationRemoveEvent').on('click', function(){

   		var snbx_id = $('#idNewSeriesBoxesModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturn.php',
			data: 	{ master_key: "idNewSeriesBoxesModalConfirmationRemoveEvent", snbx_id: snbx_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewSeriesBoxesModalConfirmationRemove').modal('hide');
		        idSeriesBoxeslist();
			}

		});

   	});




   	$('#idNewSeriesBoxesSave').on('click', function(){

   		var snbx_id 		= $('#snbx_id').html();
		var snbx_particular = $('#snbx_particular').val();
		var snbx_year 		= $('#snbx_year').val();
		var snbx_status 	= $('#snbx_status').val();
		var snbx_compID 	= $('#snbx_compID').children(":selected").attr("id");
		var snbx_auditedBy 	= $('#snbx_auditedBy').children(":selected").attr("id");

		if(snbx_year === "" || snbx_year == null 
			|| snbx_particular === "" 
				|| snbx_status === "" || snbx_status == null
					|| snbx_compID == 0 || snbx_compID == null
						|| snbx_auditedBy == 0 || snbx_auditedBy == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewSeriesBoxesModalConfirmationTitle').html('SeriesBoxes : '+snbx_particular);
			$('#idNewSeriesBoxesModalConfirmation').modal('show');

		}

   	});

   	$('#idNewSeriesBoxesModalConfirmationEvent').on('click',function(){

   		var snbx_id 		= $('#snbx_id').html();
		var snbx_particular = $('#snbx_particular').val();
		var snbx_year 		= $('#snbx_year').val();
		var snbx_status 	= $('#snbx_status').val();
		var snbx_compID 	= $('#snbx_compID').children(":selected").attr("id");
		var snbx_auditedBy 	= $('#snbx_auditedBy').children(":selected").attr("id");

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesReturn.php',
			data: 	{ master_key: "idNewSeriesBoxesModalConfirmationEvent", snbx_id:snbx_id, snbx_year:snbx_year, 
					snbx_particular:snbx_particular, snbx_status:snbx_status, snbx_compID:snbx_compID, snbx_auditedBy:snbx_auditedBy },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewSeriesBoxesModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewSeriesBoxesModal').modal('hide');
					idSeriesBoxeslist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewSeriesBoxesModal').modal('hide');
					idSeriesBoxeslist();

	        	}

			}

		});
	   		
   	});


   	

});