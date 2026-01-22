<?php

namespace FurkanMeclis\SuratKargo\Data;

class KargoTakipHareketDetayiResponse
{

    /**
     * @var string $KargoTakipHareketDetayiResult
     */
    protected $KargoTakipHareketDetayiResult = null;

    /**
     * @param string $KargoTakipHareketDetayiResult
     */
    public function __construct($KargoTakipHareketDetayiResult)
    {
      $this->KargoTakipHareketDetayiResult = $KargoTakipHareketDetayiResult;
    }

    /**
     * @return string
     */
    public function getKargoTakipHareketDetayiResult()
    {
      return $this->KargoTakipHareketDetayiResult;
    }

    /**
     * @param string $KargoTakipHareketDetayiResult
     * @return \FurkanMeclis\SuratKargo\Data\KargoTakipHareketDetayiResponse
     */
    public function setKargoTakipHareketDetayiResult($KargoTakipHareketDetayiResult)
    {
      $this->KargoTakipHareketDetayiResult = $KargoTakipHareketDetayiResult;
      return $this;
    }

}
