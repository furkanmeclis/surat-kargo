<?php

namespace FurkanMeclis\SuratKargo\Data;

class MusteriBilgisiYeniResponse
{

    /**
     * @var string $MusteriBilgisiYeniResult
     */
    protected $MusteriBilgisiYeniResult = null;

    /**
     * @param string $MusteriBilgisiYeniResult
     */
    public function __construct($MusteriBilgisiYeniResult)
    {
      $this->MusteriBilgisiYeniResult = $MusteriBilgisiYeniResult;
    }

    /**
     * @return string
     */
    public function getMusteriBilgisiYeniResult()
    {
      return $this->MusteriBilgisiYeniResult;
    }

    /**
     * @param string $MusteriBilgisiYeniResult
     * @return \FurkanMeclis\SuratKargo\Data\MusteriBilgisiYeniResponse
     */
    public function setMusteriBilgisiYeniResult($MusteriBilgisiYeniResult)
    {
      $this->MusteriBilgisiYeniResult = $MusteriBilgisiYeniResult;
      return $this;
    }

}
