<?php

namespace FurkanMeclis\SuratKargo\Data;

class EvrakBazliKargoTakipHareketDetayiResponse
{

    /**
     * @var string $EvrakBazliKargoTakipHareketDetayiResult
     */
    protected $EvrakBazliKargoTakipHareketDetayiResult = null;

    /**
     * @param string $EvrakBazliKargoTakipHareketDetayiResult
     */
    public function __construct($EvrakBazliKargoTakipHareketDetayiResult)
    {
      $this->EvrakBazliKargoTakipHareketDetayiResult = $EvrakBazliKargoTakipHareketDetayiResult;
    }

    /**
     * @return string
     */
    public function getEvrakBazliKargoTakipHareketDetayiResult()
    {
      return $this->EvrakBazliKargoTakipHareketDetayiResult;
    }

    /**
     * @param string $EvrakBazliKargoTakipHareketDetayiResult
     * @return \FurkanMeclis\SuratKargo\Data\EvrakBazliKargoTakipHareketDetayiResponse
     */
    public function setEvrakBazliKargoTakipHareketDetayiResult($EvrakBazliKargoTakipHareketDetayiResult)
    {
      $this->EvrakBazliKargoTakipHareketDetayiResult = $EvrakBazliKargoTakipHareketDetayiResult;
      return $this;
    }

}
