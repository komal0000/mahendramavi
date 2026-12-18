<?php

namespace App\Http\Controllers;

use App\Models\McpToken;
use App\Services\Mcp\McpToolRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class McpController extends Controller
{
    public function __construct(private readonly McpToolRegistry $registry)
    {
    }

    public function handle(Request $request): JsonResponse
    {
        $plain = $this->extractToken($request);
        $token = $plain ? McpToken::findValid($plain) : null;

        if (!$token) {
            return $this->jsonRpcError(null, -32001, 'Unauthorized: valid MCP bearer token required.', 401);
        }

        Auth::setUser($token->user);
        $token->forceFill([
            'last_used_at' => now(),
            'last_used_ip' => $request->ip(),
        ])->saveQuietly();

        if ($request->isMethod('GET')) {
            return response()->json([
                'name' => 'mahendramavi-admin-mcp',
                'version' => '1.0.0',
                'protocol' => 'mcp-http-jsonrpc',
                'tools_count' => count($this->registry->listTools($token)),
            ]);
        }

        $payload = $request->json()->all();
        $id = $payload['id'] ?? null;
        $method = $payload['method'] ?? null;
        $params = $payload['params'] ?? [];

        if (!$method || !is_string($method)) {
            return $this->jsonRpcError($id, -32600, 'Invalid JSON-RPC request.', 400);
        }

        return match ($method) {
            'initialize' => $this->jsonRpcResult($id, [
                'protocolVersion' => '2024-11-05',
                'capabilities' => [
                    'tools' => ['listChanged' => false],
                ],
                'serverInfo' => [
                    'name' => 'mahendramavi-admin-mcp',
                    'version' => '1.0.0',
                ],
            ]),
            'notifications/initialized', 'ping' => $this->jsonRpcResult($id, new \stdClass()),
            'tools/list' => $this->jsonRpcResult($id, [
                'tools' => $this->registry->listTools($token),
            ]),
            'tools/call' => $this->handleToolCall($id, $params, $token),
            default => $this->jsonRpcError($id, -32601, "Method not found: {$method}", 404),
        };
    }

    private function handleToolCall(mixed $id, array $params, McpToken $token): JsonResponse
    {
        $toolName = $params['name'] ?? null;
        $args = $params['arguments'] ?? [];

        if (!$toolName || !is_string($toolName)) {
            return $this->jsonRpcError($id, -32602, 'Tool name is required.', 400);
        }

        if (!$this->registry->hasTool($toolName)) {
            return $this->jsonRpcError($id, -32602, "Unknown tool: {$toolName}", 404);
        }

        if (!$token->allowsTool($toolName)) {
            return $this->jsonRpcError($id, -32003, "Token does not have permission for tool: {$toolName}", 403);
        }

        try {
            $result = $this->registry->callTool($toolName, is_array($args) ? $args : []);
            return $this->jsonRpcResult($id, [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                    ],
                ],
                'isError' => false,
            ]);
        } catch (\Throwable $e) {
            return $this->jsonRpcResult($id, [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => 'Error: ' . $e->getMessage(),
                    ],
                ],
                'isError' => true,
            ]);
        }
    }

    private function extractToken(Request $request): ?string
    {
        $bearer = $request->bearerToken();
        if ($bearer) {
            return $bearer;
        }
        $header = $request->header('X-MCP-Token');
        return is_string($header) && $header !== '' ? $header : null;
    }

    private function jsonRpcResult(mixed $id, mixed $result): JsonResponse
    {
        return response()->json([
            'jsonrpc' => '2.0',
            'id' => $id,
            'result' => $result,
        ]);
    }

    private function jsonRpcError(mixed $id, int $code, string $message, int $status = 400): JsonResponse
    {
        return response()->json([
            'jsonrpc' => '2.0',
            'id' => $id,
            'error' => [
                'code' => $code,
                'message' => $message,
            ],
        ], $status);
    }
}
