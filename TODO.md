# TODO List for Scholarship Application Features

## 1. Implement User Scholarship Registration
- [x] Create ScholarshipController (list active scholarships, show registration form, handle submission)
- [x] Add routes for scholarship listing and registration (under authenticated user middleware)
- [x] Create views: scholarships/index.blade.php (list scholarships), scholarships/register.blade.php (registration form)
- [x] Update Registration model if needed (add fillable fields, relationships)

## 2. Add Staff Verification Features
- [x] Create VerificationController (view pending registrations, approve/reject with notes)
- [x] Add routes for verification under staff middleware
- [x] Create views: staff/verifications.blade.php (list pending), staff/verify.blade.php (verification form)

## 3. Create Staff Accounts
- [x] Create StaffSeeder.php for initial staff accounts (role 'staff')
- [x] Run seeder to create staff accounts

## 4. Admin CRUD for Staff Profiles
- [x] Create StaffController (list, create, edit, delete staff profiles)
- [x] Add routes for staff management under admin middleware
- [x] Create views: admin/staff/index.blade.php, admin/staff/create.blade.php, admin/staff/edit.blade.php, admin/staff/show.blade.php

## 5. Testing and Validation
- [x] Test user registration flow
- [x] Test staff verification flow
- [x] Test admin staff CRUD
- [x] Add proper validation and error handling in controllers
- [x] Ensure middleware protection on routes
