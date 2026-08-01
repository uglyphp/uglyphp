<?php

declare(strict_types=1);

it('scaffolds the AppDesign class', function (): void {
    $path = app_path('Design/AppDesign.php');
    @unlink($path);
    @rmdir(dirname($path));

    $this->artisan('ugly:install')->assertSuccessful();

    expect(file_exists($path))->toBeTrue();

    $contents = (string) file_get_contents($path);
    expect($contents)
        ->toContain('extends DesignSystem')
        ->toContain('class AppDesign');

    @unlink($path);
    @rmdir(dirname($path));
});

it('scaffolds an example controller and view with --example', function (): void {
    $controller = app_path('Http/Controllers/HomeController.php');
    $view = resource_path('views/home.blade.php');
    @unlink($controller);
    @unlink($view);

    $this->artisan('ugly:install', ['--example' => true])->assertSuccessful();

    expect(file_exists($controller))->toBeTrue()
        ->and(file_exists($view))->toBeTrue();
    expect((string) file_get_contents($view))->toContain('@ugly(');

    @unlink($controller);
    @unlink($view);
    @unlink(app_path('Design/AppDesign.php'));
    @rmdir(app_path('Design'));
});

it('does not overwrite an existing file without --force', function (): void {
    $path = app_path('Design/AppDesign.php');

    if (! is_dir(dirname($path))) {
        mkdir(dirname($path), 0777, true);
    }
    file_put_contents($path, '<?php // mine');

    $this->artisan('ugly:install')->assertSuccessful();

    // Untouched.
    expect((string) file_get_contents($path))->toBe('<?php // mine');

    // --force replaces it.
    $this->artisan('ugly:install', ['--force' => true])->assertSuccessful();
    expect((string) file_get_contents($path))->toContain('class AppDesign');

    @unlink($path);
    @rmdir(dirname($path));
});
