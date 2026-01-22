<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKoduResponse
{

    /**
     * @var WebSiparisKoduResult $WebSiparisKoduResult
     */
    protected $WebSiparisKoduResult = null;

    /**
     * @param WebSiparisKoduResult $WebSiparisKoduResult
     */
    public function __construct($WebSiparisKoduResult)
    {
      $this->WebSiparisKoduResult = $WebSiparisKoduResult;
    }

    /**
     * @return WebSiparisKoduResult
     */
    public function getWebSiparisKoduResult()
    {
      return $this->WebSiparisKoduResult;
    }

    /**
     * @param WebSiparisKoduResult $WebSiparisKoduResult
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduResponse
     */
    public function setWebSiparisKoduResult($WebSiparisKoduResult)
    {
      $this->WebSiparisKoduResult = $WebSiparisKoduResult;
      return $this;
    }

}
