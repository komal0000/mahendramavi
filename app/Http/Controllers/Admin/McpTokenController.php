<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\McpToken;
use Carbon\Carbon;
use Illuminate\Http\Request;

class McpTokenController extends Controller
{
    public function index()
    {
        $tokens = McpToken::with('user')
            ->orderByDesc('id')
            ->get();
        $mcpUrl = url('/mcp');

        return view('admin.mcp-tokens.index', compact('tokens', 'mcpUrl'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'expires_in_days' => 'nullable|integer|min:1|max:3650',
            'abilities' => 'nullable|string',
        ]);

        $abilities = ['*'];
        if (!empty($data['abilities']) && trim($data['abilities']) !== '*') {
            $abilities = array_values(array_filter(array_map('trim', explode(',', $data['abilities']))));
            if (empty($abilities)) {
                $abilities = ['*'];
            }
        }

        $expiresAt = !empty($data['expires_in_days'])
            ? Carbon::now()->addDays((int) $data['expires_in_days'])
            : null;

        $generated = McpToken::generate($request->user(), $data['name'], $abilities, $expiresAt);

        return redirect()
            ->route('admin.mcp-tokens.index')
            ->with('new_mcp_token', $generated['plainText'])
            ->with('message', 'MCP token created. Copy it now; it will not be shown again.');
    }

    public function toggle(McpToken $token)
    {
        $token->is_active = !$token->is_active;
        $token->revoked_at = $token->is_active ? null : now();
        $token->save();

        return redirect()
            ->route('admin.mcp-tokens.index')
            ->with('message', 'Token ' . ($token->is_active ? 'activated' : 'revoked') . '.');
    }

    public function delete(McpToken $token)
    {
        $token->delete();

        return redirect()
            ->route('admin.mcp-tokens.index')
            ->with('message', 'MCP token deleted.');
    }
}
