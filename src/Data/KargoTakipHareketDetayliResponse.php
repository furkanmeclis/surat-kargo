<?php

namespace FurkanMeclis\SuratKargo\Data;

class KargoTakipHareketDetayliResponse
{

    /**
     * @var string $KargoTakipHareketDetayliResult
     */
    protected $KargoTakipHareketDetayliResult = null;

    /**
     * @param string $KargoTakipHareketDetayliResult
     */
    public function __construct($KargoTakipHareketDetayliResult)
    {
      $this->KargoTakipHareketDetayliResult = $KargoTakipHareketDetayliResult;
    }

    /**
     * @return string
     */
    public function getKargoTakipHareketDetayliResult()
    {
      return $this->KargoTakipHareketDetayliResult;
    }

    /**
     * @param string $KargoTakipHareketDetayliResult
     * @return \FurkanMeclis\SuratKargo\Data\KargoTakipHareketDetayliResponse
     */
    public function setKargoTakipHareketDetayliResult($KargoTakipHareketDetayliResult)
    {
      $this->KargoTakipHareketDetayliResult = $KargoTakipHareketDetayliResult;
      return $this;
    }

}
