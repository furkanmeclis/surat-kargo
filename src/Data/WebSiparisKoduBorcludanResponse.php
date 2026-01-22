<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKoduBorcludanResponse
{

    /**
     * @var WebSiparisKoduBorcludanResult $WebSiparisKoduBorcludanResult
     */
    protected $WebSiparisKoduBorcludanResult = null;

    /**
     * @param WebSiparisKoduBorcludanResult $WebSiparisKoduBorcludanResult
     */
    public function __construct($WebSiparisKoduBorcludanResult)
    {
      $this->WebSiparisKoduBorcludanResult = $WebSiparisKoduBorcludanResult;
    }

    /**
     * @return WebSiparisKoduBorcludanResult
     */
    public function getWebSiparisKoduBorcludanResult()
    {
      return $this->WebSiparisKoduBorcludanResult;
    }

    /**
     * @param WebSiparisKoduBorcludanResult $WebSiparisKoduBorcludanResult
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduBorcludanResponse
     */
    public function setWebSiparisKoduBorcludanResult($WebSiparisKoduBorcludanResult)
    {
      $this->WebSiparisKoduBorcludanResult = $WebSiparisKoduBorcludanResult;
      return $this;
    }

}
