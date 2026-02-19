<?php

use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\BankAccountVerificationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserprofileController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;


//ROLES _ TABLE --------------------------------------------------------------------------------------------------------

Route::get('/roles/create', function () {
    return view('roles.create');
});

Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');

Route::post('/roles',[RoleController::class, 'store'])->name('roles.store');
// فرم ویرایش
Route::get('/roles/{id}/edit', [RoleController::class, 'edit']);

// آپدیت
Route::post('/roles/{id}', [RoleController::class, 'update']);

// حذف
Route::post('/roles/{id}/delete', [RoleController::class, 'destroy']);


//USERS _ TABLE --------------------------------------------------------------------------------------------------------

// نمایش فرم
Route::get('/users/create', function () {
    return view('users.create');
});

Route::get('/users', [UserController::class, 'index'])->name('users.index');

Route::post('/users/store', [UserController::class, 'store'])->name('users.store');

Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');

Route::post('/users/{id}', [UserController::class, 'update'])->name('users.update');

Route::post('/users/{id}/delete', [UserController::class, 'destroy'])->name('users.destroy');

//Route::resource('users', UserController::class);


// USER_PROFILE _ TABLE ------------------------------------------------------------------------------------------------

Route::get('/userprofile/create',function(){
    return view('UserProfiles.create');

});

Route::get('/UserProfiles', [UserprofileController::class, 'index'])->name('UserProfiles.index');

Route::post('/UserProfiles', [UserprofileController::class, 'store'])->name('UserProfiles.store');

Route::get('/UserProfiles/{id}/edit', [UserprofileController::class, 'edit'])->name('UserProfiles.edit');

Route::post('/UserProfiles/{id}', [UserprofileController::class, 'update'])->name('UserProfiles.update');

Route::post('/UserProfiles/{id}/delete', [UserprofileController::class, 'destroy'])->name('UserProfiles.destroy');


//  WALLETS _ TABLE ----------------------------------------------------------------------------------------------------

Route::get('/wallets/create', function () {
    return view('wallets.create');
});

Route::get('/wallets', [WalletController::class, 'index'])->name('wallets.index');

Route::post('/wallets/store', [WalletController::class, 'store'])->name('wallets.store');



//User_Kyc_Profile _ TABLE ---------------------------------------------------------------------------------------------

Route::get('/user_kyc_profile/create',function(){
    return view('User_Kyc_Profile.create');
});

Route::get('/user_kyc_profile', [\App\Http\Controllers\User_Kyc_ProfileController::class,'index'])->name('User_kyc_Profiles.index');

Route::post('/user_kyc_profile', [\App\Http\Controllers\User_Kyc_ProfileController::class,'store'])->name('User_kycProfiles.store');

//  IDENTITY_VERIFICATIONS _ TABLE -------------------------------------------------------------------------------------

Route::get('identity_verifications/create',function(){
    return view('identity_verifications.create');
});

Route::get('identity_verifications', [\App\Http\Controllers\Identity_VerificationsController::class,'index'])->name('identity_verifications.index');

Route::post('identity_verifications', [\App\Http\Controllers\Identity_VerificationsController::class,'store'])->name('identity_verifications.store');

//  USER_DOCUMENTS  - TABLE---------------------------------------------------------------------------------------------

Route::get('user_documents/create',function(){
    return view('User_documents.create');
});

Route::get('user_documents/index',[\App\Http\Controllers\user_document_controller::class,'index'])->name('user_documents.index');

Route::post('user_documents/store',[\App\Http\Controllers\user_document_controller::class,'store'])->name('user_documents.store');

// WALLET_TRANSACTION --------------------------------------------------------------------------------------------------

Route::get('wallets_transactions/create',function() {
    return view('wallets_transactions.create');
});

Route::get('wallets_transactions/index',[\App\Http\Controllers\wallet_transaction_controller::class,'index'])->name('wallet_transactions.index');

Route::post('wallets_transactions/store',[\App\Http\Controllers\wallet_transaction_controller::class,'store'])->name('wallet_transactions.store');

//BANK_ACCOUNT----------------------------------------------------------------------------------------------------------

Route::get('bank_accounts/create',function(){
    return view('BankAccounts.create');
});

Route::get('bankaccounts', [BankAccountController::class, 'index'])->name('BankAccounts.index');

Route::post('bankaccounts', [BankAccountController::class, 'store'])->name('BankAccounts.store');

//BANK_ACCOUNT_VERIFICATION---------------------------------------------------------------------------------------------

Route::get('bank_account_verification/create',function(){
    return view('BankAccountVerifications.create');
});

Route::get('bankaccountverifications', [BankAccountVerificationController::class, 'index'])->name('Bank_Account_Verifications.index');


Route::post('bankaccountverifications', [BankAccountVerificationController::class, 'store'])->name('Bank_Account_Verifications.store');

//ORDERS----------------------------------------------------------------------------------------------------------------
Route::get('orders/create',function(){
    return view('orders.create');
});

Route::get('orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');

Route::post('orders', [\App\Http\Controllers\OrderController::class, 'store'])->name('orders.store');


// PAYMENT_GATEWAYS-----------------------------------------------------------------------------------------------------

Route::get('payment_gateways/create',function(){
    return view('PaymentGateways.create');
});

Route::get('payment_gateways',[\App\Http\Controllers\PaymentGatewaysController::class,'index'])->name('payment_gateways.index');

Route::post('payment_gateways', [\App\Http\Controllers\PaymentGatewaysController::class, 'store'])->name('payment_gateways.store');

// TRANSACTION ---------------------------------------------------------------------------------------------------------

Route::get('transactions/create',function(){
    return view('Transactions.create');

});

Route::get('transactions',[\App\Http\Controllers\TransactionController::class,'index'])->name('Transactions.index');

Route::post('transactions', [\App\Http\Controllers\TransactionController::class, 'store'])->name('Transactions.store');

//SETTINGS--------------------------------------------------------------------------------------------------------------

Route::get('settings/create',function(){
    return view('Settings.create');
});
Route::get('settings',[\App\Http\Controllers\SettingController::class,'index'])->name('Settings.index');

Route::post('settings', [\App\Http\Controllers\SettingController::class, 'store'])->name('Settings.store');

//EXTERNAL_SERVICES-----------------------------------------------------------------------------------------------------

Route::get('external_services/create',function(){
    return view('ExternalServices.create');
});

Route::get('external_services',[\App\Http\Controllers\ExternalServiceController::class,'index'])->name('ExternalServices.index');

Route::post('external_services',[\App\Http\Controllers\ExternalServiceController::class,'store'])->name('ExternalServices.store');
//KYC_AUDIT_LOGS--------------------------------------------------------------------------------------------------------

Route::get('kyc_audit_logs/create',function(){
    return view('KycAuditLogs.create');
});

Route::get('kyc_audit_logs',[\App\Http\Controllers\KycAuditLogsController::class,'index'])->name('KycAuditLogs.index');

Route::post('kyc_audit_logs', [\App\Http\Controllers\KycAuditLogsController::class, 'store'])->name('KycAuditLogs.store');

//REQUEST_WITHDRAW------------------------------------------------------------------------------------------------------

Route::get('request_withdraw/create',function(){
    return view('RequestWithdraw.create');
});

Route::get('request_withdraw',[\App\Http\Controllers\RequestWithdrawController::class,'index'])->name('RequestWithdraw.index');

Route::post('request_withdraw', [\App\Http\Controllers\RequestWithdrawController::class, 'store'])->name('RequestWithdraw.store');

//
