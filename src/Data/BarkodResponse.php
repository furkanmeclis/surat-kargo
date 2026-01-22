<?php

namespace FurkanMeclis\SuratKargo\Data;

class BarkodResponse
{

    /**
     * @var BarkodResult $BarkodResult
     */
    protected $BarkodResult = null;

    /**
     * @param BarkodResult $BarkodResult
     */
    public function __construct($BarkodResult)
    {
      $this->BarkodResult = $BarkodResult;
    }

    /**
     * @return BarkodResult
     */
    public function getBarkodResult()
    {
      return $this->BarkodResult;
    }

    /**
     * @param BarkodResult $BarkodResult
     * @return \FurkanMeclis\SuratKargo\Data\BarkodResponse
     */
    public function setBarkodResult($BarkodResult)
    {
      $this->BarkodResult = $BarkodResult;
      return $this;
    }

}
