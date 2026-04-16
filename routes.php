<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/




/**
 * --------------------------------------------------------------------------
 * ZKTeco ADMS Communication Routes
 * --------------------------------------------------------------------------
 * Author   : Ali Azgor Hridoy
 * Git User : @sumuhridoy2002
 * Project  : MSMLOGISTICS ERP Integration
 * Purpose  : Mapping hardcoded device paths to CI Controller methods.
 * --------------------------------------------------------------------------
 */

# Route for Attendance Data (Push and Handshake)
$route['iclock/cdata'] = 'zkteco/receiver';

# Route for Device Requesting Commands (GetRequest)
$route['iclock/getrequest'] = 'zkteco/receiver';



$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['zk/test'] = 'zk/test_connection';
$route['zk/pull'] = 'zk/pull_attendance';
$route['zk/view'] = 'zk/view_logs';








$route['default_controller'] = 'Login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['forgetPassword'] = 'Login/forget_password';
$route['otpPassword'] = 'Login/otp_password';
$route['passwordSetup'] = 'Login/password_setup';

$route['Dashboard'] = 'Home';
$route['myProfile'] = 'Home/profile';
$route['comProfile'] = 'Home/company_profile';
$route['aSetting'] = 'Home/account_setting';
$route['Setting'] = 'Home/setting_pages';
$route['uSetting'] = 'Home/user_setting_pages';
$route['uReport'] = 'Home/user_reports_pages';

$route['Department'] = 'Employee/emp_department';
$route['Designation'] = 'Employee/emp_designation';
$route['Employee'] = 'Employee/employee_list';
$route['clientEmployee'] = 'Employee/client_employee_list';
$route['newCEmployee'] = 'Employee/new_client_employee';
$route['viewCEmployee/(:num)'] = 'Employee/view_client_employee/$1';
$route['editCEmployee/(:num)'] = 'Employee/edit_client_employee/$1';

$route['sStructure'] = 'Hradmin/salary_structure_setup';
$route['workDays'] = 'Hradmin/working_day_setup';
$route['offTime'] = 'Hradmin/office_time_setup';
$route['leaveDays'] = 'Hradmin/leave_days_setup';
$route['lApplylist'] = 'Hradmin/leave_application_list';
$route['viewLeave/(:num)'] = 'Hradmin/view_user_leave/$1';

$route['Client'] = 'Customer/client_list';
$route['Project'] = 'Customer/project_list';
$route['projectLocation'] = 'Customer/project_location';

$route['empPayment'] = 'Employee_payment/index';
$route['nempPayment'] = 'Employee_payment/new_emp_payment';
$route['viewPayment/(:num)'] = 'Employee_payment/view_emp_payment/$1';
$route['viewBPayment/(:num)'] = 'Employee_payment/view_emp_bank_payment/$1';
$route['editEPayment/(:num)'] = 'Employee_payment/edit_emp_payment/$1';

$route['empOvertime'] = 'Employee_payment/overtime_list';
$route['newEOvertime'] = 'Employee_payment/new_overtime';
$route['viewEOvertime/(:num)'] = 'Employee_payment/view_overtime/$1';
$route['editEOvertime/(:num)'] = 'Employee_payment/edit_overtime/$1';

$route['Category'] = 'Category';
$route['Unit'] = 'Category/product_units';

$route['Product'] = 'Product';
$route['viewProduct/(:num)'] = 'Product/view_product/$1';
$route['pBarcode/(:num)'] = 'Product/create_product_barcode/$1';
$route['stockReport'] = 'Product/product_reports';
$route['stockLedger'] = 'Product/product_ledger';

$route['Purchase'] = 'Purchase';
$route['newPurchase'] = 'Purchase/new_purchase';
$route['viewPurchase/(:num)'] = 'Purchase/view_purchase/$1';
$route['editPurchase/(:num)'] = 'Purchase/edit_purchase/$1';
$route['purchaseReport'] = 'Purchase/purchases_reports';

$route['Sale'] = 'Sale';
$route['newSale'] = 'Sale/new_sale';
$route['viewSale/(:num)'] = 'Sale/view_invoice/$1';
$route['editSale/(:num)'] = 'Sale/edit_sale/$1';
$route['saleReport'] = 'Sale/sales_reports';

$route['Return'] = 'Returns';
$route['newReturn'] = 'Returns/new_return';
$route['viewReturn/(:num)'] = 'Returns/view_return/$1';
$route['editReturn/(:num)'] = 'Returns/edit_returns/$1';
$route['pReturn'] = 'Returns/purchase_return_list';
$route['newpReturn'] = 'Returns/new_purchase_return';
$route['viewpReturn/(:num)'] = 'Returns/view_purchase_return/$1';
$route['editpReturn/(:num)'] = 'Returns/edit_purchase_return/$1';











$route['saleProduct'] = 'Sale/sales_product_reports';
$route['tsProduct'] = 'Sale/top_sale_product_report';
$route['saleLedger'] = 'Sale/sales_ledger';
$route['newDSale'] = 'Sale/new_damage_sale';
$route['editDSale/(:num)'] = 'Sale/edit_damage_sale/$1';
$route['posSales']  = 'Sale/pos_sales_info';
$route['printPSale/(:num)'] = 'Sale/pos_sales_details/$1'; 

$route['emppReport']  = 'Employee_payment/emp_payment_report';

$route['fBonus'] = 'Hradmin/festival_bonus_setup';
$route['pBonus'] = 'Hradmin/performance_bonus_setup';
$route['empAttend'] = 'Hradmin/employee_attendance';
$route['newempAttend'] = 'Hradmin/new_employee_attendance';
$route['empAReport'] = 'Hradmin/emp_attendance_report';
$route['empAttendMachine'] = 'Hradmin/employee_attendance_machine';

$route['uRole'] = 'User/user_role';
$route['User'] = 'User/user_list';

$route['empReport'] = 'Employee/employee_report';
$route['empLedger'] = 'Employee/employee_ledger';

$route['Quotation'] = 'Quotation';
$route['newQuotation'] = 'Quotation/new_quotation';
$route['viewQuotation/(:num)'] = 'Quotation/view_quotation/$1';
$route['editQuotation/(:num)'] = 'Quotation/edit_quotation/$1';

$route['Manufacturer'] = 'Manufacturer';
$route['newManufacturer'] = 'Manufacturer/new_manufacturer';
$route['viewManufacturer/(:num)'] = 'Manufacturer/view_manufacturer/$1';
$route['editManufacturer/(:num)'] = 'Manufacturer/edit_manufacturer/$1';
$route['manufacturerReport'] = 'Manufacturer/manufacturer_reports';

$route['recipeList'] = 'Manufacturer/recipe_list';
$route['newRecipe'] = 'Manufacturer/new_recipe';
$route['viewRecipe/(:num)'] = 'Manufacturer/view_recipe/$1';
$route['editRecipe/(:num)'] = 'Manufacturer/edit_recipe/$1';
$route['newMRecipe'] = 'Manufacturer/new_recipe_manufacturer';
$route['editRManufacturer/(:num)'] = 'Manufacturer/edit_recipe_manufacturer/$1';



// Receipt Voucher
$route['rVoucher'] = 'Voucher/received_voucher_list';
$route['newRVoucher'] = 'Voucher/new_received_voucher';
$route['viewRVoucher/(:num)'] = 'Voucher/received_voucher_details/$1';
$route['editRVoucher/(:num)'] = 'Voucher/received_voucher_edit/$1';

// Payment Voucher
$route['pVoucher'] = 'Voucher/payment_voucher_list';
$route['newPVoucher'] = 'Voucher/new_payment_voucher';
$route['viewPVoucher/(:num)'] = 'Voucher/payment_voucher_details/$1';
$route['editPVoucher/(:num)'] = 'Voucher/payment_voucher_edit/$1';

// Contra Voucher
$route['cVoucher'] = 'Voucher/contra_voucher_list';
$route['newCVoucher'] = 'Voucher/new_contra_voucher';
$route['viewCVoucher/(:num)'] = 'Voucher/contra_voucher_details/$1';
$route['editCVoucher/(:num)'] = 'Voucher/contra_voucher_edit/$1';

//Journal Entry
$route['jVoucher'] = 'Voucher/journal_voucher_list';
$route['newJVoucher'] = 'Voucher/new_journal_voucher';
$route['viewJVoucher/(:num)'] = 'Voucher/journal_voucher_details/$1';
$route['editJVoucher/(:num)'] = 'Voucher/journal_voucher_edit/$1';

$route['mAType'] = 'Chartofaccounting/major_account_type_list';
$route['sAType'] = 'Chartofaccounting/sub_account_type_list';
$route['cAType'] = 'Chartofaccounting/child_account_type_list';
$route['newCAccount'] = 'Chartofaccounting/new_child_account_type';
$route['editCAccount/(:num)'] = 'Chartofaccounting/edit_child_account/$1';

$route['coaReport'] = 'Chartofaccounting/chart_of_account_report';
$route['balanceSheet'] = 'Chartofaccounting/balance_sheet_list';
$route['incomeStatement'] = 'Chartofaccounting/income_statement_list';
$route['trailBalance'] = 'Chartofaccounting/trail_balance_list';
$route['generalLedger'] = 'Chartofaccounting/general_ledger_list';
$route['general2Ledger'] = 'Chartofaccounting/general_2ledger_list';
$route['voucherLedger'] = 'Chartofaccounting/voucher_ledger_report';
$route['eSMentReport'] = 'Chartofaccounting/equity_statement_report';
$route['cashFReport'] = 'Chartofaccounting/cash_flow_report';

$route['user_with_device'] = 'welcome/user_id_with_device';
$route['deviceEmployee'] = 'welcome/user_info';

$route['userAccess'] = 'Access_setup/user_access_setup';
$route['viewUAccess/(:num)'] = 'Access_setup/view_uaccess_setup/$1';
$route['editUAccess/(:num)'] = 'Access_setup/edit_uaccess_setup/$1';

$route['notice'] = 'Hradmin/user_notice';
$route['uNotice'] = 'Hradmin/user_notice_lists';
$route['empAttend'] = 'Hradmin/employee_attendance';
$route['lPayment'] = 'Hradmin/leave_payment_list';
$route['otPayment'] = 'Hradmin/overtime_payment_list';

$route['supReport'] = 'Supplier/supplier_report';
$route['supLedger'] = 'Supplier/supplier_ledger';

$route['Workschedule'] = 'Workschedule/work_schedule_list';
$route['newWSchedule'] = 'Workschedule/new_work_schedule';
$route['viewWSchedule/(:num)'] = 'Workschedule/view_work_schedule/$1';
$route['editWSchedule/(:num)'] = 'Workschedule/edit_work_schedule/$1';

$route['Requisition'] = 'Requisition/requisition_list';
$route['newRequisition'] = 'Requisition/new_requisition';
$route['viewRequisition/(:num)'] = 'Requisition/view_requisition/$1';
$route['editRequisition/(:num)'] = 'Requisition/edit_requisition/$1';

$route['Consumption'] = 'Requisition/consumption_list';
$route['newConsumption'] = 'Requisition/new_consumption';
$route['viewConsumption/(:num)'] = 'Requisition/view_consumption/$1';
$route['editConsumption/(:num)'] = 'Requisition/edit_consumption/$1';




