<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKoduAlicidanResponse
{

    /**
     * @var WebSiparisKoduAlicidanResult $WebSiparisKoduAlicidanResult
     */
    protected $WebSiparisKoduAlicidanResult = null;

    /**
     * @param WebSiparisKoduAlicidanResult $WebSiparisKoduAlicidanResult
     */
    public function __construct($WebSiparisKoduAlicidanResult)
    {
      $this->WebSiparisKoduAlicidanResult = $WebSiparisKoduAlicidanResult;
    }

    /**
     * @return WebSiparisKoduAlicidanResult
     */
    public function getWebSiparisKoduAlicidanResult()
    {
      return $this->WebSiparisKoduAlicidanResult;
    }

    /**
     * @param WebSiparisKoduAlicidanResult $WebSiparisKoduAlicidanResult
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduAlicidanResponse
     */
    public function setWebSiparisKoduAlicidanResult($WebSiparisKoduAlicidanResult)
    {
      $this->WebSiparisKoduAlicidanResult = $WebSiparisKoduAlicidanResult;
      return $this;
    }

}
