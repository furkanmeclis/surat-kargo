<?php

namespace FurkanMeclis\SuratKargo\Data;

class IadeKargolarTopluAlimResponse
{

    /**
     * @var IadeKargolarTopluAlimResult $IadeKargolarTopluAlimResult
     */
    protected $IadeKargolarTopluAlimResult = null;

    /**
     * @param IadeKargolarTopluAlimResult $IadeKargolarTopluAlimResult
     */
    public function __construct($IadeKargolarTopluAlimResult)
    {
      $this->IadeKargolarTopluAlimResult = $IadeKargolarTopluAlimResult;
    }

    /**
     * @return IadeKargolarTopluAlimResult
     */
    public function getIadeKargolarTopluAlimResult()
    {
      return $this->IadeKargolarTopluAlimResult;
    }

    /**
     * @param IadeKargolarTopluAlimResult $IadeKargolarTopluAlimResult
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolarTopluAlimResponse
     */
    public function setIadeKargolarTopluAlimResult($IadeKargolarTopluAlimResult)
    {
      $this->IadeKargolarTopluAlimResult = $IadeKargolarTopluAlimResult;
      return $this;
    }

}
