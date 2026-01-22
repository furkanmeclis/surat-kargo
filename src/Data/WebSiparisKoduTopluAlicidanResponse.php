<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKoduTopluAlicidanResponse
{

    /**
     * @var WebSiparisKoduTopluAlicidanResult $WebSiparisKoduTopluAlicidanResult
     */
    protected $WebSiparisKoduTopluAlicidanResult = null;

    /**
     * @param WebSiparisKoduTopluAlicidanResult $WebSiparisKoduTopluAlicidanResult
     */
    public function __construct($WebSiparisKoduTopluAlicidanResult)
    {
      $this->WebSiparisKoduTopluAlicidanResult = $WebSiparisKoduTopluAlicidanResult;
    }

    /**
     * @return WebSiparisKoduTopluAlicidanResult
     */
    public function getWebSiparisKoduTopluAlicidanResult()
    {
      return $this->WebSiparisKoduTopluAlicidanResult;
    }

    /**
     * @param WebSiparisKoduTopluAlicidanResult $WebSiparisKoduTopluAlicidanResult
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduTopluAlicidanResponse
     */
    public function setWebSiparisKoduTopluAlicidanResult($WebSiparisKoduTopluAlicidanResult)
    {
      $this->WebSiparisKoduTopluAlicidanResult = $WebSiparisKoduTopluAlicidanResult;
      return $this;
    }

}
