<?php

namespace FurkanMeclis\SuratKargo\Data;

class KargoBarkoduSiparisGuncelleResponse
{

    /**
     * @var KargoBarkod $KargoBarkoduSiparisGuncelleResult
     */
    protected $KargoBarkoduSiparisGuncelleResult = null;

    /**
     * @param KargoBarkod $KargoBarkoduSiparisGuncelleResult
     */
    public function __construct($KargoBarkoduSiparisGuncelleResult)
    {
      $this->KargoBarkoduSiparisGuncelleResult = $KargoBarkoduSiparisGuncelleResult;
    }

    /**
     * @return KargoBarkod
     */
    public function getKargoBarkoduSiparisGuncelleResult()
    {
      return $this->KargoBarkoduSiparisGuncelleResult;
    }

    /**
     * @param KargoBarkod $KargoBarkoduSiparisGuncelleResult
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkoduSiparisGuncelleResponse
     */
    public function setKargoBarkoduSiparisGuncelleResult($KargoBarkoduSiparisGuncelleResult)
    {
      $this->KargoBarkoduSiparisGuncelleResult = $KargoBarkoduSiparisGuncelleResult;
      return $this;
    }

}
