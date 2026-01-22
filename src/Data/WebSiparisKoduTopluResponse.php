<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKoduTopluResponse
{

    /**
     * @var WebSiparisKoduTopluResult $WebSiparisKoduTopluResult
     */
    protected $WebSiparisKoduTopluResult = null;

    /**
     * @param WebSiparisKoduTopluResult $WebSiparisKoduTopluResult
     */
    public function __construct($WebSiparisKoduTopluResult)
    {
      $this->WebSiparisKoduTopluResult = $WebSiparisKoduTopluResult;
    }

    /**
     * @return WebSiparisKoduTopluResult
     */
    public function getWebSiparisKoduTopluResult()
    {
      return $this->WebSiparisKoduTopluResult;
    }

    /**
     * @param WebSiparisKoduTopluResult $WebSiparisKoduTopluResult
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduTopluResponse
     */
    public function setWebSiparisKoduTopluResult($WebSiparisKoduTopluResult)
    {
      $this->WebSiparisKoduTopluResult = $WebSiparisKoduTopluResult;
      return $this;
    }

}
