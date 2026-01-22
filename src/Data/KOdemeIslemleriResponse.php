<?php

namespace FurkanMeclis\SuratKargo\Data;

class KOdemeIslemleriResponse
{

    /**
     * @var ArrayOfOdemeIslemleri $KOdemeIslemleriResult
     */
    protected $KOdemeIslemleriResult = null;

    /**
     * @param ArrayOfOdemeIslemleri $KOdemeIslemleriResult
     */
    public function __construct($KOdemeIslemleriResult)
    {
      $this->KOdemeIslemleriResult = $KOdemeIslemleriResult;
    }

    /**
     * @return ArrayOfOdemeIslemleri
     */
    public function getKOdemeIslemleriResult()
    {
      return $this->KOdemeIslemleriResult;
    }

    /**
     * @param ArrayOfOdemeIslemleri $KOdemeIslemleriResult
     * @return \FurkanMeclis\SuratKargo\Data\KOdemeIslemleriResponse
     */
    public function setKOdemeIslemleriResult($KOdemeIslemleriResult)
    {
      $this->KOdemeIslemleriResult = $KOdemeIslemleriResult;
      return $this;
    }

}
