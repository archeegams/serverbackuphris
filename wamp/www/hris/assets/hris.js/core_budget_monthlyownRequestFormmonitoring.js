$(document).ready(function(){

    // $(document).bind("contextmenu",function(e){
    //     return false;
    // });

    var ErrorTimer = setInterval(timerIncrement, 1000);
    function timerIncrement(){
        ErrorTimer++;
        console.log(ErrorTimer);
        if(ErrorTimer == 3){
            $('#modalerrorhandler').modal('hide');
            $('#dataloading').modal('hide');
            $('#confirmedLock').modal('hide');
            $('#modalforapprovalstatus').modal('hide');
        }
    }

    listofrequestformforapproval();

    function listofrequestformforapproval(){

        var searchRequestFormNumber = $('#searchRequestFormNumber').val();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyownRequestFormmonitoring.php',
            data:   { master_key: "listofrequestformforapproval", searchRequestFormNumber:searchRequestFormNumber },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#listofrequestformforapproval').empty();
                $('#listofrequestformforapproval').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;

            }

        });

    }

    $('#searchRequestFormNumber').on('input',function(){

        listofrequestformforapproval();

    });


    $('#listofrequestformforapproval').on('click','a',function(){

        var arrHeaderBudget         = $(this).attr('id').split("*+*+*");
        var headerKey               = arrHeaderBudget[0];
        var brfh_id                 = arrHeaderBudget[1];
        var brfh_bmaID              = arrHeaderBudget[2];
        var brfh_purpose            = arrHeaderBudget[3];
        var brfh_supplier           = arrHeaderBudget[4];
        var brfh_supplieraddress    = arrHeaderBudget[5];
        var employeeName            = arrHeaderBudget[6];
        var paymentParticular       = arrHeaderBudget[7];
        var requestFID              = arrHeaderBudget[8];
        var brfh_appointment        = arrHeaderBudget[9];
        var brfh_modifiedAt         = arrHeaderBudget[10];
        var bma_description         = arrHeaderBudget[11];
        var requeststatus           = arrHeaderBudget[12];
        var brfh_compID             = arrHeaderBudget[13];
        var brfh_branchID           = arrHeaderBudget[14];
        var brfh_depID              = arrHeaderBudget[15];
        var brfh_approvedBy         = arrHeaderBudget[16];
        var brfh_approvedAt         = arrHeaderBudget[17];
    
        if(headerKey === "rfapproval"){

            
            $('#brfi_brfhID').html(brfh_id);
            $('#requestFDate').html(brfh_modifiedAt);
            $('#requestFNumber').html(requestFID);
            $('#supplierName').html(brfh_supplier);
            $('#billingpayment').html(paymentParticular);
            $('#supplierAddress').html(brfh_supplieraddress);
            $('#employeeName').html(employeeName);
            listofrequestiteminformation();
            $('#modalrequestforapprovalTitle').html(requeststatus+' : '+bma_description);
            $('#modalrequestforapproval').modal('show');

        // }else if(headerKey === "addDetails"){

        //     $.ajax({
        //         type:   'POST',
        //         url:    '../assets/hris.php/core_budget_monthlyownRequestFormmonitoring.php',
        //         data:   { master_key: "listofrequestformforapprovaladdDetails", bmh_id:bmh_id, bmh_monthName:bmh_monthName, bmh_year:bmh_year, 
        //                 bmh_branchID:bmh_branchID, bmh_compID:bmh_compID, bmh_depID:bmh_depID, bmh_status:bmh_status, bmh_monthNum:bmh_monthNum, 
        //                 bmh_createdBy:bmh_createdBy, bmh_position:bmh_position, bmh_approvedBy:bmh_approvedBy },
        //         success: function(data){
        //             // alert(data);
        //             // console.log(data);
        //             if(data === "newallocation"){
        //                 window.open("budget_monthlyProposalOverview.php#" + bmh_monthName + bmh_year, "_self");
        //             }else{
        //                 $('#modalerrorhandlermessage').html('Data-Relation : Sorry, Budget Proposal Allocation is already CUT-OFF!');
        //                 $('#modalerrorhandler').modal('show');
        //                 ErrorTimer = 0;
        //             }
                    
        //         }
        //     });

        }else if(headerKey === "printDetails"){
            
            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_budget_monthlyownRequestFormmonitoring.php',
                data:   { master_key: "listofrequestformforapprovalprintDetails", brfh_id:brfh_id, brfh_bmaID:brfh_bmaID, 
                        brfh_purpose:brfh_purpose, brfh_supplier:brfh_supplier, brfh_supplieraddress:brfh_supplieraddress,
                        employeeName:employeeName, paymentParticular:paymentParticular, requestFID:requestFID, 
                        brfh_appointment:brfh_appointment, brfh_modifiedAt:brfh_modifiedAt, bma_description:bma_description, 
                        requeststatus:requeststatus, brfh_compID:brfh_compID, brfh_branchID:brfh_branchID, brfh_depID:brfh_depID, 
                        brfh_approvedBy:brfh_approvedBy, brfh_approvedAt:brfh_approvedAt},
                success: function(data){
                    // alert(data);
                    // console.log(data);
                    window.open("../reports/printrequestformdepartment.php#RF" + requestFID, "_blank");
                }
            });

        }else if(headerKey === "forapproval"){

            $('#modalforapprovalstatusTitle').html('Data-Relation : Please wait, Budget is for Approval Status');
            $('#modalforapprovalstatus').modal('show');
            ErrorTimer = 0;

        }else{

            $('#modalerrorhandlermessage').html('Data-Relation : Sorry, Unknown Transaction');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }

    });

    function listofrequestiteminformation(){

        var brfi_brfhID   = $('#brfi_brfhID').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyownRequestFormmonitoring.php',
            data:{  master_key:"listofrequestiteminformation", brfi_brfhID:brfi_brfhID },
            success: function(data) {
                // alert(data);
                // console.log(data);
                var arrData = data.split('#*#*#');
                $('#listofrequestiteminformation tbody').empty();
                $('#listofrequestiteminformation tbody').append(arrData[0]);
                $('#listofrequestiteminformationtotal tbody').empty();
                $('#listofrequestiteminformationtotal tbody').append(arrData[1]);
                $('#tgrandtotal').html(arrData[2]);
                $('#dgrandtotal').html(arrData[3]);
                $('#rfitemcounter').html(arrData[4]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                if(arrData[3] == 0){
                    $('#modalindirequestnewItem').modal('hide');
                }
                ErrorTimer = 0;
            }
        });

    }






    





});