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

   	$('#dataloadingTitle').html('Please Wait!');
	$('#dataloading').modal('show');

   	idBookletCartoonlist();
   	idYear();
   	idCompany();

   	function idYear() {
   	
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idYear", },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mc_year').empty();
				$('#mc_year').append(data);
			}

		});

   	}

   	function idCompany() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_AccountableBookletCartoon.php',
			data: 	{ master_key: "idCompany" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#mc_compID').empty();
				$('#mc_compID').append(data);
			}

		});

   	}

   	function idBookletCartoonlist() {
   		
   		var idSearchBookletCartoon = $('#idSearchBookletCartoon').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_AccountableBookletCartoon.php',
			data: 	{ master_key: "idBookletCartoonlist", idSearchBookletCartoon: idSearchBookletCartoon },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idBookletCartoonlist').empty();
				$('#idBookletCartoonlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchBookletCartoon').on('input',function(){

		idBookletCartoonlist();

	});

	
	$('#idNewBookletCartoonButton').on('click', function(){

		$('#idNewBookletCartoonTitle').html('New Booklet Cartoon');
		$('#mc_id').html('0');
		$('#mc_particular').val('');
		// $('#mc_year').val('');
		$('#mc_status').val('active');
		$('#idNewBookletCartoonModal').modal('show');
	   		
   	});


   	$('#idBookletCartoonlist').on('click','a',function(){

   		var afInformation 	= $(this).attr('id').split('*+*+*');
   		var maKey 			= afInformation[0];
   		var mc_id 			= afInformation[1];
   		var mc_particular 	= afInformation[2];
   		var bookCount 		= afInformation[3];
   		var mc_status 		= afInformation[4];
   		var mc_year 		= afInformation[5];
   		var mc_compName 	= afInformation[6];
   		var mc_compID 		= afInformation[7];

   		if(maKey === "edit"){

   			$('#mc_id').html(mc_id);
			$('#idNewBookletCartoonTitle').html('Booklet Cartoon : '+mc_particular);
			$('#mc_particular').val(mc_particular);
			$('#mc_status').val(mc_status);
			$('#mc_year').val(mc_year);
			$('#mc_compID').val(mc_compName);
			$('#idNewBookletCartoonModal').modal('show');

   		}else if(maKey === "remove"){

   			if(bookCount == 0){

   				$('#idNewBookletCartoonModalConfirmationRemoveID').html(mc_id);
				$('#idNewBookletCartoonModalConfirmationRemoveTitle').html('Booklet Cartoon : '+mc_particular);
				$('#idNewBookletCartoonModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}else if(maKey === "details"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_masterfile_AccountableBookletCartoon.php',
				data: 	{ master_key: "idBookletCartoonlistDetails", mc_id: mc_id, mc_compID:mc_compID, mc_compName:mc_compName },
				success: function(data){
					window.open("accountablebookletform_SeriesNumberCartoonDetails.php#" + mc_id, "_self");
				}

			});

   		}else if(maKey === "print"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_masterfile_AccountableBookletCartoon.php',
				data: 	{ master_key: "idBookletCartoonlistPrint", mc_id: mc_id, mc_compID:mc_compID, mc_compName:mc_compName },
				success: function(data){
					window.open( "../reports/printemploymentBirthday.php", "_blank");
				}

			});

   		}
	   		
   	});

   	$('#idNewBookletCartoonModalConfirmationRemoveEvent').on('click', function(){

   		var mc_id = $('#idNewBookletCartoonModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_AccountableBookletCartoon.php',
			data: 	{ master_key: "idNewBookletCartoonModalConfirmationRemoveEvent", mc_id: mc_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewBookletCartoonModalConfirmationRemove').modal('hide');
		        idBookletCartoonlist();
			}

		});

   	});




   	$('#idNewBookletCartoonSave').on('click', function(){

   		var mc_id 			= $('#mc_id').html();
		var mc_particular 	= $('#mc_particular').val();
		var mc_year 		= $('#mc_year').val();
		var mc_status 		= $('#mc_status').val();
		var mc_compID 		= $('#mc_compID').children(":selected").attr("id");

		if(mc_year === "" || mc_year == null 
			|| mc_particular === "" 
				|| mc_status === "" || mc_status == null
					|| mc_compID == 0 || mc_compID == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewBookletCartoonModalConfirmationTitle').html('BookletCartoon : '+mc_particular);
			$('#idNewBookletCartoonModalConfirmation').modal('show');

		}

   	});

   	$('#idNewBookletCartoonModalConfirmationEvent').on('click',function(){

   		var mc_id 			= $('#mc_id').html();
		var mc_particular 	= $('#mc_particular').val();
		var mc_year 		= $('#mc_year').val();
		var mc_status 		= $('#mc_status').val();
		var mc_compID 		= $('#mc_compID').children(":selected").attr("id");

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_AccountableBookletCartoon.php',
			data: 	{ master_key: "idNewBookletCartoonModalConfirmationEvent", mc_id:mc_id, mc_year:mc_year, 
					mc_particular:mc_particular, mc_status:mc_status, mc_compID:mc_compID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewBookletCartoonModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewBookletCartoonModal').modal('hide');
					idBookletCartoonlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewBookletCartoonModal').modal('hide');
					idBookletCartoonlist();

	        	}

			}

		});
	   		
   	});


   	

});