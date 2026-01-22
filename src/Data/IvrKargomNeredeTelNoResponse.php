<?php

namespace FurkanMeclis\SuratKargo\Data;

class IvrKargomNeredeTelNoResponse
{

    /**
     * @var IvrKargomNeredeTelNoResult $IvrKargomNeredeTelNoResult
     */
    protected $IvrKargomNeredeTelNoResult = null;

    /**
     * @param IvrKargomNeredeTelNoResult $IvrKargomNeredeTelNoResult
     */
    public function __construct($IvrKargomNeredeTelNoResult)
    {
      $this->IvrKargomNeredeTelNoResult = $IvrKargomNeredeTelNoResult;
    }

    /**
     * @return IvrKargomNeredeTelNoResult
     */
    public function getIvrKargomNeredeTelNoResult()
    {
      return $this->IvrKargomNeredeTelNoResult;
    }

    /**
     * @param IvrKargomNeredeTelNoResult $IvrKargomNeredeTelNoResult
     * @return \FurkanMeclis\SuratKargo\Data\IvrKargomNeredeTelNoResponse
     */
    public function setIvrKargomNeredeTelNoResult($IvrKargomNeredeTelNoResult)
    {
      $this->IvrKargomNeredeTelNoResult = $IvrKargomNeredeTelNoResult;
      return $this;
    }

}
