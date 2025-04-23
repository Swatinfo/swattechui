<?php

declare(strict_types=1);

namespace SwatTech\UI\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class InstallSwatTechUICommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'swattech-ui:install
                            {--force : Overwrite existing files}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install the SwatTechUI package';

    /**
     * The filesystem instance.
     *
     * @var \Illuminate\Filesystem\Filesystem
     */
    private Filesystem $files;

    /**
     * Create a new command instance.
     *
     * @param \Illuminate\Filesystem\Filesystem $files
     */
    public function __construct(Filesystem $files)
    {
        parent::__construct();
        $this->files = $files;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->components->info('Installing SwatTechUI...');

        // Publish assets
        $this->components->task('Publishing assets', function () {
            $this->callSilently('vendor:publish', [
                '--tag' => 'swattech-ui-assets',
                '--force' => true,
            ]);
            return true;
        });

        // Publish configuration
        $this->components->task('Publishing configuration', function () {
            $this->callSilently('vendor:publish', [
                '--tag' => 'swattech-ui-config',
                '--force' => $this->option('force'),
            ]);
            return true;
        });

        // Publish views
        $this->components->task('Publishing views', function () {
            $this->callSilently('vendor:publish', [
                '--tag' => 'swattech-ui-views',
                '--force' => $this->option('force'),
            ]);
            return true;
        });

        // Create stubs directory and default stubs
        $this->components->task('Creating stub templates', function () {
            $stubsDirectory = resource_path('stubs/swattech-ui');

            if (!$this->files->isDirectory($stubsDirectory)) {
                $this->files->makeDirectory($stubsDirectory, 0755, true);
            }

            $this->createDefaultStubs($stubsDirectory);
            return true;
        });

        // Download Vuexy assets
        $this->components->task('Setting up Vuexy theme', function () {
            $this->setupVuexyTheme();
            return true;
        });

        $this->components->info('SwatTechUI has been installed successfully!');
        $this->components->info('You can access the builder at: /swattech-ui');

        return self::SUCCESS;
    }

    /**
     * Create default stub files if they don't exist.
     *
     * @param string $directory The stubs directory
     */
    private function createDefaultStubs(string $directory): void
    {
        $stubs = [
            'controller.stub' => $this->getDefaultControllerStub(),
            'view.stub' => $this->getDefaultViewStub(),
            'route.stub' => $this->getDefaultRouteStub(),
        ];

        foreach ($stubs as $name => $content) {
            $path = "{$directory}/{$name}";

            if (!$this->files->exists($path) || $this->option('force')) {
                $this->files->put($path, $content);
            }
        }
    }

    /**
     * Setup Vuexy theme assets.
     *
     * Note: In a real-world scenario, you would need to handle proper licensing
     * for the Vuexy theme. This is a simplified example.
     */
    private function setupVuexyTheme(): void
    {
        $assetsDirectory = public_path('vendor/swattech-ui');

        if (!$this->files->isDirectory($assetsDirectory)) {
            $this->files->makeDirectory($assetsDirectory, 0755, true);
        }

        // Create CSS directory
        $cssDirectory = "{$assetsDirectory}/css";
        if (!$this->files->isDirectory($cssDirectory)) {
            $this->files->makeDirectory($cssDirectory, 0755, true);
        }

        // Create JS directory
        $jsDirectory = "{$assetsDirectory}/js";
        if (!$this->files->isDirectory($jsDirectory)) {
            $this->files->makeDirectory($jsDirectory, 0755, true);
        }

        // Copy builder CSS from package to public directory
        $packageCssPath = __DIR__ . '/../../../resources/assets/css/builder.css';
        $publicCssPath = "{$cssDirectory}/builder.css";

        if ($this->files->exists($packageCssPath)) {
            $this->files->copy($packageCssPath, $publicCssPath);
        }

        // Copy builder JS from package to public directory
        $packageJsPath = __DIR__ . '/../../../resources/assets/js/builder.js';
        $publicJsPath = "{$jsDirectory}/builder.js";

        if ($this->files->exists($packageJsPath)) {
            $this->files->copy($packageJsPath, $publicJsPath);
        }

        // Add a note about Vuexy theme integration
        $this->components->warn('Note: This package integrates with the Vuexy theme, which requires a license.');
        $this->components->warn('Please ensure you have purchased a valid license for the Vuexy theme before using it in production.');
        $this->components->warn('Visit https://demos.pixinvent.com/vuexy-html-laravel-admin-template/demo-5/ for more information.');
    }

    /**
     * Get the default controller stub content.
     *
     * @return string
     */
    private function getDefaultControllerStub(): string
    {
        return <<<'EOT'
<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

final class {{controller_name}} extends Controller
{
    /**
     * Display the view.
     */
    public function index()
    {
        return view('{{view_name}}');
    }

    /**
     * Process the form submission.
     */
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            // Add validation rules here
        ]);

        // Process the request

        return redirect()->back()->with('success', 'Form submitted successfully!');
    }
}
EOT;
    }

    /**
     * Get the default view stub content.
     *
     * @return string
     */
    private function getDefaultViewStub(): string
    {
        return <<<'EOT'
@extends('layouts.app')

@section('title', '{{page_title}}')

@section('content')
<div class="container-fluid">
    <!-- Generated by SwatTechUI -->
    {{components}}
</div>
@endsection
EOT;
    }

    /**
     * Get the default route stub content.
     *
     * @return string
     */
    private function getDefaultRouteStub(): string
    {
        return <<<'EOT'
Route::get('/{{route_path}}', [\App\Http\Controllers\{{controller_name}}::class, 'index'])->name('{{route_name}}');
Route::post('/{{route_path}}', [\App\Http\Controllers\{{controller_name}}::class, 'store'])->name('{{route_name}}.store');
EOT;
    }
}
