@extends('admin_layout.sidebar.sidebar')

@section('title', 'advertiesment')



@section('header-content')
    <h4 class="mb-0 text-dark fw-semibold">Upload Advertiesment</h4>
@endsection

@section('content')

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
        }

        .form-control,
        .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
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
            box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, 0.25) !important;
            animation: shake 0.5s ease-in-out;
        }

        .is-valid {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25) !important;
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
            border-radius: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }

        .form-section {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .section-title {
            color: #1f2937;
            font-weight: 700;
            font-size: 1.25rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: #667eea;
            font-size: 1.5rem;
        }

        .required-asterisk {
            color: #ef4444;
            font-weight: bold;
            margin-left: 4px;
        }

        .header-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .header-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }

        .header-subtitle {
            color: #6b7280;
            font-size: 1.1rem;
            font-weight: 400;
        }

        .progress-bar {
            height: 6px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 3px;
            transition: width 0.3s ease;
        }

        .modal-content {
            border: none;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        }

        .modal-header {
            border-radius: 20px 20px 0 0;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        /* Photo Upload Specific Styles */
        .upload-area {
            border: 3px dashed #667eea;
            border-radius: 16px;
            background: rgba(102, 126, 234, 0.05);
            padding: 60px 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .upload-area:hover {
            border-color: #5a67d8;
            background: rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .upload-area.drag-over {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.1);
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 5rem;
            color: #667eea;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .upload-area:hover .upload-icon {
            color: #5a67d8;
            transform: scale(1.1);
        }

        .upload-text {
            color: #374151;
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 10px;
        }

        .upload-subtext {
            color: #6b7280;
            font-size: 1rem;
            margin-bottom: 20px;
        }

        .file-input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .preview-container {
            display: none;
            margin-top: 20px;
            text-align: center;
        }

        .preview-image {
            max-width: 100%;
            max-height: 400px;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .preview-image:hover {
            transform: scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        }

        .file-info {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            padding: 20px;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .file-details {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .file-icon {
            color: #667eea;
            font-size: 2rem;
        }

        .file-name {
            font-weight: 600;
            color: #374151;
            font-size: 1.1rem;
        }

        .file-size {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .remove-btn {
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .remove-btn:hover {
            background: #dc2626;
            transform: scale(1.1);
        }

        .success-icon {
            color: #10b981;
            margin-right: 8px;
        }

        .upload-progress {
            display: none;
            margin-top: 20px;
        }

        .progress {
            height: 10px;
            border-radius: 8px;
            background: rgba(102, 126, 234, 0.1);
        }

        .date-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            border: 2px solid rgba(102, 126, 234, 0.1);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 24px;
        }

        .date-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-right: 15px;
        }

        @media (max-width: 768px) {
            .header-title {
                font-size: 2rem;
            }

            .form-section {
                padding: 16px;
            }

            .upload-area {
                padding: 40px 15px;
            }

            .upload-icon {
                font-size: 3.5rem;
            }

            .upload-text {
                font-size: 1.2rem;
            }
        }
    </style>
    </head>
    <div class="container-fluid">
        <div>
            <form id="adUploadForm" novalidate>
                <!-- Date Schedule Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-calendar-alt"></i>
                        Advertisement Schedule
                    </div>
                    <!-- Professional Note -->
                    <div>
                        <small
                            style="display: block; background-color: #e8f4ff; color: #084298; border-left: 4px solid #0d6efd; padding: 10px; border-radius: 6px; font-size: 0.9rem; margin-top: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                            <i class="bi bi-info-circle" style="margin-right: 6px;"></i>
                            Please select a suitable date to schedule your advertisement. This will determine when your
                            campaign becomes
                            visible to the audience.
                        </small>
                    </div>


                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <label for="startDate" class="form-label">
                                <i class="fas fa-calendar-alt"></i>
                                Select Start Date<span class="required-asterisk">*</span>
                            </label>
                            <input type="date" class="form-control date-picker" id="startDate" name="startDate" required
                                placeholder="DD/MM/YYYY">

                            <div class="error-message" id="startDate-error"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="endDate" class="form-label">
                                <i class="fas fa-calendar-alt"></i>
                                Select End Date<span class="required-asterisk">*</span>
                            </label>
                            <input type="date" class="form-control date-picker" id="endDate" name="endDate" required
                                placeholder="DD/MM/YYYY">
                            <div class="error-message" id="endDate-error"></div>
                        </div>
                    </div>

                    <div class="date-section mt-4" id="durationDisplay" style="display: none;">
                        <div class="d-flex align-items-center">
                            <div class="date-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 text-dark font-weight-bold">Campaign Duration</h6>
                                <p class="mb-0 text-muted" id="durationText"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Photo Upload Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-camera"></i>
                        Upload Advertisement Photo
                    </div>

                    <div class="upload-area" id="uploadArea">
                        <input type="file" class="file-input" id="photoFile" name="photoFile" accept="image/*" required>
                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                        <div class="upload-text">Drag & Drop Your Image Here</div>
                        <div class="upload-subtext">or click to browse from your device</div>
                        <div class="text-muted mt-3">
                            <i class="fas fa-info-circle me-1"></i>
                            <small>Supported formats: JPG, PNG, GIF • Maximum size: 5MB</small>
                        </div>
                    </div>

                    <div class="upload-progress" id="uploadProgress">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted fw-semibold">Uploading your image...</span>
                            <span class="text-muted fw-semibold" id="progressPercent">0%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" id="progressBar" style="width: 0%;"></div>
                        </div>
                    </div>

                    <div class="preview-container" id="previewContainer">
                        <img class="preview-image" id="previewImage" alt="Advertisement Preview">
                        <div class="file-info" id="fileInfo">
                            <div class="file-details">
                                <i class="fas fa-image file-icon"></i>
                                <div>
                                    <div class="file-name" id="fileName"></div>
                                    <div class="file-size" id="fileSize"></div>
                                </div>
                            </div>
                            <button type="button" class="remove-btn" id="removeFile" title="Remove photo">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <div class="error-message" id="photoFile-error"></div>
                </div>

                <!-- Submit Section -->
                <div class="text-center mt-1">
                    <button type="submit" class="btn btn-primary btn-lg px-5 py-3">
                        <i class="fas fa-rocket me-2"></i>
                        Submit
                    </button>
                    {{-- <p class="text-muted mt-3 mb-0">
                        <i class="fas fa-shield-alt me-1"></i>
                        Your advertisement will be reviewed within 2 hours
                    </p> --}}
                </div>
            </form>
        </div>

    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-check-circle success-icon"></i>
                        Advertisement Uploaded Successfully!
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <div class="mb-3">
                        <i class="fas fa-bullhorn text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h4 class="text-success mb-3">Ready to Go Live!</h4>
                    <p class="text-muted mb-0">Your advertisement has been scheduled successfully. It will go live on your
                        selected start date after our quick review process.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-success px-4" data-bs-dismiss="modal">
                        <i class="fas fa-check me-2"></i>Perfect!
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script>
        let uploadedFile = null;

        $(document).ready(function() {
            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            $('#startDate').attr('min', today);

            // Date validation and duration calculation
            $('#startDate, #endDate').on('change', function() {
                const startDate = $('#startDate').val();
                const endDate = $('#endDate').val();

                if (startDate) {
                    $('#endDate').attr('min', startDate);
                }

                if (startDate && endDate) {
                    calculateDuration(startDate, endDate);
                }

                updateProgressBar();
            });

            function calculateDuration(start, end) {
                const startDate = new Date(start);
                const endDate = new Date(end);
                const timeDiff = endDate.getTime() - startDate.getTime();
                const dayDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1;

                if (dayDiff > 0) {
                    $('#durationText').text(`${dayDiff} days campaign`);
                    $('#durationDisplay').show();
                } else {
                    $('#durationDisplay').hide();
                }
            }

            // File upload handling
            const uploadArea = $('#uploadArea');
            const fileInput = $('#photoFile');
            const previewContainer = $('#previewContainer');
            const previewImage = $('#previewImage');

            // Drag and drop events
            uploadArea.on('dragover', function(e) {
                e.preventDefault();
                $(this).addClass('drag-over');
            });

            uploadArea.on('dragleave', function(e) {
                e.preventDefault();
                $(this).removeClass('drag-over');
            });

            uploadArea.on('drop', function(e) {
                e.preventDefault();
                $(this).removeClass('drag-over');
                const files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    handleFile(files[0]);
                }
            });

            // File input change
            fileInput.on('change', function() {
                if (this.files && this.files[0]) {
                    handleFile(this.files[0]);
                }
            });

            // Handle file selection
            function handleFile(file) {
                if (!validateFile(file)) {
                    return;
                }

                uploadedFile = file;

                // Show upload progress
                $('#uploadProgress').show();
                simulateUpload();

                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.attr('src', e.target.result);
                    $('#fileName').text(file.name);
                    $('#fileSize').text(formatFileSize(file.size));
                    previewContainer.show();
                    uploadArea.hide();
                };
                reader.readAsDataURL(file);

                updateProgressBar();
            }

            // Simulate upload progress
            function simulateUpload() {
                let progress = 0;
                const interval = setInterval(() => {
                    progress += Math.random() * 20;
                    if (progress >= 100) {
                        progress = 100;
                        clearInterval(interval);
                        setTimeout(() => {
                            $('#uploadProgress').hide();
                        }, 800);
                    }
                    $('#progressBar').css('width', progress + '%');
                    $('#progressPercent').text(Math.round(progress) + '%');
                }, 150);
            }

            // Remove file
            $('#removeFile').on('click', function() {
                uploadedFile = null;
                fileInput.val('');
                previewContainer.hide();
                uploadArea.show();
                $('#photoFile-error').text('');
                fileInput.removeClass('is-invalid is-valid');
                updateProgressBar();
            });

            // File validation
            function validateFile(file) {
                const maxSize = 5 * 1024 * 1024; // 5MB
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

                if (!allowedTypes.includes(file.type)) {
                    showError('photoFile',
                        '<i class="fas fa-exclamation-circle"></i> Please upload a valid image file (JPG, PNG, GIF)'
                    );
                    return false;
                }

                if (file.size > maxSize) {
                    showError('photoFile',
                        '<i class="fas fa-exclamation-circle"></i> File size must be less than 5MB');
                    return false;
                }

                $('#photoFile-error').text('');
                return true;
            }

            // Format file size
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Update progress bar
            function updateProgressBar() {
                const totalFields = 3; // start date, end date, photo
                let completedFields = 0;

                if ($('#startDate').val()) completedFields++;
                if ($('#endDate').val()) completedFields++;
                if (uploadedFile) completedFields++;

                const progress = (completedFields / totalFields) * 100;
                $('#formProgress').css('width', progress + '%');
            }

            // Form validation
            function validateForm() {
                let isValid = true;

                // Clear previous errors
                $('.error-message').text('');
                $('.form-control').removeClass('is-invalid is-valid');

                // Start date validation
                const startDate = $('#startDate').val();
                if (!startDate) {
                    showError('startDate', '<i class="fas fa-exclamation-circle"></i> Start date is required');
                    isValid = false;
                } else {
                    const start = new Date(startDate);
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);

                    if (start < today) {
                        showError('startDate',
                            '<i class="fas fa-exclamation-circle"></i> Start date cannot be in the past');
                        isValid = false;
                    } else {
                        $('#startDate').addClass('is-valid');
                    }
                }

                // End date validation
                const endDate = $('#endDate').val();
                if (!endDate) {
                    showError('endDate', '<i class="fas fa-exclamation-circle"></i> End date is required');
                    isValid = false;
                } else if (startDate && endDate) {
                    const start = new Date(startDate);
                    const end = new Date(endDate);

                    if (end < start) {
                        showError('endDate',
                            '<i class="fas fa-exclamation-circle"></i> End date must be after start date');
                        isValid = false;
                    } else {
                        $('#endDate').addClass('is-valid');
                    }
                }

                // Photo validation
                if (!uploadedFile) {
                    showError('photoFile',
                        '<i class="fas fa-exclamation-circle"></i> Please upload an advertisement photo');
                    isValid = false;
                }

                return isValid;
            }

            function showError(fieldId, message) {
                $('#' + fieldId).addClass('is-invalid');
                $('#' + fieldId + '-error').html(message);
            }

            // Real-time validation
            $('.form-control').on('input change blur', function() {
                const fieldId = $(this).attr('id');
                $(this).removeClass('is-invalid');
                $('#' + fieldId + '-error').text('');
            });

            // Form submission
            $('#adUploadForm').on('submit', function(e) {
                e.preventDefault();

                const submitBtn = $(this).find('button[type="submit"]');
                const originalText = submitBtn.html();
                submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');
                submitBtn.prop('disabled', true);

                setTimeout(() => {
                    if (validateForm()) {
                        $('#formProgress').css('width', '100%');
                        $('#successModal').modal('show');

                        $('#successModal').on('hidden.bs.modal', function() {
                            $('#adUploadForm')[0].reset();
                            $('.form-control').removeClass('is-invalid is-valid');
                            $('.error-message').text('');
                            $('#formProgress').css('width', '0%');
                            $('#durationDisplay').hide();
                            uploadedFile = null;
                            previewContainer.hide();
                            uploadArea.show();
                        });
                    }

                    submitBtn.html(originalText);
                    submitBtn.prop('disabled', false);
                }, 2000);
            });

            // Initialize
            updateProgressBar();
        });
    </script>

@endsection
