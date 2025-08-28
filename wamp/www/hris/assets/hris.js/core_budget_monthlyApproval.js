$(document).ready(function(){

    // $(document).bind("contextmenu",function(e){
    //     return false;
    // });

    var ErrorTimer = setInterval(timerIncrement, 1000);
    function timerIncrement(){
        ErrorTimer++;
        console.log(ErrorTimer);
        if(ErrorTimer == 3){
            $('#idErrorModal').modal('hide');
            $('#dataloading').modal('hide');
        }else if(ErrorTimer == 5){
            idmonthlybudgetlist();
        }
    }

    // $('#dataloadingTitle').html("Please Wait!");
    // $('#dataloading').modal('show');
    listofmasterfilecompany();
    idmonthlybudgetdetails();
    idmonthlybudgetlist();

    function listofmasterfilecompany(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "listofmasterfilecompany"},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#bmh_compID').empty();
                $('#bmh_compID').append(data);
            }
        });

    }

    function idmonthlybudgetdetails(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApproval.php',
            data:   { master_key: "idmonthlybudgetdetails" },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idmonthlybudgetdetails').html('Month : '+data);
            }
        });

    }

    $('#bmh_compID').on('change',function(){

        var snbx_compID = $('#bmh_compID').children(":selected").attr("id");
        $('#bmhcompID').html(snbx_compID);
        idmonthlybudgetlist();

    });


    function idmonthlybudgetlist(){

        var bmh_compID = $('#bmhcompID').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApproval.php',
            data:   { master_key: "idmonthlybudgetlist", bmh_compID:bmh_compID },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idmonthlybudgetlist').empty();
                $('#idmonthlybudgetlist').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;

            }

        });

    }


    $('#idmonthlybudgetlist').on('click','a',function(){

        var mbudgetInfo     = $(this).attr('id').split('*+*+*');
        var mbudgetKey      = mbudgetInfo[0];
        var bmh_id          = mbudgetInfo[1];
        var bmh_monthName   = mbudgetInfo[2];
        var bmh_year        = mbudgetInfo[3];
        var bmh_branchID    = mbudgetInfo[4];
        var bmh_compID      = mbudgetInfo[5];
        var bmh_depID       = mbudgetInfo[6];
        var bmh_status      = mbudgetInfo[7];
        var bmh_monthNum    = mbudgetInfo[8];
        var bmh_createdBy   = mbudgetInfo[9];
        var bmh_position    = mbudgetInfo[10];
        var bmh_approvedBy  = mbudgetInfo[11];
        var totalallocation = mbudgetInfo[12];

        if(mbudgetKey === "addDetails"){

            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_budget_monthlyApproval.php',
                data:   { master_key: "idmonthlybudgetlistaddDetails", bmh_id:bmh_id, bmh_monthName:bmh_monthName, bmh_year:bmh_year, 
                        bmh_branchID:bmh_branchID, bmh_compID:bmh_compID, bmh_depID:bmh_depID, bmh_status:bmh_status, bmh_monthNum:bmh_monthNum, 
                        bmh_createdBy:bmh_createdBy, bmh_position:bmh_position, bmh_approvedBy:bmh_approvedBy },
                success: function(data){
                    // alert(data);
                    // console.log(data);
                    window.open("budget_monthlyApprovalDetails.php#" + bmh_monthName + bmh_year, "_blank");
                }
            });

        }else if(mbudgetKey === "unPosted"){

            $('#modalbudgetunpostedID').html(bmh_id);
            $('#modalbudgetunpostedTitle').html('Unposted Budget of '+bmh_depID+' • '+bmh_branchID+', '+bmh_compID+
                                ' with total of '+totalallocation+' is ready');
            $('#modalbudgetunposted').modal('show');

        }else if(mbudgetKey === "printDetails"){

            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_budget_monthlyApproval.php',
                data:   { master_key: "idmonthlybudgetlistprintDetails", bmh_id:bmh_id, bmh_monthName:bmh_monthName, bmh_year:bmh_year, 
                        bmh_branchID:bmh_branchID, bmh_compID:bmh_compID, bmh_depID:bmh_depID, bmh_status:bmh_status, bmh_monthNum:bmh_monthNum, 
                        bmh_createdBy:bmh_createdBy, bmh_position:bmh_position, bmh_approvedBy:bmh_approvedBy },
                success: function(data){
                    // alert(data);
                    // console.log(data);
                    window.open("../reports/printbudgetMonthly.php#" + bmh_monthName + bmh_year, "_blank");
                }
            });

        }
            
    });


    $('#modalbudgetunpostedEvent').on('click',function(){

        var bmh_id = $('#modalbudgetunpostedID').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApproval.php',
            data:   { master_key: "modalbudgetunpostedEvent", bmh_id:bmh_id },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Unposted Budget');
                    $('#dataloading').modal('show');
                    idmonthlybudgetlist();
                    $('#modalbudgetunposted').modal('hide');

                }else{

                    $('#idErrorMessage').html('Data-Relation : Unknown Posted Transaction!');
                    $('#idErrorModal').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });



});