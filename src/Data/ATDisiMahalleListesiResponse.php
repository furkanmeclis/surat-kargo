<?php

namespace FurkanMeclis\SuratKargo\Data;

class ATDisiMahalleListesiResponse
{

    /**
     * @var ATDisiMahalleListesiResult $ATDisiMahalleListesiResult
     */
    protected $ATDisiMahalleListesiResult = null;

    /**
     * @param ATDisiMahalleListesiResult $ATDisiMahalleListesiResult
     */
    public function __construct($ATDisiMahalleListesiResult)
    {
      $this->ATDisiMahalleListesiResult = $ATDisiMahalleListesiResult;
    }

    /**
     * @return ATDisiMahalleListesiResult
     */
    public function getATDisiMahalleListesiResult()
    {
      return $this->ATDisiMahalleListesiResult;
    }

    /**
     * @param ATDisiMahalleListesiResult $ATDisiMahalleListesiResult
     * @return \FurkanMeclis\SuratKargo\Data\ATDisiMahalleListesiResponse
     */
    public function setATDisiMahalleListesiResult($ATDisiMahalleListesiResult)
    {
      $this->ATDisiMahalleListesiResult = $ATDisiMahalleListesiResult;
      return $this;
    }

}
