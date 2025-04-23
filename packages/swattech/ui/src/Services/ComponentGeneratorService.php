<?php

declare(strict_types=1);

namespace SwatTech\UI\Services;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

final class ComponentGeneratorService
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        private readonly Filesystem $files
    ) {}

    /**
     * Generate a view file based on the layout configuration.
     *
     * @param array $layout The layout configuration
     * @param string $name The name of the view
     * @param string $path The path to save the view
     * @return array The list of generated files
     */
    public function generateView(array $layout, string $name, string $path): array
    {
        $generatedFiles = [];

        // Normalize name and create directory if it doesn't exist
        $name = Str::lower(Str::snake($name));
        $directory = rtrim($path, '/');

        if (!$this->files->isDirectory($directory)) {
            $this->files->makeDirectory($directory, 0755, true);
        }

        // Generate the blade view file
        $viewPath = "{$directory}/{$name}.blade.php";
        $viewContent = $this->generateViewContent($layout);
        $this->files->put($viewPath, $viewContent);
        $generatedFiles[] = $viewPath;

        // Generate controller if required
        if (!empty($layout['generate_controller']) && $layout['generate_controller'] === true) {
            $controllerPath = $this->generateController($name);
            $generatedFiles[] = $controllerPath;
        }

        return $generatedFiles;
    }

    /**
     * Generate the content for the view file.
     *
     * @param array $layout The layout configuration
     * @return string The generated view content
     */
    private function generateViewContent(array $layout): string
    {
        $stubPath = $this->getStubPath('view.stub');
        $stub = $this->files->get($stubPath);

        $html = $this->processLayoutComponents($layout['components']);

        return str_replace(
            ['{{page_title}}', '{{components}}'],
            [$layout['title'] ?? 'Generated Page', $html],
            $stub
        );
    }

    /**
     * Process the components in the layout.
     *
     * @param array $components The components to process
     * @return string The generated HTML for the components
     */
    private function processLayoutComponents(array $components): string
    {
        $html = '';

        foreach ($components as $component) {
            switch ($component['type']) {
                case 'row':
                    $html .= $this->generateRowHtml($component);
                    break;
                case 'card':
                    $html .= $this->generateCardHtml($component);
                    break;
                case 'form':
                    $html .= $this->generateFormHtml($component);
                    break;
                case 'input':
                    $html .= $this->generateInputHtml($component);
                    break;
                case 'select':
                    $html .= $this->generateSelectHtml($component);
                    break;
                case 'textarea':
                    $html .= $this->generateTextareaHtml($component);
                    break;
                case 'button':
                    $html .= $this->generateButtonHtml($component);
                    break;
                case 'table':
                    $html .= $this->generateTableHtml($component);
                    break;
                case 'chart':
                    $html .= $this->generateChartHtml($component);
                    break;
                case 'alert':
                    $html .= $this->generateAlertHtml($component);
                    break;
                case 'modal':
                    $html .= $this->generateModalHtml($component);
                    break;
                default:
                    $html .= "<!-- Unknown component type: {$component['type']} -->\n";
            }
        }

        return $html;
    }

    /**
     * Generate HTML for a row component.
     *
     * @param array $component The row component configuration
     * @return string The generated HTML
     */
    private function generateRowHtml(array $component): string
    {
        $html = "<div class=\"row\">\n";

        if (isset($component['columns']) && is_array($component['columns'])) {
            foreach ($component['columns'] as $column) {
                $colClass = $column['class'] ?? 'col-md-12';
                $html .= "    <div class=\"{$colClass}\">\n";

                if (!empty($column['components']) && is_array($column['components'])) {
                    $html .= $this->processLayoutComponents($column['components']);
                }

                $html .= "    </div>\n";
            }
        }

        $html .= "</div>\n";

        return $html;
    }

    /**
     * Generate HTML for a card component.
     *
     * @param array $component The card component configuration
     * @return string The generated HTML
     */
    private function generateCardHtml(array $component): string
    {
        $html = "<div class=\"card\">\n";

        if (!empty($component['header'])) {
            $html .= "    <div class=\"card-header\">\n";
            $html .= "        <h4 class=\"card-title\">{$component['header']}</h4>\n";
            $html .= "    </div>\n";
        }

        $html .= "    <div class=\"card-body\">\n";

        if (!empty($component['content'])) {
            $html .= "        {$component['content']}\n";
        }

        if (!empty($component['components']) && is_array($component['components'])) {
            $html .= $this->processLayoutComponents($component['components']);
        }

        $html .= "    </div>\n";

        if (!empty($component['footer'])) {
            $html .= "    <div class=\"card-footer\">\n";
            $html .= "        {$component['footer']}\n";
            $html .= "    </div>\n";
        }

        $html .= "</div>\n";

        return $html;
    }

    /**
     * Generate HTML for a form component.
     *
     * @param array $component The form component configuration
     * @return string The generated HTML
     */
    private function generateFormHtml(array $component): string
    {
        $method = $component['method'] ?? 'POST';
        $action = $component['action'] ?? '';

        $html = "<form method=\"{$method}\" action=\"{$action}\">\n";
        $html .= "    @csrf\n";

        if (strtoupper($method) === 'PUT' || strtoupper($method) === 'PATCH' || strtoupper($method) === 'DELETE') {
            $html .= "    @method('{$method}')\n";
        }

        if (!empty($component['fields']) && is_array($component['fields'])) {
            foreach ($component['fields'] as $field) {
                switch ($field['type'] ?? 'input') {
                    case 'input':
                        $html .= $this->generateInputHtml($field);
                        break;
                    case 'select':
                        $html .= $this->generateSelectHtml($field);
                        break;
                    case 'textarea':
                        $html .= $this->generateTextareaHtml($field);
                        break;
                }
            }
        }

        $html .= "    <div class=\"mt-2\">\n";
        $html .= "        <button type=\"submit\" class=\"btn btn-primary me-1\">Submit</button>\n";
        $html .= "        <button type=\"reset\" class=\"btn btn-outline-secondary\">Reset</button>\n";
        $html .= "    </div>\n";
        $html .= "</form>\n";

        return $html;
    }

    /**
     * Generate HTML for an input field component.
     *
     * @param array $component The input component configuration
     * @return string The generated HTML
     */
    private function generateInputHtml(array $component): string
    {
        $name = $component['name'] ?? '';
        $label = $component['label'] ?? ucfirst($name);
        $type = $component['type'] ?? 'text';
        $required = !empty($component['required']) ? 'required' : '';
        $placeholder = $component['placeholder'] ?? '';

        $html = "<div class=\"mb-1\">\n";
        $html .= "    <label class=\"form-label\" for=\"{$name}\">{$label}</label>\n";
        $html .= "    <input type=\"{$type}\" class=\"form-control\" id=\"{$name}\" name=\"{$name}\" placeholder=\"{$placeholder}\" {$required}>\n";
        $html .= "</div>\n";

        return $html;
    }

    /**
     * Generate HTML for a select field component.
     *
     * @param array $component The select component configuration
     * @return string The generated HTML
     */
    private function generateSelectHtml(array $component): string
    {
        $name = $component['name'] ?? '';
        $label = $component['label'] ?? ucfirst($name);
        $required = !empty($component['required']) ? 'required' : '';

        $html = "<div class=\"mb-1\">\n";
        $html .= "    <label class=\"form-label\" for=\"{$name}\">{$label}</label>\n";
        $html .= "    <select class=\"form-select\" id=\"{$name}\" name=\"{$name}\" {$required}>\n";
        $html .= "        <option value=\"\" disabled selected>Select {$label}</option>\n";

        if (!empty($component['options']) && is_array($component['options'])) {
            foreach ($component['options'] as $option) {
                $value = $option['value'] ?? '';
                $text = $option['text'] ?? $value;
                $html .= "        <option value=\"{$value}\">{$text}</option>\n";
            }
        }

        $html .= "    </select>\n";
        $html .= "</div>\n";

        return $html;
    }

    /**
     * Generate HTML for a textarea field component.
     *
     * @param array $component The textarea component configuration
     * @return string The generated HTML
     */
    private function generateTextareaHtml(array $component): string
    {
        $name = $component['name'] ?? '';
        $label = $component['label'] ?? ucfirst($name);
        $required = !empty($component['required']) ? 'required' : '';
        $placeholder = $component['placeholder'] ?? '';
        $rows = $component['rows'] ?? 3;

        $html = "<div class=\"mb-1\">\n";
        $html .= "    <label class=\"form-label\" for=\"{$name}\">{$label}</label>\n";
        $html .= "    <textarea class=\"form-control\" id=\"{$name}\" name=\"{$name}\" rows=\"{$rows}\" placeholder=\"{$placeholder}\" {$required}></textarea>\n";
        $html .= "</div>\n";

        return $html;
    }

    /**
     * Generate HTML for a button component.
     *
     * @param array $component The button component configuration
     * @return string The generated HTML
     */
    private function generateButtonHtml(array $component): string
    {
        $text = $component['text'] ?? 'Button';
        $type = $component['type'] ?? 'button';
        $color = $component['color'] ?? 'primary';
        $size = !empty($component['size']) ? "btn-{$component['size']}" : '';

        $html = "<button type=\"{$type}\" class=\"btn btn-{$color} {$size}\">{$text}</button>\n";

        return $html;
    }

    /**
     * Generate HTML for a table component.
     *
     * @param array $component The table component configuration
     * @return string The generated HTML
     */
    private function generateTableHtml(array $component): string
    {
        $striped = !empty($component['striped']) ? 'table-striped' : '';
        $bordered = !empty($component['bordered']) ? 'table-bordered' : '';
        $hover = !empty($component['hover']) ? 'table-hover' : '';
        $responsive = !empty($component['responsive']);

        $tableClass = "table {$striped} {$bordered} {$hover}";

        $html = $responsive ? "<div class=\"table-responsive\">\n" : '';
        $html .= "    <table class=\"{$tableClass}\">\n";

        // Table headers
        $html .= "        <thead>\n";
        $html .= "            <tr>\n";

        if (!empty($component['headers']) && is_array($component['headers'])) {
            foreach ($component['headers'] as $header) {
                $html .= "                <th>{$header}</th>\n";
            }
        } else {
            $html .= "                <th>Header 1</th>\n";
            $html .= "                <th>Header 2</th>\n";
            $html .= "                <th>Header 3</th>\n";
        }

        $html .= "            </tr>\n";
        $html .= "        </thead>\n";

        // Table body placeholder
        $html .= "        <tbody>\n";
        $html .= "            <tr>\n";

        if (!empty($component['headers']) && is_array($component['headers'])) {
            foreach ($component['headers'] as $header) {
                $html .= "                <td>Sample data</td>\n";
            }
        } else {
            $html .= "                <td>Data 1</td>\n";
            $html .= "                <td>Data 2</td>\n";
            $html .= "                <td>Data 3</td>\n";
        }

        $html .= "            </tr>\n";
        $html .= "        </tbody>\n";
        $html .= "    </table>\n";
        $html .= $responsive ? "</div>\n" : '';

        return $html;
    }

    /**
     * Generate HTML for a chart component.
     *
     * @param array $component The chart component configuration
     * @return string The generated HTML
     */
    private function generateChartHtml(array $component): string
    {
        $type = $component['type'] ?? 'line';
        $title = $component['title'] ?? 'Chart';
        $height = $component['height'] ?? 300;
        $chartId = 'chart-' . Str::random(8);

        $html = "<div class=\"card\">\n";
        $html .= "    <div class=\"card-header\">\n";
        $html .= "        <h4 class=\"card-title\">{$title}</h4>\n";
        $html .= "    </div>\n";
        $html .= "    <div class=\"card-body\">\n";
        $html .= "        <div id=\"{$chartId}\" style=\"height: {$height}px;\"></div>\n";
        $html .= "    </div>\n";
        $html .= "</div>\n";

        // Add JavaScript for chart initialization
        $html .= "<script>\n";
        $html .= "    document.addEventListener('DOMContentLoaded', function() {\n";
        $html .= "        // Chart data and options would be initialized here\n";
        $html .= "        // This is a placeholder for actual chart implementation\n";
        $html .= "        console.log('Chart {$chartId} would be initialized here');\n";
        $html .= "    });\n";
        $html .= "</script>\n";

        return $html;
    }

    /**
     * Generate HTML for an alert component.
     *
     * @param array $component The alert component configuration
     * @return string The generated HTML
     */
    private function generateAlertHtml(array $component): string
    {
        $type = $component['type'] ?? 'info';
        $message = $component['message'] ?? 'Alert message';
        $dismissible = !empty($component['dismissible']);

        $alertClass = "alert alert-{$type}";
        if ($dismissible) {
            $alertClass .= " alert-dismissible fade show";
        }

        $html = "<div class=\"{$alertClass}\" role=\"alert\">\n";
        $html .= "    {$message}\n";

        if ($dismissible) {
            $html .= "    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>\n";
        }

        $html .= "</div>\n";

        return $html;
    }

    /**
     * Generate HTML for a modal component.
     *
     * @param array $component The modal component configuration
     * @return string The generated HTML
     */
    private function generateModalHtml(array $component): string
    {
        $id = $component['id'] ?? 'modal-' . Str::random(8);
        $title = $component['title'] ?? 'Modal Title';
        $content = $component['content'] ?? 'Modal content goes here';
        $size = !empty($component['size']) ? "modal-{$component['size']}" : '';
        $showFooter = $component['footer'] ?? true;

        $html = "<!-- Button to trigger modal -->\n";
        $html .= "<button type=\"button\" class=\"btn btn-primary\" data-bs-toggle=\"modal\" data-bs-target=\"#{$id}\">\n";
        $html .= "    Launch Modal\n";
        $html .= "</button>\n\n";

        $html .= "<!-- Modal -->\n";
        $html .= "<div class=\"modal fade\" id=\"{$id}\" tabindex=\"-1\" aria-labelledby=\"{$id}Label\" aria-hidden=\"true\">\n";
        $html .= "    <div class=\"modal-dialog {$size}\">\n";
        $html .= "        <div class=\"modal-content\">\n";
        $html .= "            <div class=\"modal-header\">\n";
        $html .= "                <h5 class=\"modal-title\" id=\"{$id}Label\">{$title}</h5>\n";
        $html .= "                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button>\n";
        $html .= "            </div>\n";
        $html .= "            <div class=\"modal-body\">\n";
        $html .= "                {$content}\n";
        $html .= "            </div>\n";

        if ($showFooter) {
            $html .= "            <div class=\"modal-footer\">\n";
            $html .= "                <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Close</button>\n";
            $html .= "                <button type=\"button\" class=\"btn btn-primary\">Save changes</button>\n";
            $html .= "            </div>\n";
        }

        $html .= "        </div>\n";
        $html .= "    </div>\n";
        $html .= "</div>\n";

        return $html;
    }

    /**
     * Generate a controller file for the view.
     *
     * @param string $name The name of the view/controller
     * @return string The path to the generated controller
     */
    private function generateController(string $name): string
    {
        $controllerName = Str::studly($name) . 'Controller';
        $stubPath = $this->getStubPath('controller.stub');
        $stub = $this->files->get($stubPath);

        $controllerContent = str_replace(
            ['{{controller_name}}', '{{view_name}}'],
            [$controllerName, $name],
            $stub
        );

        $directory = config('swattech-ui.controller_path', app_path('Http/Controllers'));
        if (!$this->files->isDirectory($directory)) {
            $this->files->makeDirectory($directory, 0755, true);
        }

        $controllerPath = "{$directory}/{$controllerName}.php";
        $this->files->put($controllerPath, $controllerContent);

        // Generate route if needed
        $this->generateRoute($name, $controllerName);

        return $controllerPath;
    }

    /**
     * Generate a route for the controller.
     *
     * @param string $name The name of the view/route
     * @param string $controllerName The name of the controller
     * @return string|null The path to the modified route file or null if disabled
     */
    private function generateRoute(string $name, string $controllerName): ?string
    {
        // Check if route generation is enabled
        $routePath = config('swattech-ui.route_path');
        if (empty($routePath) || !$this->files->exists($routePath)) {
            return null;
        }

        $stubPath = $this->getStubPath('route.stub');
        $stub = $this->files->get($stubPath);

        $routeName = Str::slug($name);
        $routePath = Str::slug($name);

        $routeContent = str_replace(
            ['{{route_path}}', '{{controller_name}}', '{{route_name}}'],
            [$routePath, $controllerName, $routeName],
            $stub
        );

        // Append to routes file
        $this->files->append($routePath, "\n" . $routeContent . "\n");

        return $routePath;
    }

    /**
     * Get the path to a stub file.
     *
     * @param string $name The name of the stub file
     * @return string The path to the stub file
     */
    private function getStubPath(string $name): string
    {
        $customStubPath = resource_path("stubs/swattech-ui/{$name}");

        // Check if a custom stub exists
        if ($this->files->exists($customStubPath)) {
            return $customStubPath;
        }

        // Return the default package stub
        return __DIR__ . "/../../resources/stubs/{$name}";
    }
}
