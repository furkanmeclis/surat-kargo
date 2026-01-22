<?php

namespace FurkanMeclis\SuratKargo\Data;

class KargomNeredeDetayResponse
{

    /**
     * @var string $KargomNeredeDetayResult
     */
    protected $KargomNeredeDetayResult = null;

    /**
     * @param string $KargomNeredeDetayResult
     */
    public function __construct($KargomNeredeDetayResult)
    {
      $this->KargomNeredeDetayResult = $KargomNeredeDetayResult;
    }

    /**
     * @return string
     */
    public function getKargomNeredeDetayResult()
    {
      return $this->KargomNeredeDetayResult;
    }

    /**
     * @param string $KargomNeredeDetayResult
     * @return \FurkanMeclis\SuratKargo\Data\KargomNeredeDetayResponse
     */
    public function setKargomNeredeDetayResult($KargomNeredeDetayResult)
    {
      $this->KargomNeredeDetayResult = $KargomNeredeDetayResult;
      return $this;
    }

}
