<?php

namespace FurkanMeclis\SuratKargo\Data;

class GetEFaturaCariUyeleriListResponse
{

    /**
     * @var string $GetEFaturaCariUyeleriListResult
     */
    protected $GetEFaturaCariUyeleriListResult = null;

    /**
     * @param string $GetEFaturaCariUyeleriListResult
     */
    public function __construct($GetEFaturaCariUyeleriListResult)
    {
      $this->GetEFaturaCariUyeleriListResult = $GetEFaturaCariUyeleriListResult;
    }

    /**
     * @return string
     */
    public function getGetEFaturaCariUyeleriListResult()
    {
      return $this->GetEFaturaCariUyeleriListResult;
    }

    /**
     * @param string $GetEFaturaCariUyeleriListResult
     * @return \FurkanMeclis\SuratKargo\Data\GetEFaturaCariUyeleriListResponse
     */
    public function setGetEFaturaCariUyeleriListResult($GetEFaturaCariUyeleriListResult)
    {
      $this->GetEFaturaCariUyeleriListResult = $GetEFaturaCariUyeleriListResult;
      return $this;
    }

}
