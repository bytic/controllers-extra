<?php

namespace ByTIC\Controllers\Behaviors;

use Nip\Controllers\Attributes\NotAnAction;
use Nip\Records\AbstractModels\Record;
use Nip\Records\AbstractModels\RecordManager;

/**
 * Class HasStatus
 * @package ByTIC\Controllers\Behaviors
 *
 * @method Record|RecordTrait getModelFromRequest
 * @method RecordManager|RecordsTrait getModelManager
 */
trait HasStatus
{
    use HasSmartProperty;

    #[NotAnAction]
    public function initViewStatuses()
    {
        $this->initViewProperty('status');
    }

    public function changeStatus()
    {
        $this->doChangeSmartProperty('status');
    }
}
