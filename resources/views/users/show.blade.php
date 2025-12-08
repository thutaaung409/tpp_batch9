{{-- <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Show User</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    </head>

    <body>
        <div class="container mt-4">
            <div class="card">
                <div class="card-header">
                    <h4>User Details</h4>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <strong>Name:</strong>
                        <p>{{ $user->name }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Email:</strong>
                        <p>{{ $user->email }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Gender:</strong>
                        <p>{{ $user->gender }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Phone:</strong>
                        <p>{{ $user->phone }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Address:</strong>
                        <p>{{ $user->address }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Status:</strong>
                        <p>
                            @if ($user->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Expired</span>
                            @endif
                        </p>
                    </div>

                    <div class="mb-3">
                        <strong>Image:</strong><br>
                        <img src="{{ asset('userImages/' . $user->image)}}" alt="{{ $user->image}}" style="width: 100px; height:auto" class="mt-3" />
                    </div>

                </div>

                <div class="card-footer">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Back</a>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    </body>
</html> --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f5f6fa;
        }

        .profile-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }

        .profile-header {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }

        .profile-header img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 4px solid #ffffff;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .profile-body {
            padding: 25px;
        }

        .detail-row {
            margin-bottom: 18px;
        }

        .label {
            font-weight: 600;
            color: #4e4e4e;
        }

        .value {
            font-size: 15px;
            color: #333;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <div class="col-md-6 mx-auto">

            <div class="card profile-card">

                <!-- Header -->
                <div class="profile-header">
                    <img src="{{ asset('userImages/' . $user->image)}}" alt="Profile Image">
                    <h3 class="mb-0">{{ $user->name }}</h3>
                    <small>{{ $user->email }}</small>
                </div>

                <!-- Body -->
                <div class="profile-body">

                    <div class="detail-row">
                        <div class="label">Gender</div>
                        <div class="value">{{ $user->gender }}</div>
                    </div>

                    <div class="detail-row">
                        <div class="label">Phone</div>
                        <div class="value">{{ $user->phone }}</div>
                    </div>

                    <div class="detail-row">
                        <div class="label">Address</div>
                        <div class="value">{{ $user->address }}</div>
                    </div>

                    <div class="detail-row">
                        <div class="label">Status</div>
                        <div class="value">
                            @if ($user->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Expired</span>
                            @endif
                        </div>
                    </div>

                </div>

                <!-- Footer -->
                <div class="card-footer text-end bg-light">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Back</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>

</html>

