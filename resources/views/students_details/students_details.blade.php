@extends('admin_layout.sidebar.sidebar')

@section('title', 'studentsdetails')

@section('header-content')
    <h4 class="mb-0  text-dark fw-semibold">Student Details</h4>
@endsection

@section('content')
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f8fafc;
            min-height: 100vh;
            /* padding: 20px 0; */
        }

        .page-header {
            background: white;
            padding: 20px 0;
            margin-bottom: 30px;
            border-bottom: 1px solid #e2e8f0;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 5px;
        }

        .page-subtitle {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            border: 1px solid #e2e8f0;
        }

        /* DataTable Styling */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 0.875rem;
        }

        .dataTables_wrapper .dataTables_filter input {
            width: 250px;
        }

        #studentsTable {
            border-radius: 8px;
            overflow: hidden;
            width: 100%;
        }

        #studentsTable thead {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }

        #studentsTable thead th {
            color: #374151;
            font-weight: 600;
            padding: 12px 8px;
            text-align: center;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        #studentsTable tbody td {
            padding: 10px 8px;
            text-align: center;
            font-size: 0.875rem;
            vertical-align: middle;
        }

        #studentsTable tbody tr:hover {
            background: #f8fafc;
        }

        /* Badges */
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 500;
        }

        .badge-male {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-female {
            background: #fce7f3;
            color: #be185d;
        }

        .badge-course {
            background: #dcfdf7;
            color: #065f46;
        }

        .badge-city {
            background: #fef3c7;
            color: #92400e;
        }

        /* Action Buttons */
        .btn-sm {
            padding: 4px 8px;
            font-size: 0.7rem;
            border-radius: 4px;
            margin: 0 2px;
        }

        .btn-warning {
            background: #fbbf24;
            border-color: #fbbf24;
        }

        .btn-danger {
            background: #ef4444;
            border-color: #ef4444;
        }

        /* Pagination */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 6px 10px;
            margin: 0 2px;
            border-radius: 4px;
            border: 1px solid #d1d5db;
            background: white;
            color: #374151;
            font-size: 0.875rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #f3f4f6;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        /* Student Name with Avatar */
        .student-info {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .student-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #3b82f6;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.6rem;
            font-weight: 600;
            margin-right: 6px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .table-container {
                padding: 15px;
            }

            .dataTables_wrapper .dataTables_filter input {
                width: 180px;
            }
        }
    </style>
    <!-- Page Header -->
    <div class="page-header">
        <div class="container-fluid">
            <h1 class="page-title">
                <i class="fas fa-graduation-cap me-2"></i>
                Student Records
            </h1>
            <p class="page-subtitle">Manage and view all student information</p>
        </div>

        <!-- Table Container -->
        <div class="container-fluid">
            <table id="studentsTable" class="table table-hover w-100">
                <thead style="background-color: #343a40; color: #fff; position: sticky; top: 0; z-index: 10;">
                    <tr>
                        <th><i class="fas fa-user me-1"></i>Student Name</th>
                        <th><i class="fas fa-male me-1"></i>Father Name</th>
                        <th><i class="fas fa-map-marker-alt me-1"></i>Address</th>
                        <th><i class="fas fa-venus-mars me-1"></i>Gender</th>
                        <th><i class="fas fa-graduation-cap me-1"></i>Qualification</th>
                        <th><i class="fas fa-book me-1"></i>Course Name</th>
                        <th><i class="fas fa-calendar me-1"></i>Joining Date</th>
                        <th><i class="fas fa-city me-1"></i>City</th>
                        <th><i class="fas fa-phone me-1"></i>Mobile Number</th>
                        <th><i class="fas fa-birthday-cake me-1"></i>DOB</th>
                        <th><i class="fas fa-cogs me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td> Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>asdf</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>John Doe</td>
                        <td>Richard Doe</td>
                        <td>123 Main St</td>
                        <td>Male</td>
                        <td>B.Sc</td>
                        <td>Mathematics</td>
                        <td>2023-06-01</td>
                        <td>New York</td>
                        <td>1234567890</td>
                        <td>2000-01-15</td>
                        <td>
                            <button class="btn btn-sm btn-primary me-1"><i class="fas fa-pen"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <!-- Add more rows here -->
                </tbody>
            </table>
        </div>


    </div>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#studentsTable').DataTable({
                "order": [], // optional: disables initial sorting
                "columnDefs": [{
                        "orderable": false,
                        "targets": -1
                    } // disable sorting on Actions column
                ]
            });
        });
    </script>



@endsection
