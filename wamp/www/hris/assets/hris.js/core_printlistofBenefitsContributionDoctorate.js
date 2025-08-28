$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');
	    }
   	}

   	$('#dataloading').modal('show');
   	printableHeader();
   	showlistofmasterfilecontribution();

   	function printableHeader(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printableHeader.php',
	        data:{ 	master_key:"printableHeader" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#printableHeader').html('<img src="'+data+'" class="card-logo" alt="logo light" width="100%">');
	        }
	    });

	}

	function showlistofmasterfilecontribution(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printlistofBenefitsContributionDoctorate.php',
	        data:{ 	master_key:"showlistofmasterfilecontribution" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofmasterfilecontribution tbody').empty();
				$('#showlistofmasterfilecontribution tbody').append(data);
				ErrorTimer = 0;
	        }
	    });

	}

});