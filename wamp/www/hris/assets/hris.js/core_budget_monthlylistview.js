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
        }else if(ErrorTimer == 60){
            listofmasterfileapprovedbudgetallocation();
        }
    }

    // $('#dataloadingTitle').html("Please Wait!");
    // $('#dataloading').modal('show');
    listofbudgetcategory();
    listofmasterfileYearsplusone();
    listofmasterfileMonthsplusone();
    listofmasterfilecompanysignatory();
    listofmasterfilecompanysignatoryfirst();
    // idmonthlybudgetdetails();
    // listofmasterfileapprovedbudgetallocation();

    function listofbudgetcategory(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:{  master_key:"listofbudgetcategory" },
            success: function(data) {
                $('#listofbudgetcategory').empty();
                $('#listofbudgetcategory').append(data);
            }
        });

    }

    $('#listofbudgetcategory').change(function(){

        listofmasterfileapprovedbudgetallocation();

    });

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
                    listofmasterfileapprovedbudgetallocation();
                }
            }
        });

    }

    $('#listofmasterfileMonthsplusone').change(function(){

        var idTodayMonth = $('#listofmasterfileMonthsplusone').val();
        $('#idTodayMonth').html(idTodayMonth);
        listofmasterfileapprovedbudgetallocation();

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
                listofmasterfileapprovedbudgetallocation();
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
                // listofmasterfilecompanysignatoryfirst();
            }
        });

    }

    function idmonthlybudgetdetails(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlylistview.php',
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
        listofmasterfileapprovedbudgetallocation();

    });


    function listofmasterfileapprovedbudgetallocation(){

        var companyName = $('#bmh_compID').val();
        var bmh_compID  = $('#bmhcompID').html();
        var bmh_year    = $('#idTodayYear').html();
        var bmh_month   = $('#idTodayMonth').html();
        var bcategory   = $('#listofbudgetcategory').val();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlylistview.php',
            data:   { master_key: "listofmasterfileapprovedbudgetallocation", bmh_compID:bmh_compID, bmh_year:bmh_year, 
                    bmh_month:bmh_month, companyName:companyName, bcategory:bcategory},
            success: function(data){
                // alert(data);
                // console.log(data);
                var arrData = data.split('#*#*#');
                $('#listofmasterfileapprovedbudgetallocation').empty();
                $('#listofmasterfileapprovedbudgetallocation').append(arrData[0]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                $('#totalapprovedallocation').html(arrData[1]);
                ErrorTimer = 0;

            }

        });

    }


    $('#listofmasterfileapprovedbudgetallocation').on('click','a',function(){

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
                url:    '../assets/hris.php/core_budget_monthlylistview.php',
                data:   { master_key: "listofmasterfileapprovedbudgetallocationapprovalDetails", bmh_id:bmh_id, bmh_monthName:bmh_monthName, bmh_year:bmh_year, 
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

        }else if(mbudgetKey === "allowateration"){

            $('#modalbudgetallowaterationID').html(bmh_id);
            $('#modalbudgetallowaterationTitle').html('Allow Alteration Budget of '+bmh_depID+' • '+bmh_branchID+', '+bmh_compID+
                                ' with total of '+totalallocation+' is ready');
            $('#modalbudgetallowateration').modal('show');

        }else if(mbudgetKey === "printDetails"){

            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_budget_monthlylistview.php',
                data:   { master_key: "listofmasterfileapprovedbudgetallocationprintDetails", bmh_id:bmh_id, bmh_monthName:bmh_monthName, bmh_year:bmh_year, 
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
            url:    '../assets/hris.php/core_budget_monthlylistview.php',
            data:   { master_key: "modalbudgetunpostedEvent", bmh_id:bmh_id },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Unposted Budget');
                    $('#dataloading').modal('show');
                    listofmasterfileapprovedbudgetallocation();
                    $('#modalbudgetunposted').modal('hide');

                }else{

                    $('#idErrorMessage').html('Data-Relation : Unknown Posted Transaction!');
                    $('#idErrorModal').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });


    $('#modalbudgetallowaterationEvent').on('click',function(){

        var bmh_id = $('#modalbudgetallowaterationID').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlylistview.php',
            data:   { master_key: "modalbudgetallowaterationEvent", bmh_id:bmh_id },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Allow Alteration Budget');
                    $('#dataloading').modal('show');
                    listofmasterfileapprovedbudgetallocation();
                    $('#modalbudgetallowateration').modal('hide');

                }else{

                    $('#idErrorMessage').html('Data-Relation : Unknown Posted Transaction!');
                    $('#idErrorModal').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });



});