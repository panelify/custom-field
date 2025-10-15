<?php

namespace Panelify\CustomField;

use Illuminate\Support\Facades\Blade;
use Panelify\CustomField\View\Components\Checkbox;
use Panelify\CustomField\View\Components\Date;
use Panelify\CustomField\View\Components\Datetime;
use Panelify\CustomField\View\Components\ErrorForm;
use Panelify\CustomField\View\Components\ErrorJs;
use Panelify\CustomField\View\Components\Number;
use Panelify\CustomField\View\Components\Text;
use JobMetric\PackageCore\Exceptions\AssetFolderNotFoundException;
use JobMetric\PackageCore\Exceptions\ViewFolderNotFoundException;
use JobMetric\PackageCore\PackageCore;
use JobMetric\PackageCore\PackageCoreServiceProvider;

class PanelifyCustomFieldServiceProvider extends PackageCoreServiceProvider
{
    /**
     * @throws ViewFolderNotFoundException
     * @throws AssetFolderNotFoundException
     */
    public function configuration(PackageCore $package): void
    {
        $package->name('panelify-custom-field')
            ->hasAsset()
            ->hasTranslation()
            ->hasView();
    }

    /**
     * After Boot Package
     *
     * @return void
     */
    public function afterBootPackage(): void
    {
        // add alias for components
        Blade::component(Text::class, 'text-field');
        Blade::component(Number::class, 'number-field');
        Blade::component(Date::class, 'date-field');
        Blade::component(Datetime::class, 'datetime-field');
        Blade::component('custom-field::components.checkbox_radio_parent_inline', 'checkbox-radio-parent-inline');
        Blade::component(Checkbox::class, 'checkbox-field');
        Blade::component(ErrorJs::class, 'error-js');
        Blade::component(ErrorForm::class, 'error-form');
    }
}
