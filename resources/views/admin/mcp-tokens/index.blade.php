@extends('admin.layout.app')
@section('s-title')
    <li class="breadcrumb-item active">MCP Tokens</li>
@endsection
@section('content')
    @if (session('new_mcp_token'))
        <div class="alert alert-success shadow-sm">
            <strong>New MCP Bearer Token (copy now — shown only once):</strong>
            <div class="input-group mt-2">
                <input type="text" class="form-control font-monospace" id="new-token-val" value="{{ session('new_mcp_token') }}" readonly>
                <button class="btn btn-dark" type="button" onclick="navigator.clipboard.writeText(document.getElementById('new-token-val').value)">Copy</button>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card shadow">
                <div class="card-header"><h5 class="mb-0">Create MCP Token</h5></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.mcp-tokens.store') }}">
                        @csrf
                        <div class="mb-2">
                            <label>Token Name *</label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g. Cursor / Claude Desktop">
                        </div>
                        <div class="mb-2">
                            <label>Expires In (Days, optional)</label>
                            <input type="number" name="expires_in_days" class="form-control" min="1" max="3650" placeholder="Leave blank for no expiry">
                        </div>
                        <div class="mb-3">
                            <label>Allowed Tools (comma-separated, or <code>*</code> for all)</label>
                            <input type="text" name="abilities" class="form-control" value="*">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Generate Token</button>
                    </form>
                </div>
            </div>

            <div class="card shadow mt-3">
                <div class="card-header"><h6 class="mb-0">MCP Client Config</h6></div>
                <div class="card-body">
                    <p class="small text-muted mb-2">Endpoint URL: <code>{{ $mcpUrl }}</code></p>
                    <pre class="bg-light p-2 rounded small mb-0" style="white-space:pre-wrap;">{
  "mcpServers": {
    "school-admin": {
      "url": "{{ $mcpUrl }}",
      "headers": {
        "Authorization": "Bearer YOUR_MCP_TOKEN"
      }
    }
  }
}</pre>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-3">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Active &amp; Revoked MCP Tokens</h5>
                    <span class="badge bg-secondary">{{ $tokens->count() }} Tokens</span>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Prefix</th>
                                <th>Scope</th>
                                <th>Last Used</th>
                                <th>Expires</th>
                                <th>Status</th>
                                <th style="width:160px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tokens as $t)
                                <tr>
                                    <td><strong>{{ $t->name }}</strong></td>
                                    <td><code>{{ $t->token_prefix }}...</code></td>
                                    <td><small>{{ implode(', ', $t->abilities ?? ['*']) }}</small></td>
                                    <td><small>{{ $t->last_used_at ? $t->last_used_at->diffForHumans() : 'Never' }}</small></td>
                                    <td><small>{{ $t->expires_at ? $t->expires_at->format('Y-m-d') : 'Never' }}</small></td>
                                    <td>
                                        @php
                                            $expired = $t->expires_at && $t->expires_at->isPast();
                                        @endphp
                                        @if ($expired)
                                            <span class="badge bg-warning text-dark">Expired</span>
                                        @elseif ($t->is_active && $t->revoked_at === null)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Revoked</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.mcp-tokens.toggle', $t) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                {{ ($t->is_active && $t->revoked_at === null) ? 'Revoke' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.mcp-tokens.delete', $t) }}" class="d-inline" onsubmit="return confirm('Delete this token?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted">No MCP tokens created yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
