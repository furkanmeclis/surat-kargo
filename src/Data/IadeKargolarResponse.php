<?php

namespace FurkanMeclis\SuratKargo\Data;

class IadeKargolarResponse
{

    /**
     * @var IadeKargolarResult $IadeKargolarResult
     */
    protected $IadeKargolarResult = null;

    /**
     * @param IadeKargolarResult $IadeKargolarResult
     */
    public function __construct($IadeKargolarResult)
    {
      $this->IadeKargolarResult = $IadeKargolarResult;
    }

    /**
     * @return IadeKargolarResult
     */
    public function getIadeKargolarResult()
    {
      return $this->IadeKargolarResult;
    }

    /**
     * @param IadeKargolarResult $IadeKargolarResult
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolarResponse
     */
    public function setIadeKargolarResult($IadeKargolarResult)
    {
      $this->IadeKargolarResult = $IadeKargolarResult;
      return $this;
    }

}
