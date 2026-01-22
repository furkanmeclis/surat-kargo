<?php

namespace FurkanMeclis\SuratKargo\Data;

class IadeKargolarTopluResponse
{

    /**
     * @var IadeKargolarTopluResult $IadeKargolarTopluResult
     */
    protected $IadeKargolarTopluResult = null;

    /**
     * @param IadeKargolarTopluResult $IadeKargolarTopluResult
     */
    public function __construct($IadeKargolarTopluResult)
    {
      $this->IadeKargolarTopluResult = $IadeKargolarTopluResult;
    }

    /**
     * @return IadeKargolarTopluResult
     */
    public function getIadeKargolarTopluResult()
    {
      return $this->IadeKargolarTopluResult;
    }

    /**
     * @param IadeKargolarTopluResult $IadeKargolarTopluResult
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolarTopluResponse
     */
    public function setIadeKargolarTopluResult($IadeKargolarTopluResult)
    {
      $this->IadeKargolarTopluResult = $IadeKargolarTopluResult;
      return $this;
    }

}
