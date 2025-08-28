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
   	}

	$('#dataloading').modal('show');
	
   	genderList();

   	function genderList() {
   		
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_reports_employmentgender.php',
			data: 	{ master_key: "genderList" },
			success: function(data){
				// alert(data);
				// console.log(data);
				var genderList = data.split('*#*#*');
				$('#genderList').empty();
				$('#genderList').append(genderList[0]);
				$('#overviewYearTotal').html(genderList[1]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}



});