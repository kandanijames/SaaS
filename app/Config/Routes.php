<?php 

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('test', 'Home::test');

$routes->get('login', 'Auth::login');
$routes->post('loginProcess', 'Auth::loginProcess');
$routes->get('logout', 'Auth::logout');

// Auth / Password Reset Routes
$routes->get('auth/activate', 'Auth::activate'); 
$routes->post('auth/sendOtp', 'Auth::sendOtp');
$routes->get('auth/verify_otp', 'Auth::verifyOtp');
$routes->post('auth/checkOtp', 'Auth::checkOtp');
$routes->get('auth/reset_password', 'Auth::resetPassword');
$routes->post('auth/updatePassword', 'Auth::updatePassword');

// SuperAdmin Routes
$routes->group('superadmin', ['filter' => 'auth:superadmin'], function($routes) {
    $routes->get('dashboard', 'SuperAdmin::dashboard');
    $routes->get('addSchool', 'SuperAdmin::addSchool');
    $routes->post('storeSchool', 'SuperAdmin::storeSchool');
});

// SchoolAdmin Routes
$routes->get('dashboard', 'SchoolAdmin::index', ['filter' => 'auth:schooladmin']);
$routes->group('schooladmin', ['filter' => 'auth:schooladmin'], function($routes) {
    $routes->get('dashboard', 'SchoolAdmin::index');
    $routes->get('classes', 'SchoolAdmin::manageClasses');
    $routes->post('saveClass', 'SchoolAdmin::saveClass');
    $routes->get('deleteClass/(:num)', 'SchoolAdmin::deleteClass/$1');
    $routes->get('teachers', 'SchoolAdmin::manageTeachers');
    $routes->post('saveTeacher', 'SchoolAdmin::saveTeacher');
    $routes->get('deleteTeacher/(:num)', 'SchoolAdmin::deleteTeacher/$1');
    $routes->get('academic-years', 'SchoolAdmin::manageAcademicYears');
    $routes->post('saveAcademicYear', 'SchoolAdmin::saveAcademicYear');
    $routes->get('subjects', 'SchoolAdmin::manageSubjects');
    $routes->post('saveSubject', 'SchoolAdmin::saveSubject');
    $routes->get('deleteSubject/(:num)', 'SchoolAdmin::deleteSubject/$1');
    $routes->get('assignments', 'SchoolAdmin::manageAssignments');
    $routes->post('saveAssignment', 'SchoolAdmin::saveAssignment');
    $routes->get('deleteAssignment/(:num)', 'SchoolAdmin::deleteAssignment/$1');
    $routes->get('addStudent', 'SchoolAdmin::addStudent');
    $routes->post('saveStudent', 'SchoolAdmin::saveStudent');
    $routes->get('students', 'SchoolAdmin::manageStudents');
    $routes->get('viewStudent/(:num)', 'SchoolAdmin::viewStudent/$1');
    $routes->get('editStudent/(:num)', 'SchoolAdmin::editStudent/$1');
    $routes->post('updateStudent', 'SchoolAdmin::updateStudent');
    $routes->get('missing-subjects', 'SchoolAdmin::checkMissingSubjectAssignments');
    $routes->get('checkMissingSubjectAssignments', 'SchoolAdmin::checkMissingSubjectAssignments');
    $routes->get('manageStudentSubjects/(:num)', 'SchoolAdmin::manageStudentSubjects/$1');
    $routes->post('saveStudentSubjects', 'SchoolAdmin::saveStudentSubjects');
    $routes->get('users', 'SchoolAdmin::users');
    $routes->get('addUser', 'SchoolAdmin::addUser');
    $routes->post('saveUser', 'SchoolAdmin::saveUser');
    $routes->get('students/manage_subjects/(:num)', 'SchoolAdmin::manageStudentSubjects/$1');
    $routes->post('students/saveStudentSubjects', 'SchoolAdmin::saveStudentSubjects');
    $routes->get('terms', 'SchoolAdmin::manageTerms');
	$routes->post('saveTerm', 'SchoolAdmin::saveTerm');
	$routes->get('staff', 'SchoolAdmin::users');
	// Route for the Edit Page (Shows the form)
	$routes->get('editUser/(:num)', 'SchoolAdmin::editUser/$1');

	// Route for the Update Action (Processes the form submission)
	$routes->post('updateUser/(:num)', 'SchoolAdmin::updateUser/$1');

	// Route for Delete
	$routes->get('deleteUser/(:num)', 'SchoolAdmin::deleteUser/$1');

	// Exam Blueprints
	$routes->get('setup-blueprint', 'SchoolAdmin::setupBlueprint');
	$routes->post('save-blueprint', 'SchoolAdmin::saveBlueprint');
	$routes->get('blueprints', 'SchoolAdmin::listBlueprints');
	$routes->get('view-blueprint/(:num)', 'SchoolAdmin::viewBlueprint/$1');
	$routes->get('deleteBlueprint/(:num)', 'SchoolAdmin::deleteBlueprint/$1');
	$routes->get('clone-blueprint/(:num)', 'SchoolAdmin::cloneBlueprint/$1');
	$routes->get('edit-blueprint/(:num)', 'SchoolAdmin::editBlueprint/$1');
	$routes->post('update-blueprint/(:num)', 'SchoolAdmin::updateBlueprint/$1');

});

// Teacher Routes
$routes->group('teacher', ['filter' => 'auth:teacher'], function($routes) {
    $routes->get('dashboard', 'Teacher::index');
    $routes->get('subject-register/(:num)', 'Teacher::subjectRegister/$1');
    $routes->post('saveSubjectAttendance', 'Teacher::saveSubjectAttendance'); 
    $routes->get('daily-register/(:num)', 'Teacher::dailyRegister/$1'); 
    $routes->post('saveDailyAttendance', 'Teacher::saveDailyAttendance');
    $routes->get('absence-report', 'Teacher::absenceReport');
    $routes->get('my-classes', 'Teacher::myClasses');
    $routes->get('viewChildAttendance/(:num)', 'Teacher::viewChildAttendance/$1');
});

// Parent Routes
$routes->group('parent', ['filter' => 'auth:parent'], function($routes) {
    $routes->get('dashboard', 'ParentController::dashboard');
    $routes->get('attendance/(:num)', 'ParentController::viewChildAttendance/$1');
    $routes->get('downloadAttendancePdf/(:num)', 'ParentController::downloadAttendancePdf/$1');
});

// Clerk Routes (FIXED)
$routes->group('clerk', ['filter' => 'auth:clerk,schooladmin'], function($routes) {
    $routes->get('/', 'Clerk::index'); // This handles base_url('clerk')
    $routes->get('viewClass/(:num)', 'Clerk::viewClass/$1');
    $routes->get('transferStudent/(:num)', 'Clerk::transferStudent/$1');
    $routes->post('processTransfer', 'Clerk::processTransfer');
    $routes->get('withdrawnStudents', 'Clerk::withdrawnStudents');
    $routes->get('reEnroll/(:num)', 'Clerk::reEnroll/$1');
    $routes->get('manageStudentSubjects/(:num)', 'Clerk::manageStudentSubjects/$1');
    $routes->post('saveStudentSubjects', 'Clerk::saveStudentSubjects');
    $routes->get('withdrawStudent/(:num)', 'Clerk::withdrawStudent/$1');
    $routes->get('students', 'SchoolAdmin::manageStudents');
});