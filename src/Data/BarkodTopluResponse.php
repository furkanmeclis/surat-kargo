<?php

namespace FurkanMeclis\SuratKargo\Data;

class BarkodTopluResponse
{

    /**
     * @var BarkodTopluResult $BarkodTopluResult
     */
    protected $BarkodTopluResult = null;

    /**
     * @param BarkodTopluResult $BarkodTopluResult
     */
    public function __construct($BarkodTopluResult)
    {
      $this->BarkodTopluResult = $BarkodTopluResult;
    }

    /**
     * @return BarkodTopluResult
     */
    public function getBarkodTopluResult()
    {
      return $this->BarkodTopluResult;
    }

    /**
     * @param BarkodTopluResult $BarkodTopluResult
     * @return \FurkanMeclis\SuratKargo\Data\BarkodTopluResponse
     */
    public function setBarkodTopluResult($BarkodTopluResult)
    {
      $this->BarkodTopluResult = $BarkodTopluResult;
      return $this;
    }

}
