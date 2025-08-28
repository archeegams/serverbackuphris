$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');
	    }
	    // if(ErrorTimer == 3){
	    // 	window.print();
	    // }
   	}

   	$('#dataloading').modal('show');
   	printableHeader();
   	showlistofmasterfileattlogsummary();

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

	function showlistofmasterfileattlogsummary(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printdailytimerecordattendancecurrentbranch.php',
	        data:{ 	master_key:"showlistofmasterfileattlogsummary" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofmasterfileattlogsummary tbody').empty();
	        	$('#showlistofmasterfileattlogsummary tbody').append(data);
	        	$('#dataloading').modal('hide');
				ErrorTimer = 0;
	        }
	    });

	}


});