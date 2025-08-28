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
	    }
   	}

   	showlistofmasterfilemaxlimit();

   	function showlistofmasterfilemaxlimit() {
   		
   		var searchhmoamount = $('#searchhmoamount').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_hmoMaximumlimit.php',
			data: 	{ master_key: "showlistofmasterfilemaxlimit", searchhmoamount: searchhmoamount },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#showlistofmasterfilemaxlimit').empty();
				$('#showlistofmasterfilemaxlimit').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#searchhmoamount').on('input',function(){

		showlistofmasterfilemaxlimit();

	});

	
	$('#idNewBenefitsHMOButton').on('click', function(){

		$('#modalhmomaximumlimitTitle').html('New Maximum Benefit Limit');
		$('#lim_id').html('0');
		$('#lim_particular').val('');
		$('#lim_status').val('active');
		$('#modalhmomaximumlimit').modal('show');
	   		
   	});


   	$('#showlistofmasterfilemaxlimit').on('click','a',function(){

   		var arrmaxlimit 	= $(this).attr('id').split('*+*+*');
   		var lim_Key 		= arrmaxlimit[0];
   		var lim_id 			= arrmaxlimit[1];
   		var lim_particular 	= arrmaxlimit[2];
   		var lim_Count 		= arrmaxlimit[3];
   		var lim_status 		= arrmaxlimit[4];

   		if(lim_Key === "edit"){

   			$('#lim_id').html(lim_id);
			$('#modalhmomaximumlimitTitle').html('Max Limit : '+lim_particular);
			$('#lim_particular').val(lim_particular);
			$('#lim_status').val(lim_status);
			$('#modalhmomaximumlimit').modal('show');

   		}else if(lim_Key === "remove"){

   			if(lim_Count == 0){

   				$('#modalhmomaximumlimitConfirmationRemoveID').html(lim_id);
				$('#modalhmomaximumlimitConfirmationRemoveTitle').html('Max Limit : '+lim_particular);
				$('#modalhmomaximumlimitConfirmationRemove').modal('show');

   			}else{

   				$('#modalerrorhandlermessage').html('Data-Relation : Sorry, but it is not permitted to remove!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#modalhmomaximumlimitConfirmationRemoveEvent').on('click', function(){

   		var lim_id = $('#modalhmomaximumlimitConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_hmoMaximumlimit.php',
			data: 	{ master_key: "modalhmomaximumlimitConfirmationRemoveEvent", lim_id: lim_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalhmomaximumlimitConfirmationRemove').modal('hide');
		        showlistofmasterfilemaxlimit();
			}

		});

   	});




   	$('#modalhmomaximumlimitSave').on('click', function(){

   		var lim_id 		= $('#lim_id').html();
		var lim_particular = $('#lim_particular').val();
		var lim_status 	= $('#lim_status').val();

		if(lim_particular === "" || lim_status === "" || lim_status == null){

			$('#modalerrorhandlermessage').html('Data-Relation : empty fields are not allowed');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalhmomaximumlimitConfirmationTitle').html('Max limit: '+lim_particular);
			$('#modalhmomaximumlimitConfirmation').modal('show');

		}

   	});

   	$('#modalhmomaximumlimitConfirmationEvent').on('click',function(){

   		var lim_id 			= $('#lim_id').html();
		var lim_particular 	= $('#lim_particular').val();
		var lim_status 		= $('#lim_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_hmoMaximumlimit.php',
			data: 	{ master_key: "modalhmomaximumlimitConfirmationEvent", lim_id:lim_id, 
					lim_particular:lim_particular, lim_status:lim_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#modalhmomaximumlimitConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modalhmomaximumlimit').modal('hide');
					showlistofmasterfilemaxlimit();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalhmomaximumlimit').modal('hide');
					showlistofmasterfilemaxlimit();

	        	}

			}

		});
	   		
   	});


   	

});