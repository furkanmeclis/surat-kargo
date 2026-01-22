<?php

namespace FurkanMeclis\SuratKargo\Data;

class KargoBarkoduSiparisResponse
{

    /**
     * @var KargoBarkod $KargoBarkoduSiparisResult
     */
    protected $KargoBarkoduSiparisResult = null;

    /**
     * @param KargoBarkod $KargoBarkoduSiparisResult
     */
    public function __construct($KargoBarkoduSiparisResult)
    {
      $this->KargoBarkoduSiparisResult = $KargoBarkoduSiparisResult;
    }

    /**
     * @return KargoBarkod
     */
    public function getKargoBarkoduSiparisResult()
    {
      return $this->KargoBarkoduSiparisResult;
    }

    /**
     * @param KargoBarkod $KargoBarkoduSiparisResult
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkoduSiparisResponse
     */
    public function setKargoBarkoduSiparisResult($KargoBarkoduSiparisResult)
    {
      $this->KargoBarkoduSiparisResult = $KargoBarkoduSiparisResult;
      return $this;
    }

}
