<?php

namespace FurkanMeclis\SuratKargo\Data;

class KargoBarkoduResponse
{

    /**
     * @var KargoBarkod $KargoBarkoduResult
     */
    protected $KargoBarkoduResult = null;

    /**
     * @param KargoBarkod $KargoBarkoduResult
     */
    public function __construct($KargoBarkoduResult)
    {
      $this->KargoBarkoduResult = $KargoBarkoduResult;
    }

    /**
     * @return KargoBarkod
     */
    public function getKargoBarkoduResult()
    {
      return $this->KargoBarkoduResult;
    }

    /**
     * @param KargoBarkod $KargoBarkoduResult
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkoduResponse
     */
    public function setKargoBarkoduResult($KargoBarkoduResult)
    {
      $this->KargoBarkoduResult = $KargoBarkoduResult;
      return $this;
    }

}
