<?php

namespace FurkanMeclis\SuratKargo\Data;

class BarkoddanGelenKargoDetayiResponse
{

    /**
     * @var string $BarkoddanGelenKargoDetayiResult
     */
    protected $BarkoddanGelenKargoDetayiResult = null;

    /**
     * @param string $BarkoddanGelenKargoDetayiResult
     */
    public function __construct($BarkoddanGelenKargoDetayiResult)
    {
      $this->BarkoddanGelenKargoDetayiResult = $BarkoddanGelenKargoDetayiResult;
    }

    /**
     * @return string
     */
    public function getBarkoddanGelenKargoDetayiResult()
    {
      return $this->BarkoddanGelenKargoDetayiResult;
    }

    /**
     * @param string $BarkoddanGelenKargoDetayiResult
     * @return \FurkanMeclis\SuratKargo\Data\BarkoddanGelenKargoDetayiResponse
     */
    public function setBarkoddanGelenKargoDetayiResult($BarkoddanGelenKargoDetayiResult)
    {
      $this->BarkoddanGelenKargoDetayiResult = $BarkoddanGelenKargoDetayiResult;
      return $this;
    }

}
