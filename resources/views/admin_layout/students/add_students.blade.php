@extends('admin_layout.sidebar.sidebar')

@section('title', 'User Registration')



@section('header-content')
    <h4 class="mb-0 text-dark fw-semibold">Student Registration</h4>
@endsection

<style>
    * {
        font-family: 'Inter', sans-serif;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border-radius: 16px;
    }

    .form-control,
    .form-select {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
        font-size: 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
        background: white;
        transform: translateY(-1px);
    }

    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }

    .form-label i {
        color: #667eea;
        width: 16px;
    }

    .error-message {
        color: #ef4444;
        font-size: 0.875rem;
        margin-top: 6px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .is-invalid {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, 0.15) !important;
        animation: shake 0.5s ease-in-out;
    }

    .is-valid {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.15) !important;
    }

    @keyframes shake {

        0%,
        100% {
            transform: translateX(0);
        }

        25% {
            transform: translateX(-5px);
        }

        75% {
            transform: translateX(5px);
        }
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 14px 32px;
        border-radius: 10px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(102, 126, 234, 0.4);
        background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
    }

    .form-section {
        background: rgba(248, 250, 252, 0.8);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid rgba(226, 232, 240, 0.8);
    }

    .section-title {
        color: #1f2937;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 8px;
        border-bottom: 2px solid #e2e8f0;
    }

    .section-title i {
        color: #667eea;
        font-size: 1.3rem;
    }

    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }

    .form-check-label {
        font-weight: 500;
        color: #374151;
        font-size: 14px;
    }

    .required-asterisk {
        color: #ef4444;
        font-weight: bold;
        margin-left: 4px;
    }

    .header-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        margin: -20px -20px 30px -20px;
        border-radius: 16px 16px 0 0;
    }

    .header-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .header-subtitle {
        opacity: 0.9;
        font-size: 1rem;
        margin-bottom: 0;
    }

    .progress-bar {
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        border-radius: 2px;
        transition: width 0.3s ease;
    }


    .photo-upload-area {
        border: 2px dashed #ccc;
        border-radius: 10px;
        text-align: center;
        padding: 20px;
        cursor: pointer;
        transition: 0.2s ease-in-out;
    }

    .photo-upload-area.drag-over {
        border-color: #007bff;
        background-color: #f0f8ff;
    }

    .photo-preview {
        display: block;
        margin-top: 10px;
        max-width: 150px;
        border-radius: 8px;
    }



    .upload-icon {
        font-size: 3rem;
        color: #9ca3af;
        margin-bottom: 15px;
    }

    .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
    }

    .modal-header {
        border-radius: 16px 16px 0 0;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    @media (max-width: 768px) {
        .header-title {
            font-size: 1.5rem;
        }

        .form-section {
            padding: 16px;
        }

        .col-md-4 {
            margin-bottom: 1rem;
        }
    }
</style>

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            {{-- <div class="col-lg-11 col-xl-10"> --}}
            {{-- <div class="glass-card"> --}}
            <!-- Header Section -->
            {{-- <div class="header-section">
                    <h1 class="header-title">Student Registration Portal</h1>
                    <p class="header-subtitle">Join our institution and start your learning journey</p>
                </div> --}}



            <div class="px-4 pb-4">
                <form id="registrationForm" novalidate enctype="multipart/form-data">
                    <!-- Personal Information Section -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-user"></i>
                            Personal Information
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="studentName" class="form-label">
                                    <i class="fas fa-user-graduate"></i>
                                    Student Name<span class="required-asterisk">*</span>
                                </label>
                                <input type="text" class="form-control" id="studentName" name="studentName"
                                    placeholder="Enter full name" required>
                                <div class="error-message" id="studentName-error"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="fatherName" class="form-label">
                                    <i class="fas fa-male"></i>
                                    Father's Name<span class="required-asterisk">*</span>
                                </label>
                                <input type="text" class="form-control" id="fatherName" name="fatherName"
                                    placeholder="Enter father's name" required>
                                <div class="error-message" id="fatherName-error"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="mobile" class="form-label">
                                    <i class="fas fa-phone"></i>
                                    Mobile Number<span class="required-asterisk">*</span>
                                </label>
                                <input type="tel" class="form-control" id="mobile" name="mobile"
                                    placeholder="10-digit number" pattern="[0-9]{10}" required>
                                <div class="error-message" id="mobile-error"></div>
                            </div>

                            {{-- <div class="col-md-4">
                                <label for="dob" class="form-label">
                                    <i class="fas fa-calendar-alt"></i>
                                    Date of Birth<span class="required-asterisk">*</span>
                                </label>
                                <input type="date" class="form-control date-picker" id="dob" name="dob" required>
                                <div class="error-message" id="dob-error"></div>
                            </div> --}}

                            <div class="col-md-4">
                                <label for="dob" class="form-label">
                                    <i class="fas fa-calendar-alt"></i>
                                    Date of Birth<span class="required-asterisk">*</span>
                                </label>
                                <input type="text" class="form-control date-picker" id="dob" name="dob"
                                    required  placeholder="dd/mm/yyyy">
                                <div class="error-message" id="dob-error"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="city" class="form-label">
                                    <i class="fas fa-city"></i>
                                    City<span class="required-asterisk">*</span>
                                </label>
                                <input type="text" class="form-control" id="city" name="city"
                                    placeholder="Enter city" required>
                                <div class="error-message" id="city-error"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="pincode" class="form-label">
                                    <i class="fas fa-mail-bulk"></i>
                                    Pincode
                                    <span class="required-asterisk">*</span>
                                </label>
                                <input type="text" class="form-control" id="pincode" name="pincode"
                                    placeholder="6-digit code" pattern="[0-9]{6}">
                                <div class="error-message" id="pincode-error"></div>
                            </div>

                            <div class="col-12">
                                <label for="address" class="form-label">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Address<span class="required-asterisk">*</span>
                                </label>
                                <textarea class="form-control" id="address" name="address" rows="3"
                                    placeholder="Enter complete address with landmarks" required></textarea>
                                <div class="error-message" id="address-error"></div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">
                                    <i class="fas fa-venus-mars"></i>
                                    Gender<span class="required-asterisk">*</span>
                                </label>
                                <div class="d-flex gap-4 mt-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" id="male"
                                            value="male" required>
                                        <label class="form-check-label" for="male">
                                            <i class="fas fa-mars text-primary me-1"></i>Male
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" id="female"
                                            value="female" required>
                                        <label class="form-check-label" for="female">
                                            <i class="fas fa-venus text-danger me-1"></i>Female
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" id="other"
                                            value="other" required>
                                        <label class="form-check-label" for="other">
                                            <i class="fas fa-genderless text-secondary me-1"></i>Other
                                        </label>
                                    </div>
                                </div>
                                <div class="error-message" id="gender-error"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Photo Upload Section -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-camera"></i>
                            Student Photo
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <label for="studentPhoto" class="form-label">
                                    <i class="fas fa-image"></i>
                                    Upload Photo<span class="required-asterisk">*</span>
                                </label>
                                <div class="photo-upload-area" id="photoUploadArea">
                                    <div class="upload-content">
                                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                        <p class="mb-2"><strong>Click to upload</strong> or drag and drop</p>
                                        <p class="text-muted mb-0">PNG, JPG or JPEG (Max: 2MB)</p>
                                    </div>
                                    <input type="file" class="form-control d-none" id="studentPhoto"
                                        name="studentPhoto" accept="image/*" required>
                                    <img id="photoPreview" class="photo-preview d-none" alt="Photo Preview">
                                </div>
                                <div class="error-message" id="studentPhoto-error"></div>
                            </div>
                        </div>


                        <!-- Academic Information Section -->
                        <div class="form-section">
                            <div class="section-title">
                                <i class="fas fa-graduation-cap"></i>
                                Academic Information
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="qualification" class="form-label">
                                        <i class="fas fa-certificate"></i>
                                        Qualification<span class="required-asterisk">*</span>
                                    </label>
                                    <select class="form-select" id="qualification" name="qualification" required>
                                        <option value="">Select qualification</option>
                                        <option value="10th">10th Standard</option>
                                        <option value="12th">12th Standard</option>

                                    </select>
                                    <div class="error-message" id="qualification-error"></div>
                                </div>

                                <div class="col-md-4">
                                    <label for="courseName" class="form-label">
                                        <i class="fas fa-book"></i>
                                        Course Name<span class="required-asterisk">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="courseName" name="courseName"
                                        placeholder="Enter course name" required>
                                    <div class="error-message" id="courseName-error"></div>
                                </div>

                                <div class="col-md-4">
                                    <label for="joiningDate" class="form-label">
                                        <i class="fas fa-calendar-check"></i>
                                        Joining Date<span class="required-asterisk">*</span>
                                    </label>
                                    <input type="text" class="form-control date-picker" id="joiningDate"
                                        name="joiningDate" placeholder="dd/mm/yyyy">
                                    <div class="error-message" id="joiningDate-error"></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="referenceName" class="form-label">
                                        <i class="fas fa-user-friends"></i>
                                        Reference Name
                                    </label>
                                    <input type="text" class="form-control" id="referenceName" name="referenceName"
                                        placeholder="Reference person (optional)">
                                    <div class="error-message" id="referenceName-error"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Section -->
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg px-5 py-3">
                                <i class="fas fa-paper-plane me-2"></i>
                                Submit Registration
                            </button>
                            {{-- <p class="text-muted mt-3 mb-0">
                                <i class="fas fa-shield-alt me-1"></i>
                                Your information is secure and protected
                            </p> --}}
                        </div>
                </form>
            </div>
            {{-- </div> --}}
            {{-- </div> --}}
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-check-circle me-2"></i>
                        Registration Successful!
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const uploadArea = document.getElementById("photoUploadArea");
            const fileInput = document.getElementById("studentPhoto");
            const photoPreview = document.getElementById("photoPreview");

            // 📌 Open file picker when clicking on upload area
            uploadArea.addEventListener("click", () => {
                fileInput.click();
            });

            // 📌 Handle file input change
            fileInput.addEventListener("change", function() {
                handleFile(this.files[0]);
            });

            // 📌 Drag and Drop events
            uploadArea.addEventListener("dragover", (e) => {
                e.preventDefault();
                uploadArea.classList.add("drag-over");
            });

            uploadArea.addEventListener("dragleave", () => {
                uploadArea.classList.remove("drag-over");
            });

            uploadArea.addEventListener("drop", (e) => {
                e.preventDefault();
                uploadArea.classList.remove("drag-over");
                if (e.dataTransfer.files.length > 0) {
                    fileInput.files = e.dataTransfer.files; // Assign dropped file to input
                    handleFile(e.dataTransfer.files[0]);
                }
            });

            // 📌 Function to handle preview
            function handleFile(file) {
                if (!file.type.startsWith("image/")) {
                    alert("Please upload an image file.");
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert("File size must be less than 2MB.");
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    photoPreview.src = e.target.result;
                    photoPreview.classList.remove("d-none");
                };
                reader.readAsDataURL(file);
            }
        });
    </script>




    <script>
        $(document).ready(function() {
            // Photo upload functionality
            const photoUploadArea = $('#photoUploadArea');
            const photoInput = $('#studentPhoto');
            const photoPreview = $('#photoPreview');

            // Click to upload
            photoUploadArea.on('click', function(e) {
                if (e.target.tagName !== 'IMG') {
                    photoInput.click();
                }
            });

            // File input change
            photoInput.on('change', function(e) {
                handleFileUpload(e.target.files[0]);
            });

            // Drag and drop functionality
            photoUploadArea.on('dragover', function(e) {
                e.preventDefault();
                $(this).addClass('dragover');
            });

            photoUploadArea.on('dragleave', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
            });

            photoUploadArea.on('drop', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
                const files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    handleFileUpload(files[0]);
                }
            });

            function handleFileUpload(file) {
                if (!file) return;

                // Validate file type
                if (!file.type.match('image.*')) {
                    showError('studentPhoto',
                        '<i class="fas fa-exclamation-circle"></i> Please select a valid image file');
                    return;
                }

                // Validate file size (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    showError('studentPhoto',
                        '<i class="fas fa-exclamation-circle"></i> File size must be less than 2MB');
                    return;
                }

                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoPreview.attr('src', e.target.result).removeClass('d-none');
                    photoUploadArea.find('.upload-content').hide();
                    $('#studentPhoto').addClass('is-valid');
                    $('#studentPhoto-error').text('');
                };
                reader.readAsDataURL(file);
            }

            // Update progress bar
            function updateProgressBar() {
                const totalFields = $(
                    '#registrationForm input[required], #registrationForm select[required], #registrationForm textarea[required]'
                ).length + 1; // +1 for gender
                let completedFields = 0;

                $('#registrationForm input[required], #registrationForm select[required], #registrationForm textarea[required]')
                    .each(function() {
                        if ($(this).attr('type') === 'file') {
                            if ($(this)[0].files.length > 0) {
                                completedFields++;
                            }
                        } else if ($(this).val().trim() !== '') {
                            completedFields++;
                        }
                    });

                // Check gender radio buttons
                if ($('input[name="gender"]:checked').length > 0) {
                    completedFields++;
                }

                const progress = (completedFields / totalFields) * 100;
                $('#formProgress').css('width', progress + '%');
            }

            // Update progress on input change
            $('#registrationForm input, #registrationForm select, #registrationForm textarea').on('input change',
                function() {
                    updateProgressBar();
                });

            // Form validation
            function validateForm() {
                let isValid = true;

                // Clear all previous errors
                $('.error-message').text('');
                $('.form-control, .form-select').removeClass('is-invalid is-valid');

                // Student Name validation
                const studentName = $('#studentName').val().trim();
                if (!studentName) {
                    showError('studentName', '<i class="fas fa-exclamation-circle"></i> Student name is required');
                    isValid = false;
                } else if (studentName.length < 2) {
                    showError('studentName',
                        '<i class="fas fa-exclamation-circle"></i> Name must be at least 2 characters');
                    isValid = false;
                } else if (!/^[a-zA-Z\s]+$/.test(studentName)) {
                    showError('studentName',
                        '<i class="fas fa-exclamation-circle"></i> Name should contain only letters');
                    isValid = false;
                } else {
                    $('#studentName').addClass('is-valid');
                }

                // Father Name validation
                const fatherName = $('#fatherName').val().trim();
                if (!fatherName) {
                    showError('fatherName', '<i class="fas fa-exclamation-circle"></i> Father\'s name is required');
                    isValid = false;
                } else if (!/^[a-zA-Z\s]+$/.test(fatherName)) {
                    showError('fatherName',
                        '<i class="fas fa-exclamation-circle"></i> Name should contain only letters');
                    isValid = false;
                } else {
                    $('#fatherName').addClass('is-valid');
                }

                // Mobile validation
                const mobile = $('#mobile').val().trim();
                if (!mobile) {
                    showError('mobile', '<i class="fas fa-exclamation-circle"></i> Mobile number is required');
                    isValid = false;
                } else if (!/^\d{10}$/.test(mobile)) {
                    showError('mobile',
                        '<i class="fas fa-exclamation-circle"></i> Enter valid 10-digit mobile number');
                    isValid = false;
                } else {
                    $('#mobile').addClass('is-valid');
                }

                // Date of Birth validation
                const dob = $('#dob').val();
                if (!dob) {
                    showError('dob', '<i class="fas fa-exclamation-circle"></i> Date of birth is required');
                    isValid = false;
                } else {
                    const dobDate = new Date(dob);
                    const today = new Date();
                    const age = today.getFullYear() - dobDate.getFullYear();

                    if (dobDate > today) {
                        showError('dob', '<i class="fas fa-exclamation-circle"></i> Date cannot be in future');
                        isValid = false;
                    } else if (age < 5 || age > 100) {
                        showError('dob',
                            '<i class="fas fa-exclamation-circle"></i> Age must be between 5-100 years');
                        isValid = false;
                    } else {
                        $('#dob').addClass('is-valid');
                    }
                }

                // City validation
                const city = $('#city').val().trim();
                if (!city) {
                    showError('city', '<i class="fas fa-exclamation-circle"></i> City is required');
                    isValid = false;
                } else if (!/^[a-zA-Z\s]+$/.test(city)) {
                    showError('city', '<i class="fas fa-exclamation-circle"></i> City should contain only letters');
                    isValid = false;
                } else {
                    $('#city').addClass('is-valid');
                }

                // Pincode validation
                const pincode = $('#pincode').val().trim();
                if (!pincode) {
                    showError('pincode', '<i class="fas fa-exclamation-circle"></i> Pincode is required');
                    isValid = false;
                } else if (!/^\d{6}$/.test(pincode)) {
                    showError('pincode', '<i class="fas fa-exclamation-circle"></i> Enter valid 6-digit pincode');
                    isValid = false;
                } else {
                    $('#pincode').addClass('is-valid');
                }

                // Address validation
                const address = $('#address').val().trim();
                if (!address) {
                    showError('address', '<i class="fas fa-exclamation-circle"></i> Address is required');
                    isValid = false;
                } else if (address.length < 10) {
                    showError('address',
                        '<i class="fas fa-exclamation-circle"></i> Address must be at least 10 characters');
                    isValid = false;
                } else {
                    $('#address').addClass('is-valid');
                }

                // Gender validation
                if (!$('input[name="gender"]:checked').val()) {
                    showError('gender', '<i class="fas fa-exclamation-circle"></i> Please select gender');
                    isValid = false;
                }

                // Photo validation
                if (!photoInput[0].files.length) {
                    showError('studentPhoto',
                        '<i class="fas fa-exclamation-circle"></i> Student photo is required');
                    isValid = false;
                }

                // Qualification validation
                const qualification = $('#qualification').val();
                if (!qualification) {
                    showError('qualification',
                        '<i class="fas fa-exclamation-circle"></i> Please select qualification');
                    isValid = false;
                } else {
                    $('#qualification').addClass('is-valid');
                }

                // Course Name validation
                const courseName = $('#courseName').val().trim();
                if (!courseName) {
                    showError('courseName', '<i class="fas fa-exclamation-circle"></i> Course name is required');
                    isValid = false;
                } else {
                    $('#courseName').addClass('is-valid');
                }

                // Joining Date validation
                // const joiningDate = $('#joiningDate').val();
                // if (joiningDate) {
                //     const joinDate = new Date(joiningDate);
                //     $('#joiningDate').addClass('is-valid'); // ✅ Mark as valid regardless of past/future
                // } else {
                //     $('#joiningDate').removeClass('is-valid');
                //     $('#joiningDate-error').html('');
                // }

                const joiningDateInput = document.getElementById("joiningDate");

                joiningDateInput.addEventListener("change", function() {
                    if (this.value) {
                        const date = new Date(this.value);
                        const day = String(date.getDate()).padStart(2, '0');
                        const month = String(date.getMonth() + 1).padStart(2, '0');
                        const year = date.getFullYear();
                        // Show dd/mm/yyyy in placeholder (for user display)
                        this.setAttribute("data-date", `${day}/${month}/${year}`);
                    }
                });

                // Reference Name validation (optional)
                const referenceName = $('#referenceName').val().trim();
                if (referenceName && !/^[a-zA-Z\s]+$/.test(referenceName)) {
                    showError('referenceName',
                        '<i class="fas fa-exclamation-circle"></i> Reference name should contain only letters');
                    isValid = false;
                } else if (referenceName) {
                    $('#referenceName').addClass('is-valid');
                }

                return isValid;
            }

            function showError(fieldId, message) {
                $('#' + fieldId).addClass('is-invalid');
                $('#' + fieldId + '-error').html(message);
            }

            // Real-time validation
            $('.form-control, .form-select').on('input change blur', function() {
                const fieldId = $(this).attr('id');
                $(this).removeClass('is-invalid');
                $('#' + fieldId + '-error').text('');
            });

            // Gender radio validation
            $('input[name="gender"]').on('change', function() {
                $('#gender-error').text('');
                updateProgressBar();
            });

            // Form submission
            $('#registrationForm').on('submit', function(e) {
                e.preventDefault();

                const submitBtn = $(this).find('button[type="submit"]');
                const originalText = submitBtn.html();
                submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');
                submitBtn.prop('disabled', true);

                // Simulate processing time
                setTimeout(() => {
                    if (validateForm()) {
                        // Set progress to 100%
                        $('#formProgress').css('width', '100%');

                        // Show success modal
                        $('#successModal').modal('show');

                        // Reset form after modal is closed
                        $('#successModal').on('hidden.bs.modal', function() {
                            $('#registrationForm')[0].reset();
                            $('.form-control, .form-select').removeClass(
                                'is-invalid is-valid');
                            $('.error-message').text('');
                            $('#formProgress').css('width', '0%');
                            photoPreview.addClass('d-none');
                            photoUploadArea.find('.upload-content').show();
                        });
                    }

                    // Reset button
                    submitBtn.html(originalText);
                    submitBtn.prop('disabled', false);
                }, 1500);
            });

            // Initialize progress bar
            updateProgressBar();


            // Set maximum date for DOB (today)
            const today = new Date();
            $('#dob').attr('max', today.toISOString().split('T')[0]);
        });
    </script>
@endsection
