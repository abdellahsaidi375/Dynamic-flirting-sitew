<?php
declare(strict_types=1);

/* === <id=SUNSHINE_HANDLER> === */
require_once __DIR__ . '/../session_init.php';
require_once __DIR__ . '/_http.php';

json_header();
require_method('POST', [
    'status' => 'error',
    'code' => 'method_not_allowed',
    'message' => 'POST required.',
]);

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
/* === </id=SUNSHINE_HANDLER> === */
