<?php

namespace FurkanMeclis\SuratKargo\Data;

class KapidanTakipResponse
{

    /**
     * @var KapidanTakipResult $KapidanTakipResult
     */
    protected $KapidanTakipResult = null;

    /**
     * @param KapidanTakipResult $KapidanTakipResult
     */
    public function __construct($KapidanTakipResult)
    {
      $this->KapidanTakipResult = $KapidanTakipResult;
    }

    /**
     * @return KapidanTakipResult
     */
    public function getKapidanTakipResult()
    {
      return $this->KapidanTakipResult;
    }

    /**
     * @param KapidanTakipResult $KapidanTakipResult
     * @return \FurkanMeclis\SuratKargo\Data\KapidanTakipResponse
     */
    public function setKapidanTakipResult($KapidanTakipResult)
    {
      $this->KapidanTakipResult = $KapidanTakipResult;
      return $this;
    }

}
