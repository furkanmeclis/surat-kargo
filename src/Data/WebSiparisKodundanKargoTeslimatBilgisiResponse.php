<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKodundanKargoTeslimatBilgisiResponse
{

    /**
     * @var TeslimatBilgisiSonuc $WebSiparisKodundanKargoTeslimatBilgisiResult
     */
    protected $WebSiparisKodundanKargoTeslimatBilgisiResult = null;

    /**
     * @param TeslimatBilgisiSonuc $WebSiparisKodundanKargoTeslimatBilgisiResult
     */
    public function __construct($WebSiparisKodundanKargoTeslimatBilgisiResult)
    {
      $this->WebSiparisKodundanKargoTeslimatBilgisiResult = $WebSiparisKodundanKargoTeslimatBilgisiResult;
    }

    /**
     * @return TeslimatBilgisiSonuc
     */
    public function getWebSiparisKodundanKargoTeslimatBilgisiResult()
    {
      return $this->WebSiparisKodundanKargoTeslimatBilgisiResult;
    }

    /**
     * @param TeslimatBilgisiSonuc $WebSiparisKodundanKargoTeslimatBilgisiResult
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKodundanKargoTeslimatBilgisiResponse
     */
    public function setWebSiparisKodundanKargoTeslimatBilgisiResult($WebSiparisKodundanKargoTeslimatBilgisiResult)
    {
      $this->WebSiparisKodundanKargoTeslimatBilgisiResult = $WebSiparisKodundanKargoTeslimatBilgisiResult;
      return $this;
    }

}
