<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Development Admission Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card">
                    <div class="card-body p-5">
                        <!-- Header with Logo -->
                        <div class="card text-white bg-primary mb-4 position-relative">
                            <div class="card-body text-center py-4 px-4 position-relative" style="padding-left: 120px;">
                                <div class="rounded-circle bg-white d-flex align-items-center justify-content-center position-absolute top-50 start-0 translate-middle-y ms-4" style="width: 90px; height: 90px; border: 3px solid #4e73df;">
                                    <img src="images/Nextin Tech Hub Logo-01.jpg" alt="Academy Logo" class="rounded-circle" style="width: 80px; height: 80px;">
                                </div>
                                <h1 class="h3 mb-2">ADMISSION FORM</h1>
                                <h2 class="h5 mb-0"><i class="fas fa-laptop-code me-2"></i>WEB DEVELOPMENT PROGRAM</h2>
                            </div>
                        </div>

                       <form id="admissionForm" action="{{ route('admission.submit') }}" method="POST" enctype="multipart/form-data">
    @csrf
                            <!-- Personal Information Section -->
                            <div class="bg-light border-start border-primary border-5 rounded p-3 mb-4">
                                <i class="fas fa-user-circle me-2"></i>Personal Information
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name:</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" name="full_name" placeholder="Enter your full name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone Number:</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="text" class="form-control" name="phone_number" placeholder="03XX-XXXXXXX" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Father's Name:</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
                                        <input type="text" class="form-control" name="father_name" placeholder="Enter father's name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email Address:</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control" name="email" placeholder="example@domain.com" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class=" Happcol-md-6">
                                    <label class="form-label fw-semibold">Address:</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-home"></i></span>
                                        <input type="text" class="form-control" name="address" placeholder="House #, Street, Area" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">City:</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-city"></i></span>
                                        <input type="text" class="form-control" name="city" placeholder="Your city" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Date of Submission:</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                        <input type="date" class="form-control" name="submission_date" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Course Selection Section -->
                            <div class="bg-light border-start border-primary border-5 rounded p-3 mb-4">
                                <i class="fas fa-book-open me-2"></i>Course Selection
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input course-checkbox" type="checkbox" id="frontend" name="courses[]" value="frontend" data-fee="30000" data-name="FrontEnd Development">
                                        <label class="form-check-label" for="frontend">FrontEnd Development</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input course-checkbox" type="checkbox" id="backend" name="courses[]" value="backend" data-fee="30000" data-name="BackEnd Development">
                                        <label class="form-check-label" for="backend">BackEnd Development</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input course-checkbox" type="checkbox" id="fullstack" name="courses[]" value="fullstack" data-fee="60000" data-name="Full Stack Development">
                                        <label class="form-check-label" for="fullstack">Full Stack Development</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input course-checkbox" type="checkbox" id="react" name="courses[]" value="react" data-fee="30000" data-name="React.js">
                                        <label class="form-check-label" for="react">React.js Framework</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input course-checkbox" type="checkbox" id),'courses[]' value="laravel" data-fee="30000" data-name="Laravel">
                                        <label class="form-check-label" for="laravel">Laravel Framework</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input course-checkbox" type="checkbox" id="htmlcss" name="courses[]" value="htmlcss" data-fee="30000" data-name="HTML5 + CSS3">
                                        <label class="form-check-label" for="htmlcss">HTML5 + CSS3</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input course-checkbox" type="checkbox" id="php" name="courses[]" value="php" data-fee="30000" data-name="Core PHP">
                                        <label class="form-check-label" for="php">Core PHP</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input course-checkbox" type="checkbox" id="database" name="courses[]" value="database" data-fee="30000" data-name="Database Management">
                                        <label class="form-check-label" for="database">Database Management</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input course-checkbox" type="checkbox" id="wordpress" name="courses[]" value="wordpress" data-fee="30000" data-name="WordPress Development">
                                        <label class="form-check-label" for="wordpress">WordPress Development</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input course-checkbox" type="checkbox" id="flutter" name="courses[]" value="flutter" data-fee="30000" data-name="Flutter App Development">
                                        <label class="form-check-label" for="flutter">Flutter App Development</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input course-checkbox" type="checkbox" id="seo" name="courses[]" value="seo" data-fee="30000" data-name="SEO">
                                        <label class="form-check-label" for="seo">SEO (Search Engine Optimization)</label>
                                    </div>
                                </div>
                            </div>

                            <div id="max-courses-alert" class="alert alert-danger d-none mb-3">
                                <i class="fas fa-exclamation-circle me-2"></i>Maximum 3 courses can be selected!
                            </div>

                            <!-- Selected Courses Summary -->
                            <div class="bg-light border-start border-primary border-5 rounded p-3 mb-4">
                                <i class="fas fa-clipboard-list me-2"></i>Selected Courses Summary
                            </div>

                            <div class="table-responsive mb-4">
                                <table class="table table-hover">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th width="40%">Course Name</th>
                                            <th>Course Fee</th>
                                            <th>Admission Fee</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody id="courses-table-body">
                                        <tr>
                                            <td colspan="3" class="text-end text-muted">No courses selected</td>
                                            <td>0</td>
                                        </tr>
                                        <tr class="table-primary">
                                            <td colspan="3" class="text-end fw-bold">Grand Total</td>
                                            <td><input type="text" class="form-control fw-bold text-primary border-0 bg-transparent" id="total-fee" name="total_fee" value="0" readonly></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Payment Method Section -->
                            <div class="bg-light border-start border-primary border-5 rounded p-3 mb-4">
                                <i class="fas fa-credit-card me-2"></i>Payment Method
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input payment-method" type="radio" name="payment_method" id="online" value="online" required>
                                        <label class="form-check-label fw-semibold" for="online">
                                            <i class="fas fa-globe me-2"></i>Online Payment
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input payment-method" type="radio" name="payment_method" id="cash" value="cash">
                                        <label class="form-check-label fw-semibold" for="cash">
                                            <i class="fas fa-money-bill-wave me-2"></i>Cash Payment
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Online Payment Options -->
                            <div id="online-payment-options" class="mb-4 d-none">
                                <div class="alert alert-info mb-4">
                                    <i class="fas fa-info-circle me-2"></i>Please select your preferred online payment method below and provide payment details.
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-4">
                                        <div class="border rounded p-3 h-100">
                                            <div class="form-check">
                                                <input class="form-check-input payment-type" type="radio" name="payment_type" id="jazzcash" value="jazzcash">
                                                <label class="form-check-label fw-semibold" for="jazzcash">
                                                    <h5 class="mb-3"><i class="fas fa-mobile-alt me-2 text-success"></i>JazzCash</h5>
                                                </label>
                                            </div>
                                            <div class="bg-light p-3 rounded mb-3">
                                                <p class="mb-2"><strong><i class="fas fa-phone me-2"></i>Account Number:</strong> 03001234567</p>
                                                <p class="mb-0"><strong><i class="fas fa-user me-2"></i>Account Name:</strong> Web Development Academy</p>
                                            </div>
                                            <div class="d-none payment-details" id="jazzcash-details">
                                                <div class="mb-3">
                                                    <label for="jazzcash-number" class="form-label">Your JazzCash Number:</label>
                                                    <input type="text" class="form-control" id="jazzcash-number" name="jazzcash_number" placeholder="03001234567">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="jazzcash-transaction-id" class="form-label">Transaction ID:</label>
                                                    <input type="text" class="form-control" id="jazzcash-transaction-id" name="jazzcash_transaction_id" placeholder="Enter transaction ID">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="jazzcash-screenshot" class="form-label">
                                                        <i class="fas fa-camera me-2"></i>Payment Screenshot:
                                                    </label>
                                                    <input type="file" class="form-control" id="jazzcash-screenshot" name="jazzcash_screenshot" accept="image/*">
                                                    <div class="mt-2 d-none" id="jazzcash-screenshot-preview">
                                                        <img src="" class="img-fluid" alt="Screenshot" style="max-height: 200px;">
                                                        <button type="button" class="btn btn-sm btn-danger mt-2" data-target="jazzcash-screenshot">Remove</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-4">
                                        <div class="border rounded p-3 h-100">
                                            <div class="form-check">
                                                <input class="form-check-input payment-type" type="radio" name="payment_type" id="easypaisa" value="easypaisa">
                                                <label class="form-check-label fw-semibold" for="easypaisa">
                                                    <h5 class="mb-3"><i class="fas fa-wallet me-2 text-primary"></i>EasyPaisa</h5>
                                                </label>
                                            </div>
                                            <div class="bg-light p-3 rounded mb-3">
                                                <p class="mb-2"><strong><i class="fas fa-phone me-2"></i>Account Number:</strong> 03111234567</p>
                                                <p class="mb-0"><strong><i class="fas fa-user me-2"></i>Account Name:</strong> Web Development Academy</p>
                                            </div>
                                            <div class="d-none payment-details" id="easypaisa-details">
                                                <div class="mb-3">
                                                    <label for="easypaisa-number" class="form-label">Your EasyPaisa Number:</label>
                                                    <input type="text" class="form-control" id="easypaisa-number" name="easypaisa_number" placeholder="03111234567">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="easypaisa-transaction-id" class="form-label">Transaction ID:</label>
                                                    <input type="text" class="form-control" id="easypaisa-transaction-id" name="easypaisa_transaction_id" placeholder="Enter transaction ID">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="easypaisa-screenshot" class="form-label">
                                                        <i class="fas fa-camera me-2"></i>Payment Screenshot:
                                                    </label>
                                                    <input type="file" class="form-control" id="easypaisa-screenshot" name="easypaisa_screenshot" accept="image/*">
                                                    <div class="mt-2 d-none" id="easypaisa-screenshot-preview">
                                                        <img src="" class="img-fluid" alt="Screenshot" style="max-height: 200px;">
                                                        <button type="button" class="btn btn-sm btn-danger mt-2" data-target="easypaisa-screenshot">Remove</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-4">
                                        <div class="border rounded p-3 h-100">
                                            <div class="form-check">
                                                <input class="form-check-input payment-type" type="radio" name="payment_type" id="bank" value="bank">
                                                <label class="form-check-label fw-semibold" for="bank">
                                                    <h5 class="mb-3"><i class="fas fa-university me-2 text-info"></i>Bank Transfer</h5>
                                                </label>
                                            </div>
                                            <div class="bg-light p-3 rounded mb-3">
                                                <p class="mb-2"><strong><i class="fas fa-landmark me-2"></i>Bank Name:</strong> ABC Bank</p>
                                                <p class="mb-2"><strong><i class="fas fa-user-tie me-2"></i>Account Title:</strong> Web Development Academy</p>
                                                <p class="mb-2"><strong><i class="fas fa-id-card me-2"></i>Account Number:</strong> 1234567890123</p>
                                                <p class="mb-0"><strong><i class="fas fa-barcode me-2"></i>IBAN:</strong> PK36ABCD1234567890123</p>
                                            </div>
                                            <div class="d-none payment-details" id="bank-details">
                                                <div class="mb-3">
                                                    <label for="bank-account-number" class="form-label">Your Account Number:</label>
                                                    <input type="text" class="form-control" id="bank-account-number" name="bank_account_number" placeholder="Enter your account number">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="bank-transaction-id" class="form-label">Reference Number:</label>
                                                    <input type="text" class="form-control" id="bank-transaction-id" name="bank_transaction_id" placeholder="Enter reference number">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="bank-screenshot" class="form-label">
                                                        <i class="fas fa-receipt me-2"></i>Upload Receipt:
                                                    </label>
                                                    <input type="file" class="form-control" id="bank-screenshot" name="bank_screenshot" accept="image/*">
                                                    <div class="mt-2 d-none" id="bank-screenshot-preview">
                                                        <img src="" class="img-fluid" alt="Screenshot" style="max-height: 200px;">
                                                        <button type="button" class="btn btn-sm btn-danger mt-2" data-target="bank-screenshot">Remove</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Cash Payment Options -->
                            <div id="cash-payment-options" class="mb-4 d-none">
                                <div class="alert alert-warning">
                                    <i class="fas fa-info-circle me-2"></i>For cash payments, please visit our academy during working hours (9:00 AM to 5:00 PM) and provide the payment receipt.
                                </div>
                                <div class="mb-3">
                                    <label for="cash-receipt-number" class="form-label">Receipt Number:</label>
                                    <input type="text" class="form-control" id="cash-receipt-number" name="cash_receipt_number" placeholder="Enter receipt number">
                                </div>
                                <div class="mb-3">
                                    <label for="cash-receipt-screenshot" class="form-label">
                                        <i class="fas fa-receipt me-2"></i>Upload Receipt:
                                    </label>
                                    <input type="file" class="form-control" id="cash-receipt-screenshot" name="cash_receipt_screenshot" accept="image/*">
                                    <div class="mt-2 d-none" id="cash-receipt-screenshot-preview">
                                        <img src="" class="img-fluid" alt="Screenshot" style="max-height: 200px;">
                                        <button type="button" class="btn btn-sm btn-danger mt-2" data-target="cash-receipt-screenshot">Remove</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Terms and Conditions -->
                            <div class="bg-light border-start border-primary border-5 rounded p-3 mb-4">
                                <i class="fas fa-file-contract me-2"></i>Terms & Conditions
                            </div>

                            <div class="mb-4">
                                <ul class="ps-4">
                                    <li class="mb-2">All admissions are subject to seat availability in the selected batch.</li>
                                    <li class="mb-2">Course fees are non-refundable once the classes have commenced.</li>
                                    <li class="mb-2">Admission fees (Rs. 5000 per course) are non-refundable under any circumstances.</li>
                                    <li class="mb-2">Students must maintain 80% attendance to be eligible for the certificate.</li>
                                    <li class="mb-2">The academy reserves the right to change batch timings if necessary.</li>
                                </ul>

                                <div class="form-check mt-3">
                                    <input class="form-check-input" type="checkbox" id="declaration" name="declaration" required>
                                    <label class="form-check-label" for="declaration">
                                        I hereby declare that all the information provided in this form is true and correct to the best of my knowledge. I understand that providing false information may result in cancellation of my admission. I agree to abide by all the rules and regulations of the Web Development Academy.
                                    </label>
                                </div>
                            </div>

                            <!-- Signatures Section -->
                            <div class="row border-top pt-4 mt-4">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">Parent/Guardian's Signature:</label>
                                    <div class="border-bottom border-dark" style="height: 50px; position: relative;">
                                        <small class="position-absolute bottom-0 start-0" style="font-size: 12px; color: #6c757d; transform: translateY(100%);">Signature</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-center mt-5">
                                <button type="submit" class="btn btn-primary btn-lg px-5 py-3">
                                    <i class="fas fa-paper-plane me-2"></i>Submit Admission Form
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.course-checkbox');
            const coursesTableBody = document.getElementById('courses-table-body');
            const totalFeeInput = document.getElementById('total-fee');
            const maxCoursesAlert = document.getElementById('max-courses-alert');
            const paymentMethods = document.querySelectorAll('.payment-method');
            const paymentTypes = document.querySelectorAll('.payment-type');
            const onlinePaymentOptions = document.getElementById('online-payment-options');
            const cashPaymentOptions = document.getElementById('cash-payment-options');
            const form = document.getElementById('admissionForm');

            const admissionFeePerCourse = 5000;
            const maxCourses = 3;

            // Initialize form
            updateSelectedCourses();
            togglePaymentDetails();

            // Course selection logic
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const selectedCount = document.querySelectorAll('.course-checkbox:checked').length;

                    if (this.checked && selectedCount > maxCourses) {
                        this.checked = false;
                        showAlert(maxCoursesAlert);
                        return;
                    }

                    updateSelectedCourses();
                });
            });

            // Payment method and type selection logic
            paymentMethods.forEach(method => {
                method.addEventListener('change', togglePaymentDetails);
            });
            paymentTypes.forEach(type => {
                type.addEventListener('change', togglePaymentDetails);
            });

            // Screenshot preview logic
            document.querySelectorAll('input[type="file"]').forEach(fileInput => {
                fileInput.addEventListener('change', function(e) {
                    const previewDiv = document.getElementById(`${this.id}-preview`);
                    if (e.target.files && e.target.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            previewDiv.querySelector('img').src = event.target.result;
                            previewDiv.classList.remove('d-none');
                        };
                        reader.readAsDataURL(e.target.files[0]);
                    }
                });
            });

            // Remove screenshot logic
            document.querySelectorAll('.btn-danger[data-target]').forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const fileInput = document.getElementById(targetId);
                    const previewDiv = document.getElementById(`${targetId}-preview`);
                    fileInput.value = '';
                    previewDiv.classList.add('d-none');
                    previewDiv.querySelector('img').src = '';
                });
            });

            // Form submission validation
            form.addEventListener('submit', function(e) {
                const paymentMethod = document.querySelector('.payment-method:checked');
                const selectedCourses = document.querySelectorAll('.course-checkbox:checked');
                if (!paymentMethod) {
                    e.preventDefault();
                    showAlert(createAlert('Please select a payment method.', 'alert-danger'));
                }
                if (selectedCourses.length === 0) {
                    e.preventDefault();
                    showAlert(createAlert('Please select at least one course.', 'alert-danger'));
                }
                if (paymentMethod?.value === 'online' && !document.querySelector('.payment-type:checked')) {
                    e.preventDefault();
                    showAlert(createAlert('Please select an online payment type.', 'alert-danger'));
                }
            });

            function togglePaymentDetails() {
                // Reset required attributes for all payment fields
                document.querySelectorAll('.payment-details input, #cash-payment-options input').forEach(input => {
                    input.removeAttribute('required');
                });

                // Hide all payment details
                document.querySelectorAll('.payment-details').forEach(details => {
                    details.classList.add('d-none');
                });
                onlinePaymentOptions.classList.add('d-none');
                cashPaymentOptions.classList.add('d-none');

                // Show relevant payment details and set required attributes
                const selectedPaymentMethod = document.querySelector('.payment-method:checked')?.value;
                if (selectedPaymentMethod === 'online') {
                    onlinePaymentOptions.classList.remove('d-none');
                    const selectedPaymentType = document.querySelector('.payment-type:checked')?.value;
                    if (selectedPaymentType) {
                        const activeDetails = document.getElementById(`${selectedPaymentType}-details`);
                        if (activeDetails) {
                            activeDetails.classList.remove('d-none');
                            activeDetails.querySelectorAll('input').forEach(input => {
                                input.setAttribute('required', 'required');
                            });
                        }
                    }
                } else if (selectedPaymentMethod === 'cash') {
                    cashPaymentOptions.classList.remove('d-none');
                    cashPaymentOptions.querySelectorAll('input').forEach(input => {
                        input.setAttribute('required', 'required');
                    });
                }
            }

            function updateSelectedCourses() {
                const selectedCheckboxes = document.querySelectorAll('.course-checkbox:checked');
                let totalCourseFee = 0;
                let totalAdmissionFee = 0;

                coursesTableBody.innerHTML = '';

                if (selectedCheckboxes.length === 0) {
                    coursesTableBody.innerHTML = `
                        <tr>
                            <td colspan="3" class="text-end text-muted">No courses selected</td>
                            <td>0</td>
                        </tr>
                        <tr class="table-primary">
                            <td colspan="3" class="text-end fw-bold">Grand Total</td>
                            <td><input type="text" class="form-control fw-bold text-primary border-0 bg-transparent" id="total-fee" name="total_fee" value="0" readonly></td>
                        </tr>
                    `;
                    return;
                }

                selectedCheckboxes.forEach(checkbox => {
                    const courseFee = parseInt(checkbox.dataset.fee);
                    const admissionFee = admissionFeePerCourse;
                    const courseTotal = courseFee + admissionFee;

                    totalCourseFee += courseFee;
                    totalAdmissionFee += admissionFee;

                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${checkbox.dataset.name}</td>
                        <td>${courseFee.toLocaleString()}</td>
                        <td>${admissionFee.toLocaleString()}</td>
                        <td>${courseTotal.toLocaleString()}</td>
                    `;
                    coursesTableBody.appendChild(row);
                });

                let totalBeforeDiscount = totalCourseFee + totalAdmissionFee;
                let discount = 0;

                if (selectedCheckboxes.length > 1) {
                    discount = Math.floor(totalCourseFee * 0.1);
                    const discountRow = document.createElement('tr');
                    discountRow.innerHTML = `
                        <td colspan="3" class="text-end"><em>10% discount on course fees</em></td>
                        <td>-${discount.toLocaleString()}</td>
                    `;
                    coursesTableBody.appendChild(discountRow);
                }

                const finalTotal = totalBeforeDiscount - discount;
                const totalRow = document.createElement('tr');
                totalRow.className = 'table-primary';
                totalRow.innerHTML = `
                    <td colspan="3" class="text-end fw-bold">Grand Total</td>
                    <td><input type="text" class="form-control fw-bold text-primary border-0 bg-transparent" id="total-fee" name="total_fee" value="${finalTotal.toLocaleString()}" readonly></td>
                `;
                coursesTableBody.appendChild(totalRow);
            }

            function createAlert(message, className) {
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert ${className} d-none mb-3`;
                alertDiv.innerHTML = `<i class="fas fa-exclamation-circle me-2"></i>${message}`;
                form.insertBefore(alertDiv, form.firstChild);
                return alertDiv;
            }

            function showAlert(element) {
                element.classList.remove('d-none');
                setTimeout(() => {
                    element.classList.add('d-none');
                }, 3000);
            }
        });
    </script>
</body>
</html>