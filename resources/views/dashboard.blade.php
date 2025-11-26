<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if ($invitations = \App\Models\Invitation::with('company')->where('user_id', auth()->id())->where('accepted', false)->get())
                    @foreach ($invitations as $invite)
                        <div class="p-3 bg-yellow-100 rounded mb-2">
                            You are invited to join
                            <strong>{{ $invite->company ? $invite->company->name : 'Unknown Company' }}</strong> as
                            <strong>{{ $invite->role }}</strong>.

                            @if ($invite->company)
                                <a href="{{ route('invitation.accept', $invite->token) }}"
                                    class="text-blue-600 underline ml-2">
                                    Accept
                                </a>
                            @else
                                <span class="text-red-500 ml-2">(Invalid company)</span>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        @if (auth()->user()->hasRole('SuperAdmin'))
            <div class="card">
                <h1>All Users</h1>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Company</th>
                                <th>Roles</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (\App\Models\User::with(['roles', 'company'])->get() as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->company->name ?? 'N/A' }}</td>
                                    <td>
                                        @foreach ($user->roles as $role)
                                            <span class="role-badge">{{ $role->name }}</span>
                                        @endforeach
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <style>
                .card {
                    max-width: 1200px;
                    margin: 20px auto;
                    padding: 20px;
                    background: white;
                    border-radius: 8px;
                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                }

                h1 {
                    font-size: 1.5rem;
                    margin-bottom: 1.5rem;
                    color: #333;
                }

                .table-container {
                    overflow-x: auto;
                    margin-top: 1rem;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    font-size: 0.9rem;
                }

                th {
                    background-color: #f8f9fa;
                    text-align: left;
                    padding: 12px;
                    border-bottom: 2px solid #dee2e6;
                    font-weight: 500;
                    color: #495057;
                }

                td {
                    padding: 12px;
                    border-bottom: 1px solid #dee2e6;
                    vertical-align: middle;
                }

                tr:hover {
                    background-color: #f8f9fa;
                }

                .role-badge {
                    display: inline-block;
                    padding: 4px 8px;
                    margin: 2px;
                    background-color: #e2f3ff;
                    color: #0d6efd;
                    border-radius: 4px;
                    font-size: 0.8rem;
                    font-weight: 500;
                }

                @media (max-width: 768px) {
                    .card {
                        margin: 10px;
                        padding: 15px;
                    }

                    th,
                    td {
                        padding: 8px 10px;
                        font-size: 0.85rem;
                    }
                }
            </style>
        @endif

</x-app-layout>
