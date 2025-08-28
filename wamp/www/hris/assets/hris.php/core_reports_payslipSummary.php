<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$createdBy 		= $_SESSION['hris_EmpID'];
	$createdAt		= date('Y/m/d H:i:s');
	$periodYear 	= date('Y');

	if($master_key === 'periodcoverpayslipDetails'){

		$_SESSION['pypsEmployeeID'] 	=  $_POST["EmployeeID"];
		$_SESSION['pypsEmployeeAppID'] 	=  $_POST["EmployeeAppID"];
		$_SESSION['pypsEmployeeName'] 	=  $_POST["EmployeeName"];
		$_SESSION['pypspayrollStart'] 	=  $_POST["payrollStart"];
		$_SESSION['pypspayrollEnd'] 	=  $_POST["payrollEnd"];
		$_SESSION['pypspayrollDate'] 	=  $_POST["payrollDate"];
		$_SESSION['headercompID'] 		=  $_POST["payrollcompID"];
		$_SESSION['headerbranchID'] 	=  $_POST["payrollbranchID"];
		$_SESSION['payrollmmecID'] 		=  $_POST["payrollmmecID"];
		echo "success";

	}


	if($master_key === 'showlistofmasterfilepayslipsummary'){

		$_SESSION['pysumCompanyID'] 		=  $_POST["comp_id"];
		$_SESSION['pysumBranchID'] 			=  $_POST["branch_id"];
		$_SESSION['pysumDepartmentID'] 		=  $_POST["dep_ID"];
		$_SESSION['pysumPeriodStart'] 		=  $_POST["resperiondstart"];
		$_SESSION['pysumPeriodEnd'] 		=  $_POST["resperiondend"];
		$_SESSION['pysumBranchName'] 		=  $_POST["branch_name"];
		$_SESSION['pysumCompanyName'] 		=  $_POST["comp_Name"];
		$_SESSION['pysumDepartmentName'] 	=  $_POST["dep_Name"];
		$_SESSION['headercompID'] 			=  $_POST["comp_id"];
		$_SESSION['headerbranchID'] 		=  $_POST["branch_id"];
		echo "success";

	}

	if($master_key === 'showlistofmasterfilepayslipsummaryCompany'){

		$_SESSION['pysumCompanyID'] 		=  $_POST["comp_id"];
		$_SESSION['pysumBranchID'] 			=  $_POST["branch_id"];
		$_SESSION['pysumDepartmentID'] 		=  $_POST["dep_ID"];
		$_SESSION['pysumPeriodStart'] 		=  $_POST["resperiondstart"];
		$_SESSION['pysumPeriodEnd'] 		=  $_POST["resperiondend"];
		$_SESSION['pysumBranchName'] 		=  $_POST["branch_name"];
		$_SESSION['pysumCompanyName'] 		=  $_POST["comp_Name"];
		$_SESSION['pysumDepartmentName'] 	=  $_POST["dep_Name"];
		$_SESSION['headercompID'] 			=  $_POST["comp_id"];
		$_SESSION['headerbranchID'] 		=  $_POST["branch_id"];
		echo "success";

	}

	include("conn_close.php");
	
 ?>