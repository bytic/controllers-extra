<?php

namespace ByTIC\Controllers\Behaviors;

//use ByTIC\Controllers\AbstractControllerTrait;
use Nip\Controllers\Attributes\NotAnAction;
use Nip_Record_Paginator as RecordPaginator;

/**
 * Class HasRecordPaginator
 *
 * @package ByTIC\Controllers\Behaviors
 */
trait HasRecordPaginator
{
    //    use AbstractControllerTrait;

    /**
     * Record Paginator Object
     *
     * @var null|RecordPaginator
     */
    protected $paginator = null;

    /**
     * Get Record Paginator Object
     *
     * @return RecordPaginator
     */
    #[NotAnAction]
    public function getRecordPaginator()
    {
        if ($this->paginator === null) {
            $this->initRecordPaginator();
        }

        return $this->paginator;
    }

    /**
     * Init Record Paginator Object
     *
     * @return void
     */
    #[NotAnAction]
    public function initRecordPaginator()
    {
        $this->setRecordPaginator($this->newRecordPaginator());
        $this->prepareRecordPaginator();
    }

    /**
     * Set the Record Paginator
     *
     * @param RecordPaginator $paginator Record Paginator Object
     *
     * @return \ByTIC\Common\Controllers\Traits\HasRecordPaginator
     */
    #[NotAnAction]
    public function setRecordPaginator($paginator)
    {
        $this->paginator = $paginator;

        return $this;
    }

    /**
     * Generates a new instance of Record Paginator
     *
     * @return RecordPaginator
     */
    #[NotAnAction]
    public function newRecordPaginator()
    {
        return new \Nip_Record_Paginator();
    }

    /**
     * Prepare Record Paginator Object
     *
     * @return void
     */
    #[NotAnAction]
    public function prepareRecordPaginator()
    {
        $page = $this->getRequest()->get('page', 1);
        $this->getRecordPaginator()->setPage(intval($page));
        $this->getRecordPaginator()->setItemsPerPage(50);
    }
}
