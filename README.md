# controllers-extra

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bytic/bytic-controllers.svg?style=flat-square)](https://packagist.org/packages/bytic/bytic-controllers)
[![Latest Stable Version](https://poser.pugx.org/bytic/bytic-controllers/v/stable)](https://packagist.org/packages/bytic/bytic-controllers)
[![Latest Unstable Version](https://poser.pugx.org/bytic/bytic-controllers/v/unstable)](https://packagist.org/packages/bytic/bytic-controllers)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)

[![Build Status](https://img.shields.io/travis/bytic/bytic-controllers/master.svg?style=flat-square)](https://travis-ci.org/bytic/framework)
[![Quality Score](https://img.shields.io/scrutinizer/g/bytic/bytic-controllers.svg?style=flat-square)](https://scrutinizer-ci.com/g/bytic/bytic-controllers)
[![StyleCI](https://styleci.io/repos/95359082/shield?branch=master)](https://styleci.io/repos/95359082)
[![Total Downloads](https://img.shields.io/packagist/dt/bytic/bytic-controllers.svg?style=flat-square)](https://packagist.org/packages/bytic/bytic-controllers)



#### Inspiration
* https://github.com/KnpLabs/ControllerBehavior
* https://github.com/mmoreram/ControllerExtraBundle

## Requests from other sites

`delete`, `activate`, `deactivate`, `duplicate`, `inplace`, `uploadFile`, `order` and the status changes
refuse requests that another site starts, with a 403. If you write such an action yourself, or replace one of
these, call `$this->denyCrossSiteRequest()` first (trait `BlocksCrossSiteRequests`).
