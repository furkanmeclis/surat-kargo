<?php

namespace FurkanMeclis\SuratKargo\Data;

class IvrKargomNeredeResponse
{

    /**
     * @var IvrKargomNeredeResult $IvrKargomNeredeResult
     */
    protected $IvrKargomNeredeResult = null;

    /**
     * @param IvrKargomNeredeResult $IvrKargomNeredeResult
     */
    public function __construct($IvrKargomNeredeResult)
    {
      $this->IvrKargomNeredeResult = $IvrKargomNeredeResult;
    }

    /**
     * @return IvrKargomNeredeResult
     */
    public function getIvrKargomNeredeResult()
    {
      return $this->IvrKargomNeredeResult;
    }

    /**
     * @param IvrKargomNeredeResult $IvrKargomNeredeResult
     * @return \FurkanMeclis\SuratKargo\Data\IvrKargomNeredeResponse
     */
    public function setIvrKargomNeredeResult($IvrKargomNeredeResult)
    {
      $this->IvrKargomNeredeResult = $IvrKargomNeredeResult;
      return $this;
    }

}
