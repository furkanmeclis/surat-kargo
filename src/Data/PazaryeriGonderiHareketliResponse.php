<?php

namespace FurkanMeclis\SuratKargo\Data;

class PazaryeriGonderiHareketliResponse
{

    /**
     * @var string $PazaryeriGonderiHareketliResult
     */
    protected $PazaryeriGonderiHareketliResult = null;

    /**
     * @param string $PazaryeriGonderiHareketliResult
     */
    public function __construct($PazaryeriGonderiHareketliResult)
    {
      $this->PazaryeriGonderiHareketliResult = $PazaryeriGonderiHareketliResult;
    }

    /**
     * @return string
     */
    public function getPazaryeriGonderiHareketliResult()
    {
      return $this->PazaryeriGonderiHareketliResult;
    }

    /**
     * @param string $PazaryeriGonderiHareketliResult
     * @return \FurkanMeclis\SuratKargo\Data\PazaryeriGonderiHareketliResponse
     */
    public function setPazaryeriGonderiHareketliResult($PazaryeriGonderiHareketliResult)
    {
      $this->PazaryeriGonderiHareketliResult = $PazaryeriGonderiHareketliResult;
      return $this;
    }

}
