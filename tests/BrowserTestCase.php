<?php

namespace Ysfkaya\FilamentPhoneInput\Tests;

use Illuminate\Support\Facades\Artisan;
use Laravel\Dusk\Browser;
use Livewire\Features\SupportTesting\DuskBrowserMacros;
use Orchestra\Testbench\Dusk\TestCase as Orchestra;
use Ysfkaya\FilamentPhoneInput\Tests\Fixtures\FilamentPhoneInputPanelProvider;
use Ysfkaya\FilamentPhoneInput\Tests\Fixtures\FilamentPhoneInputUser;

class BrowserTestCase extends Orchestra
{
    use TestSuite{
        TestSuite::getEnvironmentSetUp as getTestSuiteEnvironmentSetUp;
    }

    protected ?string $resource = null;

    protected function setUp(): void
    {
        $this->afterApplicationCreated(function () {
            $this->makeACleanSlate();
        });

        $this->beforeApplicationDestroyed(function () {
            $this->makeACleanSlate();
        });

        parent::setUp();

        Browser::mixin(new DuskBrowserMacros);

        $this->stashServingApplicationHook();

        $this->artisan('filament:assets');
        $this->artisan('vendor:publish', ['--tag' => 'filament-phone-input-assets', '--force' => true]);
    }

    public function createApplication()
    {
        if ($this->resource) {
            FilamentPhoneInputPanelProvider::resourceClass($this->resource);
        }

        return parent::createApplication();
    }

    /**
     * Testbench Dusk unserializes the stashed serving hook on every request,
     * even when none is set. On PHP 8.6 unserializing that empty value raises
     * a warning, which Laravel turns into a 500 for every page.
     */
    protected function stashServingApplicationHook(): void
    {
        $this->beforeServingApplication(static function (): void {});
    }

    public function makeACleanSlate()
    {
        Artisan::call('view:clear');
    }

    public function phoneTest(callable $visitCallback)
    {
        return $this->browse(function (Browser $browser) use ($visitCallback) {
            $visitCallback(
                $browser
                    ->login()
                    ->visit($this->resource::getUrl('create', isAbsolute: false))
            );
        });
    }

    protected function user()
    {
        return FilamentPhoneInputUser::create([
            'name' => 'Test User',
            'email' => fake()->unique()->safeEmail(),
            'password' => bcrypt('password'),
        ]);
    }

    protected function getEnvironmentSetUp($app)
    {
        $this->getTestSuiteEnvironmentSetUp($app);

        $app['config']->set('view.paths', [
            ...$app['config']->get('view.paths'),
            __DIR__ . '/Browser/views',
        ]);

        $app['config']->set('livewire.component_namespaces.layouts', __DIR__ . '/Browser/views/layouts');
        $app['config']->set('livewire.component_namespaces.pages', __DIR__ . '/Browser/views/pages');

        $app['config']->set('app.debug', true);
        $app['config']->set('database.connections.sqlite.database', database_path('database.sqlite'));
    }
}
