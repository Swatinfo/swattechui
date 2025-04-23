<?php

declare(strict_types=1);

namespace SwatTech\UI\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use SwatTech\UI\Services\ComponentGeneratorService;

final class BuilderController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        private readonly ComponentGeneratorService $generatorService
    ) {}

    /**
     * Show the builder interface.
     */
    public function index(): View
    {
        // Get available component types from configuration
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

        return view('swattech-ui::builder.index', [
            'components' => $components,
            'defaultPath' => config('swattech-ui.view_path'),
        ]);
    }

    /**
     * Generate files based on submitted layout.
     */
    public function generate(Request $request): JsonResponse
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'path' => 'nullable|string',
            'layout' => 'required|array',
            'layout.title' => 'nullable|string',
            'layout.components' => 'required|array',
            'layout.generate_controller' => 'nullable|boolean',
        ]);

        $name = $validated['name'];
        $path = $validated['path'] ?? config('swattech-ui.view_path');
        $layout = $validated['layout'];

        try {
            // Generate the view file and optionally controller
            $result = $this->generatorService->generateView($layout, $name, $path);

            return response()->json([
                'success' => true,
                'message' => 'UI components generated successfully',
                'files' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating files: ' . $e->getMessage(),
            ], 500);
        }
    }
}
