<?php

namespace Panelify\CustomField;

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
}
