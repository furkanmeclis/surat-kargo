<?php

namespace FurkanMeclis\SuratKargo\Data;

class CargoTrackingMethodResponse
{

    /**
     * @var string $CargoTrackingMethodResult
     */
    protected $CargoTrackingMethodResult = null;

    /**
     * @param string $CargoTrackingMethodResult
     */
    public function __construct($CargoTrackingMethodResult)
    {
      $this->CargoTrackingMethodResult = $CargoTrackingMethodResult;
    }

    /**
     * @return string
     */
    public function getCargoTrackingMethodResult()
    {
      return $this->CargoTrackingMethodResult;
    }

    /**
     * @param string $CargoTrackingMethodResult
     * @return \FurkanMeclis\SuratKargo\Data\CargoTrackingMethodResponse
     */
    public function setCargoTrackingMethodResult($CargoTrackingMethodResult)
    {
      $this->CargoTrackingMethodResult = $CargoTrackingMethodResult;
      return $this;
    }

}
