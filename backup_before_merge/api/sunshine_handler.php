<?php
declare(strict_types=1);

require_once __DIR__ . '/../session_init.php';

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'code' => 'method_not_allowed',
        'message' => 'POST required.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// //#explaining_the_function#
// Quick JSON response helper
function respond(array $payload, int $httpCode = 200): void
{
    http_response_code($httpCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

respond([
    'status' => 'success',
    'route' => 'sunshine',
    'init' => 1,
    'phases' => [
        [
            'state' => 'trigger_mountain_sun',
            'render_auth' => [
                'allow_canvas_2d' => true,
                'allow_webgl' => true,
                'allow_external_render_libs' => true,
            ],
            'scene_assets' => [
                'mountains' => 'sunshine_mountains',
                'grass' => 'sunshine_grass',
                'flowers' => 'sunshine_flowers',
                'pink_trees_leaves' => 'sunshine_pink_trees',
            ],
        ],
        [
            'state' => 'render_3d_envelope',
            'envelope' => [
                'render_mode' => '3d_mesh_or_css3d',
                'idle_motion' => 'slow_rotate',
                'pointer_follow' => true,
                'hover_effect' => 'dynamic_fire_glow',
                'interaction' => 'seal_click_only',
                'seal' => [
                    'color' => 'red_wax',
                    'hit_test' => 'seal_boundary_only',
                    'seal_break_animation' => 'smooth_fracture_physics',
                ],
            ],
        ],
        [
            'state' => 'light_burning_text',
            'quote' => 'هكذا هي المرأة الصح عندما تدخل حياة الرجل',
            'text_effect' => 'light_engrave_burn',
            'timing' => [
                'mode' => 'sequential_words',
                'glow' => ['intense', 'medium', 'matte_black'],
            ],
        ],
        [
            'state' => 'hardware_exit_trigger',
            'allow_shake_back' => true,
            'allow_desktop_shortcut' => true,
            'desktop_controls' => [
                'key_combination' => 'Ctrl+Z',
                'fallback_hold' => 'Escape',
                'hold_duration_ms' => 2000,
            ],
        ],
    ],
]);
