<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Management System</title>
    <style>
        /* 直接内置 Index 页面的核心样式，无需联网 */
        body { background-color: #f8fafc; font-family: ui-sans-serif, system-ui, sans-serif; padding: 2rem; color: #1e293b; }
        .container { max-width: 42rem; margin: 0 auto; background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
        h1 { font-size: 1.5rem; font-weight: 700; color: #1e293b; margin: 0 0 0.5rem 0; }
        .subtitle { color: #64748b; font-size: 0.875rem; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem; }
        input, select { width: 100%; padding: 0.5rem 1rem; border: 1px solid #e2e8f0; border-radius: 0.5rem; font-size: 0.875rem; color: #475569; transition: all 0.2s; outline: none; box-sizing: border-box; }
        input:focus, select:focus { border-color: #6366f1; ring: 2px; box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2); }
        .grid { display: grid; grid-template-cols: 1fr; gap: 1.5rem; }
        @media (min-width: 768px) { .grid { grid-template-cols: 1fr 1fr; } }
        .footer { display: flex; align-items: center; justify-content: flex-end; gap: 1rem; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #f1f5f9; }
        .btn-cancel { font-size: 0.875rem; font-weight: 500; color: #94a3b8; text-decoration: none; transition: color 0.2s; }
        .btn-cancel:hover { color: #475569; }
        .btn-submit { background-color: #4f46e5; color: white; padding: 0.625rem 2rem; border-radius: 0.5rem; border: none; font-size: 0.875rem; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
        .btn-submit:hover { background-color: #4338ca; transform: translateY(-1px); }
        .error { color: #f43f5e; font-size: 0.75rem; margin-top: 0.25rem; font-weight: 500; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit User</h1>
        <p class="subtitle">Modify the details for <strong>{{ $user->name }}</strong> below.</p>

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Full Name">
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="grid form-group">
                <div>
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="email@example.com">
                    @error('email') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label>Phone Number</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" placeholder="Phone Number">
                    @error('phone_number') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Password (Leave blank to keep current)</label>
                <input type="password" name="password" placeholder="New Password">
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $user->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="footer">
                <a href="{{ route('users.index') }}" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-submit">Update User</button>
            </div>
        </form>
    </div>
</body>
</html>