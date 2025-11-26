<x-app-layout>
    <div class="card">
        <h1>URL Shortener</h1>

        @if (auth()->user()->hasAnyRole(['Admin', 'Member']))
            <form action="{{ route('shortener.store') }}" method="POST" class="mb-4">
                @csrf
                <div class="form-group">
                    <input type="url" name="original_url" placeholder="Enter URL to shorten" required>
                    <button type="submit">Shorten</button>
                </div>
            </form>
        @else
            <div class="alert alert-warning">
                You don't have permission to create short URLs. Please contact an administrator.
            </div>
        @endif

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Original URL</th>
                        <th>Short URL</th>
                        <th>Company</th>
                        <th>Created By</th>
                        <th>Clicks</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shortUrls as $url)
                        <tr>
                            <td>
                                <a href="{{ $url->original_url }}" target="_blank">
                                    {{ \Illuminate\Support\Str::limit($url->original_url, 50) }}
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('shortener.redirect', $url->short_code) }}" target="_blank">
                                    {{ config('app.url') }}/s/{{ $url->short_code }}
                                </a>
                            </td>
                            <td>
                                {{ $url->user->company->name ?? 'N/A' }}
                            </td>
                            <td>
                                {{ $url->user->name }}
                            </td>
                            <td>{{ $url->clicks }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No short URLs created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

<style>
    .card {
        max-width: 1200px;
        margin: 20px auto;
        padding: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .form-group {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .form-group input {
        flex: 1;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    button {
        padding: 8px 16px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    button:hover {
        background: #0056b3;
    }

    .success-message {
        padding: 10px;
        margin-bottom: 20px;
        background: #d4edda;
        color: #155724;
        border-radius: 4px;
    }

    .table-container {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #f8f9fa;
    }

    a {
        color: #007bff;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    .alert {
        padding: 10px;
        margin-bottom: 20px;
        border-radius: 4px;
    }

    .alert-warning {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
    }
</style>
