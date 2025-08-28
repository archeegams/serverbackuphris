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
        }else if(ErrorTimer == 15){
            listofbudgetallocationoverview();
        }
    }

    // $('#dataloadingTitle').html("Please Wait!");
    // $('#dataloading').modal('show');
    listofmasterfileYearsplusone();
    listofmasterfileMonthsplusone();
    listofmasterfilecompanysignatory();
    // listofmasterfilecompanysignatoryfirst();

    function listofbudgetallocationoverview(){

        var companyName = $('#bmh_compID').val();
        var bmh_compID  = $('#bmhcompID').html();
        var bmh_year    = $('#idTodayYear').html();
        var bmh_month   = $('#idTodayMonth').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyoverview.php',
            data:   { master_key: "listofbudgetallocationoverview", bmh_compID:bmh_compID, bmh_year:bmh_year, bmh_month:bmh_month, 
                    companyName:companyName},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#listofbudgetallocationoverview').empty();
                $('#listofbudgetallocationoverview').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;

            }

        });

    }

    function listofmasterfileYearsplusone(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:{  master_key:"listofmasterfileYearsplusone" },
            success: function(data) {
                $('#listofmasterfileYearsplusone').empty();
                $('#listofmasterfileYearsplusone').append(data);
            }
        });

    }

    $('#listofmasterfileYearsplusone').change(function(){

        var idTodayYear = $('#listofmasterfileYearsplusone').val();
        $('#idTodayYear').html(idTodayYear);
        listofmasterfileMonthsplusone();

    });


    function listofmasterfileMonthsplusone(){

        var bmhcompID   = $('#bmhcompID').html();
        var idTodayYear = $('#listofmasterfileYearsplusone').val();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:{  master_key:"listofmasterfileMonthsplusone", idTodayYear:idTodayYear },
            success: function(data) {
                var data = data.split('*+*+*');
                $('#listofmasterfileMonthsplusone').empty();
                $('#listofmasterfileMonthsplusone').append(data[0]);
                $('#idTodayMonth').html(data[1]);
                if(bmhcompID != 0){
                    listofbudgetallocationoverview();
                }
            }
        });

    }

    $('#listofmasterfileMonthsplusone').change(function(){

        var idTodayMonth = $('#listofmasterfileMonthsplusone').val();
        $('#idTodayMonth').html(idTodayMonth);
        listofbudgetallocationoverview();

    });

    function listofmasterfilecompanysignatoryfirst(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "listofmasterfilecompanysignatoryfirst" },
            success: function(data){
                // alert(data);
                // console.log(data);
                var arrData = data.split('*+*+*');
                $('#bmhcompID').html(arrData[0]);
                $('#bmhcompIDCutoff').html(arrData[1]);
                listofbudgetallocationoverview();
            }
        });

    }

    function listofmasterfilecompanysignatory(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "listofmasterfilecompanysignatory" },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#bmh_compID').empty();
                $('#bmh_compID').append(data);
                listofbudgetallocationoverview();
                // listofmasterfilecompanysignatoryfirst();
            }
        });

    }

    function idmonthlybudgetdetails(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyoverview.php',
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
        var arrData = snbx_compID.split('*+*+*');
        $('#bmhcompID').html(arrData[0]);
        $('#bmhcompIDCutoff').html(arrData[1]);
        listofbudgetallocationoverview();

    });


    $('#listofbudgetallocationoverview').on('click','a',function(){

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
        var budgetcreated   = mbudgetInfo[13];

        if(mbudgetKey === "forapproval"){

            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_budget_monthlyoverview.php',
                data:   { master_key: "listofbudgetallocationoverviewapprovalDetails", bmh_id:bmh_id, bmh_monthName:bmh_monthName, bmh_year:bmh_year, 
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
                url:    '../assets/hris.php/core_budget_monthlyoverview.php',
                data:   { master_key: "listofbudgetallocationoverviewprintDetails", bmh_id:bmh_id, bmh_monthName:bmh_monthName, bmh_year:bmh_year, 
                        bmh_branchID:bmh_branchID, bmh_compID:bmh_compID, bmh_depID:bmh_depID, bmh_status:bmh_status, bmh_monthNum:bmh_monthNum, 
                        bmh_createdBy:bmh_createdBy, bmh_position:bmh_position, bmh_approvedBy:bmh_approvedBy, budgetcreated:budgetcreated },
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
            url:    '../assets/hris.php/core_budget_monthlyoverview.php',
            data:   { master_key: "modalbudgetunpostedEvent", bmh_id:bmh_id },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Unposted Budget');
                    $('#dataloading').modal('show');
                    listofbudgetallocationoverview();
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