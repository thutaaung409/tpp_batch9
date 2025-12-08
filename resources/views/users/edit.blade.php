<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container">

        <div class="card mt-4">
            <div class="card-header">
                <h4>Edit User</h4>
            </div>

            <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card-body">


                    <label for="name" class="form-label">Name:</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="form-control mb-2 @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror


                    <label for="email" class="form-label">Email:</label>
                    <input type="text" name="email" value="{{ old('email', $user->email) }}"
                           class="form-control mb-2 @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror


                    <label for="password" class="form-label">Password :</label>
                    <input type="password" name="password" placeholder="Enter password"
                           class="form-control mb-2 @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror


                    <label for="password_confirmation" class="form-label">Confirm Password:</label>
                    <input type="password" name="password_confirmation" placeholder="Confirm password"
                           class="form-control mb-2">

                    <label for="image" class="form-label">Upload New Image:</label>
                    <input type="file" class="form-control mb-2" name="image">
                    @if ($user->image)
                        <img src="{{ asset('uploads/users/' . $user->image) }}" width="120"
                             class="img-thumbnail mt-2 mb-2">
                    @endif
                    @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    <label for="gender" class="form-label">Gender:</label>
                    <input type="text" name="gender" value="{{ old('gender', $user->gender) }}"
                           class="form-control mb-2 @error('gender') is-invalid @enderror">
                    @error('gender')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    <label for="phone" class="form-label">Phone:</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="form-control mb-2 @error('phone') is-invalid @enderror">
                    @error('phone')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    <label for="address" class="form-label">Address:</label>
                    <input type="text" name="address" value="{{ old('address', $user->address) }}"
                           class="form-control mb-2 @error('address') is-invalid @enderror">
                    @error('address')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" name="status" value="1"
                               {{ $user->status ? 'checked' : '' }}>
                        <label class="form-check-label">Active</label>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Back</a>
                </div>

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>

</html>
