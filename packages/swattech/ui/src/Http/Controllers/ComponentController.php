<?php

declare(strict_types=1);

namespace SwatTech\UI\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

final class ComponentController extends Controller
{
    /**
     * Display a listing of available components.
     */
    public function index(): View
    {
        $components = config('swattech-ui.components.enabled', [
            'row',
            'card',
            'form',
            'input',
            'select',
            'textarea',
            'button',
            'table',
            'chart',
            'alert',
            'modal'
        ]);

        return view('swattech-ui::components.index', [
            'components' => $components,
        ]);
    }

    /**
     * Display the specified component properties.
     */
    public function show(string $type): JsonResponse
    {
        // Get available component types
        $components = config('swattech-ui.components.enabled', []);

        // Check if the requested component type is valid
        if (!in_array($type, $components)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid component type',
            ], 404);
        }

        // Get component default properties
        $defaults = config("swattech-ui.components.defaults.{$type}", []);

        // Define component properties based on type
        $properties = match ($type) {
            'row' => [
                'columns' => 1,
                'class' => '',
            ],
            'card' => [
                'header' => $defaults['header'] ?? true,
                'title' => 'Card Title',
                'content' => '',
                'footer' => $defaults['footer'] ?? false,
                'class' => '',
            ],
            'form' => [
                'method' => $defaults['method'] ?? 'POST',
                'action' => '',
                'csrf' => $defaults['csrf'] ?? true,
                'class' => '',
            ],
            'input' => [
                'label' => 'Label',
                'name' => '',
                'type' => 'text',
                'placeholder' => '',
                'required' => false,
                'class' => '',
            ],
            'select' => [
                'label' => 'Label',
                'name' => '',
                'options' => [],
                'required' => false,
                'class' => '',
            ],
            'textarea' => [
                'label' => 'Label',
                'name' => '',
                'rows' => 3,
                'placeholder' => '',
                'required' => false,
                'class' => '',
            ],
            'button' => [
                'text' => 'Button',
                'type' => 'button',
                'color' => 'primary',
                'size' => '',
                'class' => '',
            ],
            'table' => [
                'headers' => [],
                'striped' => true,
                'bordered' => false,
                'hover' => true,
                'responsive' => true,
                'class' => '',
            ],
            'chart' => [
                'type' => 'line',
                'title' => 'Chart',
                'data' => [],
                'height' => 300,
                'class' => '',
            ],
            'alert' => [
                'type' => 'info',
                'message' => 'Alert message',
                'dismissible' => true,
                'class' => '',
            ],
            'modal' => [
                'id' => '',
                'title' => 'Modal Title',
                'size' => 'medium',
                'content' => '',
                'footer' => true,
                'class' => '',
            ],
            default => [
                'class' => '',
            ],
        };

        return response()->json([
            'success' => true,
            'type' => $type,
            'properties' => $properties,
        ]);
    }

    /**
     * Store a new component configuration.
     */
    public function store(Request $request, string $type): JsonResponse
    {
        // Get available component types
        $components = config('swattech-ui.components.enabled', []);

        // Check if the requested component type is valid
        if (!in_array($type, $components)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid component type',
            ], 404);
        }

        // Validate the request based on component type
        $validated = match ($type) {
            'row' => $request->validate([
                'columns' => 'required|integer|min:1|max:12',
                'class' => 'nullable|string',
            ]),
            'card' => $request->validate([
                'header' => 'required|boolean',
                'title' => 'required_if:header,true|string',
                'content' => 'nullable|string',
                'footer' => 'required|boolean',
                'class' => 'nullable|string',
            ]),
            // Add validation rules for other component types
            default => $request->validate([
                'class' => 'nullable|string',
            ]),
        };

        // Process and return the component configuration
        return response()->json([
            'success' => true,
            'type' => $type,
            'config' => $validated,
        ]);
    }
}
