<x-app-layout>
    <div class="card">
        <h1>Invite User to Company</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('users.invite.store') }}" method="POST" class="form-container">
            @csrf

            <div class="form-group">
                <label>Select User</label>
                <select name="user_id" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                @if (auth()->user()->hasRole('SuperAdmin'))
                    <label>Select Company</label>
                    <select name="company_id" required>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                @elseif(auth()->user()->hasRole('Admin'))
                    <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
                    <div class="company-display">
                        <strong>Your Company:</strong>
                        {{ auth()->user()->company->name }}
                    </div>
                @endif
            </div>

            <div class="form-group">
                <label>Select Role</label>
                <select name="role" required>
                    @if (auth()->user()->hasRole('SuperAdmin'))
                        <option value="Admin">Admin</option>
                    @else
                        <option value="Admin">Admin</option>
                        <option value="Member">Member</option>
                    @endif
                </select>
            </div>

            <button type="submit" class="btn-primary">Send Invitation</button>
        </form>
    </div>

    <style>
        .card {
            max-width: 600px;
            margin: 20px auto;
            padding: 25px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #333;
            text-align: center;
        }

        .form-container {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        label {
            font-weight: 500;
            color: #444;
        }

        select, input[type="text"], input[type="email"] {
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.95rem;
            width: 100%;
        }

        .company-display {
            padding: 10px;
            background-color: #f8f9fa;
            border: 1px solid #eee;
            border-radius: 4px;
        }

        .btn-primary {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            margin-top: 10px;
            width: 100%;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        @media (max-width: 640px) {
            .card {
                margin: 10px;
                padding: 15px;
            }
        }
    </style>
</x-app-layout>
