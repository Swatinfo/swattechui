# SwatTechUI

A Laravel package for drag-and-drop UI creation with Vuexy theme integration. SwatTechUI allows you to visually design web interfaces and generates the corresponding Blade view files and controllers without storing anything in the database.

## Features

- **Drag and Drop Interface Builder**: Create UI layouts visually by dragging components onto a canvas
- **Vuexy Theme Integration**: Pre-styled components based on the Vuexy Bootstrap 5 theme
- **Code Generation**: Automatically generates Blade files and optional controllers
- **Component Properties**: Customize component properties through an intuitive UI
- **No Database Dependency**: All generated files are stored in your Laravel project, not in a database

## Requirements

- PHP 8.2+
- Laravel 12.0+
- Bootstrap 5

## Installation

### Step 1: Install via Composer

```bash
composer require swattech/ui
```

### Step 2: Run the Installation Command

```bash
php artisan swattech-ui:install
```

This command will:
- Publish the required assets, configuration, and views
- Create the necessary stub files
- Set up routes and controllers

### Step 3: Configure Access (Optional)

By default, the UI builder is accessible only to authenticated users. You can modify the access control settings in the `config/swattech-ui.php` file:

```php
'auth' => [
    'enabled' => true,
    'middleware' => ['web', 'auth'],
    'restricted_to' => ['admin', 'developer'],
],
```

## Basic Usage

### Accessing the Builder

Once installed, you can access the UI builder at `/swattech-ui`. This interface allows you to:

1. Drag and drop components from the palette to the canvas
2. Configure component properties
3. Arrange components in a layout
4. Generate Blade views and controllers

### Creating a Layout

1. **Add Components**: Drag components from the left sidebar to the canvas
2. **Configure Properties**: Select a component and edit its properties in the right sidebar
3. **Arrange Layout**: Organize components using rows and columns
4. **Generate Files**: Enter a name for your view and click "Generate"

## Available Components

SwatTechUI includes the following Bootstrap 5 components:

| Component | Description |
|-----------|-------------|
| Row | Container with Bootstrap grid system |
| Card | Content container with header, body, and footer |
| Form | Input form with configurable fields and submission |
| Input | Text input field with various types |
| Select | Dropdown selection field |
| Textarea | Multi-line text input |
| Button | Action button with various styles |
| Table | Data table with configurable columns |
| Chart | Data visualization component |
| Alert | Notification message |
| Modal | Dialog box for interactions |

## Vuexy Theme Integration

The package integrates with the [Vuexy theme](https://demos.pixinvent.com/vuexy-html-laravel-admin-template/demo-5/) from Bootstrap 5, providing:

- Modern and responsive UI components
- Consistent styling and themes
- Mobile-friendly layouts
- Dark mode support

**Note**: The Vuexy theme requires a license for production use. Please ensure you have purchased a valid license before using it in a production environment.

## Configuration

The package can be configured via the `config/swattech-ui.php` file:

```php
return [
    // View path for generated files
    'view_path' => resource_path('views'),
    
    // Controller path for generated controllers
    'controller_path' => app_path('Http/Controllers'),
    
    // Route path for appending generated routes
    'route_path' => base_path('routes/web.php'),
    
    // Theme settings
    'theme' => [
        'layout' => 'vertical', // vertical or horizontal
        'theme' => 'light', // light, dark, semi-dark, bordered
        'skin' => 'default', // default, bordered, semi-dark
        'menu' => 'collapsed', // expanded or collapsed
        'style' => 'vuexy', // vuexy or custom
    ],
    
    // Access control
    'auth' => [
        'enabled' => true,
        'middleware' => ['web', 'auth'],
        'restricted_to' => ['admin', 'developer'],
    ],
    
    // Component settings
    'components' => [
        'enabled' => [
            'row', 'card', 'form', 'input', 'select', 'textarea', 
            'button', 'table', 'chart', 'alert', 'modal'
        ],
        // Default properties for components
        'defaults' => [
            'card' => [
                'header' => true,
                'footer' => false,
            ],
            'form' => [
                'method' => 'POST',
                'csrf' => true,
            ],
        ],
    ],
];
```

## Customizing Generated Code

### Stub Templates

SwatTechUI uses stub templates to generate files. You can customize these templates by modifying the files in the `resources/stubs/swattech-ui` directory:

- `controller.stub`: Template for controller files
- `view.stub`: Template for Blade view files
- `route.stub`: Template for route definitions

### Publishing Resources

You can publish the package resources to customize them:

```bash
# Publish everything
php artisan vendor:publish --tag=swattech-ui

# Publish only configuration
php artisan vendor:publish --tag=swattech-ui-config

# Publish only views
php artisan vendor:publish --tag=swattech-ui-views

# Publish only assets
php artisan vendor:publish --tag=swattech-ui-assets

# Publish only stubs
php artisan vendor:publish --tag=swattech-ui-stubs
```

## Advanced Usage

### Adding Custom Components

You can add custom components by:

1. Extending the ComponentGeneratorService with your own component generation methods
2. Adding component types to the configuration
3. Implementing the corresponding UI elements in the builder interface

Example of adding a custom component:

```php
// In a service provider
$this->app->extend(\SwatTech-UI\Services\ComponentGeneratorService::class, function ($service, $app) {
    return new \App\Services\ExtendedComponentGeneratorService($app['files']);
});
```

### Implementing Custom Themes

While SwatTechUI ships with the Vuexy theme, you can implement custom themes by:

1. Creating custom CSS files in the `resources/assets/css` directory
2. Modifying the generated Blade templates to use your custom styles
3. Updating the layout files to include your CSS assets

## Troubleshooting

### Common Issues

1. **Assets Not Loading**: Run `php artisan vendor:publish --tag=swattech-ui-assets --force` to publish assets
2. **Permission Errors**: Ensure your web server has write permissions to the view and controller directories
3. **JavaScript Errors**: Check the browser console for any JavaScript errors in the builder interface

## License

SwatTechUI is open-source software licensed under the MIT license.
