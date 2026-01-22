<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKoduTopluBorcludanResponse
{

    /**
     * @var WebSiparisKoduTopluBorcludanResult $WebSiparisKoduTopluBorcludanResult
     */
    protected $WebSiparisKoduTopluBorcludanResult = null;

    /**
     * @param WebSiparisKoduTopluBorcludanResult $WebSiparisKoduTopluBorcludanResult
     */
    public function __construct($WebSiparisKoduTopluBorcludanResult)
    {
      $this->WebSiparisKoduTopluBorcludanResult = $WebSiparisKoduTopluBorcludanResult;
    }

    /**
     * @return WebSiparisKoduTopluBorcludanResult
     */
    public function getWebSiparisKoduTopluBorcludanResult()
    {
      return $this->WebSiparisKoduTopluBorcludanResult;
    }

    /**
     * @param WebSiparisKoduTopluBorcludanResult $WebSiparisKoduTopluBorcludanResult
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduTopluBorcludanResponse
     */
    public function setWebSiparisKoduTopluBorcludanResult($WebSiparisKoduTopluBorcludanResult)
    {
      $this->WebSiparisKoduTopluBorcludanResult = $WebSiparisKoduTopluBorcludanResult;
      return $this;
    }

}
