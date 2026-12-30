<?php

namespace ByTIC\Controllers\Behaviors;

use Nip\Cache\Manager as CacheManager;
use Nip\Controllers\Attributes\NotAnAction;

trait HasCacheManager
{
    /**
     * @var CacheManager
     */
    protected $_cacheManager = null;

    /**
     * @return CacheManager
     */
    #[NotAnAction]
    public function getCacheManager()
    {
        if ($this->_cacheManager == null) {
            $this->initCacheManager();
        }
        return $this->_cacheManager;
    }

    /**
     * @return CacheManager
     */
    protected function initCacheManager()
    {
        $this->_cacheManager = $this->newCacheManager();
        return $this;
    }


    /**
     * @return CacheManager
     */
    protected function newCacheManager()
    {
        return new CacheManager();
    }
}
